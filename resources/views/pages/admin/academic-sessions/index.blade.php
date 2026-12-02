@extends('layouts.admin')

@section('title', 'Academic Sessions')

@section('page-content')
    <x-ui.page-header title="Academic Sessions" subtitle="Manage academic years and their status.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New session</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Sessions" :headers="['Session', 'Start Date', 'End Date', 'Status', 'Actions']">
        <tr>
            <td class="fw-semibold">2025 / 2026</td>
            <td>Sep 2025</td>
            <td>Aug 2026</td>
            <td><x-ui.status-badge status="active" /></td>
            <td>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="End"><i class="bi bi-stop-circle"></i></button>
            </td>
        </tr>
        <tr>
            <td class="fw-semibold">2024 / 2025</td>
            <td>Sep 2024</td>
            <td>Aug 2025</td>
            <td><x-ui.status-badge status="ended" /></td>
            <td>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
            </td>
        </tr>
        <tr>
            <td class="fw-semibold">2026 / 2027</td>
            <td>Sep 2026</td>
            <td>Aug 2027</td>
            <td><x-ui.status-badge status="draft" /></td>
            <td>
                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button>
                <button class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" title="Activate"><i class="bi bi-play-circle"></i></button>
            </td>
        </tr>
    </x-tables.data-table>
@endsection