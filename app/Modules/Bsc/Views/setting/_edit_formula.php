<?php
    helper('form');
    $active = (bool) $formula->is_active;
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#0d6efd1a;color:#0d6efd;">
                        <i class="fas fa-pen" style="font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.editFormula') ?> — <?= esc($formula->name) ?></h5>
                        <small class="text-muted"><code><?= esc($formula->expression) ?></code></small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form hx-post="<?= url_to('bsc-formula-update', $formula->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#updateBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <div class="form-floating">
                                        <input type="text" id="name" name="name" class="form-control rounded-3" maxlength="100" value="<?= esc($formula->name) ?>" required>
                                        <label class="text-muted"><?= lang('Bsc.formulaName') ?> *</label>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-floating">
                                        <input type="text" id="expression" name="expression" class="form-control rounded-3 font-monospace" maxlength="255"
                                               value="<?= esc($formula->expression) ?>" required autocomplete="off">
                                        <label class="text-muted"><?= lang('Bsc.expression') ?> *</label>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <?= lang('Bsc.formulaHint') ?: 'Use {placeholders} for variables, e.g. ({actual} / {target}) * 100' ?>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="description" name="description" class="form-control rounded-3" style="height:80px" maxlength="500"><?= esc($formula->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= $active ? 'checked' : '' ?>>
                                        <label class="form-check-label small text-muted" for="is_active"><?= lang('Bsc.active') ?></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="saveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                        <?= lang('Bsc.save') ?: 'Save' ?>
                    </button>  
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    document.addEventListener("htmx:beforeRequest", function (e) { var f = e.target; if (f.tagName === "FORM") f.querySelectorAll("input, textarea, select, button").forEach(function (el) { el.disabled = true; }); });
    document.addEventListener("htmx:afterRequest", function (e) { var f = e.target; if (f.tagName === "FORM") f.querySelectorAll("input, textarea, select, button").forEach(function (el) { el.disabled = false; }); });
    document.addEventListener("htmx:responseError", function (e) { var f = e.target; if (f.tagName === "FORM") f.querySelectorAll("input, textarea, select, button").forEach(function (el) { el.disabled = false; }); alert("An error occurred: " + e.detail.xhr.statusText); });
</script>
<script>
    document.addEventListener("htmx:beforeRequest", function (e) { 
        var f = e.target; 
        if (f.tagName === "FORM") {
            f.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
            var spinner = f.querySelector('.spinner-border');
            if(spinner) spinner.classList.remove('d-none');
        }
    });
    document.addEventListener("htmx:afterRequest", function (e) { 
        var f = e.target; 
        if (f.tagName === "FORM") {
            f.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            var spinner = f.querySelector('.spinner-border');
            if(spinner) spinner.classList.add('d-none');
        }
    });
    document.addEventListener("htmx:responseError", function (e) { 
        var f = e.target; 
        if (f.tagName === "FORM") {
            f.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            var spinner = f.querySelector('.spinner-border');
            if(spinner) spinner.classList.add('d-none');
            alert("An error occurred: " + e.detail.xhr.statusText); 
        }
    });
</script>