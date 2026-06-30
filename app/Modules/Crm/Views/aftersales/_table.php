<?php
if (!function_exists('asTimeAgo')) {
    function asTimeAgo($datetime)
    {
        if (!$datetime) {
            return '—';
        }
        $diff = time() - strtotime($datetime);
        if ($diff < 60)     return 'just now';
        if ($diff < 3600)   return floor($diff / 60) . 'm ago';
        if ($diff < 86400)  return floor($diff / 3600) . 'h ago';
        if ($diff < 604800) return floor($diff / 86400) . 'd ago';

        return date('M j, Y', strtotime($datetime));
    }
}

if (!function_exists('asInitials')) {
    function asInitials($first, $last)
    {
        $initials = strtoupper(substr(trim((string) $first), 0, 1) . substr(trim((string) $last), 0, 1));
        return $initials !== '' ? $initials : '?';
    }
}

if (!function_exists('asAvatarColor')) {
    function asAvatarColor($seed)
    {
        $palette = ['#2F6FED', '#1AA053', '#D98A00', '#7B5FE0', '#E0383B', '#0EA5A4'];
        $index   = $seed !== '' ? (ord($seed[0]) % count($palette)) : 0;
        return $palette[$index];
    }
}

$typeMeta = [
    'Warranty'  => ['icon' => 'shield-check',        'cls' => 'bg-primary-subtle text-primary'],
    'Service'   => ['icon' => 'wrench',               'cls' => 'bg-info-subtle text-info-emphasis'],
    'Complaint' => ['icon' => 'triangle-alert',        'cls' => 'bg-danger-subtle text-danger'],
];
$priorityMeta = [
    'Low'    => '#8A8F9A',
    'Medium' => '#2F6FED',
    'High'   => '#D98A00',
    'Urgent' => '#E0383B',
];
$statusBadge = [
    'Open'        => 'bg-primary',
    'In Progress' => 'bg-warning text-dark',
    'Closed'      => 'bg-success',
];

$grouped = ['Open' => [], 'In Progress' => [], 'Closed' => []];
foreach ($aftersales as $row) {
    $grouped[$row['status'] ?? 'Open'][] = $row;
}
?>

<?php if (empty($aftersales)) : ?>

    <div class="as-table-card card">
        <div class="as-empty">
            <i data-lucide="folder-open"></i>
            <p>No cases match your filters yet. Try widening the search or clearing a filter.</p>
        </div>
    </div>

