@extends('layouts.admin')

@section('title', 'Roles & Permissions')

@section('page-content')
    <x-ui.page-header title="Roles & Permissions" subtitle="Define roles and assign permissions.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New role</button>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <x-tables.data-table title="Roles" :search="false" :headers="['Role', 'Users', 'Actions']">
                @foreach ([['Super Admin', '2'], ['Institution Admin', '5'], ['Lecturer', '186'], ['Viewer', '12']] as $r)
                    <tr>
                        <td class="fw-semibold">{{ $r[0] }}</td>
                        <td>{{ $r[1] }}</td>
                        <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
                    </tr>
                @endforeach
            </x-tables.data-table>
        </div>
        <div class="col-lg-7">
            <x-cards.card title="Permissions · Institution Admin">
                @foreach (['Manage students', 'Manage lecturers', 'Manage courses', 'Record attendance', 'Generate reports', 'Manage roles'] as $p)
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="perm-{{ \Illuminate\Support\Str::slug($p) }}" checked>
                        <label class="form-check-label" for="perm-{{ \Illuminate\Support\Str::slug($p) }}">{{ $p }}</label>
                    </div>
                @endforeach
            </x-cards.card>
        </div>
    </div>
@endsection