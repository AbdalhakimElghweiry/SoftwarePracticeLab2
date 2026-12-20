@extends('layouts.app')
@section('title', 'My cart')
@section('content')
<h1>My cart</h1>
@error('cart') <div class="alert alert-error">{{ $message }}</div> @enderror

<table>
    <tr><th>Item</th><th>Section</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
    @forelse ($cartItems as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->section?->name ?? '-' }}</td>
            <td>{{ $item->price }}</td>
            <td>
                <form class="inline" method="POST" action="{{ route('cart.update', $item) }}">
                    @csrf
                    @method('PATCH')
                    <input type="number" name="qty" value="{{ $item->pivot->qty }}" min="1" max="99" required style="width:70px">
                    <button type="submit">Update</button>
                </form>
            </td>
            <td>{{ $item->price * $item->pivot->qty }}</td>
            <td>
                <form class="inline" method="POST" action="{{ route('cart.destroy', $item) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Your cart is empty.</td></tr>
    @endforelse
    <tr><th colspan="4">Total</th><th colspan="2">{{ $total }}</th></tr>
</table>

@if ($cartItems->isNotEmpty())
    <form method="POST" action="{{ route('orders.store') }}" style="margin-top:12px">
        @csrf
        <button type="submit">Place order</button>
    </form>
@endif

<h2>Add items</h2>
<table>
    <tr><th>Item</th><th>Section</th><th>Price</th><th>Add</th></tr>
    @foreach ($menuItems as $menuItem)
        <tr>
            <td>{{ $menuItem->name }}</td>
            <td>{{ $menuItem->section?->name ?? '-' }}</td>
            <td>{{ $menuItem->price }}</td>
            <td>
                <form class="inline" method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                    <input type="number" name="qty" value="1" min="1" max="99" style="width:70px">
                    <button type="submit">Add</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
