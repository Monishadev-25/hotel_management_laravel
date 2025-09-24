@extends('layouts.web.app')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Left Side: Room Details --}}
        <div class="col-md-8">
            {{-- Room Images --}}
            @if($room->images && count($room->images) > 0)
                <img src="{{ asset('storage/' . $room->images[0]) }}"
                     class="img-fluid rounded mb-3 w-100"
                     alt="{{ $room->name }}"
                     style="height:400px; object-fit:cover;">
            @else
                <img src="{{ asset('images/no-image.jpg') }}"
                     class="img-fluid rounded mb-3 w-100"
                     alt="No image">
            @endif

            {{-- Gallery --}}
            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach($room->images ?? [] as $img)
                    <a data-fancybox="gallery"
                       href="{{ asset('storage/' . $img) }}"
                       data-caption="{{ $room->name }}">
                        <img src="{{ asset('storage/' . $img) }}"
                             class="img-thumbnail"
                             style="width:120px; height:90px; object-fit:cover;">
                    </a>
                @endforeach
            </div>

            {{-- About / Description --}}
            <h3>About Accommodation</h3>
            <p>{{ $room->description ?? 'No description available.' }}</p>

            {{-- Facilities --}}
            <h5>Facilities</h5>
            <ul class="list-unstyled row">
                @if($room->amenities && is_array($room->amenities))
                    @foreach($room->amenities as $amenity)
                        <li class="col-md-4 mb-2">- {{ $amenity }}</li>
                    @endforeach
                @else
                    <li>No amenities listed.</li>
                @endif
            </ul>
        </div>

        {{-- Right Side: Booking Form --}}
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h4 class="mb-3">Reservation</h4>
                <p class="text-primary h5 mb-4">₹{{ number_format($room->price_per_night, 2) }} / Night</p>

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
                        <label>Rooms</label>
                        <input type="number" name="rooms" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="mb-3">
                        <label>Guests</label>
                        <input type="number" name="guests" class="form-control" min="1" value="1" required>
                    </div>

                    {{-- Extra Services (Optional) --}}
                    <div class="mb-3">
                        <label class="d-block">Extra Services</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="extras[]" value="room_clean" id="room_clean">
                            <label class="form-check-label" for="room_clean">Room Clean - ₹20/Night</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="extras[]" value="wellness_spa" id="wellness_spa">
                            <label class="form-check-label" for="wellness_spa">Wellness & Spa - ₹10/Person</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="extras[]" value="massage" id="massage">
                            <label class="form-check-label" for="massage">Massage - ₹15/Person</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Book Room Now</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
