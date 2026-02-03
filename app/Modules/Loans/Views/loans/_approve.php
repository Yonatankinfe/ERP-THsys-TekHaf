<!-- Multi-Level Approval Modal -->
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <form action="<?= $adminLink . 'process-approval' ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                <input type="hidden" name="approval_level" value="<?= $approvalLevel ?>">
                
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= esc($approvalLevelLabel) ?> - <?= lang('Loans.title') ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
                </div>
                
                <div class="modal-body">
                    <!-- Approval Progress -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-route me-2"></i><?= lang('Loans.approvalProgress') ?>
                            </h6>
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <?php foreach ($approvalHistory as $index => $approval): ?>
                                    <?php
                                    $statusClass = match($approval['status']) {
                                        'approved' => 'success',
                                        'rejected' => 'danger',
                                        'pending' => 'warning',
                                        default => 'secondary'
                                    };
                                    $icon = match($approval['status']) {
                                        'approved' => 'check-circle',
                                        'rejected' => 'times-circle',
                                        'pending' => 'clock',
                                        default => 'circle'
                                    };
                                    $isCurrentLevel = $approval['approval_level'] === $approvalLevel && $approval['status'] === 'pending';
                                    ?>
                                    <div class="text-center <?= $isCurrentLevel ? 'border border-primary rounded p-2' : '' ?>" style="min-width: 120px;">
                                        <div class="mb-2">
                                            <i class="fas fa-<?= $icon ?> fa-2x text-<?= $statusClass ?>"></i>
                                        </div>
                                        <div class="small fw-bold"><?= \App\Modules\Loans\Services\LoanApprovalService::getApprovalLevelLabel($approval['approval_level']) ?></div>
                                        <div class="small text-muted"><?= ucfirst($approval['status']) ?></div>
                                        <?php if ($approval['approved_at']): ?>
                                            <div class="small text-muted"><?= date('M d, Y', strtotime($approval['approved_at'])) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($index < count($approvalHistory) - 1): ?>
                                        <div class="mx-2">
                                            <i class="fas fa-arrow-right text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Loan Details -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-file-invoice-dollar me-2"></i><?= lang('Loans.loanDetailsHeading') ?>
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-6"><?= lang('Loans.employee') ?>:</dt>
                                        <dd class="col-sm-6">
                                            <strong><?= esc($employee['first_name'] ?? '') ?> <?= esc($employee['last_name'] ?? '') ?></strong>
                                            <br><small class="text-muted"><?= esc($employee['email'] ?? '') ?></small>
                                        </dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Employees.department') ?? 'Department' ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($employee['department'] ?? 'N/A') ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.loanType') ?>:</dt>
                                        <dd class="col-sm-6">
                                            <span class="badge bg-secondary"><?= esc($loan['loan_type']) ?></span>
                                        </dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.principalAmount') ?>:</dt>
                                        <dd class="col-sm-6">
                                            <strong class="text-success">$<?= number_format($loan['principal_amount'], 2) ?></strong>
                                        </dd>
                                    </dl>
                                </div>
                                <div class="col-md-6">
                                    <dl class="row mb-0">
                                        <dt class="col-sm-6"><?= lang('Loans.interestRate') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($loan['interest_rate']) ?>%</dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.monthlyPayment') ?>:</dt>
                                        <dd class="col-sm-6">$<?= number_format($loan['monthly_payment'], 2) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.totalInstallments') ?>:</dt>
                                        <dd class="col-sm-6"><?= esc($loan['total_installments']) ?> <?= lang('Loans.months') ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.startDate') ?>:</dt>
                                        <dd class="col-sm-6"><?= date('M d, Y', strtotime($loan['start_date'])) ?></dd>
                                        
                                        <dt class="col-sm-6"><?= lang('Loans.requestedAt') ?>:</dt>
                                        <dd class="col-sm-6">
                                            <small class="text-muted"><?= date('M d, Y H:i', strtotime($loan['requested_at'])) ?></small>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Policy Compliance Check -->
                    <?php if (isset($eligibilityCheck) && !empty($eligibilityCheck)): ?>
                        <div class="card mb-4 <?= $eligibilityCheck['eligible'] ? 'border-success' : 'border-danger' ?>">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-shield-alt me-2"></i><?= lang('Loans.policyCompliance') ?>
                                </h6>
                                <?php if ($eligibilityCheck['eligible']): ?>
                                    <div class="alert alert-success mb-0">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong><?= lang('Loans.eligibleLabel') ?></strong> <?= lang('Loans.eligibleMessage') ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-danger mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong><?= lang('Loans.policyViolations') ?></strong>
                                        <ul class="mb-0 mt-2">
                                            <?php foreach ($eligibilityCheck['reasons'] as $reason): ?>
                                                <li><?= esc($reason) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Guarantor Information (if applicable) -->
                    <?php if (!empty($guarantors)): ?>
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-users me-2"></i><?= lang('Loans.guarantorInformation') ?>
                                </h6>
                                <?php foreach ($guarantors as $index => $guarantor): ?>
                                    <div class="border rounded p-3 mb-2">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <strong><?= esc($guarantor['guarantor_name']) ?></strong>
                                                <br><small class="text-muted"><?= esc($guarantor['relationship']) ?></small>
                                            </div>
                                            <div class="col-md-6">
                                                <small>
                                                    <i class="fas fa-phone me-1"></i><?= esc($guarantor['phone_number']) ?>
                                                    <?php if ($guarantor['email']): ?>
                                                        <br><i class="fas fa-envelope me-1"></i><?= esc($guarantor['email']) ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Previous Approval Notes -->
                    <?php 
                    $previousApprovals = array_filter($approvalHistory, fn($a) => $a['status'] !== 'pending' && !empty($a['notes']));
                    if (!empty($previousApprovals)): 
                    ?>
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-comments me-2"></i><?= lang('Loans.previousApprovalNotes') ?>
                                </h6>
                                <?php foreach ($previousApprovals as $prevApproval): ?>
                                    <div class="border-start border-3 border-<?= $prevApproval['status'] === 'approved' ? 'success' : 'danger' ?> ps-3 mb-3">
                                        <div class="small fw-bold"><?= \App\Modules\Loans\Services\LoanApprovalService::getApprovalLevelLabel($prevApproval['approval_level']) ?></div>
                                        <div class="small text-muted mb-1">
                                            <?= esc($prevApproval['first_name'] ?? '') ?> <?= esc($prevApproval['last_name'] ?? '') ?> - 
                                            <?= date('M d, Y H:i', strtotime($prevApproval['approved_at'])) ?>
                                        </div>
                                        <div><?= esc($prevApproval['notes']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Approval Notes -->
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title mb-3">
                                <i class="fas fa-pen me-2"></i><?= lang('Loans.yourDecisionAndNotes') ?>
                            </h6>
                            <div class="mb-3">
                                <label for="approval_notes" class="form-label"><?= lang('Loans.notesComments') ?></label>
                                <textarea class="form-control" id="approval_notes" name="approval_notes" rows="4" 
                                          placeholder="<?= lang('Loans.notesPlaceholder') ?>"></textarea>
                                <small class="text-muted"><?= lang('Loans.notesVisibilityHint') ?></small>
                            </div>
                        </div>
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
