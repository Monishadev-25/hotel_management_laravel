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
    .contact-section {
      padding: 60px 0;
    }
    .form-control {
      border-radius: 50px;
      padding: 12px 20px;
    }
    textarea.form-control {
      border-radius: 15px;
      height: 120px;
    }
    .btn-custom {
      background-color: #b08968;
      color: #fff;
      border-radius: 50px;
      padding: 10px 25px;
    }
    .btn-custom:hover {
      background-color: #91684a;
    }
    .contact-info {
      text-align: center;
      margin-top: 40px;
    }
    .contact-info i {
      font-size: 30px;
      color: #b08968;
      margin-bottom: 10px;
    }
</style>
<section class="sub-page-hero-section d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="hero-content text-center text-white">
        <h1 class="fw-bold">Contact</h1>
    </div>
</section>
<div class="container contact-section">
  <div class="row align-items-center">
    <!-- Left Side: Form -->
    <div class="col-md-6">
      <h6 class="text-uppercase text-muted">Getting Touch</h6>
      <h2 class="fw-bold mb-3">Contact Seapearl Resort Today</h2>
      <p class="text-muted mb-4">
        Reach out to us via phone, email, or through our convenient online form. 
        We look forward to hearing from you and helping you plan your unforgettable experience at Seapearl Resort.
      </p>

      <form>
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Full Name*" required>
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Email*" required>
        </div>
        <div class="mb-3">
          <textarea class="form-control" placeholder="Write Your Comment*" required></textarea>
        </div>
        <button type="submit" class="btn btn-custom">Send Message →</button>
      </form>
    </div>

    <!-- Right Side: Image -->
    <div class="col-md-6 text-center">
      <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e" 
           alt="Seapearl Resort" 
           class="img-fluid rounded shadow">
    </div>
  </div>

  <!-- Bottom Contact Info -->
  <div class="row contact-info mt-5">
    <div class="col-md-4">
      <i class="bi bi-geo-alt-fill"></i>
      <h6 class="fw-bold">SeaPearl Address</h6>
      <p class="text-muted">452 15th Street, Office 741, Ohio, DE 47754, USA</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-envelope-fill"></i>
      <h6 class="fw-bold">Email Address</h6>
      <p class="text-muted">info@seapearl.com</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-telephone-fill"></i>
      <h6 class="fw-bold">For Reservation</h6>
      <p class="text-muted">+21 454 451 2009</p>
    </div>
  </div>
</div>
@endsection