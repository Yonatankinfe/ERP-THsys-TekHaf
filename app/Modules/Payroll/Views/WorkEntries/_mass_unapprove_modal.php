<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i data-lucide="rotate-ccw" class="me-2" style="width: 20px; height: 20px;"></i>
                    Mass Unapprove Work Entries
                </h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <form method="post" action="<?= esc($adminLink ?? '') ?>mass-unapprove">
                <input type="hidden" name="year" value="<?= esc($year) ?>">
                <input type="hidden" name="month" value="<?= esc($month) ?>">

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle" class="me-2" style="width: 16px; height: 16px;"></i>
                        <strong>Warning:</strong> This will revert approved work entries back to Logged.
                    </div>

                    <div class="mb-3">
                        <label for="massUnapproveBatch" class="form-label">Work entry range</label>
                        <select class="form-select" id="massUnapproveBatch" name="work_entry_batch_id">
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
                        <small class="text-muted">Select a generated work entry range to unapprove only that range</small>
                    </div>

                    <div class="mb-3">
                        <label for="massUnapproveDepartment" class="form-label"><?= lang('WorkEntries.departmentOptional') ?></label>
                        <select class="form-select" id="massUnapproveDepartment" name="department_id">
                            <option value=""><?= lang('WorkEntries.allDepartments') ?></option>
                            <?php foreach (($departments ?? []) as $dept): ?>
                                <option value="<?= esc($dept->id ?? $dept['id'] ?? '') ?>"><?= esc($dept->title ?? $dept['title'] ?? '') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-top-0">
                    <button id="mass-unapprove-submit-btn" type="submit" class="btn btn-danger rounded-pill">
                        Unapprove
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('WorkEntries.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>