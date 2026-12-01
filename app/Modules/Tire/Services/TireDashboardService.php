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

        return [
            'filters' => $filters,
            'filterOptions' => [
                'vehicles' => $this->vehicleOptions(),
                'brands' => $this->brandOptions(),
                'statuses' => $statusOptions,
                'years' => range((int) date('Y'), (int) date('Y') - 4),
            ],
            'stats' => $this->summary($filters),
            'statusBreakdown' => $this->statusBreakdown($filters),
            'trend' => $this->activityTrend($filters),
            'heatmap' => $this->checkHeatmap($filters),
            'leaders' => $this->leaders($filters),
            'ledger' => [],
        ];
    }

    /** @param array<string, mixed> $input @return array{items:list<array<string,mixed>>,actions:list<string>,total:int,page:int,perPage:int,hasMore:bool} */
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
        $builder = $this->activityLedgerBuilder($filters, $search, $action);
        if ($builder === null) {
            return ['items' => [], 'actions' => [], 'total' => 0, 'page' => 1, 'perPage' => $perPage, 'hasMore' => false];
        }

        $total = (int) (clone $builder)->countAllResults();
        $items = $builder->orderBy('event_at', 'DESC')->orderBy('al.id', 'DESC')->limit($perPage, ($page - 1) * $perPage)->get()->getResultArray();
        $columns = $this->db->getFieldNames('tire_activity_logs');
        $actionColumn = in_array('action', $columns, true) ? 'action' : (in_array('action_type', $columns, true) ? 'action_type' : null);
        $actions = [];
        if ($actionColumn !== null) {
            $actionRows = $this->db->table('tire_activity_logs')->distinct()->select($actionColumn . ' AS action', false)
                ->where($actionColumn . ' IS NOT NULL', null, false)->orderBy($actionColumn, 'ASC')->get()->getResultArray();
            $actions = array_values(array_filter(array_map(static fn (array $row): string => trim((string) ($row['action'] ?? '')), $actionRows)));
        } elseif ($total > 0) {
            $actions = ['Activity'];
        }

        return [
            'items' => $items,
            'actions' => $actions,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'hasMore' => ($page * $perPage) < $total,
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

    /** @param array<string, mixed> $input @return array{date_from:string,date_to:string,calendar_year:int,vehicle_id:int,brand_id:int,status:string,search:string} */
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
    private function statusBreakdown(array $filters): array
    {
        if (! $this->db->tableExists('tires')) {
            return [];
        }

        return $this->tireBuilder($filters, false)
            ->select('t.lifecycle_status AS label, COUNT(t.id) AS value', false)
            ->groupBy('t.lifecycle_status')->orderBy('value', 'DESC')->get()->getResultArray();
    }

    /** @param array<string, mixed> $filters @return list<array<string, mixed>> */
    private function activityTrend(array $filters): array
    {
        $from = new DateTimeImmutable($filters['date_from']);
        $to = new DateTimeImmutable($filters['date_to']);
        $days = [];
        for ($day = $from; $day <= $to; $day = $day->add(new DateInterval('P1D'))) {
            $days[$day->format('Y-m-d')] = ['date' => $day->format('Y-m-d'), 'checks' => 0, 'requests' => 0];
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
    private function activityLedgerBuilder(array $filters, string $search, string $action): ?BaseBuilder
    {
        if (! $this->db->tableExists('tire_activity_logs')) {
            return null;
        }

        $columns = $this->db->getFieldNames('tire_activity_logs');
        $has = static fn (string $column): bool => in_array($column, $columns, true);
        $actionColumn = $has('action') ? 'action' : ($has('action_type') ? 'action_type' : null);
        $actorColumn = $has('changed_by') ? 'changed_by' : ($has('created_by') ? 'created_by' : null);
        $timeExpression = $has('created_at') && $has('changed_at')
            ? 'COALESCE(al.created_at, al.changed_at)'
            : 'al.' . ($has('created_at') ? 'created_at' : 'changed_at');

        $builder = $this->db->table('tire_activity_logs al')
            ->select('al.id, al.tire_id, al.field_changed, al.old_value, al.new_value, al.comment, t.hash_id AS tire_hash, t.serial_no, b.brand_name, v.plate_number, ' . $timeExpression . ' AS event_at', false)
            ->join('tires t', 't.id = al.tire_id', 'left')
            ->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = t.current_vehicle_id', 'left')
            ->where('t.deleted_at', null);

        if ($actionColumn !== null) {
            $builder->select('al.' . $actionColumn . ' AS action', false);
        } else {
            $builder->select("'Activity' AS action", false);
        }
        if ($actorColumn !== null && $this->db->tableExists('users')) {
            $builder->select('u.first_name, u.last_name, u.username', false)
                ->join('users u', 'u.id = al.' . $actorColumn, 'left');
        }
        if ($has('created_at') && $has('changed_at')) {
            $fromAt = $filters['date_from'] . ' 00:00:00';
            $toAt = $filters['date_to'] . ' 23:59:59';
            $builder->groupStart()
                ->groupStart()->where('al.created_at >=', $fromAt)->where('al.created_at <=', $toAt)->groupEnd()
                ->orGroupStart()->where('al.created_at', null)->where('al.changed_at >=', $fromAt)->where('al.changed_at <=', $toAt)->groupEnd()
                ->groupEnd();
        } elseif ($has('created_at')) {
            $builder->where('al.created_at >=', $filters['date_from'] . ' 00:00:00')->where('al.created_at <=', $filters['date_to'] . ' 23:59:59');
        } elseif ($has('changed_at')) {
            $builder->where('al.changed_at >=', $filters['date_from'] . ' 00:00:00')->where('al.changed_at <=', $filters['date_to'] . ' 23:59:59');
        }
        if ((int) $filters['brand_id'] > 0) {
            $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
        }
        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('t.current_vehicle_id', (int) $filters['vehicle_id']);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.serial_no', $search)->orLike('b.brand_name', $search)->orLike('v.plate_number', $search)
                ->orLike('al.field_changed', $search)->orLike('al.old_value', $search)
                ->orLike('al.new_value', $search)->orLike('al.comment', $search);
            if ($actionColumn !== null) {
                $builder->orLike('al.' . $actionColumn, $search);
            }
            if ($actorColumn !== null && $this->db->tableExists('users')) {
                $builder->orLike('u.first_name', $search)->orLike('u.last_name', $search)->orLike('u.username', $search);
            }
            $builder->groupEnd();
        }
        if ($action !== '' && $actionColumn !== null) {
            $builder->where('al.' . $actionColumn, $action);
        }

        return $builder;
    }

    private function tireBuilder(array $filters, bool $withDisplayFields = true): BaseBuilder
    {
        $builder = $this->db->table('tires t');
        if ($withDisplayFields) {
            $builder->select('t.id, t.hash_id, t.serial_no, t.tire_brand_id, t.lifecycle_status, t.condition_status, t.total_life_km, t.latest_tread_depth, t.current_assignment_id, t.current_vehicle_id, b.brand_name, v.plate_number', false);
        }
        $builder->join('tire_brands b', 'b.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = t.current_vehicle_id', 'left')
            ->where('t.deleted_at', null);

        if ((int) $filters['vehicle_id'] > 0) {
            $builder->where('t.current_vehicle_id', (int) $filters['vehicle_id']);
        }
        if ((int) $filters['brand_id'] > 0) {
            $builder->where('t.tire_brand_id', (int) $filters['brand_id']);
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
