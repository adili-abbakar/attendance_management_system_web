/* UniAttend - self-contained Canvas charts (Vanilla JS, no external chart lib, no Alpine).
 * Exposes window.UniAttend.chart with line(), bar(), doughnut().
 * Charts are responsive and re-draw on resize.
 */
(function () {
    'use strict';

    window.UniAttend = window.UniAttend || {};

    var PALETTE = ['#2563eb', '#16a34a', '#f59e0b', '#0ea5e9', '#dc2626', '#7c3aed', '#0d9488'];
    var registry = [];

    function cssVar(name) {
        var v = getComputedStyle(document.documentElement).getPropertyValue(name);
        return v ? v.trim() : name;
    }

    function textColor() { return cssVar('--bs-body-color') || '#212529'; }
    function mutedColor() { return cssVar('--bs-secondary-color') || '#6c757d'; }
    function gridColor() { return 'rgba(0,0,0,0.08)'; }

    function setupCanvas(canvas, height) {
        var dpr = window.devicePixelRatio || 1;
        var parent = canvas.parentElement;
        var width = (parent && parent.clientWidth) ? parent.clientWidth : (canvas.clientWidth || 600);
        if (!width || width < 40) width = 600;
        canvas.style.width = '100%';
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        canvas.style.height = height + 'px';
        var ctx = canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        return { ctx: ctx, width: width, height: height };
    }

    var resizeObserver = null;
    function observe(canvas, render) {
        if (!resizeObserver && typeof ResizeObserver !== 'undefined') {
            resizeObserver = new ResizeObserver(function (entries) {
                entries.forEach(function (entry) {
                    var item = registryMap.get(entry.target);
                    if (item) item();
                });
            });
        }
        if (resizeObserver) {
            registryMap.set(canvas, render);
            resizeObserver.observe(canvas.parentElement || canvas);
        }
    }
    var registryMap = new WeakMap();

    function niceMax(v) {
        if (v <= 0) return 10;
        var pow = Math.pow(10, Math.floor(Math.log(v) / Math.LN10));
        return Math.ceil(v / pow) * pow;
    }

    function drawAxes(ctx, w, h, max, labels) {
        var padL = 40, padR = 12, padT = 12, padB = 28;
        var chartW = w - padL - padR, chartH = h - padT - padB;
        ctx.strokeStyle = gridColor();
        ctx.fillStyle = mutedColor();
        ctx.font = '11px sans-serif';
        ctx.textAlign = 'right';
        ctx.textBaseline = 'middle';
        var steps = 4;
        for (var i = 0; i <= steps; i++) {
            var val = (max / steps) * i;
            var y = padT + chartH - (chartH * (i / steps));
            ctx.beginPath();
            ctx.moveTo(padL, y);
            ctx.lineTo(w - padR, y);
            ctx.stroke();
            ctx.fillText(Math.round(val), padL - 6, y);
        }
        ctx.textAlign = 'center';
        ctx.textBaseline = 'top';
        var step = chartW / labels.length;
        labels.forEach(function (label, idx) {
            ctx.fillText(label, padL + step * idx + step / 2, h - padB + 8);
        });
        return { padL: padL, padR: padR, padT: padT, padB: padB, chartW: chartW, chartH: chartH };
    }

    function line(canvasId, labels, datasets, options) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        var height = (options && options.height) || 300;

        function render() {
            var s = setupCanvas(canvas, height);
            var ctx = s.ctx, w = s.width, h = s.height;
            ctx.clearRect(0, 0, w, h);
            var max = 0;
            datasets.forEach(function (d) { d.data.forEach(function (v) { if (v > max) max = v; }); });
            max = niceMax(max);
            var a = drawAxes(ctx, w, h, max, labels);

            datasets.forEach(function (d) {
                var step = a.chartW / (d.data.length > 1 ? d.data.length - 1 : 1);
                ctx.beginPath();
                d.data.forEach(function (v, i) {
                    var x = a.padL + step * i;
                    var y = a.padT + a.chartH - (a.chartH * (v / max));
                    if (i === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
                });
                ctx.strokeStyle = d.borderColor || PALETTE[0];
                ctx.lineWidth = 2;
                ctx.stroke();

                if (d.fill) {
                    var lastX = a.padL + step * (d.data.length - 1);
                    ctx.lineTo(lastX, a.padT + a.chartH);
                    ctx.lineTo(a.padL, a.padT + a.chartH);
                    ctx.closePath();
                    ctx.fillStyle = d.backgroundColor || 'rgba(37,99,235,.1)';
                    ctx.fill();
                }

                ctx.fillStyle = d.borderColor || PALETTE[0];
                d.data.forEach(function (v, i) {
                    var x = a.padL + step * i;
                    var y = a.padT + a.chartH - (a.chartH * (v / max));
                    ctx.beginPath();
                    ctx.arc(x, y, 3, 0, Math.PI * 2);
                    ctx.fill();
                });
            });
            drawLegend(ctx, w, datasets);
        }

        render();
        registry.push({ canvas: canvas, render: render });
        observe(canvas, render);
        return { render: render };
    }

    function bar(canvasId, labels, datasets, options) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        var height = (options && options.height) || 300;

        function render() {
            var s = setupCanvas(canvas, height);
            var ctx = s.ctx, w = s.width, h = s.height;
            ctx.clearRect(0, 0, w, h);
            var max = 0;
            datasets.forEach(function (d) { d.data.forEach(function (v) { if (v > max) max = v; }); });
            max = niceMax(max);
            var a = drawAxes(ctx, w, h, max, labels);
            var groups = labels.length;
            var groupW = a.chartW / groups;
            var barW = Math.min(28, (groupW * 0.7) / datasets.length);

            datasets.forEach(function (d, di) {
                ctx.fillStyle = (d.backgroundColor && d.backgroundColor.length === undefined) ? d.backgroundColor : (Array.isArray(d.backgroundColor) ? d.backgroundColor[0] : PALETTE[di % PALETTE.length]);
                d.data.forEach(function (v, i) {
                    var cx = a.padL + groupW * i + groupW / 2;
                    var x = cx - (barW * datasets.length) / 2 + barW * di;
                    var barH = a.chartH * (v / max);
                    var y = a.padT + a.chartH - barH;
                    ctx.fillStyle = Array.isArray(d.backgroundColor) ? d.backgroundColor[i % d.backgroundColor.length] : (d.backgroundColor || PALETTE[di % PALETTE.length]);
                    ctx.fillRect(x, y, barW - 2, barH);
                });
            });
            drawLegend(ctx, w, datasets);
        }

        render();
        registry.push({ canvas: canvas, render: render });
        observe(canvas, render);
        return { render: render };
    }

    function doughnut(canvasId, labels, data, options) {
        var canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        var height = (options && options.height) || 300;

        function render() {
            var s = setupCanvas(canvas, height);
            var ctx = s.ctx, w = s.width, h = s.height;
            ctx.clearRect(0, 0, w, h);
            var total = data.reduce(function (a, b) { return a + b; }, 0) || 1;
            var cx = w / 2, cy = h / 2, r = Math.min(w, h) / 2 - 24;
            var start = -Math.PI / 2;
            data.forEach(function (v, i) {
                var angle = (v / total) * Math.PI * 2;
                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.arc(cx, cy, r, start, start + angle);
                ctx.closePath();
                ctx.fillStyle = PALETTE[i % PALETTE.length];
                ctx.fill();
                start += angle;
            });
            ctx.beginPath();
            ctx.arc(cx, cy, r * 0.55, 0, Math.PI * 2);
            ctx.fillStyle = cssVar('--bs-body-bg') || '#fff';
            ctx.fill();
            drawLegend(ctx, w, datasetsFromLabels(labels, data));
        }

        render();
        registry.push({ canvas: canvas, render: render });
        observe(canvas, render);
        return { render: render };
    }

    function datasetsFromLabels(labels, data) {
        return labels.map(function (l, i) { return { label: l, data: [data[i]], borderColor: PALETTE[i % PALETTE.length] }; });
    }

    function drawLegend(ctx, w, datasets) {
        var x = 12, y = 4;
        ctx.font = '11px sans-serif';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'left';
        datasets.forEach(function (d, i) {
            ctx.fillStyle = d.borderColor || PALETTE[i % PALETTE.length];
            ctx.fillRect(x, y, 10, 10);
            ctx.fillStyle = mutedColor();
            ctx.fillText(d.label || '', x + 14, y + 5);
            x += 14 + ctx.measureText(d.label || '').width + 18;
            if (x > w - 80) { x = 12; y += 14; }
        });
    }

    var resizeTimer = null;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            registry.forEach(function (r) { if (document.body.contains(r.canvas)) r.render(); });
        }, 150);
    });

    window.UniAttend.chart = { line: line, bar: bar, doughnut: doughnut, palette: function () { return PALETTE.slice(); } };
})();