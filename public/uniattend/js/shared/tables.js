/* UniAttend - data table helper: client-side search, filter, sort and pagination.
 * Attach to a table via data-attributes:
 *   <div data-table data-search="#searchInput" data-page-size="10">
 *     <table> ... <tbody> rows ... </tbody></table>
 *     <ul data-table-pagination></ul>
 *   </div>
 * Rows with class .d-none are ignored by search. No Alpine.
 */
(function () {
    'use strict';

    window.UniAttend = window.UniAttend || {};

    function initTable(root) {
        if (root._uaTable) return;
        root._uaTable = true;

        var table = root.querySelector('table');
        if (!table) return;
        var tbody = table.querySelector('tbody');
        if (!tbody) return;
        var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
        var searchEl = root.getAttribute('data-search') ? document.querySelector(root.getAttribute('data-search')) : null;
        var pageSize = parseInt(root.getAttribute('data-page-size') || '10', 10);
        var pager = root.querySelector('[data-table-pagination]');
        var state = { page: 1, query: '' };

        function filteredRows() {
            var q = state.query.toLowerCase();
            return allRows.filter(function (row) {
                if (!q) return true;
                return row.textContent.toLowerCase().indexOf(q) !== -1;
            });
        }

        function render() {
            var rows = filteredRows();
            var pages = Math.max(1, Math.ceil(rows.length / pageSize));
            if (state.page > pages) state.page = pages;
            var start = (state.page - 1) * pageSize;
            var end = start + pageSize;

            allRows.forEach(function (r) { r.classList.add('d-none'); });
            rows.slice(start, end).forEach(function (r) { r.classList.remove('d-none'); });

            if (pager) {
                pager.innerHTML = '';
                for (var p = 1; p <= pages; p++) {
                    (function (n) {
                        var li = document.createElement('li');
                        li.className = 'page-item' + (n === state.page ? ' active' : '');
                        var a = document.createElement('button');
                        a.type = 'button';
                        a.className = 'page-link';
                        a.textContent = n;
                        a.addEventListener('click', function () { state.page = n; render(); });
                        li.appendChild(a);
                        pager.appendChild(li);
                    })(p);
                }
            }
        }

        if (searchEl) {
            searchEl.addEventListener('input', function () {
                state.query = searchEl.value || '';
                state.page = 1;
                render();
            });
        }

        render();
    }

    function initAll() {
        document.querySelectorAll('[data-table]').forEach(initTable);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    window.UniAttend.initTable = initTable;
})();