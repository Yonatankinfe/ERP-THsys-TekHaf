<?php
/**
 * ═════════════════════════════════════════════════════════════════════
 * _dkm_modal_styles.php — shared <style> payload for ALL dkm/ea modals.
 * ═════════════════════════════════════════════════════════════════════
 *
 * Modals are htmx fragments injected into #modals-container at <body>
 * level — they don't inherit the host page's stylesheets. The dkm-*
 * classes live in assets/dept-kpi-modals.css, which only the department
 * board inlines, so WBS modals opened from the employee page rendered
 * unstyled. Including this partial at the top of a modal fragment makes
 * the modal fully self-contained on ANY page.
 *
 * Used by: _emp_task_modal.php, _emp_task_edit_modal.php,
 *          _emp_task_delete_modal.php (optionally the dept modals too).
 */
 $dkmCssFile = APPPATH . 'Modules/Bsc/Views/assets/dept-kpi-modals.css';
?>
<style data-dkm-modal-styles>
/* ── 1 · Full shared dkm modal CSS — single source of truth ────────── */
<?= is_file($dkmCssFile) ? file_get_contents($dkmCssFile) : '/* MISSING FILE: ' . esc($dkmCssFile) . ' */' ?>

/* ── 2 · Safety net — flex chain that keeps the footer pinned.
        Higher specificity (.dkm-modal .x) so page-level overrides like
        the old .dkm-rows max-height in emp-assign-modals.css can't win. */
.dkm-modal .dkm-form { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden; }
.dkm-modal .dkm-form .modal-body { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
.dkm-modal .dkm-form .modal-footer { flex: 0 0 auto; }
.dkm-modal .dkm-rows { display: flex; flex-direction: column; gap: 14px; flex: 1 1 auto; min-height: 0; overflow-y: auto; max-height: none; }

/* .dkm-targets-col may live in the dept BOARD css, not the modal css —
   define it here so quarterly boxes grid correctly everywhere. */
.dkm-modal .dkm-targets-col { display: grid; grid-template-columns: repeat(auto-fit, minmax(104px, 1fr)); gap: 10px; }

/* ── 3 · WBS task modal extras ─────────────────────────────────────── */
.ea-grid { display: grid; gap: 14px; grid-template-columns: repeat(6, minmax(0, 1fr)); }
.ea-col-owner { grid-column: span 2; }
.ea-col-desc  { grid-column: span 4; }
.ea-col-note  { grid-column: span 6; }
.ea-grid .dkm-field input[type="number"] { text-align: center; }

.dkm-modal .dkm-field textarea {
    width: 100%;
    min-height: 84px;
    padding: 0.7rem 0.9rem;
    background: var(--md-surface-container);
    border: 1px solid transparent;
    border-radius: 12px;
    font-family: inherit;
    font-size: 0.875rem;
    color: var(--md-on-surface);
    outline: none;
    resize: vertical;
}
.dkm-modal .dkm-field textarea:focus { background: #ffffff; border-color: var(--md-primary); }

#eaTaskDeleteModal .dkm-header-ic { background: var(--md-error-container); color: #c5221f; }

/* Tom Select — M3 filled look inside dkm fields */
.dkm-modal .ts-control {
    background: var(--md-surface-container);
    border: 1px solid transparent;
    border-radius: 12px;
    padding: 0.6rem 0.9rem;
    min-height: 44px;
    font-size: 0.875rem;
}
.dkm-modal .ts-wrapper.focus .ts-control { background: #ffffff; border-color: var(--md-primary); }
.dkm-modal .ts-dropdown {
    margin-top: 4px;
    background: #ffffff;
    border: 1px solid var(--md-outline-variant);
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(31, 31, 31, 0.14);
}
.dkm-modal .ts-dropdown .option { padding: 8px 12px; font-size: 0.875rem; }
.dkm-modal .ts-dropdown .active { background: var(--md-surface-container); }

/* Live variance pill — copy so the modal is styled even on pages that
   don't load emp-assign-modals.css */
.ea-live-var-pill {
    display: inline-flex; align-items: center; justify-content: center;
    height: 38px; width: 100%; border-radius: 8px;
    font-weight: 700; font-size: 0.875rem;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    transition: all .2s ease;
}
.ea-live-var-pill.pos { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
.ea-live-var-pill.neg { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

@media (max-width: 1199.98px) {
    .ea-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .ea-col-owner, .ea-col-desc, .ea-col-note { grid-column: span 3; }
}
@media (max-width: 767.98px) {
    .ea-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ea-col-owner, .ea-col-desc, .ea-col-note { grid-column: span 2; }
}
</style>