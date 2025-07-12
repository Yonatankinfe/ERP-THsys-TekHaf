<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/parts') ?>"
        class="back">&larr;
        <?= lang('Parts.partTitle') ?></a>
    <h2><?= lang('Parts.importParts') ?>
    </h2>
</x-page-head>



        <div id="import-result" class="mb-4"></div>
        
		<div id="progress-bar" 
             hx-get="<?= $adminLink . 'saveImport' ?>" 
             hx-trigger="updateProgress from:body"
             class="progress">
            <div id="progress" 
                 class="progress-bar bg-primary" 
                 role="progressbar"
                 style="width: 0%"
                 aria-valuenow="0" 
                 aria-valuemin="0" 
                 aria-valuemax="100"></div>
        </div>

<br>        


<x-admin-box>    
<form hx-post="<?= $adminLink . 'saveImport' ?>" 
              hx-encoding="multipart/form-data"
              hx-target="#import-result"
              hx-swap="innerHTML"
              id="import-form"
              class="mb-4">
            <div class="mb-3">
                <label for="parts_file" class="form-label fw-bold">
                	<div>To get started, select a file.</div>
					<div>Use a CSV File (part_number, name, description, quantity, price).</div>                    
                </label>
                <input type="file" 
                       name="parts_file" 
                       id="parts_file"
                       accept=".csv" 
                       class="form-control" required>
            </div>

<x-button-container>
		<button type="submit" 
                    id="import-button"
                    class="btn btn-primary btn-lg text-decoration-none px-4 rounded-pill">
                <?= lang('Parts.labelImport') ?>
            </button>
</x-button-container>            

        </form>

</x-admin-box>


    

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>
<script>
        document.getElementById('import-form').addEventListener('submit', function() {
            const button = document.getElementById('import-button');
            button.disabled = true;
            button.innerHTML = 'Importing...';
            document.getElementById('import-result').innerHTML = `
                <div class="alert alert-info">
                    Import process started. Please wait...
                </div>`;
        });

        document.body.addEventListener('htmx:afterSwap', function(event) {
            if (event.detail.target.id === 'import-result') {
                const response = JSON.parse(event.detail.xhr.response);
                const button = document.getElementById('import-button');
                
                if (response.success) {
                    const percentage = (response.processed / response.total) * 100;
                    const progressBar = document.getElementById('progress');
                    progressBar.style.width = percentage + '%';
                    progressBar.setAttribute('aria-valuenow', percentage);
                    
                    if (response.processed >= response.total) {
                        document.getElementById('import-result').innerHTML = `
                            <div class="alert alert-success">
                                Successfully imported ${response.processed} parts
                            </div>`;
                        button.disabled = false;
                        button.innerHTML = 'Import';
                    }
                } else if (response.errors && response.errors.length > 0) {
                    document.getElementById('import-result').innerHTML = `
                        <div class="alert alert-danger">
                            ${response.errors.join('<br>')}
                        </div>`;
                    button.disabled = false;
                    button.innerHTML = 'Import';
                }
            }
        });
    </script>
<?php $this->endSection() ?>