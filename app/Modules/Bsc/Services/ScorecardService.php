<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Constants\BscKpiLinkLevel;
use App\Modules\Bsc\Constants\ScorecardStatus;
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

    /** @return array<string, mixed> */
    public function getScorecardListData(): array
    {
        $thresholds = $this->thresholdsModel->getAllOrdered();

        if (! $this->versionsReady()) {
            return $this->emptyListData($thresholds);
        }

        $hierarchy       = $this->buildHierarchy();
        $departmentNames = [];
        foreach ($this->buildDepartmentOptions() as $department) {
            $departmentNames[(int) $department['id']] = (string) $department['name'];
        }

        $versions   = model(BscVersionsModel::class)->findNewestFirst();
        $versionIds = array_map(static fn (array $v): int => (int) $v['id'], $versions);

        $targetsByVersion = $this->loadTargetsGroupedByVersion($versionIds);

        $kpiIds = [];
        foreach ($targetsByVersion as $rows) {
            foreach ($rows as $row) {
                $kpiIds[(int) $row['kpi_id']] = true;
            }
        }
        $actuals = $this->loadActualsByKpi(array_keys($kpiIds));

        $rows = [];
        foreach ($versions as $version) {
            $rows[] = $this->buildVersionRow(
                $version,
                $hierarchy,
                $targetsByVersion[(int) $version['id']] ?? [],
                $actuals,
                $thresholds,
                $departmentNames
            );
        }

        return [
            'rows'         => $rows,
            'stats'        => $this->buildStats($rows, $thresholds),
            'gauge'        => $this->buildGauge($thresholds),
            'thresholds'   => $this->thresholdList($thresholds),
            'distribution' => $this->buildDistribution($rows, $thresholds),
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
     * Versioning: each distinct scorecard (matched by title) owns its own
     * lineage — two different scorecards are both v1.0; re-creating the same
     * title produces v2.0 linked to the previous version via parent_version_id.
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
        $validation  = $this->validateScorecardInput(
            $input,
            array_map(static fn (array $d): int => (int) $d['id'], $departments),
            $validKpiIds,
            $this->activePeriodIds()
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

        if ($validation['soft'] !== [] && $status !== ScorecardStatus::DRAFT) {
            $status = ScorecardStatus::DRAFT;
            $notice = 'Scorecard saved as draft — ' . implode(' ', $validation['soft']);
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

            $lineage       = $versions->where('title', $input['title'])->orderBy('id', 'DESC')->findAll();
            $versionNumber = count($lineage) + 1;
            $parentVersion = $lineage !== [] ? (int) $lineage[0]['id'] : null;

            $versionId = (int) $versions->insert([
                'title'             => $input['title'],
                'description'       => $input['description'] !== '' ? $input['description'] : null,
                'department_id'     => $input['departmentId'] > 0 ? $input['departmentId'] : null,
                'scope_year'        => $input['scopeYear'],
                'status'            => $status,
                'label'             => sprintf('v%d.0', $versionNumber),
                'parent_version_id' => $parentVersion,
                'strategic_map'     => $files['map'],
                'created_by'        => $input['userId'],
            ]);

            if ($versionId === 0) {
                throw new \RuntimeException('Version insert failed.');
            }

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

                    $targets->insert([
                        'version_id' => $versionId,
                        'kpi_id'     => (int) $kpiId,
                        'period_id'  => (int) $periodId,
                        'target'     => (float) $target,
                    ]);
                    $hasData = true;
                }

                foreach ((array) ($kpi['departments'] ?? []) as $allocation) {
                    $departmentId = (int) ($allocation['department_id'] ?? 0);
                    if ($departmentId === 0) {
                        continue; // untouched "Select department…" rows store nothing
                    }

                    $links->insert([
                        'version_id'      => $versionId,
                        'parent_kpi_id'   => (int) $kpiId,
                        'kpi_id'          => null,
                        'level'           => BscKpiLinkLevel::DEPARTMENT,
                        'department_id'   => $departmentId,
                        'cascaded_weight' => round((float) ($allocation['weight'] ?? 0), 2), // independent share %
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

    // ═══════════════════ PRIVATE — list metrics ═══════════════════

    private function versionsReady(): bool
    {
        return class_exists(BscVersionsModel::class)
            && Database::connect()->tableExists('bsc_versions');
    }

    /** @param list<object> $thresholds @return array<string, mixed> */
    private function emptyListData(array $thresholds): array
    {
        return [
            'rows'         => [],
            'stats'        => $this->buildStats([], $thresholds),
            'gauge'        => $this->buildGauge($thresholds),
            'thresholds'   => $this->thresholdList($thresholds),
            'distribution' => $this->buildDistribution([], $thresholds),
        ];
    }

    /**
     * @param array<string, mixed>       $version
     * @param list<array<string, mixed>> $targetRows
     * @param array<int, array<int, array<string, mixed>>> $actuals [kpiId][periodId] => row
     * @param list<object>               $thresholds
     * @param array<int, string>         $departmentNames
     *
     * @return array<string, mixed>
     */
    private function buildVersionRow(array $version, array $hierarchy, array $targetRows, array $actuals, array $thresholds, array $departmentNames): array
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
                            'color'       => $this->thresholdColorFor($achievement, $thresholds, $perspectiveColor),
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
        $threshold = $overall !== null ? $this->matchThreshold($overall, $thresholds) : null;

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
            'name'   => (string) $version['title'],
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
            'threshold'    => [
                'id'          => (int) ($threshold->id ?? 0),
                'label'       => (string) ($threshold->label ?? 'No threshold'),
                'description' => (string) ($threshold->description ?? ''),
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

    /** @param list<array<string, mixed>> $rows @param list<object> $thresholds @return array<string, mixed> */
    private function buildStats(array $rows, array $thresholds): array
    {
        $scored = array_values(array_filter($rows, static fn (array $row): bool => $row['threshold']['id'] !== 0));

        if ($scored === []) {
            $avg          = 0.0;
            $avgThreshold = ['id' => 0, 'label' => '', 'color' => '#0275d8'];
        } else {
            $avg          = round(array_sum(array_column($scored, 'overall')) / count($scored), 1);
            $matched      = $this->matchThreshold($avg, $thresholds);
            $avgThreshold = [
                'id'    => (int) ($matched->id ?? 0),
                'label' => (string) ($matched->label ?? ''),
                'color' => (string) ($matched->color ?? '#0275d8'),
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

        if ($thresholds !== []) {
            $bestEntity  = $thresholds[count($thresholds) - 1];
            $worstEntity = $thresholds[0];

            $best = [
                'id'    => (int) $bestEntity->id,
                'label' => (string) ($bestEntity->label ?: 'Best'),
                'color' => (string) ($bestEntity->color ?: '#16a34a'),
                'count' => $counts[(int) $bestEntity->id] ?? 0,
            ];
            $worst = [
                'id'    => (int) $worstEntity->id,
                'label' => (string) ($worstEntity->label ?: 'Worst'),
                'color' => (string) ($worstEntity->color ?: '#dc2626'),
                'count' => $counts[(int) $worstEntity->id] ?? 0,
            ];
        }

        return ['total' => count($rows), 'avg' => $avg, 'avgThreshold' => $avgThreshold, 'best' => $best, 'worst' => $worst];
    }

    /** @param list<object> $thresholds @return array<string, mixed> */
    private function buildGauge(array $thresholds): array
    {
        $cx     = 120.0;
        $cy     = 120.0;
        $outer  = 100.0;
        $bands  = [];
        $cursor = 0.0;

        foreach ($thresholds as $threshold) {
            $from = max(0.0, min(100.0, $threshold->min_value !== null ? (float) $threshold->min_value : 0.0));
            $to   = max(0.0, min(100.0, $threshold->max_value !== null ? (float) $threshold->max_value : 100.0));

            if ($to <= $cursor) {
                continue;
            }
            if ($from > $cursor) {
                $bands[] = ['color' => '#e3e6e8', 'path' => $this->arcPath($cursor, $from, $cx, $cy, $outer)];
            }

            $bandFrom = max($from, $cursor);
            if ($to > $bandFrom) {
                $bands[] = [
                    'color' => (string) ($threshold->color ?: '#6c757d'),
                    'path'  => $this->arcPath($bandFrom, $to, $cx, $cy, $outer),
                ];
            }
            $cursor = $to;
        }

        if ($cursor < 100.0) {
            $bands[] = ['color' => '#e3e6e8', 'path' => $this->arcPath($cursor, 100.0, $cx, $cy, $outer)];
        }

        $marks = [];
        foreach ([25, 50, 75] as $value) {
            $angle = deg2rad(180.0 - 1.8 * $value);
            $marks[] = ['x' => round($cx + 110.0 * cos($angle), 1), 'y' => round($cy - 110.0 * sin($angle), 1), 'value' => $value];
        }

        return ['cx' => $cx, 'cy' => $cy, 'scale' => ['min' => 0, 'max' => 100], 'bands' => $bands, 'marks' => $marks];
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

    /** @param list<array<string, mixed>> $rows @param list<object> $thresholds @return list<array<string, string|int>> */
    private function buildDistribution(array $rows, array $thresholds): array
    {
        $counts = [];
        foreach ($rows as $row) {
            $id = (int) $row['threshold']['id'];
            if ($id !== 0) {
                $counts[$id] = ($counts[$id] ?? 0) + 1;
            }
        }

        $list = [];
        foreach ($thresholds as $threshold) {
            $list[] = [
                'id'    => (int) $threshold->id,
                'label' => (string) ($threshold->label ?: 'Threshold'),
                'range' => $this->thresholdRangeLabel($threshold),
                'color' => (string) ($threshold->color ?: '#6c757d'),
                'count' => $counts[(int) $threshold->id] ?? 0,
            ];
        }

        return $list;
    }

    /** @param list<object> $thresholds @return list<array<string, string|int>> */
    private function thresholdList(array $thresholds): array
    {
        $list = [];
        foreach ($thresholds as $threshold) {
            $list[] = [
                'id'    => (int) $threshold->id,
                'label' => (string) ($threshold->label ?: 'Threshold'),
                'color' => (string) ($threshold->color ?: '#6c757d'),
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

    private function matchThreshold(float $value, array $thresholds): ?object
    {
        foreach ($thresholds as $threshold) {
            $from = $threshold->min_value !== null ? (float) $threshold->min_value : -INF;
            $to   = $threshold->max_value !== null ? (float) $threshold->max_value : INF;

            if ($value >= $from && $value <= $to) {
                return $threshold;
            }
        }

        return null;
    }

    private function thresholdColorFor(float $value, array $thresholds, string $fallback): string
    {
        $threshold = $this->matchThreshold($value, $thresholds);

        return $threshold !== null ? (string) ($threshold->color ?: $fallback) : $fallback;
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

    /** @return list<array<string, int|string>> */
    private function buildDepartmentOptions(): array
    {
        $departments = [];

        if (class_exists('\App\Modules\Departments\Models\DepartmentsModel')) {
            try {
                $model = new \App\Modules\Departments\Models\DepartmentsModel();
                $rows  = $model->select('id, title')->orderBy('title', 'ASC')->findAll();

                foreach ($rows as $row) {
                    $departments[] = [
                        'id'   => (int) (is_object($row) ? $row->id : $row['id']),
                        'name' => (string) (is_object($row) ? ($row->title ?? $row->name) : ($row['title'] ?? $row['name'])),
                    ];
                }
            } catch (Throwable $e) {
                log_message('debug', 'BSC departments lookup failed: {m}', ['m' => $e->getMessage()]);
            }
        }

        return $departments;
    }

    // ═══════════════════ PRIVATE — validation & files ═══════════════════

    /**
     * Hard errors block the save entirely (title/status/year).
     * Soft errors (incomplete allocations, malformed targets) only block
     * publishing — the service downgrades those submissions to drafts so
     * the user's data is preserved.
     *
     * Department shares are independent per KPI and are deliberately NOT
     * validated against a 100% total — ICT 20% + General Management 50%
     * is a perfectly valid allocation.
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

                if ($departmentId === 0
                    || ($validDepartmentIds !== [] && ! in_array($departmentId, $validDepartmentIds, true))
                    || isset($seen[$departmentId])) {
                    $invalidDepts++;

                    continue;
                }
                $seen[$departmentId] = true;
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
        if ($map !== null && $map->isValid()) {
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
            if ($file === null || ! $file->isValid()) {
                continue;
            }

            $clientName = (string) $file->getClientName();
            $sizeBytes  = (int) $file->getSize();

            if ($file->getSizeByUnit('kb') > 10240) {
                $errors[] = 'Attachment "' . $clientName . '" exceeds the 10 MB limit.';

                continue;
            }
            if (! in_array($file->getMimeType(), $allowedMimes, true)) {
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
}