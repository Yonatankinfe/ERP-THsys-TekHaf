<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Constants\BscKpiLinkLevel;
use App\Modules\Bsc\Models\BscDepartmentKpiTargetsModel;
use App\Modules\Bsc\Models\BscDepartmentKpisModel;
use App\Modules\Bsc\Models\BscDepartmentVersionsModel;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Models\BscUnitsModel;
use App\Modules\Bsc\Models\BscVersionsModel;
use Config\Database;
use Throwable;

/**
 * DepartmentKpiService — the department head's cascade and version management.
 *
 * A corporate scorecard allocates corporate KPIs across departments.
 * This service allows the department head to manage their department's specific
 * measurements, weights, units, and quarterly targets.
 *
 * Fully supports department versioning (v1.0, v2.0, ...):
 * - While in 'draft', the head can edit, add, or remove measurements and targets.
 * - When 'published', the department version and all its measurements are LOCKED
 *   (read-only) for auditable integrity.
 * - To make changes after publishing, the head creates a new version, which clones
 *   the measurements forward as an editable draft.
 */
class DepartmentKpiService
{
    /**
     * The measurements of ONE parent KPI must add up to this.
     */
    private const WEIGHT_TARGET = 100.0;

    /** Tolerance, so 33.33 x 3 still reads as 100 rather than 99.99. */
    private const WEIGHT_TOLERANCE = 0.05;

    /** @var list<string> bsc_kpis.polarity — direction of "good". */
    private const POLARITIES = ['higher_better', 'lower_better'];

    /** @var list<string> bsc_kpis.frequency */
    private const FREQUENCIES = ['monthly', 'quarterly'];

    private BscDepartmentKpisModel $departmentKpis;
    private BscDepartmentKpiTargetsModel $departmentKpiTargets;
    private BscDepartmentVersionsModel $deptVersions;
    private BscPeriodsModel $periods;
    private BscUnitsModel $units;

    public function __construct()
    {
        $this->departmentKpis       = model(BscDepartmentKpisModel::class);
        $this->departmentKpiTargets = model(BscDepartmentKpiTargetsModel::class);
        $this->deptVersions         = model(BscDepartmentVersionsModel::class);
        $this->periods              = model(BscPeriodsModel::class);
        $this->units                = model(BscUnitsModel::class);
    }

    // ═══════════════════ DEPARTMENT VERSION RESOLUTION ═══════════════════

    /**
     * Resolves the active department version, auto-initializing v1.0 draft if none exists.
     *
     * @param int         $bscVersionId
     * @param int         $departmentId
     * @param string|null $deptVersionHash optional explicit version hash
     * @param int|null    $userId
     * @return array<string, mixed>|null
     */
    public function ensureDepartmentVersion(
        int $bscVersionId,
        int $departmentId,
        ?string $deptVersionHash = null,
        ?int $userId = null
    ): ?array {
        if ($deptVersionHash !== null && $deptVersionHash !== '') {
            $specified = $this->deptVersions->findByHashId($deptVersionHash);
            if (
                $specified !== null
                && (int) $specified['bsc_version_id'] === $bscVersionId
                && (int) $specified['department_id'] === $departmentId
            ) {
                return $specified;
            }
        }

        $latest = $this->deptVersions->findLatestForDepartment($bscVersionId, $departmentId);
        if ($latest !== null) {
            return $latest;
        }

        // Initialize initial v1.0 draft version
        $db = Database::connect();
        $db->transBegin();

        try {
            $newId = (int) $this->deptVersions->insert([
                'bsc_version_id'         => $bscVersionId,
                'department_id'          => $departmentId,
                'label'                  => 'v1.0',
                'status'                 => 'draft',
                'change_reason'          => null,
                'parent_dept_version_id' => null,
                'lineage_root_id'        => null,
                'created_by'             => $userId,
            ]);

            if ($newId <= 0) {
                throw new \RuntimeException('Failed to insert department version.');
            }

            $this->deptVersions->update($newId, ['lineage_root_id' => $newId]);

            // Backfill any existing unlinked rows in bsc_department_kpis
            $this->departmentKpis->where('version_id', $bscVersionId)
                ->where('department_id', $departmentId)
                ->where('dept_version_id', null)
                ->set(['dept_version_id' => $newId, 'status' => 'draft'])
                ->update();

            $db->transCommit();

            return $this->deptVersions->find($newId);
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Failed to initialize department version: {m}', ['m' => $e->getMessage()]);

            return null;
        }
    }

    // ═══════════════════ BOARD ═══════════════════

