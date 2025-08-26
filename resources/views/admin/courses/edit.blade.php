@extends('layouts.app')
@section('title', 'Edit Course')

@section('content')
<div class="container-fluid">
    
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.courses.index') }}" class="text-decoration-none">
                            <i class="fas fa-book me-1"></i>Courses
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Course</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit me-2 text-warning"></i>
                Edit Course
            </h1>
            <p class="text-muted mb-0">Update course information</p>
        </div>
        <div>
            <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Courses
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            
            <!-- Main Edit Card -->
            <div class="card shadow-sm border-0 fade-in">
                <div class="card-header bg-gradient-warning text-dark py-4">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="icon-circle bg-white bg-opacity-20">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="card-title mb-1 fw-bold">Update Course Details</h5>
                            <p class="card-subtitle mb-0 text-dark text-opacity-75">
                                Editing: <strong>{{ $course->name }}</strong>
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

                    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" id="editCourseForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Course Name Field -->
                        <div class="form-floating mb-4">
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $course->name) }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   placeholder="Enter course name"
                                   required
                                   autocomplete="off">
                            <label for="name">
                                <i class="fas fa-book me-2 text-warning"></i>Course Name
                            </label>
                            @error('name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-times-circle me-1"></i>{{ $message }}
                                </div>
                            @else
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1 text-muted"></i>
                                    Enter a unique course name (3-255 characters)
                                </div>
                            @enderror
                        </div>

                        <!-- Course Statistics (Read-only info) -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-card bg-light border-0 rounded-3 p-3">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="fas fa-calendar-alt text-info fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-uppercase fw-bold text-muted">Created</div>
                                            <div class="fw-bold">{{ $course->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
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
                                            <div class="fw-bold">{{ $course->updated_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $course->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 pt-4 border-top">
                            <a href="{{ route('admin.courses.index') }}" 
                               class="btn btn-outline-secondary btn-lg px-4">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" 
                                    class="btn btn-warning btn-lg px-4" 
                                    id="updateBtn">
                                <span class="btn-text">
                                    <i class="fas fa-save me-2"></i>Update Course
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
    // Fade-in animation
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

    // Form submission handling
    const form = document.getElementById('editCourseForm');
    const updateBtn = document.getElementById('updateBtn');
    const btnText = updateBtn.querySelector('.btn-text');
    const btnLoading = updateBtn.querySelector('.btn-loading');

    form.addEventListener('submit', function(e) {
        // Show loading state
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        updateBtn.disabled = true;
        
        // Add some visual feedback
        updateBtn.style.transform = 'scale(0.98)';
        
        // Reset if there's an error (validation will reload page)
        setTimeout(() => {
            if (document.querySelector('.alert-danger')) {
                btnText.classList.remove('d-none');
                btnLoading.classList.add('d-none');
                updateBtn.disabled = false;
                updateBtn.style.transform = 'scale(1)';
            }
        }, 100);
    });

    // Enhanced input focus effects
    const nameInput = document.getElementById('name');
    
    nameInput.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
        this.parentElement.style.boxShadow = '0 4px 15px rgba(255, 193, 7, 0.2)';
        this.parentElement.style.transition = 'all 0.3s ease';
    });
    
    nameInput.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
        this.parentElement.style.boxShadow = 'none';
    });

    // Real-time validation feedback
    nameInput.addEventListener('input', function() {
        const value = this.value.trim();
        const formText = this.parentElement.querySelector('.form-text');
        
        if (value.length < 3) {
            this.classList.add('border-warning');
            this.classList.remove('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-exclamation-triangle me-1 text-warning"></i>Course name must be at least 3 characters long';
                formText.classList.remove('text-muted');
                formText.classList.add('text-warning');
            }
        } else if (value.length > 255) {
            this.classList.add('border-danger');
            this.classList.remove('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-times-circle me-1 text-danger"></i>Course name cannot exceed 255 characters';
                formText.classList.remove('text-muted');
                formText.classList.add('text-danger');
            }
        } else {
            this.classList.remove('border-warning', 'border-danger');
            this.classList.add('border-success');
            if (formText) {
                formText.innerHTML = '<i class="fas fa-check-circle me-1 text-success"></i>Course name looks good!';
                formText.classList.remove('text-muted', 'text-warning', 'text-danger');
                formText.classList.add('text-success');
            }
        }
    });

    // Add hover effects to info cards
    document.querySelectorAll('.info-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px)';
            this.style.transition = 'all 0.3s ease';
            this.style.boxShadow = '0 4px 15px rgba(0,0,0,0.1)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
});
</script>

<style>
/* Custom Styling */
.text-gray-800 {
    color: #5a5c69 !important;
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #ff8f00 100%) !important;
}

.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease;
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

/* Form styling enhancements */
.form-floating {
    position: relative;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}

.form-control-lg {
    padding: 1rem 0.75rem;
    font-size: 1.1rem;
    border-radius: 10px;
    border: 2px solid #e3e6f0;
    transition: all 0.3s ease;
}

/* Button styling */
.btn {
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.btn-lg {
    padding: 12px 24px;
    font-size: 1.1rem;
}

/* Alert styling */
.alert {
    border-radius: 15px !important;
    border: none;
}

/* Info cards */
.info-card {
    border-radius: 15px;
    transition: all 0.3s ease;
}

.info-card:hover {
    background-color: #f8f9fc !important;
}

/* Breadcrumb styling */
.breadcrumb {
    background: none;
    padding: 0;
    margin-bottom: 1rem;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    color: #6c757d;
}

.breadcrumb-item.active {
    color: #ffc107;
    font-weight: 500;
}

/* Text utilities */
.text-xs {
    font-size: 0.7rem;
}

/* Loading spinner animation */
.spinner-border-sm {
    width: 1rem;
    height: 1rem;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .container-fluid {
        padding: 1rem;
    }
    
    .card-body {
        padding: 1.5rem !important;
    }
    
    .d-flex.justify-content-end {
        flex-direction: column;
    }
    
    .d-flex.justify-content-end .btn {
        margin-bottom: 0.5rem;
    }
    
    .row.text-center .col-md-4 {
        margin-bottom: 1rem;
    }
}

/* Focus animations */
@keyframes focusGlow {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.4);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(255, 193, 7, 0.1);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 193, 7, 0);
    }
}

.form-control:focus {
    animation: focusGlow 1s ease-out;
}

/* Success state for inputs */
.border-success {
    border-color: #28a745 !important;
}

.border-warning {
    border-color: #ffc107 !important;
}
</style>
@endsection