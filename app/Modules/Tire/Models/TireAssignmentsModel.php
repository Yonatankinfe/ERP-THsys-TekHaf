<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Constants\TireAssignmentPermissions as P;
use App\Modules\Tire\Config\TireAccess as TireAccessConfig;
use CodeIgniter\Database\BaseConnection;
use Closure;
use DateTimeImmutable;
use Throwable;

/** Tire assignment data access and operations shared by assignment and master workflows. */
class TireAssignmentsModel extends TireDataModel
{
    /** Optional auth delegates keep the service testable without changing its Shield-backed default. */
    private ?Closure $permissionChecker;
    private ?Closure $currentUserIdResolver;

    private const VEHICLE_ASSET_TYPES = TireMasterValues::VEHICLE_ASSET_TYPES;

    /** Mounted lifecycle status (see TireMasterValues::MOUNTED_STATUS). */
    private const MOUNTED = TireMasterValues::MOUNTED_STATUS;

    /** @var list<array{entity_type: string, entity_id: int, action: string, old: ?array, new: ?array, user_id: ?int}> audit rows waiting for the commit */
    private array $pendingAudits = [];

    /** Nesting depth of write operations (reassign calls remove + assign). */
    private int $opDepth = 0;

    /**
     * True while the caller (Tire Master) owns the outer transaction. Audit
     * rows then stay queued until that caller commits and calls
     * flushPendingAudits() — otherwise a later rollback would leave an audit
     * row for an assignment that never happened.
     */
    private bool $externalTransaction = false;

    public function __construct(?BaseConnection $db = null, ?callable $permissionChecker = null, ?callable $currentUserIdResolver = null)
    {
        parent::__construct($db);
        $this->db = $db ?? db_connect();
        $this->permissionChecker = $permissionChecker === null ? null : Closure::fromCallable($permissionChecker);
        $this->currentUserIdResolver = $currentUserIdResolver === null ? null : Closure::fromCallable($currentUserIdResolver);
    }

    /**
     * Resolve current vehicle drivers. employee_id is the responsible driver on
     * tire_assignments and has the same meaning as tire_requests.driver_employee_id.
     *
     * @return array{source: string, selected: ?array, employees: list<array>}
     */
    public function resolveDriverForVehicle(int $vehicleId): array
    {
        if ($vehicleId < 1 || ! $this->db->tableExists('vehicle_assignments')) {
            return ['source' => 'MANUAL', 'selected' => null, 'employees' => []];
        }

        $rows = $this->db->table('vehicle_assignments va')
            ->select("e.id AS employee_id, e.employee_code, e.job_title, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, '') AS employee_name, u.username, d.title AS department_title", false)
            ->join('employees e', 'e.id = va.employee_id', 'inner')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->where('va.vehicle_id', $vehicleId)
            ->where('va.status', 'Active')
            ->where('va.return_date', null)
            ->where('va.deleted_at', null)
            ->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation'])
            ->orderBy('va.assigned_date', 'DESC')
            ->orderBy('va.id', 'DESC')
            ->get()->getResultArray();
        $employees = array_map(static fn (array $row): array => [
            'id' => (int) $row['employee_id'],
            'employee_id' => (int) $row['employee_id'],
            'employee_code' => (string) ($row['employee_code'] ?? ''),
            'employee_name' => trim((string) ($row['employee_name'] ?: $row['username'] ?: 'Not recorded')),
            'job_title' => (string) ($row['job_title'] ?? ''),
            'username' => (string) ($row['username'] ?? ''),
            'department_title' => (string) ($row['department_title'] ?? ''),
        ], $rows);
        $selected = count($employees) === 1 ? $employees[0] : null;

        return ['source' => $selected === null ? 'MANUAL' : 'AUTO', 'selected' => $selected, 'employees' => $employees];
    }

