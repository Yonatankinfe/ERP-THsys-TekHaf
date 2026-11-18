<?php $this->extend('master') ?>

<?php $this->section('styles') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css">

<style>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/setting/assets/css/list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Bsc/Views/assets/new.css') ?>
</style>


<?php $this->endSection() ?>

<?php $this->section('main') ?>

<div class="bsc-md">

<?php
/* ------------------------------------------------------------------
   Presentation helpers only — every value arrives from
   ScorecardService::getScorecardBuilderData().
   ------------------------------------------------------------------ */
 $statusDraft = \App\Modules\Bsc\Constants\ScorecardStatus::DRAFT;

 $isHex = static fn (string $color): bool => (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $color);
 $tint  = static fn (string $color): string => $isHex($color) ? $color . '15' : 'rgba(79, 70, 229, .09)';

/* Font Awesome equivalents for the lucide icon names stored in settings. */
 $faIcon = static fn (string $name): string => match ($name) {
    'trending-up'    => 'fa-arrow-trend-up',
    'trending-down'  => 'fa-arrow-trend-down',
    'users'          => 'fa-users',
    'settings'       => 'fa-gear',
    'graduation-cap' => 'fa-graduation-cap',
    'target'         => 'fa-bullseye',
    'activity'       => 'fa-chart-line',
    'layers'         => 'fa-layer-group',
    'zap'            => 'fa-bolt',
    'award'          => 'fa-award',
    'briefcase'      => 'fa-briefcase',
    'bar-chart'      => 'fa-chart-column',
    'dollar-sign'    => 'fa-dollar-sign',
    default          => 'fa-layer-group',
};

 $groupedObjectives = $groupedObjectives ?? [];
 $periods           = $periods ?? [];
 $selectedYear      = $selectedYear ?? null;
 $departments       = $departments ?? [];
 $totalWeight       = (float) ($totalWeight ?? 0);
 $twOk              = abs($totalWeight - 100) < 0.05;
 $tableColspan      = 4 + count($periods);

/* ------------------------------------------------------------------
   One builder serves BOTH create and edit. `$formMode` is supplied by
   BscController; edit simply pre-fills the stored values instead of
   rendering them empty. A single view guarantees the edit screen can
   never drift out of sync with the create screen.
   ------------------------------------------------------------------ */
$formMode  = $formMode ?? 'create';
$isEdit    = $formMode === 'edit';
$scorecard = $scorecard ?? [];
$fileBase  = rtrim((string) ($fileLink ?? site_url(ADMIN_AREA . '/bsc/file/')), '/');
$hasMap    = ($scorecard['strategicMap'] ?? '') !== '';
$hashId    = (string) ($scorecard['hashId'] ?? '');
$fileUrl   = static function (string $kind, int $attachmentId = 0) use ($fileBase, $hashId): string {
    $url = $fileBase . '/' . $hashId . '/' . $kind;

    return $attachmentId > 0 ? $url . '/' . $attachmentId : $url;
};

$formId     = $isEdit ? 'bscEditForm' : 'bscCreateForm';
$formAction = $isEdit ? (string) ($updateLink ?? '') : (string) url_to('bsc-store');

/* Stored values used to pre-fill the editor: kpiId => [targets, allocations]. */
$prefill = $kpiValues ?? [];

$valueFor = static function (int $kpiId, int $periodId) use ($prefill): ?string {
    $value = $prefill[$kpiId]['targets'][$periodId] ?? null;

    return $value === null ? null : rtrim(rtrim(number_format((float) $value, 2), '0'), '.');
};

$allocsFor = static fn (int $kpiId): array => $prefill[$kpiId]['allocations'] ?? [];

 $deptJson = json_encode(
    array_map(static fn (array $d): array => ['id' => (int) $d['id'], 'name' => (string) $d['name']], $departments),
    JSON_HEX_TAG | JSON_UNESCAPED_UNICODE
);

 $periodsJson = json_encode(
    array_map(static fn (array $p): array => [
        'id' => (int) $p['id'], 'name' => (string) $p['name'], 'range' => (string) $p['range'],
    ], $periods),
    JSON_HEX_TAG | JSON_UNESCAPED_UNICODE
);

 $langJson = json_encode([
    'expandAll'           => lang('Bsc.expandAll'),
    'collapseAll'         => lang('Bsc.collapseAll'),
    'departmentAllocation' => lang('Bsc.departmentAllocation'),
    'quarterlyTargets'    => lang('Bsc.quarterlyTargets'),
    'none'                => lang('Bsc.none'),
    'editInTree'          => lang('Bsc.editInTree'),
    'editInTreeShort'     => lang('Bsc.editInTreeShort'),
    'toAssign'            => lang('Bsc.toAssign'),
    'moreDepartments'     => lang('Bsc.moreDepartments'),
    'addDepartment'       => lang('Bsc.addDepartment'),
    'noDepartmentsYet'    => lang('Bsc.noDepartmentsYet'),
    'allocationHint'      => lang('Bsc.allocationHint'),
    'done'                => lang('Bsc.done'),
    'remove'              => lang('Bsc.remove'),
    'selectDepartment'    => lang('Bsc.selectDepartment'),
    'deptWeight'          => lang('Bsc.deptWeight'),
    'noDepartments'       => lang('Bsc.noDepartmentsAvailable'),
    'hasDepts'            => $departments !== [] ? 1 : 0,
], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE);

/* No `required` on the native select — Tom Select hides it, so the browser
   cannot focus it for native validation; we validate on submit in JS. */
 $deptSelectHtml = static function (int $kpiId, ?int $selected = null) use ($departments): string {
    $html = '<select class="dept-select" name="kpis[' . $kpiId . '][departments][][department_id]">';
    $html .= '<option value="">' . esc(lang('Bsc.selectDepartment')) . '</option>';
    foreach ($departments as $department) {
        $id           = (int) $department['id'];
        $selectedAttr = ($selected !== null && $selected === $id) ? ' selected' : '';
        $html .= '<option value="' . $id . '"' . $selectedAttr . '>' . esc($department['name']) . '</option>';
    }

    return $html . '</select>';
};

/* One editable department row, pre-filled when editing a saved scorecard. */
$deptRowHtml = static function (int $kpiId, ?array $alloc) use ($deptSelectHtml): string {
    $departmentId = $alloc === null ? null : (int) $alloc['department_id'];
    $weight       = ($alloc === null || $alloc['weight'] === null)
        ? ''
        : rtrim(rtrim(number_format((float) $alloc['weight'], 2), '0'), '.');

    $html  = '<div class="dept-row" data-dept-row>';
    $html .= $deptSelectHtml($kpiId, $departmentId);
    $html .= '<div class="dept-weight-wrap">';
    $html .= '<input type="number" name="kpis[' . $kpiId . '][departments][][weight]" value="' . esc($weight) . '"'
        . ' min="0" max="100" step="0.01" placeholder="0" aria-label="' . esc(lang('Bsc.deptWeight')) . '">';
    $html .= '<span class="percent-mark">%</span></div>';
    $html .= '<button type="button" class="bsc-icon-btn" data-dept-remove aria-label="' . esc(lang('Bsc.remove')) . '">'
        . '<i class="fas fa-xmark fa-12"></i></button>';

    return $html . '</div>';
};
?>

