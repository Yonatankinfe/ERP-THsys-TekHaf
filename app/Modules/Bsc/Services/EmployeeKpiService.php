<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscDepartmentKpisModel;
use App\Modules\Bsc\Models\BscDepartmentVersionsModel;
use App\Modules\Bsc\Models\BscEmployeeKpisModel;
use App\Modules\Bsc\Models\BscEmployeeKpiTargetsModel;
use App\Modules\Bsc\Models\BscEmployeeVersionsModel;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Models\BscVersionsModel;
use Config\Database;
use Throwable;

/**
 * EmployeeKpiService — Business logic for employee KPI assignments and WBS performance tracking.
 *
 * Each assignment connects:
 *   Scorecard -> Perspective -> Strategic Objective (LINKED OBJECTIVE)
 *   -> Corporate KPI -> Department KPI Measurement -> Employee Assignment (WBS Task)
 *
 * Versioning Rules:
 * - A new employee KPI version is created ONLY if changes exist.
 * - If no changes exist, new version creation is rejected.
 * - When an employee version is published, it locks and becomes immutable.
 * - Revisions can be saved to fork new version lineages (v1.0 -> v2.0 -> ...).
 *
 * Standards:
 * - 7.2 Service: contains business logic, calculations, workflow transitions, transactions
 * - 8.1 Workflow Validation: ensures department KPI is locked before employee assignment
 * - 11.6 Transactions for multi-step mutations
 */
class EmployeeKpiService
{
    private BscEmployeeKpisModel $employeeKpis;
    private BscEmployeeKpiTargetsModel $employeeKpiTargets;
    private BscDepartmentKpisModel $departmentKpis;
    private BscDepartmentVersionsModel $deptVersions;
    private BscEmployeeVersionsModel $empVersions;
    private BscPeriodsModel $periods;

    public function __construct()
    {
        $this->employeeKpis       = model(BscEmployeeKpisModel::class);
        $this->employeeKpiTargets = model(BscEmployeeKpiTargetsModel::class);
        $this->departmentKpis     = model(BscDepartmentKpisModel::class);
        $this->deptVersions       = model(BscDepartmentVersionsModel::class);
        $this->empVersions        = model(BscEmployeeVersionsModel::class);
        $this->periods            = model(BscPeriodsModel::class);
    }

    /**
     * Retrieves active employees belonging to the specified department.
     *
     * @param int $departmentId
     * @return list<array{id: int, name: string, code: string, job_title: string, first_name: string, last_name: string}>
     */
    public function getDepartmentEmployees(int $departmentId): array
    {
        $db = Database::connect();

        $rows = $db->table('employees e')
            ->select('e.id, e.employee_code, e.job_title, u.first_name, u.last_name')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.department_id', $departmentId)
            ->where('e.deleted_at', null)
            ->orderBy('u.first_name', 'ASC')
            ->orderBy('u.last_name', 'ASC')
            ->get()
            ->getResultArray();

        $employees = [];

        foreach ($rows as $r) {
            $firstName = trim((string) ($r['first_name'] ?? ''));
            $lastName  = trim((string) ($r['last_name'] ?? ''));
            $fullName  = trim($firstName . ' ' . $lastName);

            if ($fullName === '') {
                $fullName = 'Employee #' . (string) ($r['employee_code'] ?? $r['id']);
            }

            $employees[] = [
                'id'         => (int) $r['id'],
                'name'       => $fullName,
                'code'       => (string) ($r['employee_code'] ?? ''),
                'job_title'  => trim((string) ($r['job_title'] ?? '')),
                'first_name' => $firstName,
                'last_name'  => $lastName,
            ];
        }

        return $employees;
    }

    /**
     * Resolves or initializes the active employee version for a given department version.
     *
     * @param int         $bscVersionId
     * @param int         $deptVersionId
     * @param int         $departmentId
     * @param string|null $empVersionHash
     * @param int|null    $userId
     * @return array<string, mixed>
     */
    public function getOrCreateActiveEmpVersion(
        int $bscVersionId,
        int $deptVersionId,
        int $departmentId,
        ?string $empVersionHash = null,
        ?int $userId = null
    ): array {
        if ($empVersionHash !== null && $empVersionHash !== '') {
            $specified = $this->empVersions->findByHashId($empVersionHash);
            if ($specified !== null && (int) $specified['dept_version_id'] === $deptVersionId) {
                return $specified;
            }
        }

        $latest = $this->empVersions->findLatestForDeptVersion($deptVersionId);
        if ($latest !== null) {
            return $latest;
        }

        // Initialize initial v1.0 draft version
        $newId = (int) $this->empVersions->insert([
            'bsc_version_id'        => $bscVersionId,
            'dept_version_id'       => $deptVersionId,
            'department_id'         => $departmentId,
            'label'                 => 'v1.0',
            'status'                => 'draft',
            'change_reason'         => 'Initial employee KPI allocation',
            'parent_emp_version_id' => null,
            'lineage_root_id'       => null,
            'created_by'            => $userId,
            'published_at'          => null,
        ]);

        $this->empVersions->update($newId, ['lineage_root_id' => $newId]);

        // If there were any legacy unversioned assignments, associate them with v1.0
        $this->employeeKpis->where('dept_version_id', $deptVersionId)
            ->where('emp_version_id', null)
            ->set(['emp_version_id' => $newId])
            ->update();

        $created = $this->empVersions->find($newId);
        $created['lineage_root_id'] = $newId;

        return $created;
    }

