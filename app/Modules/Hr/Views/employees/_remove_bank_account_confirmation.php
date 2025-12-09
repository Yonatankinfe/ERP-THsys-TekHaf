<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
    <form action="<?= $adminLink . 'removeBankAccount/'.esc($accountId) ?>" method="post">
    <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        <?= lang('Employees.confirmRemoval') ?>
                    </h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-bank text-danger fs-1 me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <p class="mb-2 fw-semibold"><?= lang('Employees.confirmRemoveBankAccount') ?></p>
                            <p class="mb-0 text-muted small"><?= lang('Employees.actionCannotBeUndone') ?></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger rounded-pill">Remove</button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>

</script>