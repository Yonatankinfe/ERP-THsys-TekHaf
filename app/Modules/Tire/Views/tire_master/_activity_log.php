<?php
/*
 * Tire activity feed — used by the show page (Activity tab) and the edit
 * form. Renders the tire_activity_logs stream as an After-Sales style
 * activity card: filter pill bar, connector-dot timeline, day dividers
 * and an inline note composer. Data contract: rows with action_type,
 * field_changed, old_value, new_value, comment, changed_by_name,
 * changed_by and changed_at.
 */
$t = static function (string $key, string $default): string {
    $line = lang('Tire.' . $key);
    return $line !== 'Tire.' . $key ? $line : $default;
};

$activityHistory = $activityHistory ?? [];
$activityCount = count($activityHistory);

$activityFieldLabelForLog = static fn (?string $field): string => match ($field) {
    'serial_no' => lang('Tire.serialNumber'),
    'barcode' => lang('Tire.barcode'),
    'lifecycle_status' => lang('Tire.status'),
    'condition_status' => lang('Tire.condition'),
    'warehouse_location_id' => lang('Tire.storeLocation'),
    'current_vehicle_id' => lang('Tire.currentVehicleTrailer'),
    'current_position_id' => lang('Tire.currentPosition'),
    'tire_type_id' => lang('Tire.tireType'),
    'tire_specification_id' => lang('Tire.tireType'),
    'tire_brand_id' => lang('Tire.brand'),
    'item_id' => lang('Tire.inventoryItem'),
    'supplier_id' => lang('Tire.supplier'),
    'remarks' => lang('Tire.remark'),
    'purchase_cost' => lang('Tire.purchaseCost'),
    'manufacture_date' => lang('Tire.manufactureDate'),
    'purchase_date' => lang('Tire.purchaseDate'),
    'received_date' => lang('Tire.receivedDate'),
    'initial_tread_depth' => lang('Tire.initialTreadDepth'),
    'latest_tread_depth' => lang('Tire.latestTreadDepth'),
    'latest_pressure_bar' => lang('Tire.latestPressure'),
    default => $field === null || $field === '' ? '—' : ucwords(str_replace('_', ' ', $field)),
};

$activityCategoryForLog = static fn (string $action): string => match (strtoupper($action)) {
    'STATUS_CHANGED', 'TIRE_DEACTIVATED' => 'status',
    'CONDITION_CHANGED' => 'condition',
    'STORE_LOCATION_CHANGED' => 'location',
    'TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED' => 'vehicle',
    'COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED' => 'comment',
    default => 'update',
};

$activityToneForLog = static fn (string $action): string => match (strtoupper($action)) {
    'TIRE_CREATED' => 'success',
    'COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED' => 'purple',
    'TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED' => 'info',
    'STATUS_CHANGED', 'CONDITION_CHANGED', 'LONG_STORAGE_FLAGGED' => 'warning',
    'TIRE_SCRAPPED' => 'danger',
    default => 'secondary',
};

$activityIconForLog = static fn (string $action): string => match (strtoupper($action)) {
    'TIRE_CREATED' => 'fa-circle-plus',
    'STATUS_CHANGED', 'TIRE_SCRAPPED' => 'fa-arrows-rotate',
    'STORE_LOCATION_CHANGED' => 'fa-location-dot',
    'CONDITION_CHANGED' => 'fa-circle-check',
    'TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED' => 'fa-truck-moving',
    'COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED' => 'fa-comment-dots',
    'TIRE_DEACTIVATED' => 'fa-box-archive',
    default => 'fa-pen',
};

