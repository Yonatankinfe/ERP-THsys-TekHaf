<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;" tabindex="-1" aria-labelledby="leaveDetailsModalLabel" aria-modal="true" role="dialog">
<div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">

            <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="leaveDetailsModalLabel"><?= lang('Hr.requestDetails') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body border-0">
                
                 <style>
                        .lv-odoo-stepper .step {
                            font-family: Inter, "Segoe UI", sans-serif;
                            font-size: .8125rem;
                        }
                        @media (max-width: 576px) {
                            .lv-odoo-stepper {
                                flex-wrap: nowrap;
                            }
                            .lv-odoo-stepper .step {
                                min-width: 90px;
                                padding: 8px 12px 8px 20px;
                            }
                        }
                    </style>
                    <?php
                        $status = strtolower((string) (($leave->status ?? null) ?: 'draft'));
                    ?>
                    <div class="mb-3 overflow-auto" style="max-width: 100%;">
                        <ul class="odoo-stepper lv-odoo-stepper flex-nowrap" style="min-width: max-content;">
                            
                            <li class="step <?= $status === 'draft' ? 'active' : '' ?>">
                                <?= lang('Hr.statusDraft') ?>
                            </li>

                            <li class="step <?= $status === 'pending' ? 'active' : '' ?>">
                                <?= lang('Hr.pending') ?>
                            </li>

                            <?php if ($status === 'approved'): ?>
                                <li class="step active">
                                    <?= lang('Hr.approved') ?>
                                </li>

                            <?php elseif ($status === 'rejected'): ?>
                                <li class="step rejected">
                                    <?= lang('Hr.rejected') ?>
                                </li>

                            <?php else: ?>
                                <li class="step">
                                    <?= lang('Hr.approvalOrReject') ?>
                                </li>
                            <?php endif; ?>

                        </ul>
                    </div>
                
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-2 me-3">
                                <i data-lucide="calendar-days" style="width:24px; height:24px;"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">
                                    <?= esc($leaveType->name ?? 'Leave Request') ?> for <?= esc($employeeName) ?>
                                </h5>
                                <small class="text-muted"><?= lang('Hr.summaryOfTheLeavePeriod') ?></small>
                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.employee') ?></label>
                                <p class="fw-medium mb-0"><?= esc($employeeName) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.approver') ?></label>
                                <p class="fw-medium mb-0"><?= esc($approver ?? 'N/A') ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.leaveType') ?></label>
                                <p class="fw-medium mb-0"><?= esc($leaveType->name ?? 'N/A') ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.startDate') ?></label>
                                <p class="fw-medium mb-0"><?= esc($leave->start_date) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.totalDays') ?></label>
                                <p class="fw-medium mb-0"><?= esc($leave->days_needed) ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted"><?= lang('Hr.endDate') ?></label>
                                <p class="fw-medium mb-0"><?= esc($leave->end_date) ?></p>
                            </div>
                            <?php if(!empty($leave->comment) || $leave->comment !== null): ?>
                                <div class="col-md-12">
                                    <label class="small text-muted"><?= lang('Hr.reason') ?></label>
                                    <p class=""><?= esc($leave->comment) ?></p>
                                    <p class="small fst-italic text-muted" style="font-size: 0.75rem;"><?= esc($leave->commented_at) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                </div>

                <!-- Activity trail -->
                <h6 class="mb-3 mt-4"><?= lang('Hr.activity') ?></h6>
                <?= $this->include('App\Modules\Hr\Views\leaves\_leave_activity', ['activities' => $leaveActivities ?? [], 'compact' => true]) ?>

            </div>
            <div class="modal-footer border-0 flex-wrap gap-2">
                <a href="<?= url_to('leave-show', $leave->hash_id) ?>" class="btn btn-outline-primary rounded-pill me-auto">
                    <i data-lucide="eye" class="me-1" style="width:14px;height:14px;"></i><?= lang('Hr.viewDetails') ?>
                </a>
                <?php if (! empty($canEdit)): ?>
                    <button type="button" class="btn btn-outline-secondary rounded-pill"
                        hx-get="<?= $adminLink . 'editLeave/' . esc($leave->hash_id) ?>"
                        hx-target="#modals-container" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="pencil" class="me-1" style="width:14px;height:14px;"></i><?= lang('Hr.edit') ?>
                    </button>
                <?php endif; ?>
                <?php if (! empty($canRequest)): ?>
                    <button type="button" class="btn btn-primary rounded-pill"
                        hx-get="<?= $adminLink . 'request-approvalfrom/' . esc($leave->hash_id) ?>"
                        hx-target="#modals-container" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="send" class="me-1" style="width:14px;height:14px;"></i><?= lang('Hr.request') ?>
                    </button>
                <?php endif; ?>
                <?php if (! empty($canApproveReject)): ?>
                    <button type="button" class="btn btn-success rounded-pill"
                        hx-get="<?= $adminLink . 'approvalform/' . esc($leave->hash_id) ?>"
                        hx-target="#modals-container" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="check" class="me-1" style="width:14px;height:14px;"></i><?= lang('Hr.approve') ?>
                    </button>
                    <button type="button" class="btn btn-outline-danger rounded-pill"
                        hx-get="<?= url_to('leave-rejectedform', $leave->hash_id) ?>"
                        hx-target="#modals-container" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="x" class="me-1" style="width:14px;height:14px;"></i><?= lang('Hr.reject') ?>
                    </button>
                <?php endif; ?>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.close') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>
