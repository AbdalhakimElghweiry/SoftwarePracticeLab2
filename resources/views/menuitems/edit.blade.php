{{-- Form to edit a menu item, filled with its current values. --}}
@extends('layouts.app')
@section('title', 'Edit Menu Item')
@section('content')
<h1>Edit Menu Item</h1>
<form method="POST" action="{{ route('menuitems.update', $menuItem) }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf
    {{-- HTML forms only send GET and POST, so this tells Laravel it is a PUT (update) request. --}}
    @method('PUT')

    {{-- Name. --}}
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $menuItem->name) }}" maxlength="20" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    {{-- Price. --}}
    <label for="price">Price</label>
    <input type="number" id="price" name="price" value="{{ old('price', $menuItem->price) }}" min="1" step="1" required>
    @error('price') <div class="error">{{ $message }}</div> @enderror

    {{-- Section dropdown with the item's section selected. --}}
    <label for="section_id">Section</label>
    <select id="section_id" name="section_id" required>
        @foreach ($sections as $section)
            <option value="{{ $section->id }}" @selected((int) old('section_id', $menuItem->section_id) === $section->id)>
                {{ $section->name }}
            </option>
        @endforeach
    </select>
    @error('section_id') <div class="error">{{ $message }}</div> @enderror

    {{-- Save, or go back to the list. --}}
    <p><button type="submit">Update</button> <a href="{{ route('menuitems.index') }}">Back</a></p>
</form>
@endsection
