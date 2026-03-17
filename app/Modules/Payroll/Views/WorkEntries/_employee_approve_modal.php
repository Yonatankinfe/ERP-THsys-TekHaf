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

            <form method="post" action="<?= esc($adminLink ?? '') ?>employee-bulk-update-status">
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
                        <select class="form-select" id="employeeBulkStatus" name="status" required>
                            <option value="">Select status</option>
                            <option value="Approved">Approved</option>
                            <option value="Onhold">Onhold</option>
                        </select>
                        <small class="text-muted">This will update all work entries for this employee in the selected month.</small>
                    </div>
                </div>

                <div class="modal-footer border-top-0">
                    <button id="employee-bulk-submit-btn" type="submit" class="btn btn-primary rounded-pill">
                        <span class="employee-bulk-btn-text">Save</span>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>
                </div>
            </form>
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
    document.addEventListener('submit', function (evt) {
        var form = evt.target;
        if (!form || form.action.indexOf('employee-bulk-update-status') === -1) {
            return;
        }

        var btn = document.getElementById('employee-bulk-submit-btn');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('is-loading');
        }
    });
</script>
