<?php
    $color      = $threshold->color ?: '#6b7280';
    $operator   = $threshold->operator;
    $compValue  = $threshold->comparisonValue();
    $condText   = $threshold->conditionText();
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i data-lucide="sliders-horizontal" style="width:24px;height:24px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.editThreshold') ?><?= esc($threshold->label ?: $condText) ?></h5>
                        <small class="text-muted"><?= esc($condText) ?></small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form id="editThresholdForm" hx-post="<?= url_to('bsc-threshold-update', $threshold->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#updateBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select id="operator" name="operator" class="form-select rounded-3" onchange="toggleValueFields()">
                                            <option value="between" <?= $operator === 'between' ? 'selected' : '' ?>>Between</option>
                                            <option value="<" <?= $operator === '<' ? 'selected' : '' ?>>Less than (&lt;)</option>
                                            <option value="<=" <?= $operator === '<=' ? 'selected' : '' ?>>Less or equal (&le;)</option>
                                            <option value=">" <?= $operator === '>' ? 'selected' : '' ?>>Greater than (&gt;)</option>
                                            <option value=">=" <?= $operator === '>=' ? 'selected' : '' ?>>Greater or equal (&ge;)</option>
                                            <option value="=" <?= $operator === '=' ? 'selected' : '' ?>>Equal (=)</option>
                                        </select>
                                        <label class="text-muted"><?= lang('Bsc.operator') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Single value -->
                                <div class="col-md-8 d-none" id="single-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="value" name="value" class="form-control rounded-3" value="<?= $compValue !== null ? esc($compValue) : '' ?>">
                                        <label class="text-muted"><?= lang('Bsc.value') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Between min -->
                                <div class="col-md-4" id="min-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="min_value" name="min_value" class="form-control rounded-3" value="<?= $threshold->min_value !== null ? esc($threshold->min_value) : '' ?>">
                                        <label class="text-muted"><?= lang('Bsc.minValue') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Between max -->
                                <div class="col-md-4" id="max-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="max_value" name="max_value" class="form-control rounded-3" value="<?= $threshold->max_value !== null ? esc($threshold->max_value) : '' ?>">
                                        <label class="text-muted"><?= lang('Bsc.maxValue') ?> *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="label" name="label" class="form-control rounded-3" value="<?= esc($threshold->label ?? '') ?>" maxlength="50">
                                        <label class="text-muted"><?= lang('Bsc.label') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center gap-2">
                                    <label class="form-label small text-muted mb-0 text-nowrap"><?= lang('Bsc.color') ?>:</label>
                                    <input type="color" id="p_color" class="form-control form-control-color rounded-3 border-0" value="<?= esc($color) ?>" style="width:50px; height:50px;">
                                    <input type="hidden" name="color" id="color" value="<?= esc($color) ?>">
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea id="description" name="description" class="form-control rounded-3" style="height:80px"><?= esc($threshold->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="0" id="sort_order" name="sort_order" class="form-control rounded-3" value="<?= esc($threshold->sort_order) ?>">
                                        <label class="text-muted"><?= lang('Bsc.sortOrder') ?></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="updateBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"><?= lang('Bsc.update') ?></button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();

    function toggleValueFields() {
        const operator = document.getElementById('operator').value;
        const singleGroup = document.getElementById('single-value-group');
        const minGroup = document.getElementById('min-value-group');
        const maxGroup = document.getElementById('max-value-group');
        if (operator === 'between') {
            singleGroup.classList.add('d-none');
            minGroup.classList.remove('d-none');
            maxGroup.classList.remove('d-none');
        } else {
            singleGroup.classList.remove('d-none');
            minGroup.classList.add('d-none');
            maxGroup.classList.add('d-none');
        }
    }

    // Sync color picker
    const pColorInput = document.getElementById('p_color');
    const hiddenColorInput = document.getElementById('color');
    if (pColorInput && hiddenColorInput) {
        pColorInput.addEventListener('input', function() { hiddenColorInput.value = this.value; });
    }

    // HTMX listeners
    document.addEventListener("htmx:beforeRequest", function (e) {
        const form = e.target;
        if (form.tagName === "FORM") form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
    });
    document.addEventListener("htmx:afterRequest", function (e) {
        const form = e.target;
        if (form.tagName === "FORM") form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    });
    document.addEventListener("htmx:responseError", function (e) {
        const form = e.target;
        if (form.tagName === "FORM") form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        alert("An error occurred: " + e.detail.xhr.statusText);
    });

    // Run on page load to set correct fields
    document.addEventListener("DOMContentLoaded", toggleValueFields);
</script>