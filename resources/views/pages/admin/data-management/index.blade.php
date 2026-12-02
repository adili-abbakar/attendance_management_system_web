@extends('layouts.admin')

@section('title', 'Data Management')

@section('page-content')
    <x-ui.page-header title="Import & Export" subtitle="Bulk import records and export institution data." />

    <div class="row g-4">
        @foreach ([
            ['Students', 'bi-people', 'student-template.csv', 'students.csv'],
            ['Courses', 'bi-book', 'course-template.csv', 'courses.csv'],
            ['Enrolments', 'bi-person-plus', 'enrolment-template.csv', 'enrolments.csv'],
        ] as $card)
            <div class="col-md-4">
                <x-cards.card :title="$card[0]">
                    <p class="text-muted">Import {{ strtolower($card[0]) }} from a CSV file. Download the template to get
                        started.</p>
                    <div class="border rounded p-3 text-center bg-light mb-3">
                        <i class="bi {{ $card[1] }} text-primary" style="font-size: 2rem;"></i>
                        <div class="small text-muted mt-2">Drop a file here or click to upload</div>
                        <input type="file" class="d-none" accept=".csv">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1"><i class="bi bi-download me-1"></i>Template</button>
                        <button type="button" class="btn btn-sm btn-primary flex-grow-1"><i class="bi bi-upload me-1"></i>Import</button>
                    </div>
                </x-cards.card>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <x-cards.card title="Import Preview">
                <x-ui.empty-state icon="bi-eye" title="No file selected"
                    message="Upload a CSV to preview rows, validation errors and duplicates here." />
            </x-cards.card>
        </div>
        <div class="col-lg-4">
            <x-cards.card title="Export">
                <p class="text-muted">Download institution data for backup or analysis.</p>
                <button type="button" class="btn btn-outline-success w-100 mb-2"><i class="bi bi-file-earmark-excel me-2"></i>Export Excel</button>
                <button type="button" class="btn btn-outline-secondary w-100"><i class="bi bi-file-earmark-text me-2"></i>Export CSV</button>
            </x-cards.card>
        </div>
    </div>
@endsection