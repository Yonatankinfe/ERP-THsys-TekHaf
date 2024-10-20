<td><?= esc($c->title) ?></td>
<td><?= esc($c->tin) ?></td>
<td><?= esc($c->primary_email) ?></td>
<td><?= esc($c->work_phone) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('clients.edit') || auth()->user()->can('clients.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('clients.edit')) : ?>
                    <li><a href="<?= url_to('customer-edit', $c->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('clients.ddelete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('customer-ddelete', $c->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('Clients.client')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
