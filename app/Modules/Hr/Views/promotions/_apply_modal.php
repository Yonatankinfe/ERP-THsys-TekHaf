<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog  modal-dialog-scrollable modal-dialog-centered">

    <form method="post" action="<?= url_to('promotions-apply', $hashId) ?>">
      <?= csrf_field() ?>
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <h5 class="modal-title"><?= lang('Hr.applyModalTitle') ?></h5>

          <button
            type="button"
            class="btn-close"
            aria-label="Close"
            onclick="closeModal()"
          ></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="cover_letter" class="form-label fw-semibold">
              <?= lang('Hr.applicationLetter') ?>
            </label>
            <?php
              $prefillCoverLetter = old('cover_letter');
              if (empty($prefillCoverLetter) && ! empty($existingApplication) && ! empty($existingApplication->cover_letter)) {
                $prefillCoverLetter = $existingApplication->cover_letter;
              }
            ?>
            <textarea
              class="form-control"
              id="cover_letter"
              name="cover_letter"
              rows="6"
              placeholder="<?= lang('Hr.coverLetterPlaceholder') ?>"
              required
            ><?= esc($prefillCoverLetter) ?></textarea>

            <?php if (! empty(($errors['cover_letter'] ?? null))): ?>
              <div class="text-danger small mt-1">
                <?= esc($errors['cover_letter']) ?>
              </div>
            <?php else: ?>
              <small class="text-muted">
                <?= lang('Hr.coverLetterHelp') ?>
              </small>
            <?php endif; ?>

          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary rounded-pill">
            <i class="bi bi-send me-2"></i><?= lang('Hr.submitApplication') ?>
          </button>
          <button
            type="button"
            class="btn btn-light rounded-pill"
            onclick="closeModal()"
          >
            <?= lang('Hr.cancel') ?>
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<script>
  $(function () {
    $('#cover_letter').summernote({
      height: 200,
      tabsize: 2,
      toolbar: [
        ['style', ['bold', 'italic', 'underline', 'clear']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['insert', ['link']],
        ['view', ['fullscreen', 'codeview']]
      ]
    });
  });
</script>