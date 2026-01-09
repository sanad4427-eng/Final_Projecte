<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Professor;
use Illuminate\Http\Request;

class professorController extends Controller
{
    public function index()
    {
        // مهم: all() مش get() على query فاضية
        $professors = Professor::all();

        return view('Admin.Professor.index', compact('professors'));
    }

    public function create()
    {
        return view('Admin.Professor.create');
    }

    public function store(Request $request)
    {
        // اختبار سريع (لو تحب تشوف هل البيانات توصل)
        // dd($request->all());

        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:professors,email',
            'specialization' => 'required|string',
        ]);

        Professor::create($data);

        return redirect()->route('professor.index')
                         ->with('success', 'Professor added successfully');
    }

    public function edit(Professor $professor)
    {
        return view('Admin.Professor.edit', compact('professor'));
    }

    public function update(Request $request, Professor $professor)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:professors,email,' . $professor->id,
            'specialization' => 'required|string',
        ]);

        $professor->update($data);

        return redirect()->route('professor.index')
                         ->with('success', 'Professor updated successfully');
    }

    public function destroy(Professor $professor)
    {
        $professor->delete();

        return redirect()->route('professor.index')
                         ->with('success', 'Professor deleted successfully');
    }
}
