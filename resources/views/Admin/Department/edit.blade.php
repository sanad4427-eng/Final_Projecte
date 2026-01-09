@extends('layouts.app')

@section('title', 'Edit Department')

@section('content')
<x-card>
    <h2 class="text-xl font-bold mb-4">Edit Department</h2>

    <form action="{{ route('department.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')

        <x-form-input label="Department Name" name="name" value="{{ $department->name }}" />
        <x-form-input label="Symbol" name="symbol" value="{{ $department->symbol }}" />

        <x-button>Update</x-button>
    </form>
</x-card>
@endsection
