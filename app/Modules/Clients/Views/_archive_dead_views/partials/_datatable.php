<?php
$order      = $order ?? null;
$ordering   = $ordering ?? true;
$showSearch = $showSearch ?? true;
$exportExcludeLast = $exportExcludeLast ?? true;
$exportColumns = $exportExcludeLast ? ':not(:last-child)' : ':visible';
?>
<script>
(function () {
    function initProductionDataTable() {
        if (typeof $ === 'undefined' || ! $.fn.dataTable) {
            return;
        }

        if ($.fn.dataTable.Buttons) {
            $.fn.dataTable.Buttons.defaults.dom.button.className = 'btn btn-sm';
        }

        var $table = $('#<?= esc($tableId, 'js') ?>');
        if (! $table.length || $.fn.DataTable.isDataTable($table)) {
            return;
        }

        $table.DataTable({
            layout: {
                topStart: <?= $showSearch ? "'search'" : 'null' ?>,
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            searchDelay: 300,
            ordering: <?= $ordering ? 'true' : 'false' ?>,
<?php if ($order !== null): ?>
            order: <?= $order ?>,
<?php endif; ?>
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel me-1"></i><?= esc(lang('Production.exportToExcel'), 'js') ?>',
                    title: '<?= esc($exportTitle, 'js') ?>',
                    className: 'btn-outline-success me-1',
                    exportOptions: { columns: <?= json_encode($exportColumns) ?> }
                },

                {
                    extend: 'print',
                    text: '<i class="fas fa-print me-1"></i><?= esc(lang('Production.print'), 'js') ?>',
                    title: '<?= esc($exportTitle, 'js') ?>',
                    className: 'btn-outline-secondary',
                    autoPrint: false,
                    exportOptions: { columns: <?= json_encode($exportColumns) ?> }
                }
            ],
            language: {
                search: "",
                searchPlaceholder: "<?= esc($searchPlaceholder ?? lang('Production.search'), 'js') ?>"
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initProductionDataTable);
    } else {
        initProductionDataTable();
    }
})();
</script>
