<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-bank me-2"></i> <?= lang('Hr.addBankAccount') ?>
                </h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div id="alert-container">
                    <!-- Alerts will be dynamically inserted here -->
                </div>
                
                <form id="bank-account-form" autocomplete="off" method="post" action="<?= $adminLink . 'saveBankAccount/' . esc($employee->hash_id) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="account_id" value="<?= esc($account['id'] ?? '') ?>">
                    
                    <div class="mb-3">
                        <label for="bank_id" class="form-label"><?= lang('Hr.bank') ?></label>
                        <select class="form-select" id="bank_id" name="bank_id" required>
                            <option value=""><?= lang('Hr.selectBank') ?></option>
                            <?php if (isset($banks) && !empty($banks)): ?>
                                <?php foreach ($banks as $bank): ?>
                                    <?php
                                        $bankId   = is_array($bank) ? ($bank['id'] ?? null) : ($bank->id ?? null);
                                        $bankName = null;
                                        if (is_array($bank)) {
                                            $bankName = $bank['bank_name'] ?? ($bank['name'] ?? '');
                                        } else {
                                            $bankName = $bank->bank_name ?? ($bank->name ?? '');
                                        }
                                        $selected = ((string) ($account['bank_id'] ?? '') === (string) $bankId) ? 'selected' : '';
                                    ?>
                                    <?php if ($bankId !== null && $bankName !== ''): ?>
                                        <option value="<?= esc($bankId) ?>" <?= $selected ?>><?= esc($bankName) ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="account_number" class="form-label"><?= lang('Hr.accountNumber') ?></label>
                        <input type="text" class="form-control" id="account_number" name="account_number" value="<?= esc($account['account_number'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_primary" name="is_primary" value="1" <?= !empty($account['is_primary']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_primary">
                                <?= lang('Hr.primaryAccount') ?>
                            </label>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary rounded-pill" id="save-button">
                            <span id="save-text">Save</span>
                            <span id="save-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
