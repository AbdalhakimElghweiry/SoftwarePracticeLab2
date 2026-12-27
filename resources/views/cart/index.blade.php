{{-- Cart page: cart lines and total, "Place order", and a list of items to add. --}}
@extends('layouts.app')
@section('title', 'My cart')
@section('content')
<h1>My cart</h1>
{{-- Shown when trying to order an empty cart. --}}
@error('cart') <div class="alert alert-error">{{ $message }}</div> @enderror

{{-- Current contents of the cart. --}}
<table>
    <tr><th>Item</th><th>Section</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
    {{-- One row per cart item; the @empty part is used when there are none. --}}
    @forelse ($cartItems as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->section?->name ?? '-' }}</td>
            <td>{{ $item->price }}</td>
            <td>
                {{-- Change the quantity (sends PATCH to cart.update). --}}
                <form class="inline" method="POST" action="{{ route('cart.update', $item) }}">
                    @csrf
                    @method('PATCH')
                    <input type="number" name="qty" value="{{ $item->pivot->qty }}" min="1" max="99" required class="qty-input">
                    <button type="submit" class="btn-secondary">Update</button>
                </form>
            </td>
            <td>{{ $item->price * $item->pivot->qty }}</td>
            <td>
                {{-- Remove this item (sends DELETE to cart.destroy). --}}
                <form class="inline" method="POST" action="{{ route('cart.destroy', $item) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Remove</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Your cart is empty.</td></tr>
    @endforelse
    {{-- Total price, calculated in the controller. --}}
    <tr><th colspan="4">Total</th><th colspan="2">{{ $total }}</th></tr>
</table>

{{-- The order button only appears if the cart has items. --}}
@if ($cartItems->isNotEmpty())
    <form method="POST" action="{{ route('orders.store') }}" class="order-submit-form">
        @csrf
        <button type="submit">Place order</button>
    </form>
@endif

{{-- Menu items that can be added to the cart. --}}
<h2>Add items</h2>
<table>
    <tr><th>Item</th><th>Section</th><th>Price</th><th>Add</th></tr>
    @foreach ($menuItems as $menuItem)
        <tr>
            <td>{{ $menuItem->name }}</td>
            <td>{{ $menuItem->section?->name ?? '-' }}</td>
            <td>{{ $menuItem->price }}</td>
            <td>
                {{-- Add this item with the chosen quantity (sends POST to cart.store). --}}
                <form class="inline" method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $menuItem->id }}">
                    <input type="number" name="qty" value="1" min="1" max="99" class="qty-input">
                    <button type="submit">Add</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
