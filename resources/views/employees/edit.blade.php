@extends('layouts.app')
@section('title', 'Edit Employee')
@section('content')
<h1>Edit Employee</h1>
<form method="POST" action="{{ route('employees.update', $employee) }}">
    @csrf
    @method('PUT')

    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $employee->name) }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="role">Role</label>
    <select id="role" name="role" required>
        <option value="admin" @selected(old('role', $employee->role) === 'admin')>admin</option>
        <option value="operation" @selected(old('role', $employee->role) === 'operation')>operation</option>
    </select>
    @error('role') <div class="error">{{ $message }}</div> @enderror

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label for="password">New password (leave empty to keep the old one)</label>
    <input type="password" id="password" name="password" minlength="8">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <p><button type="submit">Update</button> <a href="{{ route('employees.index') }}">Back</a></p>
</form>
@endsection
