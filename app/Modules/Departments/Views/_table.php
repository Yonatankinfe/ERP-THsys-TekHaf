<div class="table-responsive">
    <table class="table table-hover">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($departments) && count($departments)) : ?>
            <?php foreach ($departments as $department) : ?>
                <tr>
                    <?php if (auth()->user()->can('departments.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $department->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Departments\Views\_row_info', ['department' => $department]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>

<?php if (auth()->user()->can('departments.delete')) : ?>
    <x-button color="outline-danger"><?= lang('Departments.deleteSelected') ?></x-button>
    <?php endif ?>

<div class="text-center">
    <?= $pager->links('default', 'bonfire_full') ?>
</div>
