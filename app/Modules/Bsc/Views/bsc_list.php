<?php

use App\Modules\Bsc\Constants\ScorecardStatus;

$this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<!-- DataTables + Responsive (Bootstrap 5 theme). Remove if your master layout already bundles them. -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
/* =====================================================================
   Balanced Scorecards â€” design system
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
/* LONGER search bar â€” raise 560px if you want it even wider */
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
/* Selection reads as a thin accent edge, not a full-row colour wash. */
.bsc-md table.dataTable > tbody > tr[data-bsc-id].is-selected > td { background: transparent; }
.bsc-md table.dataTable > tbody > tr[data-bsc-id].is-selected:hover > td { background: var(--md-state); }
.bsc-md table.dataTable > tbody > tr[data-bsc-id].is-selected > td:first-child {
    box-shadow: inset 3px 0 0 var(--bsc-row-color, var(--md-primary));
}
.bsc-md table.dataTable .dataTables_empty { padding: 48px 16px; color: var(--md-on-surface-variant); }

/* table cells. Rows are never flooded with the threshold colour. */
.bsc-td-name { max-width: 380px; }
/* The title is the primary way to select a scorecard, so it reads as a target
   rather than plain text, and shows a clear focus ring for keyboard users. */
.bsc-row-title { cursor: pointer; }
.bsc-row-title:hover { text-decoration: underline; text-underline-offset: 3px; }
.bsc-row-title:focus-visible {
    outline: 2px solid var(--md-primary); outline-offset: 2px; border-radius: 4px;
}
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
.bsc-avatar-sm { width: 28px; height: 28px; font-size: .6875rem; }

.bsc-assist {
    display: inline-flex; align-items: center;
    height: 26px; padding: 0 10px;
    border-radius: var(--md-radius-pill);
    font-size: .75rem; font-weight: 500; white-space: nowrap;
}

/* Publish state of the scorecard itself â€” Active once published, Draft while
   it is still being edited. Deliberately independent of the performance band
   colour in the Score column, so the two never get confused. */
