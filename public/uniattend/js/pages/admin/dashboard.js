/* UniAttend - admin dashboard charts. Requires shared/charts.js (Chart.js). */
(function () {
    'use strict';

    function init() {
        if (!window.UniAttend || !UniAttend.chart) return;
        var c = UniAttend.chart;

        c.line('attendanceTrendChart',
            ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            [{ label: 'Present', data: [820, 910, 875, 940, 905], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .35, fill: true },
             { label: 'Absent', data: [120, 90, 110, 70, 95], borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,.08)', tension: .35, fill: true }]
        );

        c.bar('departmentChart',
            ['Engineering', 'Science', 'Arts', 'Medicine', 'Law'],
            [{ label: 'Attendance %', data: [88, 76, 92, 81, 69], backgroundColor: c.palette() }]
        );

        c.doughnut('levelChart', ['100L', '200L', '300L', '400L'], [1240, 1180, 1320, 1072]);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();