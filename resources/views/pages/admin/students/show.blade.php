@extends('layouts.admin')

@section('title', 'Student Details')

@section('page-content')
    <x-ui.page-header title="Chiamaka Okafor" subtitle="STU-2025-001 · Computer Science · 300 Level">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-pencil me-2"></i>Edit</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Attendance" value="92%" icon="bi-clipboard-check" color="success" trend="+3.1%" />
        <x-ui.stat-card label="Courses" value="6" icon="bi-book" color="primary" />
        <x-ui.stat-card label="Sessions Missed" value="4" icon="bi-calendar-x" color="danger" />
        <x-ui.stat-card label="Status" value="Active" icon="bi-person-check" color="success" />
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview">Overview</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#enrolments">Enrolments</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#attendance">Attendance</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="overview">
            <x-cards.card title="Personal Information">
                <div class="row">
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Full name</span><span class="fw-semibold">Chiamaka Okafor</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Email</span><span>chiamaka.okafor@university.edu</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Department</span><span>Computer Science</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Level</span><span>300 Level</span></div>
                </div>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="enrolments">
            <x-tables.data-table title="Enrolled Courses" :headers="['Code', 'Course', 'Lecturer', 'Attendance']">
                @foreach ([['CSC 301', 'Algorithms', 'Dr. Mensah', '94%'], ['CSC 305', 'Databases', 'Dr. Bello', '88%'], ['CSC 401', 'Software Eng.', 'Dr. Eze', '91%']] as $c)
                    <tr><td class="fw-semibold">{{ $c[0] }}</td><td>{{ $c[1] }}</td><td>{{ $c[2] }}</td><td>{{ $c[3] }}</td></tr>
                @endforeach
            </x-tables.data-table>
        </div>
        <div class="tab-pane fade" id="attendance">
            <x-charts.chart-card title="Attendance History" canvas="studentAttendanceChart" height="300px" />
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.UniAttend && UniAttend.chart) {
                    UniAttend.chart.line('studentAttendanceChart', ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                        [{ label: 'Attendance %', data: [90, 94, 88, 96, 92, 91], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .35, fill: true }]);
                }
            });
        </script>
    @endpush
@endsection