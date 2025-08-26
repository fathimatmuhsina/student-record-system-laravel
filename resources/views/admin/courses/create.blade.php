@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Course</h4>
                </div>
                <div class="card-body">
                    {{-- Enhanced validation errors display --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li class="mb-1">{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form id="courseForm" action="{{ route('admin.courses.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="stay_on_page" value="1">
                        <div class="mb-4">
                            <label for="name" class="form-label fw-semibold">
                                <i class="fas fa-book me-1"></i>Course Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="Enter course name"
                                   autocomplete="off">
                            @error('name')
                                <div class="invalid-feedback d-flex align-items-center">
                                    <i class="fas fa-times-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-1"></i>Back to Courses
                            </a>
                            <button type="button" class="btn btn-success btn-lg" id="submitBtn">
                                <i class="fas fa-save me-1"></i>Save Course
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Confirmation Modal --}}
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="confirmationModalLabel">
                    <i class="fas fa-question-circle me-2"></i>Confirm Course Creation
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle text-primary me-3 fs-3"></i>
                    <div>
                        <p class="mb-2">Are you sure you want to create this course?</p>
                        <p class="mb-0"><strong>Course Name:</strong> <span id="courseNameDisplay" class="text-primary"></span></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <button type="button" class="btn btn-success" id="confirmSave">
                    <i class="fas fa-check me-1"></i>Yes, Create Course
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Success!
                </h5>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <h4 class="text-success mb-2">Course Created Successfully!</h4>
                <p class="mb-0">Your course has been added to the system.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success" id="goToCoursesBtn">
                    <i class="fas fa-list me-1"></i>View All Courses
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('courseForm');
    const submitBtn = document.getElementById('submitBtn');
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    const courseNameInput = document.getElementById('name');
    const courseNameDisplay = document.getElementById('courseNameDisplay');
    const confirmSaveBtn = document.getElementById('confirmSave');
    const goToCoursesBtn = document.getElementById('goToCoursesBtn');

    submitBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const courseName = courseNameInput.value.trim();
        if (!courseName) {
            courseNameInput.classList.add('is-invalid');
            courseNameInput.focus();
            return;
        }
        courseNameInput.classList.remove('is-invalid');
        courseNameDisplay.textContent = courseName;
        confirmationModal.show();
    });

    confirmSaveBtn.addEventListener('click', function() {
        confirmationModal.hide();
        form.submit();
    });

    goToCoursesBtn.addEventListener('click', function() {
        window.location.href = "{{ route('admin.courses.index') }}";
    });

    courseNameInput.addEventListener('input', function() {
        if (this.value.trim()) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
        }
    });

    // ✅ Show success modal if session has flag
    @if(session('success_modal'))
        successModal.show();
    @endif
});
</script>

@endsection