<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Course;
use App\Models\Professor;
use App\Models\Enrollment;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        return view('Admin.dashboard', [
            'students'     => Student::count(),
            'courses'      => Course::count(),
            'professors'   => Professor::count(),
            'enrollments'  => Enrollment::count(),
            'departments'  => Department::count(),
        ]);
    }
}
