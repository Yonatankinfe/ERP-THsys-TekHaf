<?php
    $batchesById = [];
    foreach (($calendarData['batches'] ?? []) as $b) {
        $id = (int) ($b['id'] ?? 0);
        if ($id > 0) {
            $batchesById[$id] = $b;
        }
    }

    $palette = ['primary', 'success', 'warning', 'info', 'danger', 'secondary', 'dark'];
    $batchColorById = [];
    $batchIds = array_keys($batchesById);
    sort($batchIds);
    foreach ($batchIds as $i => $id) {
        $batchColorById[$id] = $palette[(($id - 1) % count($palette) + count($palette)) % count($palette)];
    }
?>

<div class="table-responsive" style="overflow-x: auto; overflow-y: auto; max-height: 70vh; padding-right: 10px;">
    <style>
        .table-responsive::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }
        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
    <table class="table table-borderless mb-0">
        <thead class="bg-light" style="position: sticky; top: 0; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <tr>
                <th class="px-2 py-3 text-muted fw-medium text-center" style="width: 40px;">No</th>
                <th class="px-3 py-3 text-muted fw-medium" style="width: 180px;"><?= lang('WorkEntries.employee') ?></th>
                <?php for ($day = 1; $day <= $calendarData['daysInMonth']; $day++): ?>
                    <?php
                        $date = sprintf('%04d-%02d-%02d', $calendarData['year'], $calendarData['month'], $day);
                        $dayOfWeek = date('D', strtotime($date));
                        $isWeekend = in_array($dayOfWeek, ['Sat', 'Sun']);

                        $batchId = (int) (($calendarData['batchByDay'][$day] ?? 0));
                        $batchColor = $batchId > 0 ? ($batchColorById[$batchId] ?? 'secondary') : '';
                        $batchStart = $batchId > 0 ? (string) (($batchesById[$batchId]['start_date'] ?? '') ?? '') : '';
                        $batchEnd = $batchId > 0 ? (string) (($batchesById[$batchId]['end_date'] ?? '') ?? '') : '';
                        $batchTitle = ($batchId > 0 && $batchStart !== '' && $batchEnd !== '')
                            ? ('Batch ' . $batchStart . ' to ' . $batchEnd)
                            : ($batchId > 0 ? ('Batch #' . $batchId) : '');
                    ?>
                    <th class="text-center px-1 py-3 <?= $batchId > 0 ? ('bg-' . esc($batchColor) . ' bg-opacity-10') : '' ?>" <?= $batchTitle !== '' ? 'title="' . esc($batchTitle) . '"' : '' ?>>
                        <div class="small fw-medium"><?= $day ?></div>
                        <div class="text-muted" style="font-size: 0.7rem;"><?= $dayOfWeek ?></div>
                    </th>
                <?php endfor; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($calendarData['employees'])): ?>
                <?php $rowNo = 1; ?>
                <?php foreach ($calendarData['employees'] as $employee): ?>
                    <tr class="border-bottom employee-row"
                        data-employee-name="<?= esc($employee['name']) ?>"
                        data-employee-code="<?= esc($employee['employee_code'] ?? '') ?>"
                        data-employee-number="<?= esc($employee['employee_number'] ?? '') ?>"
                        data-department="<?= esc($employee['department_id'] ?? '') ?>"
                        data-department-name="<?= esc($employee['department_name'] ?? '') ?>">
                        <td class="px-2 py-2 align-middle text-muted fw-medium text-center"><?= $rowNo ?></td>
                        <td class="px-3 py-2 align-middle">

                            <?php
                                $hasOnhold = false;
                                foreach (($employee['entries'] ?? []) as $entryRow) {
                                    if (is_object($entryRow) && (($entryRow->status ?? null) === 'Onhold')) {
                                        $hasOnhold = true;
                                        break;
                                    }
                                }
                            ?>
                            <?php if (auth()->user()->can('workentries.approve')): ?>
                                <a class="fw-medium position-relative d-inline-block text-primary text-decoration-underline" role="button" tabindex="0" style="cursor: pointer;" onclick="loadEmployeeApproveModal('<?= esc($employee['id']) ?>')" title="Click to view/approve this employee's work entries">
                                    <?= esc(mb_strtoupper((string) ($employee['name'] ?? ''), 'UTF-8')) ?>
                                    <?php if ($hasOnhold): ?>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.6rem; line-height: 1; padding: 1px 4px;">
                                            !
                                        </span>
                                    <?php endif; ?>
                                </a>
                            <?php else: ?>
                                <div class="fw-medium position-relative d-inline-block">
                                    <?= esc(mb_strtoupper((string) ($employee['name'] ?? ''), 'UTF-8')) ?>
                                    <?php if ($hasOnhold): ?>
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.6rem; line-height: 1; padding: 1px 4px;">
                                            !
                                        </span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <div class="text-muted small">
                                <?= esc($employee['employee_code'] ?? $employee['employee_number'] ?? lang('WorkEntries.noId')) ?>
                            </div>
                        </td>

                        <?php for ($day = 1; $day <= $calendarData['daysInMonth']; $day++): ?>
                            <?php 
                                $date = sprintf('%04d-%02d-%02d', $calendarData['year'], $calendarData['month'], $day);
                                $dayOfWeek = date('D', strtotime($date));
                                $isWeekend = in_array($dayOfWeek, ['Sat', 'Sun']);
                                $entry = $employee['entries'][$day] ?? null;

                                $batchId = (int) (($calendarData['batchByDay'][$day] ?? 0));
                                $batchColor = $batchId > 0 ? ($batchColorById[$batchId] ?? 'secondary') : '';
                            ?>
                                <td class="text-center px-1 py-2 <?= $batchId > 0 ? ('bg-' . esc($batchColor) . ' bg-opacity-10') : '' ?>"
                                    data-attendance-status="<?= $entry ? $entry->getAttendanceStatus() : 'none' ?>"
                                    data-has-overtime="<?= $entry && $entry->calculated_overtime_hours > 0 ? 'true' : 'false' ?>"
                                    data-is-absent="<?= $entry && $entry->absent ? 'true' : 'false' ?>"
                                    data-late-minutes="<?= $entry ? (int) ($entry->late_minutes ?? 0) : 0 ?>"
                                    data-early-minutes="<?= $entry ? (int) ($entry->early_minutes ?? 0) : 0 ?>"
                                    data-employment-status="<?= $entry ? esc($entry->employment_status) : 'Active' ?>">                               <?php if ($entry): ?>
                                    <div class="position-relative">
                                        <!-- Work Entry Status Indicator -->
                                        <?php if ($entry->isWorkingDay()): ?>
                                            <?php if ($entry->getAttendanceStatus() === 'Present'): ?>
                                                <div class="bg-success rounded" style="width: 24px; height: 16px; margin: 0 auto;"
                                                     title="<?= lang('WorkEntries.presentHours', ['hours' => number_format($entry->getTotalHours(), 1)]) ?>"
                                                     onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                </div>
                                            <?php elseif ($entry->getAttendanceStatus() === 'Clocked In'): ?>
                                                <div class="bg-info rounded" style="width: 24px; height: 16px; margin: 0 auto;"
                                                     title="<?= lang('WorkEntries.clockedIn') ?>"
                                                     onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                </div>
                                            <?php elseif ($entry->getAttendanceStatus() === 'Illegal Absent' || ($entry->absent && $entry->getAttendanceStatus() === 'Absent')): ?>
                                                <div class="bg-danger rounded" style="width: 24px; height: 16px; margin: 0 auto;"
                                                     title="Illegal Absent"
                                                     onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                </div>
                                            <?php elseif ($entry->getAttendanceStatus() === 'Legal Absent'): ?>
                                                <div class="bg-warning rounded" style="width: 24px; height: 16px; margin: 0 auto;"
                                                     title="Legal Absent"
                                                     onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-secondary rounded" style="width: 24px; height: 16px; margin: 0 auto;"
                                                     title="<?= lang('WorkEntries.notClocked') ?>"
                                                     onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                </div>
                                            <?php endif; ?>
                                            
                                            <!-- Overtime Indicator -->
                                            <?php if ($entry->calculated_overtime_hours > 0): ?>
                                                <div class="position-absolute top-0 end-0" style="pointer-events: none;">
                                                    <span class="badge bg-warning rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">OT</span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (((int) ($entry->late_minutes ?? 0)) > 0): ?>
                                                <div class="position-absolute bottom-0 end-0" style="pointer-events: none;">
                                                    <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">L</span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (((int) ($entry->early_minutes ?? 0)) > 0): ?>
                                                <div class="position-absolute bottom-0 start-0" style="pointer-events: none;">
                                                    <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">E</span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (($entry->status ?? null) === 'Approved'): ?>
                                                <div class="position-absolute top-0 start-0" style="pointer-events: none;">
                                                    <span class="badge bg-success rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">✓</span>
                                                </div>
                                            <?php elseif (($entry->status ?? null) === 'Onhold'): ?>
                                                <div class="position-absolute top-0 start-0" style="pointer-events: none;">
                                                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">!</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <!-- Weekend/Holiday - Now Clickable for Overtime -->
                                            <div class="position-relative" style="cursor: pointer;" onclick="openWorkEntryModal('<?= $entry->hash_id ?>')">
                                                <div class="bg-light border rounded" style="width: 24px; height: 16px; margin: 0 auto; display: flex; align-items: center; justify-content: center;"
                                                     title="<?= $entry->is_holiday ? lang('WorkEntries.holiday') : lang('WorkEntries.weekend') ?> - Click to add overtime">
                                                    <span class="text-muted" style="font-size: 0.65rem; font-weight: 600;">
                                                        <?= $entry->is_holiday ? lang('WorkEntries.holidayIndicator') : ($entry->is_weekend ? lang('WorkEntries.weekendIndicator') : '') ?>
                                                    </span>
                                                </div>
                                                
                                                <!-- Overtime Indicator for Weekend/Holiday -->
                                                <?php if ($entry->calculated_overtime_hours > 0): ?>
                                                    <div class="position-absolute top-0 end-0" style="pointer-events: none;">
                                                        <span class="badge bg-warning rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">OT</span>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if (($entry->status ?? null) === 'Approved'): ?>
                                                    <div class="position-absolute top-0 start-0" style="pointer-events: none;">
                                                        <span class="badge bg-success rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">✓</span>
                                                    </div>
                                                <?php elseif (($entry->status ?? null) === 'Onhold'): ?>
                                                    <div class="position-absolute top-0 start-0" style="pointer-events: none;">
                                                        <span class="badge bg-warning text-dark rounded-pill" style="font-size: 0.6rem; padding: 1px 4px; pointer-events: none;">!</span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- No entry for this day -->
                                    <div class="text-muted" style="font-size: 0.75rem;"><?= lang('WorkEntries.noEntry') ?></div>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                    <?php $rowNo++; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?= $calendarData['daysInMonth'] + 2 ?>" class="text-center py-5 text-muted">
                        <i data-lucide="calendar-x" class="mb-2" style="width: 48px; height: 48px;"></i>
                        <div><?= lang('WorkEntries.noWorkEntriesFound') ?></div>
                        <?php if (auth()->user()->can('workentries.create')): ?>
                            <button type="button" class="btn btn-primary btn-sm mt-2" onclick="loadGenerateModal()">
                                <?= lang('WorkEntries.generateWorkEntries') ?>
                            </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
</div>

<?php if (isset($stats)): ?>
<div id="ajax-calendar-stats" style="display: none;"
    data-employees-with-entries="<?= esc(number_format($stats['employees_with_entries'] ?? 0)) ?>"
    data-employees-approved="<?= esc(number_format($stats['employees_approved'] ?? 0)) ?>"
    data-employees-with-overtime="<?= esc(number_format($stats['employees_with_overtime'] ?? 0)) ?>"
    data-employees-onhold="<?= esc(number_format($stats['employees_onhold'] ?? 0)) ?>"
    data-skipped-count="<?= esc($stats['skipped_count'] ?? 0) ?>">
</div>
<?php endif; ?>