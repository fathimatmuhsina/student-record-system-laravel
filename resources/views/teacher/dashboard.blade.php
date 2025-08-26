@extends('layouts.app')
@section('title','Teacher Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chalkboard-teacher me-2 text-success"></i>
            Teacher Dashboard
        </h1>
        <div class="d-none d-sm-inline-block">
            <span class="badge bg-success fs-6 px-3 py-2">
                <i class="fas fa-users me-1"></i>
                Total Students: {{ $totalStudents ?? 0 }}
            </span>
        </div>
    </div>

    <!-- Dashboard Card -->
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-header bg-gradient-success text-white fw-bold d-flex align-items-center justify-content-between">
            <div>
                <i class="fas fa-user-circle me-2"></i> Welcome, {{ Auth::user()->name }}
            </div>
            <div class="text-white-50 small">
                <i class="fas fa-calendar me-1"></i>
                {{ date('M d, Y') }}
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <!-- View Profile -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('teacher.profile') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100 hover-card profile-card">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-info text-white mb-3">
                                    <i class="fas fa-user-cog fa-lg"></i>
                                </div>
                                <h5 class="card-title text-dark">View Profile</h5>
                                <p class="text-muted small">Manage your account details</p>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Assigned Students -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('teacher.students') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100 hover-card students-card">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-primary text-white mb-3">
                                    <i class="fas fa-users fa-lg"></i>
                                </div>
                                <h5 class="card-title text-dark">Assigned Students</h5>
                                <p class="text-muted small">View and manage your students</p>
                                <span class="badge bg-primary-soft text-primary">
                                    {{ $totalStudents ?? 0 }} Students
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Student Reports -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('teacher.reports') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100 hover-card reports-card">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-warning text-white mb-3">
                                    <i class="fas fa-chart-line fa-lg"></i>
                                </div>
                                <h5 class="card-title text-dark">Student Reports</h5>
                                <p class="text-muted small">View performance analytics</p>
                                <span class="badge bg-warning-soft text-warning">
                                    {{ $totalSubjects ?? 0 }} Subjects
                                </span>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Change Password -->
                <div class="col-lg-3 col-md-6">
                    <a href="{{ route('teacher.change-password') }}" class="text-decoration-none">
                        <div class="card shadow-sm border-0 h-100 hover-card security-card">
                            <div class="card-body text-center">
                                <div class="icon-circle bg-danger text-white mb-3">
                                    <i class="fas fa-lock fa-lg"></i>
                                </div>
                                <h5 class="card-title text-dark">Change Password</h5>
                                <p class="text-muted small">Update account security</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Student Management -->
    <div class="row g-4">
        <!-- Student Management Panel -->
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-graduation-cap me-2 text-primary"></i>
                        Student Management
                    </h5>
                    <div class="d-flex gap-2">
                        <!-- Sort Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-sort me-1"></i> Sort
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                                <li><a class="dropdown-item" href="#" onclick="sortStudents('name')"><i class="fas fa-sort-alpha-down me-2"></i>Name A-Z</a></li>
                                <li><a class="dropdown-item" href="#" onclick="sortStudents('name_desc')"><i class="fas fa-sort-alpha-up me-2"></i>Name Z-A</a></li>
                                <li><a class="dropdown-item" href="#" onclick="sortStudents('recent')"><i class="fas fa-clock me-2"></i>Recently Added</a></li>
                                <li><a class="dropdown-item" href="#" onclick="sortStudents('performance')"><i class="fas fa-chart-line me-2"></i>Performance</a></li>
                            </ul>
                        </div>
                        
                        <!-- Filter Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-filter me-1"></i> Filter
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('all')"><i class="fas fa-users me-2"></i>All Students</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('active')"><i class="fas fa-check-circle me-2 text-success"></i>Active</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('inactive')"><i class="fas fa-times-circle me-2 text-danger"></i>Inactive</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('grade_a')"><i class="fas fa-star me-2 text-warning"></i>Grade A</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('grade_b')"><i class="fas fa-star-half-alt me-2 text-info"></i>Grade B</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterStudents('needs_attention')"><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Needs Attention</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search Bar -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control" id="studentSearch" placeholder="Search students by name or ID...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary btn-sm me-2" onclick="exportStudentList()">
                                    <i class="fas fa-download me-1"></i> Export
                                </button>
                                <a href="{{ route('teacher.students') }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-eye me-1"></i> View All
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Student Stats -->
                    <div class="row text-center mb-3">
                        <div class="col-md-3">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-primary mb-1">{{ $totalStudents ?? 0 }}</h6>
                                <small class="text-muted">Total Students</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-success mb-1">{{ $activeStudents ?? 0 }}</h6>
                                <small class="text-muted">Active</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-warning mb-1">{{ $averageGrade ?? 'N/A' }}</h6>
                                <small class="text-muted">Avg Grade</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="bg-light p-3 rounded">
                                <h6 class="text-info mb-1">{{ $totalSubjects ?? 0 }}</h6>
                                <small class="text-muted">Total Subjects</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow border-0">
                <div class="card-header bg-light">
                    <h5 class="mb-0 text-gray-800">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('teacher.export-students') }}" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-file-export me-2"></i> Export Student List
                        </a>
                        <a href="{{ route('teacher.reports') }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-chart-bar me-2"></i> View All Reports
                        </a>

                    </div>
                    

        </div>
    </div>
