<?php
 $presetColors = ['#dc2626','#ea580c','#d97706','#16a34a','#0891b2','#2563eb','#4f46e5','#7c3aed','#db2777'];
 $presetIcons  = ['layers','dollar-sign','users','settings','graduation-cap','target','trending-up','pie-chart','activity'];
 $currentColor = $perspective->color ?: '#4f46e5';
 $currentIcon  = $perspective->icon  ?: 'layers';
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:<?= esc($currentColor) ?>20;color:<?= esc($currentColor) ?>;">
                        <i data-lucide="<?= esc($currentIcon) ?>" style="width:24px;height:24px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.edit') ?></h5>
                        <small class="text-muted"><?= esc($perspective->name) ?> (<?= esc($perspective->code) ?>)</small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form id="editPerspectiveForm" hx-post="<?= url_to('bsc-perspective-update', $perspective->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#updateBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <input type="text" id="name" name="name" class="form-control rounded-3" value="<?= esc($perspective->name) ?>" maxlength="100" required>
                                        <label class="text-muted"><?= lang('Bsc.perspectiveName') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input type="text" id="code" name="code" class="form-control rounded-3 text-uppercase" value="<?= esc($perspective->code) ?>" maxlength="20" required oninput="this.value = this.value.toUpperCase().replace(/\s/g,'')">
                                        <label class="text-muted"><?= lang('Bsc.code') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" step="0.01" min="0" max="100" id="weight" name="weight" class="form-control rounded-3" value="<?= esc(number_format((float)$perspective->weight, 2, '.', '')) ?>" required>
                                        <label class="text-muted"><?= lang('Bsc.weightPercent') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="0" id="sort_order" name="sort_order" class="form-control rounded-3" value="<?= esc($perspective->sort_order) ?>">
                                        <label class="text-muted"><?= lang('Bsc.sortOrder') ?></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="description" name="description" class="form-control rounded-3" style="height:80px"><?= esc($perspective->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-4 align-items-start">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold text-muted mb-2"><?= lang('Bsc.color') ?></label>
                                    <div>
                                        <!-- Visible Color Picker -->
                                        <input type="color" id="p_color" class="form-control form-control-color rounded-3 border-0" value="<?= esc($currentColor) ?>" style="width:50px; height:50px;">
                                    </div>
                                    <!-- Hidden input that actually gets submitted -->
                                    <input type="hidden" name="color" id="color" value="<?= esc($currentColor) ?>">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold text-muted mb-2"><?= lang('Bsc.icon') ?></label>
                                    <div class="d-flex flex-wrap gap-2" id="icon-swatches">
                                        <?php foreach ($presetIcons as $ic): ?>
                                            <button type="button" class="btn rounded-3 icon-swatch" data-icon="<?= $ic ?>" style="width:42px;height:42px;">
                                                <i data-lucide="<?= $ic ?>" style="width:20px;height:20px;"></i>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="hidden" name="icon" id="icon" value="<?= esc($currentIcon) ?>">
                                </div>
                            </div>
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= $perspective->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label text-muted" for="is_active"><?= lang('Bsc.active') ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="updateBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span id="loading-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Bsc.update') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>
    lucide.createIcons();

    // Sync the visible color picker with the hidden input
    const pColorInput = document.getElementById('p_color');
    const hiddenColorInput = document.getElementById('color');
    
    if (pColorInput && hiddenColorInput) {
        pColorInput.addEventListener('input', function() {
            hiddenColorInput.value = this.value;
        });
    }

    // Icon Swatches Logic
    const iconInput = document.getElementById('icon');
    document.querySelectorAll('.icon-swatch').forEach(btn => {
        if (btn.dataset.icon === iconInput.value) { 
            btn.classList.remove('btn-light'); 
            btn.classList.add('btn-primary'); 
        }
        btn.addEventListener('click', function () {
            iconInput.value = this.dataset.icon;
            document.querySelectorAll('.icon-swatch').forEach(b => { 
                b.classList.remove('btn-primary'); 
                b.classList.add('btn-light'); 
            });
            this.classList.remove('btn-light'); 
            this.classList.add('btn-primary');
        });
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