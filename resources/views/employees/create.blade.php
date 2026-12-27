{{-- Form for an admin to add an employee. --}}
@extends('layouts.app')
@section('title', 'Add Employee')
@section('content')
<h1>Add Employee</h1>
<form method="POST" action="{{ route('employees.store') }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf

    {{-- Name field. --}}
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    {{-- Role dropdown; @selected keeps the previous choice after an error. --}}
    <label for="role">Role</label>
    <select id="role" name="role" required>
        <option value="admin" @selected(old('role') === 'admin')>admin</option>
        <option value="operation" @selected(old('role') === 'operation')>operation</option>
    </select>
    @error('role') <div class="error">{{ $message }}</div> @enderror

    {{-- Email used to log in. --}}
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    {{-- Initial password. --}}
    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>
    @error('password') <div class="error">{{ $message }}</div> @enderror

    {{-- Save, or go back to the list. --}}
    <p><button type="submit">Create</button> <a href="{{ route('employees.index') }}">Back</a></p>
</form>
@endsection
