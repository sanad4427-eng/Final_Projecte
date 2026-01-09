@extends('layouts.app')

@section('content')
<x-card title="Add Course">

<form method="POST" action="{{ route('course.store') }}">
    @csrf 

    <x-form-input label="Course Code" name="code" />
    <x-form-input label="Course Name" name="name" />

    <x-form-input 
        label="Credit Hours" 
        name="credit_hours" 
        type="number" 
    />

    <select name="department_id" required>
        <option value="">Select Department</option>
        @foreach($departments as $department)
            <option value="{{ $department->id }}">
                {{ $department->name }}
            </option>
        @endforeach
    </select>

    <button type="submit">Save</button>
</form>

</x-card>
@endsection
