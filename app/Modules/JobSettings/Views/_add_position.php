<?php $errors = session('errors') ?? []; ?>
<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">
    
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.newPosition') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>

        <div id="hx_response"></div>

        <div class="job_settings_position_form" id="job_settings_position_form">        
            
        <form id="frmPosition" name="frmPosition" hx-boost="false" method="post" action="" autocomplete="off" hx-include="closest .job_settings_position_form" hx-post="<?= $positionsLink . 'store' ?>" hx-target="#hx_response" hx-swap="innerHTML" data-disable-buttons="true">
        <?= csrf_field() ?>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="title"><?= lang('JobSettings.positionTitle') ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title" value="<?= old('title') ?>" placeholder="e.g. Senior Accountant" required>
                        <?php if (isset($errors['title'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['title']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('JobSettings.grade') ?> <span class="text-danger">*</span></label>
                            <select id="position_grade_id" name="grade_id" class="form-select <?= isset($errors['grade_id']) ? 'is-invalid' : '' ?>">
                                <option value="">Select grade</option>
                                <?php foreach ($gradeOptions as $grade): ?>
                                    <option value="<?= esc($grade->id) ?>" <?= set_select('grade_id', $grade->id) ?>
                                        data-base-salary="<?= esc($grade->base_salary ?? '') ?>"
                                        data-ceiling-salary="<?= esc($grade->ceiling_salary ?? '') ?>">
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
                                    <option value="<?= esc($level->id) ?>" <?= set_select('level_id', $level->id) ?> data-grade-id="<?= esc($level->grade_id) ?>" data-level-number="<?= esc($level->level_number) ?>">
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
                            <label class="form-label" for="department"><?= lang('JobSettings.department') ?></label>
                            <select name="department" id="department" class="form-select <?= isset($errors['department']) ? 'is-invalid' : '' ?>">
                                <option value=""><?= lang('JobSettings.selectDepartment') ?></option>
                                <?php if (isset($departmentOptions) && is_array($departmentOptions)): ?>
                                    <?php foreach ($departmentOptions as $department): ?>
                                        <option value="<?= esc($department->title) ?>" <?= set_select('department', $department->title) ?>>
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
                                    <?= old('is_active', 'on') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active"><?= lang('JobSettings.isActive') ?></label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="form-label" for="description"><?= lang('JobSettings.description') ?></label>
                        <textarea name="description" id="description" rows="4" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= old('description') ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary px-4 rounded-pill" id="createPositionSubmitBtn"><?= lang('JobSettings.createPosition') ?></button>
                    <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"
                        onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                        Cancel
                    </button>                    
                </div>
            </form>
            </div>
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

        function formatMoney(val) {
            try {
                if (val === null || val === undefined) return '';
                const s = String(val).trim();
                if (s === '') return '';
                const n = Number(s);
                if (Number.isNaN(n)) return s;
                return n.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            } catch (e) {
                return String(val ?? '');
            }
        }

        const allLevelOptions = Array.from(levelSelect.querySelectorAll('option')).map((opt) => {
            return {
                value: opt.value,
                text: opt.text,
                selected: opt.selected,
                gradeId: opt.getAttribute('data-grade-id'),
                levelNumber: opt.getAttribute('data-level-number'),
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

                if (gradeId && opt.gradeId === gradeId) {
                    // handled below, after we inject Base/Ceiling
                    continue;
                }

                if (!gradeId || opt.gradeId === gradeId) {
                    const o = document.createElement('option');
                    o.value = opt.value;
                    o.textContent = opt.text;
                    o.setAttribute('data-grade-id', opt.gradeId);
                    if (opt.levelNumber !== null) {
                        o.setAttribute('data-level-number', opt.levelNumber);
                    }
                    levelSelect.appendChild(o);
                }
            }

            if (gradeId) {
                const gradeLevels = allLevelOptions
                    .filter((o) => !o.isPlaceholder && o.gradeId === gradeId)
                    .map((o) => ({
                        value: o.value,
                        text: o.text,
                        levelNumber: parseInt(String(o.levelNumber ?? ''), 10),
                    }))
                    .filter((o) => !Number.isNaN(o.levelNumber));

                if (gradeLevels.length > 0) {
                    gradeLevels.sort((a, b) => a.levelNumber - b.levelNumber);
                    const min = gradeLevels[0];
                    const max = gradeLevels[gradeLevels.length - 1];

                    const opt = gradeSelect.options[gradeSelect.selectedIndex];
                    const baseSalary = opt ? (opt.getAttribute('data-base-salary') || '') : '';
                    const ceilingSalary = opt ? (opt.getAttribute('data-ceiling-salary') || '') : '';

                    if (min.value === max.value) {
                        const onlyOpt = document.createElement('option');
                        onlyOpt.value = min.value;
                        onlyOpt.textContent = 'Base/Ceiling salary'
                            + (baseSalary !== '' ? ' (' + formatMoney(baseSalary) + ')' : '');
                        onlyOpt.setAttribute('data-grade-id', gradeId);
                        levelSelect.appendChild(onlyOpt);
                    } else {
                        const baseOpt = document.createElement('option');
                        baseOpt.value = min.value;
                        baseOpt.textContent = 'Base salary' + (baseSalary !== '' ? ' (' + formatMoney(baseSalary) + ')' : '');
                        baseOpt.setAttribute('data-grade-id', gradeId);
                        levelSelect.appendChild(baseOpt);
                    }

                    for (const lvl of gradeLevels) {
                        const o = document.createElement('option');
                        o.value = lvl.value;
                        o.textContent = lvl.text;
                        o.setAttribute('data-grade-id', gradeId);
                        levelSelect.appendChild(o);
                    }

                    if (min.value !== max.value) {
                        const ceilingOpt = document.createElement('option');
                        ceilingOpt.value = max.value;
                        ceilingOpt.textContent = 'Ceiling salary' + (ceilingSalary !== '' ? ' (' + formatMoney(ceilingSalary) + ')' : '');
                        ceilingOpt.setAttribute('data-grade-id', gradeId);
                        levelSelect.appendChild(ceilingOpt);
                    }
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

    (function () {
        function setLoading(form) {
            try {
                if (!form) return;
                var btn = form.querySelector('button[type=submit]');
                if (btn) {
                    if (!btn.getAttribute('data-original-html')) {
                        btn.setAttribute('data-original-html', btn.innerHTML);
                    }
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
                    btn.disabled = true;
                }
                form.querySelectorAll('button').forEach(function (b) {
                    b.disabled = true;
                });
            } catch (e) {
            }
        }

        function closeModal() {
            try {
                var modal = document.getElementById('modal');
                var backdrop = document.getElementById('modal-backdrop');
                if (modal) modal.remove();
                if (backdrop) backdrop.remove();
            } catch (e) {
            }
        }

        function restoreButtons(form) {
            try {
                if (!form) return;
                form.querySelectorAll('button').forEach(function (b) {
                    b.disabled = false;
                });
                var submitBtn = form.querySelector('button[type=submit]');
                if (submitBtn) {
                    var original = submitBtn.getAttribute('data-original-html');
                    if (original) {
                        submitBtn.innerHTML = original;
                        submitBtn.removeAttribute('data-original-html');
                    }
                }
            } catch (e) {
            }
        }

        function responseLooksSuccessful(targetEl) {
            try {
                if (!targetEl) return false;
                var primaryAlert = targetEl.querySelector('.alert.alert-primary');
                if (!primaryAlert) return false;
                return (primaryAlert.textContent || '').toLowerCase().indexOf('position created successfully') !== -1;
            } catch (e) {
                return false;
            }
        }

        function responseTextLooksSuccessful(xhr) {
            try {
                if (!xhr) return false;
                return (xhr.responseText || '').toLowerCase().indexOf('position created successfully') !== -1;
            } catch (e) {
                return false;
            }
        }

        document.body.addEventListener('htmx:beforeRequest', function (event) {
            try {
                if (!event.detail || !event.detail.elt) return;
                var form = event.detail.elt.closest ? event.detail.elt.closest('form') : null;
                if (!form || form.id !== 'frmPosition') return;
                setLoading(form);
            } catch (e) {
            }
        });

        document.body.addEventListener('htmx:afterRequest', function (event) {
            try {
                if (!event.detail || !event.detail.elt) return;
                var form = event.detail.elt.closest ? event.detail.elt.closest('form') : null;
                if (!form || form.id !== 'frmPosition') return;

                var xhr = event.detail.xhr;
                var isRedirect = false;
                try {
                    isRedirect = !!(xhr && (xhr.getResponseHeader('HX-Redirect') || xhr.getResponseHeader('Hx-Redirect')));
                } catch (e) {
                }

                if (isRedirect) {
                    return;
                }

                if (responseTextLooksSuccessful(xhr)) {
                    window.setTimeout(closeModal, 50);
                    return;
                }

                restoreButtons(form);
            } catch (e) {
            }
        });

        document.body.addEventListener('htmx:afterSwap', function (event) {
            try {
                if (!event.detail || !event.detail.elt) return;
                if (event.detail.elt.id !== 'hx_response') return;

                var form = document.getElementById('frmPosition');
                if (!form) return;

                if (responseLooksSuccessful(event.detail.elt)) {
                    window.setTimeout(closeModal, 50);
                    return;
                }

                restoreButtons(form);
            } catch (e) {
            }
        });
    })();
</script>
