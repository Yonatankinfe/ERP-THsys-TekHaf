<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-tasks me-2"></i><?= lang('Loans.approvalStatusHeading') ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="timeline">
            <?php foreach ($approvalHistory as $approval): ?>
                <?php
                $statusClass = [
                    'pending' => 'warning',
                    'approved' => 'success',
                    'rejected' => 'danger'
                ][$approval['status']] ?? 'secondary';
                
                $icon = [
                    'pending' => 'clock',
                    'approved' => 'check-circle',
                    'rejected' => 'times-circle'
                ][$approval['status']] ?? 'circle';
                
                $isCurrent = $approval['status'] === 'pending' && $canApprove && $approval['approval_level'] === $userApprovalLevel;
                ?>
                
                <div class="timeline-item <?= $isCurrent ? 'timeline-item-active' : '' ?>">
                    <div class="timeline-marker bg-<?= $statusClass ?>">
                        <i class="fas fa-<?= $icon ?> fa-fw"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <?= esc($approval['approval_level_label'] ?? '') ?>
                                <?php if ($isCurrent): ?>
                                    <span class="badge bg-primary ms-2"><?= lang('Loans.yourActionRequired') ?></span>
                                <?php endif; ?>
                            </h6>
                            <?php if ($approval['status'] !== 'pending'): ?>
                                <small class="text-muted">
                                    <?= date('M j, Y g:i A', strtotime($approval['updated_at'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($approval['status'] !== 'pending'): ?>
                            <div class="mt-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs me-2">
                                        <span class="avatar-initial rounded-circle bg-light text-dark">
                                            <?= strtoupper(substr($approval['first_name'] ?? '?', 0, 1)) ?>
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted">
                                            <?= ($approval['first_name'] ?? lang('Loans.unknownUser')) . ' ' . ($approval['last_name'] ?? '') ?>
                                            <?php if ($approval['job_title'] ?? false): ?>
                                                <span class="ms-2">•</span>
                                                <span class="ms-2"><?= $approval['job_title'] ?></span>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                
                                <?php if (!empty($approval['notes'])): ?>
                                    <div class="alert alert-light mt-2 mb-0">
                                        <small class="d-block text-muted mb-1"><?= lang('Loans.notesLabel') ?></small>
                                        <?= nl2br(htmlspecialchars($approval['notes'])) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 1.5rem;
    margin: 0 0 0 1rem;
    border-left: 2px solid #e9ecef;
}

.timeline-item {
    position: relative;
    padding-bottom: 1.5rem;
    padding-left: 1rem;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-item.timeline-item-active {
    padding-left: 1.5rem;
    margin-left: -0.5rem;
    border-left: 2px solid #0d6efd;
}

.timeline-marker {
    position: absolute;
    left: -1.5rem;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    z-index: 2;
}

.timeline-content {
    padding: 0.75rem 1rem;
    background: #f8f9fa;
    border-radius: 0.25rem;
    margin-bottom: 1rem;
}

.timeline-item-active .timeline-content {
    background: #f0f7ff;
    border: 1px solid #d0e3ff;
}

.avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
    font-weight: 500;
    font-size: 0.75rem;
    width: 2rem;
    height: 2rem;
    border-radius: 50%;
}

.avatar-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    font-size: 0.75rem;
}
</style>
