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
        var rows = Array.isArray(data.trend) ? data.trend : [];
        if (!host) return;
        var width = Math.max(240, host.clientWidth || 760), height = 260, left = 42, right = 12, top = 16, bottom = 34;
        var chartWidth = width - left - right, chartHeight = height - top - bottom;
        var step = Math.max(1, Math.ceil(rows.length / 42));
        var samples = rows.filter(function (_, index) { return index % step === 0; });
        if (rows.length && samples[samples.length - 1] !== rows[rows.length - 1]) samples.push(rows[rows.length - 1]);
        var maximum = Math.max(4, ...rows.map(function (row) { return Math.max(Number(row.checks || 0), Number(row.requests || 0)); }));
        var svg = node('svg', { viewBox: '0 0 ' + width + ' ' + height, preserveAspectRatio: 'xMinYMin meet', role: 'img', 'aria-label': 'Daily tire checks and tire requests over the selected date range' });
        [0, .25, .5, .75, 1].forEach(function (fraction) {
            var y = top + chartHeight * fraction;
            svg.appendChild(node('line', { x1: left, x2: width - right, y1: y, y2: y, stroke: '#edf0f3', 'stroke-width': 1 }));
            var label = node('text', { x: left - 8, y: y + 3, fill: '#8a96a3', 'font-size': 10, 'text-anchor': 'end' });
            label.textContent = String(Math.round(maximum * (1 - fraction)));
            svg.appendChild(label);
        });

        var series = [
            { key: 'checks', color: colors[0], label: 'Daily checks' },
            { key: 'requests', color: colors[2], label: 'Tire requests' }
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
                var text = node('text', { x: x, y: height - 9, fill: '#8793a0', 'font-size': 10, 'text-anchor': index === 0 ? 'start' : (index === rows.length - 1 ? 'end' : 'middle') });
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

    function renderDonut() {
        var host = document.querySelector('[data-td-donut]');
        var legend = document.querySelector('[data-td-legend]');
        var rows = Array.isArray(data.statusBreakdown) ? data.statusBreakdown : [];
        if (!host || !legend) return;
        rows = rows.filter(function (row) { return Number(row.value) > 0; });
        var total = rows.reduce(function (sum, row) { return sum + Number(row.value); }, 0);
        var size = 210, center = size / 2, radius = 70, circumference = 2 * Math.PI * radius;
        var svg = node('svg', { viewBox: '0 0 ' + size + ' ' + size, role: 'img', 'aria-label': 'Tire lifecycle status distribution' });
        svg.appendChild(node('circle', { cx: center, cy: center, r: radius, fill: 'none', stroke: '#edf1f4', 'stroke-width': 24 }));
        var offset = 0;
        rows.forEach(function (row, index) {
            var fraction = total ? Number(row.value) / total : 0;
            var length = fraction * circumference;
            svg.appendChild(node('circle', { cx: center, cy: center, r: radius, fill: 'none', stroke: colors[index % colors.length], 'stroke-width': 24, 'stroke-dasharray': length + ' ' + (circumference - length), 'stroke-dashoffset': -offset, transform: 'rotate(-90 ' + center + ' ' + center + ')' }));
            offset += length;
        });
        var count = node('text', { x: center, y: center - 2, fill: '#253444', 'font-size': 27, 'font-weight': 650, 'text-anchor': 'middle' });
        count.textContent = number.format(total);
        svg.appendChild(count);
        var caption = node('text', { x: center, y: center + 18, fill: '#84909d', 'font-size': 10, 'text-anchor': 'middle' });
        caption.textContent = 'registered tires';
        svg.appendChild(caption);
        host.replaceChildren(svg);

        if (!rows.length) {
            legend.innerHTML = '<div class="td-empty">No tire records match these filters.</div>';
            return;
        }
        legend.replaceChildren.apply(legend, rows.map(function (row, index) {
            var item = document.createElement('div');
            item.className = 'td-legend-row';
            var dot = document.createElement('i'); dot.className = 'td-legend-dot'; dot.style.backgroundColor = colors[index % colors.length];
            var label = document.createElement('span'); label.textContent = String(row.label || 'Unknown').replace(/_/g, ' ');
            var value = document.createElement('strong'); value.textContent = number.format(Number(row.value));
            item.append(dot, label, value);
            return item;
        }));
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
            activity[row.date] = { checks: Number(row.checks || 0), requests: Number(row.requests || 0) };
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
            var count = activity[key] || { checks: 0, requests: 0 };
            var total = count.checks + count.requests;
            var tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'td-calendar-day' + (key === selectedCalendarDay ? ' is-selected' : '');
            tile.dataset.date = key;
            tile.dataset.level = total === 0 ? '0' : (total <= 2 ? '1' : (total <= 5 ? '2' : '3'));
            tile.setAttribute('aria-label', key + ': ' + count.checks + ' checks, ' + count.requests + ' requests');
            var dayNumber = document.createElement('span'); dayNumber.className = 'td-calendar-day-number'; dayNumber.textContent = String(day.getDate());
            var metrics = document.createElement('span'); metrics.className = 'td-calendar-day-counts';
            if (count.checks) { var checkCount = document.createElement('span'); checkCount.textContent = number.format(count.checks) + ' checks'; metrics.appendChild(checkCount); }
            if (count.requests) { var requestCount = document.createElement('span'); requestCount.textContent = number.format(count.requests) + ' requests'; metrics.appendChild(requestCount); }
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
            var note = document.createElement('div'); note.className = 'td-stat-note'; note.textContent = 'Current filtered fleet';
            card.append(label, value, note); return card;
        }));
    }

    function tireLink(hash, label) {
        var text = escapeHtml(label || 'Tire');
        if (!data.canViewTires || !hash) return text;
        var href = root.dataset.tdTireShowBase + '/' + encodeURIComponent(String(hash));
        return '<a href="' + escapeHtml(href) + '">' + text + '</a>';
    }

    function renderLeaders() {
        var host = document.querySelector('[data-td-leaders-content]');
        var count = document.querySelector('[data-td-leaders-count]');
        var status = document.querySelector('[data-td-leaders-status]');
        var rows = Array.isArray(data.leaders) ? data.leaders : [];
        if (count) count.textContent = number.format(rows.length) + ' tires';
        if (status) status.textContent = (data.filters && data.filters.status) ? statusLabel(data.filters.status) : 'All statuses';
        if (!host) return;
        if (!rows.length) { host.innerHTML = '<div class="td-empty">No tire records match these filters.</div>'; return; }
        var html = '<div class="td-table-wrap"><table class="td-table"><thead><tr><th>Rank / serial</th><th>Brand &amp; size</th><th>Vehicle</th><th>Lifetime km</th><th>Latest tread</th><th>Status</th></tr></thead><tbody>';
        rows.forEach(function (tire, index) {
            var lifecycle = String(tire.lifecycle_status || '');
            var tone = lifecycle === 'IN_USE' ? 'is-green' : (['UNDER_REPAIR', 'SCRAP', 'LOST'].indexOf(lifecycle) >= 0 ? 'is-red' : '');
            var size = [tire.tire_size || '', tire.ply_rating || ''].filter(Boolean).join(' ');
            var tread = tire.latest_tread_depth == null ? '—' : number.format(Number(tire.latest_tread_depth)) + ' mm';
            html += '<tr><td><span class="td-primary">' + tireLink(tire.tire_hash, tire.serial_no) + '</span><span class="td-sub">#' + (index + 1) + ' · ' + escapeHtml(statusLabel(tire.condition_status)) + '</span></td>'
                + '<td>' + escapeHtml(tire.brand_name || '—') + '<span class="td-sub">' + escapeHtml(size) + '</span></td>'
                + '<td>' + escapeHtml(tire.plate_number || 'Store') + '</td>'
                + '<td><strong>' + number.format(Number(tire.total_life_km || 0)) + '</strong><span class="td-sub">km</span></td>'
                + '<td>' + escapeHtml(tread) + '</td><td><span class="td-badge ' + tone + '">' + escapeHtml(statusLabel(lifecycle)) + '</span></td></tr>';
        });
        host.innerHTML = html + '</tbody></table></div>';
    }

    var ledgerState = { page: 0, total: 0, hasMore: true, loaded: 0, loading: false, request: null, observer: null };

    function renderLedger() {
        var host = document.querySelector('[data-td-ledger-content]');
        var count = document.querySelector('[data-td-ledger-count]');
        if (host) host.innerHTML = '<div class="td-ledger-loading">Loading tire activity…</div>';
        if (count) count.textContent = 'Loading…';
    }

    function ledgerRowMarkup(event) {
        var detail = [event.field_changed || '', event.old_value || ''].join(' ').trim();
        if (event.new_value) detail += (detail ? ' → ' : '') + String(event.new_value);
        if (!detail) detail = String(event.comment || '—');
        var actor = [event.first_name || '', event.last_name || ''].join(' ').trim() || event.username || 'System';
        return '<tr><td><span class="td-primary">' + escapeHtml(statusLabel(event.action || 'Activity')) + '</span><span class="td-sub td-ledger-detail" title="' + escapeHtml(detail) + '">' + escapeHtml(detail) + '</span></td>'
            + '<td>' + tireLink(event.tire_hash, event.serial_no || 'Tire') + '<span class="td-sub">' + escapeHtml(event.brand_name || '') + '</span></td>'
            + '<td>' + escapeHtml(actor) + '</td><td>' + dateTimeMarkup(event.event_at) + '</td></tr>';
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
            ledgerState.hasMore = true;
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
                        host.innerHTML = '<div class="td-empty">No tire activity matches these filters.</div>';
                    } else {
                        host.innerHTML = '<div class="td-table-wrap"><table class="td-table"><thead><tr><th>Event</th><th>Tire</th><th>Changed by</th><th>When</th></tr></thead><tbody data-td-ledger-rows></tbody></table></div><div class="td-ledger-sentinel" data-td-ledger-sentinel></div>';
                    }
                }
                var body = host.querySelector('[data-td-ledger-rows]');
                if (body && items.length) body.insertAdjacentHTML('beforeend', items.map(ledgerRowMarkup).join(''));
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
        ['search', 'vehicle_id', 'brand_id', 'status', 'date_from', 'date_to', 'calendar_year'].forEach(function (name) {
            var input = filterForm.elements.namedItem(name);
            if (input && filters[name] !== undefined) input.value = String(filters[name]);
        });
        var yearSelect = document.getElementById('td-calendar-year');
        if (yearSelect && filters.calendar_year !== undefined) yearSelect.value = String(filters.calendar_year);
    }

    function renderDashboard() {
        selectedCalendarDay = null;
        syncFilters();
        var ledgerFrom = document.querySelector('[data-td-ledger-from]');
        var ledgerTo = document.querySelector('[data-td-ledger-to]');
        if (ledgerFrom && data.filters) ledgerFrom.value = String(data.filters.date_from || '');
        if (ledgerTo && data.filters) ledgerTo.value = String(data.filters.date_to || '');
        renderStats();
        renderTrend();
        renderDonut();
        renderCalendar();
        renderHeatmap();
        renderLeaders();
        renderLedger();
        dayDetailPlaceholder();
        updateFilterCount();
        var label = rangeLabel();
        var rangeNode = document.querySelector('[data-td-range-label]');
        var chartRange = document.querySelector('[data-td-chart-range]');
        if (rangeNode) rangeNode.textContent = 'Showing ' + label;
        if (chartRange) chartRange.textContent = label;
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
            });
    }

    function currentFilters() {
        return new URLSearchParams(new FormData(filterForm));
    }

    function updateFilterCount() {
        var badge = document.querySelector('[data-td-filter-count]');
        if (!badge || !filterForm) return;
        var params = currentFilters();
        var count = ['search', 'status'].filter(function (key) { return String(params.get(key) || '').trim() !== ''; }).length;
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

    renderDashboard();
    window.requestAnimationFrame(function () {
        root.classList.remove('is-loading');
        root.setAttribute('aria-busy', 'false');
        renderTrend();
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
            filterForm.elements.namedItem('vehicle_id').value = '0';
            filterForm.elements.namedItem('brand_id').value = '0';
            filterForm.elements.namedItem('status').value = '';
            filterForm.elements.namedItem('date_from').value = '';
            filterForm.elements.namedItem('date_to').value = '';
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
    }

    var trendResizeTimer = null;
    window.addEventListener('resize', function () {
        window.clearTimeout(trendResizeTimer);
        trendResizeTimer = window.setTimeout(renderTrend, 120);
    }, { passive: true });
}());
