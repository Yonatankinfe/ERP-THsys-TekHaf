<div id="modal-backdrop" class="modal-backdrop fade bg-dark" style="display:block; opacity: .4;" onclick="closeModal()"></div>

<div class="modal fade" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form
            id="clearance-update-confirm-form"
            method="post"
            action="<?= $adminLink . 'clearance/update/' . (int) ($item['id'] ?? 0) ?>"
            hx-post="<?= $adminLink . 'clearance/update/' . (int) ($item['id'] ?? 0) ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML">
            <?= csrf_field() ?>

            <input type="hidden" name="status" value="<?= esc((string) ($status ?? '')) ?>">
            <input type="hidden" name="notes" value="<?= esc((string) ($notes ?? '')) ?>">
            <input type="hidden" name="exit_hash" value="<?= esc((string) ($exit_hash ?? '')) ?>">

            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0"><?= lang('Hr.clearanceConfirmUpdateTitle') ?></h5>
                            <div class="text-muted small"><?= lang('Hr.clearanceConfirmUpdateSubtitle') ?></div>
                        </div>
                    </div>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                    </div>

                <div class="modal-body pt-3">
                    <div class="alert alert-light border d-flex gap-2 mb-3" role="alert">
                        <i class="bi bi-info-circle"></i>
                        <div>
                            <?= lang('Hr.clearanceConfirmUpdateAlert') ?>
                        </div>
                    </div>

                    <div class="border rounded-3 p-3 bg-light">
                        <div class="row g-3 align-items-start">
                            <div class="col-12">
                                <div class="text-muted small"><?= lang('Hr.clearanceConfirmUpdateDepartment') ?></div>
                                <div class="fw-semibold">
                                    <?= esc(mb_strtoupper((string) ($item['item_type'] ?? ''))) ?>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-muted small"><?= lang('Hr.clearanceConfirmUpdateItem') ?></div>
                                <div class="fw-semibold">
                                    <?= esc((string) ($item['label'] ?? '')) ?>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-muted small"><?= lang('Hr.clearanceConfirmUpdateNewStatus') ?></div>
                                <div class="fw-semibold">
                                    <?= esc((string) ($status ?? '')) ?>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-muted small"><?= lang('Hr.clearanceConfirmUpdateNotes') ?></div>
                                <div class="fw-semibold" style="white-space: pre-wrap;">
                                    <?= esc((string) ($notes ?? '')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button id="clearance-update-confirm-save-btn" type="submit" class="btn btn-primary rounded-pill px-4">
                        <span class="btn-label"><?= lang('Hr.confirm') ?></span>
                        <span class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var form = document.getElementById('clearance-update-confirm-form');
        var btn = document.getElementById('clearance-update-confirm-save-btn');
        if (!form || !btn) return;

        var label = btn.querySelector('.btn-label');
        var spinner = btn.querySelector('.spinner-border');
        var originalText = label ? label.textContent : '';

        function setLoading(isLoading) {
            if (isLoading) {
                btn.disabled = true;
                btn.classList.add('disabled');
                btn.setAttribute('aria-disabled', 'true');
                if (label) label.textContent = '<?= esc(lang('Hr.saving')) ?>';
                if (spinner) spinner.classList.remove('d-none');
            } else {
                btn.disabled = false;
                btn.classList.remove('disabled');
                btn.removeAttribute('aria-disabled');
                if (label) label.textContent = originalText;
                if (spinner) spinner.classList.add('d-none');
            }
        }

        form.addEventListener('htmx:beforeRequest', function (evt) {
            if (evt.target !== form) return;
            setLoading(true);
        });

        form.addEventListener('htmx:afterRequest', function (evt) {
            if (evt.target !== form) return;
            setLoading(false);
        });

        form.addEventListener('htmx:responseError', function (evt) {
            if (evt.target !== form) return;
            setLoading(false);
        });
    })();
</script>
