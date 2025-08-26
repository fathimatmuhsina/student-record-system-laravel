@extends('layouts.app')
@section('title', 'Change Password')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8f9fa;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <!-- Header Card -->
            <div class="card shadow-sm mb-4" style="border: none; border-radius: 12px;">
                <div class="card-header text-white d-flex align-items-center" 
                     style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-radius: 12px 12px 0 0;">
                    <div class="me-3">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px; background-color: rgba(255,255,255,0.2);">
                            <i class="fas fa-shield-alt fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h3 class="mb-1">Account Security</h3>
                        <p class="mb-0 opacity-75">Update your password to keep your account secure</p>
                    </div>
                    <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>
                        Back
                    </a>
                </div>

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            <!-- Password Change Form -->
            <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                <div class="card-body p-4">
                    <!-- Security Tips -->
                    <div class="alert alert-info border-0" style="background-color: #e3f2fd;">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="fas fa-info-circle text-info"></i>
                            </div>
                            <div>
                                <h6 class="alert-heading mb-1">Password Security Tips</h6>
                                <ul class="mb-0 small">
                                    <li>Use at least 8 characters with a mix of letters, numbers, and symbols</li>
                                    <li>Avoid using personal information or common words</li>
                                    <li>Don't reuse passwords from other accounts</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('student.update-password') }}" class="mt-4">
                        @csrf

                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label fw-semibold">
                                <i class="fas fa-lock me-2 text-muted"></i>
                                Current Password
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       id="current_password" 
                                       name="current_password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       style="border-radius: 8px 0 0 8px; border-right: none;"
                                       placeholder="Enter your current password"
                                       required>
                                <button class="btn btn-outline-secondary toggle-password" 
                                        type="button" 
                                        style="border-radius: 0 8px 8px 0;"
                                        data-target="current_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="new_password" class="form-label fw-semibold">
                                <i class="fas fa-key me-2 text-muted"></i>
                                New Password
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       id="new_password" 
                                       name="new_password" 
                                       class="form-control @error('new_password') is-invalid @enderror" 
                                       style="border-radius: 8px 0 0 8px; border-right: none;"
                                       placeholder="Enter your new password"
                                       required>
                                <button class="btn btn-outline-secondary toggle-password" 
                                        type="button" 
                                        style="border-radius: 0 8px 8px 0;"
                                        data-target="new_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <div class="progress" style="height: 4px;">
                                    <div class="progress-bar" id="password-strength" style="width: 0%;"></div>
                                </div>
                                <small class="text-muted">
                                    <span id="strength-text">Password strength will appear here</span>
                                </small>
                            </div>
                            @error('new_password')
                                <div class="invalid-feedback d-block">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="new_password_confirmation" class="form-label fw-semibold">
                                <i class="fas fa-check-circle me-2 text-muted"></i>
                                Confirm New Password
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation" 
                                       class="form-control" 
                                       style="border-radius: 8px 0 0 8px; border-right: none;"
                                       placeholder="Re-enter your new password"
                                       required>
                                <button class="btn btn-outline-secondary toggle-password" 
                                        type="button" 
                                        style="border-radius: 0 8px 8px 0;"
                                        data-target="new_password_confirmation">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted mt-1 d-block">
                                <span id="password-match"></span>
                            </small>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-success" id="submit-btn">
                                <i class="fas fa-save me-1"></i>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>


        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(function(button) {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Password strength checker
    const newPasswordInput = document.getElementById('new_password');
    const strengthBar = document.getElementById('password-strength');
    const strengthText = document.getElementById('strength-text');
    
    newPasswordInput.addEventListener('input', function() {
        const password = this.value;
        const strength = calculatePasswordStrength(password);
        
        strengthBar.style.width = strength.percentage + '%';
        strengthBar.className = 'progress-bar ' + strength.class;
        strengthText.textContent = strength.text;
    });

    // Password confirmation checker
    const confirmInput = document.getElementById('new_password_confirmation');
    const matchText = document.getElementById('password-match');
    
    function checkPasswordMatch() {
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmInput.value;
        
        if (confirmPassword.length > 0) {
            if (newPassword === confirmPassword) {
                matchText.innerHTML = '<i class="fas fa-check text-success me-1"></i><span class="text-success">Passwords match</span>';
                confirmInput.classList.remove('is-invalid');
                confirmInput.classList.add('is-valid');
            } else {
                matchText.innerHTML = '<i class="fas fa-times text-danger me-1"></i><span class="text-danger">Passwords do not match</span>';
                confirmInput.classList.remove('is-valid');
                confirmInput.classList.add('is-invalid');
            }
        } else {
            matchText.innerHTML = '';
            confirmInput.classList.remove('is-valid', 'is-invalid');
        }
    }
    
    newPasswordInput.addEventListener('input', checkPasswordMatch);
    confirmInput.addEventListener('input', checkPasswordMatch);

    function calculatePasswordStrength(password) {
        let strength = 0;
        let text = 'Very Weak';
        let className = 'bg-danger';
        
        if (password.length >= 8) strength += 20;
        if (password.length >= 12) strength += 10;
        if (/[a-z]/.test(password)) strength += 20;
        if (/[A-Z]/.test(password)) strength += 20;
        if (/[0-9]/.test(password)) strength += 15;
        if (/[^A-Za-z0-9]/.test(password)) strength += 15;
        
        if (strength >= 80) {
            text = 'Very Strong';
            className = 'bg-success';
        } else if (strength >= 60) {
            text = 'Strong';
            className = 'bg-info';
        } else if (strength >= 40) {
            text = 'Fair';
            className = 'bg-warning';
        } else if (strength >= 20) {
            text = 'Weak';
            className = 'bg-danger';
        }
        
        return {
            percentage: Math.min(strength, 100),
            text: text,
            class: className
        };
    }
});
</script>

<style>
.card {
    transition: transform 0.2s ease-in-out;
}

.input-group .form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.btn {
    border-radius: 8px;
    transition: all 0.2s ease-in-out;
}

.btn:hover {
    transform: translateY(-1px);
}

.progress {
    border-radius: 10px;
    background-color: #e9ecef;
}

.progress-bar {
    border-radius: 10px;
    transition: all 0.3s ease-in-out;
}

.form-control {
    border-radius: 8px;
    border: 1px solid #dee2e6;
    transition: all 0.2s ease-in-out;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.15);
}

.alert {
    border-radius: 10px;
    border: none;
}

@media (max-width: 768px) {
    .container-fluid {
        padding: 15px;
    }
    
    .card-header h3 {
        font-size: 1.25rem;
    }
    
    .d-flex.gap-3 {
        flex-direction: column;
    }
    
    .d-flex.gap-3 .btn {
        width: 100%;
    }
}
</style>
@endsection