<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:teacher']);
    }

    // Teacher dashboard
    public function dashboard()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        
        $students = Student::where('course_id', $teacher->course_id)->get();
        
        // Calculate dashboard statistics
        $totalStudents = $students->count();
        $activeStudents = $students->where('status', 'active')->count();
        
        // Calculate average grade
        $averageGrade = Mark::whereIn('student_id', $students->pluck('id'))
            ->avg('mark');
        $averageGrade = $averageGrade ? round($averageGrade, 1) : 0;
        
        // Count recent assignments (marks added in last 7 days)
        $recentAssignments = Mark::whereIn('student_id', $students->pluck('id'))
            ->where('created_at', '>=', now()->subDays(7))
            ->count();
        
        // Get subjects for the course
        $subjects = Subject::where('course_id', $teacher->course_id)->get();
        $totalSubjects = $subjects->count();

        return view('teacher.dashboard', compact(
            'students', 
            'totalStudents', 
            'activeStudents', 
            'averageGrade', 
            'recentAssignments',
            'totalSubjects'
        ));
    }

    // View teacher profile
    public function profile()
    {
        $teacher = Teacher::with('user')->where('user_id', Auth::id())->firstOrFail();
        return view('teacher.profile', compact('teacher'));
    }

    public function studentDetails($id)
{
    $student = Student::with(['marks.subject'])->findOrFail($id);

    // Calculate percentage
    $totalMarks = $student->marks->sum('mark');
    $subjectCount = $student->marks->count();
    $percentage = $subjectCount > 0 ? round($totalMarks / ($subjectCount * 100) * 100, 2) : 0;

    return view('teacher.studentdetails', compact('student', 'percentage'));
}

    // Update teacher profile
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:15',
            'department' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $teacher = Teacher::where('user_id', Auth::id())->first();
        if ($teacher) {
            $teacher->update([
                'phone' => $request->phone,
                'department' => $request->department,
            ]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    // View students with search, sort, and filter
public function students(Request $request)
{
    $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
    
    $query = Student::where('course_id', $teacher->course_id);

    // Search functionality
    if ($request->has('search') && $request->search) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('admission_number', 'LIKE', "%{$search}%");
        });
    }

    // Filter functionality
    if ($request->has('filter') && $request->filter !== 'all') {
        switch ($request->filter) {
            case 'active':
                $query->where('status', 'active');
                break;
            case 'inactive':
                $query->where('status', 'inactive');
                break;
            case 'grade_a':
                $studentIds = Mark::select('student_id')
                    ->groupBy('student_id')
                    ->havingRaw('AVG(mark) >= 90')
                    ->pluck('student_id');
                $query->whereIn('id', $studentIds);
                break;
            case 'grade_b':
                $studentIds = Mark::select('student_id')
                    ->groupBy('student_id')
                    ->havingRaw('AVG(mark) >= 80 AND AVG(mark) < 90')
                    ->pluck('student_id');
                $query->whereIn('id', $studentIds);
                break;
            case 'needs_attention':
                $studentIds = Mark::select('student_id')
                    ->groupBy('student_id')
                    ->havingRaw('AVG(mark) < 60')
                    ->pluck('student_id');
                $query->whereIn('id', $studentIds);
                break;
        }
    }

    // Sort functionality
    if ($request->has('sort')) {
        switch ($request->sort) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'recent':
                $query->orderBy('created_at', 'desc');
                break;
            case 'performance':
                $query->leftJoin('marks', 'students.id', '=', 'marks.student_id')
                    ->select('students.*', DB::raw('AVG(marks.mark) as avg_mark'))
                    ->groupBy('students.id')
                    ->orderBy('avg_mark', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }
    } else {
        $query->orderBy('name', 'asc');
    }

    $students = $query->paginate(10);

    // Add marks summary for each student
    foreach ($students as $student) {
        $student->average_mark = Mark::where('student_id', $student->id)->avg('mark') ?? 0;
        $student->total_marks  = Mark::where('student_id', $student->id)->sum('mark'); // ✅ total marks
        $student->total_subjects = Subject::where('course_id', $teacher->course_id)->count();
        $student->completed_subjects = Mark::where('student_id', $student->id)->distinct('subject_id')->count();

        // ✅ percentage calculation (assuming each subject out of 100)
        $max_marks = $student->completed_subjects * 100;
        $student->percentage = $max_marks > 0 
            ? round(($student->total_marks / $max_marks) * 100, 2)
            : 0;
    }

    return view('teacher.students', compact('students'));
}


    // Show subjects for a student and mark form
    public function showSubjectForm($studentId)
    {
        $student = Student::findOrFail($studentId);
        
        // Fetch only subjects that belong to the student's course
        $subjects = Subject::where('course_id', $student->course_id)->get();
        
        // Get existing marks if any
        $marks = Mark::where('student_id', $studentId)->get()->keyBy('subject_id');
        
        return view('teacher.subject_form', compact('student', 'subjects', 'marks'));
    }

    // Store or update marks for a student per subject
    public function storeMarks(Request $request, $studentId)
    {
        $request->validate([
            'mark' => 'required|array',
            'mark.*' => 'required|numeric|min:0|max:100',
            'subject_id' => 'required|array',
            'subject_id.*' => 'exists:subjects,id',
        ]);

        $subjectIds = $request->subject_id;
        $marks = $request->mark;

        foreach ($subjectIds as $subjectId) {
            Mark::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                ],
                [
                    'mark' => $marks[$subjectId] ?? 0
                ]
            );
        }

