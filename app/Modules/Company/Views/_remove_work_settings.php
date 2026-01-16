<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.deleteWorkSettings') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5><?= lang('Company.areYouSure') ?></h5>
                    <p class="text-muted">
                        <?= lang('Company.deleteWorkSettingsMessage') ?>:<br>
                        <strong><?= esc($workSettings->working_days) ?></strong><br>
                        <small><?= esc($workSettings->work_start_time) ?> - <?= esc($workSettings->work_end_time) ?></small>
                    </p>
                    <p class="text-danger small"><?= lang('Company.actionCannotBeUndone') ?></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
                <form action="<?= site_url(ADMIN_AREA . '/settings/company/RemoveWorkSettings/' . $workSettings->id) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger"><?= lang('Company.deleteWorkSettings') ?></button>
                </form>
            </div>
        </div>
    </div>
</div>