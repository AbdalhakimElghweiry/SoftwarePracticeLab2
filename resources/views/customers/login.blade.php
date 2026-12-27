{{-- Customer login form. --}}
@extends('layouts.app')
@section('title', 'Customer login')
@section('content')
<h1>Customer login</h1>
<form method="POST" action="{{ route('customers.login.attempt') }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf

    {{-- old() refills the field after an error; @error shows the field's message. --}}
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    {{-- Password field (never refilled). --}}
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    @error('password') <div class="error">{{ $message }}</div> @enderror

    {{-- Submit button and a link to registration. --}}
    <p><button type="submit">Log in</button> <a href="{{ route('customers.register') }}">Create account</a></p>
</form>
@endsection
