<?php
/**
 * "Go back to this version" confirmation.
 *
 * Same modal standard as the rest of the project (`_remove_period.php`): the
 * restore is destructive-looking, so it gets the danger treatment and names
 * both versions so the outcome is unambiguous before anything happens.
 *
 * Expected variables:
 *   $restoreUrl  string POST endpoint for the current scorecard
 *   $targetHash  string public hash_id of the version being restored
 *   $sourceLabel string label of the version being restored (e.g. "v1.0")
 *   $nextLabel   string label it will become (e.g. "v2.0")
 */
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="verRestoreForm"
              hx-post="<?= esc($restoreUrl ?? '#') ?>"
              hx-target="#modal-response"
              hx-swap="innerHTML"
              hx-disabled-elt="#verRestoreBtn"
              hx-indicator="#verRestoreSpin">
            <?= csrf_field() ?>
            <input type="hidden" name="target_hash" value="<?= esc((string) ($targetHash ?? '')) ?>">

            <div class="modal-content rounded-4 shadow-lg border-0">
                <div id="modal-response" class="px-4 pt-3"></div>
                <div class="modal-header border-0 px-4 pt-4 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:48px;height:48px;background:#dc35451a;color:#dc3545;">
                            <i class="fas fa-rotate-left" style="font-size:22px;"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.restoreThisVersion') ?></h5>
                            <small class="text-muted">
                                <?= lang('Bsc.restoreConfirm', [
                                    'label'    => (string) ($sourceLabel ?? '—'),
                                    'newLabel' => (string) ($nextLabel ?? '—'),
                                ]) ?>
                            </small>
                        </div>
                    </div>
                    <button type="button"
                            class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                            onclick="closeModal()"></button>
                </div>

                <div class="modal-body px-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-0 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#f1f3f4;color:#495057;">
                                    <?= esc((string) ($sourceLabel ?? '—')) ?>
                                </span>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background:#0d6efd;color:#fff;">
                                    <?= esc((string) ($nextLabel ?? '—')) ?>
                                </span>
                            </div>

                            <div class="small text-muted mt-3 mb-0">
                                <i class="fas fa-shield-halved me-1"></i>
                                <?= lang('Bsc.restoreSafetyNote') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="verRestoreBtn" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="verRestoreSpin"
                              role="status" aria-hidden="true"></span>
                        <?= lang('Bsc.restoreThisVersion') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                            onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
