@extends('layouts.guest')

@section('title', 'Reset password')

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
                    <h1>Reset password</h1>
                    <p>Choose a new password for your account.</p>
                </div>

                <div class="alert alert-success py-2 px-3 small d-none" id="reset-success" role="alert">
                    Your password has been reset. You can now sign in.
                </div>

                <form class="auth-form" id="reset-form" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="reset-password">New password</label>
                        <div class="auth-password">
                            <input type="password" class="form-control" id="reset-password"
                                autocomplete="new-password" placeholder="At least 8 characters" required>
                            <button type="button" class="auth-password-toggle" data-toggle-password
                                data-target="#reset-password" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback" id="reset-password-error"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="reset-confirm">Confirm password</label>
                        <div class="auth-password">
                            <input type="password" class="form-control" id="reset-confirm"
                                autocomplete="new-password" placeholder="Re-enter new password" required>
                            <button type="button" class="auth-password-toggle" data-toggle-password
                                data-target="#reset-confirm" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback" id="reset-confirm-error"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="reset-submit">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="reset-spinner"
                            aria-hidden="true"></span>
                        <span id="reset-submit-text">Reset password</span>
                    </button>
                </form>

                <p class="auth-footnote"><a href="{{ url('/login') }}">Back to sign in</a></p>
            </div>

            <p class="auth-legal">UniAttend &mdash; University Attendance Management System.</p>
        </main>

        <aside class="auth-aside">
            <div class="auth-aside-inner">
                <p class="auth-quote">Use a strong, unique password you don't use elsewhere.</p>
                <ul class="auth-points">
                    <li><i class="bi bi-check"></i><span>Mix upper and lower case, a number and a symbol.</span></li>
                    <li><i class="bi bi-check"></i><span>At least 8 characters are required.</span></li>
                </ul>
            </div>
        </aside>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/reset-password.js') }}" defer></script>
    @endpush
@endsection