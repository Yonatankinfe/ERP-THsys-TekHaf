<?php
/** @var \App\Modules\Bsc\Entities\Objective $objective */
 $color = $objective->perspective_color ?: '#4f46e5';
 $icon  = $objective->perspective_icon  ?: 'layers';
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color:#f8f9fa;">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i data-lucide="target" style="width:28px;height:28px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= esc($objective->name) ?></h4>
                        <?php if ($objective->code): ?>
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 mt-1">
                                <?= esc($objective->code) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="button"
                        class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                        onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4">
                <div class="row g-3">
                    <!-- Perspective -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.perspective') ?></div>
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                         style="width:36px;height:36px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                                        <i data-lucide="<?= esc($icon) ?>" style="width:18px;height:18px;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= esc($objective->perspective_name ?? 'Unknown') ?></div>
                                        <small class="text-muted"><?= esc($objective->perspective_code ?? '') ?></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weight -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.weightWithinPerspective') ?></div>
                                <div class="h3 fw-bold mb-2" style="color:<?= esc($color) ?>;">
                                    <?= number_format((float)$objective->weight, 2) ?>%
                                </div>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar"
                                         style="width:<?= min(100, (float)$objective->weight) ?>%;background:<?= esc($color) ?>;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1">Status</div>
                                <div class="h5 mb-0 mt-2">
                                    <?php if ($objective->is_active): ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2"><?= lang('Bsc.active') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2"><?= lang('Bsc.inactive') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sort Order -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1"><?= lang('Bsc.sortOrder') ?></div>
                                <div class="h5 fw-bold mb-0 mt-2">#<?= esc($objective->sort_order) + 1 ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2"><?= lang('Bsc.description') ?></div>
                                <p class="mb-0"><?= esc($objective->description ?: lang('Bsc.noDescription')) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Created / Updated -->
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.created') ?></div>
                                <div class="fw-semibold">
                                    <?= $objective->created_at ? $objective->created_at->format('M d, Y H:i') : '-' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small"><?= lang('Bsc.lastUpdated') ?></div>
                                <div class="fw-semibold">
                                    <?= $objective->updated_at ? $objective->updated_at->format('M d, Y H:i') : '-' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button"
                        class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                        onclick="closeModal()"><?= lang('Bsc.close') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>lucide.createIcons();</script>