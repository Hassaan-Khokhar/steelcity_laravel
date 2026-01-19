@extends('layouts.admin')

@section('title', 'Manage Team - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-1">Manage Team Members</h4><p class="text-secondary mb-0">View, edit, or delete team profiles.</p></div>
        <a href="{{ route('admin.team.create') }}" class="btn btn-primary fw-bold"><i class="fas fa-user-plus me-2"></i>Add Member</a>
    </div>
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light"><tr><th class="ps-4 py-3">Photo</th><th class="py-3">Name</th><th class="py-3">Designation</th><th class="py-3 text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($team as $member)
                        <tr>
                            <td class="ps-4 py-3"><img src="{{ $member->image_src }}" alt="Team" style="width: 50px; height: 50px; object-fit: cover;" class="rounded-circle"></td>
                            <td><h6 class="fw-bold mb-0">{{ $member->full_name }}</h6></td>
                            <td class="text-secondary">{{ $member->designation }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.team.edit', $member->member_id) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.team.destroy', $member->member_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this member?');">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-5 text-secondary">No team members found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($team->hasPages())<div class="card-footer bg-white py-3">{{ $team->links() }}</div>@endif
    </div>
</div>
@endsection
