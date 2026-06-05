<?php $errors = session('errors') ?? []; ?>

<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Adjust salaries</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $levelsLink . 'apply-salary-adjustments' ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Grade <span class="text-danger">*</span></label>
                        <select name="grade_id" class="form-select <?= isset($errors['grade_id']) ? 'is-invalid' : '' ?>">
                            <option value="">Select grade</option>
                            <?php foreach ($gradeOptions as $gradeOption): ?>
                                <option value="<?= esc($gradeOption->id) ?>" <?= set_select('grade_id', $gradeOption->id) ?>>
                                    <?= esc($gradeOption->code) ?> - <?= esc($gradeOption->name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['grade_id'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['grade_id']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Adjustment type <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <?php $typeOld = old('adjustment_type', 'percentage'); ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="adjustment_type" id="adjustment_type_percentage" value="percentage"
                                    <?= $typeOld === 'percentage' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="adjustment_type_percentage">Percentage (%)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="adjustment_type" id="adjustment_type_fixed" value="fixed"
                                    <?= $typeOld === 'fixed' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="adjustment_type_fixed">Fixed amount</label>
                            </div>
                        </div>
                        <?php if (isset($errors['adjustment_type'])): ?>
                            <div class="invalid-feedback d-block"><?= esc($errors['adjustment_type']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Change direction <span class="text-danger">*</span></label>
                        <?php $directionOld = old('adjustment_direction', 'increase'); ?>
                        <select name="adjustment_direction" class="form-select <?= isset($errors['adjustment_direction']) ? 'is-invalid' : '' ?>">
                            <option value="increase" <?= $directionOld === 'increase' ? 'selected' : '' ?>>Increase</option>
                            <option value="decrease" <?= $directionOld === 'decrease' ? 'selected' : '' ?>>Decrease</option>
                        </select>
                        <?php if (isset($errors['adjustment_direction'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['adjustment_direction']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Adjustment value <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="adjustment_value"
                            class="form-control <?= isset($errors['adjustment_value']) ? 'is-invalid' : '' ?>"
                            value="<?= old('adjustment_value') ?>" placeholder="e.g. 5 for +5% or 500 for +500">
                        <?php if (isset($errors['adjustment_value'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['adjustment_value']) ?></div>
                        <?php endif; ?>
                        <small class="text-muted d-block mt-1">
                            Enter a positive value. For percentage, 5 means 5% increase or decrease based on the selected direction.
                            For fixed amount, 500 means add or subtract 500 based on the selected direction.
                        </small>
                    </div>

                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">Apply adjustments</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>
