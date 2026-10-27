<?php
$basisLabels = [
    'premium' => lang('Tire.premiumPolicy'),
    'china'   => lang('Tire.chinaPolicy'),
    'custom'  => lang('Tire.customLimits'),
];
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block tire-policy-show-modal" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="showTireBrandCategoryTitle" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas fa-layer-group"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="showTireBrandCategoryTitle"><?= esc($category->category_name) ?></h2>
                        <span class="small text-muted"><?= lang('Tire.brandCategoryId') ?> #<?= esc(str_pad((string) $category->id, 6, '0', STR_PAD_LEFT)) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white"><div class="card-body p-4"><div class="row g-3">
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.policyBasis') ?></div><span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2"><?= esc($basisLabels[$category->policy_basis] ?? ucfirst((string) $category->policy_basis)) ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.status') ?></div><span class="badge rounded-pill px-3 py-2 <?= $category->is_active ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' ?>"><?= $category->is_active ? lang('Tire.active') : lang('Tire.inactive') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.truckLimitKm') ?></div><div class="fw-semibold"><?= $category->effective_truck_limit_km !== null ? number_format((int) $category->effective_truck_limit_km) . ' km' : '—' ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.totalLifeKm') ?></div><div class="fw-semibold"><?= $category->effective_total_life_km !== null ? number_format((int) $category->effective_total_life_km) . ' km' : '—' ?></div></div>
                    <div class="col-12"><div class="small text-muted mb-1"><?= lang('Tire.remarks') ?></div><div><?= $category->remarks ? nl2br(esc($category->remarks)) : lang('Tire.remarksNotProvided') ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.created') ?></div><div class="small"><?= $category->created_at ? esc(date('M d, Y H:i', strtotime((string) $category->created_at))) : '—' ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.lastUpdated') ?></div><div class="small"><?= $category->updated_at ? esc(date('M d, Y H:i', strtotime((string) $category->updated_at))) : '—' ?></div></div>
                </div></div></div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2"><button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.close') ?></button></div>
        </div>
    </div>
</div>
