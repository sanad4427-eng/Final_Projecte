@extends('layouts.app')

@section('title','Edit Enrollment')

@section('content')
<h1>Edit Enrollment</h1>

<form method="POST"
      action="{{ route('enrollment.update',$enrollment->id) }}">
@csrf
@method('PUT')

<select name="student_id">
@foreach($students as $student)
<option value="{{ $student->id }}"
 {{ $student->id == $enrollment->student_id ? 'selected' : '' }}>
 {{ $student->name }}
</option>
@endforeach
</select>

<select name="course_id">
@foreach($courses as $course)
<option value="{{ $course->id }}"
 {{ $course->id == $enrollment->course_id ? 'selected' : '' }}>
 {{ $course->name }}
</option>
@endforeach
</select>

<select name="professor_id">
@foreach($professors as $prof)
<option value="{{ $prof->id }}"
 {{ $prof->id == $enrollment->professor_id ? 'selected' : '' }}>
 {{ $prof->name }}
</option>
@endforeach
</select>

<input type="number" step="0.01" name="mark"
       value="{{ $enrollment->mark }}">

<br><br>
<button type="submit">Update</button>
</form>
@endsection
