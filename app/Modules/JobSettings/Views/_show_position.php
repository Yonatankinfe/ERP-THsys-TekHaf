<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.showPosition') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-1"><?= esc($position->title) ?></h4>
                <p class="text-muted mb-4"><?= esc($position->description ?? 'No description provided.') ?></p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.grade') ?></div>
                        <div class="fw-semibold"><?= esc($position->grade_code ?? '—') ?> <?= esc($position->grade_name ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.level') ?></div>
                        <div class="fw-semibold">
                            <?= $position->level_number ? 'Level ' . esc($position->level_number) : '—' ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.department') ?></div>
                        <div class="fw-semibold"><?= esc($position->department ?? '—') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small">Status</div>
                        <?php if ($position->is_active): ?>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">Active</span>
                        <?php else: ?>
                            <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">Inactive</span>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small">Created</div>
                        <div><?= $position->created_at ? esc(date('M d, Y', strtotime($position->created_at))) : '—' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small">Updated</div>
                        <div><?= $position->updated_at ? esc(date('M d, Y', strtotime($position->updated_at))) : '—' ?></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show" id="modal-backdrop"></div>