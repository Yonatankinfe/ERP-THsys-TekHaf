<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approvalModalLabel">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i> <?= lang('Employees.addExperienceLetter') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="closeModal()"></button>
            </div>
            <d  iv class="modal-body">
                <?php if (session('error')): ?>
                    <div class="alert alert-danger"><?= session('error') ?></div>
                <?php endif; ?>
                <?php if (session('message')): ?>
                    <div class="alert alert-success"><?= session('message') ?></div>
                <?php endif; ?>
                <form action="<?= $adminLink . 'experienceAttachment/' . esc($employee->hash_id) ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col">
                            <div class="card h-100 text-center p-3">
                                <div class="card-body">
                                    <i class="bi bi-briefcase fs-1 text-primary"></i>
                                    <h6 class="card-title mt-3"><?= lang('Employees.experienceLetter') ?></h6>
                                    <p class="card-text small"><?= lang('Employees.previousEmploymentDocument') ?>.</p>
                                    <div class="mb-3">
                                        <input type="file" id="experience_letter" name="experience_letter" accept=".pdf" class="form-control" required>
                                        <small id="experience_letter_name" class="text-muted"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Jobs.save') ?></button>
                        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                    </div>
                </form>
                <script>
                    document.getElementById("experience_letter").addEventListener("change", function () {
                        const fileName = this.files.length > 0 ? this.files[0].name : "";
                        document.getElementById("experience_letter_name").textContent = fileName;
                    });
                </script>
            </div>
        </div>
    </div>
</div>