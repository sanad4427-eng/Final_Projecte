@extends('layouts.app')

@section('content')
<h2>Add Professor</h2>

<form method="POST" action="{{ route('professor.store') }}">
    @csrf

    <label>Name</label>
    <input type="text" name="name"><br><br>

    <label>Email</label>
    <input type="email" name="email"><br><br>

    <label>Specialization</label>
    <input type="text" name="specialization"><br><br>

    <button type="submit">Save</button>
</form>
@endsection
