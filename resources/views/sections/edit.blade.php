{{-- Form to rename a section. --}}
@extends('layouts.app')
@section('title', 'Edit Section')
@section('content')
<h1>Edit Section</h1>
<form method="POST" action="{{ route('sections.update', $section) }}">
    {{-- @csrf adds the hidden token Laravel requires on every form. --}}
    @csrf
    {{-- HTML forms only send GET and POST, so this tells Laravel it is a PUT (update) request. --}}
    @method('PUT')
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $section->name) }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    {{-- Save, or go back to the list. --}}
    <p><button type="submit">Update</button> <a href="{{ route('sections.index') }}">Back</a></p>
</form>
@endsection
