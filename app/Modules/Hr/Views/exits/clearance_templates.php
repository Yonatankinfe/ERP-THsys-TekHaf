<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.clearanceTemplatesTitle') ?></h2>
            <div class="text-muted small mt-1">
                <?= lang('Hr.clearanceTemplatesSubtitle') ?>
            </div>
        </div>
        <div class="col-auto">
            <a href="<?= $adminLink ?>" class="btn btn-light">
                <?= lang('Hr.backToList') ?>
            </a>
        </div>
    </div>
</x-page-head>

<div class="card mb-4">
    <div class="card-header">
        <strong><?= lang('Hr.addClearanceTemplate') ?></strong>
    </div>
    <div class="card-body">
        <form method="post" action="<?= $adminLink . 'clearance-templates/save' ?>" class="row g-3 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-2">
                <label class="form-label" for="item_type_new"><?= lang('Hr.clearanceDepartment') ?></label>
                <select name="item_type" id="item_type_new" class="form-select">
                    <?php if (! empty($departments)): ?>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= esc(is_array($dept) ? ($dept['title'] ?? '') : ($dept->title ?? '')) ?>">
                                <?= esc(is_array($dept) ? ($dept['title'] ?? '') : ($dept->title ?? '')) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <option value="other"><?= lang('Hr.clearanceDepartmentOther') ?></option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="label_new"><?= lang('Hr.clearanceItem') ?></label>
                <input type="text" name="label" id="label_new" class="form-control" placeholder="<?= lang('Hr.clearanceItemPlaceholder') ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="priority_new"><?= lang('Hr.clearancePriority') ?></label>
                <input type="number" name="priority" id="priority_new" class="form-control" min="1" value="1">
            </div>
            <div class="col-md-2">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="is_required" id="is_required_new" checked>
                    <label class="form-check-label" for="is_required_new">
                        <?= lang('Hr.clearanceRequired') ?>
                    </label>
                </div>
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active_new" checked>
                    <label class="form-check-label" for="is_active_new">
                        <?= lang('Hr.clearanceActive') ?>
                    </label>
                </div>
            </div>
            <div class="col-md-2 text-end">
                <button type="submit" class="btn btn-primary mt-4">
                    <?= lang('Hr.add') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <strong><?= lang('Hr.clearanceTemplatesList') ?></strong>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th><?= lang('Hr.clearanceDepartment') ?></th>
                    <th><?= lang('Hr.clearanceItem') ?></th>
                    <th><?= lang('Hr.clearancePriority') ?></th>
                    <th><?= lang('Hr.clearanceRequired') ?></th>
                    <th><?= lang('Hr.clearanceActive') ?></th>
                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>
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
                                    <form method="post" action="<?= $adminLink . 'clearance-templates/save' ?>" class="d-inline">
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
                                        hx-get="<?= $adminLink . 'clearance-templates/delete-modal/' . (int) $template['id'] ?>"
                                        hx-target="#modals-container"
                                        hx-trigger="click"
                                        hx-swap="innerHTML">
                                        <?= lang('Hr.delete') ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->endSection() ?>
