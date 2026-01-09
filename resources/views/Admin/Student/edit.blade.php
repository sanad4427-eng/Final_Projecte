@extends('layouts.app')

@section('content')
<x-card>
    <h2 class="text-xl font-bold mb-4">Edit Student</h2>

    <form method="POST" action="{{ route('student.update', $student) }}">
        @csrf
        @method('PUT')

        <x-form-input
            label="Student Number"
            name="stNo"
            value="{{ old('stNo', $student->stNo) }}"
        />

        <x-form-input
            label="Student Name"
            name="name"
            value="{{ old('name', $student->name) }}"
        />

        <x-form-input
            label="Email"
            name="email"
            value="{{ old('email', $student->email) }}"
        />

        <x-form-input
            label="Password (leave blank to keep current)"
            name="password"
            type="password"
        />

        <x-form-input
            label="Average"
            name="avg"
            value="{{ old('avg', $student->avg) }}"
        />

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Status</label>
            <select name="status" class="w-full border px-3 py-2 rounded">
                <option value="active" {{ $student->status === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="notActive" {{ $student->status === 'notActive' ? 'selected' : '' }}>
                    Not Active
                </option>
                <option value="dismissed" {{ $student->status === 'dismissed' ? 'selected' : '' }}>
                    Dismissed
                </option>
            </select>
        </div>

        <x-button type="submit">Update</x-button>
    </form>
</x-card>
@endsection
