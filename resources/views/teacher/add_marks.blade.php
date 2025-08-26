@extends('layouts.app')
@section('title', 'Add Marks')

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
            <li class="breadcrumb-item active" aria-current="page">Add Marks</li>
        </ol>
    </nav>

    <!-- Main Card -->
    <div class="card shadow-lg border-0 rounded-4 main-card">
        <!-- Card Header -->
        <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-4 px-4 rounded-top-4">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon">
                    <i class="fas fa-pen-alt"></i>
                </div>
                <div>
                    <h4 class="mb-1 fw-bold">Add Marks</h4>
                    <p class="mb-0 opacity-90">
                        <i class="fas fa-user me-2"></i>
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

            <!-- Student Info Card -->
            <div class="student-info-card mb-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-id-card text-primary"></i>
                            <div>
                                <small class="text-muted">Student ID</small>
                                <div class="fw-semibold">{{ $student->id ?? 'STU-' . str_pad($student->id, 4, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-graduation-cap text-success"></i>
                            <div>
                                <small class="text-muted">Class</small>
                                <div class="fw-semibold">{{ $student->class ?? 'Grade 10-A' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <i class="fas fa-calendar text-info"></i>
                            <div>
                                <small class="text-muted">Academic Year</small>
                                <div class="fw-semibold">{{ date('Y') }}-{{ date('Y') + 1 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('teacher.marks.store', $student->id) }}" method="POST" class="mt-4">
                @csrf
                
                <!-- Table Header -->
                <div class="table-header mb-3">
                    <h5 class="mb-0 d-flex align-items-center gap-2">
                        <i class="fas fa-clipboard-list text-primary"></i>
                        Subject Marks
                    </h5>
                    <small class="text-muted">Enter marks for each subject (0-100)</small>
                </div>

                <!-- Marks Table -->
                <div class="table-responsive shadow-sm rounded-4 overflow-hidden marks-table-container">
                    <table class="table table-hover mb-0 align-middle marks-table">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="px-4 py-4">
                                    <i class="fas fa-book me-2"></i>Subject
                                </th>
                                <th scope="col" class="px-4 py-4 text-center" style="width: 200px;">
                                    <i class="fas fa-star me-2"></i>Mark (0-100)
                                </th>
                                <th scope="col" class="px-4 py-4 text-center" style="width: 120px;">
                                    <i class="fas fa-chart-line me-2"></i>Grade
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjects as $subject)
                                <tr class="subject-row">
                                    <td class="px-4 py-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="subject-icon">
                                                <i class="fas fa-book-open"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $subject->name }}</div>
                                                <small class="text-muted">{{ $subject->code ?? 'SUB-' . $subject->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <div class="mark-input-container">
                                            <input 
                                                type="number" 
                                                name="marks[{{ $subject->id }}]" 
                                                value="{{ $student->marks->where('subject_id', $subject->id)->first()?->mark ?? '' }}" 
                                                min="0" 
                                                max="100" 
                                                class="form-control mark-input text-center"
                                                placeholder="0-100"
                                                data-subject="{{ $subject->name }}"
                                                required>
                                            <div class="input-feedback"></div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="grade-badge badge bg-secondary">-</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary Card -->
                <div class="marks-summary mt-4 p-4 bg-light rounded-3 border">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="summary-item">
                                <i class="fas fa-calculator text-primary mb-2"></i>
                                <div class="summary-value" id="totalMarks">0</div>
                                <small class="text-muted">Total Marks</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <i class="fas fa-percentage text-success mb-2"></i>
                                <div class="summary-value" id="averageMarks">0%</div>
                                <small class="text-muted">Average</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <i class="fas fa-medal text-warning mb-2"></i>
                                <div class="summary-value" id="overallGrade">-</div>
                                <small class="text-muted">Overall Grade</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="summary-item">
                                <i class="fas fa-chart-bar text-info mb-2"></i>
                                <div class="summary-value" id="subjectsCompleted">0/{{ count($subjects) }}</div>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between align-items-center mt-5">
                    <div class="form-actions-info">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            All fields are required. Marks must be between 0-100.
                        </small>
                    </div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('teacher.students') }}" class="btn btn-outline-secondary btn-lg hover-lift d-flex align-items-center gap-2">
                            <i class="fas fa-times"></i>
                            <span>Cancel</span>
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg hover-lift d-flex align-items-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>Save Marks</span>
                        </button>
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

    /* Table Styling */
    .table-header {
        padding: 1rem 0;
        border-bottom: 2px solid #e3e6f0;
        margin-bottom: 1rem;
    }

    .marks-table-container {
        border: 1px solid #e3e6f0;
        background: white;
    }

    .marks-table {
        margin-bottom: 0;
    }

    .marks-table thead th {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        border: none;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
    }

    .subject-row {
        transition: all 0.3s ease;
        border-bottom: 1px solid #e3e6f0;
    }

    .subject-row:hover {
        background-color: #f8f9fc;
        transform: scale(1.01);
    }

    .subject-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
    }

    /* Mark Input Styling */
    .mark-input-container {
        position: relative;
    }

    .mark-input {
        border-radius: 50px;
        border: 2px solid #e3e6f0;
        padding: 0.75rem 1rem;
        font-weight: 600;
        font-size: 1.1rem;
        max-width: 120px;
        margin: 0 auto;
        transition: all 0.3s ease;
        background: #f8f9fc;
    }

    .mark-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background: white;
        transform: scale(1.05);
    }

    .mark-input:valid {
        border-color: #28a745;
        background: #f8fff9;
    }

    .mark-input:invalid:not(:placeholder-shown) {
        border-color: #dc3545;
        background: #fff8f8;
    }

    /* Grade Badge */
    .grade-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        min-width: 60px;
        transition: all 0.3s ease;
    }

    .grade-A { background: linear-gradient(135deg, #28a745, #20c997) !important; }
    .grade-B { background: linear-gradient(135deg, #17a2b8, #6f42c1) !important; }
    .grade-C { background: linear-gradient(135deg, #ffc107, #fd7e14) !important; }
    .grade-D { background: linear-gradient(135deg, #fd7e14, #dc3545) !important; }
    .grade-F { background: linear-gradient(135deg, #dc3545, #6f42c1) !important; }

    /* Summary Card */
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

    .summary-item i {
        font-size: 1.5rem;
        display: block;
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

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: 2px solid transparent;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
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
        
        .btn-lg {
            width: 100%;
            justify-content: center;
        }
        
        .marks-summary .row {
            flex-direction: column;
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
    const subjectsCompletedEl = document.getElementById('subjectsCompleted');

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

        markInputs.forEach((input, index) => {
            const row = input.closest('tr');
            const gradeBadge = row.querySelector('.grade-badge');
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
        subjectsCompletedEl.textContent = `${completedSubjects}/${totalSubjects}`;
    }

    markInputs.forEach(input => {
        input.addEventListener('input', updateSummary);
        input.addEventListener('blur', function() {
            const mark = parseFloat(this.value);
            if (mark < 0 || mark > 100) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });

    // Initial calculation
    updateSummary();

    // Form submission with loading state
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
    });
});
</script>
@endsection