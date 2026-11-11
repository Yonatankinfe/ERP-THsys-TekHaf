<?php
$conditionTone = static fn (string $condition): string => match ($condition) {
    'NEW' => 'green', 'USED_USABLE' => 'blue', 'REPAIRABLE' => 'amber', 'SCRAP' => 'red', default => 'gray',
};
$conditionLabels = [
    'NEW' => lang('Tire.conditionNew'),
    'USED_USABLE' => lang('Tire.conditionUsed'),
    'REPAIRABLE' => lang('Tire.conditionRepairable'),
    'SCRAP' => lang('Tire.conditionScrap'),
];
$conditionLabel = static fn (string $condition): string => $conditionLabels[$condition] ?? ucwords(strtolower(str_replace('_', ' ', $condition)));
?>
<div class="tm-results-fragment" data-tire-total="<?= (int) $total ?>">
    <?php if ($records === []): ?>
        <div class="tm-surface-empty"><i class="fas fa-search" aria-hidden="true"></i><?= esc(lang('Tire.noTiresFound')) ?></div>
    <?php else: ?>
        <table class="table align-middle tm-table" id="tire-master-table" dir="ltr">
            <thead><tr><th><?= esc(lang('Tire.serialNumberColumn')) ?></th><th><?= esc(lang('Tire.specification')) ?></th><th><?= esc(lang('Tire.tireCondition')) ?></th><th><?= esc(lang('Tire.currentAssignment')) ?></th><th><?= esc(lang('Tire.totalLife')) ?></th><th><?= esc(lang('Tire.storeLocation')) ?></th><th><?= esc(lang('Tire.received')) ?></th><th class="text-end"><?= esc(lang('Tire.actions')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($records as $tire): ?>
                <?php
                $isDeleted = $tire->deleted_at !== null;
                $condition = $conditionLabel($tire->condition_status);
                $specification = trim(($tire->tire_size ?? '—') . ' · ' . ($tire->ply_rating ?? '—') . ' PR · ' . ($tire->pattern ?? ''), ' ·');
                $storeLocation = trim(($tire->warehouse_name ?? '') . ' · ' . ($tire->warehouse_location_name ?? ''), ' ·') ?: lang('Tire.noLocation');
                ?>
                <tr data-tire-hash="<?= esc($tire->hash_id) ?>">
                    <td><a href="<?= $isDeleted ? '#' : url_to('tire-master-show', $tire->hash_id) ?>" data-tire-link><?= esc($tire->serial_no) ?></a><span class="tm-cell-sub"><?= esc($tire->barcode ? lang('Tire.barcode') . ' ' . $tire->barcode : lang('Tire.noBarcode')) ?></span></td>
                    <td><?= esc($tire->brand_name ?? '—') ?><span class="tm-cell-sub"><?= esc($specification) ?></span><span class="visually-hidden"><?= esc(trim(($tire->item_code ?? '') . ' · ' . ($tire->item_title ?? ''), ' ·')) ?></span></td>
                    <td class="tm-row-status"><span class="tm-status-badge <?= esc($conditionTone($tire->condition_status)) ?>"><?= esc($condition) ?></span><?php if (! $tire->is_active): ?><span class="tm-cell-sub"><span class="tm-status-badge gray" data-tire-inactive-indicator><?= esc(lang('Tire.inactive')) ?></span></span><?php endif; ?></td>
                    <td><?= esc($tire->current_vehicle_plate_number ?? (($tire->current_position_code ?? null) ? lang('Tire.sparePosition') : '—')) ?><span class="tm-cell-sub"><?= esc($tire->current_position_code ?? '') ?></span></td>
                    <td><?= esc(number_format((float) ($tire->display_total_life_km ?? $tire->total_life_km ?? 0), 2)) ?> km</td>
                    <td><?= esc($storeLocation) ?></td>
                    <td><?= esc($tire->received_date ?: '—') ?><?php if ($tire->long_storage_flag): ?><span class="tm-cell-sub"><?= esc(lang('Tire.longStored')) ?></span><?php endif; ?></td>
                    <td class="text-end text-nowrap align-middle">
                        <?php if (! $isDeleted): ?>
                            <div class="dropdown">
                                <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="<?= esc(lang('Tire.tireActions')) ?>" aria-label="<?= esc(lang('Tire.tireActions')) ?>: <?= esc($tire->serial_no) ?>"></button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li><button class="dropdown-item" type="button" hx-get="<?= url_to('tire-master-quick-view', $tire->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.quickView')) ?></button></li>
                                    <li><hr class="dropdown-divider mx-2"></li>
                                    <li><a class="dropdown-item" href="<?= url_to('tire-master-show', $tire->hash_id) ?>"><?= esc(lang('Tire.show')) ?></a></li>
                                    <?php if ($canEdit): ?>
                                        <li><hr class="dropdown-divider mx-2"></li>
                                        <li><a class="dropdown-item" href="<?= url_to('tire-master-edit', $tire->hash_id) ?>"><?= esc(lang('Tire.edit')) ?></a></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
