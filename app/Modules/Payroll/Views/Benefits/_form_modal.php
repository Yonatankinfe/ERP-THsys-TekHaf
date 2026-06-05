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

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label d-block"><?= lang('Benefits.includeIn') ?></label>
                              <div class="mt-2">
    <?php
        $includeInOptions = [
            'payroll-sheet'  => lang('Benefits.payrollSheet'),
            'income-tax'     => lang('Benefits.incomeTax'),
            'bank-summary'   => lang('Benefits.bankSummary'),
            'pension'        => lang('Benefits.pensionReport'),
            'provident-fund' => lang('Benefits.providentFund'),
        ];
        $selectedOptions = explode(',', $benefit->include_in ?? '');
    ?>
    <div class="row row-cols-1 row-cols-md-2 g-2">
        <?php foreach ($includeInOptions as $value => $label): ?>
            <div class="col">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="include_in[]" value="<?= esc($value) ?>" id="include_<?= esc($value) ?>" <?= in_array($value, $selectedOptions) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="include_<?= esc($value) ?>">
                        <?= esc($label) ?>
                    </label>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
                                <?php if (has_error('include_in')) : ?>
                                    <div class="text-danger small"><?= error('include_in') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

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
