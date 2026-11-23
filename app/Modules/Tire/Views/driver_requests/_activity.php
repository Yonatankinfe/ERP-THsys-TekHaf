<?php
$activities = $activities ?? [];
$compact = ! empty($compact);
$counts = ['status' => 0, 'updates' => 0, 'comments' => 0];
$categoryFor = static function (object $activity): string {
    if (strtoupper((string) ($activity->action_type ?? '')) === 'COMMENT_ADDED') return 'comments';
    if (($activity->field_changed ?? null) === 'status' || ! empty($activity->old_value) || ! empty($activity->new_value)) return 'status';
    return 'updates';
};
foreach ($activities as $activity) $counts[$categoryFor($activity)]++;
$actionLabel = static function (string $action): string {
    return match (strtoupper($action)) {
        'REQUEST_CREATED' => 'Draft created',
        'DRAFT_UPDATED' => 'Draft updated',
        'DRAFT_DELETED' => 'Draft deleted',
        'REQUEST_SUBMITTED' => 'Request submitted',
        'REQUEST_CANCELLED' => 'Request cancelled',
        'COMMENT_ADDED' => 'Comment added',
        'INSPECTION_COMPLETED' => 'Inspection completed',
        'VERIFIED' => 'Request verified',
        'APPROVED' => 'Request approved',
        'REJECTED' => 'Request rejected',
        'COMPLETED' => 'Request completed',
        'EXECUTED' => 'Work started',
        default => ucfirst(strtolower(str_replace('_', ' ', $action))),
    };
};
$actionIcon = static function (string $action): string {
    return match (strtoupper($action)) {
        'REQUEST_CREATED' => 'fa-file-alt',
        'REQUEST_SUBMITTED' => 'fa-paper-plane',
        'COMMENT_ADDED' => 'fa-comment',
        'INSPECTION_COMPLETED' => 'fa-clipboard-check',
        'REQUEST_CANCELLED', 'DRAFT_DELETED', 'REJECTED' => 'fa-ban',
        'APPROVED', 'COMPLETED' => 'fa-check',
        default => 'fa-pen',
    };
};
$statusLabel = static fn (?string $status): string => $status === null || $status === ''
    ? '—'
    : \App\Modules\Tire\Constants\TireRequestStatus::label($status);
?>
<?php if ($activities === []): ?>
    <div class="tr-activity-empty">
        <span><i class="fas fa-history" aria-hidden="true"></i></span>
        <strong>No activity yet</strong>
        <small>Updates will appear here as this tire request moves through review.</small>
    </div>
<?php else: ?>
    <div class="tr-activity-root" data-tr-activity-root>
        <?php if (! $compact): ?>
            <div class="tr-activity-filters" role="group" aria-label="Filter request activity">
                <button type="button" class="is-active" data-tr-activity-filter="all" aria-pressed="true">All <span><?= number_format(count($activities)) ?></span></button>
                <?php foreach (['status' => 'Status', 'updates' => 'Updates', 'comments' => 'Comments'] as $key => $label): ?>
                    <?php if ($counts[$key] > 0): ?><button type="button" data-tr-activity-filter="<?= esc($key) ?>" aria-pressed="false"><?= esc($label) ?> <span><?= number_format($counts[$key]) ?></span></button><?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <ol class="tr-activity-feed <?= $compact ? 'is-compact' : '' ?>">
            <?php foreach ($activities as $activity):
                $action = strtoupper((string) ($activity->action_type ?? 'UPDATED'));
                $category = $categoryFor($activity);
                $createdAt = (string) ($activity->created_at ?? '');
                $actor = trim((string) ($activity->user_name ?? 'System')) ?: 'System';
                $timestamp = $createdAt !== '' && strtotime($createdAt) !== false ? date('M j, Y · g:i a', strtotime($createdAt)) : 'Time unavailable';
            ?>
                <li class="tr-activity-entry" data-tr-activity-entry data-category="<?= esc($category) ?>">
                    <span class="tr-activity-rail"><i class="fas <?= esc($actionIcon($action)) ?>" aria-hidden="true"></i></span>
                    <div class="tr-activity-content">
                        <div class="tr-activity-heading">
                            <strong><?= esc($actor) ?></strong>
                            <span><?= esc($actionLabel($action)) ?></span>
                            <time datetime="<?= esc($createdAt) ?>"><?= esc($timestamp) ?></time>
                        </div>
                        <?php if (($activity->field_changed ?? null) === 'status' && (($activity->old_value ?? null) !== null || ($activity->new_value ?? null) !== null)): ?>
                            <div class="tr-activity-status-change"><span class="tr-badge tr-badge--grey"><?= esc($statusLabel($activity->old_value ?? null)) ?></span><i class="fas fa-arrow-right" aria-hidden="true"></i><span class="tr-badge tr-badge--blue"><?= esc($statusLabel($activity->new_value ?? null)) ?></span></div>
                        <?php endif; ?>
                        <?php if (! empty($activity->comment)): ?><p class="tr-activity-note <?= $category === 'comments' ? 'is-comment' : '' ?>"><?= nl2br(esc($activity->comment)) ?></p><?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
    <?php if (! $compact): ?>
        <script>
        (() => {
            document.querySelectorAll('[data-tr-activity-root]:not([data-bound])').forEach((root) => {
                root.dataset.bound = '1';
                root.addEventListener('click', (event) => {
                    const button = event.target.closest('[data-tr-activity-filter]');
                    if (!button) return;
                    const filter = button.dataset.trActivityFilter;
                    root.querySelectorAll('[data-tr-activity-filter]').forEach((item) => {
                        const active = item === button;
                        item.classList.toggle('is-active', active);
                        item.setAttribute('aria-pressed', active ? 'true' : 'false');
                    });
                    root.querySelectorAll('[data-tr-activity-entry]').forEach((entry) => {
                        entry.hidden = filter !== 'all' && entry.dataset.category !== filter;
                    });
                });
            });
        })();
        </script>
    <?php endif; ?>
<?php endif; ?>
