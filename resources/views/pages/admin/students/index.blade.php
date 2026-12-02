@extends('layouts.admin')

@section('title', 'Students')

@section('page-content')
    <x-ui.page-header title="Students" subtitle="Search, filter and manage student records.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-upload me-2"></i>Import</button>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New student</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Students" :headers="['Student ID', 'Name', 'Department', 'Level', 'Status', 'Actions']" :page-size="8">
        @foreach ([
            ['STU-2025-001', 'Chiamaka Okafor', 'Computer Science', '300 Level', 'active'],
            ['STU-2025-002', 'Ibrahim Suleiman', 'Mathematics', '200 Level', 'active'],
            ['STU-2025-003', 'Grace Adeyemi', 'Medicine', '400 Level', 'active'],
            ['STU-2025-004', 'Daniel Mwangi', 'History', '100 Level', 'pending'],
            ['STU-2025-005', 'Fatima Bello', 'Computer Science', '300 Level', 'suspended'],
            ['STU-2025-006', 'Emeka Nwosu', 'Law', '200 Level', 'active'],
            ['STU-2025-007', 'Aisha Garba', 'Mathematics', '100 Level', 'active'],
            ['STU-2025-008', 'Samuel Otieno', 'Medicine', '300 Level', 'active'],
            ['STU-2025-009', 'Ngozi Eze', 'History', '400 Level', 'active'],
            ['STU-2025-010', 'Yusuf Danjuma', 'Computer Science', '200 Level', 'active'],
        ] as $s)
            <tr>
                <td class="fw-semibold">{{ $s[0] }}</td>
                <td><a href="{{ url('/admin/students/1') }}">{{ $s[1] }}</a></td>
                <td>{{ $s[2] }}</td>
                <td>{{ $s[3] }}</td>
                <td><x-ui.status-badge :status="$s[4]" /></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="bi bi-trash"></i></button>
                </td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection