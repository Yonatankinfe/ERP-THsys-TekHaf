<div class="table-responsive">
    <table class="table table-hover">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($banks) && count($banks)) : ?>
            <?php foreach ($banks as $bank) : ?>
                <tr>
                    <?php if (auth()->user()->can('banks.delete')): ?>
                        <td>
                            <input type="checkbox" name="selects[<?= $bank->id ?>]" class="form-check">
                        </td>
                    <?php endif ?>
                    <?= view('App\Modules\Banks\Views\_row_info', ['bank' => $bank]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>



<div class="text-center">
    <?= $pager->links('default', 'bonfire_full') ?>
</div>
