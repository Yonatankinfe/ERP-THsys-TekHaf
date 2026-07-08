<?php
if (!function_exists('asTimeAgo')) {
    function asTimeAgo($datetime)
    {
        if (!$datetime) {
            return '—';
        }
        $diff = time() - strtotime($datetime);
        if ($diff < 60)     return lang('Crm.justNow');
        if ($diff < 3600)   return floor($diff / 60) . lang('Crm.minutesAgo');
        if ($diff < 86400)  return floor($diff / 3600) . lang('Crm.hoursAgo');
        if ($diff < 604800) return floor($diff / 86400) . lang('Crm.daysAgo');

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
        $palette = ['#2563EB', '#059669', '#D97706', '#7C3AED', '#DC2626', '#0891B2'];
        $index   = $seed !== '' ? (ord($seed[0]) % count($palette)) : 0;
        return $palette[$index];
    }
}

/* ---------- Shared visual metadata ---------- */
$typeMeta = [
    'Warranty'  => ['icon' => 'shield-check', 'cls' => 'bg-primary-subtle text-primary'],
    'Service'   => ['icon' => 'wrench',       'cls' => 'bg-info-subtle text-info-emphasis'],
    'Complaint' => ['icon' => 'triangle-alert', 'cls' => 'bg-danger-subtle text-danger'],
];
$priorityMeta = [
    'Low'    => '#8A8F9A',
    'Medium' => '#2563EB',
    'High'   => '#D97706',
    'Urgent' => '#DC2626',
];
$statusMeta = [
    'Open'        => ['pill' => 'as-status-open',       'color' => '#2563EB'],
    'In Progress' => ['pill' => 'as-status-inprogress', 'color' => '#D97706'],
    'Closed'      => ['pill' => 'as-status-closed',     'color' => '#059669'],
];

$grouped = ['Open' => [], 'In Progress' => [], 'Closed' => []];
foreach ($aftersales as $row) {
    $grouped[$row['status'] ?? 'Open'][] = $row;
}

/* ---------- Sidebar aggregates (reflect the currently filtered list) ---------- */
$totalCount = count($aftersales);

$statusCounts = [
    'Open'        => count($grouped['Open']),
    'In Progress' => count($grouped['In Progress']),
    'Closed'      => count($grouped['Closed']),
];

$typeCounts = ['Warranty' => 0, 'Service' => 0, 'Complaint' => 0];
$priorityCounts = ['Low' => 0, 'Medium' => 0, 'High' => 0, 'Urgent' => 0];
foreach ($aftersales as $row) {
    if (isset($typeCounts[$row['request_type']])) {
        $typeCounts[$row['request_type']]++;
    }
    if (isset($priorityCounts[$row['priority']])) {
        $priorityCounts[$row['priority']]++;
    }
}
$maxTypeCount = max(1, ...array_values($typeCounts));
$maxPrioCount = max(1, ...array_values($priorityCounts));

/* ---------- Donut geometry ---------- */
$donutRadius       = 46;
$donutCircumference = 2 * M_PI * $donutRadius;
$donutCumulative    = 0;
?>

