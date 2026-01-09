@extends('layouts.app')

@section('title','Professors')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px">
    <h3>Professors</h3>

    {{-- زر الإضافة على اليمين --}}
    <a href="{{ route('professor.create') }}" class="btn btn-add">
        + Add Professor
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Specialization</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($professors as $professor)
        <tr>
            <td>{{ $professor->id }}</td>
            <td>{{ $professor->name }}</td>
            <td>{{ $professor->email }}</td>
            <td>{{ $professor->specialization }}</td>
            <td class="actions">

                {{-- Edit --}}
                <a href="{{ route('professor.edit',$professor) }}"
                   class="btn btn-edit">
                    Edit
                </a>

                {{-- Delete --}}
                <form action="{{ route('professor.destroy',$professor) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete"
                            onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
