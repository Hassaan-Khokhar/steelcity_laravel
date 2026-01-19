@extends('layouts.app')

@section('title', 'Projects - SteelCity Construction')

@section('content')
<!-- Page Header -->
<header class="page-header" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">Our Portfolio</h1>
        <p class="lead">A Showcase of Excellence and Innovation</p>
    </div>
</header>

<div class="container mb-5">
    
    <!-- Project Grid -->
    <div class="row">
        @forelse($projects as $project)
        <div class="col-md-4 mb-4">
            <div class="custom-card p-3 h-100">
                <div class="card-img-wrapper">
                    <img src="{{ $project->main_image_src }}" alt="{{ $project->title }}">
                </div>
                <h4 class="card-title">{{ $project->title }}</h4>
                <p class="card-text">
                    {{ $project->subtitle_category ?: Str::limit($project->overview, 80) }}
                </p>
                <a href="{{ route('project.detail', $project->project_id) }}" class="btn btn-orange mt-auto">View Details</a>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5"><p class="text-muted fs-4">No projects found.</p></div>
        @endforelse
    </div>

    <!-- Pagination Controls -->
    @if($projects->hasPages())
    <div class="row mt-4">
        <div class="col-12">
            <nav aria-label="Projects Pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ $projects->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark" href="{{ $projects->previousPageUrl() ?? '#' }}">Previous</a>
                    </li>

                    @for($i = 1; $i <= $projects->lastPage(); $i++)
                        <li class="page-item {{ $projects->currentPage() == $i ? 'active' : '' }}">
                            <a class="page-link {{ $projects->currentPage() == $i ? 'bg-orange border-0 text-white' : 'text-dark' }}" href="{{ $projects->url($i) }}">
                                {{ $i }}
                            </a>
                        </li>
                    @endfor

                    <li class="page-item {{ $projects->currentPage() >= $projects->lastPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark" href="{{ $projects->nextPageUrl() ?? '#' }}">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    @endif

</div>
@endsection
