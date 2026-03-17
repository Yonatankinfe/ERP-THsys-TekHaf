<?php if (empty($templates)): ?>
    <tr>
        <td colspan="7" class="text-center text-muted">
            <?= lang('Hr.noClearanceTemplates') ?>
        </td>
    </tr>
<?php else: ?>
    <?php
        $grouped = [];
        foreach ($templates as $template) {
            $deptKey = (string) ($template['item_type'] ?? '');
            if (! array_key_exists($deptKey, $grouped)) {
                $grouped[$deptKey] = [];
            }
            $grouped[$deptKey][] = $template;
        }
    ?>
    <?php foreach ($grouped as $deptName => $items): ?>
        <tr class="table-light">
            <td colspan="7"><strong><?= esc($deptName !== '' ? $deptName : 'N/B') ?></strong></td>
        </tr>
        <?php foreach ($items as $template): ?>
            <tr>
                <td><?= (int) $template['id'] ?></td>
                <td><?= esc($template['item_type']) ?></td>
                <td><?= esc($template['label']) ?></td>
                <td><?= (int) $template['priority'] ?></td>
                <td>
                    <span class="badge <?= $template['is_required'] ? 'bg-success' : 'bg-secondary' ?>">
                        <?= $template['is_required'] ? lang('Hr.yes') : lang('Hr.no') ?>
                    </span>
                </td>
                <td>
                    <span class="badge <?= $template['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                        <?= $template['is_active'] ? lang('Hr.yes') : lang('Hr.no') ?>
                    </span>
                </td>
                <td class="text-end">
                    <form method="post" action="<?= $adminLink . 'clearance/templates/save' ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $template['id'] ?>">
                        <input type="hidden" name="item_type" value="<?= esc($template['item_type']) ?>">
                        <input type="hidden" name="label" value="<?= esc($template['label']) ?>">
                        <input type="hidden" name="priority" value="<?= (int) $template['priority'] ?>">
                        <input type="hidden" name="is_required" value="<?= (int) $template['is_required'] ?>">
                        <input type="hidden" name="is_active" value="<?= (int) $template['is_active'] ?>">
                    </form>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger ms-1"
                        hx-get="<?= $adminLink . 'clearance/templates/delete-modal/' . (int) $template['id'] ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.delete') ?>
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endforeach; ?>
<?php endif; ?>
