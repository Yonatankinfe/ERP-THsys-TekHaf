<?php
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
$financialDocumentModel = new FinancialDocumentModel();
?>

<div class="erp-lines mb-3">
    <div class="erp-table-wrap p-3">
        <table id="itemHistoryData" class="table erp-table erp-table--compact nowrap" style="width:100%;">
            <thead>
                <tr>
                    <th scope="col"><?= lang('Items.customerName') ?></th>
                    <th scope="col"><?= lang('Items.labelInvoiceNumber') ?></th>
                    <th scope="col"><?= lang('Items.labelSalesType') ?></th>
                    <th scope="col"><?= lang('Items.date') ?></th>
                    <th scope="col" class="erp-th--num"><?= lang('Items.unitSold') ?></th>
                    <th scope="col" class="erp-th--num"><?= lang('Items.unitPriceEtb') ?></th>
                    <th scope="col" class="erp-th--num"><?= lang('Items.salesEtb') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($history)) : ?>
                    <?php foreach ($history as $sale) : ?>
                        <?php $salesType = $financialDocumentModel->getSalesTypeLabel($sale['type']); ?>
                        <tr>
                            <td class="text-uppercase fw-medium"><?= esc($sale['customer_name']) ?></td>
                            <td><?= esc($sale['reference_number']) ?></td>
                            <td><?= esc($salesType) ?></td>
                            <td><?= esc($sale['issue_date']) ?></td>
                            <td class="erp-td--num"><?= esc($sale['unit_sold']) ?></td>
                            <td class="erp-td--num"><?= number_format((float) $sale['unit_price'], 2) ?></td>
                            <td class="erp-td--num fw-medium"><?= number_format((float) $sale['sales'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const tableSelector = '#itemHistoryData';
    if (typeof $ === 'undefined' || typeof DataTable === 'undefined') {
        return;
    }

    if ($.fn.DataTable.isDataTable(tableSelector)) {
        $(tableSelector).DataTable().destroy();
    }

    const historyTable = new DataTable(tableSelector, {
        responsive: false,
        order: [[3, 'desc']],
        pageLength: 25,
        layout: {
            topStart: {
                div: {
                    html: '<div class="erp-bom-search">'
                        + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                        + '<input type="text" id="item_history_search" class="erp-bom-search__input" '
                        + 'placeholder="<?= lang('Items.search') ?>..." autocomplete="off" '
                        + 'aria-label="<?= lang('Items.search') ?>">'
                        + '</div>'
                }
            },
            topEnd: 'pageLength',
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        language: {
            search: '',
            lengthMenu: '<?= lang('Items.show') ?> _MENU_ <?= lang('Items.entries') ?>',
            info: '<?= lang('Items.showing') ?> _START_ <?= lang('Items.to') ?> _END_ <?= lang('Items.of') ?> _TOTAL_ <?= lang('Items.entries') ?>',
            emptyTable: '<?= lang('Items.noDataAvailable') ?>',
            zeroRecords: '<?= lang('Items.noMatchingRecords') ?>'
        }
    });

    let historySearchTimer = null;
    $('#item_history_search').off('input').on('input', function () {
        clearTimeout(historySearchTimer);
        const value = this.value;
        historySearchTimer = setTimeout(function () {
            historyTable.search(value).draw();
        }, 300);
    });
})();
</script>
