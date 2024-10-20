<td><?= esc($item->code) ?></td>
<td><?= esc(mb_strtoupper($item->title)) ?></td>
<td><?= esc($item->quantity) ?></td>
<td><?= esc($item->type) ?></td>
<td><?= esc($item->price) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('items.edit') || auth()->user()->can('items.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('items.edit')) : ?>
                    <li><a href="<?= url_to('item-edit', $item->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('items.ddelete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('item-ddelete', $item->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('Items.item')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
