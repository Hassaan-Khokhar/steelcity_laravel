@extends('layouts.app')

@section('title', 'About Us - SteelCity Construction')

@section('content')
<!-- Page Header -->
<div class="page-header" style="background-image: url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');">
    <div class="overlay"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">About Us</h1>
        <p class="lead">Building Trust & Excellence Since 1998</p>
    </div>
</div>

<div class="container">
    
    <!-- Our Story Section -->
    <section class="mb-5 pb-5 border-bottom">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Construction Site" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <span class="text-orange fw-bold text-uppercase">Who We Are</span>
                <h2 class="mb-4">We Build Your Visions <br>With Precision</h2>
                <p class="text-secondary mb-4">SteelCity Construction was founded with a simple mission: to build structures that stand the test of time. Over the last two decades, we have grown from a small local contractor into a regional leader in commercial and residential construction.</p>
                <p class="text-secondary">Our approach is built on transparency, quality, and an unwavering commitment to safety. We believe that every project is an opportunity to create something lasting and impactful for our community.</p>
                
                <div class="row mt-4">
                    <div class="col-6">
                        <h2 class="fw-bold text-orange">25+</h2>
                        <p class="small fw-bold">Years Experience</p>
                    </div>
                    <div class="col-6">
                        <h2 class="fw-bold text-orange">4k+</h2>
                        <p class="small fw-bold">Projects Done</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="mb-5">
        <div class="text-center mb-5">
            <span class="text-orange fw-bold text-uppercase">Our Values</span>
            <h2>Why Choose SteelCity?</h2>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="custom-card p-4 text-center h-100">
                    <i class="fas fa-shield-alt fa-3x text-orange mb-3"></i>
                    <h4 class="card-title">Safety First</h4>
                    <p class="card-text">We maintain rigorous safety standards on every site, ensuring the well-being of our team and clients above all else.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="custom-card p-4 text-center h-100">
                    <i class="fas fa-medal fa-3x text-orange mb-3"></i>
                    <h4 class="card-title">Quality Assurance</h4>
                    <p class="card-text">We never cut corners. From materials to craftsmanship, we guarantee the highest quality in every detail.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="custom-card p-4 text-center h-100">
                    <i class="fas fa-handshake fa-3x text-orange mb-3"></i>
                    <h4 class="card-title">Integrity</h4>
                    <p class="card-text">Honesty and transparency are the foundations of our business. We build relationships as strong as our steel.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Preview -->
    <section class="mb-5">
        <div class="section-header">
            <h3 class="section-title">Leadership Team:</h3>
        </div>
        <div class="row">
            @forelse($leaders as $member)
            <div class="col-md-3">
                <div class="custom-card p-3 text-center h-100">
                    <img src="{{ $member->image_src }}" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;" alt="{{ $member->full_name }}">
                    <h5 class="fw-bold mb-1">{{ $member->full_name }}</h5>
                    <small class="text-orange fw-bold">{{ $member->designation }}</small>
                </div>
            </div>
            @empty
            <p class="text-center">No leadership team members found.</p>
            @endforelse
        </div>
    </section>

</div>
@endsection
