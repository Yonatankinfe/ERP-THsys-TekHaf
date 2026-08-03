<?php
/** @var array $objectives */
/** @var array $groupedObjectives */
/** @var array $activePerspectives */
/** @var string $objectivesLink */

 $hasPerspectives = !empty($activePerspectives);
 $hasObjectives   = !empty($objectives);
?>

<!-- ── Toolbar ─────────────────────────────────────────── -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div class="d-flex align-items-center gap-3" style="flex:1 1 260px;">
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input type="search" id="objectives-search" class="form-control border-start-0"
                   placeholder="<?= lang('Bsc.searchObjectives') ?>">
        </div>
    </div>
    <div class="d-flex align-items-center gap-2 ms-auto">
        <div class="as-view-toggle">
            <button type="button" class="as-view-btn active" id="obj-view-table-btn"
                    data-mode="table" title="<?= lang('Bsc.tableView') ?>">
                <i data-lucide="list" style="width:16px;"></i>
            </button>
            <button type="button" class="as-view-btn" id="obj-view-accordion-btn"
                    data-mode="accordion" title="<?= lang('Bsc.accordionView') ?>">
                <i data-lucide="chevrons-down-up" style="width:16px;"></i>
            </button>
        </div>
        <button class="btn btn-outline-primary rounded-pill d-flex align-items-center px-3 gap-2"
            hx-get="<?= url_to('bsc-objective-add') ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
            <?= !$hasPerspectives ? 'disabled' : '' ?>>
            <i data-lucide="plus" class="icon-sm"></i>
            <span><?= lang('Bsc.add') ?></span>
        </button>
    </div>
</div>

<?php if (!$hasPerspectives): ?>
    <!-- ── Empty: No perspectives ─────────────────────── -->
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:64px;height:64px;">
            <i data-lucide="alert-circle" style="width:32px;height:32px;color:#6c757d;"></i>
        </div>
        <h5 class="fw-bold mb-2"><?= lang('Bsc.noPerspectivesForObjectives') ?></h5>
        <p class="text-muted mb-3"><?= lang('Bsc.noPerspectivesForObjectivesDesc') ?></p>
        <button class="btn btn-primary rounded-pill px-4"
                onclick="document.getElementById('perspective-tab').click()">
            <i data-lucide="layers" class="icon-sm me-1"></i>
            <?= lang('Bsc.goToPerspectives') ?>
        </button>
    </div>

<?php elseif (!$hasObjectives): ?>
    <!-- ── Empty: No objectives ───────────────────────── -->
    <div class="text-center py-5">
        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
             style="width:64px;height:64px;">
            <i data-lucide="target" style="width:32px;height:32px;color:#6c757d;"></i>
        </div>
        <h5 class="fw-bold mb-2"><?= lang('Bsc.noObjectives') ?></h5>
        <p class="text-muted mb-3"><?= lang('Bsc.startFirstObjective') ?></p>
        <button class="btn btn-primary rounded-pill px-4"
            hx-get="<?= url_to('bsc-objective-add') ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i data-lucide="plus" class="icon-sm me-1"></i>
            <?= lang('Bsc.createFirstObjective') ?>
        </button>
    </div>

<?php else: ?>

<!-- ════════════════════════════════════════════════════════ -->
<!-- TABLE VIEW                                                 -->
<!-- ════════════════════════════════════════════════════════ -->
<div class="as-view-panel obj-view-panel" data-mode="table" id="obj-table-panel">
    <div class="as-table-card">
        <div class="table-responsive">
            <table class="table as-table align-middle" id="bsc-objectives-table" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:40px;"></th>
                        <th><?= lang('Bsc.objectiveName') ?></th>
                        <th><?= lang('Bsc.perspective') ?></th>
                        <th><?= lang('Bsc.code') ?></th>
                        <th style="min-width:180px;"><?= lang('Bsc.weight') ?></th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($objectives as $obj): ?>
                        <?php
                        $pColor = $obj->perspective_color ?: '#4f46e5';
                        $pIcon  = $obj->perspective_icon  ?: 'layers';
                        ?>
                        <tr data-id="<?= esc($obj->id) ?>" data-perspective="<?= esc($obj->perspective_id) ?>">
                            <td class="text-center">
                                <i class="fas fa-grip-vertical text-muted drag-handle"></i>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= esc($obj->name) ?></div>
                                <div class="small text-muted">
                                    <?= esc(mb_strimwidth($obj->description ?? '', 0, 50, '...')) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:<?= esc($pColor) ?>15;color:<?= esc($pColor) ?>;">
                                    <i data-lucide="<?= esc($pIcon) ?>" style="width:14px;height:14px;"></i>
                                    <?= esc($obj->perspective_name ?? 'Unknown') ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($obj->code): ?>
                                    <span class="badge bg-light border text-dark rounded-pill">
                                        <?= esc($obj->code) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height:6px;">
                                        <div class="progress-bar"
                                             style="width:<?= min(100, (float)$obj->weight) ?>%;background:<?= esc($pColor) ?>;"></div>
                                    </div>
                                    <span class="fw-bold small"><?= number_format((float)$obj->weight, 1) ?>%</span>
                                </div>
                            </td>
                            <td>
                                <?php if ($obj->is_active): ?>
                                    <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                            data-bs-toggle="dropdown"></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="#"
                                               hx-get="<?= url_to('bsc-objective-show', $obj->id) ?>"
                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i data-lucide="eye" class="icon-sm me-2"></i><?= lang('Bsc.show') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="#"
                                               hx-get="<?= url_to('bsc-objective-edit', $obj->id) ?>"
                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i data-lucide="pencil" class="icon-sm me-2"></i><?= lang('Bsc.edit') ?>
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger" href="#"
                                               hx-get="<?= url_to('bsc-objective-delete', $obj->id) ?>"
                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════ -->
