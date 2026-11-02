<?php
$editing = $serviceLocation !== null;
$action = $editing
    ? url_to('tire-service-location-update', esc($serviceLocation->hash_id))
    : url_to('tire-service-location-store');
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true"
    aria-labelledby="tireServiceLocationModalTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content tire-service-location-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas <?= $editing ? 'fa-pen' : 'fa-map-marker-alt' ?>"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireServiceLocationModalTitle">
                            <?= $editing ? lang('Tire.editServiceLocation') : lang('Tire.addServiceLocation') ?>
                        </h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.serviceLocationModalIntro') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <form class="tire-settings-submit-form" hx-post="<?= $action ?>" hx-target="#modal-response" hx-swap="innerHTML">
                <div id="modal-response"></div>
                <?= csrf_field() ?>
                <div class="modal-body px-4 pt-3 tire-service-location-form__body">
                    <div class="card border-0 shadow-sm rounded-4 bg-white">
                        <div class="card-body p-4">
                            <?php if ($editing): ?>
                                <div class="mb-3">
                                    <span class="small text-muted"><?= lang('Tire.serviceLocationId') ?></span>
                                    <span class="badge rounded-pill bg-light text-secondary border ms-2">#<?= esc(str_pad((string) $serviceLocation->id, 6, '0', STR_PAD_LEFT)) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="service_location_branch_name"><?= lang('Tire.branchName') ?> *</label>
                                    <input class="form-control rounded-3" id="service_location_branch_name" name="branch_name" type="text"
                                        maxlength="120" required autocomplete="off" placeholder="<?= esc(lang('Tire.branchNamePlaceholder')) ?>"
                                        value="<?= esc(old('branch_name', $serviceLocation->branch_name ?? '')) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium" for="service_location_location"><?= lang('Tire.location') ?> *</label>
                                    <input class="form-control rounded-3" id="service_location_location" name="location" type="text"
                                        maxlength="255" required autocomplete="off" placeholder="<?= esc(lang('Tire.locationPlaceholder')) ?>"
                                        value="<?= esc(old('location', $serviceLocation->location ?? '')) ?>">
                                </div>
                                <div class="col-12">
                                    <div class="tire-service-location-approval-card">
                                        <div class="form-check form-switch mb-0">
                                            <input type="hidden" name="is_tire_service_point" value="0">
                                            <input class="form-check-input" id="service_location_is_service_point" name="is_tire_service_point" type="checkbox" value="1"
                                                <?= old('is_tire_service_point', $serviceLocation->is_tire_service_point ?? false) ? 'checked' : '' ?>>
                                            <label class="form-check-label fw-medium" for="service_location_is_service_point"><?= lang('Tire.tireServicePoint') ?></label>
                                        </div>
                                        <div class="form-text mt-1"><?= lang('Tire.servicePointApprovalHint') ?></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="tire-service-location-approval-card">
                                        <div class="form-check form-switch mb-0">
                                            <input type="hidden" name="is_active" value="0">
                                            <input class="form-check-input" id="service_location_is_active" name="is_active" type="checkbox" value="1"
                                                <?= old('is_active', $serviceLocation->is_active ?? true) ? 'checked' : '' ?>>
                                            <label class="form-check-label fw-medium" for="service_location_is_active"><?= lang('Tire.active') ?></label>
                                        </div>
                                        <div class="form-text mt-1"><?= lang('Tire.serviceLocationActiveHint') ?></div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-medium" for="service_location_remarks"><?= lang('Tire.remarks') ?> <span class="text-muted fw-normal">(<?= lang('Tire.optional') ?>)</span></label>
                                    <textarea class="form-control rounded-3" id="service_location_remarks" name="remarks" rows="3" maxlength="2000"
                                        placeholder="<?= esc(lang('Tire.serviceLocationRemarksPlaceholder')) ?>"><?= esc(old('remarks', $serviceLocation->remarks ?? '')) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2 tire-service-location-form__footer">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none tire-settings-submit-spinner" role="status" aria-hidden="true"></span>
                        <i class="fas fa-check me-2 tire-settings-save-icon" aria-hidden="true"></i><?= lang('Tire.saveServiceLocation') ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.cancel') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
