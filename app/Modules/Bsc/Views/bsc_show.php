<?php $this->extend('master') ?>

<?php $this->section('styles') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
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
?>

<div class="bsc-md">

<x-page-head>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <a href="<?= esc($adminLink ?? '#') ?>" class="bsc-icon-btn" aria-label="<?= esc(lang('Bsc.back')) ?>">
                <i class="fas fa-arrow-left fa-20"></i>
            </a>
            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="bsc-headline mb-0 text-truncate"><?= esc($scorecard['title'] ?? '') ?></h2>
                    <span class="bsc-chip py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc(($scorecard['label'] ?? '') !== '' ? $scorecard['label'] : 'v1.0') ?>
                    </span>
                    <span class="bsc-chip <?= $isDraft ? 'warn' : 'ok' ?> py-0" style="height:24px;font-size:.6875rem;">
                        <?= esc($isDraft ? lang('Bsc.draft') : lang('Bsc.published')) ?>
                    </span>
                </div>
                <div class="bsc-body-sm">
                    <?= esc($scorecard['owner'] ?? '—') ?> · <?= esc($scorecard['departmentName'] ?? '—') ?> ·
                    <?= (int) ($scorecard['scopeYear'] ?? 0) ?>
                </div>
                <?php if ($hashId !== ''): ?>
                    <div class="bsc-body-sm d-flex align-items-center gap-2 mt-1 flex-wrap">
                        <span class="bsc-label"><?= esc(lang('Bsc.referenceLabel')) ?></span>
                        <code class="bsc-ref"><?= esc($hashId) ?></code>
                        <button type="button" class="bsc-icon-btn" style="width:24px;height:24px;"
                                data-copy="<?= esc($hashId) ?>" title="<?= esc(lang('Bsc.copy')) ?>">
                            <i class="fas fa-copy fa-12"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= esc($versionsLink ?? '#') ?>" class="bsc-outlined-btn">
                <i class="fas fa-code-branch fa-14"></i> <?= esc(lang('Bsc.versionHistory')) ?>
            </a>
            <a href="<?= esc($editLink ?? '#') ?>" class="bsc-outlined-btn">
                <i class="fas fa-pencil fa-14"></i> <?= esc(lang('Bsc.editScorecard')) ?>
            </a>
        </div>
    </div>
</x-page-head>

<!-- ═══════════════ OVERVIEW ═══════════════ -->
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
            <div class="bsc-hero-stat">
                <div class="bsc-label"><?= esc(lang('Bsc.versionLabel')) ?></div>
                <div class="bsc-hero-value"><?= esc(($scorecard['label'] ?? '') !== '' ? $scorecard['label'] : 'v1.0') ?></div>
            </div>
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

