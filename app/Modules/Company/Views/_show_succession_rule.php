<div class="modal-backdrop fade show" id="modal-backdrop"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><?= lang('Company.successionRuleDetails') ?></h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="<?= lang('Company.close') ?>"></button>
            </div>
            <div class="modal-body border-0">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-route text-primary fs-4"></i>
                            </div>
                            <div>
                                <h5 class="mb-1"><?= esc($successionRule->rule_name) ?></h5>
                                <span class="badge <?= $successionRule->is_active ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $successionRule->is_active ? lang('Company.active') : lang('Company.inactive') ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="text-muted mb-2"><?= lang('Company.fromPosition') ?></h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-tie text-primary me-2"></i>
                                        <strong><?= esc($successionRule->from_position_title) ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h6 class="text-muted mb-2"><?= lang('Company.toPosition') ?></h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-arrow-up text-success me-2"></i>
                                        <strong><?= esc($successionRule->to_position_title) ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="row g-3">
                            <?php if ($successionRule->minimum_years_in_position): ?>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2"><?= lang('Company.minimumYearsRequired') ?></h6>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-info me-2"></i>
                                    <span class="fw-bold"><?= $successionRule->minimum_years_in_position ?> years</span>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($successionRule->minimum_performance_rating): ?>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2"><?= lang('Company.minimumPerformanceRating') ?></h6>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-star text-warning me-2"></i>
                                    <span class="fw-bold"><?= $successionRule->minimum_performance_rating ?>/5.0</span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($successionRule->description): ?>
                        <hr class="my-4">
                        <div>
                            <h6 class="text-muted mb-2"><?= lang('Company.description') ?></h6>
                            <p class="mb-0"><?= nl2br(esc($successionRule->description)) ?></p>
                        </div>
                        <?php endif; ?>
                        
                        <hr class="my-4">
                        
                        <div class="row g-3 text-muted small">
                            <div class="col-md-6">
                                <strong><?= lang('Company.created') ?>:</strong> <?= date('M d, Y H:i', strtotime($successionRule->created_at)) ?>
                            </div>
                            <div class="col-md-6">
                                <strong><?= lang('Company.lastUpdated') ?>:</strong> <?= date('M d, Y H:i', strtotime($successionRule->updated_at)) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="closeModal()"><?= lang('Company.close') ?></button>
            </div>
        </div>
    </div>
</div>

<script>
function closeModal() {
    document.getElementById('modal-backdrop').remove();
    document.getElementById('modal').remove();
    document.body.classList.remove('modal-open');
}
</script>