<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireDailyCheckValues as V;
use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use Throwable;

/**
 * Driver Daily Check business logic.
 *
 * The position grid is loaded through TireAssignmentService::vehicleCard() -
 * the exact method the Vehicle Tire Card uses - so there is no second
 * position / assignment query in the codebase.
 *
 * Flags are always recomputed on the server. A client-supplied flag_status is
 * never persisted. The three policy values are snapshotted per line so an old
 * check keeps the rules that were active on the day it was performed.
 */
class TireDailyCheckService
{
    private BaseConnection $db;

    private TireAssignmentService $assignmentService;

    /** @var array<string, float>|null */
    private ?array $policyCache = null;

    /** @var list<array<string, mixed>> */
    private array $pendingAudits = [];

    public function __construct(?TireAssignmentService $assignmentService = null)
    {
        $this->db = db_connect();
        $this->assignmentService = $assignmentService ?? service('tireAssignmentService');
    }

    // ---------------------------------------------------------------------
    // Read helpers
    // ---------------------------------------------------------------------

    /** @return array<string, float> */
    public function policy(): array
    {
        if ($this->policyCache !== null) {
            return $this->policyCache;
        }

        $values = V::POLICY_DEFAULTS;
        if ($this->db->tableExists('tire_policy_parameters')) {
            $rows = $this->db->table('tire_policy_parameters')
                ->select('parameter_code, value_number')
                ->whereIn('parameter_code', array_keys(V::POLICY_DEFAULTS))
                ->where('is_active', 1)
                ->where('deleted_at', null)
                ->get()->getResultArray();

            foreach ($rows as $row) {
                if ($row['value_number'] !== null) {
                    $values[(string) $row['parameter_code']] = (float) $row['value_number'];
                }
            }
        }

        return $this->policyCache = $values;
    }

    public function minTreadFor(string $assetType, ?array $policy = null): float
    {
        $policy ??= $this->policy();

        return $assetType === 'trailer'
            ? (float) $policy[V::POLICY_MIN_TRAILER_TREAD]
            : (float) $policy[V::POLICY_MIN_TRUCK_TREAD];
    }

    /** @return list<object> */
    public function vehicleOptions(): array
    {
        return $this->assignmentService->vehicleOptions();
    }

    /** @return list<object> */
    public function trailerOptions(): array
    {
        return array_values(array_filter(
            $this->vehicleOptions(),
            static fn (object $vehicle): bool => $vehicle->vehicle_type === 'trailer'
        ));
    }

    /** @return list<object> */
    public function driverOptions(): array
    {
        return $this->db->table('employees e')
            ->select('e.id, e.employee_number, e.employee_code, e.job_title, e.user_id, u.first_name, u.last_name, u.username')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation'])
            ->orderBy('u.first_name', 'ASC')
            ->orderBy('e.employee_number', 'ASC')
            ->get()->getResult();
    }

    public function driverName(object $driver): string
    {
        $name = trim((string) (($driver->first_name ?? '') . ' ' . ($driver->last_name ?? '')));
        if ($name !== '') {
            return $name;
        }

        if (! empty($driver->username)) {
            return (string) $driver->username;
        }

        return (string) ($driver->employee_number ?? ('Employee #' . ($driver->id ?? '')));
    }

    /**
     * Latest ACTIVE vehicle assignment for the vehicle. vehicle_assignments
     * stores the status capitalized ('Active'), unlike every other status here.
     *
     * @return array{employee_id: ?int, user_id: ?int, name: ?string}|null
     */
    public function driverForVehicle(int $vehicleId): ?array
    {
        if ($vehicleId <= 0) {
            return null;
        }

        $row = $this->db->table('vehicle_assignments va')
            ->select('va.employee_id, va.assigned_date, e.user_id, e.employee_number, e.job_title, u.first_name, u.last_name, u.username')
            ->join('employees e', 'e.id = va.employee_id', 'left')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('va.vehicle_id', $vehicleId)
            ->where('va.status', 'Active')
            ->where('va.deleted_at', null)
            ->orderBy('va.assigned_date', 'DESC')
            ->orderBy('va.id', 'DESC')
            ->get(1)->getRow();

        if ($row === null) {
            return null;
        }

        return [
            'employee_id' => $row->employee_id === null ? null : (int) $row->employee_id,
            'user_id'     => $row->user_id === null ? null : (int) $row->user_id,
            'name'        => $this->driverName($row),
        ];
    }

    public function vehicleById(int $vehicleId): ?object
    {
        if ($vehicleId <= 0) {
            return null;
        }

        return $this->db->table('vehicles')->where('id', $vehicleId)->where('deleted_at', null)->get()->getRow();
    }

