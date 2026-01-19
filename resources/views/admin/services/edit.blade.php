@extends('layouts.admin')

@section('title', 'Edit Service - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Service</h4>
            <p class="text-secondary mb-0">Update service details.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <form method="POST" action="{{ route('admin.services.update', $service->service_id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4 text-orange">Service Details</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Service Title</label>
                        <input type="text" class="form-control bg-light border-0 py-2" name="service_title" value="{{ $service->title }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Short Description</label>
                        <textarea class="form-control bg-light border-0" name="service_description" rows="4" required>{{ $service->description }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Current Image</label>
                        <div class="mb-2">
                            <img src="{{ $service->image_src }}" alt="Current" class="img-thumbnail" style="max-height: 150px;">
                        </div>
                        <label class="form-label fw-bold">Replace Image (optional)</label>
                        <input class="form-control bg-light border-0" type="file" name="service_image" accept="image/*">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">Update Service</button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary py-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
