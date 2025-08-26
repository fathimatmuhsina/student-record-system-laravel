@extends('layouts.app')
@section('title', 'Teacher Profile')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-tie me-2 text-primary"></i>
            Teacher Profile
        </h1>
        <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-primary btn-sm shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <!-- Profile Card -->
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-gradient-success text-white fw-bold">
            <i class="fas fa-id-card-alt me-2"></i> My Details
        </div>
        <div class="card-body p-4">
            <div class="row">
                <!-- Left Column (Profile Info) -->
                <div class="col-md-4 text-center">
                    <div class="icon-circle bg-primary text-white mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h5 class="mb-1">{{ $teacher->user->name }}</h5>
                    <p class="text-muted small">Teacher ID: {{ $teacher->teacher_id }}</p>
                </div>

                <!-- Right Column (Details Table) -->
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th><i class="fas fa-envelope text-primary me-2"></i>Email</th>
                                <td>{{ $teacher->user->email }}</td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-phone text-success me-2"></i>Phone</th>
                                <td>{{ $teacher->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-graduation-cap text-warning me-2"></i>Qualification</th>
                                <td>{{ $teacher->qualification ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-briefcase text-info me-2"></i>Experience</th>
                                <td>{{ $teacher->experience ?? 'N/A' }} years</td>
                            </tr>
                            <tr>
                                <th><i class="fas fa-book text-danger me-2"></i>Assigned Course</th>
                                <td>{{ $teacher->course->name ?? 'Not Assigned' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Extra Styling -->
<style>
    .card {
        border-radius: 12px;
    }

    .table th {
        width: 35%;
        font-weight: 600;
        color: #495057;
    }

    .table td {
        color: #212529;
    }

    .icon-circle {
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endsection
