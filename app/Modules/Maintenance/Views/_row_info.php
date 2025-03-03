<td><?= esc($request->order_number) ?></td>
<td><?= esc($request->vehicle_id) ?></td>
<td><?= esc($request->problem_description) ?></td>
<td><?= esc($request->requested_date) ?></td>
<td><?= esc($request->reported_by) ?></td>
<td><?= esc($request->assigned_mechanic) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('maintenancerequest.edit') || auth()->user()->can('maintenancerequest.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('maintenancerequest.edit')) : ?>
                    <li><a href="<?= url_to('maintenancerequest-edit', $request->hash_id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
              
            </ul>
        </div>
    <?php endif ?>
</td>
