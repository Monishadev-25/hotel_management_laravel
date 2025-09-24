{{-- resources/views/bookings/create.blade.php --}}
@extends('layouts.web.app')

@section('content')
<div class="container py-5">
    <h2>Book: {{ $room->name }}</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('bookings.store', $room->id) }}">
        @csrf
        <div class="mb-3">
            <label>Check-in Date</label>
            <input type="date" name="check_in" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Check-out Date</label>
            <input type="date" name="check_out" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Number of Rooms</label>
            <input type="number" name="rooms" class="form-control" value="1" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary">Confirm Booking</button>
    </form>
</div>
@endsection
