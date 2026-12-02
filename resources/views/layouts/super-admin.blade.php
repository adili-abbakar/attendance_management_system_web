@extends('layouts.base')

@section('body-class', 'admin-layout')

@section('content')
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div id="loading-screen" class="loading-screen">
        <div class="loading-spinner">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    <div class="admin-app">
        <div class="admin-wrapper" id="admin-wrapper">
            <x-layout.header brand="UniAttend" role="super-admin" :user="['name' => 'Super Admin', 'role' => 'Platform Admin', 'avatar' => 'uniattend/images/avatar-placeholder.svg']" />
            <x-layout.sidebar role="super-admin" />

            <main id="main-content" class="admin-main">
                <div class="container-fluid p-4 p-lg-4">
                    @yield('page-content')
                </div>
            </main>

            <x-layout.footer />
        </div>
    </div>

    <div aria-live="polite" aria-atomic="true" class="position-fixed top-0 end-0 p-3" style="z-index: 11">
        <div id="toast-container"></div>
    </div>
@endsection