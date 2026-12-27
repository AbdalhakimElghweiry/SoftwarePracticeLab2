{{-- Customer registration form. --}}
@extends('layouts.app')
@section('title', 'Register')
@section('content')
<h1>Register</h1>
<form method="POST" action="{{ route('customers.register.store') }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf

    {{-- Each field keeps its value after an error (old) and shows its own message. --}}
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="phone_number">Phone number</label>
    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
    @error('phone_number') <div class="error">{{ $message }}</div> @enderror

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    {{-- Password, at least 8 characters. --}}
    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>
    @error('password') <div class="error">{{ $message }}</div> @enderror

    {{-- Submit button and a link to login. --}}
    <p><button type="submit">Register</button> <a href="{{ route('customers.login') }}">I have an account</a></p>
</form>
@endsection
