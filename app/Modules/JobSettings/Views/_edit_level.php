<?php $errors = session('errors') ?? []; ?>

<div class="modal fade" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.editLevel') ?></h5>
               <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $levelsLink . 'update/' . esc($level->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.grade') ?> <span class="text-danger">*</span></label>
                        <select name="grade_id" class="form-select <?= isset($errors['grade_id']) ? 'is-invalid' : '' ?>">
                            <?php foreach ($gradeOptions as $gradeOption): ?>
                                <option value="<?= esc($gradeOption->id) ?>"
                                    <?= set_select('grade_id', $gradeOption->id, $gradeOption->id == ($level->grade_id)) ?>>
                                    <?= esc($gradeOption->code) ?> - <?= esc($gradeOption->name) ?>
                                </option>
                             <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['grade_id'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['grade_id']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.level') ?> <span class="text-danger">*</span></label>
                        <input type="number" min="1" max="50" name="level_number"
                            class="form-control <?= isset($errors['level_number']) ? 'is-invalid' : '' ?>"
                            value="<?= old('level_number', $level->level_number) ?>">
                        <?php if (isset($errors['level_number'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['level_number']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.salary') ?> <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="salary"
                            class="form-control <?= isset($errors['salary']) ? 'is-invalid' : '' ?>"
                            value="<?= old('salary', $level->salary) ?>">
                        <?php if (isset($errors['salary'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['salary']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label"><?= lang('JobSettings.description') ?></label>
                        <textarea name="description" rows="3" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= old('description', $level->description) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-0">

                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('JobSettings.editLevel') ?></button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>

