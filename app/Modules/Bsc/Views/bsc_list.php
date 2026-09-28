<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<!-- DataTables + Responsive (Bootstrap 5 theme). Remove if your master layout already bundles them. -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
/* =====================================================================
   Balanced Scorecards — design system
   ===================================================================== */
.bsc-md {
    --md-primary: var(--bs-primary);
    --md-on-primary: #fff;
    --md-surface: var(--bs-body-bg);
    --md-on-surface: var(--bs-emphasis-color);
    --md-on-surface-variant: var(--bs-secondary-color);
    --md-outline: color-mix(in srgb, var(--bs-emphasis-color) 16%, transparent);
    --md-outline-variant: var(--bs-border-color);
    --md-surface-container: var(--bs-tertiary-bg);
    --md-surface-container-low: color-mix(in srgb, var(--bs-emphasis-color) 4%, var(--bs-body-bg));
    --md-secondary-container: color-mix(in srgb, var(--bs-primary) 12%, var(--bs-body-bg));
    --md-on-secondary-container: var(--md-primary);
    --md-state: color-mix(in srgb, var(--bs-emphasis-color) 6%, transparent);

    --md-radius: 16px;
    --md-radius-pill: 999px;
    --md-shadow: 0 1px 2px rgba(0, 0, 0, .04), 0 8px 24px rgba(0, 0, 0, .04);

    font-family: Roboto, system-ui, sans-serif;
    color: var(--md-on-surface);
    -webkit-font-smoothing: antialiased;
}

.bsc-md h2, .bsc-md h3, .bsc-md h5 { font-family: inherit; }
.min-w-0 { min-width: 0; }

/* ---------- type ---------- */
.bsc-headline    { font-size: 1.375rem;  font-weight: 500; line-height: 1.75rem; letter-spacing: -.01em; }
.bsc-panel-title { font-size: 1.0625rem; font-weight: 500; line-height: 1.5rem; }
.bsc-title-md    { font-size: .9375rem;  font-weight: 500; line-height: 1.375rem; }
.bsc-title-sm    { font-size: .8125rem;  font-weight: 500; line-height: 1.125rem; }
.bsc-body-md     { font-size: .875rem;   line-height: 1.25rem; }
.bsc-body-sm     { font-size: .75rem;    line-height: 1.125rem; color: var(--md-on-surface-variant); }
.bsc-label {
    font-size: .6875rem; font-weight: 500; line-height: 1rem;
    letter-spacing: .05em; text-transform: uppercase;
    color: var(--md-on-surface-variant);
}

/* ---------- buttons ---------- */
.bsc-filled-btn {
    display: inline-flex; align-items: center; gap: .5rem;
    height: 40px; padding: 0 20px;
    border: 0; border-radius: var(--md-radius-pill);
    background: var(--md-primary); color: var(--md-on-primary);
    font-size: .875rem; font-weight: 500; text-decoration: none;
    transition: filter .15s ease, box-shadow .15s ease;
}
.bsc-filled-btn:hover { color: var(--md-on-primary); filter: brightness(.94); box-shadow: 0 4px 12px rgba(0, 0, 0, .16); }
.bsc-filled-btn:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 2px; }

.bsc-text-btn {
    height: 36px; padding: 0 14px; border: 0; background: transparent;
    color: var(--md-on-surface-variant); font-size: .8125rem; font-weight: 500;
    border-radius: var(--md-radius-pill);
    transition: background .12s ease, color .12s ease;
}
.bsc-text-btn:hover { background: var(--md-state); color: var(--md-on-surface); }
.bsc-text-btn:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }

/* ---------- surfaces ---------- */
.bsc-surface {
    background: var(--md-surface);
    border: 1px solid var(--md-outline-variant);
    border-radius: var(--md-radius);
    box-shadow: var(--md-shadow);
}

.bsc-metric {
    background: var(--md-surface);
    border: 1px solid var(--md-outline-variant);
    border-radius: var(--md-radius);
    padding: 14px 16px;
    transition: background .15s ease, border-color .15s ease;
}
.bsc-metric.is-clickable { cursor: pointer; }
.bsc-metric.is-clickable:hover {
    background: var(--md-surface-container-low);
    border-color: color-mix(in srgb, var(--bs-emphasis-color) 28%, transparent);
}
.bsc-metric.is-clickable:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 2px; }
.bsc-metric.is-active {
    background: var(--md-secondary-container);
    border-color: color-mix(in srgb, var(--md-primary) 40%, transparent);
}
.bsc-metric-icon {
    width: 36px; height: 36px; border-radius: var(--md-radius-pill);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    background: var(--md-secondary-container); color: var(--md-primary);
}
.bsc-metric-value {
    font-size: 1.5rem; font-weight: 500; line-height: 2rem;
    letter-spacing: -.01em; font-variant-numeric: tabular-nums;
}

/* ---------- toolbar (search + chips live inside the list card) ---------- */
.bsc-list-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px;
    border-bottom: 1px solid var(--md-outline-variant);
}
.bsc-toolbar {
    display: flex; flex-wrap: wrap; align-items: center; gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--md-outline-variant);
}
/* LONGER search bar — raise 560px if you want it even wider */
.bsc-toolbar .bsc-search { flex: 1 1 280px; max-width: 560px; }
.bsc-toolbar .bsc-chips { flex-basis: 100%; }

