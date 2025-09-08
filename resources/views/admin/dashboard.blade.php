@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
    <h1>Welcome to Dashboard</h1>
    <form method="POST" action="{{ url('/admin/logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endsection
