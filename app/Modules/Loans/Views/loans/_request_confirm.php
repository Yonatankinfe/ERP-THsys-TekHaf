<!-- Request Confirmation Modal -->
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel"><?= lang('Loans.requestLoanApproval') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Loans.cancel') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <p><?= lang('Loans.confirmRequestMessage') ?></p>
                
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title mb-3"><?= lang('Loans.loanDetails') ?></h6>
                        <dl class="row mb-0">
                            <dt class="col-sm-5"><?= lang('Loans.employee') ?>:</dt>
                            <dd class="col-sm-7"><?= esc($employee['first_name'] ?? '') ?> <?= esc($employee['last_name'] ?? '') ?></dd>
                            
                            <dt class="col-sm-5"><?= lang('Loans.loanType') ?>:</dt>
                            <dd class="col-sm-7"><?= esc($loan['loan_type']) ?></dd>
                            
                            <dt class="col-sm-5"><?= lang('Loans.principalAmount') ?>:</dt>
                            <dd class="col-sm-7">$<?= number_format($loan['principal_amount'], 2) ?></dd>
                            
                            <dt class="col-sm-5"><?= lang('Loans.monthlyPayment') ?>:</dt>
                            <dd class="col-sm-7">$<?= number_format($loan['monthly_payment'], 2) ?></dd>
                            
                            <dt class="col-sm-5"><?= lang('Loans.totalInstallments') ?>:</dt>
                            <dd class="col-sm-7"><?= esc($loan['total_installments']) ?></dd>
                            
                            <dt class="col-sm-5"><?= lang('Loans.startDate') ?>:</dt>
                            <dd class="col-sm-7"><?= date('M d, Y', strtotime($loan['start_date'])) ?></dd>
                        </dl>
                    </div>
                </div>

                <?php if (!empty($guarantors)): ?>
                    <div class="card bg-light mt-3">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-user-shield me-2"></i><?= lang('Loans.guarantorInformation') ?>
                                <?php if (!empty($policy) && ($policy['requires_guarantor'] ?? 0) == 1 && ($policy['min_guarantors'] || $policy['max_guarantors'])): ?>
                                    <small class="text-muted d-block">
                                        <?= lang('Loans.required') ?>: <?= $policy['min_guarantors'] ?? 1 ?><?= $policy['max_guarantors'] ? ' - ' . $policy['max_guarantors'] : '+' ?>
                                    </small>
                                <?php endif; ?>
                            </h6>

                            <?php foreach ($guarantors as $g): ?>
                                <div class="border rounded p-3 mb-2 bg-white">
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <strong><?= esc($g['guarantor_name']) ?></strong><br>
                                            <?php if (!empty($g['relationship'])): ?>
                                                <small class="text-muted"><?= esc($g['relationship']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <small>
                                                <?php if (!empty($g['phone_number'])): ?>
                                                    <i class="fas fa-phone me-1"></i><?= esc($g['phone_number']) ?><br>
                                                <?php endif; ?>
                                                <?php if (!empty($g['email'])): ?>
                                                    <i class="fas fa-envelope me-1"></i><?= esc($g['email']) ?><br>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <?php if (!empty($g['address'])): ?>
                                            <div class="col-12 mb-2">
                                                <small class="text-muted"><?= lang('Loans.guarantorAddress') ?></small><br>
                                                <?= nl2br(esc($g['address'])) ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($g['id_number']) || !empty($g['employer'])): ?>
                                            <div class="col-md-6 mb-2">
                                                <?php if (!empty($g['id_number'])): ?>
                                                    <small class="text-muted"><?= lang('Loans.guarantorIdNumber') ?></small><br>
                                                    <?= esc($g['id_number']) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <?php if (!empty($g['employer'])): ?>
                                                    <small class="text-muted"><?= lang('Loans.guarantorEmployer') ?></small><br>
                                                    <?= esc($g['employer']) ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php elseif (!empty($policy) && ($policy['requires_guarantor'] ?? 0) == 1): ?>
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= lang('Loans.policyRequiresGuarantorMissing') ?>
                    </div>
                <?php endif; ?>
                
                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <?= lang('Loans.requestInfoMessage') ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">
                    <?= lang('Loans.cancel') ?>
                </button>
                <a href="<?= $adminLink . 'request-loan/' . $loan['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-2"></i><?= lang('Loans.submitRequest') ?>
                </a>
            </div>
        </div>
    </div>
</div>
