<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block; padding-top: 50px;" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered border-0">
        <div class="modal-content shadow-lg border-0">
            <!-- target for htmx responses -->
            <div id="import-response"></div>

            <form action="<?= $adminLink . 'import' ?>" 
                  method="post" 
                  enctype="multipart/form-data"
                  hx-post="<?= $adminLink . 'importLeave' ?>"
                  hx-target="#import-response"
                  hx-swap="innerHTML"
                  hx-encoding="multipart/form-data"
                  hx-disabled-elt="#importBtn"
                  hx-disabled-elt="this"
                  hx-indicator="#import-spinner">

                <?= csrf_field() ?>

                <div class="modal-header border-0 pb-0">
                    <h4 class="modal-title" id="rejectModalLabel"><?= lang('Hr.importLeave') ?></h4>
                    <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>

                <div class="modal-body py-4">
                    <div class="mb-4">
                        <p class="text-muted small mb-2">To get started, select a file.<br /> Use a CSV or Excel and
                            ensure your data matches our format.
                            <a href="<?= $adminLink . 'downloadLeaveImportFormat' ?>" class="">
                                <?= lang('Hr.download') ?>
                            </a>
                            
                        </p>
                    </div>

                    <div id="drop-zone"
                        class="upload-area border border-2 border-dashed rounded-4 p-5 text-center transition-all">
                        <div class="upload-icon mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#0d6efd"
                                class="bi bi-cloud-arrow-up-fill" viewBox="0 0 16 16">
                                <path
                                    d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.906C14.502 13 16 11.57 16 9.773c0-1.636-1.242-2.969-2.834-3.194C12.923 3.999 10.69 2 8 2zm2.354 5.146a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l1.5-1.5a.5.5 0 0 1 .708 0l1.5 1.5z" />
                            </svg>
                        </div>
                        <h6 class="fw-semibold"><?= lang('Hr.dropFileHere') ?></h6>
                        <span class="text-muted small">or <label for="file-upload" class="text-primary cursor-pointer"
                                style="cursor: pointer; text-decoration: underline;">
                                <?= lang('Hr.browseFiles') ?></label></span>
                        <input type="file" id="file-upload" name="upload_file" class="d-none"
                            accept=".xlsx, .xls, .csv">
                        <div id="file-name" class="mt-3 text-muted small"></div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" id="importBtn" class="btn btn-primary rounded-pill px-4">
                        <?= lang('Hr.import') ?>
                        <!-- loading spinner, hidden by default -->
                        <span id="import-spinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill px-4 me-2" onclick="closeModal()">
                        <?= lang('Hr.cancel') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Styling for the Senior Developer touch */
    .upload-area {
        background-color: #f8f9fa;
        border-color: #dee2e6 !important;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .upload-area:hover,
    .upload-area.dragover {
        background-color: #e9ecef;
        border-color: #0d6efd !important;
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .modal-content {
        border-radius: 1.25rem;
        /* Smoother, larger corners */
    }
</style>

<script>
    (function() {
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-upload');
        const fileNameDisplay = document.getElementById('file-name');
        const importBtn = document.getElementById('importBtn');
        const spinner = document.getElementById('import-spinner');

        // htmx will automatically disable the button and show the spinner via hx-indicator
        // we just need to ensure the spinner is toggled based on htmx request class
        document.body.addEventListener('htmx:beforeRequest', function(evt) {
            if (evt.detail.elt.id === 'importBtn' || evt.detail.elt.closest('form')) {
                spinner.classList.remove('d-none');
                importBtn.disabled = true;  // Explicitly disable the button
            }
        });
        document.body.addEventListener('htmx:afterRequest', function(evt) {
            if (evt.detail.elt.id === 'importBtn' || evt.detail.elt.closest('form')) {
                spinner.classList.add('d-none');
                importBtn.disabled = false;  // Re-enable the button after request completes
            }
        });

        // Drag & drop and file selection (unchanged)
        dropZone.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                fileNameDisplay.textContent = `Selected file: ${fileInput.files[0].name}`;
            } else {
                fileNameDisplay.textContent = '';
            }
        });

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileNameDisplay.textContent = `Selected file: ${e.dataTransfer.files[0].name}`;
            }
        });
    })();
</script>