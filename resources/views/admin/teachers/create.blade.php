@extends('layouts.app')
@section('title', 'Add New Teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-plus me-2 text-primary"></i>
                Add New Teacher
            </h1>
            <p class="text-muted mb-0">Create a new teacher profile and account</p>
        </div>
        <div>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Teachers
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <!-- Main Form Card -->
            <div class="card shadow-lg border-0 fade-in">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar-circle bg-white text-primary me-3">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Teacher Information</h5>
                            <small class="opacity-75">Fill in the details to create a new teacher profile</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 fade-in" style="border-radius: 12px;">
                            <div class="d-flex align-items-start">
                                <div class="alert-icon me-3">
                                    <i class="fas fa-exclamation-triangle fa-lg text-danger"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="alert-heading fw-bold mb-2">Please fix the following errors:</h6>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li class="mb-1">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Create Teacher Form --}}
                    <form action="{{ route('admin.teachers.store') }}" method="POST" id="teacherForm">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="form-section mb-5">
                            <div class="section-header mb-4">
                                <h6 class="fw-bold text-primary mb-1">
                                    <i class="fas fa-user me-2"></i>Personal Information
                                </h6>
                                <div class="section-divider"></div>
                            </div>

                            <div class="row g-4">
                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" 
                                               name="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               placeholder="Full Name"
                                               value="{{ old('name') }}" 
                                               required>
                                        <label for="name">
                                            <i class="fas fa-user text-muted me-2"></i>Full Name *
                                        </label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Teacher ID -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" 
                                               name="teacher_id" 
                                               class="form-control @error('teacher_id') is-invalid @enderror" 
                                               id="teacher_id" 
                                               placeholder="Teacher ID"
                                               value="{{ old('teacher_id') }}" 
                                               required>
                                        <label for="teacher_id">
                                            <i class="fas fa-id-card text-muted me-2"></i>Teacher ID *
                                        </label>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Unique identifier for the teacher
                                        </div>
                                        @error('teacher_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" 
                                               name="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               placeholder="Email Address"
                                               value="{{ old('email') }}" 
                                               required>
                                        <label for="email">
                                            <i class="fas fa-envelope text-muted me-2"></i>Email Address *
                                        </label>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            This will be used for login credentials
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" 
                                               name="phone" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" 
                                               placeholder="Phone Number"
                                               value="{{ old('phone') }}">
                                        <label for="phone">
                                            <i class="fas fa-phone text-muted me-2"></i>Phone Number
                                        </label>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea name="address" 
                                                  class="form-control @error('address') is-invalid @enderror" 
                                                  id="address" 
                                                  placeholder="Address"
                                                  style="height: 100px;"
                                                  required>{{ old('address') }}</textarea>
                                        <label for="address">
                                            <i class="fas fa-map-marker-alt text-muted me-2"></i>Address *
                                        </label>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                               

                                <!-- Joining Date -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" 
                                               name="joining_date" 
                                               class="form-control @error('joining_date') is-invalid @enderror" 
                                               id="joining_date" 
                                               value="{{ old('joining_date', date('Y-m-d')) }}">
                                        <label for="joining_date">
                                            <i class="fas fa-calendar-plus text-muted me-2"></i>Joining Date
                                        </label>
                                        @error('joining_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information Section -->
                        <div class="form-section mb-5">
                            <div class="section-header mb-4">
                                <h6 class="fw-bold text-primary mb-1">
                                    <i class="fas fa-graduation-cap me-2"></i>Professional Information
                                </h6>
                                <div class="section-divider"></div>
                            </div>

                            <div class="row g-4">
                                <!-- Qualification -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" 
                                               name="qualification" 
                                               class="form-control @error('qualification') is-invalid @enderror" 
                                               id="qualification" 
                                               placeholder="Qualification"
                                               value="{{ old('qualification') }}" 
                                               required>
                                        <label for="qualification">
                                            <i class="fas fa-certificate text-muted me-2"></i>Qualification *
                                        </label>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            e.g., M.Sc, Ph.D, B.Tech, MBA
                                        </div>
                                        @error('qualification')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Experience -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" 
                                               name="experience" 
                                               class="form-control @error('experience') is-invalid @enderror" 
                                               id="experience" 
                                               placeholder="Experience"
                                               value="{{ old('experience') }}"
                                               min="0" 
                                               max="50">
                                        <label for="experience">
                                            <i class="fas fa-award text-muted me-2"></i>Experience (Years)
                                        </label>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Total years of teaching experience
                                        </div>
                                        @error('experience')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Course Assignment -->
                                <div class="col-12">
                                    <div class="form-floating">
                                        <select name="course_id" 
                                                class="form-select @error('course_id') is-invalid @enderror" 
                                                id="course_id" 
                                                required>
                                            <option value="">-- Select Course --</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" 
                                                        {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                                    {{ $course->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="course_id">
                                            <i class="fas fa-book text-muted me-2"></i>Assign Course *
                                        </label>
                                        <div class="form-text">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Primary course assignment for this teacher
                                        </div>
                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information Section -->
                        <div class="form-section mb-5">
                            <div class="section-header mb-4">
                                <h6 class="fw-bold text-primary mb-1">
                                    <i class="fas fa-key me-2"></i>Account Information
                                </h6>
                                <div class="section-divider"></div>
                            </div>

                            <div class="alert alert-info border-0 shadow-sm" style="border-radius: 12px;">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle fa-lg text-info me-3"></i>
                                    <div>
                                        <h6 class="mb-1 fw-bold">Default Login Credentials</h6>
                                        <p class="mb-0">
                                            A user account will be automatically created with the email address provided above.
                                            The default password will be: <code class="bg-light text-dark px-2 py-1 rounded">Teacher@123</code>
                                        </p>
                                        <small class="text-muted">
                                            <i class="fas fa-shield-alt me-1"></i>
                                            The teacher should change this password after first login.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                                <div class="form-text text-muted">
                                    <i class="fas fa-asterisk text-danger me-1" style="font-size: 0.5rem;"></i>
                                    Required fields are marked with *
                                </div>
                                <div class="btn-group">
                                    <a href="{{ route('admin.teachers.index') }}" 
                                       class="btn btn-outline-secondary btn-lg px-4">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                    <button type="submit" 
                                            class="btn btn-primary btn-lg px-4 shadow-sm"
                                            id="submitBtn">
                                        <span class="btn-text">
                                            <i class="fas fa-user-plus me-2"></i>Create Teacher
                                        </span>
                                        <span class="btn-loading d-none">
                                            <div class="spinner-border spinner-border-sm me-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            Creating...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Styles -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-section {
        position: relative;
    }

    .section-header {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .section-divider {
        height: 2px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1px;
        margin-top: 0.5rem;
        width: 60px;
    }

    .form-floating > .form-control:focus,
    .form-floating > .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .form-floating > label {
        font-weight: 500;
        color: #6c757d;
    }

    .form-text {
        font-size: 0.875rem;
        margin-top: 0.5rem;
    }

    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }

    .alert {
        border-radius: 12px;
        border: none;
    }

    .alert-icon {
        flex-shrink: 0;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
    }

    .form-actions {
        margin-top: 2rem;
    }

    .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
    }

    .is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }

    /* Loading State */
    .btn-loading {
        pointer-events: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container-fluid {
            padding: 1rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .btn-group {
            flex-direction: column;
            width: 100%;
        }

        .btn-group .btn {
            margin-bottom: 0.5rem;
        }

        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: stretch;
        }

        .form-text {
            margin-bottom: 1rem;
        }
    }

    /* Focus States */
    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    /* Custom Select Styling */
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23667eea' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m1 6 7 7 7-7'/%3e%3c/svg%3e");
    }

    /* Enhanced Card Shadow */
    .card.shadow-lg {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('teacherForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');

        // Auto-generate Teacher ID based on name (optional)
        const nameInput = document.getElementById('name');
        const teacherIdInput = document.getElementById('teacher_id');

        nameInput.addEventListener('input', function() {
            if (!teacherIdInput.value) {
                const name = this.value.trim();
                if (name) {
                    // Generate simple teacher ID: First name + random number
                    const firstName = name.split(' ')[0].toLowerCase();
                    const randomNum = Math.floor(Math.random() * 999) + 100;
                    teacherIdInput.value = `${firstName}${randomNum}`;
                }
            }
        });

        // Form submission with loading state
        form.addEventListener('submit', function(e) {
            // Show loading state
            submitBtn.disabled = true;
            btnText.classList.add('d-none');
            btnLoading.classList.remove('d-none');

            // Optional: Add form validation
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                // Reset button state
                submitBtn.disabled = false;
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
                
                // Show error message
                const errorAlert = document.createElement('div');
                errorAlert.className = 'alert alert-danger border-0 shadow-sm mb-4 fade-in';
                errorAlert.style.borderRadius = '12px';
                errorAlert.innerHTML = `
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-lg text-danger me-3"></i>
                        <div>
                            <h6 class="mb-0 fw-bold">Please fill in all required fields</h6>
                        </div>
                    </div>
                `;
                
                // Insert error at top of form
                form.insertBefore(errorAlert, form.firstChild);
                
                // Remove error after 5 seconds
                setTimeout(() => {
                    errorAlert.remove();
                }, 5000);
            }
        });

        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });

            input.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // Email validation
        const emailInput = document.getElementById('email');
        emailInput.addEventListener('blur', function() {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailPattern.test(this.value)) {
                this.classList.add('is-invalid');
            } else if (this.value) {
                this.classList.remove('is-invalid');
            }
        });

        // Phone number formatting (optional)
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters
                let value = this.value.replace(/\D/g, '');
                // Format as needed (example: XXX-XXX-XXXX)
                if (value.length >= 6) {
                    value = value.replace(/(\d{3})(\d{3})(\d{4})/, '$1-$2-$3');
                } else if (value.length >= 3) {
                    value = value.replace(/(\d{3})(\d{3})/, '$1-$2');
                }
                this.value = value;
            });
        }
    });
</script>
@endsection