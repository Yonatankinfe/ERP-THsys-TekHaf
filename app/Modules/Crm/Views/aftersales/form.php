<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Make sure Tom Select CSS is loaded -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<style>
/* ════════════════════════════════════════════
   THSYS DESIGN TOKENS
   ════════════════════════════════════════════ */
:root {
  /* Brand */
  --blue:         #1B5FA8;
  --blue-dk:      #0F4677;
  --blue-lt:      #EAF2FB;
  --blue-bd:      #BFDBFE;

  /* Semantic */
  --green:        #16A34A;
  --green-lt:     #DCFCE7;
  --amber:        #D97706;
  --amber-lt:     #FEF3C7;
  --red:          #DC2626;
  --red-lt:       #FEE2E2;

  /* Neutral */
  --ink:          #0F172A;
  --ink-2:        #1E293B;
  --muted:        #64748B;
  --subtle:       #94A3B8;
  --border:       #E2E8F0;
  --border-lt:    #F1F5F9;
  --surface:      #FFFFFF;
  --surface-2:    #F8FAFC;
  --bg:           #F1F5F9;

  /* Radius */
  --r-sm:  6px;
  --r-md:  10px;
  --r-lg:  14px;
  --r-xl:  18px;

  /* Shadow */
  --sh-xs: 0 1px 2px rgba(15,23,42,.06);
  --sh-sm: 0 2px 8px rgba(15,23,42,.07);
  --sh-md: 0 4px 16px rgba(15,23,42,.09);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
  font-size: 14px;
  background: var(--bg);
  color: var(--ink);
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
}

/* ════════════════════════════════════════════
   BREADCRUMB  (standard §13)
   ════════════════════════════════════════════ */
.breadcrumb {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 12px;
  color: var(--subtle);
  margin-bottom: 14px;
}
.breadcrumb a { color: var(--subtle); text-decoration: none; transition: color .12s; }
.breadcrumb a:hover { color: var(--blue); }
.breadcrumb .sep { font-size: 9px; }
.breadcrumb .current { color: var(--muted); font-weight: 500; }

/* ════════════════════════════════════════════
   PAGE HEADER  (standard §13)
   ════════════════════════════════════════════ */
.page-header {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  padding: 18px 24px;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
  box-shadow: var(--sh-xs);
}

.ph-left {
  display: flex;
  align-items: center;
  gap: 14px;
}

.ph-icon {
  width: 46px;
  height: 46px;
  background: var(--blue-lt);
  border-radius: var(--r-md);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--blue);
  font-size: 19px;
  flex-shrink: 0;
}

.ph-title {
  font-size: 20px;
  font-weight: 600;
  color: var(--ink);
  line-height: 1.2;
  margin-bottom: 3px;
}

.ph-sub {
  font-size: 12.5px;
  color: var(--muted);
}

.ph-pills {
  display: flex;
  gap: 7px;
  flex-wrap: wrap;
  align-items: center;
}

/* ════════════════════════════════════════════
   STATUS PILLS
   ════════════════════════════════════════════ */
.status-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 11px;
  border-radius: 20px;
  font-size: 11.5px;
  font-weight: 500;
  border: 1.5px solid var(--border);
  background: var(--surface-2);
  color: var(--muted);
  white-space: nowrap;
  transition: all .18s;
}
.status-pill i { font-size: 10px; }

