@extends('layouts.guest')

@section('title', 'Two-factor verification')

@section('page-content')
    <div class="auth-layout">
        <main class="auth-main">
            <div class="auth-topbar">
                <a class="auth-brand" href="{{ url('/') }}">
                    <img src="data:image/svg+xml,%3csvg%20width='32'%20height='32'%20viewBox='0%200%2032%2032'%3e%3crect%20width='32'%20height='32'%20rx='7'%20fill='%232563eb'/%3e%3cpath%20d='M6%2025V7h4l6%207%006-7h4v18h-4V13l-5%206h-2l-5-6v12H6z'%20fill='white'/%3e%3c/svg%3e"
                        alt="">
                    <span>UniAttend</span>
                </a>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="UniAttend.toggleTheme()"
                    aria-label="Toggle colour theme">
                    <i class="bi bi-sun-fill theme-icon-light"></i>
                    <i class="bi bi-moon-fill theme-icon-dark d-none"></i>
                </button>
            </div>

            <div class="auth-body">
                <div class="auth-heading">
                    <h1>Two-factor verification</h1>
                    <p>Enter the 6-digit code from your authenticator app.</p>
                </div>

                <form class="auth-form" id="two-factor-form" data-2fa-form novalidate>
                    <div class="d-flex gap-2 justify-content-between mb-3">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 1">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 2">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 3">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 4">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 5">
                        <input type="text" inputmode="numeric" maxlength="1" class="form-control text-center"
                            data-2fa-digit aria-label="Digit 6">
                    </div>

                    <div class="alert alert-danger py-2 px-3 small d-none" data-2fa-error role="alert"></div>

                    <button type="submit" class="btn btn-primary w-100">
                        <span data-2fa-submit-text>Verify</span>
                    </button>
                </form>

                <p class="auth-footnote"><a href="#">Use a recovery code instead</a></p>
                <p class="auth-legal">UniAttend &mdash; University Attendance Management System.</p>
            </div>
            </main>

            <aside class="auth-aside">
                <div class="auth-aside-inner">
                    <p class="auth-quote">Two-factor authentication adds a second layer of security to your account.</p>
                    <ul class="auth-points">
                        <li><i class="bi bi-check"></i><span>Codes rotate every 30 seconds in your authenticator app.</span></li>
                        <li><i class="bi bi-check"></i><span>Lost your device? Use one of your recovery codes.</span></li>
                    </ul>
                </div>
            </aside>
        </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/two-factor.js') }}" defer></script>
    @endpush
@endsection