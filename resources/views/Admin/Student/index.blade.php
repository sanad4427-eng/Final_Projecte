@extends('layouts.app')

@section('title','Students')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>Students</h2>

    <a href="{{ route('student.create') }}"
       style="
            background:#2563eb;
            color:white;
            padding:10px 16px;
            border-radius:6px;
            text-decoration:none;
            font-weight:600;
       ">
        + Add Student
    </a>
</div>

<div class="table-wrapper">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->department->name ?? 'N/A' }}</td>

                <td style="text-align:right">
                    <a href="{{ route('student.edit',$student->id) }}"
                       style="
                            background:#facc15;
                            color:black;
                            padding:6px 12px;
                            border-radius:5px;
                            text-decoration:none;
                            margin-right:6px;
                       ">
                        Edit
                    </a>

                    <form action="{{ route('student.destroy',$student->id) }}"
                          method="POST"
                          style="display:inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('Delete student?')"
                                style="
                                    background:#dc2626;
                                    color:white;
                                    padding:6px 12px;
                                    border-radius:5px;
                                    border:none;
                                    cursor:pointer;
                                ">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
