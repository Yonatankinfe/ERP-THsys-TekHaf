<?php

/**
 * ═════════════════════════════════════════════════════════════════════
 * bsc_department_kpi.php — "Set department KPI" cascade board
 * ═════════════════════════════════════════════════════════════════════
 *
 * Data source (getBoardData): $groups — one entry per KPI allocated to
 * this head's department, flat keys kpiId/kpiName/… + measurements[].
 *
 * Measurements are managed in htmx modals (add-many / edit / delete),
 * swapped back in place with no page refresh.
 */

/* ═══ 0 · SNAPSHOT (for the diagnostics panel, if ever needed again) ═══ */
 $dkRawVars = get_defined_vars();

/* ═══ 1 · DATA ADAPTER — $groups → $board cards ═══ */
 $pick = static function ($src, string $key, $default = null) {
    if (is_array($src)) {
        return $src[$key] ?? $default;
    }
    if (is_object($src)) {
        return $src->{$key} ?? $default;
    }
    return $default;
};

 $groups    = (array) ($groups ?? []);
 $periods   = (array) ($periods ?? []);          // [id, name, range]
 $isLocked  = ! empty($isLocked);
 $deptVer   = (array) ($deptVersion ?? []);

 $deptHash   = (string) ($deptVer['hashId'] ?? '');
 $deptLabel  = (string) ($deptVer['label'] ?? '');
 $boardTitle = (string) ($pick($scorecard ?? [], 'title', ''));

 $fmt = static function ($v): string {
    if ($v === null || $v === '' || ! is_numeric($v)) {
        return '—';
    }
    return rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
};

 $board      = [];
 $dkMeasKeys = null;

foreach ($groups as $entry) {
    $mRows = (array) ($pick($entry, 'measurements', []) ?? []);

    $measurements = [];
    foreach ($mRows as $m) {
        if ($dkMeasKeys === null && is_array($m)) {
            $dkMeasKeys = implode(', ', array_keys($m));
        }

        $measurements[] = [
            'id'          => (int) $pick($m, 'id', $pick($m, 'measurementId', $pick($m, 'measurement_id', 0))),
            'name'        => (string) $pick($m, 'name', ''),
            'description' => (string) $pick($m, 'description', ''),
            'weight'      => (float) $pick($m, 'weight', 0),
            'unit_label'  => (string) $pick($m, 'unitLabel', $pick($m, 'unit', $pick($m, 'unitName', $pick($m, 'unitSymbol', '')))),
            'polarity'    => (string) $pick($m, 'polarity', (string) $pick($entry, 'kpiPolarity', 'higher_better')),
            'frequency'   => (string) $pick($m, 'frequency', 'quarterly'),
            'targets'     => (array) ($pick($m, 'targets', $pick($m, 'commitments', [])) ?? []),
        ];
    }

    $board[] = [
        'id'           => (int) $pick($entry, 'kpiId', $pick($entry, 'id', 0)),
        'name'         => (string) $pick($entry, 'kpiName', $pick($entry, 'name', '')),
        'code'         => (string) $pick($entry, 'kpiCode', $pick($entry, 'code', '')),
        'unit'         => (string) $pick($entry, 'kpiUnit', $pick($entry, 'unit', '')),
        'polarity'     => (string) $pick($entry, 'kpiPolarity', 'higher_better'),
        'weight'       => (float) $pick($entry, 'cascadedWeight', $pick($entry, 'weight', 0)),
        'perspective'  => (string) $pick($entry, 'perspectiveName', ''),
        'perspColor'   => (string) $pick($entry, 'perspectiveColor', '#475569'),
        'objective'    => (string) $pick($entry, 'objectiveName', ''),
        'measurements' => $measurements,
    ];
}

 $statTotal   = count($board);
 $statDone    = count(array_filter($board, static fn (array $c): bool => $c['measurements'] !== []));
 $statMeas    = array_sum(array_map(static fn (array $c): int => count($c['measurements']), $board));
 $statPending = $statTotal - $statDone;

/* ═══ 2 · PREREQUISITE CHECK ═══ */
 $dkListPartial = APPPATH . 'Modules/Bsc/Views/partials/_dept_measurements_list.php';
 $dkJsFile      = APPPATH . 'Modules/Bsc/Views/assets/dept-kpi-modals.js';
 $dkCssFile     = APPPATH . 'Modules/Bsc/Views/assets/dept-kpi-modals.css';

 $dkMissing = [];
