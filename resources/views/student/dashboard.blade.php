@extends('layouts.app')
@section('title', 'Student Dashboard')

@section('content')
    <div class="container-fluid py-4" style="background-color: #f8f9fa;">
        <div class="row">
            <div class="col-12">
                <!-- Header Card -->
                <div class="card shadow-sm mb-4" style="border: none; border-radius: 12px;">
                    <div class="card-header text-white"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px 12px 0 0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1">Welcome, {{ Auth::user()->name }}</h3>
                                <p class="mb-0 opacity-75">
                                    Student ID: {{ $student->admission_number ?? 'N/A' }} •
                                    Course: {{ $student->course->name ?? 'Not Assigned' }}
                                </p>
                            </div>
                            <div class="d-none d-md-block">
                                <i class="fas fa-user-graduate fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show m-3 mb-0" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Quick Stats -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px; background-color: #e3f2fd;">
                                <i class="fas fa-book text-primary fa-lg"></i>
                            </div>
                        </div>
                        <h4 class="card-title">{{ $student->marks()->count() }}</h4>
                        <p class="card-text text-muted">Total Assessments</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px; background-color: #e8f5e8;">
                                <i class="fas fa-chart-line text-success fa-lg"></i>
                            </div>
                        </div>
                        <h4 class="card-title">
                            {{ $averageScore ? number_format($averageScore, 2) : 'N/A' }}
                        </h4>
                        <p class="card-text text-muted">Average Score</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px; background-color: #fff3e0;">
                                <i class="fas fa-graduation-cap text-warning fa-lg"></i>
                            </div>
                        </div>
                        <h4 class="card-title">{{ $student->course->name ?? 'N/A' }}</h4>
                        <p class="card-text text-muted">Current Course</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Actions -->
        <div class="row g-4 mt-2">
            <!-- View Marks -->
            <div class="col-lg-4">
                <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #e3f2fd;">
                                <i class="fas fa-chart-bar text-primary"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">My Marks</h5>
                                <small class="text-muted">View academic performance</small>
                            </div>
                        </div>
                        <p class="card-text text-muted mb-3">Check your test scores and progress across all subjects.</p>
                        <a href="{{ route('student.marks') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i> View Marks
                        </a>
                    </div>
                </div>
            </div>

            <!-- Change Password -->
            <div class="col-lg-4">
                <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #e8f5e8;">
                                <i class="fas fa-lock text-success"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">Security</h5>
                                <small class="text-muted">Update account password</small>
                            </div>
                        </div>
                        <p class="card-text text-muted mb-3">Keep your account secure by updating your password regularly.
                        </p>
                        <a href="{{ route('student.change-password') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-key me-1"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>

            <!-- Download Report -->
            <div class="col-lg-4">
                <div class="card shadow-sm h-100" style="border: none; border-radius: 12px; transition: transform 0.2s;">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                style="width: 48px; height: 48px; background-color: #fff3e0;">
                                <i class="fas fa-download text-warning"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">Report Card</h5>
                                <small class="text-muted">Download marksheet PDF</small>
                            </div>
                        </div>
                        <p class="card-text text-muted mb-3">Get a PDF copy of your complete academic report card.</p>
                        <a href="{{ route('student.marks.download') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-file-pdf me-1"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Information -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-header bg-white" style="border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2 text-muted"></i>
                            Student Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Full Name</small>
                                    <span class="fw-semibold">{{ $student->name ?? Auth::user()->name }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Email Address</small>
                                    <span>{{ $student->email ?? Auth::user()->email }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Admission Number</small>
                                    <span class="font-monospace">{{ $student->admission_number ?? 'N/A' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Course</small>
                                    <span>{{ $student->course->name ?? 'Not Assigned' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Mobile Number</small>
                                    <span>{{ $student->mobile_number ?? 'Not Provided' }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex flex-column">
                                    <small class="text-muted mb-1">Age</small>
                                    <span>{{ $student->age ?? 'N/A' }} years</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .btn {
            border-radius: 8px;
        }

        .rounded-circle {
            border-radius: 50% !important;
        }
    </style>
@endsection