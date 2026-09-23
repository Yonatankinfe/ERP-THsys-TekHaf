<?php $color = $unit->is_active ? '#198754' : '#6c757d'; ?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i class="fas fa-ruler-combined" style="font-size:24px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= esc(ucfirst($unit->name)) ?></h4>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1"><?= esc($unit->label()) ?></span>
                            <span class="badge rounded-pill px-3 py-1" style="background:<?= esc($color) ?>20;color:<?= esc($color) ?>;"><?= $unit->is_active ? lang('Bsc.active') : lang('Bsc.inactive') ?></span>
                        </div>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.unitName') ?></div>
                                <div class="fw-semibold fs-5"><?= esc($unit->name) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.unitSymbol') ?></div>
                                <div class="fw-semibold fs-5"><?= esc($unit->symbol) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Bsc.description') ?></div>
                                <p class="mb-0"><?= esc($unit->description ?: lang('Bsc.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.created') ?></div>
                                <div class="fw-semibold"><?= $unit->created_at ? $unit->created_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.lastUpdated') ?></div>
                                <div class="fw-semibold"><?= $unit->updated_at ? $unit->updated_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Bsc.close') ?></button>
            </div>
        </div>
    </div>
</div>