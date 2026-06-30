<?php
if (!function_exists('asTimeAgo')) {
    function asTimeAgo($datetime)
    {
        if (!$datetime) {
            return '—';
        }
        $diff = time() - strtotime($datetime);
        if ($diff < 60)    return 'just now';
        if ($diff < 3600)  return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';
        if ($diff < 604800) return floor($diff / 86400) . 'd ago';

        return date('M j, Y', strtotime($datetime));
    }
}
?>

<?php if (empty($aftersales)) : ?>
    <div class="as-table-card">
        <div class="as-empty">
            <i class="fa-regular fa-folder-open"></i>
            <p>No after-sales cases match your filters.</p>
        </div>
    </div>
<?php else : ?>
    <div class="as-table-card">
        <table class="as-table">
            <thead>
                <tr>
                    <th>Case</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned to</th>
                    <th>Last activity</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $priorityMap = ['Low' => 'b-gray', 'Medium' => 'b-blue', 'High' => 'b-amber', 'Urgent' => 'b-red'];
                $statusMap   = ['Open' => 'b-blue', 'In Progress' => 'b-amber', 'Closed' => 'b-green'];
                $typeIcon    = ['Warranty' => 'fa-shield-halved', 'Service' => 'fa-screwdriver-wrench', 'Complaint' => 'fa-triangle-exclamation'];
                ?>
                <?php foreach ($aftersales as $row) :
                    $staffName   = trim(($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? ''));
                    $initials    = strtoupper(substr($row['staff_first_name'] ?? '', 0, 1) . substr($row['staff_last_name'] ?? '', 0, 1));
                    $vehicleText = trim(($row['vehicle_brand'] ?? '') . ' ' . ($row['vehicle_model'] ?? ''));
                ?>
                <tr>
                    <td>
                        <a class="as-row-link" href="<?= $adminLink ?>view/<?= esc($row['hash_id']) ?>">
                            <div class="as-cust">
                                <i class="fa-solid <?= $typeIcon[$row['request_type']] ?? 'fa-file' ?>" style="margin-right:6px; color:var(--as-subtle);"></i>
                                <?= esc($row['request_type']) ?>
                            </div>
                            <div class="as-case-id">#<?= esc(substr($row['hash_id'], 0, 8)) ?></div>
                        </a>
                    </td>
                    <td>
                        <a class="as-row-link" href="<?= $adminLink ?>view/<?= esc($row['hash_id']) ?>">
                            <div class="as-cust"><?= esc($row['customer_name'] ?? '—') ?></div>
                            <div class="as-sub"><?= esc($row['customer_phone'] ?? '') ?></div>
                        </a>
                    </td>
                    <td>
                        <div><?= esc($vehicleText ?: '—') ?></div>
                        <div class="as-sub"><?= esc($row['plate_number'] ?? '') ?></div>
                    </td>
                    <td><span class="as-badge <?= $priorityMap[$row['priority']] ?? 'b-gray' ?>"><?= esc($row['priority']) ?></span></td>
                    <td><span class="as-badge <?= $statusMap[$row['status']] ?? 'b-gray' ?>"><?= esc($row['status']) ?></span></td>
                    <td>
                        <?php if ($staffName) : ?>
                            <div class="as-staff"><span class="as-avatar"><?= esc($initials ?: '?') ?></span><?= esc($staffName) ?></div>
                        <?php else : ?>
                            <span class="as-sub">Unassigned</span>
                        <?php endif; ?>
                    </td>
                    <td class="as-sub"><?= esc(asTimeAgo($row['last_activity_at'] ?? $row['created_at'])) ?></td>
                    <td>
                        <a class="as-action" href="<?= $adminLink ?>view/<?= esc($row['hash_id']) ?>" title="View case">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>