@extends('layouts.super-admin')

@section('title', 'Institutions')

@section('page-content')
    <x-ui.page-header title="Institution Management" subtitle="Create, review and manage institutions on the platform.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New institution</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Institutions" :headers="['Institution', 'Type', 'Students', 'Status', 'Actions']">
        @foreach ([
            ['University of Westbridge', 'University', '18,400', 'active'],
            ['Kwame Nkrumah University', 'University', '22,100', 'active'],
            ['Eastland Institute of Tech', 'Polytechnic', '9,800', 'pending'],
            ['Northern University', 'University', '14,200', 'suspended'],
            ['Lagos City College', 'College', '6,400', 'active'],
        ] as $i)
            <tr>
                <td class="fw-semibold"><a href="{{ url('/super-admin/institutions/1') }}">{{ $i[0] }}</a></td>
                <td>{{ $i[1] }}</td>
                <td>{{ $i[2] }}</td>
                <td><x-ui.status-badge :status="$i[3]" /></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></button>
                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Suspend"><i class="bi bi-pause-circle"></i></button>
                </td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection