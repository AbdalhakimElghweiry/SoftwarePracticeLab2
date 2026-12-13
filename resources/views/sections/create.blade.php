@extends('layouts.app')
@section('title', 'Add Section')
@section('content')
<h1>Add Section</h1>
<form method="POST" action="{{ route('sections.store') }}">
    @csrf
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <p><button type="submit">Create</button> <a href="{{ route('sections.index') }}">Back</a></p>
</form>
@endsection
