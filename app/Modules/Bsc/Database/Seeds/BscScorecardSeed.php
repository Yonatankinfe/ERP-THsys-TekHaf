<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Seeds;

use App\Modules\Bsc\Constants\BscKpiActualSource;
use App\Modules\Bsc\Constants\BscKpiLinkLevel;
use App\Modules\Bsc\Constants\ScorecardStatus;
use App\Modules\Bsc\Models\BscKpiActualsModel;
use App\Modules\Bsc\Models\BscKpiLinksModel;
use App\Modules\Bsc\Models\BscKpisModel;
use App\Modules\Bsc\Models\BscKpiTargetsModel;
use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Models\BscPerspectivesModel;
use App\Modules\Bsc\Models\BscThresholdsModel;
use App\Modules\Bsc\Models\BscUnitsModel;
use App\Modules\Bsc\Models\BscVersionsModel;
use CodeIgniter\Database\Seeder;

/**
 * Seeds BSC settings only where empty (your live data is preserved) and demo
 * baselines with targets, actuals and department cascade links so the list
 * page shows varied, traceable performance.
 */
class BscScorecardSeed extends Seeder
{
    /** Base quarterly targets per KPI code (fresh installs; fallback 100). */
    private const CODE_TARGETS = [
        'F1-1'  => [3.0, 3.0, 3.1, 3.2],
        'F1-2'  => [0.80, 0.80, 0.82, 0.85],
        'F2-1'  => [12.0, 13.0, 14.0, 15.0],
        'C1-1'  => [78.0, 80.0, 82.0, 84.0],
        'C1-2'  => [6.0, 5.5, 5.0, 4.5],
        'C2-1'  => [11.0, 11.5, 12.0, 12.5],
        'IB1-1' => [70.0, 74.0, 78.0, 82.0],
        'IB1-2' => [60.0, 65.0, 70.0, 75.0],
        'IB2-1' => [4.0, 3.8, 3.6, 3.4],
        'L1-1'  => [10.0, 12.0, 14.0, 16.0],
        'L1-2'  => [55.0, 65.0, 75.0, 85.0],
    ];

    public function run(): void
    {
        $this->seedModuleConfig();
        $this->seedUnits();
        $this->seedThresholds();
        $this->seedPeriods();
        $this->seedHierarchy();
        $this->seedVersions();
    }

    private function tableIsEmpty(string $table): bool
    {
        if (! $this->db->tableExists($table)) {
            return false;
        }

        $builder = $this->db->table($table)->select('id');

        if ($this->db->fieldExists('deleted_at', $table)) {
            $builder->where('deleted_at', null);
        }

        return $builder->countAllResults() === 0;
    }

    private function firstTableIds(string $table, int $count): array
    {
        if (! $this->db->tableExists($table)) {
            return [];
        }

        $rows = $this->db->table($table)->select('id')->orderBy('id', 'ASC')->limit($count)->get()->getResultArray();

        return array_map(static fn (array $r): int => (int) $r['id'], $rows);
    }

    private function seedModuleConfig(): void
    {
        if (! $this->tableIsEmpty('bsc_settings')) {
            return;
        }

        $this->db->table('bsc_settings')->insert([
            'entry_deadline_days'       => 14,
            'require_commentary_below'  => 60.00,
            'auto_lock_after_approval'  => 1,
            'is_locked'                 => 0,
            'created_at'                => date('Y-m-d H:i:s'),
            'updated_at'                => date('Y-m-d H:i:s'),
        ]);
    }

    private function seedUnits(): void
    {
        if (! $this->tableIsEmpty('bsc_units')) {
            return;
        }

        $units = model(BscUnitsModel::class);
        $rows  = [
            ['Percent', '%'], ['Ratio', 'ratio'], ['Count', 'count'],
            ['Birr', 'birr'], ['Points', 'pts'], ['Days', 'days'], ['Hours', 'hrs'],
        ];

        foreach ($rows as $index => [$name, $symbol]) {
            $units->insert(['name' => $name, 'symbol' => $symbol, 'sort_order' => $index, 'is_active' => 1]);
        }
    }

