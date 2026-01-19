@extends('layouts.app')

@section('title', 'Services - SteelCity Construction')

@section('content')
<!-- Page Header -->
<header class="page-header" style="background-image: url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">Our Services</h1>
        <p class="lead">Comprehensive Construction Solutions for Every Need</p>
    </div>
</header>

<div class="container mb-5">
    <!-- Intro Section -->
    <div class="row mb-5 align-items-end">
        <div class="col-lg-6">
            <div class="d-flex align-items-center mb-3">
                <span class="text-uppercase fw-bold ls-1">What We Do</span>
                <span class="ms-3 bg-orange" style="width: 40px; height: 3px; display: inline-block;"></span>
            </div>
            <h2 class="display-5 fw-bold mb-0">Constructing Excellence<br>Delivering Results</h2>
        </div>
        <div class="col-lg-6">
            <div class="ps-lg-5 border-start-lg">
                <p class="text-secondary mb-0">
                    We deliver high-quality construction solutions with precision and passion. Explore our wide range of services designed to meet your every need.
                </p>
            </div>
        </div>
    </div>

    <!-- Service List Items -->
    <div class="service-list">
        @forelse($services as $service)
        <div class="service-item d-md-flex align-items-center py-4 border-top">
            <div class="service-img-wrapper-list me-md-5 mb-3 mb-md-0">
                <img src="{{ $service->image_src }}" alt="{{ $service->title }}" class="img-fluid rounded" style="width: 250px; height: 140px; object-fit: cover;">
            </div>
            <div class="service-content flex-grow-1 row align-items-center">
                <div class="col-md-3">
                    <h4 class="fw-bold mb-2 mb-md-0">{{ $service->title }}</h4>
                </div>
                <div class="col-md-6">
                    <p class="text-secondary mb-0">{{ $service->description }}</p>
                </div>
                <div class="col-md-3 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('contact') }}" class="btn btn-sm btn-orange text-uppercase fw-bold" style="letter-spacing: 0.5px;">Get In Touch</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted py-5">No services available at the moment.</p>
        @endforelse
    </div>

    <!-- Pagination Controls -->
    @if($services->hasPages())
    <div class="row mt-5">
        <div class="col-12">
            <nav aria-label="Services Pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ $services->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark" href="{{ $services->previousPageUrl() ?? '#' }}">Previous</a>
                    </li>

                    @for($i = 1; $i <= $services->lastPage(); $i++)
                        <li class="page-item {{ $services->currentPage() == $i ? 'active' : '' }}">
                            <a class="page-link {{ $services->currentPage() == $i ? 'bg-orange border-0 text-white' : 'text-dark' }}" href="{{ $services->url($i) }}">
                                {{ $i }}
                            </a>
                        </li>
                    @endfor

                    <li class="page-item {{ $services->currentPage() >= $services->lastPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark" href="{{ $services->nextPageUrl() ?? '#' }}">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    @endif

</div>
@endsection