/* Relative times + day headers for a scannable feed. */
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));
$relTimeForLog = static function (string $ts) use ($t): string {
    $time = strtotime($ts);
    if ($time === false) {
        return (string) $ts;
    }
    $diff = max(0, time() - $time);
    if ($diff < 90) {
        return $t('activityJustNow', 'Just now');
    }
    if ($diff < 3600) {
        return sprintf($t('activityMinutesAgo', '%d min ago'), max(1, (int) floor($diff / 60)));
    }
    if ($diff < 86400) {
        return sprintf($t('activityHoursAgo', '%d h ago'), max(1, (int) floor($diff / 3600)));
    }
    return sprintf($t('activityDaysAgo', '%d d ago'), max(1, (int) floor($diff / 86400)));
};
$dayLabelForLog = static function (string $ts) use ($today, $yesterday, $t): string {
    $day = date('Y-m-d', strtotime($ts));
    if ($day === $today) {
        return $t('activityToday', 'Today');
    }
    if ($day === $yesterday) {
        return $t('activityYesterday', 'Yesterday');
    }
    return $day !== '' ? date('M j, Y', strtotime($ts)) : '—';
};

$chipLabelForLog = static fn (string $category): string => match ($category) {
    'status' => $t('activityFilterStatus', 'Status'),
    'condition' => $t('activityFilterCondition', 'Condition'),
    'location' => $t('activityFilterLocation', 'Location'),
    'vehicle' => $t('activityFilterVehicle', 'Vehicle'),
    'comment' => $t('activityFilterComments', 'Comments'),
    default => $t('activityFilterUpdates', 'Updates'),
};

$presentCategories = array_keys(array_count_values(array_map(
    static fn ($activity): string => $activityCategoryForLog((string) $activity->action_type),
    $activityHistory
)));
$categoryCounts = [];
foreach ($activityHistory as $activity) {
    $category = $activityCategoryForLog((string) $activity->action_type);
    $categoryCounts[$category] = ($categoryCounts[$category] ?? 0) + 1;
}

/* Composer avatar initials (After-Sales footer avatar). */
$composerUser = auth()->user();
$composerInitials = '';
if ($composerUser !== null) {
    $commaFirst = (string) ($composerUser->first_name ?? '');
    $commaLast = (string) ($composerUser->last_name ?? '');
    $composerInitials = strtoupper(mb_substr($commaFirst, 0, 1) . mb_substr($commaLast, 0, 1));
}
$composerInitials = $composerInitials !== '' ? $composerInitials : '+';

