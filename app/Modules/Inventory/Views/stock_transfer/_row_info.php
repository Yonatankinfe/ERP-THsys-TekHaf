<td><a href='<?= url_to('item-show', $item->hash_id) ?>'><?= esc($item->code) ?></a></td>
<td><a href='<?= url_to('item-show', $item->hash_id) ?>'><?= esc($item->title) ?></a></td>
<td><?= esc(ucfirst(mb_strtolower($item->category_type))) ?></td>
<td><?= esc(getItemTypeName($item->type)) ?></td>
<td><?= esc($item->selling_price) ?></td>
<td><?= esc($item->current_stock) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('items.view') || auth()->user()->can('items.edit')  || auth()->user()->can('items.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">

                 <?php if (auth()->user()->can('items.view')) : ?>
                    <li><a href="<?= url_to('item-show', $item->hash_id) ?>" class="dropdown-item"><?= lang('Bonfire.show') ?></a></li>
                <?php endif ?>

                <?php if (auth()->user()->can('items.edit')) : ?>
                <li><hr class='dropdown-divider'></li>
                    <li><a href="<?= url_to('item-edit', $item->hash_id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                
            </ul>
        </div>
    <?php endif ?>
</td>
