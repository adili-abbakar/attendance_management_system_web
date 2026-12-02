@extends('layouts.lecturer')

@section('title', 'My Courses')

@section('page-content')
    <x-ui.page-header title="My Courses" subtitle="Courses you are assigned to teach this session." />

    <x-tables.data-table title="Assigned Courses" :headers="['Code', 'Course', 'Level', 'Enrolled', 'Attendance', 'Actions']">
        @foreach ([
            ['CSC 301', 'Design & Analysis of Algorithms', '300 Level', '86', '90%'],
            ['CSC 305', 'Database Systems', '300 Level', '72', '85%'],
            ['CSC 401', 'Software Engineering', '400 Level', '64', '88%'],
            ['CSC 410', 'AI Fundamentals', '400 Level', '58', '86%'],
        ] as $c)
            <tr>
                <td class="fw-semibold">{{ $c[0] }}</td>
                <td>{{ $c[1] }}</td>
                <td>{{ $c[2] }}</td>
                <td>{{ $c[3] }}</td>
                <td>{{ $c[4] }}</td>
                <td><button class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="View"><i class="bi bi-eye"></i></button></td>
            </tr>
        @endforeach
    </x-tables.data-table>
@endsection