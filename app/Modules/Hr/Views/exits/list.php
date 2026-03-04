<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $canReviewAll = $canReviewAll ?? false; ?>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.exitRequests') ?></h2>
        </div>
        <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                <?php if (! empty($employee)): ?>
                    <button
                        class="btn btn-primary rounded-pill"
                        hx-get="<?= $adminLink . 'requestExit/' . $employee->hash_id ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML">
                        <?= lang('Hr.newExitRequest') ?>
                    </button>
                <?php endif; ?>
                <?php if (function_exists('auth') && auth()->user() && auth()->user()->inGroup('superadmin')): ?>
                    <a
                        href="<?= $adminLink . 'clearance-templates' ?>"
                        class="btn btn-primary rounded-pill">
                        <?= lang('Hr.clearanceTemplatesTitle') ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</x-page-head>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <?php if ($canReviewAll): ?>
                        <th><?= lang('Hr.name') ?></th>
                    <?php endif; ?>
                    <th><?= lang('Hr.type') ?></th>
                    <th><?= lang('Hr.requestedAt') ?></th>
                    <th><?= lang('Hr.lastWorkingDate') ?></th>
                    <th><?= lang('Hr.status') ?></th>
                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($exits)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted"><?= lang('Hr.noExitRequestsFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($exits as $exit): ?>
                        <tr>
                            <?php if ($canReviewAll): ?>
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

                                switch ($status) {
                                    case 'draft':
                                        $statusClass = 'bg-secondary';
                                        break;
                                    case 'submitted':
                                        $statusClass = 'bg-warning text-dark';
                                        break;
                                    case 'clearing':
                                    case 'in_clearance':
                                        $statusClass = 'bg-info text-dark';
                                        break;
                                    case 'completed':
                                    case 'cleared':
                                        $statusClass = 'bg-primary';
                                        break;
                                    case 'approved':
                                        $statusClass = 'bg-success';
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
                                    <?= esc($statusRaw) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php
                                    $currentEmployeeId = $currentEmployeeId ?? null;
                                    $ownsExit          = ! empty($currentEmployeeId)
                                        && (int) $currentEmployeeId === (int) ($exit['employee_id'] ?? 0);

                                    $canEdit        = $status === 'draft' && $ownsExit;
                                    $canRequest     = $status === 'draft' && $ownsExit;
                                    $canBackToDraft = $status === 'submitted' && $ownsExit;
                                    $canReview      = $canReviewAll || $ownsExit;
                                ?>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <?php if ($canEdit): ?>

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    hx-get="<?= $adminLink . 'edit/' . $exit['id'] ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML">
                                                    <?= lang('Hr.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if ($canRequest): ?>
                                                                                        <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    hx-get="<?= $adminLink . 'request-confirm/' . $exit['id'] ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                >
                                                    Request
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
                                                    hx-swap="innerHTML">
                                                    <?= lang('Hr.review') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php if ($canReviewAll && $status !== 'draft'): ?>
                                                                                        <li><hr class="dropdown-divider"></li>

                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="<?= $adminLink . 'clearance/' . ($exit['hash_id'] ?? $exit['id']) ?>">
                                                    <?= lang('Hr.clearance') ?>
                                                </a>
                                            </li>
                                            <?php if ($status !== 'approved'): ?>
                                                                                            <li><hr class="dropdown-divider"></li>

                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        hx-get="<?= $adminLink . 'exit-questionnaire/' . ($exit['hash_id'] ?? $exit['id']) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML">
                                                        Exit Questionnaire
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <?php if ($canBackToDraft): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="<?= $adminLink . 'back-to-draft/' . $exit['id'] ?>">
                                                    Back to draft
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
                                                hx-swap="innerHTML">
                                                <?= lang('Hr.delete') ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->endSection() ?>
