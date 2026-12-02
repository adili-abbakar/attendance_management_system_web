@extends('layouts.admin')

@section('title', 'Attendance Session')

@section('page-content')
    <x-ui.page-header title="CSC 301 · Algorithms" subtitle="Dr. Kwame Mensah · 18 Nov 2025 · 10:00–11:30">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-download me-2"></i>Export</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Enrolled" value="86" icon="bi-people" color="primary" />
        <x-ui.stat-card label="Present" value="80" icon="bi-person-check" color="success" />
        <x-ui.stat-card label="Absent" value="6" icon="bi-person-x" color="danger" />
        <x-ui.stat-card label="Attendance" value="93%" icon="bi-clipboard-check" color="info" />
    </div>

    <x-tables.data-table title="Attendance Records" :headers="['Student ID', 'Name', 'Status', 'Time', 'Sync']">
        @foreach ([
            ['STU-2025-001', 'Chiamaka Okafor', 'present', '10:02', 'Synced'],
            ['STU-2025-002', 'Ibrahim Suleiman', 'present', '10:05', 'Synced'],
            ['STU-2025-005', 'Fatima Bello', 'absent', '—', 'Synced'],
            ['STU-2025-006', 'Emeka Nwosu', 'late', '10:18', 'Pending'],
            ['STU-2025-010', 'Yusuf Danjuma', 'present', '10:01', 'Synced'],
        ] as $r)
            <tr>
                <td class="fw-semibold">{{ $r[0] }}</td>
                <td>{{ $r[1] }}</td>
                <td><x-ui.status-badge :status="$r[2]" /></td>
                <td>{{ $r[3] }}</td>
                <td><span class="small text-muted">{{ $r[4] }}</span></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection