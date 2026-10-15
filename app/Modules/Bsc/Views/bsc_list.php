<?php

use App\Modules\Bsc\Constants\ScorecardStatus;

$this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- DataTables (Bootstrap 5 theme). Remove if your master layout already bundles them. -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/list.css') ?>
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

 $needleOf = static function ($value) use ($scale): float {
    $min = (float) ($scale['min'] ?? 0);
    $max = (float) ($scale['max'] ?? 100);
    if ($max <= $min) return 0.0;
    $f = ((float) $value - $min) / ($max - $min);
    return round(max(0.0, min(1.0, $f)) * 180.0 - 90.0, 2);
};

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
            <div class="bsc-body-sm mt-1">
                <?php if (! empty($isScoped)): ?>
                    <?= lang('Bsc.departmentScopeNotice') ?>
                    <?php if (! empty($headDepartments)): ?>
                        <strong><?= esc(implode(', ', $headDepartments)) ?></strong> &mdash;
                    <?php endif; ?>
                    <?= lang('Bsc.publishedOnlyNotice') ?>
                <?php else: ?>
                    <?= lang('Bsc.reviewPerformance') ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-auto d-flex align-items-center gap-2">

            <?php if (! ($isDepartmentHead ?? false)): ?>
                
                <a class="btn btn-primary rounded-pill" href="<?= esc($newLink ?? site_url(ADMIN_AREA . '/bsc/new')) ?>">
                    <i data-lucide="plus" style="width:18px;height:18px;"></i>
                    <span><?= lang('Bsc.newScorecard') ?></span>
                </a>
            <?php endif; ?>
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
                 title="<?= esc(($stats['best']['range'] ?? '') !== '' ? $stats['best']['label'] . ' · ' . $stats['best']['range'] : $stats['best']['label']) ?>">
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
                 title="<?= esc(($stats['worst']['range'] ?? '') !== '' ? $stats['worst']['label'] . ' · ' . $stats['worst']['range'] : $stats['worst']['label']) ?>">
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
                        <input type="search" id="bsc-search" placeholder="Search scorecards, creators, periods…" aria-label="Search scorecards">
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
                            <th data-priority="4">Created by</th>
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

                                <td class="bsc-td-name" data-label="Scorecard">
                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                        <?php if (($row['hashId'] ?? '') !== ''): ?>
                                            <a class="bsc-title-md bsc-row-title text-truncate d-block min-w-0"
                                            data-bsc-title
                                            href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . (string) $row['hashId'])) ?>"
                                            title="Show <?= esc($row['name']) ?>"><?= esc($row['name']) ?></a>
                                        <?php else: ?>
                                            <span class="bsc-title-md bsc-row-title text-truncate d-block min-w-0"
                                                data-bsc-title
                                                title="Show <?= esc($row['name']) ?>"><?= esc($row['name']) ?></span>
                                        <?php endif; ?>

                                        <?php if ($canManageVersions ?? false): ?>
                                            <?php if (($row['versions'] ?? []) !== []): ?>
                                                <div class="dropdown bsc-ver-dd">
                                                    <button type="button" class="bsc-ver-trigger" data-bs-toggle="dropdown"
                                                            data-bs-offset="0,6" aria-expanded="false"
                                                            aria-label="<?= esc(lang('Bsc.showVersions')) ?>">
                                                        <span><?= esc($row['label'] ?? 'v1.0') ?></span>
                                                        <i class="fas fa-chevron-down bsc-ver-trigger-caret" aria-hidden="true"></i>
                                                    </button>

                                                    <div class="dropdown-menu dropdown-menu-end bsc-ver-menu">
                                                        <div class="bsc-ver-menu-head">
                                                            <span class="bsc-label">Versions</span>
                                                            <span class="bsc-ver-menu-count"><?= count($row['versions']) ?></span>
                                                        </div>

                                                        <div class="bsc-ver-menu-list">
                                                            <?php foreach ($row['versions'] as $subVersion): ?>
                                                                <?php
                                                                $isCurrentVer = (string) ($subVersion['hashId'] ?? '') === (string) ($row['hashId'] ?? '');
                                                                $isDraftVer   = (string) $subVersion['status'] === ScorecardStatus::DRAFT;
                                                                ?>
                                                                <a class="dropdown-item bsc-ver-item<?= $isCurrentVer ? ' is-current' : '' ?>"
                                                                href="<?= esc(site_url(ADMIN_AREA . '/bsc/show/' . (string) $subVersion['hashId'])) ?>">
                                                                    <span class="bsc-ver-item-label"><?= esc($subVersion['label']) ?></span>
                                                                    <span class="bsc-ver-dot <?= $isDraftVer ? 'is-draft' : 'is-live' ?>"
                                                                        title="<?= esc($isDraftVer ? lang('Bsc.draft') : lang('Bsc.published')) ?>"></span>
                                                                    <span class="bsc-ver-item-date">
                                                                        <?= esc($subVersion['createdAt'] !== '' ? substr((string) $subVersion['createdAt'], 0, 10) : '—') ?>
                                                                    </span>
                                                                    <?php if ((string) $subVersion['reason'] !== ''): ?>
                                                                        <span class="bsc-ver-item-reason"><?= esc($subVersion['reason']) ?></span>
                                                                    <?php endif; ?>
                                                                    <?php if ($isCurrentVer): ?>
                                                                        <span class="bsc-ver-item-current">Current</span>
                                                                    <?php else: ?>
                                                                        <i class="fas fa-chevron-right bsc-ver-item-go" aria-hidden="true"></i>
                                                                    <?php endif; ?>
                                                                </a>
                                                            <?php endforeach; ?>
                                                        </div>

                                                        <div class="bsc-ver-menu-foot">
                                                            <a href="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $row['hashId'])) ?>">
                                                                <i class="fas fa-code-branch fa-12" aria-hidden="true"></i>
                                                                <?= esc(lang('Bsc.versionHistory')) ?>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <span class="bsc-ver-pill" title="<?= esc(lang('Bsc.versionHistory')) ?>">
                                                    <?= esc($row['label'] ?? 'v1.0') ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <td class="bsc-td-muted" data-label="Created by">
                                    <div class="bsc-owner-cell">
                                        <span class="bsc-avatar bsc-avatar-sm" style="background:<?= esc($tint($color)) ?>;color:<?= esc($color) ?>"><?= esc($initials($row['owner'])) ?></span>
                                        <span><?= esc($row['owner']) ?></span>
                                    </div>
                                </td>

                                <td class="bsc-td-muted" data-label="Period"><?= esc($row['period']) ?></td>
                                <td class="bsc-td-num text-end" data-label="KPIs"><?= (int) $row['kpis'] ?></td>

                                <td class="bsc-td-score" data-label="Score" data-order="<?= (float) $row['overall'] ?>">
                                    <span class="bsc-score" style="color:<?= esc($color) ?>"><?= $fmt($row['overall']) ?>%</span>
                                    <span class="bsc-linear" aria-hidden="true">
                                        <span style="width:<?= $barOf($row['pct']) ?>%;background:<?= esc($color) ?>"></span>
                                    </span>
                                </td>

                                <td class="bsc-td-status" data-label="Status" data-order="<?= $isDraftRow ? 0 : 1 ?>">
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

                                                <?php if ($isDepartmentHead ?? false): ?>
                                                    <?php if (! empty($row['deptKpiPublished'])): ?>
                                                        <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/department-kpi/' . (string) $row['hashId'] . (! empty($row['publishedDeptVerHash']) ? '/version/' . (string) $row['publishedDeptVerHash'] : '') . '/assign-employees')) ?>"><i data-lucide="users" class="icon-sm me-2"></i><?= esc(lang('Bsc.deptKpiAssignEmployees') ?? 'Assign Employees') ?></a></li>
                                                    <?php else: ?>
                                                        <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/department-kpi/' . (string) $row['hashId'])) ?>"><i data-lucide="diagram-project" class="icon-sm me-2"></i><?= esc(lang('Bsc.setDepartmentKpi')) ?></a></li>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php if ((string) ($row['status'] ?? '') === ScorecardStatus::DRAFT): ?>
                                                        <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/edit/' . (string) $row['hashId'])) ?>"><i data-lucide="pencil" class="icon-sm me-2"></i>Edit draft</a></li>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if ($canManageVersions ?? false): ?>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li><a class="dropdown-item" href="<?= esc(site_url(ADMIN_AREA . '/bsc/versions/' . (string) $row['hashId'])) ?>"><i data-lucide="git-branch" class="icon-sm me-2"></i><?= esc(lang('Bsc.versionHistory')) ?></a></li>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if (! ($isDepartmentHead ?? false) && $isDraftRow): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger"
                                                       hx-get="<?= esc(site_url(ADMIN_AREA . '/bsc/delete-modal/' . (string) $row['hashId'])) ?>"
                                                       hx-target="#modals-container"
                                                       hx-swap="innerHTML"
                                                       href="#">
                                                        <i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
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
                                <div class="bsc-body-sm">Created by</div>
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

