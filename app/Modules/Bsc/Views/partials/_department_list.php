<?php
/**
 * Department cascade panel — scorecard detail screen.
 *
 * ONE compact row per department: icon · name · status · counts · share ·
 * "Show department KPI" button. The department's own KPIs (measurements)
 * and their assigned-staff tables live inside a collapsible body that opens
 * ONLY when the button is pressed — nothing is displayed inline before that.
 *
 * Robustness:
 * • The body ships with the `hidden` attribute → closed even before CSS
 *   loads, and in browsers that cannot animate grid-template-rows. Author
 *   CSS sets display:grid on .dcl-body, which would normally DEFEAT the
 *   hidden attribute — the .dcl-body[hidden] rule below restores it.
 * • Classes are prefixed dcl- because new.css already uses the dk- prefix
 *   (Set Department KPI screen); a collision could break this collapse.
 *
 * Expected variables:
 *   $allocations list<array{department_id:int, name:string, weight:float, cascade?:array}>
 *   $sum         float
 *   $fmt         callable
 *   $periods     list<array{id:int, name:string}>
 *   $uidPrefix   string optional id namespace — renders once per KPI in BOTH
 *                the tree and table view, so ids must never collide. A random
 *                namespace is generated when omitted.
 */
 $allocations = $allocations ?? [];
 $sum         = (float) ($sum ?? 0);
 $periods     = $periods ?? [];

/* Order: biggest share first, ties alphabetical. For plain A→Z delete the
   weight comparison and keep only the strcasecmp line. */
usort($allocations, static function (array $a, array $b): int {
    $byWeight = (int) round(((float) $b['weight'] - (float) $a['weight']) * 100);
    if ($byWeight !== 0) {
        return $byWeight;
    }

    return strcasecmp((string) $a['name'], (string) $b['name']);
});

 $statusBadge = static function (string $status): array {
    return match ($status) {
        'published' => ['badge bg-success bg-opacity-10 text-success border border-success border-opacity-25', lang('Bsc.deptKpiPublished') ?? 'Published'],
        'draft'     => ['badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25', lang('Bsc.deptKpiDraft') ?? 'Draft'],
        'Completed' => ['badge bg-info bg-opacity-10 text-info border border-info border-opacity-25', $status],
        'Behind'    => ['badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25', $status],
        'At Risk'   => ['badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25', $status],
        'On Track'  => ['badge bg-success bg-opacity-10 text-success border border-success border-opacity-25', $status],
        default     => ['badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25', $status !== '' ? $status : '—'],
    };
};

 $levelBadge = static function (string $level): string {
    return match ($level) {
        'Program'   => 'background:#f3e8ff;color:#6b21a8;border:1px solid #e9d5ff;',
        'Activity'  => 'background:#e0f2fe;color:#0369a1;border:1px solid #bae6fd;',
        'Week Task' => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
        default     => 'background:#ccfbf1;color:#0f766e;border:1px solid #99f6e4;', // Month Task
    };
};

 $initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $chars = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $chars .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $chars !== '' ? $chars : '—';
};

/* Button labels — English fallback until the lang keys exist. */
 $showKpi = lang('Bsc.showDepartmentKpi');
 $hideKpi = lang('Bsc.hideDepartmentKpi');
 $showKpi = $showKpi === 'Bsc.showDepartmentKpi' ? 'Show department KPI' : $showKpi;
 $hideKpi = $hideKpi === 'Bsc.hideDepartmentKpi' ? 'Hide department KPI' : $hideKpi;

/* Unique id namespace per render — the tree and table copies of the same
   KPI must never control each other's panels. */
 $uidBase = 'dcl' . ((string) ($uidPrefix ?? '') !== ''
    ? preg_replace('/[^A-Za-z0-9]/', '', (string) $uidPrefix)
    : substr(uniqid(), 6));
