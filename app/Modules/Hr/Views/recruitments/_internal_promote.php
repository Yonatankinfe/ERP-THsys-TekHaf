<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form method="post" action="<?= esc($formAction) ?>">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">
                        Are you sure you want to promote
                        <strong><?= esc(trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''))) ?></strong>
                        to the position
                        <strong><?= esc($job->title ?? '') ?></strong>?
                    </p>
                    <p class="small text-muted mb-0">
                        This will mark the internal promotion application as promoted for this job.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success rounded-pill">Yes, Promote</button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
