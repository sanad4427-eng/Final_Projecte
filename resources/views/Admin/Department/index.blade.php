@extends('layouts.app')

@section('title','Departments')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">
    <h3>Departments</h3>

    <a href="{{ route('department.create') }}" class="btn btn-add">
        + Add Department
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Symbol</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($departments as $department)
        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->name }}</td>
            <td>{{ $department->symbol }}</td>

            <td class="actions">
                <a href="{{ route('department.edit',$department) }}"
                   class="btn btn-edit">
                    Edit
                </a>

                <form action="{{ route('department.destroy',$department) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete"
                            onclick="return confirm('Delete this department?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
