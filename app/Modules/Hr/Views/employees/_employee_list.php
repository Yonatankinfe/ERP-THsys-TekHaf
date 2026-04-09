<!-- UPDATED MODAL (replace your existing modal HTML with this) -->
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block; padding-top: 50px;" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered border-0">
        <div class="modal-content shadow-lg border-0">
            <!-- target for htmx responses (kept for consistency) -->
            <div id="modal-response"></div>

            <!-- NORMAL FORM (no HTMX) so the Excel file downloads directly -->
            <form 
                method="post"
                action="<?= $adminLink .'download-employee-list'  ?>"
                id="download-form">

                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title" id="rejectModalLabel">Employee List</h4>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body py-4">
                    <h5 class="mb-3">Select Columns to Export</h5>
                    <p class="text-muted small mb-4">Default columns are pre-selected. You can select/unselect any column.</p>

                    <!-- Column checkboxes -->
                    <div class="row g-3">
                        <?php foreach ($columnOptions as $key => $label): ?>
                            <div class="col-6 col-lg-4">
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="columns[]" 
                                           value="<?= esc($key) ?>" 
                                           id="col_<?= esc($key) ?>"
                                           <?= in_array($key, $defaultColumns) ? 'checked' : '' ?>>
                                    <label class="form-check-label fw-medium" for="col_<?= esc($key) ?>">
                                        <?= esc($label) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4 border-top pt-3">
                        <small class="text-muted">
                            <i data-lucide="info" class="me-1"></i>
                            The downloaded Excel file will contain only the selected columns for all active employees.
                        </small>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill px-4">
                        <?= lang('Hr.download') ?>
                        <!-- loading spinner -->
                        <span id="import-spinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 me-2" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Existing styles + new column selector styling */
    .upload-area { ... } /* your existing styles */

    .modal-content {
        border-radius: 1.25rem;
    }

    /* Make checkboxes look nicer */
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>