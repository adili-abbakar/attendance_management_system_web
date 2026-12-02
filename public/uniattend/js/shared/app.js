/* UniAttend - core UI bootstrap (Vanilla JS, no Alpine).
 * Handles theme, sidebar, fullscreen, tooltips, loading screen and search shortcut.
 */
(function () {
    'use strict';

    var STORAGE_THEME = 'uniattend-theme';

    function preferredTheme() {
        try {
            var saved = localStorage.getItem(STORAGE_THEME);
            if (saved === 'light' || saved === 'dark') return saved;
        } catch (e) {}
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-bs-theme', theme);
        try { localStorage.setItem(STORAGE_THEME, theme); } catch (e) {}
        document.querySelectorAll('.theme-icon-light').forEach(function (el) {
            el.classList.toggle('d-none', theme === 'dark');
        });
        document.querySelectorAll('.theme-icon-dark').forEach(function (el) {
            el.classList.toggle('d-none', theme === 'light');
        });
    }

    function toggleTheme() {
        var current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }

    function initSidebar() {
        var toggle = document.querySelector('[data-sidebar-toggle]');
        var sidebar = document.getElementById('admin-sidebar');
        var wrapper = document.getElementById('admin-wrapper') || document.body;
        var backdrop = document.querySelector('.sidebar-backdrop');
        if (!toggle || !sidebar) return;

        var mobileQuery = window.matchMedia('(max-width: 991.98px)');

        function isMobile() { return mobileQuery.matches; }

        function openMobile() {
            sidebar.classList.add('show');
            if (backdrop) backdrop.classList.add('show');
            toggle.classList.add('is-active');
        }
        function closeMobile() {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
            toggle.classList.remove('is-active');
        }
        function toggleDesktop() {
            wrapper.classList.toggle('sidebar-collapsed');
            toggle.classList.toggle('is-active');
        }
        function toggleNav() {
            if (isMobile()) {
                if (sidebar.classList.contains('show')) closeMobile(); else openMobile();
            } else {
                toggleDesktop();
            }
        }

        toggle.addEventListener('click', toggleNav);
        if (backdrop) backdrop.addEventListener('click', closeMobile);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMobile();
        });
        // Reset mobile state when switching to desktop.
        if (mobileQuery.addEventListener) {
            mobileQuery.addEventListener('change', function (e) { if (!e.matches) closeMobile(); });
        }

        window.UniAttend = window.UniAttend || {};
        window.UniAttend.toggleSidebar = toggleNav;
        window.UniAttend.openSidebar = openMobile;
        window.UniAttend.closeSidebar = closeMobile;
    }

    function initFullscreen() {
        document.querySelectorAll('[data-fullscreen-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    (document.documentElement.requestFullscreen || function () {}).call(document.documentElement);
                } else if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            });
        });
    }

    function initTooltips() {
        if (!window.bootstrap) return;
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    }

    function initSearchShortcut() {
        var input = document.querySelector('[data-search-input]');
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k' && input) {
                e.preventDefault();
                input.focus();
            }
        });
    }

    function hideLoading() {
        var loader = document.getElementById('loading-screen');
        if (loader) {
            loader.classList.add('hide');
            setTimeout(function () { if (loader.parentNode) loader.parentNode.removeChild(loader); }, 300);
        }
    }

    function boot() {
        applyTheme(preferredTheme());
        initSidebar();
        initFullscreen();
        initTooltips();
        initSearchShortcut();
        hideLoading();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    // Expose theme toggle for inline onclick usage.
    window.UniAttend = window.UniAttend || {};
    window.UniAttend.toggleTheme = toggleTheme;
})();