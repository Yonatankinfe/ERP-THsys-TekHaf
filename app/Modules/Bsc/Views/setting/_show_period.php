<?php
    $active  = (bool) $period->is_active;
    $color   = $active ? '#198754' : '#6c757d';
    $current = $period->isCurrent();
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i class="fas fa-calendar-check" style="font-size:26px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= esc($period->name) ?></h4>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            <?php if ($period->yearLabel()): ?>
                                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1"><?= esc($period->yearLabel()) ?></span>
                            <?php endif; ?>
                            <?php if ($current): ?>
                                <span class="badge rounded-pill px-3 py-1 bg-primary-subtle text-primary"><?= lang('Bsc.currentPeriod') ?></span>
                            <?php endif; ?>
                            <span class="badge rounded-pill px-3 py-1" style="background:<?= esc($color) ?>20;color:<?= esc($color) ?>;"><?= $active ? lang('Bsc.active') : lang('Bsc.inactive') ?></span>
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
                                <div class="text-muted small mb-1"><?= lang('Bsc.startDate') ?> — <?= lang('Bsc.gregorianCalendar') ?></div>
                                <div class="fw-semibold fs-5"><?= esc($period->start_date->format('D, M d, Y')) ?></div>
                                <div class="small text-muted mt-1">
                                    <i class="fas fa-calendar me-1" style="font-size:12px;"></i>
                                    <?= esc($period->ethiopianStart()) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.endDate') ?> — <?= lang('Bsc.gregorianCalendar') ?></div>
                                <div class="fw-semibold fs-5"><?= esc($period->end_date->format('D, M d, Y')) ?></div>
                                <div class="small text-muted mt-1">
                                    <i class="fas fa-calendar me-1" style="font-size:12px;"></i>
                                    <?= esc($period->ethiopianEnd()) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.duration') ?></div>
                                <div class="fw-semibold fs-4"><?= (int) $period->durationDays() ?> <span class="fs-6 fw-normal text-muted"><?= lang('Bsc.days') ?></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.status') ?></div>
                                <div class="h5 mb-2">
                                    <span class="badge rounded-pill px-3 py-2" style="background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                                        <?= $active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                                    </span>
                                </div>
                                <div class="text-muted small"><?= esc($period->yearLabel()) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Bsc.description') ?></div>
                                <p class="mb-0"><?= esc($period->description ?: lang('Bsc.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.created') ?></div>
                                <div class="fw-semibold"><?= $period->created_at ? $period->created_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.lastUpdated') ?></div>
                                <div class="fw-semibold"><?= $period->updated_at ? $period->updated_at->format('M d, Y H:i') : '-' ?></div>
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