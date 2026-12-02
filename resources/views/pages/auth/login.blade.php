@extends('layouts.guest')

@section('title', 'Sign in')

@section('page-content')
    <div class="auth-layout">
            <main class="auth-main">
                <div class="auth-topbar">
                    <a class="auth-brand" href="{{ url('/') }}">
                        <img src="data:image/svg+xml,%3csvg%20width='32'%20height='32'%20viewBox='0%200%2032%2032'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%20role='img'%20aria-label='UniAttend'%3e%3crect%20width='32'%20height='32'%20rx='7'%20fill='%232563eb'/%3e%3cpath%20d='M6%2025V7h4l6%207%206-7h4v18h-4V13l-5%206h-2l-5-6v12H6z'%20fill='white'/%3e%3c/svg%3e"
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
                        <h1>Sign in</h1>
                        <p>Use your institutional email to access the dashboard.</p>
                    </div>

                    <div class="alert alert-danger py-2 px-3 small d-none" id="login-failed" role="alert">
                        That email and password combination is not recognised.
                    </div>

                    <form class="auth-form" id="login-form" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="login-email">Email address</label>
                            <input type="email" class="form-control" id="login-email" autocomplete="username"
                                placeholder="you@university.edu" required>
                            <div class="invalid-feedback" id="login-email-error"></div>
                        </div>

                        <div class="mb-3">
                            <div class="form-label-row">
                                <label class="form-label" for="login-password">Password</label>
                                <a href="{{ url('/forgot-password') }}">Forgot?</a>
                            </div>
                            <div class="auth-password">
                                <input type="password" class="form-control" id="login-password"
                                    autocomplete="current-password" placeholder="Enter your password" required>
                                <button type="button" class="auth-password-toggle" data-toggle-password
                                    data-target="#login-password" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <div class="invalid-feedback" id="login-password-error"></div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="login-remember">
                            <label class="form-check-label small" for="login-remember">Keep me signed in for 30 days</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="login-submit">
                            <span class="spinner-border spinner-border-sm me-2 d-none" id="login-spinner"
                                aria-hidden="true"></span>
                            <span id="login-submit-text">Sign in</span>
                        </button>
                    </form>

                    <p class="auth-footnote">New here? Contact your institution administrator to request an account.</p>
                </div>

                <p class="auth-legal">UniAttend &mdash; University Attendance Management System.</p>
            </main>

            <aside class="auth-aside">
                <div class="auth-aside-inner">
                    <p class="auth-quote">Everything a university needs to track attendance, and nothing it doesn't.</p>
                    <ul class="auth-points">
                        <li><i class="bi bi-check"></i><span>Manage students, lecturers, courses and academic sessions in one place.</span></li>
                        <li><i class="bi bi-check"></i><span>Track attendance with live statistics and low-attendance alerts.</span></li>
                        <li><i class="bi bi-check"></i><span>Works across desktop, tablet and mobile, online or behind a strict network.</span></li>
                        <li><i class="bi bi-check"></i><span>Role-based access for super admins, institution admins and lecturers.</span></li>
                    </ul>
                    <dl class="auth-stats">
                        <div><dt>30+</dt><dd>Modules</dd></div>
                        <div><dt>3</dt><dd>Roles</dd></div>
                        <div><dt>2FA</dt><dd>Security</dd></div>
                    </dl>
                </div>
            </aside>
        </div>

    @push('scripts')
        <script src="{{ asset('uniattend/js/pages/auth/login.js') }}" defer></script>
    @endpush
@endsection