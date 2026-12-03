(() => {
    const configNode = document.getElementById('tire-master-list-config');
    const form = document.getElementById('tire-master-filters');
    const tableNode = document.getElementById('tire-master-table');
    if (!configNode || !form || !tableNode || !window.jQuery || !$.fn.DataTable) return;

    const config = JSON.parse(configNode.textContent || '{}');
    const results = document.getElementById('tire-master-results-content');
    const skeleton = document.getElementById('tire-master-table-skeleton');
    const count = document.getElementById('tire-record-count');
    const search = document.getElementById('tire-search');
    const filterPanel = document.getElementById('tire-filter-panel');
    const filterToggle = document.getElementById('tire-filter-toggle');
    const filterBadge = document.getElementById('tire-active-filter-count');
    let canEdit = false;
    let searchTimer;
    let filterTimer;

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[character]);
    const formatNumber = (value, digits = 0) => new Intl.NumberFormat(undefined, {
        minimumFractionDigits: digits,
        maximumFractionDigits: digits,
    }).format(Number(value || 0));
    const sub = (value) => value ? `<span class="tm-cell-sub">${escapeHtml(value)}</span>` : '';
    const cardValue = (content) => `<div class="tm-card-value">${content}</div>`;
    const columnLabels = Array.from(tableNode.tHead?.rows?.[0]?.cells || []).map((cell) => cell.textContent.trim());
    const conditionTone = (condition) => ({
        NEW: 'green', USED_USABLE: 'blue', REPAIRABLE: 'amber', SCRAP: 'red',
    })[condition] || 'gray';
    const updateCount = (value) => {
        if (count) count.textContent = formatNumber(value);
    };
    const setLoading = (loading) => {
        if (skeleton) skeleton.hidden = !loading;
        if (results) results.hidden = loading;
        tableNode.closest('.tm-table-wrap')?.setAttribute('aria-busy', loading ? 'true' : 'false');
    };
    const activeFilterCount = () => ['lifecycle_status', 'condition_status', 'source_type', 'brand_id', 'tire_type_id', 'warehouse_id', 'supplier_id', 'current_vehicle_id', 'assignment_state', 'long_storage_only', 'show_archived'].filter((name) => {
        const field = form.elements[name];
        return field && (field.type === 'checkbox' ? field.checked : String(field.value || '').trim() !== '');
    }).length;
    const updateFilterBadge = () => {
        const value = activeFilterCount();
        if (!filterBadge) return;
        filterBadge.textContent = String(value);
        filterBadge.hidden = value === 0;
    };
    const filterUrl = () => {
        const params = new URLSearchParams();
        new FormData(form).forEach((value, key) => {
            const normalized = String(value).trim();
            if (normalized) params.append(key, normalized);
        });
        const query = params.toString();
        return query ? `${form.action}?${query}` : form.action;
    };
    const updateHistory = (replace = true) => {
        const url = filterUrl();
        if (replace) history.replaceState({ tireMasterFilters: true }, '', url);
        else history.pushState({ tireMasterFilters: true }, '', url);
    };
    const reloadRows = (pushHistory = false) => {
        window.clearTimeout(searchTimer);
        window.clearTimeout(filterTimer);
        if (pushHistory) updateHistory(false);
        else updateHistory(true);
        dataTable.ajax.reload(null, true);
    };
    const actions = (row) => {
        if (row.isDeleted) return cardValue('<span class="text-muted">—</span>');
        const serial = escapeHtml(row.serialNo);
        const items = [
            `<li><button class="dropdown-item" type="button" hx-get="${escapeHtml(row.quickViewUrl)}" hx-target="#modals-container" hx-swap="innerHTML">${escapeHtml(config.labels.quickView)}</button></li>`,
            '<li><hr class="dropdown-divider mx-2"></li>',
            `<li><a class="dropdown-item" href="${escapeHtml(row.showUrl)}">${escapeHtml(config.labels.show)}</a></li>`,
        ];
        if (canEdit && row.editUrl) items.push('<li><hr class="dropdown-divider mx-2"></li>', `<li><a class="dropdown-item" href="${escapeHtml(row.editUrl)}">${escapeHtml(config.labels.edit)}</a></li>`);
        return cardValue(`<div class="dropdown"><button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="${escapeHtml(config.labels.actions)}" aria-label="${escapeHtml(config.labels.actions)}: ${serial}"></button><ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">${items.join('')}</ul></div>`);
    };

    if (window.TomSelect) {
        ['tire-filter-vehicle', 'tire-filter-supplier', 'tire-filter-brand', 'tire-filter-specification'].forEach((id) => {
            const select = document.getElementById(id);
            if (select && !select.tomselect) new TomSelect(select, {
                create: false,
                allowEmptyOption: true,
                maxOptions: 500,
                searchField: ['text'],
                dropdownParent: 'body',
                dropdownClass: 'ts-dropdown tm-filter-select-dropdown',
            });
        });
    }

    $(tableNode).on('preXhr.dt', () => setLoading(true)).on('error.dt', () => setLoading(false));
    const dataTable = $(tableNode).DataTable({
        processing: true,
        serverSide: false,
        paging: true,
        searching: false,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        ajax: {
            url: config.dataUrl,
            data(request) {
                new FormData(form).forEach((value, key) => { request[key] = value; });
                request.search = search?.value || '';
            },
            dataSrc(response) {
                canEdit = Boolean(response.canEdit);
                updateCount(response.total ?? response.data?.length ?? 0);
                return Array.isArray(response.data) ? response.data : [];
            },
        },
        columns: [
            { data: null, render: (_value, _type, row) => cardValue(`${row.isDeleted ? escapeHtml(row.serialNo) : `<a href="${escapeHtml(row.showUrl)}" data-tire-link>${escapeHtml(row.serialNo)}</a>`}${sub(row.barcode ? `${config.labels.barcode} ${row.barcode}` : config.labels.noBarcode)}`) },
            { data: null, render: (_value, _type, row) => cardValue(`${escapeHtml(row.brandName || '—')}${sub([row.tireSize, row.plyRating ? `${row.plyRating} PR` : '', row.pattern].filter(Boolean).join(' · '))}<span class="visually-hidden">${escapeHtml([row.itemCode, row.itemTitle].filter(Boolean).join(' · '))}</span>`) },
            { data: null, render: (_value, _type, row) => cardValue(`<span class="tm-status-badge ${conditionTone(row.conditionStatus)}">${escapeHtml(row.conditionLabel || '—')}</span>${row.isActive ? '' : `<span class="tm-cell-sub"><span class="tm-status-badge gray" data-tire-inactive-indicator>${escapeHtml(config.labels.inactive)}</span></span>`}`) },
            { data: null, render: (_value, _type, row) => cardValue(`${escapeHtml(row.vehiclePlate || (row.positionCode ? config.labels.sparePosition : '—'))}${sub(row.positionCode || '')}`) },
            { data: 'totalLifeKm', render: (value) => cardValue(`${formatNumber(value, 2)} km`) },
            { data: null, render: (_value, _type, row) => cardValue(escapeHtml([row.warehouseName, row.locationName].filter(Boolean).join(' · ') || config.labels.noLocation)) },
            { data: null, render: (_value, _type, row) => cardValue(`${escapeHtml(row.receivedDate || '—')}${row.longStorage ? sub(config.labels.longStored) : ''}`) },
            { data: null, render: (_value, _type, row) => actions(row), className: 'text-end text-nowrap align-middle' },
        ],
        language: config.language,
        columnDefs: [{ orderable: false, searchable: false, targets: [7] }],
        createdRow(row) {
            Array.from(row.cells).forEach((cell, index) => { cell.dataset.label = columnLabels[index] || ''; });
        },
        drawCallback() {
            if (window.htmx) htmx.process(this.api().table().body());
            updateCount(this.api().page.info().recordsDisplay);
            setLoading(false);
        },
    });

    filterToggle?.addEventListener('click', () => {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });
    form.querySelectorAll('.tm-filter-panel select, .tm-filter-panel input').forEach((field) => {
        field.addEventListener('input', () => {
            updateFilterBadge();
            window.clearTimeout(filterTimer);
            filterTimer = window.setTimeout(() => reloadRows(), 230);
        });
        field.addEventListener('change', () => {
            updateFilterBadge();
            window.clearTimeout(filterTimer);
            filterTimer = window.setTimeout(() => reloadRows(), 230);
        });
    });
    search?.addEventListener('input', () => {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => reloadRows(), 250);
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        reloadRows(true);
    });
    document.querySelector('[data-tire-master-clear]')?.addEventListener('click', (event) => {
        event.preventDefault();
        form.querySelectorAll('input, select').forEach((field) => {
            if (field.type === 'checkbox') field.checked = false;
            else if (field.tomselect) field.tomselect.clear();
            else field.value = '';
        });
        if (filterPanel) filterPanel.hidden = true;
        filterToggle?.setAttribute('aria-expanded', 'false');
        updateFilterBadge();
        reloadRows(true);
    });
    window.addEventListener('popstate', () => {
        const params = new URLSearchParams(window.location.search);
        Array.from(form.elements).forEach((field) => {
            if (!field.name) return;
            if (field.type === 'checkbox') field.checked = params.get(field.name) === field.value;
            else if (field.tomselect) field.tomselect.setValue(params.get(field.name) || '', false);
            else field.value = params.get(field.name) || '';
        });
        if (search) search.value = params.get('search') || '';
        updateFilterBadge();
        reloadRows();
    });

    updateFilterBadge();
    setLoading(true);
})();
