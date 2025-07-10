<div class="row">
<div class="col-md-12">
<div class="table-responsive">
<table id="partHistoryData" class="table table-sm table-hover" width="100%" style="width:100%;">
 	<thead>
        <tr>            
            <th><?= lang('Parts.orderNumber') ?></th>
            <th><?= lang('Parts.plateNumber') ?></th>
            <th><?= lang('Parts.activityType') ?></th>
            <th><?= lang('Parts.date') ?></th>
            <th><?= lang('Parts.quantity') ?></th>
            <th><?= lang('Parts.unitCost') ?> (<?= lang('Parts.etb') ?>)</th>
            <th><?= lang('Parts.totalAmount') ?> (<?= lang('Parts.etb') ?>)</th>
        </tr>
    </thead> 

    <tbody>
        
    	<?php if (! empty($history)) : ?>
       	<?php foreach ($history as $history_item): ?>    

                <tr>                    
                    <td><?= esc($history_item['order_number']) ?></td>
                    <td><?= esc($history_item['plate_number']) ?></td>
                    <td class="text-capitalize"><?= esc($history_item['activity_type']) ?></td>
                    <td><?= esc($history_item['activity_date']) ?></td>
                    <td><?= esc($history_item['unit_used']) ?></td>
                    <td><?= number_format($history_item['unit_cost'], 2) ?></td>
                    <td><?= number_format($history_item['total_used'], 2) ?></td>
                </tr>

        <?php endforeach; ?>
        <?php endif; ?>
        
    </tbody>
</table>
</div>

</div>
</div>

<script>
	$(document).ready(function() {		

    new DataTable('#partHistoryData', {
    
   order: [[3, 'desc']],
   layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: '<?= lang('Parts.search') ?>'
            }
        },
    },
});
	});
</script>