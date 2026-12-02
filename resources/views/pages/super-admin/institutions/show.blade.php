@extends('layouts.super-admin')

@section('title', 'Institution Details')

@section('page-content')
    <x-ui.page-header title="University of Westbridge" subtitle="Institution ID: INST-0001 · University">
        <x-slot:actions>
            <x-ui.status-badge status="active" />
            <button type="button" class="btn btn-outline-warning"><i class="bi bi-pause-circle me-2"></i>Suspend</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Students" value="18,400" icon="bi-people" color="primary" />
        <x-ui.stat-card label="Lecturers" value="620" icon="bi-person-workspace" color="success" />
        <x-ui.stat-card label="Courses" value="1,240" icon="bi-book" color="info" />
        <x-ui.stat-card label="Attendance" value="86%" icon="bi-clipboard-check" color="warning" />
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#ov">Overview</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#admins">Administrators</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#structure">Academic Structure</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#activity">Activity</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="ov">
            <x-cards.card title="Overview">
                <div class="row">
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Email</span><span>admin@westbridge.edu</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Phone</span><span>+234 800 000 0000</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Country</span><span>Nigeria</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Joined</span><span>Jan 2024</span></div>
                </div>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="admins">
            <x-tables.data-table title="Administrators" :headers="['Name', 'Email', 'Role', 'Status']">
                @foreach ([['Amina Yusuf', 'amina@westbridge.edu', 'Institution Admin', 'active'], ['Peter Obi', 'peter@westbridge.edu', 'Viewer', 'active']] as $a)
                    <tr><td class="fw-semibold">{{ $a[0] }}</td><td>{{ $a[1] }}</td><td>{{ $a[2] }}</td><td><x-ui.status-badge :status="$a[3]" /></td></tr>
                @endforeach
            </x-tables.data-table>
        </div>
        <div class="tab-pane fade" id="structure">
            <x-cards.card title="Academic Structure">
                <div class="row">
                    <div class="col-md-4 mb-3"><span class="text-muted d-block small">Faculties</span><span class="fw-semibold">8</span></div>
                    <div class="col-md-4 mb-3"><span class="text-muted d-block small">Departments</span><span class="fw-semibold">24</span></div>
                    <div class="col-md-4 mb-3"><span class="text-muted d-block small">Levels</span><span class="fw-semibold">4</span></div>
                </div>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="activity">
            <x-cards.card title="Recent Activity">
                <div class="activity-feed">
                    <div class="activity-item"><div class="activity-icon"><i class="bi bi-person-plus"></i></div><div class="activity-content"><p class="mb-1">New student enrolled</p><small class="text-muted">2 hours ago</small></div></div>
                </div>
            </x-cards.card>
        </div>
    </div>
@endsection