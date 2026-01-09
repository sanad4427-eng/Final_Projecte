@extends('layouts.app')

@section('title','Courses')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">
    <h3>Courses</h3>

    <a href="{{ route('course.create') }}" class="btn btn-add">
        + Add Course
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Code</th>
            <th>Credit Hours</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->code }}</td>
            <td>{{ $course->credit_hours }}</td>

            <td class="actions">
                <a href="{{ route('course.edit',$course) }}"
                   class="btn btn-edit">
                    Edit
                </a>

                <form action="{{ route('course.destroy',$course) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete"
                            onclick="return confirm('Delete this course?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
