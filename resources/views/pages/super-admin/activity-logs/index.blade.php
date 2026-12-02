@extends('layouts.super-admin')

@section('title', 'Platform Activity Logs')

@section('page-content')
    <x-ui.page-header title="Platform Activity Logs" subtitle="Audit trail of platform-wide actions.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-download me-2"></i>Export</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="Activity" :headers="['User', 'Institution', 'Action', 'Date']">
        @foreach ([
            ['Super Admin', '—', 'Suspended institution', 'Northern University · 1 hour ago'],
            ['Nadia Rahman', '—', 'Created administrator', 'Tunde Cole · 2 hours ago'],
            ['Super Admin', '—', 'Approved institution', 'Eastland Institute · Yesterday'],
            ['System', '—', 'Storage threshold alert', '78% · Yesterday'],
        ] as $log)
            <tr>
                <td class="fw-semibold">{{ $log[0] }}</td>
                <td class="text-muted">{{ $log[1] }}</td>
                <td>{{ $log[2] }}</td>
                <td class="text-muted">{{ $log[3] }}</td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection