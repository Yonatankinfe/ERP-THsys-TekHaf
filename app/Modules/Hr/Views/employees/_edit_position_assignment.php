<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form action="<?= $adminLink . 'updatePositionAssignment/' . (int) $assignment->id ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i> <?= lang('Hr.edit') ?>
                    </h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="position_id" class="form-label"><?= lang('Hr.positon') ?></label>
                        <select class="form-select" id="position_id" name="position_id" required>
                            <option value="">--</option>
                            <?php foreach ($positionsOptions as $positionOption): ?>
                                <option value="<?= (int) $positionOption->id ?>" <?= (int) $positionOption->id === (int) $assignment->position_id ? 'selected' : '' ?>>
                                    <?= esc($positionOption->title) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="grade_id" class="form-label"><?= lang('Hr.grade') ?></label>
                        <select class="form-select" id="grade_id" name="grade_id" required>
                            <option value="">--</option>
                            <?php foreach ($gradesOptions as $grade): ?>
                                <option value="<?= (int) $grade->id ?>" <?= (int) $grade->id === (int) $assignment->grade_id ? 'selected' : '' ?>>
                                    <?= esc(trim($grade->code . ' - ' . $grade->name)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="level_id" class="form-label"><?= lang('Hr.level') ?></label>
                        <select class="form-select" id="level_id" name="level_id" required>
                            <option value="">--</option>
                            <?php foreach ($levelsOptions as $level): ?>
                                <option value="<?= (int) $level->id ?>" <?= (int) $level->id === (int) $assignment->level_id ? 'selected' : '' ?>>
                                    <?= esc('Level ' . $level->level_number) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="salary" class="form-label"><?= lang('Hr.salary') ?></label>
                        <input type="number" step="0.01" class="form-control" id="salary" name="salary" value="<?= esc($assignment->salary ?? 0) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="start_date" class="form-label"><?= lang('Hr.startDate') ?></label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?= esc($assignment->start_date ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="end_date" class="form-label"><?= lang('Hr.endDate') ?></label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= esc($assignment->end_date ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label for="reason" class="form-label"><?= lang('Hr.reason') ?></label>
                        <textarea class="form-control" id="reason" name="reason" rows="2"><?= esc($assignment->reason ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-save me-1"></i> <?= lang('Hr.save') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
                        <?= lang('Hr.close') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
