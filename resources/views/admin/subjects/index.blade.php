@extends('layouts.app')
@section('title', 'Subjects Management')

@section('content')
    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-book me-2 text-danger"></i>
                    Subjects Management
                </h1>
                <p class="text-muted mb-0">Manage and organize academic subjects</p>
            </div>
            <div>
                <a href="{{ route('admin.subjects.create') }}" class="btn btn-danger shadow-sm">
                    <i class="fas fa-plus me-2"></i>Add New Subject
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 text-success"></i>
                    <strong>{{ session('success') }}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 text-danger"></i>
                    <strong>{{ session('error') }}</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>@endif

        <!-- Stats Cards -->
        <div class="row mb-4">
            <!-- Total Subjects -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-danger border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Total Subjects</div>
                            <!-- <div class="h5 mb-0 fw-bold text-gray-800">{{ $subjects->total() ?? $subjects->count() }}</div> -->
                        </div>
                        <i class="fas fa-book text-danger fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Assigned to Courses -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-info border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Assigned to Courses</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $subjects->whereNotNull('course_id')->count() ?? '0' }}
                            </div>
                        </div>
                        <i class="fas fa-graduation-cap text-info fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Unassigned -->
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="card border-start border-secondary border-4 shadow-sm h-100 fade-in">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs fw-bold text-secondary text-uppercase mb-1">Unassigned</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $subjects->whereNull('course_id')->count() ?? '0' }}
                            </div>
                        </div>
                        <i class="fas fa-minus-circle text-secondary fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card shadow-sm mb-4 fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-search me-2 text-danger"></i> Search & Filter
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.subjects.index') }}">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-6">
                            <label for="search" class="form-label">Search Subjects</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" class="form-control" id="search" name="search"
                                    placeholder="Subject name..." value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Course Filter -->
                        <div class="col-md-4">
                            <label for="course" class="form-label">Course</label>
                            <select class="form-select" id="course" name="course">
                                <option value="">All Courses</option>
                                @foreach($courses ?? [] as $course)
                                    <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Button -->
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Subjects Table -->
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="m-0 fw-bold text-dark">
                    <i class="fas fa-table me-2 text-danger"></i> Subjects Directory
                </h6>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Subject Name</th>
                                <th>Course</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subjects as $subject)
                                <tr class="align-middle">
                                    <td>{{ $subject->id }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $subject->name }}</div>
                                    </td>
                                    <td>
                                        @if($subject->course)
                                            <span class="badge bg-info text-dark">
                                                <i class="fas fa-book me-1"></i>{{ $subject->course->name }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-minus me-1"></i> Not Assigned
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('admin.subjects.edit', $subject->id) }}"
                                                class="btn btn-outline-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger btn-sm" title="Delete"
                                                onclick="showDeleteModal({{ $subject->id }}, '{{ addslashes($subject->name) }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-book fa-3x mb-3 opacity-50"></i>
                                        <h5>No Subjects Found</h5>
                                        <p class="text-muted">There are no subjects in the system yet.</p>
                                        <a href="{{ route('admin.subjects.create') }}" class="btn btn-danger">
                                            <i class="fas fa-plus me-2"></i>Add First Subject
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            @if(method_exists($subjects, 'links'))
                <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $subjects->firstItem() ?? 0 }} to {{ $subjects->lastItem() ?? 0 }} of
                        {{ $subjects->total() ?? 0 }} results
                    </small>
                    <div>
                        {{ $subjects->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <div class="modal-header border-0 text-center bg-danger text-white">
                    <h5 class="modal-title fw-bold w-100">Delete Subject</h5>
                </div>
                <div class="modal-body text-center">
                    <p class="mb-4">Are you sure you want to delete <strong id="subjectName"></strong>?</p>
                    <div class="alert alert-warning border-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showDeleteModal(subjectId, subjectName) {
            document.getElementById('subjectName').textContent = subjectName;
            document.getElementById('deleteForm').action = `/admin/subjects/${subjectId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            modal.show();
        }
    </script>
@endsection