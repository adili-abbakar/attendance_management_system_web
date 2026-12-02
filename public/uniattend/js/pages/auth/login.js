/* UniAttend - login page. Plain JS. No Alpine, no backend. */
(function () {
    'use strict';

    function init() {
        var form = document.getElementById('login-form');
        if (!form) return;

        var email = document.getElementById('login-email');
        var password = document.getElementById('login-password');
        var emailError = document.getElementById('login-email-error');
        var passwordError = document.getElementById('login-password-error');
        var failed = document.getElementById('login-failed');
        var submitText = document.getElementById('login-submit-text');
        var spinner = document.getElementById('login-spinner');

        function setError(input, errorEl, message) {
            if (message) {
                errorEl.textContent = message;
                input.classList.add('is-invalid');
            } else {
                errorEl.textContent = '';
                input.classList.remove('is-invalid');
            }
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (failed) failed.classList.add('d-none');

            var emailValue = email.value.trim();
            var passwordValue = password.value;
            var valid = true;

            if (!emailValue) {
                setError(email, emailError, 'Enter your email address.');
                valid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
                setError(email, emailError, 'That does not look like an email address.');
                valid = false;
            } else {
                setError(email, emailError, '');
            }

            if (!passwordValue) {
                setError(password, passwordError, 'Enter your password.');
                valid = false;
            } else {
                setError(password, passwordError, '');
            }

            if (!valid) return;

            // TODO: connect backend. Real flow: POST to /auth/login (Laravel handles auth + 2FA).
            // Demo only: show a loading state then continue to the dashboard.
            spinner.classList.remove('d-none');
            submitText.textContent = 'Signing in\u2026';
            setTimeout(function () {
                window.location.href = '/admin/dashboard';
            }, 700);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();