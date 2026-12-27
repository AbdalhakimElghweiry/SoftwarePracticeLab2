{{-- All orders, for employees. --}}
@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<h1>Orders</h1>

{{-- One card per order. --}}
@forelse ($orders as $order)
    <div class="card order-card">
        <p><strong>Order #{{ $order->id }}</strong> &middot; {{ $order->customer->name }}
           &middot; {{ $order->created_at->format('Y-m-d H:i') }}
           &middot; <span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span></p>
        {{-- The ordered items, with the price at the time of ordering. --}}
        <ul>
            @foreach ($order->items as $line)
                <li>{{ $line->qty }} x {{ $line->menuItem->name }} ({{ $line->price }} each)</li>
            @endforeach
        </ul>
        <p><strong>Total:</strong> {{ $order->total }}</p>

        {{-- Change the order status (sends PATCH to orders.status). --}}
        <form method="POST" action="{{ route('orders.status', $order) }}" class="order-actions">
            @csrf
            @method('PATCH')
            <select name="status" class="status-select">
                @foreach (['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary">Update status</button>
            @error('status') <span class="error">{{ $message }}</span> @enderror
        </form>
    </div>
@empty
    <p>No orders yet.</p>
@endforelse
@endsection
