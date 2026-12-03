<script>
(() => {
    'use strict';

    const form = document.getElementById('tire-master-form');
    if (!form) return;

    const $ = (id) => document.getElementById(id);
    const serial = $('serial-no');
    const barcode = $('barcode');
    const type = $('tire-type');
    const specificationDetails = $('specification-details');
    const specificationEmpty = $('specification-empty');
    const specificationName = $('selected-specification-name');
    const status = $('lifecycle-status');
    const statusBadge = $('selected-status-badge');
    const condition = $('condition-status');
    const received = $('received-date');
    const manufactureDate = $('manufacture-date');
    const purchaseDate = $('purchase-date');
    const location_ = $('warehouse-location');
    const saveButton = $('save-button');
    const cancelLink = $('cancel-link');
    const supplier = $('supplier-id');
    const sourceType = $('source-type');
    const sourceReference = $('source-reference');
    const goodsReceivingItem = $('gr-item');
    const purchaseCost = $('purchase-cost');
    const initialTread = $('initial-tread');
    const latestTread = $('latest-tread');
    const latestPressure = $('latest-pressure');
    const remarks = $('remarks');
    const installedDetails = $('installed-details');
    const supplierCard = $('supplier-card');
    const locationCard = $('location-card');
    const supplierName = $('supplier-name');
    const locationName = $('location-name');
    const longStorageRow = $('long-storage-row');
    const longStorageBadge = $('long-storage-badge');
    const longStorageWarning = $('long-storage-warning');
    const supplierEmpty = $('supplier-empty');
    const supplierDetails = $('supplier-details');
    const locationEmpty = $('location-empty');
    const locationDetails = $('location-details');
    const supplierInfo = {
        code: $('supplier-code'), status: $('supplier-status'),
        contact: $('supplier-contact'), phone: $('supplier-phone'), email: $('supplier-email'),
        address: $('supplier-address'), tin: $('supplier-tin'),
    };
    const locationInfo = {
        warehouse: $('location-warehouse'), zone: $('location-zone'), type: $('location-type'),
        capacity: $('location-capacity'), occupancy: $('location-occupancy'), status: $('location-active-status'),
    };
    const csrfTokenName = <?= json_encode(csrf_token(), JSON_THROW_ON_ERROR) ?>;
    const csrfHeaderName = <?= json_encode(config('Security')->headerName, JSON_THROW_ON_ERROR) ?>;
    const editing = <?= $editing ? 'true' : 'false' ?>;
    const L = <?= json_encode([
        'notSelected'         => lang('Tire.notSelected'),
        'active'              => lang('Tire.active'),
        'inactive'            => lang('Tire.inactive'),
        'unavailable'         => lang('Tire.unavailable'),
        'searchSuppliers'     => lang('Tire.searchSuppliers'),
        'searchStoreLocations' => lang('Tire.searchStoreLocations'),
        'searchVehicles'      => lang('Tire.searchVehicles'),
        'searchEmployees'     => lang('Tire.searchEmployees'),
        'chooseResponsibleEmployee' => lang('Tire.chooseResponsibleEmployee'),
        'notRecorded'         => lang('Tire.notRecorded'),
        'chooseVehicleFirst'  => lang('Tire.chooseVehicleFirst'),
        'searchPositions'     => lang('Tire.searchPositions'),
        'searchStatus'        => lang('Tire.searchStatus'),
        'searchCondition'     => lang('Tire.searchCondition'),
        'searchSpecifications' => lang('Tire.searchSpecificationsPlaceholder'),
        'unknownBrand'        => lang('Tire.unknownBrand'),
        'longStorageYes'      => lang('Tire.longStorageYes'),
        'longStorageNo'       => lang('Tire.longStorageNo'),
        'longStorageWarning'  => lang('Tire.longStorageWarning'),
        'requiredFieldSuffix' => lang('Tire.requiredFieldSuffix'),
        'statusLabels'        => $statusLabels,
        'leaveWithoutSavingTitle' => lang('Tire.leaveWithoutSavingTitle'),
        'unsavedChangesBody'  => lang('Tire.unsavedChangesBody'),
        'tireNotRegisteredYet' => lang('Tire.tireNotRegisteredYet'),
        'discardChanges'      => lang('Tire.discardChanges'),
        'keepEditing'         => lang('Tire.keepEditing'),
        'connectionFailed'    => lang('Tire.connectionFailed'),
        'checkTireDetails'    => lang('Tire.checkTireDetails'),
    ], JSON_THROW_ON_ERROR) ?>;
    let dirty = false;

    document.addEventListener('pointerdown', (event) => {
        const control = event.target.closest('.tm-form-page .ts-control, .tm-form-page .tm-date-picker, .ts-dropdown .option, .flatpickr-calendar .flatpickr-day');
        if (!control) return;
        const scrollX = window.scrollX;
        const scrollY = window.scrollY;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            if (window.scrollX !== scrollX || window.scrollY !== scrollY) window.scrollTo(scrollX, scrollY);
            if (control.matches('.ts-control')) {
                const select = control.closest('.ts-wrapper')?.querySelector('select');
                select?.tomselect?.positionDropdown?.();
            }
        }));
    }, true);

    /* --------------------------------------------------------------- *
     * Selected supplier / store location cards
     * --------------------------------------------------------------- */
    const optionText = (select) => select?.selectedOptions?.[0]?.textContent.trim() || '';
    const optionData = (select, key) => select?.selectedOptions?.[0]?.dataset?.[key]?.trim() || '—';
    const showDetails = (details, empty, hasSelection) => {
        details?.classList.toggle('d-none', !hasSelection);
        empty?.classList.toggle('d-none', hasSelection);
    };
    const updateContextCards = () => {
        const hasSupplier = Boolean(supplier?.value);
        const hasLocation = Boolean(location_?.value);
        const supplierApplicable = sourceType?.value === 'PURCHASE' || hasSupplier;
        if (supplierName) supplierName.textContent = hasSupplier ? optionText(supplier) : '';
        if (locationName) locationName.textContent = hasLocation ? optionText(location_) : '';
        supplierCard?.classList.toggle('d-none', !supplierApplicable);
        showDetails(supplierDetails, supplierEmpty, hasSupplier);
        showDetails(locationDetails, locationEmpty, hasLocation);
        if (supplierInfo.code) supplierInfo.code.textContent = optionData(supplier, 'supplierCode');
        if (supplierInfo.status) supplierInfo.status.textContent = optionData(supplier, 'supplierStatus');
        if (supplierInfo.contact) supplierInfo.contact.textContent = optionData(supplier, 'contactPerson');
        if (supplierInfo.phone) supplierInfo.phone.textContent = optionData(supplier, 'phone');
        if (supplierInfo.email) supplierInfo.email.textContent = optionData(supplier, 'primaryEmail');
        if (supplierInfo.address) supplierInfo.address.textContent = optionData(supplier, 'address');
        if (supplierInfo.tin) supplierInfo.tin.textContent = optionData(supplier, 'tin');
        if (locationInfo.warehouse) locationInfo.warehouse.textContent = optionData(location_, 'warehouseName');
        if (locationInfo.zone) locationInfo.zone.textContent = optionData(location_, 'zoneIdentifier');
        if (locationInfo.type) locationInfo.type.textContent = optionData(location_, 'locationType');
        if (locationInfo.capacity) locationInfo.capacity.textContent = optionData(location_, 'capacity');
        if (locationInfo.occupancy) locationInfo.occupancy.textContent = optionData(location_, 'currentOccupancy');
        if (locationInfo.status) locationInfo.status.textContent = optionData(location_, 'isActive') === '0' ? L.inactive : (optionData(location_, 'isActive') === '1' ? L.active : '—');
    };

    const setRequired = (control, required, markerId = null) => {
        if (control) {
            control.required = required;
            control.setAttribute('aria-required', required ? 'true' : 'false');
        }
        $(markerId)?.classList.toggle('d-none', !required);
    };
    const setVisible = (element, visible) => element?.classList.toggle('d-none', !visible);
    const setSelectValue = (select, value) => {
        if (!select) return;
        if (select.tomselect) select.tomselect.setValue(value, true);
        else select.value = value;
    };
    const updateLongStorage = () => {
        if (!longStorageRow || !longStorageBadge) return;
        const startDate = received?.value || manufactureDate?.value || '';
        let longStored = false;
        if (startDate) {
            const start = Date.parse(`${startDate}T00:00:00Z`);
            const now = new Date();
            const today = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
            const days = Math.max(0, Math.floor((today - start) / 86400000));
            longStored = days > Number(longStorageRow.dataset.longStorageDays || 730);
        }
        longStorageBadge.textContent = longStored ? L.longStorageYes : L.longStorageNo;
        longStorageBadge.classList.toggle('theme-warning', longStored);
        longStorageBadge.classList.toggle('theme-success', !longStored);
        longStorageWarning?.classList.toggle('d-none', !longStored);
    };
    const updateConditionalFields = () => {
        const source = sourceType?.value || '';
        const lifecycle = status?.value || '';
        const conditionValue = condition?.value || '';
        const isPurchase = source === 'PURCHASE';
        const isReceiptSource = ['OPENING', 'PURCHASE', 'RETURN'].includes(source);
        const isStockStatus = ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE'].includes(lifecycle);
        const locationRequired = ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR'].includes(lifecycle);
        const locationVisible = locationRequired || lifecycle === 'SCRAP';
        const receivedRequired = isStockStatus || isReceiptSource;
        const receivedVisible = receivedRequired;
        const costApplicable = ['PURCHASE', 'OPENING'].includes(source);
        const initialTreadRequired = ['USED_USABLE', 'REPAIRABLE'].includes(conditionValue);
        const remarksRequired = ['SCRAP', 'LOST'].includes(lifecycle);
        const isInstalled = ['IN_USE', 'INSTALLED', 'ISSUED'].includes(lifecycle);

        setRequired(serial, true);
        setRequired(type, true);
        setRequired(sourceType, true);
        setRequired(condition, true);
        setRequired(status, true);
        setRequired(supplier, isPurchase, 'supplier-required-mark');
        setVisible($('goods-receiving-group'), isPurchase);
        setRequired(goodsReceivingItem, false);
        if (!isPurchase && goodsReceivingItem?.value) goodsReceivingItem.value = '';
        setVisible($('purchase-cost-group'), costApplicable);
        if (!costApplicable && purchaseCost) purchaseCost.value = '';
        setVisible($('purchase-cost-row'), costApplicable || isPurchase);
        setRequired(purchaseDate, isPurchase, 'purchase-date-required-mark');
        setVisible($('received-date-group'), receivedVisible);
        setRequired(received, receivedRequired, 'received-date-required-mark');
        if (receivedVisible && !received?.value) {
            const today = new Date();
            const localToday = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
            if (received?._flatpickr) received._flatpickr.setDate(localToday, true, 'Y-m-d');
            else if (received) received.value = localToday;
        }
        if (!receivedVisible && received) {
            received.value = '';
            received._flatpickr?.clear();
        }
        setVisible($('warehouse-location-row'), locationVisible);
        setRequired(location_, locationRequired, 'warehouse-location-required-mark');
        setRequired($('current-employee'), isInstalled, 'responsible-employee-required-mark');
        if (!locationVisible && location_?.value) setSelectValue(location_, '');
        setVisible(locationCard, locationVisible);
        setVisible(installedDetails, isInstalled);
        if (!isInstalled && !$('current-vehicle')?.dataset.keepAssignment) {
            setSelectValue($('current-vehicle'), '');
            setSelectValue($('current-position'), '');
            setSelectValue($('current-employee'), '');
            if ($('installed-date')) { $('installed-date').value = ''; $('installed-date')._flatpickr?.clear(); }
            if ($('installed-odometer')) $('installed-odometer').value = '';
        }
        setRequired(initialTread, initialTreadRequired, 'initial-tread-required-mark');
        setRequired(remarks, remarksRequired, 'remarks-required-mark');
        if (remarksRequired && window.bootstrap?.Collapse) {
            const advancedPanel = $('tire-other-details-body');
            if (advancedPanel && !advancedPanel.classList.contains('show')) {
                window.bootstrap.Collapse.getOrCreateInstance(advancedPanel, { toggle: false }).show();
            }
        }
        updateContextCards();
        updateLongStorage();
    };

    [supplier, sourceType, received, manufactureDate, location_, status, condition].forEach((el) => el?.addEventListener('change', updateConditionalFields));
    sourceReference?.addEventListener('input', updateContextCards);
    updateConditionalFields();

    /* --------------------------------------------------------------- *
     * Toasts for transport errors.
     * --------------------------------------------------------------- */
    const showToast = (message, type = 'error') => {
        const toastElement = $('successToast');
        const toastMessage = $('toastMessage');
        if (!toastElement || !toastMessage || !window.bootstrap?.Toast) return;
        toastMessage.textContent = message;
        toastElement.classList.remove('bg-success', 'bg-danger');
        toastElement.classList.add(type === 'success' ? 'bg-success' : 'bg-danger');
        window.bootstrap.Toast.getOrCreateInstance(toastElement).show();
    };

    form.addEventListener('htmx:configRequest', (event) => {
        const tokenField = form.querySelector(`input[name="${csrfTokenName}"]`);
        if (tokenField) event.detail.headers[csrfHeaderName] = tokenField.value;
    });
    form.addEventListener('htmx:afterRequest', (event) => {
        const xhr = event.detail?.xhr;
        const refreshedToken = xhr?.getResponseHeader(csrfHeaderName);
        if (!refreshedToken) return;
        form.querySelectorAll(`input[name="${csrfTokenName}"]`).forEach((tokenField) => {
            tokenField.value = refreshedToken;
        });
    });

    /* --------------------------------------------------------------- *
     * Date pickers
     * --------------------------------------------------------------- */
    if (window.flatpickr) {
        document.querySelectorAll('.tm-date-picker').forEach((input) => window.flatpickr(input, {
            dateFormat: 'Y-m-d',
            appendTo: document.body,
            maxDate: 'today',
            disableMobile: true,
            positionElement: input,
        }));
    }

    /* --------------------------------------------------------------- *
     * Tooltips
     * --------------------------------------------------------------- */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new window.bootstrap.Tooltip(el, { trigger: 'hover focus', container: 'body', customClass: 'tmf-tooltip' });
        });
    }

    /* --------------------------------------------------------------- *
     * Character counters
     * --------------------------------------------------------------- */
    const bindCounter = (input, counter) => {
        if (!input || !counter) return;
        const update = () => {
            const length = input.value.length;
            counter.textContent = `${length}/100`;
            counter.classList.toggle('is-warn', length >= 90);
            counter.classList.toggle('is-filled', length > 0 && length < 90);
        };
        input.addEventListener('input', update);
        update();
    };
    bindCounter(serial, $('serial-count'));
    bindCounter(barcode, $('barcode-count'));

    /* --------------------------------------------------------------- *
     * Specification preview
     * --------------------------------------------------------------- */
    const previews = {
        item: $('item-preview'), brand: $('brand-preview'),
        size: $('size-preview'), ply: $('ply-preview'),
        pattern: $('pattern-preview'), tube: $('tube-preview'),
        pressure: $('pressure-preview'), expected: $('expected-preview'),
        axles: $('axle-preview')
    };
    const updateStatusCard = () => {
        if (!statusBadge || !status) return;
        const tones = { AVAILABLE: 'green', IN_STOCK: 'green', USABLE_STORE: 'green', ISSUED: 'blue', IN_USE: 'blue', INSTALLED: 'blue', UNDER_REPAIR: 'amber', DRAFT: 'amber', SCRAP: 'red', LOST: 'red' };
        statusBadge.textContent = L.statusLabels[status.value] || status.value;
        statusBadge.classList.remove('green', 'blue', 'amber', 'red', 'gray');
        statusBadge.classList.add(tones[status.value] || 'gray');
    };
    const updatePreview = () => {
        const option = type?.selectedOptions[0];
        const hasSelection = Boolean(option?.value);
        Object.keys(previews).forEach((key) => {
            if (previews[key]) previews[key].textContent = hasSelection ? (option.dataset[key] || '—') : '';
        });
        const specificationLabel = hasSelection
            ? [option.dataset.brand, option.dataset.size, option.dataset.ply, option.dataset.pattern].filter(Boolean).join(' · ')
            : '';
        if (specificationName) specificationName.textContent = specificationLabel;
        if (!editing && latestPressure) {
            const pressure = Number.parseFloat(option?.dataset.pressure || '');
            latestPressure.value = Number.isFinite(pressure) ? pressure.toFixed(2) : '';
        }
        if (!editing && latestTread) latestTread.value = initialTread?.value || '';
        specificationDetails?.classList.toggle('d-none', !hasSelection);
        specificationEmpty?.classList.toggle('d-none', hasSelection);
        statusBadge?.classList.toggle('d-none', !hasSelection);
        updateStatusCard();
    };
    type?.addEventListener('change', updatePreview);
    initialTread?.addEventListener('input', () => {
        if (!editing && latestTread) latestTread.value = initialTread.value;
    });

    /* --------------------------------------------------------------- *
     * Required fields
     * --------------------------------------------------------------- */
    const firstIncomplete = () => [...form.querySelectorAll('[required]')]
        .filter((el) => !el.closest('.d-none'))
        .find((el) => !String(el.value || '').trim());
    const feedback = $('tire-form-feedback');
    const showPanelTab = (panel) => {
        const pane = panel?.closest('.tab-pane');
        if (!pane || pane.classList.contains('active')) return;
        const trigger = document.querySelector(`[data-bs-target="#${pane.id}"]`);
        if (trigger && window.bootstrap?.Tab) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
    };

    document.querySelectorAll('#tire-registration-tabs [data-bs-toggle="tab"]').forEach((trigger) => {
        trigger.addEventListener('shown.bs.tab', () => {
            const pane = document.querySelector(trigger.dataset.bsTarget);
            pane?.querySelectorAll('select').forEach((select) => select.tomselect?.positionDropdown?.());
        });
    });

    /* --------------------------------------------------------------- *
     * Tire type picker — rich option cards
     * --------------------------------------------------------------- */
    const chip = (text, extra = '') => text && text !== '—' ? `<span class="tmf-chip ${extra}">${text}</span>` : '';
    if (type && window.TomSelect && !type.tomselect && type.options.length > 1) {
        new TomSelect(type, {
            allowEmptyOption: true,
            closeAfterSelect: true,
            create: false,
            dropdownParent: 'body',
            maxOptions: null,
            placeholder: L.searchSpecifications,
            searchField: ['text', 'brand', 'size', 'pattern', 'item'],
            onChange: updatePreview,
            onInitialize() {
                updatePreview();
            },
            render: {
                option(data, escape) {
                    if (!data.brand) return `<div class="tmf-ts-option tmf-ts-option--empty">${escape(data.text || '')}</div>`;
                    const unavailable = Boolean(data.unavailable);
                    return `<div class="tmf-ts-option${unavailable ? ' is-unavailable' : ''}"${unavailable ? ` title="${escape(data.unavailable)}"` : ''}>`
                        + `<div class="tmf-ts-option-top"><span class="tmf-ts-brand">${escape(data.brand || L.unknownBrand)}</span>`
                        + (unavailable ? `<span class="tmf-ts-flag">${escape(data.unavailable || L.unavailable)}</span>` : '')
                        + '</div>'
                        + '<div class="tmf-ts-chips">'
                        + chip(escape(data.size), 'tmf-chip--accent') + chip(escape(data.ply)) + chip(escape(data.pattern)) + chip(escape(data.tube))
                        + '</div>'
                        + `<div class="tmf-ts-item">${escape(data.item || '')}</div>`
                        + '</div>';
                },
                item(data, escape) {
                    if (!data.brand) return `<div class="tmf-ts-item-chip">${escape(data.text || '')}</div>`;
                    return `<div class="tmf-ts-item-chip"><span class="tmf-ts-brand">${escape(data.brand || '')}</span>`
                        + chip(escape(data.size), 'tmf-chip--accent') + chip(escape(data.ply)) + chip(escape(data.pattern))
                        + '</div>';
                },
            },
        });
    }

    /* --------------------------------------------------------------- *
     * Other searchable selects
     * --------------------------------------------------------------- */
    const initSearchableSelect = (select, placeholder, allowEmptyOption = true) => {
        if (!select || !window.TomSelect || select.tomselect) return;
        new TomSelect(select, {
            allowEmptyOption,
            closeAfterSelect: true,
            create: false,
            dropdownParent: 'body',
            maxOptions: null,
            placeholder,
            searchField: ['text'],
        });
    };
    initSearchableSelect($('supplier-id'), L.searchSuppliers);
    initSearchableSelect($('warehouse-location'), L.searchStoreLocations);
    initSearchableSelect($('current-vehicle'), L.searchVehicles);
    initSearchableSelect($('current-employee'), L.searchEmployees);
    initSearchableSelect($('current-position'), L.searchPositions);
    initSearchableSelect(status, L.searchStatus, false);
    initSearchableSelect(condition, L.searchCondition, false);
    updatePreview();

    const assignmentVehicle = $('current-vehicle');
    const assignmentPosition = $('current-position');
    const assignmentOdometer = $('installed-odometer');
    const updateAssignmentOdometerRequirement = () => {
        const option = assignmentPosition?.selectedOptions[0];
        const isSpare = option?.dataset.asset === 'spare' || option?.textContent?.toLowerCase().includes('spare');
        if (assignmentOdometer) assignmentOdometer.required = !isSpare;
        $('installed-odometer-required')?.classList.toggle('d-none', isSpare);
        if (assignmentVehicle?.value && assignmentOdometer && !assignmentOdometer.value) {
            assignmentOdometer.value = assignmentVehicle.selectedOptions[0]?.dataset.odometer || '';
        }
        const approval = $('tire-master-long-storage-approval');
        const longStored = Boolean(document.getElementById('long-storage-warning') && !document.getElementById('long-storage-warning').classList.contains('d-none'));
        const newTire = condition?.value === 'NEW';
        const trailer = assignmentVehicle?.selectedOptions[0]?.dataset.type === 'trailer';
        approval?.classList.toggle('d-none', !(longStored && newTire && trailer));
    };
    assignmentVehicle?.addEventListener('change', () => {
        setSelectValue(assignmentPosition, '');
        updateAssignmentOdometerRequirement();
    });
    assignmentPosition?.addEventListener('change', updateAssignmentOdometerRequirement);
    updateAssignmentOdometerRequirement();

    /* --------------------------------------------------------------- *
     * Suggested status when condition changes
     * --------------------------------------------------------------- */
    status?.addEventListener('change', () => { updateStatusCard(); updateConditionalFields(); });
    const applySuggestedStatus = () => {
        if (!condition || !status) return;
        const value = condition.value;
        let suggestedStatus;
        if (value === 'SCRAP') suggestedStatus = 'SCRAP';
        else if (value === 'REPAIRABLE') suggestedStatus = 'UNDER_REPAIR';
        else if (value === 'USED_USABLE') suggestedStatus = 'USABLE_STORE';
        else suggestedStatus = 'IN_STOCK';
        setSelectValue(status, suggestedStatus);
        updateStatusCard();
        updateConditionalFields();
    };
    condition?.addEventListener('change', applySuggestedStatus);
    received?.addEventListener('change', updateLongStorage);
    manufactureDate?.addEventListener('change', updateLongStorage);

    /* --------------------------------------------------------------- *
     * Dirty tracking + guards
     * --------------------------------------------------------------- */
    const snapshot = () => {
        const data = new FormData(form);
        const parts = [];
        data.forEach((value, key) => parts.push(`${key}=${String(value)}`));
        return parts.join('&');
    };
    const initialSnapshot = snapshot();
    let confirmedLeave = false;
    const isDirty = () => dirty || snapshot() !== initialSnapshot;

    form.addEventListener('input', () => { dirty = true; }, { once: true });
    form.addEventListener('change', () => { dirty = true; }, { once: true });

    cancelLink?.addEventListener('click', (event) => {
        if (confirmedLeave || !isDirty() || !window.Swal) return;
        event.preventDefault();
        window.Swal.fire({
            title: L.leaveWithoutSavingTitle,
            text: editing ? L.unsavedChangesBody : L.tireNotRegisteredYet,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: L.discardChanges,
            confirmButtonColor: '#dc3545',
            cancelButtonText: L.keepEditing,
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                confirmedLeave = true;
                window.location.href = cancelLink.href;
            }
        });
    });

    /* --------------------------------------------------------------- *
     * Client-side essential check before the request goes out
     * --------------------------------------------------------------- */
    let lastProblemCheck = 0;
    const markFirstProblem = () => {
        const el = firstIncomplete();
        if (!el) {
            if (feedback?.dataset.clientValidation === '1') {
                feedback.replaceChildren();
                feedback.hidden = true;
                delete feedback.dataset.clientValidation;
            }
            return true;
        }
        const now = Date.now();
        const suppressed = now - lastProblemCheck < 500;
        lastProblemCheck = now;
        if (!suppressed) {
            if (feedback) {
                feedback.replaceChildren();
                const message = document.createElement('div');
                message.className = 'tm-alert error';
                message.setAttribute('role', 'alert');
                message.textContent = (el.dataset.required || el.name) + L.requiredFieldSuffix;
                feedback.appendChild(message);
                feedback.hidden = false;
                feedback.dataset.clientValidation = '1';
                feedback.scrollIntoView({behavior: 'smooth', block: 'center'});
            }
            el.classList.add('is-missing');
            setTimeout(() => el.classList.remove('is-missing'), 2400);
            const panel = el.closest('.tm-panel');
            const collapse = el.closest('.collapse:not(.show)');
            if (collapse && window.bootstrap?.Collapse) {
                window.bootstrap.Collapse.getOrCreateInstance(collapse, { toggle: false }).show();
            }
            if (panel) {
                showPanelTab(panel);
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                panel.classList.add('tmf-panel-flash');
                setTimeout(() => panel.classList.remove('tmf-panel-flash'), 1600);
            }
            const focusTarget = el.tomselect?.control_input || el.tomselect?.control || el;
            setTimeout(() => focusTarget?.focus?.(), collapse ? 450 : 350);
        }
        return false;
    };
    form.addEventListener('submit', (event) => {
        if (!markFirstProblem()) event.preventDefault();
    });
    form.addEventListener('htmx:beforeRequest', (event) => {
        if (!markFirstProblem()) event.preventDefault();
    });

    /* --------------------------------------------------------------- *
     * Save button state
     * --------------------------------------------------------------- */
    const setSaving = (value) => {
        saveButton?.classList.toggle('is-loading', value);
        if (saveButton) saveButton.disabled = value;
    };
    ['htmx:afterRequest', 'htmx:responseError', 'htmx:sendError'].forEach((eventName) => {
        form.addEventListener(eventName, () => setSaving(false));
    });
    form.addEventListener('htmx:beforeRequest', (event) => {
        if (!event.defaultPrevented) setSaving(true);
    });
    form.addEventListener('htmx:sendError', () => showToast(L.connectionFailed, 'error'));

    /* --------------------------------------------------------------- *
     * Ctrl + Enter / Ctrl + S to save
     * --------------------------------------------------------------- */
    form.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && (event.key === 'Enter' || event.key.toLowerCase() === 's')) {
            event.preventDefault();
            if (form.requestSubmit) form.requestSubmit(saveButton);
            else saveButton?.click();
        }
    });

    $('spec-cta')?.addEventListener('click', () => {
        const panel = $('tire-identification');
        panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(() => {
            if (type?.tomselect) { type.tomselect.focus(); type.tomselect.open(); }
            else type?.focus();
        }, 420);
    });

    const focusSelectFromCard = (select, panelId) => {
        const panel = $(panelId);
        const openSelect = () => {
            panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => {
                if (select?.tomselect) { select.tomselect.focus(); select.tomselect.open(); }
                else select?.focus();
            }, 420);
        };
        const pane = panel?.closest('.tab-pane');
        if (pane && !pane.classList.contains('active')) {
            const trigger = document.querySelector(`[data-bs-target="#${pane.id}"]`);
            if (trigger && window.bootstrap?.Tab) {
                trigger.addEventListener('shown.bs.tab', openSelect, { once: true });
                showPanelTab(panel);
                return;
            }
        }
        openSelect();
    };
    $('supplier-cta')?.addEventListener('click', () => focusSelectFromCard(supplier, 'tire-sourcing'));
    $('location-cta')?.addEventListener('click', () => focusSelectFromCard(location_, 'tire-condition'));

})();
</script>

