<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/payroll/banks') ?>" class="back d-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="fas fa-arrow-left me-2"></i> <?= lang('Banks.backToBanks') ?>
            </a>
            <div class="d-flex align-items-center">
                <h2 class="mb-0"><?= esc($bank->bank_name) ?></h2>
                <span class="ms-3 badge bg-<?= $bank->status === 'Active' ? 'success' : 'secondary' ?>">
                    <?= $bank->status ?>
                </span>
            </div>
        </div>
        <?php if (auth()->user()->can('payroll.edit')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'edit/' . $bank->hash_id ?>" 
                   class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> <?= lang('Banks.editBank') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<x-admin-box>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-4 fw-bold"><?= lang('Banks.bankName') ?></dt>
                                <dd class="col-sm-8"><?= esc($bank->bank_name) ?></dd>

                                <dt class="col-sm-4 fw-bold"><?= lang('Banks.status') ?></dt>
                                <dd class="col-sm-8">
                                    <span class="badge bg-<?= $bank->status === 'Active' ? 'success' : 'secondary' ?>">
                                        <?= $bank->status ?>
                                    </span>
                                </dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-4 fw-bold"><?= lang('Banks.createdAt') ?></dt>
                                <dd class="col-sm-8"><?= $bank->created_at ? $bank->created_at->humanize() : 'N/A' ?></dd>

                                <dt class="col-sm-4 fw-bold"><?= lang('Banks.updatedAt') ?></dt>
                                <dd class="col-sm-8"><?= $bank->updated_at ? $bank->updated_at->humanize() : 'N/A' ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<?php $this->endSection() ?>