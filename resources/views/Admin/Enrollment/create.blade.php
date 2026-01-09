@extends('layouts.app')

@section('title','Add Enrollment')

@section('content')

<form action="{{ route('enrollment.store') }}" method="POST">
@csrf

<div>
    <label>Student</label>
    <select name="student_id" required>
        @foreach($students as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
    </select>
</div>

<div>
    <label>Course</label>
    <select name="course_id" required>
        @foreach($courses as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select>
</div>

<div>
    <label>Professor</label>
    <select name="professor_id" required>
        @foreach($professors as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-add">Save</button>
<a href="{{ route('enrollment.index') }}">Cancel</a>

</form>

@endsection
