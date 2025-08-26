@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8f9fa;">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="card shadow-sm mb-4" style="border: none; border-radius: 12px;">
                <div class="card-header text-white d-flex justify-content-between align-items-center" 
                     style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px 12px 0 0;">
                    <div>
                        <h3 class="mb-1">
                            <i class="fas fa-chart-bar me-2"></i>
                            My Academic Performance
                        </h3>
                        <p class="mb-0 opacity-75">View your marks and scores across all subjects</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            @if($marks->count() > 0)
                <!-- Summary Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center" style="border: none; border-radius: 12px;">
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px; background-color: #e3f2fd;">
                                        <i class="fas fa-book text-primary"></i>
                                    </div>
                                </div>
                                <h4 class="text-primary mb-0">{{ $marks->count() }}</h4>
                                <small class="text-muted">Total Exams</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center" style="border: none; border-radius: 12px;">
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px; background-color: #e8f5e8;">
                                        <i class="fas fa-trophy text-success"></i>
                                    </div>
                                </div>
                                <h4 class="text-success mb-0">{{ $marks->max('mark') ?? 'N/A' }}</h4>
                                <small class="text-muted">Highest Score</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center" style="border: none; border-radius: 12px;">
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px; background-color: #fff3e0;">
                                        <i class="fas fa-chart-line text-warning"></i>
                                    </div>
                                </div>
                                <h4 class="text-warning mb-0">{{ number_format($marks->avg('mark') ?? 0, 1) }}</h4>
                                <small class="text-muted">Average Score</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card shadow-sm text-center" style="border: none; border-radius: 12px;">
                            <div class="card-body">
                                <div class="mb-2">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                         style="width: 50px; height: 50px; background-color: #f3e5f5;">
                                        <i class="fas fa-graduation-cap text-purple"></i>
                                    </div>
                                </div>
                                <h4 class="text-purple mb-0">{{ $marks->where('mark', '>=', 80)->count() }}</h4>
                                <small class="text-muted">Excellent (80+)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Marks Table -->
                <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center" 
                         style="border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2 text-muted"></i>
                            Detailed Marks
                        </h5>
                        <div class="d-flex gap-2">
                            <a href="{{ route('student.marks.download') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-file-pdf me-1"></i>
                                Download PDF
                            </a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead style="background-color: #f8f9fa;">
                                    <tr>
                                        <th class="px-4 py-3 text-muted fw-semibold">#</th>
                                        <th class="px-4 py-3 text-muted fw-semibold">
                                            <i class="fas fa-book me-1"></i>
                                            Course
                                        </th>
                                        <th class="px-4 py-3 text-muted fw-semibold">
                                            <i class="fas fa-clipboard-list me-1"></i>
                                            Subject/Exam
                                        </th>
                                        <th class="px-4 py-3 text-muted fw-semibold text-center">
                                            <i class="fas fa-percentage me-1"></i>
                                            Marks
                                        </th>
                                        <th class="px-4 py-3 text-muted fw-semibold text-center">Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($marks as $mark)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <span class="badge bg-light text-dark rounded-pill">{{ $loop->iteration }}</span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" 
                                                     style="width: 32px; height: 32px; background-color: #e3f2fd;">
                                                    <i class="fas fa-graduation-cap text-primary small"></i>
                                                </div>
                                                <span class="fw-medium">{{ $mark->subject->course->name ?? 'N/A' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-dark">{{ $mark->subject->name }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <span class="fw-bold fs-5 
                                                @if($mark->mark >= 90) text-success
                                                @elseif($mark->mark >= 80) text-info
                                                @elseif($mark->mark >= 70) text-warning
                                                @elseif($mark->mark >= 60) text-primary
                                                @else text-danger
                                                @endif
                                            ">{{ $mark->mark }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @php
                                                $grade = '';
                                                $badgeClass = '';
                                                if($mark->mark >= 90) {
                                                    $grade = 'A+';
                                                    $badgeClass = 'bg-success';
                                                } elseif($mark->mark >= 80) {
                                                    $grade = 'A';
                                                    $badgeClass = 'bg-info';
                                                } elseif($mark->mark >= 70) {
                                                    $grade = 'B';
                                                    $badgeClass = 'bg-warning';
                                                } elseif($mark->mark >= 60) {
                                                    $grade = 'C';
                                                    $badgeClass = 'bg-primary';
                                                } else {
                                                    $grade = 'F';
                                                    $badgeClass = 'bg-danger';
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }} rounded-pill px-3">{{ $grade }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Performance Chart Section (Optional) -->
                <div class="card shadow-sm mt-4" style="border: none; border-radius: 12px;">
                    <div class="card-header bg-white" style="border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0">
                            <i class="fas fa-chart-pie me-2 text-muted"></i>
                            Performance Overview
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between p-3 rounded" 
                                     style="background-color: #f8f9fa;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3" 
                                             style="width: 12px; height: 12px; background-color: #28a745;"></div>
                                        <span>Excellent (90-100)</span>
                                    </div>
                                    <span class="fw-bold">{{ $marks->where('mark', '>=', 90)->count() }} exams</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between p-3 rounded" 
                                     style="background-color: #f8f9fa;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3" 
                                             style="width: 12px; height: 12px; background-color: #17a2b8;"></div>
                                        <span>Good (80-89)</span>
                                    </div>
                                    <span class="fw-bold">{{ $marks->whereBetween('mark', [80, 89])->count() }} exams</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between p-3 rounded" 
                                     style="background-color: #f8f9fa;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3" 
                                             style="width: 12px; height: 12px; background-color: #ffc107;"></div>
                                        <span>Fair (70-79)</span>
                                    </div>
                                    <span class="fw-bold">{{ $marks->whereBetween('mark', [70, 79])->count() }} exams</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center justify-content-between p-3 rounded" 
                                     style="background-color: #f8f9fa;">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3" 
                                             style="width: 12px; height: 12px; background-color: #dc3545;"></div>
                                        <span>Needs Improvement (<70)</span>
                                    </div>
                                    <span class="fw-bold">{{ $marks->where('mark', '<', 70)->count() }} exams</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <!-- No Marks Found -->
                <div class="card shadow-sm" style="border: none; border-radius: 12px;">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px; background-color: #f8f9fa;">
                                <i class="fas fa-clipboard-list fa-2x text-muted"></i>
                            </div>
                        </div>
                        <h4 class="text-muted mb-3">No Marks Available Yet</h4>
                        <p class="text-muted mb-4">Your marks will appear here once your teachers have uploaded them.</p>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to Dashboard
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.text-purple {
    color: #6f42c1 !important;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.table tbody tr:hover {
    background-color: rgba(0,0,0,0.02);
}

.badge {
    font-size: 0.75em;
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9em;
    }
    
    .card-header .btn {
        font-size: 0.8em;
        padding: 0.25rem 0.5rem;
    }
}
</style>
@endsection