<?php else : ?>

    <div class="text-muted small mb-2"><?= count($aftersales) ?> case<?= count($aftersales) === 1 ? '' : 's' ?></div>

    <!-- ==================== TABLE VIEW ==================== -->
    <div class="as-view-panel" data-mode="table">
        <div class="as-table-card card">
            <div class="table-responsive">
                <table class="table as-table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Case</th>
                            <th>Customer</th>
                            <th>Vehicle</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Assigned to</th>
                            <th>Last activity</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aftersales as $row) :
                            $staffName   = trim(($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? ''));
                            $vehicleText = trim(($row['vehicle_brand'] ?? '') . ' ' . ($row['vehicle_model'] ?? ''));
                            $type        = $typeMeta[$row['request_type']] ?? ['icon' => 'file', 'cls' => 'bg-secondary-subtle text-secondary-emphasis'];
                            $prioColor   = $priorityMeta[$row['priority']] ?? '#8A8F9A';
                            $viewUrl     = $adminLink . 'view/' . esc($row['hash_id']);
                        ?>
                        <tr>
                            <td>
                                <a class="as-row-link" href="<?= $viewUrl ?>">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="as-type-icon <?= $type['cls'] ?>"><i data-lucide="<?= $type['icon'] ?>"></i></div>
                                        <div>
                                            <div class="as-cust"><?= esc($row['request_type']) ?></div>
                                            <div class="as-case-id">#<?= esc(substr($row['hash_id'], 0, 8)) ?></div>
                                        </div>
                                    </div>
                                </a>
                            </td>
                            <td>
                                <a class="as-row-link" href="<?= $viewUrl ?>">
                                    <div class="as-cust"><?= esc($row['customer_name'] ?? '—') ?></div>
                                    <div class="as-sub"><?= esc($row['customer_phone'] ?? '') ?></div>
                                </a>
                            </td>
                            <td>
                                <div><?= esc($vehicleText ?: '—') ?></div>
                                <?php if (!empty($row['plate_number'])) : ?>
                                    <div class="as-sub font-monospace"><?= esc($row['plate_number']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="as-priority">
                                    <span class="as-priority-dot <?= $row['priority'] === 'Urgent' ? 'pulse' : '' ?>" style="background:<?= $prioColor ?>"></span>
                                    <span style="color:<?= $prioColor ?>"><?= esc($row['priority']) ?></span>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?= $statusBadge[$row['status']] ?? 'bg-secondary' ?> rounded-pill px-3"><?= esc($row['status']) ?></span>
                            </td>
                            <td>
                                <?php if ($staffName) :
                                    $initials = asInitials($row['staff_first_name'] ?? '', $row['staff_last_name'] ?? '');
                                ?>
                                    <div class="as-staff">
                                        <span class="as-avatar" style="background:<?= asAvatarColor($initials) ?>"><?= esc($initials) ?></span>
                                        <span><?= esc($staffName) ?></span>
                                    </div>
                                <?php else : ?>
                                    <span class="as-unassigned">Unassigned</span>
                                <?php endif; ?>
                            </td>
                            <td class="as-sub" title="<?= esc($row['last_activity_at'] ?? $row['created_at'] ?? '') ?>">
                                <?= esc(asTimeAgo($row['last_activity_at'] ?? $row['created_at'])) ?>
                            </td>
                            <td class="text-end">
                                <a class="as-action-btn" href="<?= $viewUrl ?>" title="Open case">
                                    <i data-lucide="arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ==================== BOARD VIEW ==================== -->
    <div class="as-view-panel d-none" data-mode="board">
        <div class="as-board">
            <?php foreach ($grouped as $statusName => $rows) : ?>
                <div class="as-board-col">
                    <div class="as-board-col-head">
                        <span class="as-board-col-title"><?= esc($statusName) ?></span>
                        <span class="as-board-col-count"><?= count($rows) ?></span>
                    </div>

                    <?php if (empty($rows)) : ?>
                        <div class="as-board-empty">No cases here</div>
                    <?php endif; ?>

                    <?php foreach ($rows as $row) :
                        $staffName   = trim(($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? ''));
                        $vehicleText = trim(($row['vehicle_brand'] ?? '') . ' ' . ($row['vehicle_model'] ?? ''));
                        $type        = $typeMeta[$row['request_type']] ?? ['icon' => 'file', 'cls' => 'bg-secondary-subtle text-secondary-emphasis'];
                        $prioColor   = $priorityMeta[$row['priority']] ?? '#8A8F9A';
                        $viewUrl     = $adminLink . 'view/' . esc($row['hash_id']);
                    ?>
                        <a class="as-board-card" href="<?= $viewUrl ?>">
                            <div class="as-board-card-top">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="as-type-icon <?= $type['cls'] ?>" style="width:26px;height:26px;border-radius:8px;"><i data-lucide="<?= $type['icon'] ?>" style="width:13px;height:13px;"></i></span>
                                    <span class="as-case-id">#<?= esc(substr($row['hash_id'], 0, 8)) ?></span>
                                </span>
                                <span class="as-priority-dot <?= $row['priority'] === 'Urgent' ? 'pulse' : '' ?>" style="background:<?= $prioColor ?>" title="<?= esc($row['priority']) ?> priority"></span>
                            </div>
                            <div class="as-cust mb-1"><?= esc($row['customer_name'] ?? '—') ?></div>
                            <div class="as-sub mb-2"><?= esc($vehicleText ?: '—') ?></div>
                            <div class="d-flex align-items-center justify-content-between">
                                <?php if ($staffName) :
                                    $initials = asInitials($row['staff_first_name'] ?? '', $row['staff_last_name'] ?? '');
                                ?>
                                    <span class="as-avatar" style="width:24px;height:24px;font-size:.6rem;background:<?= asAvatarColor($initials) ?>" title="<?= esc($staffName) ?>"><?= esc($initials) ?></span>
                                <?php else : ?>
                                    <span class="as-unassigned" style="font-size:.72rem;">Unassigned</span>
                                <?php endif; ?>
                                <span class="as-sub"><?= esc(asTimeAgo($row['last_activity_at'] ?? $row['created_at'])) ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php endif; ?>