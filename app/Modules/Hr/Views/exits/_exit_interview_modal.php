<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>

<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Hr.exitInterviewTitle') ?></h5>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <?php
                $exitStatusKey = strtolower(trim((string) ($exit['status'] ?? '')));
            ?>

            <form
                method="post"
                action="<?= $adminLink . 'exit-interview/' . (int) ($exit['id'] ?? 0) ?>"
                hx-post="<?= $adminLink . 'exit-interview/' . (int) ($exit['id'] ?? 0) ?>"
                hx-target="#modals-container"
                hx-swap="none"
                hx-encoding="multipart/form-data"
                enctype="multipart/form-data"
                <?= $exitStatusKey === 'pending_approval' ? 'onsubmit="return false;"' : '' ?>>
                <?= csrf_field() ?>

                <div class="modal-body">
                    <?php if ($exitStatusKey === 'pending_approval'): ?>
                        <div class="alert alert-warning">
                            <?= lang('Hr.exitInterviewPendingApprovalWarning') ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.name') ?></label>
                        <div class="form-control-plaintext fw-semibold">
                            <?= esc($employeeName) ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.exitType') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['exit_type'] ?? '') ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.lastWorkingDate') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['last_working_date'] ?? '') ?>
                            </div>
                        </div>
                    </div>

                    <?php
                        $interview = $interview ?? [];
                        $reasonForLeaving   = old('reason_for_leaving', $interview['reason_for_leaving'] ?? '');
                        $feedback           = old('feedback', $interview['feedback'] ?? '');
                        $issuesFaced        = old('issues_faced', $interview['issues_faced'] ?? '');
                        $suggestions        = old('suggestions', $interview['suggestions'] ?? '');
                        $satisfactionRating = (int) old('satisfaction_rating', (string) ($interview['satisfaction_rating'] ?? ''));
                    ?>

                    <div class="mb-3">
                        <label for="reason_for_leaving" class="form-label"><?= lang('Hr.exitInterviewReasonLabel') ?></label>
                        <textarea
                            class="form-control"
                            id="reason_for_leaving"
                            name="reason_for_leaving"
                            rows="3"
                        ><?= esc($reasonForLeaving) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="feedback" class="form-label"><?= lang('Hr.exitInterviewFeedbackLabel') ?></label>
                        <textarea
                            class="form-control"
                            id="feedback"
                            name="feedback"
                            rows="3"
                        ><?= esc($feedback) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="issues_faced" class="form-label"><?= lang('Hr.exitInterviewIssuesLabel') ?></label>
                        <textarea
                            class="form-control"
                            id="issues_faced"
                            name="issues_faced"
                            rows="3"
                        ><?= esc($issuesFaced) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="suggestions" class="form-label"><?= lang('Hr.exitInterviewSuggestionsLabel') ?></label>
                        <textarea
                            class="form-control"
                            id="suggestions"
                            name="suggestions"
                            rows="3"
                        ><?= esc($suggestions) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="satisfaction_rating" class="form-label"><?= lang('Hr.exitInterviewSatisfactionLabel') ?></label>
                        <select class="form-select" id="satisfaction_rating" name="satisfaction_rating">
                            <option value=""><?= lang('Hr.exitInterviewSelectRating') ?></option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= $satisfactionRating === $i ? 'selected' : '' ?>>
                                    <?php
                                        $ratingLabel = '';
                                        if ($i === 1) {
                                            $ratingLabel = lang('Hr.satisfactionVeryLow') ?? 'Very low';
                                        } elseif ($i === 2) {
                                            $ratingLabel = 'Low';
                                        } elseif ($i === 3) {
                                            $ratingLabel = 'Medium';
                                        } elseif ($i === 4) {
                                            $ratingLabel = 'High';
                                        } elseif ($i === 5) {
                                            $ratingLabel = lang('Hr.satisfactionVeryHigh') ?? 'Very high';
                                        }
                                    ?>
                                    <?= $i ?> - <?= esc($ratingLabel) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="attachment_file" class="form-label"><?= lang('Hr.exitInterviewAttachmentLabel') ?></label>
                        <input
                            type="file"
                            class="form-control"
                            id="attachment_file"
                            name="attachment_file"
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        >

                        <?php if (! empty($interview['attachment_path'] ?? null)): ?>
                            <?php
                                $storedPath     = $interview['attachment_path'];
                                $normalizedPath = str_replace('\\', '/', $storedPath);
                                if (strpos($normalizedPath, 'public/') === 0) {
                                    $normalizedPath = substr($normalizedPath, strlen('public/'));
                                }
                            ?>
                            <small class="text-muted d-block mt-1">
                                <?= lang('Hr.exitInterviewExistingFileLabel') ?>
                                <?php if (! empty($normalizedPath)): ?>
                                    <a href="<?= base_url($normalizedPath) ?>" target="_blank">
                                        <?= basename($normalizedPath) ?>
                                    </a>
                                <?php else: ?>
                                    (<?= lang('Hr.exitInterviewStoredPathLabel') ?> <?= esc($storedPath) ?>)
                                <?php endif; ?>
                            </small>
                        <?php endif; ?>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary rounded-pill" <?= $exitStatusKey === 'pending_approval' ? 'disabled' : '' ?>>
                        <?= lang('Hr.saveExitInterview') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </form>
    </div>
</div>
