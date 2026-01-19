<header class="navbar navbar-expand-lg py-3 admin-header">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-hard-hat fa-lg me-2"></i> SteelCity Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                @if(session('admin_role') == 'Super Admin')
                    <span class="badge bg-danger">Super Admin</span>
                @else
                    <span class="badge bg-info text-dark">Moderator</span>
                @endif
                <li class="nav-item"><a class="nav-link fw-bold text-dark mx-2" href="{{ route('admin.dashboard') }}"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a></li>
                <li class="nav-item ms-3">
                    <a href="{{ route('admin.logout') }}" class="btn btn-outline-dark border-2"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                </li>
            </ul>
        </div>
    </div>
</header>