return redirect()
    ->route('teacher.students')
    ->with('success', 'Marks saved successfully!');
    }

    // View reports
    public function reports()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $students = Student::where('course_id', $teacher->course_id)->get();
        $subjects = Subject::where('course_id', $teacher->course_id)->get();

        // Overall statistics
        $totalStudents = $students->count();
        $totalSubjects = $subjects->count();
        
        // Grade distribution
        $gradeDistribution = [
            'A' => Mark::whereIn('student_id', $students->pluck('id'))->where('mark', '>=', 90)->count(),
            'B' => Mark::whereIn('student_id', $students->pluck('id'))->whereBetween('mark', [80, 89])->count(),
            'C' => Mark::whereIn('student_id', $students->pluck('id'))->whereBetween('mark', [70, 79])->count(),
            'D' => Mark::whereIn('student_id', $students->pluck('id'))->whereBetween('mark', [60, 69])->count(),
            'F' => Mark::whereIn('student_id', $students->pluck('id'))->where('mark', '<', 60)->count(),
        ];

        // Subject-wise performance
        $subjectPerformance = [];
        foreach ($subjects as $subject) {
            $avgMark = Mark::whereIn('student_id', $students->pluck('id'))
                ->where('subject_id', $subject->id)
                ->avg('mark');
            
            $subjectPerformance[] = [
                'subject' => $subject->name,
                'average' => $avgMark ? round($avgMark, 1) : 0,
                'total_marks' => Mark::whereIn('student_id', $students->pluck('id'))
                    ->where('subject_id', $subject->id)
                    ->count()
            ];
        }

        // Top performing students
        $topStudents = $students->map(function($student) {
            $avgMark = Mark::where('student_id', $student->id)->avg('mark');
            $student->average_mark = $avgMark ? round($avgMark, 1) : 0;
            return $student;
        })->sortByDesc('average_mark')->take(5);

        // Students needing attention (average < 60)
        $studentsNeedingAttention = $students->filter(function($student) {
            $avgMark = Mark::where('student_id', $student->id)->avg('mark');
            return $avgMark && $avgMark < 60;
        })->map(function($student) {
            $avgMark = Mark::where('student_id', $student->id)->avg('mark');
            $student->average_mark = $avgMark ? round($avgMark, 1) : 0;
            return $student;
        });

        return view('teacher.reports', compact(
            'totalStudents',
            'totalSubjects', 
            'gradeDistribution',
            'subjectPerformance',
            'topStudents',
            'studentsNeedingAttention'
        ));
    }

    // Export students data
    public function exportStudents()
    {
        $teacher = Teacher::where('user_id', Auth::id())->firstOrFail();
        $students = Student::where('course_id', $teacher->course_id)->get();
        
        $filename = 'students_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($students) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, ['Student ID', 'Name', 'Email', 'Status', 'Average Mark', 'Created At']);
            
            foreach ($students as $student) {
                $avgMark = Mark::where('student_id', $student->id)->avg('mark');
                fputcsv($file, [
                    $student->student_id,
                    $student->name,
                    $student->email,
                    $student->status,
                    $avgMark ? round($avgMark, 1) : 'N/A',
                    $student->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Show change password form
    public function showChangePasswordForm()
    {
        return view('teacher.change-password');
    }

    // Handle password update
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('teacher.dashboard')->with('success', 'Password updated successfully.');
    }
}