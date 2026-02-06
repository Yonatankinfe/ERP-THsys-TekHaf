<?php $errors = session('errors') ?? []; ?>

<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Update employee salaries</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $levelsLink . 'sync-employee-salaries' ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <p class="small text-muted">
                        This will sync employees' basic salary from their current grade/level scale.
                        You can limit it by minimum years of service.
                    </p>

                    <div class="mt-3">
                        <label class="form-label">Minimum years of service (optional)</label>
                        <input type="number" name="min_years_of_service"
                            class="form-control <?= isset($errors['min_years_of_service']) ? 'is-invalid' : '' ?>"
                            value="<?= old('min_years_of_service') ?>" min="0" step="1">
                        <?php if (isset($errors['min_years_of_service'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['min_years_of_service']) ?></div>
                        <?php endif; ?>
                        <small class="text-muted d-block mt-1">
                            Only employees with at least this many full years of service (based on hire date) will be updated.
                        </small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-warning rounded-pill">Update employee salaries</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>
