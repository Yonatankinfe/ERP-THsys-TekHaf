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

<style>
    #add-clearance-template-btn[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    #add-clearance-template-btn .htmx-indicator {
        display: none;
    }

    #add-clearance-template-btn[disabled] .htmx-indicator,
    #add-clearance-template-btn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
    document.addEventListener('htmx:beforeRequest', function (evt) {
        var form = evt.target;
        if (!form || form.id !== 'add-clearance-template-form') {
            return;
        }

        var btn = document.getElementById('add-clearance-template-btn');
        if (btn) {
            btn.disabled = true;
        }
    });

    document.addEventListener('htmx:afterRequest', function (evt) {
        var form = evt.target;
        if (!form || form.id !== 'add-clearance-template-form') {
            return;
        }

        var btn = document.getElementById('add-clearance-template-btn');
        if (btn) {
            btn.disabled = false;
        }
    });
</script>

<div class="card mb-4">
    <div class="card-header">
        <strong><?= lang('Hr.addClearanceTemplate') ?></strong>
    </div>
    <div class="card-body">
        <form
            id="add-clearance-template-form"
            method="post"
            action="<?= $adminLink . 'clearance/templates/save' ?>"
            class="row g-3 align-items-end"
            hx-post="<?= $adminLink . 'clearance/templates/save' ?>"
            hx-target="this"
            hx-swap="none"
            hx-indicator="#add-clearance-template-btn"
            hx-on::after-request="if (event.detail.successful) { this.reset(); }">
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
                <button id="add-clearance-template-btn" type="submit" class="btn btn-primary mt-4">
                    <?= lang('Hr.add') ?>
                    <span class="htmx-indicator ms-2" aria-hidden="true">
                        <span class="spinner-border spinner-border-sm" role="status"></span>
                    </span>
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
            <tbody id="templates-tbody">
                <?= $this->include('App\Modules\Hr\Views\exits\_clearance_templates_tbody') ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->endSection() ?>
