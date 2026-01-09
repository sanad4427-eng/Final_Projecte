@extends('layouts.app')

@section('title', 'Add Department')

@section('content')
<x-card>
    <h2 class="text-xl font-bold mb-4">Add New Department</h2>

    <form action="{{ route('department.store') }}" method="POST">
        @csrf

        <x-form-input 
            label="Department Name" 
            name="name" 
        />

        <x-button>Save</x-button>
    </form>
</x-card>
@endsection
