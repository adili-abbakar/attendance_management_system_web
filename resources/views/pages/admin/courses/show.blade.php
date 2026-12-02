@extends('layouts.admin')

@section('title', 'Course Details')

@section('page-content')
    <x-ui.page-header title="CSC 301 · Algorithms" subtitle="Computer Science · 300 Level · 2025/2026">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-pencil me-2"></i>Edit</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Enrolled" value="86" icon="bi-people" color="primary" />
        <x-ui.stat-card label="Attendance" value="90%" icon="bi-clipboard-check" color="success" trend="+2.1%" />
        <x-ui.stat-card label="Sessions" value="24" icon="bi-calendar-check" color="info" />
        <x-ui.stat-card label="Lecturer" value="Dr. Mensah" icon="bi-person-workspace" color="warning" />
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#ov">Overview</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#lec">Lecturers</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu">Students</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#att">Attendance</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="ov">
            <x-cards.card title="Academic Details">
                <div class="row">
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Course code</span><span class="fw-semibold">CSC 301</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Session</span><span>2025 / 2026</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Department</span><span>Computer Science</span></div>
                    <div class="col-md-6 mb-3"><span class="text-muted d-block small">Level</span><span>300 Level</span></div>
                </div>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="lec">
            <x-cards.card title="Assigned Lecturers">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('uniattend/images/avatar-placeholder.svg') }}" width="40" class="rounded-circle" alt="">
                    <div><div class="fw-semibold">Dr. Kwame Mensah</div><div class="text-muted small">Course lead</div></div>
                </div>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="stu">
            <x-tables.data-table title="Enrolled Students" :headers="['ID', 'Name', 'Level', 'Attendance']">
                @foreach ([['STU-2025-001', 'Chiamaka Okafor', '300 Level', '94%'], ['STU-2025-005', 'Fatima Bello', '300 Level', '78%'], ['STU-2025-010', 'Yusuf Danjuma', '200 Level', '88%']] as $s)
                    <tr><td class="fw-semibold">{{ $s[0] }}</td><td>{{ $s[1] }}</td><td>{{ $s[2] }}</td><td>{{ $s[3] }}</td></tr>
                @endforeach
            </x-tables.data-table>
        </div>
        <div class="tab-pane fade" id="att">
            <x-charts.chart-card title="Attendance by Week" canvas="courseAttendanceChart" height="300px" />
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.UniAttend && UniAttend.chart) {
                    UniAttend.chart.bar('courseAttendanceChart', ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                        [{ label: 'Present', data: [80, 86, 82, 90, 88, 91], backgroundColor: '#2563eb' }]);
                }
            });
        </script>
    @endpush
@endsection