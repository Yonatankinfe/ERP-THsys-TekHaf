<?php
/**
 * Part movement history — swapped into #parthistory by the show page's
 * History tab (hx-get … click once). DataTables enhances the server-rendered
 * rows; the toolbar above the table drives search + page-length through the
 * DT API so the controls match the ERP chrome instead of DT's defaults.
 *
 * @var array $history
 */
?>
<div class="st-lines">

    <div class="st-lines__head">
        <div class="po-bom-search">
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="text" id="part-history-search" class="po-bom-search__input"
                   placeholder="<?= lang('Parts.search') ?> order #, plate, activity…"
                   autocomplete="off"
                   aria-label="<?= lang('Parts.search') ?> part history">
        </div>

        <label class="d-flex align-items-center gap-2 mb-0 small text-secondary">
            Per page
            <select id="part-history-length" class="form-select form-select-sm w-auto rounded-pill">
                <option value="10">10</option>
                <option value="25" selected>25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </label>
    </div>

    <div class="st-table-wrap">
        <table id="partHistoryData" class="st-table st-table--audit" width="100%" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Parts.orderNumber') ?></th>
                    <th><?= lang('Parts.plateNumber') ?></th>
                    <th><?= lang('Parts.activityType') ?></th>
                    <th><?= lang('Parts.date') ?></th>
                    <th class="text-end"><?= lang('Parts.quantity') ?></th>
                    <th class="text-end"><?= lang('Parts.unitCost') ?> (<?= lang('Parts.etb') ?>)</th>
                    <th class="text-end"><?= lang('Parts.totalAmount') ?> (<?= lang('Parts.etb') ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($history)) : ?>
                    <?php foreach ($history as $h): ?>
                        <tr>
                            <td><span class="st-item__code"><?= esc($h['order_number']) ?></span></td>
                            <td><?= esc($h['plate_number']) ?></td>
                            <td class="text-capitalize"><?= esc($h['activity_type']) ?></td>
                            <td><?= esc($h['activity_date']) ?></td>
                            <td class="st-td--num"><?= esc($h['unit_used']) ?></td>
                            <td class="st-td--num"><?= number_format((float) $h['unit_cost'], 2) ?></td>
                            <td class="st-td--num"><?= number_format((float) $h['total_used'], 2) ?></td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<script>
 $(document).ready(function () {
    var table = new DataTable('#partHistoryData', {
        order: [[3, 'desc']],          // newest activity first, as before
        pageLength: 25,
        autoWidth: false,
        layout: {
            // DT's own search/length controls are replaced by the toolbar above
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        language: {
            info: '<span class="small text-secondary">Showing _START_&ndash;_END_ of _TOTAL_ movements</span>',
            emptyTable: '<div class="st-empty">No movement history yet — this part hasn\'t appeared on any order.</div>',
            zeroRecords: 'No matching movements found',
            paginate: {
                previous: '<i class="fas fa-chevron-left" aria-hidden="true"></i>',
                next: '<i class="fas fa-chevron-right" aria-hidden="true"></i>'
            }
        },
        drawCallback: function () {
            try {
                var $wrap = $('#partHistoryData').closest('.dt-container');
                if (!$wrap.length) { $wrap = $('#partHistoryData').parent(); }

                var $bottom = $wrap.find('.dt-layout-bottom');
                if (!$bottom.length) { $bottom = $wrap.children('div').last(); }

                // Info left, pager right, padded like a card footer
                $bottom.addClass('d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2 border-top bg-body-tertiary');

                // Pager → Bootstrap segmented control, current page in brand blue
                $bottom.find('nav').addClass('btn-group');
                $bottom.find('button').addClass('btn btn-sm').removeClass('btn-primary');
                $bottom.find('button.current').addClass('btn-primary');
            } catch (e) { /* decoration only — never break the table */ }
        }
    });

    $('#part-history-search').on('input', function () {
        table.search(this.value).draw();
    });

    $('#part-history-length').on('change', function () {
        table.page.len(+this.value).draw();
    });
});
</script>