if (! is_file($dkListPartial)) { $dkMissing[] = 'partials/_dept_measurements_list.php'; }
if (! is_file($dkJsFile))      { $dkMissing[] = 'assets/dept-kpi-modals.js'; }
if (! is_file($dkCssFile))     { $dkMissing[] = 'assets/dept-kpi-modals.css'; }

/* ═══ 3 · DIAGNOSTICS (only rendered when something is off) ═══ */
 $dkDebug  = 'KPI list source: $groups' . "\n";
 $dkDebug .= 'Groups received: ' . count($groups) . "\n";
if ($groups !== []) {
    $gFirst = $groups[array_key_first($groups)];
    if (is_array($gFirst)) {
        $dkDebug .= 'First group keys: [' . implode(', ', array_keys($gFirst)) . "]\n";
    }
}
 $dkDebug .= 'KPI cards built: ' . count($board) . "\n";
 $dkDebug .= 'Missing files: ' . ($dkMissing === [] ? 'none' : implode(', ', $dkMissing)) . "\n";
 $dkDebug .= ($dkMeasKeys !== null ? 'Measurement keys: [' . $dkMeasKeys . "]\n" : '');

/* Blank measurement names while measurements exist → keys mismatch. */
 $dkMeasIssue = '';
foreach ($board as $dkC) {
    if ($dkC['measurements'] === []) {
        continue;
    }
    $hasNames = false;
    foreach ($dkC['measurements'] as $dkM) {
        if ($dkM['name'] !== '') { $hasNames = true; break; }
    }
    if (! $hasNames) {
        $dkMeasIssue = 'Cards rendered, but measurement details are blank — their keys don\'t match. '
            . 'Measurement keys: [' . ($dkMeasKeys ?? 'unknown') . ']';
    }
    break;
}

 $this->extend('master') ?>

<?php $this->section('styles') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&display=swap" rel="stylesheet">

<?php
/* Your dk-* board stylesheet ("TEKHAF BSC — Department KPI Cascade &
   Versioning Styles") — add YOUR filename to the list if unstyled. */
foreach (['department_kpi.css', 'department-kpi.css', 'dept_kpi.css', 'dept-kpi.css', 'bsc_department_kpi.css'] as $dkCss) {
    $dkPath = APPPATH . 'Modules/Bsc/Views/assets/' . $dkCss;
    if (is_file($dkPath)) {
        echo '<style>' . file_get_contents($dkPath) . '</style>';
        break;
    }
}

if (is_file($dkCssFile)) {
    echo '<style>' . file_get_contents($dkCssFile) . '</style>';
}
?>
<?php $this->endSection() ?>

<?php $this->section('main') ?>

<div class="bsc-md">

<!-- ═══ RED PANEL — missing files ═══ -->
<?php if ($dkMissing !== []): ?>
<div class="bsc-surface mb-4" style="border:1.5px dashed #ef4444;">
    <div style="padding:20px;">
        <div class="fw-bold mb-2" style="color:#b91c1c;">
            <i class="fas fa-triangle-exclamation"></i>
            Setup incomplete — these files are missing:
        </div>
        <ul class="mb-0 small" style="color:#334155;">
            <?php foreach ($dkMissing as $dkFile): ?>
                <li><code>App/Modules/Bsc/Views/<?= esc($dkFile) ?></code></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<!-- ═══ YELLOW PANEL — board still empty (should not happen now) ═══ -->
<?php if ($board === []): ?>
<div class="bsc-surface mb-4" style="border:1.5px dashed #f59e0b;">
    <div style="padding:20px;">
        <div class="fw-bold mb-2" style="color:#b45309;">
            <i class="fas fa-bug"></i> Board data check (temporary)
        </div>
        <pre style="background:#0f172a;color:#e2e8f0;padding:14px 16px;border-radius:12px;font-size:.75rem;overflow:auto;max-height:340px;margin:0;"><?= esc($dkDebug) ?></pre>
    </div>
</div>
<?php endif; ?>

