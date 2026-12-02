@extends('layouts.admin')

@section('title', 'Settings')

@section('page-content')
    <x-ui.page-header title="Institution Settings" subtitle="Manage your institution's configuration." />

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#info">Institution</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#brand">Branding</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#academic">Academic</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#attendance">Attendance</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security">Security</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="info">
            <x-cards.card title="Institution Information">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Name</label><input class="form-control" value="University of Westbridge"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Short name</label><input class="form-control" value="UWB"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Email</label><input class="form-control" value="admin@westbridge.edu"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Phone</label><input class="form-control" value="+234 800 000 0000"></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="brand">
            <x-cards.card title="Branding">
                <p class="text-muted">Upload your institution logo and set brand colours.</p>
                <div class="mb-3"><label class="form-label small">Logo</label><input type="file" class="form-control"></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Primary colour</label><input type="color" class="form-control form-control-color" value="#2563eb"></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="academic">
            <x-cards.card title="Academic Settings">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Current session</label><select class="form-select"><option>2025 / 2026</option></select></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Default level</label><select class="form-select"><option>100 Level</option></select></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="attendance">
            <x-cards.card title="Attendance Configuration">
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="lowAlert" checked><label class="form-check-label" for="lowAlert">Enable low-attendance alerts</label></div>
                <div class="mb-3"><label class="form-label small">Low attendance threshold (%)</label><input type="number" class="form-control" value="75"></div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="security">
            <x-cards.card title="Security">
                <div class="d-flex align-items-center justify-content-between">
                    <div><h3 class="h6 mb-1">Two-factor authentication</h3><p class="text-muted small mb-0">Require a second factor at sign-in.</p></div>
                    <a href="{{ url('/admin/security/two-factor') }}" class="btn btn-outline-secondary">Manage</a>
                </div>
            </x-cards.card>
        </div>
    </div>
@endsection