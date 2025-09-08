@extends('layouts.web.app')

@section('content')
<style>
.hero-section {
    position: relative;
    height: 80vh;
    background: url('/images/hero.jpg') no-repeat center center/cover;
}
.hero-section .overlay {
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
.button-color {
    background-color: #AD7E54;
    color:#fff;
}

/* Special Offer Section */
.special-offer h2 {
    font-size: 45px;
    font-weight: 600;
    font-family: 'Jost', sans-serif;
}
.special-offer .offer-card {
    position: relative;
    overflow: hidden;
}
.special-offer .offer-card img {
    width: 100%;
    transition: 0.3s ease;
}
.special-offer .offer-card:hover img {
    transform: scale(1.05);
}
.special-offer .offer-title {
    position: absolute;
    bottom: 10px; left: 20px;
    background: rgba(0,0,0,0.6);
    color: #fff;
    padding: 8px 15px;
    font-size: 18px;
}

/* Activities Section */
.activities {
    margin-top: 100px;
}
.activities h2 {
    font-size: 36px;
    font-weight: 600;
    font-family: 'Jost', sans-serif;
}
.activities .icon-text {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}
.activities .icon-text i {
    font-size: 22px;
    color: #AD7E54;
    margin-right: 10px;
}
/*booking box*/
 .booking-section {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 900px;
        margin: 40px auto;
    }

.booking-item {
    position: relative; /* add this */
    flex: 1;
    margin: 0 10px;
    display: flex;
    flex-direction: column;
}

    .booking-item label {
        font-weight: 600;
        color: #444;
        margin-bottom: 5px;
    }

    .booking-item input,
    .booking-item select {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
    }

    .booking-btn {
        background: #000;
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        padding: 12px 24px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .booking-btn:hover {
        background: #333;
    }

    .guest-dropdown {
        position: absolute;
        top: 70px;
        left: 0;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 15px;
        display: none;
        z-index: 100;
        width: 250px;
    }

    .guest-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 10px 0;
    }

    .guest-controls button {
        border: 1px solid #ccc;
        background: #fff;
        padding: 4px 10px;
        cursor: pointer;
        font-size: 16px;
    }

    .guest-controls span {
        margin: 0 8px;
        font-weight: bold;
    }
</style>

<!-- Hero Section -->
<section class="hero-section d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="hero-content text-center text-white">
        <h5 class="fw-bold">Welcome to Hoteler</h5>
        <h1 class="fw-medium" style="font-size:100px;">Book Your Dream Hotel<br> With Hoteler</h1>
        <p class="lead">Experience the finest luxury and comfort</p>
        <a href="#book" class="btn btn-lg mt-3 button-color rounded-0 px-5">Book Now</a>
    </div>
</section>

<div class="booking-section">
    <!-- Check In -->
    <div class="booking-item">
        <label for="checkin">Check In</label>
        <input type="date" id="checkin" name="checkin" value="{{ date('Y-m-d') }}">
    </div>

    <!-- Check Out -->
    <div class="booking-item">
        <label for="checkout">Check Out</label>
        <input type="date" id="checkout" name="checkout" value="{{ date('Y-m-d', strtotime('+1 day')) }}">
    </div>

    <!-- Guests -->
    <div class="booking-item">
        <label for="guests">Guests</label>
        <input type="text" id="guests" readonly value="1 Room, 1 Adult, 0 Child">

        <!-- Guest Dropdown -->
        <div class="guest-dropdown" id="guestDropdown">
            <div class="guest-row">
                <span>Rooms</span>
                <div class="guest-controls">
                    <button type="button" onclick="updateGuest('rooms', -1)">−</button>
                    <span id="roomsCount">1</span>
                    <button type="button" onclick="updateGuest('rooms', 1)">+</button>
                </div>
            </div>
            <div class="guest-row">
                <span>Adults</span>
                <div class="guest-controls">
                    <button type="button" onclick="updateGuest('adults', -1)">−</button>
                    <span id="adultsCount">1</span>
                    <button type="button" onclick="updateGuest('adults', 1)">+</button>
                </div>
            </div>
            <div class="guest-row">
                <span>Children</span>
                <div class="guest-controls">
                    <button type="button" onclick="updateGuest('children', -1)">−</button>
                    <span id="childrenCount">0</span>
                    <button type="button" onclick="updateGuest('children', 1)">+</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Button -->
    <div class="booking-item" style="flex:0;">
        <button class="booking-btn">CHECK NOW</button>
    </div>
</div>

<!-- Special Offers Section -->
<section class="special-offer container text-center py-5">
    <h5 class="text-muted">What We Offer</h5>
    <h2 class="mb-5">Get Our Special Offer</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="offer-card">
                <img src="/images/service1.jpg" alt="Family Discount">
                <div class="offer-title">Family Discount</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="offer-card">
                <img src="/images/service2.jpg" alt="Couples Offer">
                <div class="offer-title">Couples Offer</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="offer-card">
                <img src="/images/service3.jpg" alt="Buy One Get One">
                <div class="offer-title">Buy One Get One</div>
            </div>
        </div>
    </div>
</section>

<!-- Activities Section -->
<section class="activities container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h5 class="text-muted">Luxury Hoteler</h5>
            <h2 class="mb-4">We Provide Outdoor Activities To All Visitors</h2>
            <p class="text-muted">San Francisco has hills with views, the coast, excellent food & has been voted the happiest, healthiest and fittest city in the States many times.</p>

            <div class="icon-text">
                <i class="bi bi-brightness-high"></i>
                <span>The Best Lighting</span>
            </div>
            <div class="icon-text">
                <i class="bi bi-droplet"></i>
                <span>The Best Swimming</span>
            </div>

            <ul class="list-unstyled mt-3">
                <li>✔ It is a long fact that a reader will be distracted</li>
                <li>✔ Lorem Ipsum is dummy of the printing industry</li>
            </ul>
        </div>
        <div class="col-md-6">
            <div class="row g-3">
                <div class="col-6">
                    <img src="/images/service1.jpg" class="img-fluid rounded" alt="">
                </div>
                <div class="col-6">
                    <img src="/images/service2.jpg" class="img-fluid rounded" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const guestInput = document.getElementById('guests');
    const guestDropdown = document.getElementById('guestDropdown');

    let rooms = 1, adults = 1, children = 0;

    // Toggle dropdown
    guestInput.addEventListener('click', () => {
        guestDropdown.style.display =
            guestDropdown.style.display === 'block' ? 'none' : 'block';
    });

    // Expose updateGuest globally so inline onclick works
    window.updateGuest = function(type, change) {
        if (type === 'rooms') {
            rooms = Math.max(1, rooms + change);
            document.getElementById('roomsCount').innerText = rooms;
        } else if (type === 'adults') {
            adults = Math.max(1, adults + change);
            document.getElementById('adultsCount').innerText = adults;
        } else if (type === 'children') {
            children = Math.max(0, children + change);
            document.getElementById('childrenCount').innerText = children;
        }
        guestInput.value = `${rooms} Room${rooms>1?'s':''}, ${adults} Adult${adults>1?'s':''}, ${children} Child${children>1?'ren':''}`;
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!guestInput.contains(e.target) && !guestDropdown.contains(e.target)) {
            guestDropdown.style.display = 'none';
        }
    });
});
</script>
@endsection
