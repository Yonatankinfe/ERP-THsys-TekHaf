<form action="<?= site_url(ADMIN_AREA . '/parts/delete-batch') ?>" method="post">
    <?= csrf_field() ?>
    <div class="table-responsive">
        <table class="table table-hover" id="partsData">
           
             <thead>
            <tr>
                <th>Part number</th>
                <th>Part name</th>
                <th>Unit price</th>
                <th>Updated</th>
                <th> </th>               
                
            </tr>
        </thead>
            <tbody>
            <?php if (isset($parts) && count($parts)) : ?>

                <?php foreach ($parts as $part) : ?>
                    <tr>                       
                        <?= view('App\Modules\Parts\Views\_row_info', ['part' => $part]) ?>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
            </tbody>
        </table>
    </div>

</form>

<script>
    $(document).ready(function() {         

        new DataTable('#partsData', {
            
           order: [[0, 'asc']],
           layout: {
                    topEnd: 'pageLength',
                topStart: {
                    search: {
                        placeholder: 'Search'
                    }
                },

            },
        });
            });
</script>

