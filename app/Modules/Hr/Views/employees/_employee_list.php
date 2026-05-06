<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div class="modal fade show" id="modal" style="display:block; padding-top: 50px;" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered border-0" style="max-width: 520px;">
        <div class="modal-content em-modal shadow-sm border-0">

            <form method="post" action="<?= $adminLink .'download-employee-list' ?>" id="download-form">

                <!-- HEADER -->
                <div class="em-header border-0">
                    <div class="em-header-icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 1v10M5 8l4 4 4-4M2 15h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="em-title"><?= lang('Hr.exportEmplyeeList') ?></h4>
                        <p class="em-subtitle"><?= lang('Hr.selectDes') ?></p>
                    </div>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" 
                        onclick="closeModal()"></button>
                </div>

                <!-- BODY -->
                <div class="em-body">

                    <!-- Default columns -->
                    <div class="em-section-label"><?= lang('Hr.defaultCol') ?></div>
                    <div class="em-checkbox-grid" id="default-columns">
                        <?php foreach ($columnOptions as $key => $label): ?>
                            <?php if (in_array($key, $defaultColumns)): ?>
                            <label class="em-check-item">
                                <input class="em-check-input" type="checkbox" id="col_<?= esc($key) ?>" checked onchange="updateCount()">
                                <span class="em-check-box"></span>
                                <span class="em-check-label"><?= esc($label) ?></span>
                            </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <div class="em-divider"></div>

                    <!-- Add more columns -->
                    <div class="em-section-label"><?= lang('Hr.addMoreColumns') ?></div>
                    <div class="em-add-row">
                        <select id="add-column-select" class="em-select tom-select-column">
                            <option value=""><?= lang('Hr.chooseColumn') ?></option>
                            <?php foreach ($columnOptions as $key => $label): ?>
                                <?php if (!in_array($key, $defaultColumns)): ?>
                                    <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" onclick="addColumn()" class="em-add-btn">
                            <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><path d="M6.5 1v11M1 6.5h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            <?= lang('Hr.add') ?>
                        </button>
                    </div>

                    <!-- Added column pills -->
                    <div id="added-columns" class="em-pills"></div>

                    <!-- Status filter -->
                    <div id="status-filter-section" class="em-status-filter d-none">
                        <div class="em-divider"></div>
                        <div class="em-section-label"><?= lang('Hr.filterByEmploymentStatus') ?></div>
                        <select name="status_filter" class="em-select">
                            <option value=""><?= lang('Hr.allStatuses') ?></option>
                            <option value="active"><?= lang('Hr.active') ?></option>
                            <option value="pending"><?= lang('Hr.pending') ?></option>
                            <option value="probation"><?= lang('Hr.probation') ?></option>
                            <option value="terminated"><?= lang('Hr.terminated') ?></option>
                            <option value="suspended"><?= lang('Hr.suspended') ?></option>
                        </select>
                    </div>

                    <!-- Info note -->
                    <div class="em-note">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;margin-top:1px"><circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.1"/><path d="M7 6.5v3.5M7 4.5v.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                        The downloaded Excel will contain only the selected columns.
                    </div>
                </div>

                <!-- FOOTER -->
                <div class="em-footer border-0">
                    <span id="col-count-label" class="em-col-count"><?= lang('Hr.columnsSelected', [0]) ?></span>
                    <div class="em-footer-actions">
                        
                        <button type="submit" id="download-btn" class="em-btn-download rounded-pill">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M7 1v8M4 6l3 3 3-3M2 11h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <?= lang('Hr.download') ?>
                            <span id="import-spinner" class="spinner-border spinner-border-sm ms-1 d-none"></span>
                        </button>
                        <button type="button" class="em-btn-cancel rounded-pill" onclick="closeModal()">
                            <?= lang('Hr.cancel') ?>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- ============================================================  STYLES  -->
<style>
/* --- Reset / base --- */
.em-modal {
    border-radius: 16px;
    overflow: hidden;
    background: #ffffff;
}

/* --- Header --- */
.em-header {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 20px 20px 16px;
    border-bottom: 1px solid #f0f0f0;
    position: relative;
}
.em-header-icon {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eff6ff;
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1px;
}
.em-title {
    font-size: 15px;
    font-weight: 600;
    color: #111827;
    margin: 0 0 2px;
    line-height: 1.3;
}
.em-subtitle {
    font-size: 12.5px;
    color: #6b7280;
    margin: 0;
    line-height: 1.4;
}
.em-close {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: none;
    background: #f3f4f6;
    color: #6b7280;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
}
.em-close:hover { background: #e5e7eb; color: #111827; }

/* --- Body --- */
.em-body {
    padding: 20px;
    max-height: 420px;
    overflow-y: auto;
}

/* --- Section label --- */
.em-section-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 10px;
}

