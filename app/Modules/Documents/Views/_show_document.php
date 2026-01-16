<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="documentModalLabel"><?= lang('Company.view') ?></h5>
        <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
      </div>
      <div class="modal-body">
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="bg-primary-subtle text-primary-emphasis rounded-3 p-2 me-3">
                <i data-lucide="file-text" style="width:24px; height:24px;"></i>
              </div>
              <div>
                <h5 class="card-title mb-0"><?= esc($document->name) ?></h5>
                <small class="text-muted"><?= lang('Company.documentTypeDetails') ?></small>
              </div>
            </div>

            <div class="card border-0">
              <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted"><?= lang('Company.description') ?></h6>
                <p class="card-text"><?= esc($document->description) ?: 'No description provided.' ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
      </div>
    </div>
  </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>
