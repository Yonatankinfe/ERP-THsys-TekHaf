
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    :root {
        --primary-color: #174fc8ff; /* Indigo */
        --primary-light: #eef2ff;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-surface: #f8fafc;
    }

    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .modal-header {
        background-color: #fff;
        border-bottom: 1px solid var(--border-color);
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
    }

    .modal-title-group h5 {
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .employee-badge {
        background-color: var(--primary-light);
        color: var(--primary-color);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-left: 8px;
    }

   /* Container for the two columns */
    .info-card {
        background-color: #f8fafc; /* Very light slate */
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.5rem;
        display: grid; 
        grid-template-columns: 1fr 1fr; /* Split into two equal columns */
        gap: 2rem; /* Space between columns */
        align-items: center;
    }

    /* Flex container for Icon + Text */
    .info-item {
        display: flex;
        align-items: center;
        gap: 16px; /* Space between icon box and text */
    }

    /* The stylish icon box */
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .info-item:hover .icon-box {
        transform: scale(1.05); /* Subtle pop effect on hover */
    }

    /* Color Variants */
    .icon-box.dept {
        background-color: #e0e7ff; /* Soft Indigo */
        color: #075ce3ff; /* Dark Indigo */
    }

    .icon-box.branch {
        background-color: #ffedd5; /* Soft Orange */
        color: #c2410c; /* Dark Orange */
    }

    /* Typography */
    .info-content {
        display: flex;
        flex-direction: column;
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .info-value {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1.2;
    }

    /* Toggle Switch UX */
    .attendance-toggle-wrapper {
        display: flex;
        align-items: center;
        padding: 1rem;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .attendance-toggle-wrapper:hover {
        border-color: var(--primary-color);
        background-color: var(--primary-light);
    }

    .form-switch .form-check-input {
        width: 3em;
        height: 1.5em;
        cursor: pointer;
    }
    
    .form-switch .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    /* Evaluation Section */
    .level-section {
        background: #fff;
        border-left: 4px solid var(--primary-color);
        padding: 0 0 0 1.5rem;
        margin-bottom: 2rem;
    }

    .level-title {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .custom-textarea {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 12px;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
        resize: vertical;
    }

    .custom-textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px var(--primary-light);
        outline: none;
    }

    .modal-footer {
        background-color: var(--bg-surface);
        border-top: 1px solid var(--border-color);
        padding: 1.5rem;
    }
    
    .btn-save {
        background-color: var(--primary-color);
        border: none;
        padding: 10px 24px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-save:hover {
        background-color: #115ec3ff; /* Darker Indigo */
    }

    /* Animation for smooth toggle */
    #evaluationSection {
        transition: all 0.3s ease-in-out;
    }
</style>

<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form id="attendeeEvaluationForm" method="post" action="<?= $adminLink . 'saveAttendeeEvaluation' ?>" class="w-100">
            <input type="hidden" name="hash_id" value="<?= esc($attendee->hash_id) ?>">
            
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3 w-100">
                        <div class="bg-light p-2 rounded-circle">
                            <i data-lucide="user" class="text-primary" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div class="modal-title-group">
                            <h5 class="modal-title d-flex align-items-center">
                                <?= esc($attendee->first_name . ' ' . $attendee->last_name) ?>
                                <span class="employee-badge"><?= esc($attendee->employee_code) ?></span>
                            </h5>
                            <small class="text-muted">Training Evaluation</small>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                    </div>
                </div>
                
                <div class="modal-body p-4">
                    <div class="info-card">
    
                        <div class="info-item">
                            <div class="icon-box dept">
                                <i data-lucide="briefcase" stroke-width="2" width="22" height="22"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">Department</span>
                                <span class="info-value">
                                    <?= esc($attendee->department_name) ?>
                                </span>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon-box branch">
                                <i data-lucide="map-pin" stroke-width="2" width="22" height="22"></i>
                            </div>
                            <div class="info-content">
                                <span class="info-label">Branch</span>
                                <span class="info-value">
                                    <?= esc($attendee->branch_name) ?>
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="mb-4 pt-4">
                        <div class="form-check form-switch attendance-toggle-wrapper">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div>
                                <label class="form-check-label fw-bold text-dark mb-1" for="attendedCheckbox">
                                    Attended Training
                                </label>
                                <div class="text-muted small">Enable to fill out evaluation details</div>
                            </div>
                                <div class="form-check form-switch">
                                <input class="form-check-input" 
                                    type="checkbox" 
                                    id="attendedCheckbox"
                                    name="attended" 
                                    value="1"
                                    <?= isset($attendee->status) && $attendee->status === "attended" ? 'checked' : '' ?>
                                    onchange="toggleEvaluationSection()">
                            </div>
                        </div>
                    </div>

                    <div id="evaluationSection">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i data-lucide="clipboard-check" class="text-primary"></i>
                            <h6 class="fw-bold m-0 text-dark">Evaluation Feedback</h6>
                        </div>

                        <?php
                        $levelNames = [
                            'level_1' => 'Reaction',
                            'level_2' => 'Learning',
                            'level_3' => 'Application',
                            'level_4' => 'Behavior',
                            'level_5' => 'Results'
                        ];

                        $hasQuestions = false;
                        foreach ($levelNames as $levelKey => $levelTitle):
                            if (empty($uniqueQuestions[$levelKey])) continue;
                            $hasQuestions = true;
                        ?>
                            <div class="level-section">
                                <h6 class="level-title">
                                    <span class="text-uppercase small text-muted">Level <?= substr($levelKey, -1) ?></span>
                                    <?= esc($levelTitle) ?>
                                </h6>

                                <?php foreach ($uniqueQuestions[$levelKey] as $question): ?>
                                    <div class="mb-4">
                                        <label class="form-label text-dark fw-medium mb-2"><?= esc($question) ?></label>
                                        <textarea
                                            class="form-control custom-textarea"
                                            name="evaluations[<?= $levelKey ?>][<?= htmlspecialchars($question, ENT_QUOTES) ?>]"
                                            rows="3"
                                            placeholder="Enter your observations here..."><?= 
                                                isset($employeeAnswers[$levelKey][$question]) 
                                                    ? esc($employeeAnswers[$levelKey][$question]) 
                                                    : '' 
                                            ?></textarea>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>

                        <?php if (!$hasQuestions): ?>
                            <div class="alert alert-light border d-flex align-items-center gap-3 p-3 rounded-3">
                                <i data-lucide="info" class="text-info"></i>
                                <div>
                                    <strong>No evaluation questions configured.</strong><br>
                                    <small class="text-muted">The first submission for this training will define the questions.</small>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="modal-footer">
  
                    <button type="submit" class="btn btn-primary rounded-pill btn-save shadow-sm">
                        <i data-lucide="save" size="18"></i>
                        Save Evaluation
                    </button>
                    
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium text-muted" data-bs-dismiss="modal" onclick="closeModal()">
                        <?= lang('Branches.cancel') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function toggleEvaluationSection() {
    const checkbox = document.getElementById('attendedCheckbox');
    const evaluationSection = document.getElementById('evaluationSection');

    if (!checkbox) return; // Safety check

    if (checkbox.checked) {
        evaluationSection.style.display = 'block';
        evaluationSection.style.opacity = 0;
        setTimeout(() => evaluationSection.style.opacity = 1, 50);
    } else {
        evaluationSection.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleEvaluationSection(); 
    lucide.createIcons();
});
</script>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();
</script>