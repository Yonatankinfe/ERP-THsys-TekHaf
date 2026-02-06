<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.showGrade') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"><?= esc($grade->code) ?></span>
                    <h4 class="mb-1 mt-2"><?= esc($grade->name) ?></h4>
                    <p class="text-muted mb-0"><?= esc($grade->description ?? 'No description provided.') ?></p>
                </div>

                <hr>

                <h6 class="text-uppercase text-muted fw-semibold mb-3">Levels</h6>
                <?php if (empty($levels)): ?>
                    <p class="text-muted mb-0">No levels defined for this grade.</p>
                <?php else: ?>
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <?php foreach ($levels as $level): ?>
                            <div class="col">
                                <div class="border rounded-3 p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">Level <?= esc($level->level_number) ?></span>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">
                                            <?= number_format((float) $level->salary, 2) ?>
                                        </span>
                                    </div>
                                    <p class="small text-muted mb-0"><?= esc($level->description ?? '—') ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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

