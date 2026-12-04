<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div class="modal fade show" id="modal" style="display:block;" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-bottom-0">
                <h5 class="modal-title" id="modalLabel"><?= lang('Hr.add') ?></h5>
                <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" 
                        data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 pb-4">
                <div id="modal-response"></div>

                <form 
                    hx-post="<?= $adminLink .'/addNewBalance' .'/'. esc($employee->hash_id) ?>"
                    hx-target="#modal-response"
                    hx-swap="innerHTML"
                    hx-disabled-elt="#submitBtn"
                    hx-indicator="#loading-spinner"> 
                    
                    <?= csrf_field() ?>

                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white mb-2 p-3">
                            <i class="fas fa-plus fa-2x"></i>
                        </div>
                        <h6 class="mb-0"><?= lang('Hr.annualLeave') ?></h6>
                    </div>

                    <div class="card mb-4 border-0 bg-light rounded-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 text-secondary"><i class="bi bi-calendar-check me-2"></i><?= lang('Hr.yearlyBreakdown') ?></h6>
                                <button type="button" class="btn btn-sm btn-outline-success rounded-pill" onclick="addYearRow()">
                                    <i class="fas fa-plus me-1"></i> <?= lang('Hr.addYear') ?>
                                </button>
                            </div>
                            
                            <div id="yearly-breakdown-container"></div>
                        </div>
                    </div>

                    <div class="form-floating mb-1">
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Amount (Days)" min="0" step="0.5" required>
                        <label for="amount"><?= lang('Hr.amountDays') ?> </label>
                    </div>
                    
                    <div id="balance-warning" class="text-danger small mb-3 d-none ms-2">
                        <i class="fas fa-exclamation-triangle me-1"></i> Warning: The total amount does not match the sum of the yearly balances.
                    </div>
                    
                    <div class="col-md-12 mt-3">
                        <label for="data_date"><?= lang('Hr.hireDate') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-calendar-event fs-5 text-secondary me-3"></i>
                            
                            <?php
                                $dataDate = old('data_date', $employee->hire_date ?? '');
                                [$y, $m, $d] = $dataDate ? explode('-', $dataDate) : ['', '', ''];
                                $currentYear = date('Y');
                                $months = [
                                    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
                                    7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
                                ];
                            ?>

                            <div class="d-flex gap-2 w-100">
                                <select id="data_day" class="form-select border-0 shadow-none flex-fill" onchange="updateDataDate()">
                                    <option value="" disabled <?= empty($d) ? 'selected' : '' ?>><?= lang('Hr.day') ?></option>
                                    <?php for($i=1; $i<=31; $i++): ?>
                                        <option value="<?= $i ?>" <?= (int)$d === $i ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>

                                <select id="data_month" class="form-select border-0 shadow-none flex-fill" onchange="updateDataDate()">
                                    <option value="" disabled <?= empty($m) ? 'selected' : '' ?>><?= lang('Hr.month') ?></option>
                                    <?php foreach($months as $num => $name): ?>
                                        <option value="<?= $num ?>" <?= (int)$m === $num ? 'selected' : '' ?>><?= $name ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <select id="data_year" class="form-select border-0 shadow-none flex-fill" onchange="updateDataDate()">
                                    <option value="" disabled <?= empty($y) ? 'selected' : '' ?>><?= lang('Hr.year') ?></option>
                                    <?php for($yr=$currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                        <option value="<?= $yr ?>" <?= (int)$y === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" id="data_date" name="data_date" value="<?= esc($dataDate) ?>">
                    </div>

                    <div class="form-floating mb-3 mt-4">
                        <textarea class="form-control" placeholder="Reason for Adjustment" id="reason" name="reason" style="height: 100px"></textarea>
                        <label for="reason"><?= lang('Hr.reasonForAdjustmentOptional') ?></label>
                    </div>

                    <div class="modal-footer border-0">
                        <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill border-0">
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm ms-2" role="status"></span>
                            <?= lang('Hr.add') ?> 
                        </button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Departments.cancel') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ================== Yearly Balance Logic ==================
let manualTotalOverride = false;
const currentYear = new Date().getFullYear();

// Track if the user manually types into the total field
document.getElementById('amount').addEventListener('input', function() {
    manualTotalOverride = true; 
    validateBalances();
});

function addYearRow() {
    const container = document.getElementById('yearly-breakdown-container');
    const rowId = 'row-' + Date.now();
    
    const rowHtml = `
        <div class="row g-2 mb-2 align-items-center yearly-row flex-nowrap" id="${rowId}">
            <div class="col-5">
                <input type="number" class="form-control form-control-sm" name="breakdown_year[]" placeholder="Year (e.g. ${currentYear})" min="2000" max="2099" required>
            </div>
            <div class="col-5">
                <input type="number" class="form-control form-control-sm yearly-amount-input" name="breakdown_amount[]"  step="0.5" min="0" oninput="handleYearlyInputChange()" required>
            </div>
            <div class="col-2 text-end">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="removeYearRow('${rowId}')" title="Remove">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', rowHtml);
    validateBalances();
}

function removeYearRow(rowId) {
    document.getElementById(rowId).remove();
    validateBalances();
}

function handleYearlyInputChange() {
    // If they change a yearly amount, we reset the override flag so it auto-calculates again
    manualTotalOverride = false;
    validateBalances();
}

function validateBalances() {
    const totalInput = document.getElementById('amount');
    const warningMsg = document.getElementById('balance-warning');
    const yearlyInputs = document.querySelectorAll('.yearly-amount-input');
    
    let sum = 0;
    let hasYearlyData = false;

    // Calculate sum of all yearly breakdown rows
    yearlyInputs.forEach(input => {
        if (input.value !== '') {
            hasYearlyData = true;
            sum += parseFloat(input.value) || 0;
        }
    });

    // Auto-fill total amount if user hasn't manually overridden it
    if (hasYearlyData && !manualTotalOverride) {
        totalInput.value = sum;
    }

    // Compare actual input total with calculated sum
    const currentTotal = parseFloat(totalInput.value) || 0;

    // Show warning if there are breakdown rows AND the sum doesn't match the manually entered total
    if (hasYearlyData && sum !== currentTotal) {
        warningMsg.classList.remove('d-none');
        totalInput.classList.add('is-invalid'); // Adds Bootstrap red border to total field
    } else {
        warningMsg.classList.add('d-none');
        totalInput.classList.remove('is-invalid');
    }
}

// ================== Update hidden date field when selects change ==================
function updateDataDate() {
    const day = document.getElementById('data_day').value;
    const month = document.getElementById('data_month').value;
    const year = document.getElementById('data_year').value;
    const hiddenInput = document.getElementById('data_date');

    if (day && month && year) {
        const monthPadded = month.toString().padStart(2, '0');
        const dayPadded = day.toString().padStart(2, '0');
        hiddenInput.value = `${year}-${monthPadded}-${dayPadded}`;
    } else {
        hiddenInput.value = '';
    }
}

// Call once on load
window.addEventListener('load', () => {
    updateDataDate();
});

// ================== HTMX Hooks for Button/Field states ==================
document.addEventListener("htmx:beforeRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        const responseDiv = document.getElementById("modal-response");
        if (responseDiv) responseDiv.innerHTML = '';
    }
});

document.addEventListener("htmx:afterRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    }
});
</script>