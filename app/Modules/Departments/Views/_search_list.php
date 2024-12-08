<table class="table table-hover">
    <?= $this->setData(['headers' => [
        'id'            => lang('Departments.id'),
                'title'         => lang('Departments.title'),
                'head_of_department'       => lang('Departments.headOfDepartment'),
                'number_of_employees'       => lang('Departments.numberOfStaff'),
                'budget'       => lang('Departments.budget'),
                'updated_at'    => lang('Departments.updated')
    ]])->include('_table_head') ?>
    <tbody>
        <?php foreach ($rows as $department) : ?>
            <tr>
                <?= view('App\Modules\Departments\Views\_row_info', ['department' => $department]) ?>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>