@extends('layouts.app')
@section('title','Student Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-line me-2 text-primary"></i>
            Student Reports & Analytics
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('teacher.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Reports</li>
            </ol>
        </nav>
    </div>

    <!-- Overall Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Students
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalStudents }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Subjects
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalSubjects }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Class Average
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format(collect($subjectPerformance)->avg('average'), 1) }}%
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Need Attention
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $studentsNeedingAttention->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Grade Distribution Chart -->
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Grade Distribution</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                            aria-labelledby="dropdownMenuLink">
                            <div class="dropdown-header">Actions:</div>
                            <a class="dropdown-item" href="#" onclick="exportChart('gradeChart')">Export Chart</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="gradeDistributionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade Summary Table -->
        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Grade Summary</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Grade</th>
                                    <th>Count</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalGrades = array_sum($gradeDistribution);
                                @endphp
                                @foreach($gradeDistribution as $grade => $count)
                                <tr>
                                    <td>
                                        <span class="badge badge-grade-{{ strtolower($grade) }}">{{ $grade }}</span>
                                    </td>
                                    <td>{{ $count }}</td>
                                    <td>{{ $totalGrades > 0 ? round(($count / $totalGrades) * 100, 1) : 0 }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subject Performance and Top Students -->
    <div class="row g-4">
        <!-- Subject Performance -->
        <div class="col-xl-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Subject-wise Performance</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Subject</th>
                                    <th>Average Mark</th>
                                    <th>Total Entries</th>
                                    <th>Performance</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($subjectPerformance as $subject)
                                <tr>
                                    <td class="font-weight-bold">{{ $subject['subject'] }}</td>
                                    <td>
                                        <span class="badge badge-{{ $subject['average'] >= 80 ? 'success' : ($subject['average'] >= 60 ? 'warning' : 'danger') }}">
                                            {{ $subject['average'] }}%
                                        </span>
                                    </td>
                                    <td>{{ $subject['total_marks'] }}</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $subject['average'] >= 80 ? 'success' : ($subject['average'] >= 60 ? 'warning' : 'danger') }}" 
                                                 role="progressbar" style="width: {{ $subject['average'] }}%" 
                                                 aria-valuenow="{{ $subject['average'] }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ $subject['average'] }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($subject['average'] >= 80)
                                            <i class="fas fa-check-circle text-success"></i> Excellent
                                        @elseif($subject['average'] >= 60)
                                            <i class="fas fa-exclamation-triangle text-warning"></i> Good
                                        @else
                                            <i class="fas fa-times-circle text-danger"></i> Needs Improvement
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performing Students -->
        <div class="col-xl-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Top Performers</h6>
                </div>
                <div class="card-body">
                    @if($topStudents->count() > 0)
                        @foreach($topStudents as $index => $student)
                        <div class="d-flex align-items-center mb-3">
                            <div class="mr-3">
                                <div class="icon-circle bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'light') }} text-white">
                                    {{ $index + 1 }}
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small font-weight-bold">{{ $student->name }}</div>
                                <div class="small text-muted">Average: {{ $student->average_mark }}%</div>
                            </div>
                            <div>
                                @if($index == 0)
                                    <i class="fas fa-trophy text-warning"></i>
                                @elseif($index == 1)
                                    <i class="fas fa-medal text-secondary"></i>
                                @else
                                    <i class="fas fa-star text-light"></i>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">No student data available</p>
                    @endif
                </div>
            </div>

            <!-- Students Needing Attention -->
            @if($studentsNeedingAttention->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Students Needing Attention</h6>
                </div>
                <div class="card-body">
                    @foreach($studentsNeedingAttention->take(5) as $student)
                    <div class="d-flex align-items-center mb-3">
                        <div class="mr-3">
                            <div class="icon-circle bg-danger text-white">
                                <i class="fas fa-exclamation"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="small font-weight-bold">{{ $student->name }}</div>
                            <div class="small text-muted">Average: {{ $student->average_mark }}%</div>
                        </div>
                        <div>
                            <a href="{{ route('teacher.students.subjects', $student->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($studentsNeedingAttention->count() > 5)
                    <div class="text-center">
                        <a href="{{ route('teacher.students', ['filter' => 'needs_attention']) }}" class="btn btn-sm btn-outline-danger">
                            View All ({{ $studentsNeedingAttention->count() }})
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Report Actions</h5>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        <a href="{{ route('teacher.export-students') }}" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Export Student List
                        </a>
                        <a href="{{ route('teacher.students') }}" class="btn btn-success">
                            <i class="fas fa-users me-2"></i>Manage Students
                        </a>
                        <button class="btn btn-info" onclick="printReport()">
                            <i class="fas fa-print me-2"></i>Print Report
                        </button>
                        <a href="{{ route('teacher.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    
    .icon-circle {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: bold;
    }
    
    .badge-grade-a { background-color: #28a745; }
    .badge-grade-b { background-color: #17a2b8; }
    .badge-grade-c { background-color: #ffc107; }
    .badge-grade-d { background-color: #fd7e14; }
    .badge-grade-f { background-color: #dc3545; }
    
    .progress {
        background-color: #e9ecef;
    }
    
    .chart-area {
        position: relative;
        height: 10rem;
        width: 100%;
    }
    
    @media print {
        .no-print {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .btn {
            display: none;
        }
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,.075);
    }
</style>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

<script>
// Grade Distribution Chart
const gradeData = @json($gradeDistribution);
const ctx = document.getElementById('gradeDistributionChart').getContext('2d');

const gradeDistributionChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(gradeData),
        datasets: [{
            data: Object.values(gradeData),
            backgroundColor: [
                '#28a745', // A - Green
                '#17a2b8', // B - Blue
                '#ffc107', // C - Yellow
                '#fd7e14', // D - Orange
                '#dc3545'  // F - Red
            ],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.raw / total) * 100).toFixed(1);
                        return context.label + ': ' + context.raw + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});

// Print functionality
function printReport() {
    window.print();
}

// Export chart functionality
function exportChart(chartId) {
    const canvas = document.getElementById('gradeDistributionChart');
    const url = canvas.toDataURL('image/png');
    const a = document.createElement('a');
    a.href = url;
    a.download = 'grade_distribution_chart.png';
    a.click();
}
</script>

@endsection