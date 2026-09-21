<?php
    helper('form');
    $active = (bool) $period->is_active;
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#0d6efd1a;color:#0d6efd;">
                        <i class="fas fa-calendar-day" style="font-size:22px;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.editPeriod') ?> — <?= esc($period->name) ?></h5>
                        <small class="text-muted"><?= esc($period->yearLabel()) ?></small>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div id="modal-response"></div>
            <form id="editPeriodForm" hx-post="<?= url_to('bsc-period-update', $period->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#updateBtn" hx-indicator="#loading-spinner">
                <?= csrf_field() ?>
                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-3 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="start_date" name="start_date" class="form-control rounded-3" value="<?= esc($period->start_date->toDateString()) ?>" required autocomplete="off">
                                        <label class="text-muted"><?= lang('Bsc.startDate') ?> (<?= lang('Bsc.gregorianCalendar') ?>) *</label>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-calendar me-1" style="font-size:11px;"></i>
                                        <?= esc($period->ethiopianStart()) ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="end_date" name="end_date" class="form-control rounded-3" value="<?= esc($period->end_date->toDateString()) ?>" required autocomplete="off">
                                        <label class="text-muted"><?= lang('Bsc.endDate') ?> (<?= lang('Bsc.gregorianCalendar') ?>) *</label>
                                    </div>
                                    <div class="form-text">
                                        <i class="fas fa-calendar me-1" style="font-size:11px;"></i>
                                        <?= esc($period->ethiopianEnd()) ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" id="name" name="name" class="form-control rounded-3" maxlength="100" value="<?= esc($period->name) ?>">
                                        <label class="text-muted"><?= lang('Bsc.periodName') ?></label>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" <?= $active ? 'checked' : '' ?>>
                                        <label class="form-check-label small text-muted" for="is_active"><?= lang('Bsc.active') ?></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="description" name="description" class="form-control rounded-3" style="height:80px" maxlength="500"><?= esc($period->description ?? '') ?></textarea>
                                        <label class="text-muted"><?= lang('Bsc.description') ?></label>
                                    </div>
                                </div>
                            </div>
                            <div class="small text-muted mt-3 mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                <?= lang('Bsc.periodDerivedHint') ?: 'The Ethiopian year and the Ethiopian dates are determined automatically from the dates you enter.' ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="saveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                        <?= lang('Bsc.save') ?: 'Save' ?>
                    </button>  
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    if (typeof initPeriodDatePickers === 'function') { initPeriodDatePickers(); }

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