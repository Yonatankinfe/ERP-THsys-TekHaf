<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscEmployeeTaskBreakdownsModel;
use App\Modules\Bsc\Models\BscEmployeeTaskPlanVersionsModel;
use Config\Database;

class BscEmployeeTaskService
{
    private const STATUS_DRAFT      = 'draft';
    private const STATUS_SUBMITTED  = 'submitted';
    private const STATUS_SUPERSEDED = 'superseded';
    private const MAX_TASKS         = 250;

    private BscEmployeeTaskBreakdownsModel $breakdowns;
    private BscEmployeeTaskPlanVersionsModel $plans;

    public function __construct()
    {
        $this->breakdowns = model(BscEmployeeTaskBreakdownsModel::class);
        $this->plans      = model(BscEmployeeTaskPlanVersionsModel::class);
    }

    /** @return array<string, mixed> */
    public function getDashboardData(int $userId): array
    {
        $db = Database::connect();
        $employees = $db->table('employees e')
            ->select('e.id, e.employee_code, e.job_title, e.department_id, e.supervisor_id, u.first_name, u.last_name')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.user_id', $userId)
            ->where('e.deleted_at', null)
            ->get()
            ->getResultArray();

        if ($employees === []) {
            return [
                'isEmployee' => false,
                'tasks' => [],
                'supervisorSubmissionCount' => $this->countSupervisorSubmissions($userId),
            ];
        }

        $employeeIds = array_map(static fn (array $employee): int => (int) $employee['id'], $employees);
        $activityRows = $db->table('bsc_employee_task_activity')
            ->select('id, employee_kpi_id, task_key, task_title, event_type, old_value, new_value, created_at')
            ->whereIn('employee_id', $employeeIds)
            ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-364 days')))
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
        $activity = array_map(fn (array $row): array => $this->formatActivityEvent($row), $activityRows);

        $latestEmployeeVersions = $db->table('bsc_employee_versions')
            ->select('MAX(id) AS latest_id')
            ->where('status', 'published')
            ->where('deleted_at', null)
            ->groupBy('dept_version_id')
            ->get()
            ->getResultArray();
        $employeeVersionIds = array_values(array_filter(array_map(
            static fn (array $version): int => (int) ($version['latest_id'] ?? 0),
            $latestEmployeeVersions
        )));

        $assignedTasks = [];
        if ($employeeVersionIds !== []) {
            $assignedTasks = $db->table('bsc_employee_kpis ek')
                ->select(
                    'ek.id AS assignment_id, ek.employee_id, ek.wbs_code, ek.level, ek.task_description, '
                    . 'ek.status AS assignment_status, ek.target_pct, ek.actual_pct, ek.progress_pct, '
                    . 'dk.name AS measurement_name, k.name AS corporate_kpi_name, '
                    . 'v.title AS scorecard_title, d.title AS department_name, '
                    . 'e.supervisor_id, u.first_name, u.last_name'
                )
                ->join('employees e', 'e.id = ek.employee_id', 'inner')
                ->join('users u', 'u.id = e.user_id', 'left')
                ->join('bsc_employee_versions ev', 'ev.id = ek.emp_version_id', 'inner')
                ->join('bsc_department_kpis dk', 'dk.id = ek.department_kpi_id', 'left')
                ->join('bsc_kpis k', 'k.id = ek.parent_kpi_id', 'left')
                ->join('bsc_versions v', 'v.id = ek.version_id', 'left')
                ->join('departments d', 'd.id = ek.department_id', 'left')
                ->whereIn('ek.employee_id', $employeeIds)
                ->whereIn('ek.emp_version_id', $employeeVersionIds)
                ->where('ek.deleted_at', null)
                ->where('e.deleted_at', null)
                ->where('ev.status', 'published')
                ->orderBy('d.title', 'ASC')
                ->orderBy('dk.name', 'ASC')
                ->orderBy('ek.wbs_code', 'ASC')
                ->get()
                ->getResultArray();
        }

        $assignmentIds = array_map(static fn (array $task): int => (int) $task['assignment_id'], $assignedTasks);
        $versionsByAssignment = [];
        $tasksByVersion       = [];
        if ($assignmentIds !== []) {
            $versionRows = $db->table('bsc_employee_task_plan_versions')
                ->whereIn('employee_kpi_id', $assignmentIds)
                ->whereIn('employee_id', $employeeIds)
                ->orderBy('version_major', 'DESC')
                ->orderBy('version_minor', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

            $versionIds = array_map(static fn (array $version): int => (int) $version['id'], $versionRows);
            if ($versionIds !== []) {
                $breakdownRows = $db->table('bsc_employee_task_breakdowns')
                    ->whereIn('plan_version_id', $versionIds)
                    ->whereIn('employee_id', $employeeIds)
                    ->where('deleted_at', null)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray();

                foreach ($breakdownRows as $row) {
                    $tasksByVersion[(int) $row['plan_version_id']][] = $this->formatBreakdown($row);
                }
            }

            foreach ($versionRows as $versionRow) {
                $version = $this->formatPlanVersion(
                    $versionRow,
                    $tasksByVersion[(int) $versionRow['id']] ?? []
                );
                $versionsByAssignment[(int) $versionRow['employee_kpi_id']][] = $version;
            }
        }

        $formattedTasks = [];
        $breakdownCount = 0;
        $completedCount = 0;
        foreach ($assignedTasks as $task) {
            $assignmentId = (int) $task['assignment_id'];
            $versions     = $versionsByAssignment[$assignmentId] ?? [];
            $current      = $versions[0] ?? null;
            $items        = $current['tasks'] ?? [];
            $breakdownCount += count($items);
            foreach ($items as $item) {
                if ($item['progressPct'] >= 100) {
                    $completedCount++;
                }
            }

            $formattedTasks[] = [
                'assignmentId'      => $assignmentId,
                'employeeId'        => (int) $task['employee_id'],
                'hasSupervisor'     => (int) ($task['supervisor_id'] ?? 0) > 0,
                'wbsCode'           => (string) ($task['wbs_code'] ?? ''),
                'level'             => (string) ($task['level'] ?? ''),
                'taskDescription'   => (string) ($task['task_description'] ?? ''),
                'assignmentStatus'  => (string) ($task['assignment_status'] ?? ''),
                'targetPct'         => (float) ($task['target_pct'] ?? 0),
                'actualPct'         => (float) ($task['actual_pct'] ?? 0),
                'progressPct'       => (float) ($task['progress_pct'] ?? 0),
                'measurementName'   => (string) ($task['measurement_name'] ?? ''),
                'corporateKpiName'  => (string) ($task['corporate_kpi_name'] ?? ''),
                'scorecardTitle'    => (string) ($task['scorecard_title'] ?? ''),
                'departmentName'    => (string) ($task['department_name'] ?? ''),
                'employeeName'      => trim((string) ($task['first_name'] ?? '') . ' ' . (string) ($task['last_name'] ?? '')),
                'versions'          => $versions,
                'currentVersionId'  => $current['id'] ?? null,
                'breakdowns'        => $items,
            ];
        }

        $employee = $employees[0];
        return [
            'isEmployee'       => true,
            'employeeId'       => (int) $employee['id'],
            'employeeName'     => trim((string) ($employee['first_name'] ?? '') . ' ' . (string) ($employee['last_name'] ?? '')),
            'employeeCode'     => (string) ($employee['employee_code'] ?? ''),
            'hasSupervisor'    => (int) ($employee['supervisor_id'] ?? 0) > 0,
            'jobTitle'         => (string) ($employee['job_title'] ?? ''),
            'tasks'            => $formattedTasks,
            'assignedCount'    => count($formattedTasks),
            'breakdownCount'   => $breakdownCount,
            'completedCount'   => $completedCount,
            'activity'         => $activity,
            'supervisorSubmissionCount' => $this->countSupervisorSubmissions($userId),
        ];
    }

    /** @return array<string, mixed> */
    public function getSupervisorInboxData(int $userId): array
    {
        $db = Database::connect();
        $rows = $db->table('bsc_employee_task_plan_versions p')
            ->select(
                'p.id AS plan_version_id, p.employee_kpi_id, p.employee_id, p.version_major, p.version_minor, '
                . 'p.status, p.submitted_at, e.employee_code, e.job_title, '
                . 'u.first_name, u.last_name, ek.wbs_code, ek.level, ek.task_description, '
                . 'd.title AS department_name, dk.name AS measurement_name'
            )
            ->join('employees e', 'e.id = p.employee_id', 'inner')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->join('bsc_employee_kpis ek', 'ek.id = p.employee_kpi_id', 'inner')
            ->join('departments d', 'd.id = ek.department_id', 'left')
            ->join('bsc_department_kpis dk', 'dk.id = ek.department_kpi_id', 'left')
            ->where('p.supervisor_id', $userId)
            ->where('p.status', self::STATUS_SUBMITTED)
            ->where('e.deleted_at', null)
            ->where('ek.deleted_at', null)
            ->orderBy('p.submitted_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();

        $versionIds = array_map(static fn (array $row): int => (int) $row['plan_version_id'], $rows);
        $tasksByVersion = [];
        if ($versionIds !== []) {
            $taskRows = $db->table('bsc_employee_task_breakdowns')
                ->whereIn('plan_version_id', $versionIds)
                ->where('deleted_at', null)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($taskRows as $taskRow) {
                $tasksByVersion[(int) $taskRow['plan_version_id']][] = $this->formatBreakdown($taskRow);
            }
        }

        $plans = [];
        foreach ($rows as $row) {
            $planId = (int) $row['plan_version_id'];
            $items  = $tasksByVersion[$planId] ?? [];
            foreach ($items as &$item) {
                $item['depth'] = $this->taskDepth($item, $items);
            }
            unset($item);
            $plans[] = [
                'id'              => $planId,
                'label'           => 'v' . (int) $row['version_major'] . '.' . (int) $row['version_minor'],
                'submittedAt'     => (string) ($row['submitted_at'] ?? ''),
                'employeeName'    => trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? '')),
                'employeeCode'    => (string) ($row['employee_code'] ?? ''),
                'jobTitle'        => (string) ($row['job_title'] ?? ''),
                'assignmentId'    => (int) $row['employee_kpi_id'],
                'wbsCode'         => (string) ($row['wbs_code'] ?? ''),
                'taskDescription' => (string) ($row['task_description'] ?? ''),
                'level'            => (string) ($row['level'] ?? ''),
                'departmentName'  => (string) ($row['department_name'] ?? ''),
                'measurementName' => (string) ($row['measurement_name'] ?? ''),
                'tasks'           => $items,
            ];
        }

        return ['plans' => $plans, 'submissionCount' => count($plans)];
    }

