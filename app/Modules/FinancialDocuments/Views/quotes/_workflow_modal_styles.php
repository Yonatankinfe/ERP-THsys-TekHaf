<style>

/* ==========================================================================
   Proforma approval modal (ap-*). Tokens only; cards, tables, totals, chips,
   hints and buttons come from erp.css. Lives in the shell so it is already
   loaded when the HTMX content arrives.
   ========================================================================== */

/* ---- Layout: header fixed · body scrolls · footer fixed ------------------- */
.ap-host { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
.ap-host > form { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
.ap-host .erp-modal__body { min-height: 0; }

/* ---- Sections ---------------------------------------------------------------- */
.ap-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0 0 0.625rem;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--erp-text);
}
.ap-card {
    background: var(--erp-surface);
    border: 1px solid var(--erp-border);
    border-radius: var(--erp-radius-md);
}

/* ---- Overview: issued by → bill to, then document facts ---------------------- */
.ap-overview .erp-defgrid { padding-top: 1.25rem; }
.ap-node__contact {
    display: flex;
    flex-wrap: wrap;
    gap: 0.125rem 1rem;
    margin-top: 0.25rem;
    font-size: 0.8125rem;
    color: var(--erp-text-muted);
}
.ap-node__contact i { margin-right: 0.375rem; font-size: 0.6875rem; color: var(--erp-text-disabled); }
.ap-chip-inline { margin-left: 0.375rem; vertical-align: 0.0625rem; }

/* ---- Items ---------------------------------------------------------------------- */
.ap-items { min-width: 0; }
.ap-totals { display: flex; justify-content: flex-end; margin-top: 0.75rem; }
.ap-totals .erp-totals { width: min(100%, 22rem); margin-top: 0; }

/* ---- Terms ---------------------------------------------------------------------- */
.ap-terms { padding: 1.25rem 1.5rem; }
.ap-terms .erp-defgrid { padding-top: 0; }
.ap-terms__notes {
    display: grid;
    gap: 0.875rem;
    margin-top: 1.25rem;
    padding-top: 1.25rem;
    border-top: 1px solid var(--erp-border);
}
.ap-terms__notes .erp-defgrid__value { white-space: pre-line; }

/* ---- Pinned footer: what you are signing off on + the decision -------------------- */
.ap-foot { flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem 1rem; }
.ap-foot__alerts { flex: 1 1 100%; }
.ap-foot__alerts:not(:empty) { margin-bottom: 0.25rem; }
.ap-foot__total { display: flex; flex-direction: column; min-width: 0; }
.ap-foot__label { font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.04em; text-transform: uppercase; color: var(--erp-text-muted); }
.ap-foot__value { font-size: 1.25rem; font-weight: 700; line-height: 1.25; color: var(--erp-text); font-variant-numeric: tabular-nums; }
.ap-foot__note { font-size: 0.75rem; color: var(--erp-text-muted); }
.ap-foot__actions { display: flex; gap: 0.625rem; }

/* ---- Phones ---------------------------------------------------------------------- */
@media (max-width: 575.98px) {
    .ap-terms { padding: 1rem; }
    .ap-foot__actions { width: 100%; }
    .ap-foot__actions .erp-modal__btn { flex: 1 1 0; justify-content: center; }

    /* Each line becomes a small card: item on top, qty / price side by side, total underneath. */
    .ap-items thead { display: none; }
    .ap-items,
    .ap-items tbody { display: block; }
    .ap-items tbody tr {
        display: grid;
        grid-template-columns: 2rem minmax(0, 1fr) minmax(0, 1fr);
        grid-template-areas:
            "ln    item  item"
            ".     qty   price"
            ".     total total";
        gap: 0.5rem 0.75rem;
        padding: 0.875rem 1rem;
        border-bottom: 1px solid var(--erp-border);
    }
    .ap-items tbody tr:last-child { border-bottom: 0; }
    .ap-items tbody td { display: block; width: auto; padding: 0; border: 0; }
    .ap-items .ap-c-ln    { grid-area: ln; }
    .ap-items .ap-c-item  { grid-area: item; }
    .ap-items .ap-c-qty   { grid-area: qty; text-align: left; }
    .ap-items .ap-c-price { grid-area: price; text-align: left; }
    .ap-items .ap-c-total {
        grid-area: total;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 0.5rem;
        border-top: 1px dashed var(--erp-border);
        color: var(--erp-text);
        font-weight: 700;
    }
    .ap-items td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 0.125rem;
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--erp-text-muted);
    }
    .ap-items .ap-c-total[data-label]::before { display: inline; margin: 0; }
}
    
