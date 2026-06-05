<script src="https://unpkg.com/lucide@latest"></script>
<style>
    :root {
        --primary-color: #174fc8;
        --primary-light: #eef2ff;
        --success-color: #10b981;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-surface: #f8fafc;
        --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
    }

    /* Modern Scrollbar */
    .modal-body::-webkit-scrollbar { width: 6px; }
    .modal-body::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow: hidden;
    }

    .modal-header {
        background-color: #fff;
        border-bottom: 1px solid var(--border-color);
        padding: 1.5rem 2rem;
    }

    .employee-badge {
        background-color: var(--primary-light);
        color: var(--primary-color);
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    /* Profile Info Card */
    .info-card {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-item { display: flex; align-items: center; gap: 12px; }
    
    .icon-box {
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }
    .icon-box.dept { background: #e0e7ff; color: #4338ca; }
    .icon-box.role { background: #fef3c7; color: #d97706; }

    /* Read-Only Attendance Banner */
    .attendance-banner {
        border-radius: 16px;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid var(--border-color);
    }
    .status-attended { background-color: #f0fdf4; border-color: #bbf7d0; color: #166534; }
    .status-absent { background-color: #fef2f2; border-color: #fecaca; color: #991b1b; }

    /* Evaluation Levels Styling */
    .level-section {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        position: relative;
    }

    .level-badge {
        position: absolute;
        top: -10px;
        left: 20px;
        background: #64748b; /* Neutral for read-only */
        color: white;
        padding: 2px 12px;
        border-radius: 8px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .level-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .level-1 { border-left: 5px solid #6366f1; }
    .level-2 { border-left: 5px solid #8b5cf6; }
    .level-3 { border-left: 5px solid #ec4899; }
    .level-4 { border-left: 5px solid #f59e0b; }
    .level-5 { border-left: 5px solid #10b981; }

    /* Read-only Text Area Styling */
    .display-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 15px;
        font-size: 0.95rem;
        color: #334155;
        min-height: 60px;
        line-height: 1.5;
        white-space: pre-wrap; /* Preserves line breaks */
    }

    .modal-footer {
        background: var(--bg-surface);
        padding: 1.25rem 2rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        justify-content: flex-end;
    }

    .btn-close-modal {
        background: #fff;
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 8px 24px;
        border-radius: 99px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-close-modal:hover {
        background: #f1f5f9;
    }
</style>

<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-3 w-100">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                        <i data-lucide="file-text" class="text-primary"></i>
                    </div>
                    <div class="modal-title-group">
                        <h5 class="modal-title d-flex align-items-center gap-2">
                            <?= esc($attendee->first_name . ' ' . $attendee->last_name) ?>
                            <span class="employee-badge"><?= esc($attendee->employee_code) ?></span>
                        </h5>
                        <small class="text-muted"><?= lang('Hr.evaluationSummary') ?></small>
                    </div>
                    <button type="button" class="btn-close ms-auto" onclick="closeModal()"></button>
                </div>
            </div>
            
            <div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
                
                <div class="info-card">
                    <div class="info-item">
                        <div class="icon-box dept">
                            <i data-lucide="building-2" size="20"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label small text-muted text-uppercase fw-bold" style="font-size:0.6rem">Department</span>
                            <span class="info-value d-block fw-bold"><?= esc($attendee->department_name) ?></span>
                        </div>
                    </div>
                </div>

                <?php $isAttended = isset($attendee->status) && $attendee->status === "attended"; ?>
                <div class="attendance-banner <?= $isAttended ? 'status-attended' : 'status-absent' ?>">
                    <div class="d-flex align-items-center gap-3">
                        <i data-lucide="<?= $isAttended ? 'check-circle' : 'x-circle' ?>"></i>
                        <div>
                            <span class="fw-bold d-block"><?= $isAttended ? lang('Hr.attended') : lang('Hr.notAttended') ?></span>
                            <small class="opacity-75"><?= lang('Hr.trainingStatusLabel') ?></small>
                        </div>
                    </div>
                </div>

                <?php if ($isAttended): ?>
                    <div id="evaluationSection">
                        <div class="d-flex align-items-center gap-2 mb-4 px-2">
                            <h6 class="fw-bold m-0 text-dark"><?= lang('Hr.evaluationFeedback') ?></h6>
                        </div>

                        <?php
                        $levelNames = [
                            'level_1' => ['title' => lang('Hr.reactionLevel'), 'icon' => 'smile'],
                            'level_2' => ['title' => lang('Hr.learningLevel'), 'icon' => 'book-open'],
                            'level_3' => ['title' => lang('Hr.applicationLevel'), 'icon' => 'zap'],
                            'level_4' => ['title' => lang('Hr.behaviorLevel'), 'icon' => 'users'],
                            'level_5' => ['title' => lang('Hr.resultsLevel'), 'icon' => 'trending-up']
                        ];

                        $counter = 1;
                        foreach ($levelNames as $levelKey => $data):
                            if (empty($uniqueQuestions[$levelKey])) continue;
                        ?>
                            <div class="level-section level-<?= $counter ?>">
                                <span class="level-badge">Level <?= $counter ?></span>
                                <h6 class="level-title">
                                    <i data-lucide="<?= $data['icon'] ?>" size="18" class="text-muted"></i>
                                    <?= esc($data['title']) ?>
                                </h6>

                                <?php foreach ($uniqueQuestions[$levelKey] as $question): ?>
                                    <div class="mb-4">
                                        <label class="form-label text-muted fw-semibold small mb-2"><?= esc($question) ?></label>
                                        <div class="display-box">
                                            <?= isset($employeeAnswers[$levelKey][$question]) && !empty($employeeAnswers[$levelKey][$question]) 
                                                ? esc($employeeAnswers[$levelKey][$question]) 
                                                : '<i class="text-muted italic">No feedback provided.</i>' 
                                            ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php $counter++; endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i data-lucide="eye-off" size="48" class="text-muted mb-3"></i>
                        <p class="text-muted"><?= lang('Hr.noEvaluationAvailable') ?></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-close-modal" onclick="closeModal()">
                    <?= lang('Hr.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>



<script>
    // Initialize Lucide Icons
    lucide.createIcons();
</script>