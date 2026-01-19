@extends('layouts.admin')

@section('title', 'Manage Admins - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-1">Manage Administrators</h4><p class="text-secondary mb-0">Control dashboard access.</p></div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary fw-bold"><i class="fas fa-plus me-2"></i>Add Admin</a>
    </div>
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('error'))<div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light"><tr><th class="ps-4 py-3">Name</th><th class="py-3">Email</th><th class="py-3">Role</th><th class="py-3 text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($admins as $admin)
                        <tr>
                            <td class="ps-4 py-3"><h6 class="fw-bold mb-0">{{ $admin->full_name }}</h6></td>
                            <td>{{ $admin->email }}</td>
                            <td>@if($admin->role == 'Super Admin')<span class="badge bg-danger">Super Admin</span>@else<span class="badge bg-info text-dark">Moderator</span>@endif</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.users.edit', $admin->admin_id) }}" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.users.destroy', $admin->admin_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this admin?');">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-5 text-secondary">No administrators found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($admins->hasPages())<div class="card-footer bg-white py-3">{{ $admins->links() }}</div>@endif
    </div>
</div>
@endsection
