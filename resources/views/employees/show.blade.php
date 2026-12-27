{{-- Details of one employee. --}}
@extends('layouts.app')
@section('title', $employee->name)
@section('content')
<div class="card">
    <h1>{{ $employee->name }}</h1>
    <p><strong>Role:</strong> {{ $employee->role }}</p>
    <p><strong>Email:</strong> {{ $employee->email }}</p>
    {{-- Edit this employee, or go back to the list. --}}
    <a href="{{ route('employees.edit', $employee) }}">Edit</a> |
    <a href="{{ route('employees.index') }}">Back</a>
</div>
@endsection
