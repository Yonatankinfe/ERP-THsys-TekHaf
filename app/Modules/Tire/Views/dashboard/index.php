<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-dashboard.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$options = $filterOptions ?? ['vehicles' => [], 'brands' => [], 'statuses' => [], 'conditions' => [], 'years' => []];
$stats = $stats ?? [];
$leaders = $leaders ?? [];
$ledger = $ledger ?? [];
$formatStatus = static fn (string $value): string => ucwords(strtolower(str_replace('_', ' ', $value)));
$rangeLabel = date('M j, Y', strtotime((string) ($filters['date_from'] ?? date('Y-01-01')))) . ' — ' . date('M j, Y', strtotime((string) ($filters['date_to'] ?? date('Y-m-d'))));
$chartDateFilter = static function (string $chart): string {
    $labels = [
        'service' => 'Service activity',
        'monthly' => 'Service follow-up by month',
        'lifecycle' => 'Fleet by lifecycle',
        'condition' => 'Tire condition profile',
        'pipeline' => 'Tire request pipeline',
        'brand' => 'Brand performance',
        'inspection' => 'Inspection risk profile',
    ];
    if (! isset($labels[$chart])) {
        return '';
    }
    $label = esc($labels[$chart]);
    $key = esc($chart);

    return '<div class="td-card-date-filter" data-td-card-date-filter="' . $key . '">'
        . '<select class="td-card-date-preset" data-td-chart-preset="' . $key . '" aria-label="Date preset for ' . $label . '">'
        . '<option value="last_7">Last 7 days</option><option value="last_30">Last 30 days</option><option value="last_90">Last 90 days</option>'
        . '<option value="this_month">This month</option><option value="last_month">Last month</option><option value="this_year">This year</option><option value="custom">Custom</option>'
        . '</select><label class="td-card-date-range"><i class="far fa-calendar" aria-hidden="true"></i>'
        . '<input type="text" data-td-chart-range="' . $key . '" aria-label="Custom date range for ' . $label . '" placeholder="Choose date range" readonly>'
        . '</label><span class="td-card-date-status" data-td-chart-filter-status aria-live="polite"></span></div>';
};
$activeFilterCount = count(array_filter([
    trim((string) ($filters['search'] ?? '')),
    (int) ($filters['vehicle_id'] ?? 0) > 0 ? 'vehicle' : '',
    (int) ($filters['brand_id'] ?? 0) > 0 ? 'brand' : '',
    trim((string) ($filters['status'] ?? '')),
    trim((string) ($filters['condition'] ?? '')),
]));
$dashboardPayload = [
    'filters' => $filters,
    'filterOptions' => $options,
    'stats' => $stats,
    'statusBreakdown' => $statusBreakdown ?? [],
    'conditionBreakdown' => $conditionBreakdown ?? [],
    'brandInsights' => $brandInsights ?? [],
    'requestPipeline' => $requestPipeline ?? [],
    'inspectionRisk' => $inspectionRisk ?? [],
    'trend' => $trend ?? [],
    'heatmap' => $heatmap ?? [],
    'leaders' => $leaders,
    'ledger' => $ledger,
    'canViewTires' => (bool) ($canViewTires ?? false),
];
?>

