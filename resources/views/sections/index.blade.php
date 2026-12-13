@extends('layouts.app')
@section('title', 'Sections')
@section('content')
<h1>Sections</h1>
@auth('employee')
    <a href="{{ route('sections.create') }}" class="button">+ Add Section</a>
@endauth

<table>
    <tr><th>ID</th><th>Name</th>@auth('employee')<th>Actions</th>@endauth</tr>
    @forelse ($sections as $section)
        <tr>
            <td>{{ $section->id }}</td>
            <td><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
            @auth('employee')
            <td>
                <a href="{{ route('sections.edit', $section) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('sections.destroy', $section) }}"
                      onsubmit="return confirm('Delete this section?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
            @endauth
        </tr>
    @empty
        <tr><td colspan="3">No sections yet.</td></tr>
    @endforelse
</table>
@endsection
