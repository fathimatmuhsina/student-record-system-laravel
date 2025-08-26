@extends('layouts.app')

@section('title', 'Edit Subject')

@section('content')
<div class="container-fluid">
    
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.subjects.index') }}" class="text-decoration-none">
                            <i class="fas fa-book me-1"></i>Subjects
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Subject</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2 text-success"></i>
                Edit Subject
            </h1>
            <p class="text-muted mb-0">Update subject details and assign to a course</p>
        </div>
        <div>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Subjects
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            
            <!-- Main Edit Card -->
            <div class="card shadow-sm border-0 fade-in">
                <div class="card-header bg-gradient-success text-white py-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-circle bg-white bg-opacity-20">
                                <i class="fas fa-pen text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="card-title mb-1 fw-bold">Update Subject Details</h5>
                            <p class="card-subtitle mb-0 text-white text-opacity-75">
                                Editing: <strong>{{ $subject->name }}</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    
                    {{-- Display validation errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 fade-in" style="border-radius: 15px;">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <i class="fas fa-exclamation-triangle text-danger fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="alert-heading fw-bold mb-2">Validation Errors</h6>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST" id="editSubjectForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Subject Name Field -->
                        <div class="form-floating mb-4">
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $subject->name) }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   placeholder="Enter subject name"
                                   required
                                   autocomplete="off">
                            <label for="name">
                                <i class="fas fa-book me-2 text-success"></i>Subject Name
                            </label>
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @else
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1 text-muted"></i>
                                    Enter a unique subject name (3-255 characters)
                                </div>
                            @enderror
                        </div>

                        <!-- Course Assignment -->
                        <div class="form-floating mb-4">
                            <select name="course_id" id="course_id" 
                                    class="form-select form-select-lg @error('course_id') is-invalid @enderror"
                                    required>
                                <option value="">-- Select Course --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" 
                                        {{ old('course_id', $subject->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                            <label for="course_id">
                                <i class="fas fa-graduation-cap me-2 text-success"></i>Assign to Course
                            </label>
                            @error('course_id')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @else
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1 text-muted"></i>
                                    Please select the course this subject belongs to
                                </div>
                            @enderror
                        </div>

                        <!-- Subject Statistics -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-card bg-light border-0 rounded-3 p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-calendar-alt text-info fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-uppercase fw-bold text-muted">Created</div>
                                            <div class="fw-bold">{{ $subject->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $subject->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card bg-light border-0 rounded-3 p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-clock text-secondary fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-uppercase fw-bold text-muted">Last Updated</div>
                                            <div class="fw-bold">{{ $subject->updated_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $subject->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                            <a href="{{ route('admin.subjects.index') }}" 
                               class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" 
                                    class="btn btn-success btn-lg px-4" 
                                    id="updateBtn">
                                <span class="btn-text">
                                    <i class="fas fa-save me-2"></i>Update Subject
                                </span>
                                <span class="btn-loading d-none">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    Updating...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Same animations, validation, and button loading logic as editCourse
    const elements = document.querySelectorAll('.fade-in');
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.4s ease';
        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 150);
    });

    const form = document.getElementById('editSubjectForm');
    const updateBtn = document.getElementById('updateBtn');
    const btnText = updateBtn.querySelector('.btn-text');
    const btnLoading = updateBtn.querySelector('.btn-loading');

    form.addEventListener('submit', function() {
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        updateBtn.disabled = true;
    });

    // Real-time validation for Subject Name
    const nameInput = document.getElementById('name');
    nameInput.addEventListener('input', function() {
        const value = this.value.trim();
        const formText = this.parentElement.querySelector('.form-text');
        
        if (value.length < 3) {
            this.classList.add('border-warning');
            this.classList.remove('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-warning"></i>Subject name must be at least 3 characters long';
                formText.classList.add('text-warning');
            }
        } else if (value.length > 255) {
            this.classList.add('border-danger');
            this.classList.remove('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-times-circle me-1 text-danger"></i>Subject name cannot exceed 255 characters';
                formText.classList.add('text-danger');
            }
        } else {
            this.classList.remove('border-warning', 'border-danger');
            this.classList.add('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-check-circle me-1 text-success"></i>Subject name looks good!';
                formText.classList.add('text-success');
            }
        }
    });
});
</script>
@endsection