    private function seedThresholds(): void
    {
        if (! $this->tableIsEmpty('bsc_thresholds')) {
            return;
        }

        // Matches your live 5-level scale: Black <60 Poor … Dark Green >100 Excellent.
        $thresholds = model(BscThresholdsModel::class);
        $rows = [
            ['Poor',        '<',  null, 60.0,  '#1a1a1a', 0, 'Below 60 — requires immediate attention.'],
            ['Satisfactory', '>=', 60.0, 75.0, '#dc2626', 1, 'Between 60 and 75 — improving.'],
            ['Good',        '>=', 75.0, 90.0,  '#f59e0b', 2, 'Between 75 and 90 — on track.'],
            ['Very Good',   '>=', 90.0, 100.0, '#65a30d', 3, 'Between 90 and 100 — strong.'],
            ['Excellent',   '>',  100.0, null, '#166534', 4, 'Above 100 — exceeds expectations.'],
        ];

        foreach ($rows as [$label, $operator, $min, $max, $color, $sort, $description]) {
            $thresholds->insert([
                'label'       => $label,
                'operator'    => $operator,
                'min_value'   => $min,
                'max_value'   => $max,
                'color'       => $color,
                'description' => $description,
                'sort_order'  => $sort,
            ]);
        }
    }

    private function seedPeriods(): void
    {
        if (! $this->tableIsEmpty('bsc_periods')) {
            return;
        }

        $periods = model(BscPeriodsModel::class);
        $rows = [
            ['Q1', 2025, '2025-01-01', '2025-03-31', 0],
            ['Q2', 2025, '2025-04-01', '2025-06-30', 1],
            ['Q3', 2025, '2025-07-01', '2025-09-30', 2],
            ['Q4', 2025, '2025-10-01', '2025-12-31', 3],
            ['Q1', 2026, '2026-01-01', '2026-03-31', 0],
            ['Q2', 2026, '2026-04-01', '2026-06-30', 1],
        ];

        foreach ($rows as [$name, $year, $start, $end, $sort]) {
            $periods->insert([
                'name'       => $name,
                'year'       => $year,
                'start_date' => $start,
                'end_date'   => $end,
                'sort_order' => $sort,
                'is_active'  => 1,
            ]);
        }
    }