?>
<style>
/* ===== department cascade list — compact rows + per-department disclosure ===== */
.dcl-wrap { font-family: Inter, 'Segoe UI', sans-serif; }
.dcl-wrap .fa-10 { font-size: 10px; }
.dcl-wrap .border-slate-200 { border-color: #e2e8f0 !important; }
.dcl-wrap .border-slate-100 { border-color: #f1f5f9 !important; }

/* list header — one slim line */
.dcl-head {
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px; flex-wrap: wrap;
    padding-bottom: 10px; margin-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}
.dcl-kicker {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: .6875rem; font-weight: 600; letter-spacing: .05em;
    text-transform: uppercase; color: #64748b;
}
.dcl-kicker i { color: var(--md-primary, #0b57d0); font-size: 11px; }
.dcl-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.dcl-pill {
    display: inline-flex; align-items: center; gap: 5px;
    height: 24px; padding: 0 10px; border-radius: 999px;
    border: 1px solid #e2e8f0; background: #fff;
    font-size: .6875rem; font-weight: 600; color: #475569;
    font-variant-numeric: tabular-nums; white-space: nowrap;
}
.dcl-pill i { font-size: 10px; opacity: .7; }
.dcl-pill.ok   { background: #dcfce7; border-color: transparent; color: #166534; }
.dcl-pill.warn { background: #ffe9cc; border-color: transparent; color: #92400e; }

/* one compact department row */
.dcl-dept {
    border: 1px solid #e2e8f0; border-radius: 12px; background: #fff;
    margin-bottom: 8px; overflow: hidden;
}
.dcl-dept:last-child { margin-bottom: 0; }
.dcl-dept-head {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 8px 10px 8px 8px;
}
.dcl-dept-ic {
    width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0;
    display: inline-flex; align-items: center; justify-content: center;
    background: color-mix(in srgb, var(--md-primary, #0b57d0) 10%, #fff);
    color: var(--md-primary, #0b57d0); font-size: 13px;
}
.dcl-dept-id { min-width: 0; flex: 1 1 170px; }
.dcl-dept-name {
    display: flex; align-items: center; gap: 6px;
    font-size: .8125rem; font-weight: 600; color: #1f1f1f;
    white-space: nowrap; overflow: hidden;
}
.dcl-name-txt { overflow: hidden; text-overflow: ellipsis; }
.dcl-dept-name .badge { flex-shrink: 0; }
.dcl-dept-meta {
    display: flex; align-items: center; gap: 6px; margin-top: 2px;
    font-size: .6875rem; color: #94a3b8; white-space: nowrap;
}
.dcl-dept-meta i { font-size: 9px; }
.dcl-dept-meta .dot { width: 3px; height: 3px; border-radius: 50%; background: #cbd5e1; }

/* allocated share — value + slim bar */
.dcl-dept-share { text-align: right; flex-shrink: 0; }
.dcl-dept-share-val {
    font-size: .8125rem; font-weight: 700; color: var(--md-primary, #0b57d0);
    font-variant-numeric: tabular-nums; line-height: 1;
}
.dcl-dept-share-cap {
    display: block; font-size: .5625rem; letter-spacing: .04em;
    text-transform: uppercase; color: #94a3b8; margin-top: 2px;
}
.dcl-dept-share-bar {
    display: block; width: 64px; height: 4px; margin: 4px 0 0 auto;
    border-radius: 2px; background: #eef1f5; overflow: hidden;
}
.dcl-dept-share-bar > span {
    display: block; height: 100%; border-radius: 2px;
    background: var(--md-primary, #0b57d0);
}

/* "Show department KPI" pill */
.dcl-kpi-toggle {
    display: inline-flex; align-items: center; gap: 7px;
    height: 28px; padding: 0 10px 0 5px;
    border: 1px solid #e3e6e8; border-radius: 999px;
    background: #fff; color: #5f6368;
    font: inherit; font-size: .6875rem; font-weight: 500; white-space: nowrap;
    cursor: pointer; flex-shrink: 0;
    transition: background .15s ease, border-color .15s ease, color .15s ease, transform .1s ease;
}
.dcl-kpi-toggle:hover { background: #f8fafd; border-color: #c9ced4; color: #1f1f1f; }
.dcl-kpi-toggle:active { transform: scale(.97); }
.dcl-kpi-toggle:focus-visible { outline: 2px solid var(--md-primary, #0b57d0); outline-offset: 1px; }
.dcl-kpi-toggle.is-open {
    background: var(--md-secondary-container, #d3e3fd);
    border-color: transparent;
    color: var(--md-on-secondary-container, #041e49);
}
.dcl-kpi-toggle-ic {
    width: 18px; height: 18px; border-radius: 50%; flex-shrink: 0;
    display: inline-flex; align-items: center; justify-content: center;
    background: #f0f4f9; color: var(--md-primary, #0b57d0);
}
.dcl-kpi-toggle.is-open .dcl-kpi-toggle-ic { background: rgba(255, 255, 255, .55); }
.dcl-kpi-toggle-count {
    min-width: 16px; height: 16px; padding: 0 4px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 999px; background: #f0f4f9; color: #5f6368;
    font-size: .5625rem; font-weight: 600; font-variant-numeric: tabular-nums;
}
.dcl-kpi-toggle.is-open .dcl-kpi-toggle-count { background: rgba(255, 255, 255, .6); }
.dcl-caret { font-size: 9px; opacity: .65; transition: transform .2s ease; }
.dcl-kpi-toggle[aria-expanded="true"] .dcl-caret { transform: rotate(180deg); }

/* ---- the collapsible body ----
   Ships with the `hidden` attribute (see markup): closed no matter what.
   .dcl-body sets display:grid, which would defeat [hidden] — the first rule
   restores it. Opening: JS removes hidden, then adds .is-open so the
   grid-template-rows 0fr→1fr slide runs. */
.dcl-body[hidden] { display: none !important; }
.dcl-body {
    display: grid;
    grid-template-rows: 0fr;
    visibility: hidden;
    transition: grid-template-rows .28s cubic-bezier(.2, 0, 0, 1), visibility 0s linear .28s;
}
.dcl-body.is-open {
    grid-template-rows: 1fr;
    visibility: visible;
    transition: grid-template-rows .28s cubic-bezier(.2, 0, 0, 1);
}
.dcl-body-inner { overflow: hidden; min-height: 0; }
.dcl-body-pad { padding: 0 10px 10px; }

/* empty state (only ever visible INSIDE an opened body) */
.dcl-empty {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 12px; border: 1px dashed #e2e8f0; border-radius: 10px;
    background: #f8fafc; color: #64748b; font-size: .75rem;
}
.dcl-empty i { color: #94a3b8; }

/* measurements */
.dcl-measure { border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; padding: 12px; }
.dcl-measure + .dcl-measure { margin-top: 8px; }
</style>

<div class="dcl-wrap">
    <!-- list header: title + counts, one slim line -->
    <div class="dcl-head">
        <span class="dcl-kicker">
            <i class="fas fa-sitemap"></i> <?= esc(lang('Bsc.deptCascadeTitle')) ?>
        </span>
        <span class="dcl-pills">
            <span class="dcl-pill"><i class="fas fa-building"></i> <?= count($allocations) ?> <?= esc(lang('Bsc.departments')) ?></span>
            <span class="dcl-pill <?= abs($sum - 100) < 0.05 ? 'ok' : 'warn' ?>">
                <i class="fas fa-percent"></i> <?= esc(lang('Bsc.allocationTotal')) ?> <?= esc($fmt($sum)) ?>%
            </span>
        </span>
    </div>

    <?php if ($allocations === []): ?>
        <div class="dcl-empty">
            <i class="fas fa-inbox"></i>
            <span><?= esc(lang('Bsc.deptKpiNoneAssigned')) ?></span>
        </div>
    <?php endif; ?>

    <?php foreach ($allocations as $allocation): ?>
        <?php
        $deptId   = (int) ($allocation['department_id'] ?? 0);
        $weight   = (float) $allocation['weight'];
        $cascade  = (array) ($allocation['cascade'] ?? []);
        $status   = (string) ($cascade['status'] ?? '');
        $label    = (string) ($cascade['label'] ?? '');
        $measures = (array) ($cascade['measurements'] ?? []);
        $badge    = $statusBadge($status);
        $mCount   = (int) ($cascade['measurementCount'] ?? count($measures));
        $sCount   = (int) ($cascade['staffCount'] ?? 0);
        $bodyId   = $uidBase . '-' . $deptId;
        ?>
        <div class="dcl-dept">
            <!-- compact row: everything visible BEFORE pressing lives here -->
            <div class="dcl-dept-head">
                <span class="dcl-dept-ic"><i class="fas fa-building"></i></span>

                <span class="dcl-dept-id">
                    <span class="dcl-dept-name">
                        <span class="dcl-name-txt"><?= esc($allocation['name']) ?></span>
                        <?php if ($label !== ''): ?>
                            <span class="<?= esc($badge[0]) ?> rounded-pill px-2 py-0 fw-semibold"
                                  style="font-size:.625rem;" title="<?= esc($label . ' · ' . $badge[1]) ?>">
                                <?= esc($badge[1]) ?>
                            </span>
                        <?php endif; ?>
                    </span>
                    <span class="dcl-dept-meta">
                        <span><i class="fas fa-chart-line me-1"></i><?= $mCount ?> <?= esc(lang('Bsc.deptCascadeMeasurements')) ?></span>
                        <span class="dot"></span>
                        <span><i class="fas fa-users me-1"></i><?= $sCount ?> <?= esc(lang('Bsc.deptCascadeStaff')) ?></span>
                    </span>
                </span>

                <span class="dcl-dept-share">
                    <span class="dcl-dept-share-val"><?= esc($fmt($weight)) ?>%</span>
                    <span class="dcl-dept-share-cap"><?= esc(lang('Bsc.deptCascadeShare')) ?></span>
                    <span class="dcl-dept-share-bar"><span style="width:<?= max(0, min(100, $weight)) ?>%"></span></span>
                </span>

                <button type="button" class="dcl-kpi-toggle" data-dept-kpi-toggle
                        aria-expanded="false" aria-controls="<?= esc($bodyId) ?>"
                        data-label-show="<?= esc($showKpi) ?>" data-label-hide="<?= esc($hideKpi) ?>">
                    <span class="dcl-kpi-toggle-ic"><i class="fas fa-chart-line fa-10"></i></span>
                    <span class="dcl-kpi-toggle-label"><?= esc($showKpi) ?></span>
                    <span class="dcl-kpi-toggle-count"><?= $mCount ?></span>
                    <i class="fas fa-chevron-down dcl-caret"></i>
                </button>
            </div>

            <!-- collapsible body: CLOSED until the button is pressed.
                 `hidden` guarantees the closed state even before CSS loads. -->
            <div class="dcl-body" id="<?= esc($bodyId) ?>" hidden role="region"
                 aria-label="<?= esc($allocation['name']) ?>">
                <div class="dcl-body-inner">
                    <div class="dcl-body-pad">
                        <?php if ($measures === []): ?>
                            <div class="dcl-empty">
                                <i class="fas fa-diagram-project"></i>
                                <span><?= esc(lang('Bsc.deptCascadeEmpty')) ?></span>
                            </div>
                        <?php else: ?>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($measures as $measure): ?>
                                    <div class="dcl-measure">
                                        <!-- measurement top details -->
                                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                            <div class="min-w-0">
                                                <div class="fw-bold text-dark d-flex align-items-center gap-2" style="font-size:.875rem;">
                                                    <i class="fas fa-gauge text-primary fa-12"></i>
                                                    <?= esc((string) $measure['name']) ?>
                                                </div>
                                                <?php if ((string) ($measure['description'] ?? '') !== ''): ?>
                                                    <div class="text-muted small mt-1" style="font-size:.75rem;"><?= esc((string) $measure['description']) ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="d-flex align-items-center gap-1 flex-wrap">
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1 fw-bold" style="font-size:.6875rem;">
                                                    Weight: <?= esc($fmt($measure['weight'])) ?>%
                                                </span>
                                                <?php if ((string) $measure['unitLabel'] !== ''): ?>
                                                    <span class="badge bg-light text-secondary border rounded-pill px-2 py-1" style="font-size:.65rem;">
                                                        <i class="fas fa-ruler me-1"></i><?= esc((string) $measure['unitLabel']) ?>
                                                    </span>
                                                <?php endif; ?>
                                                <span class="badge bg-light text-secondary border rounded-pill px-2 py-1" style="font-size:.65rem;">
                                                    <?= ((string) $measure['polarity'] === 'lower_better') ? '↓ Lower is better' : '↑ Higher is better' ?>
                                                </span>
                                                <span class="badge bg-light text-secondary border rounded-pill px-2 py-1" style="font-size:.65rem;">
                                                    <?= ((string) $measure['frequency'] === 'monthly') ? '<i class="fas fa-calendar-day me-1"></i>Monthly' : '<i class="fas fa-calendar-week me-1"></i>Quarterly' ?>
                                                </span>
                                            </div>
                                        </div>

                                        <!-- quarterly targets grid -->
                                        <?php if ($periods !== [] && (array) ($measure['targets'] ?? []) !== []): ?>
                                            <div class="row g-2 mb-3 mt-1">
                                                <?php foreach ($periods as $period): ?>
                                                    <?php
                                                    $periodId = (int) $period['id'];
                                                    $value    = (string) (($measure['targets'][$periodId] ?? ''));
                                                    ?>
                                                    <div class="col-6 col-sm-3 col-md-2">
                                                        <div class="p-2 text-center rounded-2 border border-slate-200" style="background:#f8fafc;">
                                                            <span class="d-block text-secondary text-uppercase fw-bold" style="font-size:.625rem;"><?= esc((string) $period['name']) ?></span>
                                                            <strong class="d-block text-dark fw-bold" style="font-size:.8125rem;"><?= $value !== '' ? esc($value) : '—' ?></strong>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                        <!-- assigned staff & WBS tasks -->
                                        <?php $staff = (array) ($measure['assignments'] ?? []); ?>
                                        <?php if ($staff === []): ?>
                                            <div class="p-2 px-3 rounded-2 text-muted bg-light border border-dashed border-slate-200 small d-flex align-items-center gap-2" style="font-size:.75rem;">
                                                <i class="fas fa-user-plus text-secondary"></i>
                                                <span><?= esc(lang('Bsc.deptCascadeNoStaff')) ?></span>
                                            </div>
                                        <?php else: ?>
                                            <div class="mt-2">
                                                <div class="d-flex align-items-center justify-content-between mb-2">
                                                    <span class="fw-semibold text-secondary small text-uppercase" style="font-size:.65rem;letter-spacing:.04em;">
                                                        <i class="fas fa-users-gear me-1 text-primary"></i> <?= esc(lang('Bsc.assignedStaff')) ?> (<?= count($staff) ?> Tasks)
                                                    </span>
                                                </div>

                                                <div class="table-responsive rounded-3 border border-slate-200 bg-white">
                                                    <table class="table table-hover table-sm align-middle mb-0" style="font-size:.78rem;">
                                                        <thead class="table-light text-secondary border-bottom border-slate-200">
                                                            <tr>
                                                                <th class="ps-3 py-2 fw-semibold" style="width:26%;">Staff Member</th>
                                                                <th class="py-2 fw-semibold" style="width:16%;">WBS & Level</th>
                                                                <th class="py-2 fw-semibold" style="width:28%;">Task Description</th>
                                                                <th class="text-center py-2 fw-semibold" style="width:10%;">Status</th>
                                                                <th class="text-end py-2 fw-semibold" style="width:8%;">Weight</th>
                                                                <th class="text-end pe-3 py-2 fw-semibold" style="width:12%;">Progress</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($staff as $person): ?>
                                                                <?php
                                                                $personBadge = $statusBadge((string) $person['status']);
                                                                $lvl         = (string) ($person['level'] ?? 'Month Task');
                                                                $lvlStyle    = $levelBadge($lvl);
                                                                $act         = (float) ($person['actualPct'] ?? 0);
                                                                $tgt         = (float) ($person['targetPct'] ?? 100);
                                                                $prg         = (float) ($person['progressPct'] ?? 0);
                                                                $var         = round($act - $tgt, 2);
                                                                ?>
                                                                <tr class="border-bottom border-slate-100">
                                                                    <td class="ps-3 py-2">
                                                                        <div class="d-flex align-items-center gap-2">
                                                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold flex-shrink-0"
                                                                                 style="width:28px;height:28px;background:#e0e7ff;font-size:.6875rem;">
                                                                                <?= esc($initials((string) $person['employeeName'])) ?>
                                                                            </div>
                                                                            <div class="min-w-0">
                                                                                <div class="fw-bold text-dark text-truncate lh-sm"><?= esc((string) $person['employeeName']) ?></div>
                                                                                <div class="text-muted" style="font-size:.6875rem;">
                                                                                    <span class="badge bg-light text-secondary border px-1 rounded"><?= esc((string) $person['employeeCode']) ?></span>
                                                                                    <?php if ((string) $person['role'] !== ''): ?>
                                                                                        · <span class="fw-medium text-secondary"><?= esc((string) $person['role']) ?></span>
                                                                                    <?php elseif ((string) $person['jobTitle'] !== ''): ?>
                                                                                        · <span><?= esc((string) $person['jobTitle']) ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>

                                                                    <td class="py-2">
                                                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                                                            <code class="px-1 py-0 rounded bg-light border text-dark fw-bold" style="font-size:.6875rem;">
                                                                                <?= esc((string) $person['wbsCode'] !== '' ? $person['wbsCode'] : '—') ?>
                                                                            </code>
                                                                            <span class="badge rounded-pill px-2 py-0 fw-semibold" style="<?= $lvlStyle ?>;font-size:.625rem;">
                                                                                <?= esc($lvl) ?>
                                                                            </span>
                                                                        </div>
                                                                        <?php if (! empty($person['month']) || ! empty($person['week'])): ?>
                                                                            <div class="text-muted mt-0.5" style="font-size:.65rem;">
                                                                                <i class="far fa-clock me-1"></i><?= esc($person['month'] ?? '') ?><?= ! empty($person['week']) ? ' · ' . esc($person['week']) : '' ?>
                                                                                <?php if (! empty($person['workingDays'])): ?>
                                                                                    (<?= (int) $person['workingDays'] ?>d)
                                                                                <?php endif; ?>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    <td class="py-2">
                                                                        <div class="text-dark lh-sm" style="font-size:.78rem;">
                                                                            <?= esc((string) $person['taskDescription'] !== '' ? $person['taskDescription'] : '—') ?>
                                                                        </div>
                                                                        <?php if (! empty($person['sourceMinutes'])): ?>
                                                                            <div class="text-muted mt-0.5" style="font-size:.65rem;">
                                                                                <i class="fas fa-file-lines me-1 text-secondary"></i>Ref: <?= esc($person['sourceMinutes']) ?>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </td>

                                                                    <td class="text-center py-2">
                                                                        <span class="<?= esc($personBadge[0]) ?> rounded-pill px-2 py-0 fw-semibold" style="font-size:.65rem;">
                                                                            <?= esc($personBadge[1]) ?>
                                                                        </span>
                                                                    </td>

                                                                    <td class="text-end py-2">
                                                                        <span class="badge bg-light text-dark border rounded-pill px-2 py-1 fw-bold" style="font-size:.7rem;">
                                                                            <?= esc($fmt($person['weight'])) ?>%
                                                                        </span>
                                                                    </td>

                                                                    <td class="text-end pe-3 py-2">
                                                                        <div class="d-flex flex-column align-items-end">
                                                                            <div class="d-flex align-items-center gap-1">
                                                                                <span class="fw-bold text-dark" style="font-size:.8125rem;"><?= esc($fmt($prg)) ?>%</span>
                                                                                <span class="badge rounded-pill px-1 py-0 fw-bold <?= $var >= 0 ? 'bg-success text-white' : 'bg-danger text-white' ?>" style="font-size:.6rem;">
                                                                                    <?= ($var > 0 ? '+' : '') . esc($fmt($var)) ?>%
                                                                                </span>
                                                                            </div>
                                                                            <div class="progress mt-1" style="height:4px;width:64px;background:#e2e8f0;border-radius:99px;">
                                                                                <div class="progress-bar <?= $prg >= 100 ? 'bg-success' : 'bg-primary' ?>" role="progressbar" style="width:<?= max(0, min(100, $prg)) ?>%;"></div>
                                                                            </div>
                                                                            <div class="text-muted mt-0.5" style="font-size:.625rem;">
                                                                                <?= esc($fmt($act)) ?>% / <?= esc($fmt($tgt)) ?>%
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>