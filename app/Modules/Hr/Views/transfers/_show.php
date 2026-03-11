<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="transferModalLabel"><?= lang('Hr.view') ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
      </div>
      <div class="modal-body border-0">
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-2 me-3">
                <i data-lucide="arrow-right-left" style="width:24px; height:24px;"></i>
              </div>
              <div>
                <h5 class="card-title mb-0"><?= esc($employeeFullName) ?></h5>
                <small class="text-muted"><?= lang('Hr.transferDetails') ?></small>
              </div>
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.fromBranch') ?></label>
                <p class="fw-medium mb-0"><?= esc($branchFromName) ?></p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.toBranch') ?></label>
                <p class="fw-medium mb-0"><?= esc($branchToName) ?></p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.reason') ?></label>
                <p class="fw-medium mb-0"><?= esc($transfer->reason) ?: 'N/A' ?></p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.status') ?></label>
                <p class="mb-0">
                  <?php 
                  $statusBadgeClass = match($transfer->status) {
                    'pending' => 'bg-warning-subtle text-warning-emphasis',
                    'hr_pending' => 'bg-warning-subtle text-warning-emphasis',
                    'approved' => 'bg-success-subtle text-success-emphasis',
                    'rejected' => 'bg-danger-subtle text-danger-emphasis',
                    'hr_rejected' => 'bg-danger-subtle text-danger-emphasis',
                    default => 'bg-secondary-subtle text-secondary-emphasis'
                  };
                  ?>
                <span class="badge <?= $statusBadgeClass ?> rounded-pill"><?= esc(ucwords(str_replace('_', ' ', $transfer->status))) ?></span>
                </p>
              </div>
              <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.supervisor') ?></label>
                <p class="fw-medium mb-0"><?= esc($supervisorFullNameStr) ?: 'N/A' ?></p>
              </div>
              <!-- <div class="col-md-6">
                <label class="small text-muted"><?= lang('Hr.approvedBy') ?></label>
                <p class="fw-medium mb-0"><?= esc($transfer->approved_by) ?: 'N/A' ?></p>
              </div> -->
              
            </div>
          </div>
        </div>

        <?php if ($transfer->review_comment): ?>
        <div class="card border-0">
          <div class="card-body">
            <h6 class="card-subtitle mb-2 text-muted"><?= lang('Hr.reviewComment') ?></h6>
            <p class="card-text"><?= esc($transfer->review_comment) ?></p>
          </div>
        </div>
        <?php endif; ?>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.close') ?></button>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>