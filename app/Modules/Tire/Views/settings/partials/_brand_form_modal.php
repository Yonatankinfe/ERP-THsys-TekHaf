<?php

$editing = $brand !== null;
$action = $editing
    ? url_to('tire-brand-update', esc($brand->hash_id))
    : url_to('tire-brand-store');
$selectedCategoryHash = old('category_hash_id', $selectedCategoryHash ?? '');
$selectedCategory = null;
foreach ($categories as $categoryOption) {
    if ((string) $categoryOption->hash_id === (string) $selectedCategoryHash) {
        $selectedCategory = $categoryOption;
        break;
    }
}
$truckLimitPlaceholder = $selectedCategory?->effective_truck_limit_km !== null
    ? (string) $selectedCategory->effective_truck_limit_km
    : '';
$totalLifePlaceholder = $selectedCategory?->effective_total_life_km !== null
    ? (string) $selectedCategory->effective_total_life_km
    : '';
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true"
    aria-labelledby="tireBrandModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-tag' ?>"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireBrandModalTitle">
                            <?= esc(lang($editing ? 'Tire.editBrand' : 'Tire.addBrand')) ?>
                        </h2>
                        <p class="text-muted small mb-0"><?= esc(lang('Tire.brandPageIntro')) ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>"
                hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_name">
                                        <?= esc(lang('Tire.brandName')) ?> <span class="text-danger">*</span>
                                    </label>
                                    <input class="form-control rounded-3" id="brand_name" name="brand_name"
                                        type="text" maxlength="120" required autocomplete="off"
                                        value="<?= esc(old('brand_name', $brand->brand_name ?? '')) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_category_hash_id">
                                        <?= esc(lang('Tire.brandCategory')) ?> <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select rounded-3" id="brand_category_hash_id"
                                        name="category_hash_id" required <?= $categories === [] ? 'disabled' : '' ?>>
                                        <option value=""><?= esc(lang('Tire.chooseBrandCategory')) ?></option>
                                        <?php foreach ($categories as $categoryOption): ?>
                                            <option value="<?= esc($categoryOption->hash_id) ?>"
                                                data-truck-limit="<?= $categoryOption->effective_truck_limit_km !== null ? (int) $categoryOption->effective_truck_limit_km : '' ?>"
                                                data-total-life="<?= $categoryOption->effective_total_life_km !== null ? (int) $categoryOption->effective_total_life_km : '' ?>"
                                                <?= (string) $categoryOption->hash_id === (string) $selectedCategoryHash ? 'selected' : '' ?>>
                                                <?= esc($categoryOption->category_name) ?>
                                                <?= ! $categoryOption->is_active ? '(' . esc(lang('Tire.inactive')) . ')' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium" for="brand_description">
                                        <?= esc(lang('Tire.description')) ?>
                                    </label>
                                    <textarea class="form-control rounded-3" id="brand_description"
                                        name="description" rows="3" maxlength="2000"
                                        placeholder="<?= esc(lang('Tire.brandDescriptionPlaceholder')) ?>"
                                    ><?= esc(old('description', $brand->description ?? $brand->remarks ?? '')) ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_truck_limit">
                                        <?= esc(lang('Tire.truckLimitOverride')) ?>
                                    </label>
                                    <div class="input-group">
                                        <input class="form-control rounded-start-3" id="brand_truck_limit"
                                            name="truck_limit_km" type="number" min="1" step="1"
                                            value="<?= esc(old('truck_limit_km', $brand->truck_limit_km ?? '')) ?>"
                                            placeholder="<?= esc($truckLimitPlaceholder) ?>">
                                        <span class="input-group-text rounded-end-3">km</span>
                                    </div>
                                    <div class="form-text"><?= esc(lang('Tire.brandLimitOverrideHint')) ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_total_life">
                                        <?= esc(lang('Tire.totalLifeOverride')) ?>
                                    </label>
                                    <div class="input-group">
                                        <input class="form-control rounded-start-3" id="brand_total_life"
                                            name="total_life_km" type="number" min="1" step="1"
                                            value="<?= esc(old('total_life_km', $brand->total_life_km ?? '')) ?>"
                                            placeholder="<?= esc($totalLifePlaceholder) ?>">
                                        <span class="input-group-text rounded-end-3">km</span>
                                    </div>
                                    <div class="form-text"><?= esc(lang('Tire.brandLimitOverrideHint')) ?></div>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch tire-policy-active-switch">
                                        <input class="form-check-input" id="brand_is_active" name="is_active"
                                            type="checkbox" value="1"
                                            <?= old('is_active', $brand->is_active ?? true) ? 'checked' : '' ?>>
                                        <div class="tire-policy-active-copy">
                                            <label class="form-check-label fw-medium" for="brand_is_active">
                                                <?= esc(lang('Tire.active')) ?>
                                            </label>
                                            <div class="form-text mt-0"><?= esc(lang('Tire.brandActiveHint')) ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if ($categories === []): ?>
                            <div class="alert alert-info rounded-3 mt-3 mb-0" role="status">
                                <strong><?= esc(lang('Tire.noBrandCategories')) ?>.</strong>
                                <?= esc(lang('Tire.noBrandCategoriesBody')) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold"
                        <?= $categories === [] ? 'disabled' : '' ?>>
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner"
                            role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i>
                        <?= esc(lang('Tire.saveBrand')) ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()">
                        <?= esc(lang('Tire.cancel')) ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
