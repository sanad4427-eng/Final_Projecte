<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','University System')</title>

    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    
</head>
<body>

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="brand">Schooltec</div>

        <ul class="menu">
            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </li>
            <li class="{{ request()->routeIs('student.*') ? 'active' : '' }}">
                <a href="{{ route('student.index') }}">Students</a>
            </li>
            <li class="{{ request()->routeIs('course.*') ? 'active' : '' }}">
                <a href="{{ route('course.index') }}">Courses</a>
            </li>
            <li class="{{ request()->routeIs('department.*') ? 'active' : '' }}">
                <a href="{{ route('department.index') }}">Departments</a>
            </li>
            <li class="{{ request()->routeIs('professor.*') ? 'active' : '' }}">
                <a href="{{ route('professor.index') }}">Professors</a>
            </li>
            <li class="{{ request()->routeIs('enrollment.*') ? 'active' : '' }}">
                <a href="{{ route('enrollment.index') }}">Enrollments</a>
            </li>
        </ul>
    </aside>

    {{-- MAIN --}}
    <main class="main">

        {{-- TOP BAR --}}
        <header class="topbar">
            <h2>@yield('title')</h2>
        </header>

        {{-- CONTENT --}}
        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
