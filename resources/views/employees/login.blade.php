{{-- Employee login form. --}}
@extends('layouts.app')
@section('title', 'Employee login')
@section('content')
<h1>Employee login</h1>
<form method="POST" action="{{ route('employee.login.attempt') }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    {{-- Password field. --}}
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <p><button type="submit">Log in</button></p>
</form>
@endsection
