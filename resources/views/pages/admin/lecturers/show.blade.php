@extends('layouts.admin')

@section('title', 'Lecturer Details')

@section('page-content')
    <x-ui.page-header title="Dr. Kwame Mensah" subtitle="LEC-001 · Computer Science">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-pencil me-2"></i>Edit</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Courses" value="4" icon="bi-book" color="primary" />
        <x-ui.stat-card label="Avg Attendance" value="87%" icon="bi-clipboard-check" color="success" trend="+2.0%" />
        <x-ui.stat-card label="Sessions" value="128" icon="bi-calendar-check" color="info" />
        <x-ui.stat-card label="Account" value="Active" icon="bi-person-check" color="success" />
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <x-cards.card title="Personal Information">
                <div class="mb-3"><span class="text-muted d-block small">Email</span><span>kwame.mensah@university.edu</span></div>
                <div class="mb-3"><span class="text-muted d-block small">Department</span><span>Computer Science</span></div>
                <div class="mb-0"><span class="text-muted d-block small">Account status</span><x-ui.status-badge status="active" /></div>
            </x-cards.card>
        </div>
        <div class="col-lg-7">
            <x-tables.data-table title="Assigned Courses" :headers="['Code', 'Course', 'Enrolled', 'Attendance']">
                @foreach ([['CSC 301', 'Algorithms', '86', '90%'], ['CSC 305', 'Databases', '72', '85%'], ['CSC 401', 'Software Eng.', '64', '88%'], ['CSC 410', 'AI Fundamentals', '58', '86%']] as $c)
                    <tr><td class="fw-semibold">{{ $c[0] }}</td><td>{{ $c[1] }}</td><td>{{ $c[2] }}</td><td>{{ $c[3] }}</td></tr>
                @endforeach
            </x-tables.data-table>
        </div>
    </div>
@endsection