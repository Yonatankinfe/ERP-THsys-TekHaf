<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'code'            => lang('RawMaterials.code'),
        'name'         => lang('RawMaterials.name'),
        'description'       => lang('RawMaterials.description'),
        'unit_of_measure'    => lang('RawMaterials.unit'),
        'updated_at'    => lang('RawMaterials.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $material) : ?>
            <tr>
                <?= view('App\Modules\RawMaterials\Views\_row_info', ['material' => $material]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>


