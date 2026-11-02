<?php

use App\Modules\Tire\Constants\TirePolicyBases;

$basisLabels = array_map(static fn (string $key): string => lang($key), TirePolicyBases::LABELS);
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block tire-policy-show-modal" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="showTireBrandTitle" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas fa-tag"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="showTireBrandTitle"><?= esc($brand->brand_name) ?></h2>
                        <span class="small text-muted"><?= lang('Tire.brandId') ?> #<?= esc(str_pad((string) $brand->id, 6, '0', STR_PAD_LEFT)) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white"><div class="card-body p-4"><div class="row g-3">
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.brandCategory') ?></div><div class="fw-semibold"><?= esc($brand->category_name ?? '—') ?></div><?php if (isset($basisLabels[$brand->category_policy_basis])): ?><span class="badge badge-subtle theme-primary mt-1"><?= esc($basisLabels[$brand->category_policy_basis]) ?></span><?php endif; ?></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.status') ?></div><span class="<?= $brand->is_active ? 'badge badge-subtle theme-success' : 'badge badge-subtle theme-secondary' ?>"><?= $brand->is_active ? lang('Tire.active') : lang('Tire.inactive') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.truckLimitKm') ?></div><div class="fw-semibold"><?= $brand->effective_truck_limit_km !== null ? number_format((int) $brand->effective_truck_limit_km) . ' km' : '—' ?></div><span class="small text-muted"><?= lang($brand->truck_limit_km !== null ? 'Tire.limitOverridden' : 'Tire.limitInherited') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.totalLifeKm') ?></div><div class="fw-semibold"><?= $brand->effective_total_life_km !== null ? number_format((int) $brand->effective_total_life_km) . ' km' : '—' ?></div><span class="small text-muted"><?= lang($brand->total_life_km !== null ? 'Tire.limitOverridden' : 'Tire.limitInherited') ?></span></div>
                    <div class="col-12"><div class="small text-muted mb-1"><?= lang('Tire.description') ?></div><div><?= ($brand->description ?: $brand->remarks) ? nl2br(esc($brand->description ?: $brand->remarks)) : lang('Tire.noDescription') ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.created') ?></div><div class="small"><?= $brand->created_at ? esc(date('M d, Y H:i', strtotime((string) $brand->created_at))) : '—' ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.lastUpdated') ?></div><div class="small"><?= $brand->updated_at ? esc(date('M d, Y H:i', strtotime((string) $brand->updated_at))) : '—' ?></div></div>
                </div></div></div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2"><button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.close') ?></button></div>
        </div>
    </div>
</div>
