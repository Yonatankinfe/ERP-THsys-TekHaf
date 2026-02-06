<?php $errors = session('errors') ?? []; ?>

<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Bulk Levels</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $levelsLink . 'store-bulk' ?>" method="post">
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

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Start level <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="50" name="start_level"
                                class="form-control <?= isset($errors['start_level']) ? 'is-invalid' : '' ?>"
                                value="<?= old('start_level', 1) ?>">
                            <?php if (isset($errors['start_level'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['start_level']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End level <span class="text-danger">*</span></label>
                            <input type="number" min="1" max="50" name="end_level"
                                class="form-control <?= isset($errors['end_level']) ? 'is-invalid' : '' ?>"
                                value="<?= old('end_level', 1) ?>">
                            <?php if (isset($errors['end_level'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['end_level']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Base salary <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="base_salary"
                            class="form-control <?= isset($errors['base_salary']) ? 'is-invalid' : '' ?>"
                            value="<?= old('base_salary') ?>" placeholder="0.00">
                        <?php if (isset($errors['base_salary'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['base_salary']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Increment per level</label>
                        <input type="number" step="0.01" name="increment"
                            class="form-control <?= isset($errors['increment']) ? 'is-invalid' : '' ?>"
                            value="<?= old('increment') ?>" placeholder="e.g. 500 for +500 each level">
                        <?php if (isset($errors['increment'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['increment']) ?></div>
                        <?php endif; ?>
                        <small class="text-muted">Existing levels in this range will have their salary updated; missing levels will be created.</small>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill">Save levels</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>
