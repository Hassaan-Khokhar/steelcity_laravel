@extends('layouts.app')

@section('title', 'Admin Login - SteelCity Construction')
@section('body-class', 'bg-light')

@section('content')
<section class="d-flex align-items-center min-vh-100 position-relative py-5" style="background-image: url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75"></div>
    
    <div class="container position-relative z-2">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5 col-xl-4">
                <div class="card border-0 shadow-lg rounded-0">
                    <div class="card-header bg-orange text-white text-center py-4 rounded-0 border-0">
                        <h3 class="fw-bold mb-0"><i class="fas fa-user-shield me-2"></i>Admin Login</h3>
                        <p class="small mb-0 opacity-75">Secure Access Area</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        
                        @if(session('error'))
                        <div class="alert alert-danger text-center p-2 mb-4 small" role="alert">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('admin.login') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold text-secondary">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-secondary"></i></span>
                                    <input type="email" class="form-control bg-light border-start-0 ps-0" name="email" id="email" placeholder="admin@steelcity.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold text-secondary">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-secondary"></i></span>
                                    <input type="password" class="form-control bg-light border-start-0 ps-0" name="password" id="password" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-orange w-100 py-2 fw-bold text-uppercase ls-1">Sign In</button>
                        </form>
                    </div>
                    <div class="card-footer bg-light text-center py-3 border-top small">
                        <span class="text-secondary">Not an administrator?</span> <a href="{{ route('home') }}" class="text-dark fw-bold text-decoration-none">Return Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
