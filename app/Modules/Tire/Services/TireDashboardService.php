<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use DateInterval;
use DateTimeImmutable;

/** Read-only dashboard aggregates built from the existing tire workflows. */
final class TireDashboardService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /** @param array<string, mixed> $input @return array<string, mixed> */
    public function dashboard(array $input): array
    {
        $filters = $this->normalizeFilters($input);
        $statusOptions = $this->lifecycleStatuses();
        if (! in_array($filters['status'], $statusOptions, true)) {
            $filters['status'] = '';
        }
        $conditionOptions = $this->conditionStatuses();
        if (! in_array($filters['condition'], $conditionOptions, true)) {
            $filters['condition'] = '';
        }

        return [
            'filters' => $filters,
            'filterOptions' => [
                'vehicles' => $this->vehicleOptions(),
                'brands' => $this->brandOptions(),
                'statuses' => $statusOptions,
                'conditions' => $conditionOptions,
                'years' => range((int) date('Y'), (int) date('Y') - 4),
            ],
            'stats' => $this->summary($filters),
            'statusBreakdown' => $this->statusBreakdown($filters),
            'conditionBreakdown' => $this->conditionBreakdown($filters),
            'brandInsights' => $this->brandInsights($filters),
            'requestPipeline' => $this->requestPipeline($filters),
            'inspectionRisk' => $this->inspectionRisk($filters),
            'trend' => $this->activityTrend($filters),
            'heatmap' => $this->checkHeatmap($filters),
            'leaders' => [],
            'ledger' => [],
        ];
    }

    /** @param array<string, mixed> $input @return array{chart:string,filters:array<string,string>,data:array<string,mixed>} */
    public function chartData(string $chart, array $input): array
    {
        $filters = $this->normalizeFilters($input);
        $today = new DateTimeImmutable('today');
        $from = $this->validDate((string) ($input['date_from'] ?? '')) ?? $today->setDate((int) $today->format('Y'), 1, 1);
        $to = $this->validDate((string) ($input['date_to'] ?? '')) ?? $today;
        if ($to > $today) {
            $to = $today;
        }
        if ($from > $today) {
            $from = $today;
        }
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }
        $filters['date_from'] = $from->format('Y-m-d');
        $filters['date_to'] = $to->format('Y-m-d');

        if (! in_array($filters['status'], $this->lifecycleStatuses(), true)) {
            $filters['status'] = '';
        }
        if (! in_array($filters['condition'], $this->conditionStatuses(), true)) {
            $filters['condition'] = '';
        }

        $chartData = match ($chart) {
            'service', 'monthly' => ['trend' => $this->activityTrend($filters)],
            'lifecycle' => ['statusBreakdown' => $this->statusBreakdown($filters, true)],
            'condition' => ['conditionBreakdown' => $this->conditionBreakdown($filters, true)],
            'pipeline' => ['requestPipeline' => $this->requestPipeline($filters)],
            'brand' => ['brandInsights' => $this->brandInsights($filters, true)],
            'inspection' => ['inspectionRisk' => $this->inspectionRisk($filters)],
            default => [],
        };

        return [
            'chart' => $chart,
            'filters' => ['date_from' => $filters['date_from'], 'date_to' => $filters['date_to']],
            'data' => $chartData,
        ];
    }

    /** @param array<string, mixed> $input @return array{items:list<array<string,mixed>>,total:int,page:int,perPage:int,hasMore:bool} */
    public function leaderPage(array $input): array
    {
        $filters = $this->normalizeFilters($input);
        if (! in_array($filters['status'], $this->lifecycleStatuses(), true)) {
            $filters['status'] = '';
        }
        if (! in_array($filters['condition'], $this->conditionStatuses(), true)) {
            $filters['condition'] = '';
        }
        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = min(100, max(10, (int) ($input['per_page'] ?? 25)));
        $search = mb_substr(trim((string) ($input['leaders_search'] ?? '')), 0, 100);
        $status = strtoupper(trim((string) ($input['leaders_status'] ?? '')));
        $condition = strtoupper(trim((string) ($input['leaders_condition'] ?? '')));
        $brandId = max(0, (int) ($input['leaders_brand_id'] ?? 0));
        $vehicleId = max(0, (int) ($input['leaders_vehicle_id'] ?? 0));

        if (! in_array($status, $this->lifecycleStatuses(), true)) {
            $status = '';
        }
        if (! in_array($condition, $this->conditionStatuses(), true)) {
            $condition = '';
        }
        if (! $this->db->tableExists('tires')) {
            return ['items' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'hasMore' => false];
        }

        $builder = $this->tireBuilder($filters, false)
            ->select('t.id, t.hash_id AS tire_hash, t.serial_no, t.lifecycle_status, t.condition_status, t.total_life_km, t.latest_tread_depth, b.brand_name, v.plate_number, s.tire_size, s.ply_rating', false)
            ->join('tire_specifications s', 's.id = t.tire_type_id', 'left');
        if ($status !== '') {
            $builder->where('t.lifecycle_status', $status);
        }
        if ($condition !== '') {
            $builder->where('t.condition_status', $condition);
        }
        if ($brandId > 0) {
            $builder->where('t.tire_brand_id', $brandId);
        }
        if ($vehicleId > 0) {
            $builder->where('t.current_vehicle_id', $vehicleId);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.serial_no', $search)->orLike('b.brand_name', $search)
                ->orLike('v.plate_number', $search)->orLike('s.tire_size', $search)
                ->orLike('s.ply_rating', $search)
                ->groupEnd();
        }

        $total = (int) (clone $builder)->countAllResults();
        $items = $builder->orderBy('t.total_life_km', 'DESC')->orderBy('t.serial_no', 'ASC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'hasMore' => ($page * $perPage) < $total,
        ];
    }

    /** @param array<string, mixed> $input @return array{items:list<array<string,mixed>>,actions:list<string>,total:int,page:int,perPage:int,hasMore:bool,source:string} */
    public function ledgerPage(array $input): array
    {
        $filters = $this->normalizeFilters($input);
        $page = max(1, (int) ($input['page'] ?? 1));
        $perPage = min(100, max(10, (int) ($input['per_page'] ?? 30)));
        $search = mb_substr(trim((string) ($input['ledger_search'] ?? '')), 0, 100);
        if ($search === '') {
            $search = $filters['search'];
        }
        $action = mb_substr(trim((string) ($input['ledger_action'] ?? '')), 0, 60);
        $source = strtolower(trim((string) ($input['ledger_source'] ?? 'all')));
        if (! in_array($source, ['all', 'master', 'assignment', 'daily_check', 'inspection', 'request'], true)) {
            $source = 'all';
        }
        $category = strtolower(trim((string) ($input['ledger_category'] ?? 'all')));
        if (! in_array($category, ['all', 'status', 'condition', 'location', 'vehicle', 'comment', 'update'], true)) {
            $category = 'all';
        }
        if ($source !== 'master') {
            $category = 'all';
        }
        $builder = $this->activityLedgerBuilder($filters, $search, $action, $category, $source);
        if ($builder === null) {
            return ['items' => [], 'actions' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'hasMore' => false, 'source' => $source];
        }

        $compiledEvents = $builder->getCompiledSelect(false);
        $countRow = $this->db->query('SELECT COUNT(*) AS total FROM (' . $compiledEvents . ') ledger_events')->getRowArray() ?? [];
        $total = (int) ($countRow['total'] ?? 0);
        $items = $builder->orderBy('ledger_events.event_at', 'DESC')->orderBy('ledger_events.source', 'ASC')->orderBy('ledger_events.id', 'DESC')
            ->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $items = $this->normalizeAuditLedgerItems($items);
        $actions = $this->activityLedgerActions($source, $category);

        return [
            'items' => $items,
            'actions' => $actions,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'hasMore' => ($page * $perPage) < $total,
            'source' => $source,
        ];
    }

    /** @param array<string, mixed> $input @return array{date:string,checks:list<array<string,mixed>>,requests:list<array<string,mixed>>,inspections:list<array<string,mixed>>} */
    public function calendarDayDetails(string $day, array $input): array
    {
        $date = $this->validDate(trim($day));
        if ($date === null || $date->format('Y-m-d') !== trim($day)) {
            return ['date' => trim($day), 'checks' => [], 'requests' => [], 'inspections' => []];
        }

        $filters = $this->normalizeFilters($input);
        $search = $filters['search'];
        $vehicleId = (int) $filters['vehicle_id'];
        $checks = [];

        if ($this->db->tableExists('tire_daily_checks')) {
            $builder = $this->db->table('tire_daily_checks c')
                ->select('c.id, c.hash_id, c.check_number, c.check_date, c.checked_at, c.overall_status, c.status, c.positions_checked, c.flagged_count, c.safety_fail_count, c.odometer, c.location, v.plate_number, COALESCE(NULLIF(TRIM(CONCAT_WS(\' \', u.first_name, u.last_name)), \'\'), e.employee_number, CONCAT(\'Employee #\', e.id)) AS driver_name', false)
                ->join('vehicles v', 'v.id = c.vehicle_id', 'left')
                ->join('employees e', 'e.id = c.driver_employee_id', 'left')
                ->join('users u', 'u.id = COALESCE(c.driver_user_id, e.user_id)', 'left')
                ->where('c.deleted_at', null)
                ->where('c.check_date', $date->format('Y-m-d'));

            if ($vehicleId > 0) {
                $builder->where('c.vehicle_id', $vehicleId);
            }
            if ($search !== '') {
                $builder->groupStart()->like('c.check_number', $search)->orLike('v.plate_number', $search)
                    ->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('e.employee_number', $search)->groupEnd();
            }
            $checks = $builder->orderBy('c.checked_at', 'DESC')->orderBy('c.id', 'DESC')->limit(100)->get()->getResultArray();

            $checkIds = array_map(static fn (array $row): int => (int) $row['id'], $checks);
            if ($checkIds !== [] && $this->db->tableExists('tire_daily_check_items')) {
                $items = $this->db->table('tire_daily_check_items i')
                    ->select('i.daily_check_id, COALESCE(NULLIF(i.serial_no, \'\'), t.serial_no) AS serial_no, p.position_code, i.flag_status, i.flag_reason, i.request_needed, i.tread_depth_mm, i.pressure_bar', false)
                    ->join('tire_positions p', 'p.id = i.position_id', 'left')
                    ->join('tires t', 't.id = i.tire_id', 'left')
                    ->whereIn('i.daily_check_id', $checkIds)
                    ->groupStart()->where('i.flag_status !=', 'OK')->orWhere('i.request_needed', 1)->groupEnd()
                    ->orderBy('i.daily_check_id', 'ASC')->orderBy('p.position_code', 'ASC')->get()->getResultArray();
                $flagsByCheck = [];
                foreach ($items as $item) {
                    $flagsByCheck[(int) $item['daily_check_id']][] = $item;
                }
                foreach ($checks as &$check) {
                    $check['flagged_items'] = $flagsByCheck[(int) $check['id']] ?? [];
                }
                unset($check);
            } else {
                foreach ($checks as &$check) {
                    $check['flagged_items'] = [];
                }
                unset($check);
            }
        }

        $requests = [];
        if ($this->db->tableExists('tire_requests')) {
            $builder = $this->db->table('tire_requests r')
                ->select('r.hash_id, r.request_number, r.request_date, r.request_type, r.priority, r.status, r.reason, r.flag_status, v.plate_number, p.position_code, t.serial_no', false)
                ->join('vehicles v', 'v.id = r.vehicle_id', 'left')
                ->join('tire_positions p', 'p.id = r.position_id', 'left')
                ->join('tires t', 't.id = r.tire_id', 'left')
                ->where('r.deleted_at', null)
                ->where('r.request_date', $date->format('Y-m-d'));
            if ($vehicleId > 0) {
                $builder->where('r.vehicle_id', $vehicleId);
            }
            if ($search !== '') {
                $builder->groupStart()->like('r.request_number', $search)->orLike('v.plate_number', $search)->orLike('t.serial_no', $search)->groupEnd();
            }
            $requests = $builder->orderBy('r.id', 'DESC')->limit(100)->get()->getResultArray();
        }

        $inspections = [];
        if ($this->db->tableExists('tire_inspections')) {
            $builder = $this->db->table('tire_inspections i')
                ->select('i.hash_id, i.inspection_number, i.inspection_date, i.status, i.safety_fail, i.severity, i.snapshot_serial_no, i.tread_depth_mm, i.pressure_bar, v.plate_number, p.position_code', false)
                ->join('vehicles v', 'v.id = i.vehicle_id', 'left')
                ->join('tire_positions p', 'p.id = i.position_id', 'left')
                ->where('i.deleted_at', null)
                ->where('i.inspection_date', $date->format('Y-m-d'));
            if ($vehicleId > 0) {
                $builder->where('i.vehicle_id', $vehicleId);
            }
            if ($search !== '') {
                $builder->groupStart()->like('i.inspection_number', $search)->orLike('i.snapshot_serial_no', $search)->orLike('v.plate_number', $search)->groupEnd();
            }
            $inspections = $builder->orderBy('i.inspected_at', 'DESC')->orderBy('i.id', 'DESC')->limit(100)->get()->getResultArray();
        }

        return ['date' => $date->format('Y-m-d'), 'checks' => $checks, 'requests' => $requests, 'inspections' => $inspections];
    }

    /** @param array<string, mixed> $input @return array{date_from:string,date_to:string,calendar_year:int,vehicle_id:int,brand_id:int,status:string,condition:string,search:string} */
    private function normalizeFilters(array $input): array
    {
        $today = new DateTimeImmutable('today');
        $from = $this->validDate((string) ($input['date_from'] ?? '')) ?? $today->setDate((int) $today->format('Y'), 1, 1);
        $to = $this->validDate((string) ($input['date_to'] ?? '')) ?? $today;
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        // Keep chart and ledger queries bounded even when a user enters a very old date.
        if ($from->diff($to)->days > 365) {
            $from = $to->sub(new DateInterval('P365D'));
        }

        $year = (int) ($input['calendar_year'] ?? $today->format('Y'));
        $year = $year >= 2000 && $year <= (int) $today->format('Y') ? $year : (int) $today->format('Y');

        return [
            'date_from' => $from->format('Y-m-d'),
            'date_to' => $to->format('Y-m-d'),
            'calendar_year' => $year,
            'vehicle_id' => max(0, (int) ($input['vehicle_id'] ?? 0)),
            'brand_id' => max(0, (int) ($input['brand_id'] ?? 0)),
            'status' => strtoupper(trim((string) ($input['status'] ?? ''))),
            'condition' => strtoupper(trim((string) ($input['condition'] ?? ''))),
            'search' => mb_substr(trim((string) ($input['search'] ?? '')), 0, 80),
        ];
    }

    private function validDate(string $value): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
            return null;
        }

        return $date;
    }

    /** @return list<string> */
    private function lifecycleStatuses(): array
    {
        if (! $this->db->tableExists('tires') || ! $this->db->fieldExists('lifecycle_status', 'tires')) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (array $row): string => (string) ($row['lifecycle_status'] ?? ''),
            $this->db->table('tires')->distinct()->select('lifecycle_status')->where('deleted_at', null)->orderBy('lifecycle_status')->get()->getResultArray()
        )));
    }

    /** @return list<string> */
    private function conditionStatuses(): array
    {
        if (! $this->db->tableExists('tires') || ! $this->db->fieldExists('condition_status', 'tires')) {
            return [];
        }

        return array_values(array_filter(array_map(
            static fn (array $row): string => (string) ($row['condition_status'] ?? ''),
            $this->db->table('tires')->distinct()->select('condition_status')->where('deleted_at', null)->orderBy('condition_status')->get()->getResultArray()
        )));
    }

    /** @return list<array<string, mixed>> */
    private function vehicleOptions(): array
    {
        if (! $this->db->tableExists('vehicles')) {
            return [];
        }

        return $this->db->table('vehicles')->select('id, plate_number, vehicle_type')
            ->where('deleted_at', null)->where('status', 'active')->orderBy('plate_number')->get()->getResultArray();
    }

    /** @return list<array<string, mixed>> */
    private function brandOptions(): array
    {
        if (! $this->db->tableExists('tire_brands')) {
            return [];
        }

        return $this->db->table('tire_brands')->select('id, brand_name')->where('deleted_at', null)
            ->where('is_active', 1)->orderBy('brand_name')->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return array<string, int> */
    private function summary(array $filters): array
    {
        if (! $this->db->tableExists('tires')) {
            return ['tires' => 0, 'mounted' => 0, 'available' => 0, 'under_repair' => 0, 'checks' => 0, 'safety_fails' => 0, 'open_requests' => 0];
        }

        $counts = $this->tireBuilder($filters, false)
            ->select("COUNT(*) AS total, SUM(CASE WHEN t.current_assignment_id IS NOT NULL THEN 1 ELSE 0 END) AS mounted, SUM(CASE WHEN t.lifecycle_status IN ('AVAILABLE', 'IN_STOCK', 'USABLE_STORE') THEN 1 ELSE 0 END) AS available, SUM(CASE WHEN t.lifecycle_status = 'UNDER_REPAIR' THEN 1 ELSE 0 END) AS under_repair", false)
            ->get()->getRowArray() ?? [];

        return [
            'tires' => (int) ($counts['total'] ?? 0),
            'mounted' => (int) ($counts['mounted'] ?? 0),
            'available' => (int) ($counts['available'] ?? 0),
            'under_repair' => (int) ($counts['under_repair'] ?? 0),
            'checks' => $this->rangeCount('tire_daily_checks', 'check_date', $filters),
            'safety_fails' => $this->rangeSum('tire_daily_checks', 'check_date', 'safety_fail_count', $filters),
            'open_requests' => $this->openRequestCount($filters),
        ];
    }

    /** @param array<string, mixed> $filters */
    private function rangeSum(string $table, string $dateColumn, string $sumColumn, array $filters): int
    {
        if (! $this->db->tableExists($table) || ! $this->db->fieldExists($dateColumn, $table) || ! $this->db->fieldExists($sumColumn, $table)) {
            return 0;
        }

        $builder = $this->db->table($table)->selectSum($sumColumn, 'total')
            ->where('deleted_at', null)->where($dateColumn . ' >=', $filters['date_from'])->where($dateColumn . ' <=', $filters['date_to']);
        if ((int) $filters['vehicle_id'] > 0 && $this->db->fieldExists('vehicle_id', $table)) {
            $builder->where('vehicle_id', (int) $filters['vehicle_id']);
        }

        return (int) (($builder->get()->getRowArray()['total'] ?? 0));
    }

    /** @param array<string, mixed> $filters */
    private function rangeCount(string $table, string $dateColumn, array $filters): int
    {
        if (! $this->db->tableExists($table) || ! $this->db->fieldExists($dateColumn, $table)) {
            return 0;
        }

        $builder = $this->db->table($table)->where('deleted_at', null)
            ->where($dateColumn . ' >=', $filters['date_from'])->where($dateColumn . ' <=', $filters['date_to']);
        if ((int) $filters['vehicle_id'] > 0 && $this->db->fieldExists('vehicle_id', $table)) {
            $builder->where('vehicle_id', (int) $filters['vehicle_id']);
        }

        return $builder->countAllResults();
    }

    /** @param array<string, mixed> $filters */
    private function openRequestCount(array $filters): int
    {
        if (! $this->db->tableExists('tire_requests')) {
            return 0;
        }

        $builder = $this->db->table('tire_requests')->where('deleted_at', null)
            ->where('request_date >=', $filters['date_from'])->where('request_date <=', $filters['date_to'])
            ->whereNotIn('status', ['COMPLETED', 'CANCELLED', 'REJECTED', 'CLOSED']);
        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('vehicle_id', (int) $filters['vehicle_id']);
        }

        return $builder->countAllResults();
    }

    /** @param array<string, mixed> $filters @return list<array{label:string,value:int}> */
    private function statusBreakdown(array $filters, bool $createdWithinRange = false): array
    {
        if (! $this->db->tableExists('tires')) {
            return [];
        }

        return $this->tireBuilder($filters, false, $createdWithinRange)
            ->select('t.lifecycle_status AS label, COUNT(t.id) AS value', false)
            ->groupBy('t.lifecycle_status')->orderBy('value', 'DESC')->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return list<array{label:string,value:int}> */
    private function conditionBreakdown(array $filters, bool $createdWithinRange = false): array
    {
        if (! $this->db->tableExists('tires') || ! $this->db->fieldExists('condition_status', 'tires')) {
            return [];
        }

        return $this->tireBuilder($filters, false, $createdWithinRange)
            ->select('t.condition_status AS label, COUNT(t.id) AS value', false)
            ->groupBy('t.condition_status')->orderBy('value', 'DESC')->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return list<array<string, mixed>> */
    private function brandInsights(array $filters, bool $createdWithinRange = false): array
    {
        if (! $this->db->tableExists('tires') || ! $this->db->tableExists('tire_brands')) {
            return [];
        }

        return $this->tireBuilder($filters, false, $createdWithinRange)
            ->select('t.tire_brand_id AS brand_id, b.brand_name, COUNT(t.id) AS tire_count, ROUND(AVG(t.latest_tread_depth), 1) AS average_tread, ROUND(AVG(t.total_life_km), 0) AS average_life_km, SUM(CASE WHEN t.lifecycle_status = \'UNDER_REPAIR\' THEN 1 ELSE 0 END) AS repair_count', false)
            ->groupBy('t.tire_brand_id, b.brand_name')->orderBy('tire_count', 'DESC')->orderBy('b.brand_name', 'ASC')->limit(10)->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return list<array{label:string,value:int}> */
    private function requestPipeline(array $filters): array
    {
        if (! $this->db->tableExists('tire_requests')) {
            return [];
        }

        $builder = $this->db->table('tire_requests r')->select('r.status AS label, COUNT(r.id) AS value', false)
            ->where('r.deleted_at', null)->where('r.request_date >=', $filters['date_from'])->where('r.request_date <=', $filters['date_to']);
        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('r.vehicle_id', (int) $filters['vehicle_id']);
        }

        return $builder->groupBy('r.status')->orderBy('value', 'DESC')->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return list<array{label:string,value:int,safetyFails:int}> */
    private function inspectionRisk(array $filters): array
    {
        if (! $this->db->tableExists('tire_inspections')) {
            return [];
        }

        $builder = $this->db->table('tire_inspections i')
            ->select("COALESCE(NULLIF(i.severity, ''), 'NOT_RATED') AS label, COUNT(i.id) AS value, SUM(i.safety_fail) AS safety_fails", false)
            ->where('i.deleted_at', null)->where('i.inspection_date >=', $filters['date_from'])->where('i.inspection_date <=', $filters['date_to']);
        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('i.vehicle_id', (int) $filters['vehicle_id']);
        }

        $rows = $builder->groupBy('label')->orderBy('value', 'DESC')->get()->getResultArray();

        return array_map(static fn (array $row): array => [
            'label' => (string) ($row['label'] ?? 'NOT_RATED'),
            'value' => (int) ($row['value'] ?? 0),
            'safetyFails' => (int) ($row['safety_fails'] ?? 0),
        ], $rows);
    }

    /** @param array<string, mixed> $filters @return list<array<string, mixed>> */
    private function activityTrend(array $filters): array
    {
        $from = new DateTimeImmutable($filters['date_from']);
        $to = new DateTimeImmutable($filters['date_to']);
        $days = [];
        for ($day = $from; $day <= $to; $day = $day->add(new DateInterval('P1D'))) {
            $days[$day->format('Y-m-d')] = ['date' => $day->format('Y-m-d'), 'checks' => 0, 'requests' => 0, 'inspections' => 0];
        }

        if ($days === []) {
            return [];
        }

        if ($this->db->tableExists('tire_daily_checks')) {
            $checks = $this->db->table('tire_daily_checks dc')->select('dc.check_date AS day, COUNT(*) AS total', false)
                ->where('dc.deleted_at', null)->where('dc.check_date >=', $filters['date_from'])->where('dc.check_date <=', $filters['date_to']);
            if ((int) $filters['vehicle_id'] > 0) {
                $checks->where('dc.vehicle_id', (int) $filters['vehicle_id']);
            }
            foreach ($checks->groupBy('dc.check_date')->get()->getResultArray() as $row) {
                if (isset($days[$row['day']])) {
                    $days[$row['day']]['checks'] = (int) $row['total'];
                }
            }
        }

        if ($this->db->tableExists('tire_requests')) {
            $requests = $this->db->table('tire_requests r')->select('r.request_date AS day, COUNT(*) AS total', false)
                ->where('r.deleted_at', null)->where('r.request_date >=', $filters['date_from'])->where('r.request_date <=', $filters['date_to']);
            if ((int) $filters['vehicle_id'] > 0) {
                $requests->where('r.vehicle_id', (int) $filters['vehicle_id']);
            }
            foreach ($requests->groupBy('r.request_date')->get()->getResultArray() as $row) {
                if (isset($days[$row['day']])) {
                    $days[$row['day']]['requests'] = (int) $row['total'];
                }
            }
        }

        if ($this->db->tableExists('tire_inspections')) {
            $inspections = $this->db->table('tire_inspections i')->select('i.inspection_date AS day, COUNT(*) AS total', false)
                ->where('i.deleted_at', null)->where('i.inspection_date >=', $filters['date_from'])->where('i.inspection_date <=', $filters['date_to']);
            if ((int) $filters['vehicle_id'] > 0) {
                $inspections->where('i.vehicle_id', (int) $filters['vehicle_id']);
            }
            foreach ($inspections->groupBy('i.inspection_date')->get()->getResultArray() as $row) {
                if (isset($days[$row['day']])) {
                    $days[$row['day']]['inspections'] = (int) $row['total'];
                }
            }
        }

        return array_values($days);
    }

    /** @param array<string, mixed> $filters @return array<string, array{checks:int,flags:int}> */
    private function checkHeatmap(array $filters): array
    {
        if (! $this->db->tableExists('tire_daily_checks')) {
            return [];
        }

        $yearStart = sprintf('%04d-01-01', $filters['calendar_year']);
        $yearEnd = sprintf('%04d-12-31', $filters['calendar_year']);
        $from = max($filters['date_from'], $yearStart);
        $to = min($filters['date_to'], $yearEnd);
        if ($from > $to) {
            return [];
        }

        $builder = $this->db->table('tire_daily_checks dc')->select('dc.check_date AS day, COUNT(*) AS checks, SUM(dc.flagged_count) AS flags', false)
            ->where('dc.deleted_at', null)->where('dc.check_date >=', $from)->where('dc.check_date <=', $to);
        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('dc.vehicle_id', (int) $filters['vehicle_id']);
        }

        $calendar = [];
        foreach ($builder->groupBy('dc.check_date')->get()->getResultArray() as $row) {
            $calendar[(string) $row['day']] = ['checks' => (int) $row['checks'], 'flags' => (int) ($row['flags'] ?? 0)];
        }

        return $calendar;
    }

    /** @param array<string, mixed> $filters @return list<array<string, mixed>> */
    private function leaders(array $filters): array
    {
        if (! $this->db->tableExists('tires')) {
            return [];
        }

        return $this->tireBuilder($filters)
            ->select('t.hash_id AS tire_hash, t.serial_no, t.lifecycle_status, t.condition_status, t.total_life_km, t.latest_tread_depth, b.brand_name, v.plate_number, s.tire_size, s.ply_rating', false)
            ->join('tire_specifications s', 's.id = t.tire_type_id', 'left')
            ->orderBy('t.total_life_km', 'DESC')->orderBy('t.serial_no', 'ASC')->limit(10)->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters */
    private function activityLedgerBuilder(array $filters, string $search, string $action, string $category, string $source): ?BaseBuilder
    {
        $sourceNames = $source === 'all' ? ['master', 'assignment', 'daily_check', 'inspection', 'request'] : [$source];
        $builders = [];
        foreach ($sourceNames as $sourceName) {
            $builder = match ($sourceName) {
                'master', 'assignment' => $this->tireActivitySourceBuilder($filters, $search, $action, $category, $sourceName, $source === 'master'),
                'daily_check', 'inspection' => $this->auditActivitySourceBuilder($filters, $search, $action, $sourceName),
                'request' => $this->requestActivitySourceBuilder($filters, $search, $action),
                default => null,
            };
            if ($builder !== null) {
                $builders[] = $builder;
            }
        }
        if ($builders === []) {
            return null;
        }

        $combined = array_shift($builders);
        foreach ($builders as $builder) {
            $combined->unionAll($builder);
        }

        return $this->db->newQuery()->fromSubquery($combined, 'ledger_events')->select('ledger_events.*', false);
    }

    /** @param array<string, mixed> $filters */
    private function tireActivitySourceBuilder(array $filters, string $search, string $action, string $category, string $source, bool $fullMasterFeed = false): ?BaseBuilder
    {
        if (! $this->db->tableExists('tire_activity_logs') || ! $this->db->tableExists('tires')) {
            return null;
        }

        $columns = $this->db->getFieldNames('tire_activity_logs');
        $has = static fn (string $column): bool => in_array($column, $columns, true);
        $actionColumn = $has('action_type') ? 'action_type' : ($has('action') ? 'action' : null);
        if ($actionColumn === null) {
            return null;
        }
        $actorColumn = $has('created_by') && $has('changed_by')
            ? 'COALESCE(al.created_by, al.changed_by)'
            : ($has('changed_by') ? 'al.changed_by' : ($has('created_by') ? 'al.created_by' : 'NULL'));
        $timeExpression = $has('changed_at') && $has('created_at')
            ? 'COALESCE(al.changed_at, al.created_at)'
            : 'al.' . ($has('changed_at') ? 'changed_at' : 'created_at');
        $userColumns = $this->db->tableExists('users')
            ? 'u.first_name, u.last_name, u.username'
            : 'NULL AS first_name, NULL AS last_name, NULL AS username';
        $sourceLiteral = $this->db->escape($source);
        $builder = $this->db->table('tire_activity_logs al')->select(
            'al.id, ' . $sourceLiteral . ' AS source, al.' . $actionColumn . ' AS action, al.field_changed, al.old_value, al.new_value, al.comment, '
            . $timeExpression . ' AS event_at, t.hash_id AS tire_hash, t.serial_no, b.brand_name, v.plate_number, '
            . $actorColumn . ' AS actor_id, ' . $userColumns . ', NULL AS context_label',
            false
        )->join('tires t', 't.id = al.tire_id', 'left')
            ->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = t.current_vehicle_id', 'left')
            ->where('t.deleted_at', null);
        if ($this->db->tableExists('users') && $actorColumn !== 'NULL') {
            $builder->join('users u', 'u.id = ' . $actorColumn, 'left', false);
        }

        $assignmentActions = ['TIRE_ASSIGNED', 'TIRE_REMOVED', 'TIRE_REASSIGNED', 'ASSIGNMENT_UPDATED', 'DRIVER_CHANGED', 'ODOMETER_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED'];
        $inspectionActions = ['INSPECTION_STARTED', 'MEASUREMENT_RECORDED', 'INSPECTION_SUBMITTED', 'INSPECTION_RETURNED', 'INSPECTION_VERIFIED', 'INSPECTION_APPROVED', 'INSPECTION_REJECTED', 'SAFETY_FAIL_FLAGGED', 'VERDICT_OVERRIDDEN', 'AXLE_MISMATCH_DETECTED', 'LONG_STORAGE_RESTRICTED', 'DRIVER_NEGLIGENCE_FLAGGED', 'INSPECTION_COMPLETED'];
        $actionRef = 'al.' . $actionColumn;
        if ($source === 'master' && ! $fullMasterFeed) {
            if ($has('assignment_id')) $builder->where('al.assignment_id', null);
            else $builder->whereNotIn($actionRef, $assignmentActions);
            $builder->whereNotIn($actionRef, $inspectionActions);
        } elseif ($source === 'assignment') {
            if ($has('assignment_id')) {
                $builder->where('al.assignment_id IS NOT NULL', null, false);
            } else {
                $builder->whereIn($actionRef, $assignmentActions);
            }
            $builder->whereNotIn($actionRef, $inspectionActions);
        }

        $categoryActions = [
            'status' => ['STATUS_CHANGED', 'TIRE_DEACTIVATED'],
            'condition' => ['CONDITION_CHANGED'],
            'location' => ['STORE_LOCATION_CHANGED'],
            'vehicle' => ['TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED'],
            'comment' => ['COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED'],
        ];
        if ($source === 'master' && $category !== 'all') {
            if ($category === 'update') {
                $builder->whereNotIn($actionRef, array_merge(...array_values($categoryActions)));
            } else {
                $builder->whereIn($actionRef, $categoryActions[$category] ?? []);
            }
        }

        $fromAt = $filters['date_from'] . ' 00:00:00';
        $toAt = $filters['date_to'] . ' 23:59:59';
        if ($has('changed_at') && $has('created_at')) {
            $builder->groupStart()
                ->groupStart()->where('al.changed_at >=', $fromAt)->where('al.changed_at <=', $toAt)->groupEnd()
                ->orGroupStart()->where('al.changed_at', null)->where('al.created_at >=', $fromAt)->where('al.created_at <=', $toAt)->groupEnd()
                ->groupEnd();
        } elseif ($has('changed_at')) {
            $builder->where('al.changed_at >=', $fromAt)->where('al.changed_at <=', $toAt);
        } elseif ($has('created_at')) {
            $builder->where('al.created_at >=', $fromAt)->where('al.created_at <=', $toAt);
        }
        if ((int) $filters['brand_id'] > 0) $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
        if ((int) $filters['vehicle_id'] > 0) $builder->where('t.current_vehicle_id', (int) $filters['vehicle_id']);
        if ($filters['status'] !== '') $builder->where('t.lifecycle_status', $filters['status']);
        if ($filters['condition'] !== '') $builder->where('t.condition_status', $filters['condition']);
        if ($search !== '') {
            $builder->groupStart()->like('t.serial_no', $search)->orLike('b.brand_name', $search)->orLike('v.plate_number', $search)
                ->orLike('al.field_changed', $search)->orLike('al.old_value', $search)->orLike('al.new_value', $search)->orLike('al.comment', $search)
                ->orLike($actionRef, $search);
            if ($this->db->tableExists('users')) $builder->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('u.username', $search);
            $builder->groupEnd();
        }
        if ($action !== '') $builder->where($actionRef, $action);

        return $builder;
    }

    /** @param array<string, mixed> $filters */
    private function auditActivitySourceBuilder(array $filters, string $search, string $action, string $source): ?BaseBuilder
    {
        $dailyCheck = $source === 'daily_check';
        $entityTable = $dailyCheck ? 'tire_daily_checks' : 'tire_inspections';
        $entityAlias = $dailyCheck ? 'c' : 'i';
        $entityType = $dailyCheck ? 'TireDailyCheck' : 'TireInspection';
        if (! $this->db->tableExists('audit_logs') || ! $this->db->tableExists($entityTable) || ! $this->db->tableExists('vehicles')) {
            return null;
        }
        $userColumns = $this->db->tableExists('users')
            ? 'u.first_name, u.last_name, u.username'
            : 'NULL AS first_name, NULL AS last_name, NULL AS username';
        $sourceLiteral = $this->db->escape($source);
        if ($dailyCheck) {
            $builder = $this->db->table('audit_logs a')->select(
                'a.id, ' . $sourceLiteral . ' AS source, a.action AS action, NULL AS field_changed, a.old_values AS old_value, a.new_values AS new_value, NULL AS comment, '
                . 'a.created_at AS event_at, NULL AS tire_hash, NULL AS serial_no, NULL AS brand_name, v.plate_number, a.user_id AS actor_id, '
                . $userColumns . ', c.check_number AS context_label',
                false
            )->join('tire_daily_checks c', 'c.id = a.entity_id AND a.entity_type = ' . $this->db->escape($entityType), 'inner', false)
                ->join('vehicles v', 'v.id = c.vehicle_id', 'left');
            if ($this->db->tableExists('users')) $builder->join('users u', 'u.id = a.user_id', 'left');
            $builder->where('a.entity_type', $entityType)->where('a.created_at >=', $filters['date_from'] . ' 00:00:00')->where('a.created_at <=', $filters['date_to'] . ' 23:59:59');
            if ((int) $filters['vehicle_id'] > 0) $builder->where('c.vehicle_id', (int) $filters['vehicle_id']);
            if ($this->db->tableExists('tire_daily_check_items') && $this->db->tableExists('tires')) {
                foreach (['brand_id' => 'tire_brand_id', 'status' => 'lifecycle_status', 'condition' => 'condition_status'] as $filter => $column) {
                    $value = $filter === 'brand_id' ? (int) $filters[$filter] : (string) $filters[$filter];
                    if ($value === 0 || $value === '') continue;
                    $builder->where('EXISTS (SELECT 1 FROM tire_daily_check_items dci INNER JOIN tires dt ON dt.id = dci.tire_id WHERE dci.daily_check_id = c.id AND dt.' . $column . ' = ' . $this->db->escape($value) . ')', null, false);
                }
            }
            if ($search !== '') {
                $builder->groupStart()->like('c.check_number', $search)->orLike('v.plate_number', $search)->orLike('c.location', $search)
                    ->orLike('a.action', $search)->orLike('a.old_values', $search)->orLike('a.new_values', $search);
                if ($this->db->tableExists('users')) $builder->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('u.username', $search);
                $builder->groupEnd();
            }
        } else {
            if (! $this->db->tableExists('tire_inspections') || ! $this->db->tableExists('tires')) return null;
            $builder = $this->db->table('audit_logs a')->select(
                'a.id, ' . $sourceLiteral . ' AS source, a.action AS action, NULL AS field_changed, a.old_values AS old_value, a.new_values AS new_value, NULL AS comment, '
                . 'a.created_at AS event_at, t.hash_id AS tire_hash, COALESCE(t.serial_no, i.snapshot_serial_no) AS serial_no, b.brand_name, v.plate_number, a.user_id AS actor_id, '
                . $userColumns . ', i.inspection_number AS context_label',
                false
            )->join('tire_inspections i', 'i.id = a.entity_id AND a.entity_type = ' . $this->db->escape($entityType), 'inner', false)
                ->join('tires t', 't.id = i.tire_id', 'left')->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
                ->join('vehicles v', 'v.id = i.vehicle_id', 'left');
            if ($this->db->tableExists('users')) $builder->join('users u', 'u.id = a.user_id', 'left');
            $builder->where('a.entity_type', $entityType)->where('a.created_at >=', $filters['date_from'] . ' 00:00:00')->where('a.created_at <=', $filters['date_to'] . ' 23:59:59');
            if ((int) $filters['vehicle_id'] > 0) $builder->where('i.vehicle_id', (int) $filters['vehicle_id']);
            if ((int) $filters['brand_id'] > 0) $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
            if ($filters['status'] !== '') $builder->where('t.lifecycle_status', $filters['status']);
            if ($filters['condition'] !== '') $builder->where('t.condition_status', $filters['condition']);
            if ($search !== '') {
                $builder->groupStart()->like('i.inspection_number', $search)->orLike('i.snapshot_serial_no', $search)->orLike('t.serial_no', $search)
                    ->orLike('b.brand_name', $search)->orLike('v.plate_number', $search)->orLike('a.action', $search)
                    ->orLike('a.old_values', $search)->orLike('a.new_values', $search);
                if ($this->db->tableExists('users')) $builder->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('u.username', $search);
                $builder->groupEnd();
            }
        }
        if ($action !== '') $builder->where('a.action', $action);

        return $builder;
    }

    /** @param array<string, mixed> $filters */
    private function requestActivitySourceBuilder(array $filters, string $search, string $action): ?BaseBuilder
    {
        if (! $this->db->tableExists('tire_request_activity') || ! $this->db->tableExists('tire_requests') || ! $this->db->tableExists('vehicles')) {
            return null;
        }
        $userColumns = $this->db->tableExists('users')
            ? 'u.first_name, u.last_name, u.username'
            : 'NULL AS first_name, NULL AS last_name, NULL AS username';
        $builder = $this->db->table('tire_request_activity ra')->select(
            "ra.id, 'request' AS source, ra.action_type AS action, ra.field_changed, ra.old_value, ra.new_value, ra.comment, ra.created_at AS event_at, "
            . 't.hash_id AS tire_hash, t.serial_no, b.brand_name, v.plate_number, ra.created_by AS actor_id, ' . $userColumns . ', r.request_number AS context_label',
            false
        )->join('tire_requests r', 'r.id = ra.request_id', 'inner')
            ->join('tires t', 't.id = r.tire_id', 'left')->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = r.vehicle_id', 'left');
        if ($this->db->tableExists('users')) $builder->join('users u', 'u.id = ra.created_by', 'left');
        $builder->where('r.deleted_at', null)->where('ra.created_at >=', $filters['date_from'] . ' 00:00:00')->where('ra.created_at <=', $filters['date_to'] . ' 23:59:59');
        if ((int) $filters['vehicle_id'] > 0) $builder->where('r.vehicle_id', (int) $filters['vehicle_id']);
        if ((int) $filters['brand_id'] > 0) $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
        if ($filters['status'] !== '') $builder->where('t.lifecycle_status', $filters['status']);
        if ($filters['condition'] !== '') $builder->where('t.condition_status', $filters['condition']);
        if ($search !== '') {
            $builder->groupStart()->like('r.request_number', $search)->orLike('r.status', $search)->orLike('r.reason', $search)
                ->orLike('ra.action_type', $search)->orLike('ra.field_changed', $search)->orLike('ra.old_value', $search)
                ->orLike('ra.new_value', $search)->orLike('ra.comment', $search)->orLike('t.serial_no', $search)
                ->orLike('b.brand_name', $search)->orLike('v.plate_number', $search);
            if ($this->db->tableExists('users')) $builder->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('u.username', $search);
            $builder->groupEnd();
        }
        if ($action !== '') $builder->where('ra.action_type', $action);

        return $builder;
    }

    /** @return list<string> */
    private function activityLedgerActions(string $source, string $category): array
    {
        $actions = [];
        $categoryActions = [
            'status' => ['STATUS_CHANGED', 'TIRE_DEACTIVATED'],
            'condition' => ['CONDITION_CHANGED'],
            'location' => ['STORE_LOCATION_CHANGED'],
            'vehicle' => ['TIRE_ASSIGNED', 'TIRE_REMOVED', 'ASSIGNMENT_UPDATED', 'TIRE_ASSIGNED_TO_VEHICLE', 'TIRE_REMOVED_FROM_VEHICLE', 'TIRE_VEHICLE_CHANGED'],
            'comment' => ['COMMENT_ADDED', 'COMMENT_UPDATED', 'COMMENT_REMOVED'],
        ];
        $inspectionActions = ['INSPECTION_STARTED', 'MEASUREMENT_RECORDED', 'INSPECTION_SUBMITTED', 'INSPECTION_RETURNED', 'INSPECTION_VERIFIED', 'INSPECTION_APPROVED', 'INSPECTION_REJECTED', 'SAFETY_FAIL_FLAGGED', 'VERDICT_OVERRIDDEN', 'AXLE_MISMATCH_DETECTED', 'LONG_STORAGE_RESTRICTED', 'DRIVER_NEGLIGENCE_FLAGGED', 'INSPECTION_COMPLETED'];

        if (in_array($source, ['all', 'master', 'assignment'], true) && $this->db->tableExists('tire_activity_logs')) {
            $columns = $this->db->getFieldNames('tire_activity_logs');
            $actionColumn = in_array('action_type', $columns, true) ? 'action_type' : (in_array('action', $columns, true) ? 'action' : null);
            if ($actionColumn !== null) {
                $query = $this->db->table('tire_activity_logs')->distinct()->select($actionColumn . ' AS action', false)->where($actionColumn . ' IS NOT NULL', null, false);
                if ($source === 'assignment' && in_array('assignment_id', $columns, true)) $query->where('assignment_id IS NOT NULL', null, false);
                foreach ($query->get()->getResultArray() as $row) {
                    $value = trim((string) ($row['action'] ?? ''));
                    if ($value === '' || ($source !== 'master' && in_array($value, $inspectionActions, true))) continue;
                    if ($source === 'all' && in_array($value, $inspectionActions, true)) continue;
                    if ($source === 'master' && $category !== 'all') {
                        if ($category === 'update' && in_array($value, array_merge(...array_values($categoryActions)), true)) continue;
                        if ($category !== 'update' && ! in_array($value, $categoryActions[$category] ?? [], true)) continue;
                    }
                    $actions[] = $value;
                }
            }
        }
        if (in_array($source, ['all', 'daily_check', 'inspection'], true) && $this->db->tableExists('audit_logs')) {
            $entities = $source === 'all' ? ['TireDailyCheck', 'TireInspection'] : [$source === 'daily_check' ? 'TireDailyCheck' : 'TireInspection'];
            foreach ($this->db->table('audit_logs')->distinct()->select('action')->whereIn('entity_type', $entities)->where('action IS NOT NULL', null, false)->get()->getResultArray() as $row) {
                $value = trim((string) ($row['action'] ?? ''));
                if ($value !== '') $actions[] = $value;
            }
        }
        if (in_array($source, ['all', 'request'], true) && $this->db->tableExists('tire_request_activity')) {
            foreach ($this->db->table('tire_request_activity')->distinct()->select('action_type AS action', false)->where('action_type IS NOT NULL', null, false)->get()->getResultArray() as $row) {
                $value = trim((string) ($row['action'] ?? ''));
                if ($value !== '') $actions[] = $value;
            }
        }

        $actions = array_values(array_unique($actions));
        sort($actions, SORT_NATURAL | SORT_FLAG_CASE);

        return $actions;
    }

    /** @param list<array<string, mixed>> $items @return list<array<string, mixed>> */
    private function normalizeAuditLedgerItems(array $items): array
    {
        $fields = [
            'daily_check' => [
                'status' => 'Workflow status', 'overall_status' => 'Overall result', 'check_date' => 'Check date',
                'positions_checked' => 'Positions checked', 'flagged_count' => 'Flagged positions', 'safety_fail_count' => 'Safety failures',
                'odometer' => 'Odometer', 'remarks' => 'Remarks', 'created' => 'Requests created',
            ],
            'inspection' => [
                'status' => 'Workflow status', 'inspection_date' => 'Inspection date', 'inspector_finding' => 'Finding',
                'system_recommendation' => 'Recommendation', 'recommendation_reason' => 'Recommendation details',
                'severity' => 'Severity', 'safety_fail' => 'Safety failure',
                'pressure_bar' => 'Pressure (bar)', 'tread_depth_mm' => 'Tread depth (mm)', 'odometer' => 'Odometer',
                'condition_status' => 'Tire condition', 'snapshot_serial_no' => 'Tire serial number',
                'snapshot_brand' => 'Tire brand', 'snapshot_specification' => 'Tire specification',
                'asset_type' => 'Asset type', 'position_id' => 'Tire position',
                'snapshot_installed_date' => 'Installed date', 'snapshot_installed_km' => 'Installed odometer',
                'snapshot_segment_km' => 'Current tire life', 'snapshot_total_km' => 'Total tire life',
                'snapshot_days_in_service' => 'Days in service', 'snapshot_repair_cost' => 'Repair cost',
                'policy_pressure_standard' => 'Standard pressure', 'policy_pressure_low' => 'Low pressure limit',
                'policy_min_tread' => 'Minimum tread depth', 'policy_long_storage_days' => 'Long storage threshold',
                'rotation_eligible' => 'Rotation eligible', 'axle_mismatch' => 'Axle mismatch',
                'long_storage_restriction' => 'Storage restriction', 'driver_negligence_flag' => 'Driver negligence',
                'negligence_note' => 'Negligence details', 'technical_notes' => 'Technical notes',
                'verification_note' => 'Verification note', 'decision_reason' => 'Decision reason', 'note' => 'Activity note',
            ],
        ];
        foreach ($items as &$item) {
            $source = (string) ($item['source'] ?? '');
            if (! isset($fields[$source])) continue;
            $old = json_decode((string) ($item['old_value'] ?? ''), true);
            $new = json_decode((string) ($item['new_value'] ?? ''), true);
            $old = is_array($old) ? $old : [];
            $new = is_array($new) ? $new : [];
            $details = [];
            foreach ($fields[$source] as $key => $label) {
                if (! array_key_exists($key, $old) && ! array_key_exists($key, $new)) continue;
                $oldValue = $old[$key] ?? null;
                $newValue = $new[$key] ?? null;
                if (is_array($oldValue) || is_object($oldValue)) $oldValue = json_encode($oldValue, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (is_array($newValue) || is_object($newValue)) $newValue = json_encode($newValue, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (is_bool($oldValue)) $oldValue = $oldValue ? 'Yes' : 'No';
                if (is_bool($newValue)) $newValue = $newValue ? 'Yes' : 'No';
                $details[] = ['label' => $label, 'old' => $oldValue === null ? '' : (string) $oldValue, 'new' => $newValue === null ? '' : (string) $newValue];
            }
            $item['details'] = $details;
            $item['old_value'] = null;
            $item['new_value'] = null;
            $item['field_changed'] = $details[0]['label'] ?? null;
        }
        unset($item);

        return $items;
    }

    private function tireBuilder(array $filters, bool $withDisplayFields = true, bool $createdWithinRange = false): BaseBuilder
    {
        $builder = $this->db->table('tires t');
        if ($withDisplayFields) {
            $builder->select('t.id, t.hash_id, t.serial_no, t.tire_brand_id, t.lifecycle_status, t.condition_status, t.total_life_km, t.latest_tread_depth, t.current_assignment_id, t.current_vehicle_id, b.brand_name, v.plate_number', false);
        }
        $builder->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = t.current_vehicle_id', 'left')
            ->where('t.deleted_at', null);

        if ($createdWithinRange && $this->db->fieldExists('created_at', 'tires')) {
            $builder->where('t.created_at >=', $filters['date_from'] . ' 00:00:00')
                ->where('t.created_at <=', $filters['date_to'] . ' 23:59:59');
        }

        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('t.current_vehicle_id', (int) $filters['vehicle_id']);
        }
        if ((int) $filters['brand_id'] > 0) {
            $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
        }
        if ($filters['condition'] !== '') {
            $builder->where('t.condition_status', $filters['condition']);
        }
        if ($filters['status'] !== '') {
            $builder->where('t.lifecycle_status', $filters['status']);
        }
        if ($filters['search'] !== '') {
            $builder->groupStart()->like('t.serial_no', $filters['search'])->orLike('b.brand_name', $filters['search'])->orLike('v.plate_number', $filters['search'])->groupEnd();
        }

        return $builder;
    }
}
