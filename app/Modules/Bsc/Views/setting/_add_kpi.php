<?php
/** @var array $groupedObjectives */
/** @var string|null $objectiveId */
/** @var array $units name => label (from bsc_units) */
/** @var array $formulas id => name (from bsc_formulas) */
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
            <style>
                .ts-control { border-radius: 0.75rem !important; border-color: #dee2e6 !important; box-shadow: none !important; padding-top: 0.6rem; min-height: 48px; }
                .ts-wrapper.focus .ts-control { border-color: #86b7fe !important; box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important; }

                /* Fix modal layout to prevent footer from hiding */
                #kpiForm { display: flex; flex-direction: column; flex-grow: 1; min-height: 0; overflow: hidden; }
                #kpiForm .modal-body { overflow-y: auto; min-height: 0; flex-grow: 1; }

                #kpi_list { max-height: 40vh; overflow-y: auto; padding-right:8px; }
                #kpi_list::-webkit-scrollbar { width:6px; }
                #kpi_list::-webkit-scrollbar-track { background:#f1f1f1; border-radius:10px; }
                #kpi_list::-webkit-scrollbar-thumb { background:#c1c1c1; border-radius:10px; }
                #kpi_list::-webkit-scrollbar-thumb:hover { background:#a8a8a8; }
            </style>

            <div class="modal-header border-0 px-4 pt-4 pb-2 flex-shrink-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                        <i data-lucide="plus-circle" style="width:24px;height:24px;"></i>
                    </div>
                    <div><h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.addKPI') ?></h5></div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="Close"></button>
            </div>

            <div id="modal-response" class="flex-shrink-0"></div>

            <form id="kpiForm"
                  hx-post="<?= url_to('bsc-kpi-store') ?>"
                  hx-target="#modal-response" hx-swap="innerHTML"
                  hx-disabled-elt="#saveKpiBtn" hx-indicator="#kpi-loading-spinner"
                  onsubmit="return validateSubmit();">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label small text-muted mb-1" for="k_objective_id">
                                            <?= lang('Bsc.objective') ?> *
                                        </label>

                                        <select id="k_objective_id" class="form-select">
                                            <option value=""><?= lang('Bsc.selectObjective') ?></option>

                                            <?php foreach ($groupedObjectives as $group): ?>
                                                <optgroup label="<?= esc($group['perspective_name']) ?>">
                                                    <?php foreach ($group['objectives'] as $obj): ?>
                                                        <option
                                                            value="<?= esc($obj->id) ?>"
                                                            <?= ($objectiveId ?? '') == $obj->id ? 'selected' : '' ?>
                                                            data-weight="<?= esc($obj->weight ?? 0) ?>"
                                                            data-used="<?= esc($obj->used_weight ?? 0) ?>">

                                                            <?= esc($obj->name) ?>
                                                            — <?= esc(number_format((float)$obj->weight, 2)) ?>%
                                                            (used <?= esc(number_format((float)($obj->used_weight ?? 0), 2)) ?>%)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </optgroup>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1" for="k_code">
                                            <?= lang('Bsc.kpiCode') ?>
                                        </label>

                                        <input type="text" id="k_code" class="form-control rounded-3 text-uppercase"
                                               placeholder="" maxlength="30"
                                               oninput="this.value=this.value.toUpperCase().replace(/\s/g,'')">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" id="k_name" class="form-control rounded-3" placeholder="<?= lang('Bsc.kpiName') ?>">
                                        <label class="text-muted" for="k_name"><?= lang('Bsc.kpiName') ?> *</label>
                                    </div>
                                </div>

                                <!-- Unit — dynamic, from bsc_units (Settings → Units & Formulas) -->
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1" for="k_unit"><?= lang('Bsc.unit') ?> *</label>
                                    <select id="k_unit">
                                        <option value=""><?= lang('Bsc.selectUnit') ?></option>
                                        <?php foreach ($units as $key => $label): ?>
                                            <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1" for="k_polarity"><?= lang('Bsc.polarity') ?> *</label>
                                    <select id="k_polarity" class="form-select rounded-3 shadow-none">
                                        <option value="higher_better"><?= lang('Bsc.higherBetter') ?></option>
                                        <option value="lower_better"><?= lang('Bsc.lowerBetter') ?></option>
                                    </select>
                                </div>

                                <!-- Formula — dynamic, from bsc_formulas -->
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1" for="k_formula_id"><?= lang('Bsc.formula') ?></label>
                                    <select id="k_formula_id" class="form-select rounded-3 shadow-none">
                                        <option value=""><?= lang('Bsc.noFormula') ?: 'No formula' ?></option>
                                        <?php foreach ($formulas as $fid => $fname): ?>
                                            <option value="<?= esc($fid) ?>"><?= esc($fname) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1" for="k_frequency">
                                        <?= lang('Bsc.frequency') ?> *
                                    </label>
                                    <select id="k_frequency" class="form-select rounded-3 shadow-none">
                                        <option value="daily"><?= lang('Bsc.daily') ?></option>
                                        <option value="weekly"><?= lang('Bsc.weekly') ?></option>
                                        <option value="monthly" selected><?= lang('Bsc.monthly') ?></option>
                                        <option value="quarterly"><?= lang('Bsc.quarterly') ?></option>
                                        <option value="yearly"><?= lang('Bsc.yearly') ?></option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <div>
                                        <label class="form-label small text-muted"><?= lang('Bsc.weightPercent') ?> *</label>
                                        <input type="number" step="0.01" min="0" max="100" id="k_weight"
                                               class="form-control rounded-3"
                                               placeholder="25.00" value="25.00"
                                               oninput="checkKpiWeight();">
                                    </div>
                                    <!-- previously missing — checkKpiWeight() writes here -->
                                    <div id="kpi_weight_error" class="text-danger small mt-1 d-none"></div>
                                </div>

                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="k_is_active" checked>
                                        <label class="form-check-label text-muted" for="k_is_active"><?= lang('Bsc.active') ?></label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="k_description" class="form-control rounded-3" style="height:80px" placeholder="<?= lang('Bsc.kpiDescription') ?>"></textarea>
                                        <label class="text-muted" for="k_description"><?= lang('Bsc.kpiDescription') ?></label>
                                    </div>
                                </div>
                            </div>

                            <div id="kpi_form_error" class="alert alert-danger rounded-3 small mt-3 py-2 px-3 d-none border-0"></div>

                            <div class="mt-3 text-end">
                                <button type="button" id="addKpiBtn"
                                        class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                                        onclick="addKpiToList()">
                                    <i data-lucide="plus" class="icon-sm me-1"></i>
                                    <?= lang('Bsc.addToList') ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h6 class="fw-bold text-secondary mb-3 px-1"><?= lang('Bsc.addedKpis') ?></h6>
                        <div class="accordion" id="kpi_list"></div>
                    </div>
                </div>

                <div id="kpi_hidden_inputs"></div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2 flex-shrink-0">
                    <button type="submit" id="saveKpiBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <?= lang('Bsc.save') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    let kpis = [];
    let editIndex = null;

    const tsObjective = new TomSelect('#k_objective_id', {
        create: false,
        placeholder: '<?= lang('Bsc.selectObjective') ?>',
        allowEmptyOption: true,
        maxItems: 1,
        plugins: ['clear_button'],
        optgroupField: 'optgroup',
        onChange: function () { checkKpiWeight(); }
    });

    // Units are defined centrally (Settings → Units & Formulas) — no free-typing
    const tsUnit = new TomSelect('#k_unit', {
        create: false,
        placeholder: '<?= lang('Bsc.selectUnit') ?>',
        allowEmptyOption: true,
        maxItems: 1,
        plugins: ['clear_button']
    });

    const objectives = [
        <?php foreach ($groupedObjectives as $group): ?>
            <?php foreach ($group['objectives'] as $obj): ?>
            {
                id: <?= (int)$obj->id ?>,
                name: '<?= esc(addslashes($obj->name)) ?>',
                weight: <?= (float)($obj->weight ?? 0) ?>,
                used: <?= (float)($obj->used_weight ?? 0) ?>
            },
            <?php endforeach; ?>
        <?php endforeach; ?>
    ];

    const formulaNames = {
        <?php foreach ($formulas as $fid => $fname): ?>
        '<?= (int) $fid ?>': '<?= esc(addslashes($fname)) ?>',
        <?php endforeach; ?>
    };

    function getObjective(id) {
        return objectives.find(o => o.id == id);
    }

    function getSelectedObjectiveData() {
        const sel = document.getElementById('k_objective_id');
        if (!sel || !sel.options[sel.selectedIndex]) return null;
        const opt = sel.options[sel.selectedIndex];
        return {
            id: parseFloat(opt.value || 0),
            weight: parseFloat(opt.getAttribute('data-weight') || 0),
            used:   parseFloat(opt.getAttribute('data-used')   || 0)
        };
    }

    function checkKpiWeight() {
        const weightInput = document.getElementById('k_weight');
        const errorBox    = document.getElementById('kpi_weight_error');
        if (!weightInput || !errorBox) return true;

        const data = getSelectedObjectiveData();
        if (!data) { errorBox.classList.add('d-none'); return true; }

        const w = parseFloat(weightInput.value || 0);

        // Sum weights of other KPIs in the list for this same objective
        let listWeight = 0;
        kpis.forEach((k, i) => {
            if (k.objective_id == data.id && i !== editIndex) {
                listWeight += parseFloat(k.weight || 0);
            }
        });

        const total = data.used + listWeight + w;

        if (data.weight > 0 && total > data.weight) {
            errorBox.classList.remove('d-none');

            const langStr = '<?= str_replace("'", "\\'", lang('Bsc.kpiWeightExceeds')) ?>';
            const msg = langStr
                .replace('{w}', w.toFixed(2))
                .replace('{used}', data.used.toFixed(2))
                .replace('{list}', listWeight.toFixed(2))
                .replace('{total}', total.toFixed(2))
                .replace('{objWeight}', data.weight.toFixed(2));

            errorBox.innerHTML = '<i data-lucide="alert-triangle" style="width:14px;height:14px;vertical-align:-2px;"></i> ' + msg;
            lucide.createIcons();
            return false;
        }
        errorBox.classList.add('d-none');
        errorBox.innerHTML = '';
        return true;
    }

    function addKpiToList() {
        const objData = getSelectedObjectiveData();
        const objective_id = document.getElementById('k_objective_id').value;
        const name        = document.getElementById('k_name').value.trim();
        const code        = document.getElementById('k_code').value.trim().toUpperCase();
        const unit        = document.getElementById('k_unit').value;
        const formula_id  = document.getElementById('k_formula_id').value;
        const polarity    = document.getElementById('k_polarity').value;
        const frequency   = document.getElementById('k_frequency').value;
        const weight      = document.getElementById('k_weight').value;
        const description = document.getElementById('k_description').value.trim();
        const is_active   = document.getElementById('k_is_active').checked ? 1 : 0;
        const errorBox    = document.getElementById('kpi_form_error');

        if (!objective_id || !name || !weight || !unit) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<strong><?= lang('Bsc.oops') ?></strong> <?= lang('Bsc.kpiRequiredFields') ?>';
            return;
        }

        if (!checkKpiWeight()) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<strong><?= lang('Bsc.oops') ?></strong> <?= lang('Bsc.fixWeightError') ?>';
            return;
        }
        errorBox.classList.add('d-none');

        const kpi = { objective_id, name, code, unit, formula_id, polarity, frequency, weight, description, is_active };

        if (editIndex !== null) {
            kpis[editIndex] = kpi;
            editIndex = null;
        } else {
            kpis.push(kpi);
        }

        renderKpis();
        clearKpiInputs();
        updateKpiButton();

        const listContainer = document.getElementById('kpi_list');
        listContainer.scrollTop = listContainer.scrollHeight;
    }

    function renderKpis() {
        const list   = document.getElementById('kpi_list');
        const hidden = document.getElementById('kpi_hidden_inputs');

        if (kpis.length === 0) {
            list.innerHTML = `<div class="text-center p-4 border border-dashed rounded-4 text-muted bg-white">
                <p class="mb-0"><?= lang('Bsc.noKpisAdded') ?></p></div>`;
            hidden.innerHTML = '';
            return;
        }

        list.innerHTML   = '';
        hidden.innerHTML = '';

        kpis.forEach((k, index) => {
            const o = getObjective(k.objective_id);
            const oName = o ? o.name : '<?= lang('Bsc.unknown') ?>';
            const fName = k.formula_id ? (formulaNames[k.formula_id] || '—') : '—';

            list.innerHTML += `
                <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-white text-dark fw-bold px-4 py-3 shadow-none"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#k-collapse${index}">
                            <i data-lucide="git-branch" class="icon-sm me-2 text-primary"></i>
                            ${escapeHtml(k.name)}
                            <span class="badge bg-light text-secondary ms-auto fw-normal rounded-pill px-3 py-2 border">
                                ${escapeHtml(oName)} — ${k.weight}%
                            </span>
                        </button>
                    </h2>
                    <div id="k-collapse${index}"
                         class="accordion-collapse collapse bg-white border-top"
                         data-bs-parent="#kpi_list">
                        <div class="accordion-body px-4 py-3">
                            <p class="text-secondary mb-2 small">
                                <strong><?= lang('Bsc.code') ?>:</strong> ${k.code ? escapeHtml(k.code) : 'N/A'} |
                                <strong><?= lang('Bsc.unit') ?>:</strong> ${escapeHtml(k.unit)} |
                                <strong><?= lang('Bsc.formula') ?>:</strong> ${escapeHtml(fName)} |
                                <strong><?= lang('Bsc.polarity') ?>:</strong> ${escapeHtml(k.polarity)} |
                                <strong><?= lang('Bsc.frequency') ?>:</strong> ${escapeHtml(k.frequency)}
                            </p>
                            <p class="text-secondary mb-3 small">
                                ${k.description ? escapeHtml(k.description) : '<em><?= lang('Bsc.listKpisNoDescription') ?></em>'}
                            </p>
                            <div class="d-flex gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                        onclick="editKpi(${index})">
                                    <?= lang('Bsc.edit') ?>
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                        onclick="removeKpi(${index})">
                                    <?= lang('Bsc.delete') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;

            hidden.innerHTML += `
                <input type="hidden" name="kpis[${index}][objective_id]" value="${k.objective_id}">
                <input type="hidden" name="kpis[${index}][name]" value="${escapeHtml(k.name)}">
                <input type="hidden" name="kpis[${index}][code]" value="${escapeHtml(k.code)}">
                <input type="hidden" name="kpis[${index}][unit]" value="${escapeHtml(k.unit)}">
                <input type="hidden" name="kpis[${index}][formula_id]" value="${k.formula_id || ''}">
                <input type="hidden" name="kpis[${index}][polarity]" value="${escapeHtml(k.polarity)}">
                <input type="hidden" name="kpis[${index}][frequency]" value="${escapeHtml(k.frequency)}">
                <input type="hidden" name="kpis[${index}][weight]" value="${k.weight}">
                <input type="hidden" name="kpis[${index}][description]" value="${escapeHtml(k.description)}">
                <input type="hidden" name="kpis[${index}][is_active]" value="${k.is_active}">`;
        });

        lucide.createIcons();
    }

    function removeKpi(index) {
        kpis.splice(index, 1);
        renderKpis();
    }

    function editKpi(index) {
        const k = kpis[index];
        tsObjective.setValue(k.objective_id);
        tsUnit.setValue(k.unit);
        document.getElementById('k_formula_id').value = k.formula_id || '';
        document.getElementById('k_name').value        = k.name;
        document.getElementById('k_code').value        = k.code;
        document.getElementById('k_polarity').value    = k.polarity;
        document.getElementById('k_frequency').value   = k.frequency;
        document.getElementById('k_weight').value      = k.weight;
        document.getElementById('k_description').value = k.description;
        document.getElementById('k_is_active').checked = k.is_active == 1;
        editIndex = index;
        updateKpiButton();
        checkKpiWeight();
        document.querySelector('.modal-body').scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearKpiInputs() {
        tsObjective.clear();
        tsUnit.clear();
        document.getElementById('k_formula_id').value  = '';
        document.getElementById('k_name').value        = '';
        document.getElementById('k_code').value        = '';
        document.getElementById('k_polarity').value    = 'higher_better';
        document.getElementById('k_frequency').value   = 'monthly';
        document.getElementById('k_weight').value      = '25.00';
        document.getElementById('k_description').value = '';
        document.getElementById('k_is_active').checked = true;
        checkKpiWeight();
    }

    function updateKpiButton() {
        const btn = document.getElementById('addKpiBtn');
        if (editIndex !== null) {
            btn.innerHTML = ' <?= lang('Bsc.edit') ?>';
            btn.classList.replace('btn-outline-primary', 'btn-primary');
        } else {
            btn.innerHTML = '<i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addToList') ?>';
            btn.classList.replace('btn-primary', 'btn-outline-primary');
        }
        lucide.createIcons();
    }

    function validateSubmit() {
        if (kpis.length === 0) {
            const errorBox = document.getElementById('kpi_form_error');
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<?= lang('Bsc.addKpiToListError') ?>';
            return false;
        }
        return true;
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    document.addEventListener('htmx:beforeRequest', () => {
        document.getElementById('kpi-loading-spinner').style.display = 'inline-block';
        tsObjective.disable();
        tsUnit.disable();
    });
    document.addEventListener('htmx:afterRequest', () => {
        document.getElementById('kpi-loading-spinner').style.display = 'none';
        tsObjective.enable();
        tsUnit.enable();
    });
</script>