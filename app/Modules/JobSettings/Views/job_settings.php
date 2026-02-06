<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<x-page-head>
    <x-module-title><i data-lucide="briefcase"></i></x-module-title>
    <h2><?= lang('JobSettings.moduleTitle') ?></h2>
</x-page-head>

<x-admin-box>


    <?php
        $gradesLink    = $links['grades'];
        $levelsLink    = $links['levels'];
        $positionsLink = $links['positions'];
    ?>

    <ul class="nav nav-underline mb-4" id="jobSettingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-medium text-dark" id="grades-tab"
                data-bs-toggle="tab" data-bs-target="#grades-pane" type="button"
                role="tab" aria-controls="grades-pane" aria-selected="true">
                <i data-lucide="layers" class="me-2 icon-sm text-dark"></i>
                <?= lang('JobSettings.gradesTab') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium text-dark" id="levels-tab"
                data-bs-toggle="tab" data-bs-target="#levels-pane" type="button"
                role="tab" aria-controls="levels-pane" aria-selected="false">
                <i data-lucide="list-ordered" class="me-2 icon-sm text-dark"></i>
                <?= lang('JobSettings.levelsTab') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-medium text-dark" id="positions-tab"
                data-bs-toggle="tab" data-bs-target="#positions-pane" type="button"
                role="tab" aria-controls="positions-pane" aria-selected="false">
                <i data-lucide="user-square" class="me-2 icon-sm text-dark"></i>
                <?= lang('JobSettings.positionsTab') ?>
            </button>
        </li>
    </ul>

    <div class="tab-content p-2" id="jobSettingsTabsContent">
        <!-- Grades -->
        <div class="tab-pane fade show active" id="grades-pane" role="tabpanel" aria-labelledby="grades-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <p class="text-muted mb-0 small">Define the high-level job grades used across the company.</p>
                </div>
                <button class="btn btn-outline-primary rounded-pill d-flex align-items-center gap-2"
                    hx-get="<?= $gradesLink . 'add' ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="fas fa-plus"></i>
                    <span><?= lang('JobSettings.addGrade') ?></span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle">
                    <thead>
                        <tr>
                            <th><?= lang('JobSettings.code') ?></th>
                            <th><?= lang('JobSettings.name') ?></th>
                            <th><?= lang('JobSettings.levelCount') ?></th>
                            <th><?= lang('JobSettings.description') ?></th>
                            <th class="text-end"><?= lang('JobSettings.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grades)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No grades defined yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($grades as $grade): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"><?= esc($grade->code) ?></span>
                                    </td>
                                    <td><?= esc($grade->name) ?></td>
                                    <td><?= esc($grade->level_count ?? 0) ?></td>
                                    <td><?= esc(mb_strimwidth($grade->description ?? '', 0, 80, '...')) ?></td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        hx-get="<?= $gradesLink . 'show/' . esc($grade->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-eye me-2"></i><?= lang('JobSettings.showGrade') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        hx-get="<?= $gradesLink . 'edit/' . esc($grade->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-pencil-alt me-2"></i><?= lang('JobSettings.editGrade') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        hx-get="<?= $gradesLink . 'delete/' . esc($grade->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-trash me-2"></i><?= lang('JobSettings.deleteGrade') ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Levels -->
        <div class="tab-pane fade" id="levels-pane" role="tabpanel" aria-labelledby="levels-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="text-muted mb-0 small">Add salary steps within each grade.</p>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary rounded-pill d-flex align-items-center gap-2"
                        hx-get="<?= $levelsLink . 'add' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-plus"></i>
                        <span><?= lang('JobSettings.addLevel') ?></span>
                    </button>
                    <button class="btn btn-outline-secondary rounded-pill d-flex align-items-center gap-2"
                        hx-get="<?= $levelsLink . 'bulk' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-layer-group"></i>
                        <span>Bulk levels</span>
                    </button>
                    <button class="btn btn-outline-warning rounded-pill d-flex align-items-center gap-2"
                        hx-get="<?= $levelsLink . 'adjust-salary' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-percent"></i>
                        <span>Adjust salaries</span>
                    </button>
                    <button class="btn btn-outline-success rounded-pill d-flex align-items-center gap-2"
                        hx-get="<?= $levelsLink . 'sync-employee-salaries' ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fas fa-users"></i>
                        <span>Update employee salaries</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <?php if (empty($levels)): ?>
                    <table class="table table-borderless align-middle mb-0">
                        <tbody>
                            <tr>
                                <td class="text-center py-4 text-muted">No levels defined yet.</td>
                            </tr>
                        </tbody>
                    </table>
                <?php else: ?>
                    <?php
                        // Build a grade x level salary matrix: [grade_code][level_number] => [salary, hash_id]
                        $matrix   = [];
                        $maxLevel = 0;

                        foreach ($levels as $level) {
                            $gradeCode = $level->grade_code ?? '';

                            if (! isset($matrix[$gradeCode])) {
                                $matrix[$gradeCode] = [
                                    'grade_name' => $level->grade_name ?? '',
                                    'levels'     => [],
                                ];
                            }

                            $ln = (int) $level->level_number;

                            $matrix[$gradeCode]['levels'][$ln] = [
                                'salary'  => (float) $level->salary,
                                'hash_id' => $level->hash_id,
                            ];

                            if ($ln > $maxLevel) {
                                $maxLevel = $ln;
                            }
                        }

                        ksort($matrix);
                    ?>
                    <table class="table table-bordered table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start align-middle" style="min-width: 120px;">
                                    <?= lang('JobSettings.grade') ?>
                                </th>
                                <?php for ($col = 1; $col <= $maxLevel; $col++): ?>
                                    <th class="text-end small">Level <?= $col ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matrix as $gradeCode => $row): ?>
                                <tr>
                                    <th class="text-start align-middle">
                                        <div class="fw-semibold"><?= esc($gradeCode) ?></div>
                                        <?php if (! empty($row['grade_name'])): ?>
                                            <div class="small text-muted"><?= esc($row['grade_name']) ?></div>
                                        <?php endif; ?>
                                    </th>
                                    <?php for ($col = 1; $col <= $maxLevel; $col++): ?>
                                        <?php $cell = $row['levels'][$col] ?? null; ?>
                                        <td class="text-end">
                                            <?php if ($cell): ?>
                                                <a href="#"
                                                    class="text-decoration-none"
                                                    hx-get="<?= $levelsLink . 'edit/' . esc($cell['hash_id']) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= number_format((float) $cell['salary'], 2) ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Positions -->
        <div class="tab-pane fade" id="positions-pane" role="tabpanel" aria-labelledby="positions-tab" tabindex="0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="text-muted mb-0 small">Link titles to grades/levels for downstream HR flows.</p>
                <button class="btn btn-outline-primary rounded-pill d-flex align-items-center gap-2"
                    hx-get="<?= $positionsLink . 'add' ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="fas fa-plus"></i>
                    <span><?= lang('JobSettings.addPosition') ?></span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle">
                    <thead>
                        <tr>
                            <th><?= lang('JobSettings.name') ?></th>
                            <th><?= lang('JobSettings.grade') ?></th>
                            <th><?= lang('JobSettings.level') ?></th>
                            <th><?= lang('JobSettings.department') ?></th>
                            <th><?= lang('JobSettings.isActive') ?></th>
                            <th class="text-end"><?= lang('JobSettings.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($positions)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No positions defined yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($positions as $position): ?>
                                <tr>
                                    <td>
                                        <div class="fw-medium"><?= esc($position->title) ?></div>
                                        <div class="small text-muted"><?= esc(mb_strimwidth($position->description ?? '', 0, 80, '...')) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($position->grade_code): ?>
                                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">
                                                <?= esc($position->grade_code) ?>
                                            </span>
                                            <div class="small text-muted"><?= esc($position->grade_name) ?></div>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($position->level_number): ?>
                                            Level <?= esc($position->level_number) ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($position->department ?? '—') ?></td>
                                    <td>
                                        <?php if ($position->is_active): ?>
                                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        hx-get="<?= $positionsLink . 'show/' . esc($position->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-eye me-2"></i><?= lang('JobSettings.showPosition') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                        hx-get="<?= $positionsLink . 'edit/' . esc($position->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-pencil-alt me-2"></i><?= lang('JobSettings.editPosition') ?>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                        hx-get="<?= $positionsLink . 'delete/' . esc($position->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-trash me-2"></i><?= lang('JobSettings.deletePosition') ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

