<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            <style>
                #perspective_list { max-height: 300px; overflow-y: auto; padding-right: 8px; }
                #perspective_list::-webkit-scrollbar { width: 6px; }
                #perspective_list::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
                #perspective_list::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
                #perspective_list::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
            </style>

            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                        <i data-lucide="layers"></i>
                    </div>
                    <div><h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.add') ?></h5></div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="Close"></button>
            </div>

            <div id="modal-response"></div>

            <form id="perspectiveForm" hx-post="<?= url_to('bsc-perspective-store') ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#saveBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="p_name" class="form-control rounded-4 shadow-none" placeholder="Financial">
                                        <label class="text-muted"><?= lang('Bsc.perspectiveName') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-floating">
                                        <input type="text" id="p_code" class="form-control rounded-4 shadow-none text-uppercase" placeholder="FIN" oninput="this.value = this.value.toUpperCase().replace(/\s/g,'')">
                                        <label class="text-muted"><?= lang('Bsc.code') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" min="0" max="100" id="p_weight" class="form-control rounded-4 shadow-none" placeholder="25.00" value="25.00">
                                        <label class="text-muted"><?= lang('Bsc.weightPercent') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                     <label class="form-label small text-muted mb-1"><?= lang('Bsc.colorIcon') ?></label>
                                     <div class="d-flex gap-2 align-items-center">
                                        <input type="color" id="p_color" class="form-control form-control-color rounded-3 border-0" value="#4f46e5" style="width:50px; height:50px;">
                                        <select id="p_icon" class="form-select rounded-4 shadow-none">
                                            <option value="layers">Layers</option>
                                            <option value="dollar-sign">Finance</option>
                                            <option value="users">Customer</option>
                                            <option value="settings">Process</option>
                                            <option value="graduation-cap">Learning</option>
                                            <option value="target">Target</option>
                                            <option value="trending-up">Trending</option>
                                            <option value="pie-chart">Pie Chart</option>
                                        </select>
                                     </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-check form-switch mt-3">
                                        <input class="form-check-input" type="checkbox" role="switch" id="p_is_active" checked>
                                        <label class="form-check-label text-muted" for="p_is_active"><?= lang('Bsc.active') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea id="p_description" class="form-control rounded-4 shadow-none" style="height: 70px" placeholder="Short description..."></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>

                            <div id="form_error" class="alert alert-danger rounded-4 small mt-3 py-2 px-3 d-none border-0"></div>

                            <div class="mt-3 text-end">
                                <button type="button" id="addBtn" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold" onclick="addPerspective()">
                                    <i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.add') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h6 class="fw-bold text-secondary mb-3 px-1"><?= lang('Bsc.addedPerspectives') ?></h6>
                        <div class="accordion" id="perspective_list"></div>
                    </div>
                </div>
                <div id="hidden_inputs"></div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="saveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"><?= lang('Bsc.save') ?></button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();
    let perspectives = [];
    let editIndex = null;

    function addPerspective() {
        const name = document.getElementById('p_name').value.trim();
        const code = document.getElementById('p_code').value.trim().toUpperCase();
        const weight = document.getElementById('p_weight').value;
        const description = document.getElementById('p_description').value.trim();
        const color = document.getElementById('p_color').value;
        const icon = document.getElementById('p_icon').value;
        const is_active = document.getElementById('p_is_active').checked ? 1 : 0;
        const errorBox = document.getElementById('form_error');

        if (!name || !code || !weight) {
            errorBox.classList.remove('d-none');
            errorBox.innerHTML = "<strong><?= lang('Bsc.oops') ?></strong> <?= lang('Bsc.requiredFields') ?>";
            return;
        }
        errorBox.classList.add('d-none');
        const perspective = { name, code, weight, description, color, icon, is_active };
        if (editIndex !== null) { perspectives[editIndex] = perspective; editIndex = null; } 
        else { perspectives.push(perspective); }
        renderPerspectives();
        clearInputs();
        updateButton();
        const listContainer = document.getElementById('perspective_list');
        listContainer.scrollTop = listContainer.scrollHeight;
    }

    function renderPerspectives() {
        const list = document.getElementById('perspective_list');
        const hidden = document.getElementById('hidden_inputs');
        if (perspectives.length === 0) {
            list.innerHTML = `<div class="text-center p-4 border border-dashed rounded-4 text-muted bg-white"><p class="mb-0"><?= lang('Bsc.noPerspectivesAdded') ?></p></div>`;
            hidden.innerHTML = '';
            return;
        }
        list.innerHTML = '';
        hidden.innerHTML = '';
        perspectives.forEach((p, index) => {
            list.innerHTML += `
                <div class="accordion-item border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-white text-dark fw-bold px-4 py-3 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapse${index}">
                            <span class="me-2" style="display:inline-block;width:12px;height:12px;border-radius:50%;background:${p.color};"></span>
                            ${p.name} 
                            <span class="badge bg-light text-secondary ms-auto fw-normal rounded-pill px-3 py-2 border">${p.code} - ${p.weight}%</span>
                        </button>
                    </h2>
                    <div id="collapse${index}" class="accordion-collapse collapse bg-white border-top" data-bs-parent="#perspective_list">
                        <div class="accordion-body px-4 py-3">
                            <p class="text-secondary mb-3 small">${p.description || '<em><?= lang('Bsc.noDescription') ?></em>'}</p>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="editPerspective(${index})"><?= lang('Bsc.edit') ?></button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="removePerspective(${index})"><?= lang('Bsc.delete') ?></button>
                            </div>
                        </div>
                    </div>
                </div>`;
            hidden.innerHTML += `
                <input type="hidden" name="perspectives[${index}][name]" value="${escapeHtml(p.name)}">
                <input type="hidden" name="perspectives[${index}][code]" value="${escapeHtml(p.code)}">
                <input type="hidden" name="perspectives[${index}][weight]" value="${p.weight}">
                <input type="hidden" name="perspectives[${index}][description]" value="${escapeHtml(p.description)}">
                <input type="hidden" name="perspectives[${index}][color]" value="${p.color}">
                <input type="hidden" name="perspectives[${index}][icon]" value="${p.icon}">
                <input type="hidden" name="perspectives[${index}][is_active]" value="${p.is_active}">`;
        });
        lucide.createIcons();
    }

    function removePerspective(index) { perspectives.splice(index, 1); renderPerspectives(); }
    function editPerspective(index) {
        const p = perspectives[index];
        document.getElementById('p_name').value = p.name;
        document.getElementById('p_code').value = p.code;
        document.getElementById('p_weight').value = p.weight;
        document.getElementById('p_description').value = p.description;
        document.getElementById('p_color').value = p.color;
        document.getElementById('p_icon').value = p.icon;
        document.getElementById('p_is_active').checked = p.is_active == 1;
        editIndex = index;
        updateButton();
        document.querySelector('.modal-body').scrollTo({ top: 0, behavior: 'smooth' });
    }

    function clearInputs() {
        document.getElementById('p_name').value = '';
        document.getElementById('p_code').value = '';
        document.getElementById('p_weight').value = '25.00';
        document.getElementById('p_description').value = '';
        document.getElementById('p_color').value = '#4f46e5';
        document.getElementById('p_icon').value = 'layers';
        document.getElementById('p_is_active').checked = true;
    }

    function updateButton() {
        const btn = document.getElementById('addBtn');
        if (editIndex !== null) {
            btn.innerHTML = '<i data-lucide="check" class="icon-sm me-1"></i> <?= lang('Bsc.updateItem') ?>';
            btn.classList.replace('btn-outline-primary', 'btn-warning');
        } else {
            btn.innerHTML = '<i data-lucide="plus" class="icon-sm me-1"></i> <?= lang('Bsc.addToList') ?>';
            btn.classList.replace('btn-warning', 'btn-outline-primary');
        }
        lucide.createIcons();
    }

    function escapeHtml(text) {
        if (!text) return '';
        return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    document.addEventListener("htmx:beforeRequest", () => { document.getElementById('loading-spinner').style.display = 'inline-block'; });
    document.addEventListener("htmx:afterRequest", () => { document.getElementById('loading-spinner').style.display = 'none'; });
    document.addEventListener("DOMContentLoaded", renderPerspectives);
</script>