<!-- ═══ YELLOW PANEL — measurement keys mismatch ═══ -->
<?php if ($dkMeasIssue !== ''): ?>
<div class="bsc-surface mb-4" style="border:1.5px dashed #f59e0b;">
    <div style="padding:16px 20px;">
        <div class="small fw-bold" style="color:#b45309;"><i class="fas fa-bug"></i> <?= esc($dkMeasIssue) ?></div>
        <div class="small text-muted mt-1">Copy the line above and send it back for the one-line fix in the DATA ADAPTER.</div>
    </div>
</div>
<?php endif; ?>


<!-- ═══════════════════ PAGE HEADER ═══════════════════ -->
<x-page-head>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

        <!-- Back arrow + title -->
        <div class="d-flex align-items-start gap-3 min-w-0">
            <a href="<?= esc($adminLink) ?>"
                class="bsc-icon-btn mt-1 flex-shrink-0"
                aria-label="<?= esc(lang('Bsc.back')) ?>"
                style="color: #000;">
                <i class="fas fa-arrow-left" style="color: #000;"></i>
            </a>

            <div class="min-w-0">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    
                    <h2 class="bsc-headline mb-0">Set department KPI</h2>

                    <?php if ($deptLabel !== ''): ?>
                        <span class="badge rounded-pill <?= $isLocked ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= esc($deptLabel) ?> · <?= $isLocked ? 'Published' : 'Draft' ?>
                        </span>
                    <?php endif; ?>
                </div>

                <p class="bsc-body-sm mt-1 mb-0">
                    <?= esc($boardTitle !== '' ? $boardTitle : 'Corporate scorecard') ?>
                </p>
            </div>
        </div>

        <!-- Header actions -->
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- <a class="btn btn-light rounded-pill" href="<?= esc($showLink) ?>">
                <i data-lucide="arrow-left"
                   style="width:18px;height:18px;"></i>
                <span>View scorecard</span>
            </a>
                    -->

            <?// php if ($isLocked): ?>
               <!-- <button type="button"
                        class="btn btn-primary rounded-pill"
                        hx-get=" //esc($createVersionModalUrl) "
                        hx-target="#modals-container"
                        hx-swap="innerHTML"
                        hx-indicator="#dkSpinner">
                    <i data-lucide="git-branch"
                       style="width:18px;height:18px;"></i>
                    <span>New version</span>
                </button>
                <? //php else: ?>
                    <button type="button"
                            class="btn btn-primary rounded-pill"
                            data-bs-toggle="modal"
                            data-bs-target="#publishConfirmModal">
                        <i data-lucide="lock"
                        style="width:18px;height:18px;"></i>
                        <span>Publish &amp; lock</span>
                    </button> -->
                <?//php endif; ?>
        </div>

    </div>
</x-page-head>


<!-- ═══════════════════ STATS TILES ═══════════════════ -->
<div class="dk-stats-grid">
    <div class="dk-stat-card">
        <div class="dk-stat-icon primary"><i class="fas fa-bullseye"></i></div>
        <div>
            <div class="dk-stat-val" data-dk-stat="total"><?= $statTotal ?></div>
            <div class="dk-stat-label">Allocated corporate KPIs</div>
        </div>
    </div>
    <div class="dk-stat-card">
        <div class="dk-stat-icon success"><i class="fas fa-diagram-project"></i></div>
        <div>
            <div class="dk-stat-val" data-dk-stat="done"><?= $statDone ?></div>
            <div class="dk-stat-label">KPIs cascaded</div>
        </div>
    </div>
    <div class="dk-stat-card">
        <div class="dk-stat-icon info"><i class="fas fa-gauge-high"></i></div>
        <div>
            <div class="dk-stat-val" data-dk-stat="meas"><?= $statMeas ?></div>
            <div class="dk-stat-label">Department measurements</div>
        </div>
    </div>
    <div class="dk-stat-card">
        <div class="dk-stat-icon <?= $statPending > 0 ? 'warning' : 'success' ?>"><i class="fas fa-hourglass-half"></i></div>
        <div>
            <div class="dk-stat-val" data-dk-stat="pending"><?= $statPending ?></div>
            <div class="dk-stat-label">KPIs still to cascade</div>
        </div>
    </div>
</div>