<x-page-head>
    <!-- ═══════════════ TOP BAR ═══════════════ -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <a href="<?= esc($isEdit ? ($showLink ?? $adminLink) : ($backUrl ?? $adminLink)) ?>" class="bsc-icon-btn" aria-label="<?= esc(lang('Bsc.back')) ?>">
                <i class="fas fa-arrow-left fa-20"></i>
            </a>
            <div class="min-w-0">
                <h2 class="bsc-headline mb-0 text-truncate">
                    <?= esc($isEdit ? (string) ($scorecard['title'] ?? lang('Bsc.editScorecard')) : lang('Bsc.newScorecard')) ?>
                </h2>
                <div class="bsc-body-sm">
                    <?php if ($isEdit): ?>
                        <?= esc(lang('Bsc.editIntro')) ?>
                    <?php else: ?>
                        <?= count($groupedObjectives) ?> <?= esc(lang('Bsc.perspectivesLabel')) ?> ·
                        <?= (int) $objectiveCount ?> <?= esc(lang('Bsc.objectivesLabel')) ?> ·
                        <?= (int) $kpiCount ?> <?= esc(lang('Bsc.kpisLabel')) ?> <?= esc(lang('Bsc.fromBscSettings')) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php /* A scorecard is a lineage of versions. The current one is edited
                 in place; the history is where a new version is forked or an
                 earlier one is brought back. That machinery is superadmin-only. */ ?>
        <?php if ($isEdit && ($canManageVersions ?? false)): ?>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a class="bsc-outlined-btn" href="<?= esc($versionsLink ?? '#') ?>">
                    <i class="fas fa-code-branch fa-16"></i>
                    <?= esc(lang('Bsc.versionHistory')) ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<form id="<?= esc($formId) ?>" method="post" enctype="multipart/form-data" action="<?= esc($formAction) ?>">
    <?php if (function_exists('csrf_field')) echo csrf_field(); ?>
    <input type="hidden" name="scope_year" value="<?= (int) old('scope_year', (string) ($isEdit ? ($scorecard['scopeYear'] ?? date('Y')) : ($selectedYear ?? date('Y')))) ?>">

    <!-- ═══════════════ SECTION 1 — GENERAL ═══════════════ -->
    <div class="bsc-surface">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:var(--md-secondary-container);color:var(--md-primary);">
                <i class="fas fa-circle-info fa-20"></i>
            </div>
            <div class="min-w-0">
                <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.generalInformation')) ?></h5>
                <div class="bsc-body-sm"><?= esc(lang('Bsc.generalInfoSubtitle')) ?></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="md-field<?= $isEdit ? ' is-readonly' : '' ?>" id="fTitleField">
                    <label for="fTitle"><?= esc(lang('Bsc.scorecardTitle')) ?></label>
                    <?php if ($isEdit): ?>
                        <?php /* The title identifies the version, so it stays read-only
                                here and the value travels in a hidden field. */ ?>
                        <input type="text" id="fTitle" value="<?= esc(old('title', (string) ($scorecard['title'] ?? ''))) ?>" disabled>
                        <input type="hidden" name="title" value="<?= esc((string) ($scorecard['title'] ?? '')) ?>">
                    <?php else: ?>
                        <input type="text" id="fTitle" name="title" maxlength="120"
                               value="<?= esc(old('title', '')) ?>">
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-12">
                <div class="md-field">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="fDesc" class="mb-0"><?= esc(lang('Bsc.description')) ?></label>
                        <span class="bsc-body-sm"><span id="descCount">0</span> / 2000</span>
                    </div>
                    <textarea id="fDesc" name="description" rows="3" maxlength="2000"
                              ><?= esc(old('description', (string) ($isEdit ? ($scorecard['description'] ?? '') : ''))) ?></textarea>
                </div>
            </div>

            <?php if ($isEdit): ?>
                <?php $attachments = $attachments ?? []; ?>
                <?php /* Current live performance, rendered with the SAME shared
                         dial as the list and the detail screen. */ ?>
                <?php $editMetrics = $metrics ?? []; ?>
                <?php $editTh      = $editMetrics['threshold'] ?? null; ?>

                <div class="col-12">
                    <hr style="border-color:var(--md-outline-variant);">
                    <div class="row g-4">
                        <?php /* Compact dial — sits beside the map instead of
                                 claiming a whole row of its own. */ ?>
                        <div class="col-12 col-sm-6 col-lg-4 order-lg-1">
                            <div class="bsc-label mb-2"><?= esc(lang('Bsc.overallPerformance')) ?></div>
                            <div class="bsc-edit-dial">
                                <?= view('App\Modules\Bsc\Views\partials\_performance_gauge', [
                                    'gauge'      => $gauge ?? [],
                                    'gaugeValue' => (float) ($editMetrics['overall'] ?? 0),
                                    'gaugeLabel' => (string) ($editTh['label'] ?? lang('Bsc.none')),
                                    'gaugeColor' => (string) ($editMetrics['color'] ?? '#6c757d'),
                                    'gaugeId'    => 'bsc-edit-dial',
                                    'gaugeSize'  => 'bsc-dial-sm',
                                ]) ?>
                            </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4 order-lg-2">
                            <div class="bsc-label mb-2"><?= esc(lang('Bsc.strategicMap')) ?></div>

                            <?php /* Edit mode keeps ONE file input for the whole
                                     lifecycle. The stored image and the freshly
                                     picked one both render through the same
                                     #editMapPreview node, so "upload" and
                                     "remove" act on the same slot. */ ?>
                            <input type="file" id="mapReplaceEdit" name="strategic_map" accept="image/*" class="d-none">
                            <input type="checkbox" id="mapRemoveEdit" name="remove_strategic_map" value="1" class="d-none">

                            <div class="bsc-map-shot" id="editMapPreview"
                                 <?= $hasMap ? '' : 'hidden' ?>
                                 role="button" tabindex="0"
                                 aria-label="<?= esc(lang('Bsc.viewImage')) ?>">
                                <img id="editMapImg"
                                     src="<?= $hasMap ? esc($fileUrl('map')) : '' ?>"
                                     alt="<?= esc(lang('Bsc.strategicMap')) ?>">
                                <span class="bsc-map-shot-zoom">
                                    <i class="fas fa-expand"></i> <?= esc(lang('Bsc.viewImage')) ?>
                                </span>
                            </div>

                            <div class="bsc-map-actions">
                                <button type="button" class="mini-btn" id="mapPickEdit">
                                    <i class="fas fa-arrow-up-from-bracket"></i> <?= esc(lang('Bsc.upload')) ?>
                                </button>
                                <button type="button" class="mini-btn danger" id="mapDropEdit"
                                        <?= $hasMap ? '' : 'hidden' ?>>
                                    <i class="fas fa-trash-can"></i> <?= esc(lang('Bsc.remove')) ?>
                                </button>
                            </div>

                            <?php if (! $hasMap): ?>
                                <div class="bsc-map-thumb is-empty" id="editMapEmpty" role="button" tabindex="0">
                                    <i class="fas fa-image fa-20"></i>
                                    <span class="bsc-body-sm"><?= esc(lang('Bsc.uploadStrategicMap')) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-lg-4 order-lg-3">
                            <div class="bsc-label mb-2"><?= esc(lang('Bsc.attachmentsLabel')) ?></div>

                            <?php if ($attachments === []): ?>
                                <div class="bsc-body-sm mb-2"><?= esc(lang('Bsc.noDocuments')) ?></div>
                            <?php endif; ?>

                            <?php /* Hidden holders for documents removed in this session. */ ?>
                            <div id="attachRemoved" class="d-none"></div>

                            <ul class="bsc-doc-list">
                                <?php foreach ($attachments as $file): ?>
                                    <?php $fid = (int) ($file['id'] ?? 0); ?>
                                    <li data-attach-row="<?= $fid ?>">
                                        <a class="bsc-doc-item" href="<?= esc($fileUrl('attachment', $fid)) ?>"
                                           target="_blank" rel="noopener" download>
                                            <span class="bsc-doc-ic"><i class="fas <?= esc((string) ($file['icon'] ?? 'fa-file')) ?> fa-16"></i></span>
                                            <span class="min-w-0 flex-grow-1">
                                                <span class="d-block small fw-medium text-truncate"><?= esc((string) ($file['file_name'] ?? '')) ?></span>
                                                <span class="bsc-body-sm"><?= esc((string) ($file['sizeText'] ?? '')) ?></span>
                                            </span>
                                            <i class="fas fa-download fa-14 text-muted"></i>
                                        </a>
                                        <?php /* NO remove_attachments[] marker is rendered here.
                                             It used to sit inside the form from page load, so every
                                             existing attachment id was submitted as "delete this"
                                             on EVERY save and the documents were wiped (row and
                                             file) each time the scorecard was edited. The marker
                                             is now created by JS only when the user actually
                                             clicks the ✕ — see the [data-attach-remove]
                                             handler below. */ ?>
                                        <button type="button" class="bsc-icon-btn" data-attach-remove
                                                aria-label="<?= esc(lang('Bsc.remove')) ?>">
                                            <i class="fas fa-xmark fa-12"></i>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <div class="bsc-doc-add mt-3">
                                <label class="bsc-outlined-btn" for="attachInputEdit">
                                    <i class="fas fa-paperclip"></i> <?= esc(lang('Bsc.addDocument')) ?>
                                </label>
                                <input type="file" id="attachInputEdit" name="attachments[]" class="d-none" multiple>
                                <div class="bsc-body-sm">
                                    <?= esc(lang('Bsc.attachmentHint', ['limit' => $attachmentLimitLabel ?? '10 MB'])) ?>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2 mt-2" id="attachList"></div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
            <div class="col-lg-7">
                <div class="bsc-label mb-2"><?= esc(lang('Bsc.attachments')) ?></div>
                <div class="md-upload-zone" id="attachZone" role="button" tabindex="0" aria-label="<?= esc(lang('Bsc.attachments')) ?>">
                    <div class="md-upload-icon"><i class="fas fa-paperclip fa-20"></i></div>
                    <div class="bsc-body-md fw-medium"><?= esc(lang('Bsc.dropFiles')) ?> <span style="color:var(--md-primary);text-decoration:underline;"><?= esc(lang('Bsc.browse')) ?></span></div>
                    <div class="bsc-body-sm mt-1"><?= esc(lang('Bsc.attachmentHint', ['limit' => $attachmentLimitLabel ?? '10 MB'])) ?></div>
                    <input type="file" id="attachInput" name="attachments[]" class="d-none" multiple>
                </div>
                <div class="d-flex flex-column gap-2 mt-3" id="attachList"></div>
            </div>

            <div class="col-lg-5">
                <div class="bsc-label mb-2"><?= esc(lang('Bsc.strategicMap')) ?></div>
                <div class="md-map-frame" id="mapZone">
                    <span class="md-map-badge"><i class="fas fa-map fa-12 me-1"></i> <?= esc(lang('Bsc.strategicMap')) ?></span>
                    <div class="md-map-actions">
                        <button type="button" class="bsc-icon-btn" id="mapReplace" title="<?= esc(lang('Bsc.upload')) ?>"><i class="fas fa-upload fa-14"></i></button>
                        <button type="button" class="bsc-icon-btn" id="mapExpand" title="<?= esc(lang('Bsc.viewImage')) ?>" disabled><i class="fas fa-expand fa-14"></i></button>
                        <button type="button" class="bsc-icon-btn" id="mapRemove" title="<?= esc(lang('Bsc.remove')) ?>" disabled><i class="fas fa-trash-can fa-14"></i></button>
                    </div>
                    <div id="mapPreview" style="aspect-ratio:16/10;">
                        <div class="md-upload-zone" style="height:100%;display:flex;flex-direction:column;justify-content:center;">
                            <div class="md-upload-icon"><i class="fas fa-image fa-20"></i></div>
                            <div class="bsc-body-md fw-medium"><?= esc(lang('Bsc.uploadStrategicMap')) ?></div>
                            <div class="bsc-body-sm mt-1"><?= esc(lang('Bsc.imageHint')) ?></div>
                        </div>
                    </div>
                    <input type="file" id="mapInput" name="strategic_map" accept="image/*" class="d-none">
                </div>
                <div class="bsc-body-sm mt-1"><?= esc(lang('Bsc.strategicMapHint')) ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ═══════════════ SECTION 2 — SCORECARD ═══════════════ -->
    <div class="bsc-surface">
        <div class="bsc-surface-head">
            <div class="bsc-surface-icon" style="background:#eaddff;color:#6750a4;">
                <i class="fas fa-layer-group fa-20"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
                <h5 class="bsc-panel-title mb-0"><?= esc(lang('Bsc.scorecardKpiTargets')) ?></h5>
                <div class="bsc-body-sm"><?= esc(lang('Bsc.structureFromSettings')) ?></div>
            </div>
        </div>

        <?php if ($groupedObjectives === []): ?>
            <div class="empty-state-box py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width:80px;height:80px;">
                    <i class="fas fa-layer-group" style="font-size:36px;color:#ced4da;"></i>
                </div>
                <h4 class="fw-bold mb-2"><?= esc(lang('Bsc.noPerspectivesConfigured')) ?></h4>
                <p class="text-muted mb-4"><?= esc(lang('Bsc.defineStructureFirst')) ?></p>
                <div class="d-flex justify-content-center">
                    <a href="<?= esc($settingsLink) ?>" class="bsc-outlined-btn">
                        <i class="fas fa-sliders fa-14"></i> <?= esc(lang('Bsc.openBscSettings')) ?>
                    </a>
                </div>
            </div>
        <?php else: ?>

        <!-- toolbar -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <div class="bsc-search" style="flex:1 1 260px; max-width:440px;">
                <i class="fas fa-magnifying-glass fa-16"></i>
                <input type="search" id="bsc-search" placeholder="<?= esc(lang('Bsc.search')) ?>" aria-label="<?= esc(lang('Bsc.search')) ?>">
            </div>
            <div class="view-toggle ms-auto" role="group" aria-label="Scorecard view">
                <button type="button" data-view="tree" class="active">
                    <i class="fas fa-sitemap fa-14"></i> <?= esc(lang('Bsc.treeLabel')) ?>
                </button>
                <button type="button" data-view="table">
                    <i class="fas fa-table fa-14"></i> <?= esc(lang('Bsc.tableLabel')) ?>
                </button>
            </div>
            <button type="button" class="bsc-outlined-btn" id="btnToggleAll">
                <i class="fas fa-angles-up fa-14"></i>
                <span id="btnToggleAllText"><?= esc(lang('Bsc.expandAll')) ?></span>
            </button>
        </div>

        <?php if ($periods === []): ?>
            <div class="ref-strip">
                <span class="bsc-chip warn">
                    <i class="fas fa-calendar-xmark fa-12"></i>
                    <?= esc(lang('Bsc.noScoringPeriods')) ?>
                    <a href="<?= esc($settingsLink) ?>" style="color:inherit;text-decoration:underline;"><?= esc(lang('Bsc.definePeriods')) ?></a>
                </span>
            </div>
        <?php endif; ?>

        <!-- ════ TREE VIEW — Bsc settings accordion markup (structure read-only) ════ -->
        <div id="treeView">
            <div class="accordion persp-accordion" id="perspectivesAccordion">
                <?php $firstP = true; ?>
                <?php foreach ($groupedObjectives as $pid => $group): ?>
                    <?php
                    $perspective = $group['perspective'];
                    $pColor      = (string) ($perspective->color ?: '#4f46e5');
                    $pIcon       = (string) ($perspective->icon ?: 'layers');
                    $objectives  = $group['objectives'];
                    ?>
                    <div class="accordion-item perspective-item" data-id="<?= (int) $pid ?>">
                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                            <button class="accordion-button <?= $firstP ? '' : 'collapsed' ?> flex-grow-1 shadow-none border-0" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#persp-collapse-<?= (int) $pid ?>">
                                <div class="rounded-3 d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width:42px;height:42px;background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                    <i class="fas <?= esc($faIcon($pIcon)) ?> fa-20"></i>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 min-w-0 me-3">
                                    <span class="fw-bold fs-5 text-truncate"><?= esc($perspective->name) ?></span>
                                    <span class="badge bg-light text-secondary border rounded-pill mt-1 align-self-start" style="font-size: 11px;"><?= esc($perspective->code) ?></span>
                                </div>
                                <div class="d-flex align-items-center gap-4 flex-shrink-0 me-3">
                                    <div class="d-none d-lg-flex align-items-center gap-2" style="width: 120px;">
                                        <div class="mini-progress flex-grow-1">
                                            <div class="bar" style="width: <?= min(100, (float) $perspective->weight) ?>%; background:<?= esc($pColor) ?>;"></div>
                                        </div>
                                        <span class="fw-bold small" style="color:<?= esc($pColor) ?>; width: 45px;">
                                            <?= number_format((float) $perspective->weight, 1) ?>%
                                        </span>
                                    </div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">
                                        <?= count($objectives) ?> <?= esc(lang('Bsc.tabObjectives')) ?>
                                    </span>
                                </div>
                            </button>
                        </h2>
                        <div id="persp-collapse-<?= (int) $pid ?>" class="accordion-collapse collapse <?= $firstP ? 'show' : '' ?>">
                            <div class="accordion-body">
                                <?php if ($objectives === []): ?>
                                    <div class="empty-state-box py-4">
                                        <i class="fas fa-bullseye" style="font-size:28px;color:#ced4da;"></i>
                                        <h6 class="fw-bold mt-2"><?= esc(lang('Bsc.noObjectives')) ?></h6>
                                        <p class="text-muted small mb-0">
                                            <?= esc(lang('Bsc.addStrategicObjectives')) ?> —
                                            <a href="<?= esc($settingsLink) ?>"><?= esc(lang('Bsc.bscSettings')) ?></a>
                                        </p>
                                    </div>
                                <?php else: ?>
                                    <div class="accordion obj-accordion" id="obj-acc-<?= (int) $pid ?>">
                                        <?php foreach ($objectives as $objective): ?>
                                            <?php
                                            $objectiveData = $objective['data'];
                                            $kpis          = $objective['kpis'];
                                            $kpiWeight     = 0.0;
                                            foreach ($kpis as $kpi) {
                                                $kpiWeight += (float) $kpi->weight;
                                            }
                                            $kpiWeightOk = $kpis !== [] && abs($kpiWeight - 100) < 0.05;
                                            ?>
                                            <div class="accordion-item objective-item" data-id="<?= (int) $objectiveData->id ?>">
                                                <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                    <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#obj-collapse-<?= (int) $objectiveData->id ?>">
                                                        <i class="fas fa-bullseye fa-16 me-3 text-muted flex-shrink-0"></i>
                                                        <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                            <span class="fw-semibold text-truncate"><?= esc($objectiveData->name) ?></span>
                                                            <?php if ((string) $objectiveData->code !== ''): ?>
                                                                <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 11px;"><?= esc($objectiveData->code) ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                            <div class="d-none d-md-flex align-items-center gap-2" style="width: 100px;">
                                                                <div class="mini-progress flex-grow-1">
                                                                    <div class="bar bg-secondary" style="width: <?= min(100, (float) $objectiveData->weight) ?>%;"></div>
                                                                </div>
                                                                <span class="fw-bold small text-muted" style="width: 40px;">
                                                                    <?= number_format((float) $objectiveData->weight, 1) ?>%
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h2>
                                                <div id="obj-collapse-<?= (int) $objectiveData->id ?>" class="accordion-collapse collapse">
                                                    <div class="accordion-body">
                                                        <div class="mb-3">
                                                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px; letter-spacing: 0.5px;"><?= esc(lang('Bsc.description')) ?></small>
                                                            <p class="text-muted small mb-0"><?= esc($objectiveData->description ?: lang('Bsc.noDescription')) ?></p>
                                                        </div>

                                                        <?php if ($kpis === []): ?>
                                                            <div class="empty-state-box py-3">
                                                                <i class="fas fa-arrow-trend-up" style="font-size:24px;color:#ced4da;"></i>
                                                                <p class="text-muted small mt-2 mb-0"><?= esc(lang('Bsc.noKpis')) ?> — <a href="<?= esc($settingsLink) ?>"><?= esc(lang('Bsc.bscSettings')) ?></a></p>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="accordion kpi-accordion" id="kpi-acc-<?= (int) $objectiveData->id ?>">
                                                                <?php foreach ($kpis as $kpi): ?>
                                                                    <?php $kId = (int) $kpi->id; ?>
                                                                    <div class="accordion-item kpi-item" data-id="<?= $kId ?>">
                                                                        <h2 class="accordion-header d-flex align-items-stretch m-0">
                                                                            <button class="accordion-button collapsed flex-grow-1 shadow-none border-0" type="button"
                                                                                    data-bs-toggle="collapse" data-bs-target="#kpi-collapse-<?= $kId ?>">
                                                                                <i class="fas fa-chart-line fa-14 me-3 text-muted flex-shrink-0"></i>
                                                                                <div class="d-flex align-items-center flex-grow-1 min-w-0 me-3">
                                                                                    <span class="fw-semibold text-truncate"><?= esc($kpi->name) ?></span>
                                                                                    <?php if ((string) $kpi->code !== ''): ?>
                                                                                        <span class="badge bg-light text-secondary border rounded-pill ms-2 flex-shrink-0" style="font-size: 10px;"><?= esc($kpi->code) ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                                                                                    <?php if ($kpi->polarity === 'higher_better'): ?>
                                                                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i class="fas fa-arrow-trend-up fa-12"></i> <?= esc(lang('Bsc.higherBetter')) ?>
                                                                                        </span>
                                                                                    <?php else: ?>
                                                                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill d-none d-sm-inline" style="font-size: 11px;">
                                                                                            <i class="fas fa-arrow-trend-down fa-12"></i> <?= esc(lang('Bsc.lowerBetter')) ?>
                                                                                        </span>
                                                                                    <?php endif; ?>
                                                                                    <span class="fw-bold small text-muted" style="width: 40px; text-align: right;">
                                                                                        <?= number_format((float) $kpi->weight, 1) ?>%
                                                                                    </span>
                                                                                </div>
                                                                            </button>
                                                                        </h2>
                                                                        <div id="kpi-collapse-<?= $kId ?>" class="accordion-collapse collapse">
                                                                            <div class="accordion-body">
                                                                                <div class="row g-4">
                                                                                    <div class="col-lg-4">
                                                                                        <div class="d-flex flex-wrap gap-2">
                                                                                            <span class="bsc-chip py-0" style="height:24px;"><?= esc($kpi->unit ?: '—') ?></span>
                                                                                            <span class="bsc-chip py-0" style="height:24px;"><?= number_format((float) $kpi->weight, 1) ?><?= esc(lang('Bsc.ofObjective')) ?></span>
                                                                                        </div>
                                                                                        <p class="text-muted small mt-3 mb-0"><?= esc($kpi->description ?: lang('Bsc.noDescription')) ?></p>
                                                                                    </div>

                                                                                    <div class="col-lg-8">
                                                                                        <?php if ($periods !== []): ?>
                                                                                            <div class="bsc-label mb-2"><?= esc(lang('Bsc.quarterlyTargets')) ?> (<?= esc($kpi->unit ?: lang('Bsc.value')) ?>)</div>
                                                                                            <div class="kpi-quarter-grid">
                                                                                                <?php foreach ($periods as $period): ?>
                                                                                                    <div class="kpi-q-box">
                                                                                                        <div class="q-label">
                                                                                                            <span><?= esc($period['name']) ?></span>
                                                                                                            <span><?= esc($period['range']) ?></span>
                                                                                                        </div>
                                                                                                        <input type="number" step="0.01" name="kpis[<?= $kId ?>][targets][<?= (int) $period['id'] ?>]"
                                                                                                               value="<?= esc(old('kpis.' . $kId . '.targets.' . (int) $period['id'], $valueFor($kId, (int) $period['id']) ?? '')) ?>"
                                                                                                               aria-label="<?= esc($period['name']) ?> target">
                                                                                                    </div>
                                                                                                <?php endforeach; ?>
                                                                                            </div>
                                                                                        <?php else: ?>
                                                                                            <div class="bsc-body-sm mb-3"><?= esc(lang('Bsc.noPeriodsTargets')) ?></div>
                                                                                        <?php endif; ?>

                                                                                        <?php if ($departments !== []): ?>
                                                                                            <div class="dept-slot" data-dept-slot="<?= $kId ?>">
                                                                                            <div class="dept-block" data-dept-block="<?= $kId ?>">
                                                                                                <div class="dept-block-head d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-1">
                                                                                                    <span class="d-inline-flex align-items-center gap-2">
                                                                                                        <span class="bsc-label mb-0"><?= esc(lang('Bsc.departmentAllocation')) ?></span>
                                                                                                        <span class="bsc-chip py-0" style="height:22px;font-size:.6875rem;" id="dept-total-<?= $kId ?>">—</span>
                                                                                                    </span>
                                                                                                    <span class="d-inline-flex align-items-center gap-1">
                                                                                                        <button type="button" class="mini-btn primary" data-dept-add="<?= $kId ?>" title="<?= esc(lang('Bsc.addRow')) ?>">
                                                                                                            <i class="fas fa-plus"></i> <?= esc(lang('Bsc.addRow')) ?>
                                                                                                        </button>
                                                                                                        <button type="button" class="mini-btn" data-dept-all="<?= $kId ?>" title="<?= esc(lang('Bsc.selectAll')) ?>">
                                                                                                            <i class="fas fa-list-check"></i> <?= esc(lang('Bsc.selectAll')) ?>
                                                                                                        </button>
                                                                                                        <button type="button" class="mini-btn danger" data-dept-none="<?= $kId ?>" title="<?= esc(lang('Bsc.removeAll')) ?>">
                                                                                                            <i class="fas fa-trash-can"></i> <?= esc(lang('Bsc.removeAll')) ?>
                                                                                                        </button>
                                                                                                    </span>
                                                                                                </div>
                                                                                                <div class="dept-rows" data-kpi="<?= $kId ?>">
                                                                                                    <?php
                                                                                                    $allocs = $allocsFor($kId);
                                                                                                    if ($allocs === []) {
                                                                                                        echo $deptRowHtml($kId, null);
                                                                                                    } else {
                                                                                                        foreach ($allocs as $alloc) {
                                                                                                            echo $deptRowHtml($kId, $alloc);
                                                                                                        }
                                                                                                    }
                                                                                                    ?>
                                                                                                </div>
                                                                                            </div>
                                                                                            </div>
                                                                                        <?php else: ?>
                                                                                            <div class="bsc-chip warn mt-3"><?= esc(lang('Bsc.noDepartmentsAvailable')) ?></div>
                                                                                        <?php endif; ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>

                                                            <div class="d-flex justify-content-end align-items-center gap-2 mt-3">
                                                                <span class="text-muted small"><?= esc(lang('Bsc.kpiWeights')) ?></span>
                                                                <span class="badge <?= $kpiWeightOk ? 'bg-success-subtle text-success-emphasis' : 'bg-warning-subtle text-warning-emphasis' ?> rounded-pill px-3 py-2 fw-semibold">
                                                                    <?= number_format($kpiWeight, 1) ?>%
                                                                </span>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php $firstP = false; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ════ TABLE VIEW ════ -->
        <div id="tableView" class="d-none">
            <div class="bsc-table-wrap">
                <table class="bsc-table" data-colspan="<?= (int) $tableColspan ?>">
                    <thead>
                        <tr>
                            <th><?= esc(lang('Bsc.kpiLabel')) ?></th>
                            <th><?= esc(lang('Bsc.objective')) ?></th>
                            <th class="text-end"><?= esc(lang('Bsc.weight')) ?></th>
                            <?php foreach ($periods as $period): ?>
                                <th><?= esc($period['name']) ?></th>
                            <?php endforeach; ?>
                            <th class="th-depts"><?= esc(lang('Bsc.departments')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupedObjectives as $pid => $group): ?>
                            <?php
                            $perspective = $group['perspective'];
                            $pColor      = (string) ($perspective->color ?: '#4f46e5');
                            ?>
                            <tr class="group-row" data-group="<?= (int) $pid ?>" style="--pc:<?= esc($pColor) ?>">
                                <td colspan="<?= (int) $tableColspan ?>">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <i class="fas fa-chevron-down chevron-arrow fa-14"></i>
                                        <?php /* Same coloured icon tile as the tree view
                                                 so a perspective reads identically in
                                                 both layouts. */ ?>
                                        <span class="bsc-persp-ic"
                                              style="background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>">
                                            <i class="fas <?= esc($faIcon((string) ($perspective->icon ?: 'layers'))) ?>"></i>
                                        </span>
                                        <span class="fw-bold"><?= esc($perspective->name) ?></span>
                                        <span class="badge bg-light text-secondary border rounded-pill" style="font-size:10px;"><?= esc($perspective->code) ?></span>
                                        <span class="text-muted small ms-2"><?= count($group['objectives']) ?> <?= esc(lang('Bsc.tabObjectives')) ?></span>
                                        <span class="d-flex align-items-center gap-2 ms-auto">
                                            <span class="mini-progress" style="width:70px;"><span class="bar" style="width:<?= min(100, (float) $perspective->weight) ?>%;background:<?= esc($pColor) ?>"></span></span>
                                            <span class="fw-bold small" style="color:<?= esc($pColor) ?>;width:40px;text-align:right;"><?= number_format((float) $perspective->weight, 1) ?>%</span>
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            <?php foreach ($group['objectives'] as $objective): ?>
                                <?php foreach ($objective['kpis'] as $kpi): ?>
                                    <?php $kId = (int) $kpi->id; ?>
                                    <tr class="kpi-row" data-group="<?= (int) $pid ?>" data-kpi="<?= $kId ?>" data-pc="<?= esc($pColor) ?>">
                                        <td>
                                            <div class="min-w-0" style="max-width:220px;">
                                                <div class="fw-semibold small text-truncate bsc-kpi-name"><?= esc($kpi->name) ?></div>
                                                <div class="text-muted text-truncate" style="font-size:.75rem;"><?= esc($kpi->code) ?> · <?= esc($kpi->unit ?: '—') ?> · <?= $kpi->polarity === 'higher_better' ? '↑' : '↓' ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="bsc-td-obj">
                                                <span class="o-ic"><i class="fas fa-bullseye fa-12"></i></span>
                                                <span class="min-w-0">
                                                    <span class="d-block small fw-medium text-truncate"><?= esc($objective['data']->name) ?></span>
                                                    <?php if ((string) $objective['data']->code !== ''): ?>
                                                        <span class="d-block text-muted" style="font-size:.6875rem;"><?= esc($objective['data']->code) ?></span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-end"><span class="fw-bold small text-muted"><?= number_format((float) $kpi->weight, 1) ?>%</span></td>
                                        <?php foreach ($periods as $index => $period): ?>
                                            <td>
                                                <span class="q-wrap">
                                                    <input type="number" class="cell-input" step="0.01"
                                                           name="kpis[<?= $kId ?>][targets][<?= (int) $period['id'] ?>]"
                                                           value="<?= esc(old('kpis.' . $kId . '.targets.' . (int) $period['id'], $valueFor($kId, (int) $period['id']) ?? '')) ?>"
                                                           aria-label="<?= esc($period['name']) ?> target">
                                                    <?php if ($index === 0): ?><span class="u"><?= esc($kpi->unit) ?></span><?php endif; ?>
                                                </span>
                                            </td>
                                        <?php endforeach; ?>
                                        <td>
                                            <div class="bsc-td-depts" data-dept-cell="<?= $kId ?>" role="button" tabindex="0"
                                                 aria-expanded="false" title="<?= esc(lang('Bsc.addDepartment')) ?>">
                                                <span class="td-none"><?= esc(lang('Bsc.toAssign')) ?></span>
                                                <span class="cell-add"><i class="fas fa-plus fa-12"></i></span>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="bsc-body-sm mt-2"><?= esc(lang('Bsc.tableHint')) ?></div>
        </div>
        <?php endif; ?>
    </div>

    <!-- ═══════════════ STICKY ACTION BAR — live total of entered allocations ═══════════════ -->
    <div class="bsc-bottom-bar">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="bsc-chip">
                <span class="bsc-chip-dot" style="background:var(--md-primary);"></span>
                <?= esc(lang('Bsc.allocationTotal')) ?>&nbsp;<strong id="allocTotal">Σ 0%</strong>
            </span>
            <span class="bsc-body-sm">
                <strong id="allocCount">0</strong> <?= esc(lang('Bsc.departmentRows')) ?> · <?= esc(lang('Bsc.structureShared')) ?>
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= esc($isEdit ? ($showLink ?? $adminLink) : ($backUrl ?? $adminLink)) ?>" class="bsc-text-btn"><?= esc(lang('Bsc.cancel')) ?></a>
            <?php if ($isEdit): ?>
                <a href="<?= esc($showLink ?? '#') ?>" class="bsc-outlined-btn"><?= esc(lang('Bsc.viewScorecard')) ?></a>
            <?php endif; ?>
            <button type="submit" name="action" value="<?= esc($statusDraft) ?>" class="bsc-outlined-btn"><?= esc(lang('Bsc.saveDraft')) ?></button>
            <button type="submit" name="action" value="publish" class="bsc-filled-btn">
                <i class="fas fa-check fa-16"></i> <?= esc($isEdit ? lang('Bsc.saveChanges') : lang('Bsc.createScorecard')) ?>
            </button>
        </div>
    </div>
