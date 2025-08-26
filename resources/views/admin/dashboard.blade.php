@extends('layouts.app')
@section('title','Admin Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
        <div class="d-sm-flex">
            <span class="badge bg-success px-3 py-2">
                <i class="fas fa-check-circle me-1"></i>
                System Online
            </span>
        </div>
    </div>



    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100 fade-in">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Management
                            </div>
                            <div class="h6 mb-0 fw-bold text-gray-800">Students</div>
                            <small class="text-muted">Comprehensive student records</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users text-primary fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100 fade-in">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Faculty
                            </div>
                            <div class="h6 mb-0 fw-bold text-gray-800">Teachers</div>
                            <small class="text-muted">Educator profiles & schedules</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher text-success fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100 fade-in">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Academic
                            </div>
                            <div class="h6 mb-0 fw-bold text-gray-800">Courses</div>
                            <small class="text-muted">Program & course catalog</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book text-info fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow-sm h-100 fade-in">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Curriculum
                            </div>
                            <div class="h6 mb-0 fw-bold text-gray-800">Subjects</div>
                            <small class="text-muted">Subject matter management</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list text-warning fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm fade-in">
                <div class="card-header bg-white py-3 border-bottom">
                    <h6 class="m-0 fw-bold text-dark">
                        <i class="fas fa-th-large me-2 text-primary"></i>
                        Management Center
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-lg-6 col-xl-3">
                            <div class="management-card">
                                <a href="{{ route('admin.students.index') }}" class="text-decoration-none">
                                    <div class="card border-0 bg-light hover-shadow transition-all h-100">
                                        <div class="card-body text-center py-4">
                                            <div class="management-icon mb-3">
                                                <i class="fas fa-users text-primary display-4"></i>
                                            </div>
                                            <h5 class="card-title text-dark mb-2">Manage Students</h5>
                                            <p class="card-text text-muted small mb-0">
                                                Add, edit, and organize student records and profiles
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center">
                                            <span class="btn btn-outline-primary btn-sm">
                                                Access Module <i class="fas fa-arrow-right ms-1"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="management-card">
                                <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none">
                                    <div class="card border-0 bg-light hover-shadow transition-all h-100">
                                        <div class="card-body text-center py-4">
                                            <div class="management-icon mb-3">
                                                <i class="fas fa-chalkboard-teacher text-success display-4"></i>
                                            </div>
                                            <h5 class="card-title text-dark mb-2">Manage Teachers</h5>
                                            <p class="card-text text-muted small mb-0">
                                                Handle faculty information and teaching assignments
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center">
                                            <span class="btn btn-outline-success btn-sm">
                                                Access Module <i class="fas fa-arrow-right ms-1"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="management-card">
                                <a href="{{ route('admin.courses.index') }}" class="text-decoration-none">
                                    <div class="card border-0 bg-light hover-shadow transition-all h-100">
                                        <div class="card-body text-center py-4">
                                            <div class="management-icon mb-3">
                                                <i class="fas fa-book text-info display-4"></i>
                                            </div>
                                            <h5 class="card-title text-dark mb-2">Manage Courses</h5>
                                            <p class="card-text text-muted small mb-0">
                                                Create and maintain course offerings and curricula
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center">
                                            <span class="btn btn-outline-info btn-sm">
                                                Access Module <i class="fas fa-arrow-right ms-1"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="management-card">
                                <a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">
                                    <div class="card border-0 bg-light hover-shadow transition-all h-100">
                                        <div class="card-body text-center py-4">
                                            <div class="management-icon mb-3">
                                                <i class="fas fa-clipboard-list text-warning display-4"></i>
                                            </div>
                                            <h5 class="card-title text-dark mb-2">Manage Subjects</h5>
                                            <p class="card-text text-muted small mb-0">
                                                Organize subject areas and learning materials
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 text-center">
                                            <span class="btn btn-outline-warning btn-sm">
                                                Access Module <i class="fas fa-arrow-right ms-1"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.text-gray-800 {
    color: #5a5c69 !important;
}

.border-4 {
    border-width: 4px !important;
}

.fs-1 {
    font-size: 2.5rem !important;
}

.hover-shadow {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transform: translateY(-2px);
}

.transition-all {
    transition: all 0.3s ease;
}

.management-card a:hover .card {
    border-color: rgba(0, 123, 255, 0.25) !important;
}

.text-xs {
    font-size: 0.75rem;
}

@media (max-width: 768px) {
    .col-xl-3 {
        margin-bottom: 1rem;
    }
    
    .display-4 {
        font-size: 2rem;
    }
    
    .fs-1 {
        font-size: 2rem !important;
    }
}
</style>
@endsection