<!-- ═══════════════════ TOOLBAR ═══════════════════ -->
<?php if ($board !== []): ?>
<div class="dk-toolbar">
    <div class="dk-search-wrap">
        <i class="fas fa-magnifying-glass"></i>
        <input type="text" class="dk-search-input" id="dkSearch" placeholder="Search KPIs…" autocomplete="off">
    </div>
    <div class="dk-filter-group">
        <button type="button" class="dk-filter-btn active" data-dk-filter="all">
            All <span data-dk-count="all">(<?= $statTotal ?>)</span>
        </button>
        <button type="button" class="dk-filter-btn" data-dk-filter="cascaded">
            Cascaded <span data-dk-count="cascaded">(<?= $statDone ?>)</span>
        </button>
        <button type="button" class="dk-filter-btn" data-dk-filter="pending">
            To cascade <span data-dk-count="pending">(<?= $statPending ?>)</span>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- ═══════════════════ KPI CARDS ═══════════════════ -->
<?php if ($board === []): ?>

    <div class="dk-card">
        <div class="dk-body text-center py-5">
            <i class="fas fa-inbox fa-2x text-secondary opacity-50 mb-3 d-block"></i>
            <p class="fw-medium mb-1">No corporate KPIs are allocated to your department in this scorecard.</p>
            <a href="<?= esc($showLink) ?>" class="btn btn-light rounded-pill mt-2">View the scorecard</a>
        </div>
    </div>

