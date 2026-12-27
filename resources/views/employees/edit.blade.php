{{-- Form to edit an employee. --}}
@extends('layouts.app')
@section('title', 'Edit Employee')
@section('content')
<h1>Edit Employee</h1>
<form method="POST" action="{{ route('employees.update', $employee) }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf
    {{-- HTML forms only send GET and POST, so this tells Laravel it is a PUT (update) request. --}}
    @method('PUT')

    {{-- old() prefers what was just typed, otherwise the saved value. --}}
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    {{-- Role dropdown with the current role selected. --}}
    <label for="role">Role</label>
    <select id="role" name="role" required>
        <option value="admin" @selected(old('role', $employee->role) === 'admin')>admin</option>
        <option value="operation" @selected(old('role', $employee->role) === 'operation')>operation</option>
    </select>
    @error('role') <div class="error">{{ $message }}</div> @enderror

    {{-- Email used to log in. --}}
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    {{-- Leaving the password empty keeps the current one. --}}
    <label for="password">New password (leave empty to keep the old one)</label>
    <input type="password" id="password" name="password" minlength="8">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    {{-- Save, or go back to the list. --}}
    <p><button type="submit">Update</button> <a href="{{ route('employees.index') }}">Back</a></p>
</form>
@endsection
