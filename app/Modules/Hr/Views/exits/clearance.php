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
                        hx-get="<?= $adminLink . 'clearance/certificate-modal/' . ($exit['hash_id'] ?? $exit['id']) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                       <?= lang('Hr.clearanceCertificate') ?>
                    </button>
                <?php endif; ?>

            
                    <a href="<?= $adminLink ?>" class="btn rounded-pill btn-outline-secondary">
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
                <?= $this->include('App\Modules\Hr\Views\exits\_clearance_tbody') ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modals-container"></div>

<script>
    function closeModal() {
        var container = document.getElementById('modals-container');
        if (container) {
            container.innerHTML = '';
        }
    }
</script>

<?php $this->endSection() ?>
