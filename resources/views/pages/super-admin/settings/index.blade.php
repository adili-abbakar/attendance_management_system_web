@extends('layouts.super-admin')

@section('title', 'Platform Settings')

@section('page-content')
    <x-ui.page-header title="Platform Settings" subtitle="Global configuration for UniAttend." />

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#brand">Branding</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#general">General</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security">Security</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="brand">
            <x-cards.card title="Branding">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Platform name</label><input class="form-control" value="UniAttend"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Logo</label><input type="file" class="form-control"></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="general">
            <x-cards.card title="General Configuration">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Support email</label><input class="form-control" value="support@uniattend.io"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Default locale</label><select class="form-select"><option>English</option></select></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
        <div class="tab-pane fade" id="security">
            <x-cards.card title="Global Security">
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="force2fa"><label class="form-check-label" for="force2fa">Force two-factor for all administrators</label></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="auditLog" checked><label class="form-check-label" for="auditLog">Enable platform audit logging</label></div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>
        </div>
    </div>
@endsection