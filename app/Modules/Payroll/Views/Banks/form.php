<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/payroll/banks') ?>" class="back">&larr; <?= lang('Banks.backToBanks') ?></a>
    <h2><?= ! is_null($bank->id ?? null) ? lang('Banks.editBank') : lang('Banks.newBank') ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($bank->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $bank->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <div class="px-4">
            <div class="mb-3">
                <label for="bank_name" class="form-label"><?= lang('Banks.bankName') ?> <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="bank_name" name="bank_name" 
                       value="<?= old('bank_name', $bank->bank_name ?? '') ?>" 
                       placeholder="<?= lang('Banks.enterBankName') ?>" required>
                <?php if (has_error('bank_name')) : ?>
                    <div class="text-danger small"><?= error('bank_name') ?></div>
                <?php endif ?>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label"><?= lang('Banks.status') ?> <span class="text-danger">*</span></label>
                <select class="form-select" id="status" name="status" required>
                    <option value="Active" <?= old('status', $bank->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                        <?= lang('Banks.active') ?>
                    </option>
                    <option value="Inactive" <?= old('status', $bank->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                        <?= lang('Banks.inactive') ?>
                    </option>
                </select>
                <?php if (has_error('status')) : ?>
                    <div class="text-danger small"><?= error('status') ?></div>
                <?php endif ?>
            </div>
        </div>
    </x-admin-box>

    <!-- Form Actions -->
    <x-admin-box>
        <div class="d-flex justify-content-between">
            <div>
                <a href="<?= site_url(ADMIN_AREA . '/payroll/banks') ?>" class="btn btn-secondary">
                    <?= lang('Banks.cancel') ?>
                </a>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">
                    <?= lang('Banks.saveBank') ?>
                </button>
            </div>
        </div>
    </x-admin-box>
</form>

<?php $this->endSection() ?>
