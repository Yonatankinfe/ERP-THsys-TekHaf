<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>

<div class="modal fade show" id="modal" style="display:block;" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="approveModalLabel">
                    <i class="bi bi-wallet2 text-primary"></i> <?= lang('Hr.updateBalance') ?>
                </h5>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-pill p-2" 
                        data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 pb-4 pt-3">
                <div id="modal-response"></div>

                <form 
                    hx-post="<?= $adminLink . 'updateLeaveBalance/' . esc($getEmployeeIdByLeaveBalance->hash_id) ?>"
                    hx-target="#modal-response"
                    hx-swap="innerHTML"
                    hx-disabled-elt="#submitBtn"
                    hx-indicator="#loading-spinner"> 
                    
                    <?= csrf_field() ?>
                    <input type="hidden" name="update_yearly_breakdown" value="1">

                    <div class="mb-4 p-3 bg-light rounded-3 border-start border-primary border-4 shadow-sm">
                        <label class="form-label text-muted small fw-bold mb-1 text-uppercase letter-spacing-1"><?= lang('Hr.employeeName') ?></label>
                        <div class="fs-5 text-dark fw-semibold"><?= esc($employeeName) ?></div>
                        <input type="hidden" name="employeeName" value="<?= esc($employeeName) ?>">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label for="currentBalance" class="form-label fw-semibold text-dark"><?= lang('Hr.currentBalance') ?></label>
                            <div class="input-group input-group-lg shadow-sm">
                                <input type="number" class="form-control text-dark fw-bold" id="currentBalance" name="currentBalance" value="<?= esc($employeeCurrentBalance) ?>" step="0.5" required>
                                <span class="input-group-text bg-white text-muted border-start-0"><?= lang('Hr.days') ?></span> 
                            </div>
                            <div id="balance-warning" class="text-danger small mt-2 d-none">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i> Warning: The total balance does not match the sum of the yearly breakdown.
                            </div>
                        </div>
                        <div class="col-md-7">
                            <label for="updateNote" class="form-label fw-semibold text-dark">
                                <?= lang('Hr.note') ?> <span class="text-muted fw-normal small">(Optional)</span>
                            </label>
                            <textarea class="form-control shadow-sm" id="updateNote" name="updateNote" style="height: 48px; resize: none;" placeholder="Reason for update..."><?= esc($employeeNote) ?></textarea>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 mb-4">

                    <div class="card mb-4 border-0 bg-light rounded-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 text-secondary fw-semibold"><i class="bi bi-calendar-check me-2"></i><?= lang('Hr.yearlyBreakdown') ?? 'Yearly Breakdown' ?></h6>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-medium" onclick="addYearRow()">
                                    <i class="bi bi-plus-lg me-1"></i> <?= lang('Hr.addYear') ?? 'Add Year' ?>
                                </button>
                            </div>
                            
                            <div id="yearly-breakdown-container">
                                <?php if (!empty($yearlyBreakdown)): ?>
                                    <?php foreach ($yearlyBreakdown as $index => $entry): ?>
                                    <div class="row g-2 mb-2 align-items-center yearly-row flex-nowrap" id="row-existing-<?= $index ?>">
                                        <div class="col-5">
                                            <input type="number" name="breakdown_year[]" value="<?= esc($entry->year) ?>" 
                                                   class="form-control form-control-sm" placeholder="YYYY" min="2000" max="2100" required>
                                        </div>
                                        <div class="col-5">
                                            <input type="number" name="breakdown_amount[]" value="<?= esc($entry->balance) ?>" 
                                                   class="form-control form-control-sm yearly-amount-input" step="0.5" min="0" oninput="handleYearlyInputChange()" required>
                                        </div>
                                        <div class="col-2 text-end">
                                            <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-breakdown-row" onclick="removeYearRow('row-existing-<?= $index ?>')" title="Remove">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 px-0 pb-0 mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm d-flex align-items-center">
                            <?= lang('Hr.update') ?>
                            <span id="loading-spinner" class="htmx-indicator spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>
                        </button>
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ================== Yearly Balance Logic ==================
const currentYear = new Date().getFullYear();
const totalInput = document.getElementById('currentBalance');

function addYearRow() {
    const container = document.getElementById('yearly-breakdown-container');
    const rowId = 'row-' + Date.now();
    
    const rowHtml = `
        <div class="row g-2 mb-2 align-items-center yearly-row flex-nowrap" id="${rowId}" style="opacity: 0; transition: opacity 0.2s ease-in;">
            <div class="col-5">
                <input type="number" class="form-control form-control-sm" name="breakdown_year[]" placeholder="Year (e.g. ${currentYear})" min="2000" max="2100" required>
            </div>
            <div class="col-5">
                <input type="number" class="form-control form-control-sm yearly-amount-input" name="breakdown_amount[]" placeholder="0.00" step="0.5" min="0" oninput="handleYearlyInputChange()" required>
            </div>
            <div class="col-2 text-end">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-circle" onclick="removeYearRow('${rowId}')" title="Remove">
                    <i class="bi bi-trash3-fill"></i>
                </button>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', rowHtml);
    
    // Add a quick fade-in effect
    setTimeout(() => {
        document.getElementById(rowId).style.opacity = '1';
        // Auto-focus the new year input
        document.getElementById(rowId).querySelector('input[name="breakdown_year[]"]').focus();
    }, 10);

    validateBalances();
}

function removeYearRow(rowId) {
    const row = document.getElementById(rowId);
    if (row) {
        row.style.opacity = '0';
        setTimeout(() => {
            row.remove();
            validateBalances();
        }, 200);
    }
}

function handleYearlyInputChange() {
    validateBalances();
}

function validateBalances() {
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

    // Get current total (user can type anything here - field is NOT readonly)
    const currentTotal = parseFloat(totalInput.value) || 0;

    // Show warning ONLY when there is yearly data AND totals don't match
    // Save is NEVER blocked - user can still submit the form
    if (hasYearlyData && sum !== currentTotal) {
        warningMsg.classList.remove('d-none');
        totalInput.classList.add('is-invalid', 'border-danger'); 
    } else {
        warningMsg.classList.add('d-none');
        totalInput.classList.remove('is-invalid', 'border-danger');
    }
}

// Run validation on load in case there is pre-populated data
window.addEventListener('DOMContentLoaded', () => {
    validateBalances();
});

// ================== HTMX Form State Management ==================
document.addEventListener("htmx:beforeRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
    }
    const responseDiv = document.getElementById("modal-response");
    if (responseDiv) responseDiv.innerHTML = '';
});

document.addEventListener("htmx:afterRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    }
});
</script>