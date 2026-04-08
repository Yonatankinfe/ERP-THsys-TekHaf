<?php $errors = session('errors') ?? []; ?>

<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.editGrade') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $gradesLink . 'update/' . esc($grade->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.code') ?> <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control <?= isset($errors['code']) ? 'is-invalid' : '' ?>"
                            value="<?= old('code', $grade->code) ?>" maxlength="10">
                        <?php if (isset($errors['code'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['code']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.name') ?> <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            value="<?= old('name', $grade->name) ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Base salary</label>
                        <input type="number" step="0.01" name="base_salary" class="form-control <?= isset($errors['base_salary']) ? 'is-invalid' : '' ?>"
                            value="<?= old('base_salary', $grade->base_salary ?? '') ?>" placeholder="0.00">
                        <?php if (isset($errors['base_salary'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['base_salary']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ceiling salary</label>
                        <input type="number" step="0.01" name="ceiling_salary" class="form-control <?= isset($errors['ceiling_salary']) ? 'is-invalid' : '' ?>"
                            value="<?= old('ceiling_salary', $grade->ceiling_salary ?? '') ?>" placeholder="0.00">
                        <?php if (isset($errors['ceiling_salary'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['ceiling_salary']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label"><?= lang('JobSettings.description') ?></label>
                        <textarea name="description" rows="3" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= old('description', $grade->description) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('JobSettings.editGrade') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>

