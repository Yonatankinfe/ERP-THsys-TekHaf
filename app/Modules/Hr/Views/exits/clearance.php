<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.clearanceTitle') ?></h2>
            <div class="text-muted small mt-1">
                <?= lang('Hr.name') ?>: <?= esc($employeeName) ?>
            </div>
        </div>
        <div class="col-auto">
            <div class="d-flex gap-2">
                <a href="<?= $adminLink . 'exit-profile/' . ($exit['hash_id'] ?? $exit['id']) ?>" class="btn btn-outline-primary rounded-pill">
                    <?= lang('Hr.viewExitProfile') ?>
                </a>

                <?php if (!empty($allRequiredCompleted)): ?>
                    <button
                        type="button"
                        class="btn btn-outline-secondary rounded-pill"
                        hx-get="<?= $adminLink . 'clearance-certificate-modal/' . ($exit['hash_id'] ?? $exit['id']) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML">
                        Clearance certificate
                    </button>
                <?php endif; ?>

            
                    <a href="<?= $adminLink ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> <?= lang('Hr.backToList') ?>
            </a>
            </div>
        </div>
    </div>
</x-page-head>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th><?= lang('Hr.clearanceDepartment') ?></th>
                    <th><?= lang('Hr.clearancePriority') ?></th>
                    <th><?= lang('Hr.clearanceItem') ?></th>
                    <th><?= lang('Hr.clearanceStatus') ?></th>
                    <th><?= lang('Hr.clearanceNotes') ?></th>
                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($clearances)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            <?= lang('Hr.noClearanceItems') ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($clearances as $item): ?>
                        <tr>
                            <td><?= esc(strtoupper($item['item_type'])) ?></td>
                            <td><?= (int) ($item['priority'] ?? 1) ?></td>
                            <td><?= esc($item['label']) ?></td>
                            <td>
                                <?php
                                    $status     = (string) ($item['status'] ?? '');
                                    $statusKey  = strtolower(trim($status));
                                    $badgeClass = match ($statusKey) {
                                        'completed' => 'bg-success',
                                        'waived'    => 'bg-warning text-dark',
                                        'pending'   => 'bg-secondary',
                                        default     => 'bg-secondary',
                                    };
                                ?>
                                <span class="badge <?= esc($badgeClass) ?>">
                                    <?= esc($status) ?>
                                </span>
                            </td>
                            <td><?= esc($item['notes'] ?? '') ?></td>
                            <td class="text-end">
                                <?php
                                    $itemTypeUpper = mb_strtoupper((string) ($item['item_type'] ?? ''));
                                    $canUpdateItem = ! empty($canUpdateAll) || (! empty($headDeptTitles) && in_array($itemTypeUpper, $headDeptTitles, true));
                                ?>

                                <form method="post" action="<?= $adminLink . 'clearance/update/' . $item['id'] ?>" class="d-inline-flex align-items-center gap-2">
                                    <?= csrf_field() ?>
                                    <select name="status" class="form-select form-select-sm" <?= $canUpdateItem ? '' : 'disabled' ?>>
                                        <option value="pending" <?= $item['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                                        <option value="completed" <?= $item['status'] === 'completed' ? 'selected' : '' ?>>completed</option>
                                        <option value="waived" <?= $item['status'] === 'waived' ? 'selected' : '' ?>>waived</option>
                                    </select>
                                    <input
                                        type="text"
                                        name="notes"
                                        class="form-control form-control-sm"
                                        value="<?= esc($item['notes'] ?? '') ?>"
                                        placeholder="<?= lang('Hr.clearanceNotesPlaceholder') ?>"
                                        <?= $canUpdateItem ? '' : 'disabled' ?>
                                    >
                                    <button type="submit" class="btn btn-sm btn-primary" <?= $canUpdateItem ? '' : 'disabled' ?>>
                                        <?= lang('Hr.update') ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->endSection() ?>