/* --- Checkbox grid --- */
.em-checkbox-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4px 12px;
}
.em-check-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.12s;
}
.em-check-item:hover { background: #f9fafb; }
.em-check-input { display: none; }
.em-check-box {
    flex-shrink: 0;
    width: 16px;
    height: 16px;
    border: 1.5px solid #d1d5db;
    border-radius: 4px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s;
    position: relative;
}
.em-check-input:checked + .em-check-box {
    background: #2563eb;
    border-color: #2563eb;
}
.em-check-input:checked + .em-check-box::after {
    content: '';
    display: block;
    width: 9px;
    height: 5px;
    border-left: 1.8px solid #fff;
    border-bottom: 1.8px solid #fff;
    transform: rotate(-45deg) translate(1px, -1px);
}
.em-check-label {
    font-size: 13.5px;
    color: #374151;
    user-select: none;
}

/* --- Divider --- */
.em-divider {
    height: 1px;
    background: #f0f0f0;
    margin: 16px 0;
}

/* --- Add row --- */
.em-add-row {
    display: flex;
    gap: 8px;
}
.em-select {
    flex: 1;
    font-size: 13.5px;
    padding: 9px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #fff;
    color: #374151;
    outline: none;
    transition: border-color 0.15s;
    appearance: auto;
}
.em-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
.em-status-filter .em-select { width: 100%; }

.em-add-btn {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 9px 16px;
    font-size: 13.5px;
    font-weight: 500;
    background: #eff6ff;
    color: #2563eb;
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
    white-space: nowrap;
}
.em-add-btn:hover { background: #dbeafe; border-color: #93c5fd; }

/* --- Pills --- */
.em-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 10px;
    min-height: 2px;
}
.em-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px 4px 11px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    font-size: 12.5px;
    color: #1d4ed8;
    font-weight: 500;
}
.em-pill-remove {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #bfdbfe;
    color: #1d4ed8;
    cursor: pointer;
    font-size: 11px;
    line-height: 1;
    transition: background 0.15s;
    border: none;
    padding: 0;
}
.em-pill-remove:hover { background: #93c5fd; }

/* --- Status filter --- */
.em-status-filter { }

/* --- Info note --- */
.em-note {
    margin-top: 16px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 10px 12px;
    background: #f9fafb;
    border-radius: 8px;
    font-size: 12px;
    color: #6b7280;
    line-height: 1.5;
}

/* --- Footer --- */
.em-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-top: 1px solid #f0f0f0;
    gap: 12px;
}
.em-col-count {
    font-size: 12.5px;
    color: #9ca3af;
}
.em-footer-actions {
    display: flex;
    gap: 8px;
}
.em-btn-cancel {
    padding: 8px 18px;
    font-size: 13.5px;
    font-weight: 500;
    background: #fff;
    color: #6b7280;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
}
.em-btn-cancel:hover { background: #f9fafb; border-color: #d1d5db; }
.em-btn-download {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 8px 20px;
    font-size: 13.5px;
    font-weight: 600;
    background: #1d4ed8;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
}
.ts-dropdown {
    z-index: 1060 !important;
    max-height: 130px !important;
    overflow-y: auto !important;
}

.ts-dropdown .ts-dropdown-content {
    max-height: 120px !important;
    overflow-y: auto !important;
    scrollbar-width: thin;
}

/* Prevent modal body from creating second scrollbar */
.em-body {
    overflow-y: visible !important;
}

/* Optional: nicer scrollbar look */
.ts-dropdown::-webkit-scrollbar,
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar {
    width: 6px;
}
.ts-dropdown::-webkit-scrollbar-thumb,
.ts-dropdown .ts-dropdown-content::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 6px;
}

