@extends('layouts.app')

@section('title', 'Contact Us - SteelCity Construction')

@section('content')
<!-- Page Header -->
<div class="page-header" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">Contact Us</h1>
        <p class="lead">Ready to Start Your Project? Get In Touch.</p>
    </div>
</div>

<div class="container mb-5">
    
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-4 mb-5 mb-lg-0">
            <div class="custom-card p-4 h-100">
                <h3 class="mb-4 fw-bold text-dark">Get In Touch</h3>
                <p class="text-secondary mb-4">Have a project in mind or need a consultation? Our team is ready to help you build your future.</p>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="text-orange me-3"><i class="fas fa-map-marker-alt fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Our Office</h5>
                        <p class="text-secondary small mb-0">123 Industrial Ave, Suite 500<br>New York, NY 10001</p>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-4">
                    <div class="text-orange me-3"><i class="fas fa-phone-alt fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Phone</h5>
                        <p class="text-secondary small mb-0">(000) 123-4567<br>(000) 987-6543</p>
                    </div>
                </div>

                <div class="d-flex align-items-start mb-4">
                    <div class="text-orange me-3"><i class="fas fa-envelope fa-lg"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Email</h5>
                        <p class="text-secondary small mb-0">info@steelcity.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form Area -->
        <div class="col-lg-8">
            <div class="custom-card p-4 p-md-5 h-100">
                <h3 class="mb-4 fw-bold text-dark">Send Us A Message</h3>
                
                <form method="POST" action="{{ route('contact.submit') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Your Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-3" value="{{ old('name', $user_name) }}" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Your Email</label>
                            <input type="email" name="email" class="form-control bg-light border-0 py-3" value="{{ old('email', $user_email) }}" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Subject</label>
                            <input type="text" name="subject" class="form-control bg-light border-0 py-3" placeholder="Project Inquiry" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Message</label>
                            <textarea name="message" class="form-control bg-light border-0 py-3" rows="5" placeholder="Tell us about your project..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            @if($is_logged_in)
                                <button type="submit" class="btn btn-orange px-5 py-3">Send Message</button>
                            @else
                                <button type="button" class="btn btn-orange px-5 py-3" data-bs-toggle="modal" data-bs-target="#loginReqModal">Send Message</button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Login Required Modal -->
<div class="modal fade" id="loginReqModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-orange text-white border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-lock me-2"></i>Login Required</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="text-secondary mb-4">You must be logged in to send inquiries to our team. Please login or create an account to continue.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('user.login') }}" class="btn btn-primary fw-bold py-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary fw-bold py-2">Register New Account</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
