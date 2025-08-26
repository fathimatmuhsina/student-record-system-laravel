<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'teacher') {
            return redirect()->route('teacher.dashboard');
        } else {
            return redirect()->route('student.dashboard');
        }
    }
    return view('auth.login');
});

Auth::routes();

// ------------------ ADMIN ------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/students', AdminStudentController::class);
    Route::resource('/teachers', AdminTeacherController::class);
    Route::resource('/courses', AdminCourseController::class);
    Route::resource('/subjects', AdminSubjectController::class); // updated
    Route::get('/students/search', [AdminStudentController::class, 'search'])->name('students.search');

});
// ------------------ TEACHER ROUTES ------------------
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');

    // Profile Management
    Route::get('/profile', [TeacherController::class, 'profile'])->name('profile');
    Route::put('/profile', [TeacherController::class, 'updateProfile'])->name('profile.update');

    // Students Management
    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::get('/students/export', [TeacherController::class, 'exportStudents'])->name('export-students');

Route::get('/students/{id}/details', [TeacherController::class, 'studentDetails'])
    ->name('students.studentdetails');
    Route::get('/teacher/students/{id}/subjects', [TeacherController::class, 'subjects'])->name('teacher.students.subjects');

    // Marks Management
    Route::get('/students/{student}/subjects', [TeacherController::class, 'showSubjectForm'])->name('students.subjects');
    Route::post('/students/{student}/marks', [TeacherController::class, 'storeMarks'])->name('marks.store');

    // Reports
    Route::get('/reports', [TeacherController::class, 'reports'])->name('reports');

    // Password Management
    Route::get('/change-password', [TeacherController::class, 'showChangePasswordForm'])->name('change-password');
    Route::post('/change-password', [TeacherController::class, 'updatePassword'])->name('update-password');
});

// ------------------ STUDENT ------------------
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/marks', [StudentController::class, 'marks'])->name('marks');
    Route::get('/marks/download', [StudentController::class, 'downloadPdf'])->name('marks.download');

    // Show change password form
    Route::get('change-password', [StudentController::class, 'showChangePasswordForm'])
        ->name('change-password');

    // Handle password update
    Route::post('change-password', [StudentController::class, 'updatePassword'])
        ->name('update-password');

});
