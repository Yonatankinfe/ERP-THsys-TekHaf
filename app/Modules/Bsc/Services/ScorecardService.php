<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Constants\BscKpiLinkLevel;
use App\Modules\Bsc\Constants\ScorecardStatus;
use App\Modules\Bsc\Models\BscDepartmentKpisModel;
use App\Modules\Bsc\Models\BscDepartmentKpiTargetsModel;
use App\Modules\Bsc\Models\BscDepartmentVersionsModel;
use App\Modules\Bsc\Models\BscEmployeeVersionsModel;
use App\Modules\Bsc\Models\BscKpiActualsModel;
use App\Modules\Bsc\Models\BscKpiLinksModel;
use App\Modules\Bsc\Models\BscKpiTargetsModel;
use App\Modules\Bsc\Models\BscKpisModel;
use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Models\BscPerspectivesModel;
use App\Modules\Bsc\Models\BscThresholdsModel;
use App\Modules\Bsc\Models\BscUnitsModel;
use App\Modules\Bsc\Models\BscVersionAttachmentsModel;
use App\Modules\Bsc\Models\BscVersionsModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Database;
use Throwable;

/**
 * ScorecardService — business rules and view-data preparation for Balanced
 * Scorecards. Table names follow the TEKHAF BSC system inventory:
 * bsc_versions, bsc_kpi_targets, bsc_kpi_actuals, bsc_kpi_links.
 *
 * Department allocation rule: each department carries its own independent
 * share percentage of a KPI (ICT 20%, General Management 50%, …). Shares
 * are NOT required to total 100% and are stored verbatim in
 * bsc_kpi_links.cascaded_weight.
 */
class ScorecardService
{
    private BscPerspectivesModel $perspectivesModel;
    private BscObjectivesModel $objectivesModel;
    private BscKpisModel $kpisModel;
    private BscPeriodsModel $periodsModel;
    private BscThresholdsModel $thresholdsModel;
    private BscUnitsModel $unitsModel;

    public function __construct()
    {
        $this->perspectivesModel = model(BscPerspectivesModel::class);
        $this->objectivesModel   = model(BscObjectivesModel::class);
        $this->kpisModel         = model(BscKpisModel::class);
        $this->periodsModel      = model(BscPeriodsModel::class);
        $this->thresholdsModel   = model(BscThresholdsModel::class);
        $this->unitsModel        = model(BscUnitsModel::class);
    }

    // ═══════════════════ LIST PAGE ═══════════════════

    /**
     * The departments this user heads.
     *
     * A department head is identified structurally rather than by an auth
     * group, because heads in this system carry no role: the chain is
     * users.id -> employees.user_id -> departments.employee_id (the same
     * relation DepartmentsModel::getDepartmentsByHeadEmployeeId follows).
     * One person may head more than one department, so all are returned.
     *
     * @return list<int>
     */
    public function getHeadDepartmentIds(?int $userId): array
    {
        if ($userId === null || $userId <= 0) {
            return [];
        }

        $db = Database::connect();

        // users.id -> employees.id for this login.
        $employeeRows = $db->table('employees')
            ->select('id')
            ->where('user_id', $userId)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        if ($employeeRows === []) {
            return [];
        }

        $employeeIds = array_map(static fn (array $r): int => (int) $r['id'], $employeeRows);

        $departments = $db->table('departments')
            ->select('id')
            ->whereIn('employee_id', $employeeIds)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        return array_values(array_unique(
            array_map(static fn (array $r): int => (int) $r['id'], $departments)
        ));
    }

    /** Whether this login heads at least one department. */
    public function isDepartmentHead(?int $userId): bool
    {
        return $this->getHeadDepartmentIds($userId) !== [];
    }

    /**
     * Version ids assigned to any of the given departments.
     *
     * A scorecard counts as assigned when the department either owns it
     * (bsc_versions.department_id) or is accountable for one of its KPIs
     * (bsc_kpi_links.department_id). The owning-department column is included
     * even though it is not populated yet, so the rule keeps working once the
     * builder starts recording it.
     *
     * @param  list<int> $departmentIds
     * @return list<int>
     */
    private function versionIdsAssignedTo(array $departmentIds): array
    {
        if ($departmentIds === []) {
            return [];
        }

        $db = Database::connect();

        $ids = array_map(
            static fn (array $r): int => (int) $r['id'],
            $db->table('bsc_versions')->select('id')->whereIn('department_id', $departmentIds)->get()->getResultArray()
        );

        foreach (
            $db->table('bsc_kpi_links')->select('version_id')->whereIn('department_id', $departmentIds)
                ->groupBy('version_id')->get()->getResultArray() as $row
        ) {
            $ids[] = (int) $row['version_id'];
        }

        return array_values(array_unique(array_filter($ids)));
    }

    /** @return array<string, mixed> */
    public function getScorecardListData(?array $departmentIds = null): array
    {
        // A department head sees only their own department's scorecards, and
        // only published ones. Passing null (everyone else) keeps today's list.
        $departmentIds = $departmentIds === null ? null : array_values(array_unique(array_map('intval', $departmentIds)));
        $isScoped       = $departmentIds !== null;
        $segments = $this->thresholdSegments($this->thresholdsModel->getAllOrdered());

        if (! $this->versionsReady()) {
            return $this->emptyListData($segments);
        }

        $hierarchy       = $this->buildHierarchy();
        $departmentNames = [];
        foreach ($this->buildDepartmentOptions() as $department) {
            $departmentNames[(int) $department['id']] = (string) $department['name'];
        }

        // One row per scorecard (lineage), showing its CURRENT version. The
        // other versions are attached for the inline expander instead of being
        // rendered as separate scorecards.
        //
        // A department head gets the newest PUBLISHED version of each lineage,
        // limited to their own department's scorecards, so a newer draft — or
        // another department's work — can never surface.
        $currentVersions = $isScoped
            ? model(BscVersionsModel::class)->findLatestPerLineage(
                $this->versionIdsAssignedTo($departmentIds),
                ScorecardStatus::PUBLISHED
            )
            : model(BscVersionsModel::class)->findLatestPerLineage();

        $rootIds = [];
        foreach ($currentVersions as $version) {
            $rootIds[] = $version['lineage_root_id'] !== null
                ? (int) $version['lineage_root_id']
                : (int) $version['id'];
        }

        // The inline expander lists the OTHER versions of the same scorecard. Under a
        // department-head scope those are filtered identically, so a draft or
        // an unassigned version cannot be revealed from underneath the row.
        $siblingsAll = model(BscVersionsModel::class)->findByLineageRoots($rootIds);

        if ($isScoped) {
            $visible = array_flip($this->versionIdsAssignedTo($departmentIds));
            $siblingsAll = array_values(array_filter(
                $siblingsAll,
                static fn (array $v): bool => isset($visible[(int) $v['id']])
                    && (string) $v['status'] === ScorecardStatus::PUBLISHED
            ));
        }

        $versionsByRoot = [];
        foreach ($siblingsAll as $version) {
            $versionsByRoot[(int) $version['lineage_root_id'] ?? 0][] = $version;
        }

        $versionIds = array_map(static fn (array $v): int => (int) $v['id'], $currentVersions);

        $targetsByVersion = $this->loadTargetsGroupedByVersion($versionIds);

        $kpiIds = [];
        foreach ($targetsByVersion as $rows) {
            foreach ($rows as $row) {
                $kpiIds[(int) $row['kpi_id']] = true;
            }
        }
        $actuals = $this->loadActualsByKpi(array_keys($kpiIds));

        $rows = [];
        foreach ($currentVersions as $version) {
            $root = $version['lineage_root_id'] !== null
                ? (int) $version['lineage_root_id']
                : (int) $version['id'];

            $row = $this->buildVersionRow(
                $version,
                $hierarchy,
                $targetsByVersion[(int) $version['id']] ?? [],
                $actuals,
                $segments,
                $departmentNames
            );

            // Older versions of the SAME scorecard, for the inline expander.
            $siblings = [];
            foreach ($versionsByRoot[$root] ?? [] as $sibling) {
                if ((int) $sibling['id'] === (int) $version['id']) {
                    continue;
                }

                $siblings[] = [
                    'id'        => (int) $sibling['id'],
                    'hashId'    => (string) $sibling['hash_id'],
                    'label'     => (string) (($sibling['label'] ?? '') !== '' ? $sibling['label'] : 'v1.0'),
                    'status'    => (string) $sibling['status'],
                    'createdAt' => (string) ($sibling['created_at'] ?? ''),
                    'reason'    => (string) ($sibling['change_reason'] ?? ''),
                ];
            }

            $row['versionCount'] = count($siblings) + 1;
            $row['versions']     = $siblings;
            $rows[]              = $row;
        }

        return [
            'rows'         => $rows,
            'isScoped'     => $isScoped,
            'scopeIds'     => $departmentIds,
            'stats'        => $this->buildStats($rows, $segments),
            'gauge'        => $this->buildGauge($segments),
            'watch'        => $this->buildWatch($segments),
            'thresholds'   => $this->thresholdList($segments),
            'distribution' => $this->buildDistribution($rows, $segments),
        ];
    }

    // ═══════════════════ BUILDER PAGE ═══════════════════

    /** @return array<string, mixed> */
    public function getScorecardBuilderData(?int $periodId = null): array
    {
        $grouped     = $this->buildHierarchy();
        $periodScope = $this->resolvePeriodScope($periodId);

        $totalWeight    = 0.0;
        $objectiveTotal = 0;
        $kpiTotal       = 0;

        foreach ($grouped as $group) {
            $totalWeight    += (float) $group['perspective']->weight;
            $objectiveTotal += count($group['objectives']);

            foreach ($group['objectives'] as $objective) {
                $kpiTotal += count($objective['kpis']);
            }
        }

        return [
            'groupedObjectives' => $grouped,
            'periods'           => $periodScope['targets'],
            'periodYears'       => $periodScope['years'],
            'selectedYear'      => $periodScope['selectedYear'],
            'thresholds'        => $this->buildThresholdScale(),
            'units'             => $this->buildUnitList(),
            'departments'       => $this->buildDepartmentOptions(),
            'totalWeight'       => $totalWeight,
            'objectiveCount'    => $objectiveTotal,
            'kpiCount'          => $kpiTotal,
        ];
    }

    // ═══════════════════ CREATE ═══════════════════

