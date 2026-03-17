<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;" onclick="closeModal()"></div>

<div class="modal fade" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-xl">
        <form id="review-exit-form" method="post">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('Hr.review') ?></h5>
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
                        $status = strtolower(trim((string) ($exit['status'] ?? '')));

                        if ($status === '') {
                            $requestedAt = trim((string) ($exit['requested_at'] ?? ''));
                            $status      = $requestedAt !== '' ? 'pending_approval' : 'draft';
                        }
                    ?>
                    <?php
                        $exitStatusRaw = (string) ($exit['status'] ?? '');
                        $exitStatusKey = strtolower(trim($exitStatusRaw));

                        switch ($exitStatusKey) {
                            case 'draft':
                                $exitStatusClass = 'bg-secondary';
                                break;
                            case 'submitted':
                            case 'pending_approval':
                            case 'interview_pending':
                                $exitStatusClass = 'bg-warning text-dark';
                                break;
                            case 'interview_completed':
                                $exitStatusClass = 'bg-success';
                                break;
                            case 'clearing':
                            case 'in_clearance':
                                $exitStatusClass = 'bg-info text-dark';
                                break;
                            case 'completed':
                            case 'cleared':
                                $exitStatusClass = 'bg-primary';
                                break;
                            case 'terminated':
                                $exitStatusClass = 'bg-dark';
                                break;
                            case 'rejected':
                            case 'declined':
                            case 'cancelled':
                            case 'canceled':
                                $exitStatusClass = 'bg-danger';
                                break;
                            default:
                                $exitStatusClass = 'bg-secondary';
                                break;
                        }
                    ?>
                    <div class="mb-3 overflow-auto" style="max-width: 100%;">
                        <ul class="odoo-stepper flex-nowrap" style="min-width: max-content;">
                            <li class="step <?= $status === 'draft' ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                            <li class="step <?= in_array($status, ['submitted', 'pending_approval'], true) ? 'active' : '' ?>"><?= lang('Hr.statusSubmitted') ?></li>
                            <li class="step <?= $status === 'pending_approval' ? 'active' : '' ?>"><?= lang('Hr.statusPendingApproval') ?></li>
                            <li class="step <?= in_array($status, ['interview_pending', 'interview_completed'], true) ? 'active' : '' ?>"><?= lang('Hr.statusExitInterview') ?></li>
                            <li class="step <?= $status === 'clearing' ? 'active' : '' ?>"><?= lang('Hr.statusClearing') ?></li>
                            <li class="step <?= $status === 'completed' ? 'active' : '' ?>"><?= lang('Hr.statusCompleted') ?></li>
                            <li class="step <?= in_array($status, ['terminated', 'rejected'], true) ? 'active' : '' ?>"><?= lang('Hr.statusTerminated') ?> / <?= lang('Hr.statusRejected') ?></li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.status') ?></label>
                        <div>
                            <span class="badge <?= esc($exitStatusClass) ?>">
                                <?= esc($exitStatusRaw) ?>
                            </span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.name') ?></label>
                        <div class="form-control-plaintext fw-semibold">
                            <?= esc($employeeName) ?>
                        </div>
                    </div>
                    <?php if (($exit['status'] ?? '') === 'terminated'): ?>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Terminated by</label>
                                <div class="form-control-plaintext">
                                    <?= esc($approvedByName ?? 'N/B') ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Terminated at</label>
                                <div class="form-control-plaintext">
                                    <?= esc($exit['approved_at'] ?? '') ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label"><?= lang('Hr.statusExitInterview') ?></label>
                            <div class="form-control-plaintext">
                                <?php if (! empty($exitInterviewConductedByName) || ! empty($exitInterviewConductedAt)): ?>
                                    <span class="fw-semibold"><?= esc($exitInterviewConductedByName ?? 'N/B') ?></span>
                                    <?php if (! empty($exitInterviewConductedAt)): ?>
                                        <span class="text-muted small">(<?= esc($exitInterviewConductedAt) ?>)</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">Not completed</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.exitType') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['exit_type']) ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.requestedAt') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['requested_at']) ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.lastWorkingDate') ?></label>
                            <div class="form-control-plaintext">
                                <?= esc($exit['last_working_date']) ?>
                            </div>
                        </div>
                    </div>
                  <div
    class="border rounded p-2"
    style="
        min-height: 80px;
        
        overflow-wrap: break-word;
    "
>
    <?= $exit['reason_text'] ?? '' ?>