</div>

<!-- Enhanced Custom CSS -->
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
        --info-gradient: linear-gradient(135deg, #3498db 0%, #85c1e9 100%);
        --warning-gradient: linear-gradient(135deg, #f39c12 0%, #f7dc6f 100%);
        --danger-gradient: linear-gradient(135deg, #e74c3c 0%, #f1948a 100%);
    }

    .bg-gradient-success {
        background: var(--success-gradient) !important;
    }

    .hover-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .profile-card:hover .icon-circle {
        background: var(--info-gradient) !important;
    }

    .students-card:hover .icon-circle {
        background: var(--primary-gradient) !important;
    }

    .reports-card:hover .icon-circle {
        background: var(--warning-gradient) !important;
    }

    .security-card:hover .icon-circle {
        background: var(--danger-gradient) !important;
    }

    .bg-primary-soft {
        background-color: rgba(13, 110, 253, 0.1) !important;
    }

    .bg-warning-soft {
        background-color: rgba(255, 193, 7, 0.1) !important;
    }

    .activity-feed {
        max-height: 200px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .activity-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        font-size: 12px;
    }

    .activity-content {
        flex: 1;
    }

    .card {
        border-radius: 12px;
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }

    .btn {
        border-radius: 8px;
    }

    .input-group .form-control {
        border-radius: 0 8px 8px 0;
    }

    .input-group-text {
        border-radius: 8px 0 0 8px;
        border-right: none;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .dropdown-menu {
        border-radius: 8px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    @media (max-width: 768px) {
        .icon-circle {
            width: 40px;
            height: 40px;
        }
        
        .hover-card:hover {
            transform: translateY(-4px);
        }
    }
</style>

<!-- Enhanced JavaScript for Sorting and Filtering -->
<script>
function sortStudents(sortType) {
    const currentUrl = new URL(window.location);
    currentUrl.searchParams.set('sort', sortType);
    window.location.href = currentUrl.toString();
}

function filterStudents(filterType) {
    const currentUrl = new URL(window.location);
    if (filterType === 'all') {
        currentUrl.searchParams.delete('filter');
    } else {
        currentUrl.searchParams.set('filter', filterType);
    }
    window.location.href = currentUrl.toString();
}

function exportStudentList() {
    window.location.href = "{{ route('teacher.export-students') }}";
}

// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('studentSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value;
                const currentUrl = new URL(window.location);
                currentUrl.pathname = "{{ route('teacher.students') }}";
                if (searchTerm) {
                    currentUrl.searchParams.set('search', searchTerm);
                } else {
                    currentUrl.searchParams.delete('search');
                }
                window.location.href = currentUrl.toString();
            }
        });
    }
});
</script>

@endsection