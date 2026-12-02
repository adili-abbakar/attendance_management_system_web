@extends('layouts.admin')

@section('title', 'Departments')

@section('page-content')
    <x-ui.page-header title="Departments" subtitle="Departments grouped under faculties.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New department</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Departments" :headers="['Department', 'Faculty', 'Lecturers', 'Status', 'Actions']">
        <tr>
            <td class="fw-semibold">Computer Science</td>
            <td>Engineering</td>
            <td>28</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Mathematics</td>
            <td>Science</td>
            <td>19</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">History</td>
            <td>Arts</td>
            <td>12</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
        <tr>
            <td class="fw-semibold">Medicine</td>
            <td>Medicine</td>
            <td>34</td>
            <td><x-ui.status-badge status="active" /></td>
            <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
        </tr>
    </x-tables.data-table>
@endsection