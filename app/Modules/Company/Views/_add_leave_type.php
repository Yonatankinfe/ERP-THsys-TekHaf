<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form action="<?= $adminLink . '/addLeaveType'?>" method="post">
          <div class="modal-content">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="rejectModalLabel"><?= lang('Company.add') ?></h5>
              <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="name" class=""><?= lang('Company.name') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="leave_code" class=""><?= lang('Company.leave_code') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="leave_code" name="leave_code" required>
                    </div>
                    <div class="col-md-6">
                        <label for="max_days_per_year" class=""><?= lang('Company.max_days_per_year') ?> <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="max_days_per_year" name="max_days_per_year" min="0"  required>
                    </div>
                    <div class="col-md-6">
                        <label for="minimum_notice_days" class=""><?= lang('Company.minimum_notice_days') ?></label>
                        <input type="number" class="form-control" id="minimum_notice_days" name="minimum_notice_days" min="0">
                    </div>
                    <div class="col-md-6">
                        <label for="applicable_gender" class=""><?= lang('Company.applicable_gender') ?></label>
                        <select class="form-select" id="applicable_gender" name="applicable_gender">
                            <option value="Both" selected><?= lang('Company.all_genders') ?></option>
                            <option value="Male"><?= lang('Company.male_only') ?></option>
                            <option value="Female"><?= lang('Company.female_only') ?></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="is_paid" class=""><?= lang('Company.paid_status') ?></label>
                        <select class="form-select" id="is_paid" name="is_paid">
                            <option value="1" selected><?= lang('Company.paid') ?></option>
                            <option value="0"><?= lang('Company.unpaid') ?></option>
                        </select>
                    </div>
                </div>

                <ul class="nav nav-underline" id="leaveTypeTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark" id="general-tab" data-bs-toggle="tab" data-bs-target="#general-tab-pane" type="button" role="tab" aria-controls="general-tab-pane" aria-selected="true">
                            <i data-lucide="file-text" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Company.general') ?>
                        </button>
                    </li>
                    
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark" id="carry-forward-tab" data-bs-toggle="tab" data-bs-target="#carry-forward-tab-pane" type="button" role="tab" aria-controls="carry-forward-tab-pane" aria-selected="false">
                            <i data-lucide="arrow-right-left" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Company.carry_forward') ?>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced-tab-pane" type="button" role="tab" aria-controls="advanced-tab-pane" aria-selected="false">
                            <i data-lucide="sliders-horizontal" class="me-2" style="width:16px; height:16px;"></i> <?= lang('Company.advanced') ?>
                        </button>
                    </li>
                </ul>

                <div class="tab-content pt-3" id="leaveTypeTabContent">

                    <div class="tab-pane fade show active" id="general-tab-pane" role="tabpanel" aria-labelledby="general-tab" tabindex="0">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="description" class=""><?= lang('Company.description') ?></label>
                                <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                            </div>
                        </div>
                    </div>

                    

                    <div class="tab-pane fade" id="carry-forward-tab-pane" role="tabpanel" aria-labelledby="carry-forward-tab" tabindex="0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="carry_forward" class=""><?= lang('Company.allow_carry_forward') ?></label>
                                <select class="form-select" id="carry_forward" name="carry_forward">
                                    <option value="0" selected><?= lang('Company.no') ?></option>
                                    <option value="1"><?= lang('Company.yes') ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="max_carry_forward_days" class=""><?= lang('Company.max_carry_forward_days') ?></label>
                                <input type="number" class="form-control" id="max_carry_forward_days" name="max_carry_forward_days" min="0" >
                            </div>
                            <div class="col-md-6">
                                <label for="carry_forward_expiry_months" class="">Expiry After (Months)</label>
                                <input type="number" class="form-control" id="carry_forward_expiry_months" name="carry_forward_expiry_months" min="0" >
                            </div>
                            <div class="col-md-6">
                                <label for="max_accumulation_days" class=""><?= lang('Company.max_accumulation_days') ?></label>
                                <input type="number" class="form-control" id="max_accumulation_days" name="max_accumulation_days" min="0" >
                            </div>
                            <div class="col-md-6">
                                <label for="renewed_date" class=""><?= lang('Company.renewedDateInMonth') ?></label>
                                <input type="number" class="form-control" id="renewed_date" name="renewed_date" min="0" >
                            </div>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="advanced-tab-pane" role="tabpanel" aria-labelledby="advanced-tab" tabindex="0">
                        <div class="col g-3 pt-2">
                            <div class="row-sm-6 row-lg-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="allow_half_day" name="allow_half_day" value="1">
                                    <label class="form-check-label" for="allow_half_day"><?= lang('Company.allow_half_day') ?></label>
                                </div>
                            </div>
                            <div class="row-sm-6 row-lg-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="probation_period_eligible" name="probation_period_eligible" value="1">
                                    <label class="form-check-label" for="probation_period_eligible"><?= lang('Company.eligible_during_probation') ?></label>
                                </div>
                            </div>
                            <div class="row-sm-6 row-lg-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="document_required" name="document_required" value="1">
                                    <label class="form-check-label" for="document_required"><?= lang('Company.requires_document') ?></label>
                                </div>
                            </div>
                            <div class="row-sm-6 row-lg-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_encashable" name="is_encashable" value="1">
                                    <label class="form-check-label" for="is_encashable"><?= lang('Company.is_encashable') ?></label>
                                </div>
                            </div>
                            <div class="row-sm-6 row-lg-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label" for="is_active"><?= lang('Company.active') ?></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
              <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Company.add') ?></button>
              <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
            </div>
          </div>
      </form>
   </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>