.bsc-search {
    display: flex; align-items: center; gap: 10px;
    height: 44px; padding: 0 16px;
    background: var(--md-surface-container);
    border: 1px solid transparent;
    border-radius: var(--md-radius-pill);
    transition: background .15s ease, border-color .15s ease;
}
.bsc-search i { color: var(--md-on-surface-variant); transition: color .15s ease; }
.bsc-search:focus-within { background: var(--md-surface); border-color: var(--md-primary); }
.bsc-search:focus-within i { color: var(--md-primary); }
.bsc-search input {
    flex: 1; min-width: 0; border: 0; background: transparent; outline: none;
    font: inherit; font-size: .875rem; color: var(--md-on-surface);
}
.bsc-search input::placeholder { color: var(--md-on-surface-variant); }

.bsc-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.bsc-chip {
    display: inline-flex; align-items: center; gap: 8px;
    height: 32px; padding: 0 12px;
    border: 1px solid var(--md-outline); border-radius: var(--md-radius-pill);
    background: transparent; color: var(--md-on-surface-variant);
    font-size: .8125rem; font-weight: 500; white-space: nowrap;
    transition: background .12s ease, color .12s ease, border-color .12s ease;
}
.bsc-chip:hover { background: var(--md-state); color: var(--md-on-surface); }
.bsc-chip:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }
.bsc-chip.active { background: var(--md-secondary-container); border-color: transparent; color: var(--md-on-secondary-container); }
.bsc-chip-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.bsc-chip-count {
    font-size: .6875rem; font-weight: 500; min-width: 1.25rem; text-align: center;
    padding: 1px 6px; border-radius: var(--md-radius-pill);
    background: color-mix(in srgb, currentColor 12%, transparent);
    font-variant-numeric: tabular-nums;
}

/* ---------- DataTables skin ---------- */
.bsc-md .dataTables_wrapper { color: var(--md-on-surface); }
.bsc-md table.dataTable { margin: 0 !important; }

.bsc-md table.dataTable > thead > tr > th {
    font-size: .6875rem; font-weight: 500; letter-spacing: .05em; text-transform: uppercase;
    color: var(--md-on-surface-variant); white-space: nowrap;
    padding: 10px 16px;
    border-bottom: 1px solid var(--md-outline-variant) !important;
}
.bsc-md table.dataTable > thead > tr > th.sorting { cursor: pointer; }
.bsc-md table.dataTable > thead > tr > th.sorting:hover { color: var(--md-on-surface); }
.bsc-md table.dataTable > thead > tr > th.bsc-col-actions { width: 52px; }

.bsc-md table.dataTable > tbody > tr > td {
    padding: 10px 16px; vertical-align: middle; background-color: transparent;
}
.bsc-md table.dataTable > tbody > tr.child > td { background: var(--md-surface-container-low); }
.bsc-md table.dataTable > tbody > tr[data-bsc-id] { cursor: pointer; }
.bsc-md table.dataTable > tbody > tr[data-bsc-id]:hover > td { background: var(--md-state); }
.bsc-md table.dataTable > tbody > tr[data-bsc-id].is-selected > td { background: var(--md-secondary-container); }
.bsc-md table.dataTable > tbody > tr[data-bsc-id].is-selected > td:first-child {
    box-shadow: inset 3px 0 0 var(--md-primary);
}
.bsc-md table.dataTable .dataTables_empty { padding: 48px 16px; color: var(--md-on-surface-variant); }

/* table cells */
.bsc-td-name { max-width: 380px; }
.bsc-td-muted { color: var(--md-on-surface-variant); font-size: .8125rem; }
.bsc-td-num { font-variant-numeric: tabular-nums; }
.bsc-td-score { text-align: right; }
.bsc-td-score .bsc-score { display: block; font-size: .9375rem; font-weight: 500; font-variant-numeric: tabular-nums; }
.bsc-td-score .bsc-linear {
    display: block; width: 88px; height: 4px; margin: 6px 0 0 auto;
    background: var(--md-surface-container); border-radius: 2px; overflow: hidden;
}
.bsc-td-score .bsc-linear > span { display: block; height: 100%; border-radius: 2px; }
.bsc-td-actions { text-align: right; }

.bsc-avatar {
    width: 36px; height: 36px; border-radius: var(--md-radius-pill); flex-shrink: 0;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .8125rem; font-weight: 500; letter-spacing: .02em;
}
.bsc-avatar-sm { width: 32px; height: 32px; font-size: .75rem; }

.bsc-assist {
    display: inline-flex; align-items: center;
    height: 26px; padding: 0 10px;
    border-radius: var(--md-radius-pill);
    font-size: .75rem; font-weight: 500; white-space: nowrap;
}

.bsc-icon-btn {
    width: 32px; height: 32px; border-radius: var(--md-radius-pill); border: 0;
    background: transparent; color: var(--md-on-surface-variant);
    display: inline-flex; align-items: center; justify-content: center;
    transition: background .12s ease, color .12s ease;
}
.bsc-icon-btn:hover { background: color-mix(in srgb, var(--bs-emphasis-color) 10%, transparent); color: var(--md-on-surface); }
.bsc-icon-btn:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }

