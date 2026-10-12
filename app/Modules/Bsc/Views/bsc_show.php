<?php $this->extend('master') ?>

<?php $this->section('styles') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
</style>

<style>
/* =====================================================================
   "Show departments" collapsible — one trigger per KPI, both views.
   Tree  : button in the KPI card, panel slides open below (grid 0fr→1fr).
   Table : button in the Departments cell, detail row fades in.
   (Inline here so this view is self-contained; move to new.css anytime.)
   ===================================================================== */

/* ---- the trigger ---- */
.bsc-dept-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 32px;
    padding: 0 12px 0 6px;
    border: 1px solid var(--md-outline-variant, #e3e6e8);
    border-radius: var(--md-radius-pill, 999px);
    background: var(--md-surface, #fff);
    color: var(--md-on-surface-variant, #5f6368);
    font: inherit;
    font-size: .75rem;
    font-weight: 500;
    white-space: nowrap;
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease, color .15s ease, transform .1s ease;
}
.bsc-dept-toggle:hover {
    background: var(--md-surface-container-low, #f8fafd);
    border-color: color-mix(in srgb, var(--md-on-surface, #1f1f1f) 22%, transparent);
    color: var(--md-on-surface, #1f1f1f);
}
.bsc-dept-toggle:active { transform: scale(.97); }
.bsc-dept-toggle:focus-visible { outline: 2px solid var(--md-primary, #0b57d0); outline-offset: 1px; }
.bsc-dept-toggle.is-open {
    background: var(--md-secondary-container, #d3e3fd);
    border-color: transparent;
    color: var(--md-on-secondary-container, #041e49);
}

.bsc-dept-toggle-ic {
    width: 22px; height: 22px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--md-surface-container, #f0f4f9);
    color: var(--md-primary, #0b57d0);
    flex-shrink: 0;
}
.bsc-dept-toggle.is-open .bsc-dept-toggle-ic { background: rgba(255, 255, 255, .55); }

.bsc-dept-toggle-count {
    min-width: 18px; height: 18px; padding: 0 5px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 999px;
    background: var(--md-surface-container, #f0f4f9);
    color: var(--md-on-surface-variant, #5f6368);
    font-size: .625rem; font-weight: 600;
    font-variant-numeric: tabular-nums;
}
.bsc-dept-toggle.is-open .bsc-dept-toggle-count { background: rgba(255, 255, 255, .6); }

.bsc-dept-caret { font-size: 10px; opacity: .65; transition: transform .2s ease; }
.bsc-dept-toggle[aria-expanded="true"] .bsc-dept-caret { transform: rotate(180deg); }

/* ---- tree panel: height animates 0fr → 1fr, no JS measuring ---- */
.bsc-dept-panel {
    grid-column: 1 / -1;
    display: grid;
    grid-template-rows: 0fr;
    visibility: hidden;
    transition: grid-template-rows .3s cubic-bezier(.2, 0, 0, 1), visibility 0s linear .3s;
}
.bsc-dept-panel.is-open {
    grid-template-rows: 1fr;
    visibility: visible;
    transition: grid-template-rows .3s cubic-bezier(.2, 0, 0, 1);
}
.bsc-dept-panel-inner { overflow: hidden; min-height: 0; }
.bsc-dept-panel-inner > .detail-panel { margin: 10px 0 2px; }

/* ---- table panel: <tr> can't animate height — fade instead ---- */
@keyframes bscDeptRowIn {
    from { opacity: 0; transform: translateY(-4px); }
    to   { opacity: 1; transform: none; }
}
tr.dept-detail-row:not([hidden]) .detail-panel { animation: bscDeptRowIn .22s ease; }
.bsc-dept-panel.is-open .detail-panel          { animation: bscDeptRowIn .25s ease; }

/* button sits comfortably next to the achievement figure */
.bsc-show-kpi-right .bsc-dept-toggle { margin-top: 2px; }
</style>

<?php $this->endSection() ?>

<?php $this->section('main') ?>

<?php
    $statusDraft = \App\Modules\Bsc\Constants\ScorecardStatus::DRAFT;

    $scorecard   = $scorecard ?? [];
    $metrics     = $metrics ?? [];
    $metricsByKpi = $metricsByKpi ?? [];
    $grouped     = $groupedObjectives ?? [];
    $periods     = $periods ?? [];
    $attachments = $attachments ?? [];

    $isHex = static fn (string $c): bool => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $c);
    $tint  = static fn (string $c): string => $isHex($c) ? $c . '1f' : "color-mix(in srgb, {$c} 12%, transparent)";

    $fmt = static function ($n): string {
        $n = (float) $n;

        return $n == floor($n) ? number_format($n) : number_format($n, 1);
    };

    $overall   = (float) ($metrics['overall'] ?? 0);
    $color     = (string) ($metrics['color'] ?? '#6c757d');
    $threshold = $metrics['threshold'] ?? [];
    $status    = (string) ($scorecard['status'] ?? $statusDraft);
    $isDraft   = $status === $statusDraft;
    $totalColspan = 3 + count($periods);

    /* Public identifier shown to the user and used in every scorecard URL. */
    $hashId    = (string) ($scorecard['hashId'] ?? '');
    $fileBase  = rtrim((string) ($fileLink ?? site_url(ADMIN_AREA . '/bsc/file/')), '/');
    $fileUrl   = static function (string $kind, int $attachmentId = 0) use ($fileBase, $hashId): string {
        $url = $fileBase . '/' . $hashId . '/' . $kind;

        return $attachmentId > 0 ? $url . '/' . $attachmentId : $url;
    };
    $hasMap = ($scorecard['strategicMap'] ?? '') !== '';

    /* Collapsible "Show departments" trigger — ONE button per KPI, rendered by
       BOTH the tree and the table view so the affordance never drifts apart.
       The count badge answers "how many?" before opening; the label flips to
       "Hide departments" while open (handled by the delegated JS below).
       Falls back to English when the lang keys are not translated yet. */
    $deptToggleHtml = static function (string $panelId, int $count): string {
        $show = lang('Bsc.showDepartments');
        $hide = lang('Bsc.hideDepartments');
        $show = $show === 'Bsc.showDepartments' ? 'Show departments' : $show;
        $hide = $hide === 'Bsc.hideDepartments' ? 'Hide departments' : $hide;

        return '<button type="button" class="bsc-dept-toggle" data-dept-reveal'
            . ' aria-expanded="false" aria-controls="' . esc($panelId) . '"'
            . ' data-label-show="' . esc($show) . '" data-label-hide="' . esc($hide) . '">'
            . '<span class="bsc-dept-toggle-ic"><i class="fas fa-sitemap fa-12"></i></span>'
            . '<span class="bsc-dept-toggle-label">' . esc($show) . '</span>'
            . '<span class="bsc-dept-toggle-count">' . (int) $count . '</span>'
            . '<i class="fas fa-chevron-down bsc-dept-caret"></i>'
            . '</button>';
    };
?>

<div class="bsc-md" style="font-family: Inter, 'Segoe UI', sans-serif;">

<x-page-head>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div class="d-flex align-items-start gap-3 min-w-0">
            <a href="<?= esc($adminLink ?? '#') ?>" class="bsc-icon-btn mt-1" aria-label="<?= esc(lang('Bsc.back')) ?>">
                <i class="fas fa-arrow-left fa-20"></i>
            </a>
            <div class="min-w-0">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="<?= esc(site_url(ADMIN_AREA)) ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= esc($adminLink ?? site_url(ADMIN_AREA . '/bsc/')) ?>"><?= esc(lang('Bsc.scorecards')) ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($scorecard['title'] ?? lang('Bsc.scorecardDetail')) ?></li>
                    </ol>
                </nav>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="bsc-page-title text-truncate"><?= esc($scorecard['title'] ?? '') ?></h2>
                    <span class="bsc-chip py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc(($scorecard['label'] ?? '') !== '' ? $scorecard['label'] : 'v1.0') ?>
                    </span>
                    <span class="bsc-chip <?= $isDraft ? 'warn' : 'ok' ?> py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc($isDraft ? lang('Bsc.draft') : lang('Bsc.published')) ?>
                    </span>
                </div>
                
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if ($canManageVersions ?? false): ?>
                <a href="<?= esc($versionsLink ?? '#') ?>" class="bsc-outlined-btn">
                    <i class="fas fa-code-branch fa-14"></i> <?= esc(lang('Bsc.versionHistory')) ?>
                </a>
            <?php endif; ?>

            <?php if ($isDepartmentHead ?? false): ?>
                <?php if ($isDeptKpiPublished ?? false): ?>
                    <a href="<?= esc(site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . (($publishedDeptVerHash ?? null) ? '/version/' . $publishedDeptVerHash : '') . '/assign-employees')) ?>"
                       class="bsc-filled-btn">
                        <i class="fas fa-users-gear fa-14"></i> <?= esc(lang('Bsc.deptKpiAssignEmployees') ?? 'Assign Employees') ?>
                    </a>
                <?php else: ?>
                    <a href="<?= esc($departmentKpiBaseUrl ?? site_url(ADMIN_AREA . '/bsc/department-kpi/')) ?><?= esc($hashId) ?>"
                       class="bsc-filled-btn">
                        <i class="fas fa-diagram-project fa-14"></i> <?= esc(lang('Bsc.setDepartmentKpi')) ?>
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <?php if ($isDraft): ?>
                    <a href="<?= esc($editLink ?? '#') ?>" class="bsc-outlined-btn">
                        <i class="fas fa-pencil fa-14"></i> <?= esc(lang('Bsc.editScorecard')) ?>
                    </a>
                <?php else: ?>
                    <span class="bsc-chip ok py-0 d-inline-flex align-items-center" style="height:32px;font-size:.75rem;">
                        <i class="fas fa-lock fa-12 me-1"></i> <?= esc(lang('Bsc.locked') ?? 'Locked') ?>
                    </span>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</x-page-head>

<!-- ══════════════════════ OVERVIEW ══════════════════════ -->
<div class="bsc-surface mb-3">
    <div class="bsc-surface-head">
        <div class="bsc-surface-icon" style="background:var(--md-secondary-container);color:var(--md-primary);">
            <i class="fas fa-chart-pie fa-20"></i>
        </div>
        <div class="min-w-0 flex-grow-1">
            <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.overview')) ?></h5>
            <div class="bsc-body-sm"><?= esc(lang('Bsc.scorecardDetail')) ?></div>
        </div>
    </div>

    <div class="row g-4 align-items-center">
        <div class="col-12 col-lg-5 col-xl-4">
            <div class="bsc-show-dial">
            <?= view('App\Modules\Bsc\Views\partials\_performance_gauge', [
                'gauge'      => $gauge ?? [],
                'gaugeValue' => $overall,
                'gaugeLabel' => (string) ($threshold['label'] ?? lang('Bsc.none')),
                'gaugeColor' => $color,
            ]) ?>
            </div>
        </div>

        <div class="col-12 col-lg-4 col-xl-3">
            <div class="bsc-hero-stat">
                <div class="bsc-label"><?= esc(lang('Bsc.kpiLabel')) ?></div>
                <div class="bsc-hero-value"><?= (int) ($metrics['kpiCount'] ?? 0) ?></div>
            </div>
            <div class="bsc-hero-stat">
                <div class="bsc-label"><?= esc(lang('Bsc.yearLabel')) ?></div>
                <div class="bsc-hero-value"><?= (int) ($scorecard['scopeYear'] ?? 0) ?></div>
            </div>
            <?php if ($canManageVersions ?? false): ?>
                <div class="bsc-hero-stat">
                    <div class="bsc-label"><?= esc(lang('Bsc.versionLabel')) ?></div>
                    <div class="bsc-hero-value"><?= esc(($scorecard['label'] ?? '') !== '' ? $scorecard['label'] : 'v1.0') ?></div>
                </div>
            <?php endif; ?>
            <div class="bsc-hero-stat">
                <div class="bsc-label"><?= esc(lang('Bsc.createdLabel')) ?></div>
                <div class="bsc-hero-value" style="font-size:1rem;">
                    <?= esc(($scorecard['createdAt'] ?? '') !== '' ? substr((string) $scorecard['createdAt'], 0, 10) : '—') ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-3 col-xl-5">
            <div class="bsc-label mb-2"><?= esc(lang('Bsc.tabPerspectives')) ?></div>

            <?php if (empty($metrics['perspectives'])): ?>
                <div class="bsc-body-sm">—</div>
            <?php else: ?>
                <div class="bsc-persp-grid">
                    <?php foreach ($metrics['perspectives'] as $p): ?>
                        <?php
                        $pColor = (string) $p['color'];
                        $pPct   = max(0.0, min(100.0, (float) $p['pct']));
                        ?>
                        <div class="bsc-persp-card" style="--pc:<?= esc($pColor) ?>;">
                            <div class="bsc-persp-top">
                                <span class="bsc-chip-dot" style="background:<?= esc($pColor) ?>"></span>
                                <span class="bsc-persp-name text-truncate"><?= esc((string) $p['name']) ?></span>
                            </div>
                            <div class="bsc-persp-val" style="color:<?= esc($pColor) ?>;">
                                <?= $fmt((float) $p['achievement']) ?>%
                            </div>
                            <div class="bsc-persp-track">
                                <span style="width:<?= round($pPct, 1) ?>%;background:<?= esc($pColor) ?>"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (! empty($metrics['best']['name'])): ?>
                <div class="bsc-best-callout" style="--bc:<?= esc((string) ($metrics['best']['color'] ?? '#6c757d')); ?>;">
                    <span class="bsc-best-ic"><i class="fas fa-award fa-14"></i></span>
                    <span class="min-w-0">
                        <span class="d-block bsc-label"><?= esc(lang('Bsc.bestPerformer')) ?></span>
                        <span class="d-block small fw-medium text-truncate"><?= esc((string) $metrics['best']['name']) ?></span>
                    </span>
                    <span class="bsc-best-val ms-auto"><?= $fmt((float) ($metrics['best']['achievement'] ?? 0)) ?>%</span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (($scorecard['description'] ?? '') !== ''): ?>
        <hr class="my-4" style="border-color:var(--md-outline-variant);">
        <p class="mb-0" style="font-size:.875rem;line-height:1.5;"><?= esc((string) $scorecard['description']) ?></p>
    <?php endif; ?>

    <?php if ($hasMap || $attachments !== []): ?>
        <hr class="my-4" style="border-color:var(--md-outline-variant);">

        <div class="row g-4">
            <?php if ($hasMap): ?>
                <div class="col-12 col-lg-<?= $attachments === [] ? '12' : '6' ?>">
                    <div class="bsc-label mb-2"><?= esc(lang('Bsc.strategicMap')) ?></div>

                    <?= view('App\Modules\Bsc\Views\partials\_strategic_map_viewer', [
                        'mapUrl'     => $fileUrl('map'),
                        'mapLabel'   => (string) lang('Bsc.strategicMap'),
                        'mapPreview' => true,
                    ]) ?>
                </div>
            <?php endif; ?>

            <?php if ($attachments !== []): ?>
                <div class="col-12 col-lg-<?= $hasMap ? '6' : '12' ?>">
                    <div class="bsc-label mb-2"><?= esc(lang('Bsc.attachmentsLabel')) ?></div>
                    <ul class="bsc-doc-list">
                        <?php foreach ($attachments as $file): ?>
                            <?php $fid = (int) ($file['id'] ?? 0); ?>
                            <li>
                                <a class="bsc-doc-item" href="<?= esc($fileUrl('attachment', $fid)) ?>"
                                   target="_blank" rel="noopener" download>
                                    <span class="bsc-doc-ic"><i class="fas <?= esc((string) ($file['icon'] ?? 'fa-file')) ?> fa-16"></i></span>
                                    <span class="min-w-0 flex-grow-1">
                                        <span class="d-block small fw-medium text-truncate">
                                            <?= esc((string) ($file['file_name'] ?? '')) ?>
                                        </span>
                                        <span class="bsc-body-sm"><?= esc((string) ($file['sizeText'] ?? '')) ?></span>
                                    </span>
                                    <i class="fas fa-download fa-14 text-muted"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ══════════════════════ TARGETS & DEPARTMENT ALLOCATION ══════════════════════ -->
<div class="bsc-surface">
    <div class="bsc-surface-head">
        <div class="bsc-surface-icon" style="background:#eaddff;color:#6750a4;">
            <i class="fas fa-layer-group fa-20"></i>
        </div>
        <div class="min-w-0 flex-grow-1">
            <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.targetsAndAllocation')) ?></h5>
            <div class="bsc-body-sm"><?= esc(lang('Bsc.structureShared')) ?></div>
        </div>

        <div class="bsc-view-toggle" role="group" aria-label="<?= esc(lang('Bsc.viewToggle')) ?>">
            <button type="button" data-show-view="tree" class="active">
                <i class="fas fa-sitemap fa-14"></i> <?= esc(lang('Bsc.treeLabel')) ?>
            </button>
            <button type="button" data-show-view="table">
                <i class="fas fa-table fa-14"></i> <?= esc(lang('Bsc.tableLabel')) ?>
            </button>
        </div>
    </div>

    <?php if ($periods === []): ?>
        <div class="ref-strip">
            <span class="bsc-chip warn">
                <i class="fas fa-calendar-xmark fa-12"></i>
                <?= esc(lang('Bsc.noPeriodsConfigured')) ?>
                <a href="<?= esc($settingsLink ?? '#') ?>" style="color:inherit;text-decoration:underline;">
                    <?= esc(lang('Bsc.openBscSettings')) ?>
                </a>
            </span>
        </div>
    <?php endif; ?>

    <?php
    $headDepartmentIds = (array) ($headDepartmentIds ?? []);
    $isKpiVisible = static function (array $kpiData) use ($isDepartmentHead, $headDepartmentIds): bool {
        // If department head, strictly show only KPIs allocated to their department
        if (($isDepartmentHead ?? false) && $headDepartmentIds !== []) {
            $assigned = false;
            foreach ((array) ($kpiData['allocations'] ?? []) as $alloc) {
                if (in_array((int) ($alloc['department_id'] ?? 0), $headDepartmentIds, true)) {
                    $assigned = true;
                    break;
                }
            }
            return $assigned;
        }

        // Default: show if KPI has targets or allocations configured
        return ($kpiData['targets'] ?? []) !== [] || ($kpiData['allocations'] ?? []) !== [];
    };
    ?>

    <?php /* The TREE is the default view, exactly like the builder. The table
             starts hidden so the tree still renders when JS is unavailable. */ ?>
    <div id="bscShowTable" hidden>
    <div class="bsc-table-wrap">
        <table class="bsc-table" data-colspan="<?= (int) $totalColspan ?>">
            <thead>
                <tr>
                    <th><?= esc(lang('Bsc.kpiLabel')) ?></th>
                    <th><?= esc(lang('Bsc.objective')) ?></th>
                    <?php foreach ($periods as $period): ?>
                        <th class="text-center"><?= esc((string) $period['name']) ?></th>
                    <?php endforeach; ?>
                    <th class="text-end"><?= esc(lang('Bsc.achievement')) ?></th>
                    <th><?= esc(lang('Bsc.departments')) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tableHasAny = false;
                foreach ($grouped as $pid => $group):
                    $perspective = $group['perspective'];
                    $pColor      = (string) ($perspective->color ?: '#4f46e5');

                    $tableObjectives = [];
                    foreach ($group['objectives'] as $objective) {
                        $keptTableKpis = [];
                        foreach ($objective['kpis'] as $kpi) {
                            $kId     = (int) $kpi->id;
                            $kpiData = $metricsByKpi[$kId] ?? ['targets' => [], 'allocations' => [], 'achievement' => null, 'color' => '#6c757d'];
                            if ($isKpiVisible($kpiData)) {
                                $keptTableKpis[] = ['kpi' => $kpi, 'data' => $kpiData];
                                $tableHasAny = true;
                            }
                        }
                        if ($keptTableKpis !== []) {
                            $tableObjectives[] = ['objective' => $objective, 'kpis' => $keptTableKpis];
                        }
                    }

                    if ($tableObjectives === []) {
                        continue;
                    }
                ?>
                    <tr class="group-row" data-group="<?= (int) $pid ?>" >
                        <td colspan="<?= (int) $totalColspan ?>">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <span class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                      style="width:30px;height:30px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                    <i class="fas fa-layer-group fa-14"></i>
                                </span>
                                <span class="fw-bold"><?= esc((string) $perspective->name) ?></span>
                                <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;">
                                    <?= esc((string) $perspective->code) ?>
                                </span>
                                <span class="d-none d-lg-flex align-items-center gap-2" style="width:120px;">
                                    <div class="mini-progress flex-grow-1">
                                        <div class="bar" style="width:<?= min(100, (float) $perspective->weight) ?>%;background:<?= esc($pColor) ?>;"></div>
                                    </div>
                                    <span class="fw-bold small" style="color:<?= esc($pColor) ?>;width:45px;">
                                        <?= number_format((float) $perspective->weight, 1) ?>%
                                    </span>
                                </span>
                                <span class="text-muted small">
                                    <?= count($tableObjectives) ?> <?= esc(lang('Bsc.tabObjectives')) ?>
                                </span>
                            </div>
                        </td>
                    </tr>

                    <?php foreach ($tableObjectives as $entry): ?>
                        <?php $objective = $entry['objective']; ?>
                        <?php foreach ($entry['kpis'] as $kpiEntry): ?>
                            <?php
                            $kpi     = $kpiEntry['kpi'];
                            $kpiData = $kpiEntry['data'];
                            $kId     = (int) $kpi->id;
                            $sum     = 0.0;
                            foreach ($kpiData['allocations'] as $a) {
                                $sum += (float) $a['weight'];
                            }
                            ?>
                            <tr class="kpi-row">
                                <td>
                                    <div class="min-w-0" style="max-width:230px;">
                                        <div class="fw-semibold small text-truncate"><?= esc((string) $kpi->name) ?></div>
                                        <div class="text-muted text-truncate" style="font-size:.75rem;">
                                            <?= esc((string) ($kpi->code !== '' ? $kpi->code : '—')) ?> ·
                                            <?= esc((string) ($kpi->unit ?: '—')) ?> ·
                                            <?= $kpi->polarity === 'higher_better' ? '↑' : '↓' ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="bsc-td-obj">
                                        <span class="o-ic"><i class="fas fa-bullseye fa-12"></i></span>
                                        <span class="small fw-medium text-truncate"><?= esc((string) $objective['data']->name) ?></span>
                                    </div>
                                </td>
                                <?php foreach ($periods as $period): ?>
                                    <?php $t = $kpiData['targets'][(int) $period['id']] ?? null; ?>
                                    <td class="text-center bsc-td-num">
                                        <?= $t === null ? '<span class="text-muted">—</span>' : esc($fmt($t)) ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-end">
                                    <?php if ($kpiData['achievement'] === null): ?>
                                        <span class="text-muted small">—</span>
                                    <?php else: ?>
                                        <span class="fw-bold small" style="color:<?= esc((string) $kpiData['color']); ?>;">
                                            <?= $fmt((float) $kpiData['achievement']) ?>%
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php /* UPDATED: the same single "Show departments" button as
                                             the tree view — chips partial no longer used here. */ ?>
                                    <?php if ($kpiData['allocations'] === []): ?>
                                        <span class="td-none"><?= esc(lang('Bsc.toAssign')) ?></span>
                                    <?php else: ?>
                                        <?= $deptToggleHtml('bscDeptPanel-t' . $kId, count($kpiData['allocations'])) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <?php if ($kpiData['allocations'] !== []): ?>
                                <tr class="dept-detail-row" id="bscDeptPanel-t<?= $kId ?>" hidden>
                                    <td colspan="<?= (int) $totalColspan ?>">
                                        <div class="detail-panel">
                                            <?= view('App\Modules\Bsc\Views\partials\_department_list', [
                                                'allocations' => $kpiData['allocations'],
                                                'sum'         => $sum,
                                                'fmt'         => $fmt,
                                                'periods'     => $periods,
                                                ]) ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <?php if (! $tableHasAny): ?>
                    <tr>
                        <td colspan="<?= (int) $totalColspan ?>" class="text-center" style="padding:36px 12px;">
                            <i class="fas fa-inbox" style="font-size:26px;color:#ced4da;"></i>
                            <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noDataYet')) ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div><!-- /.bsc-table-wrap -->
    </div><!-- /#bscShowTable -->

    <!-- ═══════════════ TREE VIEW ═══════════════
         Same accordion language as the builder (bsc_new): tinted perspective
         square, code pill, and the same objective/KPI icons, so reading a
         scorecard feels identical on New, Edit and Show. Read-only — there are
         no inputs or allocation controls here. -->
    <div id="bscShowTree">
        <?php if (! $tableHasAny): ?>
            <div class="bsc-tree-empty">
                <i class="fas fa-inbox" style="font-size:26px;color:#ced4da;"></i>
                <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noDataYet')) ?></p>
            </div>
        <?php endif; ?>

        <div class="accordion persp-accordion" id="showPerspectivesAccordion">
            <?php $firstShowP = true; ?>
            <?php foreach ($grouped as $pid => $group): ?>
                <?php
                $perspective = $group['perspective'];
                $pColor      = (string) ($perspective->color ?: '#4f46e5');

                $showObjectives = [];
                foreach ($group['objectives'] as $objective) {
                    $keptKpis = [];
                    foreach ($objective['kpis'] as $kpi) {
                        $kpiData = $metricsByKpi[(int) $kpi->id] ?? ['targets' => [], 'allocations' => [], 'achievement' => null, 'color' => '#6c757d'];
                        if ($isKpiVisible($kpiData)) {
                            $keptKpis[] = ['kpi' => $kpi, 'data' => $kpiData];
                        }
                    }
                    if ($keptKpis !== []) {
                        $showObjectives[] = ['objective' => $objective, 'kpis' => $keptKpis];
                    }
                }
                if ($showObjectives === []) { continue; }
                ?>

                <div class="accordion-item perspective-item" data-id="<?= (int) $pid ?>">
                    <h2 class="accordion-header d-flex align-items-stretch m-0">
                        <button class="accordion-button <?= $firstShowP ? '' : 'collapsed' ?> flex-grow-1 shadow-none border-0"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#show-persp-<?= (int) $pid ?>">
                            <span class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                  style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                <i class="fas fa-layer-group fa-20"></i>
                            </span>

                            <span class="d-flex flex-column flex-grow-1 min-w-0 me-3">
                                <span class="fw-bold fs-5 text-truncate"><?= esc((string) $perspective->name) ?></span>
                                <span class="badge bg-light text-secondary border rounded-pill mt-1 align-self-start"
                                      style="font-size:11px;"><?= esc((string) $perspective->code) ?></span>
                            </span>

                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                <?= count($showObjectives) ?> <?= esc(lang('Bsc.tabObjectives')) ?>
                            </span>
                        </button>
                    </h2>

                    <div id="show-persp-<?= (int) $pid ?>"
                         class="accordion-collapse collapse <?= $firstShowP ? 'show' : '' ?>">
                        <div class="accordion-body">
                            <?php foreach ($showObjectives as $entry): ?>
                                <?php $objective = $entry['objective']; ?>
                                <div class="bsc-show-obj">
                                    <div class="bsc-show-obj-head">
                                        <i class="fas fa-bullseye fa-16 text-muted flex-shrink-0"></i>
                                        <span class="fw-semibold text-truncate"><?= esc((string) $objective['data']->name) ?></span>
                                        <?php if ((string) ($objective['data']->code ?? '') !== ''): ?>
                                            <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0"
                                                  style="font-size:11px;"><?= esc((string) $objective['data']->code) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php foreach ($entry['kpis'] as $kpiEntry): ?>
                                        <?php
                                        $kpi     = $kpiEntry['kpi'];
                                        $kpiData = $kpiEntry['data'];
                                        $sum     = 0.0;
                                        foreach ($kpiData['allocations'] as $a) {
                                            $sum += (float) $a['weight'];
                                        }
                                        $deptCount = count($kpiData['allocations']);
                                        ?>
                                        <div class="bsc-show-kpi">
                                            <div class="bsc-show-kpi-main">
                                                <span class="fw-semibold small text-truncate"><?= esc((string) $kpi->name) ?></span>
                                                <span class="bsc-body-sm text-truncate d-block">
                                                    <?= esc((string) ($kpi->code !== '' ? $kpi->code : '—')) ?> ·
                                                    <?= esc((string) ($kpi->unit ?: '—')) ?> ·
                                                    <?= $kpi->polarity === 'higher_better' ? '↑' : '↓' ?>
                                                </span>
                                            </div>

                                            <div class="bsc-show-kpi-targets">
                                                <?php foreach ($periods as $period): ?>
                                                    <?php $t = $kpiData['targets'][(int) $period['id']] ?? null; ?>
                                                    <div class="kpi-q-box is-static">
                                                        <span class="q-label">
                                                            <span><?= esc((string) $period['name']) ?></span>
                                                        </span>
                                                        <span class="q-static">
                                                            <?= $t === null ? '—' : esc($fmt($t)) ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>

                                            <div class="bsc-show-kpi-right">
                                                <?php if ($kpiData['achievement'] === null): ?>
                                                    <span class="text-muted small">—</span>
                                                <?php else: ?>
                                                    <span class="bsc-tree-ach" style="color:<?= esc((string) $kpiData['color']); ?>;">
                                                        <?= $fmt((float) $kpiData['achievement']) ?>%
                                                    </span>
                                                <?php endif; ?>

                                                <?php if ($deptCount > 0): ?>
                                                    <?= $deptToggleHtml('bscDeptPanel-r' . (int) $kpi->id, $deptCount) ?>
                                                <?php else: ?>
                                                    <span class="td-none"><?= esc(lang('Bsc.toAssign')) ?></span>
                                                <?php endif; ?>
                                            </div>

                                            <?php /* Slides open below the 3 columns; pushes the next KPI down. */ ?>
                                            <?php if ($deptCount > 0): ?>
                                                <div class="bsc-dept-panel" id="bscDeptPanel-r<?= (int) $kpi->id ?>"
                                                     role="region" aria-label="<?= esc(lang('Bsc.departmentAllocation')) ?>">
                                                    <div class="bsc-dept-panel-inner">
                                                        <div class="detail-panel">
                                                            <?= view('App\Modules\Bsc\Views\partials\_department_list', [
                                                                'allocations' => $kpiData['allocations'],
                                                                'sum'         => $sum,
                                                                'fmt'         => $fmt,
                                                                'periods'     => $periods,
                                                            ]) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php $firstShowP = false; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div>

<script>
(function () {
    'use strict';

    /* ---------- tree / table toggle ---------- */
    (function () {
        var treeEl  = document.getElementById('bscShowTree');
        var tableEl = document.getElementById('bscShowTable');
        var buttons = document.querySelectorAll('[data-show-view]');
        if (!treeEl || !tableEl || buttons.length === 0) { return; }

        function apply(v) {
            var isTree = v !== 'table';

            treeEl.hidden  = !isTree;
            tableEl.hidden = isTree;

            Array.prototype.forEach.call(buttons, function (b) {
                b.classList.toggle('active', b.dataset.showView === (isTree ? 'tree' : 'table'));
            });
        }

        Array.prototype.forEach.call(buttons, function (b) {
            b.addEventListener('click', function () { apply(b.dataset.showView); });
        });

        apply('tree');
    }());

    /* ---------- "Show departments" collapsible (tree + table) ----------
       One delegated handler drives both views:
       • TREE  — panel is a .bsc-dept-panel div: the CSS grid-rows technique
         animates its height 0fr→1fr, so no JS measuring is needed.
       • TABLE — panel is a <tr>: plain hidden toggle + a fade-in, and the
         scrollable .bsc-table-wrap is nudged so the row stays in view. */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-dept-reveal]');
        if (!btn) { return; }

        var panel = document.getElementById(btn.getAttribute('aria-controls'));
        if (!panel) { return; }

        var open = btn.getAttribute('aria-expanded') !== 'true';

        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.classList.toggle('is-open', open);

        var label = btn.querySelector('.bsc-dept-toggle-label');
        if (label) {
            label.textContent = open ? (btn.dataset.labelHide || '') : (btn.dataset.labelShow || '');
        }

        if (panel.tagName === 'TR') {
            /* ---- table view ---- */
            panel.hidden = !open;

            if (open) {
                setTimeout(function () {
                    var wrap = panel.closest('.bsc-table-wrap');
                    if (!wrap) { return; }
                    var pr = panel.getBoundingClientRect();
                    var wr = wrap.getBoundingClientRect();
                    if (pr.bottom > wr.bottom) { wrap.scrollTop += pr.bottom - wr.bottom + 12; }
                }, 80);
            }
        } else {
            /* ---- tree view ---- */
            panel.classList.toggle('is-open', open);

            if (open) {
                /* once the slide finishes, bring the panel into view if it
                   opened below the fold */
                setTimeout(function () {
                    if (panel.getBoundingClientRect().bottom > window.innerHeight - 24) {
                        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                }, 340);
            }
        }
    });


    /* ---------- "Show department KPI" (inside a department row) ----------
       The body ships with the `hidden` attribute, so it is ALWAYS closed
       until pressed. Opening: unhide → force reflow → add .is-open so the
       0fr→1fr slide runs. Closing: remove .is-open, then re-hide after the
       slide finishes. */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-dept-kpi-toggle]');
        if (!btn) { return; }

        var panel = document.getElementById(btn.getAttribute('aria-controls'));
        if (!panel) { return; }

        var open = btn.getAttribute('aria-expanded') !== 'true';

        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.classList.toggle('is-open', open);

        var label = btn.querySelector('.dcl-kpi-toggle-label');
        if (label) {
            label.textContent = open ? (btn.dataset.labelHide || '') : (btn.dataset.labelShow || '');
        }

        if (open) {
            panel.hidden = false;          // display: grid again
            void panel.offsetHeight;       // force reflow so the slide animates
            panel.classList.add('is-open');

            setTimeout(function () {
                if (panel.getBoundingClientRect().bottom > window.innerHeight - 24) {
                    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }, 320);
        } else {
            panel.classList.remove('is-open');   // slides shut
            setTimeout(function () {
                if (!panel.classList.contains('is-open')) { panel.hidden = true; }
            }, 300);
        }
    });

    /* Copy the public reference to the clipboard. */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-copy]');
        if (!btn) return;

        var value = btn.getAttribute('data-copy') || '';
        var done  = function () {
            var icon = btn.querySelector('i');
            if (!icon) return;
            icon.className = 'fas fa-check fa-12';
            setTimeout(function () { icon.className = 'fas fa-copy fa-12'; }, 1400);
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(value).then(done);
        } else {
            var tmp = document.createElement('textarea');
            tmp.value = value;
            document.body.appendChild(tmp);
            tmp.select();
            try { document.execCommand('copy'); } catch (err) {}
            document.body.removeChild(tmp);
            done();
        }
    });
})();
</script>

<?php $this->endSection() ?>