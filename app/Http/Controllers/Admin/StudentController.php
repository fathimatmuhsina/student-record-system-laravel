<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Display a listing of students.
     */
 public function index(Request $request)
{
    $query = Student::with('course');

    // Search
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('admission_number', 'like', "%{$search}%");
        });
    }

    // Filter by course
    if ($request->filled('course')) {
        $query->where('course_id', $request->course);
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // ✅ Paginate students
    $students = $query->latest()->paginate(10)->withQueryString();

    // ✅ Stats
    $totalStudents = Student::count();
    $newThisMonth = Student::where('created_at', '>=', now()->startOfMonth())->count();
    $enrolledCourses = Student::whereNotNull('course_id')->count();

    $courses = Course::all();

    return view('admin.students.index', compact(
        'students', 'courses',
        'totalStudents', 'newThisMonth', 'enrolledCourses'
    ));
}


    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $courses = Course::all();
        return view('admin.students.create', compact('courses'));
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'admission_number' => 'required|unique:students',
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'dob' => 'required|date',   // ✅ changed
            'course_id' => 'required|exists:courses,id',
            'mobile_number' => 'required|string|max:15',
            'guardian_name' => 'required|string|max:100',
            'guardian_phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
        ]);

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Create student record
        Student::create([
            'admission_number' => $request->admission_number,
            'name' => $request->name,
            'email' => $request->email,
            'dob' => $request->dob,   // ✅ changed
            'course_id' => $request->course_id,
            'mobile_number' => $request->mobile_number,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'address' => $request->address,
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully.');
    }


    /**
     * Display the specified student.
     */
    public function show($id)
    {
        $student = Student::with('course')->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $courses = Course::all();
        return view('admin.students.edit', compact('student', 'courses'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'admission_number' => 'required|unique:students,admission_number,' . $student->id,
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'dob' => 'required|date',   // ✅ changed
            'course_id' => 'required|exists:courses,id',
            'mobile_number' => 'required|string|max:15',
            'guardian_name' => 'required|string|max:100',
            'guardian_phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
        ]);

        // Update User account
        $student->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update Student record
        $student->update([
            'admission_number' => $request->admission_number,
            'name' => $request->name,
            'email' => $request->email,
            'dob' => $request->dob,   // ✅ changed
            'course_id' => $request->course_id,
            'mobile_number' => $request->mobile_number,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }


    /**
     * Remove the specified student from storage.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        // Delete related user account
        if ($student->user) {
            $student->user->delete();
        }

        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }
    public function fetch(Request $request)
    {
        $query = Student::with('course');

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('admission_number', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by course
        if ($request->has('course') && $request->course != '') {
            $query->where('course_id', $request->course);
        }

        $students = $query->paginate(10);

        return view('admin.students.partials.table', compact('students'))->render();
    }

}
