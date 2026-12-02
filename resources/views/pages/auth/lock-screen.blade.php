@extends('layouts.guest')

@section('title', 'Lock screen')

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
                <div class="auth-heading text-center">
                    <img src="{{ asset('uniattend/images/avatar-placeholder.svg') }}" alt="Avatar" width="64"
                        height="64" class="rounded-circle mb-3">
                    <h1>Screen locked</h1>
                    <p>Enter your password to unlock your session.</p>
                </div>

                <form class="auth-form" id="lock-form" novalidate>
                    <div class="mb-3">
                        <label class="form-label" for="lock-password">Password</label>
                        <div class="auth-password">
                            <input type="password" class="form-control" id="lock-password"
                                autocomplete="current-password" placeholder="Enter your password" required>
                            <button type="button" class="auth-password-toggle" data-toggle-password
                                data-target="#lock-password" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback" id="lock-password-error"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" id="lock-submit">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="lock-spinner"
                            aria-hidden="true"></span>
                        <span id="lock-submit-text">Unlock</span>
                    </button>
                </form>

                <p class="auth-footnote"><a href="{{ url('/login') }}">Sign in as a different user</a></p>
            </div>

            <p class="auth-legal">UniAttend &mdash; University Attendance Management System.</p>
        </main>

        <aside class="auth-aside">
            <div class="auth-aside-inner">
                <p class="auth-quote">Your session is locked to protect your institution's data.</p>
                <ul class="auth-points">
                    <li><i class="bi bi-check"></i><span>Unlock with your password to continue where you left off.</span></li>
                </ul>
            </div>
        </aside>
    </div>

    @push('scripts')
        <script>
            (function () {
                var form = document.getElementById('lock-form');
                if (!form) return;
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var pw = document.getElementById('lock-password');
                    var err = document.getElementById('lock-password-error');
                    if (!pw.value) {
                        err.textContent = 'Enter your password.';
                        pw.classList.add('is-invalid');
                        return;
                    }
                    pw.classList.remove('is-invalid');
                    err.textContent = '';
                    // TODO: connect backend (verify password). Demo: return to dashboard.
                    window.location.href = '/admin/dashboard';
                });
            })();
        </script>
    @endpush
@endsection