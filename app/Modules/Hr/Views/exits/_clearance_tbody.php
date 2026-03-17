<?php if (empty($clearances)): ?>
    <tr>
        <td colspan="6" class="text-center text-muted">
            <?= lang('Hr.noClearanceItems') ?>
        </td>
    </tr>
<?php else: ?>
    <?php
        $exitHash = trim((string) ($exit['hash_id'] ?? ''));
        $exitApproved = strtolower(trim((string) ($exit['status'] ?? ''))) === 'terminated';
    ?>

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
                <span id="clearance-status-<?= (int) ($item['id'] ?? 0) ?>" class="badge <?= esc($badgeClass) ?>">
                    <?= esc($status) ?>
                </span>
            </td>
            <td id="clearance-notes-<?= (int) ($item['id'] ?? 0) ?>"><?= esc($item['notes'] ?? '') ?></td>
            <td class="text-end">
                <?php
                    $itemTypeUpper = mb_strtoupper((string) ($item['item_type'] ?? ''));
                    $canUpdateItem = ! empty($canUpdateAll) || (! empty($headDeptTitles) && in_array($itemTypeUpper, $headDeptTitles, true));
                ?>

                <form class="d-inline-flex align-items-center gap-2" onsubmit="return false;">
                    <input type="hidden" name="item_id" value="<?= (int) $item['id'] ?>">

                    <select name="status" class="form-select form-select-sm" <?= $canUpdateItem ? '' : 'disabled' ?> data-clearance-status>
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
                        data-clearance-notes
                    >

                    <button
                        type="button"
                        class="btn btn-sm btn-primary"
                        <?= ($canUpdateItem && $exitHash !== '' && ! $exitApproved) ? '' : 'disabled' ?>
                        hx-get="<?= url_to('show-clearance-update-modal', esc($exitHash)) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        hx-include="closest form"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.update') ?>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
