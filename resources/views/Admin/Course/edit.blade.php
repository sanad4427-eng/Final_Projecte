@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Edit Course</h4>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('course.update', $course) }}">
            @csrf
            @method('PUT')

            <x-form-input label="Course Code" name="code" :value="$course->code" />
            <x-form-input label="Course Name" name="name" :value="$course->name" />
            <x-form-input label="Credit Hours" name="credit_hours" :value="$course->credit_hours" />

            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-control">
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ $course->department_id == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <x-button>Update</x-button>
        </form>
    </div>
</div>
@endsection
