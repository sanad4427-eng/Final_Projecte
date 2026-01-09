<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use App\Models\Professor;
use Illuminate\Http\Request;

class enrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student','course','professor'])->get();
        return view('Admin.Enrollment.index', compact('enrollments'));
    }

    public function create()
    {
        $students   = Student::all();
        $courses    = Course::all();
        $professors = Professor::all();

        return view('Admin.Enrollment.create', compact(
            'students','courses','professors'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'   => 'required|exists:students,id',
            'course_id'    => 'required|exists:courses,id',
            'professor_id' => 'required|exists:professors,id',
        ]);

        Enrollment::create($data);

        return redirect()
            ->route('enrollment.index')
            ->with('success', 'Enrollment created successfully');
    }

    public function edit(Enrollment $enrollment)
    {
        $students   = Student::all();
        $courses    = Course::all();
        $professors = Professor::all();

        return view('Admin.Enrollment.edit', compact(
            'enrollment','students','courses','professors'
        ));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'student_id'   => 'required|exists:students,id',
            'course_id'    => 'required|exists:courses,id',
            'professor_id' => 'required|exists:professors,id',
            'mark'         => 'nullable|numeric|min:0|max:100',
        ]);

        $enrollment->update($data);

        return redirect()
            ->route('enrollment.index')
            ->with('success', 'Enrollment updated successfully');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollment.index')
            ->with('success', 'Enrollment deleted successfully');
    }
}
