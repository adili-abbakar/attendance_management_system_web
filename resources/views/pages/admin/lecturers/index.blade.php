@extends('layouts.admin')

@section('title', 'Lecturers')

@section('page-content')
    <x-ui.page-header title="Lecturers" subtitle="Manage lecturer records and accounts.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-person-plus me-2"></i>Create account</button>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New lecturer</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Lecturers" :headers="['Staff ID', 'Name', 'Department', 'Account', 'Status', 'Actions']">
        @foreach ([
            ['LEC-001', 'Dr. Kwame Mensah', 'Computer Science', 'Active', 'active'],
            ['LEC-002', 'Prof. Ada Bello', 'Mathematics', 'Active', 'active'],
            ['LEC-003', 'Dr. Samuel Eze', 'History', 'Active', 'active'],
            ['LEC-004', 'Dr. Mary Njoroge', 'Medicine', 'Pending', 'pending'],
            ['LEC-005', 'Prof. Tunde Bakare', 'Law', 'Inactive', 'inactive'],
        ] as $l)
            <tr>
                <td class="fw-semibold">{{ $l[0] }}</td>
                <td><a href="{{ url('/admin/lecturers/1') }}">{{ $l[1] }}</a></td>
                <td>{{ $l[2] }}</td>
                <td>{{ $l[3] }}</td>
                <td><x-ui.status-badge :status="$l[4]" /></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Toggle status"><i class="bi bi-power"></i></button>
                </td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection