@extends('layouts.app')

@section('content')
<h2>Add Student</h2>

<form action="{{ route('student.store') }}" method="POST">
    @csrf

    <div>
        <label>Student Number</label>
        <input type="text" name="stNo" required>
    </div>

    <br>

    <div>
        <label>Name</label>
        <input type="text" name="name" required>
    </div>

    <br>

    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>

    <br>

    <div>
        <label>Department</label>
        <select name="department_id" required>
            <option value="">-- Select Department --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}">
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <button type="submit">Save</button>
    <a href="{{ route('student.index') }}">Cancel</a>
</form>
@endsection
