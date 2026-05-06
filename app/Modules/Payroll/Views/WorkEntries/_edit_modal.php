<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <?php $isApproved = (($workEntry->status ?? '') === 'Approved'); ?>
                <h5 class="modal-title d-flex align-items-center">
                    <span class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        <i data-lucide="<?= $isApproved ? 'eye' : 'edit-2' ?>" class="text-primary" style="width: 18px; height: 18px;"></i>
                    </span>
                    <span><?= $isApproved ? 'Show work entry' : lang('WorkEntries.editWorkEntry') ?></span>
                </h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 py-3">
                <?= view($workEntriesView . 'form', [
                    'workEntry' => $workEntry,
                    'employee' => $employee,
                    'adminLink' => $adminLink,
                    'companyWorkSettings' => $companyWorkSettings,
                    'isModal' => true,
                    'readOnly' => $isApproved,
                    'errors' => $errors ?? [],
                ]) ?>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <?php if (! $isApproved && auth()->user()->can('workentries.edit')): ?>
                    <button type="submit" class="btn btn-primary rounded-pill" form="workEntryForm">
                        <?= lang('WorkEntries.saveChanges') ?>
                    </button>
                <?php endif; ?>
                <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">
                    <?= $isApproved ? lang('WorkEntries.back') : lang('WorkEntries.cancel') ?>
                </button>
            </div>
        </div>
    </div>
</div>