.sp-unset    { border-color: var(--border);   background: var(--surface-2); color: var(--subtle); }
.sp-type     { border-color: var(--blue-bd);  background: var(--blue-lt);   color: var(--blue); }
.sp-low      { border-color: #86EFAC;         background: var(--green-lt);  color: var(--green); }
.sp-medium   { border-color: #FCD34D;         background: var(--amber-lt);  color: var(--amber); }
.sp-high     { border-color: #FCA5A5;         background: var(--red-lt);    color: #C0392B; }
.sp-urgent   { border-color: var(--red);      background: var(--red-lt);    color: var(--red); }
.sp-open     { border-color: var(--blue-bd);  background: var(--blue-lt);   color: var(--blue); }
.sp-progress { border-color: #FCD34D;         background: var(--amber-lt);  color: var(--amber); }
.sp-closed   { border-color: #86EFAC;         background: var(--green-lt);  color: var(--green); }

/* ════════════════════════════════════════════
   LAYOUT: FORM + SIDEBAR
   ════════════════════════════════════════════ */
.content-grid {
  display: grid;
  grid-template-columns: 1fr 290px;
  gap: 20px;
  align-items: start;
}

@media (max-width: 1024px) {
  .content-grid { grid-template-columns: 1fr; }
  .right-col { position: static !important; }
}

.right-col {
  position: sticky;
  top: 76px;
  display: flex;
  flex-direction: column;
  gap: 14px;
}

/* ════════════════════════════════════════════
   FORM CARD
   ════════════════════════════════════════════ */
.form-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  overflow: hidden;
  box-shadow: var(--sh-sm);
}

/* ────────────────────────────────────────────
   Signature element: section left accent
   Gray → Blue (active) → Green (complete)
   ──────────────────────────────────────────── */
.form-section {
  padding: 22px 26px;
  border-bottom: 1px solid var(--border-lt);
  position: relative;
  transition: background .2s;
}

.section-hd {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 18px;
}

.section-hd-left {
  display: flex;
  align-items: center;
  gap: 10px;
}

.section-icon {
  width: 30px;
  height: 30px;
  border-radius: 8px;
  background: var(--blue-lt);
  color: var(--blue);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 13px;
  flex-shrink: 0;
  transition: background .2s;
}
.sec-done .section-icon {
  background: var(--green-lt);
  color: var(--green);
}

.section-title {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  color: var(--ink-2);
}

.section-step-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 11px;
  color: var(--subtle);
  background: var(--surface-2);
  border: 1px solid var(--border);
  padding: 2px 10px;
  border-radius: 20px;
}
.section-step-badge i { font-size: 10px; }
.sec-done .section-step-badge {
  background: var(--green-lt);
  border-color: #86EFAC;
  color: var(--green);
}

/* ════════════════════════════════════════════
   FORM FIELDS
   ════════════════════════════════════════════ */
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
@media (max-width: 600px) { .grid-2 { grid-template-columns: 1fr; } }

.field-wrap { display: flex; flex-direction: column; }

label.field-label {
  font-size: 11.5px;
  font-weight: 500;
  color: var(--muted);
  margin-bottom: 6px;
  display: block;
}

label.field-label .req {
  display: inline-block;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--red);
  margin-left: 3px;
  vertical-align: middle;
  position: relative;
  top: -1px;
}

.field-input,
.field-select,
.field-textarea {
  width: 100%;
  padding: 8px 11px;
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: var(--r-sm);
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  color: var(--ink);
  outline: none;
  transition: border-color .15s, background .15s, box-shadow .15s;
  appearance: auto;
}
.field-input:hover, .field-select:hover, .field-textarea:hover {
  border-color: #94A3B8;
}
.field-input:focus, .field-select:focus, .field-textarea:focus {
  border-color: var(--blue);
  background: var(--surface);
  box-shadow: 0 0 0 3px rgba(27,95,168,.12);
}
.field-input[readonly] {
  color: var(--muted);
  background: var(--surface-2);
  cursor: default;
}
.field-textarea {
  resize: vertical;
  min-height: 120px;
  line-height: 1.65;
}

.field-help {
  font-size: 11px;
  color: var(--subtle);
  margin-top: 5px;
}

/* ════════════════════════════════════════════
   SEGMENTED CONTROLS
   ════════════════════════════════════════════ */
.seg-wrap {
  display: flex;
  padding: 3px;
  background: var(--surface-2);
  border: 1px solid var(--border);
  border-radius: var(--r-md);
  gap: 2px;
}

.seg-btn {
  flex: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 8px 10px;
  border-radius: 7px;
  border: 1.5px solid transparent;
  background: transparent;
  cursor: pointer;
  font-family: 'Inter', sans-serif;
  font-size: 12.5px;
  font-weight: 500;
  color: var(--muted);
  transition: all .15s;
  white-space: nowrap;
}
.seg-btn:hover:not(.seg-active-any) {
  background: var(--surface);
  color: var(--ink-2);
  box-shadow: var(--sh-xs);
}

.seg-btn i { font-size: 12px; }

/* Active states per value */
.active-type     { background:var(--surface); border-color:var(--blue);   color:var(--blue);   box-shadow:0 1px 4px rgba(27,95,168,.18); }
.active-low      { background:var(--surface); border-color:var(--green);  color:var(--green);  box-shadow:0 1px 4px rgba(22,163,74,.15); }
.active-medium   { background:var(--surface); border-color:var(--amber);  color:var(--amber);  box-shadow:0 1px 4px rgba(217,119,6,.15); }
.active-high     { background:var(--surface); border-color:#E85C3A;       color:#C0392B;       box-shadow:0 1px 4px rgba(200,54,54,.15); }
.active-urgent   { background:var(--surface); border-color:var(--red);    color:var(--red);    box-shadow:0 1px 4px rgba(220,38,38,.18); }
.active-open     { background:var(--surface); border-color:var(--blue);   color:var(--blue);   box-shadow:0 1px 4px rgba(27,95,168,.18); }
.active-progress { background:var(--surface); border-color:var(--amber);  color:var(--amber);  box-shadow:0 1px 4px rgba(217,119,6,.15); }
.active-closed   { background:var(--surface); border-color:var(--green);  color:var(--green);  box-shadow:0 1px 4px rgba(22,163,74,.15); }

@keyframes seg-shake {
  0%,100% { transform:translateX(0); }
  25%     { transform:translateX(-4px); }
  75%     { transform:translateX(4px); }
}
.seg-invalid { animation: seg-shake .4s; box-shadow: inset 0 0 0 1.5px var(--red) !important; }

/* ════════════════════════════════════════════
   STAFF ROW
   ════════════════════════════════════════════ */
.staff-row {
  display: flex;
  align-items: center;
  gap: 9px;
}

.staff-avatar {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--blue), #4B9CE0);
  color: #fff;
  font-size: 11px;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* ════════════════════════════════════════════
   CHAR COUNTER
   ════════════════════════════════════════════ */
.char-counter {
  font-size: 11px;
  color: var(--subtle);
  text-align: right;
  margin-top: 5px;
}

/* ════════════════════════════════════════════
   FORM FOOTER
   ════════════════════════════════════════════ */
.form-footer {
  padding: 16px 26px;
  background: var(--surface-2);
  border-top: 1px solid var(--border-lt);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  flex-wrap: wrap;
}

.completion-meter { display: flex; flex-direction: column; gap: 5px; }

.completion-label {
  font-size: 11px;
  color: var(--subtle);
  display: flex;
  align-items: center;
  gap: 5px;
}

.meter-track {
  width: 160px;
  height: 4px;
  background: var(--border);
  border-radius: 4px;
  overflow: hidden;
}
.meter-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--blue), #4B9CE0);
  border-radius: 4px;
  transition: width .25s ease;
}

.footer-btns { display: flex; align-items: center; gap: 9px; }

/* ════════════════════════════════════════════
   BUTTONS  (standard §6)
   ════════════════════════════════════════════ */
.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 20px;
  background: var(--blue);
  border: none;
  border-radius: var(--r-sm);
  color: #fff;
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 500;
  cursor: pointer;
  text-decoration: none;
  transition: background .15s, transform .1s, box-shadow .15s;
  box-shadow: 0 1px 3px rgba(27,95,168,.35), 0 0 0 0 rgba(27,95,168,0);
}
.btn-primary:hover  { background: var(--blue-dk); box-shadow: 0 3px 8px rgba(27,95,168,.4); color:#fff; }
.btn-primary:active { transform: scale(.98); }
.btn-primary i      { font-size: 13px; }

.btn-outline {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 8px 16px;
  background: transparent;
  border: 1px solid var(--border);
  border-radius: var(--r-sm);
  color: var(--muted);
  font-family: 'Inter', sans-serif;
  font-size: 13.5px;
  font-weight: 400;
  cursor: pointer;
  text-decoration: none;
  transition: all .15s;
}
.btn-outline:hover { background: var(--surface-2); color: var(--ink-2); border-color: #94A3B8; }
.btn-outline i { font-size: 12px; }


/* ════════════════════════════════════════════
   TOM SELECT — match field style
   ════════════════════════════════════════════ */

   /* Tom Select custom option layout */
.ts-option-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.ts-option-name { font-weight: 500; color: var(--ink); }
.ts-option-meta {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    color: var(--subtle);
    white-space: nowrap;
}
.ts-chip {
    display: inline-flex;
    padding: 1px 7px;
    border-radius: 4px;
    font-size: 10.5px;
    font-weight: 600;
}
.ts-chip-customer { background: var(--blue-lt);   color: var(--blue);  }
.ts-chip-lead     { background: var(--amber-lt);  color: var(--amber); }
.ts-chip-active   { background: var(--green-lt);  color: var(--green); }
.ts-chip-in_repair { background: var(--amber-lt); color: var(--amber); }
.ts-chip-sold     { background: var(--surface-2); color: var(--muted); }
.ts-chip-retired  { background: var(--red-lt);    color: var(--red);   }
.ts-wrapper.field-select {
    padding: 0;
    border: none;
    background: transparent;
}
.ts-wrapper .ts-control {
    font-family: 'Inter', sans-serif !important;
    font-size: 13.5px !important;
    padding: 8px 11px !important;
    background: var(--surface-2) !important;
    border: 1px solid var(--border) !important;
    border-radius: var(--r-sm) !important;
    box-shadow: none !important;
    min-height: unset !important;
    cursor: pointer;
    transition: border-color .15s, box-shadow .15s;
}
.ts-wrapper .ts-control:hover {
    border-color: #94A3B8 !important;
}
.ts-wrapper.focus .ts-control {
    border-color: var(--blue) !important;
    background: var(--surface) !important;
    box-shadow: 0 0 0 3px rgba(27,95,168,.12) !important;
}
.ts-dropdown {
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    border: 1px solid var(--border) !important;
    border-radius: var(--r-md) !important;
    box-shadow: var(--sh-md) !important;
    margin-top: 4px !important;
}
.ts-dropdown .option {
    padding: 8px 12px;
    color: var(--ink);
}
.ts-dropdown .option:hover,
.ts-dropdown .option.active {
    background: var(--blue-lt) !important;
    color: var(--blue) !important;
}
.ts-dropdown .option.selected {
    background: var(--blue-lt);
    color: var(--blue);
    font-weight: 500;
}
.ts-wrapper .ts-control .clear-button {
    color: var(--subtle);
}

/* ════════════════════════════════════════════
   SIDEBAR SNAPSHOT CARDS  (standard §7)
   ════════════════════════════════════════════ */
.snap-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-lg);
  overflow: hidden;
  box-shadow: var(--sh-xs);
}

