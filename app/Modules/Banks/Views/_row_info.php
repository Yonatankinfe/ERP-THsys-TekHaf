
<td><?= esc($bank->name) ?></td>
<td><?= esc($bank->swift_code) ?></td>
<td><?= esc($bank->contact_number) ?></td>
<td><?= esc($bank->website) ?></td>
<td><?= esc($bank->established_year) ?></td>

<td class="justify-content-end">
    <?php if (auth()->user()->can('banks.edit') || auth()->user()->can('banks.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('banks.edit')) : ?>
                    <li><a href="<?= url_to('bank-edit', $bank->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('banks.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('bank-delete', $bank->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('Banks.page')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
