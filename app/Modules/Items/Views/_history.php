<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
$financialDocumentModel = new FinancialDocumentModel();
?>

<div class="row">
<div class="col-md-12">
<div class="table-responsive">
<table id="itemHistoryData" class="table table-sm table-hover" width="100%" style="width:100%;">
 	<thead>
        <tr>
            <th>Customer name</th>
            <th><?= lang('Items.labelInvoiceNumber') ?></th>
            <th><?= lang('Items.labelSalesType') ?></th>
            <th>Date</th>
            <th>Unit sold</th>
            <th>Unit price (ETB)</th>
            <th>Sales (ETB)</th>
        </tr>
    </thead> 

    <tbody>
        
    	<?php if (! empty($history)) : ?>
       	<?php foreach ($history as $sale) : ?>
       	<?php
       		$salesType = esc($financialDocumentModel->getSalesTypeLabel($sale['type']));
       	?>	


                <tr>
                    <td class="text-uppercase"><?= esc($sale['customer_name']) ?></td>
                    <td><?= esc($sale['reference_number']) ?></td>
                    <td><?= $salesType ?></td>
                    <td><?= esc($sale['issue_date']) ?></td>
                    <td><?= esc($sale['unit_sold']) ?></td>
                    <td><?= number_format($sale['unit_price'], 2) ?></td>
                    <td><?= number_format($sale['sales'], 2) ?></td>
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

new DataTable('#itemHistoryData', {
    
   order: [[3, 'desc']],
   pageLength: 25,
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



