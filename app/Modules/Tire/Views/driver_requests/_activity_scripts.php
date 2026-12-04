<script>
        (() => {
            document.querySelectorAll('[data-tr-activity-root]:not([data-bound])').forEach((root) => {
                root.dataset.bound = '1';
                root.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-tr-activity-filter]');
                    if (!button) return;
                    const filter = button.dataset.trActivityFilter;
                    root.querySelectorAll('[data-tr-activity-filter]').forEach((item) => {
                        const active = item === button;
                        item.classList.toggle('is-active', active);
                        item.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                    root.querySelectorAll('[data-tr-activity-entry]').forEach((entry) => {
                        entry.hidden = filter !== 'all' && entry.dataset.category !== filter;
                    });
                });
            });
        })();
        </script>
