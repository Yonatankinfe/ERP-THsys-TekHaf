(function () {
    'use strict';

    var root = document.querySelector('[data-tire-dashboard]');
    var payload = document.getElementById('tire-dashboard-data');
    if (!root || !payload) return;

    var data;
    try { data = JSON.parse(payload.textContent || '{}'); } catch (error) { data = {}; }

    var colors = ['#2472b8', '#25a477', '#eea43b', '#8162bd', '#5f7286', '#e36e62', '#44a6b0', '#c35b93'];
    var number = new Intl.NumberFormat();
    var svgNS = 'http://www.w3.org/2000/svg';
    var chartDataOverrides = Object.create(null);
    var chartRequests = Object.create(null);

    function chartRows(chart, key) {
        var override = chartDataOverrides[chart];
        var rows = override && Array.isArray(override[key]) ? override[key] : data[key];
        return Array.isArray(rows) ? rows : [];
    }

    function node(name, attrs) {
        var element = document.createElementNS(svgNS, name);
        Object.keys(attrs || {}).forEach(function (key) { element.setAttribute(key, String(attrs[key])); });
        return element;
    }

    function showTooltip(event, text) {
        var tip = document.querySelector('[data-td-tooltip]');
        if (!tip) return;
        tip.textContent = text;
        tip.style.left = Math.min(event.clientX + 12, window.innerWidth - 240) + 'px';
        tip.style.top = Math.max(8, event.clientY - 34) + 'px';
        tip.style.display = 'block';
    }

    function hideTooltip() {
        var tip = document.querySelector('[data-td-tooltip]');
        if (tip) tip.style.display = 'none';
    }

    function renderTrend() {
        var host = document.querySelector('[data-td-trend]');
        var rows = chartRows('service', 'trend');
        if (!host) return;
        var width = Math.max(240, host.clientWidth || 760), height = 260, left = 42, right = 12, top = 16, bottom = 34;
        var chartWidth = width - left - right, chartHeight = height - top - bottom;
        var step = Math.max(1, Math.ceil(rows.length / 42));
        var samples = rows.filter(function (row, index) {
            return index % step === 0 || Number(row.checks || 0) > 0 || Number(row.requests || 0) > 0 || Number(row.inspections || 0) > 0;
        });
        if (rows.length && samples[samples.length - 1] !== rows[rows.length - 1]) samples.push(rows[rows.length - 1]);
        var maximum = Math.max(4, ...rows.map(function (row) { return Math.max(Number(row.checks || 0), Number(row.requests || 0), Number(row.inspections || 0)); }));
        var svg = node('svg', { viewBox: '0 0 ' + width + ' ' + height, preserveAspectRatio: 'xMinYMin meet', role: 'img', 'aria-label': 'Daily tire checks and tire requests over the selected date range' });
        [0, .25, .5, .75, 1].forEach(function (fraction) {
            var y = top + chartHeight * fraction;
            svg.appendChild(node('line', { x1: left, x2: width - right, y1: y, y2: y, stroke: '#edf0f3', 'stroke-width': 1 }));
            var label = node('text', { x: left - 8, y: y + 3, fill: '#8a96a3', 'font-size': 11, 'text-anchor': 'end' });
            label.textContent = String(Math.round(maximum * (1 - fraction)));
            svg.appendChild(label);
        });

        var series = [
            { key: 'checks', color: colors[0], label: 'Daily checks' },
            { key: 'requests', color: colors[2], label: 'Tire requests' },
            { key: 'inspections', color: '#25a477', label: 'Inspections' }
        ];
        series.forEach(function (line) {
            var points = samples.map(function (row) {
                var originalIndex = rows.indexOf(row);
                var x = left + (rows.length <= 1 ? chartWidth / 2 : originalIndex / (rows.length - 1) * chartWidth);
                var y = top + (1 - Number(row[line.key] || 0) / maximum) * chartHeight;
                return { x: x, y: y, row: row };
            });
            if (!points.length) return;
            var path = points.map(function (point, index) { return (index ? 'L' : 'M') + point.x.toFixed(2) + ' ' + point.y.toFixed(2); }).join(' ');
            svg.appendChild(node('path', { d: path, fill: 'none', stroke: line.color, 'stroke-width': 2.5, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }));
            points.forEach(function (point) {
                var circle = node('circle', { cx: point.x, cy: point.y, r: 3, fill: line.color, stroke: '#fff', 'stroke-width': 1.5, tabindex: 0 });
                var text = new Date(point.row.date + 'T12:00:00').toLocaleDateString(undefined, { month: 'short', day: 'numeric' }) + ' · ' + line.label + ': ' + number.format(Number(point.row[line.key] || 0));
                circle.addEventListener('pointermove', function (event) { showTooltip(event, text); });
                circle.addEventListener('pointerleave', hideTooltip);
                circle.addEventListener('focus', function (event) { var rect = event.target.getBoundingClientRect(); showTooltip({ clientX: rect.left, clientY: rect.top }, text); });
                circle.addEventListener('blur', hideTooltip);
                svg.appendChild(circle);
            });
        });

        if (rows.length) {
            var labels = [0, Math.floor((rows.length - 1) / 2), rows.length - 1];
            labels.forEach(function (index) {
                var x = left + (rows.length <= 1 ? chartWidth / 2 : index / (rows.length - 1) * chartWidth);
                var text = node('text', { x: x, y: height - 9, fill: '#8793a0', 'font-size': 11, 'text-anchor': index === 0 ? 'start' : (index === rows.length - 1 ? 'end' : 'middle') });
                text.textContent = new Date(rows[index].date + 'T12:00:00').toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
                svg.appendChild(text);
            });
        } else {
            var empty = node('text', { x: width / 2, y: height / 2, fill: '#8793a0', 'font-size': 13, 'text-anchor': 'middle' });
            empty.textContent = 'No activity in this date range';
            svg.appendChild(empty);
        }
        host.replaceChildren(svg);
    }

    var selectedLifecycleStatus = '';

    function renderDonut() {
        var host = document.querySelector('[data-td-donut]');
        var legend = document.querySelector('[data-td-legend]');
        var detail = document.querySelector('[data-td-lifecycle-detail]');
        var rows = chartRows('lifecycle', 'statusBreakdown');
        if (!host || !legend) return;
        rows = rows.filter(function (row) { return Number(row.value) > 0; });
        var total = rows.reduce(function (sum, row) { return sum + Number(row.value); }, 0);
        if (selectedLifecycleStatus && !rows.some(function (row) { return String(row.label || '') === selectedLifecycleStatus; })) selectedLifecycleStatus = '';
        var selected = rows.find(function (row) { return String(row.label || '') === selectedLifecycleStatus; });
        var size = 210, center = size / 2, radius = 70, circumference = 2 * Math.PI * radius;
        var svg = node('svg', { viewBox: '0 0 ' + size + ' ' + size, role: 'img', 'aria-label': 'Tire lifecycle status distribution' });
        svg.appendChild(node('circle', { cx: center, cy: center, r: radius, fill: 'none', stroke: '#edf1f4', 'stroke-width': 24 }));
        var offset = 0;
        rows.forEach(function (row, index) {
            var fraction = total ? Number(row.value) / total : 0;
            var length = fraction * circumference;
            var isSelected = selectedLifecycleStatus === String(row.label || '');
            var segment = node('circle', { cx: center, cy: center, r: radius, fill: 'none', stroke: colors[index % colors.length], 'stroke-width': isSelected ? 30 : 24, opacity: selectedLifecycleStatus && !isSelected ? .35 : 1, 'stroke-dasharray': length + ' ' + (circumference - length), 'stroke-dashoffset': -offset, transform: 'rotate(-90 ' + center + ' ' + center + ')', tabindex: 0, role: 'button', 'aria-label': statusLabel(row.label) + ': ' + number.format(Number(row.value)) });
            segment.addEventListener('click', function () {
                selectedLifecycleStatus = isSelected ? '' : String(row.label || '');
                renderDonut();
            });
            segment.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectedLifecycleStatus = isSelected ? '' : String(row.label || ''); renderDonut(); }
            });
            svg.appendChild(segment);
            offset += length;
        });
        var count = node('text', { x: center, y: center - 2, fill: '#253444', 'font-size': 27, 'font-weight': 650, 'text-anchor': 'middle' });
        count.textContent = number.format(selected ? Number(selected.value || 0) : total);
        svg.appendChild(count);
        var caption = node('text', { x: center, y: center + 18, fill: '#84909d', 'font-size': 11, 'text-anchor': 'middle' });
        caption.textContent = selected ? statusLabel(selected.label) : 'registered tires';
        svg.appendChild(caption);
        host.replaceChildren(svg);
        var lifecycleRows = selected ? [selected] : rows;
        reportTableMarkup('lifecycle', ['Lifecycle status', 'Tires', 'Fleet share'], lifecycleRows.map(function (row) {
            return [
                statusLabel(row.label),
                number.format(Number(row.value || 0)),
                total ? (Number(row.value || 0) / total * 100).toFixed(1) + '%' : '0%'
            ];
        }));
        if (detail) {
            detail.textContent = selected
                ? statusLabel(selected.label) + ': ' + number.format(Number(selected.value || 0)) + ' tires · ' + (total ? (Number(selected.value || 0) / total * 100).toFixed(1) : '0') + '% of the filtered fleet. Click again to clear.'
                : 'Select a lifecycle segment to see its fleet share.';
        }

        if (!rows.length) {
            legend.innerHTML = '<div class="td-empty">No tire records match these filters.</div>';
            if (detail) detail.textContent = 'Select a lifecycle segment to see its fleet share.';
            return;
        }
        legend.replaceChildren.apply(legend, rows.map(function (row, index) {
            var item = document.createElement('div');
            item.className = 'td-legend-row is-clickable';
            item.tabIndex = 0;
            item.setAttribute('role', 'button');
            item.setAttribute('aria-label', 'Filter by ' + statusLabel(row.label));
            item.classList.toggle('is-selected', selectedLifecycleStatus === String(row.label || ''));
            item.addEventListener('click', function () {
                selectedLifecycleStatus = selectedLifecycleStatus === String(row.label || '') ? '' : String(row.label || '');
                renderDonut();
            });
            item.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    selectedLifecycleStatus = selectedLifecycleStatus === String(row.label || '') ? '' : String(row.label || '');
                    renderDonut();
                }
            });
            var dot = document.createElement('i'); dot.className = 'td-legend-dot'; dot.style.backgroundColor = colors[index % colors.length];
            var label = document.createElement('span'); label.textContent = String(row.label || 'Unknown').replace(/_/g, ' ');
            var value = document.createElement('strong'); value.textContent = number.format(Number(row.value));
            item.append(dot, label, value);
            return item;
        }));
    }

    var monthlySeriesVisible = { checks: true, requests: true, inspections: true };
    var selectedServiceMonth = '';
    var selectedTireCondition = '';
    var selectedTireBrand = '';
    var selectedPipelineStatus = '';
    var selectedInspectionSeverity = '';

    function setReportView(target, view) {
        var chart = document.querySelector('[data-td-report-chart="' + target + '"]');
        var table = document.querySelector('[data-td-report-table="' + target + '"]');
        var panel = (chart || table) && (chart || table).closest('.td-panel');
        if (panel && view === 'table') {
            if (!panel.classList.contains('is-table-view')) {
                var panelHeight = panel.getBoundingClientRect().height;
                if (panelHeight > 0) panel.style.height = panelHeight + 'px';
                panel.classList.add('is-table-view');
            }
        } else if (panel) {
            panel.classList.remove('is-table-view');
            panel.style.height = '';
        }
        if (chart) chart.hidden = view !== 'chart';
        if (table) table.hidden = view !== 'table';
        document.querySelectorAll('[data-td-view-target="' + target + '"]').forEach(function (button) {
            var selected = button.dataset.tdView === view;
            button.classList.toggle('is-active', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
    }

    function reportTableMarkup(name, headers, rows) {
        var host = document.querySelector('[data-td-report-table="' + name + '"]');
        if (!host) return;
        if (!rows.length) {
            host.innerHTML = '<div class="td-empty">No matching records for this date range.</div>';
            return;
        }
        var html = '<div class="td-table-wrap"><table class="td-table"><thead><tr>'
            + headers.map(function (header) { return '<th>' + escapeHtml(header) + '</th>'; }).join('')
            + '</tr></thead><tbody>';
        rows.forEach(function (row) {
            html += '<tr>' + row.map(function (cell) {
                if (cell && typeof cell === 'object') {
                    return '<td><button type="button" class="td-report-filter-link" data-td-report-filter="' + escapeHtml(cell.filter || '') + '" data-td-report-filter-value="' + escapeHtml(cell.value || '') + '">' + escapeHtml(cell.text || '') + '</button></td>';
                }
                return '<td>' + escapeHtml(cell) + '</td>';
            }).join('') + '</tr>';
        });
        host.innerHTML = html + '</tbody></table></div>';
    }

    function reportChartEmpty(host) {
        if (host) host.innerHTML = '<div class="td-empty">No matching records for this date range.</div>';
    }

    function renderHorizontalReportChart(host, rows, config) {
        if (!host) return;
        if (!rows.length) { reportChartEmpty(host); return; }
        var width = Math.max(340, host.clientWidth || 640);
        var rowHeight = 38, height = Math.max(190, rows.length * rowHeight + 24);
        var left = 138, right = 52, top = 12, max = Math.max(1, ...rows.map(function (row) { return Number(config.value(row) || 0); }));
        var barWidth = Math.max(120, width - left - right);
        var svg = node('svg', { viewBox: '0 0 ' + width + ' ' + height, role: 'img', 'aria-label': config.label });
        rows.forEach(function (row, index) {
            var y = top + index * rowHeight;
            var label = String(config.name(row) || 'Unknown');
            var value = Math.max(0, Number(config.value(row) || 0));
            var isSelected = Boolean(config.isSelected && config.isSelected(row));
            var hasSelection = Boolean(config.hasSelection);
            var group = node('g', { class: (config.onSelect ? 'td-report-bar is-clickable' : 'td-report-bar') + (isSelected ? ' is-selected' : ''), opacity: hasSelection && !isSelected ? .35 : 1 });
            if (config.onSelect) {
                group.setAttribute('tabindex', '0');
                group.setAttribute('role', 'button');
                group.setAttribute('aria-label', label + ': ' + number.format(value));
                group.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                group.addEventListener('click', function () { config.onSelect(row); });
                group.addEventListener('keydown', function (event) {
                    if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); config.onSelect(row); }
                });
            }
            var labelText = node('text', { x: left - 10, y: y + 18, fill: '#536579', 'font-size': 11, 'text-anchor': 'end' });
            labelText.textContent = label.length > 20 ? label.slice(0, 19) + '…' : label;
            var track = node('rect', { x: left, y: y + 5, width: barWidth, height: 16, rx: 8, fill: '#f0f3f6' });
            var bar = node('rect', { x: left, y: y + 5, width: Math.max(value ? 3 : 0, barWidth * value / max), height: 16, rx: 8, fill: config.color ? config.color(row, index) : colors[index % colors.length] });
            if (isSelected) { bar.setAttribute('stroke', '#214c78'); bar.setAttribute('stroke-width', '2'); }
            var countText = node('text', { x: left + barWidth + 9, y: y + 18, fill: '#34475b', 'font-size': 11, 'font-weight': 600 });
            countText.textContent = number.format(value);
            var title = node('title', {});
            title.textContent = label + ': ' + number.format(value);
            group.append(title, track, bar, labelText, countText);
            svg.appendChild(group);
        });
        host.replaceChildren(svg);
    }

    function monthlyServiceRows() {
        var months = {};
        chartRows('monthly', 'trend').forEach(function (row) {
            var key = String(row.date || '').slice(0, 7);
            if (!/^\d{4}-\d{2}$/.test(key)) return;
            if (!months[key]) months[key] = { month: key, checks: 0, requests: 0, inspections: 0 };
            months[key].checks += Number(row.checks || 0);
            months[key].requests += Number(row.requests || 0);
            months[key].inspections += Number(row.inspections || 0);
        });
        return Object.keys(months).sort().map(function (key) {
            var date = new Date(key + '-15T12:00:00');
            months[key].label = date.toLocaleDateString(undefined, { month: 'short', year: 'numeric' });
            return months[key];
        });
    }

    function selectServiceMonth(month) {
        selectedServiceMonth = selectedServiceMonth === month ? '' : month;
        renderMonthlyService();
    }

    function renderMonthlyService() {
        var host = document.querySelector('[data-td-report-chart="monthly"]');
        var detail = document.querySelector('[data-td-month-detail]');
        var rows = monthlyServiceRows();
        var visible = ['checks', 'requests', 'inspections'].filter(function (key) { return monthlySeriesVisible[key]; });
        if (!host) return;
        if (selectedServiceMonth && !rows.some(function (row) { return row.month === selectedServiceMonth; })) selectedServiceMonth = '';
        if (!rows.length) {
            reportChartEmpty(host);
            reportTableMarkup('monthly', ['Month', 'Checks', 'Requests', 'Inspections', 'Total'], []);
            if (detail) detail.textContent = 'Select a month to see its service breakdown.';
            return;
        }
        var selectedRow = rows.find(function (row) { return row.month === selectedServiceMonth; });
        if (detail) {
            detail.textContent = selectedRow
                ? selectedRow.label + ': ' + number.format(selectedRow.checks) + ' checks · ' + number.format(selectedRow.requests) + ' requests · ' + number.format(selectedRow.inspections) + ' inspections. Click the month again to clear.'
                : 'Select a month to see its service breakdown.';
        }
        var colorsBySeries = { checks: '#2472b8', requests: '#eea43b', inspections: '#25a477' };
        var labels = { checks: 'Checks', requests: 'Requests', inspections: 'Inspections' };
        var legend = '<div class="td-report-legend">' + ['checks', 'requests', 'inspections'].map(function (key) {
            return '<button type="button" class="td-report-legend-item' + (monthlySeriesVisible[key] ? ' is-active' : '') + '" aria-pressed="' + (monthlySeriesVisible[key] ? 'true' : 'false') + '" data-td-monthly-series="' + key + '"><i style="background:' + colorsBySeries[key] + '"></i>' + labels[key] + '</button>';
        }).join('') + '<span class="td-report-hint">Select a bar to narrow the date range</span></div>';
        var width = Math.max(340, host.clientWidth || 760), height = 280, left = 42, right = 12, top = 18, bottom = 42;
        var chartWidth = width - left - right, chartHeight = height - top - bottom;
        var max = Math.max(1, ...rows.map(function (row) { return visible.reduce(function (sum, key) { return sum + Number(row[key] || 0); }, 0); }));
        var svg = node('svg', { viewBox: '0 0 ' + width + ' ' + height, role: 'img', 'aria-label': 'Monthly tire checks, requests and inspections' });
        [0, .5, 1].forEach(function (fraction) {
            var y = top + chartHeight * fraction;
            svg.appendChild(node('line', { x1: left, x2: width - right, y1: y, y2: y, stroke: '#edf0f3', 'stroke-width': 1 }));
            var tick = node('text', { x: left - 8, y: y + 3, fill: '#8a96a3', 'font-size': 11, 'text-anchor': 'end' });
            tick.textContent = number.format(Math.round(max * (1 - fraction)));
            svg.appendChild(tick);
        });
        var slot = chartWidth / rows.length, barWidth = Math.max(5, Math.min(34, slot * .56));
        rows.forEach(function (row, index) {
            var x = left + slot * index + (slot - barWidth) / 2;
            var group = node('g', { class: 'td-report-month-bar' + (selectedServiceMonth === row.month ? ' is-selected' : ''), tabindex: 0, role: 'button', 'aria-label': row.label + ': show service details' });
            var currentY = top + chartHeight;
            group.appendChild(node('rect', { x: left + slot * index, y: top, width: slot, height: chartHeight, fill: 'transparent' }));
            visible.forEach(function (key) {
                var value = Number(row[key] || 0);
                if (!value) return;
                var segmentHeight = chartHeight * value / max;
                currentY -= segmentHeight;
                var segment = node('rect', { x: x, y: currentY, width: barWidth, height: segmentHeight, fill: colorsBySeries[key], rx: 2, opacity: selectedServiceMonth && selectedServiceMonth !== row.month ? .35 : 1 });
                if (selectedServiceMonth === row.month) { segment.setAttribute('stroke', '#214c78'); segment.setAttribute('stroke-width', '1.5'); }
                var title = node('title', {});
                title.textContent = row.label + ' · ' + labels[key] + ': ' + number.format(value);
                segment.appendChild(title);
                group.appendChild(segment);
            });
            group.addEventListener('click', function () { selectServiceMonth(row.month); });
            group.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectServiceMonth(row.month); }
            });
            svg.appendChild(group);
            var monthLabel = node('text', { x: x + barWidth / 2, y: height - 10, fill: '#8793a0', 'font-size': 11, 'text-anchor': 'middle' });
            monthLabel.textContent = new Date(row.month + '-15T12:00:00').toLocaleDateString(undefined, { month: 'short' });
            svg.appendChild(monthLabel);
        });
        host.innerHTML = legend;
        host.appendChild(svg);
        host.querySelectorAll('[data-td-monthly-series]').forEach(function (button) {
            button.addEventListener('click', function () {
                var key = button.dataset.tdMonthlySeries;
                monthlySeriesVisible[key] = !monthlySeriesVisible[key];
                renderMonthlyService();
            });
        });
        var tableRows = selectedRow ? [selectedRow] : rows;
        reportTableMarkup('monthly', ['Month', 'Checks', 'Requests', 'Inspections', 'Total'], tableRows.map(function (row) {
            return [
                { text: row.label, filter: 'month-detail', value: row.month },
                number.format(row.checks),
                number.format(row.requests),
                number.format(row.inspections),
                number.format(row.checks + row.requests + row.inspections)
            ];
        }));
    }

    function conditionColor(label) {
        var value = String(label || '').toUpperCase();
        if (/SCRAP|UNSAFE|CRITICAL|SEVERE|HIGH|DAMAGED|FAILED/.test(value)) return '#d9534f';
        if (/WORN|REPAIR|FAIR|WARNING|MEDIUM|MODERATE/.test(value)) return '#eea43b';
        return '#25a477';
    }

    function renderConditionProfile() {
        var host = document.querySelector('[data-td-report-chart="condition"]');
        var detail = document.querySelector('[data-td-condition-detail]');
        var rows = chartRows('condition', 'conditionBreakdown');
        var total = rows.reduce(function (sum, row) { return sum + Number(row.value || 0); }, 0);
        if (selectedTireCondition && !rows.some(function (row) { return String(row.label || '') === selectedTireCondition; })) selectedTireCondition = '';
        var selected = rows.find(function (row) { return String(row.label || '') === selectedTireCondition; });
        renderHorizontalReportChart(host, rows, {
            label: 'Tire counts by condition',
            name: function (row) { return statusLabel(row.label); },
            value: function (row) { return row.value; },
            color: function (row) { return conditionColor(row.label); },
            hasSelection: Boolean(selected),
            isSelected: function (row) { return String(row.label || '') === selectedTireCondition; },
            onSelect: function (row) {
                selectedTireCondition = selectedTireCondition === String(row.label || '') ? '' : String(row.label || '');
                renderConditionProfile();
            }
        });
        var visibleRows = selected ? [selected] : rows;
        reportTableMarkup('condition', ['Condition', 'Tires', 'Fleet share'], visibleRows.map(function (row) {
            return [
                { text: statusLabel(row.label), filter: 'condition-local', value: String(row.label || '') },
                number.format(Number(row.value || 0)),
                total ? (Number(row.value || 0) / total * 100).toFixed(1) + '%' : '0%'
            ];
        }));
        if (detail) {
            detail.textContent = selected
                ? statusLabel(selected.label) + ': ' + number.format(Number(selected.value || 0)) + ' tires · ' + (total ? (Number(selected.value || 0) / total * 100).toFixed(1) : '0') + '% of the filtered fleet. Click again to clear.'
                : 'Select a condition to focus this chart and its table.';
        }
    }

    function renderRequestPipeline() {
        var host = document.querySelector('[data-td-report-chart="pipeline"]');
        var detail = document.querySelector('[data-td-pipeline-detail]');
        var rows = chartRows('pipeline', 'requestPipeline');
        if (selectedPipelineStatus && !rows.some(function (row) { return String(row.label || '') === selectedPipelineStatus; })) selectedPipelineStatus = '';
        var selected = rows.find(function (row) { return String(row.label || '') === selectedPipelineStatus; });
        var visibleRows = selectedPipelineStatus ? rows.filter(function (row) { return String(row.label || '') === selectedPipelineStatus; }) : rows;
        var total = rows.reduce(function (sum, row) { return sum + Number(row.value || 0); }, 0);
        renderHorizontalReportChart(host, rows, {
            label: 'Tire requests by workflow status',
            name: function (row) { return statusLabel(row.label); },
            value: function (row) { return row.value; },
            hasSelection: Boolean(selected),
            isSelected: function (row) { return String(row.label || '') === selectedPipelineStatus; },
            onSelect: function (row) {
                selectedPipelineStatus = selectedPipelineStatus === String(row.label || '') ? '' : String(row.label || '');
                renderRequestPipeline();
            }
        });
        reportTableMarkup('pipeline', ['Request status', 'Requests', 'Share'], visibleRows.map(function (row) {
            return [
                { text: statusLabel(row.label), filter: 'pipeline-local', value: String(row.label || '') },
                number.format(Number(row.value || 0)),
                total ? (Number(row.value || 0) / total * 100).toFixed(1) + '%' : '0%'
            ];
        }));
        if (detail) {
            detail.textContent = selected
                ? statusLabel(selected.label) + ': ' + number.format(Number(selected.value || 0)) + ' requests · ' + (total ? (Number(selected.value || 0) / total * 100).toFixed(1) : '0') + '% of the filtered requests. Click again to clear.'
                : 'Select a request status to focus its chart and table.';
        }
    }

    function renderBrandPerformance() {
        var host = document.querySelector('[data-td-report-chart="brand"]');
        var detail = document.querySelector('[data-td-brand-detail]');
        var rows = chartRows('brand', 'brandInsights');
        if (selectedTireBrand && !rows.some(function (row) { return String(row.brand_id || '') === selectedTireBrand; })) selectedTireBrand = '';
        var selected = rows.find(function (row) { return String(row.brand_id || '') === selectedTireBrand; });
        renderHorizontalReportChart(host, rows, {
            label: 'Tire counts by brand',
            name: function (row) { return row.brand_name || 'Unknown brand'; },
            value: function (row) { return row.tire_count; },
            color: function (_, index) { return colors[index % colors.length]; },
            hasSelection: Boolean(selected),
            isSelected: function (row) { return String(row.brand_id || '') === selectedTireBrand; },
            onSelect: function (row) {
                selectedTireBrand = selectedTireBrand === String(row.brand_id || '') ? '' : String(row.brand_id || '');
                renderBrandPerformance();
            }
        });
        var visibleRows = selected ? [selected] : rows;
        reportTableMarkup('brand', ['Brand', 'Tires', 'Avg. tread', 'Avg. tire life', 'Under repair'], visibleRows.map(function (row) {
            return [
                { text: row.brand_name || 'Unknown brand', filter: 'brand-local', value: String(row.brand_id || 0) },
                number.format(Number(row.tire_count || 0)),
                row.average_tread == null ? '—' : number.format(Number(row.average_tread)) + ' mm',
                number.format(Number(row.average_life_km || 0)) + ' km',
                number.format(Number(row.repair_count || 0))
            ];
        }));
        if (detail) {
            detail.textContent = selected
                ? (selected.brand_name || 'Unknown brand') + ': ' + number.format(Number(selected.tire_count || 0)) + ' tires · average tread ' + (selected.average_tread == null ? '—' : number.format(Number(selected.average_tread)) + ' mm') + ' · average tire life ' + number.format(Number(selected.average_life_km || 0)) + ' km. Click again to clear.'
                : 'Select a brand to focus its chart and performance row.';
        }
    }

    function renderInspectionRisk() {
        var host = document.querySelector('[data-td-report-chart="inspection"]');
        var detail = document.querySelector('[data-td-inspection-detail]');
        var rows = chartRows('inspection', 'inspectionRisk');
        if (selectedInspectionSeverity && !rows.some(function (row) { return String(row.label || '') === selectedInspectionSeverity; })) selectedInspectionSeverity = '';
        var selected = rows.find(function (row) { return String(row.label || '') === selectedInspectionSeverity; });
        var visibleRows = selectedInspectionSeverity ? rows.filter(function (row) { return String(row.label || '') === selectedInspectionSeverity; }) : rows;
        var total = rows.reduce(function (sum, row) { return sum + Number(row.value || 0); }, 0);
        renderHorizontalReportChart(host, rows, {
            label: 'Inspections by severity',
            name: function (row) { return statusLabel(row.label); },
            value: function (row) { return row.value; },
            color: function (row) { return conditionColor(row.label); },
            hasSelection: Boolean(selected),
            isSelected: function (row) { return String(row.label || '') === selectedInspectionSeverity; },
            onSelect: function (row) {
                selectedInspectionSeverity = selectedInspectionSeverity === String(row.label || '') ? '' : String(row.label || '');
                renderInspectionRisk();
            }
        });
        reportTableMarkup('inspection', ['Severity', 'Inspections', 'Safety failures'], visibleRows.map(function (row) {
            return [
                { text: statusLabel(row.label), filter: 'inspection-local', value: String(row.label || '') },
                number.format(Number(row.value || 0)),
                number.format(Number(row.safetyFails || 0))
            ];
        }));
        if (detail) {
            detail.textContent = selected
                ? statusLabel(selected.label) + ': ' + number.format(Number(selected.value || 0)) + ' inspections · ' + number.format(Number(selected.safetyFails || 0)) + ' safety failures. Click again to clear.'
                : 'Select an inspection severity to focus its chart and table.';
        }
    }

    function renderReportCharts() {
        renderMonthlyService();
        renderConditionProfile();
        renderRequestPipeline();
        renderBrandPerformance();
        renderInspectionRisk();
    }

    function localKey(date) {
        return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
    }

    function renderHeatmap() {
        var host = document.querySelector('[data-td-heatmap]');
        if (!host) return;
        var year = Number(data.filters && data.filters.calendar_year) || new Date().getFullYear();
        var counts = data.heatmap || {};
        var cursor = new Date(year, 0, 1);
        var offset = (cursor.getDay() + 6) % 7;
        cursor.setDate(cursor.getDate() - offset);
        var weeks = [];
        while (cursor <= new Date(year, 11, 31)) {
            var week = document.createElement('div'); week.className = 'td-week';
            var month = document.createElement('span'); month.className = 'td-month';
            for (var offset = 0; offset < 7; offset++) {
                var labelDay = new Date(cursor); labelDay.setDate(labelDay.getDate() + offset);
                if (labelDay.getFullYear() === year && labelDay.getDate() === 1) {
                    month.textContent = labelDay.toLocaleDateString(undefined, { month: 'short' });
                    break;
                }
            }
            week.appendChild(month);
            for (var weekday = 0; weekday < 7; weekday++) {
                var day = new Date(cursor);
                if (day.getFullYear() !== year) {
                    week.appendChild(document.createElement('span'));
                } else {
                    var key = localKey(day), info = counts[key] || { checks: 0, flags: 0 };
                    var checks = Number(info.checks || 0), flags = Number(info.flags || 0);
                    var level = checks === 0 ? 0 : (checks === 1 ? 1 : (checks <= 3 ? 2 : (checks <= 6 ? 3 : 4)));
                    var button = document.createElement('button');
                    button.type = 'button'; button.className = 'td-day'; button.dataset.date = key; button.dataset.level = level;
                    if (key === selectedCalendarDay) button.classList.add('is-selected');
                    button.setAttribute('aria-label', key + ': ' + checks + ' tire checks, ' + flags + ' flags');
                    button.title = key + ' · ' + checks + ' checks · ' + flags + ' flagged positions';
                    button.addEventListener('click', function (event) {
                        selectCalendarDay(event.currentTarget.dataset.date);
                    });
                    week.appendChild(button);
                }
                cursor.setDate(cursor.getDate() + 1);
            }
            weeks.push(week);
        }
        var calendar = document.createElement('div'); calendar.className = 'td-heatmap';
        var weekdayLabels = document.createElement('div'); weekdayLabels.className = 'td-weekdays'; weekdayLabels.setAttribute('aria-hidden', 'true');
        ['Mon', '', 'Wed', '', 'Fri', '', ''].forEach(function (label) { var item = document.createElement('span'); item.textContent = label; weekdayLabels.appendChild(item); });
        var weekList = document.createElement('div'); weekList.className = 'td-weeks'; weeks.forEach(function (week) { weekList.appendChild(week); });
        calendar.append(weekdayLabels, weekList); host.replaceChildren(calendar);
    }

    var calendarCursor = null;
    var selectedCalendarDay = null;

    function ensureCalendarCursor() {
        if (calendarCursor) return;
        var year = Number(data.filters && data.filters.calendar_year) || new Date().getFullYear();
        var endDate = String(data.filters && data.filters.date_to || '');
        var endYear = Number(endDate.slice(0, 4));
        var month = endYear === year ? Math.max(0, Number(endDate.slice(5, 7)) - 1) : 0;
        calendarCursor = new Date(year, month, 1);
    }

    function renderCalendar() {
        var host = document.querySelector('[data-td-calendar-grid]');
        var monthLabel = document.querySelector('[data-td-calendar-month]');
        if (!host || !monthLabel) return;
        ensureCalendarCursor();

        var year = calendarCursor.getFullYear();
        var month = calendarCursor.getMonth();
        monthLabel.textContent = calendarCursor.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
        var activity = {};
        (Array.isArray(data.trend) ? data.trend : []).forEach(function (row) {
            activity[row.date] = { checks: Number(row.checks || 0), requests: Number(row.requests || 0), inspections: Number(row.inspections || 0) };
        });

        var first = new Date(year, month, 1);
        var start = new Date(year, month, 1 - ((first.getDay() + 6) % 7));
        var grid = document.createDocumentFragment();
        for (var index = 0; index < 42; index++) {
            var day = new Date(start);
            day.setDate(start.getDate() + index);
            if (day.getMonth() !== month) {
                var blank = document.createElement('span'); blank.className = 'td-calendar-empty'; grid.appendChild(blank); continue;
            }

            var key = localKey(day);
            var count = activity[key] || { checks: 0, requests: 0, inspections: 0 };
            var total = count.checks + count.requests + count.inspections;
            var tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'td-calendar-day' + (key === selectedCalendarDay ? ' is-selected' : '');
            tile.dataset.date = key;
            tile.dataset.level = total === 0 ? '0' : (total <= 2 ? '1' : (total <= 5 ? '2' : '3'));
            tile.setAttribute('aria-label', key + ': ' + count.checks + ' checks, ' + count.requests + ' requests, ' + count.inspections + ' inspections');
            var dayNumber = document.createElement('span'); dayNumber.className = 'td-calendar-day-number'; dayNumber.textContent = String(day.getDate());
            var metrics = document.createElement('span'); metrics.className = 'td-calendar-day-counts';
            if (count.checks) { var checkCount = document.createElement('span'); checkCount.textContent = number.format(count.checks) + ' checks'; metrics.appendChild(checkCount); }
            if (count.requests) { var requestCount = document.createElement('span'); requestCount.textContent = number.format(count.requests) + ' requests'; metrics.appendChild(requestCount); }
            if (count.inspections) { var inspectionCount = document.createElement('span'); inspectionCount.textContent = number.format(count.inspections) + ' inspections'; metrics.appendChild(inspectionCount); }
            if (!total) { var none = document.createElement('span'); none.className = 'td-calendar-no-events'; none.textContent = '—'; metrics.appendChild(none); }
            tile.append(dayNumber, metrics);
            tile.addEventListener('click', function (event) { selectCalendarDay(event.currentTarget.dataset.date); });
            grid.appendChild(tile);
        }
        host.replaceChildren(grid);
    }

    function escapeHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character];
        });
    }

    function statusLabel(value) {
        return String(value || '').toLowerCase().replace(/_/g, ' ').replace(/\b\w/g, function (letter) { return letter.toUpperCase(); }) || '—';
    }

    function dateLabel(value) {
        if (!value) return '—';
        var date = new Date(String(value).slice(0, 10) + 'T12:00:00');
        return Number.isNaN(date.getTime()) ? '—' : date.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function dateTimeMarkup(value) {
        if (!value) return '—';
        var date = new Date(String(value).replace(' ', 'T'));
        if (Number.isNaN(date.getTime())) return '—';
        return escapeHtml(date.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }))
            + '<span class="td-sub">' + escapeHtml(date.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' })) + '</span>';
    }

    function rangeLabel() {
        var filters = data.filters || {};
        return dateLabel(filters.date_from) + ' — ' + dateLabel(filters.date_to);
    }

    function renderStats() {
        var host = document.querySelector('[data-td-stats]');
        if (!host) return;
        var stats = data.stats || {};
        var items = [
            ['Registered tires', stats.tires],
            ['Mounted on vehicles', stats.mounted],
            ['Available in store', stats.available],
            ['Under repair', stats.under_repair]
        ];
        host.replaceChildren.apply(host, items.map(function (item) {
            var card = document.createElement('article'); card.className = 'td-stat';
            var label = document.createElement('div'); label.className = 'td-stat-label'; label.textContent = item[0];
            var value = document.createElement('div'); value.className = 'td-stat-value'; value.textContent = number.format(Number(item[1] || 0));
            card.append(label, value); return card;
        }));
    }

    function tireLink(hash, label) {
        var text = escapeHtml(label || 'Tire');
        if (!data.canViewTires || !hash) return text;
        var href = root.dataset.tdTireShowBase + '/' + encodeURIComponent(String(hash));
        return '<a href="' + escapeHtml(href) + '">' + text + '</a>';
    }

    function leaderActionsMarkup(tire) {
        if (!data.canViewTires || !tire.tire_hash) return '<span class="td-leader-no-action">—</span>';
        var base = root.dataset.tdTireShowBase + '/' + encodeURIComponent(String(tire.tire_hash));
        var showUrl = escapeHtml(base);
        var accessibleLabel = escapeHtml('Actions for ' + String(tire.serial_no || 'tire'));
        return '<div class="dropdown td-leader-action-menu">'
            + '<button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config=\'{"strategy":"fixed"}\' aria-expanded="false" aria-haspopup="true" title="' + accessibleLabel + '" aria-label="' + accessibleLabel + '"></button>'
            + '<ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">'
            + '<li><a class="dropdown-item" href="' + showUrl + '">Show</a></li>'
            + '</ul></div>';
    }

    var leadersState = { page: 0, total: 0, hasMore: true, loaded: 0, loading: false, request: null, observer: null };

    function renderLeaders() {
        loadLeaders(true);
    }

    function leaderRowMarkup(tire, index) {
        var lifecycle = String(tire.lifecycle_status || '');
        var tone = lifecycle === 'IN_USE' ? 'is-green' : (['UNDER_REPAIR', 'SCRAP', 'LOST'].indexOf(lifecycle) >= 0 ? 'is-red' : '');
        var size = [tire.tire_size || '', tire.ply_rating || ''].filter(Boolean).join(' ');
        var tread = tire.latest_tread_depth == null ? '—' : number.format(Number(tire.latest_tread_depth)) + ' mm';
        return '<tr><td><span class="td-primary">' + tireLink(tire.tire_hash, tire.serial_no) + '</span><span class="td-sub">#' + (index + 1) + ' · ' + escapeHtml(statusLabel(tire.condition_status)) + '</span></td>'
            + '<td>' + escapeHtml(tire.brand_name || '—') + '<span class="td-sub">' + escapeHtml(size) + '</span></td>'
            + '<td>' + escapeHtml(tire.plate_number || 'Store') + '</td>'
            + '<td><strong>' + number.format(Number(tire.total_life_km || 0)) + '</strong><span class="td-sub">km</span></td>'
            + '<td>' + escapeHtml(tread) + '</td><td><span class="td-badge ' + tone + '">' + escapeHtml(statusLabel(lifecycle)) + '</span></td>'
            + '<td class="td-leader-actions-cell">' + leaderActionsMarkup(tire) + '</td></tr>';
    }

    function updateLeaderFilterCount() {
        var badge = document.querySelector('[data-td-leader-filter-count]');
        if (!badge) return;
        var count = [
            document.querySelector('[data-td-leader-status]')?.value || '',
            document.querySelector('[data-td-leader-condition]')?.value || '',
            Number(document.querySelector('[data-td-leader-brand]')?.value || 0) > 0,
            Number(document.querySelector('[data-td-leader-vehicle]')?.value || 0) > 0
        ].filter(Boolean).length;
        badge.textContent = String(count);
        badge.hidden = count === 0;
    }

    function watchLeaderSentinel() {
        if (leadersState.observer) leadersState.observer.disconnect();
        var sentinel = document.querySelector('[data-td-leader-sentinel]');
        if (!sentinel || !leadersState.hasMore || !window.IntersectionObserver) return;
        leadersState.observer = new IntersectionObserver(function (entries) {
            if (entries.some(function (entry) { return entry.isIntersecting; })) loadLeaders(false);
        }, { rootMargin: '260px 0px' });
        leadersState.observer.observe(sentinel);
    }

    function showLeaderSentinelButton() {
        var sentinel = document.querySelector('[data-td-leader-sentinel]');
        if (!sentinel) return;
        sentinel.innerHTML = '<button type="button" class="td-ledger-more" data-td-leader-load-more>Load more tires</button>';
        sentinel.querySelector('[data-td-leader-load-more]').addEventListener('click', function () { loadLeaders(false); });
    }

    function loadLeaders(reset) {
        var host = document.querySelector('[data-td-leaders-content]');
        var count = document.querySelector('[data-td-leaders-count]');
        if (!host || !root.dataset.tdLeadersUrl) return;
        if (reset && leadersState.request) {
            leadersState.request.abort();
            leadersState.request = null;
            leadersState.loading = false;
        }
        if (leadersState.loading || (!reset && !leadersState.hasMore)) return;
        if (reset) {
            leadersState.page = 0;
            leadersState.total = 0;
            leadersState.loaded = 0;
            leadersState.hasMore = true;
            if (leadersState.observer) leadersState.observer.disconnect();
            host.innerHTML = '<div class="td-ledger-loading">Loading mileage leaders…</div>';
            if (count) count.textContent = 'Loading…';
        }

        var controller = new AbortController();
        leadersState.request = controller;
        leadersState.loading = true;
        host.setAttribute('aria-busy', 'true');
        var params = currentFilters();
        params.set('leaders_search', document.querySelector('[data-td-leader-search]')?.value || '');
        params.set('leaders_status', document.querySelector('[data-td-leader-status]')?.value || '');
        params.set('leaders_condition', document.querySelector('[data-td-leader-condition]')?.value || '');
        params.set('leaders_brand_id', document.querySelector('[data-td-leader-brand]')?.value || '0');
        params.set('leaders_vehicle_id', document.querySelector('[data-td-leader-vehicle]')?.value || '0');
        params.set('page', String(reset ? 1 : leadersState.page + 1));
        params.set('per_page', '25');
        if (!reset) {
            var loadingSentinel = document.querySelector('[data-td-leader-sentinel]');
            if (loadingSentinel) loadingSentinel.innerHTML = '<span class="td-ledger-loading-more">Loading more tires…</span>';
        }

        fetch(root.dataset.tdLeadersUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok) throw new Error(body.message || 'Mileage leaders could not be loaded.');
                    return body;
                });
            })
            .then(function (result) {
                if (leadersState.request !== controller) return;
                var items = Array.isArray(result.items) ? result.items : [];
                if (reset) {
                    if (!items.length) {
                        host.innerHTML = '<div class="td-empty">No tires match these search and filter settings.</div>';
                    } else {
                        host.innerHTML = '<div class="td-table-wrap"><table class="td-table"><thead><tr><th>Rank / serial</th><th>Brand &amp; size</th><th>Vehicle</th><th>Lifetime km</th><th>Latest tread</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody data-td-leader-rows></tbody></table></div><div class="td-leader-sentinel" data-td-leader-sentinel></div>';
                    }
                }
                var body = host.querySelector('[data-td-leader-rows]');
                if (body && items.length) body.insertAdjacentHTML('beforeend', items.map(function (tire, index) { return leaderRowMarkup(tire, leadersState.loaded + index + 1); }).join(''));
                leadersState.page = Number(result.page || 1);
                leadersState.total = Number(result.total || 0);
                leadersState.loaded += items.length;
                leadersState.hasMore = Boolean(result.hasMore);
                if (count) count.textContent = 'Showing ' + number.format(leadersState.loaded) + ' of ' + number.format(leadersState.total);
                if (leadersState.hasMore) {
                    showLeaderSentinelButton();
                    watchLeaderSentinel();
                } else {
                    var sentinel = document.querySelector('[data-td-leader-sentinel]');
                    if (sentinel) sentinel.remove();
                    if (leadersState.observer) leadersState.observer.disconnect();
                }
            })
            .catch(function (error) {
                if (error.name !== 'AbortError' && leadersState.request === controller) {
                    host.innerHTML = '<div class="td-empty">' + escapeHtml(error.message || 'Mileage leaders could not be loaded.') + '</div>';
                    if (count) count.textContent = 'Could not load tires';
                }
            })
            .finally(function () {
                if (leadersState.request !== controller) return;
                leadersState.loading = false;
                leadersState.request = null;
                host.setAttribute('aria-busy', 'false');
            });
    }

    var ledgerState = { page: 0, total: 0, hasMore: true, loaded: 0, loading: false, request: null, observer: null, lastDay: '', category: 'all', source: 'all' };

    function renderLedger() {
        var host = document.querySelector('[data-td-ledger-content]');
        var count = document.querySelector('[data-td-ledger-count]');
        if (host) host.innerHTML = '<div class="td-ledger-loading">Loading tire activity…</div>';
        if (count) count.textContent = 'Loading…';
    }

    function initLedgerDateRange() {
        var input = document.querySelector('[data-td-ledger-range]');
        var fromInput = document.querySelector('[data-td-ledger-from]');
        var toInput = document.querySelector('[data-td-ledger-to]');
        if (!input || !fromInput || !toInput) return;
        var from = fromInput.value || '';
        var to = toInput.value || '';
        var picker = window.flatpickr;
        if (typeof picker === 'function') {
            var language = (document.documentElement.lang || 'en').split('-')[0].toLowerCase();
            var locale = picker.l10ns && picker.l10ns[language] ? language : 'default';
            picker(input, {
                mode: 'range',
                dateFormat: 'Y-m-d',
                altInput: true,
                altInputClass: 'td-ledger-range',
                altFormat: 'M j, Y',
                maxDate: 'today',
                disableMobile: true,
                allowInput: false,
                conjunction: ' to ',
                locale: locale,
                defaultDate: from && to ? [from, to] : [],
                onClose: function (selectedDates) {
                    if (selectedDates.length !== 2) return;
                    fromInput.value = localKey(selectedDates[0]);
                    toInput.value = localKey(selectedDates[1]);
                    loadLedger(true);
                }
            });
        } else {
            input.removeAttribute('readonly');
            input.value = from && to ? from + ' to ' + to : '';
            input.addEventListener('change', function () {
                var dates = input.value.split(/\s+to\s+/i);
                if (dates.length !== 2) return;
                fromInput.value = dates[0].trim();
                toInput.value = dates[1].trim();
                loadLedger(true);
            });
        }
    }

    function ledgerRowMarkup(event) {
        var action = String(event.action || 'Activity');
        var actionKey = action.toUpperCase();
        var category = ledgerCategory(action);
        var source = String(event.source || 'master');
        var sourceLabels = { master: 'Tire Master', assignment: 'Tire Assignment', daily_check: 'Driver Daily Check', inspection: 'Tire Inspection', request: 'Tire Request' };
        var sourceLabel = sourceLabels[source] || 'Tire Activity';
        var tone = 'secondary';
        if (actionKey === 'TIRE_CREATED' || source === 'daily_check') tone = 'success';
        else if (actionKey === 'TIRE_SCRAPPED') tone = 'danger';
        else if (category === 'comment') tone = 'purple';
        else if (source === 'inspection' || ['status', 'condition'].indexOf(category) >= 0) tone = 'warning';
        else if (source === 'request' || source === 'assignment' || category === 'vehicle') tone = 'info';
        var icon = 'fa-pen';
        if (actionKey === 'TIRE_CREATED') icon = 'fa-circle-plus';
        else if (source === 'daily_check') icon = 'fa-clipboard-check';
        else if (source === 'inspection') icon = 'fa-magnifying-glass';
        else if (source === 'request') icon = 'fa-file-circle-exclamation';
        else if (source === 'assignment' || category === 'vehicle') icon = 'fa-truck-moving';
        else if (actionKey === 'TIRE_DEACTIVATED') icon = 'fa-box-archive';
        else if (category === 'status') icon = 'fa-arrows-rotate';
        else if (category === 'location') icon = 'fa-location-dot';
        else if (category === 'condition') icon = 'fa-circle-check';
        else if (category === 'comment') icon = 'fa-comment-dots';
        var actor = [event.first_name || '', event.last_name || ''].join(' ').trim() || event.username || (event.actor_id ? 'User #' + event.actor_id : 'System');
        var field = ledgerFieldLabel(event.field_changed);
        var showOld = event.old_value !== null && event.old_value !== undefined && String(event.old_value) !== '';
        var showNew = event.new_value !== null && event.new_value !== undefined && String(event.new_value) !== '';
        var showComment = event.comment !== null && event.comment !== undefined && String(event.comment) !== '';
        var meta = [event.brand_name || '', event.plate_number || ''].filter(Boolean).join(' · ');
        var timestamp = String(event.event_at || '');
        var time = ledgerEventDate(timestamp);
        var tire = event.serial_no ? tireLink(event.tire_hash, event.serial_no) : '';
        var context = event.context_label ? String(event.context_label) : '';
        var html = '<article class="tma-entry td-ledger-entry"><div class="tma-line" aria-hidden="true"></div>'
            + '<span class="tma-dot is-' + tone + '"><i class="fas ' + icon + '" aria-hidden="true"></i></span>'
            + '<div class="tma-content"><div class="tma-row"><strong class="tma-actor">' + escapeHtml(actor) + '</strong>'
            + '<span class="tma-action">' + escapeHtml(statusLabel(action)) + '</span>'
            + '<span class="td-ledger-source-badge is-' + escapeHtml(source) + '">' + escapeHtml(sourceLabel) + '</span>'
            + (tire ? '<span class="td-ledger-on">on</span><span class="td-ledger-tire">' + tire + '</span>' : '')
            + (context && context !== String(event.serial_no || '') ? '<span class="td-ledger-context">' + escapeHtml(context) + '</span>' : '')
            + (field ? '<span class="tma-field"><i class="fas fa-pen-to-square" aria-hidden="true"></i>' + escapeHtml(field) + '</span>' : '')
            + '<time class="tma-time" datetime="' + escapeHtml(time ? time.toISOString() : timestamp) + '" title="' + escapeHtml(timestamp) + '">' + escapeHtml(ledgerRelativeTime(time)) + '</time></div>';
        if (meta) html += '<div class="td-ledger-meta">' + escapeHtml(meta) + '</div>';
        var details = Array.isArray(event.details) ? event.details : [];
        if (details.length) {
            html += '<div class="tma-detail"><div class="td-ledger-details">' + details.map(function (detail) {
                var oldValue = detail.old === null || detail.old === undefined ? '' : String(detail.old);
                var newValue = detail.new === null || detail.new === undefined ? '' : String(detail.new);
                return '<div class="td-ledger-detail-row"><span class="td-ledger-detail-label">' + escapeHtml(detail.label || 'Detail') + '</span><span class="td-ledger-detail-values">'
                    + (oldValue ? '<span class="tma-val tma-val--old">' + escapeHtml(oldValue) + '</span>' : '')
                    + (oldValue && newValue ? '<i class="fas fa-arrow-right-long" aria-hidden="true"></i>' : '')
                    + (newValue ? '<span class="tma-val tma-val--new">' + escapeHtml(newValue) + '</span>' : '')
                    + '</span></div>';
            }).join('') + '</div></div>';
        } else if (showOld || showNew) {
            html += '<div class="tma-detail"><div class="tma-entry-change">'
                + (showOld ? '<span class="tma-val tma-val--old">' + escapeHtml(event.old_value) + '</span>' : '')
                + (showOld && showNew ? '<i class="fas fa-arrow-right-long" aria-hidden="true"></i>' : '')
                + (showNew ? '<span class="tma-val tma-val--new">' + escapeHtml(event.new_value) + '</span>' : '')
                + '</div></div>';
        }
        if (showComment) html += '<div class="tma-detail tma-detail--comment"><i class="fas fa-quote-left" aria-hidden="true"></i>' + escapeHtml(event.comment).replace(/\n/g, '<br>') + '</div>';
        return html + '</div></article>';
    }

    function ledgerCategory(action) {
        var value = String(action || '').toUpperCase();
        if (['STATUS_CHANGED', 'TIRE_DEACTIVATED'].indexOf(value) >= 0) return 'status';
        if (value === 'CONDITION_CHANGED') return 'condition';
        if (value === 'STORE_LOCATION_CHANGED') return 'location';
        if (['TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED'].indexOf(value) >= 0) return 'vehicle';
        if (['COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED'].indexOf(value) >= 0) return 'comment';
        return 'update';
    }

    function ledgerFieldLabel(field) {
        var labels = {
            serial_no: 'Serial number', barcode: 'Barcode', lifecycle_status: 'Status', condition_status: 'Condition',
            warehouse_location_id: 'Store location', current_vehicle_id: 'Vehicle', current_position_id: 'Position',
            tire_type_id: 'Specification', tire_specification_id: 'Specification', tire_brand_id: 'Brand', item_id: 'Inventory item',
            supplier_id: 'Supplier', remarks: 'Remarks', purchase_cost: 'Purchase cost', manufacture_date: 'Manufacture date',
            purchase_date: 'Purchase date', received_date: 'Received date', initial_tread_depth: 'Initial tread',
            latest_tread_depth: 'Latest tread', latest_pressure_bar: 'Pressure'
        };
        var value = String(field || '');
        return labels[value] || (value ? statusLabel(value) : '');
    }

    function ledgerEventDate(value) {
        if (!value) return null;
        var date = new Date(String(value).replace(' ', 'T'));
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function ledgerDayKey(value) {
        var date = ledgerEventDate(value);
        return date ? localKey(date) : String(value || '').slice(0, 10);
    }

    function ledgerDayLabel(day) {
        var today = localKey(new Date());
        var yesterdayDate = new Date();
        yesterdayDate.setDate(yesterdayDate.getDate() - 1);
        if (day === today) return 'Today';
        if (day === localKey(yesterdayDate)) return 'Yesterday';
        return dateLabel(day);
    }

    function ledgerRelativeTime(date) {
        if (!date) return '—';
        var seconds = Math.max(0, Math.floor((Date.now() - date.getTime()) / 1000));
        if (seconds < 90) return 'Just now';
        if (seconds < 3600) return Math.max(1, Math.floor(seconds / 60)) + ' min ago';
        if (seconds < 86400) return Math.max(1, Math.floor(seconds / 3600)) + ' h ago';
        return Math.max(1, Math.floor(seconds / 86400)) + ' d ago';
    }

    function ledgerItemsMarkup(items) {
        var html = '';
        items.forEach(function (event) {
            var day = ledgerDayKey(event.event_at);
            if (day !== ledgerState.lastDay) {
                html += '<div class="tma-day" data-td-ledger-day><span class="tma-day-line" aria-hidden="true"></span><time datetime="' + escapeHtml(day) + '">' + escapeHtml(ledgerDayLabel(day)) + '</time><span class="tma-day-line" aria-hidden="true"></span></div>';
                ledgerState.lastDay = day;
            }
            html += ledgerRowMarkup(event);
        });
        return html;
    }

    function syncLedgerActions(actions) {
        var select = document.querySelector('[data-td-ledger-action]');
        if (!select) return;
        var current = select.value;
        select.replaceChildren(new Option('All event types', ''));
        (Array.isArray(actions) ? actions : []).forEach(function (action) {
            select.add(new Option(statusLabel(action), String(action)));
        });
        select.value = Array.from(select.options).some(function (option) { return option.value === current; }) ? current : '';
    }

    function watchLedgerSentinel() {
        if (ledgerState.observer) ledgerState.observer.disconnect();
        var sentinel = document.querySelector('[data-td-ledger-sentinel]');
        if (!sentinel || !ledgerState.hasMore || !window.IntersectionObserver) return;
        ledgerState.observer = new IntersectionObserver(function (entries) {
            if (entries.some(function (entry) { return entry.isIntersecting; })) loadLedger(false);
        }, { rootMargin: '280px 0px' });
        ledgerState.observer.observe(sentinel);
    }

    function showLedgerSentinelButton() {
        var sentinel = document.querySelector('[data-td-ledger-sentinel]');
        if (!sentinel) return;
        sentinel.innerHTML = '<button type="button" class="td-ledger-more" data-td-ledger-load-more>Load more activity</button>';
        sentinel.querySelector('[data-td-ledger-load-more]').addEventListener('click', function () { loadLedger(false); });
    }

    function loadLedger(reset) {
        var host = document.querySelector('[data-td-ledger-content]');
        var count = document.querySelector('[data-td-ledger-count]');
        if (!host) return;
        if (reset && ledgerState.request) {
            ledgerState.request.abort();
            ledgerState.request = null;
            ledgerState.loading = false;
        }
        if (ledgerState.loading || (!reset && !ledgerState.hasMore)) return;
        if (reset) {
            ledgerState.page = 0;
            ledgerState.total = 0;
            ledgerState.loaded = 0;
            ledgerState.lastDay = '';
            ledgerState.hasMore = true;
            if (ledgerState.observer) ledgerState.observer.disconnect();
            renderLedger();
        }

        var controller = new AbortController();
        ledgerState.request = controller;
        ledgerState.loading = true;
        host.setAttribute('aria-busy', 'true');
        if (!reset) {
            var loadingSentinel = document.querySelector('[data-td-ledger-sentinel]');
            if (loadingSentinel) loadingSentinel.innerHTML = '<span class="td-ledger-loading-more">Loading more activity…</span>';
        }
        var params = currentFilters();
        params.set('page', String(reset ? 1 : ledgerState.page + 1));
        params.set('per_page', '30');
        params.set('ledger_search', document.querySelector('[data-td-ledger-search]')?.value || '');
        params.set('ledger_action', document.querySelector('[data-td-ledger-action]')?.value || '');
        params.set('ledger_source', ledgerState.source);
        params.set('ledger_category', ledgerState.category);
        params.set('date_from', document.querySelector('[data-td-ledger-from]')?.value || '');
        params.set('date_to', document.querySelector('[data-td-ledger-to]')?.value || '');

        fetch(root.dataset.tdLedgerUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok) throw new Error(body.message || 'The activity ledger could not be loaded.');
                    return body;
                });
            })
            .then(function (result) {
                if (ledgerState.request !== controller) return;
                syncLedgerActions(result.actions);
                var items = Array.isArray(result.items) ? result.items : [];
                if (reset) {
                    if (!items.length) {
                        host.innerHTML = '<div class="td-ledger-feed"><div class="tma-empty"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i><strong>No tire activity matches these filters.</strong><small>Try a different search, date range or activity category.</small></div></div>';
                    } else {
                        host.innerHTML = '<div class="td-ledger-feed"><div class="tma-feed" data-td-ledger-entries></div></div><div class="td-ledger-sentinel" data-td-ledger-sentinel></div>';
                    }
                }
                var body = host.querySelector('[data-td-ledger-entries]');
                if (body && items.length) body.insertAdjacentHTML('beforeend', ledgerItemsMarkup(items));
                ledgerState.page = Number(result.page || 1);
                ledgerState.total = Number(result.total || 0);
                ledgerState.loaded += items.length;
                ledgerState.hasMore = Boolean(result.hasMore);
                if (count) count.textContent = 'Showing ' + number.format(ledgerState.loaded) + ' of ' + number.format(ledgerState.total);
                if (ledgerState.hasMore) {
                    showLedgerSentinelButton();
                    watchLedgerSentinel();
                } else {
                    var sentinel = document.querySelector('[data-td-ledger-sentinel]');
                    if (sentinel) sentinel.remove();
                    if (ledgerState.observer) ledgerState.observer.disconnect();
                }
            })
            .catch(function (error) {
                if (error.name !== 'AbortError' && ledgerState.request === controller) {
                    host.innerHTML = '<div class="td-empty">' + escapeHtml(error.message || 'The activity ledger could not be loaded.') + '</div>';
                    if (count) count.textContent = 'Could not load activity';
                }
            })
            .finally(function () {
                if (ledgerState.request !== controller) return;
                ledgerState.loading = false;
                ledgerState.request = null;
                host.setAttribute('aria-busy', 'false');
            });
    }

    var activeDayRequest = null;

    function dayDetailPlaceholder() {
        var host = document.querySelector('[data-td-day-detail]');
        if (host) host.textContent = 'Select a date to view daily checks, tire requests, inspections and flagged positions.';
    }

    function renderDayDetails(result) {
        var host = document.querySelector('[data-td-day-detail]');
        if (!host) return;
        var checks = Array.isArray(result.checks) ? result.checks : [];
        var requests = Array.isArray(result.requests) ? result.requests : [];
        var inspections = Array.isArray(result.inspections) ? result.inspections : [];
        var total = checks.length + requests.length + inspections.length;
        var html = '<div class="td-day-detail-heading"><strong>' + escapeHtml(dateLabel(result.date)) + '</strong><span>' + number.format(total) + ' records</span></div>';

        if (!total) {
            html += '<div class="td-day-detail-empty">No tire activity was recorded for this date with the selected vehicle and search filters.</div>';
            host.innerHTML = html;
            return;
        }

        if (checks.length) {
            html += '<section class="td-day-detail-section"><h4>Daily checks <span>' + number.format(checks.length) + '</span></h4><div class="td-day-detail-list">';
            checks.forEach(function (check) {
                var flags = Array.isArray(check.flagged_items) ? check.flagged_items : [];
                var meta = [check.plate_number || 'Vehicle', check.driver_name || 'Driver not recorded', check.checked_at ? new Date(String(check.checked_at).replace(' ', 'T')).toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' }) : ''].filter(Boolean).join(' · ');
                html += '<article class="td-day-record"><div class="td-day-record-top"><strong>' + escapeHtml(check.check_number || 'Daily check') + '</strong><span class="td-badge ' + (Number(check.safety_fail_count || 0) > 0 ? 'is-red' : (Number(check.flagged_count || 0) > 0 ? 'is-amber' : 'is-green')) + '">' + escapeHtml(statusLabel(check.overall_status || check.status)) + '</span></div>'
                    + '<div class="td-day-record-meta">' + escapeHtml(meta) + '</div><div class="td-day-record-summary">' + number.format(Number(check.positions_checked || 0)) + ' positions checked · ' + number.format(Number(check.flagged_count || 0)) + ' flagged · ' + number.format(Number(check.safety_fail_count || 0)) + ' safety failures' + (check.odometer ? ' · ' + escapeHtml(number.format(Number(check.odometer))) + ' km' : '') + '</div>';
                if (flags.length) {
                    html += '<ul class="td-day-flag-list">';
                    flags.forEach(function (flag) {
                        var position = [flag.position_code || 'Position', flag.serial_no || 'Tire'].filter(Boolean).join(' · ');
                        var reason = flag.flag_reason || flag.flag_status || 'Flagged';
                        html += '<li><strong>' + escapeHtml(position) + '</strong><span>' + escapeHtml(reason) + '</span>'
                            + (flag.tread_depth_mm != null ? '<small>Tread ' + escapeHtml(flag.tread_depth_mm) + ' mm</small>' : '')
                            + (flag.pressure_bar != null ? '<small>Pressure ' + escapeHtml(flag.pressure_bar) + ' bar</small>' : '') + '</li>';
                    });
                    html += '</ul>';
                }
                html += '</article>';
            });
            html += '</div></section>';
        }

        if (requests.length) {
            html += '<section class="td-day-detail-section"><h4>Tire requests <span>' + number.format(requests.length) + '</span></h4><div class="td-day-detail-list">';
            requests.forEach(function (request) {
                var target = [request.plate_number || 'Vehicle', request.position_code || '', request.serial_no || ''].filter(Boolean).join(' · ');
                var reason = request.reason || request.flag_status || 'No reason recorded';
                html += '<article class="td-day-record"><div class="td-day-record-top"><strong>' + escapeHtml(request.request_number || 'Request') + '</strong><span class="td-badge">' + escapeHtml(statusLabel(request.status)) + '</span></div>'
                    + '<div class="td-day-record-meta">' + escapeHtml(target) + '</div><div class="td-day-record-summary">' + escapeHtml(statusLabel(request.request_type)) + ' · ' + escapeHtml(statusLabel(request.priority)) + ' priority</div><p>' + escapeHtml(reason) + '</p></article>';
            });
            html += '</div></section>';
        }

        if (inspections.length) {
            html += '<section class="td-day-detail-section"><h4>Inspections <span>' + number.format(inspections.length) + '</span></h4><div class="td-day-detail-list">';
            inspections.forEach(function (inspection) {
                var target = [inspection.plate_number || 'Vehicle', inspection.position_code || '', inspection.snapshot_serial_no || ''].filter(Boolean).join(' · ');
                html += '<article class="td-day-record"><div class="td-day-record-top"><strong>' + escapeHtml(inspection.inspection_number || 'Inspection') + '</strong><span class="td-badge ' + (Number(inspection.safety_fail || 0) ? 'is-red' : '') + '">' + escapeHtml(statusLabel(inspection.status)) + '</span></div>'
                    + '<div class="td-day-record-meta">' + escapeHtml(target) + '</div><div class="td-day-record-summary">' + (Number(inspection.safety_fail || 0) ? 'Safety failure' : 'No safety failure') + (inspection.severity ? ' · ' + escapeHtml(statusLabel(inspection.severity)) : '')
                    + (inspection.tread_depth_mm != null ? ' · Tread ' + escapeHtml(inspection.tread_depth_mm) + ' mm' : '') + (inspection.pressure_bar != null ? ' · Pressure ' + escapeHtml(inspection.pressure_bar) + ' bar' : '') + '</div></article>';
            });
            html += '</div></section>';
        }

        host.innerHTML = html;
    }

    function selectCalendarDay(date) {
        selectedCalendarDay = date;
        document.querySelectorAll('.td-calendar-day[data-date], .td-day[data-date]').forEach(function (button) {
            button.classList.toggle('is-selected', button.dataset.date === date);
        });
        loadCalendarDay(date);
    }

    function loadCalendarDay(date) {
        var host = document.querySelector('[data-td-day-detail]');
        if (!host) return;
        if (activeDayRequest) activeDayRequest.abort();
        var controller = new AbortController();
        activeDayRequest = controller;
        host.classList.add('is-loading');
        host.textContent = 'Loading activity for ' + dateLabel(date) + '…';
        var params = currentFilters();
        params.set('date', date);
        fetch(root.dataset.tdDayUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok) throw new Error(body.message || 'Day details could not be loaded.');
                    return body;
                });
            })
            .then(function (result) {
                if (activeDayRequest === controller) renderDayDetails(result);
            })
            .catch(function (error) {
                if (error.name !== 'AbortError' && activeDayRequest === controller) host.textContent = error.message || 'Day details could not be loaded.';
            })
            .finally(function () {
                if (activeDayRequest !== controller) return;
                activeDayRequest = null;
                host.classList.remove('is-loading');
            });
    }

    function syncFilters() {
        var filters = data.filters || {};
        if (!filterForm) return;
        ['search', 'vehicle_id', 'brand_id', 'status', 'condition', 'date_from', 'date_to', 'calendar_year'].forEach(function (name) {
            var input = filterForm.elements.namedItem(name);
            if (!input || filters[name] === undefined) return;
            if (input.tomselect) input.tomselect.setValue(String(filters[name]), true);
            else input.value = String(filters[name]);
        });
        syncDashboardDateRange();
        var yearSelect = document.getElementById('td-calendar-year');
        if (yearSelect && filters.calendar_year !== undefined) yearSelect.value = String(filters.calendar_year);
    }

    function syncDashboardDateRange() {
        var fromPickerInput = document.querySelector('[data-td-dashboard-from]');
        var toPickerInput = document.querySelector('[data-td-dashboard-to]');
        if (!fromPickerInput || !toPickerInput || !filterForm) return;
        var from = filterForm.elements.namedItem('date_from').value || '';
        var to = filterForm.elements.namedItem('date_to').value || '';
        if (fromPickerInput._flatpickr) {
            if (from) fromPickerInput._flatpickr.setDate(from, false, 'Y-m-d');
            else fromPickerInput._flatpickr.clear(false);
        } else {
            fromPickerInput.value = from;
        }
        if (toPickerInput._flatpickr) {
            toPickerInput._flatpickr.set('minDate', from || null);
            if (to) toPickerInput._flatpickr.setDate(to, false, 'Y-m-d');
            else toPickerInput._flatpickr.clear(false);
        } else {
            toPickerInput.value = to;
        }
    }

    function initDashboardVehicleSelect() {
        var select = document.getElementById('td-dashboard-vehicle');
        if (!select || !window.TomSelect || select.tomselect) return;
        new window.TomSelect(select, {
            create: false,
            allowEmptyOption: true,
            maxOptions: 500,
            searchField: ['text'],
            placeholder: 'Search vehicles',
            onChange: updateFilterCount
        });
    }

    function initDashboardDateRange() {
        var fromPickerInput = document.querySelector('[data-td-dashboard-from]');
        var toPickerInput = document.querySelector('[data-td-dashboard-to]');
        if (!fromPickerInput || !toPickerInput || !filterForm) return;
        var fromInput = filterForm.elements.namedItem('date_from');
        var toInput = filterForm.elements.namedItem('date_to');
        var from = fromInput.value || '';
        var picker = window.flatpickr;
        if (typeof picker === 'function') {
            var language = (document.documentElement.lang || 'en').split('-')[0].toLowerCase();
            var locale = picker.l10ns && picker.l10ns[language] ? language : 'default';
            var toPicker = null;
            picker(fromPickerInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altInputClass: 'form-control td-dashboard-range',
                altFormat: 'M j, Y',
                maxDate: 'today',
                disableMobile: true,
                allowInput: false,
                locale: locale,
                defaultDate: from || null,
                onChange: function (selectedDates) {
                    var selectedFrom = selectedDates.length ? localKey(selectedDates[0]) : '';
                    fromInput.value = selectedFrom;
                    if (toPicker) {
                        toPicker.set('minDate', selectedFrom || null);
                        if (selectedFrom && toPicker.selectedDates[0] && toPicker.selectedDates[0] < selectedDates[0]) {
                            toPicker.clear();
                            toInput.value = '';
                        }
                    }
                    updateFilterCount();
                }
            });
            toPicker = picker(toPickerInput, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altInputClass: 'form-control td-dashboard-range',
                altFormat: 'M j, Y',
                minDate: from || null,
                maxDate: 'today',
                disableMobile: true,
                allowInput: false,
                locale: locale,
                defaultDate: toInput.value || null,
                onChange: function (selectedDates) {
                    toInput.value = selectedDates.length ? localKey(selectedDates[0]) : '';
                    updateFilterCount();
                }
            });
            syncDashboardDateRange();
        } else {
            fromPickerInput.removeAttribute('readonly');
            toPickerInput.removeAttribute('readonly');
            fromPickerInput.value = from;
            toPickerInput.value = toInput.value || '';
            fromPickerInput.addEventListener('change', function () {
                fromInput.value = fromPickerInput.value.trim();
                if (toPickerInput.value && fromInput.value && toPickerInput.value < fromInput.value) {
                    toPickerInput.value = '';
                    toInput.value = '';
                }
                updateFilterCount();
            });
            toPickerInput.addEventListener('change', function () {
                toInput.value = toPickerInput.value.trim();
                updateFilterCount();
            });
        }
    }

    function renderDashboard() {
        selectedCalendarDay = null;
        syncFilters();
        resetChartDateRanges();
        var ledgerFrom = document.querySelector('[data-td-ledger-from]');
        var ledgerTo = document.querySelector('[data-td-ledger-to]');
        if (ledgerFrom && data.filters) ledgerFrom.value = String(data.filters.date_from || '');
        if (ledgerTo && data.filters) ledgerTo.value = String(data.filters.date_to || '');
        renderStats();
        renderTrend();
        renderDonut();
        renderReportCharts();
        renderCalendar();
        renderHeatmap();
        renderLeaders();
        renderLedger();
        dayDetailPlaceholder();
        updateFilterCount();
        var label = rangeLabel();
        var rangeNode = document.querySelector('[data-td-range-label]');
        if (rangeNode) rangeNode.textContent = 'Showing ' + label;
    }

    var filterForm = document.querySelector('[data-td-filter-form]');
    var activeRequest = null;

    function setError(message) {
        var error = document.querySelector('[data-td-error]');
        if (!error) return;
        error.textContent = message || '';
        error.hidden = !message;
    }

    function loadDashboard(params) {
        if (activeRequest) activeRequest.abort();
        var controller = new AbortController();
        activeRequest = controller;
        root.classList.add('is-loading');
        root.setAttribute('aria-busy', 'true');
        setError('');
        var query = params.toString();
        var url = root.dataset.tdDataUrl + (query ? '?' + query : '');
        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(function (response) {
                if (!response.ok) throw new Error('The dashboard could not be refreshed. Please try again.');
                return response.json();
            })
            .then(function (result) {
                data = result || {};
                renderDashboard();
                loadLedger(true);
                var pageUrl = root.dataset.tdPageUrl + (query ? '?' + query : '');
                window.history.replaceState({}, '', pageUrl);
            })
            .catch(function (error) {
                if (error.name !== 'AbortError') setError(error.message || 'The dashboard could not be refreshed. Please try again.');
            })
            .finally(function () {
                if (activeRequest !== controller) return;
                activeRequest = null;
                root.classList.remove('is-loading');
                root.setAttribute('aria-busy', 'false');
                renderTrend();
                renderReportCharts();
            });
    }

    function currentFilters() {
        return new URLSearchParams(new FormData(filterForm));
    }

    function presetDateRange(preset) {
        var today = new Date();
        today.setHours(0, 0, 0, 0);
        var from = new Date(today);
        var to = new Date(today);
        if (preset === 'last_7') from.setDate(today.getDate() - 6);
        else if (preset === 'last_30') from.setDate(today.getDate() - 29);
        else if (preset === 'last_90') from.setDate(today.getDate() - 89);
        else if (preset === 'this_month') from = new Date(today.getFullYear(), today.getMonth(), 1);
        else if (preset === 'last_month') {
            from = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            to = new Date(today.getFullYear(), today.getMonth(), 0);
        } else if (preset === 'this_year') from = new Date(today.getFullYear(), 0, 1);
        else return null;
        return { from: localKey(from), to: localKey(to) };
    }

    function detectChartPreset(from, to) {
        var presets = ['last_7', 'last_30', 'last_90', 'this_month', 'last_month', 'this_year'];
        for (var index = 0; index < presets.length; index++) {
            var range = presetDateRange(presets[index]);
            if (range && range.from === from && range.to === to) return presets[index];
        }
        return 'custom';
    }

    function setChartDateRange(chart, from, to, apply) {
        var input = document.querySelector('[data-td-chart-range="' + chart + '"]');
        var preset = document.querySelector('[data-td-chart-preset="' + chart + '"]');
        if (!input || !from || !to) return;
        if (input._flatpickr) input._flatpickr.setDate([from, to], false);
        else input.value = from + ' to ' + to;
        if (preset) preset.value = detectChartPreset(from, to);
        if (apply) loadChartData(chart, from, to);
    }

    function resetChartDateRanges() {
        Object.keys(chartRequests).forEach(function (chart) { chartRequests[chart].abort(); });
        chartRequests = Object.create(null);
        chartDataOverrides = Object.create(null);
        var from = String((data.filters || {}).date_from || '');
        var to = String((data.filters || {}).date_to || '');
        document.querySelectorAll('[data-td-chart-range]').forEach(function (input) {
            setChartDateRange(input.dataset.tdChartRange, from, to, false);
            var card = input.closest('[data-td-chart-card]');
            if (card) {
                card.classList.remove('is-chart-loading');
                var status = card.querySelector('[data-td-chart-filter-status]');
                if (status) status.textContent = '';
            }
        });
    }

    function renderFilteredChart(chart) {
        if (chart === 'service') renderTrend();
        else if (chart === 'monthly') renderMonthlyService();
        else if (chart === 'lifecycle') renderDonut();
        else if (chart === 'condition') renderConditionProfile();
        else if (chart === 'pipeline') renderRequestPipeline();
        else if (chart === 'brand') renderBrandPerformance();
        else if (chart === 'inspection') renderInspectionRisk();
    }

    function loadChartData(chart, from, to) {
        if (!root.dataset.tdChartUrl || !filterForm) return;
        if (chartRequests[chart]) chartRequests[chart].abort();
        var controller = new AbortController();
        chartRequests[chart] = controller;
        var card = document.querySelector('[data-td-chart-card="' + chart + '"]');
        var status = card && card.querySelector('[data-td-chart-filter-status]');
        if (card) card.classList.add('is-chart-loading');
        if (status) status.textContent = 'Updating…';
        var params = currentFilters();
        params.set('chart', chart);
        params.set('date_from', from);
        params.set('date_to', to);
        fetch(root.dataset.tdChartUrl + '?' + params.toString(), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
            .then(function (response) {
                return response.json().then(function (body) {
                    if (!response.ok) throw new Error(body.message || 'This chart could not be updated.');
                    return body;
                });
            })
            .then(function (result) {
                if (chartRequests[chart] !== controller) return;
                chartDataOverrides[chart] = result.data || {};
                renderFilteredChart(chart);
                if (status) status.textContent = '';
            })
            .catch(function (error) {
                if (error.name !== 'AbortError' && chartRequests[chart] === controller && status) {
                    status.textContent = error.message || 'Could not update';
                }
            })
            .finally(function () {
                if (chartRequests[chart] !== controller) return;
                delete chartRequests[chart];
                if (card) card.classList.remove('is-chart-loading');
            });
    }

    function initChartDateFilters() {
        var flatpickr = window.flatpickr;
        var from = String((data.filters || {}).date_from || '');
        var to = String((data.filters || {}).date_to || '');
        var docLang = (document.documentElement.lang || 'en').split('-')[0].toLowerCase();
        var locale = flatpickr && flatpickr.l10ns && flatpickr.l10ns[docLang] ? docLang : 'default';

        document.querySelectorAll('[data-td-chart-range]').forEach(function (input) {
            var chart = input.dataset.tdChartRange;
            var preset = document.querySelector('[data-td-chart-preset="' + chart + '"]');
            if (typeof flatpickr === 'function') {
                flatpickr(input, {
                    mode: 'range',
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'M j, Y',
                    maxDate: 'today',
                    disableMobile: true,
                    allowInput: false,
                    conjunction: ' to ',
                    locale: locale,
                    defaultDate: [from, to],
                    onClose: function (selectedDates) {
                        if (selectedDates.length !== 2) return;
                        var rangeFrom = localKey(selectedDates[0]);
                        var rangeTo = localKey(selectedDates[1]);
                        if (preset) preset.value = detectChartPreset(rangeFrom, rangeTo);
                        loadChartData(chart, rangeFrom, rangeTo);
                    }
                });
            } else {
                input.value = from + ' to ' + to;
            }
            if (preset) {
                preset.value = detectChartPreset(from, to);
                preset.addEventListener('change', function () {
                    if (preset.value === 'custom') {
                        if (input._flatpickr) input._flatpickr.open();
                        return;
                    }
                    var range = presetDateRange(preset.value);
                    if (range) setChartDateRange(chart, range.from, range.to, true);
                });
            }
        });
    }

    function updateFilterCount() {
        var badge = document.querySelector('[data-td-filter-count]');
        if (!badge || !filterForm) return;
        var params = currentFilters();
        var count = ['search', 'status', 'condition'].filter(function (key) { return String(params.get(key) || '').trim() !== ''; }).length;
        if (Number(params.get('vehicle_id') || 0) > 0) count++;
        if (Number(params.get('brand_id') || 0) > 0) count++;
        badge.textContent = String(count);
        badge.hidden = count === 0;
    }

    function setFilterPanelOpen(open) {
        var toggle = document.querySelector('[data-td-filter-toggle]');
        var panel = document.querySelector('[data-td-filter-panel]');
        if (!toggle || !panel) return;
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            var search = filterForm && filterForm.querySelector('[name="search"]');
            if (search) search.focus({ preventScroll: true });
        }
    }

    function activateCalendarTab(name, focus) {
        document.querySelectorAll('[data-td-calendar-tab]').forEach(function (tab) {
            var selected = tab.dataset.tdCalendarTab === name;
            tab.setAttribute('aria-selected', selected ? 'true' : 'false');
            tab.tabIndex = selected ? 0 : -1;
            if (selected && focus) tab.focus();
        });
        document.querySelectorAll('[data-td-calendar-view]').forEach(function (panel) {
            panel.hidden = panel.dataset.tdCalendarView !== name;
        });
    }

    initDashboardVehicleSelect();
    initDashboardDateRange();
    initChartDateFilters();
    initLedgerDateRange();
    renderDashboard();
    window.requestAnimationFrame(function () {
        root.classList.remove('is-loading');
        root.setAttribute('aria-busy', 'false');
        renderTrend();
        renderReportCharts();
        loadLedger(true);
    });

    if (filterForm) {
        var filterToggle = document.querySelector('[data-td-filter-toggle]');
        if (filterToggle) filterToggle.addEventListener('click', function () {
            setFilterPanelOpen(filterToggle.getAttribute('aria-expanded') !== 'true');
        });
        filterForm.querySelectorAll('input:not([type="hidden"]), select').forEach(function (field) {
            field.addEventListener(field.type === 'search' ? 'input' : 'change', updateFilterCount);
        });

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loadDashboard(currentFilters());
        });
        var yearForm = document.getElementById('td-year-form');
        var yearSelect = document.getElementById('td-calendar-year');
        if (yearForm && yearSelect) yearSelect.addEventListener('change', function () {
            calendarCursor = new Date(Number(yearSelect.value), 0, 1);
            var params = currentFilters();
            params.set('calendar_year', yearSelect.value);
            loadDashboard(params);
        });
        var reset = document.querySelector('[data-td-reset]');
        if (reset) reset.addEventListener('click', function (event) {
            event.preventDefault();
            filterForm.elements.namedItem('search').value = '';
            var vehicleFilter = filterForm.elements.namedItem('vehicle_id');
            if (vehicleFilter.tomselect) vehicleFilter.tomselect.setValue('0', true);
            else vehicleFilter.value = '0';
            filterForm.elements.namedItem('brand_id').value = '0';
            filterForm.elements.namedItem('status').value = '';
            filterForm.elements.namedItem('condition').value = '';
            filterForm.elements.namedItem('date_from').value = '';
            filterForm.elements.namedItem('date_to').value = '';
            syncDashboardDateRange();
            filterForm.elements.namedItem('calendar_year').value = String(new Date().getFullYear());
                calendarCursor = new Date(new Date().getFullYear(), new Date().getMonth(), 1);
            loadDashboard(currentFilters());
        });
        document.querySelectorAll('[data-td-range]').forEach(function (button) {
            button.addEventListener('click', function () {
                var days = Number(button.dataset.tdRange);
                var end = new Date(); var start = new Date(end); start.setDate(start.getDate() - Math.max(0, days - 1));
                var format = function (date) { return localKey(date); };
                filterForm.querySelector('[name="date_from"]').value = format(start);
                filterForm.querySelector('[name="date_to"]').value = format(end);
                syncDashboardDateRange();
                loadDashboard(currentFilters());
            });
        });

        document.querySelectorAll('[data-td-calendar-tab]').forEach(function (tab) {
            tab.addEventListener('click', function () { activateCalendarTab(tab.dataset.tdCalendarTab, false); });
            tab.addEventListener('keydown', function (event) {
                if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
                event.preventDefault();
                var tabs = Array.from(document.querySelectorAll('[data-td-calendar-tab]'));
                var current = tabs.indexOf(tab);
                var next = (current + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length;
                activateCalendarTab(tabs[next].dataset.tdCalendarTab, true);
            });
        });

        document.querySelectorAll('[data-td-month-step]').forEach(function (button) {
            button.addEventListener('click', function () {
                ensureCalendarCursor();
                calendarCursor = new Date(calendarCursor.getFullYear(), calendarCursor.getMonth() + Number(button.dataset.tdMonthStep), 1);
                renderCalendar();
            });
        });

        var leaderFilterToggle = document.querySelector('[data-td-leader-filter-toggle]');
        var leaderFilterPanel = document.querySelector('[data-td-leader-filter-panel]');
        if (leaderFilterToggle && leaderFilterPanel) {
            leaderFilterToggle.addEventListener('click', function () {
                var open = leaderFilterToggle.getAttribute('aria-expanded') !== 'true';
                leaderFilterToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                leaderFilterPanel.hidden = !open;
            });
        }
        var leaderSearchTimer = null;
        var leaderSearch = document.querySelector('[data-td-leader-search]');
        if (leaderSearch) leaderSearch.addEventListener('input', function () {
            window.clearTimeout(leaderSearchTimer);
            leaderSearchTimer = window.setTimeout(function () { loadLeaders(true); }, 300);
        });
        ['[data-td-leader-status]', '[data-td-leader-condition]', '[data-td-leader-brand]', '[data-td-leader-vehicle]'].forEach(function (selector) {
            var field = document.querySelector(selector);
            if (field) field.addEventListener('change', function () {
                updateLeaderFilterCount();
                loadLeaders(true);
            });
        });
        var leaderReset = document.querySelector('[data-td-leader-reset]');
        if (leaderReset) leaderReset.addEventListener('click', function () {
            if (leaderSearch) leaderSearch.value = '';
            ['[data-td-leader-status]', '[data-td-leader-condition]'].forEach(function (selector) {
                var field = document.querySelector(selector);
                if (field) field.value = '';
            });
            ['[data-td-leader-brand]', '[data-td-leader-vehicle]'].forEach(function (selector) {
                var field = document.querySelector(selector);
                if (field) field.value = '0';
            });
            updateLeaderFilterCount();
            loadLeaders(true);
        });

        var ledgerSearchTimer = null;
        var ledgerSearch = document.querySelector('[data-td-ledger-search]');
        if (ledgerSearch) ledgerSearch.addEventListener('input', function () {
            window.clearTimeout(ledgerSearchTimer);
            ledgerSearchTimer = window.setTimeout(function () { loadLedger(true); }, 300);
        });
        ['[data-td-ledger-action]', '[data-td-ledger-from]', '[data-td-ledger-to]'].forEach(function (selector) {
            var field = document.querySelector(selector);
            if (field) field.addEventListener('change', function () { loadLedger(true); });
        });
        document.querySelectorAll('[data-td-ledger-source]').forEach(function (button) {
            button.addEventListener('click', function () {
                ledgerState.source = button.dataset.tdLedgerSource || 'all';
                ledgerState.category = 'all';
                document.querySelectorAll('[data-td-ledger-source]').forEach(function (chip) {
                    chip.classList.toggle('is-active', chip.dataset.tdLedgerSource === ledgerState.source);
                });
                var masterCategories = document.querySelector('[data-td-ledger-master-categories]');
                if (masterCategories) masterCategories.hidden = ledgerState.source !== 'master';
                document.querySelectorAll('[data-td-ledger-category]').forEach(function (chip) {
                    chip.classList.toggle('is-active', chip.dataset.tdLedgerCategory === 'all');
                });
                loadLedger(true);
            });
        });
        document.querySelectorAll('[data-td-ledger-category]').forEach(function (button) {
            button.addEventListener('click', function () {
                ledgerState.category = button.dataset.tdLedgerCategory || 'all';
                document.querySelectorAll('[data-td-ledger-category]').forEach(function (chip) {
                    chip.classList.toggle('is-active', chip.dataset.tdLedgerCategory === ledgerState.category);
                });
                loadLedger(true);
            });
        });
    }

    document.querySelectorAll('[data-td-view-target]').forEach(function (button) {
        button.addEventListener('click', function () { setReportView(button.dataset.tdViewTarget, button.dataset.tdView); });
    });
    document.querySelectorAll('[data-td-export]').forEach(function (button) {
        button.addEventListener('click', function () {
            var table = document.querySelector('[data-td-report-table="' + button.dataset.tdExport + '"] table');
            if (!table) return;
            var csv = Array.from(table.rows).map(function (row) {
                return Array.from(row.cells).map(function (cell) {
                    return '"' + String(cell.textContent || '').trim().replace(/"/g, '""') + '"';
                }).join(',');
            }).join('\r\n');
            var link = document.createElement('a');
            link.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
            link.download = 'tire-' + button.dataset.tdExport + '-report.csv';
            link.click();
            window.setTimeout(function () { URL.revokeObjectURL(link.href); }, 1000);
        });
    });
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-td-report-filter]');
        if (!button) return;
        var filter = button.dataset.tdReportFilter;
        var value = button.dataset.tdReportFilterValue;
        if (filter === 'condition-local') {
            selectedTireCondition = selectedTireCondition === value ? '' : value;
            renderConditionProfile();
        }
        if (filter === 'brand-local') {
            selectedTireBrand = selectedTireBrand === value ? '' : value;
            renderBrandPerformance();
        }
        if (filter === 'pipeline-local') {
            selectedPipelineStatus = selectedPipelineStatus === value ? '' : value;
            renderRequestPipeline();
        }
        if (filter === 'inspection-local') {
            selectedInspectionSeverity = selectedInspectionSeverity === value ? '' : value;
            renderInspectionRisk();
        }
        if (filter === 'month-detail') selectServiceMonth(value);
    });

    var trendResizeTimer = null;
    window.addEventListener('resize', function () {
        window.clearTimeout(trendResizeTimer);
        trendResizeTimer = window.setTimeout(function () {
            renderTrend();
            renderReportCharts();
        }, 120);
    }, { passive: true });
}());