    /**
     * Explicitly forks a new employee version draft from the latest published version.
     *
     * @param int         $deptVersionId
     * @param string|null $changeReason
     * @param int|null    $userId
     * @return array{success: bool, errors: list<string>, version?: array<string, mixed>}
     */
    public function createEmployeeVersion(int $deptVersionId, ?string $changeReason, ?int $userId): array
    {
        $deptVer = $this->deptVersions->find($deptVersionId);
        if ($deptVer === null) {
            return ['success' => false, 'errors' => ['Department version not found.']];
        }

        $latest = $this->empVersions->findLatestForDeptVersion($deptVersionId);

        if ($latest !== null && (string) ($latest['status'] ?? '') === 'draft') {
            return [
                'success' => false,
                'errors'  => [sprintf('A draft version (%s) already exists. Please edit or publish it before creating another version.', $latest['label'])],
            ];
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $nextLabel = $this->empVersions->getNextLabel($deptVersionId);

            $parentEmpVerId = $latest !== null ? (int) $latest['id'] : null;
            $lineageRootId  = $latest !== null ? (int) ($latest['lineage_root_id'] ?: $latest['id']) : null;

            $newEmpVerId = (int) $this->empVersions->insert([
                'bsc_version_id'        => (int) $deptVer['bsc_version_id'],
                'dept_version_id'       => $deptVersionId,
                'department_id'         => (int) $deptVer['department_id'],
                'label'                 => $nextLabel,
                'status'                => 'draft',
                'change_reason'         => trim((string) ($changeReason ?: 'New employee revision draft')),
                'parent_emp_version_id' => $parentEmpVerId,
                'lineage_root_id'       => $lineageRootId,
                'created_by'            => $userId,
                'published_at'          => null,
            ]);

            if ($lineageRootId === null) {
                $this->empVersions->update($newEmpVerId, ['lineage_root_id' => $newEmpVerId]);
            }

            // Clone previous assignments and targets if parent exists
            if ($parentEmpVerId !== null) {
                $previousAssignments = $this->employeeKpis->where('emp_version_id', $parentEmpVerId)->findAll();
                $prevIds             = array_map(static fn (array $a): int => (int) $a['id'], $previousAssignments);
                $prevTargets         = $prevIds !== [] ? $this->employeeKpiTargets->findForEmployeeKpis($prevIds) : [];

                $prevTargetMap = [];
                foreach ($prevTargets as $pt) {
                    $prevTargetMap[(int) $pt['employee_kpi_id']][] = $pt;
                }

                foreach ($previousAssignments as $pa) {
                    $oldId = (int) $pa['id'];
                    $copyData = $pa;
                    unset($copyData['id'], $copyData['created_at'], $copyData['updated_at'], $copyData['deleted_at']);
                    $copyData['emp_version_id'] = $newEmpVerId;
                    $copyData['assigned_by']    = $userId;

                    $newAssignId = (int) $this->employeeKpis->insert($copyData);

                    if (isset($prevTargetMap[$oldId])) {
                        foreach ($prevTargetMap[$oldId] as $targetRow) {
                            $this->employeeKpiTargets->insert([
                                'employee_kpi_id' => $newAssignId,
                                'period_id'       => (int) $targetRow['period_id'],
                                'target'          => $targetRow['target'],
                            ]);
                        }
                    }
                }
            }

            $db->transCommit();
            $newVer = $this->empVersions->find($newEmpVerId);

            return ['success' => true, 'errors' => [], 'version' => $newVer];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'createEmployeeVersion failed: {m}', ['m' => $e->getMessage()]);

            return ['success' => false, 'errors' => ['Failed to create new employee version: ' . $e->getMessage()]];
        }
    }

    /**
     * Publishes and locks an employee version.
     *
     * @param int      $empVersionId
     * @param int|null $userId
     * @return array{success: bool, errors: list<string>, version?: array<string, mixed>}
     */
    public function publishEmployeeVersion(int $empVersionId, ?int $userId = null): array
    {
        $version = $this->empVersions->find($empVersionId);
        if ($version === null) {
            return ['success' => false, 'errors' => ['Employee version not found.']];
        }

        if ((string) ($version['status'] ?? '') === 'published') {
            return ['success' => true, 'errors' => [], 'version' => $version];
        }

        $deptVersionId = (int) $version['dept_version_id'];

        // Ensure only one employee version is published: archive previous published ones
        Database::connect()->table('bsc_employee_versions')
            ->where('dept_version_id', $deptVersionId)
            ->where('id !=', $empVersionId)
            ->where('status', 'published')
            ->update(['status' => 'archived']);

        $this->empVersions->update($empVersionId, [
            'status'       => 'published',
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        $updated = $this->empVersions->find($empVersionId);

        return ['success' => true, 'errors' => [], 'version' => $updated];
    }

    /**
     * Checks if the submitted assignments contain actual changes compared to the existing stored version.
     *
     * @param int                                  $deptVersionId
     * @param int                                  $empVersionId
     * @param list<array<string, mixed>>           $submittedAssignments
     * @return bool True if differences exist, False if identical.
     */
    public function hasEmployeeChanges(int $deptVersionId, int $empVersionId, array $submittedAssignments): bool
    {
        $existing = $this->employeeKpis->findForDeptVersion($deptVersionId, $empVersionId);

        // Filter valid submitted assignments
        $submittedValid = [];
        foreach ($submittedAssignments as $sub) {
            $kpiId = (int) ($sub['department_kpi_id'] ?? 0);
            $empId = (int) ($sub['employee_id'] ?? 0);
            if ($kpiId > 0 && $empId > 0) {
                $submittedValid[] = $sub;
            }
        }

        if (count($existing) !== count($submittedValid)) {
            return true;
        }

        // Load existing targets
        $existingIds     = array_map(static fn (array $a): int => (int) $a['id'], $existing);
        $targetsRaw      = $existingIds !== [] ? $this->employeeKpiTargets->findForEmployeeKpis($existingIds) : [];
        $existingTargets = [];
        foreach ($targetsRaw as $t) {
            $existingTargets[(int) $t['employee_kpi_id']][(int) $t['period_id']] = (float) $t['target'];
        }

        // Index existing by ID
        $existingMap = [];
        foreach ($existing as $ex) {
            $existingMap[(int) $ex['id']] = $ex;
        }

        foreach ($submittedValid as $sub) {
            $subId = (int) ($sub['id'] ?? 0);
            if ($subId <= 0 || ! isset($existingMap[$subId])) {
                // New task added
                return true;
            }

            $ex = $existingMap[$subId];

            if ((int) $ex['employee_id'] !== (int) $sub['employee_id']) {
                return true;
            }
            if ((int) $ex['department_kpi_id'] !== (int) $sub['department_kpi_id']) {
                return true;
            }
            if (trim((string) ($ex['wbs_code'] ?? '')) !== trim((string) ($sub['wbs_code'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['level'] ?? '')) !== trim((string) ($sub['level'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['role'] ?? '')) !== trim((string) ($sub['role'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['system_module'] ?? '')) !== trim((string) ($sub['system_module'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['task_description'] ?? '')) !== trim((string) ($sub['task_description'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['month'] ?? '')) !== trim((string) ($sub['month'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['week'] ?? '')) !== trim((string) ($sub['week'] ?? ''))) {
                return true;
            }
            if ((int) ($ex['working_days'] ?? 0) !== (int) ($sub['working_days'] ?? 0)) {
                return true;
            }
            if (abs((float) ($ex['weight'] ?? 0) - (float) ($sub['weight'] ?? 0)) > 0.0001) {
                return true;
            }
            if (abs((float) ($ex['baseline_pct'] ?? 0) - (float) ($sub['baseline_pct'] ?? 0)) > 0.0001) {
                return true;
            }
            if (abs((float) ($ex['target_pct'] ?? 0) - (float) ($sub['target_pct'] ?? 0)) > 0.0001) {
                return true;
            }
            if (abs((float) ($ex['actual_pct'] ?? 0) - (float) ($sub['actual_pct'] ?? 0)) > 0.0001) {
                return true;
            }
            if (abs((float) ($ex['progress_pct'] ?? 0) - (float) ($sub['progress_pct'] ?? 0)) > 0.0001) {
                return true;
            }
            if (abs((float) ($ex['variance_pct'] ?? 0) - (float) ($sub['variance_pct'] ?? 0)) > 0.0001) {
                return true;
            }
            if (trim((string) ($ex['status'] ?? '')) !== trim((string) ($sub['status'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['source_minutes'] ?? '')) !== trim((string) ($sub['source_minutes'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['reported_baseline_notes'] ?? '')) !== trim((string) ($sub['reported_baseline_notes'] ?? ''))) {
                return true;
            }
            if (trim((string) ($ex['notes'] ?? '')) !== trim((string) ($sub['notes'] ?? ''))) {
                return true;
            }

            // Compare period targets
            $subTargets = (array) ($sub['targets'] ?? []);
            $exT        = $existingTargets[$subId] ?? [];
            foreach ($subTargets as $pid => $val) {
                $pid    = (int) $pid;
                $subVal = ($val === '' || $val === null) ? null : (float) $val;
                $exVal  = $exT[$pid] ?? null;

                if ($subVal !== null && $exVal === null) {
                    return true;
                }
                if ($subVal === null && $exVal !== null) {
                    return true;
                }
                if ($subVal !== null && $exVal !== null && abs($subVal - $exVal) > 0.0001) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Loads the complete employee assignment dataset for a locked department KPI version.
     *
     * @param string      $scorecardHash
     * @param list<int>   $departmentIds
     * @param string|null $deptVersionHash
     * @param string|null $empVersionHash
     * @return array<string, mixed>
     */
    public function getAssignmentBoardData(
        string $scorecardHash,
        array $departmentIds,
        ?string $deptVersionHash = null,
        ?string $empVersionHash = null
    ): array {
        $departmentIds = array_values(array_unique(array_filter(array_map('intval', $departmentIds))));

        if ($departmentIds === []) {
            return ['found' => false, 'reason' => 'forbidden', 'error' => 'No department assigned.'];
        }

        $version = model(BscVersionsModel::class)->findByHashId($scorecardHash);

        if ($version === null) {
            return ['found' => false, 'reason' => 'missing', 'error' => 'Scorecard not found.'];
        }

        $versionId     = (int) $version['id'];
        $primaryDeptId = (int) $departmentIds[0];

        // Resolve department version
        $activeDeptVer = null;

        if ($deptVersionHash !== null && $deptVersionHash !== '') {
            $specified = $this->deptVersions->findByHashId($deptVersionHash);
            if (
                $specified !== null
                && (int) $specified['bsc_version_id'] === $versionId
                && in_array((int) $specified['department_id'], $departmentIds, true)
            ) {
                $activeDeptVer = $specified;
            }
        }

        if ($activeDeptVer === null) {
            $activeDeptVer = $this->deptVersions->findLatestForDepartment($versionId, $primaryDeptId);
        }

        if ($activeDeptVer === null) {
            return ['found' => false, 'reason' => 'missing', 'error' => 'Department KPI version not found.'];
        }

        // Rule: Department KPI must be finished and published before assigning employees
        $isLocked = ((string) ($activeDeptVer['status'] ?? 'draft')) === 'published';

        if (! $isLocked) {
            return [
                'found'   => false,
                'reason'  => 'not_locked',
                'error'   => 'Department KPIs must be finished and published before assigning employees.',
                'backUrl' => site_url(ADMIN_AREA . '/bsc/department-kpi/' . $scorecardHash . '/version/' . (string) $activeDeptVer['hash_id']),
            ];
        }

        $deptVersionId = (int) $activeDeptVer['id'];
        $db            = Database::connect();

        // Resolve or initialize active employee version
        $activeEmpVer = $this->getOrCreateActiveEmpVersion(
            $versionId,
            $deptVersionId,
            $primaryDeptId,
            $empVersionHash,
            null
        );

        $empVersionId = (int) $activeEmpVer['id'];

        // Load employee version history
        $empHistoryRaw = $this->empVersions->findHistory($deptVersionId);
        $empHistory    = array_map(static fn (array $v): array => [
            'id'           => (int) $v['id'],
            'hashId'       => (string) $v['hash_id'],
            'label'        => (string) ($v['label'] ?? 'v1.0'),
            'status'       => (string) ($v['status'] ?? 'draft'),
            'publishedAt'  => (string) ($v['published_at'] ?? ''),
            'createdAt'    => (string) ($v['created_at'] ?? ''),
            'changeReason' => (string) ($v['change_reason'] ?? ''),
        ], $empHistoryRaw);

        // Load department measurements with full cascade and LINKED OBJECTIVE
        $measurementRows = $db->table('bsc_department_kpis dk')
            ->select(
                'dk.id AS dept_kpi_id, dk.name AS measurement_name, dk.description AS measurement_desc, '
                . 'dk.unit_label, dk.weight AS dept_weight, dk.polarity, dk.frequency, '
                . 'k.id AS corporate_kpi_id, k.name AS corporate_kpi_name, k.code AS corporate_kpi_code, '
                . 'o.id AS objective_id, o.name AS objective_name, o.code AS objective_code, '
                . 'p.id AS perspective_id, p.name AS perspective_name, p.color AS perspective_color'
            )
            ->join('bsc_kpis k', 'k.id = dk.parent_kpi_id', 'left')
            ->join('bsc_objectives o', 'o.id = k.objective_id', 'left')
            ->join('bsc_perspectives p', 'p.id = o.perspective_id', 'left')
            ->where('dk.dept_version_id', $deptVersionId)
            ->where('dk.deleted_at', null)
            ->orderBy('p.sort_order', 'ASC')
            ->orderBy('o.sort_order', 'ASC')
            ->orderBy('k.sort_order', 'ASC')
            ->orderBy('dk.id', 'ASC')
            ->get()
            ->getResultArray();

        // Load existing employee assignments for this emp_version_id
        $assignmentsRaw = $this->employeeKpis->findForDeptVersion($deptVersionId, $empVersionId);
        $assignmentIds  = array_map(static fn (array $a): int => (int) $a['id'], $assignmentsRaw);

        // Load employee quarterly targets
        $targetsRaw = $assignmentIds !== [] ? $this->employeeKpiTargets->findForEmployeeKpis($assignmentIds) : [];
        $empTargets = [];

        foreach ($targetsRaw as $t) {
            $empKpiId  = (int) $t['employee_kpi_id'];
            $periodId  = (int) $t['period_id'];
            $empTargets[$empKpiId][$periodId] = rtrim(rtrim(number_format((float) $t['target'], 2), '0'), '.');
        }

        // Group assignments by department_kpi_id
        $groupedAssignments     = [];
        $totalAssignedEmployees = count($assignmentsRaw);

        foreach ($assignmentsRaw as $a) {
            $deptKpiId = (int) $a['department_kpi_id'];
            $aId       = (int) $a['id'];

            $groupedAssignments[$deptKpiId][] = [
                'id'                    => $aId,
                'employeeId'            => (int) $a['employee_id'],
                'employeeName'          => trim((string) (($a['first_name'] ?? '') . ' ' . ($a['last_name'] ?? ''))),
                'employeeCode'          => (string) ($a['employee_code'] ?? ''),
                'jobTitle'              => (string) ($a['job_title'] ?? ''),
                'wbsCode'               => (string) ($a['wbs_code'] ?? ''),
                'level'                 => (string) ($a['level'] ?? 'Month Task'),
                'role'                  => (string) ($a['role'] ?? ($a['job_title'] ?? '')),
                'systemModule'          => (string) ($a['system_module'] ?? 'TEKHAF'),
                'taskDescription'       => (string) ($a['task_description'] ?? ''),
                'month'                 => (string) ($a['month'] ?? 'M1'),
                'week'                  => (string) ($a['week'] ?? 'W1'),
                'workingDays'           => (int) ($a['working_days'] ?? 0),
                'weight'                => (float) ($a['weight'] ?? 0),
                'baselinePct'           => (float) ($a['baseline_pct'] ?? 0),
                'targetPct'             => (float) ($a['target_pct'] ?? 100),
                'actualPct'             => (float) ($a['actual_pct'] ?? 0),
                'progressPct'           => (float) ($a['progress_pct'] ?? 0),
                'variancePct'           => (float) ($a['variance_pct'] ?? 0),
                'status'                => (string) ($a['status'] ?? 'On Track'),
                'sourceMinutes'         => (string) ($a['source_minutes'] ?? ''),
                'reportedBaselineNotes' => (string) ($a['reported_baseline_notes'] ?? ''),
                'notes'                 => (string) ($a['notes'] ?? ''),
                'targets'               => $empTargets[$aId] ?? [],
            ];
        }

        // Build measurements list with LINKED OBJECTIVE
        $measurements = [];

        foreach ($measurementRows as $m) {
            $mId          = (int) $m['dept_kpi_id'];
            $assignedRows = $groupedAssignments[$mId] ?? [];

            $measurements[] = [
                'id'               => $mId,
                'name'             => (string) $m['measurement_name'],
                'description'      => (string) ($m['measurement_desc'] ?? ''),
                'unitLabel'        => (string) ($m['unit_label'] ?? ''),
                'deptWeight'       => (float) $m['dept_weight'],
                'polarity'         => (string) $m['polarity'],
                'frequency'        => (string) $m['frequency'],
                // Linked Corporate KPI
                'corporateKpiId'   => (int) $m['corporate_kpi_id'],
                'corporateKpiName' => (string) $m['corporate_kpi_name'],
                'corporateKpiCode' => (string) ($m['corporate_kpi_code'] ?? ''),
                // LINKED OBJECTIVE (cascaded down from scorecard)
                'objectiveId'      => (int) ($m['objective_id'] ?? 0),
                'objectiveName'    => (string) ($m['objective_name'] ?? 'General Objective'),
                'objectiveCode'    => (string) ($m['objective_code'] ?? ''),
                // LINKED PERSPECTIVE
                'perspectiveId'    => (int) ($m['perspective_id'] ?? 0),
                'perspectiveName'  => (string) ($m['perspective_name'] ?? 'Corporate'),
                'perspectiveColor' => (string) ($m['perspective_color'] ?: '#2563eb'),
                // Assigned employees
                'assignments'      => $assignedRows,
                'assignedCount'    => count($assignedRows),
            ];
        }

        // Load active periods and department employees
        $periods   = $this->loadPeriods();
        $employees = $this->getDepartmentEmployees($primaryDeptId);

        // Load department name
        $deptRow  = $db->table('departments')->select('title')->where('id', $primaryDeptId)->get()->getRowArray();
        $deptName = trim((string) ($deptRow['title'] ?? 'Department'));

        return [
            'found'                  => true,
            'reason'                 => null,
            'scorecard'              => [
                'id'        => $versionId,
                'hashId'    => (string) $version['hash_id'],
                'title'     => (string) $version['title'],
                'label'     => (string) ($version['label'] ?? 'v1.0'),
                'scopeYear' => (int) $version['scope_year'],
            ],
            'deptVersion'            => [
                'id'          => $deptVersionId,
                'hashId'      => (string) $activeDeptVer['hash_id'],
                'label'       => (string) ($activeDeptVer['label'] ?? 'v1.0'),
                'status'      => (string) ($activeDeptVer['status'] ?? 'published'),
                'publishedAt' => (string) ($activeDeptVer['published_at'] ?? ''),
            ],
            'empVersion'             => [
                'id'           => $empVersionId,
                'hashId'       => (string) $activeEmpVer['hash_id'],
                'label'        => (string) ($activeEmpVer['label'] ?? 'v1.0'),
                'status'       => (string) ($activeEmpVer['status'] ?? 'draft'),
                'publishedAt'  => (string) ($activeEmpVer['published_at'] ?? ''),
                'changeReason' => (string) ($activeEmpVer['change_reason'] ?? ''),
            ],
            'empVersions'            => $empHistory,
            'department'             => [
                'id'   => $primaryDeptId,
                'name' => $deptName,
            ],
            'periods'                => $periods,
            'employees'              => $employees,
            'measurements'           => $measurements,
            'totalMeasurements'      => count($measurements),
            'totalAssignedEmployees' => $totalAssignedEmployees,
        ];
    }

    /**
     * Saves employee assignments for a department KPI version.
     * Enforces change detection: if version is published, only forks a new version if actual changes exist.
     *
     * @param string                $scorecardHash
     * @param list<int>             $departmentIds
     * @param array<string, mixed>  $input
     * @param int|null              $userId
     * @param string|null           $deptVersionHash
     * @param string|null           $empVersionHash
     * @return array{success: bool, errors: list<string>, count: int, new_version?: bool, no_changes?: bool, empVersion?: array<string, mixed>, message?: string}
     */
    public function saveAssignments(
        string $scorecardHash,
        array $departmentIds,
        array $input,
        ?int $userId = null,
        ?string $deptVersionHash = null,
        ?string $empVersionHash = null
    ): array {
        $fail = static fn (string $m): array => ['success' => false, 'errors' => [$m], 'count' => 0];

        $departmentIds = array_values(array_unique(array_filter(array_map('intval', $departmentIds))));

        if ($departmentIds === []) {
            return $fail('You do not head a department.');
        }

        $version = model(BscVersionsModel::class)->findByHashId($scorecardHash);

        if ($version === null) {
            return $fail('Scorecard not found.');
        }

        $versionId     = (int) $version['id'];
        $primaryDeptId = (int) $departmentIds[0];

        $deptVer = null;
        if ($deptVersionHash !== null && $deptVersionHash !== '') {
            $deptVer = $this->deptVersions->findByHashId($deptVersionHash);
        }

        if ($deptVer === null) {
            $deptVer = $this->deptVersions->findLatestForDepartment($versionId, $primaryDeptId);
        }

        if ($deptVer === null) {
            return $fail('Department version not found.');
        }

        if (((string) ($deptVer['status'] ?? 'draft')) !== 'published') {
            return $fail('Cannot assign employees: Department KPIs must be published and locked first.');
        }

        $deptVersionId = (int) $deptVer['id'];

        // Resolve active employee version
        $activeEmpVer = $this->getOrCreateActiveEmpVersion(
            $versionId,
            $deptVersionId,
            $primaryDeptId,
            $empVersionHash,
            $userId
        );

        $empVersionId   = (int) $activeEmpVer['id'];
        $isEmpPublished = ((string) ($activeEmpVer['status'] ?? 'draft')) === 'published';
        $action         = (string) ($input['action'] ?? ($isEmpPublished ? 'revision' : 'draft'));

        // Fetch valid department measurements for this version
        $validMeasurements = $this->departmentKpis->where('dept_version_id', $deptVersionId)->findAll();
        $measurementMap    = [];

        foreach ($validMeasurements as $vm) {
            $measurementMap[(int) $vm['id']] = (int) $vm['parent_kpi_id'];
        }

        // Fetch valid employee IDs in this department
        $deptEmployees  = $this->getDepartmentEmployees($primaryDeptId);
        $validEmpIds    = array_column($deptEmployees, 'id');
        $validPeriodIds = array_column($this->loadPeriods(), 'id');

        $submittedAssignments = (array) ($input['assignments'] ?? []);

        // ── CHANGE DETECTION CHECK ──
        // "only if here is a chnage then new version should be created but if there is no new change then new version should not be created"
        if ($isEmpPublished) {
            $hasChanges = $this->hasEmployeeChanges($deptVersionId, $empVersionId, $submittedAssignments);
            if (! $hasChanges) {
                return [
                    'success'    => false,
                    'no_changes' => true,
                    'errors'     => ['No changes detected. A new employee KPI version is only created when changes exist.'],
                    'count'      => 0,
                    'empVersion' => $activeEmpVer,
                ];
            }
        }

        $prepared = [];
        $errors   = [];
        $seen     = [];

        foreach ($submittedAssignments as $idx => $row) {
            $deptKpiId  = (int) ($row['department_kpi_id'] ?? 0);
            $employeeId = (int) ($row['employee_id'] ?? 0);

            if ($deptKpiId === 0 && $employeeId === 0) {
                continue;
            }

            if (! isset($measurementMap[$deptKpiId])) {
                $errors[] = 'Invalid department measurement specified.';
                continue;
            }

            if (! in_array($employeeId, $validEmpIds, true)) {
                $errors[] = 'Selected employee does not belong to your department.';
                continue;
            }

            $wbsCode     = trim((string) ($row['wbs_code'] ?? ''));
            $taskDesc    = trim((string) ($row['task_description'] ?? ''));
            $dedupeKey   = $deptKpiId . '_' . $employeeId . '_' . $wbsCode . '_' . $taskDesc;

            if (isset($seen[$dedupeKey])) {
                $errors[] = sprintf('Duplicate task detected for the same employee under WBS code "%s".', esc($wbsCode));
                continue;
            }
            $seen[$dedupeKey] = true;

            $weight = (float) ($row['weight'] ?? 0.0);
            if ($weight < 0.0 || $weight > 100.0) {
                $errors[] = 'Assigned weight must be between 0 and 100.';
                continue;
            }

            $baselinePct = (float) ($row['baseline_pct'] ?? 0.0);
            $targetPct   = (float) ($row['target_pct'] ?? 100.0);
            $actualPct   = (float) ($row['actual_pct'] ?? 0.0);
            $progressPct = (float) ($row['progress_pct'] ?? 0.0);

            // Calculate variance vs target (Actual % - Target %)
            $variancePct = isset($row['variance_pct']) && $row['variance_pct'] !== ''
                ? (float) $row['variance_pct']
                : round($actualPct - $targetPct, 2);

            $targets = [];
            foreach ((array) ($row['targets'] ?? []) as $pid => $val) {
                $pid = (int) $pid;
                if ($val === '' || $val === null || ! in_array($pid, $validPeriodIds, true)) {
                    continue;
                }
                if (! is_numeric($val)) {
                    $errors[] = 'Target commitment must be a numeric value.';
                    continue 2;
                }
                $targets[$pid] = (float) $val;
            }

            $prepared[] = [
                'id'                      => (int) ($row['id'] ?? 0),
                'dept_version_id'         => $deptVersionId,
                'version_id'              => $versionId,
                'department_id'           => $primaryDeptId,
                'parent_kpi_id'           => $measurementMap[$deptKpiId],
                'department_kpi_id'       => $deptKpiId,
                'employee_id'             => $employeeId,
                'wbs_code'                => $wbsCode,
                'level'                   => trim((string) ($row['level'] ?? 'Month Task')),
                'role'                    => trim((string) ($row['role'] ?? '')),
                'system_module'           => trim((string) ($row['system_module'] ?? 'TEKHAF')),
                'task_description'        => $taskDesc,
                'month'                   => trim((string) ($row['month'] ?? 'M1')),
                'week'                    => trim((string) ($row['week'] ?? 'W1')),
                'working_days'            => max(0, (int) ($row['working_days'] ?? 0)),
                'weight'                  => $weight,
                'baseline_pct'            => $baselinePct,
                'target_pct'              => $targetPct,
                'actual_pct'              => $actualPct,
                'progress_pct'            => $progressPct,
                'variance_pct'            => $variancePct,
                'status'                  => trim((string) ($row['status'] ?? 'On Track')),
                'source_minutes'          => trim((string) ($row['source_minutes'] ?? '')),
                'reported_baseline_notes' => trim((string) ($row['reported_baseline_notes'] ?? '')),
                'notes'                   => trim((string) ($row['notes'] ?? '')),
                'assigned_by'             => $userId,
                'targets'                 => $targets,
            ];
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors, 'count' => 0];
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $targetEmpVerId = $empVersionId;
            $newVersionCreated = false;
            $newVersionRecord  = null;

            if ($isEmpPublished) {
                // Fork a new employee version with lineage
                $newLabel        = $this->empVersions->getNextLabel($deptVersionId);
                $targetStatus    = ($action === 'publish') ? 'published' : 'draft';
                $publishedAt     = ($targetStatus === 'published') ? date('Y-m-d H:i:s') : null;
                $changeReason    = trim((string) ($input['change_reason'] ?? ''));

                if ($changeReason === '') {
                    $changeReason = 'Revision created with updated employee assignments';
                }

                $parentLineageRoot = (int) ($activeEmpVer['lineage_root_id'] ?: $empVersionId);

                $targetEmpVerId = (int) $this->empVersions->insert([
                    'bsc_version_id'        => $versionId,
                    'dept_version_id'       => $deptVersionId,
                    'department_id'         => $primaryDeptId,
                    'label'                 => $newLabel,
                    'status'                => $targetStatus,
                    'change_reason'         => $changeReason,
                    'parent_emp_version_id' => $empVersionId,
                    'lineage_root_id'       => $parentLineageRoot,
                    'created_by'            => $userId,
                    'published_at'          => $publishedAt,
                ]);

                $newVersionCreated = true;
                $newVersionRecord  = $this->empVersions->find($targetEmpVerId);

                // Insert all into the new version
                $savedIds = [];
                foreach ($prepared as $p) {
                    $insertData = $p;
                    unset($insertData['id'], $insertData['targets']);
                    $insertData['emp_version_id'] = $targetEmpVerId;

                    $newAssignId = (int) $this->employeeKpis->insert($insertData);

                    if ($newAssignId > 0) {
                        $savedIds[] = $newAssignId;
                        foreach ($p['targets'] as $periodId => $val) {
                            $this->employeeKpiTargets->insert([
                                'employee_kpi_id' => $newAssignId,
                                'period_id'       => $periodId,
                                'target'          => $val,
                            ]);
                        }
                    }
                }
            } else {
                // Update in-place in existing draft
                $existingAssignments = $this->employeeKpis->where('emp_version_id', $empVersionId)->findAll();
                $keepIds = [];

                foreach ($prepared as $p) {
                    $assignId   = (int) $p['id'];
                    $updateData = $p;
                    unset($updateData['id'], $updateData['targets']);
                    $updateData['emp_version_id'] = $empVersionId;

                    if ($assignId > 0 && $this->assignmentBelongs($assignId, $existingAssignments)) {
                        $updateData['updated_at'] = date('Y-m-d H:i:s');
                        $this->employeeKpis->update($assignId, $updateData);
                    } else {
                        $assignId = (int) $this->employeeKpis->insert($updateData);
                    }

                    if ($assignId > 0) {
                        $keepIds[] = $assignId;

                        // Sync targets
                        $db->table('bsc_employee_kpi_targets')->where('employee_kpi_id', $assignId)->delete();

                        foreach ($p['targets'] as $periodId => $val) {
                            $this->employeeKpiTargets->insert([
                                'employee_kpi_id' => $assignId,
                                'period_id'       => $periodId,
                                'target'          => $val,
                            ]);
                        }
                    }
                }

                // Remove dropped assignments
                foreach ($existingAssignments as $ea) {
                    $eaId = (int) $ea['id'];
                    if (! in_array($eaId, $keepIds, true)) {
                        $this->employeeKpis->delete($eaId);
                    }
                }

                if ($action === 'publish') {
                    $this->empVersions->update($empVersionId, [
                        'status'       => 'published',
                        'published_at' => date('Y-m-d H:i:s'),
                    ]);

                    $db->table('bsc_employee_versions')
                        ->where('dept_version_id', $deptVersionId)
                        ->where('id !=', $empVersionId)
                        ->where('status', 'published')
                        ->update(['status' => 'archived']);
                }

                $savedIds = $keepIds;
                $newVersionRecord = $this->empVersions->find($empVersionId);
            }

            if ($newVersionCreated && ($targetStatus ?? '') === 'published') {
                $db->table('bsc_employee_versions')
                    ->where('dept_version_id', $deptVersionId)
                    ->where('id !=', $targetEmpVerId)
                    ->where('status', 'published')
                    ->update(['status' => 'archived']);
            }

            $db->transCommit();

            $msg = $newVersionCreated
                ? sprintf('New employee KPI version %s created with your changes.', $newVersionRecord['label'] ?? '')
                : ($action === 'publish'
                    ? sprintf('Employee KPI version %s published and locked successfully.', $newVersionRecord['label'] ?? '')
                    : 'Employee KPI assignments saved as draft successfully.');

            return [
                'success'     => true,
                'errors'      => [],
                'count'       => count($savedIds),
                'new_version' => $newVersionCreated,
                'empVersion'  => $newVersionRecord,
                'message'     => $msg,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Employee KPI assignment save failed: {m}', ['m' => $e->getMessage()]);

            return $fail('Could not save employee assignments: ' . $e->getMessage());
        }
    }

    /**
     * Checks if an assignment ID belongs to the existing assignments in the current version.
     *
     * @param int                        $id
     * @param list<array<string, mixed>> $existing
     * @return bool
     */
    private function assignmentBelongs(int $id, array $existing): bool
    {
        foreach ($existing as $row) {
            if ((int) $row['id'] === $id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Active periods from BSC Settings.
     *
     * @return list<array{id: int, name: string, range: string}>
     */
    private function loadPeriods(): array
    {
        $periods = [];

        foreach ($this->periods->getAllOrdered() as $period) {
            if ((int) ($period->is_active ?? 0) !== 1) {
                continue;
            }

            $start = $period->start_date ?? null;
            $end   = $period->end_date ?? null;

            $periods[] = [
                'id'    => (int) $period->id,
                'name'  => (string) $period->name,
                'range' => ($start === null || $end === null)
                    ? ''
                    : date('M', strtotime((string) $start)) . ' – ' . date('M', strtotime((string) $end)),
            ];
        }

        return $periods;
    }
}