</div>
                    <?php if (! empty($exit['letter_file'])): ?>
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
                    <?php if (! empty($clearances ?? [])): ?>
                        <div class="mb-3">
                            <label class="form-label"><?= lang('Hr.clearance') ?></label>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th><?= lang('Hr.clearanceDepartment') ?></th>
                                            <th><?= lang('Hr.clearanceItem') ?></th>
                                            <th><?= lang('Hr.clearancePriority') ?></th>
                                            <th><?= lang('Hr.clearanceStatus') ?></th>
                                            <th><?= lang('Hr.clearanceNotes') ?></th>
                                            <th>Completed By</th>
                                            <th>Completed At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($clearances as $item): ?>
                                            <tr>
                                                <td><?= esc(strtoupper($item['item_type'] ?? '')) ?></td>
                                                <td><?= esc($item['label'] ?? '') ?></td>
                                                <td><?= (int) ($item['priority'] ?? 1) ?></td>
                                                <td>
                                                    <?php
                                                        $itemStatus     = (string) ($item['status'] ?? '');
                                                        $itemStatusKey  = strtolower(trim($itemStatus));
                                                        $itemBadgeClass = match ($itemStatusKey) {
                                                            'completed' => 'bg-success',
                                                            'waived'    => 'bg-warning text-dark',
                                                            'pending'   => 'bg-secondary',
                                                            default     => 'bg-secondary',
                                                        };
                                                    ?>
                                                    <span class="badge <?= esc($itemBadgeClass) ?>">
                                                        <?= esc($itemStatus) ?>
                                                    </span>
                                                </td>
                                                <td><?= esc($item['notes'] ?? '') ?></td>
                                                <td><?= esc($item['completed_by_name'] ?? '') ?></td>
                                                <td><?= esc($item['completed_at'] ?? '') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="approval_comment" class="form-label"><?= lang('Hr.approvalComment') ?></label>
                        <textarea
                            class="form-control"
                            id="approval_comment"
                            name="approval_comment"
                            rows="3"
                            <?= in_array(($exit['status'] ?? ''), ['terminated', 'rejected'], true) ? 'readonly' : '' ?>><?= esc($exit['approval_comment'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <?php if (! empty($canApproveExit) && ($exit['status'] ?? '') === 'pending_approval'): ?>
                        <button
                            id="exit-approve-btn"
                            type="button"
                            class="btn btn-success rounded-pill"
                            hx-get="<?= $adminLink . 'approve-confirm/' . $exit['id'] ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad if #modal != null wait 5ms then add .show to #modal end if #modal-backdrop != null wait 5ms then add .show to #modal-backdrop end">
                            <?= lang('Hr.approve') ?>
                            <span class="htmx-indicator ms-2" aria-hidden="true">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                        <button
                            id="exit-back-to-draft-btn"
                            type="button"
                            class="btn btn-warning text-dark rounded-pill"
                            hx-get="<?= $adminLink . 'back-to-draft-confirm/' . $exit['id'] ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.backToDraft') ?>
                            <span class="htmx-indicator ms-2" aria-hidden="true">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                    <?php endif; ?>

                    <?php if (! empty($canTerminateExit) && ($exit['status'] ?? '') === 'completed'): ?>
                        <button
                            id="exit-terminate-btn"
                            type="button"
                            class="btn btn-dark rounded-pill"
                            hx-post="<?= $adminLink . 'terminate/' . $exit['id'] ?>"
                            hx-include="#review-exit-form"
                            hx-target="#modals-container"
                            hx-swap="none">
                            <?= lang('Hr.terminate') ?>
                            <span class="htmx-indicator ms-2" aria-hidden="true">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>

                        <button
                            id="exit-reject-btn"
                            type="button"
                            class="btn btn-danger rounded-pill"
                            hx-post="<?= $adminLink . 'reject/' . $exit['id'] ?>"
                            hx-include="#review-exit-form"
                            hx-target="#modals-container"
                            hx-swap="none">
                            <?= lang('Hr.reject') ?>
                            <span class="htmx-indicator ms-2" aria-hidden="true">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                            </span>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #exit-approve-btn[disabled],
    #exit-back-to-draft-btn[disabled] {
        opacity: .6;
        cursor: not-allowed;
    }

    #exit-approve-btn .htmx-indicator,
    #exit-back-to-draft-btn .htmx-indicator {
        display: none;
    }

    #exit-approve-btn.htmx-request .htmx-indicator,
    #exit-approve-btn[disabled] .htmx-indicator,
    #exit-back-to-draft-btn.htmx-request .htmx-indicator,
    #exit-back-to-draft-btn[disabled] .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
    document.addEventListener('htmx:beforeRequest', function (evt) {
        var el = evt.target;
        if (!el) {
            return;
        }

        if (el.id !== 'exit-approve-btn' && el.id !== 'exit-back-to-draft-btn') {
            return;
        }

        var approveBtn = document.getElementById('exit-approve-btn');
        var backBtn = document.getElementById('exit-back-to-draft-btn');

        if (approveBtn) {
            approveBtn.disabled = true;
        }

        if (backBtn) {
            backBtn.disabled = true;
        }
    });

    document.addEventListener('htmx:afterRequest', function (evt) {
        var el = evt.target;
        if (!el) {
            return;
        }

        if (el.id !== 'exit-approve-btn' && el.id !== 'exit-back-to-draft-btn') {
            return;
        }

        var approveBtn = document.getElementById('exit-approve-btn');
        var backBtn = document.getElementById('exit-back-to-draft-btn');

        if (approveBtn) {
            approveBtn.disabled = false;
        }

        if (backBtn) {
            backBtn.disabled = false;
        }
    });
</script>
