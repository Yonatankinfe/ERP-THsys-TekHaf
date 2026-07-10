<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i data-lucide="refresh-cw" class="me-2" style="width: 20px; height: 20px;"></i>
                    Regenerate work entries
                </h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <form id="regenerate-form" method="post" action="<?= esc($adminLink ?? '') ?>employee-regenerate-entries" onsubmit="
                var btn = document.getElementById('employee-regenerate-submit-btn');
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
                        <input type="text" class="form-control fw-bold text-dark" value="<?= esc($employeeName) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Period</label>
                        <input type="text" class="form-control" value="<?= esc($monthName) ?> <?= esc($year) ?>" readonly>
                    </div>

                    <div class="alert alert-light text-muted border">
                        Are you sure you want to regenerate all unapproved work entries for this employee for this month? 
                        <br><br>
                        This will reset all clock times to their default schedules.
                    </div>
                </div>

                <div class="modal-footer border-top-0 d-flex justify-content-end">
                    <button id="employee-regenerate-submit-btn" type="submit" form="regenerate-form" class="btn btn-primary rounded-pill">
                        <span class="employee-regenerate-btn-text">Save</span>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill me-2" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    #employee-regenerate-submit-btn.is-loading {
        cursor: progress;
    }

    #employee-regenerate-submit-btn .htmx-indicator {
        display: none;
    }

    #employee-regenerate-submit-btn.is-loading .htmx-indicator,
    #employee-regenerate-submit-btn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>


