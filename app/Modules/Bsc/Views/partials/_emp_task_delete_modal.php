<?php
/**
 * Delete confirmation for ONE WBS task — htmx modal fragment.
 *
 * Expected variables: $destroyUrl, $task, $measurement
 */
 $destroyUrl = (string) ($destroyUrl ?? '');
 $task       = (array) ($task ?? []);
 $m          = (array) ($measurement ?? []);

 $wbsCode  = (string) ($task['wbs_code'] ?? ($task['wbsCode'] ?? ''));
 $taskDesc = (string) ($task['task_description'] ?? ($task['taskDescription'] ?? ''));
?>
<div class="modal fade dkm-modal ea-modal" id="eaTaskDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header dkm-header">
                <div class="dkm-header-left">
                    <span class="dkm-header-ic"><i class="fas fa-trash-can"></i></span>
                    <div class="min-w-0">
                        <h5 class="modal-title">Delete WBS task?</h5>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form class="ea-form dkm-form" hx-post="<?= esc($destroyUrl) ?>"
                  hx-target="#eaModalResponse" hx-swap="innerHTML"
                  hx-indicator="#eaSpinner">
                <?= csrf_field() ?>

                <div class="modal-body text-center p-4">
                    <div class="dkm-del-ic"><i class="fas fa-trash-can"></i></div>
                    <h5 class="fw-bold mt-3 mb-1">Delete WBS task?</h5>
                    <p class="text-muted small mb-2">
                        <strong class="text-dark">“<?= esc($wbsCode) ?>”</strong>
                        <span class="d-block"><?= esc($taskDesc) ?></span>
                        <span class="d-block"><?= esc((string) ($m['name'] ?? '')) ?></span>
                    </p>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-triangle-exclamation text-warning me-1"></i>
                        Its quarterly commitments are removed with it. This cannot be undone.
                    </p>
                    <div id="eaModalResponse" class="dkm-response"></div>
                </div>

                <div class="modal-footer dkm-footer dkm-footer-center">
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" data-bs-dismiss="modal">Keep it</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                        <i class="fas fa-trash-can"></i><span>Delete task</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        window.eaOpenModal && window.eaOpenModal(document.getElementById('eaTaskDeleteModal'));
    })();
</script>
