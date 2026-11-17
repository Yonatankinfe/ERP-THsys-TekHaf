<?php
/**
 * Leave activity timeline, styled to match the After Sales and Tire Masters feeds.
 * Expects newest-first rows from LeaveActivitiesModel::getForLeave().
 */

$activities = $activities ?? [];
$compact = ! empty($compact);
$activityCount = count($activities);

$actionMeta = [
    'created'       => ['icon' => 'file-plus',   'tone' => 'secondary', 'category' => 'updates', 'label' => lang('Hr.draftCreated')],
    'edited'        => ['icon' => 'pencil',      'tone' => 'info',      'category' => 'updates', 'label' => lang('Hr.requestEdited')],
    'submitted'     => ['icon' => 'send',        'tone' => 'primary',   'category' => 'status',  'label' => lang('Hr.submittedForApproval')],
    'approved'      => ['icon' => 'check',       'tone' => 'success',   'category' => 'status',  'label' => lang('Hr.approved')],
    'rejected'      => ['icon' => 'x',           'tone' => 'danger',    'category' => 'status',  'label' => lang('Hr.rejected')],
    'back_to_draft' => ['icon' => 'undo-2',      'tone' => 'warning',   'category' => 'status',  'label' => lang('Hr.sentBackToDraft')],
];

$statusMeta = [
    'draft'    => ['label' => lang('Hr.statusDraft'), 'tone' => 'secondary'],
    'pending'  => ['label' => lang('Hr.pending'),     'tone' => 'warning'],
    'approved' => ['label' => lang('Hr.approved'),    'tone' => 'success'],
    'rejected' => ['label' => lang('Hr.rejected'),    'tone' => 'danger'],
];

$statusInfo = static function (?string $status) use ($statusMeta): array {
    $status = strtolower((string) $status);
    return $statusMeta[$status] ?? [
        'label' => $status !== '' ? ucfirst(str_replace('_', ' ', $status)) : '—',
        'tone' => 'muted',
    ];
};

$relativeTime = static function ($timestamp): string {
    if (empty($timestamp) || ($time = strtotime((string) $timestamp)) === false) {
        return '—';
    }

    $difference = max(0, time() - $time);
    if ($difference < 90) {
        return lang('Hr.justNow');
    }
    if ($difference < 3600) {
        return (int) floor($difference / 60) . ' min ago';
    }
    if ($difference < 86400) {
        return (int) floor($difference / 3600) . ' hr ago';
    }
    if ($difference < 604800) {
        $days = (int) floor($difference / 86400);
        return $days . ($days === 1 ? ' day ago' : ' days ago');
    }

    return date('M j, Y', $time);
};

$dayLabel = static function (?string $timestamp): string {
    if (empty($timestamp) || ($time = strtotime($timestamp)) === false) {
        return lang('Hr.leaveActivityUnknownDate');
    }

    $day = date('Y-m-d', $time);
    if ($day === date('Y-m-d')) {
        return lang('Hr.leaveActivityToday');
    }
    if ($day === date('Y-m-d', strtotime('-1 day'))) {
        return lang('Hr.leaveActivityYesterday');
    }

    return date('M j, Y', $time);
};

$categoryCounts = ['status' => 0, 'updates' => 0];
foreach ($activities as $activity) {
    $meta = $actionMeta[$activity->action] ?? ['category' => 'updates'];
    $categoryCounts[$meta['category']]++;
}
?>

<?php if ($activityCount === 0): ?>
    <div class="lv-af-empty">
        <span class="lv-af-empty-icon"><i data-lucide="history"></i></span>
        <strong><?= lang('Hr.noActivityYet') ?></strong>
        <small><?= lang('Hr.leaveActivityHint') ?></small>
    </div>
