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

                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="Amount (Days)" min="0" step="0.5" required>
                        <label for="amount"><?= lang('Hr.amountDays') ?></label>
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

                    <div class="form-floating mb-3">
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

// Call once on load in case pre-filled values exist
window.addEventListener('load', () => {
    updateDataDate();
});

// ================== Disable fields during request ==================
document.addEventListener("htmx:beforeRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
    }
});

// ================== Re-enable fields after request ==================
document.addEventListener("htmx:afterRequest", function (event) {
    const form = event.target;
    if (form && form.tagName === "FORM") {
        form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
    }
});

// ================== Clear old messages before each request ==================
document.addEventListener("htmx:beforeRequest", function () {
    const responseDiv = document.getElementById("modal-response");
    if (responseDiv) responseDiv.innerHTML = '';
});
</script>