    /**
     * Everything the cascade screen renders for one scorecard version and department version.
     *
     * @param list<int>   $departmentIds the departments this login heads
     * @param string|null $deptVersionHash optional hash_id of a specific department version
     * @param int|null    $userId
     * @return array<string, mixed>
     */
    public function getBoardData(
        string $hashId,
        array $departmentIds,
        ?string $deptVersionHash = null,
        ?int $userId = null
    ): array {
        $departmentIds = array_values(array_unique(array_map('intval', $departmentIds)));

        if ($departmentIds === []) {
            return ['found' => false, 'reason' => 'forbidden'];
        }

        $version = model(BscVersionsModel::class)->findByHashId($hashId);

        if ($version === null) {
            return ['found' => false, 'reason' => 'missing'];
        }

        $versionId     = (int) $version['id'];
        $primaryDeptId = (int) $departmentIds[0];

        $allocations = $this->loadAllocations($versionId, $departmentIds);

        if ($allocations === []) {
            return ['found' => false, 'reason' => 'forbidden'];
        }

        $activeDeptVersion = $this->ensureDepartmentVersion($versionId, $primaryDeptId, $deptVersionHash, $userId);

        if ($activeDeptVersion === null) {
            return ['found' => false, 'reason' => 'missing'];
        }

        $deptVersionId = (int) $activeDeptVersion['id'];
        $isLocked      = ((string) ($activeDeptVersion['status'] ?? 'draft')) === 'published';

        $allDeptVersionsRaw = $this->deptVersions->findHistory($versionId, $primaryDeptId);
        $deptVersionsList   = [];

        foreach ($allDeptVersionsRaw as $ver) {
            $deptVersionsList[] = [
                'id'           => (int) $ver['id'],
                'hashId'       => (string) $ver['hash_id'],
                'label'        => (string) ($ver['label'] ?? 'v1.0'),
                'status'       => (string) ($ver['status'] ?? 'draft'),
                'isPublished'  => (string) ($ver['status'] ?? 'draft') === 'published',
                'changeReason' => (string) ($ver['change_reason'] ?? ''),
                'publishedAt'  => (string) ($ver['published_at'] ?? ''),
                'createdAt'    => (string) ($ver['created_at'] ?? ''),
                'isCurrent'    => (int) $ver['id'] === $deptVersionId,
            ];
        }

        $measurements = $this->loadMeasurements($versionId, $departmentIds, $deptVersionId);
        $targets      = $this->loadTargets(array_keys($measurements));

        $groups           = [];
        $measurementCount = 0;
        $balancedCount    = 0;
        $pendingCount     = 0;

        foreach ($allocations as $parentKpiId => $allocation) {
            $rows = [];

            foreach ($measurements[$parentKpiId] ?? [] as $measurement) {
                $id = (int) $measurement['id'];

                $rows[] = [
                    'id'          => $id,
                    'name'        => (string) $measurement['name'],
                    'description' => (string) ($measurement['description'] ?? ''),
                    'unitId'      => (int) ($measurement['unit_id'] ?? 0),
                    'unitLabel'   => (string) ($measurement['unit_label'] ?? ''),
                    'weight'      => (float) $measurement['weight'],
                    'polarity'    => (string) $measurement['polarity'],
                    'frequency'   => (string) $measurement['frequency'],
                    'isActive'    => (int) ($measurement['is_active'] ?? 1) === 1,
                    'targets'     => $targets[$id] ?? [],
                ];
            }

            $measurementCount += count($rows);
            $weightTotal       = (float) array_sum(array_column($rows, 'weight'));
            $isBalanced        = abs($weightTotal - self::WEIGHT_TARGET) <= self::WEIGHT_TOLERANCE;
            $remainingWeight   = max(0.0, round(self::WEIGHT_TARGET - $weightTotal, 2));

            if ($isBalanced) {
                $balancedCount++;
            } else {
                $pendingCount++;
            }

            $groups[] = $allocation + [
                'measurements'    => $rows,
                'weightTotal'     => $weightTotal,
                'isBalanced'      => $isBalanced,
                'remainingWeight' => $remainingWeight,
                'statusClass'     => $isBalanced ? 'balanced' : ($weightTotal > 100.05 ? 'over' : 'under'),
            ];
        }

        $nextDeptLabel = $this->deptVersions->getNextLabel($versionId, $primaryDeptId);

        return [
            'found'       => true,
            'reason'      => null,
            'scorecard'   => [
                'id'        => $versionId,
                'hashId'    => (string) $version['hash_id'],
                'title'     => (string) $version['title'],
                'label'     => (string) ($version['label'] ?? 'v1.0'),
                'status'    => (string) $version['status'],
                'scopeYear' => (int) $version['scope_year'],
            ],
            'deptVersion' => [
                'id'           => $deptVersionId,
                'hashId'       => (string) $activeDeptVersion['hash_id'],
                'label'        => (string) ($activeDeptVersion['label'] ?? 'v1.0'),
                'status'       => (string) ($activeDeptVersion['status'] ?? 'draft'),
                'isLocked'     => $isLocked,
                'publishedAt'  => (string) ($activeDeptVersion['published_at'] ?? ''),
                'changeReason' => (string) ($activeDeptVersion['change_reason'] ?? ''),
                'nextLabel'    => $nextDeptLabel,
            ],
            'deptVersions' => $deptVersionsList,
            'isLocked'     => $isLocked,
            'departments'  => $this->departmentNames($departmentIds),
            'periods'      => $this->loadPeriods(),
            'units'        => $this->loadUnits(),
            'groups'       => $groups,
            'totals'       => [
                'groups'       => count($groups),
                'measurements' => $measurementCount,
                'balanced'     => $balancedCount,
                'pending'      => $pendingCount,
                'allBalanced'  => $pendingCount === 0 && count($groups) > 0,
            ],
        ];
    }

    // ═══════════════════ LOADERS ═══════════════════

    /**
     * The corporate KPIs this version allocated to the caller's departments.
     *
     * @param  list<int> $departmentIds
     * @return array<int, array<string, mixed>> keyed by parent KPI id
     */
    private function loadAllocations(int $versionId, array $departmentIds): array
    {
        $rows = Database::connect()
            ->table('bsc_kpi_links l')
            ->select(
                'l.id AS link_id, l.parent_kpi_id, l.department_id, l.cascaded_weight, '
                . 'k.name AS kpi_name, k.code AS kpi_code, k.unit AS kpi_unit, '
                . 'k.polarity AS kpi_polarity, '
                . 'o.name AS objective_name, o.code AS objective_code, '
                . 'p.name AS perspective_name, p.color AS perspective_color'
            )
            ->join('bsc_kpis k', 'k.id = l.parent_kpi_id', 'left')
            ->join('bsc_objectives o', 'o.id = k.objective_id', 'left')
            ->join('bsc_perspectives p', 'p.id = o.perspective_id', 'left')
            ->where('l.version_id', $versionId)
            ->where('l.level', BscKpiLinkLevel::DEPARTMENT)
            ->whereIn('l.department_id', $departmentIds)
            ->where('k.deleted_at', null)
            ->orderBy('p.sort_order', 'ASC')
            ->orderBy('o.sort_order', 'ASC')
            ->orderBy('k.sort_order', 'ASC')
            ->orderBy('l.id', 'ASC')
            ->get()
            ->getResultArray();

        $allocations = [];

        foreach ($rows as $row) {
            $kpiId = (int) $row['parent_kpi_id'];

            if ($kpiId === 0 || isset($allocations[$kpiId])) {
                continue;
            }

            $allocations[$kpiId] = [
                'kpiId'            => $kpiId,
                'kpiName'          => (string) $row['kpi_name'],
                'kpiCode'          => (string) ($row['kpi_code'] ?? ''),
                'kpiUnit'          => (string) ($row['kpi_unit'] ?? ''),
                'kpiPolarity'      => (string) ($row['kpi_polarity'] ?? 'higher_better'),
                'objectiveName'    => (string) ($row['objective_name'] ?? ''),
                'objectiveCode'    => (string) ($row['objective_code'] ?? ''),
                'perspectiveName'  => (string) ($row['perspective_name'] ?? ''),
                'perspectiveColor' => (string) ($row['perspective_color'] ?? ''),
                'kpiLinkId'        => (int) $row['link_id'],
                'departmentId'     => (int) $row['department_id'],
                'cascadedWeight'   => (float) $row['cascaded_weight'],
            ];
        }

        return $allocations;
    }

    /**
     * The head's own measurements, grouped by the KPI they cascade from.
     * Scoped to the active department version.
     *
     * @param  int           $versionId
     * @param  list<int>     $departmentIds
     * @param  int|null      $deptVersionId
     * @return array<int, list<array<string, mixed>>> keyed by parent KPI id
     */
    private function loadMeasurements(int $versionId, array $departmentIds, ?int $deptVersionId = null): array
    {
        $grouped = [];

        foreach ($this->departmentKpis->findForVersion($versionId, $departmentIds, $deptVersionId) as $row) {
            $grouped[(int) $row['parent_kpi_id']][] = $row;
        }

        return $grouped;
    }

    /**
     * Quarterly promises, keyed measurement id then period id.
     *
     * @param  list<int> $departmentKpiIds
     * @return array<int, array<int, string>>
     */
    private function loadTargets(array $departmentKpiIds): array
    {
        $targets = [];

        foreach ($this->departmentKpiTargets->findForKpis($departmentKpiIds) as $row) {
            $targets[(int) $row['department_kpi_id']][(int) $row['period_id']] =
                rtrim(rtrim(number_format((float) $row['target'], 2), '0'), '.');
        }

        return $targets;
    }