<?php else: ?>
    <div class="lv-af-root" data-lv-af-root data-filter="all">
        <div class="lv-af-toolbar" role="group" aria-label="<?= esc(lang('Hr.leaveActivityFilterLabel')) ?>">
            <button type="button" class="lv-af-pill is-active" data-lv-af-filter="all" aria-pressed="true">
                <?= lang('Hr.leaveActivityAll') ?><span><?= number_format($activityCount) ?></span>
            </button>
            <?php if ($categoryCounts['status'] > 0): ?>
                <button type="button" class="lv-af-pill" data-lv-af-filter="status" aria-pressed="false">
                    <?= lang('Hr.leaveActivityStatus') ?><span><?= number_format($categoryCounts['status']) ?></span>
                </button>
            <?php endif; ?>
            <?php if ($categoryCounts['updates'] > 0): ?>
                <button type="button" class="lv-af-pill" data-lv-af-filter="updates" aria-pressed="false">
                    <?= lang('Hr.leaveActivityUpdates') ?><span><?= number_format($categoryCounts['updates']) ?></span>
                </button>
            <?php endif; ?>
        </div>

        <div class="lv-af-body <?= $compact ? 'is-compact' : '' ?>">
            <div class="lv-af-feed">
                <?php $currentDay = null; $groupOpen = false; $lastIndex = $activityCount - 1; ?>
                <?php foreach ($activities as $index => $activity): ?>
                    <?php
                        $meta = $actionMeta[$activity->action] ?? [
                            'icon' => 'activity', 'tone' => 'secondary', 'category' => 'updates',
                            'label' => ucfirst(str_replace('_', ' ', (string) $activity->action)),
                        ];
                        $timestamp = $activity->created_at ?? null;
                        $parsedTime = $timestamp ? strtotime((string) $timestamp) : false;
                        $dayKey = $parsedTime === false ? 'unknown' : date('Y-m-d', $parsedTime);
                        $performer = '';
                        if (! empty($activity->performed_by_name)) {
                            $performer = (string) $activity->performed_by_name;
                        } elseif (! empty($activity->performer_first_name)) {
                            $performer = trim(($activity->performer_first_name ?? '') . ' ' . ($activity->performer_last_name ?? ''));
                        } else {
                            $performer = lang('Hr.leaveActivityUnknownActor');
                        }
                        $fromStatus = $statusInfo($activity->from_status ?? null);
                        $toStatus = $statusInfo($activity->to_status ?? null);
                    ?>

                    <?php if ($dayKey !== $currentDay): ?>
                        <?php if ($groupOpen): ?></div><?php endif; ?>
                        <div class="lv-af-day-group" data-lv-af-day-group>
                            <div class="lv-af-day">
                                <span></span><time><?= esc($dayLabel($timestamp ? (string) $timestamp : null)) ?></time><span></span>
                            </div>
                        <?php $currentDay = $dayKey; $groupOpen = true; ?>
                    <?php endif; ?>

                    <?php $comment = $activity->comment ?? null; ?>
                    <article class="lv-af-entry" data-lv-af-entry data-category="<?= esc($meta['category']) ?>">
                        <?php if ($index !== $lastIndex): ?><span class="lv-af-line" aria-hidden="true"></span><?php endif; ?>
                        <span class="lv-af-dot is-<?= esc($meta['tone']) ?>" aria-hidden="true">
                            <i data-lucide="<?= esc($meta['icon']) ?>"></i>
                        </span>
                        <div class="lv-af-content">
                            <div class="lv-af-row">
                                <strong class="lv-af-actor"><?= esc($performer) ?></strong>
                                <span class="lv-af-action"><?= esc($meta['label']) ?></span>
                                <?php if ($parsedTime !== false): ?>
                                    <time class="lv-af-time" datetime="<?= esc(date(DATE_ATOM, $parsedTime)) ?>" title="<?= esc(date('d M Y, H:i', $parsedTime)) ?>"><?= esc($relativeTime($timestamp)) ?></time>
                                <?php else: ?>
                                    <span class="lv-af-time">—</span>
                                <?php endif; ?>
                            </div>

                            <?php if (! empty($activity->from_status) || ! empty($activity->to_status)): ?>
                                <div class="lv-af-detail is-status">
                                    <span class="lv-af-status is-<?= esc($fromStatus['tone']) ?>"><?= esc($fromStatus['label']) ?></span>
                                    <i data-lucide="arrow-right"></i>
                                    <span class="lv-af-status is-<?= esc($toStatus['tone']) ?>"><?= esc($toStatus['label']) ?></span>
                                </div>
                            <?php endif; ?>

                            <?php if ($comment !== null && $comment !== ''): ?>
                                <div class="lv-af-detail is-comment"><i data-lucide="quote"></i><?= nl2br(esc($comment)) ?></div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if ($groupOpen): ?></div><?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<style>
    .lv-af-root { --lv-af-blue: var(--erp-primary); --lv-af-border: var(--erp-border); --lv-af-muted: var(--erp-text-muted); --lv-af-wash: var(--erp-surface-variant); color: var(--erp-text); font: inherit; }
    .lv-af-toolbar { display: flex; flex-wrap: wrap; gap: 7px; padding: 12px 0 15px; border-bottom: 1px solid var(--erp-border); }
    .lv-af-pill { display: inline-flex; align-items: center; gap: 7px; min-height: 36px; padding: 5px 11px; border: 1px solid var(--lv-af-border); border-radius: var(--erp-radius-pill); color: var(--erp-text-muted); background: transparent; font: inherit; font-size: .8125rem; cursor: pointer; }
    .lv-af-pill:focus-visible { outline: 2px solid var(--erp-primary); outline-offset: 2px; }
    .lv-af-pill.is-active { color: var(--lv-af-blue); border-color: var(--erp-primary-border); background: var(--erp-primary-tint-strong); }
    .lv-af-pill span { color: var(--erp-text-disabled); font-size: .75rem; font-weight: 500; }
    .lv-af-pill.is-active span { color: var(--lv-af-blue); }
    .lv-af-body { max-height: 560px; overflow-y: auto; padding: 18px 4px 8px; scrollbar-width: thin; scrollbar-color: var(--erp-border) transparent; }
    .lv-af-body.is-compact { max-height: 380px; padding: 14px 2px 6px; }
    .lv-af-feed { display: flex; flex-direction: column; }
    .lv-af-day-group[hidden], .lv-af-entry[hidden] { display: none !important; }
    .lv-af-day { display: flex; align-items: center; gap: 10px; margin: 2px 0 12px; }
    .lv-af-day span { flex: 1; height: 1px; background: var(--erp-border); }
    .lv-af-day time { color: var(--erp-text-disabled); font-size: .75rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
    .lv-af-entry { position: relative; display: flex; gap: 12px; }
    .lv-af-line { position: absolute; left: 15px; top: 34px; bottom: -2px; width: 2px; background: var(--erp-border); }
    .lv-af-dot { position: relative; z-index: 1; display: grid; place-items: center; width: 32px; height: 32px; flex: 0 0 auto; margin-top: 3px; border-radius: 50%; font-size: .8125rem; box-shadow: 0 0 0 4px var(--erp-surface); }
    .lv-af-dot i { width: 14px; height: 14px; }
    .lv-af-dot.is-success { color: var(--erp-success); background: var(--erp-success-tint); }
    .lv-af-dot.is-info, .lv-af-dot.is-primary { color: var(--erp-primary); background: var(--erp-primary-tint-strong); }
    .lv-af-dot.is-warning { color: var(--erp-warning); background: var(--erp-warning-tint); }
    .lv-af-dot.is-danger { color: var(--erp-danger); background: var(--erp-danger-tint); }
    .lv-af-dot.is-secondary { color: var(--erp-text-muted); background: var(--erp-surface-variant); }
    .lv-af-content { flex: 1; min-width: 0; padding: 2px 0 19px; }
    .lv-af-row { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .lv-af-actor, .lv-af-action { font-size: .875rem; }
    .lv-af-actor { color: var(--erp-text); font-weight: 500; }
    .lv-af-action { color: var(--erp-text-muted); }
    .lv-af-time { margin-left: auto; color: var(--erp-text-disabled); font-size: .8125rem; white-space: nowrap; }
    .lv-af-detail { display: flex; align-items: center; flex-wrap: wrap; gap: 7px; margin-top: 8px; padding: 9px 12px; border: 1px solid var(--erp-border); border-radius: var(--erp-radius-sm); color: var(--erp-text-muted); background: var(--erp-surface-variant); font-size: .875rem; line-height: 1.55; overflow-wrap: anywhere; }
    .lv-af-detail.is-status { margin-top: 7px; padding: 0; border: 0; border-radius: 0; background: transparent; }
    .lv-af-detail > i { width: 13px; height: 13px; color: var(--erp-text-disabled); }
    .lv-af-status { display: inline-flex; align-items: center; min-height: 24px; padding: 2px 9px; border-radius: var(--erp-radius-sm); font-size: .8125rem; font-weight: 500; }
    .lv-af-status.is-secondary, .lv-af-status.is-muted { color: var(--erp-text-muted); background: var(--erp-surface-variant); }
    .lv-af-status.is-warning { color: var(--erp-warning); background: var(--erp-warning-tint); }
    .lv-af-status.is-success { color: var(--erp-success); background: var(--erp-success-tint); }
    .lv-af-status.is-danger { color: var(--erp-danger); background: var(--erp-danger-tint); }
    .lv-af-detail.is-comment { position: relative; display: block; padding-left: 34px; border-left: 2px solid var(--erp-primary-border); background: var(--erp-primary-tint); }
    .lv-af-detail.is-comment > i { position: absolute; top: 12px; left: 12px; color: var(--erp-primary); }
    .lv-af-empty { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 24px 8px; text-align: center; color: var(--erp-text-disabled); }
    .lv-af-empty-icon { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 50%; color: var(--erp-primary); background: var(--erp-primary-tint-strong); }
    .lv-af-empty-icon i { width: 19px; height: 19px; }
    .lv-af-empty strong { color: var(--erp-text); font-size: .875rem; font-weight: 500; }
    .lv-af-empty small { color: var(--erp-text-muted); font-size: .8125rem; }
    @media (max-width: 575.98px) { .lv-af-body { padding: 14px 0 6px; } .lv-af-content { padding-bottom: 12px; } .lv-af-time { margin-left: 0; width: 100%; } }
</style>

<script>
(() => {
    document.querySelectorAll('[data-lv-af-root]').forEach((root) => {
        if (root.dataset.lvAfBound === '1') return;
        root.dataset.lvAfBound = '1';
        root.addEventListener('click', (event) => {
            const button = event.target.closest('[data-lv-af-filter]');
            if (!button || !root.contains(button)) return;
            const filter = button.dataset.lvAfFilter;
            root.dataset.filter = filter;
            root.querySelectorAll('[data-lv-af-filter]').forEach((pill) => {
                const active = pill === button;
                pill.classList.toggle('is-active', active);
                pill.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            root.querySelectorAll('[data-lv-af-day-group]').forEach((group) => {
                const entries = [...group.querySelectorAll('[data-lv-af-entry]')];
                let visibleCount = 0;
                entries.forEach((entry) => {
                    const visible = filter === 'all' || entry.dataset.category === filter;
                    entry.hidden = !visible;
                    if (visible) visibleCount++;
                });
                group.hidden = visibleCount === 0;
            });
        });
        if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
    });
})();
</script>
