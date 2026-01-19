@extends('layouts.admin')

@section('title', 'Dashboard - SteelCity Admin')

@section('content')
<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
            <h6 class="text-uppercase text-orange fw-bold ls-1 mb-2">Overview</h6>
            <h2 class="display-6 fw-bold">System Management</h2>
        </div>
        <div class="text-end d-none d-md-block">
            <p class="mb-0 text-secondary fw-bold">Welcome back,</p>
            <span class="h5 text-dark">{{ $user_name }}</span>
        </div>
    </div>

    <div class="row g-4">
        
        <!-- 1. Project Management -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="fw-bold mb-0">Projects</h4>
                        <i class="fas fa-building fa-2x text-orange opacity-50"></i>
                    </div>
                    <p class="text-secondary mb-4">Manage your construction portfolio. Add new case studies or update statuses.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Project</a>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">View All Projects</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Service Management -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="fw-bold mb-0">Services</h4>
                        <i class="fas fa-tools fa-2x text-orange opacity-50"></i>
                    </div>
                    <p class="text-secondary mb-4">Update your service offerings. Modify descriptions for construction services.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Service</a>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Manage Services</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Team Management -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="fw-bold mb-0">Team</h4>
                        <i class="fas fa-users fa-2x text-orange opacity-50"></i>
                    </div>
                    <p class="text-secondary mb-4">Manage employee profiles. Update roles, biographies, and skills.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('admin.team.create') }}" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i>Add Member</a>
                        <a href="{{ route('admin.team.index') }}" class="btn btn-secondary">View Team</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Manage Inquiries -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-3">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="fw-bold mb-0">Inquiries</h4>
                        <i class="fas fa-envelope-open-text fa-2x text-orange opacity-50"></i>
                    </div>
                    <p class="text-secondary mb-4">View and respond to client messages and project inquiries sent via the website.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-primary">View Messages</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Administrator Access (SUPER ADMIN ONLY) -->
        @if($user_role === 'Super Admin')
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm p-3 bg-light border-orange">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between mb-3">
                        <h4 class="fw-bold mb-0 text-danger">Admins</h4>
                        <i class="fas fa-user-shield fa-2x text-danger opacity-50"></i>
                    </div>
                    <p class="text-secondary mb-4">Control dashboard access. Create new administrator accounts or remove existing ones.</p>
                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Admin</a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Manage Users</a>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