<div class="row g-3">
    <!-- ==================== MAIN COLUMN ==================== -->
    <div class="col-12 col-xl-9">

        <div class="d-flex align-items-center justify-content-between mb-2">
            <div class="text-muted small">
                <?= $totalCount ?> <?= lang('Crm.case') ?><?= $totalCount === 1 ? '' : 's' ?>
                <span id="as-selected-count" class="ms-2 fw-semibold text-primary d-none"></span>
            </div>
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm rounded-pill d-inline-flex align-items-center gap-1 dropdown-toggle"
                        type="button" id="as-export-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i data-lucide="download" style="width:14px;height:14px;"></i> <?= lang('Crm.export') ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><button class="dropdown-item d-flex align-items-center gap-2 as-export-btn" type="button" data-export="copy">
                        <i data-lucide="clipboard" style="width:14px;height:14px;"></i> <?= lang('Crm.copy') ?></button></li>
                    <li><button class="dropdown-item d-flex align-items-center gap-2 as-export-btn" type="button" data-export="csv">
                        <i data-lucide="file-text" style="width:14px;height:14px;"></i> <?= lang('Crm.csv') ?></button></li>
                    <li><button class="dropdown-item d-flex align-items-center gap-2 as-export-btn" type="button" data-export="excel">
                        <i data-lucide="file-spreadsheet" style="width:14px;height:14px;"></i> <?= lang('Crm.excel') ?></button></li>
                </ul>
            </div>
        </div>

        <?php if (empty($aftersales)) : ?>

            <div class="as-table-card card">
                <div class="as-empty">
                    <i data-lucide="folder-open"></i>
                    <p><?= lang('Crm.noCasesMatchFilters') ?></p>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" onclick="document.getElementById('as-clear-filters').click()"><?= lang('Crm.clearFilters') ?></button>
                </div>
            </div>

        <?php else : ?>

            <!-- ==================== TABLE VIEW ==================== -->
            <div class="as-view-panel" data-mode="table">
                <div class="as-table-card card">
                    <div class="table-responsive">
                        <table class="table as-table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <td><input type="checkbox" class="form-check-input as-row-checkbox" value="<?= esc($row['hash_id']) ?>"></td>
                                    <th><?= lang('Crm.case') ?></th>
                                    <th><?= lang('Crm.customer') ?></th>
                                    <th><?= lang('Crm.vehicle') ?></th>
                                    <th><?= lang('Crm.priority') ?></th>
                                    <th><?= lang('Crm.status') ?></th>
                                    <th><?= lang('Crm.assignedTo') ?></th>
                                    <th><?= lang('Crm.lastActivity') ?></th>
                                    <th class="text-end"><?= lang('Crm.actions') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($aftersales as $row) :
                                    $staffName   = trim(($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? ''));
                                    $vehicleText = trim(($row['vehicle_brand'] ?? '') . ' ' . ($row['vehicle_model'] ?? ''));
                                    $type        = $typeMeta[$row['request_type']] ?? ['icon' => 'file', 'cls' => 'bg-secondary-subtle text-secondary-emphasis'];
                                    $prioColor   = $priorityMeta[$row['priority']] ?? '#8A8F9A';
                                    $status      = $statusMeta[$row['status']] ?? ['pill' => 'as-status-default', 'color' => '#8A8F9A'];
                                    $viewUrl     = $adminLink . 'show/' . esc($row['hash_id']);
                                    $editUrl     = $adminLink . 'edit/' . esc($row['hash_id']);
                                ?>
                                <tr>
                                    <td><input type="checkbox" class="form-check-input as-row-checkbox" value="<?= esc($row['hash_id']) ?>"></td>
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
                                            <?php
                                            $statusClass = match($row['status']) {
                                                'Open'        => 'bg-primary text-white',
                                                'In Progress' => 'bg-warning text-dark',
                                                'Closed'      => 'bg-success',
                                                default       => 'bg-secondary',
                                            };
                                            ?>
                                            <span class="badge p-2 rounded-pill <?= $statusClass ?>">
                                                <?= esc($row['status']) ?>
                                            </span>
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
                                            <span class="as-unassigned"><?= lang('Crm.unassigned') ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="as-sub" title="<?= esc($row['last_activity_at'] ?? $row['created_at'] ?? '') ?>">
                                        <?= esc(asTimeAgo($row['last_activity_at'] ?? $row['created_at'])) ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown"></button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;" href="<?= $viewUrl ?>">
                                                        <?= lang('Hr.show') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" style="cursor:pointer;" href="<?= $editUrl ?>">
                                                        <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                            </ui>
                                        </div>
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
                    <?php foreach ($grouped as $statusName => $rows) :
                        $statusColor = $statusMeta[$statusName]['color'] ?? '#8A8F9A';
                    ?>
                        <div class="as-board-col">
                            <div class="as-board-col-head">
                                <span class="as-board-col-title"><span class="as-board-dot" style="background:<?= $statusColor ?>"></span><?= esc($statusName) ?></span>
                                <span class="as-board-col-count"><?= count($rows) ?></span>
                            </div>

                            <?php if (empty($rows)) : ?>
                                <div class="as-board-empty"><?= lang('Crm.noCasesHere') ?></div>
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
                                        <span class="as-priority-dot <?= $row['priority'] === 'Urgent' ? 'pulse' : '' ?>" style="background:<?= $prioColor ?>" title="<?= esc($row['priority']) ?> <?= lang('Crm.priority') ?>"></span>
                                    </div>
                                    <div class="as-cust mb-1"><?= esc($row['customer_name'] ?? '—') ?></div>
                                    <div class="as-sub mb-2"><?= esc($vehicleText ?: '—') ?></div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <?php if ($staffName) :
                                            $initials = asInitials($row['staff_first_name'] ?? '', $row['staff_last_name'] ?? '');
                                        ?>
                                            <span class="as-avatar" style="width:24px;height:24px;font-size:.6rem;background:<?= asAvatarColor($initials) ?>" title="<?= esc($staffName) ?>"><?= esc($initials) ?></span>
                                        <?php else : ?>
                                            <span class="as-unassigned" style="font-size:.72rem;"><?= lang('Crm.unassigned') ?></span>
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
    </div>

    <!-- ==================== SIDEBAR ==================== -->
    <div class="col-12 col-xl-3">

        <div class="as-side-card card mb-3">
            <div class="card-body">
                <div class="as-side-title"><?= lang('Crm.status') ?></div>
                <div class="as-donut-wrap">
                    <svg viewBox="0 0 120 120" class="as-donut-svg">
                        <circle cx="60" cy="60" r="<?= $donutRadius ?>" fill="none" stroke="var(--bs-tertiary-bg)" stroke-width="14"></circle>
                        <?php foreach ($statusCounts as $label => $val) :
                            $color  = $statusMeta[$label]['color'] ?? '#8A8F9A';
                            $frac   = $totalCount > 0 ? $val / $totalCount : 0;
                            $length = $frac * $donutCircumference;
                            if ($length <= 0) {
                                continue;
                            }
                            $offset = -$donutCumulative;
                            $donutCumulative += $length;
                        ?>
                            <circle cx="60" cy="60" r="<?= $donutRadius ?>" fill="none" stroke="<?= $color ?>" stroke-width="14"
                                    stroke-dasharray="<?= $length ?> <?= max(0, $donutCircumference - $length) ?>"
                                    stroke-dashoffset="<?= $offset ?>"
                                    transform="rotate(-90 60 60)"></circle>
                        <?php endforeach; ?>
                    </svg>
                    <div class="as-donut-center">
                        <div class="as-donut-total"><?= $totalCount ?></div>
                        <div class="as-donut-caption"><?= lang('Crm.cases') ?></div>
                    </div>
                </div>
                <ul class="as-legend">
                    <?php foreach ($statusCounts as $label => $val) : ?>
                        <li>
                            <span class="as-legend-dot" style="background:<?= $statusMeta[$label]['color'] ?? '#8A8F9A' ?>"></span>
                            <span class="as-legend-label"><?= esc($label) ?></span>
                            <span class="as-legend-value"><?= $val ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="as-side-card card mb-3">
            <div class="card-body">
                <div class="as-side-title"><?= lang('Crm.typeDistribution') ?></div>
                <?php foreach ($typeCounts as $label => $val) :
                    $pct = round($val / $maxTypeCount * 100);
                ?>
                    <div class="as-dist-row">
                        <div class="as-dist-label"><?= esc($label) ?></div>
                        <div class="as-dist-track"><div class="as-dist-fill" style="width:<?= $pct ?>%;background:#059669"></div></div>
                        <div class="as-dist-value"><?= $val ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="as-side-card card">
            <div class="card-body">
                <div class="as-side-title"><?= lang('Crm.priorityBreakdown') ?></div>
                <?php foreach ($priorityCounts as $label => $val) :
                    $pct   = round($val / $maxPrioCount * 100);
                    $color = $priorityMeta[$label];
                ?>
                    <div class="as-dist-row">
                        <div class="as-dist-label"><?= esc($label) ?></div>
                        <div class="as-dist-track"><div class="as-dist-fill" style="width:<?= $pct ?>%;background:<?= $color ?>"></div></div>
                        <div class="as-dist-value"><?= $val ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<script>
