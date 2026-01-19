@extends('layouts.admin')

@section('title', 'Add Project - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-1">Add New Project</h4><p class="text-secondary mb-0">Create a new portfolio entry.</p></div>
    </div>

    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-orange">Project Details</h5>
                    <div class="mb-3"><label class="form-label fw-bold">Project Title</label><input type="text" class="form-control bg-light border-0 py-2" name="project_title" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">Subtitle / Category</label><input type="text" class="form-control bg-light border-0 py-2" name="project_subtitle" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">Overview</label><textarea class="form-control bg-light border-0" name="overview" rows="5" required></textarea></div>
                    <div class="mb-3"><label class="form-label fw-bold">Challenges & Solutions</label><textarea class="form-control bg-light border-0" name="challenges" rows="4"></textarea></div>
                </div>
                <div class="card border-0 shadow-sm p-4 mt-4">
                    <h5 class="fw-bold mb-4 text-orange">Media</h5>
                    <div class="mb-4"><label class="form-label fw-bold">Main Image</label><input class="form-control" type="file" name="main_image" accept="image/*" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">Gallery Images (up to 3)</label><input class="form-control" type="file" name="gallery_images[]" accept="image/*" multiple></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-orange">At a Glance</h5>
                    <div class="mb-3"><label class="form-label fw-bold small text-uppercase text-secondary">Client Name</label><input type="text" class="form-control bg-light border-0" name="client_name"></div>
                    <div class="mb-3"><label class="form-label fw-bold small text-uppercase text-secondary">Location</label><input type="text" class="form-control bg-light border-0" name="location"></div>
                    <div class="row"><div class="col-6 mb-3"><label class="form-label fw-bold small text-uppercase text-secondary">Start Date</label><input type="date" class="form-control bg-light border-0" name="start_date"></div><div class="col-6 mb-3"><label class="form-label fw-bold small text-uppercase text-secondary">End Date</label><input type="date" class="form-control bg-light border-0" name="completion_date"></div></div>
                    <div class="mb-3"><label class="form-label fw-bold small text-uppercase text-secondary">Value</label><input type="text" class="form-control bg-light border-0" name="project_value" placeholder="$"></div>
                    <div class="mb-4"><label class="form-label fw-bold small text-uppercase text-secondary">Lead Architect</label><input type="text" class="form-control bg-light border-0" name="architect"></div>
                    <div class="d-grid gap-2"><button type="submit" class="btn btn-primary py-2 fw-bold">Publish Project</button><a href="{{ route('admin.dashboard') }}" class="btn btn-secondary py-2">Cancel</a></div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
