<td><?= esc($vehicle->plate_number) ?></td>
<td><?= esc($vehicle->brand) ?></td>
<td><?= esc($vehicle->vehicle_type) ?></td>
<td><?= esc(ucwords($vehicle->status)) ?></td>
<td><?= esc($vehicle->updated_at) ?></td>
<td class="text-end">
    <?php if (auth()->user()->can('vehicles.edit') || auth()->user()->can('vehicles.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('vehicles.edit')) : ?>
                    <li><a href="<?= url_to('vehicle-edit', $vehicle->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('vehicles.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('vehicle-delete', $vehicle->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('Vehicles.vehicle')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
