@extends('layouts.app')
@section('title', 'Teacher Details')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none">
                                <i class="fas fa-chalkboard-teacher me-1"></i>Teachers
                            </a>
                        </li>
                        <li class="breadcrumb-item active">{{ $teacher->name }}</li>
                    </ol>
                </nav>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-user-tie me-2 text-primary"></i>
                    Teacher Details
                </h1>
                <p class="text-muted mb-0">View and manage teacher information</p>
            </div>
            <div>
                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-warning shadow-sm me-2">
                    <i class="fas fa-edit me-2"></i>Edit Teacher
                </a>
                <button type="button" class="btn btn-danger shadow-sm" onclick="deleteTeacher({{ $teacher->id }})">
                    <i class="fas fa-trash me-2"></i>Delete
                </button>
            </div>
        </div>

        <div class="row">
            <!-- Teacher Profile Card -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-gradient-primary text-white border-0">
                        <h5 class="mb-0">
                            <i class="fas fa-user me-2"></i>Teacher Profile
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <!-- Avatar -->
                        <div class="avatar-xl mx-auto mb-3">
                            {{ strtoupper(substr($teacher->name, 0, 2)) }}
                        </div>

                        <h4 class="mb-1 text-dark">{{ $teacher->name }}</h4>
                        <p class="text-muted mb-3">
                            <i class="fas fa-id-card me-1"></i>
                            {{ $teacher->teacher_id }}
                        </p>

                        <!-- Quick Stats -->
                        <div class="row mt-4 text-center">
                            <div class="col-6">
                                <div class="border-end">
                                    <h5 class="text-primary mb-0">
                                        {{ $teacher->experience ?? '0' }}
                                    </h5> 
                                    <small class="text-muted">Years Experience</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <h5 class="text-info mb-0">
                                    {{ $teacher->created_at ? $teacher->created_at->diffForHumans() : 'N/A' }}
                                </h5>
                                <small class="text-muted">Joined</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teacher Information -->
            <div class="col-lg-8">
                <!-- Personal Information -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0 text-dark">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Personal Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted">Full Name</label>
                                <div class="info-box">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    {{ $teacher->name }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted">Email Address</label>
                                <div class="info-box">
                                    <i class="fas fa-envelope text-info me-2"></i>
                                    <a href="mailto:{{ $teacher->email }}" class="text-decoration-none">
                                        {{ $teacher->email }}
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted">Phone Number</label>
                                <div class="info-box">
                                    <i class="fas fa-phone text-success me-2"></i>
                                    {{ $teacher->phone ?? 'Not provided' }}
                                </div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold text-muted">Address</label>
                                <div class="info-box">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    {{ $teacher->address ?? 'Not provided' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0 text-dark">
                            <i class="fas fa-briefcase me-2 text-primary"></i>Professional Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted">Qualification</label>
                                <div class="info-box">
                                    <i class="fas fa-certificate text-warning me-2"></i>
                                    {{ $teacher->qualification }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold text-muted">Assigned Course</label>
                                <div class="info-box">
                                    @if($teacher->course)
                                        <i class="fas fa-book text-info me-2"></i>
                                        <span class="badge bg-info text-dark px-3 py-2">
                                            {{ $teacher->course->name }}
                                        </span>
                                    @else
                                        <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            Not Assigned
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center">
                        <h6 class="mb-3 text-muted">Quick Actions</h6>
                        <div class="btn-group-responsive">
                            <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-arrow-left me-2"></i>Back to Teachers List
                            </a>
                            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-warning me-2">
                                <i class="fas fa-edit me-2"></i>Edit Information
                            </a>
                            <button type="button" class="btn btn-info me-2" onclick="printProfile()">
                                <i class="fas fa-print me-2"></i>Print Profile
                            </button>
                            <button type="button" class="btn btn-danger" onclick="deleteTeacher({{ $teacher->id }})">
                                <i class="fas fa-trash me-2"></i>Delete Teacher
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-times text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="text-center mb-3">Are you sure you want to delete this teacher?</h6>
                    <div class="alert alert-warning">
                        <strong>{{ $teacher->name }}</strong> ({{ $teacher->teacher_id }})
                    </div>
                    <p class="text-muted text-center">This action cannot be undone. All teacher data will be permanently deleted.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <form id="deleteForm" action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Delete Teacher
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('styles')
    <style>
        .avatar-xl {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .info-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
            min-height: 48px;
            display: flex;
            align-items: center;
        }

        .info-box:hover {
            background: #e9ecef;
            border-color: #dee2e6;
            transform: translateY(-1px);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .btn-group-responsive {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .btn-group-responsive {
                flex-direction: column;
                align-items: center;
            }

            .btn-group-responsive .btn {
                width: 200px;
                margin: 2px 0;
            }
        }

        .card {
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Delete teacher function
        function deleteTeacher(teacherId) {
            $('#deleteModal').modal('show');
        }

        // Print profile function
        function printProfile() {
            window.print();
        }

        // Handle delete form submission
        $('#deleteForm').on('submit', function (e) {
            const deleteBtn = $(this).find('button[type="submit"]');
            deleteBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Deleting...');
            deleteBtn.prop('disabled', true);
        });

        // Animation on page load
        $(document).ready(function () {
            $('.card').each(function (index) {
                $(this).css('opacity', '0').css('transform', 'translateY(20px)');
                $(this).delay(index * 100).animate({ opacity: 1 }, 500).css('transform', 'translateY(0)');
            });
        });
    </script>
@endsection
