<div class="table-responsive">
    <table class="table table-hover">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($qpmmetrics) && count($qpmmetrics)) : ?>
            <?php foreach ($qpmmetrics as $qpmmetric) : ?>
                <tr>
                    <?php if (auth()->user()->can('qpmmetrics.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $qpmmetric->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Qpmmetrics\Views\_row_info', ['qpmmetric' => $qpmmetric]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('qpmmetrics.delete')) : ?>
    <x-button color="outline-danger"><?= lang('Qpmmetrics.deleteSelected') ?></x-button>
    <?php endif ?>

<div class="text-center">
    <?= $pager->links('default', 'bonfire_full') ?>
</div>
