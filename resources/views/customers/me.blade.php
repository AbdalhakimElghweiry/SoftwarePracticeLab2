@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<div class="card">
    <h1>{{ $customer->name }}</h1>
    <p><strong>Email:</strong> {{ $customer->email }}</p>
    <p><strong>Phone:</strong> {{ $customer->phone_number }}</p>
    <p><a href="{{ route('cart.index') }}">Go to my cart</a></p>
    <form method="POST" action="{{ route('customers.logout') }}">
        @csrf
        <button type="submit">Log out</button>
    </form>
</div>
@endsection
