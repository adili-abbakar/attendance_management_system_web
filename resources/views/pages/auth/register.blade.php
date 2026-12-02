@extends('layouts.guest')

@section('title', 'Create Account')

@section('page-content')

    <div class="auth-layout">
            <main class="auth-main">
                <div class="auth-topbar">
                    <a class="auth-brand" href="{{ url('/') }}">
                        <img src="data:image/svg+xml,%3csvg%20width='32'%20height='32'%20viewBox='0%200%2032%2032'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%20role='img'%20aria-label='Metis'%3e%3crect%20width='32'%20height='32'%20rx='7'%20fill='%232563eb'/%3e%3cpath%20d='M6%2025V7h4l6%207%206-7h4v18h-4V13l-5%206h-2l-5-6v12H6z'%20fill='white'/%3e%3c/svg%3e"
                            alt="">
                        <span>Metis</span>
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-theme-toggle
                        aria-label="Toggle colour theme">
                        <i class="bi bi-sun-fill theme-icon-light"></i>
                        <i class="bi bi-moon-fill theme-icon-dark d-none"></i>
                    </button>
                </div>

                <div class="auth-body">
                    <div class="auth-heading">
                        <h1>Create your account</h1>
                        <p>Free while the workspace is in trial. No card needed.</p>
                    </div>

                    <form class="auth-form" id="register-form" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="register-name">Full name</label>
                            <input type="text" class="form-control" id="register-name" autocomplete="name"
                                placeholder="Ada Lovelace" required>
                            <div class="invalid-feedback" id="register-name-error"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="register-email">Work email</label>
                            <input type="email" class="form-control" id="register-email" autocomplete="username"
                                placeholder="you@company.com" required>
                            <div class="invalid-feedback" id="register-email-error"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="register-password">Password</label>
                            <div class="auth-password">
                                <input type="password" class="form-control" id="register-password"
                                    autocomplete="new-password" placeholder="At least 8 characters" required>
                                <button type="button" class="auth-password-toggle" id="register-toggle"
                                    aria-label="Show password">
                                    <i class="bi bi-eye" id="register-toggle-icon"></i>
                                </button>
                                <div class="invalid-feedback" id="register-password-error"></div>
                            </div>
                            <div class="auth-strength" aria-hidden="true">
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                            <div class="form-text d-flex justify-content-between">
                                <span>Mix upper and lower case, a number and a symbol.</span>
                                <span id="register-strength-text" aria-live="polite"></span>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="register-terms">
                            <label class="form-check-label small" for="register-terms">
                                I agree to the <a href="#">terms of service</a> and <a href="#">privacy
                                    policy</a>.
                            </label>
                            <div class="invalid-feedback d-block" id="register-terms-error"></div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" id="register-submit">
                            <span class="spinner-border spinner-border-sm me-2 d-none" id="register-spinner"
                                aria-hidden="true"></span>
                            <span id="register-submit-text">Create account</span>
                        </button>
                    </form>

                    <p class="auth-footnote">Already have an account? <a href="{{ url('/login') }}">Sign in</a></p>
                </div>

                <p class="auth-legal">Demo template &mdash; no account is created and nothing is sent anywhere.</p>
            </main>

            <aside class="auth-aside">
                <div class="auth-aside-inner">
                    <p class="auth-quote">Everything the admin layer needs, and nothing it doesn't.</p>
                    <ul class="auth-points">
                        <li><i class="bi bi-check"></i><span>30 pages built on Bootstrap 5.3 &mdash; no jQuery, no globals,
                                no build-time surprises.</span></li>
                        <li><i class="bi bi-check"></i><span>Zero third-party runtime requests. Fonts, icons and charts are
                                all self-hosted, so it runs offline and behind a strict CSP.</span></li>
                        <li><i class="bi bi-check"></i><span>Light and dark themes that are each designed, not
                                colour-flipped.</span></li>
                        <li><i class="bi bi-check"></i><span>Every page is smoke-tested in a real browser on each
                                commit.</span></li>
                    </ul>
                    <dl class="auth-stats">
                        <div>
                            <dt>30</dt>
                            <dd>Pages</dd>
                        </div>
                        <div>
                            <dt>0</dt>
                            <dd>CDN calls</dd>
                        </div>
                        <div>
                            <dt>MIT</dt>
                            <dd>Licence</dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>

        {{-- Plain JavaScript for the register form. No Alpine, no backend. --}}
        <script>
            (function () {
                var form = document.getElementById('register-form');
                var name = document.getElementById('register-name');
                var email = document.getElementById('register-email');
                var password = document.getElementById('register-password');
                var terms = document.getElementById('register-terms');
                var nameError = document.getElementById('register-name-error');
                var emailError = document.getElementById('register-email-error');
                var passwordError = document.getElementById('register-password-error');
                var termsError = document.getElementById('register-terms-error');
                var toggle = document.getElementById('register-toggle');
                var toggleIcon = document.getElementById('register-toggle-icon');
                var strengthText = document.getElementById('register-strength-text');
                var segments = document.querySelectorAll('.auth-strength span');
                var submitText = document.getElementById('register-submit-text');
                var spinner = document.getElementById('register-spinner');

                // Show or hide a field error message.
                function setError(input, errorEl, message) {
                    if (message) {
                        errorEl.textContent = message;
                        input.classList.add('is-invalid');
                    } else {
                        errorEl.textContent = '';
                        input.classList.remove('is-invalid');
                    }
                }

                // Very simple password strength: score 0 to 4.
                function scorePassword(value) {
                    var score = 0;
                    if (value.length >= 8) score++;
                    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
                    if (/[0-9]/.test(value)) score++;
                    if (/[^A-Za-z0-9]/.test(value)) score++;
                    return score;
                }

                function updateStrength() {
                    var score = scorePassword(password.value);
                    var color = 'bg-danger';
                    var text = 'Very weak';
                    if (score === 2) { color = 'bg-warning'; text = 'Weak'; }
                    if (score === 3) { color = 'bg-info'; text = 'Good'; }
                    if (score === 4) { color = 'bg-success'; text = 'Strong'; }

                    for (var i = 0; i < segments.length; i++) {
                        segments[i].className = i < score ? color : '';
                    }
                    strengthText.textContent = password.value ? text : '';
                }

                // Show / hide the password.
                toggle.addEventListener('click', function () {
                    if (password.type === 'password') {
                        password.type = 'text';
                        toggleIcon.className = 'bi bi-eye-slash';
                        toggle.setAttribute('aria-label', 'Hide password');
                    } else {
                        password.type = 'password';
                        toggleIcon.className = 'bi bi-eye';
                        toggle.setAttribute('aria-label', 'Show password');
                    }
                });

                // Update the strength meter while typing.
                password.addEventListener('input', updateStrength);

                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    var nameValue = name.value.trim();
                    var emailValue = email.value.trim();
                    var passwordValue = password.value;
                    var valid = true;

                    // Validate full name.
                    if (!nameValue) {
                        setError(name, nameError, 'Enter your full name.');
                        valid = false;
                    } else {
                        setError(name, nameError, '');
                    }

                    // Validate email.
                    if (!emailValue) {
                        setError(email, emailError, 'Enter your email address.');
                        valid = false;
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
                        setError(email, emailError, 'That does not look like an email address.');
                        valid = false;
                    } else {
                        setError(email, emailError, '');
                    }

                    // Validate password.
                    if (!passwordValue) {
                        setError(password, passwordError, 'Choose a password.');
                        valid = false;
                    } else if (passwordValue.length < 8) {
                        setError(password, passwordError, 'Use at least 8 characters.');
                        valid = false;
                    } else {
                        setError(password, passwordError, '');
                    }

                    // Validate terms checkbox.
                    if (!terms.checked) {
                        termsError.textContent = 'You need to accept the terms to continue.';
                        valid = false;
                    } else {
                        termsError.textContent = '';
                    }

                    if (!valid) {
                        return;
                    }

                    // TODO: connect your backend here (POST name + email + password).

                    // Demo behaviour: go to the next step after a short delay.
                    spinner.classList.remove('d-none');
                    submitText.textContent = 'Creating account\u2026';
                    setTimeout(function () {
                        window.location.href = '/two-factor-challenge';
                    }, 700);
                });
            })();
        </script>
@endsection