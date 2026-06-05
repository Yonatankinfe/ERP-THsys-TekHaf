<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog">
    <form method="post" action="<?= esc($formAction) ?>">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Performance &amp; Experience Evaluation</h5>
          <button
            type="button"
            class="btn-close"
            aria-label="Close"
            onclick="closeModal()"
          ></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="performance_score" class="form-label">Performance score (%)</label>
            <input
              type="number"
              class="form-control"
              id="performance_score"
              name="performance"
              min="0"
              max="100"
              step="0.01"
              value="<?= esc(old('performance', $application->performance ?? '')) ?>"
              required
            >
          </div>

          <div class="mb-3">
            <label for="performance_notes" class="form-label">Notes (performance &amp; experience)</label>
            <textarea
              class="form-control"
              id="performance_notes"
              name="performance_notes"
              rows="3"
            ><?= esc(old('performance_notes', $application->performance_notes ?? '')) ?></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary rounded-pill">Save</button>
          <button
            type="button"
            class="btn btn-light rounded-pill"
            onclick="closeModal()"
          >
            Cancel
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
