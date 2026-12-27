{{-- Profile page of the logged-in customer. --}}
@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<div class="card">
    <h1>{{ $customer->name }}</h1>
    {{-- Account details (Blade escapes output to prevent XSS). --}}
    <p><strong>Email:</strong> {{ $customer->email }}</p>
    <p><strong>Phone:</strong> {{ $customer->phone_number }}</p>
    <p><a href="{{ route('cart.index') }}">Go to my cart</a></p>
    {{-- Logout uses a POST form, not a link. --}}
    <form method="POST" action="{{ route('customers.logout') }}">
        @csrf
        <button type="submit" class="btn-danger">Log out</button>
    </form>
</div>
@endsection
