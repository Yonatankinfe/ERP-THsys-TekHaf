<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div id="import-response"></div>
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="approvalModalLabel">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i> Add
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <div class="modal-body">
                <?php if (session('error')): ?>
                    <div class="alert alert-danger"><?= session('error') ?></div>
                <?php endif; ?>
                <?php if (session('message')): ?>
                    <div class="alert alert-success"><?= session('message') ?></div>
                <?php endif; ?>
                <form method="post" 
                    hx-post="<?= $adminLink . 'personalGuarantorAttachment/' . esc($hash_id) ?>"
                    hx-target="#import-response"
                    enctype="multipart/form-data"
                    hx-encoding="multipart/form-data"
                    hx-swap="innerHTML"
                    hx-disabled-elt="this, #saveWorkBtn"
                    class="modal-content  border-0">
                    <?= csrf_field() ?>

                    <?php
                        $employeeFullName = trim(($employee->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->last_name ?? ''));
                        $defaultTitle     = trim($employeeFullName . ' - ' . lang('Hr.personalGuarantor'));
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label"><?= lang('Hr.title') ?></label>
                            <input type="text" name="title" class="form-control" value="<?= esc($defaultTitle) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><?= lang('Hr.documentType') ?></label>
                            <select name="document_type_id" class="form-select" required>
                                <option value=""><?= lang('Hr.selectType') ?></option>
                                <?php if (! empty($documentTypes)) : ?>
                                    <?php foreach ($documentTypes as $type) : ?>
                                        <option value="<?= esc($type->id) ?>"><?= esc($type->name) ?></option>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('Hr.description') ?></label>
                        <textarea name="description" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="card h-100 text-center p-3">
                                <div class="card-body">
                                    <i class="bi bi-person-check fs-1 text-primary"></i>
                                    <h6 class="card-title mt-3"><?= lang('Hr.personalGuarantor') ?></h6>
                                    <p class="card-text small"><?= lang('Hr.guarantorAgreementDocument') ?>.</p>
                                    <div class="mb-3">
                                        <input type="file" id="personal_guarantor" name="personal_guarantor" accept=".pdf" class="form-control" required>
                                        <small id="personal_guarantor_name" class="text-muted"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Hr.save') ?></button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                    </div>
                </form>
                <script>
                    document.getElementById("personal_guarantor").addEventListener("change", function () {
                        const fileName = this.files.length > 0 ? this.files[0].name : "";
                        document.getElementById("personal_guarantor_name").textContent = fileName;
                    });
                </script>
            </div>
        </div>
    </div>
</div>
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
</script>