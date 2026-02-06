<?php $errors = session('errors') ?? []; ?>

<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.editPosition') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <form action="<?= $positionsLink . 'update/' . esc($position->hash_id) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><?= lang('JobSettings.name') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" name="title"
                            value="<?= old('title', $position->title) ?>">
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['title']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('JobSettings.grade') ?> <span class="text-danger">*</span></label>
                            <select name="grade_id" class="form-select <?= isset($errors['grade_id']) ? 'is-invalid' : '' ?>">
                                <?php foreach ($gradeOptions as $grade): ?>
                                    <option value="<?= esc($grade->id) ?>"
                                        <?= set_select('grade_id', $grade->id, $grade->id == $position->grade_id) ?>>
                                        <?= esc($grade->code) ?> - <?= esc($grade->name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['grade_id'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['grade_id']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('JobSettings.level') ?></label>
                            <select name="level_id" class="form-select <?= isset($errors['level_id']) ? 'is-invalid' : '' ?>">
                                <option value="">Optional</option>
                                <?php foreach ($levelOptions as $level): ?>
                                    <option value="<?= esc($level->id) ?>"
                                        <?= set_select('level_id', $level->id, $level->id == $position->level_id) ?>>
                                        <?= esc($level->grade_code) ?> · Level <?= esc($level->level_number) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['level_id'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['level_id']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('JobSettings.department') ?></label>
                            <input type="text" name="department" class="form-control <?= isset($errors['department']) ? 'is-invalid' : '' ?>"
                                value="<?= old('department', $position->department) ?>">
                            <?php if (isset($errors['department'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['department']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                    <?= old('is_active', $position->is_active) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active"><?= lang('JobSettings.isActive') ?></label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label"><?= lang('JobSettings.description') ?></label>
                        <textarea name="description" rows="4" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= old('description', $position->description) ?></textarea>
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
                    <button type="submit" class="btn btn-primary rounded-pill"><?= lang('JobSettings.editPosition') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>