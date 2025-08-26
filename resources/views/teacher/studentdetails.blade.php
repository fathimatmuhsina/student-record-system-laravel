@extends('layouts.app')
@section('title', 'Student Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-graduate mr-2 text-primary"></i>Student Details
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light border-0 rounded">
                <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('teacher.students') }}">Students</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $student->name }}</li>
            </ol>
        </nav>
    </div>

    <!-- Student Info Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-primary text-white me-3">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-primary text-uppercase mb-1">Full Name</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-success text-white me-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-success text-uppercase mb-1">Email Address</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->email }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-info text-white me-3">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-info text-uppercase mb-1">Phone Number</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->mobile_number }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-warning text-white me-3">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-warning text-uppercase mb-1">Guardian</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->guardian_name }} ({{ $student->guardian_phone }})</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-secondary text-white me-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-secondary text-uppercase mb-1">Address</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->address }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-dark text-white me-3">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-dark text-uppercase mb-1">Admission Number</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->admission_number }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-info text-white me-3">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-info text-uppercase mb-1">Course</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->course->name ?? 'Not Assigned' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-success text-white me-3">
                        <i class="fas fa-list"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-success text-uppercase mb-1">Total Subjects</div>
                        <div class="h5 mb-0 text-gray-900">{{ $student->marks->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card shadow-sm h-100 py-3 bg-light border-0 rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-warning text-white me-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="text-sm font-weight-bold text-warning text-uppercase mb-1">Overall Percentage</div>
                        <div class="h5 mb-0 text-gray-900">{{ number_format($percentage, 2) }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Marks Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Academic Performance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th scope="col">Subject</th>
                            <th scope="col">Mark</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->marks as $mark)
                            <tr>
                                <td>{{ $mark->subject->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $mark->mark >= 80 ? 'success' : ($mark->mark >= 60 ? 'warning' : 'danger') }} text-white p-2">
                                        {{ $mark->mark }}
                                    </span>
                                </td>
                                <td>
                                    @if($mark->mark >= 80)
                                        <i class="fas fa-check-circle text-success mr-1"></i>Excellent
                                    @elseif($mark->mark >= 60)
                                        <i class="fas fa-exclamation-triangle text-warning mr-1"></i>Good
                                    @else
                                        <i class="fas fa-times-circle text-danger mr-1"></i>Needs Improvement
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">No academic records available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="card shadow mb-4">
        <div class="card-body text-center">
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="{{ route('teacher.students.subjects', $student->id) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-edit mr-2"></i>Edit Marks
                </a>
                <a href="{{ route('teacher.students') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Students
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 0.5rem;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1) !important;
    }
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .text-sm {
        font-size: 0.875rem;
    }
    .badge {
        font-size: 1rem;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .breadcrumb {
        background-color: #f8f9fa;
        padding: 0.5rem 1rem;
    }
    .btn-lg {
        padding: 0.5rem 1.5rem;
        font-size: 1rem;
    }
</style>
@endsection