<?php $errors = session('errors') ?? []; ?>
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.editPosition') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div id="hx_response"></div>

            <form action="<?= $positionsLink . 'update/' . esc($position->hash_id) ?>" method="post"
                hx-post="<?= $positionsLink . 'update/' . esc($position->hash_id) ?>"
                hx-target="#hx_response"
                hx-swap="innerHTML"
                hx-boost="false"
                autocomplete="off"
                data-disable-buttons="true">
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
                            <select id="position_grade_id" name="grade_id" class="form-select <?= isset($errors['grade_id']) ? 'is-invalid' : '' ?>">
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
                            <select id="position_level_id" name="level_id" class="form-select <?= isset($errors['level_id']) ? 'is-invalid' : '' ?>">
                                <option value="">Optional</option>
                                <?php foreach ($levelOptions as $level): ?>
                                    <option value="<?= esc($level->id) ?>"
                                        data-grade-id="<?= esc($level->grade_id) ?>"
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
                        <div class="col-md-12">
                            <label class="form-label"><?= lang('JobSettings.department') ?></label>
                            <select name="department" class="form-select <?= isset($errors['department']) ? 'is-invalid' : '' ?>">
                                <option value=""><?= lang('JobSettings.department') ?></option>
                                <?php if (isset($departmentOptions) && is_array($departmentOptions)): ?>
                                    <?php foreach ($departmentOptions as $department): ?>
                                        <option value="<?= esc($department->title) ?>" <?= set_select('department', $department->title, old('department', $position->department) === $department->title) ?>>
                                            <?= esc($department->title) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if (isset($errors['department'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['department']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-12 d-flex align-items-center">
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

                    <button type="submit" class="btn btn-primary px-4 rounded-pill"><?= lang('JobSettings.editPosition') ?></button>
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>                    
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    (function () {
        const gradeSelect = document.getElementById('position_grade_id');
        const levelSelect = document.getElementById('position_level_id');
        if (!gradeSelect || !levelSelect) {
            return;
        }

        const allLevelOptions = Array.from(levelSelect.querySelectorAll('option')).map((opt) => {
            return {
                value: opt.value,
                text: opt.text,
                gradeId: opt.getAttribute('data-grade-id'),
                isPlaceholder: opt.value === ''
            };
        });

        function renderLevelsForGrade(gradeId) {
            const previousValue = levelSelect.value;

            levelSelect.innerHTML = '';
            for (const opt of allLevelOptions) {
                if (opt.isPlaceholder) {
                    const o = document.createElement('option');
                    o.value = opt.value;
                    o.textContent = opt.text;
                    levelSelect.appendChild(o);
                    continue;
                }

                if (!gradeId || opt.gradeId === gradeId) {
                    const o = document.createElement('option');
                    o.value = opt.value;
                    o.textContent = opt.text;
                    o.setAttribute('data-grade-id', opt.gradeId);
                    levelSelect.appendChild(o);
                }
            }

            const stillExists = Array.from(levelSelect.options).some((o) => o.value === previousValue);
            levelSelect.value = stillExists ? previousValue : '';
        }

        gradeSelect.addEventListener('change', function () {
            renderLevelsForGrade(gradeSelect.value);
        });

        renderLevelsForGrade(gradeSelect.value);
    })();
</script>