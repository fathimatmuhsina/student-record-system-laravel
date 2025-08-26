@extends('layouts.app')
@section('title', 'Assigned Students')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-user-graduate me-2 text-success"></i>
                    My Assigned Students
                </h1>
                <p class="text-muted mb-0">View and manage marks for your students</p>
            </div>
            <div>
                <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline-primary shadow-sm">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-start border-success border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Students</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $students->count() }}</div>
                        </div>
                        <i class="fas fa-users text-success fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


        <!-- Search & Filter -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-2">
                    <!-- Search -->
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search by name or email...">
                    </div>



                    <div class="col-md-4">
                        <button class="btn btn-success" type="submit">
                            <i class="fas fa-search me-1"></i> Search / Filter
                        </button>
                        <a href="" class="btn btn-outline-secondary">
                            <i class="fas fa-undo me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>
        

        <!-- Students Table -->
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-table me-2 text-success"></i> Students Directory
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Admission No.</th>
                                <th>Student Info</th>
                                <th>Email</th>

                                <th>Total</th>
                                <th>%</th>
                                <th>subjects</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->admission_number }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle bg-success text-white me-3">
                                                {{ strtoupper(substr($student->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $student->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><i class="fas fa-envelope me-1 text-muted"></i> {{ $student->email }}</td>


                                    <!-- Total column -->
                                    <td>
                                        <strong>{{ $student->marks->sum('mark') }}</strong>
                                    </td>
                                 
                                  <td><span class="badge bg-success">{{ $student->percentage }}%</span></td>
<td>{{ $student->completed_subjects }}/{{ $student->total_subjects }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('teacher.students.studentdetails', $student->id) }}"
                                            class="btn btn-sm btn-outline-info rounded-pill shadow-sm me-1">
                                            <i class="fas fa-eye me-1"></i> View Details
                                        </a>
                                        <a href="{{ route('teacher.students.subjects', $student->id) }}"
                                            class="btn btn-sm btn-outline-success rounded-pill shadow-sm">
                                            <i class="fas fa-pen-alt me-1"></i> Add/View Marks
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-user-graduate fa-3x mb-3 opacity-50"></i>
                                        <h5>No Students Assigned</h5>
                                        <p class="text-muted">You have no students assigned to your course yet.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                    <div>
                            {{ $students->links('pagination::bootstrap-5') }}
                        </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles -->
    <style>
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-outline-success:hover {
            background-color: #198754;
            color: #fff;
        }
    </style>
@endsection