/* footer (info + pagination) */
.bsc-md .bsc-dt-foot {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;
    padding: 10px 16px;
    border-top: 1px solid var(--md-outline-variant);
}
.bsc-md .bsc-dt-foot .dataTables_info { padding: 0; clear: none; font-size: .75rem; color: var(--md-on-surface-variant); }
.bsc-md .dataTables_paginate { margin: 0; }
.bsc-md .dataTables_paginate .pagination { margin: 0; gap: 4px; }
.bsc-md .dataTables_paginate .page-link {
    border: 0; border-radius: var(--md-radius-pill);
    min-width: 32px; height: 32px; padding: 0 10px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .8125rem; background: transparent; color: var(--md-on-surface-variant);
}
.bsc-md .dataTables_paginate .page-link:hover { background: var(--md-state); color: var(--md-on-surface); }
.bsc-md .dataTables_paginate .page-link:focus { box-shadow: none; }
.bsc-md .dataTables_paginate .page-link:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }
.bsc-md .dataTables_paginate .page-item.active .page-link {
    background: var(--md-secondary-container); color: var(--md-on-secondary-container);
}
.bsc-md .dataTables_paginate .page-item.disabled .page-link { opacity: .45; background: transparent; }

/* ---------- empty states ---------- */
.bsc-empty { padding: 48px 24px; text-align: center; color: var(--md-on-surface-variant); }
.bsc-empty-icon {
    width: 48px; height: 48px; margin: 0 auto 12px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 50%; background: var(--md-surface-container);
    color: var(--md-on-surface-variant);
}

/* ---------- detail panel ---------- */
.bsc-sticky { position: sticky; top: 1.25rem; }
@media (max-width: 991.98px) { .bsc-sticky { position: static; } }
.bsc-detail-pad { padding: 18px 20px 20px; }

/* Gauge: colored band, pointer on the band, value + status inside the hole.
   viewBox starts at 0 so CSS transform-origin maps 1:1 onto user units —
   the old "-8" offset shifted the rotation pivot off-centre. */
.bsc-gauge-wrap { position: relative; width: 100%; max-width: 240px; margin: 12px auto 0; }
.bsc-gauge-svg { width: 100%; height: auto; display: block; overflow: visible; }
.bsc-gauge-label { font-size: 9px; font-weight: 500; fill: var(--md-on-surface-variant); font-family: Roboto, sans-serif; }
.bsc-gauge-needle {
    transform-box: view-box;
    transform-origin: 120px 120px;
    transition: transform .55s cubic-bezier(.2, 0, 0, 1);
}
.bsc-gauge-needle line { stroke: var(--md-on-surface); stroke-width: 3; stroke-linecap: round; }
.bsc-gauge-needle .bsc-needle-halo { stroke: var(--md-surface); stroke-width: 6.5; }

.bsc-gauge-readout {
    position: absolute; left: 50%; top: 72%;
    transform: translate(-50%, -50%);
    width: 72%; text-align: center; pointer-events: none;
}
.bsc-gauge-value {
    font-size: 1.625rem; font-weight: 500; line-height: 2rem;
    letter-spacing: -.01em; font-variant-numeric: tabular-nums;
    color: var(--md-on-surface);
}
.bsc-gauge-cap { font-size: .75rem; line-height: 1rem; color: var(--md-on-surface-variant); }

.bsc-desc:empty { display: none; }

.bsc-readouts {
    display: grid; grid-template-columns: repeat(3, 1fr);
    background: var(--md-surface-container-low);
    border-radius: 12px; margin: 18px 0;
}
.bsc-readouts > div { padding: 12px 8px; text-align: center; }
.bsc-readouts > div + div { border-left: 1px solid var(--md-outline-variant); }
.bsc-ro-val { font-size: 1rem; font-weight: 500; font-variant-numeric: tabular-nums; }
.bsc-ro-lbl { margin-top: 2px; }

#bsc-persp { list-style: none; margin: 0; padding: 0; }
#bsc-persp li { display: flex; align-items: center; gap: 12px; min-height: 36px; }
.bsc-p-name { flex: 0 1 128px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.bsc-p-track { flex: 1 1 auto; height: 6px; border-radius: 3px; background: var(--md-surface-container); overflow: hidden; }
.bsc-p-track > div { height: 100%; border-radius: 3px; }
.bsc-p-val { flex: 0 0 48px; text-align: right; font-weight: 500; font-variant-numeric: tabular-nums; font-size: .8125rem; }

.bsc-dist { list-style: none; margin: 0; padding: 0; }
.bsc-dist li {
    display: flex; align-items: center; gap: 12px;
    min-height: 44px; padding: 6px 8px;
    border-radius: 10px; transition: background .12s ease;
}
.bsc-dist li.is-clickable { cursor: pointer; }
.bsc-dist li.is-clickable:hover { background: var(--md-state); }
.bsc-dist li.is-active { background: var(--md-secondary-container); }
.bsc-dist li:focus-visible { outline: 2px solid var(--md-primary); outline-offset: -2px; }
.bsc-dist-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.bsc-dist-meta { flex: 0 0 116px; display: flex; flex-direction: column; min-width: 0; }
.bsc-dist-track { flex: 1 1 auto; height: 6px; border-radius: 3px; background: var(--md-surface-container); overflow: hidden; }
.bsc-dist-track > div { height: 100%; border-radius: 3px; }
.bsc-dist-count { flex: 0 0 24px; text-align: right; font-weight: 500; font-variant-numeric: tabular-nums; font-size: .8125rem; }

.bsc-owner-row {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    margin-top: 16px; padding-top: 16px;
    border-top: 1px solid var(--md-outline-variant);
}
.bsc-period-chip {
    height: 28px; padding: 0 12px;
    border: 1px solid var(--md-outline); border-radius: var(--md-radius-pill);
    display: inline-flex; align-items: center;
    font-size: .75rem; font-weight: 500; color: var(--md-on-surface-variant);
    max-width: 46%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}

@media (max-width: 575.98px) {
    .bsc-p-name { flex-basis: 96px; }
}
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
 $fmt = static function ($n): string {
    $n = (float) $n;

    return $n == floor($n) ? number_format($n) : number_format($n, 1);
};

 $isHex = static fn (string $c): bool => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $c);
 $tint  = static fn (string $c): string => $isHex($c) ? $c . '1f' : "color-mix(in srgb, {$c} 12%, transparent)";

 $initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];

    return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
};

 $first    = $rows[0] ?? null;
 $fTh      = $first['threshold'] ?? null;
 $fColor   = $first['color'] ?? '#6c757d';
 $avgColor = $stats['avgThreshold']['color'] ?? '#0275d8';
 $totalBsc = max(1, (int) $stats['total']);
 $scale    = $gauge['scale'] ?? ['min' => 0.0, 'max' => 100.0];

