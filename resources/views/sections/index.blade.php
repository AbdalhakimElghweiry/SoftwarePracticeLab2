{{-- List of sections. Employees also get add, edit and delete controls. --}}
@extends('layouts.app')
@section('title', 'Sections')
@section('content')
<h1>Sections</h1>
{{-- Only logged-in employees see this button. --}}
@auth('employee')
    <a href="{{ route('sections.create') }}" class="button">+ Add Section</a>
@endauth

<table>
    <tr><th>ID</th><th>Name</th>@auth('employee')<th>Actions</th>@endauth</tr>
    {{-- One row per section; the @empty part is used when there are none. --}}
    @forelse ($sections as $section)
        <tr>
            <td>{{ $section->id }}</td>
            <td><a href="{{ route('sections.show', $section) }}">{{ $section->name }}</a></td>
            {{-- Edit and delete, employees only. --}}
            @auth('employee')
            <td>
                <a href="{{ route('sections.edit', $section) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('sections.destroy', $section) }}"
                      onsubmit="return confirm('Delete this section?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Delete</button>
                </form>
            </td>
            @endauth
        </tr>
    @empty
        <tr><td colspan="3">No sections yet.</td></tr>
    @endforelse
</table>
@endsection
