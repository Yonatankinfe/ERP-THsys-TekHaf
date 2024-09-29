<div class="table-responsive">
    <table class="table table-hover">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($qpmitems) && count($qpmitems)) : ?>
            <?php foreach ($qpmitems as $qpmitem) : ?>
                <tr>
                    <?php if (auth()->user()->can('qpmitems.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $qpmitem->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Qpmitems\Views\_row_info', ['qpmitem' => $qpmitem]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('qpmitems.delete')) : ?>
    <x-button color="outline-danger"><?= lang('Qpmitems.deleteSelected') ?></x-button>
    <?php endif ?>

<div class="text-center">
    <?= $pager->links('default', 'bonfire_full') ?>
</div>
