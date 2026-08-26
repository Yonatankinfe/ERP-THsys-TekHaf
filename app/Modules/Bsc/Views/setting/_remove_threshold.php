<?php $condText = $threshold->conditionText(); ?>
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" style="display:block;">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div id="modal-response"></div>
     <form hx-post="<?= url_to('bsc-threshold-remove', $threshold->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#deleteBtn" hx-indicator="#loading-spinner">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header border-0">
          <h5 class="modal-title" id="rejectModalLabel"><?= lang('Bsc.thresholdDeleteTitle') ?></h5>
            <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
        </div>
        <div class="modal-body">
          <?= lang('Bsc.thresholdDeleteConf') ?><br>
          <strong class="text-danger"><?= esc($threshold->label ?: $condText) ?> (<?= esc($condText) ?>)</strong>
        </div>
        <div class="modal-footer border-0">
          <button type="submit" id="deleteBtn" class="btn btn-danger rounded-pill"><?= lang('Bsc.delete') ?></button>
          <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
document.addEventListener("htmx:beforeRequest", function () { document.getElementById('loading-spinner').style.display = 'inline-block'; });
document.addEventListener("htmx:afterRequest", function () { document.getElementById('loading-spinner').style.display = 'none'; });
</script>
<script>
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") { form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true); }
    });
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            if (typeof closeModal === 'function') { closeModal(); }
        }
    });
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target;
        if (form.tagName === "FORM") { form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false); }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });
</script>