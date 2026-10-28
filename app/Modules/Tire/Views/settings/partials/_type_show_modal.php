<?php
$specification = trim(($type->brand_name ?? lang('Tire.unknownBrand')) . ' ' . $type->tire_size . ' ' . $type->ply_rating . ' PR ' . $type->pattern);
$formatNumber = static fn ($value): string => $value === null ? '—' : rtrim(rtrim(number_format((float) $value, 2, '.', ','), '0'), '.');
?>
<div class="modal-backdrop fade" id="modal-backdrop" style="display:block;" aria-hidden="true"></div>
<div class="modal fade d-block tire-policy-show-modal" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="showTireTypeTitle" style="display:block;">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header border-0 px-4 pt-4 pb-2 position-relative">
                <div class="d-flex align-items-center gap-3 mt-2">
                    <div class="tire-policy-modal-icon"><i class="fas fa-dharmachakra"></i></div>
                    <div>
                        <h2 class="modal-title h4 fw-bold mb-1" id="showTireTypeTitle"><?= esc($specification) ?></h2>
                        <span class="small text-muted"><?= lang('Tire.typeId') ?> #<?= esc(str_pad((string) $type->id, 6, '0', STR_PAD_LEFT)) ?></span>
                    </div>
                </div>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeModal()"></button>
            </div>
            <div class="modal-body px-4 pt-3">
                <div class="card border-0 shadow-sm rounded-4 bg-white"><div class="card-body p-4"><div class="row g-3">
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.brandName') ?></div><div class="fw-semibold"><?= esc($type->brand_name ?? '—') ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.status') ?></div><span class="<?= $type->is_active ? 'badge badge-subtle theme-success' : 'badge rounded-pill px-3 py-2 bg-secondary-subtle text-secondary-emphasis' ?>"><?= $type->is_active ? lang('Tire.active') : lang('Tire.inactive') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.tireSize') ?></div><div class="fw-semibold"><?= esc($type->tire_size) ?></div></div>
                    <?php
                    $axleLabels = ['steering' => lang('Tire.axleSteering'), 'drive' => lang('Tire.axleDrive'), 'trailer' => lang('Tire.axleTrailer'), 'spare' => lang('Tire.axleSpare')];
                    $typeAxles = array_filter(explode(',', (string) $type->suitable_axle_types), static fn (string $axle): bool => isset($axleLabels[$axle]));
                    ?>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.axleSuitability') ?></div><div class="fw-semibold"><?= esc(implode(', ', array_map(static fn (string $axle): string => $axleLabels[$axle], $typeAxles))) ?: '—' ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.plyRating') ?></div><div class="fw-semibold"><?= esc($type->ply_rating) ?> PR</div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.pattern') ?></div><div class="fw-semibold"><?= esc($type->pattern) ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.tubeType') ?></div><div class="fw-semibold"><?= lang($type->tube_type === 'tube' ? 'Tire.tube' : 'Tire.tubeless') ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.expectedDistance') ?></div><div class="fw-semibold"><?= esc($formatNumber($type->expected_distance_km)) ?> km</div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.standardPressure') ?></div><div class="fw-semibold"><?= esc($formatNumber($type->effective_standard_pressure)) ?> <?= esc($type->standard_pressure_unit) ?></div><span class="small text-muted"><?= lang($type->standard_pressure !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.minimumTruckTread') ?></div><div class="fw-semibold"><?= esc($formatNumber($type->effective_minimum_truck_tread_mm)) ?> <?= esc($type->minimum_truck_tread_unit) ?></div><span class="small text-muted"><?= lang($type->minimum_truck_tread_mm !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></span></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.minimumTrailerTread') ?></div><div class="fw-semibold"><?= esc($formatNumber($type->effective_minimum_trailer_tread_mm)) ?> <?= esc($type->minimum_trailer_tread_unit) ?></div><span class="small text-muted"><?= lang($type->minimum_trailer_tread_mm !== null ? 'Tire.typeOverride' : 'Tire.policyDefault') ?></span></div>
                    <div class="col-12"><div class="small text-muted mb-1"><?= lang('Tire.typeDescription') ?></div><div><?= $type->description ? nl2br(esc($type->description)) : lang('Tire.noDescription') ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.created') ?></div><div class="small"><?= $type->created_at ? esc(date('M d, Y H:i', strtotime((string) $type->created_at))) : '—' ?></div></div>
                    <div class="col-sm-6"><div class="small text-muted mb-1"><?= lang('Tire.lastUpdated') ?></div><div class="small"><?= $type->updated_at ? esc(date('M d, Y H:i', strtotime((string) $type->updated_at))) : '—' ?></div></div>
                </div></div></div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2"><button type="button" class="btn btn-light rounded-pill px-4 py-2" onclick="closeModal()"><?= lang('Tire.close') ?></button></div>
        </div>
    </div>
</div>
