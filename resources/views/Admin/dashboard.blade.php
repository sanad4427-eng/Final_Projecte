@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="page-title">Dashboard</h1>

{{-- STAT CARDS --}}
<div class="dashboard-grid">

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

    <div class="card card-dark">
        <h3>Departments</h3>
        <p>{{ $departments }}</p>
    </div>

</div>

{{-- CHARTS --}}
<div style="margin-top:40px; display:grid; grid-template-columns:2fr 1fr; gap:30px;">

    {{-- BAR CHART --}}
    <div class="card" style="background:#fff; color:#000;">
        <h3>Overview</h3>
        <canvas id="barChart"></canvas>
    </div>

    {{-- PIE CHART --}}
    <div class="card" style="background:#fff; color:#000;">
        <h3>Distribution</h3>
        <canvas id="pieChart"></canvas>
    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* BAR CHART */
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
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#f6c23e',
                '#343a40',
                '#6f42c1'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});

/* PIE CHART */
const pieCtx = document.getElementById('pieChart');

new Chart(pieCtx, {
    type: 'pie',
    data: {
        labels: ['Students', 'Courses', 'Professors', 'Departments', 'Enrollments'],
        datasets: [{
            data: [
                {{ $students }},
                {{ $courses }},
                {{ $professors }},
                {{ $departments }},
                {{ $enrollments }}
            ],
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#f6c23e',
                '#343a40',
                '#6f42c1'
            ]
        }]
    }
});
</script>

@endsection
