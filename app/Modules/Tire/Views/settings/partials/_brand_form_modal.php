<?php
$editing = $brand !== null;
$action = $editing
    ? url_to('tire-brand-update', esc($brand->hash_id))
    : url_to('tire-brand-store');
$selectedCategoryHash = old('category_hash_id', '');
if ($selectedCategoryHash === '' && $brand !== null) {
    foreach ($categories as $option) {
        if ((int) $option->id === (int) $brand->category_id) {
            $selectedCategoryHash = $option->hash_id;
            break;
        }
    }
}
$selectedCategory = null;
foreach ($categories as $option) {
    if ((string) $option->hash_id === (string) $selectedCategoryHash) {
        $selectedCategory = $option;
        break;
    }
}
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tireBrandModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-tag' ?>"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireBrandModalTitle"><?= $editing ? lang('Tire.editBrand') : lang('Tire.addBrand') ?></h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.brandModalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3">
                    <div class="card border-0 shadow-sm rounded-4 bg-white"><div class="card-body p-4">
                        <?php if ($editing): ?>
                            <div class="mb-3"><span class="small text-muted"><?= lang('Tire.brandId') ?></span>
                                <span class="badge rounded-pill bg-light text-secondary border ms-2">#<?= esc(str_pad((string) $brand->id, 6, '0', STR_PAD_LEFT)) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (empty($categories)): ?>
                            <div class="alert alert-info rounded-3 mb-3"><strong><?= lang('Tire.noBrandCategories') ?>.</strong> <?= lang('Tire.noBrandCategoriesBody') ?></div>
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="brand_name"><?= lang('Tire.brandName') ?> *</label>
                                <input class="form-control rounded-3" id="brand_name" name="brand_name" type="text" maxlength="120" required autocomplete="off"
                                    value="<?= esc(old('brand_name', $brand->brand_name ?? '')) ?>" placeholder="<?= esc(lang('Tire.brandName')) ?>">
                                <div class="form-text"><?= lang('Tire.brandExamples') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="brand_category_hash_id"><?= lang('Tire.brandCategory') ?> *</label>
                                <select class="form-select rounded-3" id="brand_category_hash_id" name="category_hash_id" required <?= empty($categories) ? 'disabled' : '' ?>>
                                    <option value=""><?= lang('Tire.chooseBrandCategory') ?></option>
                                    <?php foreach ($categories as $option): ?>
                                        <option value="<?= esc($option->hash_id) ?>" data-truck-limit="<?= $option->effective_truck_limit_km !== null ? (int) $option->effective_truck_limit_km : '' ?>"
                                            data-total-life="<?= $option->effective_total_life_km !== null ? (int) $option->effective_total_life_km : '' ?>"
                                            data-policy-basis="<?= esc($option->policy_basis) ?>"
                                            <?= (string) $option->hash_id === (string) $selectedCategoryHash ? 'selected' : '' ?>><?= esc($option->category_name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="rounded-3 border bg-light-subtle p-3" id="brand-category-limits-preview"
                                    data-policy-default-label="<?= esc(lang('Tire.policyDefault')) ?>" data-category-default-label="<?= esc(lang('Tire.customDefault')) ?>">
                                    <div class="small text-muted mb-2"><span data-brand-category-source><?= lang($selectedCategory?->policy_basis === 'custom' ? 'Tire.customDefault' : 'Tire.policyDefault') ?></span> · <span data-brand-category-name><?= esc($selectedCategory?->category_name ?? '—') ?></span></div>
                                    <div class="row g-3">
                                        <div class="col-sm-6"><span class="small text-muted d-block"><?= lang('Tire.truckLimitKm') ?></span><strong data-brand-category-truck><?= $selectedCategory?->effective_truck_limit_km !== null ? number_format((int) $selectedCategory->effective_truck_limit_km) . ' km' : '—' ?></strong></div>
                                        <div class="col-sm-6"><span class="small text-muted d-block"><?= lang('Tire.totalLifeKm') ?></span><strong data-brand-category-total><?= $selectedCategory?->effective_total_life_km !== null ? number_format((int) $selectedCategory->effective_total_life_km) . ' km' : '—' ?></strong></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="brand_truck_limit"><?= lang('Tire.truckLimitOverride') ?></label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="brand_truck_limit" name="truck_limit_km" type="number" min="1" step="1" maxlength="10"
                                    value="<?= esc(old('truck_limit_km', $brand->truck_limit_km ?? '')) ?>" placeholder="<?= $selectedCategory?->effective_truck_limit_km !== null ? esc((string) $selectedCategory->effective_truck_limit_km) : '' ?>"><span class="input-group-text rounded-end-3">km</span></div>
                                <div class="form-text"><?= lang('Tire.brandLimitOverrideHint') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="brand_total_life"><?= lang('Tire.totalLifeOverride') ?></label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="brand_total_life" name="total_life_km" type="number" min="1" step="1" maxlength="10"
                                    value="<?= esc(old('total_life_km', $brand->total_life_km ?? '')) ?>" placeholder="<?= $selectedCategory?->effective_total_life_km !== null ? esc((string) $selectedCategory->effective_total_life_km) : '' ?>"><span class="input-group-text rounded-end-3">km</span></div>
                                <div class="form-text"><?= lang('Tire.brandLimitOverrideHint') ?></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium" for="brand_remarks"><?= lang('Tire.remarks') ?></label>
                                <textarea class="form-control rounded-3" id="brand_remarks" name="remarks" rows="2" maxlength="2000" placeholder="<?= esc(lang('Tire.brandRemarksPlaceholder')) ?>"><?= esc(old('remarks', $brand->remarks ?? '')) ?></textarea>
                            </div>
                            <div class="col-12">
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch tire-policy-active-switch">
                                    <input class="form-check-input" id="brand_is_active" name="is_active" type="checkbox" value="1" <?= old('is_active', $brand->is_active ?? true) ? 'checked' : '' ?>>
                                    <div class="tire-policy-active-copy">
                                        <label class="form-check-label fw-medium" for="brand_is_active"><?= lang('Tire.active') ?></label>
                                        <div class="form-text mt-0"><?= lang('Tire.brandActiveHint') ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" <?= empty($categories) ? 'disabled' : '' ?>>
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.saveBrand') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