.snap-card-hd {
  display: flex;
  align-items: center;
  gap: 7px;
  padding: 11px 14px;
  background: var(--surface-2);
  border-bottom: 1px solid var(--border-lt);
}
.snap-card-hd i { font-size: 12px; color: var(--subtle); }
.snap-card-hd span {
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.09em;
  text-transform: uppercase;
  color: var(--subtle);
}

.snap-card-body { padding: 14px; }

/* Empty state  (standard §14) */
.snap-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 8px;
  padding: 16px 8px;
  color: var(--subtle);
}
.snap-empty i { font-size: 22px; opacity: .35; }
.snap-empty p { font-size: 11.5px; line-height: 1.5; margin: 0; }

.snap-name {
  font-size: 14.5px;
  font-weight: 600;
  color: var(--ink);
  margin-bottom: 10px;
}

.kv-row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
  padding: 6px 0;
  border-bottom: 1px solid var(--border-lt);
  font-size: 12.5px;
}
.kv-row:last-child { border-bottom: none; padding-bottom: 0; }
.kv-label { color: var(--subtle); flex-shrink: 0; }
.kv-value { font-weight: 500; color: var(--ink-2); text-align: right; }
.kv-mono  { font-family: 'Courier New', monospace; font-size: 11.5px; letter-spacing: .02em; }

/* ════════════════════════════════════════════
   STATUS CHIPS  (standard §3)
   ════════════════════════════════════════════ */
.chip {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 2px 8px;
  border-radius: 5px;
  font-size: 11px;
  font-weight: 600;
}
.chip-active   { background: var(--green-lt); color: var(--green); }
.chip-sold     { background: var(--surface-2); color: var(--muted); }
.chip-repair   { background: var(--amber-lt); color: var(--amber); }
.chip-retired  { background: var(--red-lt); color: var(--red); }
.chip-customer { background: var(--blue-lt); color: var(--blue); }
.chip-lead     { background: var(--amber-lt); color: var(--amber); }

/* ════════════════════════════════════════════
   ACTIVITY FEED
   ════════════════════════════════════════════ */
.activity-card {
  margin-top: 20px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-xl);
  overflow: hidden;
  box-shadow: var(--sh-sm);
}

.activity-card-hd {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 16px 24px 0;
}

.activity-card-hd-left {
  display: flex;
  align-items: center;
  gap: 10px;
}
.activity-card-hd h3 {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  color: var(--ink-2);
}

.feed-filter-bar {
  display: flex;
  gap: 5px;
  padding: 12px 24px;
  border-bottom: 1px solid var(--border-lt);
  flex-wrap: wrap;
}

