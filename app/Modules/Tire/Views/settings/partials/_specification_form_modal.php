<?php
use App\Modules\Tire\Constants\TireAxleTypes;
use App\Modules\Tire\Constants\TireSpecificationTypes;

$editing = $specification !== null;
$action = $editing ? url_to('tire-specification-update', esc($specification->hash_id)) : url_to('tire-specification-store');
$selectedBrandHash = old('brand_hash_id', $specification->brand_hash_id ?? '');
$selectedItemId = old('item_id', $specification->item_id ?? '');
$items = $items ?? [];
$activeItemCount = count(array_filter($items, static fn ($item): bool => (bool) $item->is_in_active));
$inactiveItems = array_values(array_filter($items, static fn ($item): bool => ! (bool) $item->is_in_active));
$selectedAxleTypes = old('suitable_axle_types', $specification?->suitable_axle_types ? explode(',', $specification->suitable_axle_types) : []);
if (! is_array($selectedAxleTypes)) {
    $selectedAxleTypes = [];
}
$pressureUnit = $policyDefaults['standard_tire_pressure_unit'] ?? 'bar';
$truckUnit = $policyDefaults['minimum_truck_tread_unit'] ?? 'mm';
$trailerUnit = $policyDefaults['minimum_trailer_tread_unit'] ?? 'mm';
$formatDefault = static fn ($value): string => $value === null ? '— ' : rtrim(rtrim(number_format((float) $value, 2, '.', ','), '0'), '.') . ' ';
$hasMissingPolicyDefault = $policyDefaults['standard_tire_pressure'] === null
    || $policyDefaults['minimum_truck_tread_depth'] === null
    || $policyDefaults['minimum_trailer_tread_depth'] === null;
