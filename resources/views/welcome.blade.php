{{-- Home page. --}}
@extends('layouts.app')
@section('title', 'Home')
@section('content')
<h1>Restaurant</h1>
<p><a href="{{ route('menuitems.index') }}" class="button">See the menu</a></p>
@endsection
