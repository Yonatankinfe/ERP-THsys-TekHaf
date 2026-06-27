<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-dash-circle me-2"></i> <?= lang('Hr.addDeduction') ?>
                </h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div id="alert-container">
                </div>
                
                <form id="deduction-form" autocomplete="off">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="deduction_type_id" class="form-label"><?= lang('Hr.deductionType') ?></label>
                        <select class="form-select" id="deduction_type_id" name="deduction_type_id" required>
                            <option value=""><?= lang('Hr.selectDeductionType') ?></option>
                            <?php if (isset($deductionTypes)): ?>
                                <?php foreach ($deductionTypes as $deductionType): ?>
                                    <option value="<?= $deductionType->id ?>"><?= esc($deductionType->name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <!-- <div class="mb-3">
                        <label for="amount" class="form-label"><?= lang('Hr.amount') ?></label>
                        <input type="number" step="0.01" class="form-control" id="amount" name="amount" required>
                    </div>
                   -->
                    <div class="mb-3">
                        <label for="deduction_effective_date" class="form-label"><?= lang('Hr.effectiveDate') ?></label>
                        <input type="text" class="form-control flatpickr-input" id="deduction_effective_date" name="effective_date" placeholder="<?= lang('Hr.effectiveDate') ?>" required readonly="readonly">
                    </div>
                    
                    <div class="mb-3">
                        <label for="deduction_end_date" class="form-label"><?= lang('Hr.endDate') ?></label>
                        <input type="text" class="form-control flatpickr-input" id="deduction_end_date" name="end_date" placeholder="<?= lang('Hr.endDate') ?>" readonly="readonly">
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger rounded-pill" id="save-button">
                            <span id="save-text">Save</span>
                            <span id="save-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                        <button type="button" class="btn btn-light rounded-pill" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    if (typeof flatpickr !== 'undefined') {
        flatpickr("#deduction_effective_date", {
            dateFormat: "Y-m-d"
        });
        flatpickr("#deduction_end_date", {
            dateFormat: "Y-m-d"
        });
    }

    document.getElementById('deduction-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const saveButton = document.getElementById('save-button');
        const saveText = document.getElementById('save-text');
        const saveSpinner = document.getElementById('save-spinner');
        
        saveButton.disabled = true;
        saveText.textContent = 'Saving...';
        saveSpinner.classList.remove('d-none');
        
        const formData = new FormData(this);
        
        fetch('<?= $adminLink . 'saveDeduction/' . esc($employee->hash_id) ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            saveButton.disabled = false;
            saveText.textContent = 'Save';
            saveSpinner.classList.add('d-none');
            
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = '';
            
            if (data.success) {
                alertContainer.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                
                setTimeout(() => {
                    closeModal();
                    if (typeof window.parent.loadDeductions === 'function') {
                        window.parent.loadDeductions();
                    } else if (typeof parent.loadDeductions === 'function') {
                        parent.loadDeductions();
                    } else if (typeof loadDeductions === 'function') {
                        loadDeductions();
                    }
                }, 1500);
            } else {
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${data.error || 'An error occurred'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        })
        .catch(error => {
            saveButton.disabled = false;
            saveText.textContent = 'Save';
            saveSpinner.classList.add('d-none');
            
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Network error. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            console.error('Error:', error);
        });
    });
</script>