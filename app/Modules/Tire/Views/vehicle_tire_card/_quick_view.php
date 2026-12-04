<?php
$vehicle = $card['vehicle'];
$vehicleStatus = (string) ($vehicle->status ?? '');
$vehicleActive = strtolower($vehicleStatus) === 'active';
$vehicleCardUrl = url_to('tire-vehicle-card') . '?vehicle=' . rawurlencode($vehicle->hash_id);
?>
<div class="modal-backdrop fade show" id="modal-backdrop" aria-hidden="true" onclick="closeTireAssignmentModal()"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="vehicleCardQuickViewTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content ta-modal ta-vehicle-quick-view">
            <header class="modal-header">
                <div>
                    <span class="ta-eyebrow"><?= esc(lang('Tire.vehicleTireCard')) ?></span>
                    <h2 class="modal-title" id="vehicleCardQuickViewTitle"><?= esc($vehicle->plate_number) ?></h2>
                    <p><?= esc(trim(($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''))) ?> · <?= esc(ucfirst($card['asset_type'])) ?></p>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="ta-status-badge <?= $vehicleActive ? 'is-active' : 'is-warning' ?>"><?= esc($vehicleStatus !== '' ? ucwords(str_replace('_', ' ', $vehicleStatus)) : lang('Tire.noValue')) ?></span>
                        <span class="ta-status-badge is-info"><?= esc(lang('Tire.installedTires')) ?>: <?= (int) $card['occupied_count'] ?></span>
                        <span class="ta-status-badge is-closed"><?= esc(lang('Tire.emptyPositions')) ?>: <?= (int) $card['empty_count'] ?></span>
                    </div>
                    <p class="mb-0 mt-2"><small>Responsible driver</small><br><strong><?php if (($card['responsible_drivers'] ?? []) === []): ?>Not recorded<?php else: ?><?= esc(implode(', ', array_map(static fn (array $driver): string => trim(($driver['employee_code'] ?? '') . ' — ' . ($driver['employee_name'] ?? 'Not recorded'), ' —'), $card['responsible_drivers']))) ?><?php endif; ?></strong></p>
                </div>
                <button type="button" class="btn-close" aria-label="<?= esc(lang('Tire.close')) ?>" onclick="closeTireAssignmentModal()"></button>
            </header>
            <div class="modal-body">
                <div class="ta-vehicle-quick-meta">
                    <div><small><?= esc(lang('Tire.currentOdometer')) ?></small><strong><?= $vehicle->current_odometer === null ? '—' : esc(number_format((float) $vehicle->current_odometer, 2) . ' km') ?></strong></div>
                    <div><small><?= esc(lang('Tire.installedTires')) ?></small><strong><?= (int) $card['occupied_count'] ?> / <?= count($card['positions']) ?></strong></div>
                    <div><small><?= esc(lang('Tire.emptyPositions')) ?></small><strong><?= (int) $card['empty_count'] ?></strong></div>
                </div>
                <?= view('App\Modules\Tire\Views\vehicle_tire_card\_positions_grid', [
                    'card' => $card,
                    'canAssign' => $canAssign,
                    'canRemove' => $canRemove,
                    'canReassign' => $canReassign,
                    'canViewTires' => $canViewTires,
                    'canViewAssignments' => $canViewAssignments,
                ]) ?>
            </div>
            <footer class="modal-footer erp-modal__foot">
                <a class="erp-modal__btn erp-modal__btn--ghost" href="<?= $vehicleCardUrl ?>"><?= esc(lang('Tire.vehicleTireCard')) ?></a>
                <button type="button" class="erp-modal__btn erp-modal__btn--ghost" onclick="closeTireAssignmentModal()"><?= esc(lang('Tire.cancel')) ?></button>
            </footer>
        </div>
    </div>
</div>
