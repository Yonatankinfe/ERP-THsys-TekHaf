<script>
(() => {
    const rejectForm = document.getElementById('reject-inspection-list-form');
    const submitApprovalForm = document.getElementById('submit-inspection-approval-form');
    const quickViewRoot = document.getElementById('inspection-quick-view-modal-root');

    const closeQuickView = () => {
        const modal = quickViewRoot?.querySelector('#ti-inspection-quick-view');
        const backdrop = quickViewRoot?.querySelector('.ti-inspection-qv-backdrop');
        if (!modal) return;
        modal.classList.remove('show', 'd-block');
        modal.setAttribute('aria-hidden', 'true');
        backdrop?.classList.remove('show');
        document.body.classList.remove('modal-open');
        window.setTimeout(() => {
            if (quickViewRoot?.querySelector('#ti-inspection-quick-view') === modal) quickViewRoot.innerHTML = '';
        }, 300);
    };

    document.body.addEventListener('htmx:afterSwap', (event) => {
        if (event.detail?.target?.id !== 'inspection-quick-view-modal-root') return;
        const modal = document.querySelector('#inspection-quick-view-modal-root #ti-inspection-quick-view');
        const backdrop = document.querySelector('#inspection-quick-view-modal-root .ti-inspection-qv-backdrop');
        if (!modal) return;
        document.body.classList.add('modal-open');
        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            backdrop?.classList.add('show');
            modal.focus({ preventScroll: true });
        });
    });

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-ti-inspection-qv-close]')) closeQuickView();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && quickViewRoot?.querySelector('#ti-inspection-quick-view')) closeQuickView();
    });

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reject-url]');
        if (button && rejectForm) rejectForm.action = button.dataset.rejectUrl || '';
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-submit-approval-url]');
        if (button && submitApprovalForm) submitApprovalForm.action = button.dataset.submitApprovalUrl || '';
    });

    const table = document.getElementById('tire-inspection-table');
    const search = document.getElementById('inspection-search');
    const count = document.getElementById('inspection-request-count');
    const form = document.getElementById('tire-inspection-filters');
    const filterPanel = document.getElementById('inspection-filter-panel');
    const filterToggle = document.getElementById('inspection-filter-toggle');
    const filterBadge = document.getElementById('inspection-active-filter-count');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    let filterTimer = null;

    const getActiveFilterCount = () => filterNames.filter((name) => {
        const field = form?.elements[name];
        if (!field) return false;
        const value = String(field.value || '').trim();
        return name === 'status' ? value !== '' && value.toUpperCase() !== 'ALL' : (field.type === 'checkbox' ? field.checked : value !== '');
    }).length;
    const updateFilterBadge = () => {
        const activeCount = getActiveFilterCount();
        if (filterBadge) {
            filterBadge.textContent = String(activeCount);
            filterBadge.hidden = activeCount === 0;
        }
    };

    filterToggle?.addEventListener('click', () => {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
        field.addEventListener('change', () => {
            updateFilterBadge();
            window.clearTimeout(filterTimer);
            filterTimer = window.setTimeout(() => {
                const params = new URLSearchParams();
                if (form) {
                    new FormData(form).forEach((value, key) => {
                        const normalized = String(value).trim();
                        if (normalized !== '' && !(key === 'status' && normalized.toUpperCase() === 'ALL')) params.append(key, normalized);
                    });
                }
                const query = params.toString();
                window.location.assign(query ? `${form.action}?${query}` : form.action);
            }, 180);
        });
    });

    if (!table || typeof $.fn.DataTable === 'undefined') return;

    const dataTable = $(table).DataTable({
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
        columnDefs: [{ orderable: false, searchable: false, targets: [9] }],
        drawCallback() {
            if (count) count.textContent = new Intl.NumberFormat().format(this.api().page.info().recordsDisplay);
            if (window.htmx) htmx.process(this.api().table().body());
        },
    });

    if (search) {
        dataTable.search(search.value).draw();
        $(search).on('input.tireInspection', function () {
            dataTable.search(this.value).draw();
        });
    }

    document.getElementById('clear-inspection-filters')?.addEventListener('click', (event) => {
        event.preventDefault();
        window.clearTimeout(filterTimer);
        window.location.assign(form?.action || event.currentTarget.href);
    });
})();
</script>
