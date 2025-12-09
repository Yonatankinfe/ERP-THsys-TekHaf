<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-bank me-2"></i> <?= lang('Employees.addBankAccount') ?>
                </h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div id="alert-container">
                    <!-- Alerts will be dynamically inserted here -->
                </div>
                
                <form id="bank-account-form" autocomplete="off">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="bank_id" class="form-label"><?= lang('Employees.bank') ?></label>
                        <select class="form-select" id="bank_id" name="bank_id" required>
                            <option value=""><?= lang('Employees.selectBank') ?></option>
                            <?php if (isset($banks) && !empty($banks)): ?>
                                <?php foreach ($banks as $bank): ?>
                                    <option value="<?= $bank->id ?>"><?= esc($bank->bank_name) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="account_number" class="form-label"><?= lang('Employees.accountNumber') ?></label>
                        <input type="text" class="form-control" id="account_number" name="account_number" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_primary" name="is_primary" value="1">
                            <label class="form-check-label" for="is_primary">
                                <?= lang('Employees.primaryAccount') ?>
                            </label>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                     <button type="submit" class="btn btn-primary rounded-pill" id="save-button">
                              <span id="save-text">Save</span>
                              <span id="save-spinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                             </button>
                         <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle form submission without page reload
    document.getElementById('bank-account-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const saveButton = document.getElementById('save-button');
        const saveText = document.getElementById('save-text');
        const saveSpinner = document.getElementById('save-spinner');
        
        saveButton.disabled = true;
        saveText.textContent = 'Saving...';
        saveSpinner.classList.remove('d-none');
        
        // Get form data
        const formData = new FormData(this);
        
        // Send AJAX request
        fetch('<?= $adminLink . 'saveBankAccount/' . esc($employee->hash_id) ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Hide loading state
            saveButton.disabled = false;
            saveText.textContent = 'Save';
            saveSpinner.classList.add('d-none');
            
            // Clear previous alerts
            const alertContainer = document.getElementById('alert-container');
            alertContainer.innerHTML = '';
            
            // Show response message
            if (data.success) {
                // Success message
                alertContainer.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                
                setTimeout(() => {
                    closeModal();
                          if (typeof window.parent.loadBankAccounts === 'function') {
                        window.parent.loadBankAccounts();
                    } else if (typeof parent.loadBankAccounts === 'function') {
                        parent.loadBankAccounts();
                    } else if (typeof loadBankAccounts === 'function') {
                        loadBankAccounts();
                    }
                }, 1500);
            } else {
                // Error message
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${data.error || 'An error occurred'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        })
        .catch(error => {
            // Hide loading state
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