    private function seedHierarchy(): void
    {
        $perspectives = model(BscPerspectivesModel::class);
        $objectives   = model(BscObjectivesModel::class);
        $kpis         = model(BscKpisModel::class);

        $perspectiveIdByCode = [];
        $objectiveIdByCode   = [];

        if ($this->tableIsEmpty('bsc_perspectives')) {
            // Your live weights: 4 perspectives × 25%.
            $rows = [
                ['F',  'ፋይናንስ (Finance)',           'trending-up',    '#0b57d0', 25.0],
                ['C',  'ደንበኛ (Customer)',           'users',          '#6750a4', 25.0],
                ['IB', 'የውስጥ ንግድ (Internal Business)', 'settings',    '#c26400', 25.0],
                ['L',  'ትምህርትና እድገት (Learning & Growth)', 'graduation-cap', '#146c2e', 25.0],
            ];

            foreach ($rows as $index => [$code, $name, $icon, $color, $weight]) {
                $perspectiveIdByCode[$code] = (int) $perspectives->insert([
                    'code' => $code, 'name' => $name, 'icon' => $icon, 'color' => $color,
                    'weight' => $weight, 'sort_order' => $index, 'is_active' => 1,
                ]);
            }
        } else {
            foreach ($perspectives->findAll() as $perspective) {
                $perspectiveIdByCode[(string) $perspective->code] = (int) $perspective->id;
            }
        }

        if ($this->tableIsEmpty('bsc_objectives')) {
            // Objectives sum to their perspective weight (25 each).
            $rows = [
                ['F',  'F1',  'የሀብት አጠቃቀምን ማሳደግ', 5.0,  'Expand resource utilisation.'],
                ['F',  'F2',  'ገቢን ማሳደግ', 20.0, 'Grow sustainable revenue.'],
                ['C',  'C1',  'የደንበኛ እርካታን ማሳደግ', 15.0, 'Delight customers at every touchpoint.'],
                ['C',  'C2',  'የገበያ ድርሻን ማሳደግ', 10.0, 'Expand market share.'],
                ['IB', 'IB1', 'ተሳትፎን ማሳደግ', 15.0, 'Grow workforce participation.'],
                ['IB', 'IB2', 'ጥራትን ማረጋገጥ', 10.0, 'Zero-defect quality.'],
                ['L',  'L1',  'ክህሎትን ማጎልበት', 25.0, 'Build capability.'],
            ];

            $sortsWithin = [];
            foreach ($rows as [$perspectiveCode, $code, $name, $weight, $description]) {
                $sortsWithin[$perspectiveCode] = ($sortsWithin[$perspectiveCode] ?? -1) + 1;
                $objectiveIdByCode[$code] = (int) $objectives->insert([
                    'perspective_id' => $perspectiveIdByCode[$perspectiveCode] ?? null,
                    'code' => $code, 'name' => $name, 'weight' => $weight,
                    'description' => $description, 'sort_order' => $sortsWithin[$perspectiveCode], 'is_active' => 1,
                ]);
            }
        } else {
            foreach ($objectives->findAll() as $objective) {
                $objectiveIdByCode[(string) $objective->code] = (int) $objective->id;
            }
        }

        if ($this->tableIsEmpty('bsc_kpis')) {
            // KPIs sum to their objective weight (doc: 3 + 2 = 5 under F1).
            $rows = [
                ['F1',  'F1-1',  'የምርታማነት ሬሾ', 3.0,  'higher_better', '%',     'monthly'],
                ['F1',  'F1-2',  'የንብረት አጠቃቀም ሬሾ', 2.0,  'higher_better', 'ratio', 'monthly'],
                ['F2',  'F2-1',  'የገቢ እድገት', 20.0, 'higher_better', '%',     'quarterly'],
                ['C1',  'C1-1',  'የደንበኛ እርካታ', 10.0, 'higher_better', '%',    'quarterly'],
                ['C1',  'C1-2',  'የቅሬታ ሬሾ', 5.0,  'lower_better',  '%',      'monthly'],
                ['C2',  'C2-1',  'የገበያ ድርሻ', 10.0, 'higher_better', '%',     'quarterly'],
                ['IB1', 'IB1-1', 'የሰራተኞች ተሳትፎ', 8.0, 'higher_better', '%',   'quarterly'],
                ['IB1', 'IB1-2', 'የስልጠና ሽፋን', 7.0,  'higher_better', '%',    'quarterly'],
                ['IB2', 'IB2-1', 'የጥራት አለመመሳሰል ሬሾ', 10.0, 'lower_better', '%', 'monthly'],
                ['L1',  'L1-1',  'የሰልጠና ሰዓታት', 15.0, 'higher_better', 'hrs',  'quarterly'],
                ['L1',  'L1-2',  'የዲጂታል ክህሎት ሽፋን', 10.0, 'higher_better', '%', 'quarterly'],
            ];

            $sortsWithin = [];
            foreach ($rows as [$objectiveCode, $code, $name, $weight, $polarity, $unit, $frequency]) {
                $sortsWithin[$objectiveCode] = ($sortsWithin[$objectiveCode] ?? -1) + 1;
                $kpis->insert([
                    'objective_id' => $objectiveIdByCode[$objectiveCode] ?? null,
                    'code' => $code, 'name' => $name, 'weight' => $weight,
                    'polarity' => $polarity, 'unit' => $unit, 'frequency' => $frequency,
                    'sort_order' => $sortsWithin[$objectiveCode], 'is_active' => 1,
                ]);
            }
        }
    }

