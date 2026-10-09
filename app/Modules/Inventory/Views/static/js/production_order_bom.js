/**
 * Live table filtering for the Production Order panels (BOM, Operations).
 *
 * Loaded once by the show page rather than inlined in a panel. The panels are
 * swapped in by htmx with innerHTML, which does NOT execute inline <script>
 * blocks, so an inline handler would silently never run. Delegated listeners
 * on document survive every re-render (after copy, delete, or a modal save)
 * with no re-binding and no duplicate handlers.
 *
 * The filter markup is opt-in via data- attributes, so a panel that does not
 * want filtering costs nothing:
 *   data-po-filter-input   on the search box
 *   data-po-filter-rows    on the container holding the rows
 *   data-po-filter-empty   on a "no matches" element to show/hide
 *   data-po-filter-count   on the counter to update
 *   data-po-filter-all-msg on the search box: text when the filter is clear
 */
(function () {
    'use strict';

    // Scope is found by walking up for an element that CARRIES the
    // data-po-filter-rows marker. (closest() matches on the attribute's
    // presence, so the attribute must sit on the scope element itself —
    // putting a selector in its value would silently never match.)
    function scopeOf(input) {
        return input.closest('[data-po-filter-rows]') || document;
    }

    function rowsOf(input) {
        return Array.prototype.slice.call(scopeOf(input).querySelectorAll('[data-po-bom-row]'));
    }

    // Resolve the no-match element and the counter within the same panel only.
    // A document-wide lookup would let one panel overwrite another's counter.
    function resolveInScope(input, attr) {
        var id = input.getAttribute(attr);
        if (id) {
            return document.getElementById(id);
        }
        var scope = scopeOf(input);
        if (attr === 'data-po-filter-empty') {
            return scope.querySelector('.po-bom-nomatch');
        }
        return scope.querySelector('.po-bom-toolbar__count');
    }

    function apply(input) {
        var rows = rowsOf(input);
        var q = (input.value || '').trim().toLowerCase();
        var shown = 0;

        rows.forEach(function (row) {
            var hit = q === '' || (row.dataset.poBomSearch || '').indexOf(q) !== -1;
            row.hidden = !hit;
            if (hit) {
                shown++;
            }
        });

        var empty = resolveInScope(input, 'data-po-filter-empty');
        if (empty) {
            empty.hidden = shown !== 0;
        }

        var count = resolveInScope(input, 'data-po-filter-count');
        if (count) {
            count.textContent = q === ''
                ? (input.getAttribute('data-po-filter-all-msg') || count.textContent)
                : shown + ' / ' + rows.length;
        }
    }

    // Delegated, so one handler serves both the BOM and Operations panels.
    document.addEventListener('input', function (event) {
        var input = event.target;
        if (input && input.hasAttribute && input.hasAttribute('data-po-filter-input')) {
            apply(input);
        }
    });

    // Clear the box and reset the table when a panel is re-rendered, so a
    // stale filter never hides freshly added rows.
    document.addEventListener('htmx:afterSwap', function () {
        var inputs = document.querySelectorAll('[data-po-filter-input]');
        Array.prototype.forEach.call(inputs, function (input) {
            input.value = '';
            apply(input);
        });
    });
})();
