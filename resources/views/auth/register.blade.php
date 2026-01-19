@extends('layouts.app')

@section('title', 'Register - SteelCity')
@section('body-class', 'bg-light')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="custom-card p-4 p-md-5">
                <h3 class="fw-bold text-center mb-4">Create Account</h3>
                
                @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="full_name" class="form-control bg-light border-0 py-3" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control bg-light border-0 py-3" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control bg-light border-0 py-3" placeholder="••••••••" required>
                    </div>
                    
                    <button type="submit" class="btn btn-orange w-100 py-2 mb-3">Sign Up</button>
                    
                    <div class="text-center">
                        <small>Already have an account? <a href="{{ route('user.login') }}" class="text-orange fw-bold">Login</a></small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
