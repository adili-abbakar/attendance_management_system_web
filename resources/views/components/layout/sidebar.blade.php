@props(['role' => 'admin'])

@php
    $nav = [
        'super-admin' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'path' => '/super-admin/dashboard'],
            ['label' => 'Institutions', 'icon' => 'bi-building', 'path' => '/super-admin/institutions'],
            ['label' => 'Administrators', 'icon' => 'bi-person-badge', 'path' => '/super-admin/administrators'],
            ['label' => 'Activity Logs', 'icon' => 'bi-clock-history', 'path' => '/super-admin/activity-logs'],
            ['label' => 'Settings', 'icon' => 'bi-gear', 'path' => '/super-admin/settings'],
        ],
        'admin' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'path' => '/admin/dashboard'],
            ['label' => 'Academic Sessions', 'icon' => 'bi-calendar-range', 'path' => '/admin/academic-sessions'],
            ['label' => 'Academic Structure', 'icon' => 'bi-diagram-3', 'children' => [
                ['label' => 'Faculties', 'icon' => 'bi-tree', 'path' => '/admin/faculties'],
                ['label' => 'Departments', 'icon' => 'bi-buildings', 'path' => '/admin/departments'],
                ['label' => 'Levels', 'icon' => 'bi-bar-chart-steps', 'path' => '/admin/levels'],
            ]],
            ['label' => 'Students', 'icon' => 'bi-people', 'path' => '/admin/students'],
            ['label' => 'Lecturers', 'icon' => 'bi-person-workspace', 'path' => '/admin/lecturers'],
            ['label' => 'Courses', 'icon' => 'bi-book', 'path' => '/admin/courses'],
            ['label' => 'Course Enrolments', 'icon' => 'bi-person-plus', 'path' => '/admin/course-enrolments'],
            ['label' => 'Attendance', 'icon' => 'bi-clipboard-check', 'path' => '/admin/attendance'],
            ['label' => 'Reports', 'icon' => 'bi-file-earmark-text', 'path' => '/admin/reports'],
            ['label' => 'Data Management', 'icon' => 'bi-arrow-down-up', 'path' => '/admin/data-management'],
            ['label' => 'Roles & Permissions', 'icon' => 'bi-shield-lock', 'path' => '/admin/roles'],
            ['label' => 'Activity Logs', 'icon' => 'bi-clock-history', 'path' => '/admin/activity-logs'],
            ['label' => 'Settings', 'icon' => 'bi-gear', 'path' => '/admin/settings'],
            ['label' => 'My Profile', 'icon' => 'bi-person-circle', 'path' => '/admin/profile'],
        ],
        'lecturer' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'path' => '/lecturer/dashboard'],
            ['label' => 'My Courses', 'icon' => 'bi-book', 'path' => '/lecturer/courses'],
            ['label' => 'My Attendance', 'icon' => 'bi-clipboard-check', 'path' => '/lecturer/attendance'],
            ['label' => 'My Profile', 'icon' => 'bi-person-circle', 'path' => '/lecturer/profile'],
        ],
    ];

    $items = $nav[$role] ?? $nav['admin'];
    $current = trim(request()->path(), '/');
    $isActive = function ($path) use ($current) {
        $path = trim($path, '/');
        return $current === $path || str_starts_with($current, $path . '/');
    };
@endphp

<aside class="admin-sidebar" id="admin-sidebar">
    <div class="sidebar-content">
        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                @foreach ($items as $item)
                    @if (!empty($item['children']))
                        @php
                            $childActive = collect($item['children'])->contains(fn ($c) => $isActive($c['path']));
                            $menuId = 'submenu-' . \Illuminate\Support\Str::slug($item['label']);
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link {{ $childActive ? 'active' : '' }}" href="#"
                                data-bs-toggle="collapse" data-bs-target="#{{ $menuId }}"
                                aria-expanded="{{ $childActive ? 'true' : 'false' }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                                <i class="bi bi-chevron-down ms-auto"></i>
                            </a>
                            <div class="collapse {{ $childActive ? 'show' : '' }}" id="{{ $menuId }}">
                                <ul class="nav nav-submenu">
                                    @foreach ($item['children'] as $child)
                                        <li class="nav-item">
                                            <a class="nav-link {{ $isActive($child['path']) ? 'active' : '' }}"
                                                href="{{ url($child['path']) }}">
                                                <i class="bi {{ $child['icon'] }}"></i>
                                                <span>{{ $child['label'] }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ $isActive($item['path']) ? 'active' : '' }}"
                                href="{{ url($item['path']) }}">
                                <i class="bi {{ $item['icon'] }}"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>

<div class="sidebar-backdrop" aria-hidden="true"></div>