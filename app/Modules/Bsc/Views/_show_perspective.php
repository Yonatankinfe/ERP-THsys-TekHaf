<?php
 $color = $perspective->color ?: '#4f46e5';
 $icon  = $perspective->icon  ?: 'layers';
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0" style="background-color: #f8f9fa;">

            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div style="height:6px;background:<?= esc($color) ?>;position:absolute;top:0;left:0;right:0;border-radius:4px 4px 0 0;"></div>
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:<?= esc($color) ?>20;color:<?= esc($color) ?>;">
                        <i data-lucide="<?= esc($icon) ?>" style="width:28px;height:28px;"></i>
                    </div>
                    <div>
                        <h4 class="modal-title fw-bold mb-0"><?= esc($perspective->name) ?></h4>
                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 mt-1"><?= esc($perspective->code) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1">Weight</div>
                                <div class="h3 fw-bold mb-2" style="color:<?= esc($color) ?>;">
                                    <?= number_format((float)$perspective->weight, 2) ?>%
                                </div>
                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar" style="width:<?= min(100,(float)$perspective->weight) ?>%;background:<?= esc($color) ?>;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-1">Status</div>
                                <div class="h5 mb-2">
                                    <?php if ($perspective->is_active): ?>
                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-2">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-2">Inactive</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-muted small">Sort Order: #<?= esc($perspective->sort_order) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-4">
                                <div class="text-muted small mb-2">Description</div>
                                <p class="mb-0"><?= esc($perspective->description ?: 'No description provided.') ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small">Created</div>
                                <div class="fw-semibold"><?= $perspective->created_at ? $perspective->created_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 bg-white">
                            <div class="card-body p-3">
                                <div class="text-muted small">Last Updated</div>
                                <div class="fw-semibold"><?= $perspective->updated_at ? $perspective->updated_at->format('M d, Y H:i') : '-' ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-2">
                <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
<script>lucide.createIcons();</script>