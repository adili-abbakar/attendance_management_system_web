@extends('layouts.lecturer')

@section('title', 'My Profile')

@section('page-content')
    <x-ui.page-header title="My Profile" subtitle="Update your information and security settings." />

    <div class="row g-4">
        <div class="col-lg-8">
            <x-cards.card title="Personal Information">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label small">Full name</label><input class="form-control" value="Dr. Kwame Mensah"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Email</label><input class="form-control" value="kwame.mensah@westbridge.edu"></div>
                    <div class="col-md-6 mb-3"><label class="form-label small">Department</label><input class="form-control" value="Computer Science" disabled></div>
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
                <div class="text-center mb-3"><img src="{{ asset('uniattend/images/avatar-placeholder.svg') }}" width="80" class="rounded-circle" alt=""></div>
                <div class="text-center"><span class="fw-semibold d-block">Dr. Kwame Mensah</span><span class="text-muted small">Lecturer · Computer Science</span></div>
            </x-cards.card>
        </div>
    </div>
@endsection