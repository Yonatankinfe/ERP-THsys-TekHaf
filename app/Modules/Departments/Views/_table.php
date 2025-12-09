<div class="table-responsive">
    <table class="table table-hover" id="departmentsDatatable" name="departmentsDatatable">
        <?= $this->include('_table_head') ?>
        <tbody>
        <?php if (isset($departments) && count($departments)) : ?>
            <?php foreach ($departments as $department) : ?>
                <tr>

                    <?= view('App\Modules\Departments\Views\_row_info', ['department' => $department]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>



<script>
    
$(document).ready(function() {


new DataTable('#departmentsDatatable', {

    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
    autoWidth: false,
    data: dataSet
});

});

</script>
