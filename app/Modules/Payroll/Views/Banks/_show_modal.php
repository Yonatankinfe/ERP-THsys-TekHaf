<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= esc($bank->bank_name) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Banks.backToBanks') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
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
                            <dd class="col-sm-8">
                                <?= $bank->created_at ? $bank->created_at->humanize() : 'N/A' ?>
                            </dd>

                            <dt class="col-sm-4 fw-bold"><?= lang('Banks.updatedAt') ?></dt>
                            <dd class="col-sm-8">
                                <?= $bank->updated_at ? $bank->updated_at->humanize() : 'N/A' ?>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                
             <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Banks.close') ?>
                    </button>
            </div>
        </div>
    </div>
</div>