$extraAfter = 12;
$hasEntries = $activityCount > 0;
?>
<div class="tma-root" id="tire-activity-feed" data-filter="all">
    <section class="tma-card" aria-labelledby="tire-activity-title">
        <header class="tma-card-hd">
            <div class="tma-card-hd-left">
                <span class="tma-card-icon"><i class="fas fa-clock-rotate-left" aria-hidden="true"></i></span>
                <h2 class="tma-card-title" id="tire-activity-title"><?= esc(lang('Tire.tireActivity')) ?></h2>
            </div>
            <span class="tma-card-count"><i class="fas fa-bolt" aria-hidden="true"></i><?= number_format($activityCount) ?> <?= esc(lang($activityCount === 1 ? 'Tire.activityEntry' : 'Tire.activityEntries')) ?></span>
        </header>

        <?php if (! $hasEntries): ?>
            <div class="tma-body">
                <div class="tma-empty">
                    <i class="fas fa-clock-rotate-left" aria-hidden="true"></i>
                    <strong><?= esc(lang('Tire.noTireActivity')) ?></strong>
                    <small><?= esc(lang('Tire.activityLogHint')) ?></small>
                </div>
            </div>
        <?php else: ?>
            <div class="tma-toolbar" role="group" aria-label="<?= esc($t('activityFilterLabel', 'Filter activity')) ?>">
                <button type="button" class="tma-chip is-active" data-category="all">
                    <?= esc($t('activityFilterAll', 'All')) ?><span class="tma-chip-count"><?= number_format($activityCount) ?></span>
                </button>
                <?php foreach ($presentCategories as $category): ?>
                    <button type="button" class="tma-chip" data-category="<?= esc($category) ?>"><?= esc($chipLabelForLog($category)) ?><span class="tma-chip-count"><?= number_format($categoryCounts[$category] ?? 0) ?></span></button>
                <?php endforeach; ?>
            </div>

            <div class="tma-body">
                <div class="tma-feed">
                    <?php $currentDay = null; ?>
                    <?php $lastIdx = $activityCount - 1; ?>
                    <?php foreach ($activityHistory as $index => $activity): ?>
                        <?php
                        $action = (string) $activity->action_type;
                        $dayKey = date('Y-m-d', strtotime((string) $activity->changed_at));
                        $fieldLabel = $activityFieldLabelForLog($activity->field_changed ?? null);
                        $changedBy = ($activity->changed_by_name ?? '') !== ''
                            ? (string) $activity->changed_by_name
                            : (($activity->changed_by ?? null) !== null ? 'User #' . (int) $activity->changed_by : lang('Tire.systemLabel'));
                        $showOld = $activity->old_value !== null && $activity->old_value !== '';
                        $showNew = $activity->new_value !== null && $activity->new_value !== '';
                        ?>
                        <?php if ($dayKey !== $currentDay): $currentDay = $dayKey; ?>
                            <div class="tma-day" data-activity-day>
                                <span class="tma-day-line" aria-hidden="true"></span>
                                <time datetime="<?= esc($dayKey) ?>"><?= esc($dayLabelForLog((string) $activity->changed_at)) ?></time>
                                <span class="tma-day-line" aria-hidden="true"></span>
                            </div>
                        <?php endif; ?>
                        <article class="tma-entry <?= $index >= $extraAfter ? 'tma-entry--extra' : '' ?>" data-activity-entry data-category="<?= esc($activityCategoryForLog($action)) ?>">
                            <?php if ($index !== $lastIdx): ?><div class="tma-line" aria-hidden="true"></div><?php endif; ?>
                            <span class="tma-dot is-<?= esc($activityToneForLog($action)) ?>"><i class="fas <?= esc($activityIconForLog($action)) ?>" aria-hidden="true"></i></span>
                            <div class="tma-content">
                                <div class="tma-row">
                                    <strong class="tma-actor"><?= esc($changedBy) ?></strong>
                                    <span class="tma-action"><?= esc(ucwords(str_replace('_', ' ', $action))) ?></span>
                                    <?php if ($fieldLabel !== '—'): ?><span class="tma-field"><i class="fas fa-pen-to-square" aria-hidden="true"></i><?= esc($fieldLabel) ?></span><?php endif; ?>
                                    <time class="tma-time" datetime="<?= esc(date(DATE_ATOM, strtotime((string) $activity->changed_at))) ?>" title="<?= esc($activity->changed_at) ?>"><?= esc($relTimeForLog((string) $activity->changed_at)) ?></time>
                                </div>
                                <?php if ($showOld || $showNew): ?>
                                    <div class="tma-detail">
                                        <div class="tma-entry-change">
                                            <?php if ($showOld): ?><span class="tma-val tma-val--old"><?= esc($activity->old_value) ?></span><?php endif; ?>
                                            <?php if ($showOld && $showNew): ?><i class="fas fa-arrow-right-long" aria-hidden="true"></i><?php endif; ?>
                                            <?php if ($showNew): ?><span class="tma-val tma-val--new"><?= esc($activity->new_value) ?></span><?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if (($activity->comment ?? '') !== '' && $activity->comment !== null): ?>
                                    <div class="tma-detail tma-detail--comment"><i class="fas fa-quote-left" aria-hidden="true"></i><?= nl2br(esc($activity->comment)) ?></div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <?php if ($activityCount > $extraAfter): ?>
                    <button type="button" class="tma-more-btn" data-activity-more>
                        <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        <span data-activity-more-label><?= esc($t('activityShowAll', 'Show all')) ?> <?= number_format($activityCount) ?></span>
                    </button>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($canCommentActivity) && ! empty($activityTireHashId)): ?>
            <form class="tma-footer" method="post" action="<?= url_to('tire-master-activity-comment', $activityTireHashId) ?>" hx-post="<?= url_to('tire-master-activity-comment', $activityTireHashId) ?>" hx-target="#tire-activity-feed" hx-swap="outerHTML" hx-disabled-elt="find button[type='submit']" novalidate>
                <?= csrf_field() ?>
                <span class="tma-avatar" aria-hidden="true"><?= esc($composerInitials) ?></span>
                <label class="visually-hidden" for="tire-activity-comment"><?= esc(lang('Tire.activityComment')) ?></label>
                <input type="text" class="tma-note" id="tire-activity-comment" name="comment" maxlength="2000" placeholder="<?= esc(lang('Tire.activityCommentPlaceholder')) ?>" required>
                <button class="btn btn-primary btn-sm rounded-pill" type="submit"><?= esc($t('activitySend', 'Send')) ?></button>
            </form>
        <?php endif; ?>
    </section>
