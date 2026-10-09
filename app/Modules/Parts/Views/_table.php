<?php
/**
 * Parts list — DataTables 2.1.8, client-side.
 * Toolbar (search + per-page) lives on the parent page and drives this
 * table through the DataTables API. DT's own footer (info + pager) stays
 * enabled; drawCallback applies Bootstrap utility classes to it so the
 * bottom row matches the rest of the card. Decoration only — wrapped in
 * try/catch so it can never break the table itself.
 *
 * @var array $parts
 */

 $emptyMsg = auth()->user()->can('parts.create')
    ? '<div class="st-empty">No parts yet — <a href="' . url_to('part-new') . '" class="po-link-btn">create the first one</a></div>'
    : '<div class="st-empty">No parts yet.</div>';
?>
<div class="st-table-wrap">
    <table id="partsTable" class="st-table" width="100%" style="width:100%"></table>
</div>

<script>
var dataSet = [
<?php if (isset($parts) && count($parts)) : ?>
    <?php foreach ($parts as $part) : ?>
        <?php
        $id      = (int) $part->id;
        $canEdit = auth()->user()->can('parts.edit');

        $codeCell = '<div class="st-item__code"><a href="' . url_to('part-show', $id) . '" class="text-decoration-none">'
            . esc($part->part_number) . '</a></div>';

        $nameCell = '<div class="st-item__title"><a href="' . url_to('part-edit', $id) . '" class="text-reset text-decoration-none">'
            . esc(mb_strtoupper(trim($part->part_name))) . '</a></div>';

        $priceCell = number_format((float) $part->unit_price, 2);

        $qty     = (float) $part->stock_quantity;
        $qtyCell = $qty > 0 ? number_format($qty, 2) : '<span class="st-pending">0.00</span>';

        $updatedCell = '<span class="small text-secondary">'
            . esc(date('M d, Y', strtotime((string) $part->updated_at))) . '</span>';

        $buttonsCell = '<div class="dropdown">'
            . '<button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" aria-expanded="false"></button>'
            . '<ul class="dropdown-menu dropdown-menu-end">'
            . '<li><a class="dropdown-item" href="' . url_to('part-show', $id) . '">Show</a></li>'
            . ($canEdit
                ? '<li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="' . url_to('part-edit', $id) . '">' . lang('Bonfire.edit') . '</a></li>'
                : '')
            . '</ul></div>';

        echo json_encode([$codeCell, $nameCell, $priceCell, $qtyCell, $updatedCell, $buttonsCell]) . ',';
        ?>
    <?php endforeach ?>
<?php endif ?>
];

 $(document).ready(function () {
    var table = new DataTable('#partsTable', {
        data: dataSet,
        columns: [
            { title: '<?= lang('Parts.partNumber') ?>' },
            { title: '<?= lang('Parts.partName') ?>' },
            { title: '<?= lang('Parts.unitPrice') ?>',       className: 'st-td--num' },
            { title: '<?= lang('Parts.quantityOnHand') ?>', className: 'st-td--num' },
            { title: '<?= lang('Parts.updated') ?>' },
            { title: '', className: 'text-end', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']],
        pageLength: 25,
        autoWidth: false,
        layout: {
            topStart: null,
            topEnd: null,
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        language: {
            info: '<span class="small text-secondary">Showing _START_&ndash;_END_ of _TOTAL_ parts</span>',
            emptyTable: <?= json_encode($emptyMsg) ?>,
            zeroRecords: 'No matching parts found',
            paginate: {
                previous: '<i class="fas fa-chevron-left" aria-hidden="true"></i>',
                next: '<i class="fas fa-chevron-right" aria-hidden="true"></i>'
            }
        },
        drawCallback: function () {
            try {
                var $wrap = $('#partsTable').closest('.dt-container');
                if (!$wrap.length) { $wrap = $('#partsTable').parent(); }

                // Bottom layout row (info + pager). Falls back to the last
                // child row if DT ever renames the class.
                var $bottom = $wrap.find('.dt-layout-bottom');
                if (!$bottom.length) { $bottom = $wrap.children('div').last(); }

                // One row: info left, pager right, padded like a card footer.
                $bottom.addClass('d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2 border-top bg-body-tertiary');

                // Pager → Bootstrap segmented control.
                $bottom.find('nav').addClass('btn-group');
                $bottom.find('button').addClass('btn btn-sm').removeClass('btn-primary');
                $bottom.find('button.current').addClass('btn-primary');
            } catch (e) { /* decoration only — never break the table */ }
        }
    });

    // ---- Toolbar wiring (search + per-page) — RESTORED -------------------
    $('#parts-search').on('input', function () {
        table.search(this.value).draw();
    });

    $('#parts-length').on('change', function () {
        table.page.len(+this.value).draw();
    });
});
</script>