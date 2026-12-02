/* UniAttend - reset password page. Plain JS. No backend. */
(function () {
    'use strict';

    function init() {
        var form = document.getElementById('reset-form');
        if (!form) return;

        var password = document.getElementById('reset-password');
        var confirm = document.getElementById('reset-confirm');
        var passwordError = document.getElementById('reset-password-error');
        var confirmError = document.getElementById('reset-confirm-error');
        var success = document.getElementById('reset-success');
        var submitText = document.getElementById('reset-submit-text');
        var spinner = document.getElementById('reset-spinner');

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
            if (success) success.classList.add('d-none');

            var pw = password.value;
            var cfm = confirm.value;
            var valid = true;

            if (!pw) {
                setError(password, passwordError, 'Choose a password.');
                valid = false;
            } else if (pw.length < 8) {
                setError(password, passwordError, 'Use at least 8 characters.');
                valid = false;
            } else {
                setError(password, passwordError, '');
            }

            if (cfm !== pw) {
                setError(confirm, confirmError, 'The two passwords do not match.');
                valid = false;
            } else {
                setError(confirm, confirmError, '');
            }

            if (!valid) return;

            // TODO: connect backend (POST /reset-password with token). Demo: show success.
            spinner.classList.remove('d-none');
            submitText.textContent = 'Resetting\u2026';
            setTimeout(function () {
                spinner.classList.add('d-none');
                submitText.textContent = 'Reset password';
                if (success) success.classList.remove('d-none');
            }, 700);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();