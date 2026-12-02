@extends('layouts.admin')

@section('title', 'My Profile')

@section('page-content')
    <x-ui.page-header title="My Profile" subtitle="Update your personal information and security settings." />

    <div class="row g-4">
        <div class="col-lg-8">
            <x-cards.card title="Personal Information">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Full name</label><input class="form-control" value="Amina Yusuf"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Email</label><input class="form-control" value="amina.yusuf@westbridge.edu"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Role</label><input class="form-control" value="Institution Admin" disabled></div>
                </div>
                <button type="button" class="btn btn-primary">Save changes</button>
            </x-cards.card>

            <div class="mt-4">
                <x-cards.card title="Change Password">
                    <div class="mb-3"><label class="form-label small">Current password</label><input type="password" class="form-control"></div>
                    <div class="mb-3"><label class="form-label small">New password</label><input type="password" class="form-control"></div>
                    <div class="mb-3"><label class="form-label small">Confirm new password</label><input type="password" class="form-control"></div>
                    <button type="button" class="btn btn-primary">Update password</button>
                </x-cards.card>
            </div>
        </div>

        <div class="col-lg-4">
            <x-cards.card title="Profile">
                <div class="text-center mb-3">
                    <img src="{{ asset('uniattend/images/avatar-placeholder.svg') }}" width="80" class="rounded-circle" alt="">
                </div>
                <div class="text-center"><span class="fw-semibold d-block">Amina Yusuf</span><span class="text-muted small">Institution Admin</span></div>
            </x-cards.card>

            <div class="mt-4">
                <x-cards.card title="Security">
                    <div class="d-flex align-items-center justify-content-between">
                        <div><h3 class="h6 mb-1">Two-factor</h3><p class="text-muted small mb-0">Protect your account.</p></div>
                        <x-ui.status-badge status="enabled" />
                    </div>
                    <a href="{{ url('/admin/security/two-factor') }}" class="btn btn-outline-secondary w-100 mt-3">Manage two-factor</a>
                </x-cards.card>
            </div>
        </div>
    </div>
@endsection