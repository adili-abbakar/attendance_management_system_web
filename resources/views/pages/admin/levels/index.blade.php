@extends('layouts.admin')

@section('title', 'Levels')

@section('page-content')
    <x-ui.page-header title="Levels" subtitle="Configure academic levels and their ordering.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New level</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Levels" :headers="['Order', 'Name', 'Status', 'Actions']">
        <tr>
            <td>1</td>
            <td class="fw-semibold">100 Level</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td>2</td>
            <td class="fw-semibold">200 Level</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td>3</td>
            <td class="fw-semibold">300 Level</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td>4</td>
            <td class="fw-semibold">400 Level</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
    </x-tables.data-table>
@endsection