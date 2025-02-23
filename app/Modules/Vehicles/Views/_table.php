<form action="<?= site_url(ADMIN_AREA . '/vehicles/delete-batch') ?>" method="post">
    <?= csrf_field() ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <?= $this->include('_table_head') ?>
            <tbody>
            <?php if (isset($vehicles) && count($vehicles)) : ?>
                <?php foreach ($vehicles as $vehicle) : ?>
                    <tr>
                        <?php if (auth()->user()->can('vehicles.delete')): ?>
                            <td>
                                <input type="checkbox" name="selects[<?= $vehicle->id ?>]" class="form-check">
                            </td>
                        <?php endif ?>
                        <?= view('App\Modules\Vehicles\Views\_row_info', ['vehicle' => $vehicle]) ?>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>

    <?php if (auth()->user()->can('vehicles.deelete')) : ?>
        <x-button onclick="return confirm('<?= lang('Bonfire.deleteSelectedConfirm', [lang('Vehicles.vehiclesAccusative')]) ?>')" color="outline-danger"><?= lang('Vehicles.deleteSelected') ?></x-button>
    <?php endif ?>
</form>
<div class="text-center">
    <?= $pager->links('default', 'bonfire_full_hx') ?>
</div>
