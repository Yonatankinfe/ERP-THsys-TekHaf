<div class="table-responsive">
    <table data-order='[[ 0, "asc" ]]' id="predefinedFeedbackDatatable" class="table table-hover" style="width:100%">
        <?= $this->include('_table_head') ?>



        <tbody>
        <?php if (isset($predefinedfeedback) && count($predefinedfeedback)) : ?>
            <?php foreach ($predefinedfeedback as $feedback) : ?>
                <tr>
                    
                    <?= view('App\Modules\PredefinedFeedback\Views\_row_info', ['feedback' => $feedback]) ?>
                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>


