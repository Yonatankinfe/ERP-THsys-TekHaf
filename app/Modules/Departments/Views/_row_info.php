<td><?= esc($department->id) ?></td>
<td><?= esc($department->title) ?></td>
<td><?= esc($department->head_of_department) ?></td>
<td><?= esc($department->number_of_employees) ?></td>
<td><?= esc(number_format($department->budget)) ?></td>
<td><?= esc($department->updated_at) ?></td>
<td class="justify-content-end">
    <?php if (auth()->user()->can('departments.edit') || auth()->user()->can('departments.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('departments.edit')) : ?>
                    <li><a href="<?= url_to('department-edit', $department->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('departments.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('department-delete', $department->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('Pages.department')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
