<script>
(() => {
    'use strict';

    /* Copy-to-clipboard chips ------------------------------------------ */
    document.querySelectorAll('.tmd-copy').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copy || '';
            let copied = false;
            try {
                await window.navigator.clipboard.writeText(value);
                copied = true;
            } catch (error) {
                const helper = document.createElement('textarea');
                helper.value = value;
                helper.setAttribute('readonly', '');
                helper.classList.add('visually-hidden');
                document.body.appendChild(helper);
                helper.select();
                copied = document.execCommand('copy');
                helper.remove();
            }
            if (!copied) return;
            const icon = button.querySelector('i');
            const original = icon ? icon.className : '';
            const tooltip = window.bootstrap?.Tooltip?.getInstance?.(button) ?? null;
            button.classList.add('is-copied');
            if (icon) icon.className = 'fas fa-check';
            tooltip?.setContent?.({ '.tooltip-inner': <?= json_encode($labels['copied']) ?> });
            window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (icon && original) icon.className = original;
                tooltip?.setContent?.({ '.tooltip-inner': button.dataset.bsTitle ?? <?= json_encode($labels['copy']) ?> });
            }, 1600);
        });
    });

    /* Tooltips ----------------------------------------------------------- */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new window.bootstrap.Tooltip(el, { trigger: 'hover focus', container: 'body', customClass: 'tmf-tooltip' });
        });
    }

    /* Deep-linkable detail tabs. */
    const tablist = document.getElementById('tire-detail-tabs');
    if (tablist && window.bootstrap?.Tab) {
        const showFromHash = () => {
            const hash = window.location.hash.replace('#', '');
            if (!hash) return;
            const trigger = tablist.querySelector(`[data-bs-target="#${CSS.escape(hash)}"]`);
            if (trigger) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
        };
        tablist.querySelectorAll('[data-bs-toggle="tab"]').forEach((trigger) => {
            trigger.addEventListener('shown.bs.tab', () => {
                const paneId = trigger.dataset.bsTarget.replace('#', '');
                history.replaceState(null, '', `#${paneId}`);
                /* Keep the active tab visible when the bar scrolls on small screens. */
                trigger.scrollIntoView({ block: 'nearest', inline: 'center' });
            });
        });
        window.addEventListener('hashchange', showFromHash);
        showFromHash();
    }

    /* Interactive aside rows: any [data-target-tab] opens a tab through the
       real tablist trigger (Bootstrap's Tab API needs it inside the nav). */
    const openTargetTab = (targetSel) => {
        const target = tablist?.querySelector(`[data-bs-target="${targetSel}"]`);
        if (target && window.bootstrap?.Tab) {
            window.bootstrap.Tab.getOrCreateInstance(target).show();
            document.querySelector('.tmd-tabs-surface')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };
    document.querySelectorAll('[data-target-tab]').forEach((el) => {
        if (el.dataset.tmdLinkBound === '1') return;
        el.dataset.tmdLinkBound = '1';
        el.addEventListener('click', () => openTargetTab(el.dataset.targetTab));
        el.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openTargetTab(el.dataset.targetTab);
            }
        });
    });

    document.body.addEventListener('htmx:afterSwap', (event) => {
        if (event.detail?.target?.id !== 'modals-container') return;
        const modal = document.querySelector('#modals-container #modal');
        if (!modal) return;
        requestAnimationFrame(() => {
            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.querySelector('#modal-backdrop')?.classList.add('show');
        });
    });
    document.body.addEventListener('htmx:beforeSwap', (event) => {
        if (event.detail.xhr.status === 422 && event.detail.target?.id === 'modal-response') event.detail.shouldSwap = true;
    });
    document.body.addEventListener('htmx:afterRequest', (event) => {
        const token = event.detail?.xhr?.getResponseHeader('X-CSRF-TOKEN');
        if (token) document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((input) => { input.value = token; });
    });

    /* Scroll-reveal for the hero, tab surface and aside cards, plus the aside meter fill.
       Reduced-motion safe. The tab sheets themselves are not animated. */
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced && window.IntersectionObserver) {
        document.documentElement.classList.add('tmd-fx');
        const revealables = document.querySelectorAll('.tmd-hero, .tmd-tabs-surface, .tmd-aside .tm-spec-card');
        const meterObserver = new IntersectionObserver((meterEntries) => {
            meterEntries.forEach((meterEntry) => {
                if (!meterEntry.isIntersecting) return;
                meterObserver.unobserve(meterEntry.target);
                const fill = meterEntry.target.querySelector('.tmd-meter-fill');
                if (!fill || fill.dataset.live === '1') return;
                fill.dataset.live = '1';
                const width = fill.style.width;
                fill.style.transition = 'none';
                fill.style.width = '0%';
                void fill.offsetWidth;
                fill.style.transition = '';
                window.requestAnimationFrame(() => { fill.style.width = width; });
            });
        }, { threshold: .4 });
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (!entry.isIntersecting) return;
                revealObserver.unobserve(entry.target);
                entry.target.style.transitionDelay = `${Math.min(i * 55, 220)}ms`;
                entry.target.classList.add('is-inview');
            });
        }, { threshold: .08 });
        revealables.forEach((el) => revealObserver.observe(el));
        document.querySelectorAll('.tmd-meter').forEach((meter) => meterObserver.observe(meter));
    }
})();
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script>
