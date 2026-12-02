@extends('layouts.admin')

@section('title', 'Course Enrolments')

@section('page-content')
    <x-ui.page-header title="Course Enrolments" subtitle="Enrol students into courses individually or in bulk.">
        <x-slot:actions>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-arrow-down me-2"></i>Export</button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#enrolModal"><i class="bi bi-person-plus me-2"></i>Enrol students</button>
        </x-slot:actions>
    </x-ui.page-header>

    <x-tables.data-table title="Enrolments" :headers="['Student', 'Course', 'Department', 'Level', 'Date', 'Actions']">
        @foreach ([
            ['Chiamaka Okafor', 'CSC 301 · Algorithms', 'Computer Science', '300 Level', '12 Sep 2025'],
            ['Ibrahim Suleiman', 'MTH 201 · Calculus', 'Mathematics', '200 Level', '12 Sep 2025'],
            ['Grace Adeyemi', 'MED 401 · Clinical', 'Medicine', '400 Level', '13 Sep 2025'],
            ['Emeka Nwosu', 'LAW 210 · Constitutional', 'Law', '200 Level', '13 Sep 2025'],
        ] as $e)
            <tr>
                <td class="fw-semibold">{{ $e[0] }}</td>
                <td>{{ $e[1] }}</td>
                <td>{{ $e[2] }}</td>
                <td>{{ $e[3] }}</td>
                <td>{{ $e[4] }}</td>
                <td><button class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Remove"><i class="bi bi-x-lg"></i></button></td>
            </tr>
        @endforeach
    </x-tables.data-table>

    <div class="modal fade" id="enrolModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">Enrol students</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="enrol-course">Course</label>
                        <select class="form-select" id="enrol-course">
                            <option>CSC 301 · Algorithms</option>
                            <option>CSC 305 · Databases</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="enrol-students">Students</label>
                        <select class="form-select" id="enrol-students" multiple size="5">
                            <option>Chiamaka Okafor</option>
                            <option>Ibrahim Suleiman</option>
                            <option>Grace Adeyemi</option>
                        </select>
                        <div class="form-text">Hold Ctrl/Cmd to select multiple. Duplicates are detected automatically.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmEnrol">Enrol</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('confirmEnrol').addEventListener('click', function () {
                var modalEl = document.getElementById('enrolModal');
                var closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.setAttribute('data-bs-dismiss', 'modal');
                closeBtn.className = 'd-none';
                modalEl.appendChild(closeBtn);
                closeBtn.click();
                UniAttend.toast('Students enrolled (demo)', 'success');
            });
        </script>
    @endpush
@endsection