/* Make sure the modal body doesn't clip the dropdown */
.em-body {
    overflow-y: visible !important;     /* Allows dropdown to overflow cleanly */
}
.em-btn-download:hover { background: #1e40af; }
.em-btn-download:active { transform: scale(0.98); }

/* --- Scrollbar (body) --- */
.em-body::-webkit-scrollbar { width: 4px; }
.em-body::-webkit-scrollbar-track { background: transparent; }
.em-body::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
</style>


<!-- ============================================================  SCRIPT  -->
<script>
// Tom Select
let columnTS = null;

let selectedColumns = <?= json_encode($defaultColumns) ?>;
const columnLabels  = <?= json_encode($columnOptions)  ?>;
const defaultKeys   = <?= json_encode($defaultColumns) ?>;

function updateCount() {
    const checkedDefaults = document.querySelectorAll('#default-columns .em-check-input:checked').length;
    const extra = selectedColumns.filter(k => !defaultKeys.includes(k)).length;
    const total = checkedDefaults + extra;
    document.getElementById('col-count-label').textContent = total + ' column' + (total === 1 ? '' : 's') + ' selected';
}

function renderAddedColumns() {
    const container = document.getElementById('added-columns');
    container.innerHTML = '';

    selectedColumns.forEach(key => {
        if (defaultKeys.includes(key)) return;
        const pill = document.createElement('div');
        pill.className = 'em-pill';
        pill.innerHTML = (columnLabels[key] || key) +
            `<button type="button" class="em-pill-remove" onclick="removeColumn('${key}')" aria-label="Remove">×</button>`;
        container.appendChild(pill);
    });

    const hasStatus = selectedColumns.includes('employment_status');
    document.getElementById('status-filter-section').classList.toggle('d-none', !hasStatus);
    updateCount();
}

function addColumn() {
    if (!columnTS) return;
    const key = columnTS.getValue();
    if (!key || selectedColumns.includes(key)) return;
    selectedColumns.push(key);
    renderAddedColumns();
    columnTS.clear();
}

function removeColumn(key) {
    selectedColumns = selectedColumns.filter(k => k !== key);
    renderAddedColumns();
}

// ←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←
// NEW: Disable button + show loading on download
document.getElementById('download-form').addEventListener('submit', async function (e) {
    e.preventDefault();   // ← VERY IMPORTANT

    const btn     = document.getElementById('download-btn');
    const spinner = document.getElementById('import-spinner');

    // Disable button + show spinner
    btn.disabled = true;
    btn.style.opacity = '0.7';
    spinner.classList.remove('d-none');

    // Inject hidden columns (your existing code)
    document.querySelectorAll('input[name="columns[]"][type="hidden"]').forEach(el => el.remove());

    document.querySelectorAll('#default-columns .em-check-input:checked').forEach(cb => {
        const id = cb.id.replace('col_', '');
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'columns[]';
        hidden.value = id;
        this.appendChild(hidden);
    });

    selectedColumns.filter(k => !defaultKeys.includes(k)).forEach(key => {
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'columns[]';
        hidden.value = key;
        this.appendChild(hidden);
    });

    try {
        const formData = new FormData(this);

        const response = await fetch(this.action, {
            method: 'POST',
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Server error');
        }

        // Get the Excel file as blob
        const blob = await response.blob();

        // Create temporary download link
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;

        // Get the real filename from the header sent by PHP
        const contentDisposition = response.headers.get('Content-Disposition');
        let filename = 'employee_list.xlsx';
        if (contentDisposition) {
            const match = contentDisposition.match(/filename="(.+)"/);
            if (match) filename = match[1];
        }
        a.download = filename;

        document.body.appendChild(a);
        a.click();
        a.remove();
        window.URL.revokeObjectURL(url);

        // SUCCESS → close modal and reset everything
        if (typeof closeModal === 'function') {
            closeModal();
        } else {
            // fallback if closeModal doesn't exist yet
            document.getElementById('modal').style.display = 'none';
            document.getElementById('modal-backdrop').style.display = 'none';
        }

    } catch (err) {
        console.error(err);
        alert('Download failed. Please try again.');
        
        // Re-enable button on error
        btn.disabled = false;
        btn.style.opacity = '1';
        spinner.classList.add('d-none');
    }
});


// ←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←←

function initTomSelect() {
    const selectEl = document.getElementById('add-column-select');
    if (selectEl && !selectEl.tomselect) {
        columnTS = new TomSelect(selectEl, {
            controlClass: 'ts-control form-control em-select',
            copyClassesToDropdown: false,
            dropdownClass: 'ts-dropdown',
            optionClass: 'ts-option',
            plugins: ['clear_button'],
            maxOptions: 50,
            searchField: ['text'],
            sortField: [{field: 'text', direction: 'asc'}],
            placeholder: 'Choose a column…',
            create: false
        });
    }
}

renderAddedColumns();
initTomSelect();
</script>