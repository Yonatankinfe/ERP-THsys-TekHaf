<?php
/**
 * Delete confirmation for ONE department measurement — htmx modal fragment.
 *
 * Expected variables: $destroyUrl, $measurement, $kpiName
 */
 $destroyUrl = (string) ($destroyUrl ?? '');
 $m          = (array) ($measurement ?? []);
 $kpiName    = (string) ($kpiName ?? '');
?>
<div class="modal fade dkm-modal" id="dkDeleteMeasurementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form class="dkm-form" hx-post="<?= esc($destroyUrl) ?>"
                  hx-target="#dkModalResponse" hx-swap="innerHTML"
                  hx-indicator="#dkSpinner">
                <?= csrf_field() ?>

                <div class="modal-body text-center p-4">
                    <div class="dkm-del-ic"><i class="fas fa-trash-can"></i></div>
                    <h5 class="fw-bold mt-3 mb-1">Delete measurement?</h5>
                    <p class="text-muted small mb-2">
                        <strong class="text-dark">“<?= esc((string) ($m['name'] ?? '')) ?>”</strong>
                        <span class="d-block"><?= esc($kpiName) ?></span>
                    </p>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-triangle-exclamation text-warning me-1"></i>
                        Its quarterly commitments are removed with it. This cannot be undone.
                    </p>
                    <div id="dkModalResponse" class="dkm-response"></div>
                </div>

                <div class="modal-footer dkm-footer dkm-footer-center">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Keep it</button>
                    <button type="submit" class="dkm-del-btn" data-dk-save>
                        <i class="fas fa-trash-can"></i><span>Delete measurement</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        window.dkOpenModal && window.dkOpenModal(document.getElementById('dkDeleteMeasurementModal'));
    })();
</script>