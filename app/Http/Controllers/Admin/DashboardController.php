<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $students = Student::count();
        $teachers = Teacher::count();
        $courses = Course::count();

        return view('admin.dashboard', compact('students','teachers','courses'));
    }
}
