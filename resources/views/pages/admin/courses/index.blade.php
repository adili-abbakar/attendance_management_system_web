@extends('layouts.admin')

@section('title', 'Courses')

@section('page-content')
    <x-ui.page-header title="Courses" subtitle="Manage courses, lecturers and enrolments.">
        <x-slot:actions>
            <button type="button" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>New course</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="All Courses" :headers="['Code', 'Title', 'Department', 'Level', 'Lecturer', 'Status', 'Actions']">
        @foreach ([
            ['CSC 301', 'Design & Analysis of Algorithms', 'Computer Science', '300 Level', 'Dr. Mensah', 'active'],
            ['CSC 305', 'Database Systems', 'Computer Science', '300 Level', 'Dr. Bello', 'active'],
            ['MTH 201', 'Advanced Calculus', 'Mathematics', '200 Level', 'Prof. Bello', 'active'],
            ['CSC 401', 'Software Engineering', 'Computer Science', '400 Level', 'Dr. Eze', 'active'],
            ['LAW 210', 'Constitutional Law', 'Law', '200 Level', 'Prof. Bakare', 'draft'],
        ] as $c)
            <tr>
                <td class="fw-semibold">{{ $c[0] }}</td>
                <td><a href="{{ url('/admin/courses/1') }}">{{ $c[1] }}</a></td>
                <td>{{ $c[2] }}</td>
                <td>{{ $c[3] }}</td>
                <td>{{ $c[4] }}</td>
                <td><x-ui.status-badge :status="$c[5]" /></td>
                <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></button></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection