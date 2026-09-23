<?php
/** @var \App\Modules\Bsc\Entities\Kpi $kpi */
/** @var \App\Modules\Bsc\Entities\Formula|null $formula */

 $color = $kpi->perspective_color ?: '#4f46e5';

// Map frequency keys to their language labels
 $frequencyOptions = [
    'daily'     => lang('Bsc.daily'),
    'weekly'    => lang('Bsc.weekly'),
    'monthly'   => lang('Bsc.monthly'),
    'quarterly' => lang('Bsc.quarterly'),
    'yearly'    => lang('Bsc.yearly'),
];
 $currentFrequency = $kpi->frequency ?? 'monthly';
 $frequencyLabel   = $frequencyOptions[$currentFrequency] ?? ucfirst($currentFrequency);
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i data-lucide="trending-up" style="width:28px;height:28px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= lang('Bsc.kpiTitle') ?><?= esc($kpi->name) ?></h4>
                        <?php if ($kpi->code): ?>
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 mt-1">
                                <?= esc($kpi->code) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4">
                <div class="row g-3">
                    <!-- Objective -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.objective') ?></div>
                                <div class="fw-semibold mt-2"><?= esc($kpi->objective_name ?? lang('Bsc.unknown')) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Weight -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.weightWithinObjective') ?></div>
                                <div class="h3 fw-bold mb-2" style="color:<?= esc($color) ?>;">
                                    <?= number_format((float)$kpi->weight, 2) ?>%
                                </div>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar" style="width:<?= min(100, (float)$kpi->weight) ?>%;background:<?= esc($color) ?>;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Polarity -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.polarity') ?></div>
                                <div class="h5 mb-0 mt-2">
                                    <?php if ($kpi->polarity == 'higher_better'): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.higherBetter') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-warning rounded-pill px-3 py-2"><?= lang('Bsc.lowerBetter') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Unit -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.unitOfMeasure') ?></div>
                                <div class="h5 fw-bold mb-0 mt-2"><?= esc($kpi->unit ?: '—') ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Formula -->
                    <?php if (! empty($formula)): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                                <div class="card-body p-4">
                                    <div class="text-muted small mb-1"><?= lang('Bsc.formula') ?></div>
                                    <div class="fw-bold mt-2"><?= esc($formula->name) ?></div>
                                    <code class="d-block small text-muted mt-1"><?= esc($formula->expression) ?></code>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Frequency -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.frequency') ?></div>
                                <div class="h5 mb-0 mt-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                                        <?= esc($frequencyLabel) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.status') ?></div>
                                <div class="h5 mb-0 mt-2">
                                    <?php if ($kpi->is_active): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Bsc.description') ?></div>
                                <p class="mb-0"><?= esc($kpi->description ?: lang('Bsc.noDescription')) ?></p>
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

<script>lucide.createIcons();</script>