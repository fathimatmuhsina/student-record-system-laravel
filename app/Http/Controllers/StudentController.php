<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Mark;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
  public function dashboard()
{
    $student = Auth::user()->student;

    // Calculate average marks for this student
    $averageScore = \App\Models\Mark::where('student_id', $student->id)->avg('mark');

    return view('student.dashboard', compact('student', 'averageScore'));
}


    public function marks()
    {
        $student = Auth::user()->student;

        // Fetch only marks for the logged-in student
        $marks = Mark::with(['subject', 'student', 'subject.course'])
                     ->where('student_id', $student->id)
                     ->get();

        return view('student.marks', compact('student', 'marks'));
    }

 public function downloadPdf()
{
    $student = Auth::user()->student;

    if (!$student) {
        return redirect()->route('home')->with('error', 'No student record found.');
    }

    $marks = Mark::with(['subject.teacher', 'subject.course', 'student'])
                 ->where('student_id', $student->id)
                 ->get();

    $pdf = Pdf::loadView('student.marks_pdf', compact('student', 'marks'));
    return $pdf->download('marksheet.pdf');
}
// Show the change password form
    public function showChangePasswordForm()
    {
        return view('student.change-password');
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

        return redirect()->route('student.dashboard')->with('success', 'Password updated successfully.');
    }

}
