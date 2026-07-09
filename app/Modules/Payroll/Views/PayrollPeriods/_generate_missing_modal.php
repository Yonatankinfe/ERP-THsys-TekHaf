<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form
            action="<?= $adminLink ?>generate-missing-payroll/<?= esc($period->hash_id) ?>"
            method="GET"
        >
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Regenerate missing payroll</h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info">
                        <i data-lucide="info" class="me-2" style="width: 18px; height: 18px;"></i>
                        Are you sure you want to regenerate payroll for those missing?
                        This will safely skip any existing payroll sheets and only generate new sheets for employees who are currently missing them.
                    </div>

                    <div class="border rounded p-3 bg-light mt-3">
                        <div class="mb-2">
                            <strong><?= lang('PayrollPeriods.periodName') ?>:</strong>
                            <?= esc($period->getFormattedPeriodName()) ?>
                        </div>
                        <div class="mb-0">
                            <strong><?= lang('PayrollPeriods.dateRange') ?>:</strong>
                            <?= esc($period->getDateRange()) ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill" id="regenerateSubmitBtn" onclick="setTimeout(function(){document.getElementById('regenerateSubmitBtn').disabled=true;document.getElementById('regenerateBtnText').textContent='Saving...';}, 50);">
                      <span id="regenerateBtnText">Save</span>

                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
