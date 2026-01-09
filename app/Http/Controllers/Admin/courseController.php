<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class courseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::with('department')->get();
        return view('Admin.Course.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('Admin.Course.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $input = $request->validate([
            'code'           => ['required', 'unique:courses,code'],
            'name'           => ['required'],
            'credit_hours'   => ['required', 'numeric'],
            'department_id'  => ['required', 'exists:departments,id'],
        ]);

        Course::create($input);

        return redirect()
            ->route('course.index')
            ->with('success', 'Course added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return redirect()->route('course.edit', $course);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $departments = Department::all();
        return view('Admin.Course.edit', compact('course', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $input = $request->validate([
            'code'           => ['required', 'unique:courses,code,' . $course->id],
            'name'           => ['required'],
            'credit_hours'   => ['required', 'numeric'],
            'department_id'  => ['required', 'exists:departments,id'],
        ]);

        $course->update($input);

        return redirect()
            ->route('course.index')
            ->with('success', 'Course updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('course.index')
            ->with('success', 'Course deleted successfully');
    }
}