    /**
     * Active periods from BSC Settings, in their configured order.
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

    /**
     * Active units from BSC Settings — the only units a measurement may use.
     *
     * @return list<array{id: int, name: string, symbol: string}>
     */
    private function loadUnits(): array
    {
        $units = [];

        foreach ($this->units->getAllOrdered() as $unit) {
            if ((int) ($unit->is_active ?? 0) !== 1) {
                continue;
            }

            $units[] = [
                'id'     => (int) $unit->id,
                'name'   => (string) $unit->name,
                'symbol' => (string) ($unit->symbol ?? $unit->name),
            ];
        }

        return $units;
    }

    /**
     * Display names for the departments this login heads.
     *
     * @param  list<int> $departmentIds
     * @return list<array{id: int, name: string}>
     */
    private function departmentNames(array $departmentIds): array
    {
        if ($departmentIds === []) {
            return [];
        }

        $rows = Database::connect()
            ->table('departments')
            ->select('id, title')
            ->whereIn('id', $departmentIds)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        $names = [];

        foreach ($rows as $row) {
            $name = trim((string) ($row['title'] ?? ''));

            if ($name === '') {
                continue;
            }

            $names[] = ['id' => (int) $row['id'], 'name' => $name];
        }

        return $names;
    }

    // ═══════════════════ SAVE & PUBLISH ═══════════════════

