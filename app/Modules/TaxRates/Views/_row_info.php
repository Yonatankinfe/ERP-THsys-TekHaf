<td><?= esc($taxRate->id) ?></td>
<td><?= esc($taxRate->title) ?></td>
<td><?= esc($taxRate->rate) ?></td>
<td><?= esc($taxRate->rate) ?></td>
<td><?= esc($taxRate->updated_at) ?></td>
<td class="text-end">
    <?php if (auth()->user()->can('taxrates.edit') || auth()->user()->can('taxrates.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('taxrates.edit')) : ?>
                    <li><a href="<?= url_to('taxrate-edit', $taxRate->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('taxrates.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('taxrate-delete', $taxRate->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('TaxRates.taxRate')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
