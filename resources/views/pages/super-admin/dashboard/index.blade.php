@extends('layouts.super-admin')

@section('title', 'Super Admin Dashboard')

@section('page-content')
    <x-ui.page-header title="Platform Dashboard" subtitle="System-wide overview across all institutions.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New institution</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Institutions" value="48" icon="bi-building" color="primary" trend="+3" />
        <x-ui.stat-card label="Active" value="42" icon="bi-building-check" color="success" />
        <x-ui.stat-card label="Suspended" value="4" icon="bi-building-slash" color="danger" />
        <x-ui.stat-card label="Administrators" value="126" icon="bi-person-badge" color="info" trend="+8" />
    </div>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Lecturers" value="8,420" icon="bi-person-workspace" color="warning" trend="+2.2%" />
        <x-ui.stat-card label="Students" value="214,800" icon="bi-people" color="primary" trend="+4.5%" />
        <x-ui.stat-card label="Courses" value="12,640" icon="bi-book" color="info" />
        <x-ui.stat-card label="Avg Attendance" value="83%" icon="bi-clipboard-check" color="success" trend="+1.4%" />
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <x-charts.chart-card title="Institution Growth" canvas="saGrowthChart" height="320px" />
        </div>
        <div class="col-lg-4">
            <x-charts.chart-card title="Institution Status" canvas="saStatusChart" height="320px" />
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <x-tables.data-table title="Recent Registrations" :headers="['Institution', 'Administrators', 'Status', 'Date']">
                @foreach ([
                    ['University of Westbridge', '5', 'active', 'Today'],
                    ['Kwame Nkrumah University', '4', 'active', 'Today'],
                    ['Eastland Institute of Tech', '2', 'pending', 'Yesterday'],
                    ['Northern University', '3', 'suspended', '2 days ago'],
                ] as $r)
                    <tr>
                        <td class="fw-semibold"><a href="{{ url('/super-admin/institutions/1') }}">{{ $r[0] }}</a></td>
                        <td>{{ $r[1] }}</td>
                        <td><x-ui.status-badge :status="$r[2]" /></td>
                        <td>{{ $r[3] }}</td>
                    </tr>
                @endforeach
            </x-tables.data-table>
        </div>
        <div class="col-lg-4">
            <x-cards.card title="System Alerts">
                <div class="activity-feed">
                    <div class="activity-item"><div class="activity-icon"><i class="bi bi-exclamation-triangle"></i></div><div class="activity-content"><p class="mb-1">4 institutions suspended</p><small class="text-muted">Review compliance · 1 hour ago</small></div></div>
                    <div class="activity-item"><div class="activity-icon"><i class="bi bi-hdd-network"></i></div><div class="activity-content"><p class="mb-1">Storage at 78%</p><small class="text-muted">Consider upgrading · 3 hours ago</small></div></div>
                </div>
            </x-cards.card>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/super-admin/dashboard.js') }}" defer></script>
    @endpush
@endsection