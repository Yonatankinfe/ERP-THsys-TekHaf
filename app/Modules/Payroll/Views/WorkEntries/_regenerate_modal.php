<!-- Regenerate Work Entries Modal -->
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div id="modal" class="modal fade show" style="display:block;" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm">

            <form action="<?= site_url(ADMIN_AREA . '/payroll/work-entries/generate') ?>" method="post" id="regenerateForm">
                <?= csrf_field() ?>
                <input type="hidden" name="existing_batch_id" id="existing_batch_id" value="">
                <input type="hidden" name="start_date" id="start_date" value="">
                <input type="hidden" name="end_date" id="end_date" value="">

                <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
                    <div>
                        <h5 class="modal-title d-flex align-items-center" id="regenerateModalLabel">
                            <span class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                <i data-lucide="refresh-ccw" class="text-primary" style="width: 18px; height: 18px;"></i>
                            </span>
                            <span>Regenerate work entries</span>
                        </h5>
                    </div>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" onclick="closeModal()"></button>
                </div>

                <div class="modal-body px-4 py-3">

                    <div class="mb-3">
                        <label for="existing_batch_select" class="form-label">Work entry range</label>
                        <select class="form-select" id="existing_batch_select" required>
                            <option value="">Select work entry range</option>
                            <?php if (! empty($overlappingBatches ?? [])): ?>
                                <?php foreach (($overlappingBatches ?? []) as $b): ?>
                                    <?php
                                        $bid = (int) ($b->id ?? 0);
                                        $bstart = (string) ($b->start_date ?? '');
                                        $bend = (string) ($b->end_date ?? '');
                                        $blabel = ($bstart !== '' && $bend !== '') ? ($bstart . ' to ' . $bend) : ('Batch #' . $bid);
                                    ?>
                                    <option value="<?= $bid ?>" data-start="<?= esc($bstart) ?>" data-end="<?= esc($bend) ?>">
                                        <?= esc($blabel) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="form-text">This will add missing work entries for the selected batch (e.g. employees hired after the batch was generated). Existing entries will not be duplicated.</div>
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary rounded-pill" id="regenerateBtn">
                        <span id="regenerateBtnText">Regenerate</span>
                    </button>

                    <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>

                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const batchSelect = document.getElementById('existing_batch_select');
    const existingBatchIdInput = document.getElementById('existing_batch_id');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const form = document.getElementById('regenerateForm');

    if (!batchSelect || !existingBatchIdInput || !startInput || !endInput || !form) {
        return;
    }

    batchSelect.addEventListener('change', function () {
        const opt = batchSelect.options[batchSelect.selectedIndex];
        const bid = opt ? (opt.value || '') : '';
        const start = opt ? (opt.getAttribute('data-start') || '') : '';
        const end = opt ? (opt.getAttribute('data-end') || '') : '';

        existingBatchIdInput.value = bid ? String(bid) : '';
        startInput.value = start;
        endInput.value = end;
    });

    form.addEventListener('submit', function (e) {
        if (!existingBatchIdInput.value) {
            e.preventDefault();
            return;
        }

        try {
            showWorkEntryGenerationLoader();
        } catch (err) {
            // ignore
        }

        closeModal();
    });
})();
</script>
