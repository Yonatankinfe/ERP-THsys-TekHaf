<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"> 
        <div id="import-response"></div>
        <form 
            method="post" 
            hx-post="<?= $adminLink . 'updateLeaveBalance/' . esc($getEmployeeIdByLeaveBalance->hash_id) ?>"
            hx-target="#import-response"
            hx-swap="innerHTML"
            hx-disabled-elt="this, #importBtn"
            hx-indicator="#import-spinner"
            class="modal-content shadow-lg border-0 rounded-4">

            <?= csrf_field() ?>

            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark fs-4" id="approveModalLabel"><?= lang('Hr.updateBalance') ?></h4>
                <button type="button" class="btn-close bg-secondary bg-opacity-10 rounded-circle p-2 m-3 position-absolute top-0 end-0" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
            </div>

            <div class="modal-body px-4 pt-4 pb-2">
                
                <div class="mb-4 p-3 bg-light rounded-3 border border-light-subtle">
                    <label class="form-label text-muted small fw-bold mb-1 text-uppercase letter-spacing-1"><?= lang('Hr.employeeName') ?></label>
                    <div class="fs-5 text-dark fw-semibold"><?= esc($employeeName) ?></div>
                    <input type="hidden" name="employeeName" value="<?= esc($employeeName) ?>">
                </div>

                <div class="mb-4">
                    <label for="currentBalance" class="form-label fw-semibold text-dark"><?= lang('Hr.currentBalance') ?></label>
                    <div class="input-group input-group-lg shadow-sm rounded-3">
                        <input type="number" class="form-control focus-ring" id="currentBalance" name="currentBalance" value="<?= esc($employeeCurrentBalance) ?>" required>
                        <span class="input-group-text bg-white text-muted border-start-0"><?= lang('Hr.days') ?></span> 
                    </div>
                </div>

                <div class="mb-2">
                    <label for="updateNote" class="form-label fw-semibold text-dark"><?= lang('Hr.note') ?> <span class="text-muted fw-normal small">(Optional)</span></label>
                    <textarea class="form-control focus-ring shadow-sm rounded-3" id="updateNote" name="updateNote" rows="3"><?= esc($employeeNote) ?></textarea>
                </div>

            </div>
             <div class="modal-footer border-0">
                <button type="submit" id="importBtn" class="btn btn-primary rounded-pill"><?= lang('Hr.update') ?></button>
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Hr.cancel') ?></button>
            </div>
            
            
        </form>
    </div>
</div>

<script>
    // ================== SUCCESS ONLY: Close modal + refresh table ==================
    document.body.addEventListener('leaveBalanceUpdated', function () {
        if (typeof closeModal === 'function') {
            closeModal();
        }
        
        // Refresh table (your existing code)
        setTimeout(() => {
            document.dispatchEvent(new CustomEvent('leaveBalanceUpdateTable:refresh'));
        }, 400);
    });

    // ================== Re-enable fields after request (no auto-close) ==================
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target;
        if (form && form.tagName === "FORM") {
            form.querySelectorAll("input, textarea, select, button").forEach(el => {
                el.disabled = false;
            });
        }
    });

    // ================== Optional: Clear old messages before new request ==================
    document.addEventListener("htmx:beforeRequest", function () {
        const responseDiv = document.getElementById("import-response");
        if (responseDiv) responseDiv.innerHTML = '';
    });
</script>


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);

                
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
                if (typeof closeModal === 'function') {
                    closeModal();
                    }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);


        }
        
        alert("An error occurred: " + event.detail.xhr.statusText);
    });


    // // Otherwise, it's a success response (row HTML)
    // if (responseText.includes('<tr') && responseText.includes('pr-item-row-')) {
    //     console.log('✓ Success - updating row and closing modal');
        
    //     // Find and update the table row
    //     const row = document.getElementById(pr-item-row-${prItemId});
    //     if (row) {
    //         // Extract just the <tr> from response (ignore any alerts)
    //         const tempDiv = document.createElement('div');
    //         tempDiv.innerHTML = responseText;
    //         const newRow = tempDiv.querySelector('tr');
            
    //         if (newRow) {
    //             row.outerHTML = newRow.outerHTML;
                
    //         }
    //     }

    //         if (typeof closeModal === 'function') {
    //         closeModal();
    //         }        
        
    //     // Show success message
    //     showSuccessToast('✓ Item created and linked successfully!');
    // }

</script>

