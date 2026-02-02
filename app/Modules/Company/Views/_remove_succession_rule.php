<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.deleteSuccessionRule') ?></h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <div class="modal-body border-0">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5><?= lang('Company.areYouSure') ?></h5>
                    <p class="mb-3"><?= lang('Company.deleteRuleWarning') ?></p>
                    <div class="alert alert-light border">
                        <strong><?= esc($successionRule->rule_name) ?></strong><br>
                        <small class="text-muted">
                            <?= lang('Company.from') ?>: <?= esc($successionRule->from_position_title) ?> → 
                            <?= lang('Company.to') ?>: <?= esc($successionRule->to_position_title) ?>
                        </small>
                    </div>
                    <p class="text-danger small"><?= lang('Company.actionCannotUndone') ?></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <form action="<?= site_url(ADMIN_AREA . '/settings/company/succession-rules/remove/' . $successionRule->hash_id) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger rounded-pill"><?= lang('Company.deleteSuccessionRuleBtn') ?></button>
                </form>
                <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
            </div>
        </div>
    </div>
</div>

<script>
    function closeModal() {
        document.getElementById('modal-backdrop').remove();
        document.getElementById('modal').remove();
        document.body.classList.remove('modal-open');
    }
</script>