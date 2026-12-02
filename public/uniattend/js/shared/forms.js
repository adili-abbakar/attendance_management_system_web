/* UniAttend - form helpers: password visibility toggle + generic validation.
 * Works with plain forms. No Alpine.
 */
(function () {
    'use strict';

    window.UniAttend = window.UniAttend || {};

    // Toggle password visibility for a given input + button + icon.
    function togglePassword(input, button, icon) {
        if (!input) return;
        var showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        if (button) button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        if (icon) icon.className = showing ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    // Wire every [data-toggle-password] button to the input named in data-target.
    function initPasswordToggles() {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            if (btn._uaBound) return;
            btn._uaBound = true;
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var selector = btn.getAttribute('data-target');
                var input = selector ? document.querySelector(selector) : btn.parentElement.querySelector('input');
                var icon = btn.querySelector('i');
                togglePassword(input, btn, icon);
            });
        });
    }

    // Set or clear a Bootstrap validation error on a field.
    function setFieldError(input, message) {
        if (!input) return;
        var feedback = input.parentElement.querySelector('.invalid-feedback');
        if (message) {
            input.classList.add('is-invalid');
            if (feedback) feedback.textContent = message;
        } else {
            input.classList.remove('is-invalid');
            if (feedback) feedback.textContent = '';
        }
    }

    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Validate a single field by name. Returns error message or ''.
    function validateField(name, value) {
        value = (value || '').trim();
        switch (name) {
            case 'email':
                if (!value) return 'Enter your email address.';
                if (!EMAIL_RE.test(value)) return 'That does not look like an email address.';
                return '';
            case 'password':
                if (!value) return 'Enter your password.';
                return '';
            case 'newPassword':
                if (!value) return 'Choose a password.';
                if (value.length < 8) return 'Use at least 8 characters.';
                return '';
            case 'name':
                if (!value) return 'Enter your full name.';
                return '';
            default:
                return '';
        }
    }

    function init() {
        initPasswordToggles();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.UniAttend.togglePassword = togglePassword;
    window.UniAttend.setFieldError = setFieldError;
    window.UniAttend.validateField = validateField;
})();