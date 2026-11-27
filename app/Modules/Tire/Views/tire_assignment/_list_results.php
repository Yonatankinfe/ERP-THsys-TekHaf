<?php $activeRecords = array_filter($records, static fn (object $record): bool => $record->status === 'ACTIVE'); ?>
<?php $activeCount = count($activeRecords); ?>
<?php $closedCount = count($records) - $activeCount; ?>
<?php $activeVehicleIds = array_unique(array_filter(array_map(static fn (object $record): int => (int) ($record->vehicle_id ?? 0), $activeRecords), static fn (int $vehicleId): bool => $vehicleId > 0)); ?>
<div class="ta-results-fragment" data-assignment-total="<?= (int) $total ?>" data-active-count="<?= $activeCount ?>" data-closed-count="<?= $closedCount ?>" data-active-vehicle-count="<?= count($activeVehicleIds) ?>">
    <?php if ($records === []): ?>
        <div class="ta-empty"><i class="fas fa-circle-nodes"></i><strong><?= esc(lang('Tire.noAssignments')) ?></strong><span><?= esc(lang('Tire.noAssignmentsHint')) ?></span></div>
    <?php else: ?>
        <div class="table-responsive ta-table-wrap"><table id="tire-assignment-table" class="table align-middle ta-table"><thead><tr>
            <th><?= esc(lang('Tire.assignmentNumber')) ?></th><th><?= esc(lang('Tire.tire')) ?></th><th><?= esc(lang('Tire.vehicle')) ?></th><th><?= esc(lang('Tire.position')) ?></th><th>Driver</th><th><?= esc(lang('Tire.installedDate')) ?></th><th><?= esc(lang('Tire.removedDate')) ?></th><th><?= esc(lang('Tire.segmentKm')) ?></th><th><?= esc(lang('Tire.assignedBy')) ?> / <?= esc(lang('Tire.removedBy')) ?></th><th><?= esc(lang('Tire.status')) ?></th><th class="text-end"><?= esc(lang('Tire.actions')) ?></th>
        </tr></thead><tbody>
        <?php foreach ($records as $record): ?><tr data-vehicle-id="<?= esc((string) ($record->vehicle_id ?? '')) ?>" data-position-id="<?= esc((string) ($record->position_id ?? '')) ?>" data-employee-id="<?= esc((string) ($record->employee_id ?? '')) ?>" data-status="<?= esc((string) $record->status) ?>" data-asset-type="<?= esc((string) $record->asset_type) ?>" data-installed-date="<?= esc((string) $record->installed_date) ?>">
            <td><a class="ta-number" href="<?= url_to('tire-assignment-show', $record->hash_id) ?>"><?= esc($record->assignment_number ?: 'TA-' . $record->id) ?></a><small><?= esc(ucfirst($record->asset_type)) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->serial_no) ?></strong><small><?= esc(trim(($record->brand_name ?? '') . ' · ' . ($record->tire_size ?? '') . ' · ' . ($record->ply_rating ?? '') . ' PR', ' ·')) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->plate_number ?? lang('Tire.sparePosition')) ?></strong><small><?= esc(trim(($record->vehicle_brand ?? '') . ' ' . ($record->vehicle_model ?? ''))) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->position_code ?: '—') ?></strong><small><?= esc(trim(ucfirst($record->axle_type ?? '') . ' · ' . ucfirst($record->side ?? ''), ' ·')) ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc(($record->responsible_employee_name ?? '') !== '' ? $record->responsible_employee_name : 'Not recorded') ?></strong><small><?= esc(($record->responsible_employee_code ?? '') !== '' ? $record->responsible_employee_code : 'Not recorded') ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->installed_date) ?></strong><small><?= $record->installed_odometer === null ? '—' : esc(number_format((float) $record->installed_odometer, 2) . ' km') ?></small></td>
            <td><strong class="ta-cell-primary"><?= esc($record->removed_date ?? '—') ?></strong><small><?= $record->removed_odometer === null ? '—' : esc(number_format((float) $record->removed_odometer, 2) . ' km') ?></small></td>
            <td><strong class="ta-cell-primary"><?= $record->active_segment_km === null ? ($record->segment_km === null ? '—' : esc(number_format((float) $record->segment_km, 2) . ' km')) : esc(number_format((float) $record->active_segment_km, 2) . ' km') ?></strong></td>
            <td><strong class="ta-cell-primary"><?= esc($record->assigned_by_name ?? '—') ?></strong><?php if (trim((string) ($record->removed_by_name ?? '')) !== ''): ?><small><?= esc(lang('Tire.removedBy')) ?>: <?= esc($record->removed_by_name) ?></small><?php endif; ?></td>
            <td><span class="ta-status-badge <?= $record->status === 'ACTIVE' ? 'is-active' : 'is-closed' ?>"><?= esc($record->status === 'ACTIVE' ? lang('Tire.active') : lang('Tire.closed')) ?></span></td>
            <td class="text-end text-nowrap align-middle"><div class="dropdown">
                <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="<?= esc(lang('Tire.actions')) ?>" aria-label="<?= esc(lang('Tire.actions')) ?>: <?= esc($record->assignment_number ?: 'TA-' . $record->id) ?>"></button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <li><button class="dropdown-item" type="button" hx-get="<?= url_to('tire-assignment-quick-view', $record->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.quickView')) ?></button></li>
                <li><hr class="dropdown-divider mx-2"></li>
                <?php if ($canViewVehicleCard && $record->vehicle_id !== null && ! empty($record->vehicle_hash_id)): ?><li><a class="dropdown-item" href="<?= url_to('tire-vehicle-card-show', $record->vehicle_hash_id) ?>"><?= esc(lang('Tire.viewVehicleCard')) ?></a></li><?php endif; ?>
                <?php if ($canRemove && $record->status === 'ACTIVE'): ?><li><hr class="dropdown-divider mx-2"></li><li><button class="dropdown-item text-danger" type="button" hx-get="<?= url_to('tire-assignment-remove-modal', $record->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button></li><?php endif; ?>
            </ul></div></td>
        </tr><?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</div>
