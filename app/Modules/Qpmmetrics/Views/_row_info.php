<td><a href="<?= url_to('qpmmetric-show', $qpmmetric->id) ?>"><?= esc($qpmmetric->period) ?></a></td>
<td><?= esc($qpmmetric->month) ?></td>
<td><?= esc($qpmmetric->year) ?></td>
<td><?= esc($qpmmetric->updated_at) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('qpmmetrics.edit') || auth()->user()->can('qpmmetrics.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('qpmmetrics.edit')) : ?>
                    <li><a href="<?= url_to('qpmmetric-edit', $qpmmetric->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('qpmmetrics.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('qpmmetric-delete', $qpmmetric->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('QpmItems.qpmitem')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
