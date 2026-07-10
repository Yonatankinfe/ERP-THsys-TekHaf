<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i data-lucide="user-check" class="me-2" style="width: 20px; height: 20px;"></i>
                    Update Work Entries Status
                </h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <form id="bulk-update-form" method="post" action="<?= esc($adminLink ?? '') ?>employee-bulk-update-status" onsubmit="
                var btn = document.getElementById('employee-bulk-submit-btn');
                if(btn){
                    btn.disabled = true;
                    btn.classList.add('is-loading');
                }
            ">
                <input type="hidden" name="employee_id" value="<?= esc($employeeId) ?>">
                <input type="hidden" name="year" value="<?= esc($year) ?>">
                <input type="hidden" name="month" value="<?= esc($month) ?>">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <input type="text" class="form-control" value="<?= esc($employeeName) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Period</label>
                        <input type="text" class="form-control" value="<?= esc($monthName) ?> <?= esc($year) ?>" readonly>
                    </div>

                    <div class="mb-0">
                        <label for="employeeBulkStatus" class="form-label">Status</label>
                        <select class="form-select" id="employeeBulkStatus" name="status" required <?= ($isAllApproved ?? false) ? 'disabled' : '' ?>>
                            <option value="">Select status</option>
                            <option value="Approved">Approved</option>
                            <option value="Onhold">Onhold</option>
                        </select>
                        <?php if ($isAllApproved ?? false): ?>
                            <small class="text-danger d-block mt-1">All work entries for this employee are already approved.</small>
                        <?php else: ?>
                            <small class="text-muted">This will update all work entries for this employee in the selected month.</small>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
            <div class="modal-footer border-top-0 d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-secondary rounded-pill" onclick="openRegenerateModal(<?= esc($employeeId) ?>, <?= esc($year) ?>, <?= esc($month) ?>)" <?= ($isAllApproved ?? false) ? 'disabled' : '' ?>>
                        <i data-lucide="refresh-cw" class="me-1" style="width: 16px; height: 16px;"></i> Regenerate
                    </button>
                </div>
                <div>
                    <button id="employee-bulk-submit-btn" type="submit" form="bulk-update-form" class="btn btn-primary rounded-pill" <?= ($isAllApproved ?? false) ? 'disabled' : '' ?>>
                        <span class="employee-bulk-btn-text">Save</span>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill me-2" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #employee-bulk-submit-btn.is-loading {
        cursor: progress;
    }

    #employee-bulk-submit-btn .htmx-indicator {
        display: none;
    }

    #employee-bulk-submit-btn.is-loading .htmx-indicator,
    #employee-bulk-submit-btn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
    function openRegenerateModal(employeeId, year, month) {
        fetch('<?= esc($adminLink ?? '') ?>employee-regenerate-modal?employee_id=' + employeeId + '&year=' + year + '&month=' + month)
            .then(response => response.text())
            .then(html => {
                document.getElementById('modals-container').innerHTML = html;
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
    }
</script>