<!-- ═══════════════ TARGETS & DEPARTMENT ALLOCATION ═══════════════ -->
<div class="bsc-surface">
    <div class="bsc-surface-head">
        <div class="bsc-surface-icon" style="background:#eaddff;color:#6750a4;">
            <i class="fas fa-layer-group fa-20"></i>
        </div>
        <div class="min-w-0 flex-grow-1">
            <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.targetsAndAllocation')) ?></h5>
            <div class="bsc-body-sm"><?= esc(lang('Bsc.structureShared')) ?></div>
        </div>

        <?php /* Tree reads the strategy top-down; the table compares KPIs side
                 by side. Both render from the same data, so the choice is only
                 a presentation preference and is remembered per browser. */ ?>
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

    <div id="bscShowTable">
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
                <?php $hasAny = false; ?>
                <?php foreach ($grouped as $pid => $group): ?>
                    <?php
                    $perspective = $group['perspective'];
                    $pColor      = (string) ($perspective->color ?: '#4f46e5');
                    ?>
                    <tr class="group-row" data-group="<?= (int) $pid ?>" style="--pc:<?= esc($pColor) ?>">
                        <td colspan="<?= (int) $totalColspan ?>">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="bsc-chip-dot" style="background:<?= esc($pColor) ?>"></span>
                                <span class="fw-bold"><?= esc((string) $perspective->name) ?></span>
                                <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;">
                                    <?= esc((string) $perspective->code) ?>
                                </span>
                                <span class="text-muted small">
                                    <?= count($group['objectives']) ?> <?= esc(lang('Bsc.tabObjectives')) ?>
                                </span>
                            </div>
                        </td>
                    </tr>

                    <?php foreach ($group['objectives'] as $objective): ?>
                        <?php foreach ($objective['kpis'] as $kpi): ?>
                            <?php
                            $kId     = (int) $kpi->id;
                            $kpiData = $metricsByKpi[$kId] ?? ['targets' => [], 'allocations' => [], 'achievement' => null, 'color' => '#6c757d'];
                            if ($kpiData['targets'] !== [] || $kpiData['allocations'] !== []) {
                                $hasAny = true;
                            }
                            $sum = 0.0;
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
                                    <?php if ($kpiData['allocations'] === []): ?>
                                        <span class="td-none"><?= esc(lang('Bsc.toAssign')) ?></span>
                                    <?php else: ?>
                                        <div class="bsc-td-depts-static">
                                            <?php foreach (array_slice($kpiData['allocations'], 0, 2) as $a): ?>
                                                <span class="dept-chip" title="<?= esc($a['name'] . ' — ' . $fmt($a['weight']) . '%') ?>">
                                                    <?= esc($a['name']) ?> <strong><?= esc($fmt($a['weight'])) ?>%</strong>
                                                </span>
                                            <?php endforeach; ?>
                                            <?php if (count($kpiData['allocations']) > 2): ?>
                                                <span class="dept-chip more">+<?= count($kpiData['allocations']) - 2 ?></span>
                                            <?php endif; ?>
                                            <span class="dept-sum <?= abs($sum - 100) < 0.05 ? 'ok' : 'warn' ?>">Σ <?= $fmt($sum) ?>%</span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>

                <?php if (! $hasAny): ?>
                    <tr>
                        <td colspan="<?= (int) $totalColspan ?>" class="text-center" style="padding:36px 12px;">
                            <i class="fas fa-inbox" style="font-size:26px;color:#ced4da;"></i>
                            <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noDataYet')) ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    </div>

    <!-- ═══════════════ TREE VIEW (same data, read top-down) ═══════════════ -->
    <div id="bscShowTree" hidden>
        <?php if (! $hasAny): ?>
            <div class="bsc-tree-empty">
                <i class="fas fa-inbox" style="font-size:26px;color:#ced4da;"></i>
                <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noDataYet')) ?></p>
            </div>
        <?php endif; ?>

        <?php foreach ($grouped as $pid => $group): ?>
            <?php
            $perspective = $group['perspective'];
            $pColor      = (string) ($perspective->color ?: '#4f46e5');

            /* Only objectives that actually carry a KPI with data are listed,
               so the tree never shows an empty branch. */
            $treeObjectives = [];
            foreach ($group['objectives'] as $objective) {
                $kept = [];
                foreach ($objective['kpis'] as $kpi) {
                    $kpiData = $metricsByKpi[(int) $kpi->id] ?? ['targets' => [], 'allocations' => [], 'achievement' => null, 'color' => '#6c757d'];
                    if ($kpiData['targets'] !== [] || $kpiData['allocations'] !== []) {
                        $kept[] = ['kpi' => $kpi, 'data' => $kpiData];
                    }
                }
                if ($kept !== []) {
                    $treeObjectives[] = ['objective' => $objective, 'kpis' => $kept];
                }
            }
            ?>
            <?php if ($treeObjectives === []) { continue; } ?>

            <section class="bsc-tree-group" style="--pc:<?= esc($pColor) ?>">
                <header class="bsc-tree-head">
                    <span class="bsc-chip-dot" style="background:<?= esc($pColor) ?>"></span>
                    <span class="bsc-tree-title"><?= esc((string) $perspective->name) ?></span>
                    <span class="bsc-tree-code"><?= esc((string) $perspective->code) ?></span>
                    <span class="bsc-tree-count">
                        <?= count($treeObjectives) ?> <?= esc(lang('Bsc.tabObjectives')) ?>
                    </span>
                </header>
                <?php foreach ($treeObjectives as $entry): ?>
                    <?php $objective = $entry['objective']; ?>
                    <div class="bsc-tree-obj">
                        <div class="bsc-tree-obj-head">
                            <i class="fas fa-bullseye fa-12"></i>
                            <span class="bsc-tree-obj-name text-truncate"><?= esc((string) $objective['data']->name) ?></span>
                            <?php if ((string) ($objective['data']->code ?? '') !== ''): ?>
                                <span class="bsc-tree-obj-code"><?= esc((string) $objective['data']->code) ?></span>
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
                            ?>
                            <div class="bsc-tree-kpi">
                                <div class="bsc-tree-kpi-main">
                                    <span class="bsc-tree-kpi-name text-truncate"><?= esc((string) $kpi->name) ?></span>
                                    <span class="bsc-tree-kpi-meta text-truncate">
                                        <?= esc((string) ($kpi->code !== '' ? $kpi->code : '—')) ?> ·
                                        <?= esc((string) ($kpi->unit ?: '—')) ?> ·
                                        <?= $kpi->polarity === 'higher_better' ? '↑' : '↓' ?>
                                    </span>
                                </div>

                                <div class="bsc-tree-kpi-targets">
                                    <?php foreach ($periods as $period): ?>
                                        <?php $t = $kpiData['targets'][(int) $period['id']] ?? null; ?>
                                        <span class="bsc-tree-target">
                                            <span class="bsc-tree-target-q text-truncate"><?= esc((string) $period['name']) ?></span>
                                            <span class="bsc-tree-target-v">
                                                <?= $t === null ? '—' : esc($fmt($t)) ?>
                                            </span>
                                        </span>
                                    <?php endforeach; ?>
                                </div>

                                <div class="bsc-tree-kpi-right">
                                    <?php if ($kpiData['achievement'] === null): ?>
                                        <span class="text-muted small">—</span>
                                    <?php else: ?>
                                        <span class="bsc-tree-ach" style="color:<?= esc((string) $kpiData['color']); ?>;">
                                            <?= $fmt((float) $kpiData['achievement']) ?>%
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($kpiData['allocations'] !== []): ?>
                                        <div class="bsc-tree-depts">
                                            <?php foreach (array_slice($kpiData['allocations'], 0, 2) as $a): ?>
                                                <span class="dept-chip" title="<?= esc($a['name'] . ' — ' . $fmt($a['weight']) . '%') ?>">
                                                    <?= esc($a['name']) ?> <strong><?= esc($fmt($a['weight'])) ?>%</strong>
                                                </span>
                                            <?php endforeach; ?>
                                            <?php if (count($kpiData['allocations']) > 2): ?>
                                                <span class="dept-chip more">+<?= count($kpiData['allocations']) - 2 ?></span>
                                            <?php endif; ?>
                                            <span class="dept-sum <?= abs($sum - 100) < 0.05 ? 'ok' : 'warn' ?>">Σ <?= $fmt($sum) ?>%</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="td-none"><?= esc(lang('Bsc.toAssign')) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endforeach; ?>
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

        /* Both views render the same data server-side; this only decides which
           one is visible, and the choice survives reloads. */
        function apply(v, remember) {
            var isTree = v !== 'table';

            treeEl.hidden  = !isTree;
            tableEl.hidden = isTree;

            Array.prototype.forEach.call(buttons, function (b) {
                b.classList.toggle('active', b.dataset.showView === (isTree ? 'tree' : 'table'));
            });

            if (remember !== false) {
                try { localStorage.setItem('bscShowView', isTree ? 'tree' : 'table'); } catch (e) {}
            }
        }

        Array.prototype.forEach.call(buttons, function (b) {
            b.addEventListener('click', function () { apply(b.dataset.showView, true); });
        });

        var stored = 'tree';
        try { stored = localStorage.getItem('bscShowView') || 'tree'; } catch (e) {}
        apply(stored, false);
    }());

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
