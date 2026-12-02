@extends('layouts.admin')

@section('title', 'Faculties')

@section('page-content')
    <x-ui.page-header title="Faculties" subtitle="Top-level academic groupings.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New faculty</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Faculties" :headers="['Faculty', 'Departments', 'Status', 'Actions']">
        <tr>
            <td class="fw-semibold">Faculty of Engineering</td>
            <td>6</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Faculty of Science</td>
            <td>5</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Faculty of Arts</td>
            <td>7</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Faculty of Medicine</td>
            <td>4</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Faculty of Law</td>
            <td>2</td>
            <td><x-ui.status-badge status="inactive" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
    </x-tables.data-table>
@endsection