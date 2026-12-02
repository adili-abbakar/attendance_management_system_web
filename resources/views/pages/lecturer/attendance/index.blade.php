@extends('layouts.lecturer')

@section('title', 'My Attendance Sessions')

@section('page-content')
    <x-ui.page-header title="My Attendance Sessions" subtitle="Sessions you have recorded.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New session</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="Sessions" :headers="['Course', 'Date', 'Present', 'Absent', 'Rate', 'Status']">
        @foreach ([
            ['CSC 301 · Algorithms', '18 Nov 2025', '80', '6', '93%', 'present'],
            ['CSC 401 · Software Eng.', '17 Nov 2025', '58', '6', '91%', 'present'],
            ['CSC 305 · Databases', '15 Nov 2025', '65', '7', '90%', 'present'],
            ['CSC 410 · AI', '14 Nov 2025', '50', '8', '86%', 'late'],
        ] as $s)
            <tr>
                <td class="fw-semibold">{{ $s[0] }}</td>
                <td>{{ $s[1] }}</td>
                <td>{{ $s[2] }}</td>
                <td>{{ $s[3] }}</td>
                <td>{{ $s[4] }}</td>
                <td><x-ui.status-badge :status="$s[5]" /></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection