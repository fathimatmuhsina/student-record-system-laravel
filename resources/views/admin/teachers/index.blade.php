@extends('layouts.app')
@section('title', 'Teachers Management')

@section('content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-chalkboard-teacher me-2 text-primary"></i>
                Teachers Management
            </h1>
            <p class="text-muted mb-0">Manage and organize teaching staff</p>
        </div>
        <div>
            <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-2"></i>Add New Teacher
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2 text-success"></i>
                <strong>{{ session('success') }}</strong>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <!-- Total Teachers -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100 fade-in">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Teachers</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">{{ $teachers->total() ?? $teachers->count() }}</div>
                    </div>
                    <i class="fas fa-chalkboard-teacher text-primary fs-1"></i>
                </div>
            </div>
        </div>

        <!-- New This Month -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100 fade-in">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">New This Month</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $teachers->where('created_at', '>=', now()->startOfMonth())->count() ?? '0' }}
                        </div>
                    </div>
                    <i class="fas fa-user-plus text-info fs-1"></i>
                </div>
            </div>
        </div>

        <!-- Assigned to Courses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow-sm h-100 fade-in">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Assigned to Courses</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ $teachers->whereNotNull('course_id')->count() ?? '0' }}
                        </div>
                    </div>
                    <i class="fas fa-graduation-cap text-warning fs-1"></i>
                </div>
            </div>
        </div>

        <!-- Average Experience -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100 fade-in">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Avg Experience</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">
                            {{ number_format($teachers->avg('experience') ?? 0, 1) }} Years
                        </div>
                    </div>
                    <i class="fas fa-award text-success fs-1"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card shadow-sm mb-4 fade-in">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="m-0 fw-bold text-dark">
                <i class="fas fa-search me-2 text-primary"></i> Search & Filter
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.teachers.index') }}">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Teachers</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" id="search" name="search"
                                placeholder="Name, email, teacher ID..." value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Course Filter -->
                    <div class="col-md-3">
                        <label for="course" class="form-label">Course</label>
                        <select class="form-select" id="course" name="course">
                            <option value="">All Courses</option>
                            @foreach($courses ?? [] as $course)
                                <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Experience Filter -->
                    <div class="col-md-3">
                        <label for="experience" class="form-label">Experience</label>
                        <select class="form-select" id="experience" name="experience">
                            <option value="">All Experience</option>
                            <option value="0-2" {{ request('experience') == '0-2' ? 'selected' : '' }}>0-2 years</option>
                            <option value="3-5" {{ request('experience') == '3-5' ? 'selected' : '' }}>3-5 years</option>
                            <option value="6-10" {{ request('experience') == '6-10' ? 'selected' : '' }}>6-10 years</option>
                            <option value="10+" {{ request('experience') == '10+' ? 'selected' : '' }}>10+ years</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Teachers Table -->
    <div class="card shadow-sm fade-in">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="m-0 fw-bold text-dark">
                <i class="fas fa-table me-2 text-primary"></i> Teachers Directory
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th><input class="form-check-input" type="checkbox" id="selectAll"></th>
                            <th>Teacher Info</th>
                            <th>Contact</th>
                            <th>Course & Qualification</th>
                            <th>Experience</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                            <tr class="align-middle">
                                <!-- Select -->
                                <td>
                                    <input class="form-check-input" type="checkbox" value="{{ $teacher->id }}">
                                </td>

                                <!-- Teacher Info -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white me-3">
                                            {{ strtoupper(substr($teacher->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $teacher->name }}</div>
                                            <small class="text-muted">
                                                <i class="fas fa-id-card me-1"></i>
                                                {{ $teacher->teacher_id }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <!-- Contact -->
                                <td>
                                    <div>
                                        <div class="text-dark">
                                            <i class="fas fa-envelope me-1 text-muted"></i> {{ $teacher->email }}
                                        </div>
                                        @if($teacher->address)
                                            <small class="text-muted">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                {{ Str::limit($teacher->address, 30) }}
                                            </small>
                                        @endif
                                    </div>
                                </td>

                                <!-- Course & Qualification -->
                                <td>
                                    <div>
                                        @if($teacher->course)
                                            <span class="badge bg-info text-dark mb-1">
                                                <i class="fas fa-book me-1"></i>{{ $teacher->course->name }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary mb-1">
                                                <i class="fas fa-minus me-1"></i> Not Assigned
                                            </span>
                                        @endif
                                        <br>
                                        <span class="badge bg-success text-dark">
                                            <i class="fas fa-graduation-cap me-1"></i>{{ $teacher->qualification }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Experience -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="progress me-2" style="width: 60px; height: 8px;">
                                            <div class="progress-bar bg-warning" role="progressbar" 
                                                 style="width: {{ min(($teacher->experience / 20) * 100, 100) }}%"></div>
                                        </div>
                                        <span class="fw-semibold text-dark">{{ $teacher->experience }}y</span>
                                    </div>
                                    <small class="text-muted">
                                        @if($teacher->experience <= 2)
                                            Junior
                                        @elseif($teacher->experience <= 5)
                                            Mid-level
                                        @elseif($teacher->experience <= 10)
                                            Senior
                                        @else
                                            Expert
                                        @endif
                                    </small>
                                </td>

                                <!-- Status -->
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Active
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="btn btn-outline-info btn-sm" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" title="Delete"
                                            onclick="showDeleteModal({{ $teacher->id }}, '{{ addslashes($teacher->name) }}', '{{ $teacher->teacher_id }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-chalkboard-teacher fa-3x mb-3 opacity-50"></i>
                                    <h5>No Teachers Found</h5>
                                    <p class="text-muted">There are no teachers in the system yet.</p>
                                    <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Add First Teacher
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                
            </div>
        </div>

        <!-- Pagination -->
        @if(method_exists($teachers, 'links'))
        <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Showing {{ $teachers->firstItem() ?? 0 }} to {{ $teachers->lastItem() ?? 0 }} of {{ $teachers->total() ?? 0 }} results
            </small>
            <div>
                {{ $teachers->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-0 text-center" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); padding: 2rem 1.5rem 1rem;">
                <div class="w-100">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" 
                         style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                        <i class="fas fa-exclamation-triangle text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="modal-title text-white fw-bold mb-0" id="deleteConfirmModalLabel">
                        Delete Teacher Record
                    </h4>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body px-4 py-4">
                <div class="text-center mb-4">
                    <h5 class="text-dark mb-3">Are you sure you want to delete this teacher?</h5>
                    
                    <!-- Teacher Info Card -->
                    <div class="card border-0 bg-light mb-4" style="border-radius: 15px;">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <div class="avatar-circle bg-danger text-white me-3" id="teacherAvatar">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                                <div class="text-start">
                                    <div class="fw-bold text-dark" id="teacherName">
                                        <!-- Will be populated by JavaScript -->
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-id-card me-1"></i>
                                        <span id="teacherTeacherID"></span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning border-0" style="border-radius: 12px; background: rgba(255, 193, 7, 0.1);">
                        <i class="fas fa-info-circle text-warning me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone. All teacher data will be permanently removed.
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-0 px-4 pb-4">
                <div class="w-100 d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-secondary btn-lg px-4" 
                            data-bs-dismiss="modal"
                            style="border-radius: 12px;">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-lg text-white px-4" 
                            id="confirmDeleteBtn"
                            style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); 
                                   border: none; 
                                   border-radius: 12px;
                                   box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);">
                        <i class="fas fa-trash me-2"></i>Delete Teacher
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-0 text-center" style="background: linear-gradient(135deg, #28a745, #20c997); padding: 2rem 1.5rem 1rem;">
                <div class="w-100">
                    <!-- Success Icon with Animation -->
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 success-checkmark" 
                         style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                        <i class="fas fa-check text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h4 class="modal-title text-white fw-bold mb-0" id="successModalLabel">
                        Teacher Deleted Successfully
                    </h4>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body px-4 py-4">
                <div class="text-center">
                    <h5 class="text-dark mb-3">The teacher record has been permanently removed</h5>
                    
                    <div class="alert alert-success border-0" style="border-radius: 12px; background: rgba(40, 167, 69, 0.1);">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        The teacher data has been successfully deleted from the system.
                    </div>

                    <p class="text-muted mb-0">
                        <i class="fas fa-info-circle me-1"></i>
                        The page will refresh automatically to show updated records.
                    </p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-0 px-4 pb-4">
                <div class="w-100 d-flex justify-content-center">
                    <button type="button" class="btn btn-lg text-white px-5" 
                            data-bs-dismiss="modal"
                            style="background: linear-gradient(135deg, #28a745, #20c997); 
                                   border: none; 
                                   border-radius: 12px;
                                   box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);">
                        <i class="fas fa-thumbs-up me-2"></i>Got It
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                <h6 class="text-dark mb-0">Deleting Teacher...</h6>
                <small class="text-muted">Please wait while we process your request</small>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Styles -->
<style>
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Modal Animations */
    .modal.fade .modal-dialog {
        transform: scale(0.8) translateY(-30px);
        transition: all 0.3s ease;
    }

    .modal.show .modal-dialog {
        transform: scale(1) translateY(0);
    }

    /* Success Checkmark Animation */
    .success-checkmark {
        animation: successPulse 1s ease-in-out;
    }

    @keyframes successPulse {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Button Hover Effects */
    .btn:hover {
        transform: translateY(-1px);
        transition: all 0.3s ease;
    }

    /* Modal Backdrop */
    .modal-backdrop {
        background: rgba(0, 0, 0, 0.7);
        backdrop-filter: blur(5px);
    }

    /* Progress Bar Styling */
    .progress {
        border-radius: 10px;
        background-color: rgba(0, 0, 0, 0.1);
    }

    .progress-bar {
        border-radius: 10px;
    }

    /* Table Hover Effects */
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        transform: scale(1.002);
        transition: all 0.2s ease;
    }

    /* Badge Styling */
    .badge {
        font-weight: 500;
        border-radius: 8px;
        padding: 0.375rem 0.75rem;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        border: none;
    }

    /* Loading Spinner */
    .spinner-border {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Custom Scrollbar */
    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #dee2e6;
        border-radius: 4px;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #adb5bd;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .avatar-circle {
            width: 35px;
            height: 35px;
            font-size: 12px;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .progress {
            width: 40px !important;
            height: 6px !important;
        }
    }
</style>

<script>
    let currentTeacherId = null;

    function showDeleteModal(teacherId, teacherName, teacherTeacherID) {
        currentTeacherId = teacherId;
        
        // Populate modal with teacher information
        document.getElementById('teacherName').textContent = teacherName;
        document.getElementById('teacherTeacherID').textContent = teacherTeacherID;
        document.getElementById('teacherAvatar').textContent = teacherName.substring(0, 2).toUpperCase();
        
        // Show the modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        deleteModal.show();
    }

    // Handle delete confirmation
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (currentTeacherId) {
            // Hide confirmation modal
            const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
            deleteModal.hide();
            
            // Show loading modal
            const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
            loadingModal.show();
            
            // Create and submit form
            let form = document.createElement("form");
            form.action = `/admin/teachers/${currentTeacherId}`;
            form.method = "POST";

            // Add CSRF token
            let csrf = document.createElement("input");
            csrf.type = "hidden";
            csrf.name = "_token";
            csrf.value = "{{ csrf_token() }}";
            form.appendChild(csrf);

            // Add DELETE method
            let method = document.createElement("input");
            method.type = "hidden";
            method.name = "_method";
            method.value = "DELETE";
            form.appendChild(method);

            document.body.appendChild(form);
            
            // Simulate form submission with delay for better UX
            setTimeout(function() {
                form.submit();
            }, 1000);
        }
    });

    // Select All functionality
    document.getElementById('selectAll').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Auto-hide success alert after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(function() {
                successAlert.classList.remove('show');
                setTimeout(function() {
                    successAlert.remove();
                }, 500);
            }, 5000);
        }
    });

    // Check if we need to show success modal (you can trigger this from your controller)
    @if(session('deleted'))
        document.addEventListener('DOMContentLoaded', function() {
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
            
            // Auto-hide after 3 seconds
            setTimeout(function() {
                successModal.hide();
            }, 3000);
        });
    @endif
</script>

@endsection