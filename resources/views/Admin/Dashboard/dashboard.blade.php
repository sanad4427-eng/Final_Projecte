@extends('layouts.app')

@section('content')

<div class="dashboard">

    <h1 class="dashboard-title">Dashboard</h1>

    <div class="dashboard-cards">

        <div class="card card-blue">
            <h3>Students</h3>
            <p>{{ $students }}</p>
        </div>

        <div class="card card-green">
            <h3>Courses</h3>
            <p>{{ $courses }}</p>
        </div>

        <div class="card card-orange">
            <h3>Professors</h3>
            <p>{{ $professors }}</p>
        </div>

        <div class="card card-purple">
            <h3>Enrollments</h3>
            <p>{{ $enrollments }}</p>
        </div>

        <div class="card card-gray">
            <h3>Departments</h3>
            <p>{{ $departments }}</p>
        </div>

    </div>

</div>

@endsection
