@extends('layouts.app')

@section('title','Enrollments')

@section('content')

<a href="{{ route('enrollment.create') }}" class="btn btn-add" style="float:right">
    + Add Enrollment
</a>

<br><br>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Student</th>
            <th>Course</th>
            <th>Professor</th>
            <th>Mark</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($enrollments as $enroll)
        <tr>
            <td>{{ $enroll->id }}</td>
            <td>{{ $enroll->student->name ?? 'N/A' }}</td>
            <td>{{ $enroll->course->name ?? 'N/A' }}</td>
            <td>{{ $enroll->professor->name ?? 'N/A' }}</td>
            <td>{{ $enroll->mark ?? '-' }}</td>
            <td>
                <a href="{{ route('enrollment.edit',$enroll) }}" class="btn btn-edit">Edit</a>
                <form action="{{ route('enrollment.destroy',$enroll) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
