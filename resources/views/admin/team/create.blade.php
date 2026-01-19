@extends('layouts.admin')

@section('title', 'Add Team Member - SteelCity Admin')

@section('content')
<div class="container py-5">
    <h4 class="fw-bold mb-4">Add New Team Member</h4>
    <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-orange">Basic Information</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Full Name</label><input type="text" class="form-control bg-light border-0" name="full_name" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Designation</label><input type="text" class="form-control bg-light border-0" name="designation" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-bold">Biography</label><textarea class="form-control bg-light border-0" name="biography" rows="4"></textarea></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Email</label><input type="email" class="form-control bg-light border-0" name="email"></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Phone</label><input type="text" class="form-control bg-light border-0" name="phone"></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-bold">Experience</label><input type="text" class="form-control bg-light border-0" name="experience_years" placeholder="e.g. 12 Years"></div>
                    <div class="mb-3"><label class="form-label fw-bold">Profile Image</label><input class="form-control" type="file" name="profile_image" accept="image/*"></div>
                </div>
                <div class="card border-0 shadow-sm p-4 mt-4">
                    <h5 class="fw-bold mb-4 text-orange">Skills (0-100)</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Project Management</label><input type="number" class="form-control bg-light border-0" name="skill_project_management" min="0" max="100" value="0"></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Structural Engineering</label><input type="number" class="form-control bg-light border-0" name="skill_structural_engineering" min="0" max="100" value="0"></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Green Building</label><input type="number" class="form-control bg-light border-0" name="skill_green_building" min="0" max="100" value="0"></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold">Budget Analysis</label><input type="number" class="form-control bg-light border-0" name="skill_budget_analysis" min="0" max="100" value="0"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-orange">Education & Social</h5>
                    <div class="mb-3"><label class="form-label fw-bold">Degree</label><input type="text" class="form-control bg-light border-0" name="education_degree"></div>
                    <div class="mb-3"><label class="form-label fw-bold">Institution</label><input type="text" class="form-control bg-light border-0" name="education_institution"></div>
                    <div class="mb-3"><label class="form-label fw-bold">LinkedIn URL</label><input type="url" class="form-control bg-light border-0" name="social_linkedin"></div>
                    <div class="mb-4"><label class="form-label fw-bold">Twitter URL</label><input type="url" class="form-control bg-light border-0" name="social_twitter"></div>
                    <div class="d-grid gap-2"><button type="submit" class="btn btn-primary py-2 fw-bold">Add Member</button><a href="{{ route('admin.team.index') }}" class="btn btn-secondary py-2">Cancel</a></div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