.feed-pill {
  padding: 4px 11px;
  border-radius: 20px;
  border: 1px solid var(--border);
  background: transparent;
  cursor: pointer;
  font-family: 'Inter', sans-serif;
  font-size: 11.5px;
  color: var(--muted);
  transition: all .15s;
}
.feed-pill:hover { border-color: #94A3B8; color: var(--ink-2); }
.feed-pill.active {
  background: var(--blue-lt);
  border-color: var(--blue-bd);
  color: var(--blue);
}

.feed-body { padding: 18px 24px; }

.feed-item { display: flex; gap: 12px; position: relative; }

.feed-item:not(:last-child) .feed-line {
  position: absolute;
  left: 13px; top: 27px; bottom: -4px;
  width: 1px;
  background: var(--border-lt);
}

.feed-dot {
  width: 26px; height: 26px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  margin-top: 3px;
  font-size: 11px;
}

.d-blue   { background: #DBEAFE; color: #1D4ED8; }
.d-amber  { background: var(--amber-lt); color: var(--amber); }
.d-green  { background: var(--green-lt); color: var(--green); }
.d-red    { background: var(--red-lt);   color: var(--red);   }
.d-gray   { background: var(--surface-2); color: var(--muted); }
.d-purple { background: #EDE9FE; color: #5B21B6; }

.feed-content { padding: 2px 0 18px; flex: 1; min-width: 0; }

.feed-row {
  display: flex;
  align-items: center;
  gap: 5px;
  flex-wrap: wrap;
}

.feed-actor  { font-size: 12.5px; font-weight: 500; color: var(--ink); }
.feed-action { font-size: 12.5px; color: var(--muted); }
.feed-time   { font-size: 10.5px; color: var(--subtle); margin-left: auto; white-space: nowrap; }

.feed-detail {
  margin-top: 6px;
  padding: 9px 12px;
  border-radius: 7px;
  background: var(--surface-2);
  border: 1px solid var(--border-lt);
  font-size: 12px;
  color: var(--muted);
  line-height: 1.65;
}

.feed-badge {
  display: inline-flex;
  align-items: center;
  padding: 1px 7px;
  border-radius: 4px;
  font-size: 10.5px;
  font-weight: 500;
}
.fb-blue   { background: #DBEAFE; color: #1D4ED8; }
.fb-green  { background: var(--green-lt); color: var(--green); }
.fb-amber  { background: var(--amber-lt); color: var(--amber); }
.fb-red    { background: var(--red-lt);   color: var(--red);   }

.feed-divider {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 2px 0 12px;
}
.feed-divider-line { flex: 1; height: 1px; background: var(--border-lt); }
.feed-divider span { font-size: 10.5px; color: var(--subtle); white-space: nowrap; }

.activity-footer {
  padding: 13px 20px;
  border-top: 1px solid var(--border-lt);
  background: var(--surface-2);
  display: flex;
  align-items: center;
  gap: 9px;
}

.note-input {
  flex: 1;
  padding: 8px 12px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--r-sm);
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: var(--ink);
  outline: none;
  transition: border-color .15s, box-shadow .15s;
}
.note-input:focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px rgba(27,95,168,.1);
}
.note-input::placeholder { color: var(--subtle); }

/* ════════════════════════════════════════════
   MISC UTILITY
   ════════════════════════════════════════════ */
.mt-14 { margin-top: 14px; }
.mt-18 { margin-top: 18px; }

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { transition: none !important; animation: none !important; }
}
</style>
</head>


<x-page-head>
<div class="row">
<div class="col">
<a href="<?= $backLink ?>"
class="back">&larr;
  Back</a>
  <h3> After sales request</h3>

</div>

<div class="col-auto">
  <?= renderStepper('draft', 'after_sales_service') ?>  
</div>

</div>
</x-page-head>
<body>


  <!-- Content grid -->
  <div class="content-grid">

    <!-- Left: Form + Activity -->
    <div>
      <form id="asc-form" autocomplete="off">
        <input type="hidden" id="input_request_type" value="">
        <input type="hidden" id="input_priority"     value="Medium">
        <input type="hidden" id="input_status"       value="Open">

        <div class="form-card">

          <!-- ①  Customer & Vehicle ───────────────────────── -->
          <div class="form-section" id="sec-1">
            <div class="section-hd">
              <div class="section-hd-left">
                <div class="section-icon"><i class="fa-solid fa-user"></i></div>
                <span class="section-title">Customer &amp; Vehicle</span>
              </div>
              <span class="section-step-badge" id="step-1-badge">
                <i class="fa-regular fa-circle"></i> Step 1 of 4
              </span>
            </div>

            <div class="grid-2">
              <div class="field-wrap">
                  <label class="field-label" for="customer_id">
                      Customer <span class="req" title="Required"></span>
                  </label>

                  <select name="customer_id"
                          id="customer_id"
                          class="field-select">

                      <option value="">Select customer…</option>

                      <?php foreach ($customers as $c) : ?>
                          <option
                            value="<?= esc($c->id) ?>"
                            data-title="<?= esc($c->title) ?>"
                            data-phone="<?= esc($c->phone ?? '—') ?>"
                            data-contact_person="<?= esc($c->contact_person ?? '—') ?>"
                            data-place="<?= esc($c->place ?? '') ?>">
                            <?= esc($c->title) ?>
                        </option>
                      <?php endforeach ?>

                  </select>
              </div>

              <div class="field-wrap">
                <label class="field-label" for="vehicle_id">
                    Vehicle <span class="req" title="Required"></span>
                </label>

                <select name="vehicle_id"
                        id="vehicle_id"
                        class="field-select">

                    <option value="">Select vehicle…</option>

                    <?php foreach ($vehicles as $v) : ?>
                        <option
                            value="<?= esc($v->id) ?>"
                            data-make="<?= esc($v->brand ?? '') ?>"
                            data-model="<?= esc($v->model ?? '') ?>"
                            data-year="<?= esc($v->year ?? '') ?>"
                            data-plate="<?= esc($v->plate_number ?? '—') ?>"
                            data-chassis="<?= esc($v->chassis_number ?? '—') ?>"
                            data-engine="<?= esc($v->engine_number ?? '—') ?>"
                            data-vtype="<?= esc($v->vehicle_type ?? '') ?>"
                            data-vstatus="<?= esc($v->status ?? '') ?>">
                            <?= esc(trim(($v->brand ?? '') . ' ' . ($v->model ?? '') . ' — ' . ($v->plate_number ?? ''))) ?>
                        </option>
                    <?php endforeach ?>

                </select>
            </div>
            </div>

            <p class="field-help mt-14">
              Select the vehicle — warranty and service history will appear in the sidebar once selected.
            </p>
          </div>

          <!-- ②  Case classification ──────────────────────── -->
          <div class="form-section" id="sec-2">
            <div class="section-hd">
              <div class="section-hd-left">
                <div class="section-icon"><i class="fa-solid fa-tag"></i></div>
                <span class="section-title">Case Classification</span>
              </div>
              <span class="section-step-badge" id="step-2-badge">
                <i class="fa-regular fa-circle"></i> Step 2 of 4
              </span>
            </div>

            <label class="field-label" style="margin-bottom:8px;">
              Request type <span class="req" title="Required"></span>
            </label>
            <div class="seg-wrap" id="type-group" role="group" aria-label="Request type">
              <button type="button" class="seg-btn" id="type-Warranty"   onclick="selectType('Warranty')">
                <i class="fa-solid fa-shield-halved"></i> Warranty
              </button>
              <button type="button" class="seg-btn" id="type-Service"    onclick="selectType('Service')">
                <i class="fa-solid fa-screwdriver-wrench"></i> Service
              </button>
              <button type="button" class="seg-btn" id="type-Complaint"  onclick="selectType('Complaint')">
                <i class="fa-solid fa-triangle-exclamation"></i> Complaint
              </button>
            </div>

            <div class="grid-2 mt-18">
              <div>
                <label class="field-label" style="margin-bottom:8px;">Priority</label>
                <div class="seg-wrap" role="group" aria-label="Priority">
                  <button type="button" class="seg-btn"             id="prio-Low"    onclick="selectPriority('Low')">
                    <i class="fa-solid fa-arrow-down"></i> Low
                  </button>
                  <button type="button" class="seg-btn active-medium" id="prio-Medium" onclick="selectPriority('Medium')">
                    <i class="fa-solid fa-minus"></i> Medium
                  </button>
                  <button type="button" class="seg-btn"             id="prio-High"   onclick="selectPriority('High')">
                    <i class="fa-solid fa-arrow-up"></i> High
                  </button>
                  <button type="button" class="seg-btn"             id="prio-Urgent" onclick="selectPriority('Urgent')">
                    <i class="fa-solid fa-bolt"></i> Urgent
                  </button>
                </div>
              </div>

              <div>
                <label class="field-label" style="margin-bottom:8px;">Status</label>
                <div class="seg-wrap" role="group" aria-label="Status">
                  <button type="button" class="seg-btn active-open"    id="status-Open"        onclick="selectStatus('Open')">
                    <i class="fa-solid fa-circle-dot"></i> Open
                  </button>
                  <button type="button" class="seg-btn"                id="status-In Progress"  onclick="selectStatus('In Progress')">
                    <i class="fa-solid fa-spinner"></i> In Progress
                  </button>
                  <button type="button" class="seg-btn"                id="status-Closed"       onclick="selectStatus('Closed')">
                    <i class="fa-solid fa-circle-check"></i> Closed
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- ③  Scheduling ───────────────────────────────── -->
          <div class="form-section" id="sec-3">
            <div class="section-hd">
              <div class="section-hd-left">
                <div class="section-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <span class="section-title">Scheduling</span>
              </div>
              <span class="section-step-badge" id="step-3-badge">
                <i class="fa-regular fa-circle"></i> Step 3 of 4
              </span>
            </div>

            <div class="grid-2">
              <div class="field-wrap">
                <label class="field-label" for="request_date">
                  Request date <span class="req" title="Required"></span>
                </label>
                <input type="date" id="request_date" class="field-input"
                       value="2026-06-23" onchange="recalcCompletion()">
              </div>

              <div class="field-wrap">
                <label class="field-label">Assigned staff</label>
                <div class="staff-row">
                  <div class="staff-avatar">YA</div>
                  <input type="text" class="field-input" value="Yonas Alemu" readonly>
                </div>
              </div>
            </div>
          </div>

          <!-- ④  Problem description ──────────────────────── -->
          <div class="form-section" id="sec-4">
            <div class="section-hd">
              <div class="section-hd-left">
                <div class="section-icon"><i class="fa-solid fa-file-lines"></i></div>
                <span class="section-title">Problem Description</span>
              </div>
              <span class="section-step-badge" id="step-4-badge">
                <i class="fa-regular fa-circle"></i> Step 4 of 4
              </span>
            </div>

            <label class="field-label" for="description">
              Describe the issue <span class="req" title="Required"></span>
            </label>
            <textarea id="description" class="field-textarea"
              placeholder="Describe the customer issue, tractor problem, service request, or complaint in detail…"
              oninput="updateCharCount()"></textarea>
            <div class="char-counter"><span id="char-count">0</span> characters</div>
          </div>

          <!-- Footer / actions  (standard §6) -->
          <div class="form-footer">
            <div class="completion-meter">
              <div class="completion-label">
                <span id="completion-text">1 of 5 required fields complete</span>
              </div>
              <div class="meter-track">
                <div class="meter-fill" id="completion-fill" style="width:20%"></div>
              </div>
            </div>
            <div class="footer-btns">
                <button type="submit" class="rounded-pill btn-primary">
                    Save case
                </button>
            </div>
          </div>
        </div>
      </form>

      <!-- ══ Activity Feed ═════════════════════════════════ -->
      <div class="activity-card">
        <div class="activity-card-hd">
          <div class="activity-card-hd-left">
            <div class="section-icon"><i class="fa-solid fa-timeline"></i></div>
            <h3>Activity</h3>
          </div>
        </div>

        <div class="feed-filter-bar">
          <button class="feed-pill active" onclick="filterFeed('all',this)">All</button>
          <button class="feed-pill" onclick="filterFeed('comment',this)">Comments</button>
          <button class="feed-pill" onclick="filterFeed('status',this)">Status Changes</button>
          <button class="feed-pill" onclick="filterFeed('system',this)">System</button>
        </div>

        <div class="feed-body" id="asc-feed"></div>

        <div class="activity-footer">
          <div class="staff-avatar" style="width:28px;height:28px;font-size:10px;flex-shrink:0;">YA</div>
          <input type="text" id="asc-note-input" class="note-input" placeholder="Add a note or comment…">
          <button type="button" class="btn-primary" style="padding:8px 15px; font-size:12.5px;"
                  onclick="ascAddNote()">
            <i class="fa-solid fa-paper-plane"></i> Send
          </button>
        </div>
      </div>

    </div><!-- /left col -->

    <!-- ══ Sidebar ════════════════════════════════════════ -->
    <div class="right-col">

      <!-- Customer snapshot  (standard §7 card) -->
      <div class="snap-card">
        <div class="snap-card-hd">
          <i class="fa-solid fa-id-badge"></i>
          <span>Customer</span>
        </div>
        <div class="snap-card-body" id="customer-snapshot">
          <div class="snap-empty">
            <i class="fa-solid fa-circle-user"></i>
            <p>Select a customer to see their contact and account details here.</p>
          </div>
        </div>
      </div>

      <!-- Vehicle snapshot -->
      <div class="snap-card">
        <div class="snap-card-hd">
          <i class="fa-solid fa-tractor"></i>
          <span>Vehicle</span>
        </div>
        <div class="snap-card-body" id="vehicle-snapshot">
          <div class="snap-empty">
            <i class="fa-solid fa-tractor"></i>
            <p>Select a tractor to see its chassis, engine, and condition here.</p>
          </div>
        </div>
      </div>

    </div><!-- /sidebar -->

  </div><!-- /content-grid -->


<script>
/* ════════════════════════════════════════════
   REQUEST TYPE
   ════════════════════════════════════════════ */
function selectType(val) {
  document.querySelectorAll('[id^="type-"]').forEach(function(b) {
    b.classList.remove('active-type', 'seg-invalid');
  });
  var btn = document.getElementById('type-' + val);
  if (btn) btn.classList.add('active-type');
  document.getElementById('input_request_type').value = val;

  recalcCompletion();
}

/* ════════════════════════════════════════════
   PRIORITY
   ════════════════════════════════════════════ */
var PRIO_CLS  = { Low:'active-low', Medium:'active-medium', High:'active-high', Urgent:'active-urgent' };

function selectPriority(val) {
  document.querySelectorAll('[id^="prio-"]').forEach(function(b) {
    Object.values(PRIO_CLS).forEach(function(c) { b.classList.remove(c); });
  });
  var btn = document.getElementById('prio-' + val);
  if (btn) btn.classList.add(PRIO_CLS[val]);
  document.getElementById('input_priority').value = val;
}

/* ════════════════════════════════════════════
   STATUS
   ════════════════════════════════════════════ */
var STAT_CLS  = { Open:'active-open', 'In Progress':'active-progress', Closed:'active-closed' };

function selectStatus(val) {
  document.querySelectorAll('[id^="status-"]').forEach(function(b) {
    Object.values(STAT_CLS).forEach(function(c) { b.classList.remove(c); });
  });
  var id = 'status-' + val;
  var btn = document.getElementById(id);
  if (btn) btn.classList.add(STAT_CLS[val]);
  document.getElementById('input_status').value = val;
}

/* ════════════════════════════════════════════
   CHAR COUNTER
   ════════════════════════════════════════════ */
function updateCharCount() {
  document.getElementById('char-count').textContent =
    document.getElementById('description').value.length;
  recalcCompletion();
}

/* ════════════════════════════════════════════
   COMPLETION METER + SECTION ACCENT (signature)
   ════════════════════════════════════════════ */
function recalcCompletion() {
  var c1 = document.getElementById('customer_id').value;
  var c2 = document.getElementById('vehicle_id').value;
  var c3 = document.getElementById('input_request_type').value;
  var c4 = document.getElementById('request_date').value;
  var c5 = document.getElementById('description').value.trim();

  var fields = [c1, c2, c3, c4, c5];
  var done   = fields.filter(function(v) { return v && v.length > 0; }).length;
  var total  = fields.length;

  document.getElementById('completion-text').textContent =
    done + ' of ' + total + ' required fields complete';
  document.getElementById('completion-fill').style.width =
    Math.round((done / total) * 100) + '%';

  /* Section left-accent states */
  setSectionState('sec-1', 'step-1-badge',
    (c1 || c2), (c1 && c2));
  setSectionState('sec-2', 'step-2-badge',
    c3, c3);
  setSectionState('sec-3', 'step-3-badge',
    c4, c4);
  setSectionState('sec-4', 'step-4-badge',
    c5.length > 0, c5.length >= 20);
}

function setSectionState(secId, badgeId, isActive, isDone) {
  var sec   = document.getElementById(secId);
  var badge = document.getElementById(badgeId);
  if (!sec || !badge) return;

  sec.classList.remove('sec-active', 'sec-done');
  if (isDone) {
    sec.classList.add('sec-done');
    badge.innerHTML = '<i class="fa-solid fa-circle-check"></i> Complete';
  } else if (isActive) {
    sec.classList.add('sec-active');
    badge.innerHTML = badge.innerHTML; /* keep step text */
  }
}

/* ════════════════════════════════════════════
   VALIDATION ON SUBMIT
   ════════════════════════════════════════════ */
document.getElementById('asc-form').addEventListener('submit', function(e) {
  e.preventDefault();
  if (!document.getElementById('input_request_type').value) {
    document.querySelectorAll('[id^="type-"]').forEach(function(b) {
      b.classList.add('seg-invalid');
    });
    setTimeout(function() {
      document.querySelectorAll('[id^="type-"]').forEach(function(b) {
        b.classList.remove('seg-invalid');
      });
    }, 700);
    document.getElementById('type-Warranty').focus();
    return;
  }
  alert('Case saved successfully.');
});

/* ════════════════════════════════════════════
   SIDEBAR SNAPSHOTS
   ════════════════════════════════════════════ */
function renderCustomerSnapshot() {
  var sel    = document.getElementById('customer_id');
  var target = document.getElementById('customer-snapshot');
  var opt    = sel.options[sel.selectedIndex];

  if (!opt || !opt.value) {
    target.innerHTML =
      '<div class="snap-empty"><i class="fa-solid fa-circle-user"></i>'
      + '<p>Select a customer to see their contact and account details here.</p></div>';
    return;
  }

  var title  = opt.getAttribute('data-title')  || opt.textContent.trim();
  var phone  = opt.getAttribute('data-phone')  || '—';
  var contact_person = opt.getAttribute('data-contact_person') || '—';
  var place  = opt.getAttribute('data-place')  || '—';

  target.innerHTML =
    '<div class="snap-name">' + title + '</div>'
    + '<div class="kv-row"><span class="kv-label">Phone</span><span class="kv-value kv-mono">' + phone + '</span></div>'
    + '<div class="kv-row"><span class="kv-label">Place</span><span class="kv-value">' + place + '</span></div>'
    + '<div class="kv-row"><span class="kv-label">Contact Person</span><span class="kv-value">' + contact_person + '</span></div>';
}

function renderVehicleSnapshot() {
    var sel    = document.getElementById('vehicle_id');
    var target = document.getElementById('vehicle-snapshot');
    var opt    = sel ? sel.options[sel.selectedIndex] : null;

    if (!opt || !opt.value) {
        target.innerHTML =
            '<div class="snap-empty"><i class="fa-solid fa-tractor"></i>'
            + '<p>Select a vehicle to see its plate, chassis, engine and condition here.</p></div>';
        return;
    }

    var make    = opt.getAttribute('data-make')    || '';
    var model   = opt.getAttribute('data-model')   || '';
    var year    = opt.getAttribute('data-year')    || '';
    var plate   = opt.getAttribute('data-plate')   || '—';
    var chassis = opt.getAttribute('data-chassis') || '—';
    var engine  = opt.getAttribute('data-engine')  || '—';
    var vtype   = opt.getAttribute('data-vtype')   || '';
    var vstatus = opt.getAttribute('data-vstatus') || '';

    var chipMap = { active:'chip-active', sold:'chip-sold', in_repair:'chip-repair', retired:'chip-retired' };
    var chipCls  = chipMap[vstatus] || 'chip-sold';
    var chipLbl  = vstatus ? vstatus.replace('_', ' ') : '—';
    var chipHtml = vstatus
        ? '<span class="chip ' + chipCls + '">' + chipLbl + '</span>'
        : '—';

    var heading = [make, model, year].filter(Boolean).join(' ');

    target.innerHTML =
        '<div class="snap-name">' + heading + '</div>'
        + '<div class="kv-row"><span class="kv-label">Plate</span><span class="kv-value kv-mono">'   + plate   + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Chassis</span><span class="kv-value kv-mono">' + chassis + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Engine</span><span class="kv-value kv-mono">'  + engine  + '</span></div>'
        + (vtype ? '<div class="kv-row"><span class="kv-label">Type</span><span class="kv-value">'   + vtype   + '</span></div>' : '')
        + '<div class="kv-row"><span class="kv-label">Status</span><span class="kv-value">'          + chipHtml + '</span></div>';
}

/* ════════════════════════════════════════════
   ACTIVITY FEED
   ════════════════════════════════════════════ */
var ascEvents = [
  { type:'system',  dot:'d-blue',   icon:'fa-circle-plus',   actor:'System',       action:'case created',             tag:null,                              time:'Today, 09:14 AM', detail:null, date:'Today' },
  { type:'system',  dot:'d-blue',   icon:'fa-user-check',    actor:'System',       action:'assigned to',              tag:{l:'Yonas Alemu', c:'fb-blue'},    time:'Today, 09:14 AM', detail:null, date:'Today' },
  { type:'status',  dot:'d-amber',  icon:'fa-sliders',       actor:'Yonas Alemu',  action:'changed priority to',      tag:{l:'High', c:'fb-red'},            time:'Today, 09:22 AM', detail:null, date:'Today' },
  { type:'comment', dot:'d-gray',   icon:'fa-comment',       actor:'Yonas Alemu',  action:'added a comment',          tag:null,                              time:'Today, 09:35 AM', detail:'Customer called — confirming tractor model and chassis number. Will send technician for initial inspection by end of day.', date:'Today' },
  { type:'status',  dot:'d-amber',  icon:'fa-spinner',       actor:'Sara Tesfaye', action:'changed status to',        tag:{l:'In Progress', c:'fb-amber'},   time:'Today, 10:08 AM', detail:null, date:'Today' },
  { type:'comment', dot:'d-purple', icon:'fa-file-lines',    actor:'Sara Tesfaye', action:'attached a service note',  tag:null,                              time:'Today, 10:20 AM', detail:'Initial inspection complete. Hydraulic seal appears worn — replacement part ordered from regional warehouse (ETA 2–3 days).', date:'Today' },
  { type:'comment', dot:'d-gray',   icon:'fa-comment',       actor:'Dawit Bekele', action:'added a comment',          tag:null,                              time:'Yesterday, 3:45 PM', detail:'Checked warranty status — unit is within the 24-month coverage window. Parts replacement is covered under warranty terms.', date:'Yesterday' },
  { type:'status',  dot:'d-green',  icon:'fa-circle-check',  actor:'Sara Tesfaye', action:'changed status to',        tag:{l:'Closed', c:'fb-green'},        time:'Yesterday, 4:10 PM', detail:null, date:'Yesterday' }
];

var currentFilter = 'all';

function filterFeed(f, btn) {
  currentFilter = f;
  document.querySelectorAll('.feed-pill').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
  renderFeed();
}

function renderFeed() {
  var feed = document.getElementById('asc-feed');
  if (!feed) return;

  var items = currentFilter === 'all'
    ? ascEvents
    : ascEvents.filter(function(e) { return e.type === currentFilter; });

  if (!items.length) {
    feed.innerHTML = '<div class="snap-empty"><i class="fa-regular fa-clock"></i><p>No activity for this filter.</p></div>';
    return;
  }

  var html = '';
  var lastDate = null;

  items.forEach(function(e, i) {
    if (e.date !== lastDate) {
      html += '<div class="feed-divider">'
        + '<div class="feed-divider-line"></div>'
        + '<span>' + e.date + '</span>'
        + '<div class="feed-divider-line"></div></div>';
      lastDate = e.date;
    }

    var tagHtml    = e.tag
      ? '<span class="feed-badge ' + e.tag.c + '">' + e.tag.l + '</span>'
      : '';
    var detailHtml = e.detail
      ? '<div class="feed-detail">' + e.detail + '</div>'
      : '';
    var isLast = i === items.length - 1;

    html += '<div class="feed-item">'
      + (!isLast ? '<div class="feed-line"></div>' : '')
      + '<div class="feed-dot ' + e.dot + '"><i class="fa-solid ' + e.icon + '"></i></div>'
      + '<div class="feed-content">'
      +   '<div class="feed-row">'
      +     '<span class="feed-actor">'  + e.actor  + '</span>'
      +     '<span class="feed-action">' + e.action + '</span>'
      +     tagHtml
      +     '<span class="feed-time">'   + e.time   + '</span>'
      +   '</div>'
      +   detailHtml
      + '</div></div>';
  });

  feed.innerHTML = html;
}

function ascAddNote() {
  var inp = document.getElementById('asc-note-input');
  var val = inp ? inp.value.trim() : '';
  if (!val) return;
  ascEvents.unshift({
    type:'comment', dot:'d-gray', icon:'fa-comment',
    actor:'You', action:'added a comment',
    tag:null, time:'Just now',
    detail:val, date:'Today'
  });
  inp.value = '';
  renderFeed();
}

/* ════════════════════════════════════════════
   INIT
   ════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    renderFeed();
    recalcCompletion();

    // Check if TomSelect is available
    if (typeof TomSelect !== 'undefined') {
        console.log('TomSelect is loaded');

        /* ── Tom Select for Customer ── */
        try {
            new TomSelect('#customer_id', {
                maxOptions:   2000,
                placeholder:  'Search customers…',
                plugins:      ['clear_button'],
                sortField:    [{ field: 'text', direction: 'asc' }],
                searchField:  ['text', 'data-phone'],
                
                render: {
                    option: function(data, escape) {
                        var opt = document.querySelector(
                            '#customer_id option[value="' + escape(data.value) + '"]'
                        );
                        var place   = opt ? opt.getAttribute('data-place')  : '';
                        var phone   = opt ? opt.getAttribute('data-phone')  : '';

                        return '<div class="ts-option-row">'
                            + '<span class="ts-option-name">' + escape(data.text) + '</span>'
                            + '<span class="ts-option-meta">'
                            + (place ? escape(place) + ' &nbsp;·&nbsp; ' : '')
                            + (phone ? escape(phone) : '')
                            + '</span>'
                            + '</div>';
                    }
                },

                onChange: function() {
                    renderCustomerSnapshot();
                    recalcCompletion();
                }
            });
            console.log('Customer TomSelect initialized');
        } catch(e) {
            console.error('Customer TomSelect error:', e);
        }

        /* ── Tom Select for Vehicle ── */
        try {
            new TomSelect('#vehicle_id', {
                maxOptions:   2000,
                placeholder:  'Search vehicles…',
                plugins:      ['clear_button'],
                sortField:    [{ field: 'text', direction: 'asc' }],
                searchField:  ['text', 'data-make', 'data-model', 'data-plate', 'data-chassis'],
                
                render: {
                    option: function(data, escape) {
                        var opt = document.querySelector(
                            '#vehicle_id option[value="' + escape(data.value) + '"]'
                        );
                        var make    = opt ? opt.getAttribute('data-make') : '';
                        var model   = opt ? opt.getAttribute('data-model') : '';
                        var plate   = opt ? opt.getAttribute('data-plate') : '';
                        var chassis = opt ? opt.getAttribute('data-chassis') : '';
                        var vstatus = opt ? opt.getAttribute('data-vstatus') : '';
                        var year    = opt ? opt.getAttribute('data-year') : '';
                        
                        var chipMap = {
                            'active': 'ts-chip-active',
                            'sold': 'ts-chip-sold',
                            'in_repair': 'ts-chip-in_repair',
                            'retired': 'ts-chip-retired'
                        };
                        var chipCls = chipMap[vstatus] || 'ts-chip-sold';
                        var chipLbl = vstatus ? vstatus.replace('_', ' ') : '';

                        var displayText = escape(data.text);

                        return '<div class="ts-option-row">'
                            + '<span class="ts-option-name">' + displayText + '</span>'
                            + '<span class="ts-option-meta">'
                            + (year ? escape(year) + ' &nbsp;·&nbsp; ' : '')
                            + (plate ? escape(plate) + ' &nbsp;·&nbsp; ' : '')
                            + (chipLbl ? '<span class="ts-chip ' + chipCls + '">' + chipLbl + '</span>' : '')
                            + '</span>'
                            + '</div>';
                    }
                },

                onChange: function() {
                    renderVehicleSnapshot();
                    recalcCompletion();
                }
            });
            console.log('Vehicle TomSelect initialized');
        } catch(e) {
            console.error('Vehicle TomSelect error:', e);
        }
    } else {
        console.error('TomSelect library not loaded!');
    }
});

</script>
<?php $this->endSection() ?>