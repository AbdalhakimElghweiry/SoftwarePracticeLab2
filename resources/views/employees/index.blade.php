@extends('layouts.app')
@section('title', 'Employees')
@section('content')
<h1>Employees</h1>
<a href="{{ route('employees.create') }}" class="button">+ Add Employee</a>

<table>
    <tr><th>ID</th><th>Name</th><th>Role</th><th>Email</th><th>Actions</th></tr>
    @forelse ($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td><a href="{{ route('employees.show', $employee) }}">{{ $employee->name }}</a></td>
            <td>{{ $employee->role }}</td>
            <td>{{ $employee->email }}</td>
            <td>
                <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('employees.destroy', $employee) }}"
                      onsubmit="return confirm('Delete this employee?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No employees yet.</td></tr>
    @endforelse
</table>
@endsection
