/* UniAttend - reusable UI helpers: toast notifications + confirmation dialog.
 * Pure DOM, no dependency on Bootstrap's JS global. Exposed on window.UniAttend.
 */
(function () {
    'use strict';

    window.UniAttend = window.UniAttend || {};

    function ensureToastContainer() {
        var container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            var wrap = document.createElement('div');
            wrap.className = 'position-fixed top-0 end-0 p-3';
            wrap.style.zIndex = '11';
            wrap.appendChild(container);
            document.body.appendChild(wrap);
        }
        return container;
    }

    function toast(message, type) {
        var container = ensureToastContainer();
        var el = document.createElement('div');
        el.className = 'toast show align-items-center text-bg-' + (type || 'primary') + ' border-0';
        el.setAttribute('role', 'alert');
        el.setAttribute('aria-live', 'assertive');
        el.setAttribute('aria-atomic', 'true');
        el.innerHTML = '<div class="d-flex"><div class="toast-body">' + message +
            '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Close"></button></div>';
        container.appendChild(el);
        var timer = setTimeout(function () { remove(); }, 3500);
        el.querySelector('.btn-close').addEventListener('click', function () { clearTimeout(timer); remove(); });
        function remove() { if (el.parentNode) el.parentNode.removeChild(el); }
    }

    // Promise-based confirmation dialog. Resolves true on confirm, false on cancel.
    function confirmDialog(options) {
        options = options || {};
        return new Promise(function (resolve) {
            var title = options.title || 'Are you sure?';
            var body = options.body || 'This action cannot be undone.';
            var confirmLabel = options.confirmLabel || 'Confirm';
            var cancelLabel = options.cancelLabel || 'Cancel';
            var danger = options.danger !== false;

            var overlay = document.createElement('div');
            overlay.className = 'modal fade show';
            overlay.style.cssText = 'display:block; z-index:1050;';
            overlay.setAttribute('tabindex', '-1');
            overlay.innerHTML =
                '<div class="modal-dialog modal-dialog-centered">' +
                    '<div class="modal-content">' +
                        '<div class="modal-header border-0 pb-0">' +
                            '<h5 class="modal-title">' + title + '</h5>' +
                            '<button type="button" class="btn-close" data-cancel aria-label="Close"></button>' +
                        '</div>' +
                        '<div class="modal-body">' + body + '</div>' +
                        '<div class="modal-footer border-0 pt-0">' +
                            '<button type="button" class="btn btn-outline-secondary" data-cancel>' + cancelLabel + '</button>' +
                            '<button type="button" class="btn btn-' + (danger ? 'danger' : 'primary') + '" data-confirm>' + confirmLabel + '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>';
            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';

            function close(result) {
                document.body.style.overflow = '';
                if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
                resolve(result);
            }

            overlay.querySelector('[data-confirm]').addEventListener('click', function () { close(true); });
            overlay.querySelectorAll('[data-cancel]').forEach(function (b) { b.addEventListener('click', function () { close(false); }); });
            overlay.addEventListener('click', function (e) { if (e.target === overlay) close(false); });
            document.addEventListener('keydown', function onKey(e) {
                if (e.key === 'Escape') { document.removeEventListener('keydown', onKey); close(false); }
            });
        });
    }

    window.UniAttend.toast = toast;
    window.UniAttend.confirmDialog = confirmDialog;
})();