<!-- Top Info Bar -->
<div class="bg-dark text-white py-2 small">
    <div class="container d-flex justify-content-between align-items-center">
        <span>
            <i class="fa fa-map-marker-alt me-2"></i>
            1247/Plot No. 39, 15th Phase, USA
        </span>
        <span>
            Follow Us: 
            <a href="#" class="text-white ms-2"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="text-white ms-2"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-white ms-2"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="text-white ms-2"><i class="fab fa-youtube"></i></a>
        </span>
    </div>
</div>

<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/logo.png') }}" alt="Hoteler Logo" height="40">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/rooms') }}">Rooms</a></li>
                <!-- 
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pages</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">About Us</a></li>
                        <li><a class="dropdown-item" href="#">Gallery</a></li>
                    </ul>
                </li> 
                -->
                <li class="nav-item"><a class="nav-link" href="#">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                <li class="nav-item">
                    @auth
                        <a class="nav-link" href="{{ url('/account') }}">Account</a>
                    @else
                        <a class="nav-link" href="{{ url('/login') }}?redirect=account">Account</a>
                    @endauth
                </li>
            </ul>
        </div>

        <div class="d-none d-lg-block">
            <a href="#" class="text-dark me-3"><i class="fa fa-search"></i></a>
            <a href="#" class="text-dark"><i class="fa fa-bars"></i></a>
        </div>
    </div>
</nav>

<!-- Page Header / Breadcrumb -->
<!-- 
<section class="page-header text-white text-center d-flex align-items-center" style="background-image: url('{{ asset('images/header-bg.jpg') }}'); background-size: cover; background-position: center; height: 250px;">
    <div class="container">
        <h1 class="display-5 fw-bold">@yield('page-title', 'Rooms')</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="/" class="text-white">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">@yield('breadcrumb', 'Rooms')</li>
            </ol>
        </nav>
    </div>
</section> 
-->
