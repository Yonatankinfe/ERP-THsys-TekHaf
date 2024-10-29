<div class="table-responsive">
    <table class="table table-hover">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($regions) && count($regions)) : ?>
            <?php foreach ($regions as $region) : ?>
                <tr>
                    <?php if (auth()->user()->can('regions.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $region->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Regions\Views\_row_info', ['region' => $region]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('regions.delete')) : ?>
    <x-button color="outline-danger"><?= lang('Regions.deleteSelected') ?></x-button>
    <?php endif ?>

<div class="text-center">
    <?= $pager->links('default', 'bonfire_full') ?>
</div>
