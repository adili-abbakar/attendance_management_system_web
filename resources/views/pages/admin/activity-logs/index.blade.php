@extends('layouts.admin')

@section('title', 'Activity Logs')

@section('page-content')
    <x-ui.page-header title="Institution Activity Logs" subtitle="Audit trail of actions within your institution.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-download me-2"></i>Export</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="Activity" :headers="['User', 'Action', 'Details', 'Date']">
        @foreach ([
            ['Amina Yusuf', 'Created student', 'STU-2025-011 · Chiamaka Okafor', '2 min ago'],
            ['Dr. Mensah', 'Recorded attendance', 'CSC 301 · 18 Nov 2025', '12 min ago'],
            ['Amina Yusuf', 'Updated course', 'CSC 305 · Databases', '1 hour ago'],
            ['System', 'Low attendance alert', 'MTH 201 · 70%', '2 hours ago'],
            ['Prof. Bello', 'Activated lecturer', 'LEC-004 · Dr. Njoroge', '3 hours ago'],
        ] as $log)
            <tr>
                <td class="fw-semibold">{{ $log[0] }}</td>
                <td>{{ $log[1] }}</td>
                <td class="text-muted">{{ $log[2] }}</td>
                <td>{{ $log[3] }}</td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection