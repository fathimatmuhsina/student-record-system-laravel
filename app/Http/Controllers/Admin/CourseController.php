<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        // Start with base query
        $query = Course::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', '%' . $search . '%');
        }

        // Apply date filter
        if ($request->filled('date_filter')) {
            $dateFilter = $request->get('date_filter');

            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [
                        Carbon::now()->startOfWeek(),
                        Carbon::now()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereBetween('created_at', [
                        Carbon::now()->startOfMonth(),
                        Carbon::now()->endOfMonth()
                    ]);
                    break;
            }
        }

        // Get filtered courses, ordered by latest first
        $courses = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.create');
    }

    public function store(Request $request)
    {
        // Enhanced validation with custom messages
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'min:3',
                Rule::unique('courses', 'name')
            ]
        ], [
            'name.required' => 'Course name is required.',
            'name.string' => 'Course name must be a valid text.',
            'name.max' => 'Course name cannot exceed 255 characters.',
            'name.min' => 'Course name must be at least 3 characters long.',
            'name.unique' => 'This course name already exists. Please choose a different name.'
        ]);

        try {
            // Create the course
            $course = Course::create([
                'name' => trim($validated['name'])
            ]);

            // Check if it's an AJAX request
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Course created successfully!',
                    'course' => $course,
                    'redirect_url' => route('admin.courses.index')
                ], 201);
            }

            return redirect()
                ->route('admin.courses.index')
                ->with('success', "Course '{$course->name}' has been created successfully!")
                ->with('course_name', $course->name);

        } catch (\Exception $e) {
            // Log the error
            \Log::error('Course creation failed: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create course. Please try again.',
                    'errors' => ['general' => ['An unexpected error occurred.']]
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create course. Please try again.');
        }
    }

    public function show(Course $course)
    {
        // Get course with related data (subjects, students, etc.)
        $course->load(['subjects']); // Assuming you have subjects relationship

        return view('admin.courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        // Enhanced validation for update
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'min:3',
                Rule::unique('courses', 'name')->ignore($course->id)
            ]
        ], [
            'name.required' => 'Course name is required.',
            'name.string' => 'Course name must be a valid text.',
            'name.max' => 'Course name cannot exceed 255 characters.',
            'name.min' => 'Course name must be at least 3 characters long.',
            'name.unique' => 'This course name already exists. Please choose a different name.'
        ]);

        try {
            $oldName = $course->name;

            $course->update([
                'name' => trim($validated['name'])
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Course updated successfully!',
                    'course' => $course->fresh(),
                    'redirect_url' => route('admin.courses.index')
                ]);
            }

            return redirect()
                ->route('admin.courses.index')
                ->with('success', "Course '{$oldName}' has been updated to '{$course->name}' successfully!")
                ->with('course_name', $course->name);

        } catch (\Exception $e) {
            \Log::error('Course update failed: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update course. Please try again.',
                    'errors' => ['general' => ['An unexpected error occurred.']]
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update course. Please try again.');
        }
    }

    public function destroy(Course $course)
    {
        $subjectsCount = method_exists($course, 'subjects') ? $course->subjects()->count() : 0;
        $studentsCount = $course->students()->count();
        $teachersCount = $course->teachers()->count();

        if ($subjectsCount > 0 || $studentsCount > 0 || $teachersCount > 0) {
            return redirect()->route('admin.courses.index')
                ->with('error', "Cannot delete course because it has related subjects, students, or teachers.");
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
    }


    /**
     * Check if course name is unique (for AJAX validation)
     */
    public function checkUnique(Request $request)
    {
        $name = trim($request->get('name'));
        $excludeId = $request->get('exclude_id');

        if (empty($name)) {
            return response()->json([
                'available' => false,
                'message' => 'Course name is required.'
            ]);
        }

        $query = Course::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $exists = $query->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'This course name is already taken.' : 'Course name is available.'
        ]);
    }

    /**
     * Get courses data for API/AJAX requests
     */
    public function getCourses(Request $request)
    {
        $courses = Course::select('id', 'name', 'created_at')
            ->orderBy('name')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $courses
            ]);
        }

        return $courses;
    }

    /**
     * Bulk operations for courses
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:delete',
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'exists:courses,id'
        ]);

        try {
            $courseIds = $validated['course_ids'];
            $action = $validated['action'];

            if ($action === 'delete') {
                // Check if any courses have subjects
                $coursesWithSubjects = Course::whereIn('id', $courseIds)
                    ->whereHas('subjects')
                    ->pluck('name')
                    ->toArray();

                if (!empty($coursesWithSubjects)) {
                    return redirect()
                        ->back()
                        ->with('error', 'Cannot delete courses that have subjects assigned: ' . implode(', ', $coursesWithSubjects));
                }

                $deletedCount = Course::whereIn('id', $courseIds)->delete();

                return redirect()
                    ->route('admin.courses.index')
                    ->with('success', "Successfully deleted {$deletedCount} course(s)!");
            }

        } catch (\Exception $e) {
            \Log::error('Bulk action failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'Bulk action failed. Please try again.');
        }
    }

    /**
     * Export courses data
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        $courses = Course::with(['subjects'])->orderBy('name')->get();

        switch ($format) {
            case 'csv':
                return $this->exportToCsv($courses);
            case 'json':
                return response()->json($courses);
            default:
                return redirect()->back()->with('error', 'Invalid export format.');
        }
    }

    private function exportToCsv($courses)
    {
        $filename = 'courses_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($courses) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, ['ID', 'Course Name', 'Subjects Count', 'Created Date', 'Updated Date']);

            foreach ($courses as $course) {
                fputcsv($file, [
                    $course->id,
                    $course->name,
                    $course->subjects->count(),
                    $course->created_at->format('Y-m-d H:i:s'),
                    $course->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}