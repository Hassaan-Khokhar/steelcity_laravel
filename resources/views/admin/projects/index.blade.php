@extends('layouts.admin')

@section('title', 'Manage Projects - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manage Projects</h4>
            <p class="text-secondary mb-0">View, edit, or delete portfolio entries.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary fw-bold"><i class="fas fa-plus me-2"></i>Add New Project</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Image</th>
                            <th class="py-3">Title</th>
                            <th class="py-3">Category</th>
                            <th class="py-3 text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr>
                            <td class="ps-4 py-3">
                                <img src="{{ $project->main_image_src }}" alt="Project" style="width: 80px; height: 50px; object-fit: cover;" class="rounded">
                            </td>
                            <td><h6 class="fw-bold mb-0">{{ $project->title }}</h6></td>
                            <td class="text-secondary">{{ $project->subtitle_category }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.projects.edit', $project->project_id) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.projects.destroy', $project->project_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this project?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-5 text-secondary">No projects found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($projects->hasPages())<div class="card-footer bg-white py-3">{{ $projects->links() }}</div>@endif
    </div>
</div>
@endsection