    /** @return list<array<string, mixed>> */
    public function searchAssignableEmployees(string $q, string $scope = 'transport', ?int $vehicleId = null): array
    {
        $scope = strtolower(trim($scope)) === 'all' && $this->currentUserHasPermission(P::OVERRIDE_DRIVER)
            ? 'all'
            : 'transport';
        $builder = $this->db->table('employees e')
            ->select("e.id, e.employee_code, e.job_title, TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))) AS employee_name, u.username, d.title AS department_title", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->join('departments d', 'd.id = e.department_id', 'left')
            ->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation']);
        if ($scope !== 'all') {
            $departmentIds = TireAccessConfig::transportDepartmentIds($this->db);
            if ($departmentIds === []) return [];
            $builder->whereIn('e.department_id', $departmentIds);

            // The driver picker should offer only this vehicle's active or probationary
            // drivers unless an authorized user explicitly enables overrides.
            if (($vehicleId ?? 0) > 0 && $this->db->tableExists('vehicle_assignments')) {
                $builder->distinct()
                    ->join('vehicle_assignments va', 'va.employee_id = e.id', 'inner')
                    ->where('va.vehicle_id', $vehicleId)
                    ->where('va.status', 'Active')
                    ->where('va.return_date', null)
                    ->where('va.deleted_at', null);
            }
        }
        $q = trim($q);
        if ($q !== '') {
            $builder->groupStart()
                ->like('e.employee_code', $q)
                ->orLike('u.first_name', $q)
                ->orLike('u.last_name', $q)
                ->orLike('u.username', $q)
                ->orLike('e.job_title', $q)
                ->groupEnd();
        }

        $rows = $builder->orderBy('employee_name', 'ASC')->orderBy('employee_code', 'ASC')->get(100)->getResultArray();
        return array_map(static function (array $row): array {
            $name = trim((string) ($row['employee_name'] ?? ''));
            if ($name === '') $name = trim((string) ($row['username'] ?? ''));
            if ($name === '') $name = 'Not recorded';
            $row['employee_name'] = $name;
            $row['label'] = trim((string) ($row['employee_code'] ?? '')) . ' — ' . $name
                . (($row['job_title'] ?? '') !== '' ? ' (' . $row['job_title'] . ')' : '');
            return $row;
        }, $rows);
    }

    /** @return list<array<string, mixed>> Active or probationary employees eligible for tire reassignment. */
    public function searchReassignmentEmployees(string $q): array
    {
        $builder = $this->db->table('employees e')
            ->select("e.id, e.employee_code, e.job_title, TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))) AS employee_name, u.username", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation']);

        $q = trim($q);
        if ($q !== '') {
            $builder->groupStart()
                ->like('e.employee_code', $q)
                ->orLike('u.first_name', $q)
                ->orLike('u.last_name', $q)
                ->orLike('u.username', $q)
                ->orLike('e.job_title', $q)
                ->groupEnd();
        }

        $rows = $builder->orderBy('employee_name', 'ASC')->orderBy('employee_code', 'ASC')->get(100)->getResultArray();
        return array_map(static function (array $row): array {
            $name = trim((string) ($row['employee_name'] ?? ''));
            if ($name === '') $name = trim((string) ($row['username'] ?? ''));
            if ($name === '') $name = 'Not recorded';
            $row['employee_name'] = $name;
            $row['label'] = trim((string) ($row['employee_code'] ?? '')) . ' — ' . $name
                . (($row['job_title'] ?? '') !== '' ? ' (' . $row['job_title'] . ')' : '');
            return $row;
        }, $rows);
    }

    /** @return list<array<string, mixed>> Active or probationary employees for manual assignment entry. */
    public function activeEmployeeOptions(): array
    {
        $rows = $this->db->table('employees e')
            ->select("e.id, e.employee_code, e.job_title, TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))) AS employee_name, u.username", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.deleted_at', null)
            ->whereIn('e.employment_status', ['active', 'probation'])
            ->orderBy('employee_name', 'ASC')
            ->orderBy('employee_code', 'ASC')
            ->get()->getResultArray();

        return array_map(static function (array $row): array {
            $name = trim((string) ($row['employee_name'] ?? ''));
            if ($name === '') $name = trim((string) ($row['username'] ?? ''));
            if ($name === '') $name = 'Employee #' . (int) $row['id'];
            $row['employee_name'] = $name;
            $row['label'] = $name;

            return $row;
        }, $rows);
    }

    /** Validates employee existence, active/probation status and vehicle assignment unless overridden. */
    public function validateEmployeeForAssignment(int $employeeId, int $vehicleId, bool $override): void
    {
        if ($employeeId < 1) throw new \DomainException('Responsible employee is required.');
        $employee = $this->db->table('employees')->select('id, employee_code, employment_status, deleted_at')
            ->where('id', $employeeId)->get(1)->getRow();
        if ($employee === null || $employee->deleted_at !== null) throw new \DomainException('Selected employee is not active or on probation.');
        $employmentStatus = strtolower(trim((string) $employee->employment_status));
        if ($employmentStatus === 'terminated') throw new \DomainException('Selected employee has been terminated and cannot be assigned.');
        if (! in_array($employmentStatus, ['active', 'probation'], true)) throw new \DomainException('Selected employee is not active or on probation.');

        if ($vehicleId < 1) return;
        $assigned = $this->employeeIsAssignedToVehicle($employeeId, $vehicleId);
        if ($assigned) return;
        if ($override && $this->currentUserHasPermission(P::OVERRIDE_DRIVER)) return;
        $vehicle = $this->vehicleById($vehicleId);
        throw new \DomainException(sprintf('This employee is not currently assigned to vehicle %s.', $vehicle->plate_number ?? $vehicleId));
    }

    /** @return array{id: int, employee_code: string, employee_name: string} */
    public function buildEmployeeSnapshot(int $employeeId): array
    {
        $row = $this->db->table('employees e')
            ->select("e.id, e.employee_code, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, '') AS employee_name", false)
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('e.id', $employeeId)->where('e.deleted_at', null)->get(1)->getRow();
        if ($row === null) throw new \DomainException('Selected employee is not active.');
        $name = trim((string) $row->employee_name);
        if ($name === '') $name = 'Not recorded';
        return [
            'id' => (int) $row->id,
            'employee_code' => mb_substr((string) ($row->employee_code ?? ''), 0, 50),
            'employee_name' => mb_substr($name, 0, 191),
        ];
    }

    /** Idempotent backfill; only a unique closest-prior active vehicle assignment is used. */
    public function backfillAssignmentDrivers(): array
    {
        if (! $this->db->tableExists('tire_assignments') || ! $this->db->fieldExists('employee_id', 'tire_assignments')) {
            return ['total' => 0, 'backfilled' => 0, 'left_null' => 0, 'ambiguous' => 0];
        }
        $total = (int) $this->db->table('tire_assignments')->countAllResults();
        $rows = $this->db->table('tire_assignments')->select('id, vehicle_id, installed_date')
            ->where('employee_id', null)->get()->getResult();
        $ambiguous = 0;
        foreach ($rows as $assignment) {
            if ($assignment->vehicle_id === null || $assignment->installed_date === null) continue;
            $matches = $this->db->table('vehicle_assignments va')
                ->select('va.employee_id, va.assigned_date, e.employee_code, u.first_name, u.last_name, u.username')
                ->join('employees e', 'e.id = va.employee_id', 'inner')
                ->join('users u', 'u.id = e.user_id', 'left')
                ->where('va.vehicle_id', (int) $assignment->vehicle_id)
                ->where('va.status', 'Active')->where('va.return_date', null)->where('va.deleted_at', null)
                ->where('e.deleted_at', null)->where('va.assigned_date <=', $assignment->installed_date)
                ->orderBy('va.assigned_date', 'DESC')->orderBy('va.id', 'DESC')->get()->getResult();
            if ($matches === []) continue;

            $closestDate = (string) $matches[0]->assigned_date;
            $closest = array_values(array_filter($matches, static fn (object $match): bool => (string) $match->assigned_date === $closestDate));
            if (count($closest) !== 1) {
                $ambiguous++;
                continue;
            }

            $match = $closest[0];
            $name = trim((string) ($match->first_name ?? '') . ' ' . (string) ($match->last_name ?? ''));
            if ($name === '') $name = trim((string) ($match->username ?? ''));
            $this->db->table('tire_assignments')->where('id', (int) $assignment->id)->where('employee_id', null)->update([
                'employee_id' => (int) $match->employee_id,
                'employee_code' => mb_substr((string) ($match->employee_code ?? ''), 0, 50),
                'employee_name' => mb_substr($name !== '' ? $name : 'Not recorded', 0, 191),
                'employee_source' => 'AUTO',
                'employee_override_reason' => null,
            ]);
        }
        $leftNull = (int) $this->db->table('tire_assignments')->where('employee_id', null)->countAllResults();
        // The reported backfilled total is cumulative so rerunning this idempotent
        // operation produces the same report.
        $cumulativeBackfilled = (int) $this->db->table('tire_assignments')
            ->where('employee_source', 'AUTO')->where('employee_id !=', null)->countAllResults();

        return ['total' => $total, 'backfilled' => $cumulativeBackfilled, 'left_null' => $leftNull, 'ambiguous' => $ambiguous];
    }

    /** Change the accountable driver on an active leg without closing that leg. */
    public function changeAssignmentDriver(int $assignmentId, int $newEmployeeId, string $reason): array
    {
        $reason = trim($reason);
        if (! $this->currentUserHasPermission(P::CHANGE_DRIVER)) {
            return ['success' => false, 'errors' => ['You are not authorized to change the responsible employee.']];
        }
        if ($reason === '') return ['success' => false, 'errors' => ['Handover reason is required.']];
        if ($newEmployeeId < 1) return ['success' => false, 'errors' => ['Responsible employee is required.']];

        $userId = (int) ($this->currentUserId() ?? 0);
        $this->opDepth++;
        try {
            $this->db->transBegin();
            $assignment = $this->db->query(
                'SELECT * FROM ' . $this->db->protectIdentifiers('tire_assignments') . ' WHERE id = ? AND status = ? AND deleted_at IS NULL FOR UPDATE',
                [$assignmentId, 'ACTIVE']
            )->getRow();
            if ($assignment === null) return $this->rollbackResult(['This tire assignment is no longer active.']);

            $old = [
                'employee_id' => $assignment->employee_id === null ? null : (int) $assignment->employee_id,
                'employee_code' => (string) ($assignment->employee_code ?? ''),
                'employee_name' => (string) ($assignment->employee_name ?? ''),
            ];
            $vehicleId = $assignment->vehicle_id === null ? 0 : (int) $assignment->vehicle_id;
            $isAssigned = $vehicleId > 0 && $this->employeeIsAssignedToVehicle($newEmployeeId, $vehicleId);
            $source = $vehicleId === 0 || $isAssigned ? 'MANUAL' : 'OVERRIDE';
            if (! $isAssigned && ! $this->currentUserHasPermission(P::OVERRIDE_DRIVER, $userId)) {
                $vehicle = $this->vehicleById($vehicleId);
                return $this->rollbackResult([sprintf('This employee is not currently assigned to vehicle %s.', $vehicle->plate_number ?? $vehicleId)]);
            }
            if ($source === 'OVERRIDE' && mb_strlen($reason) < 10) {
                return $this->rollbackResult(['An override reason is required (minimum 10 characters).']);
            }
            $this->validateEmployeeForAssignment($newEmployeeId, $vehicleId, $source === 'OVERRIDE');
            $snapshot = $this->buildEmployeeSnapshot($newEmployeeId);
            $saved = $this->db->table('tire_assignments')->where('id', $assignmentId)->update([
                'employee_id' => $snapshot['id'],
                'employee_code' => $snapshot['employee_code'],
                'employee_name' => $snapshot['employee_name'],
                'employee_source' => $source,
                'employee_override_reason' => $source === 'OVERRIDE' ? $reason : null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if (! $saved) return $this->rollbackResult(['The responsible employee could not be updated.']);

            $newLabel = trim($snapshot['employee_code'] . ' — ' . $snapshot['employee_name']);
            $oldLabel = trim($old['employee_code'] . ' — ' . $old['employee_name']);
            $this->createActivityLog((int) $assignment->tire_id, $assignmentId, 'DRIVER_CHANGED', 'employee_id', $oldLabel, $newLabel, $reason, $userId);
            $this->queueAudit('TireAssignment', $assignmentId, 'DRIVER_CHANGED', $old, [
                'employee_id' => $snapshot['id'],
                'employee_code' => $snapshot['employee_code'],
                'employee_name' => $snapshot['employee_name'],
                'employee_source' => $source,
                'employee_override_reason' => $source === 'OVERRIDE' ? $reason : null,
                'reason' => $reason,
            ], $userId);

            if (! $this->db->transStatus()) return $this->rollbackResult(['The responsible employee could not be updated.']);
            if (! $this->db->transCommit()) return $this->failCommit(['The responsible employee could not be updated.']);
            $this->finishOperation();

            return ['success' => true];
        } catch (\DomainException $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            return ['success' => false, 'errors' => [$exception->getMessage()]];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            log_message('error', 'Tire assignment driver change failed: {message}', ['message' => $exception->getMessage()]);
            return ['success' => false, 'errors' => ['The responsible employee could not be updated. Please try again.']];
        } finally {
            $this->opDepth--;
        }
    }

    /** Queue an audit row; it is only written after the outermost commit. */
    private function queueAudit(string $entityType, int $entityId, string $action, ?array $old, ?array $new, ?int $userId): void
    {
        $this->pendingAudits[] = ['entity_type' => $entityType, 'entity_id' => $entityId, 'action' => $action, 'old' => $old, 'new' => $new, 'user_id' => $userId];
    }

    /**
     * audit_logs is MyISAM (no transactions). Rows are written best-effort
     * AFTER the main transaction commits; a failure here is logged and never
     * affects the already-committed assignment.
     */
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
                    'entity_id' => $row['entity_id'],
                    'action' => $row['action'],
                    'old_values' => $row['old'] === null ? null : json_encode($row['old']),
                    'new_values' => $row['new'] === null ? null : json_encode($row['new']),
                    'user_id' => $row['user_id'],
                    'ip_address' => $this->clientIp(),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (Throwable $exception) {
                log_message('error', 'Tire assignment audit log failed: {message}', ['message' => $exception->getMessage()]);
            }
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

    /** Outermost write operation finished successfully: flush queued audits. */
    private function finishOperation(): void
    {
        if ($this->opDepth <= 1 && ! $this->externalTransaction) {
            $this->flushAudits();
        }
    }

    /** For callers that own the outer transaction: call after THEY commit. */
    public function flushPendingAudits(): void
    {
        $this->flushAudits();
    }

    /** Keep MyISAM audit writes queued while an enclosing workflow owns the transaction. */
    public function setCallerOwnsTransaction(bool $ownsTransaction): void
    {
        $this->externalTransaction = $ownsTransaction;
    }

    /** For callers that own the outer transaction: call after THEY roll back. */
    public function discardPendingAudits(): void
    {
        $this->pendingAudits = [];
    }

    private function discardAudits(): void
    {
        if ($this->opDepth <= 1) {
            $this->pendingAudits = [];
        }
    }

    private function failCommit(array $errors): array
    {
        $this->discardAudits();

        return ['success' => false, 'errors' => array_values($errors)];
    }

    /** @return array{records: list<object>, total: int} */
    public function listAssignments(array $filters = []): array
    {
        $builder = $this->assignmentListBuilder();
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.serial_no', $search)
                ->orLike('t.barcode', $search)
                ->orLike('ta.assignment_number', $search)
                ->orLike('v.plate_number', $search)
                ->orLike('v.brand', $search)
                ->orLike('v.model', $search)
                ->orLike('tp.position_code', $search)
                ->orLike('tp.axle_type', $search)
                ->orLike('tp.side', $search)
                ->orLike('tb.brand_name', $search)
                ->orLike('ts.tire_size', $search)
                ->orLike('ts.ply_rating', $search)
                ->orLike('ts.pattern', $search)
                ->orLike('ta.employee_code', $search)
                ->orLike('ta.employee_name', $search)
                ->orLike('ta.installed_date', $search)
                ->orLike('ta.removed_date', $search)
                ->orLike('ta.status', $search)
                ->orLike('ta.asset_type', $search)
                ->orLike('driver_user.first_name', $search)
                ->orLike('driver_user.last_name', $search)
                ->orLike('driver_user.username', $search)
                ->groupEnd();
        }
        foreach (['status' => 'ta.status', 'vehicle_id' => 'ta.vehicle_id', 'position_id' => 'ta.position_id', 'asset_type' => 'ta.asset_type', 'employee_id' => 'ta.employee_id'] as $key => $column) {
            $value = trim((string) ($filters[$key] ?? ''));
            if ($value !== '') {
                $builder->where($column, $value);
            }
        }
        if (($filters['installed_from'] ?? '') !== '') {
            $builder->where('ta.installed_date >=', $filters['installed_from']);
        }
        if (($filters['installed_to'] ?? '') !== '') {
            $builder->where('ta.installed_date <=', $filters['installed_to']);
        }

        $count = clone $builder;
        $total = (int) $count->countAllResults();
        $records = $builder->orderBy('ta.created_at', 'DESC')->get()->getResult();
        foreach ($records as $record) {
            $record->active_segment_km = $record->status === 'ACTIVE' ? $this->calculateActiveSegmentKm($record) : null;
        }

        return ['records' => $records, 'total' => $total];
    }

    /** @return list<object> */
    public function vehicleOptions(): array
    {
        if (! $this->db->tableExists('vehicles')) {
            return [];
        }

        $builder = $this->db->table('vehicles')->select('id, hash_id, plate_number, brand, model, vehicle_type, status, current_odometer');
        if ($this->db->fieldExists('deleted_at', 'vehicles')) {
            $builder->where('deleted_at', null);
        }
        if ($this->db->fieldExists('status', 'vehicles')) {
            $builder->where('status', 'active');
        }
        $rows = $builder->orderBy('plate_number', 'ASC')->get()->getResult();

        return array_values(array_filter($rows, static fn (object $row): bool => isset(self::VEHICLE_ASSET_TYPES[$row->vehicle_type])));
    }

    /** Employees present on assignment history, including terminated historical drivers. */
    public function assignmentEmployeeOptions(): array
    {
        if (! $this->db->tableExists('tire_assignments')) return [];
        $rows = $this->db->table('tire_assignments ta')
            ->select("ta.employee_id AS id, COALESCE(NULLIF(MAX(ta.employee_code), ''), NULLIF(MAX(e.employee_code), ''), 'Not recorded') AS employee_code, COALESCE(NULLIF(MAX(ta.employee_name), ''), NULLIF(MAX(u.username), ''), 'Not recorded') AS employee_name", false)
            ->join('employees e', 'e.id = ta.employee_id', 'left')
            ->join('users u', 'u.id = e.user_id', 'left')
            ->where('ta.employee_id !=', null)
            ->groupBy('ta.employee_id')
            ->orderBy('employee_name', 'ASC')->orderBy('employee_code', 'ASC')->get()->getResultArray();
        foreach ($rows as &$row) $row['label'] = trim($row['employee_code'] . ' — ' . $row['employee_name']);
        unset($row);
        return $rows;
    }

    /** @return list<object> */
    public function activePositionOptions(): array
    {
        if (! $this->db->tableExists('tire_positions')) return [];

        $positions = $this->db->table('tire_positions')->select('id, asset_type, position_code, axle_type')
            ->where('is_active', 1)->where('deleted_at', null)
            ->orderBy('asset_type', 'ASC')->orderBy('position_code', 'ASC')->get()->getResult();

        return $this->sortPositions($positions);
    }

    /** @return list<object> Tires that can be installed. */
    public function availableTires(string $search = '', int $limit = 0): array
    {
        foreach (['tires', 'tire_specifications', 'tire_brands', 'items'] as $table) {
            if (! $this->db->tableExists($table)) return [];
        }
        if (! $this->db->fieldExists('item_id', 'tire_specifications') || ! $this->db->fieldExists('category_id', 'items')) {
            return [];
        }

        $builder = $this->db->table('tires t')
            ->select('t.id, t.hash_id, t.serial_no, t.barcode, t.condition_status, t.lifecycle_status, t.long_storage_flag, t.tire_type_id, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'inner')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'inner')
            ->join('items i', 'i.id = ts.item_id', 'inner')
            ->join('item_categories ic', 'ic.id = i.category_id', 'left')
            ->whereIn('t.lifecycle_status', TireMasterValues::ASSIGNABLE_STATUSES)
            ->where('t.is_active', 1)
            ->where('t.deleted_at', null)
            ->where('ts.is_active', 1)
            ->where('ts.deleted_at', null)
            ->where('tb.is_active', 1)
            ->where('tb.deleted_at', null)
            ->where('i.is_in_active', 1)
            ->groupStart()
                ->where("LOWER(ic.name) IN ('tire','tyre','tires','tyres','tire','tyre')", null, false)
                ->orWhere("LOWER(i.category_type) IN ('tire','tyre')", null, false)
            ->groupEnd();
        if ($this->db->fieldExists('deleted_at', 'items')) $builder->where('i.deleted_at', null);
        $mounted = array_map('intval', array_column($this->db->table('tire_assignments')->select('tire_id')->where('status', 'ACTIVE')->where('deleted_at', null)->get()->getResultArray(), 'tire_id'));
        if ($mounted !== []) $builder->whereNotIn('t.id', $mounted);
        $search = trim($search);
        if ($search !== '') {
            $builder->groupStart()
                ->like('t.serial_no', $search)->orLike('t.barcode', $search)
                ->orLike('tb.brand_name', $search)->orLike('ts.tire_size', $search)
                ->groupEnd();
        }
        $builder->orderBy('t.serial_no', 'ASC');
        if ($limit > 0) $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /** @return list<object> Active positions for a vehicle, including occupancy. */
    public function positionsForVehicle(int $vehicleId): array
    {
        $vehicle = $vehicleId > 0 ? $this->vehicleById($vehicleId) : null;
        if ($vehicleId > 0 && ($vehicle === null || ! isset(self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type]))) return [];
        $assetType = $vehicle === null ? 'spare' : self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type];
        $positions = $this->db->table('tire_positions')
            ->where('asset_type', $assetType)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('position_code', 'ASC')
            ->get()->getResult();
        $positions = $this->sortPositions($positions);
        $occupied = [];
        $assignments = $this->db->table('tire_assignments ta')
            ->select('ta.id AS assignment_id, ta.position_id, ta.tire_id, t.serial_no')
            ->join('tires t', 't.id = ta.tire_id', 'left')
            ->where('ta.status', 'ACTIVE')
            ->where('ta.deleted_at', null)
            ->where('ta.vehicle_id', $vehicleId > 0 ? $vehicleId : null)
            ->get()->getResult();
        foreach ($assignments as $assignment) {
            $occupied[(int) $assignment->position_id] = $assignment;
        }

        foreach ($positions as $position) {
            $occupant = $occupied[(int) $position->id] ?? null;
            $position->is_occupied = $occupant !== null;
            $position->tire_id = $occupant === null ? null : (int) $occupant->tire_id;
            $position->assignment_id = $occupant === null ? null : (int) $occupant->assignment_id;
            $position->tire_serial_no = $occupant->serial_no ?? null;
        }

        return $positions;
    }

    /** All non-deleted position rows for the assignment picker, including incompatible and inactive rows. */
    public function assignmentPositionOptions(int $vehicleId): array
    {
        $vehicle = $vehicleId > 0 ? $this->vehicleById($vehicleId) : null;
        if ($vehicleId > 0 && ($vehicle === null || ! isset(self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type]))) return [];

        $assetType = $vehicle === null ? 'spare' : self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type];
        $positions = $this->db->table('tire_positions')
            ->select('id, asset_type, position_code, axle_type, is_active, deleted_at')
            ->where('deleted_at', null)
            ->orderBy('asset_type', 'ASC')->orderBy('position_code', 'ASC')
            ->get()->getResult();
        $assignments = $this->db->table('tire_assignments ta')
            ->select('ta.position_id, ta.tire_id, t.serial_no')
            ->join('tires t', 't.id = ta.tire_id', 'left')
            ->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
            ->where('ta.vehicle_id', $vehicleId > 0 ? $vehicleId : null)
            ->get()->getResult();
        $occupied = [];
        foreach ($assignments as $assignment) $occupied[(int) $assignment->position_id] = $assignment;

        foreach ($positions as $position) {
            $occupant = $occupied[(int) $position->id] ?? null;
            $position->is_occupied = $occupant !== null;
            $position->tire_serial_no = $occupant->serial_no ?? null;
            $position->is_compatible = (string) $position->asset_type === $assetType;
        }

        return $this->sortPositions($positions);
    }

    public function currentAssignment(int $tireId): ?object
    {
        $row = $this->assignmentListBuilder()
            ->where('ta.tire_id', $tireId)
            ->where('ta.status', 'ACTIVE')
            ->where('ta.deleted_at', null)
            ->get()->getRow();
        if ($row !== null) {
            $row->active_segment_km = $this->calculateActiveSegmentKm($row);
            $row->display_total_life_km = $this->calculateTotalTireLifeKm($tireId, $row->active_segment_km);
        }

        return $row;
    }

    public function tireByHashId(string $hashId): ?object
    {
        if (! $this->db->tableExists('tires')) return null;
        $builder = $this->db->table('tires')->where('hash_id', $hashId);
        if ($this->db->fieldExists('deleted_at', 'tires')) $builder->where('deleted_at', null);

        return $builder->get(1)->getRow();
    }
    public function assignmentByHashId(string $hashId): ?object
    {
        $row = $this->assignmentListBuilder()->where('ta.hash_id', $hashId)->get()->getRow();
        if ($row !== null && $row->status === 'ACTIVE') {
            $row->active_segment_km = $this->calculateActiveSegmentKm($row);
            $row->display_total_life_km = $this->calculateTotalTireLifeKm((int) $row->tire_id, $row->active_segment_km);
        }

        return $row;
    }

    public function vehicleByHashId(string $hashId): ?object
    {
        if (! $this->db->tableExists('vehicles')) return null;
        $builder = $this->db->table('vehicles')->where('hash_id', $hashId);
        if ($this->db->fieldExists('deleted_at', 'vehicles')) $builder->where('deleted_at', null);

        return $builder->get()->getRow();
    }

    /** Update a fleet odometer monotonically so active assignment distances stay valid. */
    public function updateVehicleCurrentOdometer(int $vehicleId, mixed $value, ?int $userId = null): array
    {
        if (! is_numeric($value) || (float) $value < 0) return ['success' => false, 'errors' => ['Enter a valid non-negative odometer.']];
        $this->opDepth++;
        try {
            $this->db->transBegin();
            $vehicle = $this->lockedRow('vehicles', $vehicleId);
            if ($vehicle === null || ($vehicle->deleted_at ?? null) !== null || ($vehicle->status ?? 'active') !== 'active') {
                return $this->rollbackResult(['The selected vehicle could not be found or is inactive.']);
            }
            $old = $vehicle->current_odometer === null ? null : (float) $vehicle->current_odometer;
            $new = (float) $value;
            if ($old !== null && $new < $old) {
                return $this->rollbackResult(['Current odometer cannot be lower than the saved vehicle odometer.']);
            }
            if ($old !== null && $new === $old) {
                $this->db->transRollback();

                return ['success' => true];
            }
            $saved = $this->db->table('vehicles')->where('id', $vehicleId)->update(['current_odometer' => $new]);
            if (! $saved) return $this->rollbackResult(['Vehicle odometer could not be updated.']);

            // One insert-only timeline row per tire currently mounted on this vehicle.
            $mounted = $this->db->table('tire_assignments')->select('id, tire_id')
                ->where('vehicle_id', $vehicleId)->where('status', 'ACTIVE')->where('deleted_at', null)->get()->getResult();
            foreach ($mounted as $row) {
                $this->createActivityLog((int) $row->tire_id, (int) $row->id, 'ODOMETER_UPDATED', 'current_odometer', $old, $new, 'Vehicle odometer updated to ' . number_format($new, 2) . ' km', $userId);
            }
            $this->queueAudit('Vehicle', $vehicleId, 'ODOMETER_UPDATE', ['current_odometer' => $old], ['current_odometer' => $new], $userId);

            if (! $this->db->transStatus()) return $this->rollbackResult(['Vehicle odometer could not be updated.']);
            if (! $this->db->transCommit()) return $this->failCommit(['Vehicle odometer could not be updated.']);
            $this->finishOperation();

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            log_message('error', 'Vehicle tire odometer update failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['Vehicle odometer could not be updated.']];
        } finally {
            $this->opDepth--;
        }
    }

    /** @return list<object> */
    public function assignmentHistory(int $tireId): array
    {
        return $this->assignmentListBuilder()
            ->where('ta.tire_id', $tireId)
            ->orderBy('ta.installed_date', 'DESC')
            ->orderBy('ta.id', 'DESC')
            ->get()->getResult();
    }

    public function vehicleCard(int $vehicleId): ?array
    {
        $vehicle = $this->vehicleById($vehicleId);
        if ($vehicle === null || ! isset(self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type])) {
            return null;
        }

        $positions = $this->positionsForVehicle($vehicleId);
        $mismatches = $this->axleMismatchPositions($vehicleId);
        $assetType = self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type];
        $driverResolution = $this->resolveDriverForVehicle($vehicleId);
        foreach ($positions as $position) {
            $position->axle_number = preg_match('/^(\d+)-/', (string) $position->position_code, $axleMatch) ? (int) $axleMatch[1] : null;
            $position->badges = ['axle_mismatch' => null, 'long_stored' => false, 'low_tread' => false];
            if ($position->is_occupied) {
                $assignment = $this->currentAssignment((int) $position->tire_id);
                $position->assignment = $assignment;
                $position->segment_km = $assignment->active_segment_km ?? 0;
                $position->total_life_km = $assignment->display_total_life_km ?? 0;
                $position->badges = [
                    'axle_mismatch' => $mismatches[(int) $position->id] ?? null,
                    'long_stored' => $assignment !== null && (int) $assignment->long_storage_flag === 1,
                    'low_tread' => $assignment !== null && $this->isTreadBelowMinimum($assignment->latest_tread_depth === null ? null : (float) $assignment->latest_tread_depth, $assetType),
                ];
            } else {
                $position->assignment = null;
                $position->segment_km = 0;
                $position->total_life_km = 0;
            }
        }

        return [
            'vehicle' => $vehicle,
            'responsible_driver' => $driverResolution['selected'],
            'responsible_drivers' => $driverResolution['employees'],
            'asset_type' => self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type],
            'positions' => $positions,
            'occupied_count' => count(array_filter($positions, static fn (object $position): bool => (bool) $position->is_occupied)),
            'empty_count' => count(array_filter($positions, static fn (object $position): bool => ! $position->is_occupied)),
        ];
    }

