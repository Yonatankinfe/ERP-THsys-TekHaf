<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form action="<?= $adminLink . 'removePositionAssignment/' . (int) $assignment->id ?>" method="post">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-trash me-2"></i> <?= lang('Hr.delete') ?>
                    </h5>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <?= lang('Hr.areYouSure') ?? 'Are you sure you want to remove this position assignment? This action cannot be undone.' ?>
                        </div>
                    </div>
                    <p class="mb-0 small text-muted">
                        <?= esc($assignment->position_title ?? '') ?>
                        <?php if (! empty($assignment->start_date)): ?>
                            (<?= esc($assignment->start_date) ?><?php if (! empty($assignment->end_date)): ?> - <?= esc($assignment->end_date) ?><?php else: ?> - <?= lang('Hr.current') ?? 'Current' ?><?php endif; ?>)
                        <?php endif; ?>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <i class="bi bi-trash me-1"></i> <?= lang('Hr.delete') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
