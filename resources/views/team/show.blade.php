@extends('layouts.app')

@section('title', $member->full_name . ' - Team Profile')

@section('content')
<!-- Page Header -->
<div class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                 <h1 class="fw-bold text-dark mb-0">Team Profile</h1>
                 <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mt-2 mb-0">
                      <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-orange">Home</a></li>
                      <li class="breadcrumb-item"><a href="{{ route('team') }}" class="text-decoration-none text-orange">Team</a></li>
                      <li class="breadcrumb-item active" aria-current="page">{{ $member->full_name }}</li>
                    </ol>
                  </nav>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="custom-card p-4 p-lg-5">
        <div class="row">
            <!-- Profile Image & Contact -->
            <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0 border-end-lg">
                <img src="{{ $member->image_src }}" alt="{{ $member->full_name }}" class="img-fluid rounded mb-4 shadow-sm" style="max-height: 400px; width: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/400x400?text=No+Image'">
                
                <h3 class="fw-bold mb-1">{{ $member->full_name }}</h3>
                <p class="text-orange fw-bold mb-4">{{ $member->designation }}</p>
                
                <div class="d-flex justify-content-center justify-content-lg-start gap-3 mb-4">
                    @if($member->social_linkedin)
                        <a href="{{ $member->social_linkedin }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 35px; height: 35px;"><i class="fab fa-linkedin-in"></i></a>
                    @endif
                    @if($member->social_twitter)
                        <a href="{{ $member->social_twitter }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 35px; height: 35px;"><i class="fab fa-twitter"></i></a>
                    @endif
                    <a href="mailto:{{ $member->email }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width: 35px; height: 35px;"><i class="fas fa-envelope"></i></a>
                </div>

                <div class="text-start bg-light p-3 rounded">
                    <p class="mb-2"><strong class="text-dark">Experience:</strong> <span class="text-secondary">{{ $member->experience_years }}</span></p>
                    <p class="mb-2"><strong class="text-dark">Email:</strong> <span class="text-secondary">{{ $member->email }}</span></p>
                    <p class="mb-0"><strong class="text-dark">Phone:</strong> <span class="text-secondary">{{ $member->phone }}</span></p>
                </div>
            </div>

            <!-- Biography & Details -->
            <div class="col-lg-8 ps-lg-5">
                <h4 class="fw-bold border-bottom pb-3 mb-4">Biography</h4>
                <p class="text-secondary mb-4" style="white-space: pre-wrap;">{{ $member->biography }}</p>

                <!-- Skills Section -->
                <h4 class="fw-bold border-bottom pb-3 mb-4">Skills & Expertise</h4>
                <div class="row g-3 mb-5">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small">Project Management</span>
                            <span class="text-orange small">{{ $member->skill_project_management }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: {{ $member->skill_project_management }}%"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small">Structural Engineering</span>
                            <span class="text-orange small">{{ $member->skill_structural_engineering }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: {{ $member->skill_structural_engineering }}%"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small">Green Building</span>
                            <span class="text-orange small">{{ $member->skill_green_building }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: {{ $member->skill_green_building }}%"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold small">Budget Analysis</span>
                            <span class="text-orange small">{{ $member->skill_budget_analysis }}%</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-orange" role="progressbar" style="width: {{ $member->skill_budget_analysis }}%"></div>
                        </div>
                    </div>
                </div>

                <!-- Education -->
                <h4 class="fw-bold border-bottom pb-3 mb-4">Highest Education</h4>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <h6 class="fw-bold mb-0">{{ $member->education_degree }}</h6>
                        <small class="text-secondary">{{ $member->education_institution }}</small>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
