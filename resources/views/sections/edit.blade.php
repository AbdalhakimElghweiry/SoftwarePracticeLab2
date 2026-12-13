@extends('layouts.app')
@section('title', 'Edit Section')
@section('content')
<h1>Edit Section</h1>
<form method="POST" action="{{ route('sections.update', $section) }}">
    @csrf
    @method('PUT')
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $section->name) }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <p><button type="submit">Update</button> <a href="{{ route('sections.index') }}">Back</a></p>
</form>
@endsection