    /**
     * Grid + prefill for the create/edit screen and the JSON API.
     *
     * @param list<object> $savedLines optional lines of an existing draft
     * @return array<string, mixed>
     */
    public function gridForVehicle(int $vehicleId, array $savedLines = []): array
    {
        $vehicle = $this->vehicleById($vehicleId);
        if ($vehicle === null) {
            return ['error' => 'Vehicle could not be found.'];
        }

        if (! isset(V::ASSET_TYPE_BY_VEHICLE[$vehicle->vehicle_type])) {
            return ['error' => 'Vehicle type is not supported for tire daily check.'];
        }

        $card = $this->assignmentService->vehicleCard($vehicleId);
        if ($card === null) {
            return ['error' => 'Vehicle type is not supported for tire daily check.'];
        }

        $policy    = $this->policy();
        $assetType = (string) $card['asset_type'];
        $saved     = [];
        foreach ($savedLines as $line) {
            $saved[(int) $line->position_id] = $line;
        }

        $lines = [];
        foreach ($card['positions'] as $position) {
            $assignment = $position->assignment ?? null;
            $axleNumber = preg_match('/^(\d+)-/', (string) $position->position_code, $match) ? (int) $match[1] : null;

            $line = [
                'position_id'   => (int) $position->id,
                'position_code' => (string) $position->position_code,
                'axle_type'     => (string) $position->axle_type,
                'side'          => $position->side,
                'axle_number'   => $axleNumber,
                'is_occupied'   => (bool) $position->is_occupied,
                'tire_id'       => $position->tire_id === null ? null : (int) $position->tire_id,
                'assignment_id' => $assignment === null ? null : (int) $assignment->id,
                'serial_no'     => $position->tire_serial_no,
                'pressure_bar'  => $assignment === null ? null : $this->floatOrNull($assignment->latest_pressure_bar),
                'standard_pressure' => $assignment === null ? null : $this->floatOrNull($assignment->standard_pressure ?? null),
                'tread_depth_mm'=> $assignment === null ? null : $this->floatOrNull($assignment->latest_tread_depth),
                'crack_flag'    => false,
                'wire_exposed_flag' => false,
                'puncture_flag' => false,
                'bulge_flag'    => false,
                'uneven_wear_flag' => false,
                'is_missing'    => false,
                'flag_status'   => V::OVERALL_OK,
                'flag_reason'   => null,
                'request_needed'=> false,
                'tire_request_id' => null,
                'remarks'       => null,
                'min_tread'     => $this->minTreadFor($assetType, $policy),
                'saved'         => false,
            ];

            if ($line['pressure_bar'] === null) {
                $line['pressure_bar'] = $line['standard_pressure'];
            }

            if (isset($saved[$line['position_id']])) {
                $savedLine = $saved[$line['position_id']];
                $line['pressure_bar']     = $this->floatOrNull($savedLine->pressure_bar);
                $line['tread_depth_mm']   = $this->floatOrNull($savedLine->tread_depth_mm);
                $line['crack_flag']       = (bool) $savedLine->crack_flag;
                $line['wire_exposed_flag']= (bool) $savedLine->wire_exposed_flag;
                $line['puncture_flag']    = (bool) $savedLine->puncture_flag;
                $line['bulge_flag']       = (bool) $savedLine->bulge_flag;
                $line['uneven_wear_flag'] = (bool) $savedLine->uneven_wear_flag;
                $line['is_missing']       = (bool) $savedLine->is_missing;
                $line['remarks']          = $savedLine->remarks;
                $line['flag_status']      = (string) $savedLine->flag_status;
                $line['flag_reason']      = $savedLine->flag_reason;
                $line['request_needed']   = (bool) $savedLine->request_needed;
                $line['tire_request_id']  = $savedLine->tire_request_id === null ? null : (int) $savedLine->tire_request_id;
                $line['saved']            = true;
                if ((bool) $savedLine->is_missing) {
                    $line['tire_id']       = null;
                    $line['assignment_id'] = null;
                    $line['serial_no']     = null;
                }
            }

            $lines[] = $line;
        }

        return [
            'vehicle'    => $vehicle,
            'asset_type' => $assetType,
            'driver'     => $this->driverForVehicle($vehicleId),
            'policy'     => $policy,
            'lines'      => $lines,
        ];
    }

    /**
     * Grid data for the create/edit form, optionally merged with a saved draft
     * and its header values.
     *
     * @return array<string, mixed>
     */
    public function formData(?int $vehicleId, ?object $header = null, array $savedLines = []): array
    {
        $empty = ['vehicle' => null, 'asset_type' => null, 'driver' => null, 'policy' => $this->policy(), 'lines' => [], 'error' => null];
        if ($vehicleId === null || $vehicleId <= 0) {
            return $empty;
        }

        $grid = $this->gridForVehicle($vehicleId, $savedLines);
        if (isset($grid['error'])) {
            return [...$empty, 'error' => $grid['error']];
        }

        if ($header !== null) {
            $grid['driver'] = [
                'employee_id' => $header->driver_employee_id === null ? null : (int) $header->driver_employee_id,
                'user_id'     => $header->driver_user_id === null ? null : (int) $header->driver_user_id,
                'name'        => null,
            ];
        }

        return $grid;
    }

    /** @return array{records: list<object>, total: int} */
    public function listChecks(array $filters = []): array
    {
        $builder = $this->db->table('tire_daily_checks c')
            ->select(
                'c.*, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.hash_id AS vehicle_hash_id, '
                . 'e.employee_number, e.job_title, '
                . "COALESCE(NULLIF(TRIM(CONCAT_WS(' ', u.first_name, u.last_name)), ''), e.employee_number, CONCAT('Employee #', e.id)) AS driver_name",
                false
            )
            ->join('vehicles v', 'v.id = c.vehicle_id', 'left')
            ->join('employees e', 'e.id = c.driver_employee_id', 'left')
            ->join('users u', 'u.id = COALESCE(c.driver_user_id, e.user_id)', 'left')
            ->where('c.deleted_at', null);

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('c.check_number', $search)
                ->orLike('v.plate_number', $search)
                ->orLike('u.first_name', $search)
                ->orLike('u.last_name', $search)
                ->orLike('e.employee_number', $search)
                ->groupEnd();
        }

        foreach ([
            'vehicle_id'          => 'c.vehicle_id',
            'driver_employee_id'  => 'c.driver_employee_id',
            'overall_status'      => 'c.overall_status',
            'status'              => 'c.status',
        ] as $key => $column) {
            $value = trim((string) ($filters[$key] ?? ''));
            if ($value !== '') {
                $builder->where($column, $value);
            }
        }

        if (($filters['date_from'] ?? '') !== '') {
            $builder->where('c.check_date >=', $filters['date_from']);
        }
        if (($filters['date_to'] ?? '') !== '') {
            $builder->where('c.check_date <=', $filters['date_to']);
        }

