<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Succession Rule</h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                    <h5>Are you sure?</h5>
                    <p class="mb-3">You are about to delete the succession rule:</p>
                    <div class="alert alert-light border">
                        <strong><?= esc($successionRule->rule_name) ?></strong><br>
                        <small class="text-muted">
                            From: <?= esc($successionRule->from_position_title) ?> → 
                            To: <?= esc($successionRule->to_position_title) ?>
                        </small>
                    </div>
                    <p class="text-danger small">This action cannot be undone.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <form action="<?= site_url(ADMIN_AREA . '/settings/company/succession-rules/remove/' . $successionRule->hash_id) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Delete Succession Rule</button>
                </form>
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