    /** @return array<string, mixed> */
    public function saveDraft(int $userId, array $input): array
    {
        $assignmentId = (int) ($input['employee_kpi_id'] ?? 0);
        $assignment   = $this->findOwnedAssignment($userId, $assignmentId);
        if ($assignment === null) {
            return $this->failure('The assigned task could not be found.', 404);
        }

        $normalized = $this->normalizeTasks((array) ($input['tasks'] ?? []));
        if (isset($normalized['errors'])) {
            return ['success' => false, 'httpStatus' => 422, 'errors' => $normalized['errors']];
        }
        $tasks = $normalized['tasks'];

        $db     = Database::connect();
        $latest = $this->latestPlan($assignmentId);
        if ($latest !== null && (string) $latest['status'] === self::STATUS_SUBMITTED) {
            return $this->failure('This task plan has been submitted and is locked.', 409);
        }

        $baseVersionId = (int) ($input['base_version_id'] ?? 0);
        $latestId      = (int) ($latest['id'] ?? 0);
        if ($baseVersionId !== $latestId) {
            return $this->failure('A newer task plan version exists. Reload the page before saving.', 409);
        }

        $savedTasks = $latest !== null ? $this->loadVersionTasks((int) $latest['id']) : [];
        if ($latest !== null) {
            if ($this->canonicalTasks($tasks) === $this->canonicalTasks($savedTasks)) {
                return [
                    'success' => true,
                    'changed' => false,
                    'version' => $this->formatPlanVersion($latest, $savedTasks),
                    'activityEvents' => [],
                ];
            }
        }
        $activityEvents = $this->taskActivityChanges($savedTasks, $tasks);

        $versionMajor = $latest === null ? 1 : (int) $latest['version_major'];
        $versionMinor = $latest === null ? 0 : (int) $latest['version_minor'] + 1;
        $db->transBegin();

        $versionId = $this->plans->insert([
            'employee_kpi_id' => $assignmentId,
            'employee_id'     => (int) $assignment['employee_id'],
            'version_major'   => $versionMajor,
            'version_minor'   => $versionMinor,
            'status'          => self::STATUS_DRAFT,
            'created_by'      => $userId,
        ], true);

        if (! $versionId) {
            $db->transRollback();
            return $this->failure('Could not create a draft version. Please try again.', 500);
        }

        if ($latest !== null && (string) $latest['status'] === self::STATUS_DRAFT) {
            $this->plans->update((int) $latest['id'], ['status' => self::STATUS_SUPERSEDED]);
        }

        $taskIds = [];
        foreach ($tasks as $index => $task) {
            $taskId = $this->breakdowns->insert([
                'employee_kpi_id' => $assignmentId,
                'employee_id'     => (int) $assignment['employee_id'],
                'plan_version_id' => (int) $versionId,
                'parent_id'       => null,
                'task_key'        => $task['taskKey'],
                'sort_order'      => $index,
                'title'           => $task['title'],
                'description'     => $task['description'],
                'reason'          => $task['reason'],
                'planned_start'   => $task['plannedStart'],
                'planned_end'     => $task['plannedEnd'],
                'task_type'       => $task['taskType'],
                'schedule_details'=> json_encode($task['scheduleDetails'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'estimated_hours' => $task['estimatedHours'],
                'actual_hours'    => 0,
                'progress_pct'    => $task['progressPct'],
                'status'          => $this->statusForProgress($task['progressPct']),
            ], true);

            if (! $taskId) {
                $db->transRollback();
                return $this->failure('Could not save all task details. Please try again.', 500);
            }
            $taskIds[$task['id']] = (int) $taskId;
        }

        foreach ($tasks as $task) {
            if ($task['parentId'] === null) {
                continue;
            }
            $taskId   = $taskIds[$task['id']] ?? 0;
            $parentId = $taskIds[$task['parentId']] ?? 0;
            if ($taskId <= 0 || $parentId <= 0 || ! $this->breakdowns->update($taskId, ['parent_id' => $parentId])) {
                $db->transRollback();
                return $this->failure('Could not save the task hierarchy. Please try again.', 500);
            }
        }

        $activityCreatedAt = date('Y-m-d H:i:s');
        foreach ($activityEvents as $activityEvent) {
            $activityEvent['employee_kpi_id'] = $assignmentId;
            $activityEvent['employee_id'] = (int) $assignment['employee_id'];
            $activityEvent['plan_version_id'] = (int) $versionId;
            $activityEvent['created_at'] = $activityCreatedAt;
            if (! $db->table('bsc_employee_task_activity')->insert($activityEvent)) {
                $db->transRollback();
                return $this->failure('Could not record task activity. Please try again.', 500);
            }
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->failure('Could not save the task plan. Please try again.', 500);
        }
        $db->transCommit();

        $versionRow = $this->plans->find((int) $versionId);
        return [
            'success' => true,
            'changed' => true,
            'version' => $this->formatPlanVersion($versionRow ?? [], $this->loadVersionTasks((int) $versionId)),
            'activityEvents' => array_map(function (array $event) use ($activityCreatedAt, $assignmentId): array {
                return $this->formatActivityEvent(array_merge($event, [
                    'employee_kpi_id' => $assignmentId,
                    'created_at' => $activityCreatedAt,
                ]));
            }, $activityEvents),
        ];
    }

    /**
     * Make an older saved version the source for a new current draft.
     * Historical snapshots remain unchanged for audit history.
     *
     * @return array<string, mixed>
     */
    public function useVersion(int $userId, array $input): array
    {
        $assignmentId = (int) ($input['employee_kpi_id'] ?? 0);
        $sourceId     = (int) ($input['version_id'] ?? 0);
        $assignment   = $this->findOwnedAssignment($userId, $assignmentId);
        if ($assignment === null) {
            return $this->failure('The assigned task could not be found.', 404);
        }

        $latest = $this->latestPlan($assignmentId);
        if ($latest === null || (string) $latest['status'] !== self::STATUS_DRAFT) {
            return $this->failure('Only an open draft can be made current. Submitted plans are locked.', 409);
        }
        if ((int) ($input['base_version_id'] ?? 0) !== (int) $latest['id']) {
            return $this->failure('A newer task plan version exists. Reload the page before continuing.', 409);
        }

        $source = Database::connect()->table('bsc_employee_task_plan_versions')
            ->where('id', $sourceId)
            ->where('employee_kpi_id', $assignmentId)
            ->where('employee_id', (int) $assignment['employee_id'])
            ->get()
            ->getRowArray();
        if ($source === null || (int) $source['id'] === (int) $latest['id']) {
            return $this->failure('Choose a saved version from this assigned task.', 404);
        }
        if (! in_array((string) $source['status'], [self::STATUS_DRAFT, self::STATUS_SUPERSEDED], true)) {
            return $this->failure('This version cannot be used as a draft.', 409);
        }

        $sourceTasks = $this->loadVersionTasks($sourceId);
        $result = $this->saveDraft($userId, [
            'employee_kpi_id' => $assignmentId,
            'base_version_id' => (int) $latest['id'],
            'tasks' => $sourceTasks,
        ]);
        if (($result['success'] ?? false) === true) {
            $result['usedVersion'] = 'v' . (int) $source['version_major'] . '.' . (int) $source['version_minor'];
        }

        return $result;
    }

    /** @return array<string, mixed> */
    public function submitDraft(int $userId, array $input): array
    {
        $assignmentId = (int) ($input['employee_kpi_id'] ?? 0);
        $versionId    = (int) ($input['version_id'] ?? 0);
        $assignment = $this->findOwnedAssignment($userId, $assignmentId);
        if ($assignment === null) {
            return $this->failure('The assigned task could not be found.', 404);
        }
        $supervisorId = (int) ($assignment['supervisor_id'] ?? 0);

        $latest = $this->latestPlan($assignmentId);
        if ($latest === null || $versionId <= 0) {
            return $this->failure('Save a draft before submitting it.', 422);
        }
        if ((int) $latest['id'] !== $versionId) {
            return $this->failure('Only the latest draft version can be submitted.', 409);
        }
        if ((string) $latest['status'] !== self::STATUS_DRAFT) {
            return $this->failure('This version is already submitted or locked.', 409);
        }
        if ($this->loadVersionTasks($versionId) === []) {
            return $this->failure('Add at least one breakdown task before submitting.', 422);
        }

        $submittedAt = date('Y-m-d H:i:s');
        if (! $this->plans->update($versionId, [
            'status'       => self::STATUS_SUBMITTED,
            'supervisor_id' => $supervisorId > 0 ? $supervisorId : null,
            'submitted_by' => $userId,
            'submitted_at' => $submittedAt,
        ])) {
            return $this->failure('Could not submit this task plan. Please try again.', 500);
        }

        $version = $this->plans->find($versionId) ?? array_merge($latest, [
            'status' => self::STATUS_SUBMITTED,
            'submitted_at' => $submittedAt,
        ]);
        return [
            'success' => true,
            'version' => $this->formatPlanVersion($version, $this->loadVersionTasks($versionId)),
        ];
    }

    /** @return array<string, mixed>|null */
    private function findOwnedAssignment(int $userId, int $assignmentId): ?array
    {
        if ($userId <= 0 || $assignmentId <= 0) {
            return null;
        }

        $db = Database::connect();
        $latestVersions = $db->table('bsc_employee_versions')
            ->select('MAX(id) AS latest_id')
            ->where('status', 'published')
            ->where('deleted_at', null)
            ->groupBy('dept_version_id')
            ->get()
            ->getResultArray();
        $versionIds = array_values(array_filter(array_map(
            static fn (array $version): int => (int) ($version['latest_id'] ?? 0),
            $latestVersions
        )));
        if ($versionIds === []) {
            return null;
        }

        return $db->table('bsc_employee_kpis ek')
            ->select('ek.id, ek.employee_id, ek.wbs_code, ek.task_description, e.supervisor_id')
            ->join('employees e', 'e.id = ek.employee_id', 'inner')
            ->join('bsc_employee_versions ev', 'ev.id = ek.emp_version_id', 'inner')
            ->where('ek.id', $assignmentId)
            ->where('e.user_id', $userId)
            ->whereIn('ek.emp_version_id', $versionIds)
            ->where('ev.status', 'published')
            ->where('ek.deleted_at', null)
            ->where('e.deleted_at', null)
            ->get()
            ->getRowArray() ?: null;
    }

    /** @return array<string, mixed>|null */
    private function latestPlan(int $assignmentId): ?array
    {
        return $this->plans->where('employee_kpi_id', $assignmentId)
            ->orderBy('version_major', 'DESC')
            ->orderBy('version_minor', 'DESC')
            ->orderBy('id', 'DESC')
            ->first();
    }

    /** @return list<array<string, mixed>> */
    private function loadVersionTasks(int $versionId): array
    {
        $rows = Database::connect()->table('bsc_employee_task_breakdowns')
            ->where('plan_version_id', $versionId)
            ->where('deleted_at', null)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return array_map(fn (array $row): array => $this->formatBreakdown($row), $rows);
    }

    /** @param list<array<string, mixed>> $tasks @return array{tasks?: list<array<string, mixed>>, errors?: list<string>} */
    private function normalizeTasks(array $tasks): array
    {
        if ($tasks === []) {
            return ['errors' => ['Add at least one breakdown task before saving a draft.']];
        }
        if (count($tasks) > self::MAX_TASKS) {
            return ['errors' => ['A plan can contain up to ' . self::MAX_TASKS . ' tasks.']];
        }

        $normalized = [];
        $ids        = [];
        $taskKeys   = [];
        $errors     = [];
        foreach (array_values($tasks) as $index => $task) {
            if (! is_array($task)) {
                $errors[] = 'One task contains invalid details.';
                continue;
            }

            $idRaw       = $task['id'] ?? null;
            $taskKeyRaw  = $task['task_key'] ?? $task['taskKey'] ?? $idRaw;
            $parentRaw   = $task['parent_id'] ?? $task['parentId'] ?? null;
            $id          = is_scalar($idRaw) ? trim((string) $idRaw) : '';
            $taskKey     = is_scalar($taskKeyRaw) ? trim((string) $taskKeyRaw) : '';
            $parentId    = is_scalar($parentRaw) ? trim((string) $parentRaw) : '';
            $title       = $this->textValue($task['title'] ?? '');
            $start       = $this->textValue($task['planned_start'] ?? $task['plannedStart'] ?? '');
            $end         = $this->textValue($task['planned_end'] ?? $task['plannedEnd'] ?? '');
            $reason      = $this->textValue($task['reason'] ?? '');
            $description = $this->textValue($task['description'] ?? '');
            $hoursRaw = $task['estimated_hours'] ?? $task['estimatedHours'] ?? null;
            $taskType = $this->textValue($task['task_type'] ?? $task['taskType'] ?? 'daily');
            $scheduleDetailsRaw = $task['schedule_details'] ?? $task['scheduleDetails'] ?? [];
            if (is_string($scheduleDetailsRaw)) {
                $decodedSchedule = json_decode($scheduleDetailsRaw, true);
                $scheduleDetailsRaw = is_array($decodedSchedule) ? $decodedSchedule : [];
            }
            $scheduleDetails = [];
            if (is_array($scheduleDetailsRaw)) {
                foreach (['scheduleWeek', 'scheduleMonth', 'monthWeek', 'scheduleStartDay', 'scheduleEndDay', 'scheduleQuarter', 'scheduleYear'] as $scheduleKey) {
                    $value = $scheduleDetailsRaw[$scheduleKey] ?? null;
                    if (is_scalar($value)) {
                        $scheduleDetails[$scheduleKey] = mb_substr(trim((string) $value), 0, 24);
                    }
                }
            }
            $progressRaw = $task['progress_pct'] ?? $task['progressPct'] ?? 0;

            if ($parentRaw !== null && ! is_scalar($parentRaw)) {
                $errors[] = 'A task parent must be another task in this plan.';
            }
            if ($id === '' || mb_strlen($id) > 80 || isset($ids[$id])) {
                $errors[] = 'Each breakdown task must have a unique task identifier.';
            } else {
                $ids[$id] = $index;
            }
            if ($taskKey === '' || mb_strlen($taskKey) > 80 || isset($taskKeys[$taskKey])) {
                $errors[] = 'Each breakdown task must have a unique activity identifier.';
            } else {
                $taskKeys[$taskKey] = true;
            }
            if ($title === '' || mb_strlen($title) > 191) {
                $errors[] = 'Every task needs a title of 191 characters or fewer.';
            }
            if (! $this->validDate($start) || ! $this->validDate($end) || $end < $start) {
                $errors[] = 'Enter a valid planned start and finish date for each task.';
            }
            if (! in_array($taskType, ['daily', 'weekly', 'monthly', 'quarterly'], true)) {
                $errors[] = 'Choose a valid task schedule.';
            }
            if ($taskType === 'daily' && (! is_numeric($hoursRaw) || (float) $hoursRaw < 0.25 || (float) $hoursRaw > 999999)) {
                $errors[] = 'Daily planned time must be at least 0.25 hours.';
            } elseif ($taskType !== 'daily' && $hoursRaw !== null && $hoursRaw !== '' && (! is_numeric($hoursRaw) || (float) $hoursRaw < 0 || (float) $hoursRaw > 999999)) {
                $errors[] = 'Planned hours must be a valid non-negative number.';
            }
            if (in_array($taskType, ['weekly', 'monthly', 'quarterly'], true)) {
                $errors = array_merge($errors, $this->schedulePeriodErrors($taskType, $scheduleDetails, $start, $end));
            }
            if ($reason === '' || mb_strlen($reason) > 5000) {
                $errors[] = 'Add a reason for each task and its schedule (up to 5,000 characters).';
            }
            if (mb_strlen($description) > 5000) {
                $errors[] = 'Task descriptions must be 5,000 characters or fewer.';
            }
            if (! is_numeric($progressRaw) || (float) $progressRaw < 0 || (float) $progressRaw > 100) {
                $errors[] = 'Task progress must be between 0 and 100 percent.';
            }

            $normalized[] = [
                'id'             => $id,
                'taskKey'        => $taskKey,
                'parentId'       => $parentId === '' ? null : $parentId,
                'title'          => $title,
                'description'    => $description,
                'reason'         => $reason,
                'plannedStart'   => $start,
                'plannedEnd'     => $end,
                'taskType'       => in_array($taskType, ['daily', 'weekly', 'monthly', 'quarterly'], true) ? $taskType : 'daily',
                'scheduleDetails'=> $scheduleDetails,
                'estimatedHours' => $taskType === 'daily' && is_numeric($hoursRaw) ? round((float) $hoursRaw, 2) : 0,
                'progressPct'    => is_numeric($progressRaw) ? round((float) $progressRaw, 2) : 0,
            ];
        }

        if ($errors !== []) {
            return ['errors' => array_values(array_unique($errors))];
        }

        $byId = [];
        foreach ($normalized as $task) {
            $byId[$task['id']] = $task;
        }
        foreach ($normalized as $task) {
            if ($task['parentId'] !== null && ! isset($byId[$task['parentId']])) {
                $errors[] = 'A task refers to a parent that is not in this plan.';
            }
            if ($task['parentId'] === $task['id']) {
                $errors[] = 'A task cannot be its own parent.';
            }
        }

        $depths = [];
        $visiting = [];
        $depthFor = function (string $id) use (&$depthFor, &$depths, &$visiting, $byId): int {
            if (isset($depths[$id])) {
                return $depths[$id];
            }
            if (isset($visiting[$id])) {
                return -1;
            }
            $visiting[$id] = true;
            $parentId = $byId[$id]['parentId'];
            $depth = $parentId === null ? 1 : (isset($byId[$parentId]) ? $depthFor($parentId) + 1 : 99);
            unset($visiting[$id]);
            $depths[$id] = $depth;
            return $depth;
        };

        foreach ($normalized as $task) {
            $depth = $depthFor($task['id']);
            if ($depth < 1) {
                $errors[] = 'The task hierarchy contains a parent-child loop.';
            }
        }

        return $errors === [] ? ['tasks' => $normalized] : ['errors' => array_values(array_unique($errors))];
    }

    /** @param list<array<string, mixed>> $tasks */
    private function canonicalTasks(array $tasks): string
    {
        $positions = [];
        foreach (array_values($tasks) as $index => $task) {
            $positions[(string) ($task['id'] ?? '')] = $index;
        }

        $canonical = [];
        foreach (array_values($tasks) as $task) {
            $parentId = $task['parentId'] ?? null;
            $canonical[] = [
                'parent'          => $parentId === null ? null : ($positions[(string) $parentId] ?? -1),
                'title'           => trim((string) ($task['title'] ?? '')),
                'description'     => trim((string) ($task['description'] ?? '')),
                'reason'          => trim((string) ($task['reason'] ?? '')),
                'plannedStart'    => (string) ($task['plannedStart'] ?? ''),
                'plannedEnd'      => (string) ($task['plannedEnd'] ?? ''),
                'taskType'        => (string) ($task['taskType'] ?? 'daily'),
                'scheduleDetails' => $task['scheduleDetails'] ?? [],
                'estimatedHours'  => round((float) ($task['estimatedHours'] ?? 0), 2),
                'progressPct'     => round((float) ($task['progressPct'] ?? 0), 2),
            ];
        }

        return json_encode($canonical, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
    }

    private function validDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    /** @param array<string, string> $details @return list<string> */
    private function schedulePeriodErrors(string $type, array $details, string $start, string $end): array
    {
        if (! $this->validDate($start) || ! $this->validDate($end)) {
            return [];
        }

        $errors = [];
        try {
            $plannedStart = new \DateTimeImmutable($start);
            $plannedEnd = new \DateTimeImmutable($end);
            if ($type === 'weekly') {
                $week = (string) ($details['scheduleWeek'] ?? '');
                $startDay = (int) ($details['scheduleStartDay'] ?? 0);
                $endDay = (int) ($details['scheduleEndDay'] ?? 0);
                if (! preg_match('/^\d{4}-W(?:0[1-9]|[1-4]\d|5[0-3])$/', $week) || $startDay < 1 || $startDay > 7 || $endDay < 1 || $endDay > 7 || $startDay > $endDay) {
                    return ['Choose a valid week and start/end days for this task.'];
                }
                $monday = new \DateTimeImmutable($week . '-1');
                $expectedStart = $monday->modify('+' . ($startDay - 1) . ' days');
                $expectedEnd = $monday->modify('+' . ($endDay - 1) . ' days');
                if ($plannedStart->format('Y-m-d') !== $expectedStart->format('Y-m-d') || $plannedEnd->format('Y-m-d') !== $expectedEnd->format('Y-m-d')) {
                    $errors[] = 'Weekly task dates must match the selected week and weekdays.';
                }
            } elseif ($type === 'monthly') {
                $month = (string) ($details['scheduleMonth'] ?? '');
                $weekNumber = (int) ($details['monthWeek'] ?? 0);
                $startDay = (int) ($details['scheduleStartDay'] ?? 0);
                $endDay = (int) ($details['scheduleEndDay'] ?? 0);
                if (! preg_match('/^\d{4}-(?:0[1-9]|1[0-2])$/', $month) || $weekNumber < 1 || $weekNumber > 6 || $startDay < 1 || $startDay > 7 || $endDay < 1 || $endDay > 7 || $startDay > $endDay) {
                    return ['Choose a valid month, week, and start/end days for this task.'];
                }
                $monthStart = new \DateTimeImmutable($month . '-01');
                $monthEnd = $monthStart->modify('last day of this month');
                $weeksInMonth = (int) ceil(((int) $monthStart->format('N') - 1 + (int) $monthEnd->format('j')) / 7);
                if ($weekNumber > $weeksInMonth) {
                    return ['Choose a week that exists in the selected month.'];
                }
                $weekStart = $monthStart->modify('monday this week')->modify('+' . (($weekNumber - 1) * 7) . ' days');
                $weekEnd = $weekStart->modify('+6 days');
                $periodStart = $weekStart > $monthStart ? $weekStart : $monthStart;
                $periodEnd = $weekEnd < $monthEnd ? $weekEnd : $monthEnd;
                $expectedStart = $weekStart->modify('+' . ($startDay - 1) . ' days');
                $expectedEnd = $weekStart->modify('+' . ($endDay - 1) . ' days');
                if ($expectedStart < $periodStart) { $expectedStart = $periodStart; }
                if ($expectedStart > $periodEnd) { $expectedStart = $periodEnd; }
                if ($expectedEnd < $periodStart) { $expectedEnd = $periodStart; }
                if ($expectedEnd > $periodEnd) { $expectedEnd = $periodEnd; }
                if ($plannedStart->format('Y-m-d') !== $expectedStart->format('Y-m-d') || $plannedEnd->format('Y-m-d') !== $expectedEnd->format('Y-m-d')) {
                    $errors[] = 'Monthly task dates must match the selected week and weekdays.';
                }
            } elseif ($type === 'quarterly') {
                $quarter = (int) ($details['scheduleQuarter'] ?? 0);
                $year = (int) ($details['scheduleYear'] ?? 0);
                if ($quarter < 1 || $quarter > 4 || $year < 2000 || $year > 2100) {
                    return ['Choose a valid quarter and year for this task.'];
                }
                $periodStart = new \DateTimeImmutable(sprintf('%04d-%02d-01', $year, (($quarter - 1) * 3) + 1));
                $periodEnd = $periodStart->modify('+3 months')->modify('-1 day');
                if ($plannedStart < $periodStart || $plannedEnd > $periodEnd) {
                    $errors[] = 'Quarterly task dates must stay within the selected quarter.';
                }
            }
        } catch (\Throwable) {
            $errors[] = 'Choose a valid schedule period for this task.';
        }

        return $errors;
    }

    private function textValue(mixed $value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }

    private function countSupervisorSubmissions(int $userId): int
    {
        return (int) Database::connect()->table('bsc_employee_task_plan_versions')
            ->where('supervisor_id', $userId)
            ->where('status', self::STATUS_SUBMITTED)
            ->countAllResults();
    }

    /** @param array<string, mixed> $task @param list<array<string, mixed>> $tasks */
    private function taskDepth(array $task, array $tasks): int
    {
        $byId = [];
        foreach ($tasks as $item) {
            $byId[(int) $item['id']] = $item;
        }
        $depth   = 1;
        $parent  = $task['parentId'] ?? null;
        $visited = [(int) $task['id'] => true];
        while ($parent !== null && isset($byId[(int) $parent])) {
            if (isset($visited[(int) $parent])) {
                break;
            }
            $visited[(int) $parent] = true;
            $depth++;
            $parent = $byId[(int) $parent]['parentId'] ?? null;
        }
        return $depth;
    }

    private function statusForProgress(float $progress): string
    {
        return $progress >= 100 ? 'Completed' : ($progress > 0 ? 'In Progress' : 'Not Started');
    }

    /** @param list<array<string, mixed>> $before @param list<array<string, mixed>> $after @return list<array<string, mixed>> */
    private function taskActivityChanges(array $before, array $after): array
    {
        $beforeByKey = [];
        $afterByKey = [];
        $beforeParents = [];
        $afterParents = [];
        foreach ($before as $task) {
            $key = (string) ($task['taskKey'] ?? $task['task_key'] ?? $task['id'] ?? '');
            if ($key !== '') {
                $beforeByKey[$key] = $task;
                $beforeParents[(string) ($task['id'] ?? '')] = $key;
            }
        }
        foreach ($after as $task) {
            $key = (string) ($task['taskKey'] ?? $task['task_key'] ?? $task['id'] ?? '');
            if ($key !== '') {
                $afterByKey[$key] = $task;
                $afterParents[(string) ($task['id'] ?? '')] = $key;
            }
        }

        $events = [];
        foreach ($afterByKey as $key => $task) {
            $oldTask = $beforeByKey[$key] ?? null;
            if ($oldTask === null) {
                $events[] = $this->activityChange($key, $task, 'task_created', null, null);
                continue;
            }

            $oldProgress = round((float) ($oldTask['progressPct'] ?? 0), 2);
            $newProgress = round((float) ($task['progressPct'] ?? 0), 2);
            if ($oldProgress !== $newProgress) {
                $events[] = $this->activityChange($key, $task, 'progress_updated', $this->formatPercent($oldProgress), $this->formatPercent($newProgress));
            }
            $oldStatus = $this->statusForProgress($oldProgress);
            $newStatus = $this->statusForProgress($newProgress);
            if ($oldStatus !== $newStatus) {
                $events[] = $this->activityChange($key, $task, 'status_changed', $oldStatus, $newStatus);
            }

            $oldFields = [];
            $newFields = [];
            $fields = [
                'title' => 'title',
                'description' => 'description',
                'reason' => 'reason',
                'plannedStart' => 'plannedStart',
                'plannedEnd' => 'plannedEnd',
                'taskType' => 'taskType',
                'scheduleDetails' => 'scheduleDetails',
                'estimatedHours' => 'estimatedHours',
            ];
            foreach ($fields as $field => $source) {
                $oldValue = $oldTask[$source] ?? null;
                $newValue = $task[$source] ?? null;
                if ($field === 'estimatedHours') {
                    $oldValue = round((float) $oldValue, 2);
                    $newValue = round((float) $newValue, 2);
                }
                if ($this->activityValue($oldValue) !== $this->activityValue($newValue)) {
                    $oldFields[$field] = $oldValue;
                    $newFields[$field] = $newValue;
                }
            }
            $oldParent = ($oldTask['parentId'] ?? null) === null ? null : ($beforeParents[(string) $oldTask['parentId']] ?? null);
            $newParent = ($task['parentId'] ?? null) === null ? null : ($afterParents[(string) $task['parentId']] ?? null);
            if ($oldParent !== $newParent) {
                $oldFields['parentTask'] = $oldParent;
                $newFields['parentTask'] = $newParent;
            }
            if ($oldFields !== []) {
                $events[] = $this->activityChange(
                    $key,
                    $task,
                    'task_updated',
                    json_encode($oldFields, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
                    json_encode($newFields, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}'
                );
            }
        }

        foreach ($beforeByKey as $key => $task) {
            if (! isset($afterByKey[$key])) {
                $events[] = $this->activityChange(
                    $key,
                    $task,
                    'task_removed',
                    json_encode($this->taskActivitySnapshot($task), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
                    null
                );
            }
        }

        return $events;
    }

    /** @param array<string, mixed> $task @return array<string, mixed> */
    private function taskActivitySnapshot(array $task): array
    {
        $progress = round((float) ($task['progressPct'] ?? 0), 2);
        return [
            'title' => (string) ($task['title'] ?? ''),
            'plannedStart' => (string) ($task['plannedStart'] ?? ''),
            'plannedEnd' => (string) ($task['plannedEnd'] ?? ''),
            'progressPct' => $progress,
            'status' => $this->statusForProgress($progress),
        ];
    }

    /** @param array<string, mixed> $task @return array<string, mixed> */
    private function activityChange(string $key, array $task, string $type, ?string $oldValue, ?string $newValue): array
    {
        if ($type === 'task_created' && $newValue === null) {
            $newValue = json_encode($this->taskActivitySnapshot($task), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        }
        return [
            'task_key' => $key,
            'task_title' => mb_substr((string) ($task['title'] ?? ''), 0, 191),
            'event_type' => $type,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ];
    }

    private function formatPercent(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.') . '%';
    }

    private function activityValue(mixed $value): string
    {
        return is_array($value)
            ? (json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]')
            : (string) ($value ?? '');
    }

    /** @param array<string, mixed> $row @return array<string, mixed> */
    private function formatActivityEvent(array $row): array
    {
        $createdAt = (string) ($row['created_at'] ?? '');
        return [
            'id' => (int) ($row['id'] ?? 0),
            'assignmentId' => (int) ($row['employee_kpi_id'] ?? 0),
            'taskKey' => (string) ($row['task_key'] ?? ''),
            'taskTitle' => (string) ($row['task_title'] ?? ''),
            'eventType' => (string) ($row['event_type'] ?? ''),
            'oldValue' => $row['old_value'] ?? null,
            'newValue' => $row['new_value'] ?? null,
            'createdAt' => $createdAt,
            'date' => substr($createdAt, 0, 10),
            'count' => 1,
        ];
    }

    /** @return array<string, mixed> */
    private function formatBreakdown(array $row): array
    {
        return [
            'id'             => (int) ($row['id'] ?? 0),
            'taskKey'        => (string) (($row['task_key'] ?? '') !== '' ? $row['task_key'] : 'legacy-' . (int) ($row['id'] ?? 0)),
            'parentId'       => isset($row['parent_id']) && (int) $row['parent_id'] > 0 ? (int) $row['parent_id'] : null,
            'title'          => (string) ($row['title'] ?? ''),
            'description'    => (string) ($row['description'] ?? ''),
            'reason'         => (string) ($row['reason'] ?? ''),
            'plannedStart'   => (string) ($row['planned_start'] ?? ''),
            'plannedEnd'     => (string) ($row['planned_end'] ?? ''),
            'taskType'       => (string) ($row['task_type'] ?? 'daily'),
            'scheduleDetails'=> is_string($row['schedule_details'] ?? null) ? (json_decode((string) $row['schedule_details'], true) ?: []) : [],
            'estimatedHours' => (float) ($row['estimated_hours'] ?? 0),
            'actualHours'    => (float) ($row['actual_hours'] ?? 0),
            'progressPct'    => (float) ($row['progress_pct'] ?? 0),
            'status'         => (string) ($row['status'] ?? 'Not Started'),
        ];
    }

    /** @param list<array<string, mixed>> $tasks @return array<string, mixed> */
    private function formatPlanVersion(array $row, array $tasks): array
    {
        $major = (int) ($row['version_major'] ?? 1);
        $minor = (int) ($row['version_minor'] ?? 0);
        return [
            'id'          => (int) ($row['id'] ?? 0),
            'label'       => 'v' . $major . '.' . $minor,
            'versionMajor'=> $major,
            'versionMinor'=> $minor,
            'status'      => (string) ($row['status'] ?? self::STATUS_DRAFT),
            'createdAt'   => (string) ($row['created_at'] ?? ''),
            'submittedAt' => (string) ($row['submitted_at'] ?? ''),
            'tasks'       => $tasks,
        ];
    }

    /** @return array<string, mixed> */
    private function failure(string $message, int $httpStatus): array
    {
        return ['success' => false, 'httpStatus' => $httpStatus, 'errors' => [$message]];
    }
}
