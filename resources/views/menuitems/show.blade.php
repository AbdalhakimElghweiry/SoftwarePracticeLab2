{{-- Details of one menu item. --}}
@extends('layouts.app')
@section('title', $menuItem->name)
@section('content')
<div class="card">
    <h1>{{ $menuItem->name }}</h1>
    <p><strong>Price:</strong> {{ $menuItem->price }}</p>
    <p><strong>Section:</strong> {{ $menuItem->section?->name ?? '-' }}</p>
    {{-- Edit link for employees only. --}}
    @auth('employee')
        <a href="{{ route('menuitems.edit', $menuItem) }}">Edit</a> |
    @endauth
    <a href="{{ route('menuitems.index') }}">Back</a>
</div>
@endsection