<script>
(function () {
    function byId(id) { return document.getElementById(id); }

    function esc(text) {
        var d = document.createElement('div');
        d.textContent = String(text);
        return d.innerHTML;
    }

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

        var rangeEl = byId('bsc-gauge-range');
        if (rangeEl) {
            if (d.range) {
                rangeEl.textContent = d.range;
                rangeEl.classList.remove('d-none');
            } else {
                rangeEl.classList.add('d-none');
            }
        }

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

        if (reveal && window.innerWidth < 992) {
            var side = byId('bsc-side');
            if (side) side.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    var tableEl = document.getElementById('bsc-table');

    if (tableEl) {
        function pickRow(e) {
            if (e.target.closest('.dropdown, a[href], button, input, label, select, textarea')) {
                return null;
            }
            return e.target.closest('tr[data-bsc-id]');
        }

        tableEl.addEventListener('click', function (e) {
            var tr = pickRow(e);
            if (tr) { select(tr, true); }
        });

        tableEl.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter' && e.key !== ' ') { return; }
            if (e.target.closest('a[href]')) { return; }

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
            if (table) table.draw();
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
            responsive: false, // mobile uses the CSS card view instead
            columnDefs: [
                { targets: 'bsc-col-actions', orderable: false, searchable: false },
                { targets: 'bsc-col-score',   type: 'num' },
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

    if (window.jQuery && jQuery.fn.DataTable) {
        initDataTable();
    } else {
        window.addEventListener('load', initDataTable);
    }

    var rT = null;
    window.addEventListener('resize', function () {
        clearTimeout(rT);
        rT = setTimeout(function () {
            if (table) {
                table.columns.adjust();
            }
        }, 150);
    });

    updateClear();

    if (window.lucide) lucide.createIcons();
})();
</script>
<?php $this->endSection() ?>