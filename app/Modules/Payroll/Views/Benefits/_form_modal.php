<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <?= ! is_null($benefit->id ?? null) ? lang('Benefits.editBenefit') : lang('Benefits.newBenefit') ?>
                </h5>
                <button
                    type="button"
                    class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    data-bs-dismiss="modal"
                    aria-label="<?= lang('Benefits.close') ?>"
                    onclick="closeModal()"
                ></button>
            </div>
            <form
                action="<?= $adminLink . 'save' ?>"
                method="post"
                autocomplete="off"
                onsubmit="var b=this.querySelector('#submit-btn'); if(b){b.disabled=true;b.innerHTML='<span class=&quot;spinner-border spinner-border-sm me-2&quot;></span><?= esc(lang('Benefits.loading')) ?>';} var f=this; setTimeout(function(){f.submit();},50); return false;"
            >
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <?php if (! is_null($benefit->id ?? null)) : ?>
                        <input type="hidden" name="id" value="<?= esc($benefit->id) ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label"><?= lang('Benefits.name') ?> <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?= old('name', $benefit->name ?? '') ?>"
                                    placeholder="e.g., Allowances"
                                    required
                                >
                                <?php if (has_error('name')) : ?>
                                    <div class="text-danger small"><?= error('name') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label"><?= lang('Benefits.status') ?> <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= old('status', $benefit->status ?? 'Active') === 'Active' ? 'selected' : '' ?>>
                                        <?= lang('Benefits.active') ?>
                                    </option>
                                    <option value="Inactive" <?= old('status', $benefit->status ?? '') === 'Inactive' ? 'selected' : '' ?>>
                                        <?= lang('Benefits.inactive') ?>
                                    </option>
                                </select>
                                <?php if (has_error('status')) : ?>
                                    <div class="text-danger small"><?= error('status') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Include In + per-report column order -->
                    <div class="mb-3">
                        <label class="form-label d-block"><?= lang('Benefits.includeIn') ?></label>
                        <?php
                            $includeInOptions = [
                                'payroll-sheet'  => lang('Benefits.payrollSheet'),
                                'income-tax'     => lang('Benefits.incomeTax'),
                                'bank-summary'   => lang('Benefits.bankSummary'),
                                'pension'        => lang('Benefits.pensionReport'),
                                'provident-fund' => lang('Benefits.providentFund'),
                            ];
                            $selectedOptions = array_filter(explode(',', $benefit->include_in ?? ''));
                            $sortOrders      = $sortOrders ?? [];
                        ?>
                        <div class="border rounded-3 overflow-hidden">
                            <?php $i = 0; foreach ($includeInOptions as $value => $label): $isChecked = in_array($value, $selectedOptions); ?>
                            <div
                                class="d-flex align-items-center gap-3 px-3 py-2 include-in-row<?= $isChecked ? ' bg-primary bg-opacity-10' : '' ?><?= $i > 0 ? ' border-top' : '' ?>"
                                id="row_<?= esc($value) ?>"
                            >
                                <!-- Checkbox + label -->
                                <div class="form-check mb-0 flex-grow-1">
                                    <input
                                        class="form-check-input include-in-cb"
                                        type="checkbox"
                                        name="include_in[]"
                                        value="<?= esc($value) ?>"
                                        id="include_<?= esc($value) ?>"
                                        data-tag="<?= esc($value) ?>"
                                        <?= $isChecked ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label fw-medium" for="include_<?= esc($value) ?>">
                                        <?= esc($label) ?>
                                    </label>
                                </div>

                                <!-- Column order — only visible when checked -->
                                <div
                                    id="so_wrap_<?= esc($value) ?>"
                                    class="d-flex align-items-center gap-2"
                                    style="<?= $isChecked ? '' : 'visibility:hidden;' ?>"
                                >
                                    <span class="text-muted small text-nowrap">Col. order</span>
                                    <input
                                        type="number"
                                        class="form-control form-control-sm text-center"
                                        name="report_sort_order[<?= esc($value) ?>]"
                                        id="so_<?= esc($value) ?>"
                                        value="<?= esc($sortOrders[$value] ?? '') ?>"
                                        min="1"
                                        placeholder="–"
                                        style="width:64px;"
                                        title="Column position in <?= esc($label) ?> report (1 = first)"
                                    >
                                </div>
                            </div>
                            <?php $i++; endforeach; ?>
                        </div>
                        <?php if (has_error('include_in')) : ?>
                            <div class="text-danger small mt-1"><?= error('include_in') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Benefit Items (many-to-many) -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label d-block"><?= lang('Benefits.benefitItems') ?></label>
                                <div class="row row-cols-1 row-cols-md-2 g-2">
                                    <?php foreach (($allBenefitTypes ?? []) as $bt) : ?>
                                        <div class="col">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="item_ids[]" value="<?= esc($bt->id) ?>" id="item_<?= esc($bt->id) ?>" <?= in_array($bt->id, $selectedItems ?? []) ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="item_<?= esc($bt->id) ?>">
                                                    <?= esc($bt->name ?? '') ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (has_error('item_ids')) : ?>
                                    <div class="text-danger small"><?= error('item_ids') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label"><?= lang('Benefits.description') ?></label>
                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="3"
                                    placeholder="<?= lang('Benefits.descriptionOptional') ?>"
                                ><?= old('description', $benefit->description ?? '') ?></textarea>
                                <?php if (has_error('description')) : ?>
                                    <div class="text-danger small"><?= error('description') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button id="submit-btn" type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('Benefits.saveBenefit') ?>
                    </button>
                    <button
                        type="button"
                        class="btn btn-light rounded-pill"
                        data-bs-dismiss="modal"
                        onclick="closeModal()"
                    >
                        <?= lang('Benefits.cancel') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    document.querySelectorAll('.include-in-cb').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var row  = document.getElementById('row_' + cb.dataset.tag);
            var wrap = document.getElementById('so_wrap_' + cb.dataset.tag);

            // Highlight the row
            if (row) {
                row.classList.toggle('bg-primary', cb.checked);
                row.classList.toggle('bg-opacity-10', cb.checked);
            }

            // Show/hide (using visibility so layout doesn't jump)
            if (wrap) {
                wrap.style.visibility = cb.checked ? '' : 'hidden';
                if (! cb.checked) {
                    var inp = wrap.querySelector('input[type="number"]');
                    if (inp) inp.value = '';
                }
            }
        });
    });
})();
</script>
