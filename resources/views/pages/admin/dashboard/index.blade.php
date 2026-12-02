@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-content')
    <x-ui.page-header title="Dashboard" subtitle="Overview of your institution · updated just now">
        <x-slot:actions>
            <a href="{{ url('/admin/students') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>Add student
            </a>
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Refresh data">
                <i class="bi bi-arrow-clockwise icon-hover"></i>
            </button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Total Students" value="4,812" icon="bi-people" color="primary" trend="+4.2%" />
        <x-ui.stat-card label="Total Lecturers" value="186" icon="bi-person-workspace" color="success" trend="+1.8%" />
        <x-ui.stat-card label="Departments" value="24" icon="bi-buildings" color="warning" />
        <x-ui.stat-card label="Active Courses" value="312" icon="bi-book" color="info" trend="+2.4%" />
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <x-charts.chart-card title="Attendance Trend" canvas="attendanceTrendChart" height="320px">
                <x-slot:actions>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active" data-chart-period="7d">7D</button>
                        <button type="button" class="btn btn-outline-primary" data-chart-period="30d">30D</button>
                        <button type="button" class="btn btn-outline-primary" data-chart-period="90d">90D</button>
                    </div>
                </x-slot:actions>
            </x-charts.chart-card>
        </div>

        <div class="col-lg-4">
            <x-cards.card title="Recent Activities" bodyClass="p-2">
                <div class="activity-feed">
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-person-plus"></i></div>
                        <div class="activity-content">
                            <p class="mb-1">New student enrolled</p>
                            <small class="text-muted">BSc Computer Science · 2 minutes ago</small>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-clipboard-check"></i></div>
                        <div class="activity-content">
                            <p class="mb-1">Attendance recorded</p>
                            <small class="text-muted">CSC 401 · Dr. Mensah · 12 minutes ago</small>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-exclamation-triangle"></i></div>
                        <div class="activity-content">
                            <p class="mb-1">Low attendance alert</p>
                            <small class="text-muted">MTH 201 · 38% · 1 hour ago</small>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon"><i class="bi bi-person-check"></i></div>
                        <div class="activity-content">
                            <p class="mb-1">Lecturer account activated</p>
                            <small class="text-muted">Engineering · 2 hours ago</small>
                        </div>
                    </div>
                </div>
            </x-cards.card>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <x-charts.chart-card title="Attendance by Department" canvas="departmentChart" height="300px" />
        </div>
        <div class="col-lg-6">
            <x-charts.chart-card title="Students by Level" canvas="levelChart" height="300px" />
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/admin/dashboard.js') }}" defer></script>
    @endpush
@endsection