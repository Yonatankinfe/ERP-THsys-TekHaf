<div id="deduction-modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="deduction-modal" style="display:block;">
    <div class="modal-dialog">
        <form action="<?= $adminLink . 'removeDeduction/'.esc($deductionHashId) ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-dash-circle me-2"></i> Remove Deduction
                    </h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            Are you sure you want to remove this deduction? This action cannot be undone.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <i class="bi bi-trash me-1"></i> Remove Deduction
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

