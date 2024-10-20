<div class="table-responsive">
    <table data-order='[[ 2, "asc" ]]' id="itemsDatatable" class="table table-hover" style="width:100%">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($items) && count($items)) : ?>
            <?php foreach ($items as $item) : ?>
                <tr>
                    <?php if (auth()->user()->can('items.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $item->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Items\Views\_row_info', ['item' => $item]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('items.ddelete')) : ?>
    <x-button color="outline-danger"><?= lang('Items.deleteSelected') ?></x-button>
    <?php endif ?>

