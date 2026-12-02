@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('page-content')
    <x-ui.page-header title="Reports & Analytics" subtitle="Generate attendance and performance reports.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer me-2"></i>Print</button>
            <button type="button" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-2"></i>Excel</button>
            <button type="button" class="btn btn-primary"><i class="bi bi-file-earmark-pdf me-2"></i>PDF</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-cards.card title="Filters" bodyClass="p-3">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small">Report type</label>
                <select class="form-select form-select-sm">
                    <option>Student attendance</option>
                    <option>Course attendance</option>
                    <option>Lecturer report</option>
                    <option>Department report</option>
                    <option>Low attendance</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Department</label>
                <select class="form-select form-select-sm"><option>All departments</option><option>Computer Science</option></select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">From</label>
                <input type="date" class="form-control form-control-sm" value="2025-09-01">
            </div>
            <div class="col-md-3">
                <label class="form-label small">To</label>
                <input type="date" class="form-control form-control-sm" value="2025-11-30">
            </div>
        </div>
    </x-cards.card>

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <x-charts.chart-card title="Attendance Overview" canvas="reportChart" height="320px" />
        </div>
        <div class="col-lg-4">
            <x-charts.chart-card title="Status Split" canvas="reportSplitChart" height="320px" />
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.UniAttend && UniAttend.chart) {
                    UniAttend.chart.line('reportChart', ['Sep', 'Oct', 'Nov'],
                        [{ label: 'Present', data: [82, 85, 84], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .35, fill: true },
                         { label: 'Absent', data: [12, 10, 11], borderColor: '#dc2626', tension: .35 }]);
                    UniAttend.chart.doughnut('reportSplitChart', ['Present', 'Absent', 'Late'], [84, 11, 5]);
                }
            });
        </script>
    @endpush
@endsection