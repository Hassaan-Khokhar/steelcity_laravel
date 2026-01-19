@extends('layouts.admin')

@section('title', 'Edit Admin - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-bold mb-4">Edit Administrator</h4>
                <form method="POST" action="{{ route('admin.users.update', $admin->admin_id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3"><label class="form-label fw-bold">Full Name</label><input type="text" class="form-control bg-light border-0 py-2" name="full_name" value="{{ $admin->full_name }}" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">Email Address</label><input type="email" class="form-control bg-light border-0 py-2" name="email" value="{{ $admin->email }}" required></div>
                    <div class="mb-3"><label class="form-label fw-bold">New Password (leave blank to keep current)</label><input type="password" class="form-control bg-light border-0 py-2" name="password"></div>
                    <div class="mb-4"><label class="form-label fw-bold">Role</label><select name="role" class="form-select bg-light border-0 py-2"><option value="Moderator" {{ $admin->role == 'Moderator' ? 'selected' : '' }}>Moderator</option><option value="Super Admin" {{ $admin->role == 'Super Admin' ? 'selected' : '' }}>Super Admin</option></select></div>
                    <div class="d-grid gap-2"><button type="submit" class="btn btn-primary py-2 fw-bold">Update Admin</button><a href="{{ route('admin.users.index') }}" class="btn btn-secondary py-2">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
