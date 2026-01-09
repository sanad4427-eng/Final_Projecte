@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">

    <div class="content">
        <h3>Total Students</h3>
        <h1>{{ $studentsCount }}</h1>
    </div>

    <div class="content">
        <h3>Total Courses</h3>
        <h1>{{ $coursesCount }}</h1>
    </div>

    <div class="content">
        <h3>Total Enrollments</h3>
        <h1>{{ $enrollmentsCount }}</h1>
    </div>

</div>

@endsection
