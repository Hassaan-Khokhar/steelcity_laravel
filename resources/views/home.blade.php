@extends('layouts.app')

@section('title', 'SteelCity Construction')

@section('content')
<!-- Carousel Slider -->
<div id="carouselExampleDark" class="carousel slide bg-dark" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="4"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80" class="d-block w-100 opacity-50" alt="Construction Site">
            <div class="carousel-caption d-none d-md-block text-white bg-dark bg-opacity-50 p-3 rounded">
                <h1 class="text-white">Building the Spaces Where Memories Are Made</h1>
                <p class="text-white">We deliver high-quality construction solutions with precision and passion since 1998.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80" class="d-block w-100 opacity-50" alt="Architectural Planning">
            <div class="carousel-caption d-none d-md-block text-white bg-dark bg-opacity-50 p-3 rounded">
                <h1 class="text-white">Constructing Excellence, Delivering Results</h1>
                <p class="text-white">From residential renovations to commercial skyscrapers, we build with integrity.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80" class="d-block w-100 opacity-50" alt="Worker Welding">
            <div class="carousel-caption d-none d-md-block text-white bg-dark bg-opacity-50 p-3 rounded">
                <h1 class="text-white">25+ Years of Experience</h1>
                <p class="text-white">Over 4,000 projects completed successfully with zero accidents.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80" class="d-block w-100 opacity-50" alt="Modern Building">
            <div class="carousel-caption d-none d-md-block text-white bg-dark bg-opacity-50 p-3 rounded">
                <h1 class="text-white">Building Strong Foundations For Success</h1>
                <p class="text-white">Innovative engineering meets sustainable design.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80" class="d-block w-100 opacity-50" alt="Team Meeting">
            <div class="carousel-caption d-none d-md-block text-white bg-dark bg-opacity-50 p-3 rounded">
                <h1 class="text-white">Construction Done Right Every Time</h1>
                <p class="text-white">Our award-winning team is dedicated to your vision.</p>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<div class="container mt-5">
    
    <!-- Section 1: Services -->
    <section class="category-section">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-6">
                <div class="d-flex align-items-center mb-3">
                    <span class="text-uppercase fw-bold ls-1">Our Services</span>
                    <span class="ms-3 bg-orange" style="width: 40px; height: 3px; display: inline-block;"></span>
                </div>
                <h2 class="display-5 fw-bold mb-0">Constructing Excellence<br>Delivering Results</h2>
            </div>
            <div class="col-lg-6">
                <div class="ps-lg-5">
                    <p class="text-secondary mb-3">
                        We deliver high-quality construction solutions with precision and passion. Explore our wide range of services designed to meet your every need.
                    </p>
                    <a href="{{ route('services') }}" class="btn-see-all">See All Services</a>
                </div>
            </div>
        </div>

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
    </section>

    <!-- Section 2: Projects -->
    <section class="category-section">
        <div class="section-header">
            <h3 class="section-title">Recent Projects:</h3>
            <a href="{{ route('projects') }}" class="btn-see-all">See All</a>
        </div>
        
        <div class="row">
            @foreach($projects as $project)
            <div class="col-md-4">
                <div class="custom-card p-3">
                    <div class="card-img-wrapper">
                        <img src="{{ $project->main_image_src }}" alt="{{ $project->title }}">
                    </div>
                    <h4 class="card-title">{{ $project->title }}</h4>
                    <p class="card-text">
                        {{ $project->subtitle_category ?: Str::limit($project->overview, 80) }}
                    </p>
                    <a href="{{ route('project.detail', $project->project_id) }}" class="btn btn-orange">View Project</a>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <!-- Section 3: The Team -->
    <section class="category-section">
        <div class="section-header">
            <h3 class="section-title">Our Expert Team:</h3>
            <a href="{{ route('team') }}" class="btn-see-all">See All</a>
        </div>
        
        <div class="row">
            @foreach($team as $member)
            <div class="col-md-4">
                <div class="custom-card p-4 text-center h-100">
                    <img src="{{ $member->image_src }}" 
                         alt="{{ $member->full_name }}" 
                         class="rounded-circle mb-3 border border-3 border-light shadow-sm" 
                         style="width: 120px; height: 120px; object-fit: cover;">
                         
                    <h4 class="card-title mb-1">{{ $member->full_name }}</h4>
                    <span class="d-block mb-3 text-orange fw-bold small text-uppercase">{{ $member->designation }}</span>
                    
                    <p class="card-text small text-secondary mb-4">
                        {{ $member->short_bio }}
                    </p>
                    <a href="{{ route('team.member', $member->member_id) }}" class="btn btn-orange btn-sm">View Profile</a>
                </div>
            </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
