@extends('layouts.app')

@section('title', 'Our Team - SteelCity Construction')

@section('content')
<!-- Page Header -->
<div class="page-header position-relative" style="background-image: url('https://images.unsplash.com/photo-1503387762-592deb58ef4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1584&h=450&q=80');">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75"></div>
    <div class="container position-relative z-2 text-white">
        <h1 class="display-3 fw-bold">Our Team</h1>
        <p class="lead">The Experts Behind Every Successful Project</p>
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4">
        @forelse($team as $member)
        <div class="col-md-4">
            <div class="custom-card p-4 text-center h-100">
                <img src="{{ $member->image_src }}" 
                     alt="{{ $member->full_name }}" 
                     class="rounded-circle mb-3 border border-3 border-light shadow-sm" 
                     style="width: 120px; height: 120px; object-fit: cover;" 
                     onerror="this.src='https://placehold.co/150x150?text=No+Image'">
                     
                <h4 class="card-title mb-1">{{ $member->full_name }}</h4>
                <span class="d-block mb-3 text-orange fw-bold small">{{ $member->designation }}</span>
                
                <p class="card-text small text-secondary mb-4">
                    {{ $member->short_bio }}
                </p>
                <a href="{{ route('team.member', $member->member_id) }}" class="btn btn-orange btn-sm">View Profile</a>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5"><p class="text-muted fs-4">No team members found.</p></div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    @if($team->hasPages())
    <div class="row mt-5">
        <div class="col-12">
            <nav aria-label="Team Pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ $team->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark shadow-none" href="{{ $team->previousPageUrl() ?? '#' }}">Previous</a>
                    </li>
                    @for($i = 1; $i <= $team->lastPage(); $i++)
                        <li class="page-item {{ $team->currentPage() == $i ? 'active' : '' }}">
                            <a class="page-link shadow-none {{ $team->currentPage() == $i ? 'bg-warning border-warning text-dark' : 'text-dark' }}" href="{{ $team->url($i) }}">{{ $i }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ $team->currentPage() >= $team->lastPage() ? 'disabled' : '' }}">
                        <a class="page-link text-dark shadow-none" href="{{ $team->nextPageUrl() ?? '#' }}">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    @endif
</div>
@endsection
