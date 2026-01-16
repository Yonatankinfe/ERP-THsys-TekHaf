<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="rejectModalLabel"><?= lang('Company.view') ?></h5>
        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
      </div>
      <div class="modal-body">
              <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-2 me-3">
                    <i data-lucide="file-text" style="width:24px; height:24px;"></i>
                </div>
                <div>
                    <h5 class="card-title mb-0"><?= esc($leave->name) ?></h5>
                    <small class="text-muted"><?= lang('Company.leaveTypeDetails') ?></small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="small text-muted"><?= lang('Company.leaveCode') ?> </label>
                    <p class="fw-medium mb-0"><?= esc($leave->leave_code) ?></p>
                </div>
                <div class="col-md-6">
                    <label class="small text-muted"><?= lang('Company.maxDaysPerYear') ?></label>
                    <p class="fw-medium mb-0"><?= esc($leave->max_days_per_year) ?></p>
                </div>
                <div class="col-md-6">
                    <label class="small text-muted"><?= lang('Company.minimumNotice') ?></label>
                    <p class="fw-medium mb-0"><?= esc($leave->minimum_notice_days) ?> <?= lang('Company.days') ?></p>
                </div>
                <div class="col-md-6">
                    <label class="small text-muted"> <?= lang('Company.applicableGender') ?> </label>
                    <p class="fw-medium mb-0"><?= esc(ucfirst($leave->applicable_gender)) ?></p>
                </div>
                <div class="col-md-6">
                    <label class="small text-muted"><?= lang('Company.paidStatus') ?></label>
                    <p class="mb-0">
                        <?php if ($leave->is_paid) : ?>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Company.paid') ?></span>
                        <?php else : ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= lang('Company.unpaid') ?></span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <ul class="nav nav-pills nav-fill mb-3" id="leaveTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-tab-pane" type="button" role="tab" aria-controls="general-tab-pane" aria-selected="true">
                <i data-lucide="book-open" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Company.tabGeneral') ?> 
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="carry-forward-tab" data-bs-toggle="tab" data-bs-target="#carry-forward-tab-pane" type="button" role="tab" aria-controls="carry-forward-tab-pane" aria-selected="false">
                <i data-lucide="arrow-right-left" class="me-2" style="width:16px; height:16px;"></i><?= lang('Company.tabCarryForward') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced-tab-pane" type="button" role="tab" aria-controls="advanced-tab-pane" aria-selected="false">
                <i data-lucide="sliders-horizontal" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Company.tabAdvancedRules') ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="leaveTabContent">
        <div class="tab-pane fade show active" id="general-tab-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
            <div class="card border-0">
                <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-muted"><?= lang('Company.description') ?> </h6>
                    <p class="card-text"><?= esc($leave->description) ?: 'No description provided.' ?></p>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="carry-forward-tab-pane" role="tabpanel" aria-labelledby="carry-forward-tab" tabindex="0">
            <div class="card border-0">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted"><?= lang('Company.allowCarryForward') ?></label>
                            <p class="fw-medium mb-0"><?= $leave->carry_forward ? 'Yes' : 'No' ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted"><?= lang('Company.maxCarryForwardDays') ?></label>
                            <p class="fw-medium mb-0"><?= esc($leave->max_carry_forward_days) ?? 'N/A' ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted"><?= lang('Company.expiryAfterMonths') ?></label>
                            <p class="fw-medium mb-0"><?= esc($leave->carry_forward_expiry_months) ?? 'N/A' ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted"><?= lang('Company.maxAccumulationDays') ?></label>
                            <p class="fw-medium mb-0"><?= esc($leave->max_accumulation_days) ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="advanced-tab-pane" role="tabpanel" aria-labelledby="advanced-tab" tabindex="0">
            <div class="card border-0">
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php
                        function createListItem($label, $is_enabled)
                        {
                            $icon = $is_enabled ? '<i data-lucide="check-circle-2" class="text-success me-3"></i>' : '<i data-lucide="x-circle" class="text-danger me-3"></i>';
                            $badge = $is_enabled ? '<span class="badge bg-success-subtle text-success-emphasis rounded-pill">Enabled</span>' : '<span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">Disabled</span>';
                            echo '<li class="list-group-item d-flex justify-content-between align-items-center px-1">' . $icon . '<span>' . $label . '</span><span class="ms-auto">' . $badge . '</span></li>';
                        }

                        createListItem('Allow Half-Day', $leave->allow_half_day);
                        createListItem('Eligible During Probation', $leave->probation_period_eligible);
                        createListItem('Requires Document Proof', $leave->document_required);
                        createListItem('Is Encashable', $leave->is_encashable);
                        createListItem('Policy is Active', $leave->is_active);
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>