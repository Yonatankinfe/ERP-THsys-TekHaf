<?php
/** @var \App\Modules\Bsc\Entities\Kpi $kpi */
?>
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div id="modal-response"></div>
        <form hx-post="<?= url_to('bsc-kpi-remove', $kpi->id) ?>" hx-target="#modal-response" hx-swap="innerHTML" hx-disabled-elt="#deleteKpiBtn" hx-indicator="#kpi-del-spinner">
            <?= csrf_field() ?>
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold"><?= lang('Bsc.kpiDeleteTitle') ?></h5>
                    <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <?= lang('Bsc.kpiDeleteConf') ?><br>
                    <strong class="text-danger"><?= esc($kpi->name) ?></strong>
                    <?php if ($kpi->code): ?>
                        <span class="text-muted">(<?= esc($kpi->code) ?>)</span>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" id="deleteKpiBtn" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                        <span id="kpi-del-spinner" class="spinner-border spinner-border-sm me-2" style="display:none;"></span>
                        <?= lang('Bsc.delete') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('htmx:beforeRequest', function () {
        document.getElementById('kpi-del-spinner').style.display = 'inline-block';
    });
    document.addEventListener('htmx:afterRequest', function () {
        document.getElementById('kpi-del-spinner').style.display = 'none';
    });
</script>