        $count = clone $builder;
        $total = (int) $count->countAllResults(false);
        $records = $builder->orderBy('c.check_date', 'DESC')->orderBy('c.id', 'DESC')->get()->getResult();

        return ['records' => $records, 'total' => $total];
    }

    public function findByHashId(string $hashId): ?object
    {
        if ($hashId === '') {
            return null;
        }

        return $this->db->table('tire_daily_checks c')
            ->select(
                'c.*, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.hash_id AS vehicle_hash_id, '
                . 'v.current_odometer AS vehicle_current_odometer, '
                . 't.plate_number AS trailer_plate_number, '
                . 'e.employee_number, e.job_title, '
                . "COALESCE(NULLIF(TRIM(CONCAT_WS(' ', u.first_name, u.last_name)), ''), e.employee_number, CONCAT('Employee #', e.id)) AS driver_name",
                false
            )
            ->join('vehicles v', 'v.id = c.vehicle_id', 'left')
            ->join('vehicles t', 't.id = c.trailer_id', 'left')
            ->join('employees e', 'e.id = c.driver_employee_id', 'left')
            ->join('users u', 'u.id = COALESCE(c.driver_user_id, e.user_id)', 'left')
            ->where('c.hash_id', $hashId)
            ->where('c.deleted_at', null)
            ->get()->getRow();
    }

    /** @return list<object> */
    public function itemsForCheck(int $checkId): array
    {
        return $this->db->table('tire_daily_check_items i')
            ->select('i.*, p.position_code, p.axle_type, p.side, p.asset_type AS position_asset_type, t.hash_id AS tire_hash_id, t.serial_no AS tire_serial_no')
            ->join('tire_positions p', 'p.id = i.position_id', 'left')
            ->join('tires t', 't.id = i.tire_id', 'left')
            ->where('i.daily_check_id', $checkId)
            ->orderBy('i.position_id', 'ASC')
            ->get()->getResult();
    }

    /** @return list<object> */
    public function requestsForCheck(int $checkId): array
    {
        return $this->db->table('tire_requests r')
            ->select('r.*, p.position_code, t.serial_no')
            ->join('tire_positions p', 'p.id = r.position_id', 'left')
            ->join('tires t', 't.id = r.tire_id', 'left')
            ->where('r.daily_check_id', $checkId)
            ->where('r.deleted_at', null)
            ->orderBy('r.id', 'ASC')
            ->get()->getResult();
    }

    /** @return list<object> */
    public function auditTrail(int $checkId): array
    {
        if (! $this->db->tableExists('audit_logs')) {
            return [];
        }

        return $this->db->table('audit_logs')
            ->select('audit_logs.*, u.username, u.first_name, u.last_name')
            ->join('users u', 'u.id = audit_logs.user_id', 'left')
            ->where('audit_logs.entity_type', 'TireDailyCheck')
            ->where('audit_logs.entity_id', $checkId)
            ->orderBy('audit_logs.id', 'ASC')
            ->get()->getResult();
    }

    // ---------------------------------------------------------------------
    // Flag calculation
    // ---------------------------------------------------------------------

    /**
     * Compute one line's severity from the server-side values.
     *
     * @param array<string, mixed> $line
     * @return array{status: string, reason: ?string}
     */
    public function evaluateLine(array $line, string $assetType, ?array $policy = null): array
    {
        $policy = $policy ?? $this->policy();
        $code   = (string) ($line['position_code'] ?? '');

        if (! empty($line['is_missing'])) {
            return ['status' => V::OVERALL_SAFETY_FAIL, 'reason' => sprintf('Tire missing at position %s', $code)];
        }

        $tireId = $line['tire_id'] ?? null;
        if ($tireId === null) {
            return ['status' => V::OVERALL_OK, 'reason' => null];
        }

        if (! empty($line['wire_exposed_flag']) || ! empty($line['bulge_flag'])) {
            return ['status' => V::OVERALL_SAFETY_FAIL, 'reason' => 'Wire exposed / bulge - unsafe'];
        }

        $minTread = $this->minTreadFor($assetType, $policy);
        $tread    = $this->floatOrNull($line['tread_depth_mm'] ?? null);
        if ($tread !== null && $tread < $minTread) {
            return [
                'status' => V::OVERALL_SAFETY_FAIL,
                'reason' => sprintf('Tread %s mm below %s mm', $this->formatNumber($tread), $this->formatNumber($minTread)),
            ];
        }

        $lowPressure = (float) $policy[V::POLICY_LOW_PRESSURE];
        $pressure    = $this->floatOrNull($line['pressure_bar'] ?? null);
        if ($pressure !== null && $pressure < $lowPressure) {
            return [
                'status' => V::OVERALL_WARNING,
                'reason' => sprintf('Pressure %s bar below %s bar', $this->formatNumber($pressure), $this->formatNumber($lowPressure)),
            ];
        }

        $damage = [];
        foreach (['crack_flag' => 'Crack', 'puncture_flag' => 'Puncture', 'uneven_wear_flag' => 'Uneven wear'] as $field => $label) {
            if (! empty($line[$field])) {
                $damage[] = $label;
            }
        }
        if ($damage !== []) {
            return ['status' => V::OVERALL_WARNING, 'reason' => 'Damage reported: ' . implode(', ', $damage)];
        }

        return ['status' => V::OVERALL_OK, 'reason' => null];
    }

    /**
     * @param list<array<string, mixed>> $lines
     * @return array{overall_status: string, positions_checked: int, flagged_count: int, safety_fail_count: int}
     */
    public function summarise(array $lines): array
    {
        $checked = 0;
        $flagged = 0;
        $fails   = 0;
        $hasWarning = false;

        foreach ($lines as $line) {
            if (($line['tire_id'] ?? null) !== null || ! empty($line['is_missing'])) {
                $checked++;
            }
            if (($line['flag_status'] ?? V::OVERALL_OK) !== V::OVERALL_OK) {
                $flagged++;
            }
            if (($line['flag_status'] ?? V::OVERALL_OK) === V::OVERALL_SAFETY_FAIL) {
                $fails++;
            } elseif (($line['flag_status'] ?? V::OVERALL_OK) === V::OVERALL_WARNING) {
                $hasWarning = true;
            }
        }

        $overall = $fails > 0 ? V::OVERALL_SAFETY_FAIL : ($hasWarning ? V::OVERALL_WARNING : V::OVERALL_OK);

        return [
            'overall_status'     => $overall,
            'positions_checked'  => $checked,
            'flagged_count'      => $flagged,
            'safety_fail_count'  => $fails,
        ];
    }

    // ---------------------------------------------------------------------
    // Writes
    // ---------------------------------------------------------------------

    /** @return array{success: bool, errors?: list<string>, hash_id?: string, id?: int, message?: string} */
    public function create(array $input, ?int $userId, bool $submit): array
    {
        return $this->save(null, $input, $userId, $submit);
    }

    /** @return array{success: bool, errors?: list<string>, hash_id?: string, id?: int, message?: string} */
    public function update(string $hashId, array $input, ?int $userId, bool $submit): array
    {
        return $this->save($hashId, $input, $userId, $submit);
    }

    /**
     * Submit an already saved DRAFT without resending the grid.
     *
     * @param array<string, mixed> $extra optional override_duplicate / override_reason
     */
    public function submit(string $hashId, ?int $userId, array $extra = []): array
    {
        $header = $this->findByHashId($hashId);
        if ($header === null) {
            return ['success' => false, 'errors' => ['Daily check not found.']];
        }

        $lines = $this->itemsForCheck((int) $header->id);
        $posted = [];
        foreach ($lines as $line) {
            $posted[(string) $line->position_id] = [
                'pressure_bar'       => $line->pressure_bar,
                'tread_depth_mm'     => $line->tread_depth_mm,
                'crack_flag'         => (int) $line->crack_flag,
                'wire_exposed_flag'  => (int) $line->wire_exposed_flag,
                'puncture_flag'      => (int) $line->puncture_flag,
                'bulge_flag'         => (int) $line->bulge_flag,
                'uneven_wear_flag'   => (int) $line->uneven_wear_flag,
                'is_missing'         => (int) $line->is_missing,
                'remarks'            => $line->remarks,
            ];
        }

        $input = [
            'vehicle_id'        => $header->vehicle_id,
            'trailer_id'        => $header->trailer_id,
            'driver_employee_id'=> $header->driver_employee_id,
            'check_date'        => $header->check_date,
            'odometer'          => $header->odometer,
            'location'          => $header->location,
            'remarks'           => $header->remarks,
            'lines'             => $posted,
        ];

        foreach (['override_duplicate', 'override_reason'] as $key) {
            if (array_key_exists($key, $extra)) {
                $input[$key] = $extra[$key];
            }
        }

        return $this->save($hashId, $input, $userId, true);
    }

    /**
     * @param array<string, mixed> $input
     * @return array{success: bool, errors?: list<string>, hash_id?: string, id?: int, message?: string}
     */
    private function save(?string $hashId, array $input, ?int $userId, bool $submit): array
    {
        $parsed = $this->parseHeader($input);
        if ($parsed['errors'] !== []) {
            return ['success' => false, 'errors' => $parsed['errors']];
        }

        $data = $parsed['data'];

        $this->db->transBegin();

        try {
            $existing = null;
            if ($hashId !== null) {
                $existing = $this->db->query('SELECT * FROM `tire_daily_checks` WHERE `hash_id` = ? AND `deleted_at` IS NULL FOR UPDATE', [$hashId])->getRow();
                if ($existing === null) {
                    $this->db->transRollback();

                    return ['success' => false, 'errors' => ['Daily check not found.']];
                }
                if ((string) $existing->status !== V::STATUS_DRAFT) {
                    $this->db->transRollback();

                    return ['success' => false, 'errors' => ['Only draft checks can be edited.']];
                }
            }

            $vehicle = $this->db->query('SELECT * FROM `vehicles` WHERE `id` = ? AND `deleted_at` IS NULL FOR UPDATE', [(int) $data['vehicle_id']])->getRow();
            if ($vehicle === null) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['Selected vehicle is not active.']];
            }
            if ((string) $vehicle->status !== 'active') {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['Selected vehicle is not active.']];
            }
            if (! isset(V::ASSET_TYPE_BY_VEHICLE[$vehicle->vehicle_type])) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['Vehicle type is not supported for tire daily check.']];
            }

            if ($data['trailer_id'] !== null) {
                $trailer = $this->db->table('vehicles')->where('id', $data['trailer_id'])->where('deleted_at', null)->get()->getRow();
                if ($trailer === null || $trailer->vehicle_type !== 'trailer') {
                    $this->db->transRollback();

                    return ['success' => false, 'errors' => ['The selected trailer could not be found.']];
                }
            }

            if ($data['odometer'] !== null && $vehicle->current_odometer !== null && (float) $data['odometer'] < (float) $vehicle->current_odometer) {
                $this->db->transRollback();

                return [
                    'success' => false,
                    'errors'  => [sprintf(
                        "Odometer cannot be less than the vehicle's current odometer (%s km).",
                        number_format((float) $vehicle->current_odometer, 2)
                    )],
                ];
            }

            if ($submit) {
                $duplicate = $this->db->query(
                    'SELECT id FROM `tire_daily_checks` WHERE `vehicle_id` = ? AND `check_date` = ? AND `status` = ? AND `deleted_at` IS NULL AND `id` <> ? FOR UPDATE',
                    [(int) $data['vehicle_id'], $data['check_date'], V::STATUS_SUBMITTED, $existing === null ? 0 : (int) $existing->id]
                )->getRow();

                if ($duplicate !== null) {
                    $override = ! empty($input['override_duplicate']);
                    $reason   = trim((string) ($input['override_reason'] ?? ''));
                    if (! $override || $reason === '') {
                        $this->db->transRollback();

                        return [
                            'success' => false,
                            'errors'  => [sprintf('A submitted daily check already exists for this vehicle on %s.', $data['check_date'])],
                        ];
                    }
                    $data['override_duplicate'] = true;
                    $data['override_reason']    = $reason;
                }
            }

            // Resolve the driver's user id from employees (never trust the client).
            if ($data['driver_employee_id'] !== null) {
                $employee = $this->db->table('employees')->where('id', $data['driver_employee_id'])->get()->getRow();
                if ($employee === null) {
                    $this->db->transRollback();

                    return ['success' => false, 'errors' => ['The selected driver could not be found.']];
                }
                $data['driver_user_id'] = $employee->user_id === null ? null : (int) $employee->user_id;
            } else {
                $data['driver_user_id'] = null;
            }

            $positions = $this->assignmentService->positionsForVehicle((int) $data['vehicle_id']);
            $assetType = (string) V::ASSET_TYPE_BY_VEHICLE[$vehicle->vehicle_type];
            $policy    = $this->policy();

            $errors = [];
            $lines  = $this->buildLines($input['lines'] ?? [], $positions, $assetType, $policy, $errors);
            if ($errors !== []) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => array_values(array_unique($errors))];
            }

            $summary = $this->summarise($lines);
            $now     = date('Y-m-d H:i:s');

            $header = [
                'check_date'         => $data['check_date'],
                'vehicle_id'         => (int) $data['vehicle_id'],
                'trailer_id'         => $data['trailer_id'],
                'driver_employee_id' => $data['driver_employee_id'],
                'driver_user_id'     => $data['driver_user_id'],
                'odometer'           => $data['odometer'],
                'location'           => $data['location'],
                'overall_status'     => $summary['overall_status'],
                'positions_checked'  => $summary['positions_checked'],
                'flagged_count'      => $summary['flagged_count'],
                'safety_fail_count'  => $summary['safety_fail_count'],
                'status'             => $submit ? V::STATUS_SUBMITTED : V::STATUS_DRAFT,
                'submitted_at'       => $submit ? $now : null,
                'checked_at'         => $submit ? $now : null,
                'remarks'            => $data['remarks'],
                'override_duplicate' => $data['override_duplicate'] ? 1 : 0,
                'override_reason'    => $data['override_reason'],
                'updated_by'         => $userId,
                'updated_at'         => $now,
            ];

            if ($existing !== null) {
                $header['updated_at'] = $now;
                $this->db->table('tire_daily_checks')->where('id', $existing->id)->update($header);
                $checkId = (int) $existing->id;
                $hashOut = (string) $existing->hash_id;
            } else {
                $hashOut = bin2hex(random_bytes(10));
                $header['hash_id']      = $hashOut;
                $header['check_number'] = $this->nextNumber(V::NUMBER_TYPE_CHECK, V::NUMBER_PREFIX_CHECK);
                $header['request_created'] = 0;
                $header['created_by']   = $userId;
                $header['created_at']   = $now;
                $this->db->table('tire_daily_checks')->insert($header);
                $checkId = (int) $this->db->insertID();
            }

            if ($checkId <= 0) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The daily check could not be saved.']];
            }

            $this->db->table('tire_daily_check_items')->where('daily_check_id', $checkId)->delete();

            $rows = [];
            foreach ($lines as $line) {
                $line['daily_check_id'] = $checkId;
                $line['created_at']     = $now;
                $line['updated_at']     = $now;
                $rows[] = $line;
            }
            if ($rows !== []) {
                $this->db->table('tire_daily_check_items')->insertBatch($rows);
            }

            if (! $this->db->transStatus()) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The daily check could not be saved.']];
            }

            if ($submit) {
                foreach ($lines as $line) {
                    if ($line['tire_id'] === null) {
                        continue;
                    }

                    $tireUpdate = ['latest_measurement_date' => $data['check_date']];
                    if ($line['pressure_bar'] !== null) {
                        $tireUpdate['latest_pressure_bar'] = $line['pressure_bar'];
                    }
                    if ($line['tread_depth_mm'] !== null) {
                        $tireUpdate['latest_tread_depth'] = $line['tread_depth_mm'];
                    }
                    $this->db->table('tires')->where('id', $line['tire_id'])->update($tireUpdate);
                }

                if ($data['odometer'] !== null) {
                    $this->db->query(
                        'UPDATE `vehicles` SET `current_odometer` = GREATEST(COALESCE(`current_odometer`, 0), ?) WHERE `id` = ?',
                        [(float) $data['odometer'], (int) $data['vehicle_id']]
                    );
                }
            }

            if (! $this->db->transStatus()) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The daily check could not be submitted.']];
            }

            if (! $this->db->transCommit()) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The daily check could not be saved.']];
            }

            $action = $submit ? 'SUBMIT' : ($existing === null ? 'CREATE' : 'UPDATE');
            $old = $existing === null ? null : [
                'status'        => $existing->status,
                'overall_status'=> $existing->overall_status,
                'check_date'    => $existing->check_date,
                'vehicle_id'    => (int) $existing->vehicle_id,
            ];
            $this->pendingAudits[] = [
                'entity_type' => 'TireDailyCheck',
                'entity_id'   => $checkId,
                'action'      => $action,
                'old'         => $old,
                'new'         => [
                    'check_number'     => $header['check_number'] ?? ($existing->check_number ?? null),
                    'status'           => $header['status'],
                    'overall_status'   => $header['overall_status'],
                    'vehicle_id'       => (int) $data['vehicle_id'],
                    'check_date'       => $data['check_date'],
                    'positions_checked'=> $summary['positions_checked'],
                    'flagged_count'    => $summary['flagged_count'],
                    'safety_fail_count'=> $summary['safety_fail_count'],
                ],
            ];
            $this->flushAudits();

            return [
                'success'  => true,
                'hash_id'  => $hashOut,
                'id'       => $checkId,
                'message'  => $submit ? 'Daily check submitted.' : 'Draft saved.',
            ];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->pendingAudits = [];
            log_message('error', 'Tire daily check save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The daily check could not be saved.']];
        }
    }

    /**
     * @param array<string, mixed> $posted
     * @param list<object> $positions
     * @return array{errors: list<string>, data: array<string, mixed>}
     */
    private function parseHeader(array $posted): array
    {
        $errors = [];

        $vehicleId = (int) ($posted['vehicle_id'] ?? 0);
        if ($vehicleId <= 0) {
            $errors[] = 'Vehicle is required.';
        }

        $checkDate = trim((string) ($posted['check_date'] ?? ''));
        if ($checkDate === '') {
            $errors[] = 'Check date is required.';
        } else {
            $date = DateTimeImmutable::createFromFormat('!Y-m-d', $checkDate);
            if ($date === false || $date->format('Y-m-d') !== $checkDate) {
                $errors[] = 'Check date is required.';
            } elseif ($checkDate > date('Y-m-d')) {
                $errors[] = 'Check date cannot be in the future.';
            }
        }

        $odometer = null;
        if (isset($posted['odometer']) && trim((string) $posted['odometer']) !== '') {
            if (! is_numeric($posted['odometer']) || (float) $posted['odometer'] < 0) {
                $errors[] = 'Odometer must be a non-negative number.';
            } else {
                $odometer = (float) $posted['odometer'];
            }
        }

        $trailerId = isset($posted['trailer_id']) && (int) $posted['trailer_id'] > 0 ? (int) $posted['trailer_id'] : null;
        $driverId  = isset($posted['driver_employee_id']) && (int) $posted['driver_employee_id'] > 0 ? (int) $posted['driver_employee_id'] : null;

        return [
            'errors' => $errors,
            'data'   => [
                'vehicle_id'         => $vehicleId,
                'check_date'         => $checkDate,
                'trailer_id'         => $trailerId,
                'driver_employee_id' => $driverId,
                'driver_user_id'     => null,
                'odometer'           => $odometer,
                'location'           => $this->nullableText($posted['location'] ?? null, 150),
                'remarks'            => $this->nullableText($posted['remarks'] ?? null, 2000),
                'override_duplicate' => false,
                'override_reason'    => null,
            ],
        ];
    }

    /**
     * Build one line per active position. Client-supplied tire/assignment ids
     * are ignored: fitment comes from the current ACTIVE assignment.
     *
     * @param array<int|string, array<string, mixed>> $postedLines
     * @param list<object> $positions
     * @return list<array<string, mixed>>
     */
    private function buildLines(array $postedLines, array $positions, string $assetType, array $policy, array &$errors): array
    {
        $lines = [];

        foreach ($positions as $position) {
            $positionId = (int) $position->id;
            $posted = $postedLines[$positionId] ?? $postedLines[(string) $positionId] ?? [];
            if (! is_array($posted)) {
                $posted = [];
            }

            $code       = (string) $position->position_code;
            $tireId     = $position->tire_id === null ? null : (int) $position->tire_id;
            $assignment = $position->assignment ?? null;
            $assignmentId = $position->assignment_id ?? ($assignment === null ? null : (int) $assignment->id);
            // tire_assignments has no serial_no column; the serial snapshot comes
            // from the position row (tires.serial_no via positionsForVehicle()).
            $serialNo   = $position->tire_serial_no ?? null;
            $missing    = ! empty($posted['is_missing']);

            $pressure = null;
            $tread    = null;
            $flags    = array_fill_keys(array_keys(V::DAMAGE_FLAGS), false);

            if ($missing) {
                $tireId = null;
                $assignmentId = null;
                $serialNo = null;
            } elseif ($tireId !== null) {
                $pressure = $this->nullableDecimal($posted['pressure_bar'] ?? null);
                if ($pressure === null) {
                    $errors[] = sprintf('Pressure is required for position %s.', $code);
                } elseif ($pressure < 0) {
                    $errors[] = 'Pressure cannot be negative.';
                }

                $tread = $this->nullableDecimal($posted['tread_depth_mm'] ?? null);
                if ($tread === null) {
                    $errors[] = sprintf('Tread depth is required for position %s.', $code);
                } elseif ($tread < 0) {
                    $errors[] = 'Tread depth cannot be negative.';
                }

                foreach (array_keys(V::DAMAGE_FLAGS) as $field) {
                    $flags[$field] = ! empty($posted[$field]);
                }
            }

            $line = [
                'position_code'    => $code,
                'is_missing'       => $missing ? 1 : 0,
                'tire_id'          => $tireId,
                'assignment_id'    => $assignmentId,
                'serial_no'        => $serialNo,
                'pressure_bar'     => $missing ? null : $pressure,
                'tread_depth_mm'   => $missing ? null : $tread,
                ...$flags,
            ];
            // Re-evaluate empty positions as OK with no damage fields.
            if ($tireId === null && ! $missing) {
                foreach (array_keys(V::DAMAGE_FLAGS) as $field) {
                    $line[$field] = 0;
                }
            }
            foreach (array_keys(V::DAMAGE_FLAGS) as $field) {
                $line[$field] = (int) ($line[$field] ?? 0);
            }

            $evaluation = $this->evaluateLine($line, $assetType, $policy);

            $lines[] = [
                'asset_type'               => $assetType,
                'position_id'              => $positionId,
                'tire_id'                  => $tireId,
                'assignment_id'            => $assignmentId,
                'serial_no'                => $serialNo,
                'pressure_bar'             => $missing ? null : $pressure,
                'tread_depth_mm'           => $missing ? null : $tread,
                'crack_flag'               => $line['crack_flag'],
                'wire_exposed_flag'        => $line['wire_exposed_flag'],
                'puncture_flag'            => $line['puncture_flag'],
                'bulge_flag'               => $line['bulge_flag'],
                'uneven_wear_flag'         => $line['uneven_wear_flag'],
                'is_missing'               => $missing ? 1 : 0,
                'flag_status'              => $evaluation['status'],
                'flag_reason'              => $evaluation['reason'],
                'policy_pressure_used'     => $policy[V::POLICY_STANDARD_PRESSURE],
                'policy_low_pressure_used' => $policy[V::POLICY_LOW_PRESSURE],
                'policy_min_tread_used'    => $this->minTreadFor($assetType, $policy),
                'request_needed'           => 0,
                'tire_request_id'          => null,
                'remarks'                  => $this->nullableText($posted['remarks'] ?? null, 2000),
            ];
        }

        return $lines;
    }

    /**
     * Create tire requests for flagged lines of a submitted check.
     *
     * @param list<int> $lineIds
     * @return array{success: bool, errors?: list<string>, created?: int}
     */
    public function createRequests(string $hashId, array $lineIds, bool $all, ?int $userId): array
    {
        $userId = $userId ?? $this->currentUserId();
        if ($userId === null || $userId < 1) {
            return ['success' => false, 'errors' => ['An authenticated user is required to create a tire request.']];
        }
        $this->db->transBegin();

        try {
            $header = $this->db->query('SELECT * FROM `tire_daily_checks` WHERE `hash_id` = ? AND `deleted_at` IS NULL FOR UPDATE', [$hashId])->getRow();
            if ($header === null) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['Daily check not found.']];
            }
            if ((string) $header->status !== V::STATUS_SUBMITTED) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['Requests can only be created from a submitted daily check.']];
            }

            // Serialize daily-check and self-service submissions for this vehicle so
            // both paths enforce the same one-open-request-per-position rule.
            $this->db->query('SELECT `id` FROM `vehicles` WHERE `id` = ? FOR UPDATE', [(int) $header->vehicle_id])->getRow();

            $query = $this->db->table('tire_daily_check_items')->where('daily_check_id', $header->id);
            if (! $all) {
                if ($lineIds === []) {
                    $this->db->transRollback();

                    return ['success' => false, 'errors' => ['Select at least one flagged position.']];
                }
                $query->whereIn('id', array_map('intval', $lineIds));
            }
            $items = $query->orderBy('id', 'ASC')->get()->getResult();

            $created = 0;
            $errors  = [];
            $now     = date('Y-m-d H:i:s');

            foreach ($items as $item) {
                if ((string) $item->flag_status === V::OVERALL_OK) {
                    continue;
                }
                if ((int) $item->request_needed === 1 || $item->tire_request_id !== null) {
                    $errors[] = 'This position already has a tire request.';
                    continue;
                }

                $requestType = $this->requestTypeFor($item);
                $priority    = (string) $item->flag_status === V::OVERALL_SAFETY_FAIL ? V::PRIORITY_HIGH : V::PRIORITY_MEDIUM;

                $openRequest = $this->db->table('tire_requests')
                    ->where('vehicle_id', (int) $header->vehicle_id)
                    ->where('position_id', (int) $item->position_id)
                    ->whereIn('status', ['DRAFT', 'SUBMITTED', 'INSPECTED', 'VERIFIED', 'PENDING_APPROVAL', 'APPROVED', 'IN_PROGRESS', 'REQUESTED'])
                    ->where('deleted_at', null)
                    ->get(1)->getRow();
                if ($openRequest !== null) {
                    $errors[] = 'This position already has a tire request.';
                    continue;
                }

                $requestNumber = $this->nextNumber(V::NUMBER_TYPE_REQUEST, V::NUMBER_PREFIX_REQUEST);
                $snapshot = (new TireRequestService())->snapshotFromVehiclePosition(
                    (int) $header->vehicle_id,
                    (int) $item->position_id,
                    (float) $header->odometer
                ) ?? [];
                $now = date('Y-m-d H:i:s');

                $this->db->table('tire_requests')->insert(array_merge([
                    'hash_id'             => bin2hex(random_bytes(10)),
                    'request_number'      => $requestNumber,
                    'request_date'        => $header->check_date,
                    'requested_by'        => $userId,
                    'requested_by_user_id'=> $userId,
                    'vehicle_id'          => (int) $header->vehicle_id,
                    'position_id'         => (int) $item->position_id,
                    'tire_id'             => $item->tire_id,
                    'request_type'        => $requestType,
                    'priority'            => $priority,
                    'current_odometer'    => $header->odometer,
                    'problem_description' => trim((string) ($item->flag_reason ?? '')) ?: 'Created from a submitted driver tire check.',
                    'reason'              => $item->flag_reason,
                    'flag_status'         => $item->flag_status,
                    'status'              => V::REQUEST_STATUS_REQUESTED,
                    'daily_check_id'      => (int) $header->id,
                    'daily_check_item_id' => (int) $item->id,
                    'created_by'          => $userId,
                    'updated_by'          => $userId,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ], $snapshot));
                $requestId = (int) $this->db->insertID();

                $this->db->table('tire_request_activity')->insertBatch([
                    ['request_id' => $requestId, 'action_type' => 'REQUEST_CREATED', 'field_changed' => null, 'old_value' => null, 'new_value' => null, 'comment' => 'Created from a submitted driver tire check.', 'created_by' => $userId, 'created_at' => $now],
                    ['request_id' => $requestId, 'action_type' => 'REQUEST_SUBMITTED', 'field_changed' => 'status', 'old_value' => 'DRAFT', 'new_value' => 'REQUESTED', 'comment' => null, 'created_by' => $userId, 'created_at' => $now],
                ]);
                $this->pendingAudits[] = ['entity_type' => 'TireRequest', 'entity_id' => $requestId, 'action' => 'CREATE', 'old' => null, 'new' => ['request_number' => $requestNumber, 'status' => V::REQUEST_STATUS_REQUESTED], 'user_id' => $userId];
                $this->pendingAudits[] = ['entity_type' => 'TireRequest', 'entity_id' => $requestId, 'action' => 'STATUS_CHANGE', 'old' => ['status' => 'DRAFT'], 'new' => ['status' => V::REQUEST_STATUS_REQUESTED], 'user_id' => $userId];

                $this->db->table('tire_daily_check_items')->where('id', $item->id)->update([
                    'request_needed'  => 1,
                    'tire_request_id' => $requestId,
                    'updated_at'      => $now,
                ]);
                $created++;
            }

            if ($created > 0) {
                $this->db->table('tire_daily_checks')->where('id', $header->id)->update([
                    'request_created' => 1,
                    'updated_at'      => $now,
                ]);
            }

            if (! $this->db->transStatus()) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The tire request could not be created.']];
            }
            if (! $this->db->transCommit()) {
                $this->db->transRollback();

                return ['success' => false, 'errors' => ['The tire request could not be created.']];
            }

            if ($created > 0) {
                $this->pendingAudits[] = [
                    'entity_type' => 'TireDailyCheck',
                    'entity_id'   => (int) $header->id,
                    'action'      => 'CREATE_REQUEST',
                    'old'         => null,
                    'new'         => ['created' => $created],
                ];
                $this->flushAudits();
            }

            return ['success' => true, 'created' => $created, 'errors' => $errors];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->pendingAudits = [];
            log_message('error', 'Tire daily check request creation failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire request could not be created.']];
        }
    }

    private function requestTypeFor(object $line): string
    {
        if ((int) $line->is_missing === 1
            || (int) $line->wire_exposed_flag === 1
            || (int) $line->bulge_flag === 1
            || str_starts_with((string) $line->flag_reason, 'Tread')
        ) {
            return V::REQUEST_TYPE_REPLACE;
        }

        return V::REQUEST_TYPE_INSPECTION;
    }

    // ---------------------------------------------------------------------
    // Numbering / audit
    // ---------------------------------------------------------------------

    /** SELECT ... FOR UPDATE on inventory_number_tracker(type, year). */
    private function nextNumber(string $type, string $prefix): string
    {
        $year = (int) date('Y');
        $row  = $this->db->query(
            'SELECT id, last_number FROM `inventory_number_tracker` WHERE `type` = ? AND `year` = ? FOR UPDATE',
            [$type, $year]
        )->getRow();

        if ($row === null) {
            // INSERT IGNORE keeps two concurrent first-of-year requests safe:
            // the (type, year) unique key decides the winner, then both lock it.
            $this->db->query(
                'INSERT IGNORE INTO `inventory_number_tracker` (`type`, `year`, `last_number`) VALUES (?, ?, 0)',
                [$type, $year]
            );
            $row = $this->db->query(
                'SELECT id, last_number FROM `inventory_number_tracker` WHERE `type` = ? AND `year` = ? FOR UPDATE',
                [$type, $year]
            )->getRow();
        }

        $next = (int) ($row->last_number ?? 0) + 1;
        $this->db->table('inventory_number_tracker')->where('id', $row->id)->update(['last_number' => $next]);

        return sprintf('%s-%d-%05d', $prefix, $year, $next);
    }

    private function flushAudits(): void
    {
        $rows = $this->pendingAudits;
        $this->pendingAudits = [];
        if ($rows === [] || ! $this->db->tableExists('audit_logs')) {
            return;
        }

        foreach ($rows as $row) {
            try {
                $this->db->table('audit_logs')->insert([
                    'entity_type' => $row['entity_type'],
                    'entity_id'   => $row['entity_id'],
                    'action'      => $row['action'],
                    'old_values'  => $row['old'] === null ? null : json_encode($row['old']),
                    'new_values'  => $row['new'] === null ? null : json_encode($row['new']),
                    'user_id'     => $row['user_id'] ?? $this->currentUserId(),
                    'ip_address'  => $this->clientIp(),
                    'created_at'  => date('Y-m-d H:i:s'),
                ]);
            } catch (Throwable $exception) {
                // MyISAM audit must never roll back a valid daily check.
                log_message('error', 'Tire daily check audit failed: {message}', ['message' => $exception->getMessage()]);
            }
        }
    }

    private function currentUserId(): ?int
    {
        try {
            $id = auth()->id();

            return $id === null ? null : (int) $id;
        } catch (Throwable) {
            return null;
        }
    }

    private function clientIp(): ?string
    {
        try {
            return service('request')->getIPAddress();
        } catch (Throwable) {
            return null;
        }
    }

    // ---------------------------------------------------------------------
    // Small helpers
    // ---------------------------------------------------------------------

    private function floatOrNull(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    private function nullableDecimal(mixed $value): ?float
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    private function nullableText(mixed $value, int $maxLength): ?string
    {
        $text = trim((string) $value);
        if ($text === '') {
            return null;
        }

        return mb_substr($text, 0, $maxLength);
    }

    private function formatNumber(float $value): string
    {
        return number_format($value, 2, '.', '');
    }
}
