
<?php /** @var array $perspectives */ ?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
            <style>
                .ts-control { border-radius: 0.75rem !important; border-color: #dee2e6 !important; box-shadow: none !important; padding-top: 0.6rem; min-height: 48px; }
                .ts-wrapper.focus .ts-control { border-color: #86b7fe !important; box-shadow: 0 0 0 .25rem rgba(13,110,253,.25) !important; }
                
                /* Fix modal layout to prevent footer from hiding */
                #objectiveForm { display: flex; flex-direction: column; flex-grow: 1; min-height: 0; overflow: hidden; }
                #objectiveForm .modal-body { overflow-y: auto; min-height: 0; flex-grow: 1; }
                
                #objective_list { max-height: 40vh; overflow-y: auto; padding-right:8px; }
                #objective_list::-webkit-scrollbar { width:6px; }
                #objective_list::-webkit-scrollbar-track { background:#f1f1f1; border-radius:10px; }
                #objective_list::-webkit-scrollbar-thumb { background:#c1c1c1; border-radius:10px; }
                #objective_list::-webkit-scrollbar-thumb:hover { background:#a8a8a8; }
            </style>

            <div class="modal-header border-0 px-4 pt-4 pb-2 flex-shrink-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;">
                        <i data-lucide="target" style="width:24px;height:24px;"></i>
                    </div>
                    <div><h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.addObjective') ?> </h5></div>
                </div>
                <button type="button"
                        class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                        onclick="closeModal()" aria-label="Close"></button>
            </div>

            <div id="modal-response" class="flex-shrink-0"></div>

            <form id="objectiveForm"
                  hx-post="<?= url_to('bsc-objective-store') ?>"
                  hx-target="#modal-response" hx-swap="innerHTML"
                  hx-disabled-elt="#saveObjBtn" hx-indicator="#obj-loading-spinner"
                  onsubmit="return validateSubmit();">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="row g-3">
                                    <div class="col-md-8">
                                        <label class="form-label small text-muted mb-1" for="o_perspective">
                                            <?= lang('Bsc.perspective') ?> *
                                        </label>

                                        <select
                                            id="o_perspective"
                                            class="form-select"
                                            >

                                            <option value=""><?= lang('Bsc.selectPerspective') ?></option>

                                            <?php foreach ($perspectives as $p): ?>
                                                <option
                                                    value="<?= esc($p->id) ?>"
                                                    data-weight="<?= esc($p->weight ?? 0) ?>"
                                                    data-color="<?= esc($p->color ?? '#4f46e5') ?>"
                                                    data-icon="<?= esc($p->icon ?? 'layers') ?>">

                                                    <?= esc($p->name) ?>
                                                    (<?= esc($p->code) ?>)
                                                    — <?= esc(number_format((float)($p->weight ?? 0), 2)) ?>%

                                                </option>
                                            <?php endforeach; ?>

                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1" for="o_code">
                                            <?= lang('Bsc.code') ?>
                                        </label>

                                        <input
                                            type="text"
                                            id="o_code"
                                            class="form-control rounded-3 text-uppercase"
                                            placeholder="REV"
                                            maxlength="30"
                                            oninput="this.value=this.value.toUpperCase().replace(/\s/g,'')">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <input type="text" id="o_name" class="form-control rounded-3"
                                               placeholder="Increase revenue">
                                        <label class="text-muted"><?= lang('Bsc.objectiveName') ?> *</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" min="0" max="100" id="o_weight"
                                               class="form-control rounded-3"
                                               placeholder="25.00" value="25.00"
                                               oninput="checkAddWeight();">
                                        <label class="text-muted"><?= lang('Bsc.weightPercent') ?> *</label>
                                    </div>
                                    <div id="o_weight_error" class="text-danger small mt-1 d-none"></div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <textarea id="o_description" class="form-control rounded-3"
                                                  style="height:48px" placeholder="Short description..."></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-12 d-flex align-items-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                               id="o_is_active" checked>
                                        <label class="form-check-label text-muted" for="o_is_active">
                                            <?= lang('Bsc.active') ?>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div id="obj_form_error"
                                 class="alert alert-danger rounded-3 small mt-3 py-2 px-3 d-none border-0"></div>

                            <div class="mt-3 text-end">
                                <button type="button" id="addObjBtn"
                                        class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold"
                                        onclick="addObjective()">
                                    <i data-lucide="plus" class="icon-sm me-1"></i>
                                    <?= lang('Bsc.addToList') ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h6 class="fw-bold text-secondary mb-3 px-1"><?= lang('Bsc.addedObjectives') ?></h6>
                        <div class="accordion" id="objective_list"></div>
                    </div>
                </div>

                <div id="obj_hidden_inputs"></div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2 flex-shrink-0">
                    <button type="submit" id="saveObjBtn"
                            class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <?= lang('Bsc.save') ?>
                    </button>
                    <button type="button"
                            class="btn btn-light rounded-pill px-4 py-2"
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

    let objectives = [];
    let editIndex  = null;

    const tsPerspective = new TomSelect('#o_perspective', {
        create: false,
        placeholder: '<?= lang('Bsc.selectPerspective') ?>',
        allowEmptyOption: true,
        maxItems: 1,
        plugins: ['clear_button'],
        onChange: function () { checkAddWeight(); }
    });

    const perspectives = [
        <?php foreach ($perspectives as $p): ?>
        {
            id: <?= (int)$p->id ?>,
            name: '<?= esc(addslashes($p->name)) ?>',
            code: '<?= esc(addslashes($p->code)) ?>',
            color: '<?= esc($p->color ?? '#4f46e5') ?>',
            icon: '<?= esc($p->icon ?? 'layers') ?>',
            weight: <?= (float)($p->weight ?? 0) ?>
        },
        <?php endforeach; ?>
    ];

    function getPerspective(id) {
        return perspectives.find(p => p.id == id);
    }

    function getSelectedPerspectiveWeight() {
        const sel = document.getElementById('o_perspective');
        if (!sel || !sel.options[sel.selectedIndex]) return 0;
        return parseFloat(sel.options[sel.selectedIndex].getAttribute('data-weight') || 0);
    }

    function checkAddWeight() {
        const weightInput = document.getElementById('o_weight');
        const errorBox    = document.getElementById('o_weight_error');
        if (!weightInput || !errorBox) return true;

        const w       = parseFloat(weightInput.value || 0);
        const pWeight = getSelectedPerspectiveWeight();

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

    function addObjective() {
        const perspectiveId = document.getElementById('o_perspective').value;
        const name          = document.getElementById('o_name').value.trim();
        const code          = document.getElementById('o_code').value.trim().toUpperCase();
        const weight        = document.getElementById('o_weight').value;
        const description   = document.getElementById('o_description').value.trim();
        const is_active     = document.getElementById('o_is_active').checked ? 1 : 0;
        const errorBox      = document.getElementById('obj_form_error');

        if (!perspectiveId || !name || !weight) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<strong><?= lang('Bsc.oops') ?></strong> Perspective, Name, and Weight are required.';
            return;
        }

        if (!checkAddWeight()) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = '<strong><?= lang('Bsc.oops') ?></strong> Please fix the weight error before adding.';
            return;
        }
        errorBox.classList.add('d-none');

        const objective = { perspective_id: perspectiveId, name, code, weight, description, is_active };

        if (editIndex !== null) {
            objectives[editIndex] = objective;
            editIndex = null;
        } else {
            objectives.push(objective);
        }

        renderObjectives();
        clearObjInputs();
        updateObjButton();

        const listContainer = document.getElementById('objective_list');
        listContainer.scrollTop = listContainer.scrollHeight;
    }

    function renderObjectives() {
        const list  = document.getElementById('objective_list');
        const hidden = document.getElementById('obj_hidden_inputs');

        if (objectives.length === 0) {
            list.innerHTML = `<div class="text-center p-4 border border-dashed rounded-4 text-muted bg-white">
                <p class="mb-0"><?= lang('Bsc.noObjectivesAdded') ?></p></div>`;
            hidden.innerHTML = '';
            return;
        }

        list.innerHTML  = '';
        hidden.innerHTML = '';

        objectives.forEach((o, index) => {
            const p     = getPerspective(o.perspective_id);
            const pColor = p ? p.color   : '#4f46e5';
            const pName  = p ? p.name    : 'Unknown';
            const pCode  = p ? p.code    : '';
            const pWeight= p ? p.weight  : 0;

            list.innerHTML += `
                <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-white text-dark fw-bold px-4 py-3 shadow-none"
                                type="button" data-bs-toggle="collapse"
                                data-bs-target="#o-collapse${index}">
                            <span class="me-2" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:${pColor};"></span>
                            ${escapeHtml(o.name)}
                            <span class="badge bg-light text-secondary ms-auto fw-normal rounded-pill px-3 py-2 border">
                                ${escapeHtml(pName)} ${pCode ? '(' + escapeHtml(pCode) + ')' : ''} — ${o.weight}% / ${pWeight.toFixed(2)}%
                            </span>
                        </button>
                    </h2>
                    <div id="o-collapse${index}"
                         class="accordion-collapse collapse bg-white border-top"
                         data-bs-parent="#objective_list">
                        <div class="accordion-body px-4 py-3">
                            <p class="text-secondary mb-3 small">
                                ${o.description ? escapeHtml(o.description) : '<em><?= lang('Bsc.noDescription') ?></em>'}
                            </p>
                            <div class="d-flex gap-2">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                        onclick="editObjective(${index})">
                                    <?= lang('Bsc.edit') ?>
                                </button>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                        onclick="removeObjective(${index})">
                                    <?= lang('Bsc.delete') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;

            hidden.innerHTML += `
                <input type="hidden" name="objectives[${index}][perspective_id]" value="${o.perspective_id}">
                <input type="hidden" name="objectives[${index}][name]" value="${escapeHtml(o.name)}">
                <input type="hidden" name="objectives[${index}][code]" value="${escapeHtml(o.code)}">
                <input type="hidden" name="objectives[${index}][weight]" value="${o.weight}">
                <input type="hidden" name="objectives[${index}][description]" value="${escapeHtml(o.description)}">
                <input type="hidden" name="objectives[${index}][is_active]" value="${o.is_active}">`;
        });

        lucide.createIcons();
    }

    function removeObjective(index) {
        objectives.splice(index, 1);
        renderObjectives();
    }

    function editObjective(index) {
        const o = objectives[index];
        tsPerspective.setValue(o.perspective_id);
        document.getElementById('o_name').value        = o.name;
        document.getElementById('o_code').value        = o.code;
        document.getElementById('o_weight').value      = o.weight;
        document.getElementById('o_description').value = o.description;
        document.getElementById('o_is_active').checked = o.is_active == 1;
        editIndex = index;
        updateObjButton();
        checkAddWeight();
        document.querySelector('.modal-body').scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearObjInputs() {
        tsPerspective.clear();
        document.getElementById('o_name').value        = '';
        document.getElementById('o_code').value        = '';
        document.getElementById('o_weight').value      = '25.00';
        document.getElementById('o_description').value = '';
        document.getElementById('o_is_active').checked = true;
        checkAddWeight();
    }

    function updateObjButton() {
        const btn = document.getElementById('addObjBtn');
        if (editIndex !== null) {
            btn.innerHTML = '<?= lang('Bsc.updateItem') ?>';
            btn.classList.replace('btn-outline-primary', 'btn-primary');
        } else {
            btn.innerHTML = '<?= lang('Bsc.addToList') ?>';
            btn.classList.replace('btn-primary', 'btn-outline-primary');
        }
        lucide.createIcons();
    }

    function validateSubmit() {
        if (objectives.length === 0) {
            const errorBox = document.getElementById('obj_form_error');
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = 'Please add at least one objective to the list before saving.';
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
        document.getElementById('obj-loading-spinner').style.display = 'inline-block';
        tsPerspective.disable();
    });
    document.addEventListener('htmx:afterRequest', () => {
        document.getElementById('obj-loading-spinner').style.display = 'none';
        tsPerspective.enable();
    });


        // HTMX Listeners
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
</script>
