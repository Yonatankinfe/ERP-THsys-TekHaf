<td><?= esc($feedback->feedback_text) ?></td>
<td><?= esc($feedback->category) ?></td>
<td><?= esc($feedback->active) == 1 ? 'Yes' : 'No' ?></td>
<td><?= esc($feedback->position) ?></td>

<td class="justify-content-end">
    <?php if (auth()->user()->can('predefinedfeedback.edit') || auth()->user()->can('predefinedfeedback.delete')): ?>
        <!-- Action Menu -->
        <div class="dropdown">
            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
            <ul class="dropdown-menu">
                <?php if (auth()->user()->can('predefinedfeedback.edit')) : ?>
                    <li><a href="<?= url_to('predefined-feedback-edit', $feedback->id) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                <?php endif ?>
                <?php if (auth()->user()->can('predefinedfeedback.d3lete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('predefined-feedback-delete', $feedback->id) ?>" class="dropdown-item"
                        onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('predefinedfeedback.item')]) ?>)">
                            <?= lang('Bonfire.delete') ?>
                        </a>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    <?php endif ?>
</td>
