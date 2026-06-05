<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-md modal-dialog-centered">
      <form id="documents-add-type-form" action="<?= url_to('documents-types-store') ?>" method="post">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="rejectModalLabel"><?= lang('Company.add') ?></h5>
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Company.close') ?>" onclick="closeModal()"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="name" class="form-label"><?= lang('Company.name') ?></label>
                  <input type="text" class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= esc(old('name')) ?>" required>
                  <?php if (session('errors.name')): ?>
                    <div class="invalid-feedback d-block"><?= esc(session('errors.name')) ?></div>
                  <?php endif; ?>
                </div>
              </div>
              <div class="col-md-12">
                <div class="mb-3">
                  <label for="description" class="form-label"><?= lang('Company.description') ?></label>
                  <textarea class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>" id="description" name="description" rows="4"><?= esc(old('description')) ?></textarea>
                  <?php if (session('errors.description')): ?>
                    <div class="invalid-feedback d-block"><?= esc(session('errors.description')) ?></div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-check mb-2">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    id="requires_approval"
                    name="requires_approval"
                    value="1"
                    <?= old('requires_approval') ? 'checked' : '' ?>
                  >
                  <label class="form-check-label" for="requires_approval">
                    <?= lang('DocumentType.requiresApproval') ?>
                  </label>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn btn-primary rounded-pill"><?= lang('Company.save') ?></button>
            <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Company.cancel') ?></button>
          </div>
        </div>
      </form>
  </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
  lucide.createIcons();
</script>

<script>
  (function () {
    var form = document.getElementById('documents-add-type-form');
    if (!form) {
      return;
    }

    form.addEventListener('submit', function () {
      try {
        var submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = true;
        }

        form.querySelectorAll('button').forEach(function (btn) {
          btn.disabled = true;
        });
      } catch (e) {
        // ignore
      }
    });
  })();
</script>