    /**
     * Assign a tire to a vehicle position (rules R1-R9).
     *
     * @return array{success: bool, errors?: list<string>, warnings?: list<string>, requires_ack?: bool, hash_id?: string}
     */
    public function assignTire(array $input, ?int $userId, bool $fromTireMaster = false, ?int $knownTireId = null, bool $allowUnassignedDriver = false): array
    {
        $p = $this->parseAssignmentInput($input, $knownTireId, true);
        if ($p['errors'] !== []) return ['success' => false, 'errors' => $p['errors']];

        $previousExternalTransaction = $this->externalTransaction;
        $this->opDepth++;
        if ($fromTireMaster) $this->externalTransaction = true;
        try {
            $this->db->transBegin();
            // Fixed lock order (tire -> vehicle -> position) so concurrent requests cannot deadlock.
            $tire = $this->lockedRow('tires', (int) $p['tire_id']);
            $vehicle = $p['vehicle_id'] === null ? null : $this->lockedRow('vehicles', (int) $p['vehicle_id']);
            $position = $this->lockedRow('tire_positions', (int) $p['position_id']);
            if ($tire === null || $position === null || ($p['vehicle_id'] !== null && $vehicle === null)) {
                return $this->rollbackResult(['The selected tire, vehicle, or position could not be found.']);
            }

            $evaluation = $this->evaluateAssignment($tire, $vehicle, $position, $p, $fromTireMaster);
            if ($evaluation['errors'] !== []) {
                return $this->rollbackResult($evaluation['errors'], $evaluation['warnings'], $evaluation['requires_ack']);
            }

            try {
                $driver = $this->resolveAssignmentDriver($p, $vehicle, $position, $userId, $fromTireMaster, $allowUnassignedDriver);
            } catch (\DomainException $exception) {
                return $this->rollbackResult([$exception->getMessage()]);
            }

            $tireId = (int) $tire->id;
            if ($driver['employee_id'] !== null && $this->db->table('tire_assignments')
                ->where('tire_id', $tireId)
                ->where('employee_id', $driver['employee_id'])
                ->where('installed_date', $p['installed_date'])
                ->countAllResults() > 0) {
                return $this->rollbackResult(['This employee is already recorded for this tire on the selected installed date.']);
            }
            $hashId = bin2hex(random_bytes(16));
            $number = $this->nextAssignmentNumber();
            $now = date('Y-m-d H:i:s');
            $assignmentRow = [
                'hash_id' => $hashId,
                'assignment_number' => $number,
                'tire_id' => $tireId,
                'vehicle_id' => $p['vehicle_id'],
                'position_id' => $p['position_id'],
                'asset_type' => (string) $position->asset_type,
                'status' => 'ACTIVE',
                'assignment_reason' => $p['reason'],
                'installed_date' => $p['installed_date'],
                'installed_odometer' => $p['installed_odometer'],
                'employee_id' => $driver['employee_id'],
                'employee_code' => $driver['employee_code'],
                'employee_name' => $driver['employee_name'],
                'employee_source' => $driver['employee_source'],
                'employee_override_reason' => $driver['employee_override_reason'],
                'pressure_at_install' => $p['pressure'],
                'tread_at_install' => $p['tread'],
                'assigned_by' => $userId,
                'remarks' => $p['remarks'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
            if ($this->db->fieldExists('request_id', 'tire_assignments') && ($requestId = $this->positiveInt($input['request_id'] ?? null)) !== null) {
                $assignmentRow['request_id'] = $requestId;
            }
            if ($this->db->fieldExists('work_order_id', 'tire_assignments') && ($workOrderId = $this->positiveInt($input['work_order_id'] ?? null)) !== null) {
                $assignmentRow['work_order_id'] = $workOrderId;
            }
            $this->db->table('tire_assignments')->insert($assignmentRow);
            $assignmentId = (int) $this->db->insertID();
            if ($assignmentId <= 0) return $this->rollbackResult(['The tire assignment could not be saved.']);

            $oldStatus = (string) $tire->lifecycle_status;
            $this->syncTireSnapshot($tireId, $assignmentId, $p['vehicle_id'], (int) $p['position_id'], $p['installed_date'], $p['installed_odometer'], $p['pressure'], $p['tread']);
            if ($p['vehicle_id'] !== null) $this->updateVehicleOdometer((int) $p['vehicle_id'], $p['installed_odometer']);
            if ($oldStatus !== self::MOUNTED) $this->recordStatusHistory($tireId, $oldStatus, self::MOUNTED, $p['reason'] ?? 'Tire assigned', $userId, $assignmentId);

            $this->createActivityLog($tireId, $assignmentId, 'TIRE_ASSIGNED', 'assignment_number', null, $number, $p['reason'], $userId);
            if ($driver['employee_id'] !== null) {
                $driverAction = $driver['employee_source'] === 'OVERRIDE' ? 'DRIVER_OVERRIDE' : 'DRIVER_ASSIGNED';
                $this->createActivityLog(
                    $tireId,
                    $assignmentId,
                    $driverAction,
                    'employee_id',
                    null,
                    trim($driver['employee_code'] . ' — ' . $driver['employee_name']),
                    $driver['employee_override_reason'] ?? ('Responsible employee assigned (' . $driver['employee_source'] . ').'),
                    $userId
                );
            }
            if ($oldStatus !== self::MOUNTED) $this->createActivityLog($tireId, $assignmentId, 'STATUS_CHANGED', 'lifecycle_status', $oldStatus, self::MOUNTED, 'Tire assigned', $userId);
            if ($p['tread'] !== null && ($tire->latest_tread_depth === null || (float) $tire->latest_tread_depth !== $p['tread'])) $this->createActivityLog($tireId, $assignmentId, 'FIELD_EDITED', 'latest_tread_depth', $tire->latest_tread_depth, $p['tread'], 'Tread measured at installation', $userId);
            if ($p['pressure'] !== null && ($tire->latest_pressure_bar === null || (float) $tire->latest_pressure_bar !== $p['pressure'])) $this->createActivityLog($tireId, $assignmentId, 'FIELD_EDITED', 'latest_pressure_bar', $tire->latest_pressure_bar, $p['pressure'], 'Pressure measured at installation', $userId);
            foreach ($evaluation['notes'] as $note) {
                $this->createActivityLog($tireId, $assignmentId, $note['action'], $note['field'], $note['old'] ?? null, $note['new'] ?? null, $note['comment'], $userId);
            }

            $this->queueAudit('Tire', $tireId, 'ASSIGN', ['lifecycle_status' => $oldStatus], [
                'assignment_id' => $assignmentId,
                'assignment_number' => $number,
                'vehicle_id' => $p['vehicle_id'],
                'position_id' => $p['position_id'],
                'installed_date' => $p['installed_date'],
                'installed_odometer' => $p['installed_odometer'],
                'employee_id' => $driver['employee_id'],
                'employee_code' => $driver['employee_code'],
                'employee_name' => $driver['employee_name'],
                'employee_source' => $driver['employee_source'],
                'lifecycle_status' => self::MOUNTED,
            ], $userId);

            if (! $this->db->transStatus()) return $this->rollbackResult(['The tire assignment could not be saved. Please try again.']);
            if (! $this->db->transCommit()) return $this->failCommit(['The tire assignment could not be saved. Please try again.']);
            $this->finishOperation();

            return ['success' => true, 'hash_id' => $hashId, 'warnings' => $evaluation['warnings']];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            log_message('error', 'Tire assignment failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire assignment could not be saved. Please try again.']];
        } finally {
            $this->opDepth--;
            $this->externalTransaction = $previousExternalTransaction;
        }
    }

    /**
     * Pre-submit validation for the live UI. Runs exactly the same rule set as
     * assignTire() (evaluateAssignment) but writes nothing and takes no locks.
     *
     * @return array{ready: bool, errors: list<string>, warnings: list<string>, requires_ack: bool, axle: ?int, neighbours: list<string>}
     */
    public function previewAssignment(array $input): array
    {
        $empty = ['ready' => false, 'errors' => [], 'warnings' => [], 'requires_ack' => false, 'axle' => null, 'neighbours' => []];
        $p = $this->parseAssignmentInput($input, null, false);
        if ($p['tire_id'] === null || $p['position_id'] === null) return $empty;

        $tire = $this->db->table('tires')->where('id', $p['tire_id'])->get()->getRow();
        $position = $this->db->table('tire_positions')->where('id', $p['position_id'])->get()->getRow();
        $vehicle = $p['vehicle_id'] === null ? null : $this->db->table('vehicles')->where('id', $p['vehicle_id'])->get()->getRow();
        if ($tire === null || $position === null || ($p['vehicle_id'] !== null && $vehicle === null)) {
            return [...$empty, 'errors' => ['The selected tire, vehicle, or position could not be found.']];
        }

        $reassignHash = trim((string) ($input['reassign_hash'] ?? ''));
        if ($reassignHash !== '') {
            $own = $this->db->table('tire_assignments')->where('hash_id', $reassignHash)->where('tire_id', $p['tire_id'])->where('status', 'ACTIVE')->where('deleted_at', null)->countAllResults();
            $p['ignore_active'] = $own > 0;
        }
        $evaluation = $this->evaluateAssignment($tire, $vehicle, $position, $p, false);
        $axle = $vehicle === null ? null : $this->validateSameAxleCompatibility($tire, (int) $vehicle->id, (string) $position->position_code, $p['ack']);
        $driverErrors = [];
        try {
            $this->resolveAssignmentDriver($p, $vehicle, $position, (int) ($this->currentUserId() ?? 0));
        } catch (\DomainException $exception) {
            $driverErrors[] = $exception->getMessage();
        }
        $errors = array_values(array_unique([...$p['errors'], ...$evaluation['errors'], ...$driverErrors]));

        return [
            'ready' => $errors === [],
            'errors' => $errors,
            'warnings' => $evaluation['warnings'],
            'requires_ack' => $evaluation['requires_ack'],
            'axle' => $axle['axle'] ?? null,
            'neighbours' => $axle['neighbours'] ?? [],
        ];
    }

    /**
     * Normalise raw form input. $strict adds the "is required" messages
     * (assign); the live preview passes false so it stays quiet until filled.
     *
     * @return array{errors: list<string>, tire_id: ?int, vehicle_id: ?int, position_id: ?int, installed_date: string, installed_odometer: ?float, pressure: ?float, tread: ?float, reason: ?string, remarks: ?string, ack: bool, approved: bool, strict: bool}
     */
    private function parseAssignmentInput(array $input, ?int $knownTireId, bool $strict): array
    {
        $errors = [];
        $tireId = $knownTireId ?? $this->positiveInt($input['tire_id'] ?? null);
        $vehicleId = $this->positiveInt($input['vehicle_id'] ?? null);
        $positionId = $this->positiveInt($input['position_id'] ?? null);
        if ($strict && $tireId === null) $errors[] = 'Tire is required.';
        if ($strict && $positionId === null) $errors[] = 'Position is required.';

        $installedDate = trim((string) ($input['installed_date'] ?? ''));
        if ($installedDate === '') {
            if ($strict) $errors[] = 'Installed date is required.';
        } elseif (! $this->validDate($installedDate)) {
            $errors[] = 'Installed date is invalid.';
        } elseif ($installedDate > date('Y-m-d')) {
            $errors[] = 'Installed date cannot be in the future.';
        }

        $numberErrors = [];
        $odometer = $this->positiveNumberOrNull($input['installed_odometer'] ?? null, $numberErrors, 'Installed odometer');
        $pressure = $this->positiveNumberOrNull($input['pressure_at_install'] ?? null, $numberErrors, 'Pressure at installation');
        $tread = $this->positiveNumberOrNull($input['tread_at_install'] ?? null, $numberErrors, 'Tread at installation');

        return [
            'errors' => [...$errors, ...$numberErrors],
            'tire_id' => $tireId,
            'vehicle_id' => $vehicleId,
            'position_id' => $positionId,
            'installed_date' => $installedDate,
            'installed_odometer' => $odometer,
            'pressure' => $pressure,
            'tread' => $tread,
            'reason' => $this->nullableText($input['assignment_reason'] ?? null),
            'remarks' => $this->nullableText($input['remarks'] ?? null),
            'employee_id' => $this->positiveInt($input['employee_id'] ?? $input['driver_employee_id'] ?? null),
            'employee_source' => strtoupper(trim((string) ($input['employee_source'] ?? 'MANUAL'))),
            'employee_override_reason' => $this->nullableText($input['employee_override_reason'] ?? null),
            'ack' => ($input['axle_mismatch_ack'] ?? '') === '1',
            'approved' => ($input['long_storage_approved'] ?? '') === '1',
            'strict' => $strict,
        ];
    }

    /**
     * Every business rule that decides whether a tire may be mounted (R1-R8).
     * Used verbatim by assignTire() (on locked rows) and previewAssignment().
     *
     * @return array{errors: list<string>, warnings: list<string>, notes: list<array{action: string, field: ?string, comment: string, old?: mixed, new?: mixed}>, requires_ack: bool}
     */
    private function evaluateAssignment(object $tire, ?object $vehicle, object $position, array $p, bool $fromTireMaster): array
    {
        $errors = $this->validateTireAvailability($tire, $fromTireMaster, (bool) ($p['ignore_active'] ?? false));
        $warnings = [];
        $notes = [];
        $requiresAck = false;
        $vehicleId = $vehicle === null ? null : (int) $vehicle->id;
        $vehicleAsset = $vehicle === null ? 'spare' : (self::VEHICLE_ASSET_TYPES[$vehicle->vehicle_type] ?? null);

        if ($position->asset_type === 'spare' && $vehicle !== null) $errors[] = 'Spare tire positions cannot be linked to a vehicle.';
        if ($position->asset_type !== 'spare' && $vehicle === null) $errors[] = 'Vehicle is required.';
        if ($vehicle !== null && $vehicleAsset === null) $errors[] = 'This vehicle type cannot be used for tire assignment.';
        if ($vehicle !== null && ((string) ($vehicle->status ?? '') !== 'active' || ($vehicle->deleted_at ?? null) !== null)) $errors[] = 'Selected vehicle is not active.';

        $errors = [...$errors, ...$this->validateVehiclePositionMatch($vehicleAsset, $position)];
        $errors = [...$errors, ...$this->validatePositionAvailability((int) $position->id, $vehicleId)];

        $currentOdometer = $vehicle?->current_odometer === null ? null : (float) $vehicle->current_odometer;
        if ($position->asset_type !== 'spare' && $p['installed_odometer'] === null && $p['strict']) $errors[] = 'Installed odometer is required.';
        if ($currentOdometer !== null && $p['installed_odometer'] !== null && $p['installed_odometer'] < $currentOdometer) {
            $errors[] = sprintf('Installed odometer cannot be less than the vehicle current odometer (%s).', number_format($currentOdometer, 2));
        }

        if ($vehicleId !== null) {
            $axle = $this->validateSameAxleCompatibility($tire, $vehicleId, (string) $position->position_code, $p['ack']);
            $errors = [...$errors, ...$axle['errors']];
            $warnings = [...$warnings, ...$axle['warnings']];
            $notes = [...$notes, ...$axle['notes']];
            $requiresAck = $axle['requires_ack'];
        }
        $errors = [...$errors, ...$this->validateAxleSuitability($tire, $position)];

        $long = $this->validateLongStoredRule($tire, $vehicleAsset, $p['approved']);
        $errors = [...$errors, ...$long['errors']];
        $warnings = [...$warnings, ...$long['warnings']];
        $notes = [...$notes, ...$long['notes']];

        return ['errors' => array_values(array_unique($errors)), 'warnings' => array_values(array_unique($warnings)), 'notes' => $notes, 'requires_ack' => $requiresAck];
    }

    /** @return array{success: bool, errors?: list<string>} */
    public function removeTire(string $hashId, array $input, ?int $userId): array
    {
        $errors = [];
        $removedDate = trim((string) ($input['removed_date'] ?? ''));
        if ($removedDate === '') {
            $errors[] = 'Removed date is required.';
        } elseif (! $this->validDate($removedDate)) {
            $errors[] = 'Removed date is invalid.';
        } elseif ($removedDate > date('Y-m-d')) {
            $errors[] = 'Removed date cannot be in the future.';
        }
        $removedOdometer = $this->positiveNumberOrNull($input['removed_odometer'] ?? null, $errors, 'Removed odometer');
        $reason = $this->nullableText($input['removal_reason'] ?? null);
        $condition = strtoupper(trim((string) ($input['condition_after_removal'] ?? '')));
        if ($reason === null) $errors[] = 'Removal reason is required.';
        if (! in_array($condition, TireMasterValues::CONDITION_STATUSES, true)) $errors[] = 'Condition after removal is required.';
        $pressure = $this->positiveNumberOrNull($input['pressure_at_removal'] ?? null, $errors, 'Pressure at removal');
        $tread = $this->positiveNumberOrNull($input['tread_at_removal'] ?? null, $errors, 'Tread at removal');
        $remarks = $this->nullableText($input['remarks'] ?? null);
        if ($errors !== []) return ['success' => false, 'errors' => $errors];

        $this->opDepth++;
        try {
            $this->db->transBegin();
            $assignment = $this->db->query('SELECT * FROM tire_assignments WHERE hash_id = ? AND deleted_at IS NULL FOR UPDATE', [$hashId])->getRow();
            if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->rollbackResult(['This tire assignment is no longer active.']);
            $tire = $this->lockedRow('tires', (int) $assignment->tire_id);
            $vehicle = $assignment->vehicle_id === null ? null : $this->lockedRow('vehicles', (int) $assignment->vehicle_id);
            if ($tire === null) return $this->rollbackResult(['The tire linked to this assignment could not be found.']);
            if ($removedDate < $assignment->installed_date) $errors[] = 'Removed date cannot be before the installed date.';
            if ($vehicle !== null && $removedOdometer === null) $errors[] = 'Removed odometer is required.';
            if ($removedOdometer !== null && $assignment->installed_odometer !== null && $removedOdometer < (float) $assignment->installed_odometer) {
                $errors[] = 'Removed odometer cannot be less than the installed odometer.';
            }
            if ($errors !== []) return $this->rollbackResult($errors);

            $segmentKm = $removedOdometer !== null && $assignment->installed_odometer !== null
                ? max(0, $removedOdometer - (float) $assignment->installed_odometer)
                : 0.0;
            $oldStatus = (string) $tire->lifecycle_status;
            $newStatus = TireMasterValues::STATUS_AFTER_REMOVAL[$condition];
            $now = date('Y-m-d H:i:s');
            $this->db->table('tire_assignments')->where('id', $assignment->id)->update([
                'status' => 'CLOSED',
                'removed_date' => $removedDate,
                'removed_odometer' => $removedOdometer,
                'removal_reason' => $reason,
                'condition_after_removal' => $condition,
                'pressure_at_removal' => $pressure,
                'tread_at_removal' => $tread,
                'segment_km' => $segmentKm,
                'removed_by' => $userId,
                'remarks' => $remarks ?? $assignment->remarks,
                'updated_at' => $now,
            ]);
            $oldTotalLife = (float) ($tire->total_life_km ?? 0);
            $newTotalLife = $oldTotalLife + $segmentKm;
            $tireData = [
                'lifecycle_status' => $newStatus,
                'condition_status' => $condition,
                'total_life_km' => $newTotalLife,
                'latest_measurement_date' => $removedDate,
                'updated_by' => $userId,
                'updated_at' => $now,
            ];
            foreach (['current_assignment_id', 'current_vehicle_id', 'current_position_id', 'current_installed_date', 'current_installed_odometer', 'installed_date', 'installed_odometer_km'] as $field) {
                if ($this->db->fieldExists($field, 'tires')) $tireData[$field] = null;
            }
            if ($tread !== null) $tireData['latest_tread_depth'] = $tread;
            if ($pressure !== null) $tireData['latest_pressure_bar'] = $pressure;
            $this->db->table('tires')->where('id', $tire->id)->update($tireData);
            if ($vehicle !== null) $this->updateVehicleOdometer((int) $vehicle->id, $removedOdometer);
            $this->recordStatusHistory((int) $tire->id, $oldStatus, $newStatus, $reason, $userId, (int) $assignment->id);

            $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'TIRE_REMOVED', 'segment_km', null, $segmentKm, $reason, $userId);
            if ($oldStatus !== $newStatus) $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'STATUS_CHANGED', 'lifecycle_status', $oldStatus, $newStatus, $reason, $userId);
            if ((string) $tire->condition_status !== $condition) $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'CONDITION_CHANGED', 'condition_status', $tire->condition_status, $condition, $reason, $userId);
            if ($newTotalLife !== $oldTotalLife) $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'FIELD_EDITED', 'total_life_km', $oldTotalLife, $newTotalLife, 'Assignment kilometers added to tire life', $userId);
            if ($tread !== null && ($tire->latest_tread_depth === null || (float) $tire->latest_tread_depth !== $tread)) $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'FIELD_EDITED', 'latest_tread_depth', $tire->latest_tread_depth, $tread, 'Tread measured at removal', $userId);
            if ($pressure !== null && ($tire->latest_pressure_bar === null || (float) $tire->latest_pressure_bar !== $pressure)) $this->createActivityLog((int) $tire->id, (int) $assignment->id, 'FIELD_EDITED', 'latest_pressure_bar', $tire->latest_pressure_bar, $pressure, 'Pressure measured at removal', $userId);

            $this->queueAudit('Tire', (int) $tire->id, 'REMOVE', [
                'lifecycle_status' => $oldStatus,
                'assignment_id' => (int) $assignment->id,
                'total_life_km' => $oldTotalLife,
            ], [
                'lifecycle_status' => $newStatus,
                'condition_after_removal' => $condition,
                'removed_date' => $removedDate,
                'removed_odometer' => $removedOdometer,
                'segment_km' => $segmentKm,
                'total_life_km' => $newTotalLife,
            ], $userId);

            if (! $this->db->transStatus()) return $this->rollbackResult(['The tire could not be removed from this position. Please try again.']);
            if (! $this->db->transCommit()) return $this->failCommit(['The tire could not be removed from this position. Please try again.']);
            $this->finishOperation();

            return ['success' => true];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            log_message('error', 'Tire removal failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire could not be removed from this position. Please try again.']];
        } finally {
            $this->opDepth--;
        }
    }

    /**
     * Reassign = close the old assignment + open the new one, atomically (R11).
     * Removal fields and install fields arrive together in $input.
     *
     * @return array{success: bool, errors?: list<string>, warnings?: list<string>, requires_ack?: bool, hash_id?: ?string}
     */
    public function reassignTire(string $hashId, array $input, ?int $userId): array
    {
        $this->opDepth++;
        try {
            $this->db->transBegin();
            $assignment = $this->db->query('SELECT * FROM tire_assignments WHERE hash_id = ? AND deleted_at IS NULL FOR UPDATE', [$hashId])->getRow();
            if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->rollbackResult(['The active tire assignment could not be found.']);
            $before = $this->assignmentListBuilder()->where('ta.id', (int) $assignment->id)->get()->getRow();

            $removed = $this->removeTire($hashId, $input, $userId);
            if (! $removed['success']) return $this->rollbackResult($removed['errors'] ?? ['The current tire assignment could not be closed.']);

            $input['tire_id'] = (int) $assignment->tire_id;
            $assigned = $this->assignTire($input, $userId, false, null, true);
            if (! $assigned['success']) {
                return $this->rollbackResult($assigned['errors'] ?? ['The replacement assignment could not be created.'], $assigned['warnings'] ?? [], (bool) ($assigned['requires_ack'] ?? false));
            }

            $after = $this->assignmentListBuilder()->where('ta.hash_id', (string) ($assigned['hash_id'] ?? ''))->get()->getRow();
            $label = static fn (?object $row): ?string => $row === null ? null : trim(($row->plate_number ?? 'Spare') . ' / ' . ($row->position_code ?? ''));
            $this->createActivityLog((int) $assignment->tire_id, $after === null ? null : (int) $after->id, 'TIRE_REASSIGNED', 'position', $label($before), $label($after), $this->nullableText($input['assignment_reason'] ?? null) ?? $this->nullableText($input['removal_reason'] ?? null), $userId);
            $this->queueAudit('Tire', (int) $assignment->tire_id, 'REASSIGN', ['position' => $label($before)], ['position' => $label($after)], $userId);

            if (! $this->db->transStatus()) return $this->rollbackResult(['The tire could not be reassigned. Please try again.']);
            if (! $this->db->transCommit()) return $this->failCommit(['The tire could not be reassigned. Please try again.']);
            $this->finishOperation();

            return ['success' => true, 'hash_id' => $assigned['hash_id'] ?? null, 'warnings' => $assigned['warnings'] ?? []];
        } catch (Throwable $exception) {
            $this->db->transRollback();
            $this->discardAudits();
            log_message('error', 'Tire reassignment failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'errors' => ['The tire could not be reassigned. Please try again.']];
        } finally {
            $this->opDepth--;
        }
    }

    /** R1 + R3: tire exists, is active and is in an assignable status with no ACTIVE assignment. @return list<string> */
    public function validateTireAvailability(object $tire, bool $fromTireMaster = false, bool $ignoreActive = false): array
    {
        $errors = [];
        // $ignoreActive: live preview of a REASSIGN, where the tire is still mounted until submit.
        $active = $ignoreActive ? null : $this->db->table('tire_assignments ta')
            ->select('v.plate_number, tp.position_code')
            ->join('vehicles v', 'v.id = ta.vehicle_id', 'left')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'left')
            ->where('ta.tire_id', $tire->id)->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
            ->get()->getRow();
        if ($active !== null) {
            $errors[] = sprintf('This tire is already mounted on %s / position %s. Remove or reassign it first.', $active->plate_number ?? 'spare stock', $active->position_code ?? '-');
        } else {
            $statusOk = in_array($tire->lifecycle_status, TireMasterValues::ASSIGNABLE_STATUSES, true)
                || (($fromTireMaster || $ignoreActive) && in_array($tire->lifecycle_status, TireMasterValues::MOUNTED_STATUSES, true));
            if ((int) $tire->is_active !== 1 || $tire->deleted_at !== null || ! $statusOk) {
                $errors[] = 'This tire is not available for assignment.';
            }
        }

        $specificationId = (int) ($tire->tire_type_id ?? 0);
        if ($specificationId > 0) {
            $spec = $this->db->table('tire_specifications ts')
                ->select('ts.is_active AS specification_active, ts.deleted_at AS specification_deleted_at, ts.item_id, tb.is_active AS brand_active, tb.deleted_at AS brand_deleted_at, i.is_in_active AS item_active, i.deleted_at AS item_deleted_at, i.category_type, ic.name AS item_category_name')
                ->join('tire_brands tb', 'tb.id = ts.brand_id', 'left')
                ->join('items i', 'i.id = ts.item_id', 'left')
                ->join('item_categories ic', 'ic.id = i.category_id', 'left')
                ->where('ts.id', $specificationId)->get()->getRow();
            if ($spec === null || (int) $spec->specification_active !== 1 || $spec->specification_deleted_at !== null
                || (int) ($spec->brand_active ?? 0) !== 1 || $spec->brand_deleted_at !== null) {
                $errors[] = 'Selected tire specification is inactive.';
            } elseif ($spec->item_id === null || (int) ($spec->item_active ?? 0) !== 1 || $spec->item_deleted_at !== null
                || ! $this->isTireCategory($spec->item_category_name ?? null, $spec->category_type ?? null)) {
                $errors[] = 'Selected tire specification must be linked to an active tire inventory item.';
            }
        }

        return $errors;
    }

    /** R2: one ACTIVE tire per vehicle + position. @return list<string> */
    public function validatePositionAvailability(int $positionId, ?int $vehicleId): array
    {
        $occupant = $this->db->table('tire_assignments ta')
            ->select('t.serial_no, tp.position_code, v.plate_number')
            ->join('tires t', 't.id = ta.tire_id', 'left')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'left')
            ->join('vehicles v', 'v.id = ta.vehicle_id', 'left')
            ->where('ta.vehicle_id', $vehicleId)
            ->where('ta.position_id', $positionId)
            ->where('ta.status', 'ACTIVE')
            ->where('ta.deleted_at', null)
            ->get()->getRow();
        if ($occupant === null) return [];

        return [$occupant->plate_number === null
            ? sprintf('Position %s already has tire %s.', $occupant->position_code, $occupant->serial_no)
            : sprintf('Position %s on %s already has tire %s.', $occupant->position_code, $occupant->plate_number, $occupant->serial_no)];
    }

    /** R4/R5: position is active and belongs to the vehicle's mapped asset type. @return list<string> */
    public function validateVehiclePositionMatch(?string $vehicleAsset, object $position): array
    {
        if ((int) $position->is_active !== 1 || $position->deleted_at !== null) {
            return ['Selected position is inactive.'];
        }
        if ($vehicleAsset === null || $position->asset_type === $vehicleAsset) {
            return [];
        }

        return [sprintf('Position %s does not belong to a %s.', $position->position_code, $vehicleAsset)];
    }

    /** A specification may restrict positions to specific axle types. @return list<string> */
    private function validateAxleSuitability(object $tire, object $position): array
    {
        if ($position->asset_type === 'spare') return [];
        $specificationId = (int) ($tire->tire_type_id ?? 0);
        if ($specificationId <= 0 || ! $this->db->fieldExists('suitable_axle_types', 'tire_specifications')) return [];
        $specification = $this->db->table('tire_specifications')->select('suitable_axle_types')->where('id', $specificationId)->get()->getRow();
        $allowed = array_filter(array_map('trim', explode(',', strtolower((string) ($specification->suitable_axle_types ?? '')))));
        if ($allowed === [] || in_array(strtolower((string) $position->axle_type), $allowed, true)) return [];

        return ['This tire specification is not suitable for the selected axle type.'];
    }

    /**
     * R7 - "on each axle similar tires must be installed" (manual 12.11).
     * Axle number = digits before the first '-' in the position code.
     * Size / ply differences BLOCK; pattern / brand / tube differences are
     * warnings that need explicit confirmation ($ack) and are then logged.
     *
     * @return array{errors: list<string>, warnings: list<string>, notes: list<array{action: string, field: ?string, comment: string}>, requires_ack: bool, axle: ?int, neighbours: list<string>}
     */
    public function validateSameAxleCompatibility(object $tire, int $vehicleId, string $newPositionCode, bool $ack = false): array
    {
        $result = ['errors' => [], 'warnings' => [], 'notes' => [], 'requires_ack' => false, 'axle' => null, 'neighbours' => []];
        if (! preg_match('/^(\d+)-/', $newPositionCode, $match)) return $result;
        $axle = (int) $match[1];
        $result['axle'] = $axle;

        $others = $this->db->table('tire_assignments ta')
            ->select('tp.position_code, t.serial_no, ts.tire_size, ts.ply_rating, ts.pattern, ts.tube_type, tb.id AS brand_id')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->where('ta.vehicle_id', $vehicleId)
            ->where('ta.status', 'ACTIVE')
            ->where('ta.deleted_at', null)
            ->where('ta.tire_id !=', $tire->id)
            ->get()->getResult();
        $specificationId = (int) ($tire->tire_type_id ?? 0);
        $newSpec = $this->db->table('tire_specifications')->where('id', $specificationId)->get()->getRow();
        $newBrand = (int) ($tire->tire_brand_id ?? 0);

        $warnings = [];
        foreach ($others as $other) {
            if (! preg_match('/^(\d+)-/', (string) $other->position_code, $otherMatch) || (int) $otherMatch[1] !== $axle) continue;
            $result['neighbours'][] = (string) $other->serial_no;
            if (! $this->sameText($other->tire_size, $newSpec->tire_size ?? null)) $result['errors'][] = sprintf('Tire size does not match the other tires on axle %d.', $axle);
            if (! $this->sameText($other->ply_rating, $newSpec->ply_rating ?? null)) $result['errors'][] = sprintf('Ply rating does not match the other tires on axle %d.', $axle);
            if (! $this->sameText($other->pattern, $newSpec->pattern ?? null)) $warnings[] = sprintf('Pattern differs from the other tires on axle %d. Confirm to continue.', $axle);
            if ((int) $other->brand_id !== $newBrand) $warnings[] = sprintf('Brand differs from the other tires on axle %d. Confirm to continue.', $axle);
            if (! $this->sameText($other->tube_type, $newSpec->tube_type ?? null)) $warnings[] = sprintf('Tube type differs from the other tires on axle %d. Confirm to continue.', $axle);
        }
        $result['errors'] = array_values(array_unique($result['errors']));
        $warnings = array_values(array_unique($warnings));

        if ($result['errors'] === [] && $warnings !== []) {
            if ($ack) {
                $result['warnings'] = $warnings;
                $result['notes'][] = ['action' => 'FIELD_EDITED', 'field' => 'axle_compatibility_ack', 'comment' => 'Axle mismatch acknowledged: ' . implode(' ', array_map(static fn (string $w): string => str_replace(' Confirm to continue.', '', $w), $warnings))];
            } else {
                $result['errors'] = $warnings;
                $result['requires_ack'] = true;
            }
        }

        return $result;
    }

    /**
     * R8 - long-stored NEW tires must not go on a truck; a trailer is allowed
     * with a warning that is logged as LONG_STORAGE_FLAGGED (manual 12.8).
     *
     * @return array{errors: list<string>, warnings: list<string>, notes: list<array{action: string, field: ?string, comment: string, old?: mixed, new?: mixed}>}
     */
    public function validateLongStoredRule(object $tire, ?string $assetType, bool $approved = false): array
    {
        $result = ['errors' => [], 'warnings' => [], 'notes' => []];
        if (strtoupper((string) $tire->condition_status) !== 'NEW' || ! $this->isLongStored($tire)) return $result;

        if ($assetType === 'truck') {
            $result['errors'][] = 'This new tire is long-stored and must not be installed on a truck. It may be assigned to a trailer with approval.';
        } elseif ($assetType === 'trailer') {
            $result['warnings'][] = 'This new tire is long-stored. Trailer installation requires approval.';
            $result['notes'][] = ['action' => 'LONG_STORAGE_FLAGGED', 'field' => 'long_storage_flag', 'old' => '0', 'new' => '1', 'comment' => 'Long-stored new tire installed on a trailer' . ($approved ? ' (approval confirmed).' : '.')];
        }

        return $result;
    }

    /**
     * Positions on a vehicle whose same-axle tires differ in size, ply, pattern
     * or brand — drives the "axle mismatch" badge on the vehicle tire card.
     *
     * @return array<int, string> position_id => short reason
     */
    public function axleMismatchPositions(int $vehicleId): array
    {
        $rows = $this->db->table('tire_assignments ta')
            ->select('ta.position_id, tp.position_code, ts.tire_size, ts.ply_rating, ts.pattern, t.tire_brand_id')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->where('ta.vehicle_id', $vehicleId)->where('ta.status', 'ACTIVE')->where('ta.deleted_at', null)
            ->get()->getResult();

        $byAxle = [];
        foreach ($rows as $row) {
            if (preg_match('/^(\d+)-/', (string) $row->position_code, $match)) $byAxle[(int) $match[1]][] = $row;
        }
        $flagged = [];
        foreach ($byAxle as $group) {
            if (count($group) < 2) continue;
            $reasons = [];
            $first = $group[0];
            foreach ($group as $row) {
                if (! $this->sameText($row->tire_size, $first->tire_size)) $reasons['size'] = 'Size';
                if (! $this->sameText($row->ply_rating, $first->ply_rating)) $reasons['ply'] = 'Ply';
                if (! $this->sameText($row->pattern, $first->pattern)) $reasons['pattern'] = 'Pattern';
                if ((int) $row->tire_brand_id !== (int) $first->tire_brand_id) $reasons['brand'] = 'Brand';
            }
            if ($reasons !== []) {
                foreach ($group as $row) $flagged[(int) $row->position_id] = implode(' / ', $reasons) . ' mismatch';
            }
        }

        return $flagged;
    }

    /** True when the measured tread is below the policy minimum for the asset type. */
    public function isTreadBelowMinimum(?float $tread, string $assetType): bool
    {
        if ($tread === null || ! in_array($assetType, ['truck', 'trailer'], true)) return false;
        $code = $assetType === 'truck' ? 'minimum_truck_tread_depth' : 'minimum_trailer_tread_depth';
        $row = $this->db->table('tire_policy_parameters')->where('parameter_code', $code)->where('is_active', 1)->where('deleted_at', null)->get()->getRow();

        return $row !== null && $row->value_number !== null && $tread < (float) $row->value_number;
    }

    private function sameText(mixed $left, mixed $right): bool
    {
        return strtolower(trim((string) $left)) === strtolower(trim((string) $right));
    }

    /** TA-YYYY-00001 style number, sequential per year. */
    private function nextAssignmentNumber(): string
    {
        $year = date('Y');
        $row = $this->db->query("SELECT COUNT(*) AS total FROM tire_assignments WHERE assignment_number LIKE ?", ['TA-' . $year . '-%'])->getRow();
        $sequence = (int) ($row->total ?? 0) + 1;
        do {
            $number = sprintf('TA-%s-%05d', $year, $sequence++);
            $exists = $this->db->table('tire_assignments')->where('assignment_number', $number)->countAllResults() > 0;
        } while ($exists);

        return $number;
    }

    /** Spec API aliases — thin wrappers so callers can use either name. */
    public function getActiveAssignmentForTire(int $tireId): ?object
    {
        return $this->currentAssignment($tireId);
    }

    public function getVehicleTireCard(int $vehicleId): ?array
    {
        return $this->vehicleCard($vehicleId);
    }

    public function computeActiveSegmentKm(object $assignment): float
    {
        return $this->calculateActiveSegmentKm($assignment);
    }

    public function computeDisplayedTotalKm(int $tireId): float
    {
        $active = $this->currentAssignment($tireId);

        return $this->calculateTotalTireLifeKm($tireId, $active === null ? 0.0 : (float) $active->active_segment_km);
    }

    /** Spec name for the snapshot writer (tires.current_* cache columns). */
    public function syncTireSnapshot(int $tireId, int $assignmentId, ?int $vehicleId, int $positionId, string $date, ?float $odometer, ?float $pressure, ?float $tread): void
    {
        $this->updateTireSnapshot($tireId, $assignmentId, $vehicleId, $positionId, $date, $odometer, $pressure, $tread);
    }

    public function calculateActiveSegmentKm(object $assignment): float
    {
        if ($assignment->vehicle_id === null || $assignment->installed_odometer === null) return 0.0;
        $vehicle = $this->vehicleById((int) $assignment->vehicle_id);
        if ($vehicle === null || $vehicle->current_odometer === null) return 0.0;

        return max(0, (float) $vehicle->current_odometer - (float) $assignment->installed_odometer);
    }

    public function calculateTotalTireLifeKm(int $tireId, ?float $activeSegment = null): float
    {
        $tire = $this->db->table('tires')->select('total_life_km')->where('id', $tireId)->get()->getRow();

        return (float) ($tire->total_life_km ?? 0) + ($activeSegment ?? 0.0);
    }

    /** @return list<object> */
    public function activityLogs(array $filters = []): array
    {
        $builder = $this->db->table('tire_activity_logs al')
            ->select('al.*, t.hash_id AS tire_hash_id, t.serial_no, t.barcode, ta.assignment_number')
            ->join('tires t', 't.id = al.tire_id', 'left')
            ->join('tire_assignments ta', 'ta.id = al.assignment_id', 'left')
            ->orderBy('al.' . ($this->db->fieldExists('changed_at', 'tire_activity_logs') ? 'changed_at' : 'created_at'), 'DESC')
            ->orderBy('al.id', 'DESC');
        if ($this->db->tableExists('users') && $this->db->fieldExists('username', 'users')) {
            $hasCreatedBy = $this->db->fieldExists('created_by', 'tire_activity_logs');
            $hasChangedBy = $this->db->fieldExists('changed_by', 'tire_activity_logs');
            if ($hasCreatedBy || $hasChangedBy) {
                $userField = $hasCreatedBy && $hasChangedBy
                    ? 'COALESCE(al.created_by, al.changed_by)'
                    : ($hasCreatedBy ? 'al.created_by' : 'al.changed_by');
                $builder->select('u.username')->join('users u', 'u.id = ' . $userField, 'left', false);
            }
        }
        if (($filters['tire_id'] ?? '') !== '') $builder->where('al.tire_id', $filters['tire_id']);
        if (($filters['action_type'] ?? '') !== '') $builder->where('al.action_type', $filters['action_type']);
        if (($filters['search'] ?? '') !== '') {
            $builder->groupStart()->like('t.serial_no', $filters['search'])->orLike('al.comment', $filters['search'])->orLike('al.field_changed', $filters['search'])->groupEnd();
        }

        return $builder->get(500)->getResult();
    }

    /** @return array{employee_id: ?int, employee_code: ?string, employee_name: ?string, employee_source: ?string, employee_override_reason: ?string} */
    private function resolveAssignmentDriver(array $p, ?object $vehicle, object $position, int $userId, bool $fromTireMaster = false, bool $allowUnassignedDriver = false): array
    {
        $employeeId = $p['employee_id'];
        $source = in_array($p['employee_source'], ['AUTO', 'MANUAL', 'OVERRIDE'], true) ? $p['employee_source'] : 'MANUAL';
        $overrideReason = $p['employee_override_reason'];
        $vehicleId = $vehicle === null ? 0 : (int) $vehicle->id;

        if ($employeeId === null && $vehicleId > 0) {
            $resolved = $this->resolveDriverForVehicle($vehicleId);
            if ($resolved['selected'] !== null) {
                $employeeId = (int) $resolved['selected']['id'];
                $source = 'AUTO';
            }
        }

        if ($employeeId === null && $vehicleId === 0 && (string) $position->asset_type === 'spare') {
            return ['employee_id' => null, 'employee_code' => null, 'employee_name' => null, 'employee_source' => null, 'employee_override_reason' => null];
        }
        if ($employeeId === null) throw new \DomainException('Responsible employee is required.');

        $isAssigned = $vehicleId > 0 && $this->employeeIsAssignedToVehicle($employeeId, $vehicleId);
        if ($source === 'AUTO') {
            $resolution = $this->resolveDriverForVehicle($vehicleId);
            if (count($resolution['employees']) !== 1 || (int) $resolution['employees'][0]['id'] !== $employeeId) $source = 'MANUAL';
        }
        if ($source === 'OVERRIDE' && $isAssigned) {
            $source = 'MANUAL';
            $overrideReason = null;
        }
        if ($source === 'OVERRIDE') {
            if (! $this->currentUserHasPermission(P::OVERRIDE_DRIVER, $userId)) {
                $source = 'MANUAL';
            }
            if ($overrideReason === null || mb_strlen($overrideReason) < 10) {
                throw new \DomainException('An override reason is required (minimum 10 characters).');
            }
        }

        $this->validateEmployeeForAssignment($employeeId, ($fromTireMaster || $allowUnassignedDriver) ? 0 : $vehicleId, $source === 'OVERRIDE');
        $snapshot = $this->buildEmployeeSnapshot($employeeId);

        return [
            'employee_id' => $snapshot['id'],
            'employee_code' => $snapshot['employee_code'],
            'employee_name' => $snapshot['employee_name'],
            'employee_source' => $source,
            'employee_override_reason' => $source === 'OVERRIDE' ? $overrideReason : null,
        ];
    }

    private function employeeIsAssignedToVehicle(int $employeeId, int $vehicleId): bool
    {
        return $this->db->table('vehicle_assignments')
            ->where('employee_id', $employeeId)
            ->where('vehicle_id', $vehicleId)
            ->where('status', 'Active')
            ->where('return_date', null)
            ->where('deleted_at', null)
            ->countAllResults() > 0;
    }

    private function currentUserHasPermission(string $permission, ?int $userId = null): bool
    {
        if ($this->permissionChecker !== null) {
            $currentUserId = $this->currentUserId();
            return $currentUserId !== null
                && ($userId === null || $currentUserId === $userId)
                && (bool) ($this->permissionChecker)($permission, $currentUserId);
        }
        $user = auth()->user();
        return $user !== null
            && ($userId === null || (int) ($user->id ?? 0) === $userId)
            && $user->can($permission);
    }

    private function currentUserId(): ?int
    {
        if ($this->currentUserIdResolver !== null) {
            $id = ($this->currentUserIdResolver)();
            return $id === null ? null : (int) $id;
        }
        $id = auth()->id();
        return $id === null ? null : (int) $id;
    }

    private function assignmentListBuilder()
    {
        $builder = $this->db->table('tire_assignments ta')
            ->select('ta.*, t.hash_id AS tire_hash_id, t.serial_no, t.barcode, t.condition_status, t.lifecycle_status, t.total_life_km, t.latest_tread_depth, t.latest_pressure_bar, t.long_storage_flag, ts.tire_size, ts.ply_rating, ts.pattern, ts.tube_type, ts.standard_pressure, tb.brand_name, v.hash_id AS vehicle_hash_id, v.plate_number, v.brand AS vehicle_brand, v.model AS vehicle_model, v.vehicle_type, v.current_odometer, tp.position_code, tp.axle_type, tp.side')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->join('tire_specifications ts', 'ts.id = t.tire_type_id', 'left')
            ->join('tire_brands tb', 'tb.id = t.tire_brand_id', 'left')
            ->join('vehicles v', 'v.id = ta.vehicle_id', 'left')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'left')
            ->join('employees driver_employee', 'driver_employee.id = ta.employee_id', 'left')
            ->join('users driver_user', 'driver_user.id = driver_employee.user_id', 'left')
            ->join('departments driver_department', 'driver_department.id = driver_employee.department_id', 'left')
            ->select("CASE WHEN ta.employee_id IS NULL THEN 'Not recorded' WHEN ta.status = 'ACTIVE' THEN COALESCE(NULLIF(TRIM(CONCAT(COALESCE(driver_user.first_name, ''), ' ', COALESCE(driver_user.last_name, ''))), ''), NULLIF(driver_user.username, ''), NULLIF(ta.employee_name, ''), 'Not recorded') ELSE COALESCE(NULLIF(ta.employee_name, ''), 'Not recorded') END AS responsible_employee_name", false)
            ->select("CASE WHEN ta.employee_id IS NULL THEN 'Not recorded' WHEN ta.status = 'ACTIVE' THEN COALESCE(NULLIF(driver_employee.employee_code, ''), NULLIF(ta.employee_code, ''), 'Not recorded') ELSE COALESCE(NULLIF(ta.employee_code, ''), 'Not recorded') END AS responsible_employee_code", false)
            ->select("CASE WHEN ta.status = 'ACTIVE' THEN driver_employee.job_title ELSE NULL END AS responsible_employee_job_title, CASE WHEN ta.status = 'ACTIVE' THEN driver_department.title ELSE NULL END AS responsible_employee_department", false)
            ->where('ta.deleted_at', null);
        if ($this->db->tableExists('users') && $this->db->fieldExists('username', 'users')) {
            $builder->select('assigned_user.username AS assigned_by_name, removed_user.username AS removed_by_name')
                ->join('users assigned_user', 'assigned_user.id = ta.assigned_by', 'left')
                ->join('users removed_user', 'removed_user.id = ta.removed_by', 'left');
        }

        return $builder;
    }

    private function vehicleById(int $id): ?object
    {
        if (! $this->db->tableExists('vehicles')) return null;
        $builder = $this->db->table('vehicles')->where('id', $id);
        if ($this->db->fieldExists('deleted_at', 'vehicles')) $builder->where('deleted_at', null);

        return $builder->get()->getRow();
    }

    private function lockedRow(string $table, int $id): ?object
    {
        if (! $this->db->tableExists($table)) return null;

        return $this->db->query('SELECT * FROM ' . $this->db->protectIdentifiers($table) . ' WHERE id = ? FOR UPDATE', [$id])->getRow();
    }

    private function updateTireSnapshot(int $tireId, int $assignmentId, ?int $vehicleId, int $positionId, string $date, ?float $odometer, ?float $pressure, ?float $tread): void
    {
        $data = ['lifecycle_status' => self::MOUNTED, 'updated_at' => date('Y-m-d H:i:s')];
        foreach ([
            'current_assignment_id' => $assignmentId,
            'current_vehicle_id' => $vehicleId,
            'current_position_id' => $positionId,
            'current_installed_date' => $date,
            'current_installed_odometer' => $odometer,
            'installed_date' => $date,
            'installed_odometer_km' => $odometer,
        ] as $field => $value) {
            if ($this->db->fieldExists($field, 'tires')) $data[$field] = $value;
        }
        if ($pressure !== null) $data['latest_pressure_bar'] = $pressure;
        if ($tread !== null) $data['latest_tread_depth'] = $tread;
        if (($pressure !== null || $tread !== null) && $this->db->fieldExists('latest_measurement_date', 'tires')) $data['latest_measurement_date'] = $date;
        $this->db->table('tires')->where('id', $tireId)->update($data);
    }

    private function updateVehicleOdometer(int $vehicleId, ?float $odometer): void
    {
        if ($odometer === null || ! $this->db->fieldExists('current_odometer', 'vehicles')) return;
        $vehicle = $this->vehicleById($vehicleId);
        if ($vehicle !== null && ($vehicle->current_odometer === null || (float) $vehicle->current_odometer < $odometer)) {
            $this->db->table('vehicles')->where('id', $vehicleId)->update(['current_odometer' => $odometer]);
        }
    }

    private function recordStatusHistory(int $tireId, ?string $oldStatus, string $newStatus, ?string $reason, ?int $userId, ?int $assignmentId = null): void
    {
        if (! $this->db->tableExists('tire_status_history')) return;
        $this->db->table('tire_status_history')->insert([
            'tire_id' => $tireId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'reason' => $reason,
            'reference_type' => 'TireAssignment',
            'reference_id' => $assignmentId,
            'changed_by' => $userId,
            'changed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function createActivityLog(int $tireId, ?int $assignmentId, string $action, ?string $field = null, mixed $oldValue = null, mixed $newValue = null, ?string $comment = null, ?int $userId = null): void
    {
        if (! $this->db->tableExists('tire_activity_logs')) return;
        $data = [
            'tire_id' => $tireId,
            'action_type' => $action,
            'field_changed' => $field,
            'old_value' => $oldValue === null ? null : (string) $oldValue,
            'new_value' => $newValue === null ? null : (string) $newValue,
            'comment' => $comment,
        ];
        if ($this->db->fieldExists('assignment_id', 'tire_activity_logs')) $data['assignment_id'] = $assignmentId;
        if ($this->db->fieldExists('created_by', 'tire_activity_logs')) $data['created_by'] = $userId;
        if ($this->db->fieldExists('changed_by', 'tire_activity_logs')) $data['changed_by'] = $userId;
        if ($this->db->fieldExists('created_at', 'tire_activity_logs')) $data['created_at'] = date('Y-m-d H:i:s');
        if ($this->db->fieldExists('changed_at', 'tire_activity_logs')) $data['changed_at'] = date('Y-m-d H:i:s');
        $this->db->table('tire_activity_logs')->insert($data);
    }

    private function isLongStored(object $tire): bool
    {
        $start = $tire->received_date ?: ($tire->purchase_date ?: $tire->manufacture_date);
        if (! $start) return false;
        $days = $this->longStorageDays();
        $storedDays = (int) (new DateTimeImmutable((string) $start))->diff(new DateTimeImmutable('today'))->format('%a');

        return $storedDays > $days;
    }

    private function longStorageDays(): int
    {
        if (! $this->db->tableExists('tire_policy_parameters')) return 730;
        $row = $this->db->table('tire_policy_parameters')->where('parameter_code', 'long_storage_days')->where('is_active', 1)->where('deleted_at', null)->get()->getRow();

        return $row === null ? 730 : max(1, (int) $row->value_number);
    }

    private function rollbackResult(array $errors, array $warnings = [], bool $requiresAck = false): array
    {
        $this->db->transRollback();
        $this->discardAudits();

        return ['success' => false, 'errors' => array_values($errors), 'warnings' => $warnings, 'requires_ack' => $requiresAck];
    }

    private function positiveInt(mixed $value): ?int
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    }

    private function positiveNumberOrNull(mixed $value, array &$errors, string $label): ?float
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '') return null;
        if (! is_numeric($value) || (float) $value < 0) {
            $errors[] = $label . ' must be zero or a positive number.';
            return null;
        }

        return (float) $value;
    }

    private function nullableText(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }

    private function validDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function isTireCategory(?string $categoryName, ?string $categoryType): bool
    {
        $allowedNames = array_map('strtolower', TireMasterValues::TIRE_CATEGORY_NAMES);

        return in_array(strtolower(trim((string) $categoryName)), $allowedNames, true)
            || in_array(strtolower(trim((string) $categoryType)), TireMasterValues::TIRE_CATEGORY_TYPES, true);
    }

    /** @param list<object> $positions @return list<object> */
    private function sortPositions(array $positions): array
    {
        usort($positions, static function (object $left, object $right): int {
            $assetOrder = strcmp((string) ($left->asset_type ?? ''), (string) ($right->asset_type ?? ''));
            if ($assetOrder !== 0) return $assetOrder;
            $leftNumber = preg_match('/^(\d+)-/', (string) $left->position_code, $leftMatch) ? (int) $leftMatch[1] : PHP_INT_MAX;
            $rightNumber = preg_match('/^(\d+)-/', (string) $right->position_code, $rightMatch) ? (int) $rightMatch[1] : PHP_INT_MAX;

            return $leftNumber === $rightNumber
                ? strcmp((string) $left->position_code, (string) $right->position_code)
                : $leftNumber <=> $rightNumber;
        });

        return $positions;
    }
}
