<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= lang('Hr.employeeListPrintable') ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
    
    <!-- NEW: SortableJS for drag-and-drop columns -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
        
        :root { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
        }
        
        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f3f4f6;
        }
        
        .em-section-label {
            font-size: 12px; 
            font-weight: 600; 
            letter-spacing: 0.05em; 
            text-transform: uppercase;
            color: #6c757d; 
            margin-bottom: 12px;
        }

        .em-checkbox-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); 
            gap: 8px 16px;
        }
        
        .em-check-item {
            display: flex; 
            align-items: center; 
            gap: 10px; 
            padding: 8px 12px;
            border-radius: 6px; 
            cursor: pointer; 
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }
        
        .em-check-item:hover { 
            background: #f8f9fa; 
            border-color: #e9ecef;
        }
        
        .em-check-input { display: none; }
        
        .em-check-box {
            flex-shrink: 0; 
            width: 18px; 
            height: 18px; 
            border: 2px solid #cbd5e1;
            border-radius: 4px; 
            background: #fff; 
            display: flex; 
            align-items: center;
            justify-content: center; 
            transition: all 0.15s ease-in-out; 
            position: relative;
        }
        
        .em-check-input:checked + .em-check-box {
            background: #0d6efd; 
            border-color: #0d6efd;
        }
        
        .em-check-input:checked + .em-check-box::after {
            content: ''; 
            display: block; 
            width: 5px; 
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
            margin-bottom: 2px;
        }
        
        .em-check-label { 
            font-size: 14px; 
            color: #334155; 
            user-select: none; 
            font-weight: 500;
        }

        .em-pills {
            display: flex; 
            flex-wrap: wrap; 
            gap: 8px; 
            margin-top: 12px; 
        }
        
        .em-pill {
            display: inline-flex; 
            align-items: center; 
            gap: 8px;
            padding: 6px 12px; 
            border-radius: 20px;
            background: #e0f2fe; 
            font-size: 13px; 
            color: #0369a1; 
            font-weight: 500;
            border: 1px solid #bae6fd;
        }
        
        .em-pill-remove {
            display: flex; 
            align-items: center; 
            justify-content: center;
            width: 18px; 
            height: 18px; 
            border-radius: 50%;
            background: #bae6fd;
            color: #0369a1; 
            cursor: pointer; 
            font-size: 14px; 
            font-weight: bold;
            line-height: 1;
            border: none; 
            padding: 0;
            transition: background 0.2s;
        }
        
        .em-pill-remove:hover { 
            background: #7dd3fc; 
            color: #0c4a6e;
        }

        .print-table th { 
            font-weight: 600; 
            color: #475569;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.03em;
            cursor: grab; /* Indicates draggability */
        }
        
        .print-table th:active {
            cursor: grabbing;
        }

        .print-table th.no-drag {
            cursor: default;
        }
        
        .print-table td {
            font-size: 14px;
            color: #1e293b;
        }

        /* Visual feedback while dragging */
        .sortable-ghost {
            opacity: 0.4;
            background: #c8ebfb !important;
        }

        @media print {
            .no-print { display: none !important; }
            body { 
                background-color: white !important; 
                padding: 0;
                margin: 0;
            }
            .print-table { 
                width: 100%; 
                border-collapse: collapse; 
            }
            .print-table th, .print-table td { 
                border: 1px solid #94a3b8 !important; 
                padding: 8px 12px !important;
            }
            .print-table th {
                background-color: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                cursor: default !important;
            }
        }
    </style>
