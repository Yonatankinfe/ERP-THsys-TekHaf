<?php
    $color    = $threshold->color ?: '#6b7280';
    $condText = $threshold->conditionText();
    $lbl      = $threshold->label ?: $condText;
    
    // Check if the operator is 'between' and both values exist
    $isBetween = strtolower((string)$threshold->operator) === 'between' 
                 && $threshold->min_value !== null 
                 && $threshold->max_value !== null;
                 
    // Get the single score value for non-between operators
    $scoreValue = $threshold->min_value ?? $threshold->max_value;
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i data-lucide="sliders-horizontal" style="width:28px;height:28px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= lang('Bsc.thresholds') ?><?= esc($lbl) ?></h4>
                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 mt-1"><?= esc($condText) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4">
                <div class="row g-3">
                    
                    <!-- Operator Card -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.operator') ?></div>
                                <div class="h5 mb-2">
                                    <span class="badge rounded-pill px-3 py-2" style="background:<?= esc($color) ?>20;color:<?= esc($color) ?>;"><?= esc($threshold->operator) ?></span>
                                </div>
                                <div class="text-muted small"><?= lang('Bsc.sortOrder') ?>: #<?= esc($threshold->sort_order) ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if ($isBetween): ?>
                        <div class="col-md-6">
                            <div class="row g-3 h-100">
                                <div class="col-6 d-flex">
                                    <div class="card border-0 shadow-sm rounded-4 bg-white w-100">
                                        <div class="card-body p-4">
                                            <div class="text-muted small mb-1"><?= lang('Bsc.minValue') ?></div>
                                            <div class="fw-semibold fs-4"><?= esc(number_format((float)$threshold->min_value, 2)) ?></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 d-flex">
                                    <div class="card border-0 shadow-sm rounded-4 bg-white w-100">
                                        <div class="card-body p-4">
                                            <div class="text-muted small mb-1"><?= lang('Bsc.maxValue') ?></div>
                                            <div class="fw-semibold fs-4"><?= esc(number_format((float)$threshold->max_value, 2)) ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- OTHER OPERATORS (<, >, etc.): Display Single Score -->
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                                <div class="card-body p-4">
                                    <div class="text-muted small mb-1"><?= lang('Bsc.score') ?: 'Score' ?></div>
                                    <div class="fw-semibold fs-4">
                                        <?= $scoreValue !== null ? esc(number_format((float)$scoreValue, 2)) : '—' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Bsc.description') ?></div>
                                <p class="mb-0"><?= esc($threshold->description ?: lang('Bsc.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.created') ?></div>
                                <div class="fw-semibold"><?= $threshold->created_at ? $threshold->created_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.lastUpdated') ?></div>
                                <div class="fw-semibold"><?= $threshold->updated_at ? $threshold->updated_at->format('M d, Y H:i') : '-' ?></div>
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
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>lucide.createIcons();</script>