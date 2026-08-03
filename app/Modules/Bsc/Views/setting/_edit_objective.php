<?php
/** @var \App\Modules\Bsc\Entities\Objective $objective */
/** @var array $perspectives */
/** @var string $objectivesLink */
?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i data-lucide="target" style="width:24px;height:24px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.edit') ?></h5>
                        <small class="text-muted"><?= esc($objective->name) ?></small>
                    </div>
                </div>
                <button type="button"
                        class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                        onclick="closeModal()"></button>
            </div>

            <div id="modal-response"></div>

            <form id="editObjectiveForm"
                  hx-post="<?= url_to('bsc-objective-update', $objective->id) ?>"
                  hx-target="#modal-response" hx-swap="innerHTML"
                  hx-disabled-elt="#updateObjBtn" hx-indicator="#obj-edit-spinner"
                  onsubmit="return validateEditObjective();">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <!-- Perspective (Tom Select) + Code on the SAME ROW -->
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold text-muted mb-2">
                                        <?= lang('Bsc.perspective') ?> *
                                    </label>
                                    <select name="perspective_id" id="perspective_id"
                                            class="form-select rounded-3" required>
                                        <option value=""><?= lang('Bsc.selectPerspective') ?></option>
                                        <?php foreach ($perspectives as $p): ?>
                                            <option value="<?= esc($p->id) ?>"
                                                <?= $objective->perspective_id == $p->id ? 'selected' : '' ?>
                                                data-weight="<?= esc($p->weight ?? 0) ?>">
                                                <?= esc($p->name) ?> (<?= esc($p->code) ?>) — <?= esc(number_format((float)($p->weight ?? 0), 2)) ?>%
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" id="code" name="code"
                                               class="form-control rounded-3 text-uppercase"
                                               value="<?= esc($objective->code ?? '') ?>"
                                               maxlength="30"
                                               oninput="this.value = this.value.toUpperCase().replace(/\s/g,'')">
                                        <label class="text-muted"><?= lang('Bsc.code') ?></label>
                                    </div>
                                </div>

                                <!-- Objective Name — LONG / full width -->
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" id="name" name="name"
                                               class="form-control rounded-3"
                                               value="<?= esc($objective->name) ?>"
                                               maxlength="150" required>
                                        <label class="text-muted"><?= lang('Bsc.objectiveName') ?> *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" min="0" max="100"
                                               id="weight" name="weight"
                                               class="form-control rounded-3"
                                               value="<?= esc(number_format((float)$objective->weight, 2, '.', '')) ?>"
                                               required oninput="checkEditWeight();">
                                        <label class="text-muted"><?= lang('Bsc.weightPercent') ?> *</label>
                                    </div>
                                    <div id="weight_error" class="text-danger small mt-1 d-none"></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="0"
                                               id="sort_order" name="sort_order"
                                               class="form-control rounded-3"
                                               value="<?= esc($objective->sort_order) ?>">
                                        <label class="text-muted"><?= lang('Bsc.sortOrder') ?></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="description" name="description"
                                                  class="form-control rounded-3"
                                                  style="height:80px"><?= esc($objective->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch"
                                       id="is_active" name="is_active" value="1"
                                       <?= $objective->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label text-muted" for="is_active">
                                    <?= lang('Bsc.active') ?>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="updateObjBtn"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span id="obj-edit-spinner"
                              class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Bsc.update') ?>
                    </button>
                    <button type="button"
                            class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                            onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
    lucide.createIcons();

    let editPerspectiveSelect = null;

    document.addEventListener('DOMContentLoaded', function () {
        const perspEl = document.getElementById('perspective_id');
        if (perspEl && typeof TomSelect !== 'undefined') {
            editPerspectiveSelect = new TomSelect(perspEl, {
                create: false,
                maxItems: 1,
                placeholder: '<?= lang('Bsc.selectPerspective') ?>',
                sortField: { field: 'text', direction: 'asc' },
                render: {
                    option: function (data, escape) {
                        return '<div>' + escape(data.text) + '</div>';
                    }
                },
                onChange: function () { checkEditWeight(); }
            });
        }
        checkEditWeight();
    });

    function getEditPerspectiveWeight() {
        const sel = document.getElementById('perspective_id');
        if (!sel || !sel.options[sel.selectedIndex]) return 0;
        return parseFloat(sel.options[sel.selectedIndex].getAttribute('data-weight') || 0);
    }

    function checkEditWeight() {
        const weightInput = document.getElementById('weight');
        const errorBox    = document.getElementById('weight_error');
        if (!weightInput || !errorBox) return true;

        const w       = parseFloat(weightInput.value || 0);
        const pWeight = getEditPerspectiveWeight();

        if (pWeight > 0 && w > pWeight) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<i data-lucide="alert-triangle" style="width:14px;height:14px;vertical-align:-2px;"></i> ' +
                'Weight (' + w.toFixed(2) + '%) cannot exceed the Perspective weight (' + pWeight.toFixed(2) + '%).';
            lucide.createIcons();
            return false;
        }
        errorBox.classList.add('d-none');
        errorBox.innerHTML = '';
        return true;
    }

    function validateEditObjective() {
        const ok = checkEditWeight();
        if (!ok) {
            document.getElementById('weight_error')
                .scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return ok;
    }

    document.addEventListener('htmx:beforeRequest', function (e) {
        const form = e.target;
        if (form.tagName === 'FORM')
            form.querySelectorAll('input,textarea,select,button').forEach(el => el.disabled = true);
    });
    document.addEventListener('htmx:afterRequest', function (e) {
        const form = e.target;
        if (form.tagName === 'FORM')
            form.querySelectorAll('input,textarea,select,button').forEach(el => el.disabled = false);
    });
</script>