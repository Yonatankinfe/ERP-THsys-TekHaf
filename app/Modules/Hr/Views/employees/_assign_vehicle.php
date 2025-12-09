<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<div id="modal-backdrop" class="modal-backdrop fade show"></div>
<div class="modal fade show" id="modal" style="display:block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approvalModalLabel">
                    <i class="bi bi-car-front me-2"></i> <?= lang('Employees.assignVehicle') ?>
                </h5>
                <button type="button" class="btn-close" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <div id="alert-container">
                </div>
                
                <form id="vehicle-assignment-form" autocomplete="off">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="vehicle_id" class="form-label"><?= lang('Employees.vehicle') ?></label>
                        <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                            <option value=""><?= lang('Employees.selectVehicle') ?></option>
                            <?php if (isset($availableVehicles)): ?>
                                <?php foreach ($availableVehicles as $vehicle): ?>
                                    <option value="<?= $vehicle->id ?>"><?= esc($vehicle->vehicle_type) ?> - <?= esc($vehicle->plate_number) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="assigned_date" class="form-label"><?= lang('Employees.assignmentDate') ?></label>
                        <input type="date" class="form-control" id="assigned_date" name="assigned_date" required>
                    </div>
                    
                    <!-- Commented out fields - kept in case you want to uncomment later -->
                    <!--
                    <div class="mb-3">
                        <label for="purpose" class="form-label"><?= lang('Employees.purpose') ?></label>
                        <input type="text" class="form-control" id="purpose" name="purpose" placeholder="<?= lang('Employees.purposePlaceholder') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="maintenance_responsibility" class="form-label"><?= lang('Employees.maintenanceResponsibility') ?></label>
                        <select class="form-select" id="maintenance_responsibility" name="maintenance_responsibility">
                            <option value="Company"><?= lang('Employees.company') ?></option>
                            <option value="Employee"><?= lang('Employees.employee') ?></option>
                            <option value="Shared"><?= lang('Employees.shared') ?></option>
                        </select>
                    </div>
                    -->
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary rounded-pill" id="save-button">
                            <span id="save-text">Assign</span>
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
    document.getElementById('vehicle-assignment-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const saveButton = document.getElementById('save-button');
        const saveText = document.getElementById('save-text');
        const saveSpinner = document.getElementById('save-spinner');
        
        saveButton.disabled = true;
        saveText.textContent = 'Assigning...';
        saveSpinner.classList.remove('d-none');
        
        const formData = new FormData(this);
        
        fetch('<?= $adminLink . 'saveVehicleAssignment/' . esc($employee->hash_id) ?>', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            saveButton.disabled = false;
            saveText.textContent = 'Assign';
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
                    if (typeof window.parent.loadVehicleAssignments === 'function') {
                        window.parent.loadVehicleAssignments();
                    } else if (typeof parent.loadVehicleAssignments === 'function') {
                        parent.loadVehicleAssignments();
                    } else if (typeof loadVehicleAssignments === 'function') {
                        loadVehicleAssignments();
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
            saveText.textContent = 'Assign';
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