    private function seedVersions(): void
    {
        if (! $this->tableIsEmpty('bsc_versions')) {
            return;
        }

        $userId = $this->firstTableIds('users', 1)[0] ?? null;
        [$deptA, $deptB] = array_pad($this->firstTableIds('departments', 2), 2, 0);

        $allKpis = [];
        foreach (model(BscKpisModel::class)->where('is_active', 1)->findAll() as $kpi) {
            $allKpis[(int) $kpi->id] = $kpi;
        }

        $periodsByYear = [];
        foreach (model(BscPeriodsModel::class)->getAllOrdered() as $period) {
            if ((int) ($period->is_active ?? 1) === 1) {
                $periodsByYear[(int) $period->year][] = $period;
            }
        }
        ksort($periodsByYear);

        $versions  = model(BscVersionsModel::class);
        $targets   = model(BscKpiTargetsModel::class);
        $actuals   = model(BscKpiActualsModel::class);
        $links     = model(BscKpiLinksModel::class);

        // targetFactor shapes each baseline's difficulty; yearActualFactor
        // sets how much was actually delivered that year.
        $definitions = [
            ['FY 2025 Corporate Scorecard',  'Corporate balanced scorecard for FY 2025, aligned to the five-year strategic plan.', 2025, 0.95, 0.92],
            ['FY 2025 Operations Scorecard', 'Operations and supply-chain scorecard for FY 2025.', 2025, 1.18, 0.92],
            ['FY 2026 Commercial Scorecard', 'Sales and marketing scorecard for the first half of FY 2026.', 2026, 1.00, 0.55],
        ];

        $actualsSeeded = [];

        foreach ($definitions as [$title, $description, $year, $targetFactor, $actualFactor]) {
            $periods = $periodsByYear[$year] ?? [];
            if ($periods === [] || $allKpis === []) {
                continue;
            }

            $versionId = (int) $versions->insert([
                'title'         => $title,
                'description'   => $description,
                'department_id' => $deptA > 0 ? $deptA : null,
                'scope_year'    => $year,
                'label'         => 'v1.0',
                'status'        => ScorecardStatus::PUBLISHED,
                'created_by'    => $userId,
            ]);

            foreach ($allKpis as $kpiId => $kpi) {
                foreach ($periods as $index => $period) {
                    $base = self::CODE_TARGETS[(string) $kpi->code][$index] ?? 100.0;

                    $targets->insert([
                        'version_id' => $versionId,
                        'kpi_id'     => $kpiId,
                        'period_id'  => (int) $period->id,
                        'target'     => round($base * $targetFactor, 2),
                    ]);

                    // Actuals are global per KPI per period (doc Phase 5).
                    $key = $kpiId . '-' . (int) $period->id;
                    if (! isset($actualsSeeded[$key])) {
                        $actual = $kpi->polarity === 'lower_better'
                            ? $base / $actualFactor
                            : $base * $actualFactor;

                        $actuals->insert([
                            'kpi_id'     => $kpiId,
                            'period_id'  => (int) $period->id,
                            'actual'     => round($actual, 2),
                            'source'     => BscKpiActualSource::MANUAL,
                            'status'     => 'approved',
                            'entered_by' => $userId,
                        ]);
                        $actualsSeeded[$key] = true;
                    }
                }

                // Demo cascade: split the first three KPIs across two departments.
                if ($deptA > 0 && $kpiId % 4 === 1) {
                    $weight = (float) $kpi->weight;

                    $links->insert([
                        'version_id'      => $versionId,
                        'parent_kpi_id'   => $kpiId,
                        'kpi_id'          => null,
                        'level'           => BscKpiLinkLevel::DEPARTMENT,
                        'department_id'   => $deptA,
                        'cascaded_weight' => round($weight * 0.6, 3),
                    ]);

                    if ($deptB > 0) {
                        $links->insert([
                            'version_id'      => $versionId,
                            'parent_kpi_id'   => $kpiId,
                            'kpi_id'          => null,
                            'level'           => BscKpiLinkLevel::DEPARTMENT,
                            'department_id'   => $deptB,
                            'cascaded_weight' => round($weight * 0.4, 3),
                        ]);
                    }
                }
            }
        }
    }
}