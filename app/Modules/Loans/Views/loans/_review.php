<!-- Review Loan Modal -->
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= $adminLink . 'process-review' ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel"><?= lang('Loans.reviewLoanRequest') ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Loans.cancel') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title mb-3"><?= lang('Loans.loanDetails') ?></h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-6"><?= lang('Loans.employee') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($employee['first_name'] ?? '') ?> <?= esc($employee['last_name'] ?? '') ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.loanType') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($loan['loan_type']) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.principalAmount') ?>:</dt>
                                        <dd class="col-sm-6">$<?= number_format($loan['principal_amount'], 2) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.interestRate') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($loan['interest_rate']) ?>%</dd>
                                    </dl>
                                </div>
                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-6"><?= lang('Loans.monthlyPayment') ?>:</dt>
                                        <dd class="col-sm-6">$<?= number_format($loan['monthly_payment'], 2) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.totalInstallments') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($loan['total_installments']) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.startDate') ?>:</dt>
                                        <dd class="col-sm-6"><?= date('M d, Y', strtotime($loan['start_date'])) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.requestedAt') ?>:</dt>
                                        <dd class="col-sm-6"><?= isset($loan['requested_at']) ? date('M d, Y H:i', strtotime($loan['requested_at'])) : 'N/A' ?></dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isset($policy) && $policy && $policy['requires_guarantor'] == 1): ?>
                    <div class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-user-shield me-2"></i><?= lang('Loans.guarantorInformation') ?>
                                <?php if ($policy['min_guarantors'] || $policy['max_guarantors']): ?>
                                    <small class="text-muted">(<?= lang('Loans.required') ?>: <?= $policy['min_guarantors'] ?? 1 ?><?= $policy['max_guarantors'] ? ' - ' . $policy['max_guarantors'] : '+' ?>)</small>
                                <?php endif; ?>
                            </h6>

                            <?php if (!empty($guarantors)): ?>
                                <?php foreach ($guarantors as $g): ?>
                                    <div class="border rounded p-3 mb-2 bg-white">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <strong><?= esc($g['guarantor_name']) ?></strong>
                                                <br><small class="text-muted"><?= esc($g['relationship']) ?></small>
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
                                            <div class="col-12 mb-2">
                                                <small class="text-muted"><?= lang('Loans.guarantorAddress') ?></small><br>
                                                <?= nl2br(esc($g['address'])) ?>
                                            </div>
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
                            <?php else: ?>
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <?= lang('Loans.noGuarantorsFound') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="supporting_documents" class="form-label">
                            <i class="fas fa-paperclip me-2"></i><?= lang('Loans.supportingDocuments') ?>
                        </label>
                        <input type="file" class="form-control" id="supporting_documents" name="supporting_documents[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted"><?= lang('Loans.supportingDocumentsHelp') ?></small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="review_notes" class="form-label"><?= lang('Loans.reviewNotesLabel') ?></label>
                        <textarea class="form-control" id="review_notes" name="review_notes" rows="4" placeholder="<?= lang('Loans.reviewNotesPlaceholder') ?>"></textarea>
                        <small class="form-text text-muted"><?= lang('Loans.reviewNotesHelp') ?></small>
                    </div>
                    
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong><?= lang('Loans.important') ?>:</strong> <?= lang('Loans.reviewWarning') ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Loans.cancel') ?>
                    </button>
                    <button type="submit" name="action" value="reject" class="btn btn-danger">
                        <i class="fas fa-times-circle me-2"></i><?= lang('Loans.reject') ?>
                    </button>
                    <button type="submit" name="action" value="approve" class="btn btn-success">
                        <i class="fas fa-check-circle me-2"></i><?= lang('Loans.approve') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
