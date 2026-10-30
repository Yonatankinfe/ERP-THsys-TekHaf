<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true"
    aria-labelledby="tireServiceLocationShowTitle" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0 tire-policy-form-modal__content tire-service-location-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="tireServiceLocationShowTitle"><?= esc($serviceLocation->branch_name) ?></h2>
                        <p class="text-muted small mb-0"><?= lang('Tire.serviceLocationDetails') ?></p>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                    aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-3 pb-4">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.serviceLocationId') ?></div>
                                <div class="fw-medium">#<?= esc(str_pad((string) $serviceLocation->id, 6, '0', STR_PAD_LEFT)) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.location') ?></div>
                                <div class="fw-medium"><?= esc($serviceLocation->location) ?></div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.tireServicePoint') ?></div>
                                <?php if ($serviceLocation->is_tire_service_point): ?>
                                    <span class="badge badge-subtle theme-success"><?= lang('Tire.approved') ?></span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis"><?= lang('Tire.notApproved') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-sm-6">
                                <div class="small text-muted mb-1"><?= lang('Tire.status') ?></div>
                                <?php if ($serviceLocation->is_active): ?>
                                    <span class="badge badge-subtle theme-success"><?= lang('Tire.active') ?></span>
                                <?php else: ?>
                                    <span class="badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis"><?= lang('Tire.inactive') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <div class="small text-muted mb-1"><?= lang('Tire.remarks') ?></div>
                                <div class="fw-normal text-break"><?= esc($serviceLocation->remarks ?: lang('Tire.remarksNotProvided')) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" onclick="closeModal()"><?= lang('Tire.close') ?></button>
            </div>
        </div>
    </div>
</div>