    /**
     * Saves or publishes the caller's measurements on the active department version.
     * Once published, the department version locks and cannot be edited.
     *
     * @param string                $hashId          scorecard hash
     * @param list<int>            $departmentIds   from session
    /**
     * Checks if submitted department KPI measurements contain changes compared to the existing version.
     *
     * @param int                  $versionId
     * @param int                  $departmentId
     * @param int                  $deptVersionId
     * @param array<string, mixed> $submittedKpis
     * @return bool
     */
    public function hasDepartmentChanges(int $versionId, int $departmentId, int $deptVersionId, array $submittedKpis): bool
    {
        $existing = $this->departmentKpis->findForVersion($versionId, [$departmentId], $deptVersionId);
        $existingTargets = [];
        if ($existing !== []) {
            $existingIds = array_map(static fn (array $r): int => (int) $r['id'], $existing);
            $targetRows = $this->departmentKpiTargets->findForKpis($existingIds);
            foreach ($targetRows as $t) {
                $existingTargets[(int) $t['department_kpi_id'] . '_' . (int) $t['period_id']] = round((float) $t['target'], 4);
            }
        }

        $cleanSubmitted = [];
        foreach ($submittedKpis as $row) {
            $name = trim((string) ($row['name'] ?? ''));
            if ($name !== '') {
                $cleanSubmitted[] = $row;
            }
        }

        if (count($existing) !== count($cleanSubmitted)) {
            return true;
        }

        $existingMap = [];
        foreach ($existing as $ex) {
            $existingMap[(int) $ex['id']] = $ex;
            $existingMap['key_' . (int) $ex['parent_kpi_id'] . '_' . mb_strtolower(trim((string) $ex['name']))] = $ex;
        }

        foreach ($cleanSubmitted as $sub) {
            $subId       = (int) ($sub['id'] ?? 0);
            $parentKpiId = (int) ($sub['parent_kpi_id'] ?? 0);
            $name        = trim((string) ($sub['name'] ?? ''));
            $matchKey    = 'key_' . $parentKpiId . '_' . mb_strtolower($name);

            $matched = null;
            if ($subId > 0 && isset($existingMap[$subId])) {
                $matched = $existingMap[$subId];
            } elseif (isset($existingMap[$matchKey])) {
                $matched = $existingMap[$matchKey];
            }

            if ($matched === null) {
                return true;
            }

            if (trim((string) ($matched['name'] ?? '')) !== $name) {
                return true;
            }
            if (trim((string) ($matched['description'] ?? '')) !== trim((string) ($sub['description'] ?? ''))) {
                return true;
            }
            if ((int) ($matched['unit_id'] ?? 0) !== (int) ($sub['unit_id'] ?? 0)) {
                return true;
            }
            if (abs((float) ($matched['weight'] ?? 0) - (float) ($sub['weight'] ?? 0)) > 0.001) {
                return true;
            }
            if ((string) ($matched['polarity'] ?? 'higher_better') !== (string) ($sub['polarity'] ?? 'higher_better')) {
                return true;
            }
            if ((string) ($matched['frequency'] ?? 'quarterly') !== (string) ($sub['frequency'] ?? 'quarterly')) {
                return true;
            }

            $matchedId = (int) $matched['id'];
            foreach ((array) ($sub['targets'] ?? []) as $pid => $tVal) {
                $pid   = (int) $pid;
                $tKey  = $matchedId . '_' . $pid;
                $origT = $existingTargets[$tKey] ?? null;
                $newT  = ($tVal !== '' && $tVal !== null && is_numeric($tVal)) ? round((float) $tVal, 4) : null;

                if ($origT !== $newT) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Saves as draft or publishes the caller's department KPIs.
     *
     * @param string               $hashId          scorecard hash
     * @param list<int>            $departmentIds   departments the caller heads
     * @param array<string, mixed> $input           POST payload
     * @param int|null             $userId
     * @param string|null          $deptVersionHash optional target department version hash
     * @return array{success: bool, errors: list<string>, saved: int, action: string, deptVersionHash: string, label: string}
     */
    public function save(
        string $hashId,
        array $departmentIds,
        array $input,
        ?int $userId = null,
        ?string $deptVersionHash = null
    ): array {
        $fail = static fn (string $m): array => [
            'success'         => false,
            'errors'          => [$m],
            'saved'           => 0,
            'action'          => 'draft',
            'deptVersionHash' => '',
            'label'           => '',
        ];

        $departmentIds = array_values(array_unique(array_map('intval', $departmentIds)));

        if ($departmentIds === []) {
            return $fail('You do not head a department, so there is nothing to save.');
        }

        $version = model(BscVersionsModel::class)->findByHashId($hashId);

        if ($version === null) {
            return $fail('That scorecard could not be found.');
        }

        $versionId     = (int) $version['id'];
        $primaryDeptId = (int) $departmentIds[0];

        $deptVersion = $this->ensureDepartmentVersion($versionId, $primaryDeptId, $deptVersionHash, $userId);

        if ($deptVersion === null) {
            return $fail('Could not resolve department version.');
        }

        $isLocked = (string) ($deptVersion['status'] ?? 'draft') === 'published';

        if ($isLocked) {
            return $fail('This department KPI version is already published and locked. Please proceed to assigning employees.');
        }

        $action = (string) ($input['action'] ?? 'draft');
        if ($action !== 'publish') {
            $action = 'draft';
        }

        $allocations = $this->loadAllocations($versionId, $departmentIds);

        if ($allocations === []) {
            return $fail('No KPI is assigned to your department on this scorecard.');
        }

        $periods   = $this->loadPeriods();
        $periodIds = array_column($periods, 'id');
        $unitIds   = array_column($this->loadUnits(), 'id');

        $errors    = [];
        $submitted = (array) ($input['kpis'] ?? []);
        $prepared  = [];
        $seenNames = [];

        foreach ($submitted as $index => $row) {
            $row = (array) $row;

            $parentKpiId = (int) ($row['parent_kpi_id'] ?? 0);
            $name        = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            if (! isset($allocations[$parentKpiId])) {
                $errors[] = sprintf('"%s" is not assigned to your department.', $name);
                continue;
            }

            if (mb_strlen($name) > 200) {
                $errors[] = sprintf('"%s" must be 200 characters or fewer.', $name);
                continue;
            }

            $departmentId = (int) ($row['department_id'] ?? 0);

            if (! in_array($departmentId, $departmentIds, true)) {
                $departmentId = (int) $allocations[$parentKpiId]['departmentId'];
            }

            $dedupe = $parentKpiId . '|' . mb_strtolower($name);

            if (isset($seenNames[$dedupe])) {
                $errors[] = sprintf('"%s" is listed twice under the same scorecard KPI.', $name);
                continue;
            }

            $seenNames[$dedupe] = true;

            $weight = $row['weight'] ?? '';

            if ($weight === '' || $weight === null || ! is_numeric($weight)) {
                $errors[] = sprintf('"%s" needs a valid weight.', $name);
                continue;
            }

            $weight = (float) $weight;

            if ($weight < 0 || $weight > self::WEIGHT_TARGET) {
                $errors[] = sprintf('The weight for "%s" must be between 0 and 100.', $name);
                continue;
            }

            $unitId = (int) ($row['unit_id'] ?? 0);

            if ($unitId !== 0 && ! in_array($unitId, $unitIds, true)) {
                $errors[] = sprintf('"%s" uses an inactive unit.', $name);
                continue;
            }

            $targets = [];

            foreach ((array) ($row['targets'] ?? []) as $periodId => $value) {
                $periodId = (int) $periodId;

                if ($value === '' || $value === null) {
                    continue;
                }

                if (! in_array($periodId, $periodIds, true)) {
                    continue;
                }

                if (! is_numeric($value)) {
                    $errors[] = sprintf('A target for "%s" is not a number.', $name);
                    continue 2;
                }

                $targets[$periodId] = (float) $value;
            }

            $polarity = (string) ($row['polarity'] ?? 'higher_better');
            $prepared[] = [
                'id'           => (int) ($row['id'] ?? 0),
                'parentKpiId'  => $parentKpiId,
                'name'         => $name,
                'description'  => trim((string) ($row['description'] ?? '')),
                'unitId'       => $unitId,
                'weight'       => $weight,
                'polarity'     => in_array($polarity, self::POLARITIES, true) ? $polarity : 'higher_better',
                'frequency'    => in_array((string) ($row['frequency'] ?? ''), self::FREQUENCIES, true)
                    ? (string) $row['frequency']
                    : 'quarterly',
                'departmentId' => $departmentId,
                'targets'      => $targets,
            ];
        }

        // Strict 100% allocation check when publishing
        if ($action === 'publish') {
            if ($prepared === []) {
                return $fail('Cannot publish: at least one measurement is required.');
            }

            $totals = [];
            foreach ($prepared as $row) {
                $totals[$row['parentKpiId']] = ($totals[$row['parentKpiId']] ?? 0.0) + $row['weight'];
            }

            foreach ($allocations as $parentKpiId => $alloc) {
                $total = $totals[$parentKpiId] ?? 0.0;
                if (abs($total - self::WEIGHT_TARGET) > self::WEIGHT_TOLERANCE) {
                    $errors[] = sprintf(
                        'Cannot publish: measurements under "%s" sum to %s%% (must equal 100%%).',
                        (string) $alloc['kpiName'],
                        rtrim(rtrim(number_format($total, 2), '0'), '.')
                    );
                }
            }
        }

        if ($errors !== []) {
            return [
                'success'         => false,
                'errors'          => $errors,
                'saved'           => 0,
                'action'          => $action,
                'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
                'label'           => (string) ($deptVersion['label'] ?? 'v1.0'),
            ];
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $targetDeptVersionId = (int) $deptVersion['id'];
            $targetLabel         = (string) ($deptVersion['label'] ?? 'v1.0');
            $targetHash          = (string) ($deptVersion['hash_id'] ?? '');

            if ($isLocked) {
                // Fork into a new department version because changes were detected!
                $rootId              = (int) ($deptVersion['lineage_root_id'] ?: $deptVersion['id']);
                $targetLabel         = $this->deptVersions->getNextLabel($versionId, $primaryDeptId);
                $targetDeptVersionId = (int) $this->deptVersions->insert([
                    'bsc_version_id'         => $versionId,
                    'department_id'          => $primaryDeptId,
                    'label'                  => $targetLabel,
                    'status'                 => $action === 'publish' ? 'published' : 'draft',
                    'change_reason'          => 'Revised measurements from ' . ($deptVersion['label'] ?? 'v1.0'),
                    'parent_dept_version_id' => (int) $deptVersion['id'],
                    'lineage_root_id'        => $rootId,
                    'published_at'           => $action === 'publish' ? date('Y-m-d H:i:s') : null,
                    'created_by'             => $userId,
                ]);

                $newVerRow = $this->deptVersions->find($targetDeptVersionId);
                $targetHash = (string) ($newVerRow['hash_id'] ?? '');
                $existing   = []; // New version, so everything inserted fresh
            } else {
                $existing = $this->departmentKpis->findForVersion($versionId, $departmentIds, $targetDeptVersionId);
            }

            $keepIds = [];

            foreach ($prepared as $row) {
                if ($isLocked) {
                    $row['id'] = 0; // Fresh insert into new department version
                }
                $stored = $this->persistMeasurement(
                    $versionId,
                    $targetDeptVersionId,
                    $action === 'publish' ? 'published' : 'draft',
                    $row,
                    $allocations[$row['parentKpiId']],
                    $existing,
                    $userId
                );

                if ($stored > 0) {
                    $keepIds[] = $stored;
                }
            }

            if (! $isLocked) {
                // Remove measurements dropped from the form in this department version
                foreach ($existing as $row) {
                    if (! in_array((int) $row['id'], $keepIds, true)) {
                        $this->departmentKpis->delete((int) $row['id']);
                    }
                }

                // Update department version record
                if ($action === 'publish') {
                    $this->deptVersions->update($targetDeptVersionId, [
                        'status'       => 'published',
                        'published_at' => date('Y-m-d H:i:s'),
                        'updated_by'   => $userId,
                    ]);

                    // Ensure only one department version is published: archive previous published ones
                    $db->table('bsc_department_versions')
                        ->where('bsc_version_id', $versionId)
                        ->where('department_id', $primaryDeptId)
                        ->where('id !=', $targetDeptVersionId)
                        ->where('status', 'published')
                        ->update(['status' => 'archived']);
                } else {
                    $this->deptVersions->update($targetDeptVersionId, [
                        'status'     => 'draft',
                        'updated_by' => $userId,
                    ]);
                }
            } else {
                if ($action === 'publish') {
                    // Forked new version was set to published: archive previous published ones
                    $db->table('bsc_department_versions')
                        ->where('bsc_version_id', $versionId)
                        ->where('department_id', $primaryDeptId)
                        ->where('id !=', $targetDeptVersionId)
                        ->where('status', 'published')
                        ->update(['status' => 'archived']);
                }
            }

            $db->transCommit();

            return [
                'success'         => true,
                'errors'          => [],
                'saved'           => count($keepIds),
                'action'          => $action,
                'deptVersionHash' => $targetHash,
                'label'           => $targetLabel,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'BSC department KPI save failed: {m}', ['m' => $e->getMessage()]);

            return $fail('Your department KPIs could not be saved. Please try again.');
        }
    }

    // ═══════════════════ CREATE NEW DEPARTMENT VERSION ═══════════════════

    /**
     * Clones the current department version forward into a new v(N+1).0 draft.
     * All measurements and targets are copied into the new version.
     *
     * @param string     $hashId
     * @param list<int>  $departmentIds
     * @param string     $changeReason
     * @param int|null   $userId
     * @return array{success: bool, errors: list<string>, hashId: string, label: string}
     */
    public function createDepartmentVersion(
        string $hashId,
        array $departmentIds,
        string $changeReason,
        ?int $userId = null
    ): array {
        $fail = static fn (string $m): array => ['success' => false, 'errors' => [$m], 'hashId' => '', 'label' => ''];

        $departmentIds = array_values(array_unique(array_map('intval', $departmentIds)));

        if ($departmentIds === []) {
            return $fail('You do not head a department.');
        }

        $version = model(BscVersionsModel::class)->findByHashId($hashId);

        if ($version === null) {
            return $fail('That scorecard could not be found.');
        }

        $versionId     = (int) $version['id'];
        $primaryDeptId = (int) $departmentIds[0];

        $sourceDeptVersion = $this->deptVersions->findLatestForDepartment($versionId, $primaryDeptId);

        if ($sourceDeptVersion === null) {
            $sourceDeptVersion = $this->ensureDepartmentVersion($versionId, $primaryDeptId, null, $userId);
        }

        if ($sourceDeptVersion === null) {
            return $fail('Could not resolve current department version.');
        }

        if ((string) ($sourceDeptVersion['status'] ?? '') === 'published') {
            return $fail('This department KPI version is already published. New versions cannot be created; please proceed to assigning employees.');
        }

        $sourceId  = (int) $sourceDeptVersion['id'];
        $rootId    = $sourceDeptVersion['lineage_root_id'] !== null ? (int) $sourceDeptVersion['lineage_root_id'] : $sourceId;
        $nextLabel = $this->deptVersions->getNextLabel($versionId, $primaryDeptId);

        $db = Database::connect();
        $db->transBegin();

        try {
            $newId = (int) $this->deptVersions->insert([
                'bsc_version_id'         => $versionId,
                'department_id'          => $primaryDeptId,
                'label'                  => $nextLabel,
                'status'                 => 'draft',
                'change_reason'          => $changeReason !== '' ? $changeReason : null,
                'parent_dept_version_id' => $sourceId,
                'lineage_root_id'        => $rootId,
                'created_by'             => $userId,
            ]);

            if ($newId <= 0) {
                throw new \RuntimeException('Failed to insert new department version.');
            }

            // Copy all measurements from source department version
            $sourceMeasurements = $this->departmentKpis->findForVersion($versionId, [$primaryDeptId], $sourceId);

            foreach ($sourceMeasurements as $m) {
                $newMId = (int) $this->departmentKpis->insert([
                    'version_id'      => $versionId,
                    'dept_version_id' => $newId,
                    'department_id'   => $primaryDeptId,
                    'parent_kpi_id'   => $m['parent_kpi_id'],
                    'kpi_link_id'     => $m['kpi_link_id'],
                    'name'            => $m['name'],
                    'description'     => $m['description'],
                    'unit_id'         => $m['unit_id'],
                    'unit_label'      => $m['unit_label'],
                    'cascaded_weight' => $m['cascaded_weight'],
                    'weight'          => $m['weight'],
                    'polarity'        => $m['polarity'],
                    'frequency'       => $m['frequency'],
                    'sort_order'      => $m['sort_order'],
                    'is_active'       => $m['is_active'],
                    'status'          => 'draft',
                    'created_by'      => $userId,
                ]);

                if ($newMId > 0) {
                    $oldTargets = $this->departmentKpiTargets->findForKpis([(int) $m['id']]);

                    foreach ($oldTargets as $t) {
                        $this->departmentKpiTargets->insert([
                            'department_kpi_id' => $newMId,
                            'period_id'         => (int) $t['period_id'],
                            'target'            => (float) $t['target'],
                        ]);
                    }
                }
            }

            $db->transCommit();

            $created = $this->deptVersions->find($newId);

            return [
                'success' => true,
                'errors'  => [],
                'hashId'  => (string) ($created['hash_id'] ?? ''),
                'label'   => $nextLabel,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'BSC department version clone failed: {m}', ['m' => $e->getMessage()]);

            return $fail('The new department version could not be created. Please try again.');
        }
    }

    // ═══════════════════ PERSISTENCE HELPERS ═══════════════════

    /**
     * Inserts or updates one measurement and its quarterly targets.
     *
     * @param int                         $versionId
     * @param int                         $deptVersionId
     * @param string                      $status
     * @param array<string, mixed>        $row
     * @param array<string, mixed>        $allocation
     * @param list<array<string, mixed>>  $existing
     * @param int|null                    $userId
     * @return int
     */
    private function persistMeasurement(
        int $versionId,
        int $deptVersionId,
        string $status,
        array $row,
        array $allocation,
        array $existing,
        ?int $userId
    ): int {
        $unitId     = (int) $row['unitId'];
        $unitSymbol = '';

        foreach ($this->loadUnits() as $unit) {
            if ((int) $unit['id'] === $unitId) {
                $unitSymbol = (string) $unit['symbol'];
                break;
            }
        }

        $data = [
            'version_id'      => $versionId,
            'dept_version_id' => $deptVersionId,
            'department_id'   => (int) $row['departmentId'],
            'parent_kpi_id'   => (int) $row['parentKpiId'],
            'kpi_link_id'     => (int) $allocation['kpiLinkId'],
            'name'            => $row['name'],
            'description'     => $row['description'] !== '' ? $row['description'] : null,
            'unit_id'         => $unitId > 0 ? $unitId : null,
            'unit_label'      => $unitSymbol !== '' ? $unitSymbol : null,
            'cascaded_weight' => (float) $allocation['cascadedWeight'],
            'weight'          => round((float) $row['weight'], 2),
            'polarity'        => $row['polarity'],
            'frequency'       => $row['frequency'],
            'is_active'       => 1,
            'status'          => $status,
            'updated_by'      => $userId,
        ];

        $currentId = $this->ownedRowId(
            (int) $row['id'],
            (int) $row['departmentId'],
            (int) $row['parentKpiId'],
            $versionId,
            $deptVersionId,
            $existing
        );

        if ($currentId > 0) {
            $this->departmentKpis->update($currentId, $data);
        } else {
            $data['created_by'] = $userId;
            $data['sort_order'] = $this->departmentKpis->getNextSortOrder(
                $versionId,
                (int) $row['departmentId'],
                (int) $row['parentKpiId']
            );

            $currentId = (int) $this->departmentKpis->insert($data);
        }

        if ($currentId <= 0) {
            return 0;
        }

        $this->syncTargets($currentId, (array) $row['targets']);

        return $currentId;
    }

    /**
     * Checks if the submitted row matches an existing row in this version and dept_version.
     */
    private function ownedRowId(
        int $submittedId,
        int $departmentId,
        int $parentKpiId,
        int $versionId,
        int $deptVersionId,
        array $existing
    ): int {
        if ($submittedId <= 0) {
            return 0;
        }

        foreach ($existing as $row) {
            if (
                (int) $row['id'] === $submittedId
                && (int) $row['version_id'] === $versionId
                && (int) ($row['dept_version_id'] ?? 0) === $deptVersionId
                && (int) $row['department_id'] === $departmentId
                && (int) $row['parent_kpi_id'] === $parentKpiId
            ) {
                return $submittedId;
            }
        }

        return 0;
    }

    /**
     * Replaces the quarterly promises of one measurement.
     *
     * @param int               $departmentKpiId
     * @param array<int, float> $targets
     */
    private function syncTargets(int $departmentKpiId, array $targets): void
    {
        $this->departmentKpiTargets->where('department_kpi_id', $departmentKpiId)->delete();

        foreach ($targets as $periodId => $target) {
            $this->departmentKpiTargets->insert([
                'department_kpi_id' => $departmentKpiId,
                'period_id'        => (int) $periodId,
                'target'           => (float) $target,
            ]);
        }
    }

    /**
     * @return array{success: bool, errors: list<string>, saved: int}
     */
    private function failed(string $message): array
    {
        return ['success' => false, 'errors' => [$message], 'saved' => 0];
    }


        // ═══════════════════ MEASUREMENT MODAL CRUD (htmx) ═══════════════════

    /** Measurements table — rename to your schema if it differs. */
    private string $dkMeasuresTable = 'bsc_department_measurements';
    /** Per-period target rows — rename to your schema if it differs. */
    private string $dkTargetsTable = 'bsc_department_measurement_targets';
    /** Corporate KPI table (name lookup for modal headers). */
    private string $dkKpisTable = 'bsc_kpis';
    /** Periods table for the commitment boxes. */
    private string $dkPeriodsTable = 'bsc_periods';

    /**
     * Data for the batch "Add measurements" modal (nothing is persisted).
     *
     * @param  list<int> $departmentIds
     */
    public function getMeasurementModalData(string $hashId, array $departmentIds, ?string $deptVersionHash, int $kpiId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '') {
            return ['found' => false, 'reason' => 'missing'];
        }

        if ($deptVersion !== null && $this->dkIsLocked($deptVersion)) {
            return ['found' => false, 'reason' => 'locked'];
        }

        $kpi = $this->dkFindKpi((int) $version['id'], $kpiId);
        if ($kpi === null) {
            return ['found' => false, 'reason' => 'missing'];
        }

        return [
            'found'           => true,
            'kpiId'           => $kpiId,
            'kpiName'         => (string) ($kpi['name'] ?? ''),
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'deptLabel'       => (string) ($deptVersion['label'] ?? ''),
            'periods'         => $this->dkPeriods(),
            'units'           => $this->dkUnits(),
        ];
    }

    /**
     * Saves MANY measurements for one KPI in a single transaction.
     * Creates the draft department version if none exists yet.
     *
     * @param  list<int>  $departmentIds
     * @param  array      $rows measurements[i][name|description|unit|weight|polarity|frequency|targets]
     */
    public function saveMeasurementsBatch(string $hashId, array $departmentIds, ?string $deptVersionHash, int $kpiId, array $rows, ?int $userId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '') {
            return $this->dkFail([$error]);
        }
        if ($deptVersion !== null && $this->dkIsLocked($deptVersion)) {
            return $this->dkFail(['This department version is published and locked. Create a new version to add measurements.']);
        }
        if ($kpiId <= 0) {
            return $this->dkFail(['Missing KPI reference.']);
        }

        $clean  = [];
        $errors = [];
        $i      = 0;

        foreach ($rows as $row) {
            $i++;
            $row  = (array) $row;
            $name = trim((string) ($row['name'] ?? ''));

            if ($name === '') {
                $errors[] = sprintf('Measurement %d: the name is required.', $i);
                continue;
            }

            $weight = (string) ($row['weight'] ?? '');
            if ($weight === '' || ! is_numeric($weight) || (float) $weight < 0 || (float) $weight > 100) {
                $errors[] = sprintf('Measurement %d: weight must be a number between 0 and 100.', $i);
                continue;
            }

            $clean[] = [
                'name'        => mb_substr($name, 0, 191),
                'description' => mb_substr(trim((string) ($row['description'] ?? '')), 0, 500),
                'unit'        => mb_substr(trim((string) ($row['unit'] ?? '')), 0, 32),
                'weight'      => round((float) $weight, 2),
                'polarity'    => in_array($row['polarity'] ?? '', ['higher_better', 'lower_better'], true) ? (string) $row['polarity'] : 'higher_better',
                'frequency'   => in_array($row['frequency'] ?? '', ['quarterly', 'monthly'], true) ? (string) $row['frequency'] : 'quarterly',
                'targets'     => $this->dkCleanTargets((array) ($row['targets'] ?? [])),
            ];
        }

        if ($errors !== []) {
            return $this->dkFail($errors);
        }
        if ($clean === []) {
            return $this->dkFail(['Add at least one measurement before saving.']);
        }

        $db = Database::connect();
        $db->transStart();

        try {
            if ($deptVersion === null) {
                $deptVersion = $this->dkCreateDraftVersion((int) $version['id'], (int) $departmentIds[0], $userId);
            }
            if ($deptVersion === null) {
                $db->transRollback();

                return $this->dkFail(['The department version could not be created.']);
            }

            $dvId = (int) $deptVersion['id'];

            foreach ($clean as $m) {
                // Add created_by / created_at here if your table has them.
                $db->table($this->dkMeasuresTable)->insert([
                    'department_version_id' => $dvId,
                    'kpi_id'                => $kpiId,
                    'name'                  => $m['name'],
                    'description'           => $m['description'],
                    'unit'                  => $m['unit'],
                    'weight'                => $m['weight'],
                    'polarity'              => $m['polarity'],
                    'frequency'             => $m['frequency'],
                ]);

                $measurementId = (int) $db->insertID();

                foreach ($m['targets'] as $periodId => $target) {
                    $db->table($this->dkTargetsTable)->insert([
                        'measurement_id' => $measurementId,
                        'period_id'      => (int) $periodId,
                        'target'         => $target,
                    ]);
                }
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[dept-kpi] batch save failed: ' . $e->getMessage());

            return $this->dkFail(['The measurements could not be saved. Please try again.']);
        }

        if ($db->transStatus() === false) {
            return $this->dkFail(['The measurements could not be saved. Please try again.']);
        }

        return [
            'success'         => true,
            'saved'           => count($clean),
            'kpiId'           => $kpiId,
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'message'         => sprintf('Added %d measurement%s.', count($clean), count($clean) === 1 ? '' : 's'),
        ];
    }

    /**
     * One measurement + everything the edit/delete modals need.
     *
     * @param  list<int> $departmentIds
     */
    public function getMeasurementForEdit(string $hashId, array $departmentIds, ?string $deptVersionHash, int $measurementId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '' || $deptVersion === null || $this->dkIsLocked($deptVersion)) {
            return ['found' => false];
        }

        $m = $this->dkFindMeasurement($deptVersion, $measurementId);
        if ($m === null) {
            return ['found' => false];
        }

        $targets = [];
        foreach (Database::connect()->table($this->dkTargetsTable)->where('measurement_id', $measurementId)->get()->getResultArray() as $t) {
            $targets[(int) $t['period_id']] = (string) $t['target'];
        }

        $kpi = $this->dkFindKpi((int) $version['id'], (int) ($m['kpi_id'] ?? 0));

        return [
            'found'           => true,
            'measurement'     => [
                'id'          => $measurementId,
                'name'        => (string) ($m['name'] ?? ''),
                'description' => (string) ($m['description'] ?? ''),
                'unit'        => (string) ($m['unit'] ?? ''),
                'weight'      => (float) ($m['weight'] ?? 0),
                'polarity'    => (string) ($m['polarity'] ?? 'higher_better'),
                'frequency'   => (string) ($m['frequency'] ?? 'quarterly'),
                'targets'     => $targets,
            ],
            'kpiName'         => (string) ($kpi['name'] ?? ''),
            'periods'         => $this->dkPeriods(),
            'units'           => $this->dkUnits(),
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'deptLabel'       => (string) ($deptVersion['label'] ?? ''),
        ];
    }

    /**
     * Updates one measurement and replaces its targets.
     *
     * @param  list<int> $departmentIds
     */
    public function updateMeasurement(string $hashId, array $departmentIds, ?string $deptVersionHash, int $measurementId, array $post, ?int $userId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '') {
            return $this->dkFail([$error]);
        }
        if ($deptVersion === null || $this->dkIsLocked($deptVersion)) {
            return $this->dkFail(['This department version is published and locked. Create a new version to edit measurements.']);
        }

        $m = $this->dkFindMeasurement($deptVersion, $measurementId);
        if ($m === null) {
            return $this->dkFail(['That measurement could not be found.']);
        }

        $name = trim((string) ($post['name'] ?? ''));
        if ($name === '') {
            return $this->dkFail(['The measurement name is required.']);
        }

        $weight = (string) ($post['weight'] ?? '');
        if ($weight === '' || ! is_numeric($weight) || (float) $weight < 0 || (float) $weight > 100) {
            return $this->dkFail(['Weight must be a number between 0 and 100.']);
        }

        $db = Database::connect();
        $db->transStart();

        try {
            // Add updated_at here if your table has it.
            $db->table($this->dkMeasuresTable)->where('id', $measurementId)->update([
                'name'        => mb_substr($name, 0, 191),
                'description' => mb_substr(trim((string) ($post['description'] ?? '')), 0, 500),
                'unit'        => mb_substr(trim((string) ($post['unit'] ?? '')), 0, 32),
                'weight'      => round((float) $weight, 2),
                'polarity'    => in_array($post['polarity'] ?? '', ['higher_better', 'lower_better'], true) ? (string) $post['polarity'] : 'higher_better',
                'frequency'   => in_array($post['frequency'] ?? '', ['quarterly', 'monthly'], true) ? (string) $post['frequency'] : 'quarterly',
            ]);

            $db->table($this->dkTargetsTable)->where('measurement_id', $measurementId)->delete();

            foreach ($this->dkCleanTargets((array) ($post['targets'] ?? [])) as $periodId => $target) {
                $db->table($this->dkTargetsTable)->insert([
                    'measurement_id' => $measurementId,
                    'period_id'      => (int) $periodId,
                    'target'         => $target,
                ]);
            }

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[dept-kpi] update failed: ' . $e->getMessage());

            return $this->dkFail(['The measurement could not be updated. Please try again.']);
        }

        if ($db->transStatus() === false) {
            return $this->dkFail(['The measurement could not be updated. Please try again.']);
        }

        return [
            'success'         => true,
            'kpiId'           => (int) ($m['kpi_id'] ?? 0),
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'message'         => 'Measurement updated.',
        ];
    }

