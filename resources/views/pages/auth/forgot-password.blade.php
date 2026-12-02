@extends('layouts.guest')

@section('title', 'Forgot password')

@section('page-content')
    <div class="auth-layout">
        <main class="auth-main">
            <div class="auth-topbar">
                <a class="auth-brand" href="{{ url('/') }}">
                    <img src="data:image/svg+xml,%3csvg%20width='32'%20height='32'%20viewBox='0%200%2032%2032'%3e%3crect%20width='32'%20height='32'%20rx='7'%20fill='%232563eb'/%3e%3cpath%20d='M6%2025V7h4l6%207%206-7h4v18h-4V13l-5%206h-2l-5-6v12H6z'%20fill='white'/%3e%3c/svg%3e"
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
                    <h1>Forgot password</h1>
                    <p>Enter your email and we'll send you a reset link.</p>
                </div>

                <div class="alert alert-success py-2 px-3 small d-none" id="forgot-success" role="alert">
                    If an account exists for that email, a reset link has been sent.
                </div>

                <form class="auth-form" id="forgot-form" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="forgot-email">Email address</label>
                        <input type="email" class="form-control" id="forgot-email" autocomplete="username"
                            placeholder="you@university.edu" required>
                        <div class="invalid-feedback" id="forgot-email-error"></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="forgot-submit">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="forgot-spinner"
                            aria-hidden="true"></span>
                        <span id="forgot-submit-text">Send reset link</span>
                    </button>
                </form>

                <p class="auth-footnote"><a href="{{ url('/login') }}">Back to sign in</a></p>
            </div>

            <p class="auth-legal">UniAttend &mdash; University Attendance Management System.</p>
        </main>

        <aside class="auth-aside">
            <div class="auth-aside-inner">
                <p class="auth-quote">Account recovery is handled securely by your institution.</p>
                <ul class="auth-points">
                    <li><i class="bi bi-check"></i><span>Reset links expire after a short period for your security.</span></li>
                    <li><i class="bi bi-check"></i><span>If you have two-factor enabled, you'll need it after resetting.</span></li>
                </ul>
            </div>
        </aside>
    </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/forgot-password.js') }}" defer></script>
    @endpush
@endsection