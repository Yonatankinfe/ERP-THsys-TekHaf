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
        ];

        selects.forEach(function ([selector]) {
            const select = modal.querySelector(selector);
            if (!select || select.tomselect) return;

            try {
                new TomSelect(select, {
                    create: false,
                    maxItems: 1,
                    allowEmptyOption: true,
                    placeholder: select.dataset.tomSelectPlaceholder || '',
                    dropdownClass: 'ts-dropdown ta-select-dropdown',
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
