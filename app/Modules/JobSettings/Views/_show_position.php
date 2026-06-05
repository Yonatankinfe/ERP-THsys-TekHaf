<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div id="modal" class="modal fade" style="display:block;">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.showPosition') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div class="modal-body">
                <h4 class="mb-1"><?= esc($position->title) ?></h4>
                <p class="text-muted mb-4"><?= esc($position->description ?? 'No description provided.') ?></p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.grade') ?></div>
                        <div class="fw-semibold"><?= esc($position->grade_code ?? 'N/A') ?> <?= esc($position->grade_name ?? '') ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.level') ?></div>
                        <div class="fw-semibold">
                            <?= $position->level_number ? 'Level ' . esc($position->level_number) : 'N/A' ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small"><?= lang('JobSettings.department') ?></div>
                        <div class="fw-semibold"><?= esc($position->department ?? 'N/A') ?></div>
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
                        <div><?= $position->created_at ? esc(date('M d, Y', strtotime($position->created_at))) : 'N/A' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted text-uppercase small">Updated</div>
                        <div><?= $position->updated_at ? esc(date('M d, Y', strtotime($position->updated_at))) : 'N/A' ?></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>