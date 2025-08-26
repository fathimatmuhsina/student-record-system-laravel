@extends('layouts.app')
@section('title', 'Courses Management')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book me-2 text-warning"></i>
                    Courses Management
                </h1>
                <p class="text-muted mb-0">Manage and organize academic courses</p>
            </div>
            <div>
                <a href="{{ route('admin.courses.create') }}" class="btn btn-warning shadow-sm">
                    <i class="fas fa-plus me-2"></i>Add New Course
                </a>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 text-success"></i>
                    <strong>{{ session('success') }}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                    <strong>{{ session('error') }}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="row mb-4">
            <!-- Total Courses -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-warning border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Total Courses</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $courses->total() }}</div>
                        </div>
                        <i class="fas fa-book text-warning fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Active Courses -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-success border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Active Courses</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ count($courses) }}</div>
                        </div>
                        <i class="fas fa-graduation-cap text-success fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Recently Added -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-info border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">This Month</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ collect($courses)->where('created_at', '>=', now()->startOfMonth())->count() }}
                            </div>
                        </div>
                        <i class="fas fa-plus-circle text-info fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card shadow-sm mb-4 fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-search me-2 text-warning"></i> Search & Filter
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.courses.index') }}">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-6">
                            <label for="search" class="form-label">Search Courses</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search"
                                    placeholder="Course name..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Date Filter -->
                        <div class="col-md-4">
                            <label for="date_filter" class="form-label">Created</label>
                            <select class="form-select" id="date_filter" name="date_filter">
                                <option value="">All Time</option>
                                <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
                                <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week
                                </option>
                                <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month
                                </option>
                            </select>
                        </div>

                        <!-- Filter Button -->
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Courses Table -->
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-table me-2 text-warning"></i> Courses Directory
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Course Name</th>
                                <th>Created Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr class="align-middle">
                                    <td>
                                        <span class="badge bg-primary">{{ $course->id }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $course->name }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt me-2 text-muted"></i>
                                            <span class="text-muted">{{ $course->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.courses.edit', $course->id) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete"
                                                onclick="showDeleteModal({{ $course->id }}, '{{ addslashes($course->name) }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-book fa-3x mb-3 opacity-50"></i>
                                        <h5>No Courses Found</h5>
                                        <p class="text-muted">There are no courses in the system yet.</p>
                                        <a href="{{ route('admin.courses.create') }}" class="btn btn-warning">
                                            <i class="fas fa-plus me-2"></i>Add First Course
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }} of {{ $courses->total() }}
                            courses
                        </small>
                        <div>
                            {{ $courses->links('pagination::bootstrap-5') }}
                        </div>
                    </div>

                </div>
            </div>

            <!-- Pagination (if you implement it later) -->
            {{--
            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Showing {{ count($courses) }} courses
                </small>
            </div>
            --}}
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 text-center bg-danger text-white">
                    <h5 class="modal-title fw-bold w-100">
                        <i class="fas fa-exclamation-triangle me-2"></i>Delete Course
                    </h5>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-trash text-danger" style="font-size: 4rem;"></i>
                    </div>
                    <h4 class="text-danger mb-3">Are you sure?</h4>
                    <p class="mb-2">You are about to delete the course:</p>
                    <p class="mb-3"><strong id="courseNameToDelete" class="text-danger fs-5"></strong></p>
                    <div class="alert alert-warning border-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone!
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary me-2" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Yes, Delete Course
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize tooltips if needed
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Fade-in animation for cards
            const cards = document.querySelectorAll('.fade-in');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.3s ease';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });

        // Delete confirmation function
        function showDeleteModal(courseId, courseName) {
            document.getElementById('courseNameToDelete').textContent = courseName;
            document.getElementById('deleteForm').action = `/admin/courses/${courseId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        }

        // Enhanced table row hover effects
        document.querySelectorAll('.table-hover tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function () {
                this.style.transform = 'scale(1.001)';
                this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                this.style.transition = 'all 0.2s ease';
            });

            row.addEventListener('mouseleave', function () {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    </script>

    <style>
        /* Custom Styling */
        .text-gray-800 {
            color: #5a5c69 !important;
        }

        .border-start {
            border-left-width: 0.25rem !important;
        }

        .border-4 {
            border-width: 4px !important;
        }

        .text-xs {
            font-size: 0.7rem;
        }

        .fs-1 {
            font-size: 2.5rem !important;
        }

        /* Card animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
        }

        .fade-in.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* Enhanced card styling */
        .card {
            border-radius: 15px !important;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.2) !important;
        }

        /* Button enhancements */
        .btn {
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-group .btn {
            margin: 0 1px;
        }

        /* Table styling */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02) !important;
        }

        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        /* Badge styling */
        .badge {
            font-size: 0.75rem;
            padding: 0.5em 0.75em;
            border-radius: 10px;
        }

        /* Modal styling */
        .modal-content {
            border-radius: 20px !important;
            border: none;
        }

        /* Alert styling */
        .alert {
            border-radius: 15px !important;
            border: none;
        }

        /* Input group styling */
        .input-group .form-control,
        .input-group .input-group-text {
            border-radius: 10px;
        }

        .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        /* Stats card hover effect */
        .card.border-start:hover {
            border-left-width: 6px !important;
            transition: all 0.3s ease;
        }

        /* Enhanced empty state */
        .opacity-50 {
            opacity: 0.5;
        }

        /* Responsive improvements */
        @media (max-width: 768px) {
            .card-body .row {
                text-align: center;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                margin: 1px 0;
                border-radius: 10px !important;
            }
        }
    </style>
@endsection