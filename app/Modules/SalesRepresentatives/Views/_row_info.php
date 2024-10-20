<td><?= esc($rep->first_name) ?></td>
<td><?= esc($rep->last_name) ?></td>
<td><?= esc($rep->email) ?></td>
<td><?= esc($rep->phone) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('salesrepresentatives.edit') || auth()->user()->can('salesrepresentatives.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('salesrepresentatives.edit')) : ?>
                    <li><a href="<?= url_to('salesrep-edit', $rep->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('salesrepresentatives.ddelete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('salesrep-ddelete', $rep->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('SalesRepresentatives.item')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