<!-- ACCORDION VIEW (grouped by Perspective)                   -->
<!-- ════════════════════════════════════════════════════════ -->
<div class="as-view-panel obj-view-panel d-none" data-mode="accordion" id="obj-accordion-panel">
    <div class="accordion" id="objectivesAccordion">
        <?php $first = true; ?>
        <?php foreach ($groupedObjectives as $pid => $group): ?>
            <?php
            $p          = $group['perspective'];
            $pColor     = $p->color ?: '#4f46e5';
            $pIcon      = $p->icon  ?: 'layers';
            $objCount   = count($group['objectives']);
            $totalWt    = array_sum(array_map(fn($o) => (float)$o->weight, $group['objectives']));
            ?>
            <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden perspective-group"
                 data-perspective-id="<?= esc($pid) ?>">
                <h2 class="accordion-header">
                    <button class="accordion-button <?= !$first ? 'collapsed' : '' ?> bg-white fw-bold px-4 py-3 shadow-none"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#obj-collapse-<?= esc($pid) ?>">
                        <div class="d-flex align-items-center gap-3 w-100">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px;background:<?= esc($pColor) ?>20;color:<?= esc($pColor) ?>;">
                                <i data-lucide="<?= esc($pIcon) ?>" style="width:20px;height:20px;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <span class="fw-bold"><?= esc($p->name) ?></span>
                                <span class="badge bg-light text-secondary border rounded-pill ms-2">
                                    <?= esc($p->code) ?>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-3 me-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                    <?= $objCount ?> objective<?= $objCount != 1 ? 's' : '' ?>
                                </span>
                                <span class="text-muted small fw-semibold">
                                    <?= number_format($totalWt, 1) ?>% total
                                </span>
                            </div>
                        </div>
                    </button>
                </h2>
                <div id="obj-collapse-<?= esc($pid) ?>"
                     class="accordion-collapse collapse <?= $first ? 'show' : '' ?>"
                     data-bs-parent="#objectivesAccordion">
                    <div class="accordion-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"></th>
                                        <th><?= lang('Bsc.objectiveName') ?></th>
                                        <th><?= lang('Bsc.code') ?></th>
                                        <th style="min-width:150px;"><?= lang('Bsc.weight') ?></th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="obj-tbody" data-perspective-id="<?= esc($pid) ?>">
                                    <?php foreach ($group['objectives'] as $obj): ?>
                                        <tr data-id="<?= esc($obj->id) ?>"
                                            data-perspective="<?= esc($obj->perspective_id) ?>">
                                            <td class="text-center">
                                                <i class="fas fa-grip-vertical text-muted drag-handle"></i>
                                            </td>
                                            <td>
                                                <div class="fw-semibold"><?= esc($obj->name) ?></div>
                                                <div class="small text-muted">
                                                    <?= esc(mb_strimwidth($obj->description ?? '', 0, 60, '...')) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($obj->code): ?>
                                                    <span class="badge bg-light border text-dark rounded-pill">
                                                        <?= esc($obj->code) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height:6px;">
                                                        <div class="progress-bar"
                                                             style="width:<?= min(100, (float)$obj->weight) ?>%;background:<?= esc($pColor) ?>;"></div>
                                                    </div>
                                                    <span class="fw-bold small">
                                                        <?= number_format((float)$obj->weight, 1) ?>%
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($obj->is_active): ?>
                                                    <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                                            data-bs-toggle="dropdown"></button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="#"
                                                               hx-get="<?= url_to('bsc-objective-show', $obj->id) ?>"
                                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i data-lucide="eye" class="icon-sm me-2"></i><?= lang('Bsc.show') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="#"
                                                               hx-get="<?= url_to('bsc-objective-edit', $obj->id) ?>"
                                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i data-lucide="pencil" class="icon-sm me-2"></i><?= lang('Bsc.edit') ?>
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="#"
                                                               hx-get="<?= url_to('bsc-objective-delete', $obj->id) ?>"
                                                               hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                               _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i data-lucide="trash-2" class="icon-sm me-2"></i><?= lang('Bsc.delete') ?>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php $first = false; ?>
        <?php endforeach; ?>
    </div>
</div>

<?php endif; ?>