<script>
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script>
<script>
(() => {
 const form = document.getElementById('tire-master-form');
 const status = document.getElementById('lifecycle-status');
 const guard = document.getElementById('status-assignment-guard');
 if (form && status && guard && form.dataset.activeAssignment === '1') {
  const mounted = ['IN_USE', 'INSTALLED'];
  const enforce = () => {
   if (mounted.includes(status.value)) { guard.classList.add('d-none'); return; }
   if (status.tomselect) status.tomselect.setValue('IN_USE', true); else status.value = 'IN_USE';
   guard.classList.remove('d-none');
   status.dispatchEvent(new Event('change'));
  };
  status.addEventListener('change', enforce);
  document.getElementById('condition-status')?.addEventListener('change', () => setTimeout(enforce, 0));
 }
})();
</script>
<?php if ($editing): ?>
<script><?= file_get_contents($tireMasterAssetsPath . 'tire-assignment-live.js') ?></script>
<script>
(() => {
 window.tireLiveValidate({
  form: document.getElementById('tire-master-form'), url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  fixedTireId: <?= (int) $tire->id ?>,
  names: { vehicle_id: 'current_vehicle_id', position_id: 'current_position_id' },
  feedback: document.getElementById('tire-master-live'), ackWrap: document.getElementById('tire-master-axle-ack'),
  gate: () => ['IN_USE', 'INSTALLED'].includes(document.getElementById('lifecycle-status')?.value || ''),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
})();
</script>
<?php endif; ?>
