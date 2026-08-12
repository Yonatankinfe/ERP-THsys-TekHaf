<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            <style>
                #threshold_list { max-height: 300px; overflow-y: auto; padding-right: 8px; }
                #threshold_list::-webkit-scrollbar { width: 6px; }
                #threshold_list::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
                #threshold_list::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
                #threshold_list::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
            </style>

            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i data-lucide="sliders-horizontal" style="width:22px;height:22px;"></i>
                    </div>
                    <div><h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.addThreshold') ?></h5></div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="Close"></button>
            </div>

            <div id="modal-response"></div>

            <form id="thresholdForm" hx-post="<?= url_to('bsc-threshold-store') ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#saveBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3 align-items-end">
                                <!-- Operator -->
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select id="t_operator" class="form-select rounded-4 shadow-none" onchange="toggleValueFields()">
                                            <option value="between" selected>Between</option>
                                            <option value="<">Less than (&lt;)</option>
                                            <option value="<=">Less or equal (&le;)</option>
                                            <option value=">">Greater than (&gt;)</option>
                                            <option value=">=">Greater or equal (&ge;)</option>
                                            <option value="=">Equal (=)</option>
                                        </select>
                                        <label class="text-muted"><?= lang('Bsc.operator') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Single value (for <, <=, >, >=, =) -->
                                <div class="col-md-8 d-none" id="single-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="t_value" class="form-control rounded-4 shadow-none" placeholder="60">
                                        <label class="text-muted"><?= lang('Bsc.value') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Min value (for between) -->
                                <div class="col-md-4" id="min-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="t_min_value" class="form-control rounded-4 shadow-none" placeholder="60">
                                        <label class="text-muted"><?= lang('Bsc.minValue') ?> *</label>
                                    </div>
                                </div>
                                
                                <!-- Max value (for between) -->
                                <div class="col-md-4" id="max-value-group">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" id="t_max_value" class="form-control rounded-4 shadow-none" placeholder="75">
                                        <label class="text-muted"><?= lang('Bsc.maxValue') ?> *</label>
                                    </div>
                                </div>

                                <!-- Label -->
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="t_label" class="form-control rounded-4 shadow-none" placeholder="Poor">
                                        <label class="text-muted"><?= lang('Bsc.label') ?></label>
                                    </div>
                                </div>
                                <!-- Color -->
                                <div class="col-md-6 d-flex align-items-center gap-2">
                                    <label class="form-label small text-muted mb-0 text-nowrap"><?= lang('Bsc.color') ?>:</label>
                                    <input type="color" id="t_color" class="form-control form-control-color rounded-3 border-0" value="#dc2626" style="width:50px; height:50px;">
                                </div>
                                
                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea id="t_description" class="form-control rounded-4 shadow-none" style="height: 70px" placeholder="Short description..."></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>

                            <div id="form_error" class="alert alert-danger rounded-4 small mt-3 py-2 px-3 d-none border-0"></div>

                            <div class="mt-3 text-end">
                                <button type="button" id="addBtn" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold" onclick="addThreshold()">
                                    <i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addToList') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold text-secondary mb-3 px-1"><?= lang('Bsc.addedThresholds') ?></h6>
                        <div class="accordion" id="threshold_list"></div>
                    </div>
                </div>
                <div id="hidden_inputs"></div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="saveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"><?= lang('Bsc.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();
    let thresholds = [];
    let editIndex = null;

    function toggleValueFields() {
        const operator = document.getElementById('t_operator').value;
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

    function getConditionText(operator, value, minValue, maxValue) {
        switch(operator) {
            case '<':  return '< ' + value;
            case '<=': return '≤ ' + value;
            case '>':  return '> ' + value;
            case '>=': return '≥ ' + value;
            case '=':  return '= ' + value;
            case 'between': return minValue + ' - ' + maxValue;
            default: return '';
        }
    }

    function addThreshold() {
        const operator = document.getElementById('t_operator').value;
        const value = document.getElementById('t_value').value;
        const minValue = document.getElementById('t_min_value').value;
        const maxValue = document.getElementById('t_max_value').value;
        const label = document.getElementById('t_label').value.trim();
        const description = document.getElementById('t_description').value.trim();
        const color = document.getElementById('t_color').value;
        const errorBox = document.getElementById('form_error');

        let valid = true;
        let errorMsg = '';

        if (operator === 'between') {
            if (!minValue || !maxValue) {
                valid = false;
                errorMsg = 'Min and Max values are required for "between" operator.';
            } else if (parseFloat(minValue) >= parseFloat(maxValue)) {
                valid = false;
                errorMsg = 'Min value must be less than Max value.';
            }
        } else {
            if (!value) {
                valid = false;
                errorMsg = 'A value is required for the selected operator.';
            }
        }

        if (!valid) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = "<strong><?= lang('Bsc.oops') ?></strong> " + errorMsg;
            return;
        }
        errorBox.classList.add('d-none');

        const threshold = { operator, value, min_value: minValue, max_value: maxValue, label, description, color };

        if (editIndex !== null) { thresholds[editIndex] = threshold; editIndex = null; }
        else { thresholds.push(threshold); }
        renderThresholds();
        clearInputs();
        updateButton();
        const listContainer = document.getElementById('threshold_list');
        listContainer.scrollTop = listContainer.scrollHeight;
    }

    function renderThresholds() {
        const list = document.getElementById('threshold_list');
        const hidden = document.getElementById('hidden_inputs');
        if (thresholds.length === 0) {
            list.innerHTML = `<div class="text-center p-4 border border-dashed rounded-4 text-muted bg-white"><p class="mb-0"><?= lang('Bsc.noThresholdsAdded') ?></p></div>`;
            hidden.innerHTML = '';
            return;
        }
        list.innerHTML = '';
        hidden.innerHTML = '';
        thresholds.forEach((t, index) => {
            const conditionText = getConditionText(t.operator, t.value, t.min_value, t.max_value);
            const labelText = t.label || conditionText;
            list.innerHTML += `
                <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-white text-dark fw-bold px-4 py-3 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#t-collapse${index}">
                            <span class="me-2" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:${t.color};"></span>
                            ${escapeHtml(labelText)}
                            <span class="badge bg-light text-secondary ms-auto fw-normal rounded-pill px-3 py-2 border">${escapeHtml(conditionText)}</span>
                        </button>
                    </h2>
                    <div id="t-collapse${index}" class="accordion-collapse collapse bg-white border-top" data-bs-parent="#threshold_list">
                        <div class="accordion-body px-4 py-3">
                            <p class="text-secondary mb-3 small">${t.description ? escapeHtml(t.description) : '<em><?= lang('Bsc.noDescription') ?></em>'}</p>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="editThreshold(${index})"><?= lang('Bsc.edit') ?></button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="removeThreshold(${index})"><?= lang('Bsc.delete') ?></button>
                            </div>
                        </div>
                    </div>
                </div>`;
            
            // FIX: Escape the operator value so it doesn't break the HTML tag
            hidden.innerHTML += `
                <input type="hidden" name="thresholds[${index}][operator]" value="${escapeHtml(t.operator)}">
                <input type="hidden" name="thresholds[${index}][value]" value="${escapeHtml(t.value || '')}">
                <input type="hidden" name="thresholds[${index}][min_value]" value="${escapeHtml(t.min_value || '')}">
                <input type="hidden" name="thresholds[${index}][max_value]" value="${escapeHtml(t.max_value || '')}">
                <input type="hidden" name="thresholds[${index}][label]" value="${escapeHtml(t.label)}">
                <input type="hidden" name="thresholds[${index}][description]" value="${escapeHtml(t.description)}">
                <input type="hidden" name="thresholds[${index}][color]" value="${t.color}">`;
        });
        lucide.createIcons();
    }

    function removeThreshold(index) { thresholds.splice(index, 1); renderThresholds(); }

    function editThreshold(index) {
        const t = thresholds[index];
        document.getElementById('t_operator').value = t.operator;
        document.getElementById('t_value').value = t.value || '';
        document.getElementById('t_min_value').value = t.min_value || '';
        document.getElementById('t_max_value').value = t.max_value || '';
        document.getElementById('t_label').value = t.label || '';
        document.getElementById('t_description').value = t.description || '';
        document.getElementById('t_color').value = t.color;
        toggleValueFields();
        editIndex = index;
        updateButton();
        document.querySelector('.modal-body').scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearInputs() {
        document.getElementById('t_operator').value = 'between';
        document.getElementById('t_value').value = '';
        document.getElementById('t_min_value').value = '';
        document.getElementById('t_max_value').value = '';
        document.getElementById('t_label').value = '';
        document.getElementById('t_description').value = '';
        document.getElementById('t_color').value = '#dc2626';
        toggleValueFields();
    }

    function updateButton() {
        const btn = document.getElementById('addBtn');
        if (editIndex !== null) {
            btn.innerHTML = '<?= lang('Bsc.updateItem') ?>';
            btn.classList.replace('btn-outline-primary', 'btn-primary');
        } else {
            btn.innerHTML = '<i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addToList') ?>';
            btn.classList.replace('btn-primary', 'btn-outline-primary');
        }
        lucide.createIcons();
    }

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    document.addEventListener("htmx:beforeRequest", () => { document.getElementById('loading-spinner').style.display = 'inline-block'; });
    document.addEventListener("htmx:afterRequest", () => { document.getElementById('loading-spinner').style.display = 'none'; });
    
    // Run on page load to set correct fields
    document.addEventListener("DOMContentLoaded", function() {
        toggleValueFields();
        renderThresholds();
    });
</script>