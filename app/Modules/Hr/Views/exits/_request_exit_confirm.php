<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-xl ">
        <form
            method="post"
            action="<?= $adminLink . 'request-submit/' . (int) ($exit['id'] ?? 0) ?>"
            hx-post="<?= $adminLink . 'request-submit/' . (int) ($exit['id'] ?? 0) ?>"
            hx-target="this"
            hx-swap="none">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.exitApplicationForm') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    <style>
                        @media (max-width: 576px) {
                            .odoo-stepper .step {
                                min-width: 90px;
                                padding: 8px 12px 8px 20px;
                                font-size: 0.85rem;
                            }
                        }
                    </style>
                    <?php
                        $status = strtolower((string) (($exit['status'] ?? null) ?: 'draft'));
                    ?>
                    <div class="mb-3 overflow-auto" style="max-width: 100%;">
                        <ul class="odoo-stepper flex-nowrap" style="min-width: max-content;">
                            <li class="step <?= $status === 'draft' ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= in_array($status, ['submitted', 'pending_approval', 'interview_pending'], true) ? 'active' : '' ?>"><?= lang('Hr.statusSubmitted') ?></li>
                            <li class="step <?= $status === 'pending_approval' ? 'active' : '' ?>"><?= lang('Hr.statusPendingApproval') ?></li>
                            <li class="step <?= in_array($status, ['interview_pending', 'interview_completed'], true) ? 'active' : '' ?>"><?= lang('Hr.statusExitInterview') ?></li>
                            <li class="step <?= $status === 'clearing' ? 'active' : '' ?>"><?= lang('Hr.statusClearing') ?></li>
                            <li class="step <?= $status === 'completed' ? 'active' : '' ?>"><?= lang('Hr.statusCompleted') ?></li>
                            <li class="step <?= in_array($status, ['terminated', 'rejected'], true) ? 'active' : '' ?>"><?= lang('Hr.statusTerminated') ?> / <?= lang('Hr.statusRejected') ?></li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.name') ?></label>
                        <div class="form-control-plaintext fw-semibold">
                            <?= esc($fullName ?? '') ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.exitType') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['exit_type'] ?? '') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.lastWorkingDate') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['last_working_date'] ?? '') ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.status') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['status'] ?? '') ?>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.reason') ?></label>
                        <div class="border rounded p-2" style="min-height: 80px; background-color:#f8f9fa;">
                            <?= $exit['reason_text'] ?? '' ?>
                        </div>
                    </div>

                    <?php if (! empty($exit['letter_file'] ?? null)): ?>
                        <?php
                            $storedPath     = $exit['letter_file'];
                            $normalizedPath = str_replace('\\', '/', $storedPath);
                            if (strpos($normalizedPath, 'public/') === 0) {
                                $normalizedPath = substr($normalizedPath, strlen('public/'));
                            }
                        ?>
                        <div class="mb-3">
                            <label class="form-label"><?= lang('Hr.letterFile') ?></label>
                            <div>
                                <a href="<?= base_url($normalizedPath) ?>" target="_blank">
                                    <?= basename($normalizedPath) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <p class="text-muted small mb-0">
                        <?= lang('Hr.confirmSubmitDraft') ?? 'Please review your exit request details. If everything is correct, click "Submit" to send it to HR for review.' ?>
                    </p>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Hr.submitExitConfirm') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

