@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>

<div class="cards">
    <div class="card blue">
        <h3>Students</h3>
        <p>{{ $students }}</p>
    </div>

    <div class="card green">
        <h3>Courses</h3>
        <p>{{ $courses }}</p>
    </div>

    <div class="card orange">
        <h3>Professors</h3>
        <p>{{ $professors }}</p>
    </div>

    <div class="card purple">
        <h3>Enrollments</h3>
        <p>{{ $enrollments }}</p>
    </div>

    <div class="card gray">
        <h3>Departments</h3>
        <p>{{ $departments }}</p>
    </div>
</div>

<div class="charts">
    <div class="chart-box">
        <h3>Overview</h3>
        <canvas id="barChart"></canvas>
    </div>

    <div class="chart-box">
        <h3>Distribution</h3>
        <canvas id="pieChart"></canvas>
    </div>
</div>

<script>
const barCtx = document.getElementById('barChart');
new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: ['Students', 'Courses', 'Professors', 'Departments', 'Enrollments'],
        datasets: [{
            label: 'Counts',
            data: [
                {{ $students }},
                {{ $courses }},
                {{ $professors }},
                {{ $departments }},
                {{ $enrollments }}
            ],
            backgroundColor: ['#4e73df','#1cc88a','#f6c23e','#858796','#6f42c1']
        }]
    }
});

const pieCtx = document.getElementById('pieChart');
new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Students','Courses','Professors','Departments','Enrollments'],
        datasets: [{
            data: [
                {{ $students }},
                {{ $courses }},
                {{ $professors }},
                {{ $departments }},
                {{ $enrollments }}
            ],
            backgroundColor: ['#4e73df','#1cc88a','#f6c23e','#858796','#6f42c1']
        }]
    }
});
</script>

@endsection
