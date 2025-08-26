@extends('layouts.app')
@section('title','Create Subjects')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-book-open me-2 text-primary"></i>
                Create Subjects
            </h1>
            <p class="text-muted mb-0">Pick a course, choose how many subjects, and add them in one go.</p>
        </div>
        <div>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Subjects
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>
            Please fix the errors below.
        </div>
    @endif

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="m-0 fw-bold text-dark">
                <i class="fas fa-sliders-h me-2 text-primary"></i> Details
            </h6>
        </div>

        <form method="POST" action="{{ route('admin.subjects.store') }}">
            @csrf
            <div class="card-body">
                <div class="row g-3">

                    <!-- Course -->
                    <div class="col-md-6">
                        <label for="course_id" class="form-label fw-semibold">Course</label>
                        <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" >
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- How many -->
                    <div class="col-md-6">
                        <label for="subject_count" class="form-label fw-semibold">How many subjects?</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="number"
                                   id="subject_count"
                                   class="form-control"
                                   min="1"
                                   max="20"
                                   value="{{ old('subjects') ? count(old('subjects', [])) : '' }}"
                                   placeholder="e.g. 5"
                                   {{ old('course_id') ? '' : 'disabled' }}>
                        </div>
                        <small class="text-muted">Set a number to generate input fields.</small>
                    </div>
                </div>

                <!-- Dynamic subject fields -->
                <div class="row g-3 mt-3" id="subject-fields">
                    {{-- If validation failed, repopulate old subjects --}}
                    @if(is_array(old('subjects')))
                        @foreach(old('subjects') as $i => $val)
                            <div class="col-md-6 subject-col">
                                <div class="card p-3 shadow-sm border-0">
                                    <label class="form-label fw-semibold">Subject {{ $i+1 }}</label>
                                    <input type="text"
                                           name="subjects[]"
                                           class="form-control @error("subjects.$i") is-invalid @enderror"
                                           value="{{ $val }}"
                                           placeholder="Enter subject name"
                                           >
                                    @error("subjects.$i") <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-2"></i>Save
                </button>
                <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Page Styles -->
<style>
    .card { border-radius: 12px; }
    .card .card:hover { transform: translateY(-1px); transition: .2s; }
    .subject-col .card { border-radius: 12px; }
</style>

<!-- Page Script -->
<script>
    const courseSelect   = document.getElementById('course_id');
    const countInput     = document.getElementById('subject_count');
    const fieldsContainer= document.getElementById('subject-fields');

    // Enable count only after a course is selected
    courseSelect.addEventListener('change', () => {
        countInput.disabled = !courseSelect.value;
        if (!courseSelect.value) {
            fieldsContainer.innerHTML = '';
            countInput.value = '';
        }
    });

    // Generate fields
    countInput.addEventListener('input', () => {
        const n = Math.max(0, Math.min(20, parseInt(countInput.value || 0, 10)));
        fieldsContainer.innerHTML = '';
        for (let i = 1; i <= n; i++) {
            const col = document.createElement('div');
            col.className = 'col-md-6 subject-col';
            col.innerHTML = `
                <div class="card p-3 shadow-sm border-0">
                    <label class="form-label fw-semibold">Subject ${i}</label>
                    <input type="text" name="subjects[]" class="form-control" placeholder="Enter subject name" >
                </div>`;
            fieldsContainer.appendChild(col);
        }
    });

    // If there were old subjects from validation, auto set the count to match
    @if(is_array(old('subjects')))
        countInput.dispatchEvent(new Event('input'));
    @endif
</script>
@endsection
