@extends('layouts.app')
@section('title', 'Students Management')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-users me-2 text-primary"></i>
                    Students Management
                </h1>
                <p class="text-muted mb-0">Manage and organize student records</p>
            </div>
            <div>
                <a href="{{ route('admin.students.create') }}" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus me-2"></i>Add New Student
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
            <!-- Total Students -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-primary border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Students</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $totalStudents }}</div>
                            </div>
                        <i class="fas fa-users text-primary fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- New This Month -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-info border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $newThisMonth }}</div>
                           
                        </div>
                        <i class="fas fa-user-plus text-info fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Courses Enrolled -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-warning border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $enrolledCourses }}</div>
                           
                        </div>
                        <i class="fas fa-graduation-cap text-warning fs-1"></i>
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
                <form method="GET" action="{{ route('admin.students.index') }}">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search Students</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search"
                                    placeholder="Name, email, admission no..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Course Filter -->
                        <div class="col-md-3">
                            <label for="course" class="form-label">Course</label>
                            <select class="form-select" id="course" name="course">
                                <option value="">All</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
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

        <!-- Students Table -->
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-table me-2 text-primary"></i> Students Directory
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th><input class="form-check-input" type="checkbox" id="selectAll"></th>
                                <th>Student Info</th>
                                <th>Contact</th>
                                <th>Course</th>
                                <th>Guardian</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr class="align-middle">
                                    <!-- Select -->
                                    <td>
                                        <input class="form-check-input" type="checkbox" value="{{ $student->id }}">
                                    </td>

                                    <!-- Student Info -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-primary text-white me-3">
                                                {{ strtoupper(substr($student->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $student->name }}</div>
                                                <small class="text-muted">
                                                    <i class="fas fa-id-card me-1"></i>
                                                    {{ $student->admission_number }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Contact -->
                                    <td>
                                        <div>
                                            <div class="text-dark">
                                                <i class="fas fa-envelope me-1 text-muted"></i> {{ $student->email }}
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-phone me-1"></i> {{ $student->mobile_number }}
                                            </small>
                                            @if($student->address)
                                                <br><small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    {{ Str::limit($student->address, 30) }}
                                                </small>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Course -->
                                    <td>
                                        @if($student->course)
                                            <span class="badge bg-info text-dark">
                                                <i class="fas fa-book me-1"></i>{{ $student->course->name }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-minus me-1"></i> Not Assigned
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Guardian -->
                                    <td>
                                        @if($student->guardian_name)
                                            <div>
                                                <div class="text-dark">{{ $student->guardian_name }}</div>
                                                <small class="text-muted">
                                                    <i class="fas fa-phone me-1"></i> {{ $student->guardian_phone }}
                                                </small>
                                            </div>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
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
                                            <a href="{{ route('admin.students.show', $student->id) }}"
                                                class="btn btn-outline-info btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.students.edit', $student->id) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete"
                                                onclick="showDeleteModal({{ $student->id }}, '{{ addslashes($student->name) }}', '{{ $student->admission_number }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                                        <h5>No Students Found</h5>
                                        <p class="text-muted">There are no students in the system yet.</p>
                                        <a href="{{ route('admin.students.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Add First Student
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(method_exists($students, 'links'))
                <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of
                        {{ $students->total() ?? 0 }} results
                    </small>
                    <div>
                        {{ $students->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Modal Header -->
                <div class="modal-header border-0 text-center"
                    style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); padding: 2rem 1.5rem 1rem;">
                    <div class="w-100">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                            style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                            <i class="fas fa-exclamation-triangle text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="modal-title text-white fw-bold mb-0" id="deleteConfirmModalLabel">
                            Delete Student Record
                        </h4>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="modal-body px-4 py-4">
                    <div class="text-center mb-4">
                        <h5 class="text-dark mb-3">Are you sure you want to delete this student?</h5>

                        <!-- Student Info Card -->
                        <div class="card border-0 bg-light mb-4" style="border-radius: 15px;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="avatar-circle bg-danger text-white me-3" id="studentAvatar">
                                        <!-- Will be populated by JavaScript -->
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold text-dark" id="studentName">
                                            <!-- Will be populated by JavaScript -->
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-id-card me-1"></i>
                                            <span id="studentAdmissionNumber"></span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-0"
                            style="border-radius: 12px; background: rgba(255, 193, 7, 0.1);">
                            <i class="fas fa-info-circle text-warning me-2"></i>
                            <strong>Warning:</strong> This action cannot be undone. All student data will be permanently
                            removed.
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 px-4 pb-4">
                    <div class="w-100 d-flex justify-content-center gap-3">
                        <button type="button" class="btn btn-outline-secondary btn-lg px-4" data-bs-dismiss="modal"
                            style="border-radius: 12px;">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="button" class="btn btn-lg text-white px-4" id="confirmDeleteBtn" style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); 
                                       border: none; 
                                       border-radius: 12px;
                                       box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);">
                            <i class="fas fa-trash me-2"></i>Delete Student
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
                <div class="modal-header border-0 text-center"
                    style="background: linear-gradient(135deg, #28a745, #20c997); padding: 2rem 1.5rem 1rem;">
                    <div class="w-100">
                        <!-- Success Icon with Animation -->
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3 success-checkmark"
                            style="width: 80px; height: 80px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                            <i class="fas fa-check text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h4 class="modal-title text-white fw-bold mb-0" id="successModalLabel">
                            Student Deleted Successfully
                        </h4>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="modal-body px-4 py-4">
                    <div class="text-center">
                        <h5 class="text-dark mb-3">The student record has been permanently removed</h5>

                        <div class="alert alert-success border-0"
                            style="border-radius: 12px; background: rgba(40, 167, 69, 0.1);">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            The student data has been successfully deleted from the system.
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
                        <button type="button" class="btn btn-lg text-white px-5" data-bs-dismiss="modal" style="background: linear-gradient(135deg, #28a745, #20c997); 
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
    <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-body text-center py-5">
                    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                    <h6 class="text-dark mb-0">Deleting Student...</h6>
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
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            0% {
                transform: scale(0);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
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

        /* Custom Scrollbar for Modal */
        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Loading Spinner */
        .spinner-border {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

    <script>
        let currentStudentId = null;

        function showDeleteModal(studentId, studentName, admissionNumber) {
            currentStudentId = studentId;

            // Populate modal with student information
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('studentAdmissionNumber').textContent = admissionNumber;
            document.getElementById('studentAvatar').textContent = studentName.substring(0, 2).toUpperCase();

            // Show the modal
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            deleteModal.show();
        }

        // Handle delete confirmation
        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (currentStudentId) {
                // Hide confirmation modal
                const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
                deleteModal.hide();

                // Show loading modal
                const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
                loadingModal.show();

                // Create and submit form
                let form = document.createElement("form");
                form.action = `/admin/students/${currentStudentId}`;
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
                setTimeout(function () {
                    form.submit();
                }, 1000);
            }
        });

        // Auto-hide success alert after 5 seconds
        document.addEventListener('DOMContentLoaded', function () {
            const successAlert = document.querySelector('.alert-success');
            if (successAlert) {
                setTimeout(function () {
                    successAlert.classList.remove('show');
                    setTimeout(function () {
                        successAlert.remove();
                    }, 500);
                }, 5000);
            }
        });

        // Check if we need to show success modal (you can trigger this from your controller)
        @if(session('deleted'))
            document.addEventListener('DOMContentLoaded', function () {
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();

                // Auto-hide after 3 seconds
                setTimeout(function () {
                    successModal.hide();
                }, 3000);
            });
        @endif
    </script>

@endsection