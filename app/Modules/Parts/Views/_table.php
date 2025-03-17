<form action="<?= site_url(ADMIN_AREA . '/parts/delete-batch') ?>" method="post">
    <?= csrf_field() ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <?= $this->include('_table_head') ?>
            <tbody>
            <?php if (isset($parts) && count($parts)) : ?>



                <?php foreach ($parts as $part) : ?>
                    <tr>
                        <?php if (auth()->user()->can('parts.delete')): ?>
                            <td>
                                <input type="checkbox" name="selects[<?= $part->id ?>]" class="form-check">
                            </td>
                        <?php endif ?>
                        <?= view('App\Modules\Parts\Views\_row_info', ['part' => $part]) ?>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>

</form>

<div class="text-center">
    <?= $pager->links('default', 'bonfire_full_hx') ?>
</div>
