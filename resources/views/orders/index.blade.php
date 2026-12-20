@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<h1>Orders</h1>

@forelse ($orders as $order)
    <div class="card" style="margin-bottom:16px">
        <p><strong>Order #{{ $order->id }}</strong> &middot; {{ $order->customer->name }}
           &middot; {{ $order->created_at->format('Y-m-d H:i') }}</p>
        <ul>
            @foreach ($order->items as $line)
                <li>{{ $line->qty }} x {{ $line->menuItem->name }} ({{ $line->price }} each)</li>
            @endforeach
        </ul>
        <p><strong>Total:</strong> {{ $order->total }}</p>

        <form method="POST" action="{{ route('orders.status', $order) }}">
            @csrf
            @method('PATCH')
            <select name="status" style="width:auto">
                @foreach (['pending', 'preparing', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button type="submit">Update status</button>
            @error('status') <span class="error">{{ $message }}</span> @enderror
        </form>
    </div>
@empty
    <p>No orders yet.</p>
@endforelse
@endsection
