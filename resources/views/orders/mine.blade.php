{{-- The logged-in customer's order history. --}}
@extends('layouts.app')
@section('title', 'My orders')
@section('content')
<h1>My orders</h1>

{{-- One card per order. --}}
@forelse ($orders as $order)
    <div class="card order-card">
        <p><strong>Order #{{ $order->id }}</strong> &middot; {{ $order->created_at->format('Y-m-d H:i') }}
           &middot; Status: <strong class="status-badge status-{{ $order->status }}">{{ $order->status }}</strong></p>
        {{-- The lines of this order, with subtotals and the total. --}}
        <table>
            <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
            @foreach ($order->items as $line)
                <tr>
                    <td>{{ $line->menuItem->name }}</td>
                    <td>{{ $line->qty }}</td>
                    <td>{{ $line->price }}</td>
                    <td>{{ $line->price * $line->qty }}</td>
                </tr>
            @endforeach
            <tr><th colspan="3">Total</th><th>{{ $order->total }}</th></tr>
        </table>
    </div>
{{-- Shown when there are no orders yet. --}}
@empty
    <p>You have no orders yet. <a href="{{ route('cart.index') }}">Go to your cart</a>.</p>
@endforelse
@endsection