</div>
<script>
(() => {
    'use strict';

    const root = document.getElementById('tire-activity-feed');
    if (!root || root.dataset.tmaBound === '1') return;
    root.dataset.tmaBound = '1';

    if (!document.body.dataset.tmaResponseBound) {
        document.body.dataset.tmaResponseBound = '1';
        document.body.addEventListener('htmx:beforeSwap', (event) => {
            if (event.detail.xhr.status === 422 && event.detail.target?.id === 'tire-activity-feed') {
                event.detail.shouldSwap = true;
            }
        });
    }

    const chips = Array.from(root.querySelectorAll('.tma-chip'));
    const entries = Array.from(root.querySelectorAll('[data-activity-entry]'));
    const days = Array.from(root.querySelectorAll('[data-activity-day]'));
    const moreButton = root.querySelector('[data-activity-more]');
    const moreLabel = moreButton?.querySelector('[data-activity-more-label]');
    const moreIcon = moreButton?.querySelector('i');
    const labelShowAll = <?= json_encode($t('activityShowAll', 'Show all')) ?>;
    const labelShowLess = <?= json_encode($t('activityShowLess', 'Show less')) ?>;
    const entryCount = <?= json_encode($activityCount) ?>;

    const currentFilter = () => root.dataset.filter || 'all';
    const isExpanded = () => root.dataset.expanded === '1';

    const apply = () => {
        const filter = currentFilter();
        const expanded = isExpanded();
        entries.forEach((entry) => {
            const matches = filter === 'all' || entry.dataset.category === filter;
            const overflow = entry.classList.contains('tma-entry--extra');
            entry.hidden = !(matches && (expanded || filter !== 'all' || !overflow));
        });
        days.forEach((day) => {
            let sibling = day.nextElementSibling;
            let visible = false;
            while (sibling && !sibling.hasAttribute('data-activity-day')) {
                if (!sibling.hidden) visible = true;
                sibling = sibling.nextElementSibling;
            }
            day.hidden = !visible;
        });
        if (moreButton) {
            moreButton.hidden = filter !== 'all';
            if (moreLabel) moreLabel.textContent = expanded ? `${labelShowLess}` : `${labelShowAll} ${entryCount}`;
            moreIcon?.classList.toggle('is-open', expanded);
        }
    };

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            root.classList.add('tma-armed');
            root.dataset.filter = chip.classList.contains('is-active') ? 'all' : chip.dataset.category;
            chips.forEach((item) => {
                item.classList.toggle('is-active', item.dataset.category === root.dataset.filter);
            });
            apply();
        });
    });

    moreButton?.addEventListener('click', () => {
        root.classList.add('tma-armed');
        root.dataset.expanded = isExpanded() ? '0' : '1';
        apply();
    });

    apply();
})();
</script>
