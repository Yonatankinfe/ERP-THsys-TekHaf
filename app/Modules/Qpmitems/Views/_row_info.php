<td><?= esc($qpmitem->id) ?></td>
<td><?= esc($qpmitem->title) ?></td>
<td><?= esc($qpmitem->target_value) ?></td>
<td><?= esc($qpmitem->measurement_unit) ?></td>
<td><?= esc($qpmitem->measurement_frequency) ?></td>
<td><?= esc($qpmitem->updated_at) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('qpmitems.edit') || auth()->user()->can('qpmitems.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('qpmitems.edit')) : ?>
                    <li><a href="<?= url_to('qpmitem-edit', $qpmitem->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('qpmitems.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('qpmitem-delete', $qpmitem->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('QpmItems.qpmitem')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
