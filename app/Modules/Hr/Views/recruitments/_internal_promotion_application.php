<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Promotion Application Letter</h5>
        <button
          type="button"
          class="btn-close"
          aria-label="<?= lang('Branches.close') ?>"
          onclick="closeModal()"
        ></button>
      </div>

      <div class="modal-body">
        <div class="mb-3 small text-muted">
          <div>
            <strong>Employee:</strong>
            <?= esc(trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''))) ?>
          </div>
          <div>
            <strong>Position:</strong>
            <?= esc($job->title ?? '') ?>
          </div>
          <div>
            <strong>Applied at:</strong>
            <?php if (! empty($application->applied_at)): ?>
              <?= esc(date('M d, Y H:i', strtotime($application->applied_at))) ?>
            <?php else: ?>
              N/A
            <?php endif; ?>
          </div>
        </div>

        <hr>

        <div class="mt-3" style="max-height: 60vh; overflow-y: auto;">
          <?= $application->cover_letter ?>
        </div>
      </div>

      <div class="modal-footer">
        <button
          type="button"
          class="btn btn-light rounded-pill"
          onclick="closeModal()"
        >
          Close
        </button>
      </div>
    </div>
  </div>
</div>
