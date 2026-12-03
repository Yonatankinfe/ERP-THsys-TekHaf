<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('tire-request-filters');
    const filterToggle = document.getElementById('tire-request-filter-toggle');
    const filterPanel = document.getElementById('tire-request-filter-panel');
    const filterBadge = document.getElementById('tire-request-filter-count');
    const search = document.getElementById('tr-request-search');
    const count = document.getElementById('tire-request-record-count');
    const results = document.getElementById('tire-request-results-content');
    const skeleton = document.getElementById('tire-request-table-skeleton');
    const filterNames = <?= json_encode($filterKeys, JSON_THROW_ON_ERROR) ?>;
    let dataTable = null;
    let filterApplyTimer = null;
    let requestController = null;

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

    const makeFilterUrl = function () {
        const params = new URLSearchParams();
        new FormData(form).forEach((value, key) => {
            const normalized = String(value).trim();
            if (normalized !== '') params.append(key, normalized);
        });
        const query = params.toString();
        return query ? `${form.action}?${query}` : form.action;
    };

    const showLoading = function () {
        if (skeleton) skeleton.hidden = false;
        if (results) results.hidden = true;
    };
    const hideLoading = function () {
        if (skeleton) skeleton.hidden = true;
        if (results) results.hidden = false;
    };

    const initializeTable = function () {
        const table = document.getElementById('my-tire-requests-table');
        if (!table || !window.jQuery || !jQuery.fn.DataTable) {
            dataTable = null;
            return;
        }

        dataTable = jQuery(table).DataTable({
            paging: true,
            searching: false,
            info: true,
            dom: 'lrtip',
            order: [[0, 'desc']],
            autoWidth: false,
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            language: {
                lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
                info: 'Showing _START_ to _END_ of _TOTAL_ requests',
                infoEmpty: 'Showing 0 to 0 of 0 requests',
                infoFiltered: ' (filtered from _MAX_ total requests)',
                zeroRecords: 'No matching requests found',
                emptyTable: 'No requests available',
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
    };

    const loadFilteredResults = async function (updateHistory = true, url = makeFilterUrl()) {
        if (!results || !form) return;
        window.clearTimeout(filterApplyTimer);
        requestController?.abort();
        requestController = new AbortController();
        showLoading();

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html'},
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error(`Tire request list failed (${response.status})`);

            const html = await response.text();
            const page = new DOMParser().parseFromString(html, 'text/html');
            const nextResults = page.getElementById('tire-request-results-content');
            if (!nextResults) throw new Error('The filtered tire request results were not found.');

            if (dataTable) {
                dataTable.destroy(false);
                dataTable = null;
            }
            results.innerHTML = nextResults.innerHTML;
            results.dataset.requestTotal = nextResults.dataset.requestTotal || '0';
            results.hidden = false;
            if (skeleton) skeleton.hidden = true;
            if (count) count.textContent = new Intl.NumberFormat().format(Number(results.dataset.requestTotal));
            if (updateHistory) history.pushState({tireRequestFilters: true}, '', url);
            if (window.htmx) htmx.process(results);
            initializeTable();
        } catch (error) {
            if (error.name !== 'AbortError') {
                hideLoading();
                console.error(error);
            }
        }
    };

    const scheduleFilterUpdate = function () {
        updateFilterBadge();
        window.clearTimeout(filterApplyTimer);
        filterApplyTimer = window.setTimeout(() => {
            const url = makeFilterUrl();
            history.replaceState({tireRequestFilters: true}, '', url);
            loadFilteredResults(false, url);
        }, 220);
    };

    if (window.flatpickr) {
        filterPanel?.querySelectorAll('.tr-request-filter-date').forEach((input) => {
            if (!input._flatpickr) flatpickr(input, {dateFormat: 'Y-m-d', disableMobile: true, allowInput: true});
        });
    }
    if (window.TomSelect) {
        const vehicleSelect = document.getElementById('tire-request-filter-vehicle');
        if (vehicleSelect && !vehicleSelect.tomselect) {
            new TomSelect(vehicleSelect, {
                create: false,
                allowEmptyOption: true,
                searchField: ['text'],
                dropdownParent: 'body',
                onChange: scheduleFilterUpdate,
            });
        }
    }
    filterPanel?.querySelectorAll('select[name], input[name]').forEach((field) => {
        field.addEventListener('input', scheduleFilterUpdate);
        field.addEventListener('change', scheduleFilterUpdate);
    });

    search?.addEventListener('input', scheduleFilterUpdate);
    form?.addEventListener('submit', function (event) {
        event.preventDefault();
        loadFilteredResults(true);
    });

    document.querySelector('[data-tire-request-clear]')?.addEventListener('click', function (event) {
        event.preventDefault();
        window.clearTimeout(filterApplyTimer);
        filterPanel?.querySelectorAll('input, select').forEach((field) => {
            if (field.tomselect) field.tomselect.clear(true);
            else if (field._flatpickr) field._flatpickr.clear(false);
            else field.value = '';
        });
        if (search) search.value = '';
        updateFilterBadge();
        if (filterPanel) filterPanel.hidden = true;
        filterToggle?.setAttribute('aria-expanded', 'false');
        loadFilteredResults(true, form.action);
    });

    window.addEventListener('popstate', function () {
        window.clearTimeout(filterApplyTimer);
        const params = new URLSearchParams(window.location.search);
        Array.from(form.elements).forEach((field) => {
            if (!field.name) return;
            const value = params.get(field.name) || '';
            if (field.tomselect) field.tomselect.setValue(value, true);
            else if (field._flatpickr) value ? field._flatpickr.setDate(value, false, 'Y-m-d') : field._flatpickr.clear(false);
            else field.value = value;
        });
        const hasFilters = filterNames.some((name) => (params.get(name) || '').trim() !== '');
        updateFilterBadge();
        if (filterPanel) filterPanel.hidden = !hasFilters;
        filterToggle?.setAttribute('aria-expanded', String(hasFilters));
        loadFilteredResults(false, window.location.pathname + window.location.search);
    });

    initializeTable();
});
</script>
