@extends('layouts.app')
@section('title', 'Menu Items')
@section('content')
<h1>Menu Items</h1>
@auth('employee')
    <a href="{{ route('menuitems.create') }}" class="button">+ Add Menu Item</a>
@endauth

<table>
    <tr><th>ID</th><th>Name</th><th>Price</th><th>Section</th>@auth('employee')<th>Actions</th>@endauth</tr>
    @forelse ($menuItems as $menuItem)
        <tr>
            <td>{{ $menuItem->id }}</td>
            <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
            <td>{{ $menuItem->price }}</td>
            <td>{{ $menuItem->section?->name ?? '-' }}</td>
            @auth('employee')
            <td>
                <a href="{{ route('menuitems.edit', $menuItem) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('menuitems.destroy', $menuItem) }}"
                      onsubmit="return confirm('Delete this menu item?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
            @endauth
        </tr>
    @empty
        <tr><td colspan="5">No menu items yet.</td></tr>
    @endforelse
</table>
@endsection
