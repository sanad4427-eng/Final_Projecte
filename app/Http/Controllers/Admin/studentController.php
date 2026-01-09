<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\StudentService;
use App\DTOs\StudentDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class studentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('department')->get();
        return view('Admin.student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = \App\Models\Department::all();
        return view('Admin.student.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, StudentService $service)
    {
        $request->validate([
            
            'name'     => ['required'],
            'email'    => [
                'required',
                'email',
                'unique:students,email',
                'regex:/^[A-Za-z0-9._%+-]+@limu\.edu\.ly$/'
            ],
        
            'department_id' => 'required|exists:departments,id',
           
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($request->password);

        $dto = StudentDTO::fromArray($data);
        $service->store($dto);

        return redirect()
            ->route('student.index')
            ->with('success', 'Student is added successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('Admin.Student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student, StudentService $service)
    {
        $request->validate([
            'stNo'     => ['required', 'unique:students,stNo,' . $student->id],
            'name'     => ['required'],
            'email'    => [
                'required',
                'email',
                'unique:students,email,' . $student->id,
                'regex:/^[A-Za-z0-9._%+-]+@limu\.edu\.ly$/'
            ],
            'password' => ['nullable'],
            'avg'      => ['nullable', 'numeric'],
            'status'   => ['required', 'in:active,notActive,dismissed'],
        ]);

        $data = $request->all();

        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $dto = StudentDTO::fromArray($data);
        $service->update($student, $dto);

        return redirect()
            ->route('student.index')
            ->with('success', 'Student is updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student, StudentService $service)
    {
        $service->delete($student);

        return redirect()
            ->route('student.index')
            ->with('success', 'Student is deleted successfully');
    }
}
