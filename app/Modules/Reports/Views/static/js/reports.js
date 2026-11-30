/**
 * TEKHAF ERP — Reports module engine (reports.js)
 * - Google Charts loaded once (corechart only, no Material charts)
 * - Each chart is drawn only when visible, and only when its width changed
 * - No MutationObserver, no polling, no self-triggered redraws
 */
(function (window, document, $) {
    'use strict';

    const DEFAULT_HEIGHT = 300;

    window.ReportManager = {
        isChartsLoaded: false,
        chartRegistry: new Map(), // id -> { drawFn, element, drawnWidth }
        chartColors: [],
        observer: null,

        init: function () {
            this.loadThemeTokens();
            this.setupObserver();
            this.setupVisibilityTriggers();
            this.initGoogleCharts();
            this.setupWindowResize();
            this.setupHtmxHooks();
            window.addEventListener('beforeprint', () => this.redrawVisibleCharts(true));
        },

        loadThemeTokens: function () {
            const styles = window.getComputedStyle(document.documentElement);
            const fallback = ['#1a56db', '#0e9f6e', '#d97706', '#7c3aed', '#0284c7', '#e02424', '#047481', '#64748b'];
            this.chartColors = fallback.map((fb, i) =>
                styles.getPropertyValue('--erp-chart-' + (i + 1)).trim() || fb
            );
        },

        getChartColor: function (index) {
            return this.chartColors[(index || 0) % this.chartColors.length];
        },

        // Load Google Charts exactly once using corechart package
        initGoogleCharts: function () {
            if (typeof google === 'undefined' || !google.charts) {
                console.error('[ReportManager] Google Charts loader not available');
                return;
            }
            google.charts.load('current', {
                packages: ['corechart'],
                language: document.documentElement.lang || 'en'
            });
            google.charts.setOnLoadCallback(() => {
                this.isChartsLoaded = true;
                this.redrawVisibleCharts(false);
            });
        },

        // Shared IntersectionObserver for scrolling/entering viewport
        setupObserver: function () {
            if (!('IntersectionObserver' in window)) return;
            this.observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.drawChart(entry.target.id, false);
                    }
                });
            }, { threshold: 0.01 });
        },

        // Visibility triggers for Bootstrap tabs and Alpine tabs / view toggles
        setupVisibilityTriggers: function () {
            const redraw = () => requestAnimationFrame(() => this.redrawVisibleCharts(false));
            document.addEventListener('shown.bs.tab', redraw); // Proformas / Sales tabs
            window.addEventListener('reports:redraw', redraw); // Alpine lead tabs + toggles
        },

        // Register chart callback and track element + drawnWidth
        registerChart: function (containerId, drawFn) {
            const container = document.getElementById(containerId);
            if (!container) return;

            const previous = this.chartRegistry.get(containerId);
            if (previous && previous.element !== container && this.observer) {
                this.observer.unobserve(previous.element);
            }

            // New or swapped element: reset drawnWidth to 0
            this.chartRegistry.set(containerId, {
                drawFn: drawFn,
                element: container,
                drawnWidth: 0
            });

            if (this.observer) {
                this.observer.observe(container);
            }

            this.drawChart(containerId, false);
        },

        isElementVisible: function (el) {
            return !!(el && el.isConnected && el.offsetWidth > 0);
        },

        // Draw chart only when connected, visible, and width changed (or forced)
        drawChart: function (containerId, force) {
            if (!this.isChartsLoaded) return;
            const item = this.chartRegistry.get(containerId);
            if (!item) return;

            // Element was replaced by HTMX: drop stale entry
            if (!item.element || !item.element.isConnected) {
                if (this.observer && item.element) {
                    this.observer.unobserve(item.element);
                }
                this.chartRegistry.delete(containerId);
                return;
            }

            if (!this.isElementVisible(item.element)) {
                return; // wait for visibility event
            }

            const width = item.element.offsetWidth;
            if (!force && item.drawnWidth === width) {
                return; // already drawn at this exact size
            }
            item.drawnWidth = width;

            try {
                console.debug('[ReportManager] draw ' + containerId + ' w=' + width);
                item.drawFn();
            } catch (e) {
                console.error('[ReportManager] Draw failed for ' + containerId + ':', e);
            }
        },

        redrawVisibleCharts: function (force) {
            Array.from(this.chartRegistry.keys()).forEach((id) => this.drawChart(id, !!force));
        },

        setupWindowResize: function () {
            let timer = null;
            window.addEventListener('resize', () => {
                clearTimeout(timer);
                timer = setTimeout(() => this.redrawVisibleCharts(false), 200);
            });
        },

        // HTMX settles swaps: redraw newly rendered charts
        setupHtmxHooks: function () {
            document.body.addEventListener('htmx:afterSettle', () => {
                this.redrawVisibleCharts(false);
            });
        },

        chartHeight: function (container) {
            return (container && container.clientHeight > 50) ? container.clientHeight : DEFAULT_HEIGHT;
        },

        // =====================================================================
        // Renderers (corechart only, animation: { startup: false })
        // =====================================================================

        renderHorizontalBar: function (containerId, rawData, labelKey, valueKey, seriesLabel, colorIndex) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const sorted = [...rawData].sort((a, b) =>
                    (parseFloat(b[valueKey]) || 0) - (parseFloat(a[valueKey]) || 0));

                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Category');
                dt.addColumn('number', seriesLabel || 'Count');
                sorted.forEach((it) => dt.addRow([(it[labelKey] || '').toString(), parseFloat(it[valueKey]) || 0]));

                new google.visualization.BarChart(container).draw(dt, {
                    height: this.chartHeight(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(colorIndex)],
                    chartArea: { left: 140, top: 10, width: '70%', height: '80%' },
                    hAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    vAxis: { textStyle: { fontSize: 12 } },
                    animation: { startup: false }
                });
            });
        },

        renderDonutChart: function (containerId, rawData, labelKey, valueKey, topN) {
            topN = topN || 7;
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const sorted = [...rawData].sort((a, b) =>
                    (parseFloat(b[valueKey]) || 0) - (parseFloat(a[valueKey]) || 0));

                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Category');
                dt.addColumn('number', 'Count');

                let otherSum = 0;
                sorted.forEach((it, i) => {
                    const v = parseFloat(it[valueKey]) || 0;
                    if (i < topN) dt.addRow([(it[labelKey] || '').toString(), v]);
                    else otherSum += v;
                });
                if (otherSum > 0) {
                    dt.addRow([(window.reportI18n && window.reportI18n.other) || 'Other', otherSum]);
                }

                new google.visualization.PieChart(container).draw(dt, {
                    height: this.chartHeight(container),
                    pieHole: 0.48,
                    chartArea: { width: '90%', height: '85%' },
                    colors: this.chartColors,
                    legend: { position: 'bottom', textStyle: { fontSize: 11 } },
                    pieSliceTextStyle: { fontSize: 11 }
                });
            });
        },

        renderStackedColumnChart: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const excluded = new Set(['status_year', 'status_month', 'count_status']);
                const agentKeys = Object.keys(rawData[0]).filter((k) => !excluded.has(k));
                if (!agentKeys.length) return this.showEmptyState(containerId);

                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Period');
                agentKeys.forEach((key) => {
                    const name = key === 'others'
                        ? ((window.reportI18n && window.reportI18n.other) || 'Others')
                        : key.replace(/([A-Z])/g, ' $1').replace(/^./, (s) => s.toUpperCase());
                    dt.addColumn('number', name);
                });

                const months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                rawData.forEach((row) => {
                    const m = parseInt(row.status_month, 10) || 1;
                    const r = [(months[m] || m) + ' ' + (row.status_year || '')];
                    agentKeys.forEach((k) => r.push(parseFloat(row[k]) || 0));
                    dt.addRow(r);
                });

                new google.visualization.ColumnChart(container).draw(dt, {
                    height: this.chartHeight(container),
                    isStacked: true,
                    colors: this.chartColors,
                    chartArea: { width: '85%', height: '70%' },
                    legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 11 } },
                    hAxis: { textStyle: { fontSize: 11 } },
                    vAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        // corechart LineChart with real Date objects and proper time axis
        renderLineTrendChart: function (containerId, rawDataJson, title, subtitle) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container || !rawDataJson) return;

                let arr;
                try {
                    arr = typeof rawDataJson === 'string' ? JSON.parse(rawDataJson) : rawDataJson;
                } catch (e) {
                    console.error('[ReportManager] Invalid JSON for trend chart:', e);
                    return;
                }

                // If only header row or empty, show empty state
                if (!Array.isArray(arr) || arr.length <= 1) {
                    return this.showEmptyState(containerId);
                }

                const header = arr[0];
                const dt = new google.visualization.DataTable();
                const isDate = /^\d{4}-\d{2}-\d{2}/.test(String(arr[1][0]));
                dt.addColumn(isDate ? 'date' : 'string', header[0]);
                dt.addColumn('number', header[1]);

                for (let i = 1; i < arr.length; i++) {
                    let x = arr[i][0];
                    if (isDate) {
                        const p = String(x).substring(0, 10).split('-');
                        x = new Date(+p[0], +p[1] - 1, +p[2]);
                    }
                    dt.addRow([x, parseFloat(arr[i][1]) || 0]);
                }

                new google.visualization.LineChart(container).draw(dt, {
                    height: this.chartHeight(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(0)],
                    lineWidth: 2,
                    pointSize: 3,
                    chartArea: { left: 70, top: 20, width: '88%', height: '70%' },
                    hAxis: { textStyle: { fontSize: 11 }, format: 'yyyy-MM-dd' },
                    vAxis: { minValue: 0, format: 'short', textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        // Escapes text safely to avoid raw HTML injection
        showEmptyState: function (containerId) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const i18n = window.reportI18n || {};
            const esc = (s) => $('<div>').text(s == null ? '' : s).html();
            container.innerHTML =
                '<div class="erp-empty-state">' +
                '<div class="erp-empty-state__title">' + esc(i18n.noData || 'No data available') + '</div>' +
                '<div class="erp-empty-state__message">' + esc(i18n.noDataDescription || 'There are no records for this period.') + '</div>' +
                '</div>';
        },

        // =====================================================================
        // DataTables 2 with strict escaping
        // =====================================================================

        initCustomerInterestsTable: function (tableSelector, customerData, canViewClient) {
            const tableEl = document.querySelector(tableSelector);
            if (!tableEl || typeof DataTable === 'undefined') return;

            const i18n = window.reportI18n || {};
            const esc = (s) => $('<div>').text(s == null ? '' : s).html();

            new DataTable(tableSelector, {
                data: customerData || [],
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                order: [[0, 'asc']],
                layout: {
                    topStart: { search: { placeholder: i18n.searchCustomerPlaceholder || 'Search...' } },
                    topEnd: 'pageLength',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                },
                language: {
                    search: '',
                    info: i18n.info || 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: i18n.infoEmpty || 'No entries available',
                    emptyTable: i18n.emptyTable || 'No customer interest records found'
                },
                columns: [
                    {
                        data: 'client_name',
                        title: i18n.clientName || 'Customer / Contact',
                        render: function (data, type, row) {
                            if (type !== 'display') return data || '';
                            if (canViewClient && row.view_url) {
                                return '<a href="' + esc(row.view_url) + '" class="text-decoration-none">' + esc(data) + '</a>';
                            }
                            return esc(data);
                        }
                    },
                    {
                        data: 'phone',
                        title: i18n.phone || 'Phone',
                        render: function (data, type) {
                            if (type !== 'display' || !data) return data || '—';
                            const clean = String(data).replace(/[^\d+]/g, '');
                            return '<a href="tel:' + clean + '" class="text-decoration-none">' + esc(data) + '</a>';
                        }
                    },
                    {
                        data: 'item_title',
                        title: i18n.itemTitle || 'Item Interest',
                        render: function (data) { return esc(data || '—'); }
                    },
                    {
                        data: 'quantity',
                        title: i18n.quantity || 'Qty',
                        className: 'text-end erp-tabular-nums',
                        render: function (data) { return data || 0; }
                    },
                    {
                        data: 'interest_level',
                        title: i18n.interestLevel || 'Interest Level',
                        render: function (data, type, row) {
                            const level = (data || '').toString().toLowerCase();
                            const name = row.interest_level_name || level;
                            let mod = 'low';
                            if (level === 'high' || level === '3') mod = 'high';
                            else if (level === 'medium' || level === '2') mod = 'medium';
                            return '<span class="erp-badge-level erp-badge-level--' + mod + '">' + esc(name) + '</span>';
                        }
                    },
                    {
                        data: 'region_short_title',
                        title: i18n.region || 'Region',
                        render: function (data) {
                            return '<span class="text-body-secondary small">' + esc(data || '—') + '</span>';
                        }
                    },
                    {
                        data: 'view_url',
                        title: i18n.action || 'Action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function (data) {
                            if (!canViewClient || !data) return '—';
                            return '<a href="' + esc(data) + '" class="btn btn-sm btn-outline-secondary py-0 px-2" title="' +
                                esc(i18n.view || 'View') + '"><i class="fas fa-eye fa-xs"></i></a>';
                        }
                    }
                ]
            });
        }
    };

    $(document).ready(function () {
        window.ReportManager.init();
    });

})(window, document, window.jQuery);
