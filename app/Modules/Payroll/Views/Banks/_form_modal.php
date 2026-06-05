<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($bank->id ?? null) ? lang('Banks.editBank') : lang('Banks.newBank') ?>
                </h5>
          <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
            </div>
            <form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($bank->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= $bank->id ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="bank_name" class="form-label">
                            <?= lang('Banks.bankName') ?> <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            id="bank_name"
                            name="bank_name"
                            value="<?= old('bank_name', $bank->bank_name ?? '') ?>"
                            placeholder="<?= lang('Banks.enterBankName') ?>"
                            required
                        >
                        <?php if (has_error('bank_name')) : ?>
                            <div class="text-danger small"><?= error('bank_name') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">
                            <?= lang('Banks.status') ?> <span class="text-danger">*</span>
                        </label>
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
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Banks.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Banks.saveBank') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
