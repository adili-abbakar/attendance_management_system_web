/* UniAttend - forgot password page. Plain JS. No backend. */
(function () {
    'use strict';

    function init() {
        var form = document.getElementById('forgot-form');
        if (!form) return;

        var email = document.getElementById('forgot-email');
        var emailError = document.getElementById('forgot-email-error');
        var success = document.getElementById('forgot-success');
        var submitText = document.getElementById('forgot-submit-text');
        var spinner = document.getElementById('forgot-spinner');

        function setError(message) {
            if (message) {
                emailError.textContent = message;
                email.classList.add('is-invalid');
            } else {
                emailError.textContent = '';
                email.classList.remove('is-invalid');
            }
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (success) success.classList.add('d-none');

            var value = email.value.trim();
            if (!value) {
                setError('Enter your email address.');
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                setError('That does not look like an email address.');
                return;
            }
            setError('');

            // TODO: connect backend (POST /forgot-password). Demo: show success message.
            spinner.classList.remove('d-none');
            submitText.textContent = 'Sending\u2026';
            setTimeout(function () {
                spinner.classList.add('d-none');
                submitText.textContent = 'Send reset link';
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