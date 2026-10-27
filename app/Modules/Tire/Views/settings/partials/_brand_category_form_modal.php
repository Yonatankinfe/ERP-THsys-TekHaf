<?php
$editing = $category !== null;
$action = $editing
    ? url_to('tire-brand-category-update', esc($category->hash_id))
    : url_to('tire-brand-category-store');
$basis = old('policy_basis', $category->policy_basis ?? 'premium');
$defaults = $policyDefaults ?? ['premium' => ['truck_limit_km' => null, 'total_life_km' => null], 'china' => ['truck_limit_km' => null, 'total_life_km' => null]];
$selectedDefaults = $defaults[$basis] ?? ['truck_limit_km' => null, 'total_life_km' => null];
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tireBrandCategoryModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-layer-group' ?>"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireBrandCategoryModalTitle"><?= $editing ? lang('Tire.editBrandCategory') : lang('Tire.addBrandCategory') ?></h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.brandCategoryModalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <?php if ($editing): ?>
                                <div class="mb-3"><span class="small text-muted"><?= lang('Tire.brandCategoryId') ?></span>
                                    <span class="badge rounded-pill bg-light text-secondary border ms-2">#<?= esc(str_pad((string) $category->id, 6, '0', STR_PAD_LEFT)) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_category_name"><?= lang('Tire.brandCategoryName') ?> *</label>
                                    <input class="form-control rounded-3" id="brand_category_name" name="category_name" type="text" maxlength="100" required autocomplete="off"
                                        value="<?= esc(old('category_name', $category->category_name ?? '')) ?>" placeholder="<?= esc(lang('Tire.brandCategoryName')) ?>">
                                    <div class="form-text"><?= lang('Tire.categoryExamples') ?></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="brand_category_basis"><?= lang('Tire.policyBasis') ?> *</label>
                                    <select class="form-select rounded-3" id="brand_category_basis" name="policy_basis" required>
                                        <option value="premium" <?= $basis === 'premium' ? 'selected' : '' ?>><?= lang('Tire.premiumPolicy') ?></option>
                                        <option value="china" <?= $basis === 'china' ? 'selected' : '' ?>><?= lang('Tire.chinaPolicy') ?></option>
                                        <option value="custom" <?= $basis === 'custom' ? 'selected' : '' ?>><?= lang('Tire.customLimits') ?></option>
                                    </select>
                                    <div class="form-text"><?= lang('Tire.policyBasisHint') ?></div>
                                </div>
                                <div class="col-12" id="brand-category-policy-defaults" data-category-policy-defaults="<?= esc(json_encode($defaults, JSON_THROW_ON_ERROR), 'attr') ?>">
                                    <div class="rounded-3 border bg-light-subtle p-3">
                                        <div class="small text-muted mb-2"><?= lang('Tire.policyDefault') ?> · <span data-default-label></span></div>
                                        <div class="row g-3">
                                            <div class="col-sm-6"><span class="small text-muted d-block"><?= lang('Tire.truckLimitKm') ?></span><strong data-default-truck><?= $selectedDefaults['truck_limit_km'] !== null ? number_format((int) $selectedDefaults['truck_limit_km']) . ' km' : '—' ?></strong></div>
                                            <div class="col-sm-6"><span class="small text-muted d-block"><?= lang('Tire.totalLifeKm') ?></span><strong data-default-total><?= $selectedDefaults['total_life_km'] !== null ? number_format((int) $selectedDefaults['total_life_km']) . ' km' : '—' ?></strong></div>
                                        </div>
                                        <div class="small text-muted mt-2 <?= $selectedDefaults['truck_limit_km'] !== null && $selectedDefaults['total_life_km'] !== null ? 'd-none' : '' ?>" data-default-missing><?= lang('Tire.brandPolicyDefaultsUnavailable') ?></div>
                                    </div>
                                </div>
                                <div class="col-12 d-none" id="brand-category-custom-limits">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium" for="category_truck_limit"><?= lang('Tire.truckLimitKm') ?> *</label>
                                            <div class="input-group"><input class="form-control rounded-start-3" id="category_truck_limit" name="truck_limit_km" type="number" min="1" step="1" maxlength="10"
                                                value="<?= esc(old('truck_limit_km', $category->truck_limit_km ?? '')) ?>"><span class="input-group-text rounded-end-3">km</span></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium" for="category_total_life"><?= lang('Tire.totalLifeKm') ?> *</label>
                                            <div class="input-group"><input class="form-control rounded-start-3" id="category_total_life" name="total_life_km" type="number" min="1" step="1" maxlength="10"
                                                value="<?= esc(old('total_life_km', $category->total_life_km ?? '')) ?>"><span class="input-group-text rounded-end-3">km</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium" for="brand_category_remarks"><?= lang('Tire.remarks') ?></label>
                                    <textarea class="form-control rounded-3" id="brand_category_remarks" name="remarks" rows="2" maxlength="2000" placeholder="<?= esc(lang('Tire.categoryRemarksPlaceholder')) ?>"><?= esc(old('remarks', $category->remarks ?? '')) ?></textarea>
                                </div>
                                <div class="col-12">
                                    <input type="hidden" name="is_active" value="0">
                                    <div class="form-check form-switch tire-policy-active-switch">
                                        <input class="form-check-input" id="brand_category_is_active" name="is_active" type="checkbox" value="1" <?= old('is_active', $category->is_active ?? true) ? 'checked' : '' ?>>
                                        <div class="tire-policy-active-copy">
                                            <label class="form-check-label fw-medium" for="brand_category_is_active"><?= lang('Tire.active') ?></label>
                                            <div class="form-text mt-0"><?= lang('Tire.categoryActiveHint') ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.saveBrandCategory') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
