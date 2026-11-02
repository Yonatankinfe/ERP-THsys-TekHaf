<?php
use App\Modules\Tire\Constants\TirePolicyValueTypes;

$editing = $parameter !== null;
$action  = $editing
    ? url_to('tire-policy-update', esc($parameter->hash_id))
    : url_to('tire-policy-store');
$valueType = old(
    'value_type',
    $editing
        ? ($parameter->value_number !== null ? TirePolicyValueTypes::NUMBER : TirePolicyValueTypes::TEXT)
        : TirePolicyValueTypes::NUMBER
);
$valueType = in_array($valueType, TirePolicyValueTypes::TYPES, true) ? $valueType : TirePolicyValueTypes::NUMBER;
$isNumeric = $valueType === TirePolicyValueTypes::NUMBER;
$selectedUnitId = (string) old('unit_id', $parameter->unit_id ?? '');
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="tirePolicyModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon">
                        <i class="fas <?= $editing ? 'fa-pen' : 'fa-plus' ?>"></i>
                    </div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tirePolicyModalTitle">
                            <?= $editing ? lang('Tire.editParameter') : lang('Tire.addParameter') ?>
                        </h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.modalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label fw-medium" for="parameter_code"><?= lang('Tire.parameterCode') ?> *</label>
                                    <input class="form-control rounded-3" id="parameter_code" name="parameter_code" type="text"
                                        maxlength="80" pattern="[A-Za-z0-9_-]+" required autocomplete="off"
                                        value="<?= esc(old('parameter_code', $parameter->parameter_code ?? '')) ?>">
                                    
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label fw-medium" for="parameter_name"><?= lang('Tire.parameterName') ?> *</label>
                                    <input class="form-control rounded-3" id="parameter_name" name="parameter_name" type="text"
                                        maxlength="150" required
                                        value="<?= esc(old('parameter_name', $parameter->parameter_name ?? '')) ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium mb-2"><?= lang('Tire.valueType') ?> *</label>
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <input class="btn-check" type="radio" name="value_type" id="value-type-number"
                                                value="<?= esc(TirePolicyValueTypes::NUMBER) ?>" <?= $isNumeric ? 'checked' : '' ?>>
                                            <label class="tire-value-option" for="value-type-number">
                                                <span class="tire-value-option__icon"><i class="fas fa-hashtag"></i></span>
                                                <span class="flex-grow-1">
                                                    <span class="d-block fw-semibold"><?= lang('Tire.numericValue') ?></span>
                                                    
                                                </span>
                                                <i class="fas fa-check-circle tire-value-option__check"></i>
                                            </label>
                                        </div>
                                        <div class="col-sm-6">
                                            <input class="btn-check" type="radio" name="value_type" id="value-type-text"
                                                value="<?= esc(TirePolicyValueTypes::TEXT) ?>" <?= ! $isNumeric ? 'checked' : '' ?>>
                                            <label class="tire-value-option" for="value-type-text">
                                                <span class="tire-value-option__icon"><i class="fas fa-align-left"></i></span>
                                                <span class="flex-grow-1">
                                                    <span class="d-block fw-semibold"><?= lang('Tire.textValue') ?></span>
                                                    
                                                </span>
                                                <i class="fas fa-check-circle tire-value-option__check"></i>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 <?= $isNumeric ? '' : 'd-none' ?>" id="tire-numeric-value-field">
                                    <div class="row g-3">
                                        <div class="col-md-7">
                                            <label class="form-label fw-medium" for="value_number"><?= lang('Tire.numericValue') ?> *</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light"><i class="fas fa-hashtag text-muted"></i></span>
                                                <input class="form-control" id="value_number" name="value_number" type="number"
                                                    min="0" step="0.0001" inputmode="decimal" <?= $isNumeric ? 'required' : 'disabled' ?>
                                                    value="<?= esc(old('value_number', $parameter->value_number ?? '')) ?>">
                                            </div>
                                            
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label fw-medium" for="unit_id"><?= lang('Tire.unit') ?> *</label>
                                            <select class="form-select rounded-3" id="unit_id" name="unit_id"
                                                <?= $isNumeric ? 'required' : 'disabled' ?>>
                                                <option value=""><?= lang('Tire.selectUnit') ?></option>
                                                <?php foreach ($units as $unit): ?>
                                                    <option value="<?= esc($unit->id) ?>"
                                                        <?= $selectedUnitId === (string) $unit->id ? 'selected' : '' ?>>
                                                        <?= esc($unit->label()) ?><?= ! $unit->is_active ? ' (' . esc(lang('Tire.inactive')) . ')' : '' ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="form-text">
                                                
                                                <a href="<?= url_to('bsc-settings') ?>"><?= lang('Tire.manageBscUnits') ?></a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (empty($units)): ?>
                                        <div class="alert alert-warning rounded-3 mt-3 mb-0" role="alert">
                                            <?= lang('Tire.noBscUnits') ?>
                                            <a href="<?= url_to('bsc-settings') ?>" class="alert-link"><?= lang('Tire.manageBscUnits') ?></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-12 <?= ! $isNumeric ? '' : 'd-none' ?>" id="tire-text-value-field">
                                    <label class="form-label fw-medium" for="value_text"><?= lang('Tire.textValue') ?> *</label>
                                    <textarea class="form-control rounded-3" id="value_text" name="value_text" rows="3" maxlength="2000"
                                        <?= ! $isNumeric ? 'required' : 'disabled' ?>><?= esc(old('value_text', $parameter->value_text ?? '')) ?></textarea>
                                   
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium" for="effective_date"><?= lang('Tire.effectiveDate') ?> *</label>
                                        <input class="form-control rounded-3 tire-policy-date-input" id="effective_date" name="effective_date" type="text"
                                            placeholder="<?= esc(lang('Tire.chooseEffectiveDate')) ?>" required autocomplete="off"
                                            value="<?= esc(old('effective_date', $parameter->effective_date ?? date('Y-m-d'))) ?>">
                                    </div>

                                    <div class="col-md-6 pt-3">
                                        <input type="hidden" name="is_active" value="0">
                                        <div class="form-check form-switch tire-policy-active-switch">
                                            <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1"
                                                <?= old('is_active', $parameter->is_active ?? true) ? 'checked' : '' ?>>
                                            <div class="tire-policy-active-copy">
                                                <label class="form-check-label fw-medium" for="is_active"><?= lang('Tire.active') ?></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-medium" for="description"><?= lang('Tire.description') ?></label>
                                    <textarea class="form-control rounded-3" id="description" name="description" rows="2" maxlength="2000"
                                        ><?= esc(old('description', $parameter->description ?? '')) ?></textarea>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="tirePolicySaveBtn" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.saveParameter') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()">
                        <?= lang('Tire.cancel') ?>
                    </button>
                    
                </div>
            </form>
        </div>
    </div>
</div>