function updateSelectedCount() {
    var count = document.querySelectorAll('.as-row-checkbox:checked').length;
    var el = document.getElementById('as-selected-count');
    if (!el) return;
    if (count > 0) {
        el.textContent = count + ' <?= lang('Crm.selected') ?>';
        el.classList.remove('d-none');
    } else {
        el.classList.add('d-none');
    }
}

document.body.addEventListener('change', function (evt) {
    if (evt.target && (evt.target.id === 'as-select-all' || evt.target.classList.contains('as-row-checkbox'))) {
        updateSelectedCount();
    }
});

function getSelectedHashIds() {
    return Array.from(document.querySelectorAll('.as-row-checkbox:checked'))
        .map(function (cb) { return cb.value; })
        .filter(Boolean);
}

function buildExportParams() {
    var params = new URLSearchParams();
    var selected = getSelectedHashIds();

    if (selected.length > 0) {
        selected.forEach(function (id) { params.append('hash_ids[]', id); });
        return params;
    }

    var search   = document.getElementById('as-search');
    var status   = document.getElementById('as-status');
    var priority = document.getElementById('as-priority');
    var type     = document.getElementById('as-type');

    if (search && search.value)     params.append('search', search.value);
    if (status && status.value)     params.append('status', status.value);
    if (priority && priority.value) params.append('priority', priority.value);
    if (type && type.value)         params.append('type', type.value);

    return params;
}

function exportDownload(format) {
    var params = buildExportParams();
    window.location.href = '<?= $adminLink ?>export/' + format + '?' + params.toString();
}

function exportCopy(triggerBtn) {
    var params = buildExportParams();

    fetch('<?= $adminLink ?>export/data?' + params.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
        if (!data.success || !data.rows.length) {
            alert('<?= lang('Crm.noCasesToCopy') ?>');
            return;
        }
        var lines = [data.headers.join('\t')].concat(
            data.rows.map(function (row) { return row.join('\t'); })
        );
        navigator.clipboard.writeText(lines.join('\n')).then(function () {
            if (!triggerBtn) return;
            var original = triggerBtn.innerHTML;
            triggerBtn.innerHTML = '<i data-lucide="check" style="width:14px;height:14px;"></i> <?= lang('Crm.copied') ?>!';
            if (window.lucide) lucide.createIcons();
            setTimeout(function () {
                triggerBtn.innerHTML = original;
                if (window.lucide) lucide.createIcons();
            }, 1500);
        });
    })
    .catch(function () { alert('<?= lang('Crm.copyFailed') ?>'); });
}

document.body.addEventListener('click', function (evt) {
    var btn = evt.target.closest('.as-export-btn');
    if (!btn) return;
    var format = btn.dataset.export;
    if (format === 'copy') {
        exportCopy(document.getElementById('as-export-toggle'));
    } else {
        exportDownload(format);
    }
});
</script>