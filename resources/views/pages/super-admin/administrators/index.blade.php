@extends('layouts.super-admin')

@section('title', 'Platform Administrators')

@section('page-content')
    <x-ui.page-header title="Platform Administrators" subtitle="Manage platform-level administrator accounts.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New administrator</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="Administrators" :headers="['Name', 'Email', 'Role', 'Status', 'Actions']">
        @foreach ([
            ['Super Admin', 'root@uniattend.io', 'Super Admin', 'active'],
            ['Nadia Rahman', 'nadia@uniattend.io', 'Platform Admin', 'active'],
            ['Tunde Cole', 'tunde@uniattend.io', 'Support', 'pending'],
        ] as $a)
            <tr>
                <td class="fw-semibold">{{ $a[0] }}</td>
                <td>{{ $a[1] }}</td>
                <td>{{ $a[2] }}</td>
                <td><x-ui.status-badge :status="$a[3]" /></td>
                <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection