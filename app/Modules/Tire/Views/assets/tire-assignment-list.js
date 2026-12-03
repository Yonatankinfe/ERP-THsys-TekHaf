(() => {
    const configNode = document.getElementById('tire-assignment-list-config');
    const form = document.getElementById('assignment-filter-form');
    const tableNode = document.getElementById('tire-assignment-table');
    if (!configNode || !form || !tableNode || !window.jQuery || !$.fn.DataTable) return;

    const config = JSON.parse(configNode.textContent || '{}');
    const results = document.getElementById('assignment-results-content');
    const skeleton = document.getElementById('assignment-table-skeleton');
    const search = document.getElementById('assignment-search');
    const filterPanel = document.getElementById('assignment-filter-panel');
    const filterToggle = document.getElementById('assignment-filter-toggle');
    const filterBadge = document.getElementById('assignment-active-filter-count');
    const columnLabels = Array.from(tableNode.tHead?.rows?.[0]?.cells || []).map((cell) => cell.textContent.trim());
    let searchTimer;
    let filterTimer;

    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[character]);
    const formatNumber = (value, digits = 0) => new Intl.NumberFormat(undefined, {
        minimumFractionDigits: digits,
        maximumFractionDigits: digits,
    }).format(Number(value || 0));
    const sub = (value) => value ? `<small>${escapeHtml(value)}</small>` : '';
    const cardValue = (content) => `<div class="tm-card-value">${content}</div>`;
    const setCount = (id, value) => {
        const node = document.getElementById(id);
        if (node) node.textContent = formatNumber(value);
    };
    const setLoading = (loading) => {
        if (skeleton) skeleton.hidden = !loading;
        if (results) results.hidden = loading;
        tableNode.closest('.tm-table-wrap')?.setAttribute('aria-busy', loading ? 'true' : 'false');
    };
    const activeFilterCount = () => ['vehicle_id', 'position_id', 'status', 'asset_type', 'employee_id', 'installed_from', 'installed_to'].filter((name) => String(form.elements[name]?.value || '').trim() !== '').length;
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
    const updateHistory = (push = false) => {
        const url = filterUrl();
        if (push) history.pushState({ tireAssignments: true }, '', url);
        else history.replaceState({ tireAssignments: true }, '', url);
    };
    const reloadRows = (pushHistory = false) => {
        window.clearTimeout(searchTimer);
        window.clearTimeout(filterTimer);
        updateHistory(pushHistory);
        dataTable.ajax.reload(null, true);
    };
    const renderActions = (row, permissions) => {
        const number = escapeHtml(row.assignmentNumber);
        const items = [`<li><button class="dropdown-item" type="button" hx-get="${escapeHtml(row.quickViewUrl)}" hx-target="#modals-container" hx-swap="innerHTML">${escapeHtml(config.labels.quickView)}</button></li>`];
        if (permissions.canViewVehicleCard && row.vehicleCardUrl) {
            items.push('<li><hr class="dropdown-divider mx-2"></li>', `<li><a class="dropdown-item" href="${escapeHtml(row.vehicleCardUrl)}">${escapeHtml(config.labels.viewVehicleCard)}</a></li>`);
        }
        if (permissions.canRemove && row.status === 'ACTIVE') {
            items.push('<li><hr class="dropdown-divider mx-2"></li>', `<li><button class="dropdown-item text-danger" type="button" hx-get="${escapeHtml(row.removeUrl)}" hx-target="#modals-container" hx-swap="innerHTML">${escapeHtml(config.labels.removeTire)}</button></li>`);
        }
        return `<div class="dropdown"><button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="${escapeHtml(config.labels.actions)}" aria-label="${escapeHtml(config.labels.actions)}: ${number}"></button><ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">${items.join('')}</ul></div>`;
    };
    let permissions = { canRemove: false, canViewVehicleCard: false };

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
                permissions = {
                    canRemove: Boolean(response.canRemove),
                    canViewVehicleCard: Boolean(response.canViewVehicleCard),
                };
                setCount('assignment-matching-count', response.total ?? 0);
                setCount('assignment-total-count', response.total ?? 0);
                setCount('assignment-active-count', response.activeCount ?? 0);
                setCount('assignment-closed-count', response.closedCount ?? 0);
                setCount('assignment-vehicle-count', response.activeVehicleCount ?? 0);
                return Array.isArray(response.data) ? response.data : [];
            },
        },
        columns: [
            { data: null, render: (_value, _type, row) => cardValue(`<a class="ta-number" href="${escapeHtml(row.showUrl)}">${escapeHtml(row.assignmentNumber)}</a>${sub(row.assetType ? row.assetType.charAt(0).toUpperCase() + row.assetType.slice(1) : '')}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.serialNo)}</strong>${sub([row.brandName, row.tireSize, row.plyRating ? `${row.plyRating} PR` : ''].filter(Boolean).join(' · '))}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.plateNumber || config.labels.sparePosition)}</strong>${sub([row.vehicleBrand, row.vehicleModel].filter(Boolean).join(' '))}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.positionCode || '—')}</strong>${sub([row.axleType, row.side].filter(Boolean).join(' · '))}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.employeeName || config.labels.notRecorded)}</strong>${sub(row.employeeCode || config.labels.notRecorded)}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.installedDate)}</strong>${sub(row.installedOdometer === null ? '—' : `${formatNumber(row.installedOdometer, 2)} km`)}`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.removedDate || '—')}</strong>${sub(row.removedOdometer === null ? '—' : `${formatNumber(row.removedOdometer, 2)} km`)}`) },
            { data: 'segmentKm', render: (value) => cardValue(`<strong class="ta-cell-primary">${value === null ? '—' : `${formatNumber(value, 2)} km`}</strong>`) },
            { data: null, render: (_value, _type, row) => cardValue(`<strong class="ta-cell-primary">${escapeHtml(row.assignedByName || '—')}</strong>${row.removedByName ? sub(`${config.labels.removedBy}: ${row.removedByName}`) : ''}`) },
            { data: 'status', render: (value) => cardValue(`<span class="ta-status-badge ${value === 'ACTIVE' ? 'is-active' : 'is-closed'}">${escapeHtml(value === 'ACTIVE' ? config.labels.active : config.labels.closed)}</span>`) },
            { data: null, render: (_value, _type, row) => cardValue(renderActions(row, permissions)), className: 'text-end text-nowrap align-middle' },
        ],
        language: config.language,
        columnDefs: [{ orderable: false, searchable: false, targets: [-1] }],
        createdRow(row) {
            Array.from(row.cells).forEach((cell, index) => { cell.dataset.label = columnLabels[index] || ''; });
        },
        drawCallback() {
            if (window.htmx) htmx.process(this.api().table().body());
            setCount('assignment-matching-count', this.api().page.info().recordsDisplay);
            setLoading(false);
        },
    });

    if (window.flatpickr) {
        document.querySelectorAll('.ta-filter-date').forEach((input) => flatpickr(input, { dateFormat: 'Y-m-d', disableMobile: true, allowInput: true }));
    }
    if (window.TomSelect) {
        ['assignment-filter-vehicle', 'assignment-filter-position', 'assignment-filter-employee'].forEach((id) => {
            const select = document.getElementById(id);
            if (select && !select.tomselect) new TomSelect(select, {
                create: false,
                allowEmptyOption: true,
                searchField: ['text'],
                dropdownParent: 'body',
                dropdownClass: 'ts-dropdown ta-select-dropdown',
            });
        });
    }
    filterToggle?.addEventListener('click', () => {
        if (!filterPanel) return;
        filterPanel.hidden = !filterPanel.hidden;
        filterToggle.setAttribute('aria-expanded', String(!filterPanel.hidden));
    });
    filterPanel?.querySelectorAll('select, input').forEach((field) => {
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
        updateFilterBadge();
        reloadRows(true);
    });
    document.querySelector('[data-assignment-clear]')?.addEventListener('click', (event) => {
        event.preventDefault();
        form.querySelectorAll('input, select').forEach((field) => {
            if (field.type === 'checkbox') field.checked = false;
            else if (field._flatpickr) field._flatpickr.clear();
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
            if (!field.name || field.name === 'search') return;
            const value = params.get(field.name) || '';
            if (field._flatpickr) field._flatpickr.setDate(value, false);
            else if (field.tomselect) field.tomselect.setValue(value, false);
            else field.value = value;
        });
        if (search) search.value = params.get('search') || '';
        updateFilterBadge();
        if (filterPanel) filterPanel.hidden = activeFilterCount() === 0;
        filterToggle?.setAttribute('aria-expanded', String(activeFilterCount() > 0));
        reloadRows();
    });

    updateFilterBadge();
    setLoading(true);
})();
