<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $canReviewAll = $canReviewAll ?? false; ?>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.exitRequests') ?></h2>
        </div>
        <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                <?php if (! empty($employee) || (function_exists('auth') && auth()->user() && auth()->user()->can('exits.create'))): ?>
                    <button
                        class="btn btn-primary rounded-pill"
                        hx-get="<?= $adminLink . 'requestExit/' . (! empty($employee->hash_id) ? $employee->hash_id : '0') ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.newExitRequest') ?>
                    </button>
                <?php endif; ?>
                <?php if (function_exists('auth') && auth()->user() && (auth()->user()->can('exits.edit_template') || auth()->user()->inGroup('superadmin'))): ?>
                    <a
                        href="<?= $adminLink . 'clearance/templates' ?>"
                        class="btn btn-primary rounded-pill">
                        <?= lang('Hr.clearanceTemplatesTitle') ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</x-page-head>

<div class="card">
    <div class="card-body table-responsive" style="overflow-x: auto; overflow-y: visible;">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <?php if ($canReviewAll): ?>
                        <th><?= lang('Hr.name') ?></th>
                    <?php endif; ?>
                    <th><?= lang('Hr.type') ?></th>
                    <th><?= lang('Hr.requestedAt') ?></th>
                    <th><?= lang('Hr.lastWorkingDate') ?></th>
                    <th><?= lang('Hr.status') ?></th>
                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody id="exits-tbody">
                <?= $this->include('App\Modules\Hr\Views\exits\_list_tbody') ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->endSection() ?>
