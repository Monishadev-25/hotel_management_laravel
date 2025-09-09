@extends('layouts.web.app')

@section('content')
<style>
    .sub-page-hero-section {
        position: relative;
        height: 40vh;
        background: url('/images/hero.jpg') no-repeat center center/cover;
    }
    .sub-page-hero-section .overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
    }
    .hero-content {
        position: relative;
        z-index: 2;
        font-family: 'Jost', sans-serif;
    }
</style>
<section class="sub-page-hero-section d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="hero-content text-center text-white">
        <h1 class="fw-bold">Rooms</h1>
    </div>
</section>
<div class="container py-5">
    <div class="row">
        @foreach($rooms as $room)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    {{-- Room Image --}}
                    @if($room->images && count($room->images) > 0)
                        <img src="{{ asset('images/hero.jpg') }}" class="card-img-top" alt="{{ $room->name }}" style="height:250px; object-fit:cover;">
                    @else
                        <img src="{{ asset('images/hero.jpg') }}" class="card-img-top" alt="No image" style="height:250px; object-fit:cover;">
                    @endif

                    {{-- Room Info --}}
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $room->name }}</h5>
                        <p class="text-muted mb-0">{{ $room->type }}</p>
                        <p class="fw-bold text-danger mt-2">₹{{ number_format($room->price_per_night, 2) }} / per night</p>
                    </div>
                </div>



            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $rooms->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