.bsc-td-status { white-space: nowrap; }
.bsc-status-badge {
    display: inline-flex; align-items: center; gap: 6px;
    height: 26px; padding: 0 10px;
    border-radius: var(--md-radius-pill);
    font-size: .75rem; font-weight: 500; white-space: nowrap;
}
.bsc-status-badge i, .bsc-status-badge svg { width: 14px; height: 14px; }
.bsc-status-badge.is-live  { background: #dcfce7; color: #166534; }
.bsc-status-badge.is-draft { background: #eef0f3; color: #5a6472; }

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
/* The side panel is taller than the viewport. Pinning only the first card left
   the Distribution card stranded below the fold, so the whole column sticks and
   scrolls on its own instead. */
.bsc-sticky-col {
    position: sticky; top: 1.25rem;
    max-height: calc(100vh - 2.5rem);
    overflow-y: auto;
    overscroll-behavior: contain;
    padding-right: 4px;
}
@media (max-width: 991.98px) {
    .bsc-sticky-col { position: static; max-height: none; overflow: visible; padding-right: 0; }
}
.bsc-detail-pad { padding: 18px 20px 20px; }

/* ---------- shared semicircular dial ---------- */
/* Mirrored from assets/new.css so this page does not have to pull in the whole
   builder stylesheet. Fluid width so the dial scales with the side column
   instead of sitting at one fixed size until it overflows on narrow screens. */
.bsc-dial {
    width: 100%;
    max-width: clamp(150px, 46vw, 240px);
    margin: 10px auto 0;
}
.bsc-dial-svg { width: 100%; height: auto; display: block; overflow: visible; }
/* Below lg the panel is no longer a sidebar, so the dial gets the full column
   and stops competing with the rest of the card. */
@media (max-width: 991.98px) {
    .bsc-dial { max-width: 320px; }
}
@media (max-width: 575.98px) {
    .bsc-dial { max-width: 100%; }
}
.bsc-dial-tick {
    font-size: 11px; font-weight: 500; font-family: Roboto, sans-serif;
    fill: var(--md-on-surface-variant);
}
/* The needle is white so it reads as a pointer sitting ON the coloured bands
   rather than another band. A soft drop shadow keeps it visible on the pale
   bands too, which white-on-white would otherwise lose. */
.bsc-dial-needle {
    transform-box: view-box;
    transition: transform .55s cubic-bezier(.2, 0, 0, 1);
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .45));
}
.bsc-dial-needle line { stroke: #fff; stroke-width: 3.5; stroke-linecap: round; }
.bsc-dial-hub { fill: #fff; filter: drop-shadow(0 1px 2px rgba(0, 0, 0, .45)); }
.bsc-dial-value {
    font-size: 19px; font-weight: 700; font-family: Roboto, sans-serif;
    font-variant-numeric: tabular-nums;
}
.bsc-dial-caption {
    font-size: 11px; font-weight: 500; font-family: Roboto, sans-serif;
    fill: var(--md-on-surface-variant);
}

/* Gauge: colored band, pointer on the band, value + status inside the hole.
   viewBox starts at 0 so CSS transform-origin maps 1:1 onto user units â€”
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

/* numeric range of the matched threshold, straight from BSC Settings */
.bsc-gauge-range {
    display: block; width: fit-content; margin: 10px auto 0; padding: 3px 10px;
    border-radius: var(--md-radius-pill);
    background: var(--md-surface-container); color: var(--md-on-surface-variant);
    font-size: .6875rem; font-weight: 500; letter-spacing: .02em;
    font-variant-numeric: tabular-nums;
}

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

/* ---------- scorecard versions (mirrored from assets/new.css) ----------
   This page mirrors the shared stylesheet instead of loading it whole, so the
   version caret, pill and dropdown have to be declared here as well — without
   them the caret rendered as an unstyled button and the panel had no styling. */
.bsc-ver-caret {
    width: 20px; height: 20px; flex-shrink: 0;
    display: inline-flex; align-items: center; justify-content: center;
    border: 0; border-radius: 6px; padding: 0;
    background: var(--md-surface-container);
    color: var(--md-on-surface-variant);
    cursor: pointer;
    transition: transform .18s ease, background .15s ease, color .15s ease;
}
.bsc-ver-caret:hover { background: var(--md-state); color: var(--md-on-surface); }
.bsc-ver-caret:focus-visible { outline: 2px solid var(--md-primary); outline-offset: 1px; }
.bsc-ver-caret i { transition: transform .18s ease; }
.bsc-ver-caret.is-open i { transform: rotate(90deg); }

.bsc-ver-pill {
    flex-shrink: 0;
    font-size: .625rem; font-weight: 600; letter-spacing: .03em;
    padding: 2px 7px; border-radius: 999px;
    background: var(--md-surface-container); color: var(--md-on-surface-variant);
    border: 1px solid var(--md-outline-variant);
}

/* The version list is a dropdown inside the name cell: a second <tr> would
   break DataTables ("Incorrect column count"). */
.bsc-ver-panel {
    margin-top: 6px;
    border: 1px solid var(--md-outline-variant);
    border-radius: 10px;
    background: var(--md-surface-container-low, #f8fafd);
    overflow: hidden;
    max-width: 460px;
}
.bsc-ver-panel[hidden] { display: none; }

.bsc-ver-item {
    display: flex; align-items: center; gap: 8px;
    padding: 7px 10px; text-decoration: none; color: inherit;
    transition: background .12s ease;
}
.bsc-ver-item + .bsc-ver-item { border-top: 1px solid var(--md-outline-variant); }
.bsc-ver-item:hover { background: var(--md-state); text-decoration: none; }
.bsc-ver-item:focus-visible { outline: 2px solid var(--md-primary); outline-offset: -2px; }

.bsc-ver-item-label {
    font-size: .75rem; font-weight: 600; min-width: 42px;
    font-variant-numeric: tabular-nums;
}

.bsc-ver-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.bsc-ver-dot.is-draft { background: #f59e0b; }
.bsc-ver-dot.is-live  { background: #16a34a; }

.bsc-ver-item-date {
    font-size: .6875rem; color: var(--md-on-surface-variant);
    font-variant-numeric: tabular-nums; white-space: nowrap;
}

.bsc-ver-item-reason {
    font-size: .6875rem; color: var(--md-on-surface-variant);
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    min-width: 0; flex: 1;
}

.bsc-ver-item-go {
    margin-left: auto; font-size: .625rem;
    color: var(--md-on-surface-variant); flex-shrink: 0;
    transition: transform .15s ease;
}
.bsc-ver-item:hover .bsc-ver-item-go { transform: translateX(2px); color: var(--md-primary); }

.bsc-ver-panel-all {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 10px;
    border-top: 1px solid var(--md-outline-variant);
    background: var(--md-surface);
    font-size: .6875rem; font-weight: 500; color: var(--md-primary);
    text-decoration: none;
}
.bsc-ver-panel-all:hover { background: var(--md-state); text-decoration: none; }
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
 | Needle angle â€” computed HERE, from the value and the scale, so the pointer
 | direction always agrees with the number on the dial. The needle is drawn
 | pointing straight up (mid-scale):
 |   -90deg = min (hard left) Â· 0deg = mid Â· +90deg = max (hard right)
 | Values above/below the scale are clamped, so 135% on a 0â€“100 dial pegs right.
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

/*
 * Dial needle angle. The semicircular dial sweeps only 180deg (-90 = scale min,
 * 0 = mid, +90 = scale max). It previously reused a 360deg "watch" angle that
 * no longer matched the rendered dial, so the needle pointed at the wrong spot
 * and stopped tracking the selected scorecard. Must stay in sync with $gAngle in
 * partials/_performance_gauge.php.
 */
$dialAngle = static function ($value) use ($scale): float {
    $min  = (float) ($scale['min'] ?? 0.0);
    $max  = (float) ($scale['max'] ?? 100.0);
    $span = max(0.0001, $max - $min);

    $f = ((float) $value - $min) / $span;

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
                 data-stat-filter="thr:<?= (int) $stats['best']['id'] ?>" role="button" tabindex="0"
                 title="<?= esc(($stats['best']['range'] ?? '') !== '' ? $stats['best']['label'] . ' Â· ' . $stats['best']['range'] : $stats['best']['label']) ?>">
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
                 data-stat-filter="thr:<?= (int) $stats['worst']['id'] ?>" role="button" tabindex="0"
                 title="<?= esc(($stats['worst']['range'] ?? '') !== '' ? $stats['worst']['label'] . ' Â· ' . $stats['worst']['range'] : $stats['worst']['label']) ?>">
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
                        <input type="search" id="bsc-search" placeholder="Search scorecards, owners, periodsâ€¦" aria-label="Search scorecards">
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
                            $isDraftRow = (string) ($row['status'] ?? ScorecardStatus::DRAFT) === ScorecardStatus::DRAFT;
                            ?>
                            <tr class="<?= $sel ? 'is-selected' : '' ?>"
                                style="--bsc-row-color:<?= esc($color) ?>"
                                data-bsc-id="<?= (int) $row['id'] ?>"
                                data-threshold-id="<?= (int) ($th['id'] ?? 0) ?>"
                                data-name="<?= esc($row['name']) ?>"
                                data-period="<?= esc($row['period']) ?>"
                                data-owner="<?= esc($row['owner']) ?>"
                                data-initials="<?= esc($initials($row['owner'])) ?>"
                                data-kpis="<?= (int) $row['kpis'] ?>"
                                data-persp-count="<?= count($row['perspectives']) ?>"
                                data-overall="<?= $fmt($row['overall']) ?>"
                                data-needle="<?= (float) $dialAngle((float) $row['overall']) ?>"
                                data-color="<?= esc($color) ?>"
                                data-label="<?= esc($th['label'] ?? 'No threshold') ?>"
                                data-range="<?= esc($th['range'] ?? '') ?>"
                                data-description="<?= esc($th['description'] ?? '') ?>"
                                data-pill-bg="<?= esc($tint($color)) ?>"
                                data-best-name="<?= esc($row['best']['name'] ?? '') ?>"
                                data-best-ach="<?= $fmt($row['best']['achievement'] ?? 0) ?>"
                                data-best-color="<?= esc($row['best']['color'] ?? '#6c757d') ?>"
                                data-perspectives="<?= esc($persp) ?>"
                                data-show-url="<?= esc(($row['hashId'] ?? '') !== '' ? site_url(ADMIN_AREA . '/bsc/show/' . (string) $row['hashId']) : '') ?>"
                                tabindex="0">
                                <td class="bsc-td-name">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <?php /* One scorecard = many versions. The caret reveals its
                                                 earlier versions underneath, so a new version never
                                                 reads as a separate scorecard. */ ?>
                                        <?php if (($row['versions'] ?? []) !== []): ?>
                                            <button type="button" class="bsc-ver-caret" data-ver-toggle
                                                    aria-expanded="false"
                                                    aria-label="<?= esc(lang('Bsc.showVersions')) ?>">
                                                <i class="fas fa-chevron-right fa-12"></i>
                                            </button>
                                        <?php endif; ?>

                                        <span class="bsc-avatar bsc-avatar-sm" style="background:<?= esc($tint($color)) ?>;color:<?= esc($color) ?>"><?= esc($initials($row['owner'])) ?></span>
                                        <?php if (($row['hashId'] ?? '') !== ''): ?>
                                            <?php /* The title is the primary way into the scorecard, so it is a
                                                     real anchor: middle-click, ctrl-click and "open in new
                                                     tab" all work, and it stays reachable without JS. */ ?>
                                            <a class="bsc-title-md bsc-row-title text-truncate d-block min-w-0"
                                               data-bsc-title
                                               href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . (string) $row['hashId'])) ?>"
                                               title="Show <?= esc($row['name']) ?>"><?= esc($row['name']) ?></a>
                                        <?php else: ?>
                                            <span class="bsc-title-md bsc-row-title text-truncate d-block min-w-0"
                                                  data-bsc-title
                                                  title="Show <?= esc($row['name']) ?>"><?= esc($row['name']) ?></span>
                                        <?php endif; ?>

                                        <span class="bsc-ver-pill" title="<?= esc(lang('Bsc.versionHistory')) ?>">
                                            <?= esc($row['label'] ?? 'v1.0') ?>
                                        </span>
                                    </div>

                                    <?php /* Earlier versions live INSIDE this cell, not in an
                                             extra <tr>. A second row would break DataTables:
                                             it counts <td> elements and ignores colspan, so a
                                             1-cell row against 7 columns raises "Incorrect
                                             column count". Keeping it here also means the
                                             versions survive sorting, paging and Responsive. */ ?>
                                    <?php if (($row['versions'] ?? []) !== []): ?>
                                        <div class="bsc-ver-panel" data-ver-panel hidden>
                                            <?php foreach ($row['versions'] as $subVersion): ?>
                                                <a class="bsc-ver-item"
                                                   href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . (string) $subVersion['hashId'])) ?>">
                                                    <span class="bsc-ver-item-label"><?= esc($subVersion['label']) ?></span>

                                                    <span class="bsc-ver-dot <?= (string) $subVersion['status'] === ScorecardStatus::DRAFT ? 'is-draft' : 'is-live' ?>"
                                                          title="<?= esc((string) $subVersion['status'] === ScorecardStatus::DRAFT ? lang('Bsc.draft') : lang('Bsc.published')) ?>"></span>

                                                    <span class="bsc-ver-item-date">
                                                        <?= esc($subVersion['createdAt'] !== '' ? substr((string) $subVersion['createdAt'], 0, 10) : 'â€”') ?>
                                                    </span>

                                                    <?php if ((string) $subVersion['reason'] !== ''): ?>
                                                        <span class="bsc-ver-item-reason"><?= esc($subVersion['reason']) ?></span>
                                                    <?php endif; ?>

                                                    <i class="fas fa-chevron-right bsc-ver-item-go" aria-hidden="true"></i>
                                                </a>
                                            <?php endforeach; ?>

                                            <a class="bsc-ver-panel-all"
                                               href="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $row['hashId'])) ?>">
                                                <i class="fas fa-code-branch fa-12"></i>
                                                <?= esc(lang('Bsc.versionHistory')) ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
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
                                <td class="bsc-td-status" data-order="<?= $isDraftRow ? 0 : 1 ?>">
                                    <span class="bsc-status-badge <?= $isDraftRow ? 'is-draft' : 'is-live' ?>">
                                        <i data-lucide="<?= $isDraftRow ? 'pencil-line' : 'check-circle-2' ?>"></i>
                                        <span><?= esc($isDraftRow ? lang('Bsc.draft') : lang('Bsc.active')) ?></span>
                                    </span>
                                </td>
                                <td class="bsc-td-actions">
                                    <div class="dropdown">
                                        <button class="bsc-icon-btn" data-bs-toggle="dropdown" aria-label="More actions">
                                            <i data-lucide="more-vertical" style="width:18px;height:18px;"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if (($row['hashId'] ?? '') !== ''): ?>
                                                <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . (string) $row['hashId'])) ?>"><i data-lucide="eye" class="icon-sm me-2"></i>View details</a></li>
                                                <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/edit/' . (string) $row['hashId'])) ?>"><i data-lucide="pencil" class="icon-sm me-2"></i>Edit</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $row['hashId'])) ?>"><i data-lucide="git-branch" class="icon-sm me-2"></i><?= esc(lang('Bsc.versionHistory')) ?></a></li>
                                            <?php endif; ?>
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
        <div class="bsc-sticky-col">
        <?php if ($first !== null): ?>
            <div class="bsc-surface" id="bsc-side" aria-live="polite">
                <div class="bsc-detail-pad">
                    <div class="min-w-0 mb-1">
                        <div class="bsc-label mb-1">Performance</div>
                        <h3 class="bsc-panel-title text-truncate mb-0" id="bsc-name"><?= esc($first['name']) ?></h3>
                        <div class="bsc-body-sm" id="bsc-period"><?= esc($first['period']) ?></div>
                    </div>

                    <!-- shared semicircular dial (also used on show + edit) -->
                    <?= view('App\Modules\Bsc\Views\partials\_performance_gauge', [
                        'gauge'      => $gauge,
                        'gaugeValue' => (float) $first['overall'],
                        'gaugeLabel' => (string) ($fTh['label'] ?? lang('Bsc.none')),
                        'gaugeColor' => (string) $fColor,
                        'gaugeId'    => 'bsc-dial-needle',
                    ]) ?>

                    <?php if (($fTh['range'] ?? '') !== ''): ?>
                        <div class="bsc-gauge-range" id="bsc-gauge-range"><?= esc($fTh['range']) ?></div>
                    <?php endif; ?>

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
            <div class="bsc-surface">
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

    // Row nodes in original DOM order â€” DataTables data indexes match this order.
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

        byId('bsc-dial-needle-value').textContent = d.overall + '%';
        byId('bsc-dial-needle-value').setAttribute('fill', d.color);
        byId('bsc-dial-needle-caption').textContent = d.label;

        // The numeric range comes from BSC Settings (operator + min/max).
        var rangeEl = byId('bsc-gauge-range');
        if (rangeEl) {
            if (d.range) {
                rangeEl.textContent = d.range;
                rangeEl.classList.remove('d-none');
            } else {
                rangeEl.classList.add('d-none');
            }
        }

        // d.needle is the dial angle, pre-computed per row in PHP from the
        // same threshold segments that colour the wedges.
        byId('bsc-dial-needle').style.transform = 'rotate(' + d.needle + 'deg)';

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

        // On phones the detail panel sits below the list â€” bring it into view.
        if (reveal && window.innerWidth < 992) {
            var side = byId('bsc-side');
            if (side) side.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    // Row selection via delegation â€” survives DataTables paging/reordering.
    // Deliberately bound to the table (not tbody): Responsive swaps the tbody
    // element when it collapses columns, which would orphan a tbody listener.
    var tableEl = document.getElementById('bsc-table');

    if (tableEl) {
        /*
         * Only genuinely interactive bits are skipped. The previous guard also
         * bailed on anything inside `.child`, which is where Responsive moves
         * cell content once columns collapse â€” so clicking the scorecard title
         * silently did nothing on narrow screens.
         */
        function pickRow(e) {
            if (e.target.closest('.dropdown, .dtr-control, a[href], button, input, label, select, textarea')) {
                return null;
            }

            return e.target.closest('tr[data-bsc-id]');
        }

        tableEl.addEventListener('click', function (e) {
            /* The version caret lives inside the row, so it is handled BEFORE
               row selection â€” pickRow() ignores buttons, which keeps this from
               also changing the side panel. */
            var caret = e.target.closest('[data-ver-toggle]');
            if (caret) {
                e.preventDefault();
                e.stopPropagation();

                // The panel is a SIBLING of the caret's flex row, both inside the same
                // name cell — so it is looked up from the <td>, not the caret's
                // own parentNode (which only holds the title line).
                var cell  = caret.closest('td');
                var panel = cell ? cell.querySelector('[data-ver-panel]') : null;
                if (panel) {
                    var open = panel.hidden;
                    panel.hidden = !open;
                    caret.setAttribute('aria-expanded', open ? 'true' : 'false');
                    caret.classList.toggle('is-open', open);
                }

                return;
            }

            var tr = pickRow(e);
            if (tr) { select(tr, true); }
        });

        tableEl.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') { return; }

            // The title is a real link â€” let the browser follow it instead of
            // hijacking the key, otherwise Enter on it would only select the row.
            if (e.target.closest('a[href]')) { return; }

            // Let the row itself handle its own keydown so the two paths agree.
            if (e.target.tagName === 'TR' || e.target.hasAttribute('data-bsc-title')) {
                e.preventDefault();
                select(e.target.closest('tr[data-bsc-id]'), true);
            }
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
            if (window.console) console.warn('DataTables not loaded â€” table renders without search/sort/paging.');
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
            responsive: true,          // columns collapse into +/â€“ rows on small screens
            columnDefs: [
                { targets: 'bsc-col-actions', orderable: false, searchable: false },
                { targets: 'bsc-col-score',   type: 'num' },   // sorts by td[data-order]
                { targets: 'bsc-col-status',  type: 'num' },
                { targets: 'bsc-col-kpis',    type: 'num' }
            ],
            language: {
                info:       'Showing _START_â€“_END_ of _TOTAL_',
                infoFiltered: ' Â· from _MAX_',
                infoEmpty:  'No scorecards to show',
                zeroRecords: 'No matching scorecards â€” try a different search or filter.',
                paginate:   { previous: 'â€¹', next: 'â€º' }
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