$hasSavedOverride = $specification !== null && (
    $specification->standard_pressure !== null
    || $specification->minimum_truck_tread_mm !== null
    || $specification->minimum_trailer_tread_mm !== null
);
$showPolicyOverrides = $hasMissingPolicyDefault
    || $hasSavedOverride
    || (bool) old('show_policy_overrides', false);
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tireSpecificationModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content tire-specification-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-dharmachakra' ?>"></i></div>
                    <div>
                        <span class="tire-specification-form-eyebrow"><?= lang('Tire.specificationFormEyebrow') ?></span>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireSpecificationModalTitle"><?= $editing ? lang('Tire.editSpecification') : lang('Tire.addSpecification') ?></h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.specificationModalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form tire-specification-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <input type="hidden" id="show_policy_overrides" name="show_policy_overrides" value="<?= $showPolicyOverrides ? '1' : '0' ?>">
                <div class="modal-body px-4 pt-3 tire-specification-form__body">
                    <div class="card border-0 shadow-sm rounded-4 bg-white"><div class="card-body p-4">
                        <?php if (empty($brands)): ?>
                            <div class="alert alert-warning rounded-3 mb-3"><strong><?= lang('Tire.specificationNoActiveBrands') ?></strong> <?= lang('Tire.specificationNoActiveBrandsBody') ?></div>
                        <?php endif; ?>
                        <?php if (empty($items)): ?>
                            <div class="alert alert-warning rounded-3 mb-3">
                                <div class="fw-semibold">No Tire or Tyre inventory items found.</div>
                                <div class="small mt-1">Create an item in Item Master and assign it to the Tire category.</div>
                                <a class="btn btn-sm btn-outline-primary rounded-pill mt-3" href="<?= site_url(ADMIN_AREA . '/items') ?>" target="_blank" rel="noopener">Open Item Master</a>
                            </div>
                        <?php elseif ($activeItemCount === 0): ?>
                            <div class="alert alert-warning rounded-3 mb-3">
                                <div class="fw-semibold">Tire items found, but none are active.</div>
                                <div class="small mt-1">Set an item status to Active, then reopen this form.</div>
                                <div class="d-flex flex-wrap gap-2 mt-3"><?php foreach ($inactiveItems as $inactiveItem): ?><a class="btn btn-sm btn-outline-primary rounded-pill" href="<?= url_to('item-edit', (int) $inactiveItem->id) ?>" target="_blank" rel="noopener">Activate <?= esc($inactiveItem->code ?: $inactiveItem->title) ?></a><?php endforeach; ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="specification_brand_hash_id"><?= lang('Tire.brandName') ?> *</label>
                                <select class="form-select rounded-3" id="specification_brand_hash_id" name="brand_hash_id" required <?= empty($brands) ? 'disabled' : '' ?>>
                                    <option value=""><?= lang('Tire.chooseBrand') ?></option>
                                    <?php foreach ($brands as $option): ?>
                                        <option value="<?= esc($option->hash_id) ?>" data-brand-name="<?= esc($option->brand_name) ?>" <?= (string) $option->hash_id === (string) $selectedBrandHash ? 'selected' : '' ?>><?= esc($option->brand_name) ?><?= ! $option->is_active ? ' (' . lang('Tire.inactive') . ')' : '' ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="specification_item_id">Tire inventory item <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3" id="specification_item_id" name="item_id" required <?= empty($items) ? 'disabled' : '' ?>>
                                    <option value="">Choose a tire item</option>
                                    <?php foreach ($items as $item): ?>
                                        <?php $itemActive = (bool) $item->is_in_active; ?>
                                        <option value="<?= (int) $item->id ?>" <?= (string) $item->id === (string) $selectedItemId ? 'selected' : '' ?> <?= ! $itemActive && (string) $item->id !== (string) $selectedItemId ? 'disabled' : '' ?>><?= esc(trim(($item->code ? $item->code . ' — ' : '') . ($item->title ?? ''))) ?><?= $itemActive ? '' : ' — Inactive' ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">This link fills the item automatically when you register a physical tire.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="specification_tire_size"><?= lang('Tire.tireSize') ?> *</label>
                                <input class="form-control rounded-3" id="specification_tire_size" name="tire_size" type="text" minlength="3" maxlength="50" required autocomplete="off"
                                    value="<?= esc(old('tire_size', $specification->tire_size ?? '')) ?>" placeholder="12.00 x R20">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium" for="specification_tube_type"><?= lang('Tire.tubeType') ?> *</label>
                                <?php $tubeType = old('tube_type', $specification->tube_type ?? TireSpecificationTypes::DEFAULT_TUBE_TYPE); ?>
                                <select class="form-select rounded-3" id="specification_tube_type" name="tube_type" required>
                                    <?php foreach (TireSpecificationTypes::TUBE_LABELS as $tubeOption => $tubeLabel): ?>
                                        <option value="<?= esc($tubeOption) ?>" <?= $tubeType === $tubeOption ? 'selected' : '' ?>><?= lang($tubeLabel) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_ply_rating"><?= lang('Tire.plyRating') ?> *</label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="specification_ply_rating" name="ply_rating" type="number" min="1" max="999" step="1" required
                                    value="<?= esc(old('ply_rating', $specification->ply_rating ?? '')) ?>" placeholder="20"><span class="input-group-text rounded-end-3">PR</span></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_pattern"><?= lang('Tire.pattern') ?> *</label>
                                <input class="form-control rounded-3" id="specification_pattern" name="pattern" type="text" minlength="2" maxlength="100" required autocomplete="off"
                                    value="<?= esc(old('pattern', $specification->pattern ?? '')) ?>" placeholder="Rib, Lug, Complex">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_expected_distance"><?= lang('Tire.expectedDistance') ?> *</label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="specification_expected_distance" name="expected_distance_km" type="number" min="0.01" step="0.01" required
                                    value="<?= esc(old('expected_distance_km', $specification->expected_distance_km ?? '')) ?>" placeholder="90000"><span class="input-group-text rounded-end-3">km</span></div>
                                <div class="form-text"><?= lang('Tire.expectedDistanceHint') ?></div>
                            </div>
                            <div class="col-12">
                                
                                <fieldset class="tire-specification-axle-fieldset">
                                    <legend class="visually-hidden"><?= lang('Tire.axleSuitability') ?></legend>
                                    <div class="tire-specification-axle-choices">
                                        <?php foreach (TireAxleTypes::LABELS as $axleType => $axleLabel): ?>
                                            <label class="form-check tire-specification-axle-choice" for="specification_axle_<?= esc($axleType) ?>">
                                                <input class="form-check-input" id="specification_axle_<?= esc($axleType) ?>" name="suitable_axle_types[]" type="checkbox" value="<?= esc($axleType) ?>" <?= in_array($axleType, $selectedAxleTypes, true) ? 'checked' : '' ?>>
                                                <span class="tire-specification-axle-choice__name"><?= lang($axleLabel) ?></span>
                                                <i class="fas fa-check-circle tire-specification-axle-choice__check" aria-hidden="true"></i>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </fieldset>
                            </div>
                           
                            <div class="col-12">
                                <?php if ($hasMissingPolicyDefault): ?>
                                    <div class="alert alert-warning rounded-3 py-2 px-3 mb-3 small"><?= lang('Tire.specificationPolicyMissing') ?></div>
                                <?php endif; ?>
                                <div class="tire-specification-policy-card">
                                    <div class="tire-specification-policy-card__heading">
                                        <span class="tire-specification-policy-card__icon"><i class="fas fa-sliders-h"></i></span>
                                        <div><strong><?= lang('Tire.specificationPolicyDefaultsTitle') ?></strong><span><?= lang('Tire.specificationPolicyDefaultsIntro') ?></span></div>
                                    </div>
                                    <div class="tire-specification-policy-values">
                                        <div class="tire-specification-policy-value"><span><i class="fas fa-tachometer-alt"></i><?= lang('Tire.standardPressure') ?></span><strong><?= esc($formatDefault($policyDefaults['standard_tire_pressure'])) ?><?= esc($pressureUnit) ?></strong></div>
                                        <div class="tire-specification-policy-value"><span><i class="fas fa-truck"></i><?= lang('Tire.minimumTruckTread') ?></span><strong><?= esc($formatDefault($policyDefaults['minimum_truck_tread_depth'])) ?><?= esc($truckUnit) ?></strong></div>
                                        <div class="tire-specification-policy-value"><span><i class="fas fa-road"></i><?= lang('Tire.minimumTrailerTread') ?></span><strong><?= esc($formatDefault($policyDefaults['minimum_trailer_tread_depth'])) ?><?= esc($trailerUnit) ?></strong></div>
                                    </div>
                                </div>
                                <?php if (! $hasMissingPolicyDefault): ?>
                                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 tire-specification-override-toggle"
                                            id="specification_policy_override_toggle" aria-controls="specification_policy_overrides"
                                            aria-expanded="<?= $showPolicyOverrides ? 'true' : 'false' ?>"
                                            data-show-label="<?= esc(lang('Tire.showPolicyOverrides')) ?>"
                                            data-hide-label="<?= esc(lang('Tire.hidePolicyOverrides')) ?>">
                                            <i class="fas <?= $showPolicyOverrides ? 'fa-minus' : 'fa-sliders-h' ?> me-1" aria-hidden="true"></i>
                                            <span><?= lang($showPolicyOverrides ? 'Tire.hidePolicyOverrides' : 'Tire.showPolicyOverrides') ?></span>
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12 <?= $showPolicyOverrides ? '' : 'd-none' ?>" id="specification_policy_overrides"
                                aria-hidden="<?= $showPolicyOverrides ? 'false' : 'true' ?>">
                                <div class="tire-specification-override-panel">
                                    <div class="tire-specification-override-panel__heading">
                                        <strong><?= lang('Tire.policyOverridesTitle') ?></strong>
                                        <span><?= lang('Tire.specificationOverridePanelHint') ?></span>
                                    </div>
                                    <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_standard_pressure"><?= lang('Tire.standardPressureOverride') ?></label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="specification_standard_pressure" name="standard_pressure" type="number" min="0.01" step="0.01" <?= $policyDefaults['standard_tire_pressure'] === null ? 'required' : '' ?>
                                    value="<?= esc(old('standard_pressure', $specification->standard_pressure ?? '')) ?>" placeholder="<?= $policyDefaults['standard_tire_pressure'] !== null ? esc((string) $policyDefaults['standard_tire_pressure']) : '' ?>"><span class="input-group-text rounded-end-3"><?= esc($pressureUnit) ?></span></div>
                                <div class="form-text"><?= lang('Tire.specificationOverrideHelp') ?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_minimum_truck_tread"><?= lang('Tire.minimumTruckTreadOverride') ?></label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="specification_minimum_truck_tread" name="minimum_truck_tread_mm" type="number" min="0.01" step="0.01" <?= $policyDefaults['minimum_truck_tread_depth'] === null ? 'required' : '' ?>
                                    value="<?= esc(old('minimum_truck_tread_mm', $specification->minimum_truck_tread_mm ?? '')) ?>" placeholder="<?= $policyDefaults['minimum_truck_tread_depth'] !== null ? esc((string) $policyDefaults['minimum_truck_tread_depth']) : '' ?>"><span class="input-group-text rounded-end-3"><?= esc($truckUnit) ?></span></div>
                                <div class="form-text"><?= lang('Tire.specificationOverrideHelp') ?></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-medium" for="specification_minimum_trailer_tread"><?= lang('Tire.minimumTrailerTreadOverride') ?></label>
                                <div class="input-group"><input class="form-control rounded-start-3" id="specification_minimum_trailer_tread" name="minimum_trailer_tread_mm" type="number" min="0.01" step="0.01" <?= $policyDefaults['minimum_trailer_tread_depth'] === null ? 'required' : '' ?>
                                    value="<?= esc(old('minimum_trailer_tread_mm', $specification->minimum_trailer_tread_mm ?? '')) ?>" placeholder="<?= $policyDefaults['minimum_trailer_tread_depth'] !== null ? esc((string) $policyDefaults['minimum_trailer_tread_depth']) : '' ?>"><span class="input-group-text rounded-end-3"><?= esc($trailerUnit) ?></span></div>
                                <div class="form-text"><?= lang('Tire.specificationOverrideHelp') ?></div>
                            </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <input type="hidden" name="is_active" value="0">
                                <div class="form-check form-switch tire-policy-active-switch tire-specification-active-card">
                                    <input class="form-check-input" id="specification_is_active" name="is_active" type="checkbox" value="1" <?= old('is_active', $specification->is_active ?? true) ? 'checked' : '' ?>>
                                    <div class="tire-policy-active-copy">
                                        <label class="form-check-label fw-medium" for="specification_is_active"><?= lang('Tire.active') ?></label>
                                        <div class="form-text mt-0"><?= lang('Tire.specificationActiveHint') ?></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium" for="specification_description"><?= lang('Tire.specificationDescription') ?> <span class="text-muted fw-normal">(<?= lang('Tire.optional') ?>)</span></label>
                                <textarea class="form-control rounded-3" id="specification_description" name="description" rows="2" maxlength="2000" placeholder="<?= esc(lang('Tire.specificationDescriptionPlaceholder')) ?>"><?= esc(old('description', $specification->description ?? '')) ?></textarea>
                            </div>
                        </div>
                    </div></div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2 tire-specification-form__footer">
                    <span class="tire-specification-form__footer-note"><span class="text-danger">*</span> <?= lang('Tire.requiredFields') ?></span>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" <?= empty($brands) || empty($items) ? 'disabled' : '' ?>>
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.saveSpecification') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
