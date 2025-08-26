<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    /**
     * Display all teachers with search and filter functionality.
     */
    public function index(Request $request)
    {
        $query = Teacher::with('course');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('teacher_id', 'LIKE', "%{$search}%")
                    ->orWhere('qualification', 'LIKE', "%{$search}%");
            });
        }

        // Course filter
        if ($request->filled('course')) {
            $query->where('course_id', $request->get('course'));
        }

        // Experience filter
        if ($request->filled('experience')) {
            $experience = $request->get('experience');
            switch ($experience) {
                case '0-2':
                    $query->whereBetween('experience', [0, 2]);
                    break;
                case '3-5':
                    $query->whereBetween('experience', [3, 5]);
                    break;
                case '6-10':
                    $query->whereBetween('experience', [6, 10]);
                    break;
                case '10+':
                    $query->where('experience', '>', 10);
                    break;
            }
        }

        // Get paginated results
        $teachers = $query->latest()->paginate(10)->withQueryString();

        // Get courses for filter dropdown
        $courses = Course::orderBy('name')->get();

        return view('admin.teachers.index', compact('teachers', 'courses'));
    }

    /**
     * Show form to create teacher.
     */
    public function create()
    {
        $courses = Course::orderBy('name')->get();
        return view('admin.teachers.create', compact('courses'));
    }

    /**
     * Store new teacher with enhanced validation.
     */
    public function store(Request $request)
    {
        $request->merge([
            'phone' => preg_replace('/\D/', '', $request->phone)
        ]);
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|string|unique:teachers,teacher_id|max:20',
            'email' => 'required|email|unique:users,email|max:255',
            'address' => 'required|string|max:500',
            'qualification' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'experience' => 'nullable|integer|min:0|max:50',
            'phone' => 'required|digits:10',
            'date_of_birth' => 'nullable|date|before:today',
            'joining_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request) {
            // Create User (for login)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->get('password', 'Teacher@123')), // default password
                'role' => 'teacher',
            ]);

            // Create Teacher Profile
            Teacher::create([
                'name' => $request->name,
                'teacher_id' => $request->teacher_id,
                'email' => $request->email,
                'address' => $request->address,
                'qualification' => $request->qualification,
                'course_id' => $request->course_id,
                'experience' => $request->experience ?? 0,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'joining_date' => $request->joining_date ?? now(),
                'user_id' => $user->id,
                'status' => 'active',
            ]);
        });

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully! Default password: Teacher@123');
    }

    /**
     * Show single teacher with detailed information.
     */
    public function show($id)
    {
        $teacher = Teacher::with(['course', 'user'])->findOrFail($id);

        // Get additional statistics for this teacher
        $teacherStats = [
            'total_students' => $teacher->course ? $teacher->course->students()->count() : 0,
            'years_experience' => $teacher->experience,
            'joining_date' => $teacher->joining_date,
            'status' => $teacher->status ?? 'active',
        ];

        return view('admin.teachers.show', compact('teacher', 'teacherStats'));
    }

    /**
     * Show edit form with current data.
     */
    public function edit($id)
    {
        $teacher = Teacher::with('course')->findOrFail($id);
        $courses = Course::orderBy('name')->get();
        return view('admin.teachers.edit', compact('teacher', 'courses'));
    }

    /**
     * Update teacher with enhanced validation.
     */
    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $request->merge([
            'phone' => preg_replace('/\D/', '', $request->phone)
        ]);
        $request->validate([
            'name' => 'required|string|max:255',
            'teacher_id' => 'required|string|unique:teachers,teacher_id,' . $teacher->id . '|max:20',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id . '|max:255',
            'address' => 'required|string|max:500',
            'qualification' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'experience' => 'nullable|integer|min:0|max:50',
            'phone' => 'required|digits:10',
            'date_of_birth' => 'nullable|date|before:today',
            'joining_date' => 'nullable|date',
            'status' => 'nullable|in:active,inactive,suspended',
        ]);

        DB::transaction(function () use ($request, $teacher) {
            // Update User
            if ($teacher->user) {
                $teacher->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }

            // Update Teacher
            $teacher->update([
                'name' => $request->name,
                'teacher_id' => $request->teacher_id,
                'email' => $request->email,
                'address' => $request->address,
                'qualification' => $request->qualification,
                'course_id' => $request->course_id,
                'experience' => $request->experience ?? 0,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'joining_date' => $request->joining_date,
                'status' => $request->status ?? 'active',
            ]);
        });

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Delete teacher and related user with enhanced safety.
     */
    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacherName = $teacher->name;

        DB::transaction(function () use ($teacher) {
            // Check if teacher has any dependencies (students, assignments, etc.)
            // You can add more checks here based on your business logic

            // Delete related user account
            if ($teacher->user) {
                $teacher->user->delete();
            }

            // Delete teacher record
            $teacher->delete();
        });

        return redirect()->route('admin.teachers.index')
            ->with('deleted', true)
            ->with('success', "Teacher '{$teacherName}' has been deleted successfully.");
    }

    /**
     * Get teacher statistics for dashboard or API.
     */
    public function getStats()
    {
        $stats = [
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'new_this_month' => Teacher::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'assigned_to_courses' => Teacher::whereNotNull('course_id')->count(),
            'average_experience' => round(Teacher::avg('experience'), 1),
            'by_experience' => [
                'junior' => Teacher::whereBetween('experience', [0, 2])->count(),
                'mid_level' => Teacher::whereBetween('experience', [3, 5])->count(),
                'senior' => Teacher::whereBetween('experience', [6, 10])->count(),
                'expert' => Teacher::where('experience', '>', 10)->count(),
            ],
            'by_course' => Teacher::select('course_id', DB::raw('count(*) as total'))
                ->with('course:id,name')
                ->groupBy('course_id')
                ->get()
                ->pluck('total', 'course.name'),
        ];

        return response()->json($stats);
    }

    /**
     * Bulk actions for teachers (activate, deactivate, delete).
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id',
        ]);

        $teacherIds = $request->get('teacher_ids');
        $action = $request->get('action');
        $count = 0;

        DB::transaction(function () use ($teacherIds, $action, &$count) {
            switch ($action) {
                case 'activate':
                    $count = Teacher::whereIn('id', $teacherIds)
                        ->update(['status' => 'active']);
                    break;

                case 'deactivate':
                    $count = Teacher::whereIn('id', $teacherIds)
                        ->update(['status' => 'inactive']);
                    break;

                case 'delete':
                    $teachers = Teacher::with('user')->whereIn('id', $teacherIds)->get();
                    foreach ($teachers as $teacher) {
                        if ($teacher->user) {
                            $teacher->user->delete();
                        }
                        $teacher->delete();
                        $count++;
                    }
                    break;
            }
        });

        $message = match ($action) {
            'activate' => "{$count} teachers activated successfully.",
            'deactivate' => "{$count} teachers deactivated successfully.",
            'delete' => "{$count} teachers deleted successfully.",
        };

        return redirect()->route('admin.teachers.index')->with('success', $message);
    }

    /**
     * Export teachers data to CSV.
     */
    public function export(Request $request)
    {
        $query = Teacher::with('course');

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('teacher_id', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('course')) {
            $query->where('course_id', $request->get('course'));
        }

        if ($request->filled('experience')) {
            $experience = $request->get('experience');
            switch ($experience) {
                case '0-2':
                    $query->whereBetween('experience', [0, 2]);
                    break;
                case '3-5':
                    $query->whereBetween('experience', [3, 5]);
                    break;
                case '6-10':
                    $query->whereBetween('experience', [6, 10]);
                    break;
                case '10+':
                    $query->where('experience', '>', 10);
                    break;
            }
        }

        $teachers = $query->get();

        $filename = 'teachers_export_' . now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($teachers) {
            $handle = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($handle, [
                'Teacher ID',
                'Name',
                'Email',
                'Phone',
                'Address',
                'Qualification',
                'Course',
                'Experience (Years)',
                'Joining Date',
                'Status',
                'Created At'
            ]);

            // Add data rows
            foreach ($teachers as $teacher) {
                fputcsv($handle, [
                    $teacher->teacher_id,
                    $teacher->name,
                    $teacher->email,
                    $teacher->phone ?? 'N/A',
                    $teacher->address,
                    $teacher->qualification,
                    $teacher->course->name ?? 'Not Assigned',
                    $teacher->experience,
                    $teacher->joining_date ? $teacher->joining_date->format('Y-m-d') : 'N/A',
                    ucfirst($teacher->status ?? 'active'),
                    $teacher->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Reset teacher password.
     */
    public function resetPassword($id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        if ($teacher->user) {
            $newPassword = 'Teacher@' . rand(100, 999);
            $teacher->user->update([
                'password' => Hash::make($newPassword)
            ]);

            return redirect()->back()->with(
                'success',
                "Password reset successfully. New password: {$newPassword}"
            );
        }

        return redirect()->back()->with('error', 'Teacher user account not found.');
    }

    /**
     * Toggle teacher status (active/inactive).
     */
    public function toggleStatus($id)
    {
        $teacher = Teacher::findOrFail($id);
        $currentStatus = $teacher->status ?? 'active';
        $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';

        $teacher->update(['status' => $newStatus]);

        return redirect()->back()->with(
            'success',
            "Teacher status changed to {$newStatus}."
        );
    }
}