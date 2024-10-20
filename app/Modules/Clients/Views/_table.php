<div class="table-responsive">
    <table data-order='[[ 1, "asc" ]]' id="customersDatatable" class="table table-hover" style="width:100%">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($client) && count($client)) : ?>
            <?php foreach ($client as $c) : ?>
                <tr>
                    <?php if (auth()->user()->can('clients.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $c->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Clients\Views\_row_info', ['c' => $c]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('clients.ddelete')) : ?>
    <x-button color="outline-danger"><?= lang('Clients.deleteSelected') ?></x-button>
    <?php endif ?>