/* ==========================================================================
   Proforma workflow modals (wf-*): approval + return-to-draft. Tokens only; cards, tables, totals, chips,
   hints and buttons come from erp.css. Lives in the shell so it is already
   loaded when the HTMX content arrives.
   ========================================================================== */

/* ---- Layout: header fixed · body scrolls · footer fixed ------------------- */
.wf-host { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
.wf-host > form { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
.wf-host .erp-modal__body { min-height: 0; }

/* ---- Sections ---------------------------------------------------------------- */
.wf-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0 0 0.625rem;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--erp-text);
}
.wf-card {
    background: var(--erp-surface);
    border: 1px solid var(--erp-border);
    border-radius: var(--erp-radius-md);
}

/* ---- Overview: issued by → bill to, then document facts ---------------------- */
.wf-overview .erp-defgrid { padding-top: 1.25rem; }
.wf-node__contact {
    display: flex;
    flex-wrap: wrap;
    gap: 0.125rem 1rem;
    margin-top: 0.25rem;
    font-size: 0.8125rem;
    color: var(--erp-text-muted);
}
.wf-node__contact i { margin-right: 0.375rem; font-size: 0.6875rem; color: var(--erp-text-disabled); }
.wf-chip-inline { margin-left: 0.375rem; vertical-align: 0.0625rem; }

/* ---- Items ---------------------------------------------------------------------- */
.wf-items { min-width: 0; }
.wf-totals { display: flex; justify-content: flex-end; margin-top: 0.75rem; }
.wf-totals .erp-totals { width: min(100%, 22rem); margin-top: 0; }

/* ---- Terms ---------------------------------------------------------------------- */
.wf-terms { padding: 1.25rem 1.5rem; }
.wf-terms .erp-defgrid { padding-top: 0; }
.wf-terms__notes {
    display: grid;
    gap: 0.875rem;
    margin-top: 1.25rem;
    padding-top: 1.25rem;
    border-top: 1px solid var(--erp-border);
}
.wf-terms__notes .erp-defgrid__value { white-space: pre-line; }

/* ---- Notes ---------------------------------------------------------------------- */
.wf-notes { padding: 1rem 1.25rem; font-size: 0.875rem; line-height: 1.5; color: var(--erp-text); }

/* ---- Pinned footer: what you are signing off on + the decision -------------------- */
.wf-foot { flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem 1rem; }
.wf-foot__alerts { flex: 1 1 100%; }
.wf-foot__alerts:not(:empty) { margin-bottom: 0.25rem; }
.wf-foot__total { display: flex; flex-direction: column; min-width: 0; }
.wf-foot__label { font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.04em; text-transform: uppercase; color: var(--erp-text-muted); }
.wf-foot__value { font-size: 1.25rem; font-weight: 700; line-height: 1.25; color: var(--erp-text); font-variant-numeric: tabular-nums; }
.wf-foot__note { font-size: 0.75rem; color: var(--erp-text-muted); }
.wf-foot__actions { display: flex; gap: 0.625rem; }

/* ---- Phones ---------------------------------------------------------------------- */
@media (max-width: 575.98px) {
    .wf-terms { padding: 1rem; }
    .wf-foot__actions { width: 100%; }
    .wf-foot__actions .erp-modal__btn { flex: 1 1 0; justify-content: center; }

    /* Each line becomes a small card: item on top, qty / price side by side, total underneath. */
    .wf-items thead { display: none; }
    .wf-items,
    .wf-items tbody { display: block; }
    .wf-items tbody tr {
        display: grid;
        grid-template-columns: 2rem minmax(0, 1fr) minmax(0, 1fr);
        grid-template-areas:
            "ln    item  item"
            ".     qty   price"
            ".     total total";
        gap: 0.5rem 0.75rem;
        padding: 0.875rem 1rem;
        border-bottom: 1px solid var(--erp-border);
    }
    .wf-items tbody tr:last-child { border-bottom: 0; }
    .wf-items tbody td { display: block; width: auto; padding: 0; border: 0; }
    .wf-items .wf-c-ln    { grid-area: ln; }
    .wf-items .wf-c-item  { grid-area: item; }
    .wf-items .wf-c-qty   { grid-area: qty; text-align: left; }
    .wf-items .wf-c-price { grid-area: price; text-align: left; }
    .wf-items .wf-c-total {
        grid-area: total;
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 0.5rem;
        border-top: 1px dashed var(--erp-border);
        color: var(--erp-text);
        font-weight: 700;
    }
    .wf-items td[data-label]::before {
        content: attr(data-label);
        display: block;
        margin-bottom: 0.125rem;
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--erp-text-muted);
    }
    .wf-items .wf-c-total[data-label]::before { display: inline; margin: 0; }
}
</style>
