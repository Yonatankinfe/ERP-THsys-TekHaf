<?php
/**
 * "Save as new version" dialog.
 *
 * Follows the project's modal standard (`_add_period.php`): Bootstrap 5 markup
 * swapped into #modals-container by htmx, posted back with hx-post, and closed
 * with the theme's global closeModal().
 *
 * Expected variables:
 *   $createUrl string POST endpoint for the current scorecard
 *   $nextLabel string label the new version will carry (e.g. "v2.0")
 */
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="verCreateForm"
              hx-post="<?= esc($createUrl ?? '#') ?>"
              hx-target="#modal-response"
              hx-swap="innerHTML"
              hx-disabled-elt="#verSaveBtn"
              hx-indicator="#verSaveSpin">
            <?= csrf_field() ?>
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div id="modal-response" class="px-4 pt-3"></div>
                <div class="modal-header border-0 px-4 pt-4 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:48px;height:48px;background:#0d6efd1a;color:#0d6efd;">
                            <i class="fas fa-layer-group" style="font-size:22px;"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.saveAsNewVersion') ?></h5>
                            <small class="text-muted">
                                <?= lang('Bsc.saveAsNewVersionIntro', ['label' => (string) ($nextLabel ?? 'v1.0')]) ?>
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
                            <div class="form-floating">
                                <input type="text"
                                       id="verChangeReason"
                                       name="change_reason"
                                       class="form-control rounded-3"
                                       maxlength="255"
                                       placeholder="<?= lang('Bsc.changeReason') ?>">
                                <label class="text-muted"><?= lang('Bsc.changeReason') ?></label>
                            </div>
                            <div class="small text-muted mt-3 mb-0">
                                <i class="fas fa-info-circle me-1"></i>
                                <?= lang('Bsc.changeReasonHint') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="verSaveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="verSaveSpin"
                              role="status" aria-hidden="true"></span>
                        <?= lang('Bsc.saveAsNewVersion') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                            onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('verChangeReason')?.focus();
</script>
