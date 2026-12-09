/**
 * TEKHAF ERP — Reports module engine (reports.js)
 * - Google Charts loaded once with core and organization-chart packages
 * - Material charts for Line, Horizontal Bar, and Stacked Column (with Classic fallback)
 * - Classic PieChart for Donut/Pie (no Material pie exists)
 * - Each chart is drawn only when visible and width changed
 * - Filter bar (Flatpickr range + presets + Tom Select) + HTMX fragment lifecycle
 * - No MutationObserver, no polling, no self-triggered redraw loops
 */
(function (window, document, $) {
    'use strict';

    const DEFAULT_HEIGHT = 300;

    function formatYmd(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + day;
    }

    function getPresetRange(key) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let from = new Date(today);
        let to = new Date(today);

        switch (key) {
            case 'last_7':
                from.setDate(today.getDate() - 6);
                break;
            case 'last_30':
                from.setDate(today.getDate() - 29);
                break;
            case 'last_90':
                from.setDate(today.getDate() - 89);
                break;
            case 'this_month':
                from = new Date(today.getFullYear(), today.getMonth(), 1);
                break;
            case 'last_month':
                from = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                to = new Date(today.getFullYear(), today.getMonth(), 0);
                break;
            case 'this_year':
                from = new Date(today.getFullYear(), 0, 1);
                break;
            default:
                return null;
        }
        return { from: formatYmd(from), to: formatYmd(to) };
    }

    function detectPreset(fromStr, toStr) {
        const keys = ['last_7', 'last_30', 'last_90', 'this_month', 'last_month', 'this_year'];
        for (let i = 0; i < keys.length; i++) {
            const r = getPresetRange(keys[i]);
            if (r && r.from === fromStr && r.to === toStr) {
                return keys[i];
            }
        }
        return 'custom';
    }

    window.ReportManager = {
        isChartsLoaded: false,
        chartRegistry: new Map(), // id -> { drawFn, element, drawnWidth }
        employeeRenderChartOnly: null,
        employeeOrgChartZoom: 1,
        employeeOrgChartState: null,
        chartColors: [],
        observer: null,
        dataTableInstance: null,
        flatpickrInstance: null,
        tomSelectInstance: null,
        proformaStale: false,
        salesStale: true, // sales tab loads lazily on first click
        inFlightCount: 0,

        init: function () {
            this.loadThemeTokens();
            this.setupObserver();
            this.setupVisibilityTriggers();
            this.initGoogleCharts();
            this.setupWindowResize();
            this.setupHtmxHooks();
            this.initFilterBar();

            if (window.reportData) {
                const canViewClient = !!(window.reportFilterConfig && window.reportFilterConfig.canViewClient);
                this.renderLeadsSection(window.reportData, canViewClient);
            }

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

        // Load Google Charts exactly once for all report chart types.
        initGoogleCharts: function () {
            if (typeof google === 'undefined' || !google.charts) {
                console.error('[ReportManager] Google Charts loader not available');
                return;
            }
            google.charts.load('current', {
                packages: ['corechart', 'bar', 'line', 'orgchart'],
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
            document.addEventListener('shown.bs.tab', (e) => {
                const targetId = e.target && e.target.id;
                if (targetId === 'sales-tab' && this.salesStale && window.htmx) {
                    this.salesStale = false;
                    window.htmx.trigger(document.body, 'reports:loadSales');
                } else if (targetId === 'proforma-tab' && this.proformaStale && window.htmx) {
                    this.proformaStale = false;
                    window.htmx.trigger(document.body, 'reports:reloadProforma');
                }
                redraw();
            });
            window.addEventListener('reports:redraw', redraw);
        },

        // Register chart callback and track element + drawnWidth
        registerChart: function (containerId, drawFn) {
            if (this.employeeRenderChartOnly && containerId !== this.employeeRenderChartOnly) return;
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

        // HTMX settles swaps, disables interactive triggers in-flight (never form inputs), and handles errors
        setupHtmxHooks: function () {
            const setFilterLoading = (loading) => {
                const form = document.getElementById('reportsFilterForm');
                if (!form) return;
                form.classList.toggle('reports-filter--loading', loading);
                form.setAttribute('aria-busy', loading ? 'true' : 'false');
                ['reportsPresetSelect', 'reportsFilterReset', 'reportsRefreshBtn'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.disabled = loading;
                });
            };

            document.body.addEventListener('htmx:beforeRequest', (e) => {
                const elt = e.detail && e.detail.elt;
                if (!elt) return;
                if (elt.id === 'reportsFilterForm' || elt.id === 'proforma-tab' || elt.id === 'sales-tab') {
                    this.inFlightCount++;
                    setFilterLoading(true);
                }
            });

            document.body.addEventListener('htmx:afterRequest', (e) => {
                const elt = e.detail && e.detail.elt;
                if (!elt) return;
                if (elt.id === 'reportsFilterForm' || elt.id === 'proforma-tab' || elt.id === 'sales-tab') {
                    this.inFlightCount = Math.max(0, this.inFlightCount - 1);
                    if (this.inFlightCount === 0) {
                        setFilterLoading(false);
                    }
                }
            });

            document.body.addEventListener('htmx:afterSettle', () => {
                this.verifyFragmentRanges();
                this.redrawVisibleCharts(false);
            });

            document.body.addEventListener('htmx:responseError', (e) => {
                const target = e.detail && e.detail.target;
                const elt = e.detail && e.detail.elt;
                if (!target) return;
                const retryMap = {
                    leadsReportSection: () => elt && window.htmx.trigger(elt, 'reports:applyFilter'),
                    proforma: () => window.htmx.trigger(document.body, 'reports:reloadProforma'),
                    sales: () => window.htmx.trigger(document.body, 'reports:loadSales'),
                    headlineStripSection: () => window.htmx.trigger(document.body, 'reports:reloadHeadline'),
                    trend12Section: () => window.htmx.trigger(document.body, 'reports:reloadTrend12'),
                    attentionHealthSection: () => window.htmx.trigger(document.body, 'reports:reloadAttention'),
                    salesMixSection: () => window.htmx.trigger(document.body, 'reports:reloadSalesMix'),
                    topPerformersSection: () => window.htmx.trigger(document.body, 'reports:reloadTopPerformers'),
                    compactLeadsSection: () => window.htmx.trigger(document.body, 'reports:reloadCompactLeads')
                };
                if (!retryMap[target.id]) return;

                const i18n = window.reportI18n || {};
                const esc = (s) => $('<div>').text(s == null ? '' : s).html();
                target.innerHTML =
                    '<div class="erp-empty-state" role="alert">' +
                    '<div class="erp-empty-state__title">' + esc(i18n.requestFailed || 'Could not refresh report data. Please try again.') + '</div>' +
                    '<div class="mt-3"><button type="button" class="btn btn-sm btn-outline-secondary reports-retry-btn">' +
                    esc(i18n.retry || 'Retry') + '</button></div></div>';

                const retryBtn = target.querySelector('.reports-retry-btn');
                if (retryBtn && window.htmx) {
                    retryBtn.addEventListener('click', retryMap[target.id]);
                }
            });
        },

        // =====================================================================
        // Filter Bar: Flatpickr Range + Presets + Tom Select
        // =====================================================================

        initFilterBar: function () {
            const form = document.getElementById('reportsFilterForm');
            const dateInput = document.getElementById('reportsDateRangeInput');
            const dateFromEl = document.getElementById('reportsDateFrom');
            const dateToEl = document.getElementById('reportsDateTo');
            const presetEl = document.getElementById('reportsPresetSelect');
            const usersEl = document.getElementById('reportsUsersSelect');
            const resetBtn = document.getElementById('reportsFilterReset');
            const refreshBtn = document.getElementById('reportsRefreshBtn');

            if (!form || !dateInput || !dateFromEl || !dateToEl) return;

            const i18n = window.reportI18n || {};
            const docLang = (document.documentElement.lang || 'en').split('-')[0].toLowerCase();

            // Sync initial preset dropdown
            if (presetEl) {
                presetEl.value = detectPreset(dateFromEl.value, dateToEl.value);
            }

            // Destroy prior Flatpickr instance if any
            if (dateInput._flatpickr) {
                dateInput._flatpickr.destroy();
            }

            if (typeof window.flatpickr === 'function') {
                const fpLocale = (window.flatpickr.l10ns && window.flatpickr.l10ns[docLang]) ? docLang : 'default';
                this.flatpickrInstance = window.flatpickr(dateInput, {
                    mode: 'range',
                    dateFormat: 'Y-m-d',
                    altInput: true,
                    altFormat: 'M j, Y',
                    maxDate: 'today',
                    allowInput: false,
                    conjunction: i18n.dateRangeConjunction || ' to ',
                    locale: fpLocale,
                    defaultDate: [dateFromEl.value, dateToEl.value],
                    onClose: (selectedDates) => {
                        if (selectedDates.length === 2) {
                            const newFrom = formatYmd(selectedDates[0]);
                            const newTo = formatYmd(selectedDates[1]);
                            if (newFrom !== dateFromEl.value || newTo !== dateToEl.value) {
                                dateFromEl.value = newFrom;
                                dateToEl.value = newTo;
                                if (presetEl) {
                                    presetEl.value = detectPreset(newFrom, newTo);
                                }
                                this.applyFilter();
                            }
                        }
                    }
                });
            }

            if (presetEl) {
                presetEl.addEventListener('change', () => {
                    const range = getPresetRange(presetEl.value);
                    if (!range) return;
                    dateFromEl.value = range.from;
                    dateToEl.value = range.to;
                    if (this.flatpickrInstance) {
                        this.flatpickrInstance.setDate([range.from, range.to], false);
                    }
                    this.applyFilter();
                });
            }

            // Initialize Tom Select for Sales Engineers (destroy prior if any)
            if (usersEl) {
                if (usersEl.tomselect) {
                    usersEl.tomselect.destroy();
                }
                let userTimer = null;
                const triggerUsersChange = () => {
                    clearTimeout(userTimer);
                    userTimer = setTimeout(() => this.applyFilter(), 300);
                };

                if (typeof window.TomSelect === 'function') {
                    this.tomSelectInstance = new window.TomSelect(usersEl, {
                        plugins: ['remove_button'],
                        dropdownParent: 'body',
                        placeholder: i18n.allSalesEngineers || 'All sales engineers',
                        maxOptions: null,
                        onChange: triggerUsersChange
                    });
                } else {
                    usersEl.addEventListener('change', triggerUsersChange);
                }
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', () => {
                    const def = getPresetRange('this_month');
                    dateFromEl.value = def.from;
                    dateToEl.value = def.to;
                    if (presetEl) presetEl.value = 'this_month';
                    if (this.flatpickrInstance) {
                        this.flatpickrInstance.setDate([def.from, def.to], false);
                    }
                    if (this.tomSelectInstance) {
                        this.tomSelectInstance.clear(true);
                    } else if (usersEl) {
                        Array.from(usersEl.options).forEach((o) => { o.selected = false; });
                    }
                    this.applyFilter();
                });
            }

            if (refreshBtn) {
                refreshBtn.addEventListener('click', () => this.applyFilter());
            }

            const exportBtn = document.getElementById('reportsExportBtn');
            if (exportBtn) {
                exportBtn.addEventListener('click', () => {
                    const span = exportBtn.querySelector('span');
                    if (span && i18n.exporting) {
                        span.textContent = i18n.exporting;
                        setTimeout(() => {
                            span.textContent = i18n.exportExcel || 'Export to Excel';
                        }, 2500);
                    }
                });
            }
        },

        applyFilter: function () {
            const form = document.getElementById('reportsFilterForm');
            if (!form || !window.htmx) return;

            const cfg = window.reportFilterConfig || {};
            if (cfg.pageMode === 'leads') {
                window.htmx.trigger(form, 'reports:applyFilter');
                return;
            }

            // Build query string from active form values for URL sync and Excel export link
            const params = new URLSearchParams(new FormData(form));
            const qs = params.toString();

            if (cfg.snapshotUrl && window.history && window.history.replaceState) {
                window.history.replaceState(null, '', cfg.snapshotUrl + (qs ? '?' + qs : ''));
            }

            const exportBtn = document.getElementById('reportsExportBtn');
            if (exportBtn) {
                const base = exportBtn.getAttribute('data-base-url');
                if (base) exportBtn.setAttribute('href', base + (qs ? '?' + qs : ''));
            }

            const summaryEl = document.getElementById('reportsFilterMetaSummary');
            const fromEl = document.getElementById('reportsDateFrom');
            const toEl = document.getElementById('reportsDateTo');
            if (summaryEl && fromEl && toEl) {
                summaryEl.textContent = fromEl.value + ' – ' + toEl.value;
            }

            window.htmx.trigger(document.body, 'reports:reloadHeadline');
            window.htmx.trigger(document.body, 'reports:reloadTrend12');
            window.htmx.trigger(document.body, 'reports:reloadAttention');
            window.htmx.trigger(document.body, 'reports:reloadSalesMix');
            window.htmx.trigger(document.body, 'reports:reloadTopPerformers');
            window.htmx.trigger(document.body, 'reports:reloadCompactLeads');

            const proformaTab = document.getElementById('proforma-tab');
            const salesTab = document.getElementById('sales-tab');

            if (proformaTab && proformaTab.classList.contains('active')) {
                this.proformaStale = false;
                window.htmx.trigger(document.body, 'reports:reloadProforma');
            } else {
                this.proformaStale = true;
            }

            if (salesTab && salesTab.classList.contains('active')) {
                this.salesStale = false;
                window.htmx.trigger(document.body, 'reports:loadSales');
            } else {
                this.salesStale = true;
            }
        },

        /**
         * Registers all Section 2 charts and initializes Section 3 DataTable.
         */
        renderLeadsSection: function (data, canViewClient) {
            if (!data) return;
            const i18n = window.reportI18n || {};
            const customersLabel = i18n.customers || 'Customers';
            const interestsLabel = i18n.interests || 'Interests';

            this.renderHorizontalBar('chart_leads_by_region_overview', data.clientsByRegion, 'region_name', 'client_count', customersLabel, 0);
            this.renderHorizontalBar('chart_leads_by_agent_overview', data.clientsBySalesAgent, 'agent_full_name', 'client_count', customersLabel, 1);
            this.renderHorizontalBar('chart_top_tractors_overview', data.topTractors, 'item_name', 'count_interest', interestsLabel, 2);
            this.renderHorizontalBar('chart_top_implements_overview', data.topImplements, 'item_name', 'count_interest', interestsLabel, 3);
            this.renderStackedColumnChart('chart_agent_followups_overview', data.agentFollowUps);

            this.renderHorizontalBar('chart_leads_by_region_bar_tab', data.clientsByRegion, 'region_name', 'client_count', customersLabel, 0);
            this.renderDonutChart('chart_leads_by_region_donut_tab', data.clientsByRegion, 'region_name', 'client_count', 7);
            this.renderHorizontalBar('chart_leads_by_agent_bar_tab', data.clientsBySalesAgent, 'agent_full_name', 'client_count', customersLabel, 1);
            this.renderDonutChart('chart_leads_by_agent_donut_tab', data.clientsBySalesAgent, 'agent_full_name', 'client_count', 7);
            this.renderHorizontalBar('chart_top_tractors_tab', data.topTractors, 'item_name', 'count_interest', interestsLabel, 2);
            this.renderHorizontalBar('chart_top_implements_tab', data.topImplements, 'item_name', 'count_interest', interestsLabel, 3);

            this.initCustomerInterestsTable('#customerInterestsDatatable', data.customerInterests, !!canViewClient);
        },

        verifyFragmentRanges: function () {
            const fromEl = document.getElementById('reportsDateFrom');
            const toEl = document.getElementById('reportsDateTo');
            if (!fromEl || !toEl) return;

            const expectedFrom = fromEl.value;
            const expectedTo = toEl.value;

            ['proforma', 'sales', 'leadsReportSection', 'headlineStripSection', 'salesMixSection', 'topPerformersSection', 'compactLeadsSection'].forEach((paneId) => {
                const pane = document.getElementById(paneId);
                if (!pane) return;
                const marker = pane.querySelector('[data-date-from][data-date-to]');
                if (!marker) return;

                const actualFrom = marker.getAttribute('data-date-from');
                const actualTo = marker.getAttribute('data-date-to');
                if (actualFrom !== expectedFrom || actualTo !== expectedTo) {
                    console.warn('[ReportManager] Filter range mismatch in #' + paneId, {
                        expected: { from: expectedFrom, to: expectedTo },
                        actual: { from: actualFrom, to: actualTo }
                    });
                }
            });
        },

        chartHeight: function (container) {
            return (container && container.clientHeight > 50) ? container.clientHeight : DEFAULT_HEIGHT;
        },

        chartWidth: function (container) {
            return (container && container.offsetWidth > 0) ? container.offsetWidth : 400;
        },

        employeeCategoryAxisLayout: function (labels, container, fontSize) {
            const chartWidth = this.chartWidth(container);
            const canvas = document.createElement('canvas');
            const context = canvas.getContext && canvas.getContext('2d');
            let maxLabelWidth = 0;

            if (context) {
                context.font = (fontSize || 11) + 'px Arial';
                (labels || []).forEach((label) => {
                    maxLabelWidth = Math.max(maxLabelWidth, context.measureText(String(label || '')).width);
                });
            } else {
                maxLabelWidth = Math.max(0, ...(labels || []).map((label) => String(label || '').length * (fontSize || 11) * 0.58));
            }

            const maxLeft = Math.max(110, Math.min(420, Math.floor(chartWidth * 0.45)));
            const left = Math.min(maxLeft, Math.max(130, Math.ceil(maxLabelWidth + 28)));
            const width = Math.max(44, Math.floor(((chartWidth - left - 24) / chartWidth) * 100));

            return { left, width: width + '%' };
        },

        // =====================================================================
        // Renderers: Material with Classic Fallback
        // =====================================================================

        render12MonthTrend: function (containerId, rows) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rows || !rows.length) return this.showEmptyState(containerId);

                const i18n = window.reportI18n || {};
                const dt = new google.visualization.DataTable();
                dt.addColumn('string', i18n.date || 'Month');
                dt.addColumn('number', i18n.proformas || 'Proformas');
                dt.addColumn('number', i18n.sales || 'Sales');

                rows.forEach((r) => {
                    dt.addRow([
                        String(r.label || r.ym || ''),
                        parseFloat(r.proforma_total) || 0,
                        parseFloat(r.sales_total) || 0
                    ]);
                });

                const h = this.chartHeight(container);
                const w = this.chartWidth(container);
                const colors = [this.getChartColor(0), this.getChartColor(1)];

                try {
                    if (google.charts && google.charts.Bar) {
                        const materialOptions = {
                            bars: 'vertical',
                            height: h,
                            width: w,
                            legend: { position: 'top' },
                            colors: colors,
                            vAxis: { format: 'short' }
                        };
                        new google.charts.Bar(container).draw(dt, google.charts.Bar.convertOptions(materialOptions));
                        return;
                    }
                    throw new Error('google.charts.Bar is not available');
                } catch (e) {
                    console.error('[ReportManager] Material 12M Bar failed for ' + containerId + ', falling back:', e);
                    new google.visualization.ColumnChart(container).draw(dt, {
                        height: h,
                        width: w,
                        legend: { position: 'top' },
                        colors: colors,
                        vAxis: { minValue: 0, format: 'short' },
                        animation: { startup: false }
                    });
                }
            });
        },

        renderHorizontalBar: function (containerId, rawData, labelKey, valueKey, seriesLabel, colorIndex, onSelect) {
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

                const h = this.chartHeight(container);
                const w = this.chartWidth(container);
                const primaryColor = this.getChartColor(colorIndex);
                const listenForSelection = (chart) => {
                    if (typeof onSelect !== 'function' || !google.visualization.events) return;
                    google.visualization.events.addListener(chart, 'select', () => {
                        const selection = chart.getSelection();
                        if (selection.length && Number.isInteger(selection[0].row)) {
                            onSelect(sorted[selection[0].row]);
                        }
                    });
                };

                try {
                    if (google.charts && google.charts.Bar) {
                        const materialOptions = {
                            bars: 'horizontal',
                            height: h,
                            width: w,
                            legend: { position: 'none' },
                            colors: [primaryColor],
                            bar: { groupWidth: '70%' },
                            axes: {
                                x: { 0: { side: 'bottom', label: '' } }
                            }
                        };
                        const chart = new google.charts.Bar(container);
                        listenForSelection(chart);
                        chart.draw(dt, google.charts.Bar.convertOptions(materialOptions));
                        return;
                    }
                    throw new Error('google.charts.Bar is not available');
                } catch (e) {
                    console.error('[ReportManager] Material Bar failed for ' + containerId + ', falling back to Classic:', e);
                    try {
                        const chart = new google.visualization.BarChart(container);
                        listenForSelection(chart);
                        chart.draw(dt, {
                            height: h,
                            width: w,
                            legend: { position: 'none' },
                            colors: [primaryColor],
                            chartArea: { left: 140, top: 10, width: '70%', height: '80%' },
                            hAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                            vAxis: { textStyle: { fontSize: 12 } },
                            animation: { startup: false }
                        });
                    } catch (classicErr) {
                        console.error('[ReportManager] Classic BarChart fallback also failed for ' + containerId + ':', classicErr);
                    }
                }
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
                        : key.replace(/([a-z])([A-Z])/g, '$1 $2').toLowerCase().replace(/\b\w/g, (s) => s.toUpperCase());
                    dt.addColumn('number', name);
                });

                const months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                rawData.forEach((row) => {
                    const m = parseInt(row.status_month, 10) || 1;
                    const r = [(months[m] || m) + ' ' + (row.status_year || '')];
                    agentKeys.forEach((k) => r.push(parseFloat(row[k]) || 0));
                    dt.addRow(r);
                });

                const h = this.chartHeight(container);
                const w = this.chartWidth(container);

                try {
                    if (google.charts && google.charts.Bar) {
                        const materialOptions = {
                            isStacked: true,
                            bars: 'vertical',
                            height: h,
                            width: w,
                            legend: { position: 'top', maxLines: 2 },
                            colors: this.chartColors
                        };
                        const chart = new google.charts.Bar(container);
                        chart.draw(dt, google.charts.Bar.convertOptions(materialOptions));
                        return;
                    }
                    throw new Error('google.charts.Bar is not available');
                } catch (e) {
                    console.error('[ReportManager] Material Stacked Bar failed for ' + containerId + ', falling back to Classic:', e);
                    try {
                        new google.visualization.ColumnChart(container).draw(dt, {
                            height: h,
                            width: w,
                            isStacked: true,
                            colors: this.chartColors,
                            chartArea: { width: '85%', height: '70%' },
                            legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 11 } },
                            hAxis: { textStyle: { fontSize: 11 } },
                            vAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                            animation: { startup: false }
                        });
                    } catch (classicErr) {
                        console.error('[ReportManager] Classic ColumnChart fallback also failed for ' + containerId + ':', classicErr);
                    }
                }
            });
        },

        renderLineTrendChart: function (containerId, rawDataJson, title, subtitle, onSelect) {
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

                const h = this.chartHeight(container);
                const w = this.chartWidth(container);
                const primaryColor = this.getChartColor(0);
                const listenForSelection = (chart) => {
                    if (typeof onSelect !== 'function' || !google.visualization.events) return;
                    google.visualization.events.addListener(chart, 'select', () => {
                        const selection = chart.getSelection();
                        if (selection.length && Number.isInteger(selection[0].row)) {
                            const selectedRow = arr[selection[0].row + 1];
                            if (selectedRow) onSelect(String(selectedRow[0] || ''));
                        }
                    });
                };

                try {
                    if (google.charts && google.charts.Line) {
                        const materialOptions = {
                            height: h,
                            width: w,
                            legend: { position: 'none' },
                            colors: [primaryColor],
                            vAxis: { format: 'short' }
                        };
                        const chart = new google.charts.Line(container);
                        listenForSelection(chart);
                        chart.draw(dt, google.charts.Line.convertOptions(materialOptions));
                        return;
                    }
                    throw new Error('google.charts.Line is not available');
                } catch (e) {
                    console.error('[ReportManager] Material Line failed for ' + containerId + ', falling back to Classic:', e);
                    try {
                        const chart = new google.visualization.LineChart(container);
                        listenForSelection(chart);
                        chart.draw(dt, {
                            height: h,
                            width: w,
                            legend: { position: 'none' },
                            colors: [primaryColor],
                            lineWidth: 2,
                            pointSize: 3,
                            chartArea: { left: 70, top: 20, width: '88%', height: '70%' },
                            hAxis: { textStyle: { fontSize: 11 }, format: 'yyyy-MM-dd' },
                            vAxis: { minValue: 0, format: 'short', textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                            animation: { startup: false }
                        });
                    } catch (classicErr) {
                        console.error('[ReportManager] Classic LineChart fallback also failed for ' + containerId + ':', classicErr);
                    }
                }
            });
        },

        /**
         * Registers the workforce charts used on the Employee Report page.
         */
        renderEmployeeReport: function (data, onlyChartId) {
            if (!data) return;

            const previousChartFilter = this.employeeRenderChartOnly;
            this.employeeRenderChartOnly = onlyChartId || null;
            const labels = window.employeeReportLabels || {};
            const trend = [[labels.month || 'Month', labels.employees || 'Employees']];
            (data.headcountTrend || []).forEach((row) => {
                trend.push([String(row.label || ''), parseInt(row.count, 10) || 0]);
            });

            this.renderLineTrendChart('employee_headcount_trend', trend, null, null);
            this.renderHorizontalBar('employee_headcount_department', data.departmentData, 'label', 'count', labels.employees || 'Employees', 0);
            this.renderHorizontalBar('employee_headcount_branch', data.branchData, 'label', 'count', labels.employees || 'Employees', 1);
            this.renderEmployeeCategoryChart('employee_headcount_status', data.statusData, 0.5);
            this.renderHorizontalBar('employee_headcount_grade', data.gradeData, 'label', 'count', labels.employees || 'Employees', 2);
            this.renderEmployeeCategoryChart('employee_gender_distribution', data.genderData, 0.5);
            this.renderEmployeeGenderByDepartment('employee_gender_department', data.genderDepartmentData || []);
            this.renderEmployeeCategoryChart('employee_marital_status', data.maritalData, 0);
            this.renderEmployeeCategoryChart('employee_nationality', data.nationalityData, 0);
            this.renderEmployeeHistogram('employee_age_distribution', data.ageData || []);
            this.renderEmployeeAgeGenderPyramid('employee_age_gender_pyramid', data.ageGenderData || []);
            this.renderEmployeeMonthlyHireChart('employee_hire_rate_month', data.hireRateMonthlyData || []);
            this.renderEmployeeHireTerminationChart('employee_hire_termination_net', data.hireTerminationData || []);
            this.renderEmployeeStackedHireChart('employee_hires_department_branch', data.hiresDepartmentBranchData || []);
            this.renderEmployeeProbationPipeline('employee_probation_pipeline', data.probationPipelineData || []);
            this.renderEmployeeCategoryChart('employee_probation_outcome', data.probationOutcomeData || [], 0.58);
            this.renderHorizontalBar(
                'employee_probation_days_remaining',
                (data.probationDaysRemainingData || []).map((row) => ({ label: row.label, count: row.averageDays })),
                'label',
                'count',
                labels.averageDaysRemaining || 'Average days remaining',
                3
            );
            this.renderEmployeeDepartmentMetricChart(
                'employee_terminations_department',
                data.terminationDepartmentData || [],
                'count',
                labels.terminations || 'Terminations',
                5
            );
            this.renderEmployeeTurnoverRateChart('employee_turnover_rate_month', data.turnoverRateMonthlyData || []);
            this.renderEmployeeDepartmentMetricChart(
                'employee_average_tenure_exit',
                data.averageTenureAtExitData || [],
                'averageYears',
                labels.averageTenureYears || 'Average tenure (years)',
                4
            );
            this.renderEmployeeDepartmentMetricChart(
                'employee_tenure_department',
                data.averageTenureDepartmentData || [],
                'averageYears',
                labels.averageTenureYears || 'Average tenure (years)',
                2
            );
            this.renderEmployeeTenureHistogram('employee_tenure_distribution', data.tenureDistributionData || []);
            this.renderEmployeeTurnoverRateChart(
                'employee_retention_rate_trend',
                data.retentionRateMonthlyData || [],
                labels.retentionRate || 'Retention rate'
            );
            this.renderHorizontalBar(
                'employee_span_control',
                data.spanControlData || [],
                'label',
                'count',
                labels.directReports || 'Direct reports',
                2
            );
            this.renderEmployeeCategoryChart('employee_filled_vacant_positions', data.filledVacantPositionData || [], 0.56);
            this.renderEmployeeOrganizationChart('employee_organization_chart', data.organizationChartData || []);
            this.renderEmployeeGradeSalaryBandMap('employee_grade_salary_band_map', data.gradeSalaryBandData || []);
            this.employeeRenderChartOnly = previousChartFilter;
        },

        setEmployeeOrgChartZoom: function (zoom) {
            this.employeeOrgChartZoom = Math.max(0.5, Math.min(2.5, Math.round(Number(zoom) * 10) / 10));
            if (this.employeeOrgChartState && this.employeeOrgChartState.container) {
                this.employeeOrgChartState.container.style.zoom = String(this.employeeOrgChartZoom);
            }
            const zoomLabel = document.querySelector('[data-employee-org-zoom-level]');
            if (zoomLabel) zoomLabel.textContent = Math.round(this.employeeOrgChartZoom * 100) + '%';
        },

        setEmployeeOrgChartCollapsed: function (collapsed) {
            const state = this.employeeOrgChartState;
            if (!state || !state.ready) return;

            const rows = state.rowDepths
                .map((depth, row) => ({ row, depth }))
                .filter((item) => state.chart.getChildrenIndexes(item.row).length > 0)
                .sort((left, right) => collapsed
                    ? right.depth - left.depth
                    : left.depth - right.depth);
            rows.forEach((item) => state.chart.collapse(item.row, collapsed));
        },

        renderEmployeeOrganizationChart: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length || !google.visualization.OrgChart) {
                    this.employeeOrgChartState = null;
                    document.querySelectorAll('[data-employee-org-control]').forEach((button) => {
                        button.disabled = true;
                    });
                    return this.showEmptyState(containerId);
                }

                const labels = window.employeeReportLabels || {};
                const byUserId = new Map();
                rawData.forEach((row) => {
                    const userId = String(row.userId || '');
                    if (userId) byUserId.set(userId, row);
                });

                let maxDepth = 1;
                rawData.forEach((row) => {
                    let depth = 0;
                    let managerUserId = String(row.managerUserId || '');
                    const visited = new Set();
                    while (managerUserId && !visited.has(managerUserId) && byUserId.has(managerUserId)) {
                        visited.add(managerUserId);
                        depth++;
                        managerUserId = String((byUserId.get(managerUserId) || {}).managerUserId || '');
                    }
                    maxDepth = Math.max(maxDepth, depth + 1);
                });
                container.style.height = Math.max(360, Math.min(1000, (maxDepth + 1) * 90)) + 'px';

                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', labels.employee || 'Employee');
                dataTable.addColumn('string', labels.supervisor || 'Supervisor');
                dataTable.addColumn('string', 'Details');
                const syntheticManagers = new Map();
                rawData.forEach((row) => {
                    const managerUserId = String(row.managerUserId || '');
                    if (managerUserId && !byUserId.has(managerUserId) && !syntheticManagers.has(managerUserId)) {
                        syntheticManagers.set(managerUserId, String(row.managerName || (labels.supervisor || 'Supervisor')));
                    }
                });
                syntheticManagers.forEach((name, managerUserId) => {
                    dataTable.addRow([
                        { v: 'manager:' + managerUserId, f: name },
                        '',
                        labels.supervisor || 'Supervisor'
                    ]);
                });

                rawData.forEach((row) => {
                    const userId = String(row.userId || row.employeeId || '');
                    const managerUserId = String(row.managerUserId || '');
                    let parentId = '';
                    if (managerUserId) {
                        parentId = byUserId.has(managerUserId)
                            ? 'employee:' + managerUserId
                            : 'manager:' + managerUserId;
                    }
                    const details = [row.position, row.department].filter(Boolean).join(' · ');
                    dataTable.addRow([
                        { v: 'employee:' + userId, f: String(row.name || '') },
                        parentId,
                        details
                    ]);
                });

                const rowsByNodeId = new Map();
                for (let rowIndex = 0; rowIndex < dataTable.getNumberOfRows(); rowIndex++) {
                    rowsByNodeId.set(String(dataTable.getValue(rowIndex, 0) || ''), rowIndex);
                }
                const rowDepths = Array.from({ length: dataTable.getNumberOfRows() }, (_, rowIndex) => {
                    let parentId = String(dataTable.getValue(rowIndex, 1) || '');
                    let depth = 0;
                    const visited = new Set();
                    while (parentId && rowsByNodeId.has(parentId) && !visited.has(parentId)) {
                        visited.add(parentId);
                        depth++;
                        parentId = String(dataTable.getValue(rowsByNodeId.get(parentId), 1) || '');
                    }
                    return depth;
                });
                const chart = new google.visualization.OrgChart(container);
                const chartState = { chart, container, dataTable, rowDepths, ready: false };
                this.employeeOrgChartState = chartState;
                container.style.zoom = String(this.employeeOrgChartZoom);
                google.visualization.events.addListener(chart, 'ready', () => {
                    chartState.ready = true;
                    document.querySelectorAll('[data-employee-org-control]').forEach((button) => {
                        button.disabled = false;
                    });
                    const zoomLabel = document.querySelector('[data-employee-org-zoom-level]');
                    if (zoomLabel) zoomLabel.textContent = Math.round(this.employeeOrgChartZoom * 100) + '%';
                });
                chart.draw(dataTable, {
                    allowHtml: false,
                    allowCollapse: true,
                    compactRows: true,
                    size: 'medium'
                });
            });
        },

        renderEmployeeGradeSalaryBandMap: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                const hasSalaryData = (rawData || []).some((row) =>
                    ['levelSalary', 'baseSalary', 'ceilingSalary'].some((key) => row[key] !== null && row[key] !== undefined && row[key] !== '' && Number.isFinite(Number(row[key]))));
                if (!hasSalaryData) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('number', (labels.grade || 'Grade') + ' / ' + (labels.level || 'Level'));
                dataTable.addColumn('number', labels.levelSalary || 'Level salary');
                dataTable.addColumn('number', labels.gradeBaseSalary || 'Grade base salary');
                dataTable.addColumn('number', labels.gradeCeilingSalary || 'Grade ceiling salary');
                const ticks = [];
                rawData.forEach((row, index) => {
                    const x = Number(row.x) || index + 1;
                    ticks.push({ v: x, f: String(row.label || '') });
                    const numericValue = (value) => value === null || value === undefined || value === '' || !Number.isFinite(Number(value))
                        ? null
                        : Number(value);
                    dataTable.addRow([x, numericValue(row.levelSalary), numericValue(row.baseSalary), numericValue(row.ceilingSalary)]);
                });
                [1, 2, 3].forEach((column) => {
                    new google.visualization.NumberFormat({ prefix: 'ETB ', fractionDigits: 0 }).format(dataTable, column);
                });

                new google.visualization.ScatterChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    chartArea: { left: 88, top: 42, width: '86%', height: '62%' },
                    colors: [this.getChartColor(0), this.getChartColor(1), this.getChartColor(5)],
                    legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 11 } },
                    pointSize: 7,
                    series: { 0: { pointShape: 'circle' }, 1: { pointShape: 'diamond', pointSize: 6 }, 2: { pointShape: 'triangle', pointSize: 6 } },
                    hAxis: {
                        title: (labels.grade || 'Grade') + ' / ' + (labels.level || 'Level'),
                        ticks,
                        viewWindow: { min: 0, max: rawData.length + 1 },
                        slantedText: true,
                        slantedTextAngle: 35,
                        textStyle: { fontSize: 10 }
                    },
                    vAxis: { title: labels.salaryEtb || 'Salary (ETB)', minValue: 0, format: 'short', gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeDepartmentMetricChart: function (containerId, rawData, valueKey, seriesLabel, colorIndex) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const sorted = [...rawData].sort((left, right) =>
                    (parseFloat(right[valueKey]) || 0) - (parseFloat(left[valueKey]) || 0));
                const axisLayout = this.employeeCategoryAxisLayout(sorted.map((row) => row.label), container, 11);
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', 'Department');
                dataTable.addColumn('number', seriesLabel);
                sorted.forEach((row) => dataTable.addRow([
                    String(row.label || ''),
                    parseFloat(row[valueKey]) || 0
                ]));

                new google.visualization.BarChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(colorIndex)],
                    chartArea: { left: axisLayout.left, top: 18, width: axisLayout.width, height: '72%' },
                    hAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    vAxis: { textStyle: { fontSize: 11 } },
                    bar: { groupWidth: '68%' },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeTurnoverRateChart: function (containerId, rawData, seriesLabel) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', labels.month || 'Month');
                dataTable.addColumn('number', seriesLabel || labels.turnoverRate || 'Turnover rate');
                rawData.forEach((row) => dataTable.addRow([
                    String(row.label || ''),
                    parseFloat(row.rate) || 0
                ]));
                new google.visualization.NumberFormat({ suffix: '%', fractionDigits: 1 }).format(dataTable, 1);

                new google.visualization.LineChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(5)],
                    lineWidth: 3,
                    pointSize: 5,
                    chartArea: { left: 60, top: 20, width: '82%', height: '68%' },
                    hAxis: { textStyle: { fontSize: 10 }, slantedText: true, slantedTextAngle: 35 },
                    vAxis: { minValue: 0, title: labels.ratePercent || 'Rate (%)', textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeTenureHistogram: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', labels.yearsOfService || 'Years of service');
                dataTable.addColumn('number', labels.employees || 'Employees');
                rawData.forEach((row) => dataTable.addRow([
                    String(row.label || ''),
                    parseInt(row.count, 10) || 0
                ]));

                new google.visualization.ColumnChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(3)],
                    chartArea: { left: 60, top: 18, width: '84%', height: '70%' },
                    hAxis: { textStyle: { fontSize: 11 }, slantedText: false },
                    vAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    bar: { groupWidth: '100%' },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeMonthlyHireChart: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', labels.month || 'Month');
                dataTable.addColumn('number', labels.hireRate || 'Hire rate');
                rawData.forEach((row) => dataTable.addRow([
                    String(row.label || ''),
                    parseFloat(row.rate) || 0
                ]));
                new google.visualization.NumberFormat({ suffix: '%', fractionDigits: 1 }).format(dataTable, 1);

                new google.visualization.ColumnChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    legend: { position: 'none' },
                    colors: [this.getChartColor(0)],
                    chartArea: { left: 55, top: 18, width: '84%', height: '68%' },
                    hAxis: { textStyle: { fontSize: 10 }, slantedText: true, slantedTextAngle: 35 },
                    vAxis: { minValue: 0, title: labels.ratePercent || 'Rate (%)', textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    bar: { groupWidth: '62%' },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeHireTerminationChart: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', labels.month || 'Month');
                dataTable.addColumn('number', labels.newHires || 'New hires');
                dataTable.addColumn('number', labels.terminations || 'Terminations');
                dataTable.addColumn('number', labels.netChange || 'Net headcount change');
                rawData.forEach((row) => dataTable.addRow([
                    String(row.label || ''),
                    parseInt(row.hires, 10) || 0,
                    parseInt(row.terminations, 10) || 0,
                    parseInt(row.net, 10) || 0
                ]));

                new google.visualization.ComboChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    seriesType: 'bars',
                    series: { 2: { type: 'line', lineWidth: 3, pointSize: 5 } },
                    colors: [this.getChartColor(0), this.getChartColor(5), this.getChartColor(1)],
                    chartArea: { left: 55, top: 30, width: '84%', height: '68%' },
                    legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 11 } },
                    hAxis: { textStyle: { fontSize: 10 }, slantedText: true, slantedTextAngle: 35 },
                    vAxis: { textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeStackedHireChart: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const branches = Array.from(new Set(rawData.flatMap((row) => Object.keys(row.branches || {}))));
                if (!branches.length) return this.showEmptyState(containerId);
                const axisLayout = this.employeeCategoryAxisLayout(rawData.map((row) => row.label), container, 11);

                const dataTable = new google.visualization.DataTable();
                dataTable.addColumn('string', 'Department');
                branches.forEach((branch) => dataTable.addColumn('number', branch));
                rawData.forEach((row) => {
                    const counts = row.branches || {};
                    dataTable.addRow([String(row.label || '')].concat(branches.map((branch) => parseInt(counts[branch], 10) || 0)));
                });

                new google.visualization.BarChart(container).draw(dataTable, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    isStacked: true,
                    colors: branches.map((_branch, index) => this.getChartColor(index)),
                    chartArea: { left: axisLayout.left, top: 28, width: axisLayout.width, height: '68%' },
                    legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 10 } },
                    hAxis: { minValue: 0, textStyle: { fontSize: 10 }, gridlines: { color: '#f1f5f9' } },
                    vAxis: { textStyle: { fontSize: 11 } },
                    bar: { groupWidth: '70%' },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeProbationPipeline: function (containerId, rawData) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;

                const labels = window.employeeReportLabels || {};
                const stageLabels = [
                    labels.probationActive || 'Active probation',
                    labels.probationEndingSoon || 'Ending within 30 days',
                    labels.probationConverted || 'Converted to active'
                ];
                const rowByLabel = new Map((rawData || []).map((row) => [String(row.label || ''), row]));
                const stages = stageLabels.map((label) => ({ label, count: parseInt((rowByLabel.get(label) || {}).count, 10) || 0 }));
                const maximum = Math.max(1, ...stages.map((stage) => stage.count));

                container.replaceChildren();
                container.classList.add('employee-probation-funnel');
                stages.forEach((stage, index) => {
                    const item = document.createElement('div');
                    item.className = 'employee-probation-funnel-stage employee-probation-funnel-stage-' + index;

                    const heading = document.createElement('div');
                    heading.className = 'employee-probation-funnel-heading';
                    const label = document.createElement('span');
                    label.textContent = stage.label;
                    const count = document.createElement('strong');
                    count.textContent = new Intl.NumberFormat().format(stage.count);
                    heading.append(label, count);

                    const track = document.createElement('div');
                    track.className = 'employee-probation-funnel-track';
                    const fill = document.createElement('div');
                    fill.className = 'employee-probation-funnel-fill';
                    fill.style.width = (stage.count > 0 ? Math.max(8, stage.count / maximum * 100) : 0) + '%';
                    track.appendChild(fill);
                    item.append(heading, track);
                    container.appendChild(item);
                });
            });
        },

        renderEmployeeCategoryChart: function (containerId, rawData, pieHole, onSelect) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                const rows = (rawData || []).filter((row) => (parseFloat(row.count) || 0) > 0);
                if (!container) return;
                if (!rows.length) return this.showEmptyState(containerId);

                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Category');
                dt.addColumn('number', 'Employees');
                rows.forEach((row) => dt.addRow([String(row.label || ''), parseFloat(row.count) || 0]));

                const chart = new google.visualization.PieChart(container);
                if (typeof onSelect === 'function' && google.visualization.events) {
                    google.visualization.events.addListener(chart, 'select', () => {
                        const selection = chart.getSelection();
                        if (selection.length && Number.isInteger(selection[0].row)) onSelect(rows[selection[0].row]);
                    });
                }
                chart.draw(dt, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    pieHole: pieHole || 0,
                    chartArea: { width: '90%', height: '82%' },
                    colors: this.chartColors,
                    legend: { position: 'bottom', textStyle: { fontSize: 11 } },
                    pieSliceText: 'percentage',
                    pieSliceTextStyle: { fontSize: 11 }
                });
            });
        },

        renderEmployeeGenderByDepartment: function (containerId, rawData, onSelect) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Department');
                dt.addColumn('number', labels.male || 'Male');
                dt.addColumn('number', labels.female || 'Female');
                dt.addColumn('number', labels.unknown || 'Not specified');
                rawData.forEach((row) => dt.addRow([
                    String(row.label || ''),
                    parseInt(row.male, 10) || 0,
                    parseInt(row.female, 10) || 0,
                    parseInt(row.unknown, 10) || 0
                ]));

                const chart = new google.visualization.BarChart(container);
                const axisLayout = this.employeeCategoryAxisLayout(rawData.map((row) => row.label), container, 11);
                if (typeof onSelect === 'function' && google.visualization.events) {
                    google.visualization.events.addListener(chart, 'select', () => {
                        const selection = chart.getSelection();
                        if (selection.length && Number.isInteger(selection[0].row)) onSelect(rawData[selection[0].row]);
                    });
                }
                chart.draw(dt, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    isStacked: true,
                    colors: [this.getChartColor(0), this.getChartColor(1), this.getChartColor(7)],
                    chartArea: { left: axisLayout.left, top: 18, width: axisLayout.width, height: '72%' },
                    legend: { position: 'top', maxLines: 2, textStyle: { fontSize: 11 } },
                    hAxis: { minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    vAxis: { textStyle: { fontSize: 11 } },
                    bar: { groupWidth: '70%' },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeHistogram: function (containerId, ages) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!ages || !ages.length) return this.showEmptyState(containerId);

                const dt = new google.visualization.DataTable();
                dt.addColumn('number', 'Age');
                ages.forEach((age) => dt.addRow([parseInt(age, 10) || 0]));

                new google.visualization.Histogram(container).draw(dt, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    colors: [this.getChartColor(3)],
                    chartArea: { left: 55, top: 18, width: '84%', height: '70%' },
                    legend: { position: 'none' },
                    histogram: { bucketSize: 10, maxNumBuckets: 8 },
                    hAxis: { title: 'Age (years)', viewWindow: { min: 0 }, textStyle: { fontSize: 11 } },
                    vAxis: { title: 'Employees', minValue: 0, textStyle: { fontSize: 11 }, gridlines: { color: '#f1f5f9' } },
                    animation: { startup: false }
                });
            });
        },

        renderEmployeeAgeGenderPyramid: function (containerId, rawData, onSelect) {
            this.registerChart(containerId, () => {
                const container = document.getElementById(containerId);
                if (!container) return;
                if (!rawData || !rawData.length) return this.showEmptyState(containerId);

                const labels = window.employeeReportLabels || {};
                const dt = new google.visualization.DataTable();
                dt.addColumn('string', 'Age');
                dt.addColumn('number', labels.female || 'Female');
                dt.addColumn('number', labels.male || 'Male');

                let maxValue = 0;
                rawData.forEach((row) => {
                    const female = parseInt(row.female, 10) || 0;
                    const male = parseInt(row.male, 10) || 0;
                    maxValue = Math.max(maxValue, female, male);
                    dt.addRow([String(row.label || ''), -female, male]);
                });
                maxValue = Math.max(1, Math.ceil(maxValue * 1.15));

                const chart = new google.visualization.BarChart(container);
                if (typeof onSelect === 'function' && google.visualization.events) {
                    google.visualization.events.addListener(chart, 'select', () => {
                        const selection = chart.getSelection();
                        if (selection.length && Number.isInteger(selection[0].row)) onSelect(rawData[selection[0].row]);
                    });
                }
                chart.draw(dt, {
                    height: this.chartHeight(container),
                    width: this.chartWidth(container),
                    isStacked: true,
                    colors: [this.getChartColor(1), this.getChartColor(0)],
                    chartArea: { left: 65, top: 24, width: '78%', height: '68%' },
                    legend: { position: 'top', textStyle: { fontSize: 11 } },
                    hAxis: {
                        viewWindow: { min: -maxValue, max: maxValue },
                        format: '#,##0;#,##0',
                        textStyle: { fontSize: 10 },
                        gridlines: { color: '#e2e8f0' }
                    },
                    vAxis: { textStyle: { fontSize: 11 } },
                    bar: { groupWidth: '75%' },
                    animation: { startup: false }
                });
            });
        },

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
        // DataTables 2 with safe destroy before re-init & strict escaping
        // =====================================================================

        initCustomerInterestsTable: function (tableSelector, customerData, canViewClient) {
            const tableEl = document.querySelector(tableSelector);
            if (!tableEl || typeof DataTable === 'undefined') return;

            if (this.dataTableInstance) {
                try {
                    this.dataTableInstance.destroy();
                } catch (e) {
                    // ignore if already removed from DOM
                }
                this.dataTableInstance = null;
            }

            const i18n = window.reportI18n || {};
            const esc = (s) => $('<div>').text(s == null ? '' : s).html();

            this.dataTableInstance = new DataTable(tableSelector, {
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