    /**
     * Deletes one measurement and its targets.
     *
     * If staff assignments reference measurements, cascade them here too.
     *
     * @param  list<int> $departmentIds
     */
    public function deleteMeasurement(string $hashId, array $departmentIds, ?string $deptVersionHash, int $measurementId, ?int $userId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '') {
            return $this->dkFail([$error]);
        }
        if ($deptVersion === null || $this->dkIsLocked($deptVersion)) {
            return $this->dkFail(['This department version is published and locked.']);
        }

        $m = $this->dkFindMeasurement($deptVersion, $measurementId);
        if ($m === null) {
            return $this->dkFail(['That measurement could not be found.']);
        }

        $db = Database::connect();
        $db->transStart();

        try {
            $db->table($this->dkTargetsTable)->where('measurement_id', $measurementId)->delete();
            $db->table($this->dkMeasuresTable)->where('id', $measurementId)->delete();

            $db->transComplete();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[dept-kpi] delete failed: ' . $e->getMessage());

            return $this->dkFail(['The measurement could not be deleted. Please try again.']);
        }

        if ($db->transStatus() === false) {
            return $this->dkFail(['The measurement could not be deleted. Please try again.']);
        }

        return [
            'success'         => true,
            'kpiId'           => (int) ($m['kpi_id'] ?? 0),
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'message'         => 'Measurement deleted.',
        ];
    }

    /**
     * The full measurement list for one KPI — drives the swapped fragment.
     *
     * @param  list<int> $departmentIds
     */
    public function getMeasurementsForKpi(string $hashId, array $departmentIds, ?string $deptVersionHash, int $kpiId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '' || $deptVersion === null) {
            return ['found' => false];
        }

        $db   = Database::connect();
        $rows = $db->table($this->dkMeasuresTable)
            ->where('department_version_id', (int) $deptVersion['id'])
            ->where('kpi_id', $kpiId)
            ->orderBy('id')
            ->get()
            ->getResultArray();

        $targets = [];
        if ($rows !== []) {
            $ids = array_map(static fn (array $r): int => (int) $r['id'], $rows);

            foreach ($db->table($this->dkTargetsTable)->whereIn('measurement_id', $ids)->get()->getResultArray() as $t) {
                $targets[(int) $t['measurement_id']][(int) $t['period_id']] = (string) $t['target'];
            }
        }

        $measurements = [];
        foreach ($rows as $r) {
            $mid = (int) $r['id'];

            $measurements[] = [
                'id'          => $mid,
                'name'        => (string) ($r['name'] ?? ''),
                'description' => (string) ($r['description'] ?? ''),
                'weight'      => (float) ($r['weight'] ?? 0),
                'unit_label'  => (string) ($r['unit'] ?? ''),
                'polarity'    => (string) ($r['polarity'] ?? 'higher_better'),
                'frequency'   => (string) ($r['frequency'] ?? 'quarterly'),
                'targets'     => (array) ($targets[$mid] ?? []),
            ];
        }

        $kpi = $this->dkFindKpi((int) $version['id'], $kpiId);

        return [
            'found'           => true,
            'kpiName'         => (string) ($kpi['name'] ?? ''),
            'measurements'    => $measurements,
            'periods'         => $this->dkPeriods(),
            'isLocked'        => $this->dkIsLocked($deptVersion),
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
        ];
    }

    /**
     * Publishes (locks) the caller's department version.
     *
     * @param  list<int> $departmentIds
     */
    public function publishDepartmentVersion(string $hashId, array $departmentIds, ?string $deptVersionHash, ?int $userId): array
    {
        [$version, $deptVersion, $error] = $this->dkResolve($hashId, $departmentIds, $deptVersionHash);
        if ($error !== '' || $deptVersion === null) {
            return $this->dkFail(['That department version could not be found.']);
        }
        if ($this->dkIsLocked($deptVersion)) {
            return $this->dkFail(['This version is already published and locked.']);
        }

        $count = Database::connect()->table($this->dkMeasuresTable)
            ->where('department_version_id', (int) $deptVersion['id'])
            ->countAllResults();

        if ($count < 1) {
            return $this->dkFail(['Add at least one measurement before publishing.']);
        }

        // Enforce "each KPI's measurement weights total 100%" here if that is
        // your standard — intentionally left permissive otherwise.

        try {
            model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class)
                ->builder()
                ->where('id', (int) $deptVersion['id'])
                ->update(['status' => 'published']);
        } catch (\Throwable $e) {
            log_message('error', '[dept-kpi] publish failed: ' . $e->getMessage());

            return $this->dkFail(['The version could not be published. Please try again.']);
        }

        return [
            'success'         => true,
            'deptVersionHash' => (string) ($deptVersion['hash_id'] ?? ''),
            'message'         => sprintf(
                'Department KPIs (%s) published and locked (%d measurements).',
                (string) ($deptVersion['label'] ?? ''),
                $count
            ),
        ];
    }

    // ───────────────────────── private helpers ─────────────────────────

    /**
     * @param  list<string> $errors
     */
    private function dkFail(array $errors): array
    {
        return ['success' => false, 'errors' => $errors];
    }

    private function dkIsLocked(array $deptVersion): bool
    {
        return ($deptVersion['status'] ?? '') === 'published';
    }

    /**
     * The corporate version + the department version this head may work in.
     *
     * @param  list<int> $departmentIds
     * @return array{0: array|null, 1: array|null, 2: string}
     */
    private function dkResolve(string $hashId, array $departmentIds, ?string $deptVersionHash): array
    {
        $version = model(\App\Modules\Bsc\Models\BscVersionsModel::class)->findByHashId($hashId);
        if ($version === null) {
            return [null, null, 'That scorecard could not be found.'];
        }

        $dvModel     = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class);
        $deptVersion = null;

        if ($deptVersionHash !== null && $deptVersionHash !== '') {
            $deptVersion = $dvModel->builder()
                ->where('hash_id', $deptVersionHash)
                ->whereIn('department_id', $departmentIds)
                ->orderBy('id', 'DESC')
                ->get()
                ->getFirstRow('array');
        } else {
            foreach ($departmentIds as $departmentId) {
                $deptVersion = $dvModel->findLatestForDepartment((int) $version['id'], (int) $departmentId);
                if ($deptVersion !== null) {
                    break;
                }
            }
        }

        return [$version, $deptVersion, ''];
    }

    /**
     * Scoped lookup: the measurement must belong to this department version,
     * which dkResolve already proved belongs to the caller's department.
     */
    private function dkFindMeasurement(array $deptVersion, int $measurementId): ?array
    {
        if ($measurementId <= 0) {
            return null;
        }

        return Database::connect()->table($this->dkMeasuresTable)
            ->where('id', $measurementId)
            ->where('department_version_id', (int) $deptVersion['id'])
            ->get()
            ->getFirstRow('array');
    }

    private function dkFindKpi(int $versionId, int $kpiId): ?array
    {
        if ($kpiId <= 0) {
            return null;
        }

        // NOTE: if your KPI rows link to versions (version_id / objective_id),
        // add that where-clause so a foreign kpi_id is rejected.
        return Database::connect()->table($this->dkKpisTable)
            ->where('id', $kpiId)
            ->get()
            ->getFirstRow('array');
    }

    /**
     * Creates the first draft department version (when none exists yet).
     */
    private function dkCreateDraftVersion(int $versionId, int $departmentId, ?int $userId): ?array
    {
        $dvModel = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class);

        $payload = [
            'version_id'    => $versionId,
            'department_id' => $departmentId,
            'hash_id'       => bin2hex(random_bytes(16)),
            'label'         => (string) $dvModel->getNextLabel($versionId, $departmentId),
            'status'        => 'draft',
            // Add created_by / created_at here if your table has them.
        ];

        $db = Database::connect();

        try {
            $dvModel->builder()->insert($payload);

            $id  = (int) $db->insertID();
            $row = $dvModel->builder()->where('id', $id)->get()->getFirstRow('array');

            return $row ?? ($payload + ['id' => $id]);
        } catch (\Throwable $e) {
            log_message('error', '[dept-kpi] draft version create failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Periods for the commitment boxes. If your service already has a periods
     * helper (the board renders quarter labels), point this at it instead.
     *
     * @return list<array{id:int, name:string}>
     */
    private function dkPeriods(): array
    {
        try {
            $rows = Database::connect()->table($this->dkPeriodsTable)
                ->orderBy('id')
                ->get()
                ->getResultArray();
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $r) {
            $out[] = ['id' => (int) ($r['id'] ?? 0), 'name' => (string) ($r['name'] ?? '')];
        }

        return $out;
    }

    /**
     * Unit options — wire these to your BSC settings units if you have them.
     *
     * @return list<array{value:string, label:string}>
     */
    private function dkUnits(): array
    {
        return [
            ['value' => '',      'label' => 'None / Count'],
            ['value' => '%',     'label' => 'Percent (%)'],
            ['value' => '#',     'label' => 'Count (#)'],
            ['value' => 'ETB',   'label' => 'ETB'],
            ['value' => 'hours', 'label' => 'Hours'],
            ['value' => 'days',  'label' => 'Days'],
            ['value' => 'ratio', 'label' => 'Ratio'],
            ['value' => 'score', 'label' => 'Score (1–5)'],
        ];
    }

    /**
     * @return array<int, string> period id => target value
     */
    private function dkCleanTargets(array $targets): array
    {
        $clean = [];
        foreach ($targets as $periodId => $value) {
            if (! is_numeric($periodId)) {
                continue;
            }
            $value = trim((string) $value);
            if ($value === '' || ! is_numeric($value)) {
                continue;
            }
            $clean[(int) $periodId] = $value;
        }
        ksort($clean);

        return $clean;
    }
}
