@extends('layouts.admin')

@section('title', 'Attendance')

@section('page-content')
    <x-ui.page-header title="Attendance Management" subtitle="Monitor attendance sessions across the institution.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New session</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-3 g-lg-4 mb-4">
        <x-ui.stat-card label="Sessions" value="128" icon="bi-calendar-check" color="primary" />
        <x-ui.stat-card label="Avg Attendance" value="84%" icon="bi-clipboard-check" color="success" trend="+1.9%" />
        <x-ui.stat-card label="Low Attendance" value="7" icon="bi-exclamation-triangle" color="warning" />
        <x-ui.stat-card label="Late Records" value="23" icon="bi-clock" color="info" />
    </div>

    <x-tables.data-table title="Attendance Sessions" :headers="['Course', 'Lecturer', 'Date', 'Present', 'Absent', 'Rate', 'Status', 'Actions']">
        @foreach ([
            ['CSC 301 · Algorithms', 'Dr. Mensah', '18 Nov 2025', '80', '6', '93%', 'present'],
            ['MTH 201 · Calculus', 'Prof. Bello', '18 Nov 2025', '42', '18', '70%', 'late'],
            ['CSC 401 · Software Eng.', 'Dr. Eze', '17 Nov 2025', '58', '6', '91%', 'present'],
            ['LAW 210 · Constitutional', 'Prof. Bakare', '17 Nov 2025', '30', '20', '60%', 'absent'],
        ] as $a)
            <tr>
                <td class="fw-semibold"><a href="{{ url('/admin/attendance/sessions/1') }}">{{ $a[0] }}</a></td>
                <td>{{ $a[1] }}</td>
                <td>{{ $a[2] }}</td>
                <td>{{ $a[3] }}</td>
                <td>{{ $a[4] }}</td>
                <td>{{ $a[5] }}</td>
                <td><x-ui.status-badge :status="$a[6]" /></td>
                <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></button></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection