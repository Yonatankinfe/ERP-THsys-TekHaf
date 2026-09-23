<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div id="modal-response"></div>
        <form hx-post="<?= url_to('bsc-period-remove', $period->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#deleteBtn" hx-indicator="#deleteBtn">
            <?= csrf_field() ?>
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Bsc.periodDeleteTitle') ?></h5>
                    <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <?= lang('Bsc.periodDeleteConf') ?><br>
                    <strong class="text-danger"><?= esc($period->name) ?></strong><br>
                    <span class="small text-muted">
                        <?= esc($period->start_date->format('M d, Y')) ?> → <?= esc($period->end_date->format('M d, Y')) ?>
                    </span>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" id="deleteBtn" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" role="status" aria-hidden="true"></span>
                        <?= lang('Bsc.delete') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") { 
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true); 
            const spinner = form.querySelector('.spinner-border');
            if(spinner) spinner.classList.remove('d-none');
        }
    });
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            const spinner = form.querySelector('.spinner-border');
            if(spinner) spinner.classList.add('d-none');
            if (typeof closeModal === 'function') { closeModal(); }
        }
    });
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") { 
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false); 
            const spinner = form.querySelector('.spinner-border');
            if(spinner) spinner.classList.add('d-none');
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>