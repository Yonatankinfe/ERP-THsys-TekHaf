<td><a href="<?= url_to('part-show', $part->id) ?>"><?= esc($part->part_number) ?></a></td>
<td><?= esc($part->part_name) ?></td>
<td><?= esc($part->unit_price) ?></td>
<td><?= esc($part->updated_at) ?></td>
<td class="text-end">
    <?php if (auth()->user()->can('parts.edit') || auth()->user()->can('parts.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('parts.edit')) : ?>
                    <li><a href="<?= url_to('part-edit', $part->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('parts.delete')): ?>
                    

                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
