<td> </td>
<td><?= esc($vehicle->chassis_number) ?></td>
<td><?= esc($vehicle->engine_number) ?></td>
<td><?= esc($vehicle->type) ?></td>
<td><?= esc($vehicle->quantity) ?></td>
<td><?= esc($vehicle->merchandise_amount) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('vehicleidentification.edit') || auth()->user()->can('vehicleidentification.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('vehicleidentification.edit')) : ?>
                    <li><a href="<?= url_to('vehicleidentification-edit', $vehicle->hash_id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
              
            </ul>
        </div>
    <?php endif ?>
</td>