/*
 | Needle angle — computed HERE, from the value and the scale, so the pointer
 | direction always agrees with the number on the dial. The needle is drawn
 | pointing straight up (mid-scale):
 |   -90deg = min (hard left) · 0deg = mid · +90deg = max (hard right)
 | Values above/below the scale are clamped, so 135% on a 0–100 dial pegs right.
 */
 $needleOf = static function ($value) use ($scale): float {
    $min = (float) ($scale['min'] ?? 0);
    $max = (float) ($scale['max'] ?? 100);
    if ($max <= $min) {
        return 0.0;
    }
    $f = ((float) $value - $min) / ($max - $min);

    return round(max(0.0, min(1.0, $f)) * 180.0 - 90.0, 2);
};

 $barOf = static fn ($pct): float => max(0.0, min(100.0, (float) $pct));

 $distById = [];
foreach ($distribution as $d) {
    $distById[(int) $d['id']] = $d;
}
?>

<div class="bsc-md">

<x-page-head>
    <div class="row align-items-center g-3">
        <div class="col min-w-0">
            <h2 class="bsc-headline mb-0"><?= lang('Bsc.balancedScorecards') ?></h2>
            <div class="bsc-body-sm mt-1"><?= lang('Bsc.reviewPerformance') ?></div>
        </div>
        <div class="col-auto d-flex align-items-center gap-2">
            <a class="bsc-outlined-btn" href="<?= esc($settingsLink ?? site_url(ADMIN_AREA . '/settings/bsc/')) ?>">
                <i data-lucide="sliders-horizontal" style="width:16px;height:16px;"></i>
                <span><?= lang('Bsc.settings') ?: 'BSC Settings' ?></span>
            </a>
            <a class="bsc-filled-btn" href="<?= esc($newLink ?? site_url(ADMIN_AREA . '/bsc/new')) ?>">
                <i data-lucide="plus" style="width:18px;height:18px;"></i>
                <span><?= lang('Bsc.newScorecard') ?></span>
            </a>
        </div>
    </div>
