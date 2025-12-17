<!-- Import Attendance Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url(ADMIN_AREA . '/payroll/work-entries/importAttendance') ?>" method="post" enctype="multipart/form-data" id="importForm">
                <?= csrf_field() ?>
                
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="importModalLabel">
                        <i data-lucide="upload" class="me-2"></i><?= lang('WorkEntries.importAttendanceData') ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body px-4 py-3">
                    <div class="alert alert-info border-0 bg-info bg-opacity-10">
                        <div class="d-flex">
                            <i data-lucide="info" class="text-info me-2 flex-shrink-0" style="width: 20px; height: 20px;"></i>
                            <div>
                                <strong><?= lang('WorkEntries.importFingerprintAttendance') ?></strong><br>
                                <small class="text-muted">
                                    <?= lang('WorkEntries.importAttendanceDescription') ?>
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="attendance_file" class="form-label"><?= lang('WorkEntries.selectExcelFile') ?> <span class="text-danger">*</span></label>
                        <input type="file" 
                               class="form-control" 
                               id="attendance_file" 
                               name="attendance_file" 
                               accept=".xlsx,.xls"
                               required>
                        <div class="form-text"><?= lang('WorkEntries.supportedFormats') ?></div>
                    </div>

                    <div class="mb-3">
                        <div class="card bg-light border-0">
                            <div class="card-body p-3">
                                <h6 class="mb-3">
                                    <i data-lucide="file-text" class="me-1" style="width: 16px; height: 16px;"></i>
                                    <?= lang('WorkEntries.templateDownload') ?>
                                </h6>
                                <p class="text-muted mb-3">
                                    <?= lang('WorkEntries.templateDownloadDescription') ?>
                                </p>
                                <a href="<?= site_url(ADMIN_AREA . '/payroll/work-entries/downloadTemplate') ?>" 
                                   class="btn btn-outline-primary w-100">
                                    <i data-lucide="download" class="me-2" style="width: 16px; height: 16px;"></i>
                                    <?= lang('WorkEntries.downloadTemplate') ?>
                                </a>
                                <small class="text-muted d-block mt-2">
                                    <i data-lucide="info" class="me-1" style="width: 14px; height: 14px;"></i>
                                    <?= lang('WorkEntries.templateNote') ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i data-lucide="x" class="me-1" style="width: 16px; height: 16px;"></i><?= lang('WorkEntries.cancel') ?>
                    </button>
                    <button type="submit" class="btn btn-success" id="importBtn">
                        <i data-lucide="upload" class="me-1" style="width: 16px; height: 16px;"></i>
                        <span id="importBtnText"><?= lang('WorkEntries.importAttendance') ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
    
    const form = document.getElementById('importForm');
    const importBtn = document.getElementById('importBtn');
    const importBtnText = document.getElementById('importBtnText');
    
    form.addEventListener('submit', function(e) {
        const fileInput = document.getElementById('attendance_file');
        
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('<?= lang('WorkEntries.selectExcelFileAlert') ?>');
            return;
        }
        
        importBtn.disabled = true;
        importBtnText.textContent = '<?= lang('WorkEntries.importing') ?>';
        
        const spinner = document.createElement('div');
        spinner.className = 'spinner-border spinner-border-sm me-2';
        spinner.setAttribute('role', 'status');
        importBtn.insertBefore(spinner, importBtnText);
    });
});
</script>