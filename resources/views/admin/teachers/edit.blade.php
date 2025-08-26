@extends('layouts.app')
@section('title', 'Edit Teacher')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-edit me-2 text-primary"></i>
                Edit Teacher
            </h1>
            <p class="text-muted mb-0">Update the details of this teacher profile</p>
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
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex align-items-center">
                        <div class="avatar-circle text-primary me-3">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Edit Teacher Information</h5>
                            <small class="opacity-75">Modify the teacher’s details below</small>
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

                    {{-- Edit Teacher Form --}}
                    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" id="teacherForm">
                        @csrf
                        @method('PUT')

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
                                               value="{{ old('name', $teacher->name) }}"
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
                                               value="{{ old('teacher_id', $teacher->teacher_id) }}"
                                               required>
                                        <label for="teacher_id">
                                            <i class="fas fa-id-card text-muted me-2"></i>Teacher ID *
                                        </label>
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
                                               value="{{ old('email', $teacher->email) }}"
                                               required>
                                        <label for="email">
                                            <i class="fas fa-envelope text-muted me-2"></i>Email Address *
                                        </label>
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
                                               value="{{ old('phone', $teacher->phone) }}">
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
                                                  required>{{ old('address', $teacher->address) }}</textarea>
                                        <label for="address">
                                            <i class="fas fa-map-marker-alt text-muted me-2"></i>Address *
                                        </label>
                                        @error('address')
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
                                               value="{{ old('qualification', $teacher->qualification) }}"
                                               required>
                                        <label for="qualification">
                                            <i class="fas fa-certificate text-muted me-2"></i>Qualification *
                                        </label>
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
                                               value="{{ old('experience', $teacher->experience) }}"
                                               min="0" max="50">
                                        <label for="experience">
                                            <i class="fas fa-award text-muted me-2"></i>Experience (Years)
                                        </label>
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
                                                <option value="{{ $course->id }}" {{ old('course_id', $teacher->course_id) == $course->id ? 'selected' : '' }}>
                                                    {{ $course->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="course_id">
                                            <i class="fas fa-book text-muted me-2"></i>Assign Course *
                                        </label>
                                        @error('course_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
                                            class="btn btn-primary btn-lg px-4 shadow-sm">
                                        <i class="fas fa-save me-2"></i>Update Teacher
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

@endsection
