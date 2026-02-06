<div class="modal fade show" id="modal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('JobSettings.showLevel') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    onclick="document.getElementById('modal').remove(); document.getElementById('modal-backdrop').remove();"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <div class="text-muted text-uppercase small">Grade</div>
                    <div class="fw-semibold"><?= esc($grade->code ?? 'N/A') ?> - <?= esc($grade->name ?? '') ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted text-uppercase small">Level</div>
                    <div class="fw-semibold">Level <?= esc($level->level_number) ?></div>
                </div>
                <div class="mb-3">
                    <div class="text-muted text-uppercase small"><?= lang('JobSettings.salary') ?></div>
                    <div class="fw-semibold"><?= number_format((float) $level->salary, 2) ?></div>
                </div>
                <div>
                    <div class="text-muted text-uppercase small"><?= lang('JobSettings.description') ?></div>
                    <p class="mb-0"><?= esc($level->description ?? '—') ?></p>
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

