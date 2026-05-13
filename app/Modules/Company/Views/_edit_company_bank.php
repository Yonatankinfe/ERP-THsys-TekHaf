<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <form action="<?= site_url(ADMIN_AREA . '/settings/company/banks/edit/' . esc($bankAccount->hash_id)) ?>" method="post" onsubmit="var b=this.querySelector('#submit-btn'); if(b){b.disabled=true;b.innerHTML='<span class=&quot;spinner-border spinner-border-sm me-2&quot;></span>Loading';} var f=this; setTimeout(function(){f.submit();},50); return false;">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Company.editPaymentBankAccount') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.paymentBank') ?></label>
                            <select name="bank_id" class="form-select" required>
                                <option value=""><?= lang('Company.selectPaymentBank') ?></option>
                                <?php if (isset($banks) && is_array($banks)) : ?>
                                    <?php
                                        $banksSorted = $banks;
                                        usort($banksSorted, static function ($a, $b) {
                                            $nameA = strtolower(trim((string) (($a->name ?? $a->bank_name ?? ''))));
                                            $nameB = strtolower(trim((string) (($b->name ?? $b->bank_name ?? ''))));
                                            return $nameA <=> $nameB;
                                        });
                                    ?>
                                    <?php foreach ($banksSorted as $bank) : ?>
                                        <?php $bankId = (int) ($bank->id ?? 0); ?>
                                        <option value="<?= esc($bankId) ?>" <?= (int) ($bankAccount->bank_id ?? 0) === $bankId ? 'selected' : '' ?>>
                                            <?= esc(strtoupper((string) ($bank->name ?? $bank->bank_name ?? ''))) ?>
                                        </option>
                                    <?php endforeach; ?>
                  
                                    <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.accountNumber') ?? 'Account number' ?></label>
                            <input type="text" name="account_number" class="form-control" required value="<?= esc($bankAccount->account_number ?? '') ?>">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('Company.branch') ?? 'Branch' ?></label>
                            <input type="text" name="branch_name" class="form-control" value="<?= esc($bankAccount->branch_name ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill" id="submit-btn"><?= lang('Company.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Company.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
