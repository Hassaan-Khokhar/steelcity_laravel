@extends('layouts.admin')

@section('title', 'Manage Services - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Services</h4>
            <p class="text-secondary mb-0">View, edit, or delete service offerings.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary fw-bold"><i class="fas fa-plus me-2"></i>Add New Service</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3" style="width: 100px;">Image</th>
                            <th class="py-3">Service Title</th>
                            <th class="py-3">Description</th>
                            <th class="py-3 text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="ratio ratio-1x1 rounded overflow-hidden" style="width: 60px; height: 60px;">
                                    <img src="{{ $service->image_src }}" alt="Service Thumb" style="object-fit: cover;">
                                </div>
                            </td>
                            <td><h6 class="fw-bold mb-0 text-dark">{{ $service->title }}</h6></td>
                            <td class="text-secondary">{{ Str::limit($service->description, 80) }}</td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.services.edit', $service->service_id) }}" class="btn btn-outline-primary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('admin.services.destroy', $service->service_id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-5 text-secondary"><i class="fas fa-tools fa-3x mb-3 d-block opacity-50"></i>No services found. Add one to get started!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($services->hasPages())
        <div class="card-footer bg-white py-3">{{ $services->links() }}</div>
        @endif
    </div>
</div>
@endsection
