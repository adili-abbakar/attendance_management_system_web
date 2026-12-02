/* UniAttend - super admin dashboard charts. */
(function () {
    'use strict';
    function init() {
        if (!window.UniAttend || !UniAttend.chart) return;
        var c = UniAttend.chart;
        c.line('saGrowthChart', ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            [{ label: 'Institutions', data: [30, 33, 36, 39, 44, 48], borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.1)', tension: .35, fill: true }]);
        c.doughnut('saStatusChart', ['Active', 'Pending', 'Suspended'], [42, 2, 4]);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();