<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Course;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // List all subjects
// List all subjects
public function index(Request $request)
{
    $query = Subject::with('course');

    // 🔍 Search by subject name
    if ($request->has('search') && $request->search) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // 📚 Filter by course
    if ($request->has('course') && $request->course) {
        $query->where('course_id', $request->course);
    }

    // ⏩ Paginate results (10 per page)
    $subjects = $query->paginate(10);

    // Get all courses for filter dropdown
    $courses = Course::all();

    return view('admin.subjects.index', compact('subjects', 'courses'));
}


    // Show form to create a subject
    public function create()
    {
        $courses = Course::all();
        return view('admin.subjects.create', compact('courses'));
    }

    // Store new subject
 // app/Http/Controllers/Admin/SubjectController.php

public function store(Request $request)
{
    // If your form now sends multiple subject names:
    if ($request->has('subjects')) {
        $request->validate([
            'course_id'   => 'required|exists:courses,id',
            'subjects'    => 'required|array|min:1',
            'subjects.*'  => 'required|string|max:255',
        ]);

        // Clean + build rows
        $rows = collect($request->subjects)
            ->map(fn ($n) => trim($n))
            ->filter() // remove blanks
            ->unique(function ($n) { return mb_strtolower($n); }) // dedupe within request
            ->map(fn ($n) => [
                'name'       => $n,
                'course_id'  => (int) $request->course_id,
                'created_at' => now(),
                'updated_at' => now(),
            ])
            ->values()
            ->all();

        if (empty($rows)) {
            return back()
                ->withErrors(['subjects' => 'Please enter at least one valid subject name.'])
                ->withInput();
        }

        // (Optional) skip names that already exist for that course
        // $existing = Subject::where('course_id', $request->course_id)
        //     ->pluck('name')->map(fn($v) => mb_strtolower($v));
        // $rows = array_values(array_filter($rows, fn($r) => !$existing->contains(mb_strtolower($r['name']))));

        Subject::insert($rows);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', count($rows).' subject(s) created successfully.');
    }

    // Backward compatibility: single subject form (name + course_id)
    $request->validate([
        'name'      => 'required|string|max:255',
        'course_id' => 'required|exists:courses,id',
    ]);

    Subject::create([
        'name'      => trim($request->name),
        'course_id' => (int) $request->course_id,
    ]);

    return redirect()
        ->route('admin.subjects.index')
        ->with('success', 'Subject created successfully.');
}

    // Show edit form
    public function edit(Subject $subject)
    {
        $courses = Course::all();
        return view('admin.subjects.edit', compact('subject','courses'));
    }

    // Update subject
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => 'required',
            'course_id' => 'required|exists:courses,id',
        ]);

        $subject->update($request->all());

        return redirect()->route('admin.subjects.index')
                         ->with('success','Subject updated successfully.');
    }

    // Delete subject
  // Delete subject
public function destroy(Subject $subject)
{
    // Check if this subject has any marks
    if ($subject->marks()->exists()) {
        return redirect()->route('admin.subjects.index')
            ->with('error', 'Cannot delete subject because it already has marks assigned.');
    }

    $subject->delete();

    return redirect()->route('admin.subjects.index')
        ->with('success', 'Subject deleted successfully.');
}

}
