<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" tabindex="-1" aria-labelledby="leavePlanModalLabel" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            
            <div class="modal-header border-bottom p-4">
                <h5 class="modal-title" id="leavePlanModalLabel"><?= lang('Hr.planDetails') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body bg-light p-4">
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <i data-lucide="user-check"></i>
                            </div>
                            <div>
                                <h5 class="mb-1"><?= esc($employeeName) ?></h5>
                                <p class="text-muted mb-0"><?= lang('Hr.summaryOfScheduledLeavePeriods') ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($planDates)): ?>
                    <?php foreach ($planDates as $date): ?>
                        <div class="card border-0 shadow-sm rounded-4 mb-3">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6 class="mb-0">
                                            <?= date("M j, Y", strtotime($date->start_date)) ?> &rarr; <?= date("M j, Y", strtotime($date->end_date)) ?>
                                        </h6>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill fs-6 fw-semibold">
                                        <?= esc($date->days_taken) ?> <?= lang('Hr.days') ?>
                                    </span>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center text-muted">
                                            <i data-lucide="clock-3" class="me-2"></i>
                                            <span><strong><?= lang('Hr.halfDay') ?></strong> <?= esc($date->half_day ? 'Yes' : 'No') ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center text-muted">
                                            <i data-lucide="message-square" class="me-2"></i>
                                            <span><strong><?= lang('Hr.reason') ?></strong> <?= esc($date->reason ?? 'Not specified') ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card border-dashed shadow-none rounded-4">
                       <div class="card-body text-center p-5">
                            <i data-lucide="calendar-off" class="text-primary mb-3" style="width:48px; height:48px;"></i>
                            <h6 class="fw-bold"><?= lang('Hr.noLeaveScheduled') ?></h6>
                            <p class="text-muted mb-0"><?= lang('Hr.noLeaveDatesRecorded') ?></p>
                       </div>
                    </div>
                <?php endif; ?>

            </div>
            <div class="modal-footer border-top p-3">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>