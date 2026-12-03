<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('tdc-list-table');
    const search = document.getElementById('tdc-search');
    const count = document.getElementById('tdc-record-count');
    const filterToggle = document.getElementById('tdc-filter-toggle');
    const filterPanel = document.getElementById('tdc-filter-panel');
    const filterBadge = document.getElementById('tdc-active-filter-count');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    const form = document.getElementById('tdc-filter-form');

    filterToggle?.addEventListener('click', function () {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });

    const updateFilterBadge = function () {
        if (!form || !filterBadge) return;
        const activeCount = filterNames.filter((name) => String(form.elements[name]?.value || '').trim() !== '').length;
        filterBadge.textContent = String(activeCount);
        filterBadge.hidden = activeCount === 0;
    };
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
        field.addEventListener('input', updateFilterBadge);
        field.addEventListener('change', updateFilterBadge);
    });

    if (!table || !window.jQuery || !jQuery.fn.DataTable) return;

    const dataTable = jQuery(table).DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
            info: <?= json_encode(lang('Tire.dataTableInfo'), JSON_THROW_ON_ERROR) ?>,
            infoEmpty: <?= json_encode(lang('Tire.dataTableInfoEmpty'), JSON_THROW_ON_ERROR) ?>,
            infoFiltered: <?= json_encode(lang('Tire.dataTableInfoFiltered'), JSON_THROW_ON_ERROR) ?>,
            zeroRecords: <?= json_encode(lang('Tire.dataTableZeroRecords'), JSON_THROW_ON_ERROR) ?>,
            emptyTable: <?= json_encode(lang('Tire.dataTableEmptyTable'), JSON_THROW_ON_ERROR) ?>,
            processing: <?= json_encode(lang('Tire.dataTableProcessing'), JSON_THROW_ON_ERROR) ?>,
            paginate: {
                previous: <?= json_encode(lang('Tire.dataTablePrevious'), JSON_THROW_ON_ERROR) ?>,
                next: <?= json_encode(lang('Tire.dataTableNext'), JSON_THROW_ON_ERROR) ?>,
            },
        },
        columnDefs: [{ orderable: false, searchable: false, targets: [-1] }],
        drawCallback: function () {
            const page = this.api().page.info();
            if (count) count.textContent = new Intl.NumberFormat().format(page.recordsDisplay);
        },
    });

    if (search) {
        if (search.value) dataTable.search(search.value).draw();
        jQuery(search).on('input.tdcList', function () {
            dataTable.search(this.value).draw();
        });
    }
});
</script>
