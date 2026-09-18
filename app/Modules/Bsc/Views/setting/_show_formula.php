<?php
    $color  = $formula->is_active ? '#198754' : '#6c757d';
    $active = (bool) $formula->is_active;
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i class="fas fa-square-root-alt" style="font-size:24px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= esc($formula->name) ?></h4>
                        <div class="d-flex gap-2 mt-1">
                            <span class="badge rounded-pill px-3 py-1" style="background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                                <?= $active ? lang('Bsc.active') : lang('Bsc.inactive') ?>
                            </span>
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                                <?= count($formula->variables()) ?> <?= lang('Bsc.variables') ?>
                            </span>
                        </div>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4">
                <div class="row g-3">
                    <!-- Expression + variables -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.expression') ?></div>
                                <code class="threshold-code d-block p-2" style="font-size:15px;"><?= esc($formula->expression) ?></code>
                                <div class="mt-3">
                                    <span class="text-muted small me-2"><?= lang('Bsc.variables') ?>:</span>
                                    <?php foreach ($formula->variables() as $var): ?>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill me-1">{<?= esc($var) ?>}</span>
                                    <?php endforeach; ?>
                                    <?php if (empty($formula->variables())): ?>
                                        <span class="text-muted small">—</span>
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
                                <p class="mb-0"><?= esc($formula->description ?: lang('Bsc.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.created') ?></div>
                                <div class="fw-semibold"><?= $formula->created_at ? $formula->created_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.lastUpdated') ?></div>
                                <div class="fw-semibold"><?= $formula->updated_at ? $formula->updated_at->format('M d, Y H:i') : '-' ?></div>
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