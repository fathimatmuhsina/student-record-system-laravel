@extends('layouts.app')

@section('content')
    <div class="min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
        <div class="container py-5">
            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle me-3"
                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="fas fa-user-plus text-white" style="font-size: 1.2rem;"></i>
                        </div>
                        <div>
                            <h2 class="mb-0 fw-bold text-dark">Add New Student</h2>
                            <p class="text-muted mb-0">Create a new student record with all required information</p>
                        </div>
                    </div>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none"
                                    style="color: #28a745;">
                                    <i class="fas fa-home me-1"></i>Dashboard
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.students.index') }}" class="text-decoration-none"
                                    style="color: #28a745;">Students</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Add New Student</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 15px;">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-exclamation-triangle me-2" style="color: #dc3545;"></i>
                                <h6 class="mb-0 fw-bold">Please fix the following errors:</h6>
                            </div>
                            <ul class="mb-0 ps-4">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Main Form Card -->
                    <div class="card border-0 shadow-lg"
                        style="border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px);">
                        <div class="card-header border-0 text-center py-4"
                            style="background: linear-gradient(135deg, #28a745, #20c997); border-radius: 20px 20px 0 0;">
                            <h4 class="text-white mb-0 fw-bold">
                                <i class="fas fa-graduation-cap me-2"></i>
                                New Student Registration
                            </h4>
                            <p class="text-white-50 mb-0 mt-1">Fill in all required fields to register a new student</p>
                        </div>

                        <div class="card-body p-5">
                            <form action="{{ route('admin.students.store') }}" method="POST">
                                @csrf

                                <div class="row">
                                    <!-- Personal Information Section -->
                                    <div class="col-12 mb-4">
                                        <h5 class="text-dark fw-bold mb-3">
                                            <i class="fas fa-user text-primary me-2"></i>
                                            Personal Information
                                        </h5>
                                        <hr class="mb-4" style="border-top: 2px solid #28a745; width: 50px;">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="admission_number" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-id-card me-1 text-muted"></i>
                                            Admission Number
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="admission_number" id="admission_number"
                                            class="form-control form-control-lg @error('admission_number') is-invalid @enderror"
                                            value="{{ old('admission_number') }}" required
                                            placeholder="Enter admission number"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('admission_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="name" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-user me-1 text-muted"></i>
                                            Full Name
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="name" id="name"
                                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" required placeholder="Enter full name"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="email" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-envelope me-1 text-muted"></i>
                                            Email Address
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" name="email" id="email"
                                            class="form-control form-control-lg @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" required placeholder="Enter email address"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="dob" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-calendar-alt me-1 text-muted"></i>
                                            Date of Birth
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="dob" id="dob"
                                            class="form-control form-control-lg @error('dob') is-invalid @enderror"
                                            value="{{ old('dob') }}" required
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('dob')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-12 mb-4">
                                        <label for="address" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-map-marker-alt me-1 text-muted"></i>
                                            Address
                                        </label>
                                        <textarea name="address" id="address"
                                            class="form-control @error('address') is-invalid @enderror" rows="3"
                                            placeholder="Enter complete address"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">{{ old('address') }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Academic Information Section -->
                                    <div class="col-12 mb-4 mt-3">
                                        <h5 class="text-dark fw-bold mb-3">
                                            <i class="fas fa-book text-success me-2"></i>
                                            Academic Information
                                        </h5>
                                        <hr class="mb-4" style="border-top: 2px solid #20c997; width: 50px;">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="course_id" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-graduation-cap me-1 text-muted"></i>
                                            Select Course
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="course_id" id="course_id"
                                            class="form-select form-select-lg @error('course_id') is-invalid @enderror"
                                            required
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                            <option value="">-- Select Course --</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                    {{ $course->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="mobile_number" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-mobile-alt me-1 text-muted"></i>
                                            Mobile Number
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="mobile_number" id="mobile_number"
                                            class="form-control form-control-lg @error('mobile_number') is-invalid @enderror"
                                            value="{{ old('mobile_number') }}" required placeholder="Enter mobile number"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('mobile_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Guardian Information Section -->
                                    <div class="col-12 mb-4 mt-3">
                                        <h5 class="text-dark fw-bold mb-3">
                                            <i class="fas fa-users text-info me-2"></i>
                                            Guardian Information
                                        </h5>
                                        <hr class="mb-4" style="border-top: 2px solid #17a2b8; width: 50px;">
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="guardian_name" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-user-friends me-1 text-muted"></i>
                                            Guardian Name
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="guardian_name" id="guardian_name"
                                            class="form-control form-control-lg @error('guardian_name') is-invalid @enderror"
                                            value="{{ old('guardian_name') }}" required placeholder="Enter guardian name"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('guardian_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="guardian_phone" class="form-label fw-semibold text-dark">
                                            <i class="fas fa-phone me-1 text-muted"></i>
                                            Guardian Phone
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="guardian_phone" id="guardian_phone"
                                            class="form-control form-control-lg @error('guardian_phone') is-invalid @enderror"
                                            value="{{ old('guardian_phone') }}" required placeholder="Enter guardian phone"
                                            style="border-radius: 12px; border: 2px solid #e9ecef; transition: all 0.3s ease;">
                                        @error('guardian_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Required Fields Notice -->
                                <div class="alert alert-light border border-info"
                                    style="border-radius: 12px; background: rgba(23, 162, 184, 0.05);">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-info-circle text-info me-2"></i>
                                        <small class="text-muted">
                                            <span class="text-danger">*</span> indicates required fields
                                        </small>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="{{ route('admin.students.index') }}"
                                                class="btn btn-outline-secondary btn-lg"
                                                style="border-radius: 12px; padding: 12px 30px; border-width: 2px;">
                                                <i class="fas fa-arrow-left me-2"></i>Cancel
                                            </a>

                                            <button type="submit" class="btn btn-lg text-white fw-bold" style="background: linear-gradient(135deg, #28a745, #20c997); 
                                                           border: none; 
                                                           border-radius: 12px; 
                                                           padding: 12px 40px; 
                                                           transition: all 0.3s ease;
                                                           box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);"
                                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(40, 167, 69, 0.6)';"
                                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(40, 167, 69, 0.4)';">
                                                <i class="fas fa-plus-circle me-2"></i>Save Student
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Quick Tips Card -->
                    <div class="card border-0 shadow-sm mt-4"
                        style="border-radius: 15px; background: rgba(255, 255, 255, 0.9);">
                        <div class="card-body p-4">
                            <h6 class="text-dark fw-bold mb-3">
                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                Quick Tips
                            </h6>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-check-circle text-success me-1"></i>
                                        Double-check email format before submitting
                                    </small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-check-circle text-success me-1"></i>
                                        Admission number should be unique
                                    </small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-check-circle text-success me-1"></i>
                                        Verify guardian contact information
                                    </small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-check-circle text-success me-1"></i>
                                        Select appropriate course for the student
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Enhanced form styling */
        .form-control:focus,
        .form-select:focus {
            border-color: #28a745 !important;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
        }

        .form-control,
        .form-select {
            transition: all 0.3s ease;
        }

        .form-control:hover,
        .form-select:hover {
            border-color: #28a745;
        }

        /* Card animations */
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        /* Section dividers with green theme */
        hr {
            border: none;
            height: 3px;
            background: linear-gradient(90deg, #28a745, transparent);
            margin: 0;
        }

        /* Breadcrumb styling */
        .breadcrumb {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            padding: 10px 15px;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            color: #28a745;
            font-weight: bold;
        }

        /* Alert styling */
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border-left: 4px solid #dc3545;
        }

        /* Required field asterisk */
        .text-danger {
            font-weight: bold;
        }

        /* Placeholder styling */
        .form-control::placeholder,
        .form-select option[value=""] {
            color: #6c757d;
            font-style: italic;
        }

        /* Tips card hover effect */
        .card:last-child:hover {
            transform: translateY(-1px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 2rem !important;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 1rem;
            }

            .btn-lg {
                width: 100%;
            }

            .col-md-6.mb-2 {
                margin-bottom: 0.5rem !important;
            }
        }
    </style>

    <!-- Font Awesome for icons (add to your layout if not already included) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection