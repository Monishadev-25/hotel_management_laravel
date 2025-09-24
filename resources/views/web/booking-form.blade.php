@extends('layouts.web.app')

@section('content')
<div class="container">
    <h2>Book {{ $room->name }}</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST">
        @csrf
        <input type="hidden" name="room_type_id" value="{{ $room->id }}">

        <div class="mb-3">
            <label>Check-in Date</label>
            <input type="date" name="check_in" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Check-out Date</label>
            <input type="date" name="check_out" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Guests</label>
            <input type="number" name="guests" class="form-control" min="1" required>
        </div>

        <div class="mb-3">
            <label>Rooms</label>
            <input type="number" name="rooms" class="form-control" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Confirm Booking</button>
    </form>
</div>
@endsection
