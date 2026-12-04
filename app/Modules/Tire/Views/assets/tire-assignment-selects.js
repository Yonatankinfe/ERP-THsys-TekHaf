(function () {
    'use strict';

    function initTireAssignmentSelects(scope) {
        const root = scope && typeof scope.querySelector === 'function' ? scope : document;
        const modal = root.querySelector('#modal');
        if (!modal || typeof window.TomSelect === 'undefined') return;

        const selects = [
            ['#assign-tire', 'searchTires'],
            ['#assign-vehicle', 'searchVehicles'],
            ['#assign-position', 'searchPositions'],
            ['#assign-employee', 'searchEmployees'],
            ['#change-driver-employee', 'searchEmployees'],
        ];

        selects.forEach(function ([selector]) {
            const select = modal.querySelector(selector);
            if (!select || select.tomselect) return;

            try {
                const employeeSelect = selector === '#assign-employee' || selector === '#change-driver-employee';
                new TomSelect(select, {
                    create: false,
                    maxItems: 1,
                    allowEmptyOption: true,
                    placeholder: select.dataset.tomSelectPlaceholder || '',
                    dropdownClass: 'ts-dropdown ta-select-dropdown',
                    valueField: 'value',
                    labelField: 'text',
                    searchField: ['text'],
                    ...(employeeSelect ? {load: function (query, callback) {
                        const showAll = selector === '#change-driver-employee'
                            ? select.dataset.searchDepartment === 'all'
                            : document.getElementById('assign-show-all-employees')?.checked === true;
                        const url = new URL(select.dataset.searchUrl, window.location.origin);
                        url.searchParams.set('q', query || '');
                        url.searchParams.set('department', showAll ? 'all' : 'transport');
                        if (selector === '#change-driver-employee' && select.dataset.vehicleId) {
                            url.searchParams.set('vehicle_id', select.dataset.vehicleId);
                        }
                        fetch(url.toString(), {headers: {'Accept': 'application/json'}})
                            .then((response) => response.ok ? response.json() : {employees: []})
                            .then((data) => callback((data.employees || []).map((employee) => ({
                                value: String(employee.id),
                                text: employee.label || `${employee.employee_code || ''} — ${employee.employee_name || employee.username || 'Not recorded'}`,
                            }))))
                            .catch(() => callback());
                    }} : {}),
                });
            } catch (error) {
                // Keep the original native select available if initialization fails.
                console.warn('Tom Select could not initialize for tire assignment.', error);
            }
        });
    }

    function initializeFromHtmx(event) {
        const target = event.detail?.target || event.target;
        if (target?.id !== 'modals-container' && !target?.closest?.('#modals-container')) return;
        initTireAssignmentSelects(target);
    }

    document.body.addEventListener('htmx:afterSwap', initializeFromHtmx);
    document.body.addEventListener('htmx:afterSettle', initializeFromHtmx);
})();
