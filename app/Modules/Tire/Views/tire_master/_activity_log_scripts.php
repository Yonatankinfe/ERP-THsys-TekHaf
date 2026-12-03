<script>
(() => {
    'use strict';

    const root = document.getElementById('tire-activity-feed');
    if (!root || root.dataset.tmaBound === '1') return;
    root.dataset.tmaBound = '1';

    if (!document.body.dataset.tmaResponseBound) {
        document.body.dataset.tmaResponseBound = '1';
        document.body.addEventListener('htmx:beforeSwap', (event) => {
            if (event.detail.xhr.status === 422 && event.detail.target?.id === 'tire-activity-feed') {
                event.detail.shouldSwap = true;
            }
        });
    }

    const chips = Array.from(root.querySelectorAll('.tma-chip'));
    const entries = Array.from(root.querySelectorAll('[data-activity-entry]'));
    const days = Array.from(root.querySelectorAll('[data-activity-day]'));
    const moreButton = root.querySelector('[data-activity-more]');
    const moreLabel = moreButton?.querySelector('[data-activity-more-label]');
    const moreIcon = moreButton?.querySelector('i');
    const labelShowAll = <?= json_encode($t('activityShowAll', 'Show all')) ?>;
    const labelShowLess = <?= json_encode($t('activityShowLess', 'Show less')) ?>;
    const entryCount = <?= json_encode($activityCount) ?>;

    const currentFilter = () => root.dataset.filter || 'all';
    const isExpanded = () => root.dataset.expanded === '1';

    const apply = () => {
        const filter = currentFilter();
        const expanded = isExpanded();
        entries.forEach((entry) => {
            const matches = filter === 'all' || entry.dataset.category === filter;
            const overflow = entry.classList.contains('tma-entry--extra');
            entry.hidden = !(matches && (expanded || filter !== 'all' || !overflow));
        });
        days.forEach((day) => {
            let sibling = day.nextElementSibling;
            let visible = false;
            while (sibling && !sibling.hasAttribute('data-activity-day')) {
                if (!sibling.hidden) visible = true;
                sibling = sibling.nextElementSibling;
            }
            day.hidden = !visible;
        });
        if (moreButton) {
            moreButton.hidden = filter !== 'all';
            if (moreLabel) moreLabel.textContent = expanded ? `${labelShowLess}` : `${labelShowAll} ${entryCount}`;
            moreIcon?.classList.toggle('is-open', expanded);
        }
    };

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            root.classList.add('tma-armed');
            root.dataset.filter = chip.classList.contains('is-active') ? 'all' : chip.dataset.category;
            chips.forEach((item) => {
                item.classList.toggle('is-active', item.dataset.category === root.dataset.filter);
            });
            apply();
        });
    });

    moreButton?.addEventListener('click', () => {
        root.classList.add('tma-armed');
        root.dataset.expanded = isExpanded() ? '0' : '1';
        apply();
    });

    apply();
})();
</script>