<div class="tire-dashboard is-loading" data-tire-dashboard data-td-data-url="<?= esc($dataUrl) ?>" data-td-chart-url="<?= esc($chartUrl) ?>" data-td-day-url="<?= esc($dayUrl) ?>" data-td-ledger-url="<?= esc($ledgerUrl) ?>" data-td-leaders-url="<?= esc($leadersUrl) ?>" data-td-page-url="<?= esc($pageUrl) ?>" data-td-tire-show-base="<?= esc($tireShowBase) ?>" aria-busy="true">
    <x-page-head>
        <div class="td-head">
            <div>
                <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tire Report</li>
                    </ol>
                </nav>
                <h2>Tire Report</h2>
                <p>Fleet tire health, service activity and lifetime performance.</p>
            </div>
            <button type="button" class="td-filter-toggle" data-td-filter-toggle aria-expanded="false" aria-controls="td-filter-panel">
                <i class="fas fa-sliders-h" aria-hidden="true"></i> Filters <span class="td-filter-count" data-td-filter-count><?= $activeFilterCount ?></span>
            </button>
        </div>
    </x-page-head>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="alert alert-success py-2" role="status"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="alert alert-danger py-2" role="alert"><?= esc($error) ?></div><?php endif; ?>

    <div class="td-filter-area">
        <div id="td-filter-panel" class="td-filter-panel" data-td-filter-panel hidden>
            <form method="get" action="<?= url_to('tire-dashboard') ?>" class="td-filter" data-td-filter-form>
                <label class="td-filter-search">Search tires
                    <span class="td-filter-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" name="search" value="<?= esc((string) ($filters['search'] ?? '')) ?>" placeholder="Serial, brand or plate" autocomplete="off"></span>
                </label>
                <label>Vehicle
                    <select name="vehicle_id" class="form-select">
                        <option value="0">All vehicles</option>
                        <?php foreach ($options['vehicles'] as $vehicle): ?>
                            <option value="<?= (int) $vehicle['id'] ?>" <?= (int) ($filters['vehicle_id'] ?? 0) === (int) $vehicle['id'] ? 'selected' : '' ?>><?= esc($vehicle['plate_number'] . ' · ' . ucwords(str_replace('_', ' ', $vehicle['vehicle_type']))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Brand
                    <select name="brand_id" class="form-select">
                        <option value="0">All brands</option>
                        <?php foreach ($options['brands'] as $brand): ?>
                            <option value="<?= (int) $brand['id'] ?>" <?= (int) ($filters['brand_id'] ?? 0) === (int) $brand['id'] ? 'selected' : '' ?>><?= esc($brand['brand_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Lifecycle status
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        <?php foreach ($options['statuses'] as $status): ?>
                            <option value="<?= esc($status) ?>" <?= ($filters['status'] ?? '') === $status ? 'selected' : '' ?>><?= esc($formatStatus($status)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Tire condition
                    <select name="condition" class="form-select">
                        <option value="">All conditions</option>
                        <?php foreach (($options['conditions'] ?? []) as $condition): ?>
                            <option value="<?= esc($condition) ?>" <?= ($filters['condition'] ?? '') === $condition ? 'selected' : '' ?>><?= esc($formatStatus($condition)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>From
                    <input class="form-control" type="date" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>">
                </label>
                <label>To
                    <input class="form-control" type="date" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>">
                </label>
                <input type="hidden" name="calendar_year" value="<?= (int) ($filters['calendar_year'] ?? date('Y')) ?>">
                <div class="td-filter-actions">
                    <button type="submit"><i class="fas fa-check" aria-hidden="true"></i> Apply</button>
                    <a href="<?= url_to('tire-dashboard') ?>" data-td-reset>Reset</a>
                </div>
            </form>
            <div class="td-quick-ranges" aria-label="Quick date ranges">
                <span>Quick range</span>
                <button type="button" data-td-range="30">30 days</button>
                <button type="button" data-td-range="90">90 days</button>
                <button type="button" data-td-range="365">12 months</button>
                <span data-td-range-label>Showing <?= esc($rangeLabel) ?></span>
                    <span>Brand, condition, status and search narrow tire inventory; date and vehicle filter service activity.</span>
            </div>
        </div>
    </div>
    <div class="alert alert-danger py-2" data-td-error role="alert" hidden></div>

    <div class="td-skeleton" aria-hidden="true">
        <div class="td-skeleton-kpis">
            <?php for ($i = 0; $i < 4; $i++): ?><div class="td-sk-card td-sk-kpi"><i class="td-shimmer is-label"></i><i class="td-shimmer is-value"></i></div><?php endfor; ?>
        </div>
        <div class="td-grid-two">
            <div class="td-sk-card td-chart-skeleton"><i class="td-shimmer" style="display:block;width:34%;height:11px;margin-bottom:25px"></i><div class="td-sk-bars"><?php for ($i = 0; $i < 11; $i++): ?><i></i><?php endfor; ?></div></div>
            <div class="td-sk-card td-chart-skeleton"><i class="td-shimmer" style="display:block;width:44%;height:11px;margin-bottom:25px"></i><div class="td-overview-skeleton-donut" style="display:grid;width:190px;height:190px;place-items:center;margin:25px auto;border-radius:50%;background:conic-gradient(#e9edf2 0 35%,#f1f3f6 35% 67%,#e5e9ee 67% 83%,#f1f3f6 83%)"><i style="width:112px;height:112px;border-radius:50%;background:#fff"></i></div></div>
        </div>
        <div class="td-report-grid">
            <?php for ($i = 0; $i < 5; $i++): ?>
                <div class="td-sk-card td-chart-skeleton <?= $i === 0 ? 'td-report-wide' : '' ?>"><i class="td-shimmer" style="display:block;width:<?= $i === 0 ? '38%' : '52%' ?>;height:11px;margin-bottom:25px"></i><div class="td-sk-bars"><?php for ($bar = 0; $bar < 11; $bar++): ?><i></i><?php endfor; ?></div></div>
            <?php endfor; ?>
        </div>
        <div class="td-sk-card td-panel"><div class="td-panel-head"><i class="td-shimmer" style="width:28%;height:11px"></i></div><div class="td-panel-body"><div style="display:flex;gap:4px;overflow:hidden"><?php for ($i = 0; $i < 50; $i++): ?><i class="td-shimmer" style="width:12px;height:12px;flex:0 0 12px;border-radius:3px"></i><?php endfor; ?></div></div></div>
        <div class="td-sk-card td-sk-table"><div class="td-sk-table-row"><?php for ($i = 0; $i < 4; $i++): ?><i class="td-shimmer"></i><?php endfor; ?></div><?php for ($r = 0; $r < 5; $r++): ?><div class="td-sk-table-row"><?php for ($i = 0; $i < 4; $i++): ?><i class="td-shimmer"></i><?php endfor; ?></div><?php endfor; ?></div>
    </div>

    <div class="td-dashboard-content">
        <section class="td-stats" data-td-stats aria-label="Tire fleet summary">
            <?php foreach ([
                ['Registered tires', (int) ($stats['tires'] ?? 0)],
                ['Mounted on vehicles', (int) ($stats['mounted'] ?? 0)],
                ['Available in store', (int) ($stats['available'] ?? 0)],
                ['Under repair', (int) ($stats['under_repair'] ?? 0)],
            ] as [$label, $value]): ?>
                <article class="td-stat"><div class="td-stat-label"><?= esc($label) ?></div><div class="td-stat-value"><?= number_format($value) ?></div><div class="td-stat-note">Current filtered fleet</div></article>
            <?php endforeach; ?>
        </section>

        <section class="td-grid-two" aria-label="Tire activity charts">
            <article class="td-panel" data-td-chart-card="service">
                <header class="td-panel-head td-report-panel-head"><div><h3>Service activity</h3><p>Daily checks, requests and inspections in the selected period.</p></div><div class="td-report-tools"><?= $chartDateFilter('service') ?><div class="td-heatmap-legend"><i style="background:#2472b8"></i>Checks<i style="margin-left:8px;background:#eea43b"></i>Requests<i style="margin-left:8px;background:#25a477"></i>Inspections</div></div></header>
                <div class="td-panel-body"><div class="td-chart-host" data-td-trend></div></div>
            </article>
        </section>

        <section class="td-report-grid" aria-label="Tire report snapshot">
            <article class="td-panel" data-td-chart-card="monthly">
                <header class="td-panel-head td-report-panel-head">
                    <div><h3>Service follow-up by month</h3><p>Monthly checks, requests and inspections for the selected period. Select a month for its breakdown.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('monthly') ?><div class="td-view-toggle" role="group" aria-label="Service follow-up display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="monthly" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="monthly" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="monthly">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="monthly"></div><div class="td-report-selection" data-td-month-detail aria-live="polite">Select a month to see its service breakdown.</div><div class="td-report-table" data-td-report-table="monthly" hidden></div></div>
            </article>

            <article class="td-panel" data-td-chart-card="lifecycle">
                <header class="td-panel-head td-report-panel-head"><div><h3>Fleet by lifecycle</h3><p>Current status of tires registered in the selected period.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('lifecycle') ?><div class="td-view-toggle" role="group" aria-label="Lifecycle status display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="lifecycle" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="lifecycle" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="lifecycle">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="lifecycle"><div class="td-donut-layout"><div class="td-donut-host" data-td-donut></div><div class="td-donut-legend" data-td-legend></div></div><div class="td-report-selection" data-td-lifecycle-detail aria-live="polite">Select a lifecycle segment to see its fleet share.</div></div><div class="td-report-table" data-td-report-table="lifecycle" hidden></div></div>
            </article>

            <article class="td-panel" data-td-chart-card="condition">
                <header class="td-panel-head td-report-panel-head">
                    <div><h3>Tire condition profile</h3><p>Current condition of tires registered in the selected period · select a condition to focus this card.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('condition') ?><div class="td-view-toggle" role="group" aria-label="Condition profile display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="condition" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="condition" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="condition">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="condition"></div><div class="td-report-selection" data-td-condition-detail aria-live="polite">Select a condition to focus this chart and its table.</div><div class="td-report-table" data-td-report-table="condition" hidden></div></div>
            </article>

            <article class="td-panel" data-td-chart-card="pipeline">
                <header class="td-panel-head td-report-panel-head">
                    <div><h3>Tire request pipeline</h3><p>Requests by current workflow status in the selected date range.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('pipeline') ?><div class="td-view-toggle" role="group" aria-label="Request pipeline display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="pipeline" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="pipeline" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="pipeline">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="pipeline"></div><div class="td-report-selection" data-td-pipeline-detail aria-live="polite">Select a request status to focus its chart and table.</div><div class="td-report-table" data-td-report-table="pipeline" hidden></div></div>
            </article>

            <article class="td-panel" data-td-chart-card="brand">
                <header class="td-panel-head td-report-panel-head">
                    <div><h3>Brand performance</h3><p>Tires registered in the selected period by brand · select a brand to focus this card.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('brand') ?><div class="td-view-toggle" role="group" aria-label="Brand performance display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="brand" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="brand" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="brand">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="brand"></div><div class="td-report-selection" data-td-brand-detail aria-live="polite">Select a brand to focus its chart and performance row.</div><div class="td-report-table" data-td-report-table="brand" hidden></div></div>
            </article>

            <article class="td-panel" data-td-chart-card="inspection">
                <header class="td-panel-head td-report-panel-head">
                    <div><h3>Inspection risk profile</h3><p>Inspection severity and safety failures in the selected date range.</p></div>
                    <div class="td-report-tools"><?= $chartDateFilter('inspection') ?><div class="td-view-toggle" role="group" aria-label="Inspection risk display">
                        <button type="button" class="is-active" aria-pressed="true" data-td-view-target="inspection" data-td-view="chart">Chart</button>
                        <button type="button" aria-pressed="false" data-td-view-target="inspection" data-td-view="table">Table</button>
                    </div><button type="button" class="td-export-button" data-td-export="inspection">Export CSV</button></div>
                </header>
                <div class="td-panel-body"><div class="td-report-chart" data-td-report-chart="inspection"></div><div class="td-report-selection" data-td-inspection-detail aria-live="polite">Select an inspection severity to focus its chart and table.</div><div class="td-report-table" data-td-report-table="inspection" hidden></div></div>
            </article>
        </section>

        <article class="td-panel td-calendar-panel">
            <header class="td-panel-head"><div><h3>Tire activity calendar</h3><p>Open a calendar day to inspect checks, requests, inspections and flagged positions.</p></div></header>
            <div class="td-calendar-tabs" role="tablist" aria-label="Calendar display">
                <button type="button" role="tab" id="td-tab-calendar" aria-controls="td-calendar-view-calendar" aria-selected="true" data-td-calendar-tab="calendar">Calendar</button>
                <button type="button" role="tab" id="td-tab-heatmap" aria-controls="td-calendar-view-heatmap" aria-selected="false" tabindex="-1" data-td-calendar-tab="heatmap">Calendar heat map</button>
            </div>
            <div class="td-calendar-view" id="td-calendar-view-calendar" role="tabpanel" aria-labelledby="td-tab-calendar" data-td-calendar-view="calendar">
                <div class="td-calendar-toolbar"><button type="button" data-td-month-step="-1" aria-label="Previous month"><i class="fas fa-chevron-left" aria-hidden="true"></i></button><strong data-td-calendar-month></strong><button type="button" data-td-month-step="1" aria-label="Next month"><i class="fas fa-chevron-right" aria-hidden="true"></i></button></div>
                <div class="td-calendar-weekdays" aria-hidden="true"><?php foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $weekday): ?><span><?= esc($weekday) ?></span><?php endforeach; ?></div>
                <div class="td-calendar-grid" data-td-calendar-grid></div>
            </div>
            <div class="td-calendar-view" id="td-calendar-view-heatmap" role="tabpanel" aria-labelledby="td-tab-heatmap" data-td-calendar-view="heatmap" hidden>
                <div class="td-heatmap-head"><label class="td-year-select" for="td-calendar-year">Year</label><select id="td-calendar-year" name="calendar_year" class="td-year-select" form="td-year-form" aria-label="Calendar year">
                    <?php foreach ($options['years'] as $year): ?><option value="<?= (int) $year ?>" <?= (int) $filters['calendar_year'] === (int) $year ? 'selected' : '' ?>><?= (int) $year ?></option><?php endforeach; ?>
                </select><div class="td-heatmap-legend" aria-label="Daily check volume"><span>Less</span><?php for ($level = 0; $level <= 4; $level++): ?><i data-level="<?= $level ?>"></i><?php endfor; ?><span>More</span></div></div>
                <div class="td-heatmap-scroll"><div data-td-heatmap></div></div>
            </div>
            <form id="td-year-form" method="get" action="<?= url_to('tire-dashboard') ?>" hidden>
                <?php foreach (['search', 'vehicle_id', 'brand_id', 'status', 'condition', 'date_from', 'date_to'] as $key): ?><input type="hidden" name="<?= esc($key) ?>" value="<?= esc((string) ($filters[$key] ?? '')) ?>"><?php endforeach; ?>
            </form>
            <div class="td-calendar-day-detail" data-td-day-detail aria-live="polite">Select a date to view daily checks, tire requests, inspections and flagged positions.</div>
        </article>

        <section class="td-grid-ledger">
            <article class="td-panel">
                <header class="td-panel-head"><div><h3>Tire mileage leaders</h3><p>Search and filter the fleet by lifetime distance.</p></div><span class="td-badge" data-td-leaders-count aria-live="polite">Loading…</span></header>
                <div class="td-leader-toolbar">
                    <label class="td-leader-search"><span class="sr-only">Search mileage leaders</span><i class="fas fa-search" aria-hidden="true"></i><input type="search" data-td-leader-search placeholder="Search serial, brand, size or plate" autocomplete="off"></label>
                    <button type="button" class="td-leader-filter-toggle" data-td-leader-filter-toggle aria-expanded="false" aria-controls="td-leader-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i> Filters <span class="td-filter-count" data-td-leader-filter-count hidden>0</span></button>
                </div>
                <div id="td-leader-filter-panel" class="td-leader-filter-panel" data-td-leader-filter-panel hidden>
                    <label>Status<select data-td-leader-status><option value="">All statuses</option><?php foreach ($options['statuses'] as $status): ?><option value="<?= esc($status) ?>"><?= esc($formatStatus((string) $status)) ?></option><?php endforeach; ?></select></label>
                    <label>Condition<select data-td-leader-condition><option value="">All conditions</option><?php foreach ($options['conditions'] as $condition): ?><option value="<?= esc($condition) ?>"><?= esc($formatStatus((string) $condition)) ?></option><?php endforeach; ?></select></label>
                    <label>Brand<select data-td-leader-brand><option value="0">All brands</option><?php foreach ($options['brands'] as $brand): ?><option value="<?= (int) $brand['id'] ?>"><?= esc($brand['brand_name']) ?></option><?php endforeach; ?></select></label>
                    <label>Vehicle<select data-td-leader-vehicle><option value="0">All vehicles</option><?php foreach ($options['vehicles'] as $vehicle): ?><option value="<?= (int) $vehicle['id'] ?>"><?= esc($vehicle['plate_number'] . ' · ' . $formatStatus((string) ($vehicle['vehicle_type'] ?? ''))) ?></option><?php endforeach; ?></select></label>
                    <button type="button" class="td-leader-reset" data-td-leader-reset>Clear filters</button>
                </div>
                <div data-td-leaders-content aria-live="polite" aria-busy="true"><div class="td-ledger-loading">Loading mileage leaders…</div></div>
            </article>

            <article class="td-panel">
                <header class="td-panel-head"><div><h3>Tire activity</h3><p>Activity timeline across tires · older events load as you scroll.</p></div><?php if ($canViewActivity): ?><a href="<?= site_url(ADMIN_AREA . '/tires/activity') ?>" class="td-badge">Open activity</a><?php endif; ?></header>
                <div class="td-ledger-filters" data-td-ledger-filters>
                    <label>Search activity<input type="search" data-td-ledger-search placeholder="Tire, event or person" autocomplete="off"></label>
                    <label>Event type<select data-td-ledger-action><option value="">All event types</option></select></label>
                    <label class="td-ledger-range-label">Date range<input type="text" class="td-ledger-range" data-td-ledger-range placeholder="Select a date range" autocomplete="off" readonly></label>
                    <input type="hidden" data-td-ledger-from value="<?= esc($filters['date_from'] ?? '') ?>">
                    <input type="hidden" data-td-ledger-to value="<?= esc($filters['date_to'] ?? '') ?>">
                    <span class="td-ledger-count" data-td-ledger-count aria-live="polite"></span>
                </div>
                <div class="td-ledger-source-chips" role="group" aria-label="Activity source">
                    <button type="button" class="td-ledger-source-chip is-active" data-td-ledger-source="all">All activity</button>
                    <button type="button" class="td-ledger-source-chip" data-td-ledger-source="master">Tire Master</button>
                    <button type="button" class="td-ledger-source-chip" data-td-ledger-source="assignment">Tire Assignments</button>
                    <button type="button" class="td-ledger-source-chip" data-td-ledger-source="daily_check">Driver Daily Check</button>
                    <button type="button" class="td-ledger-source-chip" data-td-ledger-source="inspection">Tire Inspection</button>
                    <button type="button" class="td-ledger-source-chip" data-td-ledger-source="request">Tire Request Activities</button>
                </div>
                <div class="td-activity-chips" data-td-ledger-master-categories role="group" aria-label="Filter Tire Master activity" hidden>
                    <button type="button" class="td-activity-chip is-active" data-td-ledger-category="all">All</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="status">Status</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="condition">Condition</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="location">Location</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="vehicle">Vehicle</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="comment">Comments</button>
                    <button type="button" class="td-activity-chip" data-td-ledger-category="update">Updates</button>
                </div>
                <div data-td-ledger-content aria-live="polite" aria-busy="true"><div class="td-ledger-loading">Loading tire activity…</div></div>
            </article>
        </section>
    </div>

    <div class="td-chart-tooltip" data-td-tooltip role="status"></div>
    <script type="application/json" id="tire-dashboard-data"><?= json_encode($dashboardPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
    <script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-dashboard.js') ?></script>
</div>
<?php $this->endSection() ?>
