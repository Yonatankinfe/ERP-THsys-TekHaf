<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
        <form id="addScore"
      data-goal-id="<?= esc($performancesGoals->hash_id) ?>"
      method="post"
      action="<?= url_to('performance-saveScore', $performancesGoals->hash_id) ?>"
      onsubmit="return false;">
             <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resolveModalLabel">
                        <?= !empty($performancesGoals->score) ? 'Edit Score' : 'Add Score' ?>
                    </h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" onclick="closeModal()"></button>
                </div>

                <div class="modal-body">
                    
                    <div class="p-3 mb-4" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                        <div class="d-flex align-items-start mb-2">
                            <div class="p-2 bg-white shadow-sm rounded-3 me-3">
                                <i data-lucide="target" class="text-primary" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.8px;">Target Goal</small>
                                <h6 class="mb-0 fw-bold text-dark"><?= $goalName ?></h6>
                            </div>
                        </div>
                        <div class="d-flex align-items-center pt-2 mt-2 border-top border-light">
                            <i data-lucide="building-2" class="text-muted me-2" style="width: 14px;"></i>
                            <span class="text-secondary" style="font-size: 0.85rem;"><?= $departmentName ?></span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="score" class="form-label fw-bold text-dark mb-1" style="font-size: 0.9rem;">Performance Score</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 12px 0 0 12px; border-color: #e2e8f0;">
                                <i data-lucide="trending-up" style="width: 18px;"></i>
                            </span>
                            <input type="number" name="score" id="score" 
                                   class="form-control border-start-0 ps-1" 
                                   placeholder="0.00" step="0.01" required
                                   value="<?= esc(old('score', $performancesGoals->score ?? '')) ?>"
                                   style="border-radius: 0 12px 12px 0; height: 48px; border-color: #e2e8f0; font-weight: 500;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label fw-bold text-dark mb-1" style="font-size: 0.9rem;">Comments & Observations</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 align-items-start pt-2 text-muted" style="border-radius: 12px 0 0 12px; border-color: #e2e8f0;">
                                <i data-lucide="message-square" style="width: 18px;"></i>
                            </span>
                            <textarea name="comment" id="comment" 
                                      class="form-control border-start-0 ps-1" 
                                      placeholder="Provide additional context..." 
                                      rows="3"
                                      style="border-radius: 0 12px 12px 0; border-color: #e2e8f0; resize: none;"> <?= esc(old('comment', $performancesGoals->reason ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <?= !empty($performancesGoals->score) ? 'Save Changes' : 'Add Score' ?>
                    </button>
                    <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Grievances.cancel') ?></button>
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
// Close modal function
function closeModal() {
    const modal = document.getElementById('modal');
    const backdrop = document.querySelector('.modal-backdrop');
    if (modal) modal.classList.remove('show');
    if (backdrop) backdrop.classList.remove('show');
    setTimeout(() => {
        document.getElementById('modals-container').innerHTML = '';
    }, 300);
}

// Use event delegation on document to catch form submission
document.addEventListener('submit', function(e) {
    // Check if the submitted form is our addScore form
    if (e.target && e.target.id === 'addScore') {
        e.preventDefault(); // Prevent default form submission
        e.stopPropagation(); // Stop event from bubbling
        
        const form = e.target;
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const hashId = form.dataset.goalId;
                const row = document.querySelector(`tr[data-goal-id="${hashId}"]`);
                
                if (row) {
                    // Update score
                    const scoreEl = row.querySelector('#score-display-' + hashId);
                    if (scoreEl) scoreEl.textContent = formData.get('score') || '-';

                    // Update comment
                    const commentEl = row.querySelector('#comment-display-' + hashId);
                    if (commentEl) {
                        const comment = formData.get('comment').trim();
                        commentEl.textContent = comment || 'No comments';
                    }





                }
                updateCumulativeScore();
                closeModal();
                
            } else {
                alert(data.message || 'Failed to save score.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('An error occurred. Please try again.');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    }
});
</script>
<script>
function updateCumulativeScore() {
    const scores = document.querySelectorAll('.score-value');
    let total = 0;
    let count = 0;

    scores.forEach(el => {
        const val = parseFloat(el.textContent.trim());
        if (!isNaN(val)) {
            total += val;
            count++;
        }
    });

    const average = count > 0 ? (total / count) : 0;

    // Update number
    const cumulativeEl = document.querySelector('.cumulative-score');
    if (cumulativeEl) {
        cumulativeEl.textContent = average.toFixed(2);
    }

    // Update performance text
    let performanceText = 'Low Performance';

    if (average >= 100) {
        performanceText = 'Very High Performance';
    } else if (average >= 90) {
        performanceText = 'High Performance';
    } else if (average >= 75) {
        performanceText = 'Encamping Intermediate';
    } else if (average >= 65) {
        performanceText = 'Satisfactory Performance';
    }

    const performanceEl = document.getElementById('performance-text');
    if (performanceEl) {
        performanceEl.textContent = performanceText;
    }
}
</script>

