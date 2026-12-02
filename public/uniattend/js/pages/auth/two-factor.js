/* UniAttend - two-factor pages (setup + challenge). Plain JS. No backend.
 * Handles a 6-digit code input, verify buttons and recovery-code reveal.
 */
(function () {
    'use strict';

    function initCodeInputs() {
        var boxes = Array.prototype.slice.call(document.querySelectorAll('[data-2fa-digit]'));
        if (!boxes.length) return;

        boxes.forEach(function (box, index) {
            box.addEventListener('input', function () {
                box.value = box.value.replace(/\D/g, '').slice(-1);
                if (box.value && index < boxes.length - 1) boxes[index + 1].focus();
            });
            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !box.value && index > 0) {
                    boxes[index - 1].value = '';
                    boxes[index - 1].focus();
                }
            });
            box.addEventListener('paste', function (e) {
                e.preventDefault();
                var text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                boxes.forEach(function (b, i) { b.value = text[i] || ''; });
                boxes[Math.min(text.length, boxes.length - 1)].focus();
            });
        });
    }

    function initVerifyForms() {
        document.querySelectorAll('[data-2fa-form]').forEach(function (form) {
            if (form._uaBound) return;
            form._uaBound = true;
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var code = Array.prototype.slice.call(form.querySelectorAll('[data-2fa-digit]'))
                    .map(function (b) { return b.value; }).join('');
                var error = form.querySelector('[data-2fa-error]');
                if (code.length !== 6) {
                    if (error) { error.textContent = 'Enter all six digits.'; error.classList.remove('d-none'); }
                    return;
                }
                if (error) error.classList.add('d-none');
                // TODO: connect backend (POST verification code). Demo: continue.
                var btnText = form.querySelector('[data-2fa-submit-text]');
                if (btnText) btnText.textContent = 'Verifying\u2026';
                setTimeout(function () { window.location.href = '/admin/dashboard'; }, 700);
            });
        });
    }

    function initCopyCodes() {
        document.querySelectorAll('[data-copy-codes]').forEach(function (btn) {
            if (btn._uaBound) return;
            btn._uaBound = true;
            btn.addEventListener('click', function () {
                var list = document.querySelector('[data-recovery-codes]');
                if (!list) return;
                var text = list.innerText;
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text).then(function () {
                        if (window.UniAttend) window.UniAttend.toast('Recovery codes copied', 'success');
                    });
                }
            });
        });
    }

    function init() {
        initCodeInputs();
        initVerifyForms();
        initCopyCodes();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();