</form>

<!-- strategic map lightbox -->
<div id="mapLightbox" aria-hidden="true"><img alt="Strategic map"></div>

</div>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
(function () {
    'use strict';

    var DEPTS   = <?= $deptJson ?>;
    var PERIODS = <?= $periodsJson ?>;
    var LANG    = <?= $langJson ?>;
    var IS_EDIT = <?= $isEdit ? 'true' : 'false' ?>;

    function byId(id) { return document.getElementById(id); }
    function qsa(s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); }
    function esc(t) { var d = document.createElement('div'); d.textContent = String(t == null ? '' : t); return d.innerHTML; }
    function attrEsc(t) { return esc(t).replace(/"/g, '&quot;'); }
    function fmt1(n) { n = Math.round((parseFloat(n) || 0) * 10) / 10; return n % 1 ? n.toFixed(1) : String(Math.round(n)); }

    function deptName(id) {
        for (var i = 0; i < DEPTS.length; i++) {
            if (String(DEPTS[i].id) === String(id)) { return DEPTS[i].name; }
        }
        return '?';
    }

    /* Current value of a department select, Tom Select or not. */
    function deptSelectValue(sel) {
        if (!sel) return '';
        return sel.tomSelect ? String(sel.tomSelect.getValue() || '') : String(sel.value || '');
    }

    /* A department may appear only ONCE per KPI: every other row's dropdown
       gets its already-used options disabled, so a duplicate cannot be picked. */
    function syncDuplicateOptions(kpiId) {
        var wrap = document.querySelector('.dept-rows[data-kpi="' + kpiId + '"]');
        if (!wrap) return;

        var rows = qsa('[data-dept-row]', wrap);

        rows.forEach(function (row) {
            var sel = row.querySelector('select.dept-select');
            if (!sel) return;

            var mine    = deptSelectValue(sel);
            var usedIds = {};

            rows.forEach(function (other) {
                if (other === row) return;
                var v = deptSelectValue(other.querySelector('select.dept-select'));
                if (v) { usedIds[v] = true; }
            });

            var opts = sel.options || [];
            for (var i = 0; i < opts.length; i++) {
                var value = opts[i].value;
                opts[i].disabled = !!value && usedIds[value] === true;
            }

            /* Tom Select caches option state, so refresh after toggling. */
            if (sel.tomSelect) {
                try { sel.tomSelect.refreshOptions(false); } catch (e) {}
            }
        });
    }

    /* ---------- Tom Select (dropdown at body level; no native required) ---------- */
    function initTom(sel) {
        if (!window.TomSelect || !sel || sel.tomSelect) return;
        try {
            new TomSelect(sel, { maxOptions: null, allowEmptyOption: true, dropdownParent: 'body' });
        } catch (e) {}
        sel.addEventListener('change', function () {
            var wrap = sel.closest('.dept-rows');
            if (wrap) {
                refreshDeptChip(wrap.dataset.kpi);
                syncDuplicateOptions(wrap.dataset.kpi);
            }
        });
    }
    qsa('select.dept-select').forEach(initTom);

    /* ---------- Bootstrap collapse helpers ---------- */
    function showCollapse(el) {
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Collapse) {
            window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
        } else {
            el.classList.add('show');
        }
    }
    function hideCollapse(el) {
        if (!el) return;
        if (window.bootstrap && window.bootstrap.Collapse) {
            window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).hide();
        } else {
            el.classList.remove('show');
        }
    }

    /* ---------- safe reveal (no page jump) ---------- */
    function safeFocus(el) {
        if (!el) return;
        try { el.focus({ preventScroll: true }); } catch (e) { try { el.focus(); } catch (e2) {} }
    }
    function whenLaidOut(row, cb, tries) {
        tries = tries || 0;
        if (tries > 30 || !row || !row.isConnected) { cb(); return; }
        var rect = row.getBoundingClientRect();
        var animating = row.closest('.collapsing') !== null;
        if (rect.height > 0 && !animating) { cb(); return; }
        setTimeout(function () { whenLaidOut(row, cb, tries + 1); }, 60);
    }
    function focusRow(row) {
        var tsInput = row.querySelector('.ts-control input');
        if (tsInput) { safeFocus(tsInput); return; }
        safeFocus(row.querySelector('select.dept-select'));
    }
    function scrollRowIntoView(row) {
        var rect = row.getBoundingClientRect();
        var vh = window.innerHeight || document.documentElement.clientHeight;
        if (rect.top < 60 || rect.bottom > vh - 60) {
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    function revealRow(row) {
        if (!row) return;

        /* the editor may currently be parked inside a table detail row —
           open that panel instead of jumping to the tree */
        var host = row.closest('tr.dept-detail-row');
        if (host) {
            var kpiId2 = host.getAttribute('data-detail-for');
            setView('table');
            var d2 = ensureDetailRow(document.querySelector('#tableView tr.kpi-row[data-kpi="' + kpiId2 + '"]'));
            if (d2) { d2.style.display = ''; renderDetailPanel(kpiId2); }
            whenLaidOut(row, function () {
                scrollRowIntoView(row);
                focusRow(row);
            });
            return;
        }

        if (view !== 'tree') setView('tree');
        var kpi  = row.closest('.kpi-item');
        var obj  = row.closest('.objective-item');
        var pers = row.closest('.perspective-item');
        if (pers) showCollapse(byId('persp-collapse-' + pers.dataset.id));
        if (obj)  showCollapse(byId('obj-collapse-' + obj.dataset.id));
        if (kpi)  showCollapse(byId('kpi-collapse-' + kpi.dataset.id));
        whenLaidOut(row, function () {
            scrollRowIntoView(row);
            focusRow(row);
        });
    }

    /* ---------- description counter ---------- */
    var desc = byId('fDesc');
    if (desc) {
        var updCount = function () { byId('descCount').textContent = desc.value.length; };
        desc.addEventListener('input', updCount);
        updCount();
    }

    /* ---------- attachments (Font Awesome icons) ---------- */
    var zone = byId('attachZone'), input = byId('attachInput');
    if (zone && input) {
        zone.addEventListener('click', function () { input.click(); });
        zone.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
        });
        ['dragover', 'dragenter'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('dragover'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('dragover'); });
        });
        input.addEventListener('change', function () {
            Array.prototype.forEach.call(this.files || [], function (f) {
                var ext = (f.name.split('.').pop() || '').toLowerCase();
                var icon = 'fa-file', bg = '#f0f4f9', fg = '#5f6368';
                if (ext === 'pdf') { icon = 'fa-file-pdf'; bg = '#fee2e2'; fg = '#dc2626'; }
                else if (ext === 'xlsx' || ext === 'xls' || ext === 'csv') { icon = 'fa-file-excel'; bg = '#dcfce7'; fg = '#16a34a'; }
                else if (ext === 'docx' || ext === 'doc') { icon = 'fa-file-word'; bg = '#d3e3fd'; fg = '#0b57d0'; }
                var size = f.size >= 1048576 ? (f.size / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(f.size / 1024)) + ' KB';
                var row = document.createElement('div');
                row.className = 'md-file-item';
                row.setAttribute('data-file', '');
                row.setAttribute('data-file-name', f.name);
                row.innerHTML =
                    '<div class="bsc-surface-icon" style="width:34px;height:34px;background:' + bg + ';color:' + fg + ';"><i class="fas ' + icon + ' fa-14"></i></div>' +
                    '<div class="min-w-0 flex-grow-1"><div class="text-truncate bsc-body-md fw-medium">' + esc(f.name) + '</div><div class="bsc-body-sm">' + esc(size) + '</div></div>' +
                    '<button type="button" class="bsc-icon-btn" data-file-remove aria-label="' + attrEsc(LANG.remove) + '"><i class="fas fa-xmark fa-12"></i></button>';
                byId('attachList').appendChild(row);
            });

            /* NOTE: the file input's value is deliberately NOT cleared here.
               Resetting it also empties the FileList, so the browser would post
               "no files" and every attachment would be silently dropped. The
               input is instead repopulated from a DataTransfer when a chip is
               removed (see setAttachFiles), which keeps re-selecting the same
               filename possible without losing the selection. */
        });
        byId('attachList').addEventListener('click', function (e) {
            var btn = e.target.closest('[data-file-remove]');
            if (!btn) return;

            var name = btn.closest('[data-file]').getAttribute('data-file-name');
            btn.closest('[data-file]').remove();
            setAttachFiles(input, dropFile(input, name));
        });
    }

    /* Rebuilds the given file input's FileList from the given files. A file
       input cannot be emptied by assigning '' without discarding the whole
       selection, so the remaining files are re-attached via DataTransfer.
       The input is a parameter because create (#attachInput) and edit
       (#attachInputEdit) each own a separate one. */
    function setAttachFiles(input, files) {
        if (!input) return;

        try {
            var dt = new DataTransfer();
            Array.prototype.forEach.call(files, function (f) { dt.items.add(f); });
            input.files = dt.files;
        } catch (err) {
            /* Older browsers: leave the selection untouched. */
        }
    }

    function dropFile(input, name) {
        return Array.prototype.filter.call(input.files || [], function (f) { return f.name !== name; });
    }

    /* ---------- edit mode: existing documents + map thumbnail ---------- */
    (function () {
        var list = byId('attachList');
        var input = byId('attachInputEdit');
        if (!list || !input) return;

        var ICON_BY_EXT = {
            'pdf': 'fa-file-pdf', 'doc': 'fa-file-word', 'docx': 'fa-file-word',
            'xls': 'fa-file-excel', 'xlsx': 'fa-file-excel', 'csv': 'fa-file-excel',
            'png': 'fa-file-image', 'jpg': 'fa-file-image', 'jpeg': 'fa-file-image'
        };

        input.addEventListener('change', function () {
            Array.prototype.forEach.call(this.files || [], function (f) {
                var ext  = (f.name.split('.').pop() || '').toLowerCase();
                /* Keyed by EXTENSION, not by the icon class: the previous
                   lookup compared "docx" against "fa-file-word" and therefore
                   never matched, so every new document showed a generic page. */
                var icon = ICON_BY_EXT[ext] || 'fa-file';
                var size = f.size >= 1048576
                    ? (f.size / 1048576).toFixed(1) + ' MB'
                    : Math.max(1, Math.round(f.size / 1024)) + ' KB';

                var row = document.createElement('div');
                row.className = 'md-file-item';
                row.setAttribute('data-file', '');
                row.setAttribute('data-file-name', f.name);
                row.innerHTML =
                    '<div class="bsc-doc-ic"><i class="fas ' + icon + ' fa-14"></i></div>' +
                    '<div class="min-w-0 flex-grow-1">' +
                    '<div class="text-truncate bsc-body-md fw-medium">' + esc(f.name) + '</div>' +
                    '<div class="bsc-body-sm">' + esc(size) + '</div></div>' +
                    '<button type="button" class="bsc-icon-btn" data-file-remove aria-label="' + attrEsc(LANG.remove) + '">' +
                    '<i class="fas fa-xmark fa-12"></i></button>';
                list.appendChild(row);
            });
        });

        /* Two kinds of ✕ live in this list:
             - [data-file-remove]  a newly picked file still in the input, so
               removing it must also rebuild the input's FileList;
             - [data-attach-remove] a document already stored, which is handled
               below by queuing a deletion rather than touching the input. */
        list.addEventListener('click', function (e) {
            var chip = e.target.closest('[data-file-remove]');
            if (chip) {
                var n = chip.closest('[data-file]').getAttribute('data-file-name');
                chip.closest('[data-file]').remove();
                setAttachFiles(input, dropFile(input, n));
                return;
            }

            /* Removing an EXISTING document. The marker is CREATED HERE and only
               here: nothing named remove_attachments[] exists until the user
               actually asks for a deletion, so a plain save can never delete a
               stored document. The id comes from data-attach-row, and the input
               goes into #attachRemoved (inside the form) so it posts. */
            var row = e.target.closest('[data-attach-remove]');
            if (row) {
                var li = row.closest('[data-attach-row]');
                var holder = byId('attachRemoved');

                if (li && holder && li.dataset.attachRow) {
                    var marker = document.createElement('input');
                    marker.type  = 'hidden';
                    marker.name  = 'remove_attachments[]';
                    marker.value = li.dataset.attachRow;
                    holder.appendChild(marker);
                }

                if (li) { li.remove(); }
            }
        });
    }());

    /* ---------- strategic map: upload / remove / lightbox ---------- */
    var mapInput = byId('mapInput');
    if (mapInput) {
        var emptyMapHtml =
            '<div class="md-upload-zone" style="height:100%;display:flex;flex-direction:column;justify-content:center;">' +
            '<div class="md-upload-icon"><i class="fas fa-image fa-20"></i></div>' +
            '<div class="bsc-body-md fw-medium">' + <?= json_encode(lang('Bsc.uploadStrategicMap')) ?> + '</div>' +
            '<div class="bsc-body-sm mt-1">' + <?= json_encode(lang('Bsc.imageHint')) ?> + '</div></div>';

        function setMapButtons(hasImage) {
            byId('mapExpand').disabled = !hasImage;
            byId('mapRemove').disabled = !hasImage;
            byId('mapPreview').classList.toggle('has-image', hasImage);
        }

        function openLightbox() {
            var img = byId('mapPreview').querySelector('img');
            if (!img) return;
            byId('mapLightbox').querySelector('img').src = img.src;
            byId('mapLightbox').style.display = 'flex';
        }

        byId('mapReplace').addEventListener('click', function (e) { e.stopPropagation(); mapInput.click(); });
        byId('mapExpand').addEventListener('click', function (e) { e.stopPropagation(); openLightbox(); });
        byId('mapZone').addEventListener('click', function (e) {
            if (e.target.closest('.md-map-actions')) return;
            var img = byId('mapPreview').querySelector('img');
            if (img) { openLightbox(); } else { mapInput.click(); }
        });
        byId('mapRemove').addEventListener('click', function (e) {
            e.stopPropagation();
            mapInput.value = '';
            byId('mapPreview').innerHTML = emptyMapHtml;
            setMapButtons(false);
        });
        mapInput.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f) return;
            var r = new FileReader();
            r.onload = function () {
                byId('mapPreview').innerHTML = '<img src="' + r.result + '" alt="Strategic map" style="width:100%;height:100%;object-fit:cover;display:block;">';
                setMapButtons(true);
            };
            r.readAsDataURL(f);
        });

        byId('mapLightbox').addEventListener('click', function () { this.style.display = 'none'; });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { byId('mapLightbox').style.display = 'none'; }
        });
    }

    /* ---------- edit mode: strategic map replace / remove ----------
       Runs independently of the create-mode block above, which only exists
       when the create form is rendered. Without this the "upload" and "remove"
       controls were labels with no behaviour, so the preview never changed and
       the remove flag was never set. */
    (function () {
        var pick   = byId('mapPickEdit');
        var input  = byId('mapReplaceEdit');
        var drop   = byId('mapDropEdit');
        var shot   = byId('editMapPreview');
        var img    = byId('editMapImg');
        var empty  = byId('editMapEmpty');
        var remove = byId('mapRemoveEdit');

        if (!pick || !input || !shot || !img) { return; }

        function show(src) {
            img.src = src;
            shot.hidden = false;
            if (drop)  { drop.hidden = false; }
            if (empty) { empty.hidden = true; }
        }

        function clearMap() {
            img.removeAttribute('src');
            shot.hidden = true;
            if (drop)  { drop.hidden = true; }
            if (empty) { empty.hidden = false; }
            // Tell the server to delete the stored file on save. Clearing the
            // input stops a stale pick being submitted alongside the flag.
            input.value = '';
            if (remove) { remove.checked = true; }
        }

        pick.addEventListener('click', function () { input.click(); });
        if (empty) { empty.addEventListener('click', function () { input.click(); }); }

        if (drop) {
            drop.addEventListener('click', function () { clearMap(); });
        }

        // Clicking the preview opens the current image full size.
        shot.addEventListener('click', function () {
            if (img.src) { window.open(img.src, '_blank', 'noopener'); }
        });

        input.addEventListener('change', function () {
            var f = this.files && this.files[0];
            if (!f) { return; }

            var reader = new FileReader();
            reader.onload = function (e) {
                show(e.target.result);

                // A fresh pick wins over any pending removal.
                if (remove) { remove.checked = false; }
            };
            reader.readAsDataURL(f);
        });
    }());

    /* ---------- view toggle (tree / table) ----------
       The edit screen always opens on the tree: an in-progress scorecard is
       read top-down through the perspectives/objectives/KPIs, and a table
       left over from a previous session would silently hide that structure.
       Creating a new scorecard still honours the last view the user picked. */
    var view = 'tree';
    if (!IS_EDIT) {
        try { view = localStorage.getItem('bscNewView') || 'tree'; } catch (e) {}
    }

    /* `remember` is false for the initial paint only: the view the edit screen
       forces on open must not overwrite the preference the create screen
       reads back, otherwise opening an edit would silently reset it. */
    function setView(v, remember) {
        view = v;
        byId('treeView').classList.toggle('d-none', v !== 'tree');
        byId('tableView').classList.toggle('d-none', v !== 'table');
        qsa('.view-toggle button').forEach(function (b) { b.classList.toggle('active', b.dataset.view === v); });
        qsa('#treeView .kpi-quarter-grid input').forEach(function (el) { el.disabled = (v !== 'tree'); });
        qsa('#tableView .cell-input').forEach(function (el) { el.disabled = (v !== 'table'); });

        /* every allocation editor returns to its tree slot so both views
           always show the same (single) set of inputs */
        if (v === 'tree') {
            qsa('.bsc-td-depts').forEach(function (c) { closeDetail(c.dataset.deptCell); });
        }
        if (remember !== false) {
            try { localStorage.setItem('bscNewView', v); } catch (e) {}
        }
    }
    qsa('.view-toggle button').forEach(function (b) {
        b.addEventListener('click', function () { setView(b.dataset.view); });
    });

    /* ---------- expand / collapse all (label set from the ACTION — no race) ---------- */
    function treeCollapses() { return qsa('#treeView .accordion-collapse'); }
    function allCollapsed() {
        if (view === 'tree') {
            return treeCollapses().every(function (c) { return !c.classList.contains('show'); });
        }
        return qsa('#tableView tr.group-row').every(function (g) { return g.classList.contains('closed'); });
    }
    byId('btnToggleAll').addEventListener('click', function () {
        var expand = allCollapsed();
        if (view === 'tree') {
            treeCollapses().forEach(function (c) { expand ? showCollapse(c) : hideCollapse(c); });
        } else {
            qsa('#tableView tr.group-row').forEach(function (g) { toggleGroup(g, expand); });
        }
        byId('btnToggleAllText').textContent = expand ? LANG.collapseAll : LANG.expandAll;
    });

    /* ---------- table groups (details close with their parent row) ---------- */
    function deptBlock(kpiId) { return document.querySelector('.dept-block[data-dept-block="' + kpiId + '"]'); }
    function deptSlot(kpiId) { return document.querySelector('.dept-slot[data-dept-slot="' + kpiId + '"]'); }

    /* THE key idea: there is exactly ONE allocation editor per KPI. We
       physically move that same DOM subtree between the tree slot and the
       table detail row, so the inputs are never duplicated and the form
       can never post the same department twice. */
    function moveBlockTo(kpiId, host) {
        var block = deptBlock(kpiId);
        if (!block || !host) return false;
        if (block.parentNode === host) return true;
        host.appendChild(block);
        return true;
    }
    function moveBlockHome(kpiId) {
        var slot = deptSlot(kpiId);
        if (slot) { moveBlockTo(kpiId, slot); }
    }

    function closeDetail(kpiId) {
        var d = document.querySelector('tr.dept-detail-row[data-detail-for="' + kpiId + '"]');
        if (d) { d.style.display = 'none'; }
        moveBlockHome(kpiId);
        var cell = document.querySelector('[data-dept-cell="' + kpiId + '"]');
        if (cell) { cell.classList.remove('is-open'); cell.setAttribute('aria-expanded', 'false'); }
    }
    function toggleGroup(groupRow, force) {
        var open = (typeof force === 'boolean') ? force : groupRow.classList.contains('closed');
        groupRow.classList.toggle('closed', !open);
        qsa('#tableView tr.kpi-row[data-group="' + groupRow.dataset.group + '"]').forEach(function (r) {
            r.style.display = open ? '' : 'none';
            closeDetail(r.dataset.kpi);
        });
    }
    qsa('#tableView tr.group-row').forEach(function (g) {
        g.addEventListener('click', function (e) {
            if (e.target.closest('.dropdown, button')) return;
            toggleGroup(g);
        });
    });

    /* ---------- search (both views) ---------- */
    byId('bsc-search').addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        qsa('#treeView .perspective-item').forEach(function (p) {
            p.style.display = (!q || p.textContent.toLowerCase().indexOf(q) !== -1) ? '' : 'none';
        });
        qsa('#tableView tr.kpi-row').forEach(function (r) {
            var show = (!q || r.textContent.toLowerCase().indexOf(q) !== -1);
            r.style.display = show ? '' : 'none';
            if (!show) { closeDetail(r.dataset.kpi); }
        });
        qsa('#tableView tr.group-row').forEach(function (g) {
            var any = qsa('#tableView tr.kpi-row[data-group="' + g.dataset.group + '"]')
                .some(function (k) { return k.style.display !== 'none'; });
            g.style.display = (!q || any) ? '' : 'none';
        });
    });

    /* ---------- target twins: keep tree and table inputs in sync ----------
       Values are written even into disabled twins (disabled inputs are not
       submitted, so there is no double-post), keeping both views and the
       expanded department detail rows live at all times. */
    document.addEventListener('input', function (e) {
        var el = e.target;
        if (!el || !el.name || el.name.indexOf('[targets]') === -1) return;
        qsa('[name="' + el.name + '"]').forEach(function (other) {
            if (other !== el) { other.value = el.value; }
        });
        var m = el.name.match(/^kpis\[(\d+)\]\[targets\]/);
        if (m) { refreshDetailIfOpen(m[1]); }
    });

    /* ================================================================
       Department allocation — independent shares per department.
       ================================================================ */
    function refreshAllocationTotal() {
        var inputs = qsa('.dept-rows [data-dept-row] .dept-weight-wrap input');
        var total = 0;
        inputs.forEach(function (i) { total += parseFloat(i.value) || 0; });
        var t = byId('allocTotal');
        if (t) { t.textContent = 'Σ ' + fmt1(total) + '%'; }
        var c = byId('allocCount');
        if (c) { c.textContent = String(inputs.length); }
    }

    function collectEntries(kpiId) {
        var entries = [];
        var seen    = {};

        qsa('.dept-rows[data-kpi="' + kpiId + '"] [data-dept-row]').forEach(function (r) {
            var val = deptSelectValue(r.querySelector('select.dept-select'));
            if (!val || seen[val]) return;   // a department counts once per KPI
            seen[val] = true;

            entries.push({ name: deptName(val), w: parseFloat(r.querySelector('.dept-weight-wrap input').value) || 0 });
        });

        return entries;
    }

    function refreshDeptChip(kpiId) {
        var entries = collectEntries(kpiId);
        var total = 0;
        entries.forEach(function (e) { total += e.w; });
        var chip = byId('dept-total-' + kpiId);
        if (chip) {
            chip.textContent = entries.length ? 'Σ ' + fmt1(total) + '%' : '—';
        }
        syncDeptCell(kpiId);
        refreshAllocationTotal();
    }

    /* Single-line cell: up to 2 chips, "+N", a Σ badge and a "+" button. */
    function syncDeptCell(kpiId) {
        var cell = document.querySelector('[data-dept-cell="' + kpiId + '"]');
        if (!cell) return;

        if (!LANG.hasDepts) {
            cell.innerHTML = '<span class="td-none">' + esc(LANG.noDepartments) + '</span>';
            cell.removeAttribute('role');
            cell.removeAttribute('tabindex');
            return;
        }

        var entries = collectEntries(kpiId);
        var total = 0;
        entries.forEach(function (e) { total += e.w; });

        var add = '<span class="cell-add"><i class="fas fa-plus fa-12"></i></span>';

        if (entries.length === 0) {
            cell.innerHTML = '<span class="td-none">' + esc(LANG.toAssign) + '</span>' + add;
            refreshDetailIfOpen(kpiId);
            return;
        }

        var max = 2;
        var html = '';
        entries.slice(0, max).forEach(function (e) {
            html += '<span class="dept-chip" title="' + attrEsc(e.name + ' — ' + fmt1(e.w) + '%') + '">' +
                    esc(e.name) + ' <strong>' + esc(fmt1(e.w)) + '%</strong></span>';
        });
        if (entries.length > max) {
            html += '<span class="dept-chip more" title="' + (entries.length - max) + ' ' + attrEsc(LANG.moreDepartments) + '">+' + (entries.length - max) + '</span>';
        }
        html += '<span class="dept-sum ' + (Math.abs(total - 100) < 0.05 ? 'ok' : 'warn') + '">Σ ' + fmt1(total) + '%</span>';
        html += add;
        cell.innerHTML = html;
        refreshDetailIfOpen(kpiId);
    }

    /* ---------- expanded DETAIL row — hosts the real allocation editor ---------- */
    function ensureDetailRow(kpiRow) {
        if (!kpiRow) return null;
        var existing = document.querySelector('tr.dept-detail-row[data-detail-for="' + kpiRow.dataset.kpi + '"]');
        if (existing) { return existing; }

        var table = document.querySelector('#tableView .bsc-table');
        var colspan = table ? parseInt(table.dataset.colspan, 10) || 6 : 6;

        var d = document.createElement('tr');
        d.className = 'dept-detail-row';
        d.setAttribute('data-detail-for', kpiRow.dataset.kpi);
        d.style.display = 'none';
        d.innerHTML = '<td colspan="' + colspan + '"><div class="detail-panel" style="--pc:' + (kpiRow.dataset.pc || '#4f46e5') + '"></div></td>';
        kpiRow.insertAdjacentElement('afterend', d);

        return d;
    }

    /* Builds the panel chrome (head + hint + Done) and MOVES the KPI's
       allocation block in. The inputs themselves are never re-rendered,
       so what you type in the table is exactly what gets submitted. */
    function renderDetailPanel(kpiId) {
        var detailRow = document.querySelector('tr.dept-detail-row[data-detail-for="' + kpiId + '"]');
        if (!detailRow || detailRow.style.display === 'none') return;
        var panel = detailRow.querySelector('.detail-panel');

        var entries = collectEntries(kpiId);
        var sum = 0;
        entries.forEach(function (e) { sum += e.w; });
        var ok = entries.length > 0 && Math.abs(sum - 100) < 0.05;

        var kpiRow = document.querySelector('#tableView tr.kpi-row[data-kpi="' + kpiId + '"]');
        var kpiName = kpiRow ? (kpiRow.querySelector('.bsc-kpi-name') || {}).textContent || '' : '';

        var sumHtml = '<span class="dept-sum ' + (ok ? 'ok' : 'warn') + '">Σ ' + fmt1(sum) + '%</span>';

        /* build the chrome once, then only patch the Σ badge afterwards */
        var head = panel.querySelector('.dp-head');
        if (!head) {
            panel.innerHTML =
                '<div class="dp-head">'
                + '<span class="dp-title">' + esc(LANG.departmentAllocation) + '</span>'
                + sumHtml
                + (kpiName ? '<span class="dp-hint">' + esc(kpiName) + '</span>' : '')
                + '<span class="dp-actions">'
                + '<button type="button" class="mini-btn" data-edit-in-tree="' + kpiId + '">'
                + '<i class="fas fa-sitemap"></i> ' + esc(LANG.editInTreeShort) + '</button>'
                + '<button type="button" class="mini-btn primary" data-dept-done="' + kpiId + '">'
                + '<i class="fas fa-check"></i> ' + esc(LANG.done) + '</button>'
                + '</span></div>'
                + '<div class="dp-body"></div>';
        } else {
            var badge = head.querySelector('.dept-sum');
            if (badge) { badge.outerHTML = sumHtml; }
        }

        /* hand the editor over to this panel */
        moveBlockTo(kpiId, panel.querySelector('.dp-body'));

        /* no rows at all → friendly empty state */
        var body = panel.querySelector('.dp-body');
        var empty = body.querySelector('.dept-empty');
        if (entries.length === 0) {
            if (!empty) {
                empty = document.createElement('div');
                empty.className = 'dept-empty';
                empty.textContent = LANG.noDepartmentsYet;
                body.insertBefore(empty, body.firstChild);
            }
        } else if (empty) {
            empty.remove();
        }
    }

    function refreshDetailIfOpen(kpiId) { renderDetailPanel(kpiId); }

    function toggleDetail(kpiId) {
        var kpiRow = document.querySelector('#tableView tr.kpi-row[data-kpi="' + kpiId + '"]');
        var d = ensureDetailRow(kpiRow);
        if (!d) return;
        var cell = document.querySelector('[data-dept-cell="' + kpiId + '"]');

        if (d.style.display === 'none') {
            d.style.display = '';
            renderDetailPanel(kpiId);
            if (cell) { cell.classList.add('is-open'); cell.setAttribute('aria-expanded', 'true'); }
        } else {
            closeDetail(kpiId);
        }
    }

    /* create detail row shells once so toggling is instant */
    qsa('#tableView tr.kpi-row').forEach(function (r) { ensureDetailRow(r); });

    function deptOptionsHtml() {
        return DEPTS.map(function (d) {
            return '<option value="' + d.id + '">' + esc(d.name) + '</option>';
        }).join('');
    }

    function appendDeptRow(kpiId, deptId, weight) {
        var wrap = document.querySelector('.dept-rows[data-kpi="' + kpiId + '"]');
        if (!wrap) return null;
        var row = document.createElement('div');
        row.className = 'dept-row';
        row.setAttribute('data-dept-row', '');
        row.innerHTML =
            '<select class="dept-select" name="kpis[' + kpiId + '][departments][][department_id]">' +
                '<option value="">' + esc(LANG.selectDepartment) + '</option>' + deptOptionsHtml() +
            '</select>' +
            '<div class="dept-weight-wrap">' +
                '<input type="number" name="kpis[' + kpiId + '][departments][][weight]" value="' + (weight == null ? '' : weight) + '" min="0" placeholder="0" aria-label="' + attrEsc(LANG.deptWeight) + '">' +
                '<span class="percent-mark">%</span>' +
            '</div>' +
            '<button type="button" class="bsc-icon-btn" data-dept-remove aria-label="' + attrEsc(LANG.remove) + '"><i class="fas fa-xmark fa-12"></i></button>';
        wrap.appendChild(row);
        var sel = row.querySelector('select');
        if (deptId) { sel.value = String(deptId); }
        initTom(sel);
        return row;
    }

    document.addEventListener('input', function (e) {
        var row = e.target.closest('[data-dept-row]');
        if (row) { row.classList.remove('is-invalid'); }

        var wrap = e.target.closest('.dept-rows');
        if (wrap) { refreshDeptChip(wrap.dataset.kpi); }
    });

    document.addEventListener('click', function (e) {
        /* Add — one blank row */
        var addBtn = e.target.closest('[data-dept-add]');
        if (addBtn) {
            var newRow = appendDeptRow(addBtn.dataset.deptAdd, null, null);
            refreshDeptChip(addBtn.dataset.deptAdd);
            syncDuplicateOptions(addBtn.dataset.deptAdd);
            if (newRow) { focusRow(newRow); scrollRowIntoView(newRow); }
            return;
        }

        /* Done — collapse the inline editor back into the cell */
        var doneBtn = e.target.closest('[data-dept-done]');
        if (doneBtn) {
            closeDetail(doneBtn.dataset.deptDone);
            return;
        }

        /* Select all — add every department still missing, each at 0%.
           The share is the user's decision, so we never invent numbers. */
        var allBtn = e.target.closest('[data-dept-all]');
        if (allBtn) {
            var kpiId = allBtn.dataset.deptAll;
            var wrap = document.querySelector('.dept-rows[data-kpi="' + kpiId + '"]');
            if (!wrap) return;

            var existing = {};
            qsa('[data-dept-row]', wrap).forEach(function (r) {
                var v = deptSelectValue(r.querySelector('select.dept-select'));
                if (v) { existing[v] = true; }
            });

            var missing = DEPTS.filter(function (d) { return !existing[d.id]; });
            if (missing.length > 0) {
                missing.forEach(function (d) { appendDeptRow(kpiId, d.id, 0); });
            }
            refreshDeptChip(kpiId);
            syncDuplicateOptions(kpiId);
            return;
        }

        /* Remove all — clear every allocation row */
        var noneBtn = e.target.closest('[data-dept-none]');
        if (noneBtn) {
            var wrap2 = document.querySelector('.dept-rows[data-kpi="' + noneBtn.dataset.deptNone + '"]');
            if (wrap2) {
                qsa('[data-dept-row]', wrap2).forEach(function (r) { r.remove(); });
                refreshDeptChip(noneBtn.dataset.deptNone);
                syncDuplicateOptions(noneBtn.dataset.deptNone);
            }
            return;
        }

        /* Remove one row */
        var remBtn = e.target.closest('[data-dept-remove]');
        if (remBtn) {
            var wrap3 = remBtn.closest('.dept-rows');
            remBtn.closest('[data-dept-row]').remove();
            if (wrap3) {
                refreshDeptChip(wrap3.dataset.kpi);
                syncDuplicateOptions(wrap3.dataset.kpi);
            }
            return;
        }

        /* "Open in tree view" — parks the editor back in the tree and reveals it */
        var editBtn = e.target.closest('[data-edit-in-tree]');
        if (editBtn) {
            var kpiId2 = editBtn.dataset.editInTree;
            setView('tree');   /* this also returns the block to its tree slot */
            var card = document.querySelector('.kpi-item[data-id="' + kpiId2 + '"]');
            if (card) {
                revealRow(card.querySelector('[data-dept-row]') || card.querySelector('.dept-rows') || card);
            }
            return;
        }

        /* Departments cell — expand / collapse the inline allocation editor */
        var deptCell = e.target.closest('.bsc-td-depts');
        if (deptCell) {
            toggleDetail(deptCell.dataset.deptCell);
            return;
        }
    });

    /* Keyboard access on the departments cell (Enter / Space) */
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') return;
        var cell = e.target.closest('.bsc-td-depts');
        if (!cell) return;
        e.preventDefault();
        var kpiId = cell.dataset.deptCell;
        toggleDetail(kpiId);
        var block = deptBlock(kpiId);
        var first = block && block.querySelector('[data-dept-row]');
        if (first) { focusRow(first); }
    });

    qsa('.dept-rows').forEach(function (w) {
        refreshDeptChip(w.dataset.kpi);
        syncDuplicateOptions(w.dataset.kpi);
    });

    /* ---------- submit validation ---------- */
    var FORM_ID   = <?= json_encode($formId) ?>;
    var lastAction = 'publish';
    qsa('#' + FORM_ID + ' button[type="submit"]').forEach(function (b) {
        b.addEventListener('click', function () { lastAction = b.value || 'publish'; });
    });

    function clearInvalid() {
        qsa('.dept-row.is-invalid, .md-field.is-invalid').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    var titleField = byId('fTitle');
    if (titleField && !titleField.disabled) {
        titleField.addEventListener('input', function () {
            byId('fTitleField').classList.remove('is-invalid');
        });
    }

    var form = byId(FORM_ID);
    if (form) {
        form.addEventListener('submit', function (e) {
            var action = (e.submitter && e.submitter.value) || lastAction;
            lastAction = 'publish';

            clearInvalid();

            /* Editing always has a stored title, so only a fresh scorecard
               can be missing one. */
            if (!IS_EDIT && (!titleField || titleField.value.trim() === '')) {
                e.preventDefault();
                byId('fTitleField').classList.add('is-invalid');
                if (titleField) safeFocus(titleField);
                return;
            }

            if (action === 'draft') {
                return; // drafts may be incomplete
            }

            /* Drop untouched placeholder rows so the payload stays clean
               (keep at least one row per KPI so the editor is never empty). */
            qsa('.dept-rows[data-kpi]').forEach(function (wrap) {
                var rows = qsa('[data-dept-row]', wrap);
                if (rows.length < 2) return;
                rows.forEach(function (row) {
                    if (deptSelectValue(row.querySelector('select.dept-select')) === '') { row.remove(); }
                });
            });

            /* Department shares are independent and optional, and the server
               already skips placeholders and keeps the first entry per
               department. Nothing here may block the save — a blank share
               simply stores as 0%. */
            qsa('.dept-rows[data-kpi] [data-dept-row]').forEach(function (row) {
                row.classList.remove('is-invalid');
            });
        });
    }

    /* Initial paint — `false` keeps the stored preference untouched; a later
       click on the toggle persists normally. */
    setView(view === 'table' ? 'table' : 'tree', false);
})();
</script>

<?php $this->endSection() ?>