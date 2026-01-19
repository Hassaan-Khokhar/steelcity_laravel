@extends('layouts.app')

@section('title', $project->title . ' - SteelCity')

@section('content')
<!-- Page Header (Dynamic Background) -->
<header class="page-header position-relative" style="background-image: url('{{ $project->main_image_src }}');">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">{{ $project->title }}</h1>
        <p class="lead">{{ $project->subtitle_category }}</p>
    </div>
</header>

<div class="container mb-5">
    <div class="row">
        <!-- Project Main Content -->
        <div class="col-lg-8">
            <img src="{{ $project->main_image_src }}" alt="{{ $project->title }}" class="img-fluid rounded mb-4 shadow-sm w-100" onerror="this.src='https://placehold.co/1200x600?text=Image+Not+Found'">
            
            <h3 class="fw-bold mb-3">Project Overview</h3>
            <p class="text-secondary mb-4" style="white-space: pre-wrap;">{{ $project->overview }}</p>

            <h4 class="fw-bold mb-3">Key Challenges & Solutions</h4>
            <p class="text-secondary mb-4" style="white-space: pre-wrap;">{{ $project->challenges_solutions }}</p>

            <!-- Dynamic Gallery -->
            @if($project->gallery1_src || $project->gallery2_src || $project->gallery3_src)
            <h4 class="fw-bold mb-3">Project Gallery</h4>
            <div class="row g-3 mb-4">
                @if($project->gallery1_src)
                <div class="col-md-4">
                    <img src="{{ $project->gallery1_src }}" class="img-fluid rounded border w-100" style="height: 200px; object-fit: cover;" alt="Gallery 1">
                </div>
                @endif

                @if($project->gallery2_src)
                <div class="col-md-4">
                    <img src="{{ $project->gallery2_src }}" class="img-fluid rounded border w-100" style="height: 200px; object-fit: cover;" alt="Gallery 2">
                </div>
                @endif

                @if($project->gallery3_src)
                <div class="col-md-4">
                    <img src="{{ $project->gallery3_src }}" class="img-fluid rounded border w-100" style="height: 200px; object-fit: cover;" alt="Gallery 3">
                </div>
                @endif
            </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <div class="custom-card p-4 sticky-top" style="top: 100px; z-index: 1;">
                <h4 class="fw-bold mb-4 border-bottom pb-2">Project Info</h4>
                
                <div class="mb-3">
                    <strong class="d-block text-orange">Client</strong>
                    <span>{{ $project->client_name }}</span>
                </div>
                <div class="mb-3">
                    <strong class="d-block text-orange">Location</strong>
                    <span>{{ $project->location }}</span>
                </div>
                <div class="mb-3">
                    <strong class="d-block text-orange">Start Date</strong>
                    <span>{{ $project->start_date ? $project->start_date->format('F d, Y') : 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <strong class="d-block text-orange">Date Completed</strong>
                    <span>{{ $project->completion_date ? $project->completion_date->format('F d, Y') : 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <strong class="d-block text-orange">Value</strong>
                    <span>{{ $project->project_value }}</span>
                </div>
                <div class="mb-3">
                    <strong class="d-block text-orange">Lead Architect</strong>
                    <span>{{ $project->lead_architect }}</span>
                </div>

                <a href="{{ route('contact') }}" class="btn btn-orange w-100 mt-3">Start Similar Project</a>
            </div>

            <div class="custom-card p-4 mt-4">
                <h5 class="fw-bold mb-3">Need a Brochure?</h5>
                <p class="small text-secondary">Download the detailed case study for this project.</p>
                <a href="#" class="btn btn-outline-secondary btn-sm w-100"><i class="fas fa-file-pdf me-2"></i>Download PDF</a>
            </div>
        </div>
    </div>
</div>
@endsection