    /**
     * Validates and persists a scorecard baseline with its targets, cascade
     * links and uploads in one transaction (standards §11.6).
     *
     * Versioning: every new scorecard starts as v1.0 and roots its own lineage
     * (`lineage_root_id` = its own id). Further versions are created explicitly
     * with createVersionFrom(), which clones a version to v(N+1) inside the
     * same lineage — see the VERSIONING section below. Two unrelated
     * scorecards that share a title are still both v1.0.
     *
     * Department shares: stored verbatim in bsc_kpi_links.cascaded_weight as
     * the department's own percentage (ICT 20% → 20.00). Shares are
     * independent and are NOT validated against a 100% total.
     *
     * Draft safety: when a PUBLISH fails allocation validation, the scorecard
     * is persisted as a draft instead of being rejected, so no entered data
     * is ever lost.
     *
     * @param array<string, mixed> $input
     *
     * @return array{success: bool, errors: list<string>, status: string, kpiCount: int, id: int, notice: string|null}
     */
    public function createScorecard(array $input): array
    {
        $input += [
            'departmentId' => 0,
            'scopeYear'    => (int) date('Y'),
            'userId'       => null,
            'files'        => [],
        ];

        if (! $this->versionsReady()) {
            return [
                'success'  => false,
                'errors'   => ['Scorecard storage is not installed yet — run "php spark migrate".'],
                'status'   => $input['status'],
                'kpiCount' => 0,
                'id'       => 0,
                'notice'   => null,
            ];
        }

        $departments = $this->buildDepartmentOptions();
        $validKpiIds = $this->hierarchyKpiIds();
        $validPeriodIds = $this->activePeriodIds();
        $validation  = $this->validateScorecardInput(
            $input,
            array_map(static fn (array $d): int => (int) $d['id'], $departments),
            $validKpiIds,
            $validPeriodIds
        );

        if ($validation['hard'] !== []) {
            return [
                'success'  => false,
                'errors'   => $validation['hard'],
                'status'   => $input['status'],
                'kpiCount' => 0,
                'id'       => 0,
                'notice'   => null,
            ];
        }

        $status = $input['status'];
        $notice = null;

        // A publish request carrying validation problems is REJECTED, not
        // quietly downgraded to a draft: silently changing the requested state
        // hides the failure from the user (standards §8.1, §16). Saving is
        // still available explicitly through the "Save as draft" action.
        if ($validation['soft'] !== [] && $status === ScorecardStatus::PUBLISHED) {
            return [
                'success'  => false,
                'errors'   => $validation['soft'],
                'status'   => $input['status'],
                'kpiCount' => 0,
                'id'       => 0,
                'notice'   => null,
            ];
        }

        $fileErrors = [];
        $files      = $this->storeUploadedFiles((array) $input['files'], $fileErrors);

        if ($fileErrors !== []) {
            $this->deleteStoredFiles($files);

            return [
                'success'  => false,
                'errors'   => $fileErrors,
                'status'   => $status,
                'kpiCount' => 0,
                'id'       => 0,
                'notice'   => null,
            ];
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $versions = model(BscVersionsModel::class);

            // A brand new scorecard is always v1.0 and roots its own lineage.
            $versionId = (int) $versions->insert([
                'title'             => $input['title'],
                'description'       => $input['description'] !== '' ? $input['description'] : null,
                'department_id'     => $input['departmentId'] > 0 ? $input['departmentId'] : null,
                'scope_year'        => $input['scopeYear'],
                'status'            => $status,
                'label'             => 'v1.0',
                'parent_version_id' => null,
                'lineage_root_id'   => null, // set to its own id once inserted
                'strategic_map'     => $files['map'],
                'created_by'        => $input['userId'],
            ]);

            if ($versionId === 0) {
                throw new \RuntimeException('Version insert failed.');
            }

            // The first version of a lineage points at itself, so a history
            // query is a single indexed match on lineage_root_id.
            $versions->update($versionId, ['lineage_root_id' => $versionId]);

            $targets  = model(BscKpiTargetsModel::class);
            $links    = model(BscKpiLinksModel::class);
            $kpiCount = 0;

            foreach ($input['kpis'] as $kpiId => $kpi) {
                if (! in_array((int) $kpiId, $validKpiIds, true)) {
                    continue; // unknown KPIs are dropped, never stored
                }

                $hasData = false;

                foreach ((array) ($kpi['targets'] ?? []) as $periodId => $target) {
                    if ($target === '' || $target === null || ! is_numeric($target)) {
                        continue;
                    }
                    if (! in_array((int) $periodId, $validPeriodIds, true)) {
                        continue; // unknown/inactive periods are never stored
                    }

                    $targets->insert([
                        'version_id' => $versionId,
                        'kpi_id'     => (int) $kpiId,
                        'period_id'  => (int) $periodId,
                        'target'     => (float) $target,
                    ]);
                    $hasData = true;
                }

                $storedDepartments = [];

                foreach ((array) ($kpi['departments'] ?? []) as $allocation) {
                    $departmentId = (int) ($allocation['department_id'] ?? 0);

                    // Skip placeholders and keep the FIRST entry only: the
                    // same department must never be stored twice for a KPI.
                    if ($departmentId === 0 || isset($storedDepartments[$departmentId])) {
                        continue;
                    }
                    $storedDepartments[$departmentId] = true;

                    $weight = $allocation['weight'] ?? 0;
                    $weight = ($weight === '' || $weight === null || ! is_numeric($weight)) ? 0.0 : (float) $weight;

                    $links->insert([
                        'version_id'      => $versionId,
                        'parent_kpi_id'   => (int) $kpiId,
                        'kpi_id'          => null,
                        'level'           => BscKpiLinkLevel::DEPARTMENT,
                        'department_id'   => $departmentId,
                        'cascaded_weight' => round($weight, 2), // independent share %
                    ]);
                }

                if ($hasData) {
                    $kpiCount++;
                }
            }

            foreach ($files['attachments'] as $attachment) {
                model(BscVersionAttachmentsModel::class)->insert($attachment + ['version_id' => $versionId]);
            }

            $db->transCommit();

            return [
                'success'  => true,
                'errors'   => [],
                'status'   => $status,
                'kpiCount' => $kpiCount,
                'id'       => $versionId,
                'hashId'   => (string) ($versions->find($versionId)['hash_id'] ?? ''),
                'notice'   => $notice,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            $this->deleteStoredFiles($files);
            log_message('error', 'BSC scorecard create failed: {m}', ['m' => $e->getMessage()]);

            return [
                'success'  => false,
                'errors'   => ['The scorecard could not be saved. Please try again.'],
                'status'   => $status,
                'kpiCount' => 0,
                'id'       => 0,
                'notice'   => null,
            ];
        }
    }

    // ═══════════════════ SHOW / EDIT ═══════════════════

    /**
     * Resolves a public hash_id to the stored scorecard row.
     *
     * @return array<string, mixed>|null
     */
    public function findVersionByHashId(string $hashId): ?array
    {
        if (! $this->versionsReady()) {
            return null;
        }

        return model(BscVersionsModel::class)->findByHashId($hashId);
    }

    /**
     * Data for the edit screen.
     *
     * Returns the same shape the builder already consumes, so `edit` can
     * render the very same view as `new` instead of a second, divergent form.
     * The stored targets and department shares are reshaped into the
     * kpiId-keyed prefill the builder expects.
     *
     * @return array<string, mixed>
     */
    public function getScorecardEditData(string $hashId): array
    {
        $detail = $this->getScorecardDetailData((int) ($this->findVersionByHashId($hashId)['id'] ?? 0));

        if (($detail['found'] ?? false) !== true) {
            return $detail;
        }

        $kpiValues = [];
        foreach ($detail['metricsByKpi'] as $kpiId => $metric) {
            $kpiValues[(int) $kpiId] = [
                'targets'     => $metric['targets'] ?? [],
                'allocations' => $metric['allocations'] ?? [],
            ];
        }

        return array_merge($detail, [
            'kpiValues'       => $kpiValues,
            'selectedYear'    => $detail['scorecard']['scopeYear'] ?? null,
            'totalWeight'     => 100.0,
            'objectiveCount'  => array_sum(array_map('count', array_column($detail['groupedObjectives'], 'objectives'))),
            'kpiCount'        => count($kpiValues),
        ]);
    }

    // ═══════════════════ VERSIONING ═══════════════════

    /**
     * The first version of the lineage this version belongs to.
     *
     * Every version of one scorecard shares a `lineage_root_id`, so a lineage
     * is a single indexed lookup instead of a walk up `parent_version_id`.
     * Versions written before the column existed fall back to walking the
     * chain, depth-guarded against a corrupt or circular reference.
     */
    public function lineageRootId(int $versionId): int
    {
        $version = model(BscVersionsModel::class)->find($versionId);

        if ($version === null) {
            return 0;
        }

        $root = $version['lineage_root_id'];

        if ($root !== null && (int) $root > 0) {
            return (int) $root;
        }

        $current = $version;
        $seen    = [];
        $guard   = 0;

        while ($current['parent_version_id'] !== null && $guard < 100) {
            $parentId = (int) $current['parent_version_id'];

            if (isset($seen[$parentId])) {
                break; // circular reference — stop at the last safe node
            }

            $seen[$parentId] = true;
            $parent          = model(BscVersionsModel::class)->find($parentId);

            if ($parent === null) {
                break;
            }

            $current = $parent;
            $guard++;
        }

        return (int) $current['id'];
    }

    /**
     * The label the next version of this lineage will carry (v1.0, v2.0, …).
     *
     * Derived from the LINEAGE, never from the title: counting same-title rows
     * numbered a brand-new scorecard "v2.0" simply because an unrelated
     * scorecard happened to share its name.
     */
    public function nextVersionLabel(int $versionId): string
    {
        $rootId = $this->lineageRootId($versionId);

        if ($rootId === 0) {
            return 'v1.0';
        }

        $rows = Database::connect()
            ->table('bsc_versions')
            ->where('lineage_root_id', $rootId)
            ->select('label')
            ->get()
            ->getResultArray();

        $max = 0;
        foreach ($rows as $r) {
            if (preg_match('/v(\d+)/i', (string) ($r['label'] ?? ''), $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        $next = max($max + 1, count($rows) + 1);

        return sprintf('v%d.0', $next);
    }

    /**
     * Full version history for a scorecard, newest first.
     *
     * @return array<string, mixed>
     */
    public function getVersionHistory(string $hashId): array
    {
        $current = $this->findVersionByHashId($hashId);

        if ($current === null) {
            return ['found' => false, 'versions' => [], 'current' => null];
        }

        $rootId    = $this->lineageRootId((int) $current['id']);
        $currentId = (int) $current['id'];

        $rows = Database::connect()
            ->table('bsc_versions')
            ->where('lineage_root_id', $rootId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $versions = [];

        foreach ($rows as $row) {
            $versions[] = [
                'id'           => (int) $row['id'],
                'hashId'       => (string) $row['hash_id'],
                'label'        => (string) (($row['label'] ?? '') !== '' ? $row['label'] : 'v1.0'),
                'status'       => (string) $row['status'],
                'changeReason' => (string) ($row['change_reason'] ?? ''),
                'createdAt'    => (string) ($row['created_at'] ?? ''),
                'isCurrent'    => (int) $row['id'] === $currentId,
                'canRestore'   => (int) $row['id'] !== $currentId,
            ];
        }

        return [
            'found'    => true,
            'versions' => $versions,
            'current'  => [
                'id'        => $currentId,
                'hashId'    => (string) $current['hash_id'],
                'label'     => (string) (($current['label'] ?? '') !== '' ? $current['label'] : 'v1.0'),
                'status'    => (string) $current['status'],
                'nextLabel' => $this->nextVersionLabel($currentId),
            ],
        ];
    }

    /**
     * Clones a version into a new v(N+1) row of the same lineage.
     *
     * The source version is never modified, so the lineage keeps a full,
     * auditable history. Targets, department shares and attachment rows are
     * copied; the strategic map file is shared by reference (one file, two
     * versions) so cloning costs no extra disk space.
     *
     * The newly created version ALWAYS starts in DRAFT status so it can be edited
     * before being published.
     *
     * @return array{success: bool, errors: list<string>, id: int, hashId: string, label: string}
     */
    public function createVersionFrom(string $hashId, string $changeReason, ?int $userId = null): array
    {
        $fail = static fn (string $m): array => ['success' => false, 'errors' => [$m], 'id' => 0, 'hashId' => '', 'label' => ''];

        $source = $this->findVersionByHashId($hashId);

        if ($source === null) {
            return $fail('That scorecard could not be found.');
        }

        $sourceId = (int) $source['id'];
        $rootId   = $this->lineageRootId($sourceId);
        $label    = $this->nextVersionLabel($sourceId);

        $db = Database::connect();
        $db->transBegin();

        try {
            $newId = (int) model(BscVersionsModel::class)->insert([
                'title'             => (string) $source['title'],
                'description'       => $source['description'],
                'department_id'     => $source['department_id'],
                'scope_year'        => (int) $source['scope_year'],
                'status'            => ScorecardStatus::DRAFT,
                'label'             => $label,
                'parent_version_id' => $sourceId,
                'lineage_root_id'   => $rootId,
                'change_reason'     => $changeReason !== '' ? $changeReason : null,
                'strategic_map'     => $source['strategic_map'],
                'created_by'        => $userId,
            ]);

            // Snapshot the plan: targets and department accountability.
            foreach (Database::connect()->table('bsc_kpi_targets')->where('version_id', $sourceId)->get()->getResultArray() as $target) {
                Database::connect()->table('bsc_kpi_targets')->insert([
                    'version_id' => $newId,
                    'kpi_id'     => (int) $target['kpi_id'],
                    'period_id'  => (int) $target['period_id'],
                    'target'     => $target['target'],
                ]);
            }

            foreach (Database::connect()->table('bsc_kpi_links')->where('version_id', $sourceId)->get()->getResultArray() as $link) {
                Database::connect()->table('bsc_kpi_links')->insert([
                    'version_id'      => $newId,
                    'parent_kpi_id'   => $link['parent_kpi_id'],
                    'kpi_id'          => $link['kpi_id'],
                    'level'           => $link['level'],
                    'department_id'   => $link['department_id'],
                    'cascaded_weight' => $link['cascaded_weight'],
                ]);
            }

            // Documents follow the version; the files themselves are shared.
            foreach (Database::connect()->table('bsc_version_attachments')->where('version_id', $sourceId)->get()->getResultArray() as $file) {
                Database::connect()->table('bsc_version_attachments')->insert([
                    'version_id' => $newId,
                    'file_name'  => $file['file_name'],
                    'file_path'  => $file['file_path'],
                    'file_size'  => $file['file_size'],
                    'file_type'  => $file['file_type'],
                ]);
            }

            $db->transCommit();

            $created = model(BscVersionsModel::class)->find($newId);

            return [
                'success' => true,
                'errors'  => [],
                'id'      => $newId,
                'hashId'  => (string) ($created['hash_id'] ?? ''),
                'label'   => $label,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'BSC version clone failed: {m}', ['m' => $e->getMessage()]);

            return $fail('The new version could not be created. Please try again.');
        }
    }

    /**
     * "Go back" to an earlier version.
     *
     * Non-destructive: the chosen version's plan is copied FORWARD as a brand
     * new current version, so the lineage keeps its full history and the
     * action is always auditable. Nothing is overwritten or deleted.
     *
     * @return array{success: bool, errors: list<string>, id: int, hashId: string, label: string}
     */
    public function restoreVersion(string $hashId, string $targetHashId, ?int $userId = null): array
    {
        $current = $this->findVersionByHashId($hashId);
        $target  = $this->findVersionByHashId($targetHashId);

        if ($current === null || $target === null) {
            return ['success' => false, 'errors' => ['That version could not be found.'], 'id' => 0, 'hashId' => '', 'label' => ''];
        }

        // Once locked (published), restoring or going back to a previous version is not allowed.
        if ((string) ($current['status'] ?? '') === ScorecardStatus::PUBLISHED) {
            return ['success' => false, 'errors' => ['This scorecard is locked. Locked scorecards cannot be restored to a previous version.'], 'id' => 0, 'hashId' => '', 'label' => ''];
        }

        // A restore may only ever replay a version from the same lineage,
        // otherwise a tampered id could graft unrelated data onto a scorecard.
        if ($this->lineageRootId((int) $current['id']) !== $this->lineageRootId((int) $target['id'])) {
            return ['success' => false, 'errors' => ['That version belongs to a different scorecard.'], 'id' => 0, 'hashId' => '', 'label' => ''];
        }

        return $this->createVersionFrom(
            $targetHashId,
            sprintf('Restored from %s.', (string) ($target['label'] ?? 'an earlier version')),
            $userId
        );
    }

    /**
     * Loads one stored scorecard with everything the detail and edit screens
     * need: the header, the hierarchy annotated with the stored targets and
     * department shares, plus the live performance figures.
     *
     * @return array<string, mixed>
     */
    public function getScorecardDetailData(int $id): array
    {
        $segments = $this->thresholdSegments($this->thresholdsModel->getAllOrdered());

        if (! $this->versionsReady()) {
            return ['found' => false, 'notFound' => true, 'reason' => 'missing'];
        }

        $version = model(BscVersionsModel::class)->find($id);

        if ($version === null) {
            return ['found' => false, 'notFound' => true, 'reason' => 'missing'];
        }
        $hierarchy       = $this->buildHierarchy();
        $departmentNames = [];
        foreach ($this->buildDepartmentOptions() as $department) {
            $departmentNames[(int) $department['id']] = (string) $department['name'];
        }

        $targetRows = model(BscKpiTargetsModel::class)->findForVersions([$id]);
        $actuals    = $this->loadActualsByKpi(
            array_values(array_unique(array_map(static fn (array $r): int => (int) $r['kpi_id'], $targetRows)))
        );

        $targets = [];
        foreach ($targetRows as $row) {
            $targets[(int) $row['kpi_id']][(int) $row['period_id']] = (float) $row['target'];
        }

        $allocations = [];
        foreach (model(BscKpiLinksModel::class)->findForVersion($id) as $link) {
            if ((int) $link['department_id'] === 0) {
                continue;
            }
            $allocations[(int) $link['parent_kpi_id']][] = [
                'department_id' => (int) $link['department_id'],
                'name'          => $departmentNames[(int) $link['department_id']] ?? '—',
                'weight'        => (float) $link['cascaded_weight'],
            ];
        }

        $allocations  = $this->enrichAllocationsWithCascade($id, $allocations);
        $metricsByKpi = $this->kpiMetrics($hierarchy, $targets, $allocations, $actuals, $segments);

        $row = $this->buildVersionRow($version, $hierarchy, $targetRows, $actuals, $segments, $departmentNames);

        return [
            'found'             => true,
            'notFound'          => false,
            'scorecard'         => $this->detailHeader($version, $departmentNames),
            'groupedObjectives' => $hierarchy,
            'metricsByKpi'      => $metricsByKpi,
            'periods'           => $this->resolvePeriodScope(null)['targets'],
            'departments'       => $this->buildDepartmentOptions(),
            'thresholds'        => $this->thresholdList($segments),
            'gauge'             => $this->buildGauge($segments),
            'watch'             => $this->buildWatch($segments),
            'attachments'       => $this->decorateAttachments(
                Database::connect()
                    ->table('bsc_version_attachments')
                    ->where('version_id', $id)
                    ->orderBy('id', 'ASC')
                    ->get()
                    ->getResultArray(),
                $id
            ),
            'metrics'           => [
                'overall'      => $row['overall'],
                'pct'          => $row['pct'],
                'color'        => $row['color'],
                'threshold'    => $row['threshold'],
                'kpiCount'     => $row['kpis'],
                'perspectives' => $row['perspectives'],
                'best'         => $row['best'],
            ],
        ];
    }


    /**
     * Attaches department measurements and employee assignments to each
     * allocation so the scorecard detail can open a full cascade panel.
     *
     * @param  array<int, list<array<string, mixed>>> $allocations
     * @return array<int, list<array<string, mixed>>>
     */
    private function enrichAllocationsWithCascade(int $versionId, array $allocations): array
    {
        if ($allocations === []) {
            return $allocations;
        }

        $latestVersions = model(BscDepartmentVersionsModel::class)->findLatestByScorecard($versionId);
        $deptVersionIds = [];

        foreach ($latestVersions as $version) {
            $deptVersionIds[] = (int) $version['id'];
        }

        $measurementsByKey = [];
        $measurementIds    = [];

        if ($deptVersionIds !== []) {
            foreach (model(BscDepartmentKpisModel::class)
                ->whereIn('dept_version_id', $deptVersionIds)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll() as $row
            ) {
                $measurementId = (int) $row['id'];
                $key           = (int) $row['parent_kpi_id'] . ':' . (int) $row['department_id'];
                $measurementIds[] = $measurementId;
                $measurementsByKey[$key][] = $row;
            }
        }

        $targetsByMeasurement = [];

        if ($measurementIds !== []) {
            foreach (model(BscDepartmentKpiTargetsModel::class)->findForKpis($measurementIds) as $target) {
                $targetsByMeasurement[(int) $target['department_kpi_id']][(int) $target['period_id']]
                    = rtrim(rtrim(number_format((float) $target['target'], 2), '0'), '.');
            }
        }

        $empVersionByDeptVer = [];

        if ($deptVersionIds !== []) {
            foreach (model(BscEmployeeVersionsModel::class)
                ->whereIn('dept_version_id', $deptVersionIds)
                ->orderBy('id', 'DESC')
                ->findAll() as $empVersion
            ) {
                $deptVersionId = (int) $empVersion['dept_version_id'];

                if (! isset($empVersionByDeptVer[$deptVersionId])) {
                    $empVersionByDeptVer[$deptVersionId] = $empVersion;
                }
            }
        }

        $assignmentsByMeasurement = [];
        $empVersionIds            = array_map(
            static fn (array $row): int => (int) $row['id'],
            $empVersionByDeptVer
        );

        if ($empVersionIds !== []) {
            $assignmentRows = Database::connect()->table('bsc_employee_kpis ek')
                ->select(
                    'ek.department_kpi_id, ek.employee_id, ek.wbs_code, ek.level, ek.role, '
                    . 'ek.task_description, ek.weight, ek.status, ek.progress_pct, '
                    . 'ek.target_pct, ek.actual_pct, ek.month, ek.week, ek.working_days, '
                    . 'ek.baseline_pct, ek.source_minutes, ek.reported_baseline_notes, '
                    . 'e.employee_code, e.job_title, u.first_name, u.last_name'
                )
                ->join('employees e', 'e.id = ek.employee_id', 'left')
                ->join('users u', 'u.id = e.user_id', 'left')
                ->whereIn('ek.emp_version_id', $empVersionIds)
                ->where('ek.deleted_at', null)
                ->orderBy('ek.wbs_code', 'ASC')
                ->orderBy('ek.id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($assignmentRows as $assignment) {
                $firstName = trim((string) ($assignment['first_name'] ?? ''));
                $lastName  = trim((string) ($assignment['last_name'] ?? ''));
                $fullName  = trim($firstName . ' ' . $lastName);

                if ($fullName === '') {
                    $fullName = (string) ($assignment['employee_code'] ?? 'Employee');
                }

                $assignmentsByMeasurement[(int) $assignment['department_kpi_id']][] = [
                    'employeeName'          => $fullName,
                    'employeeCode'          => (string) ($assignment['employee_code'] ?? ''),
                    'jobTitle'              => (string) ($assignment['job_title'] ?? ''),
                    'wbsCode'               => (string) ($assignment['wbs_code'] ?? ''),
                    'level'                 => (string) ($assignment['level'] ?? ''),
                    'role'                  => (string) ($assignment['role'] ?? ''),
                    'taskDescription'       => (string) ($assignment['task_description'] ?? ''),
                    'weight'                => (float) ($assignment['weight'] ?? 0),
                    'status'                => (string) ($assignment['status'] ?? 'On Track'),
                    'progressPct'           => (float) ($assignment['progress_pct'] ?? 0),
                    'targetPct'             => (float) ($assignment['target_pct'] ?? 0),
                    'actualPct'             => (float) ($assignment['actual_pct'] ?? 0),
                    'month'                 => (string) ($assignment['month'] ?? ''),
                    'week'                  => (string) ($assignment['week'] ?? ''),
                    'workingDays'           => (int) ($assignment['working_days'] ?? 0),
                    'baselinePct'           => (float) ($assignment['baseline_pct'] ?? 0),
                    'sourceMinutes'         => (string) ($assignment['source_minutes'] ?? ''),
                    'reportedBaselineNotes' => (string) ($assignment['reported_baseline_notes'] ?? ''),
                ];
            }
        }

        foreach ($allocations as $kpiId => $list) {
            foreach ($list as $index => $allocation) {
                $departmentId = (int) ($allocation['department_id'] ?? 0);
                $deptVersion  = $latestVersions[$departmentId] ?? null;
                $key          = $kpiId . ':' . $departmentId;
                $measurements = [];

                foreach ($measurementsByKey[$key] ?? [] as $row) {
                    $measurementId = (int) $row['id'];
                    $assignments   = $assignmentsByMeasurement[$measurementId] ?? [];

                    $measurements[] = [
                        'name'         => (string) ($row['name'] ?? ''),
                        'description'  => (string) ($row['description'] ?? ''),
                        'unitLabel'    => (string) ($row['unit_label'] ?? ''),
                        'weight'       => (float) ($row['weight'] ?? 0),
                        'polarity'     => (string) ($row['polarity'] ?? ''),
                        'frequency'    => (string) ($row['frequency'] ?? ''),
                        'targets'      => $targetsByMeasurement[$measurementId] ?? [],
                        'assignments'  => $assignments,
                        'staffCount'   => count($assignments),
                    ];
                }

                $staffCount = 0;

                foreach ($measurements as $measurement) {
                    $staffCount += (int) $measurement['staffCount'];
                }

                $allocations[$kpiId][$index]['cascade'] = [
                    'status'           => $deptVersion !== null ? (string) ($deptVersion['status'] ?? '') : '',
                    'label'            => $deptVersion !== null ? (string) ($deptVersion['label'] ?? '') : '',
                    'measurements'     => $measurements,
                    'measurementCount' => count($measurements),
                    'staffCount'       => $staffCount,
                ];
            }
        }

        return $allocations;
    }

    /**
     * Per-KPI stored targets, department shares and live achievement,
     * keyed by KPI id so the views can look a KPI up in one hop.
     *
     * @param  array<int, array{perspective: object, objectives: array<int, array{data: object, kpis: list<object>}>}> $hierarchy
     * @param  array<int, array<int, float>>                                            $targets
     * @param  array<int, list<array{department_id: int, name: string, weight: float}>>  $allocations
     * @param  array<int, array<int, array<string, mixed>>>                              $actuals
     * @param  list<array<string, mixed>>                                                 $segments
     * @return array<int, array<string, mixed>>
     */
    private function kpiMetrics(array $hierarchy, array $targets, array $allocations, array $actuals, array $segments): array
    {
        $metrics = [];

        foreach ($hierarchy as $group) {
            $fallback = (string) ($group['perspective']->color ?: '#6c757d');

            foreach ($group['objectives'] as $objective) {
                foreach ($objective['kpis'] as $kpi) {
                    $kpiId = (int) $kpi->id;

                    $pairs = [];
                    foreach ($targets[$kpiId] ?? [] as $periodId => $target) {
                        $pairs[] = ['target' => $target, 'actual' => $actuals[$kpiId][$periodId]['actual'] ?? null];
                    }

                    $achievement = $this->kpiAchievement($kpi, $pairs);

                    $metrics[$kpiId] = [
                        'targets'     => $targets[$kpiId] ?? [],
                        'allocations' => $allocations[$kpiId] ?? [],
                        'achievement' => $achievement === null ? null : round($achievement, 1),
                        'color'       => $achievement === null
                            ? '#6c757d'
                            : $this->thresholdColorFor($achievement, $segments, $fallback),
                    ];
                }
            }
        }

        return $metrics;
    }

    /**
     * @param  array<string, mixed> $version
     * @param  array<int, string>   $departmentNames
     * @return array<string, mixed>
     */
    private function detailHeader(array $version, array $departmentNames): array
    {
        $departmentId = $version['department_id'] !== null ? (int) $version['department_id'] : null;

        return [
            'id'              => (int) $version['id'],
            'hashId'          => (string) ($version['hash_id'] ?? ''),
            'title'           => (string) $version['title'],
            'description'     => (string) ($version['description'] ?? ''),
            'status'          => (string) ($version['status'] ?? ScorecardStatus::DRAFT),
            'label'           => (string) ($version['label'] ?? ''),
            'scopeYear'       => (int) $version['scope_year'],
            'parentVersionId' => $version['parent_version_id'] !== null ? (int) $version['parent_version_id'] : null,
            'createdAt'       => (string) ($version['created_at'] ?? ''),
            'owner'           => $this->resolveOwnerName(
                $version['created_by'] !== null ? (int) $version['created_by'] : null,
                $departmentId,
                $departmentNames
            ),
            'departmentName'  => $departmentId !== null ? ($departmentNames[$departmentId] ?? '—') : 'Unassigned',
            'strategicMap'    => (string) ($version['strategic_map'] ?? ''),
        ];
    }

    /**
     * Checks whether submitted scorecard input contains any changes compared to the existing version.
     *
     * @param int                  $sourceId
     * @param array<string, mixed> $input
     * @return bool
     */
    public function hasScorecardChanges(int $sourceId, array $input): bool
    {
        $version = model(BscVersionsModel::class)->find($sourceId);
        if ($version === null) {
            return false;
        }

        // 1. Description or Scope Year
        $newDesc  = trim((string) ($input['description'] ?? ''));
        $origDesc = trim((string) ($version['description'] ?? ''));
        if ($newDesc !== $origDesc) {
            return true;
        }

        $newYear  = (int) ($input['scopeYear'] ?? 0);
        $origYear = (int) ($version['scope_year'] ?? 0);
        if ($newYear !== 0 && $origYear !== 0 && $newYear !== $origYear) {
            return true;
        }

        // 2. Targets
        $origTargetRows = Database::connect()->table('bsc_kpi_targets')
            ->where('version_id', $sourceId)->get()->getResultArray();
        $origTargets = [];
        foreach ($origTargetRows as $t) {
            $origTargets[(int) $t['kpi_id'] . '_' . (int) $t['period_id']] = round((float) $t['target'], 4);
        }

        $submittedTargets = [];
        foreach ((array) ($input['kpis'] ?? []) as $kpiId => $kpiData) {
            $kpiId = (int) $kpiId;
            foreach ((array) ($kpiData['targets'] ?? []) as $periodId => $val) {
                if ($val !== '' && $val !== null && is_numeric($val)) {
                    $submittedTargets[$kpiId . '_' . (int) $periodId] = round((float) $val, 4);
                }
            }
        }

        if ($origTargets != $submittedTargets) {
            return true;
        }

        // 3. Department allocations / links
        $origLinkRows = Database::connect()->table('bsc_kpi_links')
            ->where('version_id', $sourceId)->get()->getResultArray();
        $origLinks = [];
        foreach ($origLinkRows as $l) {
            $origLinks[(int) $l['kpi_id'] . '_' . (int) $l['department_id']] = round((float) $l['cascaded_weight'], 2);
        }

        $submittedLinks = [];
        foreach ((array) ($input['kpis'] ?? []) as $kpiId => $kpiData) {
            $kpiId = (int) $kpiId;
            foreach ((array) ($kpiData['departments'] ?? []) as $deptAlloc) {
                $deptId = (int) ($deptAlloc['department_id'] ?? 0);
                $w      = $deptAlloc['weight'] ?? null;
                if ($deptId > 0 && $w !== '' && $w !== null && is_numeric($w)) {
                    $submittedLinks[$kpiId . '_' . $deptId] = round((float) $w, 2);
                }
            }
        }

        if ($origLinks != $submittedLinks) {
            return true;
        }

        // 4. Strategic Map or Attachments
        if (! empty($input['removeMap']) || ! empty($input['removeFiles'])) {
            return true;
        }

        $files = (array) ($input['files'] ?? []);
        if (isset($files['strategicMap']) && $files['strategicMap'] instanceof \CodeIgniter\HTTP\Files\UploadedFile && $files['strategicMap']->isValid()) {
            return true;
        }
        if (! empty($files['attachments'])) {
            foreach ((array) $files['attachments'] as $f) {
                if ($f instanceof \CodeIgniter\HTTP\Files\UploadedFile && $f->isValid()) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Persists edits to an existing scorecard in place. Targets and department
     * shares are replaced wholesale so removed rows really disappear.
     *
     * @param  array<string, mixed> $input
     * @return array{success: bool, errors: list<string>, status: string, kpiCount: int, id: int, notice: string|null}
     */
    public function updateScorecard(int $id, array $input): array
    {
        $input += [
            'description' => '',
            'scopeYear'   => (int) date('Y'),
            'status'      => ScorecardStatus::DRAFT,
            'kpis'        => [],
            'userId'      => null,
            'removeMap'   => false,
            'removeFiles' => [],
            'files'       => [],
        ];

        if (! $this->versionsReady()) {
            return [
                'success' => false, 'errors' => ['Scorecard storage is not installed yet — run "php spark migrate".'],
                'status' => $input['status'], 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }

        $versions = model(BscVersionsModel::class);
        $version  = $versions->find($id);

        if ($version === null) {
            return [
                'success' => false, 'errors' => ['That scorecard no longer exists.'],
                'status' => $input['status'], 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }

        $isPublished = (string) ($version['status'] ?? '') === ScorecardStatus::PUBLISHED;

        // Rule: Only if there is a change then a new version should be created; if no new change, don't create!
        if ($isPublished && ! $this->hasScorecardChanges($id, $input)) {
            return [
                'success'  => false,
                'errors'   => ['No changes detected compared to ' . ($version['label'] ?? 'the published scorecard') . '. A new version is only created when changes are made.'],
                'status'   => ScorecardStatus::PUBLISHED,
                'kpiCount' => 0,
                'id'       => $id,
                'notice'   => null,
            ];
        }

        $validPeriodIds = $this->activePeriodIds();
        $validation     = $this->validateScorecardInput(
            $input + ['title' => (string) $version['title']],
            array_map(static fn (array $d): int => (int) $d['id'], $this->buildDepartmentOptions()),
            $this->hierarchyKpiIds(),
            $validPeriodIds
        );

        if ($validation['hard'] !== []) {
            return [
                'success' => false, 'errors' => $validation['hard'],
                'status' => $input['status'], 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }

        $status = $input['status'];
        $notice = null;

        // Reject rather than silently downgrade — see createScorecard().
        if ($validation['soft'] !== [] && $status === ScorecardStatus::PUBLISHED) {
            return [
                'success' => false, 'errors' => $validation['soft'],
                'status' => $input['status'], 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }

        // Uploads are stored before the transaction so a rejected file never
        // leaves the targets/links half-written; on any failure they are
        // unlinked again, exactly as createScorecard() does.
        $fileErrors = [];
        $files      = $this->storeUploadedFiles((array) $input['files'], $fileErrors);

        if ($fileErrors !== []) {
            $this->deleteStoredFiles($files);

            return [
                'success' => false, 'errors' => $fileErrors,
                'status' => $status, 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }

        $db = Database::connect();
        $db->transBegin();

        try {
            $targetVersionId = $id;
            $newVersionLabel = (string) ($version['label'] ?? 'v1.0');
            $newHashId       = (string) ($version['hash_id'] ?? '');

            // Strategic map: a new upload wins; otherwise honour an explicit
            // removal. Leaving both empty keeps the stored image.
            $removeMap    = (bool) $input['removeMap'];
            $previousMap  = (string) ($version['strategic_map'] ?? '');
            $strategicMap = $version['strategic_map'] ?? null;

            if ($files['map'] !== null) {
                $strategicMap = $files['map'];
            } elseif ($removeMap) {
                $strategicMap = null;
            }

            if ($isPublished) {
                $rootId          = $this->lineageRootId($id);
                $newVersionLabel = $this->nextVersionLabel($id);
                $targetVersionId = (int) $versions->insert([
                    'title'             => (string) $version['title'],
                    'description'       => $input['description'] !== '' ? $input['description'] : null,
                    'department_id'     => $version['department_id'],
                    'scope_year'        => $input['scopeYear'],
                    'status'            => $status,
                    'label'             => $newVersionLabel,
                    'parent_version_id' => $id,
                    'lineage_root_id'   => $rootId,
                    'change_reason'     => 'Revised from ' . ($version['label'] ?? 'v1.0'),
                    'strategic_map'     => $strategicMap,
                    'created_by'        => $input['userId'],
                ]);

                // Copy over existing attachments to new version
                $oldAttachments = Database::connect()->table('bsc_version_attachments')
                    ->where('version_id', $id)->get()->getResultArray();
                $removeIds = array_values(array_unique(array_filter(
                    array_map('intval', (array) $input['removeFiles']),
                    static fn (int $mid): bool => $mid > 0
                )));
                foreach ($oldAttachments as $oldAtt) {
                    if (! in_array((int) $oldAtt['id'], $removeIds, true)) {
                        Database::connect()->table('bsc_version_attachments')->insert([
                            'version_id' => $targetVersionId,
                            'file_name'  => $oldAtt['file_name'],
                            'file_path'  => $oldAtt['file_path'],
                            'file_size'  => $oldAtt['file_size'],
                            'file_type'  => $oldAtt['file_type'],
                        ]);
                    }
                }

                $newVersionRow = $versions->find($targetVersionId);
                $newHashId     = (string) ($newVersionRow['hash_id'] ?? '');
            } else {
                $versions->update($id, [
                    'description'   => $input['description'] !== '' ? $input['description'] : null,
                    'scope_year'    => $input['scopeYear'],
                    'status'        => $status,
                    'strategic_map' => $strategicMap,
                    'updated_by'    => $input['userId'],
                ]);

                $targets = model(BscKpiTargetsModel::class);
                $links   = model(BscKpiLinksModel::class);

                $targets->where('version_id', $id)->delete();
                $links->where('version_id', $id)->delete();
            }

            $targets = model(BscKpiTargetsModel::class);
            $links   = model(BscKpiLinksModel::class);
            $kpiCount = 0;

            foreach ($input['kpis'] as $kpiId => $kpi) {
                $kpiId   = (int) $kpiId;
                $hasData = false;

                foreach ((array) ($kpi['targets'] ?? []) as $periodId => $target) {
                    if ($target === '' || $target === null || ! is_numeric($target)) {
                        continue;
                    }
                    if (! in_array((int) $periodId, $validPeriodIds, true)) {
                        continue;
                    }

                    $targets->insert([
                        'version_id' => $targetVersionId,
                        'kpi_id'     => $kpiId,
                        'period_id'  => (int) $periodId,
                        'target'     => (float) $target,
                    ]);
                    $hasData = true;
                }

                $storedDepartments = [];

                foreach ((array) ($kpi['departments'] ?? []) as $allocation) {
                    $departmentId = (int) ($allocation['department_id'] ?? 0);

                    // Placeholders skipped; the same department is stored once.
                    if ($departmentId === 0 || isset($storedDepartments[$departmentId])) {
                        continue;
                    }
                    $storedDepartments[$departmentId] = true;

                    $weight = $allocation['weight'] ?? 0;
                    $weight = ($weight === '' || $weight === null || ! is_numeric($weight)) ? 0.0 : (float) $weight;

                    $links->insert([
                        'version_id'      => $targetVersionId,
                        'parent_kpi_id'   => $kpiId,
                        'kpi_id'          => null,
                        'level'           => BscKpiLinkLevel::DEPARTMENT,
                        'department_id'   => $departmentId,
                        'cascaded_weight' => round($weight, 2),
                    ]);
                }

                if ($hasData) {
                    $kpiCount++;
                }
            }

            // New upload attachments
            $attachmentsModel = model(BscVersionAttachmentsModel::class);
            foreach ($files['attachments'] as $attachment) {
                $attachmentsModel->insert($attachment + ['version_id' => $targetVersionId]);
            }

            // The replaced/removed map file is only unlinked once the row has
            // been committed, so a rollback can never orphan the record.
            if (! $isPublished && $previousMap !== '' && $previousMap !== $strategicMap) {
                $orphanedMap = $previousMap;
            } else {
                $orphanedMap = null;
            }

            $doomed = [];
            $removeIds = array_values(array_unique(array_filter(
                array_map('intval', (array) $input['removeFiles']),
                static fn (int $mid): bool => $mid > 0
            )));

            if (! $isPublished && $removeIds !== []) {
                $doomed = Database::connect()
                    ->table('bsc_version_attachments')
                    ->where('version_id', $id)
                    ->whereIn('id', $removeIds)
                    ->get()
                    ->getResultArray();

                if ($doomed !== []) {
                    Database::connect()
                        ->table('bsc_version_attachments')
                        ->where('version_id', $id)
                        ->whereIn('id', $removeIds)
                        ->delete();
                }
            }

            $db->transCommit();

            // Deferred clean-up — only now that the new state is durable.
            if ($orphanedMap !== null) {
                $this->deleteStoredFiles(['map' => $orphanedMap, 'attachments' => []]);
            }

            if ($doomed !== []) {
                $this->deleteStoredFiles(['map' => null, 'attachments' => $doomed]);
            }

            return [
                'success'      => true,
                'errors'       => [],
                'status'       => $status,
                'kpiCount'     => $kpiCount,
                'id'           => $targetVersionId,
                'hashId'       => $newHashId,
                'label'        => $newVersionLabel,
                'isNewVersion' => $isPublished,
                'notice'       => $notice,
            ];
        } catch (Throwable $e) {
            $db->transRollback();
            // The transaction never committed, so the orphaned rows/files are
            // unreferenced — drop the freshly written uploads too.
            $this->deleteStoredFiles($files);
            log_message('error', 'BSC scorecard update failed: {m}', ['m' => $e->getMessage()]);

            return [
                'success' => false, 'errors' => ['The scorecard could not be updated. Please try again.'],
                'status' => $status, 'kpiCount' => 0, 'id' => 0, 'notice' => null,
            ];
        }
    }

    // ═══════════════════ FILES ═══════════════════

    /**
     * Resolves a stored upload to an absolute, readable path on disk.
     *
     * Uploads live outside the public document root, so they must be streamed
     * through an authorized controller action rather than linked directly
     * (standards §19, §20.4). The stored path is re-validated against the
     * upload base directory to defeat path traversal.
     *
     * @return array{path: string, name: string, mime: string}|null
     */
    public function resolveStoredFile(int $versionId, string $kind, int $attachmentId = 0): ?array
    {
        $version = model(BscVersionsModel::class)->find($versionId);

        if ($version === null) {
            return null;
        }

        $storedPath = null;
        $clientName = '';
        $mime       = 'application/octet-stream';

        if ($kind === 'map') {
            $storedPath = (string) ($version['strategic_map'] ?? '');
            $clientName = 'strategic-map';
            $mime       = (string) ($version['strategic_map'] !== null
                ? $this->guessImageMime($storedPath)
                : 'application/octet-stream');
        } elseif ($kind === 'attachment') {
            $row = Database::connect()
                ->table('bsc_version_attachments')
                ->where('version_id', $versionId)
                ->where('id', $attachmentId)
                ->get()
                ->getRowArray();

            if ($row === null) {
                return null;
            }

            $storedPath = (string) $row['file_path'];
            $clientName = (string) $row['file_name'];
            $mime       = (string) ($row['file_type'] ?: 'application/octet-stream');
        }

        if ($storedPath === '') {
            return null;
        }

        $base = realpath(WRITEPATH . 'uploads');
        $full = realpath(WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $storedPath);

        // Must exist, be a regular file, and stay inside the upload directory.
        if ($base === false || $full === false || ! is_file($full) || ! str_starts_with($full, $base . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return ['path' => $full, 'name' => $clientName, 'mime' => $mime];
    }

    private function guessImageMime(string $path): string
    {
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml',
            default => 'image/jpeg',
        };
    }

    /**
     * @param  list<array<string, mixed>> $attachments
     * @return list<array<string, mixed>>
     */
    private function decorateAttachments(array $attachments, int $versionId): array
    {
        $decorated = [];

        foreach ($attachments as $attachment) {
            $extension   = strtolower((string) pathinfo((string) ($attachment['file_name'] ?? ''), PATHINFO_EXTENSION));
            $decorated[] = $attachment + [
                'id'       => (int) ($attachment['id'] ?? 0),
                'isImage'  => in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true),
                'icon'     => $this->fileIcon($extension),
                'sizeText' => $this->humanFileSize((int) ($attachment['file_size'] ?? 0)),
            ];
        }

        return $decorated;
    }

    private function fileIcon(string $extension): string
    {
        return match ($extension) {
            'pdf'                 => 'fa-file-pdf',
            'xls', 'xlsx', 'csv'  => 'fa-file-excel',
            'doc', 'docx'         => 'fa-file-word',
            'ppt', 'pptx'         => 'fa-file-powerpoint',
            'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg' => 'fa-file-image',
            'zip', 'rar', '7z'    => 'fa-file-zipper',
            default               => 'fa-file',
        };
    }

    private function humanFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return round($bytes / 1024) . ' KB';
        }

        return $bytes . ' B';
    }

    // ═══════════════════ PRIVATE — list metrics ═══════════════════

    private function versionsReady(): bool
    {
        return class_exists(BscVersionsModel::class)
            && Database::connect()->tableExists('bsc_versions');
    }

    /** @param list<array<string, mixed>> $segments @return array<string, mixed> */
    private function emptyListData(array $segments): array
    {
        return [
            'rows'         => [],
            'isScoped'     => false,
            'scopeIds'     => null,
            'stats'        => $this->buildStats([], $segments),
            'gauge'        => $this->buildGauge($segments),
            'watch'        => $this->buildWatch($segments),
            'thresholds'   => $this->thresholdList($segments),
            'distribution' => $this->buildDistribution([], $segments),
        ];
    }

    /**
     * @param array<string, mixed>       $version
     * @param list<array<string, mixed>> $targetRows
     * @param array<int, array<int, array<string, mixed>>> $actuals [kpiId][periodId] => row
     * @param list<array<string, mixed>> $segments
     * @param array<int, string>         $departmentNames
     *
     * @return array<string, mixed>
     */
    private function buildVersionRow(array $version, array $hierarchy, array $targetRows, array $actuals, array $segments, array $departmentNames): array
    {
        $targetsByKpi = [];
        foreach ($targetRows as $targetRow) {
            $targetsByKpi[(int) $targetRow['kpi_id']][] = $targetRow;
        }

        $perspectiveItems = [];
        $best     = null;
        $kpiCount = 0;

        foreach ($hierarchy as $group) {
            $perspective      = $group['perspective'];
            $perspectiveColor = (string) ($perspective->color ?: '#6c757d');
            $objectiveItems   = [];

            foreach ($group['objectives'] as $objective) {
                $kpiItems = [];

                foreach ($objective['kpis'] as $kpi) {
                    $kpiId         = (int) $kpi->id;
                    $kpiTargetRows = $targetsByKpi[$kpiId] ?? [];

                    if ($kpiTargetRows === []) {
                        continue;
                    }
                    $kpiCount++;

                    $pairs = [];
                    foreach ($kpiTargetRows as $kpiTargetRow) {
                        $actualRow = $actuals[$kpiId][(int) $kpiTargetRow['period_id']] ?? null;
                        $pairs[]   = ['target' => $kpiTargetRow['target'], 'actual' => $actualRow['actual'] ?? null];
                    }

                    $achievement = $this->kpiAchievement($kpi, $pairs);
                    if ($achievement === null) {
                        continue;
                    }

                    $kpiItems[] = ['achievement' => $achievement, 'weight' => (float) $kpi->weight];

                    if ($best === null || $achievement > $best['achievement']) {
                        $best = [
                            'name'        => (string) $kpi->name,
                            'achievement' => round($achievement, 1),
                            'color'       => $this->thresholdColorFor($achievement, $segments, $perspectiveColor),
                        ];
                    }
                }

                $objectiveAchievement = $this->weightedAverage($kpiItems);
                if ($objectiveAchievement !== null) {
                    $objectiveItems[] = [
                        'achievement' => $objectiveAchievement,
                        'weight'      => (float) $objective['data']->weight,
                    ];
                }
            }

            $perspectiveItems[] = [
                'achievement' => $this->weightedAverage($objectiveItems),
                'weight'      => (float) $perspective->weight,
                'name'        => (string) $perspective->name,
                'color'       => $perspectiveColor,
            ];
        }

        $overall   = $this->weightedAverage($perspectiveItems);
        $threshold = $overall !== null ? $this->matchThreshold($overall, $segments) : null;

        $perspectives = [];
        foreach ($perspectiveItems as $item) {
            $perspectives[] = [
                'name'        => $item['name'],
                'achievement' => $item['achievement'] === null ? 0.0 : round($item['achievement'], 1),
                'pct'         => $item['achievement'] === null ? 0.0 : max(0.0, min(100.0, $item['achievement'])),
                'color'       => $item['color'],
            ];
        }

        return [
            'id'     => (int) $version['id'],
            'hashId' => (string) ($version['hash_id'] ?? ''),
            'name'   => (string) $version['title'],
            'label'  => (string) (($version['label'] ?? '') !== '' ? $version['label'] : 'v1.0'),
            'period' => (string) $version['scope_year'],
            'owner'  => $this->resolveOwnerName(
                $version['created_by'] !== null ? (int) $version['created_by'] : null,
                $version['department_id'] !== null ? (int) $version['department_id'] : null,
                $departmentNames
            ),
            'kpis'         => $kpiCount,
            'pct'          => $overall === null ? 0.0 : max(0.0, min(100.0, $overall)),
            'overall'      => $overall === null ? 0.0 : round($overall, 1),
            'color'        => (string) ($threshold->color ?? '#6c757d'),
            'status'       => (string) ($version['status'] ?? ScorecardStatus::DRAFT),
            'threshold'    => [
                'id'          => (int) ($threshold['id'] ?? 0),
                'label'       => (string) ($threshold['label'] ?? 'No threshold'),
                'description' => (string) ($threshold['description'] ?? ''),
                'range'       => (string) ($threshold['range'] ?? ''),
            ],
            'perspectives' => $perspectives,
            'best'         => $best ?? ['name' => '—', 'achievement' => 0.0, 'color' => '#6c757d'],
        ];
    }

    /** @param list<array{target: mixed, actual: mixed}> $pairs */
    private function kpiAchievement(object $kpi, array $pairs): ?float
    {
        $values = [];

        foreach ($pairs as $pair) {
            $target = $pair['target'] !== null ? (float) $pair['target'] : null;
            $actual = $pair['actual'] !== null ? (float) $pair['actual'] : null;

            if ($target === null || $actual === null) {
                continue;
            }

            if ($kpi->polarity === 'lower_better') {
                if ($actual == 0.0) {
                    continue;
                }
                $values[] = $target / $actual * 100.0;
            } else {
                if ($target == 0.0) {
                    continue;
                }
                $values[] = $actual / $target * 100.0;
            }
        }

        return $values === [] ? null : array_sum($values) / count($values);
    }

    /** @param list<array{achievement: float|null, weight: float}> $items */
    private function weightedAverage(array $items): ?float
    {
        $sum    = 0.0;
        $weight = 0.0;

        foreach ($items as $item) {
            if ($item['achievement'] === null) {
                continue;
            }
            $sum    += $item['achievement'] * $item['weight'];
            $weight += $item['weight'];
        }

        return $weight > 0.0 ? $sum / $weight : null;
    }

    /** @param list<int> $versionIds @return array<int, list<array<string, mixed>>> */
    private function loadTargetsGroupedByVersion(array $versionIds): array
    {
        $grouped = [];

        foreach (model(BscKpiTargetsModel::class)->findForVersions($versionIds) as $row) {
            $grouped[(int) $row['version_id']][] = $row;
        }

        return $grouped;
    }

    /** @param list<int> $kpiIds @return array<int, array<int, array<string, mixed>>> */
    private function loadActualsByKpi(array $kpiIds): array
    {
        $map = [];

        foreach (model(BscKpiActualsModel::class)->findForKpis($kpiIds) as $row) {
            $map[(int) $row['kpi_id']][(int) $row['period_id']] = $row;
        }

        return $map;
    }

    /** @param array<int, string> $departmentNames */
    private function resolveOwnerName(?int $userId, ?int $departmentId, array $departmentNames): string
    {
        if ($userId !== null && class_exists('\Bonfire\Users\Models\UserModel')) {
            try {
                $user = model('\Bonfire\Users\Models\UserModel')->find($userId);
                $name = $user->name ?? $user->username ?? null;

                if ($name !== null) {
                    return (string) $name;
                }
            } catch (Throwable $e) {
                log_message('debug', 'BSC owner lookup failed: {m}', ['m' => $e->getMessage()]);
            }
        }

        if ($departmentId !== null && isset($departmentNames[$departmentId])) {
            return $departmentNames[$departmentId];
        }

        return 'Unassigned';
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param list<array<string, mixed>> $segments
     * @return array<string, mixed>
     */
    private function buildStats(array $rows, array $segments): array
    {
        $scored = array_values(array_filter($rows, static fn (array $row): bool => $row['threshold']['id'] !== 0));

        if ($scored === []) {
            $avg          = 0.0;
            $avgThreshold = ['id' => 0, 'label' => '', 'color' => '#6c757d'];
        } else {
            $avg          = round(array_sum(array_column($scored, 'overall')) / count($scored), 1);
            $matched      = $this->matchThreshold($avg, $segments);
            $avgThreshold = [
                'id'    => (int) ($matched['id'] ?? 0),
                'label' => (string) ($matched['label'] ?? ''),
                'color' => (string) ($matched['color'] ?? '#6c757d'),
            ];
        }

        $counts = [];
        foreach ($rows as $row) {
            $id = (int) $row['threshold']['id'];
            if ($id !== 0) {
                $counts[$id] = ($counts[$id] ?? 0) + 1;
            }
        }

        $best  = null;
        $worst = null;

        if ($segments !== []) {
            // Highest band = best, lowest band = worst — by VALUE, not by the
            // order the rules happen to be stored in.
            $ordered = $segments;
            usort($ordered, static fn (array $a, array $b): int => ($a['to'] <=> $b['to']) ?: ($a['from'] <=> $b['from']));

            $worstEntity = $ordered[0];
            $bestEntity  = $ordered[count($ordered) - 1];

            $best = [
                'id'    => (int) $bestEntity['id'],
                'label' => (string) ($bestEntity['label'] ?: 'Best'),
                'color' => (string) ($bestEntity['color'] ?: '#16a34a'),
                'range' => (string) $bestEntity['range'],
                'count' => $counts[(int) $bestEntity['id']] ?? 0,
            ];
            $worst = [
                'id'    => (int) $worstEntity['id'],
                'label' => (string) ($worstEntity['label'] ?: 'Worst'),
                'color' => (string) ($worstEntity['color'] ?: '#dc2626'),
                'range' => (string) $worstEntity['range'],
                'count' => $counts[(int) $worstEntity['id']] ?? 0,
            ];
        }

        return ['total' => count($rows), 'avg' => $avg, 'avgThreshold' => $avgThreshold, 'best' => $best, 'worst' => $worst];
    }

    /**
     * Builds the performance dial from the configured threshold segments.
     *
     * The dial used to be hard-coded to a 0–100 scale with fixed 25/50/75
     * ticks, so any scale defined in BSC Settings (e.g. 0–120) was drawn
     * against the wrong axis. The scale is now taken from the segments and
     * every band/tick is normalised onto the 180° sweep, so the colour band
     * under the needle always matches the label shown next to the value.
     *
     * @param  list<array<string, mixed>> $segments
     * @return array<string, mixed>
     */
    private function buildWatch(array $segments): array
    {
        $cx = 100.0;
        $cy = 100.0;
        $r  = 78.0;   // band radius
        $rt = 92.0;   // tick radius

        $min = 0.0;
        $max = 100.0;

        if ($segments !== []) {
            $min = (float) $segments[0]['from'];
            $max = (float) $segments[count($segments) - 1]['to'];

            if ($max <= $min) {
                $max = $min + 100.0;
            }
        }

        $span = $max - $min;

        // Map a real score onto a 360° sweep starting at 7 o'clock.
        $angleOf = static fn (float $value): float => (($value - $min) / $span) * 360.0 - 90.0;

        $arcs = [];
        foreach ($segments as $segment) {
            $a1 = $angleOf(max((float) $segment['from'], $min));
            $a2 = $angleOf(min((float) $segment['to'], $max));

            if ($a2 <= $a1) {
                $a2 = $a1 + 0.6; // keep a hairline so a narrow band stays visible
            }

            $arcs[] = [
                'color' => (string) ($segment['color'] ?: '#6c757d'),
                'path'  => $this->ringArc($cx, $cy, $r, $a1, $a2),
            ];
        }

        if ($arcs === []) {
            $arcs[] = ['color' => '#e3e6e8', 'path' => $this->ringArc($cx, $cy, $r, -90.0, 270.0)];
        }

        return [
            'cx'    => $cx,
            'cy'    => $cy,
            'r'     => $r,
            'rt'    => $rt,
            'scale' => ['min' => round($min, 2), 'max' => round($max, 2)],
            'arcs'  => $arcs,
            'angle' => static fn (float $value): float => round($angleOf($value), 2),
        ];
    }

    /**
     * SVG path for a ring segment between two angles (degrees, 0 = 12 o'clock).
     */
    private function ringArc(float $cx, float $cy, float $r, float $fromDeg, float $toDeg): string
    {
        $a1 = deg2rad($fromDeg - 90.0);
        $a2 = deg2rad($toDeg - 90.0);

        $x1 = $cx + $r * cos($a1);
        $y1 = $cy + $r * sin($a1);
        $x2 = $cx + $r * cos($a2);
        $y2 = $cy + $r * sin($a2);

        $large = abs($toDeg - $fromDeg) > 180.0 ? 1 : 0;

        return sprintf('M %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f', $x1, $y1, $r, $r, $large, $x2, $y2);
    }

    /**
     * Half-dial variant kept for the narrow side panel.
     *
     * @param  list<array<string, mixed>> $segments
     * @return array<string, mixed>
     */
    private function buildGauge(array $segments): array
    {
        $cx    = 120.0;
        $cy    = 120.0;
        $outer = 100.0;

        $min = 0.0;
        $max = 100.0;

        if ($segments !== []) {
            $min = (float) $segments[0]['from'];
            $max = (float) $segments[count($segments) - 1]['to'];
            if ($max <= $min) {
                $max = $min + 100.0;
            }
        }

        // Map a real score onto the 0–100 drawing space.
        $norm = static fn (float $value): float => ($value - $min) / ($max - $min) * 100.0;

        $bands  = [];
        $cursor = 0.0;

        foreach ($segments as $segment) {
            $from = max(0.0, min(100.0, $norm((float) $segment['from'])));
            $to   = max(0.0, min(100.0, $norm((float) $segment['to'])));

            if ($to <= $from) {
                $to = min(100.0, $from + 0.1); // keep a hairline so the band is visible
            }
            if ($from > $cursor) {
                $bands[] = ['color' => '#e3e6e8', 'path' => $this->arcPath($cursor, $from, $cx, $cy, $outer)];
            }

            $bands[] = [
                'color' => (string) ($segment['color'] ?: '#6c757d'),
                'path'  => $this->arcPath($from, $to, $cx, $cy, $outer),
            ];
            $cursor = $to;
        }

        if ($segments === []) {
            $bands[] = ['color' => '#e3e6e8', 'path' => $this->arcPath(0.0, 100.0, $cx, $cy, $outer)];
        } elseif ($cursor < 100.0) {
            $bands[] = ['color' => '#e3e6e8', 'path' => $this->arcPath($cursor, 100.0, $cx, $cy, $outer)];
        }

        // Scale labels: six evenly spaced values across the real range. The two
        // end labels sit just below the arc ends; the interior ones sit just
        // outside the band, so nothing collides with the needle sweep.
        $marks = [];

        foreach ([0.0, 0.2, 0.4, 0.6, 0.8, 1.0] as $fraction) {
            $value = $min + ($max - $min) * $fraction;
            $isEnd = $fraction === 0.0 || $fraction === 1.0;

            if ($isEnd) {
                $x = $cx + ($fraction === 0.0 ? -$outer : $outer);
                $y = $cy + 16.0;
            } else {
                $angle  = deg2rad(180.0 - 1.8 * $fraction * 100.0);
                $radius = $outer + 13.0;
                $x      = $cx + $radius * cos($angle);
                $y      = $cy - $radius * sin($angle);
            }

            $marks[] = [
                'x'     => round($x, 1),
                'y'     => round($y, 1),
                'value' => $value == floor($value) ? (int) $value : round($value, 1),
            ];
        }

        return [
            'cx'    => $cx,
            'cy'    => $cy,
            'r'     => $outer,
            'scale' => ['min' => round($min, 2), 'max' => round($max, 2)],
            'bands' => $bands,
            'marks' => $marks,
        ];
    }

    private function arcPath(float $fromValue, float $toValue, float $cx, float $cy, float $radius): string
    {
        $a1 = deg2rad(180.0 - 1.8 * $fromValue);
        $a2 = deg2rad(180.0 - 1.8 * $toValue);

        $x1 = round($cx + $radius * cos($a1), 2);
        $y1 = round($cy - $radius * sin($a1), 2);
        $x2 = round($cx + $radius * cos($a2), 2);
        $y2 = round($cy - $radius * sin($a2), 2);

        $largeArc = (($toValue - $fromValue) * 1.8) > 180.0 ? 1 : 0;

        return sprintf('M %.2f %.2f L %.2f %.2f A %.2f %.2f 0 %d 1 %.2f %.2f Z', $cx, $cy, $x1, $y1, $radius, $radius, $largeArc, $x2, $y2);
    }

    /**
     * @param  list<array<string, mixed>> $rows
     * @param  list<array<string, mixed>> $segments
     * @return list<array<string, string|int>>
     */
    private function buildDistribution(array $rows, array $segments): array
    {
        $counts = [];
        foreach ($rows as $row) {
            $id = (int) $row['threshold']['id'];
            if ($id !== 0) {
                $counts[$id] = ($counts[$id] ?? 0) + 1;
            }
        }

        $list = [];
        foreach ($segments as $segment) {
            $list[] = [
                'id'    => (int) $segment['id'],
                'label' => (string) $segment['label'],
                'range' => (string) $segment['range'],
                'color' => (string) $segment['color'],
                'count' => $counts[(int) $segment['id']] ?? 0,
            ];
        }

        return $list;
    }

    /**
     * @param  list<array<string, mixed>> $segments
     * @return list<array<string, string|int>>
     */
    private function thresholdList(array $segments): array
    {
        $list = [];
        foreach ($segments as $segment) {
            $list[] = [
                'id'    => (int) $segment['id'],
                'label' => (string) $segment['label'],
                'color' => (string) $segment['color'],
                'range' => (string) $segment['range'],
            ];
        }

        return $list;
    }

    private function thresholdRangeLabel(object $threshold): string
    {
        if (method_exists($threshold, 'conditionText')) {
            return (string) $threshold->conditionText();
        }

        $min = $threshold->min_value ?? null;
        $max = $threshold->max_value ?? null;

        if ($min !== null && $max !== null) {
            return $min . ' – ' . $max;
        }
        if ($min !== null) {
            return '≥ ' . $min;
        }
        if ($max !== null) {
            return '≤ ' . $max;
        }

        return (string) ($threshold->operator ?: '');
    }

    /**
     * Normalizes the thresholds configured in BSC Settings into ordered,
     * non-overlapping score segments.
     *
     * The stored thresholds use an operator + min/max pair, and NOT every
     * operator fills both bounds ("≥ 90" has no max, "< 60" has no min).
     * Matching on min/max alone therefore left holes — a score of 40 never
     * matched a "≥ 90" rule and fell through to the grey fallback. Here each
     * rule is widened to a full [from, to] band, the bands are stitched
     * together without gaps or overlaps, and everything downstream (badge
     * colour, gauge bands, distribution) reads from the SAME segments, so the
     * colour and the value can never disagree.
     *
     * @param  list<object> $thresholds
     * @return list<array{id:int,label:string,color:string,description:string,from:float,to:float,range:string}>
     */
    private function thresholdSegments(array $thresholds): array
    {
        if ($thresholds === []) {
            return [];
        }

        $raw = [];
        foreach ($thresholds as $threshold) {
            $min = $threshold->min_value !== null ? (float) $threshold->min_value : null;
            $max = $threshold->max_value !== null ? (float) $threshold->max_value : null;

            [$from, $to] = match ((string) ($threshold->operator ?: 'between')) {
                '<', '<=' => [$min ?? 0.0, $max ?? 0.0],
                '>', '>=' => [$min ?? 0.0, $max ?? $min ?? 0.0],
                '='      => [$min ?? 0.0, $min ?? 0.0],
                default  => [$min ?? 0.0, $max ?? $min ?? 0.0],
            };

            $raw[] = [
                'id'          => (int) $threshold->id,
                'label'       => (string) ($threshold->label ?: 'Threshold'),
                'color'       => (string) ($threshold->color ?: '#6c757d'),
                'description' => (string) ($threshold->description ?? ''),
                'range'       => $this->thresholdRangeLabel($threshold),
                'from'        => $from,
                'to'          => $to,
            ];
        }

        // A single-ended rule ("≥ 90") only defines one edge — the last band
        // always reaches the top of the scale so the dial is never cut short.
        $scaleMax = 0.0;
        foreach ($raw as $band) {
            $scaleMax = max($scaleMax, $band['from'], $band['to']);
        }
        $scaleMax = $scaleMax > 0 ? $scaleMax : 100.0;

        // Stitch: pull the start of each band back to the previous end so the
        // scale has no gaps, and let the final band run to the top of the dial.
        // The top band must always be given real width — an open-ended rule
        // such as ">= 90" only names its floor, so without this it would be
        // left as a 1-unit sliver and the best band would be invisible.
        $top     = max($scaleMax, 100.0);
        $cursor  = 0.0;
        $count   = count($raw);
        foreach ($raw as $i => $band) {
            $from = $i === 0 ? max(0.0, min($band['from'], $band['to'])) : $cursor;
            $to   = $band['to'];

            if ($i === $count - 1) {
                $to = max($to, $top);
            }
            $to = max($to, $from);

            $raw[$i]['from'] = $from;
            $raw[$i]['to']   = $to;
            $cursor          = $to;
        }

        return $raw;
    }

    /**
     * Finds the configured threshold band a score falls into.
     *
     * @param  list<array{id:int,label:string,color:string,description:string,from:float,to:float,range:string}> $segments
     * @return array{id:int,label:string,color:string,description:string,from:float,to:float,range:string}|null
     */
    private function matchThreshold(float $value, array $segments): ?array
    {
        $last = null;

        foreach ($segments as $segment) {
            $last = $segment;
            if ($value >= $segment['from'] && $value <= $segment['to']) {
                return $segment;
            }
        }

        // Below the lowest band → clamp to the first; above the highest → the last.
        if ($segments === []) {
            return null;
        }

        return $value < $segments[0]['from'] ? $segments[0] : $last;
    }

    /**
     * @param  list<array{id:int,label:string,color:string,description:string,from:float,to:float,range:string}> $segments
     */
    private function thresholdColorFor(float $value, array $segments, string $fallback): string
    {
        $segment = $this->matchThreshold($value, $segments);

        return $segment !== null ? (string) ($segment['color'] ?: $fallback) : $fallback;
    }

    // ═══════════════════ PRIVATE — shared settings access ═══════════════════

    /** @return array<int, array{perspective: object, objectives: array<int, array{data: object, kpis: list<object>}>}> */
    private function buildHierarchy(): array
    {
        $perspectives = $this->perspectivesModel->getActivePerspectives();

        if ($perspectives === []) {
            return [];
        }

        $objectivesByPerspective = [];
        foreach ($this->objectivesModel->getObjectivesWithPerspective() as $objective) {
            if ((int) ($objective->is_active ?? 0) !== 1) {
                continue;
            }
            $objectivesByPerspective[(int) $objective->perspective_id][(int) $objective->id] = $objective;
        }

        $kpisByObjective = [];
        foreach ($this->kpisModel->getKpisWithDetails() as $kpi) {
            if ((int) ($kpi->is_active ?? 0) !== 1) {
                continue;
            }
            $kpisByObjective[(int) $kpi->objective_id][] = $kpi;
        }

        $grouped = [];
        foreach ($perspectives as $perspective) {
            $pid        = (int) $perspective->id;
            $objectives = [];

            foreach ($objectivesByPerspective[$pid] ?? [] as $objectiveId => $objective) {
                $objectives[$objectiveId] = ['data' => $objective, 'kpis' => $kpisByObjective[$objectiveId] ?? []];
            }

            $grouped[$pid] = ['perspective' => $perspective, 'objectives' => $objectives];
        }

        return $grouped;
    }

    /** @return list<int> */
    private function hierarchyKpiIds(): array
    {
        $ids = [];
        foreach ($this->buildHierarchy() as $group) {
            foreach ($group['objectives'] as $objective) {
                foreach ($objective['kpis'] as $kpi) {
                    $ids[] = (int) $kpi->id;
                }
            }
        }

        return $ids;
    }

    /** @return list<int> */
    private function activePeriodIds(): array
    {
        $ids = [];
        foreach ($this->periodsModel->getAllOrdered() as $period) {
            if ((int) ($period->is_active ?? 1) === 1) {
                $ids[] = (int) $period->id;
            }
        }

        return $ids;
    }

    /** @return array{targets: list<array<string, mixed>>, years: list<array{year: int, periodId: int}>, selectedYear: int|null} */
    private function resolvePeriodScope(?int $periodId): array
    {
        $active = array_values(array_filter(
            $this->periodsModel->getAllOrdered(),
            static fn ($period): bool => (int) ($period->is_active ?? 0) === 1
        ));

        if ($active === []) {
            return ['targets' => [], 'years' => [], 'selectedYear' => null];
        }

        $byYear = [];
        foreach ($active as $period) {
            $byYear[(int) $period->year][] = $period;
        }
        krsort($byYear);

        $selectedYear = null;
        if ($periodId !== null) {
            foreach ($active as $period) {
                if ((int) $period->id === $periodId) {
                    $selectedYear = (int) $period->year;

                    break;
                }
            }
        }

        if ($selectedYear === null || ! isset($byYear[$selectedYear])) {
            $selectedYear = (int) array_key_first($byYear);
        }

        $years = [];
        foreach ($byYear as $year => $periodsOfYear) {
            $years[] = ['year' => (int) $year, 'periodId' => (int) $periodsOfYear[0]->id];
        }

        $targets = [];
        foreach ($byYear[$selectedYear] as $period) {
            $targets[] = [
                'id'    => (int) $period->id,
                'name'  => (string) $period->name,
                'range' => $this->periodRangeLabel($period),
            ];
        }

        return ['targets' => $targets, 'years' => $years, 'selectedYear' => $selectedYear];
    }

    private function periodRangeLabel(object $period): string
    {
        $start = $period->start_date ?? null;
        $end   = $period->end_date ?? null;

        if ($start === null || $end === null) {
            return '';
        }

        return date('M', strtotime((string) $start)) . ' – ' . date('M', strtotime((string) $end));
    }

    /** @return list<array<string, string|int>> */
    private function buildThresholdScale(): array
    {
        $scale = [];
        foreach ($this->thresholdsModel->getAllOrdered() as $threshold) {
            $scale[] = [
                'id'          => (int) $threshold->id,
                'label'       => (string) ($threshold->label ?: 'Threshold'),
                'color'       => (string) ($threshold->color ?: '#6c757d'),
                'range'       => $this->thresholdRangeLabel($threshold),
                'description' => (string) ($threshold->description ?? ''),
            ];
        }

        return $scale;
    }

    /** @return list<array<string, string|int>> */
    private function buildUnitList(): array
    {
        $units = [];
        foreach ($this->unitsModel->getAllOrdered() as $unit) {
            if ((int) ($unit->is_active ?? 1) !== 1) {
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
     * Active departments offered in the builder.
     *
     * De-duplicated by name: the departments master data can hold repeated
     * titles, which produced two identical entries in the dropdown. Picking
     * "the same department" twice then looked like a duplicate allocation
     * while actually being two different ids, so the allocation was rejected
     * as incomplete (standards §12 — lookups must be unambiguous).
     *
     * @return list<array<string, int|string>>
     */
    private function buildDepartmentOptions(): array
    {
        $departments = [];

        if (! class_exists('\App\Modules\Departments\Models\DepartmentsModel')) {
            return $departments;
        }

        try {
            $model = new \App\Modules\Departments\Models\DepartmentsModel();
            $rows  = $model->select('id, title')->orderBy('title', 'ASC')->findAll();

            $seenIds   = [];
            $seenNames = [];

            foreach ($rows as $row) {
                $id   = (int) (is_object($row) ? $row->id : $row['id']);
                $name = trim((string) (is_object($row) ? ($row->title ?? $row->name) : ($row['title'] ?? $row['name'])));

                if ($id === 0 || $name === '' || isset($seenIds[$id])) {
                    continue;
                }

                $key = mb_strtolower($name);
                if (isset($seenNames[$key])) {
                    continue; // same department listed more than once
                }

                $seenIds[$id]     = true;
                $seenNames[$key]  = true;
                $departments[]    = ['id' => $id, 'name' => $name];
            }
        } catch (Throwable $e) {
            log_message('debug', 'BSC departments lookup failed: {m}', ['m' => $e->getMessage()]);
        }

        return $departments;
    }

    // ═══════════════════ PRIVATE — validation & files ═══════════════════

    /**
     * Hard errors block the save entirely (title/status/year).
     * Department shares are independent per KPI and are deliberately NOT
     * validated against a 100% total — ICT 20% + General Management 50% is a
     * perfectly valid allocation. A row is only incomplete when it names a
     * department missing from the master data; placeholder rows, a repeated
     * department and a blank share are all tolerated and normalised on insert.
     *
     * @param array<string, mixed> $input
     * @param list<int>            $validDepartmentIds
     * @param list<int>            $validKpiIds
     * @param list<int>            $validPeriodIds
     *
     * @return array{hard: list<string>, soft: list<string>}
     */
    private function validateScorecardInput(array $input, array $validDepartmentIds, array $validKpiIds, array $validPeriodIds): array
    {
        $hard = [];
        $soft = [];

        if ($input['title'] === '') {
            $hard[] = 'Scorecard title is required.';
        } elseif (mb_strlen($input['title']) > 120) {
            $hard[] = 'Scorecard title must be 120 characters or fewer.';
        }

        if (mb_strlen($input['description']) > 2000) {
            $hard[] = 'Description must be 2000 characters or fewer.';
        }

        if (! in_array($input['status'], ScorecardStatus::all(), true)) {
            $hard[] = 'Invalid submission action.';
        }

        if ($input['scopeYear'] < 2000 || $input['scopeYear'] > 2100) {
            $hard[] = 'Invalid scorecard year.';
        }

        $invalidDepts = 0;
        $badTargets   = 0;

        foreach ($input['kpis'] as $kpiId => $kpi) {
            if (! in_array((int) $kpiId, $validKpiIds, true)) {
                continue; // unknown KPIs are dropped, not stored
            }

            foreach ((array) ($kpi['targets'] ?? []) as $periodId => $target) {
                if ($target === '' || $target === null) {
                    continue;
                }
                if (! in_array((int) $periodId, $validPeriodIds, true) || ! is_numeric($target)) {
                    $badTargets++;
                }
            }

            $departments = (array) ($kpi['departments'] ?? []);
            $seen        = [];

            foreach ($departments as $allocation) {
                $departmentId = (int) ($allocation['department_id'] ?? 0);

                // An untouched "Select department…" row is a PLACEHOLDER, not
                // an error. The builder always renders one per KPI, and the
                // insert loop skips it, so counting it as an incomplete
                // allocation downgraded every publish to a draft.
                if ($departmentId === 0 || isset($seen[$departmentId])) {
                    continue; // placeholder, or the same department twice
                }

                $seen[$departmentId] = true;

                if ($validDepartmentIds !== [] && ! in_array($departmentId, $validDepartmentIds, true)) {
                    $invalidDepts++;
                }
            }
        }

        if ($badTargets > 0) {
            $soft[] = sprintf('%d target value%s invalid.', $badTargets, $badTargets === 1 ? ' is' : 's are');
        }

        if ($invalidDepts > 0) {
            $soft[] = sprintf('%d department allocation%s incomplete.', $invalidDepts, $invalidDepts === 1 ? ' is' : 's are');
        }

        return ['hard' => $hard, 'soft' => $soft];
    }

    /** @param array<string, mixed> $files @param list<string> $errors @return array{map: string|null, attachments: list<array<string, mixed>>} */
    private function storeUploadedFiles(array $files, array &$errors): array
    {
        $directory = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'bsc' . DIRECTORY_SEPARATOR;
        if (! is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }

        $result = ['map' => null, 'attachments' => []];

        $map = $files['strategicMap'] ?? null;
        if ($map !== null && $this->uploadWasAttempted($map) && $map->isValid()) {
            if ($map->getSizeByUnit('kb') > 4096) {
                $errors[] = 'The strategic map must be 4 MB or smaller.';
            } elseif (! in_array($map->getMimeType(), ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'], true)) {
                $errors[] = 'The strategic map must be a PNG, JPG, WEBP or SVG image.';
            } else {
                $name = $map->getRandomName();
                $map->move($directory, $name);
                $result['map'] = 'bsc/' . $name;
            }
        }

        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv',
            'image/png',
            'image/jpeg',
        ];

        foreach ((array) ($files['attachments'] ?? []) as $file) {
            if ($file === null) {
                continue;
            }

            $clientName = (string) $file->getClientName();

            /* An UNTOUCHED file input still posts an entry, with an empty name
               and UPLOAD_ERR_NO_FILE. That is "the user chose nothing", not a
               failed upload: reporting it aborted the entire save — which is
               why adding a strategic map failed while the attachments box sat
               untouched. Only a real transfer failure is reported. */
            if (! $this->uploadWasAttempted($file)) {
                continue;
            }

            /* A rejected upload must be REPORTED, never skipped. Silently
               dropping it is what made "Add document" look like it saved
               nothing: the form posted the file and the update was reported
               as successful, but the file never arrived (PHP limit, partial
               transfer) so nothing was stored and no error was shown.

               getErrorString() reports the *PHP* error code, which stays
               UPLOAD_ERR_OK when PHP itself is happy and the file simply is
               not a genuine HTTP upload. Quoting it there would produce
               "was not uploaded: the file uploaded with success", so the
               reason is only used when PHP actually recorded a failure. */
            if (! $file->isValid()) {
                $reason = $file->getError() === UPLOAD_ERR_OK
                    ? 'the file was not received by the server'
                    : $file->getErrorString();

                $errors[] = 'Attachment "' . ($clientName !== '' ? $clientName : 'file')
                    . '" was not uploaded: ' . $reason . '.';

                continue;
            }

            $sizeBytes  = (int) $file->getSize();

            /* The hard ceiling is whatever PHP accepts. Files above it never
               reach the app at all, so advertising a larger limit in the UI
               would let the user pick a file that is then dropped. */
            $phpLimitBytes = $this->phpUploadLimitBytes();

            if ($phpLimitBytes > 0 && $sizeBytes > $phpLimitBytes) {
                $errors[] = 'Attachment "' . $clientName . '" exceeds the '
                    . $this->humanFileSize($phpLimitBytes) . ' upload limit.';

                continue;
            }

            if ($file->getSizeByUnit('kb') > 10240) {
                $errors[] = 'Attachment "' . $clientName . '" exceeds the 10 MB limit.';

                continue;
            }

            /* Validate against BOTH the detected and the browser-reported type:
               some clients send application/octet-stream for perfectly valid
               Office/PDF files, which would reject them on the detected mime
               alone. */
            $mimes = array_unique(array_filter([
                (string) $file->getMimeType(),
                (string) $file->getClientMimeType(),
            ]));

            if (array_intersect($mimes, $allowedMimes) === []) {
                $errors[] = 'Attachment "' . $clientName . '" has an unsupported file type.';

                continue;
            }

            $name = $file->getRandomName();
            $file->move($directory, $name);

            $result['attachments'][] = [
                'file_name' => $clientName,
                'file_path' => 'bsc/' . $name,
                'file_size' => $sizeBytes,
                'file_type' => (string) $file->getClientMimeType(),
            ];
        }

        return $result;
    }

    /**
     * Whether the user actually chose a file for this input.
     *
     * A file input that was left alone still appears in the request with an
     * empty name and UPLOAD_ERR_NO_FILE. That is the absence of a choice, not
     * a failed upload, so it must never be reported as an error — treating it
     * as one aborts the whole save (and made the strategic map impossible to
     * replace while the attachments box was untouched).
     *
     * @param UploadedFile $file
     */
    private function uploadWasAttempted(UploadedFile $file): bool
    {
        if ($file->getError() === UPLOAD_ERR_NO_FILE) {
            return false;
        }

        return (string) $file->getClientName() !== '';
    }

    /**
     * The attachment size limit actually enforced, ready for display.
     *
     * The UI must not advertise more than PHP accepts, otherwise a user picks a
     * file the server will never receive.
     */
    public function getAttachmentLimitLabel(): string
    {
        $bytes = $this->phpUploadLimitBytes();

        return $this->humanFileSize($bytes > 0 ? min($bytes, 10 * 1024 * 1024) : 10 * 1024 * 1024);
    }

    /**
     * The largest single upload PHP will accept, in bytes.
     *
     * `upload_max_filesize` is the limit that actually rejects the transfer;
     * `post_max_size` only caps the whole request. Returns 0 when neither is
     * set, so the caller skips the check rather than blocking every file.
     */
    private function phpUploadLimitBytes(): int
    {
        $limit = 0;

        foreach (['upload_max_filesize', 'post_max_size'] as $directive) {
            $raw = trim((string) ini_get($directive));
            if ($raw === '') {
                continue;
            }

            $bytes = $this->iniSizeToBytes($raw);
            if ($bytes > $limit) {
                $limit = $bytes;
            }
        }

        return $limit;
    }

    /** Converts a php.ini shorthand size (2M, 512K, 1G) to bytes. */
    private function iniSizeToBytes(string $raw): int
    {
        $raw   = trim($raw);
        $unit  = strtoupper(substr($raw, -1));
        $value = (float) $raw;

        return (int) match ($unit) {
            'G'     => $value * 1024 * 1024 * 1024,
            'M'     => $value * 1024 * 1024,
            'K'     => $value * 1024,
            default => $value,
        };
    }

    /** @param array{map: string|null, attachments: list<array<string, mixed>>} $files */
    private function deleteStoredFiles(array $files): void
    {
        $base = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR;

        if ($files['map'] !== null && is_file($base . $files['map'])) {
            @unlink($base . $files['map']);
        }

        foreach ($files['attachments'] as $attachment) {
            $path = $base . ((string) ($attachment['file_path'] ?? ''));
            if ($path !== $base && is_file($path)) {
                @unlink($path);
            }
        }
    }

    // ═══════════════════ DELETION ═══════════════════

    /**
     * All versions belonging to the same lineage as the given hash, newest first.
     *
     * Unlike getVersionHistory() this returns the raw DB rows so both the
     * controller (for the modal) and deleteVersions() can share the query.
     *
     * @return array{found: bool, rootId: int, versions: list<array<string, mixed>>, current: array<string, mixed>|null}
     */
    public function getLineageVersions(string $hashId): array
    {
        $current = $this->findVersionByHashId($hashId);

        if ($current === null) {
            return ['found' => false, 'rootId' => 0, 'versions' => [], 'current' => null];
        }

        $rootId = $this->lineageRootId((int) $current['id']);

        $rows = Database::connect()
            ->table('bsc_versions')
            ->where('lineage_root_id', $rootId)
            ->where('deleted_at', null)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $versions = [];

        foreach ($rows as $row) {
            $versions[] = [
                'id'        => (int) $row['id'],
                'hashId'    => (string) $row['hash_id'],
                'label'     => (string) (($row['label'] ?? '') !== '' ? $row['label'] : 'v1.0'),
                'status'    => (string) $row['status'],
                'createdAt' => (string) ($row['created_at'] ?? ''),
            ];
        }

        return [
            'found'    => true,
            'rootId'   => $rootId,
            'versions' => $versions,
            'current'  => $current,
        ];
    }

    
    /**
     * Hard-deletes the selected DRAFT versions of one lineage, together with
     * every row that hangs off them. Files shared with surviving versions are
     * kept. Never returns success without having deleted anything.
     *
     * @param  string       $hashId        hash the modal was opened from
     * @param  list<string> $versionHashes ticked version hashes
     * @return array{success: bool, errors: list<string>, deletedCount: int}
     */
    public function deleteVersions(string $hashId, array $versionHashes): array
    {
        $current = $this->findVersionByHashId($hashId);

        if ($current === null) {
            return ['success' => false, 'errors' => ['That scorecard could not be found.'], 'deletedCount' => 0];
        }

        $wanted = array_values(array_unique(array_filter(
            array_map(static fn ($h): string => trim((string) $h), $versionHashes)
        )));

        if ($wanted === []) {
            $wanted = [$hashId]; // single-version modal posts nothing ticked
        }

        $rootId = $this->lineageRootId((int) $current['id']);
        $db     = Database::connect();

        // Resolve the ticked hashes — bsc_versions, NOT bsc_scorecards.
        $candidates = $db->table('bsc_versions')
            ->whereIn('hash_id', $wanted)
            ->get()
            ->getResultArray();

        // Only drafts of the SAME lineage may be deleted — a hash pasted from
        // another scorecard is filtered out here.
        $eligible = [];
        foreach ($candidates as $candidate) {
            if ((string) $candidate['status'] !== ScorecardStatus::DRAFT) {
                continue;
            }
            if ($this->lineageRootId((int) $candidate['id']) !== $rootId) {
                continue;
            }
            $eligible[] = $candidate;
        }

        if ($eligible === []) {
            return [
                'success'     => false,
                'errors'      => ['No deletable versions were selected. Only draft versions can be deleted.'],
                'deletedCount' => 0,
            ];
        }

        $db->transBegin();

        try {
            foreach ($eligible as $version) {
                $this->purgeVersion($db, (int) $version['id'], $version);
            }

            // Lineage surgery: if the root itself was deleted, survivors need a
            // new root or the scorecard vanishes from history views.
            $rootDeleted = false;
            foreach ($eligible as $version) {
                if ((int) $version['id'] === $rootId) {
                    $rootDeleted = true;
                    break;
                }
            }

            if ($rootDeleted) {
                $survivor = $db->table('bsc_versions')
                    ->select('id')
                    ->where('lineage_root_id', $rootId)
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                if ($survivor !== null) {
                    $db->table('bsc_versions')
                        ->where('lineage_root_id', $rootId)
                        ->update(['lineage_root_id' => (int) $survivor['id']]);
                }
            }

            $db->transCommit();

            return ['success' => true, 'errors' => [], 'deletedCount' => count($eligible)];
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'BSC version delete failed: {m}', ['m' => $e->getMessage()]);

            return [
                'success'      => false,
                'errors'       => ['The scorecard could not be deleted. Please try again.'],
                'deletedCount' => 0,
            ];
        }
    }

    /**
     * Removes one version row and everything that references it, then unlinks
     * files no surviving version shares anymore.
     *
     * @param array<string, mixed> $version the bsc_versions row being deleted
     */
    private function purgeVersion(\CodeIgniter\Database\ConnectionInterface $db, int $versionId, array $version): void
    {
        // Paths this version references — collected BEFORE its rows disappear.
        $attachmentPaths = array_column(
            $db->table('bsc_version_attachments')
                ->select('file_path')
                ->where('version_id', $versionId)
                ->get()
                ->getResultArray(),
            'file_path'
        );
        $mapPath = (string) ($version['strategic_map'] ?? '');

        // Child rows.
        $db->table('bsc_kpi_targets')->where('version_id', $versionId)->delete();
        $db->table('bsc_kpi_links')->where('version_id', $versionId)->delete();
        $db->table('bsc_version_attachments')->where('version_id', $versionId)->delete();
        $db->table('bsc_department_versions')->where('version_id', $versionId)->delete();

        // The version itself — query builder = HARD delete, bypassing any
        // useSoftDeletes setting on the model, so it can never resurface.
        $db->table('bsc_versions')->where('id', $versionId)->delete();

        // Cloned versions SHARE the strategic map and attachment files by path
        // (see createVersionFrom), so only unlink when nothing references them.
        foreach (array_unique(array_filter($attachmentPaths)) as $path) {
            if ($db->table('bsc_version_attachments')->where('file_path', $path)->countAllResults() === 0
                && is_file($path)
            ) {
                @unlink($path);
            }
        }

        if ($mapPath !== ''
            && $db->table('bsc_versions')->where('strategic_map', $mapPath)->countAllResults() === 0
            && is_file($mapPath)
        ) {
            @unlink($mapPath);
        }
    }
}