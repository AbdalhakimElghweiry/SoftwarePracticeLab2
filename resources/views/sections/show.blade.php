{{-- One section and the menu items in it. --}}
@extends('layouts.app')
@section('title', $section->name)
@section('content')
<h1>{{ $section->name }}</h1>
<table>
    <tr><th>ID</th><th>Name</th><th>Price</th></tr>
    {{-- One row per item in the section. --}}
    @forelse ($section->menuItems as $menuItem)
        <tr>
            <td>{{ $menuItem->id }}</td>
            <td><a href="{{ route('menuitems.show', $menuItem) }}">{{ $menuItem->name }}</a></td>
            <td>{{ $menuItem->price }}</td>
        </tr>
    @empty
        <tr><td colspan="3">No menu items in this section.</td></tr>
    @endforelse
</table>
<p><a href="{{ route('sections.index') }}">Back</a></p>
@endsection
