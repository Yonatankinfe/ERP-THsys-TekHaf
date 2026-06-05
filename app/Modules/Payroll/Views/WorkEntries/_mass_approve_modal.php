<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i data-lucide="check-check" class="me-2" style="width: 20px; height: 20px;"></i>
                    <?= lang('WorkEntries.massApproveWorkEntries') ?>
                </h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <form method="post" action="<?= esc($adminLink ?? '') ?>mass-approve">
                <input type="hidden" name="year" value="<?= esc($year) ?>">
                <input type="hidden" name="month" value="<?= esc($month) ?>">

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle" class="me-2" style="width: 16px; height: 16px;"></i>
                        <strong><?= lang('WorkEntries.warning') ?>:</strong> <?= lang('WorkEntries.massApproveWarning') ?>
                    </div>

                    <div class="mb-3">
                        <label for="massApproveBatch" class="form-label">Work entry range</label>
                        <select class="form-select" id="massApproveBatch" name="work_entry_batch_id">
                            <option value="">Select work entry range</option>
                            <?php foreach (($workEntryBatches ?? []) as $batch): ?>
                                <?php
                                    $batchId = (int) ($batch->id ?? 0);
                                    $batchStart = (string) ($batch->start_date ?? '');
                                    $batchEnd = (string) ($batch->end_date ?? '');
                                    $batchStartLabel = $batchStart !== '' ? strtolower(date('M-j-Y', strtotime($batchStart))) : '';
                                    $batchEndLabel = $batchEnd !== '' ? strtolower(date('M-j-Y', strtotime($batchEnd))) : '';
                                    $label = ($batchStartLabel !== '' && $batchEndLabel !== '')
                                        ? ($batchStartLabel . ' to ' . $batchEndLabel)
                                        : ('Batch #' . $batchId);
                                ?>
                                <option value="<?= esc($batchId) ?>"><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Select a generated work entry range to approve only that range</small>
                    </div>

                    <div class="mb-3">
                        <label for="massApproveDepartment" class="form-label"><?= lang('WorkEntries.departmentOptional') ?></label>
                        <select class="form-select" id="massApproveDepartment" name="department_id">
                            <option value=""><?= lang('WorkEntries.allDepartments') ?></option>
                            <?php foreach (($departments ?? []) as $dept): ?>
                                <option value="<?= esc($dept->id ?? $dept['id'] ?? '') ?>"><?= esc($dept->title ?? $dept['title'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted"><?= lang('WorkEntries.leaveEmptyToApproveAllDepartments') ?></small>
                    </div>

                    <!-- <div class="alert alert-info mb-0">
                        <i data-lucide="info" class="me-2" style="width: 16px; height: 16px;"></i>
                        <?= lang('WorkEntries.massApproveInfoOnlyLogged') ?>
                    </div> -->
                </div>

                <div class="modal-footer border-top-0">
                    <button id="mass-approve-submit-btn" type="submit" class="btn btn-primary rounded-pill">
                        <span class="mass-approve-btn-text"><?= lang('WorkEntries.save') ?></span>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('WorkEntries.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #mass-approve-submit-btn.is-loading {
        cursor: progress;
    }

    #mass-approve-submit-btn .htmx-indicator {
        display: none;
    }

    #mass-approve-submit-btn.is-loading .htmx-indicator,
    #mass-approve-submit-btn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
    document.addEventListener('submit', function (evt) {
        var form = evt.target;
        if (!form || form.action.indexOf('mass-approve') === -1) {
            return;
        }

        var btn = document.getElementById('mass-approve-submit-btn');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('is-loading');
        }
    });
</script>