</x-page-head>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="bsc-metric is-clickable is-active h-100 d-flex align-items-center justify-content-between gap-3"
             data-stat-filter="all" role="button" tabindex="0">
            <div class="min-w-0">
                <div class="bsc-label"><?= lang('Bsc.scorecards') ?></div>
                <div class="bsc-metric-value"><?= (int) $stats['total'] ?></div>
            </div>
            <div class="bsc-metric-icon"><i data-lucide="layers" style="width:18px;height:18px;"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="bsc-metric h-100 d-flex align-items-center justify-content-between gap-3">
            <div class="min-w-0">
                <div class="bsc-label"><?= lang('Bsc.average') ?></div>
                <div class="bsc-metric-value" style="color:<?= esc($avgColor) ?>"><?= $fmt($stats['avg']) ?>%</div>
            </div>
            <div class="bsc-metric-icon" style="background:<?= esc($tint($avgColor)) ?>;color:<?= esc($avgColor) ?>">
                <i data-lucide="gauge" style="width:18px;height:18px;"></i>
            </div>
        </div>
    </div>
    <?php if ($stats['best'] !== null): ?>
        <div class="col-6 col-xl-3">
            <div class="bsc-metric is-clickable h-100 d-flex align-items-center justify-content-between gap-3"
                 data-stat-filter="thr:<?= (int) end($thresholds)['id'] ?>" role="button" tabindex="0">
                <div class="min-w-0">
                    <div class="bsc-label"><?= esc($stats['best']['label']) ?></div>
                    <div class="bsc-metric-value" style="color:<?= esc($stats['best']['color']) ?>"><?= (int) $stats['best']['count'] ?></div>
                </div>
                <div class="bsc-metric-icon" style="background:<?= esc($tint($stats['best']['color'])) ?>;color:<?= esc($stats['best']['color']) ?>">
                    <i data-lucide="trending-up" style="width:18px;height:18px;"></i>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($stats['worst'] !== null): ?>
        <div class="col-6 col-xl-3">
            <div class="bsc-metric is-clickable h-100 d-flex align-items-center justify-content-between gap-3"
                 data-stat-filter="thr:<?= (int) $thresholds[0]['id'] ?>" role="button" tabindex="0">
                <div class="min-w-0">
                    <div class="bsc-label"><?= esc($stats['worst']['label']) ?></div>
                    <div class="bsc-metric-value" style="color:<?= esc($stats['worst']['color']) ?>"><?= (int) $stats['worst']['count'] ?></div>
                </div>
                <div class="bsc-metric-icon" style="background:<?= esc($tint($stats['worst']['color'])) ?>;color:<?= esc($stats['worst']['color']) ?>">
                    <i data-lucide="alert-triangle" style="width:18px;height:18px;"></i>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7 col-xl-8">
        <div class="bsc-surface">
            <?php if ($rows === []): ?>
                <div class="bsc-empty">
                    <div class="bsc-empty-icon"><i data-lucide="clipboard-list" style="width:22px;height:22px;"></i></div>
                    <div class="bsc-title-md mb-1">No scorecards yet</div>
                    <div class="bsc-body-sm">Create a scorecard to start tracking performance.</div>
                </div>
            <?php else: ?>
                <div class="bsc-list-head">
                    <span class="bsc-title-sm">Scorecards</span>
                    <span class="bsc-body-sm"><span id="bsc-count-shown"><?= count($rows) ?></span> of <?= count($rows) ?></span>
                </div>

                <div class="bsc-toolbar">
                    <div class="bsc-search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="bsc-search" placeholder="Search scorecards, owners, periods…" aria-label="Search scorecards">
                    </div>
                    <button type="button" id="bsc-clear" class="bsc-text-btn d-none">Clear</button>
                    <div class="bsc-chips" id="bsc-pills">
                        <button type="button" class="bsc-chip active" data-value="" aria-pressed="true">
                            All <span class="bsc-chip-count"><?= count($rows) ?></span>
                        </button>
                        <?php foreach ($thresholds as $t): ?>
                            <?php $cnt = (int) ($distById[(int) $t['id']]['count'] ?? 0); ?>
                            <button type="button" class="bsc-chip" data-value="<?= (int) $t['id'] ?>" aria-pressed="false">
                                <span class="bsc-chip-dot" style="background:<?= esc($t['color']) ?>"></span>
                                <?= esc($t['label']) ?>
                                <span class="bsc-chip-count"><?= $cnt ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <table id="bsc-table" class="table align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>Scorecard</th>
                            <th data-priority="4">Owner</th>
                            <th data-priority="5">Period</th>
                            <th data-priority="6" class="text-end bsc-col-kpis">KPIs</th>
                            <th data-priority="2" class="text-end bsc-col-score">Score</th>
                            <th data-priority="3" class="bsc-col-status">Status</th>
                            <th data-priority="1" class="text-end bsc-col-actions" aria-label="Actions"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php
                            $th    = $row['threshold'];
                            $color = $row['color'];
                            $sel   = $first !== null && (int) $first['id'] === (int) $row['id'];
                            $persp = json_encode($row['perspectives']);
                            ?>
                            <tr class="<?= $sel ? 'is-selected' : '' ?>"
                                data-bsc-id="<?= (int) $row['id'] ?>"
                                data-threshold-id="<?= (int) ($th['id'] ?? 0) ?>"
                                data-name="<?= esc($row['name']) ?>"
                                data-period="<?= esc($row['period']) ?>"
                                data-owner="<?= esc($row['owner']) ?>"
                                data-initials="<?= esc($initials($row['owner'])) ?>"
                                data-kpis="<?= (int) $row['kpis'] ?>"
                                data-persp-count="<?= count($row['perspectives']) ?>"
                                data-overall="<?= $fmt($row['overall']) ?>"
                                data-needle="<?= $needleOf($row['overall']) ?>"
                                data-color="<?= esc($color) ?>"
                                data-label="<?= esc($th['label'] ?? 'No threshold') ?>"
                                data-description="<?= esc($th['description'] ?? '') ?>"
                                data-pill-bg="<?= esc($tint($color)) ?>"
                                data-best-name="<?= esc($row['best']['name'] ?? '') ?>"
                                data-best-ach="<?= $fmt($row['best']['achievement'] ?? 0) ?>"
                                data-best-color="<?= esc($row['best']['color'] ?? '#6c757d') ?>"
                                data-perspectives="<?= esc($persp) ?>"
                                tabindex="0">
                                <td class="bsc-td-name">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <span class="bsc-avatar bsc-avatar-sm" style="background:<?= esc($tint($color)) ?>;color:<?= esc($color) ?>"><?= esc($initials($row['owner'])) ?></span>
                                        <span class="bsc-title-md text-truncate d-block min-w-0"><?= esc($row['name']) ?></span>
                                    </div>
                                </td>
                                <td class="bsc-td-muted"><?= esc($row['owner']) ?></td>
                                <td class="bsc-td-muted"><?= esc($row['period']) ?></td>
                                <td class="bsc-td-num text-end"><?= (int) $row['kpis'] ?></td>
                                <td class="bsc-td-score" data-order="<?= (float) $row['overall'] ?>">
                                    <span class="bsc-score" style="color:<?= esc($color) ?>"><?= $fmt($row['overall']) ?>%</span>
                                    <span class="bsc-linear" aria-hidden="true">
                                        <span style="width:<?= $barOf($row['pct']) ?>%;background:<?= esc($color) ?>"></span>
                                    </span>
                                </td>
                                <td data-order="<?= (int) ($th['id'] ?? 0) ?>">
                                    <span class="bsc-assist" style="background:<?= esc($tint($color)) ?>;color:<?= esc($color) ?>"><?= esc($th['label'] ?? 'No threshold') ?></span>
                                </td>
                                <td class="bsc-td-actions">
                                    <div class="dropdown" onclick="event.stopPropagation();">
                                        <button class="bsc-icon-btn" data-bs-toggle="dropdown" aria-label="More actions">
                                            <i data-lucide="more-vertical" style="width:18px;height:18px;"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" href="#"><i data-lucide="eye" class="icon-sm me-2"></i>View details</a></li>
                                            <li><a class="dropdown-item" href="#"><i data-lucide="pencil" class="icon-sm me-2"></i>Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item text-danger" href="#"><i data-lucide="trash-2" class="icon-sm me-2"></i>Delete</a></li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-5 col-xl-4">
        <?php if ($first !== null): ?>
            <?php
            $gCx   = (float) ($gauge['cx'] ?? 120);
            $gCy   = (float) ($gauge['cy'] ?? 120);
            $gHole = 62.0;   // donut hole radius
            $gNa   = 66.0;   // pointer inner radius (rides on the band)
            $gNb   = 100.0;  // pointer outer radius
            $rLbl  = 110.0;
            $minA  = deg2rad(180);
            $maxA  = deg2rad(0);
            ?>
            <div class="bsc-surface bsc-sticky" id="bsc-side" aria-live="polite">
                <div class="bsc-detail-pad">
                    <div class="min-w-0 mb-1">
                        <div class="bsc-label mb-1">Performance</div>
                        <h3 class="bsc-panel-title text-truncate mb-0" id="bsc-name"><?= esc($first['name']) ?></h3>
                        <div class="bsc-body-sm" id="bsc-period"><?= esc($first['period']) ?></div>
                    </div>

                    <div class="bsc-gauge-wrap">
                        <svg class="bsc-gauge-svg" viewBox="0 0 240 130" role="img" aria-label="Overall performance">
                            <?php foreach ($gauge['bands'] as $band): ?>
                                <path fill="<?= esc($band['color']) ?>" d="<?= esc($band['path']) ?>"></path>
                            <?php endforeach; ?>

                            <circle cx="<?= $gCx ?>" cy="<?= $gCy ?>" r="<?= $gHole ?>" fill="var(--md-surface)"></circle>

                            <?php foreach ($gauge['marks'] as $m): ?>
                                <text class="bsc-gauge-label" x="<?= $m['x'] ?>" y="<?= $m['y'] ?>"
                                      text-anchor="middle" dominant-baseline="central"><?= (int) $m['value'] ?></text>
                            <?php endforeach; ?>

                            <text class="bsc-gauge-label" x="<?= round($gCx + $rLbl * cos($minA), 1) ?>" y="<?= round($gCy - $rLbl * sin($minA), 1) ?>"
                                  text-anchor="middle" dominant-baseline="central"><?= (int) $scale['min'] ?></text>
                            <text class="bsc-gauge-label" x="<?= round($gCx + $rLbl * cos($maxA), 1) ?>" y="<?= round($gCy - $rLbl * sin($maxA), 1) ?>"
                                  text-anchor="middle" dominant-baseline="central"><?= (int) $scale['max'] ?></text>

                            <g id="bsc-needle" class="bsc-gauge-needle"
                               style="transform: rotate(<?= $needleOf($first['overall']) ?>deg); transform-origin: <?= $gCx ?>px <?= $gCy ?>px;">
                                <line class="bsc-needle-halo" x1="<?= $gCx ?>" y1="<?= $gCy - $gNa ?>" x2="<?= $gCx ?>" y2="<?= $gCy - $gNb ?>"></line>
                                <line x1="<?= $gCx ?>" y1="<?= $gCy - $gNa ?>" x2="<?= $gCx ?>" y2="<?= $gCy - $gNb ?>"></line>
                            </g>
                        </svg>

                        <div class="bsc-gauge-readout">
                            <div class="bsc-gauge-value"><span id="bsc-score-num"><?= $fmt($first['overall']) ?>%</span></div>
                            <div class="bsc-gauge-cap" id="bsc-gauge-cap"><?= esc($fTh['label'] ?? 'No threshold') ?></div>
                        </div>
                    </div>

                    <div class="bsc-body-sm text-center mt-2 bsc-desc" id="bsc-desc"><?= esc($fTh['description'] ?? '') ?></div>

                    <div class="bsc-readouts">
                        <div>
                            <div class="bsc-ro-val"><span id="bsc-kpis"><?= (int) $first['kpis'] ?></span></div>
                            <div class="bsc-ro-lbl bsc-label">KPIs</div>
                        </div>
                        <div>
                            <div class="bsc-ro-val"><span id="bsc-persp-count"><?= count($first['perspectives']) ?></span></div>
                            <div class="bsc-ro-lbl bsc-label">Perspectives</div>
                        </div>
                        <div>
                            <div class="bsc-ro-val" id="bsc-best-val" style="color:<?= esc($first['best']['color'] ?? '#6c757d') ?>"><?= $fmt($first['best']['achievement'] ?? 0) ?>%</div>
                            <div class="bsc-ro-lbl bsc-label" id="bsc-best-lbl"><?= esc($first['best']['name'] ?? 'Best') ?></div>
                        </div>
                    </div>

                    <div class="bsc-label mb-2">Perspectives</div>
                    <ul id="bsc-persp">
                        <?php foreach ($first['perspectives'] as $p): ?>
                            <li>
                                <span class="bsc-p-name bsc-body-md"><?= esc($p['name']) ?></span>
                                <div class="bsc-p-track"><div style="width:<?= $p['pct'] ?>%;background:<?= esc($p['color']) ?>"></div></div>
                                <span class="bsc-p-val" style="color:<?= esc($p['color']) ?>"><?= $fmt($p['achievement']) ?>%</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="bsc-owner-row">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <span class="bsc-avatar" id="bsc-avatar" style="background:<?= esc($tint($fColor)) ?>;color:<?= esc($fColor) ?>"><?= esc($initials($first['owner'])) ?></span>
                            <div class="min-w-0">
                                <div class="bsc-title-sm text-truncate" id="bsc-owner"><?= esc($first['owner']) ?></div>
                                <div class="bsc-body-sm">Owner</div>
                            </div>
                        </div>
                        <span class="bsc-period-chip" id="bsc-period-pill"><?= esc($first['period']) ?></span>
                    </div>
                </div>
            </div>

            <div class="bsc-surface mt-3">
                <div class="bsc-detail-pad">
                    <div class="bsc-label mb-2">Distribution</div>
                    <ul class="bsc-dist" id="bsc-dist">
                        <?php foreach ($distribution as $d): ?>
                            <?php $active = $fTh !== null && (int) $d['id'] === (int) $fTh['id']; ?>
                            <li data-threshold-id="<?= (int) $d['id'] ?>" role="button" tabindex="0"
                                class="is-clickable<?= $active ? ' is-active' : '' ?>">
                                <span class="bsc-dist-dot" style="background:<?= esc($d['color']) ?>"></span>
                                <div class="bsc-dist-meta">
                                    <span class="bsc-title-sm"><?= esc($d['label']) ?></span>
                                    <span class="bsc-body-sm"><?= esc($d['range']) ?></span>
                                </div>
                                <div class="bsc-dist-track">
                                    <div style="width:<?= round($d['count'] / $totalBsc * 100) ?>%;background:<?= esc($d['color']) ?>"></div>
                                </div>
                                <span class="bsc-dist-count"><?= (int) $d['count'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <div class="bsc-surface bsc-sticky">
                <div class="bsc-empty">
                    <div class="bsc-empty-icon"><i data-lucide="gauge" style="width:22px;height:22px;"></i></div>
                    <div class="bsc-title-md mb-1">No performance to show</div>
                    <div class="bsc-body-sm">Create a scorecard to see details here.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<!-- DataTables (remove any of these your master layout already bundles) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
(function () {
    function byId(id) { return document.getElementById(id); }

    function esc(text) {
        var d = document.createElement('div');
        d.textContent = String(text);
        return d.innerHTML;
    }

    // Row nodes in original DOM order — DataTables data indexes match this order.
    var rowNodes  = Array.prototype.slice.call(document.querySelectorAll('#bsc-table tbody tr[data-bsc-id]'));
    var search    = byId('bsc-search');
    var clearBtn  = byId('bsc-clear');
    var pills     = Array.prototype.slice.call(document.querySelectorAll('#bsc-pills .bsc-chip'));
    var thrFilter = '';
    var table     = null;

    /* ---------- detail panel ---------- */
    function select(row, reveal) {
        if (!row || !byId('bsc-name')) return;

        var d = row.dataset;
        rowNodes.forEach(function (r) {
            r.classList.toggle('is-selected', r === row);
        });

        byId('bsc-name').textContent   = d.name;
        byId('bsc-period').textContent = d.period;

        byId('bsc-score-num').textContent = d.overall + '%';
        byId('bsc-gauge-cap').textContent = d.label;

        // d.needle is pre-computed per row in PHP: -90 = min … +90 = max (clamped).
        byId('bsc-needle').style.transform = 'rotate(' + d.needle + 'deg)';

        byId('bsc-desc').textContent        = d.description;
        byId('bsc-kpis').textContent        = d.kpis;
        byId('bsc-persp-count').textContent = d.perspCount;

        var bestVal = byId('bsc-best-val');
        bestVal.textContent = d.bestAch + '%';
        bestVal.style.color = d.bestColor;
        byId('bsc-best-lbl').textContent = d.bestName;

        var list = byId('bsc-persp');
        list.innerHTML = '';
        JSON.parse(d.perspectives).forEach(function (p) {
            var li = document.createElement('li');
            li.innerHTML =
                '<span class="bsc-p-name bsc-body-md">' + esc(p.name) + '</span>' +
                '<div class="bsc-p-track"><div style="width:' + p.pct + '%;background:' + p.color + '"></div></div>' +
                '<span class="bsc-p-val" style="color:' + p.color + '">' + p.achievement + '%</span>';
            list.appendChild(li);
        });

        var av = byId('bsc-avatar');
        av.textContent      = d.initials;
        av.style.background = d.pillBg;
        av.style.color      = d.color;

        byId('bsc-owner').textContent       = d.owner;
        byId('bsc-period-pill').textContent = d.period;

        document.querySelectorAll('#bsc-dist li').forEach(function (li) {
            li.classList.toggle('is-active', li.dataset.thresholdId === d.thresholdId);
        });

        // On phones the detail panel sits below the list — bring it into view.
        if (reveal && window.innerWidth < 992) {
            var side = byId('bsc-side');
            if (side) side.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    // Row selection via delegation — survives DataTables paging/reordering.
    var tbody = document.querySelector('#bsc-table tbody');
    if (tbody) {
        tbody.addEventListener('click', function (e) {
            if (e.target.closest('.dropdown, .dtr-control, .child')) return;
            var tr = e.target.closest('tr[data-bsc-id]');
            if (tr) select(tr, true);
        });
        tbody.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            if (e.target.tagName !== 'TR') return;
            e.preventDefault();
            select(e.target, true);
        });
    }

    /* ---------- chips + metric cards ---------- */
    function setStatActive(filter) {
        document.querySelectorAll('.bsc-metric.is-clickable').forEach(function (card) {
            var match = (filter === '' && card.dataset.statFilter === 'all')
                || card.dataset.statFilter === 'thr:' + filter;
            card.classList.toggle('is-active', match);
        });
    }

    function updateClear() {
        if (!clearBtn) return;
        var q = search ? search.value.trim() : '';
        clearBtn.classList.toggle('d-none', !q && thrFilter === '');
    }

    pills.forEach(function (btn) {
        btn.addEventListener('click', function () {
            pills.forEach(function (b) {
                var on = b === btn;
                b.classList.toggle('active', on);
                b.setAttribute('aria-pressed', on ? 'true' : 'false');
            });
            thrFilter = btn.dataset.value;
            setStatActive(thrFilter);
            if (table) table.draw();   // re-applies search + threshold filter
            updateClear();
        });
    });

    if (search) {
        search.addEventListener('input', function () {
            if (table) table.search(this.value).draw();
            updateClear();
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', function () {
            if (search) search.value = '';
            if (table) table.search('').draw();
            var all = document.querySelector('#bsc-pills .bsc-chip[data-value=""]');
            if (all) all.click();
            updateClear();
        });
    }

    document.querySelectorAll('.bsc-metric.is-clickable').forEach(function (card) {
        function go() {
            var filter = card.dataset.statFilter;
            if (!filter || filter === 'all') {
                if (clearBtn) clearBtn.click();
                return;
            }
            var pill = document.querySelector('#bsc-pills .bsc-chip[data-value="' + filter.split(':')[1] + '"]');
            if (pill) pill.click();
        }
        card.addEventListener('click', go);
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
        });
    });

    document.querySelectorAll('#bsc-dist li').forEach(function (li) {
        function go() {
            var pill = document.querySelector('#bsc-pills .bsc-chip[data-value="' + li.dataset.thresholdId + '"]');
            if (pill) pill.click();
        }
        li.addEventListener('click', go);
        li.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); go(); }
        });
    });

    /* ---------- DataTables ---------- */
    function onDraw() {
        if (!table) return;

        var applied = table.rows({ search: 'applied' }).nodes().toArray();
        var shown = byId('bsc-count-shown');
        if (shown) shown.textContent = applied.length;

        // Keep a valid selection when filters/paging hide the current row.
        var sel = document.querySelector('#bsc-table tr.is-selected');
        if (applied.length && (!sel || applied.indexOf(sel) === -1)) {
            select(applied[0]);
        }
    }

    function initDataTable() {
        if (!document.getElementById('bsc-table')) return;
        if (!(window.jQuery && jQuery.fn.DataTable)) {
            if (window.console) console.warn('DataTables not loaded — table renders without search/sort/paging.');
            return;
        }
        var $ = window.jQuery;

        // Status chips filter: threshold id lives on each <tr>.
        $.fn.dataTable.ext.search.push(function (settings, data, index) {
            if (thrFilter === '') return true;
            var tr = rowNodes[index];
            return !!tr && tr.getAttribute('data-threshold-id') === thrFilter;
        });

        table = $('#bsc-table').DataTable({
            dom: 'rt<"bsc-dt-foot"ip>',
            autoWidth: false,
            paging: rowNodes.length > 10,
            pageLength: 10,
            order: [],
            responsive: true,          // columns collapse into +/– rows on small screens
            columnDefs: [
                { targets: 'bsc-col-actions', orderable: false, searchable: false },
                { targets: 'bsc-col-score',   type: 'num' },   // sorts by td[data-order]
                { targets: 'bsc-col-status',  type: 'num' },
                { targets: 'bsc-col-kpis',    type: 'num' }
            ],
            language: {
                info:       'Showing _START_–_END_ of _TOTAL_',
                infoFiltered: ' · from _MAX_',
                infoEmpty:  'No scorecards to show',
                zeroRecords: 'No matching scorecards — try a different search or filter.',
                paginate:   { previous: '‹', next: '›' }
            }
        });

        table.on('draw', onDraw);
        if (search && search.value) table.search(search.value);
        table.draw();
    }

    // Init immediately if the libs are ready; otherwise wait for window load
    // (covers layouts that print this section before their own scripts).
    if (window.jQuery && jQuery.fn.DataTable) {
        initDataTable();
    } else {
        window.addEventListener('load', initDataTable);
    }

    updateClear();

    if (window.lucide) lucide.createIcons();
})();
</script>
<?php $this->endSection() ?>