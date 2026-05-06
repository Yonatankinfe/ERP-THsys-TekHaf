<?php if (empty($exits)): ?>
    <tr>
        <td colspan="<?= ! empty($canReviewAll) ? 6 : 5 ?>" class="text-center text-muted"><?= lang('Hr.noExitRequestsFound') ?></td>
    </tr>
<?php else: ?>
    <?php foreach ($exits as $exit): ?>
        <tr>
            <?php if (! empty($canReviewAll)): ?>
                <?php
                    $employeeName = trim($exit['employee_name'] ?? '');
                    if ($employeeName === '') {
                        $employeeName = 'N/B';
                    }
                ?>
                <td><?= esc($employeeName) ?></td>
            <?php endif; ?>
            <td><?= esc($exit['exit_type']) ?></td>
            <td><?= esc($exit['requested_at']) ?></td>
            <td><?= esc($exit['last_working_date']) ?></td>
            <?php
                $statusRaw = (string) ($exit['status'] ?? '');
                $status    = strtolower($statusRaw);

                if ($status === '') {
                    $requestedAt = trim((string) ($exit['requested_at'] ?? ''));
                    $status      = $requestedAt !== '' ? 'pending_approval' : 'draft';
                    $statusRaw   = $status;
                }

                $statusLabel = $statusRaw;
                if ($status === 'submitted') {
                    $statusLabel = lang('Hr.statusSubmitted') ?? 'Submitted';
                } elseif ($status === 'pending_approval') {
                    $statusLabel = lang('Hr.statusPendingApproval') ?? 'Pending approval';
                } elseif ($status === 'interview_pending') {
                    $statusLabel = lang('Hr.statusExitInterviewPending') ?? 'Interview pending';
                } elseif ($status === 'interview_completed') {
                    $statusLabel = lang('Hr.statusExitInterviewCompleted') ?? 'Interview completed';
                } elseif ($status === 'terminated') {
                    $statusLabel = lang('Hr.statusTerminated') ?? 'Terminated';
                }

                if (trim((string) $statusLabel) === '') {
                    if ($status !== '') {
                        $statusLabel = ucwords(str_replace(['_', '-'], ' ', $status));
                    } else {
                        $statusLabel = 'N/B';
                    }
                }

                switch ($status) {
                    case 'draft':
                        $statusClass = 'bg-secondary';
                        break;
                    case 'submitted':
                        $statusClass = 'bg-info text-dark';
                        break;
                    case 'pending_approval':
                        $statusClass = 'bg-warning text-dark';
                        break;
                    case 'interview_pending':
                        $statusClass = 'bg-primary';
                        break;
                    case 'interview_completed':
                        $statusClass = 'bg-success';
                        break;
                    case 'clearing':
                    case 'in_clearance':
                        $statusClass = 'bg-light text-dark border';
                        break;
                    case 'completed':
                    case 'cleared':
                        $statusClass = 'bg-purple';
                        break;
                    case 'terminated':
                        $statusClass = 'bg-dark';
                        break;
                    case 'rejected':
                    case 'declined':
                    case 'cancelled':
                    case 'canceled':
                        $statusClass = 'bg-danger';
                        break;
                    default:
                        $statusClass = 'bg-secondary';
                        break;
                }
            ?>
            <td>
                <span class="badge <?= esc($statusClass) ?>">
                    <?= esc($statusLabel) ?>
                </span>
            </td>
            <td class="text-end">
                <?php
                    $authUser         = function_exists('auth') ? auth()->user() : null;
                    $currentUserId    = $authUser ? (int) $authUser->id : null;
                    $isSuperAdmin     = $authUser && $authUser->inGroup('superadmin');

                    $currentEmployeeId = $currentEmployeeId ?? null;
                    $ownsExit          = ! empty($currentEmployeeId)
                        && (int) $currentEmployeeId === (int) ($exit['employee_id'] ?? 0);

                    $isSupervisorForExit = ! empty($currentUserId)
                        && (int) ($exit['supervisor_id'] ?? 0) === (int) $currentUserId;

                    $canEdit        = $status === 'draft' && $ownsExit;
                    $canRequest     = $status === 'draft' && ($ownsExit || $isSuperAdmin);
                    $canApproveExit  = $status === 'pending_approval' && ($isSuperAdmin || $isSupervisorForExit);
                    $canBackToDraft = $status === 'interview_pending'
                        && ! $ownsExit
                        && ($isSuperAdmin || $isSupervisorForExit);
                    $canReview      = ! empty($canReviewAll) || $ownsExit;
                ?>
                <div class="dropdown">
                    <button
                        type="button"
                        class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"></button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if ($canEdit): ?>

                            <li>
                                <a
                                    class="dropdown-item"
                                    hx-get="<?= $adminLink . 'edit/' . $exit['id'] ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.edit') ?>
                                </a>
                            </li>
                                                        <li><hr class="dropdown-divider"></li>

                        <?php endif; ?>

                        <?php if ($canRequest): ?>

                            <li>
                                <a
                                    class="dropdown-item"
                                    hx-get="<?= $adminLink . 'request-confirm/' . $exit['id'] ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                 hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.request') ?>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>

                        <?php endif; ?>

                        <?php if ($canReview): ?>

                            <li>
                                <a
                                    class="dropdown-item"
                                    hx-get="<?= $adminLink . 'review/' . $exit['id'] ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.review') ?>
                                </a>
                            </li>

                            <?php if (! empty($canReviewAll) && $status !== 'draft'): ?>

                                <li><hr class="dropdown-divider"></li>

                                <?php if (in_array($status, ['interview_completed', 'clearing', 'completed', 'terminated'], true)): ?>
                                    <li>
                                        <a class="dropdown-item" href="<?= $adminLink . 'clearance/list/' . ($exit['hash_id'] ?? $exit['id']) ?>">
                                            <?= lang('Hr.clearance') ?>
                                        </a>
                                    </li>

                                    <?php if (in_array($status, ['completed', 'cleared', 'terminated'], true)): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                hx-get="<?= $adminLink . 'exit-interview/' . ($exit['hash_id'] ?? $exit['id']) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.statusExitInterview') ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if ($canApproveExit): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a
                                    class="dropdown-item"
                                    href="#"
                                    hx-target="#modals-container"
                                    hx-get="<?= $adminLink . 'approve-confirm/' . $exit['id'] ?>"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad if #modal != null wait 5ms then add .show to #modal end if #modal-backdrop != null wait 5ms then add .show to #modal-backdrop end">
                                    <?= lang('Hr.approve') ?>
                                </a>
                            </li>
                                                        <li><hr class="dropdown-divider"></li>

                            <li>
                                <a
                                    class="dropdown-item"
                                    href="#"
                                    hx-get="<?= $adminLink . 'back-to-draft-confirm/' . $exit['id'] ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.backToDraft') ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if ($canBackToDraft): ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a
                                    class="dropdown-item"
                                    href="<?= $adminLink . 'back-to-draft/' . $exit['id'] ?>"
                                    hx-get="<?= $adminLink . 'back-to-draft-confirm/' . $exit['id'] ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                     hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.backToDraft') ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a
                                class="dropdown-item text-danger"
                                href="#"
                                hx-get="<?= $adminLink . 'delete/' . $exit['id'] ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                 hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.delete') ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>

<style>
    .badge.bg-purple {
        background-color: #6f42c1 !important;
        color: #fff !important;
    }
</style>
