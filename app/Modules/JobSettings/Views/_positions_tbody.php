<?php $positionsLink = $positionsLink ?? site_url(ADMIN_AREA . '/settings/job-settings/positions/'); ?>

<?php
    $canPositionsView   = auth()->user()->can('positions.view');
    $canPositionsEdit   = auth()->user()->can('positions.edit');
    $canPositionsDelete = auth()->user()->can('positions.delete');
    $canAnyPositionAction = $canPositionsView || $canPositionsEdit || $canPositionsDelete;
?>

<?php if (empty($positions)): ?>
    <tr>
        <td colspan="6" class="text-center py-4 text-muted">No positions defined yet.</td>
    </tr>
<?php else: ?>
    <?php foreach ($positions as $position): ?>
        <tr>
            <td class="ps-4">
                <div class="fw-medium"><?= esc($position->title) ?></div>
                <div class="small text-muted"><?= esc(mb_strimwidth($position->description ?? '', 0, 80, '...')) ?></div>
            </td>
            <td>
                <?php if ($position->grade_code): ?>
                    <span class="badge border border-primary-subtle text-primary-emphasis rounded-pill">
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
                    <span class="text-muted"> </span>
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
                <?php if ($canAnyPositionAction): ?>
                    <div class="dropdown">
                        <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false"></button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($canPositionsView): ?>
                            <li>
                                <a class="dropdown-item" href="#"
                                    hx-get="<?= $positionsLink . 'show/' . esc($position->hash_id) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i class="fas fa-eye me-2"></i><?= lang('JobSettings.showDetails') ?>
                                </a>
                            </li>
                            <?php endif; ?>

                            <?php if ($canPositionsEdit): ?>
                                <?php if ($canPositionsView): ?>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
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
                            <?php endif; ?>

                            <?php if ($canPositionsDelete): ?>
                                <?php if ($canPositionsView || $canPositionsEdit): ?>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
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
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