</head>
<body>
    <div class="">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom py-4 px-4 px-md-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h1 class="h3 mb-1 fw-bold text-dark"><?= lang('Hr.activeEmployeeList') ?></h1>
                </div>
                
                <div class="d-flex align-items-center gap-4">
                    <div class="text-md-end">
                        <small class="text-secondary text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;"><?= lang('Hr.printedOn') ?></small>
                        <p id="current-date" class="header-date fs-5 fw-medium text-dark mb-0"></p>
                    </div>
                    
                    <button onclick="window.print()" class="no-print btn btn-dark d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H3a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z" />
                        </svg>
                        <?= lang('Hr.print') ?>
                    </button>
                    <button onclick="exportExcel()" class="no-print btn btn-success d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm">
                        Export Excel
                    </button>
                </div>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="no-print mb-5 bg-light rounded-4 p-4 border">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h2 class="h5 fw-bold mb-1"><?= lang('Hr.tableConfiguration') ?></h2>
                            <p class="text-muted small mb-0">Select which data points to include in your printed report.</p>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" id="active-only" checked onchange="toggleActiveFilter()">
                        <label class="form-check-label fw-semibold" for="active-only" style="font-size: 15px;">
                            Show only active employees <span class="text-muted small">(including Probation)</span>
                        </label>
                    </div>

                    <div class="em-section-label"><?= lang('Hr.defaultColumns') ?></div>
                    <div class="em-checkbox-grid mb-4" id="default-columns">
                        <?php foreach ($columnOptions as $key => $label): ?>
                            <?php if (in_array($key, $defaultColumns)): ?>
                            <label class="em-check-item">
                                <input class="em-check-input" type="checkbox" id="col_<?= esc($key) ?>" checked onchange="renderTable()">
                                <span class="em-check-box"></span>
                                <span class="em-check-label"><?= esc($label) ?></span>
                            </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <hr class="text-muted opacity-25 mb-4">

                    <div class="row align-items-start">
                        <div class="col-md-6">
                            <div class="em-section-label"><?= lang('Hr.addAdditionalColumns') ?></div>
                            <div class="d-flex gap-2">
                                <div class="flex-grow-1">
                                    <select id="add-column-select" class="form-select" autocomplete="off">
                                        <option value=""><?= lang('Hr.chooseColumn') ?></option>
                                        <?php foreach ($columnOptions as $key => $label): ?>
                                            <?php if (!in_array($key, $defaultColumns)): ?>
                                                <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="button" onclick="addColumn()" class="btn btn-outline-primary d-flex align-items-center gap-2 px-4">
                                    <svg width="14" height="14" viewBox="0 0 13 13" fill="none"><path d="M6.5 1v11M1 6.5h11" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                    <? lang('Hr.add') ?>
                                </button>
                            </div>
                            <div id="added-columns" class="em-pills"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 no-print">
                        <div>
                            <h2 class="h5 fw-bold mb-0"><?= lang('Hr.livePreview') ?></h2>
                            <p class="text-muted small mb-0 mt-1"><i>Tip: You can drag and drop table headers to reorder columns.</i></p>
                        </div>
                        <span id="employee-count" class="badge bg-secondary rounded-pill px-3 py-2 fw-medium"></span>
                    </div>
                    
                    <div class="table-responsive border rounded-3 shadow-sm no-print-border">
                        <table id="employee-table" class="print-table table table-hover table-light table-bordered align-middle mb-0 w-100">
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
        const employees = <?= json_encode($employees) ?>;
        const columnLabels = <?= json_encode($columnOptions) ?>;
        const defaultKeys = <?= json_encode($defaultColumns) ?>;
        const allBenefitNames = <?= json_encode($allBenefitNames ?? []) ?>;

        let extraColumns = [];
        let tomSelectInstance = null;
        let showOnlyActive = true;
        let manualColumnOrder = []; // NEW: Stores the custom column order

        function getSelectedColumns() {
            const checkedDefaults = Array.from(document.querySelectorAll('#default-columns .em-check-input:checked'))
                                        .map(cb => cb.id.replace('col_', ''));
            return [...checkedDefaults, ...extraColumns];
        }

        function getDisplayColumns() {
            let base = getSelectedColumns();
            // Remove the "Benefits" trigger (we expand it)
            base = base.filter(col => col !== 'benefits');

            if (getSelectedColumns().includes('benefits')) {
                // Append every active benefit as its own column
                base = [...base, ...allBenefitNames];
            }

            // NEW: Apply manual ordering if the user has dragged columns
            if (manualColumnOrder.length > 0) {
                base.sort((a, b) => {
                    const indexA = manualColumnOrder.indexOf(a);
                    const indexB = manualColumnOrder.indexOf(b);
                    if (indexA === -1 && indexB === -1) return 0;
                    if (indexA === -1) return 1;  // Push newly added columns to the end
                    if (indexB === -1) return -1; 
                    return indexA - indexB;
                });
            }
            return base;
        }

        function getFilteredEmployees() {
            if (!showOnlyActive) return employees;
            return employees.filter(emp => {
                const status = (emp.employment_status || '').toLowerCase();
                return status === 'active' || status === 'probation';
            });
        }

        function toggleActiveFilter() {
            showOnlyActive = document.getElementById('active-only').checked;
            renderTable();
        }

        function renderAddedColumns() {
            const container = document.getElementById('added-columns');
            container.innerHTML = '';
            extraColumns.forEach(key => {
                const pill = document.createElement('div');
                pill.className = 'em-pill';
                pill.innerHTML = `
                    ${columnLabels[key] || key}
                    <button type="button" class="em-pill-remove" onclick="removeColumn('${key}')" aria-label="Remove">×</button>
                `;
                container.appendChild(pill);
            });
        }

        function addColumn() {
            if (!tomSelectInstance) return;
            const key = tomSelectInstance.getValue();
            if (!key || extraColumns.includes(key)) return;
            extraColumns.push(key);
            renderAddedColumns();
            tomSelectInstance.clear();
            renderTable();
        }

        function removeColumn(key) {
            extraColumns = extraColumns.filter(k => k !== key);
            renderAddedColumns();
            renderTable();
        }

        function renderTable() {
            const displayColumns = getDisplayColumns();           
            const filteredEmployees = getFilteredEmployees();

            const thead = document.createElement('thead');
            const tbody = document.createElement('tbody');
            thead.className = "table-light";

            // Build Header Row. SN column has 'no-drag' class and no data-col attribute
            let headerHTML = `<tr><th class="text-center text-muted no-drag" style="width:60px">SN</th>`;
            displayColumns.forEach(col => {
                headerHTML += `<th data-col="${col}">${columnLabels[col] || col}</th>`;
            });
            headerHTML += `</tr>`;
            thead.innerHTML = headerHTML;

            filteredEmployees.forEach((emp, index) => {
                let rowHTML = `<tr><td class="text-center fw-medium text-secondary">${index + 1}</td>`;

                displayColumns.forEach(col => {
                    let value;

                    if (allBenefitNames.includes(col)) {
                        value = emp.benefit_amounts?.[col] ?? ' - ';
                    } else {
                        value = emp[col] ?? '—';
                    }

                    if (col === 'basic_salary' && !isNaN(parseFloat(value))) {
                        value = parseFloat(value).toLocaleString('en-US', {minimumFractionDigits: 2});
                    } else if (col === 'full_name' || col === 'job_title_display' || col === 'supervisor_name') {
                        value = (value || '').toUpperCase();
                    } else if (col === 'gender') {
                        value = (value || '').charAt(0).toUpperCase() + (value || '').slice(1);
                    }

                    rowHTML += `<td>${value}</td>`;
                });

                rowHTML += `</tr>`;
                tbody.innerHTML += rowHTML;
            });

            const table = document.getElementById('employee-table');
            table.innerHTML = '';
            table.appendChild(thead);
            table.appendChild(tbody);

            // NEW: Initialize SortableJS for column dragging
            const headerRow = table.querySelector('thead tr');
            if (headerRow) {
                new Sortable(headerRow, {
                    animation: 150,
                    draggable: 'th:not(.no-drag)', // Prevent dragging the SN column
                    ghostClass: 'sortable-ghost',
                    onEnd: function (evt) {
                        // Capture the new DOM order and save it
                        manualColumnOrder = Array.from(headerRow.querySelectorAll('th'))
                            .map(th => th.getAttribute('data-col'))
                            .filter(col => col !== null); // Exclude SN column
                        
                        renderTable(); // Re-render to ensure internal logic matches visual order
                    }
                });
            }

            document.getElementById('employee-count').textContent = 
                `${filteredEmployees.length} employees • ${displayColumns.length} columns`;
        }

        function exportExcel() {
            // getDisplayColumns() will automatically respect the dragged order!
            const columns = getDisplayColumns();

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "<?= site_url('admin/hr/employees/export-excel') ?>";

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'columns';
            input.value = JSON.stringify(columns);
            form.appendChild(input);

            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'active_only';
            statusInput.value = document.getElementById('active-only').checked ? 1 : 0;
            form.appendChild(statusInput);

            document.body.appendChild(form);
            form.submit();
        }

        function initTomSelect() {
            const selectEl = document.getElementById('add-column-select');
            tomSelectInstance = new TomSelect(selectEl, {
                copyClassesToDropdown: false,
                maxOptions: 250,
                searchField: ['text'],
                sortField: [{field: 'text', direction: 'asc'}],
                placeholder: 'Choose a column…',
                create: false
            });
        }

        function setCurrentDate() {
            const dateEl = document.getElementById('current-date');
            const now = new Date();
            const options = { weekday: 'short', year: 'numeric', month: 'long', day: 'numeric' };
            dateEl.textContent = now.toLocaleDateString('en-US', options);
        }

        window.onload = function() {
            setCurrentDate();
            initTomSelect();
            renderAddedColumns();
            renderTable();
           
            console.log('%c✅ Active employee print page ready (Columns are now draggable)', 'color: #0d6efd; font-weight: 600');
        };
    </script>
</body>
</html>