<?php else: ?>

    <?php foreach ($board as $card): ?>
        <?php
        $kpiId  = (int) $card['id'];
        $dvPart = $deptHash !== '' ? '/version/' . $deptHash : '';
        $base   = $baseDeptKpiUrl . $dvPart;
        ?>
        <div class="dk-card" data-dk-card data-cascaded="<?= $card['measurements'] !== [] ? '1' : '0' ?>">

            <div class="dk-card-head">
                <span class="dk-card-accent" style="background:<?= esc($card['perspColor']) ?>;"></span>

                <div class="dk-card-head-left">
                    <div class="dk-crumbs">
                        <span class="dk-crumb-badge"><?= esc($card['perspective'] !== '' ? $card['perspective'] : '—') ?></span>
                        <?php if ($card['objective'] !== ''): ?>
                            <i class="fas fa-angle-right text-muted"></i>
                            <span><?= esc($card['objective']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="dk-kpi-name"><?= esc($card['name']) ?></h3>
                     <div class="dk-kpi-meta">
                         <span><i class="fas fa-barcode"></i> <?= esc($card['code'] !== '' ? $card['code'] : '—') ?></span>
                         <span>·</span>
                         <span><i class="fas fa-ruler"></i> <?= esc($card['unit'] !== '' ? $card['unit'] : '—') ?></span>
                         <span>·</span>
                         <span><?= $card['polarity'] === 'lower_better' ? '↓ lower is better' : '↑ higher is better' ?></span>
                         <span>·</span>
                         <span class="dk-kpi-target">Target: —</span>
                     </div>
                </div>

                <div class="dk-card-head-right">
                    <div class="dk-cascade-pill">
                        <span class="dk-cascade-pill-lbl">Dept. share</span>
                        <span class="dk-cascade-pill-val"><?= esc($fmt($card['weight'])) ?>%</span>
                    </div>
                    <button type="button" class="dk-card-toggle" data-dk-toggle
                            aria-label="Collapse / expand" title="Collapse / expand">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>

            <div class="dk-body">
                <?php if (is_file($dkListPartial)): ?>
                    <!-- htmx swap target: refreshed in place after every modal save. -->
                    <div id="dk-measurements-<?= $kpiId ?>">
                        <?= view('App\Modules\Bsc\Views\partials\_dept_measurements_list', [
                            'kpiId'         => $kpiId,
                            'kpiName'       => $card['name'],
                            'measurements'  => $card['measurements'],
                            'periods'       => $periods,
                            'isLocked'      => $isLocked,
                            'modalUrl'      => $base . '/measurements-modal?kpi_id=' . $kpiId,
                            'editBaseUrl'   => $base . '/measurement-edit',
                            'deleteBaseUrl' => $base . '/measurement-delete',
                        ]) ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger mb-0">
                        <strong>partials/_dept_measurements_list.php is missing</strong> — create it from the earlier step.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>

<?php endif; ?>




<!-- ═══════════════════ PUBLISH CONFIRMATION SMART ALERT ═══════════════════ -->
<div class="modal fade dkm-modal" id="publishConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content position-relative">
            
            <!-- X Close Button (Top Right) -->
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close" style="z-index: 10;"></button>
            
            <div class="modal-body text-center p-4 p-md-5">
                <div class="mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width:64px;height:64px;font-size:24px;">
                        <i class="fas fa-lock"></i>
                    </div>
                </div>
                <h5 class="fw-bold mb-2" style="font-size: 1.25rem; color: var(--md-on-surface);">Publish and lock?</h5>
                <p class="small mb-4" style="color: var(--md-text-secondary);">Once published, this department version will be locked. Measurements can no longer be edited. You will need to create a new version to make future changes.</p>
                
                <!-- Side-by-side buttons -->
                <div class="d-flex gap-3 justify-content-center flex-nowrap">
                    <button type="button" class="dkm-save-btn flex-fill justify-content-center"
                            hx-post="<?= esc($publishUrl) ?>"
                            hx-target="#dkToastSink"
                            hx-swap="innerHTML"
                            hx-indicator="#dkSpinner"
                            data-bs-dismiss="modal">
                        <i class="fas fa-lock"></i> Yes, Publish
                    </button>
                    <button type="button" class="btn btn-light rounded-pill flex-fill justify-content-center" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    
                </div>
            </div>
        </div>
    </div>
</div>



</div><!-- /.bsc-md -->

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    window.DK_CSRF_NAME   = '<?= esc(csrf_token()) ?>';
    window.DK_CSRF_COOKIE = '<?= esc(config('Security')->cookieName ?: 'csrf_cookie') ?>';
</script>

<?php if (is_file($dkJsFile)): ?>
<script><?= file_get_contents($dkJsFile) ?></script>
<?php endif; ?>

<script>
    (function () {
        'use strict';

        if (!document.getElementById('modals-container')) {
            var mc = document.createElement('div');
            mc.id = 'modals-container';
            document.body.appendChild(mc);
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-dk-toggle]') : null;
            if (btn) {
                var card = btn.closest('.dk-card');
                if (card) { card.classList.toggle('collapsed'); }
            }
        });

        var search = document.getElementById('dkSearch');

        function applyFilters() {
            var q    = ((search && search.value) || '').toLowerCase().trim();
            var btn  = document.querySelector('.dk-filter-btn.active');
            var mode = btn ? btn.getAttribute('data-dk-filter') : 'all';

            document.querySelectorAll('[data-dk-card]').forEach(function (card) {
                var okText = !q || card.textContent.toLowerCase().indexOf(q) !== -1;
                var okMode = mode === 'all'
                    || (mode === 'cascaded' && card.getAttribute('data-cascaded') === '1')
                    || (mode === 'pending'  && card.getAttribute('data-cascaded') === '0');

                card.classList.toggle('d-none', !(okText && okMode));
            });
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('[data-dk-filter-btn]') : null;
            if (!btn) { return; }
            document.querySelectorAll('.dk-filter-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            applyFilters();
        });

        if (search) { search.addEventListener('input', applyFilters); }

        function dkRefreshStats() {
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-dk-card]'));
            var total = cards.length, done = 0, meas = 0;

            cards.forEach(function (card) {
                var n = card.querySelectorAll('.dkm-card').length;
                meas += n;
                card.setAttribute('data-cascaded', n > 0 ? '1' : '0');
                if (n > 0) { done++; }
            });

            var set = function (sel, val) {
                var el = document.querySelector(sel);
                if (el) { el.textContent = String(val); }
            };

            set('[data-dk-stat="total"]',   total);
            set('[data-dk-stat="done"]',    done);
            set('[data-dk-stat="meas"]',    meas);
            set('[data-dk-stat="pending"]', total - done);
            set('[data-dk-count="all"]',      '(' + total + ')');
            set('[data-dk-count="cascaded"]', '(' + done + ')');
            set('[data-dk-count="pending"]',  '(' + (total - done) + ')');
        }

        document.body.addEventListener('htmx:afterSwap', dkRefreshStats);
    })();
</script>

<script>if (window.lucide) { lucide.createIcons(); }</script>

<?php $this->endSection() ?>