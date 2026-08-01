<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/items') ?>" class="back">
        &larr; <?= lang('Items.itemTitle') ?>
    </a>
    <h2><?= lang('Items.importItems') ?></h2>
</x-page-head>

<!-- Result container -->
<div id="import-result" class="mb-4"></div>

<!-- Progress Bar Container -->
<div id="progress-container" style="display: none;" class="mb-4">
    <div class="d-flex justify-content-between mb-2">
        <span id="progress-status">
            <i class="fas fa-spinner fa-spin"></i> Importing...
        </span>
        <span id="progress-count" class="badge bg-primary">
            0 / 0
        </span>
    </div>
    <div id="progress-bar" class="progress" style="height: 30px;">
        <div id="progress" 
             class="progress-bar bg-success progress-bar-striped progress-bar-animated" 
             role="progressbar"
             style="width: 0%;" 
             aria-valuenow="0" 
             aria-valuemin="0" 
             aria-valuemax="100">
            <span id="progress-text">0%</span>
        </div>
    </div>
    <div class="mt-2 text-muted small">
        <span id="error-count">0 errors</span> | 
        <span id="processed-count">0 processed</span>
    </div>
</div>

<x-admin-box>    
    <form hx-post="<?= $adminLink . 'saveImport' ?>" 
          hx-encoding="multipart/form-data"
          hx-target="#import-result"
          hx-swap="innerHTML"
          hx-indicator="#loading-indicator"
          hx-on::before-request="beforeImport(event)"
          hx-on::after-request="afterImport(event)"
          id="import-form"
          class="mb-4">
        
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label for="parts_file" class="form-label fw-bold">
                <div>To get started, select a file.</div>
                <div class="text-muted small">
                    Supported formats: Excel (.xlsx, .xls) or CSV (.csv)
                    <br>
                    Required columns: Code, Title, Description, Current quantity, Selling Price
                    <br>
                    <a href="<?= $adminLink . 'downloadSample' ?>" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fas fa-download"></i> Download Sample Template
                    </a>
                </div>
            </label>
            <input type="file" 
                   name="import_file" 
                   id="import_file"
                   accept=".csv,.xlsx,.xls" 
                   class="form-control" 
                   required>
        </div>

        <!-- Loading indicator -->
        <div id="loading-indicator" style="display: none;" class="mb-3">
            <div class="d-flex align-items-center">
                <div class="spinner-border text-primary me-2" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span>Processing your file...</span>
            </div>
        </div>

        <x-button-container>
            <button type="submit" 
                    id="import-button"
                    class="btn btn-primary btn-lg text-decoration-none px-4 rounded-pill me-2">
                <i class="fas fa-upload"></i> <?= lang('Items.labelImport') ?>
            </button>

            <a href="<?= $backLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none rounded-pill px-4">
                <i class="fas fa-times"></i> <?= lang('Items.cancel') ?>
            </a>
        </x-button-container>
    </form>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
    let isImporting = false;
    let progressTimeout = null;
    let pollingAttempts = 0;
    const MAX_POLLING_ATTEMPTS = 300; // 300 * 2 seconds = 10 minutes max

    // Handle before request
    document.addEventListener('htmx:beforeRequest', function(evt) {
        const form = document.getElementById('import-form');
        if (evt.detail.elt === form || form.contains(evt.detail.elt)) {
            const fileInput = document.getElementById('import_file');
            const file = fileInput.files[0];
            
            if (!file) {
                alert('Please select a file first');
                evt.preventDefault();
                return false;
            }

            if (file.size > 50 * 1024 * 1024) {
                alert('File is too large. Maximum size is 50MB.');
                evt.preventDefault();
                return false;
            }

            // Reset polling attempts
            pollingAttempts = 0;
            
            // Start import
            isImporting = true;
            document.getElementById('progress-container').style.display = 'block';
            document.getElementById('import-result').innerHTML = '';
            document.getElementById('import-button').disabled = true;
            document.getElementById('import-button').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Importing...';
            
            updateProgress({
                processed: 0,
                total: '?',
                progress: 0,
                errors: 0
            });

            startProgressPolling();
        }
    });

    // Handle after request - reset button when response comes back
    document.addEventListener('htmx:afterRequest', function(evt) {
        const form = document.getElementById('import-form');
        if (evt.detail.elt === form || form.contains(evt.detail.elt)) {
            // Don't reset here - let the response handler do it
        }
    });

    function startProgressPolling() {
        stopProgressPolling();
        pollingAttempts = 0;
        progressTimeout = setInterval(fetchProgress, 2000);
    }

    function stopProgressPolling() {
        if (progressTimeout) {
            clearInterval(progressTimeout);
            progressTimeout = null;
        }
    }

    function fetchProgress() {
        // Increment attempts
        pollingAttempts++;
        
        // If too many attempts, stop polling
        if (pollingAttempts > MAX_POLLING_ATTEMPTS) {
            console.warn('Max polling attempts reached, stopping');
            stopProgressPolling();
            isImporting = false;
            document.getElementById('import-button').disabled = false;
            document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
            return;
        }

        if (!isImporting) {
            stopProgressPolling();
            return;
        }

        fetch('<?= $adminLink ?>getImportProgress', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data && data.progress !== undefined) {
                updateProgress(data);
                
                // Check if import is completed or cleared
                if (data.completed || data.cleared) {
                    stopProgressPolling();
                    isImporting = false;
                    document.getElementById('import-button').disabled = false;
                    document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
                    
                    // If cleared, hide progress
                    if (data.cleared) {
                        setTimeout(() => {
                            document.getElementById('progress-container').style.display = 'none';
                        }, 2000);
                    }
                }
            }
        })
        .catch(error => {
            console.debug('Progress fetch error:', error);
            // Don't stop polling on error - just continue
        });
    }

    function updateProgress(data) {
        const progress = data.progress || 0;
        const total = data.total || 0;
        const processed = data.processed || 0;
        const errors = data.errors || 0;
        
        const progressBar = document.getElementById('progress');
        const progressText = document.getElementById('progress-text');
        const percentage = Math.min(Math.round(progress), 100);
        
        progressBar.style.width = percentage + '%';
        progressBar.setAttribute('aria-valuenow', percentage);
        progressText.textContent = percentage + '%';
        
        const status = document.getElementById('progress-status');
        if (percentage >= 100 || data.completed) {
            if (errors > 0) {
                status.innerHTML = '<i class="fas fa-exclamation-triangle text-warning"></i> Import completed with errors';
                progressBar.className = 'progress-bar bg-warning';
            } else {
                status.innerHTML = '<i class="fas fa-check-circle text-success"></i> Import complete!';
                progressBar.className = 'progress-bar bg-success';
            }
        } else {
            status.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            progressBar.className = 'progress-bar bg-primary progress-bar-striped progress-bar-animated';
        }
        
        document.getElementById('progress-count').textContent = `${processed} / ${total}`;
        document.getElementById('error-count').textContent = `${errors} errors`;
        document.getElementById('processed-count').textContent = `${processed} processed`;
    }

    document.body.addEventListener('htmx:afterSwap', function(event) {
        if (event.detail.target.id === 'import-result') {
            try {
                // Try to parse as JSON
                const data = JSON.parse(event.detail.xhr.responseText);
                
                // Reset button
                document.getElementById('import-button').disabled = false;
                document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
                stopProgressPolling();
                isImporting = false;
                
                // Update progress to 100%
                updateProgress({
                    processed: data.processed || 0,
                    total: data.total || 0,
                    progress: 100,
                    errors: (data.errors || []).length,
                    completed: true
                });
                
                // Build result HTML
                let resultHtml = '';
                
                if (data.success && data.processed > 0) {
                    resultHtml += `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i>
                            <strong>Success!</strong> ${data.message || `Successfully imported ${data.processed} items`}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <div class="mt-3">
                            <a href="<?= site_url(ADMIN_AREA . '/items') ?>" class="btn btn-primary">
                                <i class="fas fa-list"></i> View Items
                            </a>
                        </div>
                    `;
                }
                
                if (data.errors && data.errors.length > 0) {
                    const errorHtml = data.errors.map(err => 
                        `<div class="error-item">• ${this.escapeHtml(err)}</div>`
                    ).join('');
                    
                    resultHtml += `
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-exclamation-circle"></i>
                            <strong>Errors (${data.errors.length}):</strong>
                            <div class="error-list mt-2" style="max-height: 300px; overflow-y: auto;">
                                ${errorHtml}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                }
                
                if (data.duplicates && data.duplicates.length > 0) {
                    resultHtml += `
                        <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Duplicates (${data.duplicates.length}):</strong>
                            <div class="mt-2">
                                ${data.duplicates.map(d => `<div>• ${this.escapeHtml(d)}</div>`).join('')}
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `;
                }
                
                if (!resultHtml) {
                    resultHtml = `
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            ${data.message || 'Import completed'}
                        </div>
                    `;
                }
                
                document.getElementById('import-result').innerHTML = resultHtml;
                
            } catch (e) {
                // If not JSON, it's HTML - just display it
                console.debug('Non-JSON response received');
                document.getElementById('import-button').disabled = false;
                document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
                stopProgressPolling();
                isImporting = false;
            }
        }
    });

    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    document.body.addEventListener('htmx:sendError', function(event) {
        document.getElementById('import-result').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                An error occurred. Please try again.
                <br><small class="text-muted">${event.detail.xhr ? event.detail.xhr.statusText : 'Unknown error'}</small>
            </div>
        `;
        document.getElementById('import-button').disabled = false;
        document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
        document.getElementById('progress-container').style.display = 'none';
        isImporting = false;
        stopProgressPolling();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isImporting) {
            if (confirm('Cancel the import?')) {
                stopProgressPolling();
                isImporting = false;
                document.getElementById('import-button').disabled = false;
                document.getElementById('import-button').innerHTML = '<i class="fas fa-upload"></i> Import';
                document.getElementById('progress-container').style.display = 'none';
                document.getElementById('import-result').innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Import cancelled.
                    </div>
                `;
            }
        }
    });
</script>

<style>
    .error-list {
        max-height: 300px;
        overflow-y: auto;
        font-size: 0.9rem;
    }
    .error-item {
        padding: 3px 0;
        border-bottom: 1px solid #f0f0f0;
        font-family: monospace;
        font-size: 0.85rem;
    }
    .progress {
        height: 30px;
        border-radius: 15px;
        background-color: #e9ecef;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
    }
    .progress-bar {
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        transition: width 0.5s ease;
        font-size: 0.9rem;
    }
    #progress-container {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }
</style>

<?php $this->endSection() ?>