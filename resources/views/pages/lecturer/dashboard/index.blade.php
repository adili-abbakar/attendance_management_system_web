@extends('layouts.lecturer')

@section('title', 'Lecturer Dashboard')

@section('page-content')
    <x-ui.page-header title="Welcome, Dr. Mensah" subtitle="Here is your teaching overview for today." />

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="My Courses" value="4" icon="bi-book" color="primary" />
        <x-ui.stat-card label="Today's Sessions" value="2" icon="bi-calendar-check" color="info" />
        <x-ui.stat-card label="Avg Attendance" value="87%" icon="bi-clipboard-check" color="success" trend="+2.0%" />
        <x-ui.stat-card label="Total Students" value="280" icon="bi-people" color="warning" />
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <x-charts.chart-card title="Attendance Overview" canvas="lecturerChart" height="300px" />
        </div>
        <div class="col-lg-5">
            <x-cards.card title="Today's Sessions">
                <div class="activity-feed">
                    <div class="activity-item"><div class="activity-icon"><i class="bi bi-book"></i></div><div class="activity-content"><p class="mb-1">CSC 301 · Algorithms</p><small class="text-muted">10:00–11:30 · Room 204</small></div></div>
                    <div class="activity-item"><div class="activity-icon"><i class="bi bi-book"></i></div><div class="activity-content"><p class="mb-1">CSC 401 · Software Eng.</p><small class="text-muted">14:00–15:30 · Room 110</small></div></div>
                </div>
            </x-cards.card>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.UniAttend && UniAttend.chart) {
                    UniAttend.chart.line('lecturerChart', ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
                        [{ label: 'Attendance %', data: [85, 88, 84, 90, 87, 89], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .35, fill: true }]);
                }
            });
        </script>
    @endpush
@endsection