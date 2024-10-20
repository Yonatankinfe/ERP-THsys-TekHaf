<div class="table-responsive">
    <table data-order='[[ 1, "asc" ]]' id="salesRepDatatable" class="table table-hover" style="width:100%">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($salesrep) && count($salesrep)) : ?>
            <?php foreach ($salesrep as $rep) : ?>
                <tr>
                    <?php if (auth()->user()->can('salesrepresentatives.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $rep->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\SalesRepresentatives\Views\_row_info', ['rep' => $rep]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('salesrepresentatives.ddelete')) : ?>
    <x-button color="outline-danger"><?= lang('SalesRepresentatives.deleteSelected') ?></x-button>
    <?php endif ?>

