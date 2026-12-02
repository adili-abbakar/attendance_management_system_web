@props([
    'brand' => 'UniAttend',
    'role' => 'admin',
    'user' => ['name' => 'Amina Yusuf', 'role' => 'Administrator', 'avatar' => 'uniattend/images/avatar-placeholder.svg'],
])

@php
    $base = match ($role) {
        'super-admin' => '/super-admin',
        'lecturer' => '/lecturer',
        default => '/admin',
    };
@endphp

<header class="admin-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('uniattend/images/logo.svg') }}" alt="UniAttend" height="32"
                    class="d-inline-block align-text-top me-2">
                <span class="h4 mb-0 fw-bold text-primary-emphasis">{{ $brand }}</span>
            </a>

            <button class="hamburger-menu" type="button" data-sidebar-toggle aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
            </button>

            <div class="search-container flex-grow-1 mx-4">
                <div class="position-relative">
                    <input type="search" class="form-control" placeholder="Search... (Ctrl+K)"
                        data-search-input aria-label="Search">
                    <i class="bi bi-search position-absolute top-50 end-0 translate-middle-y me-3"></i>
                </div>
            </div>

            <div class="navbar-nav flex-row">
                <button class="btn btn-outline-secondary me-2" type="button" onclick="UniAttend.toggleTheme()"
                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Toggle theme">
                    <i class="bi bi-sun-fill theme-icon-light"></i>
                    <i class="bi bi-moon-fill theme-icon-dark d-none"></i>
                </button>

                <button class="btn btn-outline-secondary me-2 d-none d-lg-inline-block" type="button"
                    data-fullscreen-toggle data-bs-toggle="tooltip" data-bs-placement="bottom" title="Toggle fullscreen">
                    <i class="bi bi-arrows-fullscreen icon-hover"></i>
                </button>

                <div class="dropdown me-2">
                    <button class="btn btn-outline-secondary position-relative" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Notifications</h6></li>
                        <li><a class="dropdown-item" href="{{ url('/admin/lecturers') }}">New lecturer account created</a></li>
                        <li><a class="dropdown-item" href="{{ url('/admin/attendance') }}">Attendance sync completed</a></li>
                        <li><a class="dropdown-item" href="{{ url('/admin/reports') }}">Low attendance alert &middot; CSC 401</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-center" href="{{ url('/admin/activity-logs') }}">View all notifications</a></li>
                    </ul>
                </div>

                <div class="dropdown">
                    <button class="btn btn-outline-secondary d-flex align-items-center" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset($user['avatar']) }}" alt="User Avatar" width="24" height="24"
                            class="rounded-circle me-2">
                        <span class="d-none d-md-inline">{{ $user['name'] }}</span>
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-header">{{ $user['role'] }}</span></li>
                        <li><a class="dropdown-item" href="{{ url($base . '/profile') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ url($base . '/settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ url('/auth/logout') }}" class="px-1">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>