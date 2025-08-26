@extends('layouts.app')
@section('title', 'Assign Marks')

@section('content')
<div class="container mt-5">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-light rounded-3 p-3 shadow-sm">
            <li class="breadcrumb-item">
                <a href="#" class="text-decoration-none">
                    <i class="fas fa-home me-1"></i>Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('teacher.students') }}" class="text-decoration-none">Students</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Assign Marks</li>
        </ol>
    </nav>

    <!-- Main Card -->
    <div class="card shadow-lg border-0 rounded-4 main-card">
        <!-- Card Header -->
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-4 px-4 rounded-top-4">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold">Assign Marks</h4>
                    <p class="mb-0 opacity-90">
                        <i class="fas fa-user-graduate me-2"></i>
                        Student: <span class="fw-semibold">{{ $student->name }}</span>
                    </p>
                </div>
            </div>
            <a href="{{ route('teacher.students') }}" class="btn btn-outline-light btn-sm hover-lift d-flex align-items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Students</span>
            </a>
        </div>

        <!-- Card Body -->
        <div class="card-body p-5">
            <!-- Success Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-3 rounded-3 border-0 shadow-sm mb-4" role="alert">
                    <div class="alert-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="flex-grow-1">
                        <strong>Success!</strong> {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Student Information Card -->
            <div class="student-info-card mb-5">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-id-badge text-primary"></i>
                            <div>
                                <small class="text-muted">Student ID</small>
                                <div class="fw-semibold">{{ $student->id ?? 'STU-' . str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-users text-success"></i>
                            <div>
                                <small class="text-muted">Class</small>
                                <div class="fw-semibold">{{ $student->class ?? 'Grade 10-A' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-book-open text-info"></i>
                            <div>
                                <small class="text-muted">Total Subjects</small>
                                <div class="fw-semibold">{{ count($subjects) }} Subjects</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marks Assignment Form -->
            <form action="{{ route('teacher.marks.store', $student->id) }}" method="POST" id="marksForm">
                @csrf
                
                <!-- Form Header -->
                <div class="form-header mb-4">
                    <h5 class="mb-2 d-flex align-items-center gap-2">
                        <i class="fas fa-edit text-primary"></i>
                        Subject Marks Assignment
                    </h5>
                    <p class="text-muted mb-0">Enter marks for each subject (0-100). All fields are required.</p>
                </div>

                <!-- Subjects Grid -->
                <div class="subjects-grid">
                    <div class="row g-4">
                        @foreach($subjects as $index => $subject)
                            <div class="col-lg-6 col-md-6">
                                <div class="subject-card">
                                    <div class="subject-header">
                                        <div class="subject-icon">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div class="subject-info">
                                            <h6 class="subject-name mb-1">{{ $subject->name }}</h6>
                                            <small class="subject-code text-muted">{{ $subject->code ?? 'SUB-' . str_pad($subject->id, 3, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                        <div class="grade-display">
                                            <span class="grade-badge badge bg-secondary">-</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mark-input-section">
                                        <input type="hidden" name="subject_id[]" value="{{ $subject->id }}">
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-star text-warning"></i>
                                            </span>
                                            <input 
                                                type="number" 
                                                name="mark[{{ $subject->id }}]" 
                                                class="form-control mark-input border-start-0" 
                                                min="0" 
                                                max="100" 
                                                value="{{ $marks[$subject->id]->mark ?? '' }}" 
                                                placeholder="Enter mark (0-100)"
                                                data-subject="{{ $subject->name }}"
                                                required>
                                            <span class="input-group-text bg-light border-start-0">
                                                <small class="text-muted">/100</small>
                                            </span>
                                        </div>
                                        <div class="mark-feedback mt-2"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Summary Statistics -->
                <div class="marks-summary mt-5 p-4 bg-light rounded-4 border">
                    <h6 class="mb-3 d-flex align-items-center gap-2">
                        <i class="fas fa-chart-bar text-primary"></i>
                        Marks Summary
                    </h6>
                    <div class="row text-center">
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-calculator text-primary"></i>
                                </div>
                                <div class="summary-value" id="totalMarks">0</div>
                                <small class="text-muted">Total Marks</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-percentage text-success"></i>
                                </div>
                                <div class="summary-value" id="averageMarks">0%</div>
                                <small class="text-muted">Average</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-medal text-warning"></i>
                                </div>
                                <div class="summary-value" id="overallGrade">-</div>
                                <small class="text-muted">Overall Grade</small>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="summary-item">
                                <div class="summary-icon">
                                    <i class="fas fa-tasks text-info"></i>
                                </div>
                                <div class="summary-value" id="completedSubjects">0/{{ count($subjects) }}</div>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions mt-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-info">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                All subjects must have marks assigned before saving.
                            </small>
                        </div>
                        <div class="action-buttons d-flex gap-3">
                            <a href="{{ route('teacher.students') }}" class="btn btn-outline-secondary btn-lg hover-lift d-flex align-items-center gap-2">
                                <i class="fas fa-times"></i>
                                <span>Cancel</span>
                            </a>
                            <button type="submit" class="btn btn-success btn-lg hover-lift d-flex align-items-center gap-2">
                                <i class="fas fa-save"></i>
                                <span>Save Marks</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Enhanced Custom Styles -->
<style>
    /* Import Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8f9fc;
    }

    /* Main Card Styling */
    .main-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    .main-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.2);
    }

    /* Header Styling */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .rounded-top-4 {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
    }

    .header-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    /* Student Info Card */
    .student-info-card {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 1rem;
        padding: 1.5rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        background: white;
        border-radius: 0.75rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .info-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .info-item i {
        font-size: 1.5rem;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(var(--bs-primary-rgb), 0.1);
    }

    /* Form Header */
    .form-header {
        padding: 1.5rem 0;
        border-bottom: 2px solid #e3e6f0;
    }

    /* Subject Cards */
    .subjects-grid {
        margin-top: 2rem;
    }

    .subject-card {
        background: white;
        border: 2px solid #e3e6f0;
        border-radius: 1rem;
        padding: 1.5rem;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .subject-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border-color: #667eea;
    }

    .subject-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e3e6f0;
    }

    .subject-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
    }

    .subject-info {
        flex-grow: 1;
    }

    .subject-name {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.25rem;
    }

    .subject-code {
        font-size: 0.8rem;
        color: #6c757d;
    }

    /* Grade Badge */
    .grade-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        min-width: 50px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .grade-A { background: linear-gradient(135deg, #28a745, #20c997) !important; }
    .grade-B { background: linear-gradient(135deg, #17a2b8, #6f42c1) !important; }
    .grade-C { background: linear-gradient(135deg, #ffc107, #fd7e14) !important; }
    .grade-D { background: linear-gradient(135deg, #fd7e14, #dc3545) !important; }
    .grade-F { background: linear-gradient(135deg, #dc3545, #6f42c1) !important; }

    /* Mark Input Section */
    .mark-input-section {
        margin-top: 1rem;
    }

    .input-group {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border-radius: 50px;
        overflow: hidden;
    }

    .input-group-text {
        border: 2px solid #e3e6f0;
        background: #f8f9fc;
        color: #6c757d;
    }

    .mark-input {
        border: 2px solid #e3e6f0;
        padding: 0.75rem 1rem;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
        background: #f8f9fc;
    }

    .mark-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background: white;
        transform: scale(1.02);
    }

    .mark-input:valid {
        border-color: #28a745;
        background: #f8fff9;
    }

    .mark-input:invalid:not(:placeholder-shown) {
        border-color: #dc3545;
        background: #fff8f8;
    }

    /* Summary Statistics */
    .marks-summary {
        background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
        border: 2px solid #e3e6f0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .summary-item {
        padding: 1rem;
        background: white;
        border-radius: 0.75rem;
        margin: 0.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .summary-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .summary-icon i {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .summary-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 0.5rem 0;
    }

    /* Button Styling */
    .btn {
        border-radius: 0.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        border-width: 2px;
    }

    .btn-lg {
        padding: 0.75rem 2rem;
        font-size: 0.9rem;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: 2px solid transparent;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    }

    .btn-outline-secondary {
        border-color: #6c757d;
        color: #6c757d;
        background: transparent;
    }

    .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .btn-outline-light {
        border-color: rgba(255, 255, 255, 0.5);
        color: white;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
    }

    .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: white;
        color: white;
        transform: translateY(-1px);
    }

    .hover-lift {
        transition: all 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-2px);
    }

    /* Alert Styling */
    .alert {
        border: none;
        border-radius: 0.75rem;
        padding: 1rem 1.5rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-icon {
        width: 40px;
        height: 40px;
        background: rgba(40, 167, 69, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #28a745;
    }

    /* Breadcrumb Styling */
    .breadcrumb {
        background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
        border: 1px solid #e3e6f0;
        margin-bottom: 0;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        font-weight: bold;
        color: #6c757d;
    }

    .breadcrumb-item a {
        color: #667eea;
        font-weight: 500;
    }

    .breadcrumb-item a:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Form Actions */
    .form-actions {
        padding-top: 2rem;
        border-top: 2px solid #e3e6f0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 0 1rem;
        }
        
        .card-body {
            padding: 2rem 1.5rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }
        
        .action-buttons {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-lg {
            width: 100%;
            justify-content: center;
        }
        
        .subjects-grid .col-lg-6 {
            margin-bottom: 1rem;
        }
        
        .summary-item {
            margin: 0.25rem 0;
        }
    }

    /* Animation for form validation */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    .mark-input:invalid:not(:placeholder-shown) {
        animation: shake 0.5s ease-in-out;
    }

    /* Loading state */
    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn:disabled:hover {
        transform: none;
    }
</style>

<!-- JavaScript for Enhanced Functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const markInputs = document.querySelectorAll('.mark-input');
    const totalMarksEl = document.getElementById('totalMarks');
    const averageMarksEl = document.getElementById('averageMarks');
    const overallGradeEl = document.getElementById('overallGrade');
    const completedSubjectsEl = document.getElementById('completedSubjects');

    function getGrade(mark) {
        if (mark >= 90) return { grade: 'A+', class: 'grade-A' };
        if (mark >= 80) return { grade: 'A', class: 'grade-A' };
        if (mark >= 70) return { grade: 'B', class: 'grade-B' };
        if (mark >= 60) return { grade: 'C', class: 'grade-C' };
        if (mark >= 50) return { grade: 'D', class: 'grade-D' };
        return { grade: 'F', class: 'grade-F' };
    }

    function updateSummary() {
        let totalMarks = 0;
        let completedSubjects = 0;
        const totalSubjects = markInputs.length;

        markInputs.forEach((input) => {
            const subjectCard = input.closest('.subject-card');
            const gradeBadge = subjectCard.querySelector('.grade-badge');
            const mark = parseFloat(input.value) || 0;

            if (input.value !== '') {
                completedSubjects++;
                totalMarks += mark;
                
                const gradeInfo = getGrade(mark);
                gradeBadge.textContent = gradeInfo.grade;
                gradeBadge.className = `grade-badge badge ${gradeInfo.class}`;
            } else {
                gradeBadge.textContent = '-';
                gradeBadge.className = 'grade-badge badge bg-secondary';
            }
        });

        const average = completedSubjects > 0 ? totalMarks / completedSubjects : 0;
        const overallGradeInfo = getGrade(average);

        totalMarksEl.textContent = totalMarks.toFixed(0);
        averageMarksEl.textContent = average.toFixed(1) + '%';
        overallGradeEl.textContent = completedSubjects > 0 ? overallGradeInfo.grade : '-';
        completedSubjectsEl.textContent = `${completedSubjects}/${totalSubjects}`;
    }

    markInputs.forEach(input => {
        input.addEventListener('input', updateSummary);
        input.addEventListener('blur', function() {
            const mark = parseFloat(this.value);
            const feedback = this.parentNode.parentNode.querySelector('.mark-feedback');
            
            if (this.value === '') {
                feedback.innerHTML = '';
                return;
            }
            
            if (mark < 0 || mark > 100) {
                this.classList.add('is-invalid');
                feedback.innerHTML = '<small class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Mark must be between 0-100</small>';
            } else {
                this.classList.remove('is-invalid');
                const gradeInfo = getGrade(mark);
                feedback.innerHTML = `<small class="text-success"><i class="fas fa-check me-1"></i>Grade: ${gradeInfo.grade}</small>`;
            }
        });
    });

    // Initial calculation
    updateSummary();

    // Form submission with loading state
    const form = document.getElementById('marksForm');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function(e) {
        // Validate all inputs are filled
        let allFilled = true;
        markInputs.forEach(input => {
            if (input.value === '') {
                allFilled = false;
                input.classList.add('is-invalid');
            }
        });
        
        if (!allFilled) {
            e.preventDefault();
            alert('Please fill in marks for all subjects before saving.');
            return;
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving Marks...';
    });
});
</script>
@endsection