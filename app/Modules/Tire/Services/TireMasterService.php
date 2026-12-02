<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Models\TireStatusHistoryModel;
use App\Modules\Tire\Models\TiresModel;
use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\Database\BaseConnection;
use DateTimeImmutable;
use Throwable;

/** CRUD rules, tire type lookups, storage warnings, and history for Tire Master. */
class TireMasterService
{
    private BaseConnection $db;

    public function __construct(
        private TiresModel $tiresModel,
        private TireStatusHistoryModel $historyModel,
        private TireSpecificationService $specificationService,
        private TireAssignmentService $assignmentService
    ) {
        $this->db = db_connect();
    }

    /** @return array{records: list<object>, total: int} */
    public function listTires(array $filters = []): array
    {
        $builder = $this->tireListBuilder();

        if ((string) ($filters['show_archived'] ?? '') !== '1') {
            $builder->where('tires.is_active', 1)->where('tires.deleted_at', null);
        }

        $allowedValues = [
            'lifecycle_status' => [...TireMasterValues::LIFECYCLE_STATUSES, ...TireMasterValues::LEGACY_LIFECYCLE_STATUSES],
            'condition_status' => TireMasterValues::CONDITION_STATUSES,
            'source_type' => TireMasterValues::SOURCE_TYPES,
        ];
        foreach ([
            'brand_id'        => 'tires.tire_brand_id',
            'tire_type_id'    => 'tires.tire_type_id',
            'item_id'         => 'tires.item_id',
            'lifecycle_status'=> 'tires.lifecycle_status',
            'condition_status'=> 'tires.condition_status',
            'source_type'     => 'tires.source_type',
            'supplier_id'     => 'tires.supplier_id',
            'warehouse_id'    => 'tires.warehouse_location_id',
            'current_vehicle_id' => 'tires.current_vehicle_id',
            'current_position_id' => 'tires.current_position_id',
        ] as $key => $column) {
            $value = trim((string) ($filters[$key] ?? ''));
            if ($value !== '' && (ctype_digit($value) || in_array($value, $allowedValues[$key] ?? [], true))) {
                $builder->where($column, $value);
            }
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $searchColumns = [
                'tires.serial_no', 'tires.barcode', 'tires.lifecycle_status', 'tires.condition_status',
                'tires.received_date', 'items.code', 'items.title', 'tire_brands.brand_name',
                'tire_specifications.tire_size', 'tire_specifications.ply_rating', 'tire_specifications.pattern',
            ];
            if ($this->db->tableExists('vehicles') && $this->db->fieldExists('current_vehicle_id', 'tires')) {
                $searchColumns[] = 'current_vehicle.plate_number';
            }
            if ($this->db->tableExists('tire_positions') && $this->db->fieldExists('current_position_id', 'tires')) {
                $searchColumns[] = 'current_position.position_code';
            }
            if ($this->db->tableExists('warehouse_locations')) {
                $searchColumns[] = 'warehouse_locations.name';
            }
            if ($this->db->tableExists('warehouses') && $this->db->tableExists('warehouse_locations') && $this->db->fieldExists('warehouse_id', 'warehouse_locations')) {
                $searchColumns[] = 'warehouses.name';
            }

            $builder->groupStart();
            foreach ($searchColumns as $index => $column) {
                $index === 0 ? $builder->like($column, $search) : $builder->orLike($column, $search);
            }
            $builder->groupEnd();
        }

        $assignmentState = strtolower(trim((string) ($filters['assignment_state'] ?? '')));
        if ($assignmentState === 'assigned') {
            $builder->where('tires.current_vehicle_id IS NOT NULL', null, false)
                ->where('tires.current_position_id IS NOT NULL', null, false);
        } elseif ($assignmentState === 'unassigned') {
            $builder->groupStart()
                ->where('tires.current_vehicle_id', null)
                ->orWhere('tires.current_position_id', null)
                ->groupEnd();
        }

        if ((string) ($filters['long_storage_only'] ?? '') === '1') {
            $thresholdDate = date('Y-m-d', strtotime('-' . $this->longStorageDays() . ' days'));
            $builder->groupStart()
                ->groupStart()->where('tires.received_date <', $thresholdDate)->groupEnd()
                ->orGroupStart()->where('tires.received_date', null)->groupStart()
                    ->where('tires.purchase_date <', $thresholdDate)
                    ->orGroupStart()->where('tires.purchase_date', null)->where('tires.manufacture_date <', $thresholdDate)->groupEnd()
                ->groupEnd()->groupEnd()
                ->groupEnd();
        }
        foreach ([
            'received_from' => ['tires.received_date', '>=', ''],
            'received_to' => ['tires.received_date', '<=', ''],
            'manufacture_from' => ['tires.manufacture_date', '>=', ''],
            'manufacture_to' => ['tires.manufacture_date', '<=', ''],
            'purchase_from' => ['tires.purchase_date', '>=', ''],
            'purchase_to' => ['tires.purchase_date', '<=', ''],
            'created_from' => ['tires.created_at', '>=', ' 00:00:00'],
            'created_to' => ['tires.created_at', '<=', ' 23:59:59'],
        ] as $key => [$column, $operator, $timeSuffix]) {
            $date = trim((string) ($filters[$key] ?? ''));
            if ($date !== '' && $this->isValidDate($date)) {
                $builder->where($column . ' ' . $operator, $date . $timeSuffix);
            }
        }
        foreach ([
            'purchase_cost_min' => ['tires.purchase_cost', '>='],
            'purchase_cost_max' => ['tires.purchase_cost', '<='],
            'tread_depth_min' => ['tires.latest_tread_depth', '>='],
            'tread_depth_max' => ['tires.latest_tread_depth', '<='],
        ] as $key => [$column, $operator]) {
            $number = trim((string) ($filters[$key] ?? ''));
            if ($number !== '' && is_numeric($number) && (float) $number >= 0) {
                $builder->where($column . ' ' . $operator, (float) $number);
            }
        }

        $countBuilder = clone $builder;
        $total        = (int) $countBuilder->countAllResults();
        $rows         = $builder->orderBy('tires.created_at', 'DESC')
            ->get()
            ->getResult();

        $longStorageDays = $this->longStorageDays();
        foreach ($rows as $row) {
            $storedStorageDays = $row->storage_days === null ? null : (int) $row->storage_days;
            $storedLongStorage = (bool) ($row->long_storage_flag ?? false);
            $row->storage_days = $this->calculateStorageDays($row);
            $row->long_storage_flag = $this->calculateLongStorageFlag($row, $longStorageDays);
            $activeVehicleOdometer = $row->active_vehicle_odometer ?? null;
            $activeInstalledOdometer = $row->active_installed_odometer ?? null;
            $activeSegmentKm = $activeVehicleOdometer !== null && $activeInstalledOdometer !== null
                ? max(0, (float) $activeVehicleOdometer - (float) $activeInstalledOdometer)
                : 0.0;
            $row->display_total_life_km = (float) ($row->total_life_km ?? 0) + $activeSegmentKm;
            if ($storedStorageDays !== $row->storage_days || $storedLongStorage !== $row->long_storage_flag) {
                $this->persistStorageCalculation((int) $row->id, $row->storage_days, $row->long_storage_flag);
            }
        }

        return ['records' => $rows, 'total' => $total];
    }

    /** @return array{total: int, in_stock: int, installed: int, under_repair: int} */
    public function dashboardSummary(): array
    {
        $summary = $this->db->table('tires')
            ->select("COUNT(*) AS total, SUM(CASE WHEN lifecycle_status IN ('AVAILABLE', 'IN_STOCK', 'USABLE_STORE') THEN 1 ELSE 0 END) AS in_stock, SUM(CASE WHEN lifecycle_status IN ('IN_USE', 'INSTALLED', 'ISSUED') THEN 1 ELSE 0 END) AS installed, SUM(CASE WHEN lifecycle_status = 'UNDER_REPAIR' THEN 1 ELSE 0 END) AS under_repair", false)
            ->where('deleted_at', null)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        return [
            'total' => (int) ($summary['total'] ?? 0),
            'in_stock' => (int) ($summary['in_stock'] ?? 0),
            'installed' => (int) ($summary['installed'] ?? 0),
            'under_repair' => (int) ($summary['under_repair'] ?? 0),
        ];
    }

    public function findTireByHashId(string $hashId): ?object
    {
        if ($hashId === '') {
            return null;
        }

        $row = $this->tireListBuilder()
            ->where('tires.hash_id', $hashId)
            ->where('tires.deleted_at', null)
            ->get()
            ->getRow();

        if ($row !== null) {
            $row->storage_days      = $this->calculateStorageDays($row);
            $row->long_storage_flag = $this->calculateLongStorageFlag($row, $this->longStorageDays());
            $defaults = $this->specificationService->policyDefaults();
            $row->effective_standard_pressure = $row->standard_pressure ?? $defaults['standard_tire_pressure'] ?? null;
            $row->effective_minimum_truck_tread_mm = $row->minimum_truck_tread_mm ?? $defaults['minimum_truck_tread_depth'] ?? null;
            $row->effective_minimum_trailer_tread_mm = $row->minimum_trailer_tread_mm ?? $defaults['minimum_trailer_tread_depth'] ?? null;
        }

        return $row;
    }

    public function findTireById(int $id): ?object
    {
        $record = $this->db->table('tires')->select('hash_id')->where('id', $id)->where('deleted_at', null)->get()->getRow();

        return $record === null ? null : $this->findTireByHashId((string) $record->hash_id);
    }

    /** @return list<object> Linked specifications with registration eligibility metadata. */
    public function tireTypesForSelect(): array
    {
        $builder = $this->db->table('tire_specifications ts')
            ->select([
                'ts.id', 'ts.hash_id', 'ts.item_id', 'ts.description', 'ts.tire_size', 'ts.ply_rating',
                'ts.pattern', 'ts.tube_type', 'ts.standard_pressure', 'ts.expected_distance_km',
                'ts.suitable_axle_types', 'ts.minimum_truck_tread_mm', 'ts.minimum_trailer_tread_mm', 'ts.is_active AS type_is_active',
                'tb.id AS tire_brand_id', 'tb.brand_name', 'tb.is_active AS brand_is_active', 'tb.deleted_at AS brand_deleted_at',
                'tbc.category_name AS brand_category', 'items.code AS item_code', 'items.title AS item_title',
                'items.is_in_active AS item_is_active', 'items.deleted_at AS item_deleted_at', 'items.category_type', 'items.category_id',
                'ic.name AS item_category_name',
            ])
            ->join('tire_brands tb', 'tb.id = ts.brand_id', 'inner')
            ->join('tire_brand_categories tbc', 'tbc.id = tb.category_id', 'left')
            ->join('items', 'items.id = ts.item_id', 'left')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('ts.deleted_at', null)
            ->where('ts.item_id >', 0);

        $rows = $builder->orderBy('tb.brand_name', 'ASC')
            ->orderBy('ts.tire_size', 'ASC')
            ->orderBy('ts.ply_rating', 'ASC')
            ->get()->getResult();
        $pressureDefault = $this->specificationService->policyDefaults()['standard_tire_pressure'] ?? null;
        foreach ($rows as $row) {
            $row->effective_standard_pressure = $row->standard_pressure ?? $pressureDefault;
            $row->is_selectable = (bool) $row->type_is_active
                && (bool) $row->brand_is_active
                && $row->brand_deleted_at === null
                && (bool) $row->item_is_active
                && $row->item_deleted_at === null
                && $this->isTireCategory($row->item_category_name, $row->category_type);
            $row->unavailable_reason = match (true) {
                ! (bool) $row->type_is_active => 'Specification inactive',
                ! (bool) $row->brand_is_active || $row->brand_deleted_at !== null => 'Brand inactive',
                $row->item_id === null || $row->item_code === null => 'Linked item not found',
                ! (bool) $row->item_is_active || $row->item_deleted_at !== null => 'Item inactive',
                ! $this->isTireCategory($row->item_category_name, $row->category_type) => 'Item category is not Tire/Tyre',
                default => '',
            };
        }

        return $rows;
    }

    /** @return array{brands: list<object>, tireTypes: list<object>, suppliers: list<object>, locations: list<object>} */
    public function formOptions(?object $tire = null): array
    {
        $brands = $this->db->table('tire_brands')->select('id, brand_name')->where('is_active', 1)
            ->where('deleted_at', null)->orderBy('brand_name', 'ASC')->get()->getResult();
        $supplierFields = ['id', 'name'];
        foreach (['supplier_code', 'code', 'contact_person', 'phone', 'primary_email', 'address', 'city', 'tin', 'is_active', 'status'] as $field) {
            if ($this->db->fieldExists($field, 'suppliers')) {
                $supplierFields[] = $field;
            }
        }
        $suppliers = $this->db->table('suppliers')
            ->select(implode(', ', $supplierFields))
            ->orderBy('name', 'ASC')->get()->getResult();
        $locations = $this->warehouseLocationOptions(true, (int) ($tire->warehouse_location_id ?? 0));
        $vehicles = $this->vehicleOptions((int) ($tire->current_vehicle_id ?? 0));
        $positions = $this->tirePositionOptions();

        return [
            'brands' => $brands,
            'tireTypes' => $this->tireTypesForSelect(),
            'suppliers' => $suppliers,
            'locations' => $locations,
            'vehicles' => $vehicles,
            'positions' => $positions,
        ];
    }

    /** Includes inactive masters so archived records can still be filtered. */
    public function listFilterOptions(): array
    {
        $brands = $this->db->table('tire_brands')->select('id, brand_name')->orderBy('brand_name', 'ASC')->get()->getResult();
        $tireTypes = $this->db->table('tire_specifications ts')
            ->select('ts.id, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name')
            ->join('tire_brands tb', 'tb.id = ts.brand_id', 'left')
            ->orderBy('tb.brand_name', 'ASC')->orderBy('ts.tire_size', 'ASC')->get()->getResult();
        $suppliers = $this->db->table('suppliers')->select('id, name')->orderBy('name', 'ASC')->get()->getResult();
        $locations = $this->warehouseLocationOptions(false);
        $vehicles = $this->vehicleOptions();

        return compact('brands', 'tireTypes', 'suppliers', 'locations', 'vehicles');
    }

    /** @return array{success: bool, errors?: list<string>, message?: string, hash_id?: string} */
    public function createTire(array $input, ?int $userId): array
    {
        return $this->saveTire(null, $input, $userId, true);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function updateTire(string $hashId, array $input, ?int $userId, bool $allowSerialCorrection = false): array
    {
        $existing = $this->findTireByHashId($hashId);
        if ($existing === null) {
            return ['success' => false, 'message' => 'Tire record not found.'];
        }

        return $this->saveTire($existing, $input, $userId, true, $allowSerialCorrection);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function changeTireStatus(string $hashId, string $newStatus, string $reason, ?int $userId): array
    {
        $tire = $this->findTireByHashId($hashId);
        if ($tire === null) {
            return ['success' => false, 'message' => 'Tire record not found.'];
        }

        return $this->saveTire($tire, [
            'serial_no' => $tire->serial_no,
            'tire_type_hash_id' => $tire->type_hash_id,
            'condition_status' => $tire->condition_status,
            'lifecycle_status' => $newStatus,
            'status_reason' => $reason,
        ], $userId);
    }

    /** True when a normalized serial number is available, excluding the current record on edit. */
    public function validateSerialNumber(string $serialNo, ?int $tireId = null): bool
    {
        $serialNo = strtoupper(trim($serialNo));

        return $serialNo !== '' && ! $this->valueExists('serial_no', $serialNo, $tireId);
    }

    /** True when a barcode is blank or available, excluding the current record on edit. */
    public function validateBarcode(?string $barcode, ?int $tireId = null): bool
    {
        $barcode = strtoupper(trim((string) $barcode));

        return $barcode === '' || ! $this->valueExists('barcode', $barcode, $tireId);
    }

    public function getTireTypeDetails(string $hashId): ?object
    {
        return $this->getTireTypeByHash($hashId);
    }

    public function deactivateTire(string $hashId, ?int $userId): bool
    {
        $tire = $this->findTireByHashId($hashId);
        if ($tire === null) {
            return false;
        }

        return $this->runTransaction(function () use ($tire, $userId): bool {
            if ($this->assignmentService->currentAssignment((int) $tire->id) !== null) {
                return false;
            }
            $oldValues = ['is_active' => (int) $tire->is_active];
            $saved = $this->db->table('tires')->where('id', $tire->id)->update([
                'is_active' => 0,
                'updated_by' => $userId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if (! $saved
                || ! $this->writeAudit((int) $tire->id, 'update', $oldValues, ['is_active' => 0], $userId)
                || ! $this->writeActivity((int) $tire->id, 'FIELD_EDITED', 'is_active', '1', '0', null, $userId)) {
                return false;
            }

            return true;
        });
    }

    /** Soft delete only. Status and audit history remain intact. */
    public function deleteTire(string $hashId, ?int $userId): bool
    {
        $tire = $this->findTireByHashId($hashId);
        if ($tire === null) {
            return false;
        }

        return $this->runTransaction(function () use ($tire, $userId): bool {
            if ($this->assignmentService->currentAssignment((int) $tire->id) !== null) {
                return false;
            }
            $oldValues = ['is_active' => (int) $tire->is_active, 'deleted_at' => null];
            $now = date('Y-m-d H:i:s');
            $saved = $this->db->table('tires')->where('id', $tire->id)->update([
                'is_active' => 0,
                'deleted_at' => $now,
                'updated_by' => $userId,
                'updated_at' => $now,
            ]);
            if (! $saved
                || ! $this->writeAudit((int) $tire->id, 'delete', $oldValues, ['is_active' => 0, 'deleted_at' => $now], $userId)
                || ! $this->writeActivity((int) $tire->id, 'FIELD_EDITED', 'deleted_at', null, $now, null, $userId)) {
                return false;
            }

            return true;
        });
    }

    /** @return list<object> */
    public function isLocked(int $tireId): bool
    {
        return $this->hasTransactions($tireId);
    }

    public function statusHistory(int $tireId): array
    {
        $builder = $this->db->table('tire_status_history h')
            ->select('h.*');
        if ($this->db->tableExists('users') && $this->db->fieldExists('username', 'users')) {
            $builder->select('users.username AS changed_by_name')
                ->join('users', 'users.id = h.changed_by', 'left');
        }

        return $builder->where('h.tire_id', $tireId)->orderBy('h.changed_at', 'DESC')->get()->getResult();
    }

    /** @return list<object> */
    public function activityHistory(int $tireId): array
    {
        if (! $this->db->tableExists('tire_activity_logs')) {
            return [];
        }

        $builder = $this->db->table('tire_activity_logs a')->select('a.*');
        if ($this->db->tableExists('users') && $this->db->fieldExists('username', 'users')) {
            $hasCreatedBy = $this->db->fieldExists('created_by', 'tire_activity_logs');
            $hasChangedBy = $this->db->fieldExists('changed_by', 'tire_activity_logs');
            if ($hasCreatedBy || $hasChangedBy) {
                $userRef = $hasCreatedBy && $hasChangedBy
                    ? 'COALESCE(a.created_by, a.changed_by)'
                    : ($hasCreatedBy ? 'a.created_by' : 'a.changed_by');
                $builder->select('users.username AS changed_by_name')
                    ->join('users', 'users.id = ' . $userRef, 'left', false);
            }
        }

        $timestampField = $this->db->fieldExists('changed_at', 'tire_activity_logs') ? 'changed_at' : 'created_at';

        return $builder->where('a.tire_id', $tireId)->orderBy('a.' . $timestampField, 'DESC')->orderBy('a.id', 'DESC')->get()->getResult();
    }

    /** @return array{success: bool, message?: string} */
    public function addActivityComment(string $hashId, string $comment, ?int $userId): array
    {
        $tire = $this->findTireByHashId($hashId);
        $comment = trim($comment);
        if ($tire === null) {
            return ['success' => false, 'message' => 'Tire record not found.'];
        }
        if ($comment === '') {
            return ['success' => false, 'message' => lang('Tire.activityCommentRequired')];
        }
        if (mb_strlen($comment) > 2000) {
            return ['success' => false, 'message' => lang('Tire.activityCommentTooLong')];
        }

        $saved = $this->writeActivity((int) $tire->id, 'COMMENT_ADDED', 'comment', null, null, $comment, $userId);

        return $saved
            ? ['success' => true]
            : ['success' => false, 'message' => lang('Tire.activityCommentFailed')];
    }

    /** Number of days since receipt, or manufacture when receipt is not recorded. */
    public function calculateStorageDays(object|array $tire): ?int
    {
        $get = static fn (string $key): ?string => is_array($tire)
            ? (($tire[$key] ?? null) === null || $tire[$key] === '' ? null : (string) $tire[$key])
            : (($tire->{$key} ?? null) === null || $tire->{$key} === '' ? null : (string) $tire->{$key});

        $startDate = $get('received_date') ?? $get('purchase_date') ?? $get('manufacture_date');
        if ($startDate === null) {
            return null;
        }

        $start = new DateTimeImmutable($startDate);
        $today = new DateTimeImmutable(date('Y-m-d'));

        return max(0, (int) $start->diff($today)->format('%r%a'));
    }

    public function calculateLongStorageFlag(object|array $tire, ?int $limitDays = null): bool
    {
        $days = $this->calculateStorageDays($tire);

        return $days !== null && $days > ($limitDays ?? $this->longStorageDays());
    }

    public function longStorageDays(): int
    {
        if (! $this->db->tableExists('tire_policy_parameters')) {
            return TireMasterValues::DEFAULT_LONG_STORAGE_DAYS;
        }

        $row = $this->db->table('tire_policy_parameters')
            ->select('value_number')
            ->where('parameter_code', 'long_storage_days')
            ->where('is_active', 1)
            ->where('effective_date <=', date('Y-m-d'))
            ->where('value_number IS NOT NULL', null, false)
            ->orderBy('effective_date', 'DESC')
            ->get()->getRow();

        $value = $row === null ? 0 : (int) $row->value_number;

        return $value > 0 ? $value : TireMasterValues::DEFAULT_LONG_STORAGE_DAYS;
    }

    private function saveTire(?object $existing, array $input, ?int $userId, bool $formSave = false, bool $allowSerialCorrection = false): array
    {
        $errors = [];
        $id = $existing === null ? null : (int) $existing->id;
        $locked = $id !== null && $this->hasTransactions($id);
        $serialNo = strtoupper(trim((string) ($input['serial_no'] ?? ($locked ? $existing->serial_no : ''))));
        $barcode = strtoupper(trim((string) ($input['barcode'] ?? ($existing->barcode ?? ''))));
        $tireTypeHashId = trim((string) ($input['tire_type_hash_id'] ?? ''));
        if ($locked && $tireTypeHashId === '') {
            $tireTypeHashId = (string) $existing->type_hash_id;
        }

        if ($serialNo === '') {
            $errors[] = 'Serial number is required.';
        } elseif (mb_strlen($serialNo) > 100) {
            $errors[] = 'Serial number cannot exceed 100 characters.';
        } elseif (! $this->validateSerialNumber($serialNo, $id)) {
            $errors[] = 'This tire serial number already exists.';
        }

        if (mb_strlen($barcode) > 100) {
            $errors[] = 'Barcode cannot exceed 100 characters.';
        } elseif (! $this->validateBarcode($barcode, $id)) {
            $errors[] = 'This barcode is already assigned to another tire.';
        }
        if ($locked && $existing->serial_no !== $serialNo && ! $allowSerialCorrection) {
            $errors[] = 'Serial number cannot be changed after this tire has transactions.';
        }

        if ($tireTypeHashId === '') {
            $errors[] = 'Tire type is required.';
        }

        $type = $tireTypeHashId === '' ? null : $this->getTireTypeDetails($tireTypeHashId);
        if ($tireTypeHashId !== '' && ($type === null || $type->item_id === null)) {
            $errors[] = 'Selected tire type is not linked to an item.';
        }

        $sameExistingType = $type !== null && $existing !== null && (int) $type->id === (int) $existing->tire_type_id;
        if ($type !== null && (! $type->type_is_active || ! $type->brand_is_active || $type->brand_deleted_at !== null) && ! $sameExistingType) {
            $errors[] = 'Selected tire type is inactive.';
        }
        if ($type !== null && (! $type->item_is_active || $type->item_deleted_at !== null || ! $this->isTireCategory($type->item_category_name, $type->category_type)) && ! $sameExistingType) {
            $errors[] = (! $type->item_is_active || $type->item_deleted_at !== null) ? 'Selected item is inactive.' : 'Selected item is not a tire item.';
        }
        if ($locked && $type !== null && (int) $type->id !== (int) $existing->tire_type_id) {
            $errors[] = 'Tire type and item cannot be changed after this tire has transactions.';
        }

        $condition = strtoupper(trim((string) ($input['condition_status'] ?? ($existing->condition_status ?? ''))));
        if ($condition === 'USED') {
            $condition = 'USED_USABLE';
        }
        if (! in_array($condition, TireMasterValues::CONDITION_STATUSES, true)) {
            $errors[] = $condition === '' ? 'Condition status is required.' : 'Choose a valid condition status.';
        }

        $sourceType = strtoupper(trim((string) ($input['source_type'] ?? ($existing->source_type ?? ($existing !== null ? 'OPENING' : '')))));
        if ($sourceType === '') {
            $errors[] = 'Source is required.';
        } elseif (! in_array($sourceType, TireMasterValues::SOURCE_TYPES, true)) {
            $errors[] = 'Choose a valid source type.';
        }

        $defaultStatus = $this->defaultStatus($condition);
        $status = strtoupper(trim((string) ($input['lifecycle_status'] ?? ($existing->lifecycle_status ?? $defaultStatus))));
        $status = match ($status) {
            'IN_STOCK', 'USABLE_STORE' => 'AVAILABLE',
            'ISSUED', 'INSTALLED' => 'IN_USE',
            default => $status,
        };
        if (! in_array($status, [...TireMasterValues::LIFECYCLE_STATUSES, ...TireMasterValues::LEGACY_LIFECYCLE_STATUSES], true)) {
            $errors[] = 'Lifecycle status is required.';
        }
        if ($condition === 'SCRAP' && $status !== 'SCRAP') {
            $errors[] = 'A tire with SCRAP condition must have SCRAP lifecycle status.';
        }

        $isPurchaseSource = $sourceType === 'PURCHASE';
        $isReceiptSource = in_array($sourceType, ['OPENING', 'PURCHASE', 'RETURN'], true);
        $requiresReceivedDate = in_array($status, ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE'], true) || $isReceiptSource;
        $dateFields = ['manufacture_date' => 'Manufacture date', 'purchase_date' => 'Purchase date', 'received_date' => 'Received date'];
        $dates = [];
        foreach ($dateFields as $field => $label) {
            if ($field === 'received_date' && ! $requiresReceivedDate) {
                $dates[$field] = null;
                continue;
            }
            $dates[$field] = $this->nullableString($input[$field] ?? ($existing->{$field} ?? null));
            if ($dates[$field] !== null && ! $this->isValidDate($dates[$field])) {
                $errors[] = $label . ' is invalid.';
            } elseif ($dates[$field] !== null && $dates[$field] > date('Y-m-d')) {
                $errors[] = $label . ' cannot be in the future.';
            }
        }

        if ($isPurchaseSource && $dates['purchase_date'] === null) {
            $errors[] = 'Purchase date is required when source is Purchase / Goods Receiving.';
        }
        if ($requiresReceivedDate && $dates['received_date'] === null) {
            $errors[] = 'Received date is required when posting tire to stock.';
        }

        $supplierId = $this->nullablePositiveInt($input['supplier_id'] ?? ($existing->supplier_id ?? null));
        if (trim((string) ($input['supplier_id'] ?? '')) !== '' && $supplierId === null) {
            $errors[] = 'Choose a valid supplier.';
        }
        if ($isPurchaseSource && $supplierId === null) {
            $errors[] = 'Supplier is required when source is Purchase / Goods Receiving.';
        }
        if ($supplierId !== null && $this->db->table('suppliers')->where('id', $supplierId)->countAllResults() === 0) {
            $errors[] = 'Choose a valid supplier.';
        }

        $goodsReceivingItemId = $isPurchaseSource
            ? $this->nullablePositiveInt($input['goods_receiving_item_id'] ?? ($existing->goods_receiving_item_id ?? null))
            : null;
        $goodsReceivingItemInput = trim((string) ($input['goods_receiving_item_id'] ?? ($existing->goods_receiving_item_id ?? '')));
        if ($isPurchaseSource && $goodsReceivingItemInput !== '' && $goodsReceivingItemId === null) {
            $errors[] = 'Goods receiving item ID must be a positive whole number.';
        }

        $locationId = $this->nullablePositiveInt($input['warehouse_location_id'] ?? ($existing->warehouse_location_id ?? null));
        $locationRequired = in_array($status, ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR'], true);
        if (trim((string) ($input['warehouse_location_id'] ?? '')) !== '' && $locationId === null) {
            $errors[] = 'Choose a valid warehouse location.';
        }
        if ($locationRequired && $locationId === null) {
            $statusLabel = match ($status) {
                'USABLE_STORE' => 'Usable Store',
                'UNDER_REPAIR' => 'Under Repair',
                'AVAILABLE' => 'Available',
                default => 'In Stock',
            };
            $errors[] = 'Store location is required when tire status is ' . $statusLabel . '.';
        }
        if (in_array($status, ['DRAFT', 'ISSUED', 'IN_USE', 'INSTALLED', 'LOST'], true)) {
            $locationId = null;
        }
        if ($locationId !== null) {
            if (! $this->db->tableExists('warehouse_locations')) {
                $errors[] = 'Warehouse locations are not configured.';
            } else {
                $location = $this->db->table('warehouse_locations')->where('id', $locationId)->get()->getRow();
                $isInactive = $location !== null && isset($location->is_active) && ! (bool) $location->is_active;
                if ($location === null || ($isInactive && (int) ($existing->warehouse_location_id ?? 0) !== $locationId)) {
                    $errors[] = 'Choose an active warehouse location.';
                }
            }
        }

        $numbers = [];
        foreach ([
            'purchase_cost' => 'Purchase cost',
            'initial_tread_depth' => 'Initial tread depth',
        ] as $field => $label) {
            $applicable = $field !== 'purchase_cost' || in_array($sourceType, ['PURCHASE', 'OPENING'], true);
            $value = $applicable ? trim((string) ($input[$field] ?? ($existing->{$field} ?? ''))) : '';
            if ($value !== '' && (! is_numeric($value) || (float) $value < 0)) {
                $errors[] = $label . ' must be zero or a positive number.';
            }
            $numbers[$field] = $value === '' ? null : (float) $value;
        }
        if (in_array($condition, ['USED_USABLE', 'REPAIRABLE'], true) && $numbers['initial_tread_depth'] === null) {
            $errors[] = 'Initial tread depth is required for used or repairable tires.';
        }

        if (! $requiresReceivedDate) {
            $dates['received_date'] = null;
        }
        if (isset($input['is_active']) && ! in_array((string) $input['is_active'], ['0', '1'], true)) {
            $errors[] = 'Choose a valid active status.';
        }

        $remarks = $this->nullableString($input['remarks'] ?? ($existing->remarks ?? null));
        if (in_array($status, ['SCRAP', 'LOST'], true) && $remarks === null) {
            $errors[] = $status === 'SCRAP' ? 'Remarks are required when tire status is Scrap.' : 'Remarks are required when tire status is Lost.';
        }

        $isInUse = in_array($status, ['IN_USE', 'INSTALLED'], true);
        $currentVehicleId = $isInUse
            ? $this->nullablePositiveInt($input['current_vehicle_id'] ?? ($existing->current_vehicle_id ?? null))
            : null;
        $currentPositionId = $isInUse
            ? $this->nullablePositiveInt($input['current_position_id'] ?? ($existing->current_position_id ?? null))
            : null;
        $currentAssignment = $existing === null ? null : $this->assignmentService->currentAssignment((int) $existing->id);
        $responsibleEmployeeId = $isInUse
            ? $this->nullablePositiveInt($input['employee_id'] ?? ($currentAssignment->employee_id ?? null))
            : null;
        $installedDate = $isInUse
            ? $this->nullableString($input['installed_date'] ?? ($existing->installed_date ?? null))
            : null;
        $installedOdometer = $isInUse
            ? trim((string) ($input['installed_odometer'] ?? $input['installed_odometer_km'] ?? ($existing->installed_odometer_km ?? '')))
            : '';
        $selectedPosition = $currentPositionId === null ? null : $this->db->table('tire_positions')->where('id', $currentPositionId)->where('deleted_at', null)->get()->getRow();
        $positionIsSpare = $selectedPosition !== null && $selectedPosition->asset_type === 'spare';
        if ($isInUse && $currentAssignment === null && $responsibleEmployeeId === null) {
            $errors[] = 'Responsible employee is required.';
        }
        if ($isInUse && $currentVehicleId === null && ! $positionIsSpare) $errors[] = 'Choose a valid current vehicle or trailer.';
        if ($isInUse && $currentVehicleId !== null && $this->db->tableExists('vehicles')) {
            $vehicleBuilder = $this->db->table('vehicles')->where('id', $currentVehicleId);
            if ($this->db->fieldExists('deleted_at', 'vehicles')) {
                $vehicleBuilder->where('deleted_at', null);
            }
            if ($this->db->fieldExists('status', 'vehicles')) {
                $vehicleBuilder->where('status', 'active');
            }
            if ($vehicleBuilder->countAllResults() === 0 && (int) ($existing->current_vehicle_id ?? 0) !== $currentVehicleId) {
                $errors[] = 'Choose an active current vehicle or trailer.';
            }
        }
        if ($isInUse && $currentPositionId === null) {
            $errors[] = 'Choose a valid current tire position.';
        }
        if ($isInUse && $currentPositionId !== null && $this->db->tableExists('tire_positions')) {
            $positionBuilder = $this->db->table('tire_positions')->where('id', $currentPositionId);
            if ($this->db->fieldExists('is_active', 'tire_positions')) {
                $positionBuilder->where('is_active', 1);
            }
            if ($this->db->fieldExists('deleted_at', 'tire_positions')) {
                $positionBuilder->where('deleted_at', null);
            }
            if ($positionBuilder->countAllResults() === 0 && (int) ($existing->current_position_id ?? 0) !== $currentPositionId) {
                $errors[] = 'Choose an active current tire position.';
            }
        }
        if ($isInUse && $installedDate === null) {
            $errors[] = 'Installed date is required when a tire is in use.';
        } elseif ($installedDate !== null && (! $this->isValidDate($installedDate) || $installedDate > date('Y-m-d'))) {
            $errors[] = 'Installed date must be a valid date that is not in the future.';
        }
        if ($isInUse && $installedOdometer === '' && ! $positionIsSpare) {
            $errors[] = 'Installed odometer is required when a tire is in use.';
        } elseif ($installedOdometer !== '' && (! is_numeric($installedOdometer) || (float) $installedOdometer < 0)) {
            $errors[] = 'Installed odometer cannot be negative.';
        }

        if ($currentAssignment !== null && $condition === 'REPAIRABLE') {
            $errors[] = 'Remove the active assignment before marking this tire as repairable.';
        }
        if ($currentAssignment !== null && ! $isInUse) {
            $errors[] = 'Remove the active assignment before changing this tire status.';
        }
        if ($currentAssignment !== null && $isInUse && (
            (int) $currentAssignment->vehicle_id !== (int) $currentVehicleId
            || (int) $currentAssignment->position_id !== (int) $currentPositionId
            || (string) $currentAssignment->installed_date !== (string) $installedDate
            || (float) $currentAssignment->installed_odometer !== (float) $installedOdometer
        )) {
            $errors[] = 'Use the Remove or Reassign action to change an active tire assignment.';
        }

        $statusReason = trim((string) ($input['status_reason'] ?? ''));
        $statusChanged = $existing !== null && $status !== $existing->lifecycle_status;
        if ($statusChanged && ! $this->isAllowedStatusTransition((string) $existing->lifecycle_status, $status, $allowSerialCorrection, $remarks)) {
            $errors[] = 'This tire status transition is not allowed. A terminal status correction requires administrator access and a remark.';
        }
        if ($statusReason === '' && $formSave) {
            if ($existing === null) {
                $statusReason = 'Initial tire registration';
            } elseif ($statusChanged || in_array($status, ['SCRAP', 'LOST'], true)) {
                $statusReason = 'Updated via Tire Master form';
            }
        }
        if (($statusChanged || in_array($status, ['SCRAP', 'LOST'], true)) && $statusReason === '') {
            $errors[] = 'Enter a reason for this tire status.';
        }

        if ($errors !== []) {
            return ['success' => false, 'errors' => $errors];
        }

        $policyDefaults = $this->specificationService->policyDefaults();
        $specPressure = $type->standard_pressure ?? $policyDefaults['standard_tire_pressure'] ?? null;
        $numbers['latest_tread_depth'] = $existing !== null && $existing->latest_tread_depth !== null
            ? (float) $existing->latest_tread_depth
            : $numbers['initial_tread_depth'];
        $numbers['latest_pressure_bar'] = $existing !== null && $existing->latest_pressure_bar !== null
            ? (float) $existing->latest_pressure_bar
            : ($specPressure === null ? null : (float) $specPressure);

        if ($existing === null) {
            $isActive = (int) (($input['is_active'] ?? '1') === '0' ? 0 : 1);
        } else {
            $isActive = (int) (($input['is_active'] ?? (string) (int) $existing->is_active) === '0' ? 0 : 1);
        }

        $data = [
            'serial_no' => $serialNo,
            'barcode' => $barcode === '' ? null : $barcode,
            'item_id' => (int) $type->item_id,
            'tire_type_id' => (int) $type->id,
            'tire_brand_id' => (int) $type->tire_brand_id,
            'condition_status' => $condition,
            'lifecycle_status' => $status,
            'supplier_id' => $supplierId,
            'warehouse_location_id' => $locationId,
            'source_type' => $sourceType === '' ? null : $sourceType,
            'source_reference' => $this->nullableString($input['source_reference'] ?? ($existing->source_reference ?? null)),
            'goods_receiving_item_id' => $goodsReceivingItemId,
            'manufacture_date' => $dates['manufacture_date'],
            'purchase_date' => $dates['purchase_date'],
            'received_date' => $dates['received_date'],
            'purchase_cost' => $numbers['purchase_cost'],
            'initial_tread_depth' => $numbers['initial_tread_depth'],
            'latest_tread_depth' => $numbers['latest_tread_depth'],
            'latest_pressure_bar' => $numbers['latest_pressure_bar'],
            'latest_measurement_date' => $this->nullableString($input['latest_measurement_date'] ?? ($existing->latest_measurement_date ?? null)),
            'total_life_km' => (float) ($existing->total_life_km ?? 0),
            'remarks' => $remarks,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ];
        foreach ([
            'current_assignment_id' => $currentAssignment->id ?? null,
            'current_vehicle_id' => $currentVehicleId,
            'current_position_id' => $currentPositionId,
            'current_installed_date' => $installedDate,
            'current_installed_odometer' => $installedOdometer === '' ? null : (float) $installedOdometer,
            'installed_date' => $installedDate,
            'installed_odometer_km' => $installedOdometer === '' ? null : (float) $installedOdometer,
        ] as $field => $value) {
            if ($this->db->fieldExists($field, 'tires')) {
                $data[$field] = $value;
            }
        }
        if ($existing === null) {
            $data['hash_id'] = $this->tiresModel->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        $storageDays = $this->calculateStorageDays($data);
        $data['storage_days'] = $storageDays;
        $data['long_storage_flag'] = $storageDays !== null && $storageDays > $this->longStorageDays() ? 1 : 0;
        if ($existing === null && $statusReason === '') {
            $statusReason = 'Initial tire registration';
        }

        $assignmentInput = [
            'vehicle_id' => $currentVehicleId,
            'position_id' => $currentPositionId,
            'installed_date' => $installedDate,
            'installed_odometer' => $installedOdometer,
            'pressure_at_install' => $input['pressure_at_install'] ?? null,
            'tread_at_install' => $input['tread_at_install'] ?? $numbers['initial_tread_depth'],
            'assignment_reason' => $input['assignment_reason'] ?? $statusReason,
            'long_storage_approved' => $input['long_storage_approved'] ?? null,
            'axle_mismatch_ack' => $input['axle_mismatch_ack'] ?? null,
            'employee_id' => $responsibleEmployeeId,
            'remarks' => $remarks,
        ];

        $newTireId = null;
        $transactionErrors = [];
        $success = $this->runTransaction(function () use ($existing, $id, $data, $statusChanged, $statusReason, $assignmentInput, $userId, &$newTireId, &$transactionErrors): bool {
            if ($existing === null) {
                if (! $this->tiresModel->insert($data)) {
                    return false;
                }
                $newTireId = (int) $this->tiresModel->getInsertID();
                if ($newTireId <= 0) {
                    return false;
                }

                if (! $this->historyModel->insert([
                    'tire_id' => $newTireId,
                    'old_status' => null,
                    'new_status' => $data['lifecycle_status'],
                    'reason' => $statusReason,
                    'reference_type' => 'Tire',
                    'reference_id' => $newTireId,
                    'changed_by' => $userId,
                    'changed_at' => date('Y-m-d H:i:s'),
                ])) {
                    return false;
                }

                if ($data['lifecycle_status'] === TireMasterValues::MOUNTED_STATUS) {
                    $assignmentResult = $this->assignmentService->assignTire($assignmentInput, $userId, true, $newTireId);
                    if (! $assignmentResult['success']) {
                        $transactionErrors = $assignmentResult['errors'] ?? ['The tire assignment could not be created.'];
                        return false;
                    }
                }

                $created = $this->writeAudit($newTireId, 'create', null, $data, $userId)
                    && $this->writeActivity($newTireId, 'TIRE_CREATED', null, null, $data['serial_no'], $data['remarks'] ?? null, $userId);
                if ($created && ! empty($data['long_storage_flag'])) {
                    $created = $this->writeActivity($newTireId, 'LONG_STORAGE_FLAGGED', 'long_storage_flag', '0', '1', 'Long storage limit exceeded.', $userId);
                }

                return $created;
            }

            $oldValues = $this->auditValues($existing);
            $activityEvents = $this->buildActivityEvents($existing, $data, $statusReason);
            if (! $this->tiresModel->update($id, $data)) {
                return false;
            }

            if ($data['lifecycle_status'] === TireMasterValues::MOUNTED_STATUS && $this->assignmentService->currentAssignment($id) === null) {
                $assignmentResult = $this->assignmentService->assignTire($assignmentInput, $userId, true, $id);
                if (! $assignmentResult['success']) {
                    $transactionErrors = $assignmentResult['errors'] ?? ['The tire assignment could not be created.'];
                    return false;
                }
            }

            if ($statusChanged && ! $this->historyModel->insert([
                'tire_id' => $id,
                'old_status' => $existing->lifecycle_status,
                'new_status' => $data['lifecycle_status'],
                'reason' => $statusReason,
                'reference_type' => 'Tire',
                'reference_id' => $id,
                'changed_by' => $userId,
                'changed_at' => date('Y-m-d H:i:s'),
            ])) {
                return false;
            }

            if (! $this->writeAudit($id, 'update', $oldValues, $data, $userId)) {
                return false;
            }

            if (! $this->writeActivity($id, 'TIRE_UPDATED', null, null, null, null, $userId)) {
                return false;
            }

            foreach ($activityEvents as $event) {
                if (! $this->writeActivity(
                    $id,
                    $event['action_type'],
                    $event['field_changed'],
                    $event['old_value'],
                    $event['new_value'],
                    $event['comment'],
                    $userId
                )) {
                    return false;
                }
            }

            if (empty($existing->long_storage_flag) && ! empty($data['long_storage_flag'])
                && ! $this->writeActivity($id, 'LONG_STORAGE_FLAGGED', 'long_storage_flag', '0', '1', 'Long storage limit exceeded.', $userId)) {
                return false;
            }

            return true;
        });

        if (! $success) {
            $this->assignmentService->discardPendingAudits();

            return [
                'success' => false,
                'message' => 'The tire record could not be saved. Please check the values and try again.',
                'errors' => $transactionErrors,
            ];
        }
        // audit_logs is MyISAM: write the assignment's audit rows only after Tire Master has committed.
        $this->assignmentService->flushPendingAudits();

        return ['success' => true, 'hash_id' => $existing === null ? (string) $data['hash_id'] : (string) $existing->hash_id];
    }

    private function tireListBuilder()
    {
        $hasAssignments = $this->db->tableExists('tire_assignments');
        $hasWarehouseLocations = $this->db->tableExists('warehouse_locations');
        $hasWarehouseTable = $this->db->tableExists('warehouses');
        $hasSuppliers = $this->db->tableExists('suppliers');
        $canJoinWarehouses = $hasWarehouseLocations
            && $hasWarehouseTable
            && $this->db->fieldExists('warehouse_id', 'warehouse_locations');
        $hasCurrentVehicle = $this->db->fieldExists('current_vehicle_id', 'tires') && $this->db->tableExists('vehicles');
        $hasCurrentPosition = $this->db->fieldExists('current_position_id', 'tires') && $this->db->tableExists('tire_positions');
        $select = [
                'tires.*', 'items.code AS item_code', 'items.title AS item_title', 'items.category_type',
                'ic.name AS item_category_name', 'tire_specifications.hash_id AS type_hash_id',
                'tire_specifications.description AS tire_type_description', 'tire_specifications.tire_size',
                'tire_specifications.ply_rating', 'tire_specifications.pattern', 'tire_specifications.tube_type',
                'tire_specifications.standard_pressure', 'tire_specifications.expected_distance_km',
                'tire_specifications.minimum_truck_tread_mm', 'tire_specifications.minimum_trailer_tread_mm',
                'tire_brands.brand_name', 'tire_brand_categories.category_name AS brand_category',
                $hasSuppliers ? 'suppliers.name AS supplier_name' : 'NULL AS supplier_name',
                $hasWarehouseLocations ? 'warehouse_locations.name AS warehouse_location_name' : 'NULL AS warehouse_location_name',
                $canJoinWarehouses ? 'warehouses.name AS warehouse_name' : 'NULL AS warehouse_name',
            ];

        if ($hasSuppliers) {
            foreach ([
                'contact_person' => 'supplier_contact_person',
                'phone' => 'supplier_phone',
                'primary_email' => 'supplier_email',
                'tin' => 'supplier_tin',
                'address' => 'supplier_address',
                'city' => 'supplier_city',
                'is_active' => 'supplier_is_active',
                'status' => 'supplier_status',
            ] as $field => $alias) {
                if ($this->db->fieldExists($field, 'suppliers')) {
                    $select[] = 'suppliers.' . $field . ' AS ' . $alias;
                }
            }
            $supplierCodeField = $this->db->fieldExists('supplier_code', 'suppliers')
                ? 'supplier_code'
                : ($this->db->fieldExists('code', 'suppliers') ? 'code' : null);
            $select[] = $supplierCodeField === null
                ? 'suppliers.id AS supplier_code'
                : 'suppliers.' . $supplierCodeField . ' AS supplier_code';
        }

        if ($hasWarehouseLocations) {
            foreach ([
                'zone_identifier' => 'location_zone_identifier',
                'location_type' => 'location_type',
                'capacity' => 'location_capacity',
                'current_occupancy' => 'location_current_occupancy',
                'is_active' => 'location_is_active',
            ] as $field => $alias) {
                if ($this->db->fieldExists($field, 'warehouse_locations')) {
                    $select[] = 'warehouse_locations.' . $field . ' AS ' . $alias;
                }
            }
        }

        if ($hasCurrentVehicle) {
            foreach (['plate_number', 'brand', 'model', 'vehicle_type'] as $field) {
                if ($this->db->fieldExists($field, 'vehicles')) {
                    $select[] = 'current_vehicle.' . $field . ' AS current_vehicle_' . $field;
                }
            }
        }
        if ($hasCurrentPosition) {
            foreach (['asset_type', 'position_code', 'axle_type', 'side'] as $field) {
                if ($this->db->fieldExists($field, 'tire_positions')) {
                    $select[] = 'current_position.' . $field . ' AS current_position_' . $field;
                }
            }
        }
        if ($hasAssignments) {
            $select[] = 'active_assignment.installed_odometer AS active_installed_odometer';
            $select[] = 'active_assignment.vehicle_id AS active_vehicle_id';
            $select[] = 'active_assignment.hash_id AS active_assignment_hash_id';
            $select[] = 'active_assignment.assignment_number AS active_assignment_number';
            if ($this->db->tableExists('vehicles') && $this->db->fieldExists('current_odometer', 'vehicles')) {
                $select[] = 'active_vehicle.current_odometer AS active_vehicle_odometer';
            }
        }

        $builder = $this->db->table('tires')
            ->select($select, false)
            ->join('items', 'items.id = tires.item_id', 'left')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->join('tire_specifications', 'tire_specifications.id = tires.tire_type_id', 'left')
            ->join('tire_brands', 'tire_brands.id = tires.tire_brand_id', 'left')
            ->join('tire_brand_categories', 'tire_brand_categories.id = tire_brands.category_id', 'left');

        if ($hasSuppliers) {
            $builder->join('suppliers', 'suppliers.id = tires.supplier_id', 'left');
        }

        if ($hasWarehouseLocations) {
            $builder->join('warehouse_locations', 'warehouse_locations.id = tires.warehouse_location_id', 'left');
        }
        if ($canJoinWarehouses) {
            $builder->join('warehouses', 'warehouses.id = warehouse_locations.warehouse_id', 'left');
        }
        if ($hasCurrentVehicle) {
            $builder->join('vehicles current_vehicle', 'current_vehicle.id = tires.current_vehicle_id', 'left');
        }
        if ($hasCurrentPosition) {
            $builder->join('tire_positions current_position', 'current_position.id = tires.current_position_id', 'left');
        }
        if ($hasAssignments) {
            $builder->join('tire_assignments active_assignment', "active_assignment.tire_id = tires.id AND active_assignment.status = 'ACTIVE' AND active_assignment.deleted_at IS NULL", 'left', false);
            if ($this->db->tableExists('vehicles') && $this->db->fieldExists('current_odometer', 'vehicles')) {
                $builder->join('vehicles active_vehicle', 'active_vehicle.id = active_assignment.vehicle_id', 'left');
            }
        }

        return $builder;
    }

    /** @return list<object> */
    private function warehouseLocationOptions(bool $activeOnly, int $includeId = 0): array
    {
        if (! $this->db->tableExists('warehouse_locations')) {
            return [];
        }

        $canJoinWarehouses = $this->db->tableExists('warehouses')
            && $this->db->fieldExists('warehouse_id', 'warehouse_locations');
        $builder = $this->db->table('warehouse_locations wl')
            ->select('wl.id, wl.name', false);

        foreach (['warehouse_id', 'zone_identifier', 'location_type', 'capacity', 'current_occupancy', 'is_active'] as $field) {
            if ($this->db->fieldExists($field, 'warehouse_locations')) {
                $builder->select('wl.' . $field, false);
            }
        }

        if ($canJoinWarehouses) {
            $builder->select('w.name AS warehouse_name', false)
                ->join('warehouses w', 'w.id = wl.warehouse_id', 'left')
                ->orderBy('w.name', 'ASC');
        } else {
            $builder->select('NULL AS warehouse_name', false);
        }

        if ($activeOnly && $this->db->fieldExists('is_active', 'warehouse_locations')) {
            $builder->groupStart()->where('wl.is_active', 1);
            if ($includeId > 0) {
                $builder->orWhere('wl.id', $includeId);
            }
            $builder->groupEnd();
        }
        if ($this->db->fieldExists('deleted_at', 'warehouse_locations')) {
            $builder->groupStart()->where('wl.deleted_at', null);
            if ($includeId > 0) {
                $builder->orWhere('wl.id', $includeId);
            }
            $builder->groupEnd();
        }

        return $builder->orderBy('wl.name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    private function vehicleOptions(int $includeId = 0): array
    {
        if (! $this->db->tableExists('vehicles') || ! $this->db->fieldExists('plate_number', 'vehicles')) {
            return [];
        }

        $builder = $this->db->table('vehicles')->select('id, plate_number');
        foreach (['brand', 'model', 'vehicle_type', 'status', 'deleted_at', 'current_odometer'] as $field) {
            if ($this->db->fieldExists($field, 'vehicles')) {
                $builder->select($field);
            }
        }
        if ($this->db->fieldExists('status', 'vehicles')) {
            $builder->groupStart()->where('status', 'active');
            if ($includeId > 0) {
                $builder->orWhere('id', $includeId);
            }
            $builder->groupEnd();
        }
        if ($this->db->fieldExists('deleted_at', 'vehicles')) {
            $builder->groupStart()->where('deleted_at', null);
            if ($includeId > 0) {
                $builder->orWhere('id', $includeId);
            }
            $builder->groupEnd();
        }

        return $builder->orderBy('plate_number', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    private function tirePositionOptions(): array
    {
        if (! $this->db->tableExists('tire_positions')) {
            return [];
        }

        $builder = $this->db->table('tire_positions')
            ->select('id, asset_type, position_code, axle_type, side, is_active')
            ->where('is_active', 1);
        if ($this->db->fieldExists('deleted_at', 'tire_positions')) {
            $builder->where('deleted_at', null);
        }

        $positions = $builder->orderBy('asset_type', 'ASC')->orderBy('position_code', 'ASC')->get()->getResult();
        usort($positions, static function (object $left, object $right): int {
            $assetOrder = strcmp((string) $left->asset_type, (string) $right->asset_type);
            if ($assetOrder !== 0) return $assetOrder;
            $leftNumber = preg_match('/^(\d+)-/', (string) $left->position_code, $leftMatch) ? (int) $leftMatch[1] : PHP_INT_MAX;
            $rightNumber = preg_match('/^(\d+)-/', (string) $right->position_code, $rightMatch) ? (int) $rightMatch[1] : PHP_INT_MAX;

            return $leftNumber === $rightNumber
                ? strcmp((string) $left->position_code, (string) $right->position_code)
                : $leftNumber <=> $rightNumber;
        });

        return $positions;
    }

    private function getTireTypeByHash(string $hashId): ?object
    {
        return $this->db->table('tire_specifications ts')
            ->select([
                'ts.id', 'ts.hash_id', 'ts.item_id', 'ts.description', 'ts.tire_size', 'ts.ply_rating', 'ts.pattern',
                'ts.tube_type', 'ts.standard_pressure', 'ts.expected_distance_km', 'ts.is_active AS type_is_active',
                'tb.id AS tire_brand_id', 'tb.is_active AS brand_is_active', 'tb.deleted_at AS brand_deleted_at',
                'items.is_in_active AS item_is_active', 'items.deleted_at AS item_deleted_at',
                'items.category_type', 'ic.name AS item_category_name',
            ])
            ->join('tire_brands tb', 'tb.id = ts.brand_id', 'inner')
            ->join('items', 'items.id = ts.item_id', 'left')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('ts.hash_id', $hashId)
            ->where('ts.deleted_at', null)
            ->get()->getRow();
    }

    private function defaultStatus(string $condition, ?int $locationId = null, ?string $receivedDate = null): string
    {
        return match ($condition) {
            'NEW', 'USED_USABLE' => 'AVAILABLE',
            'REPAIRABLE' => 'UNDER_REPAIR',
            'SCRAP' => 'SCRAP',
            default => 'DRAFT',
        };
    }

    private function isAllowedStatusTransition(string $oldStatus, string $newStatus, bool $adminCorrection, ?string $remarks): bool
    {
        $normalize = static fn (string $status): string => match ($status) {
            'IN_STOCK', 'USABLE_STORE' => 'AVAILABLE',
            'INSTALLED', 'ISSUED' => 'IN_USE',
            default => $status,
        };
        $oldStatus = $normalize($oldStatus);
        $newStatus = $normalize($newStatus);
        if ($oldStatus === $newStatus) return true;
        if (in_array($oldStatus, ['SCRAP', 'LOST'], true)) return $adminCorrection && trim((string) $remarks) !== '';
        $transitions = [
            'DRAFT' => ['AVAILABLE', 'SCRAP', 'LOST'],
            'AVAILABLE' => ['IN_USE', 'UNDER_REPAIR', 'SCRAP', 'LOST'],
            'IN_USE' => ['AVAILABLE', 'UNDER_REPAIR', 'SCRAP', 'LOST'],
            'UNDER_REPAIR' => ['AVAILABLE', 'SCRAP'],
        ];

        return in_array($newStatus, $transitions[$oldStatus] ?? [], true);
    }

    private function isTireCategory(?string $categoryName, ?string $categoryType): bool
    {
        $categoryNames = array_map('strtolower', TireMasterValues::TIRE_CATEGORY_NAMES);

        return in_array(strtolower(trim((string) $categoryName)), $categoryNames, true)
            || in_array(strtolower(trim((string) $categoryType)), TireMasterValues::TIRE_CATEGORY_TYPES, true);
    }

    private function valueExists(string $field, string $value, ?int $exceptId): bool
    {
        $builder = $this->db->table('tires')->select('id')->where($field, $value);
        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }

    private function hasTransactions(int $tireId): bool
    {
        foreach ([
            'tire_stock_movements', 'tire_movements', 'tire_assignments',
            'tire_inspections', 'tire_replacements', 'tire_transactions',
        ] as $table) {
            if (! $this->db->tableExists($table) || ! $this->db->fieldExists('tire_id', $table)) {
                continue;
            }
            if ($this->db->table($table)->where('tire_id', $tireId)->countAllResults() > 0) {
                return true;
            }
        }

        return false;
    }

    private function writeAudit(int $tireId, string $action, ?array $oldValues, ?array $newValues, ?int $userId): bool
    {
        if (! $this->db->tableExists('audit_logs')) {
            return true;
        }

        $data = [
            'entity_type' => 'Tire',
            'entity_id' => $tireId,
            'action' => $action,
            'old_values' => $oldValues === null ? null : json_encode($oldValues, JSON_THROW_ON_ERROR),
            'new_values' => $newValues === null ? null : json_encode($newValues, JSON_THROW_ON_ERROR),
            'user_id' => $userId,
            'ip_address' => service('request')->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        try {
            return $this->db->table('audit_logs')->insert($data);
        } catch (Throwable $exception) {
            log_message('error', 'Tire audit log insert failed: {message}', ['message' => $exception->getMessage()]);

            return false;
        }
    }

    /** @return list<array{action_type: string, field_changed: string, old_value: ?string, new_value: ?string, comment: ?string}> */
    private function buildActivityEvents(object $existing, array $newValues, string $statusReason): array
    {
        $trackedFields = [
            'serial_no', 'barcode', 'tire_type_id', 'condition_status', 'lifecycle_status',
            'supplier_id', 'warehouse_location_id', 'source_type', 'source_reference', 'manufacture_date', 'purchase_date', 'received_date', 'purchase_cost',
            'initial_tread_depth', 'latest_tread_depth', 'latest_pressure_bar', 'remarks',
        ];
        $events = [];

        foreach ($newValues as $field => $newValue) {
            if (! in_array($field, $trackedFields, true)) {
                continue;
            }

            $oldValue = $existing->{$field} ?? null;
            if ($this->activityValue($oldValue) === $this->activityValue($newValue)) {
                continue;
            }
            $oldText = $this->activityDisplayValue($field, $oldValue);
            $newText = $this->activityDisplayValue($field, $newValue);

            $action = match ($field) {
                'lifecycle_status' => 'STATUS_CHANGED',
                'condition_status' => 'CONDITION_CHANGED',
                'remarks' => 'COMMENT_ADDED',
                default => 'FIELD_EDITED',
            };

            $comment = match ($field) {
                'lifecycle_status' => $statusReason !== '' ? $statusReason : null,
                'remarks' => $newText,
                default => null,
            };
            $events[] = [
                'action_type' => $action,
                'field_changed' => $field,
                'old_value' => $oldText,
                'new_value' => $newText,
                'comment' => $comment,
            ];
        }

        return $events;
    }

    private function activityValue(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        return is_scalar($value) ? (string) $value : json_encode($value, JSON_THROW_ON_ERROR);
    }

    private function activityDisplayValue(string $field, mixed $value): ?string
    {
        $valueText = $this->activityValue($value);
        if ($valueText === null) {
            return null;
        }

        $reference = match ($field) {
            'supplier_id' => ['suppliers', ['name']],
            'warehouse_location_id' => ['warehouse_locations', ['name']],
            'tire_type_id' => ['tire_specifications', ['description']],
            'tire_brand_id' => ['tire_brands', ['brand_name']],
            'current_position_id' => ['tire_positions', ['position_code']],
            'current_vehicle_id' => ['vehicles', ['plate_number', 'plate_no', 'vehicle_number', 'registration_number', 'name', 'code']],
            'item_id' => ['items', ['code', 'title']],
            default => null,
        };

        if ($reference !== null && ctype_digit($valueText)) {
            [$table, $candidateFields] = $reference;
            if ($this->db->tableExists($table)) {
                $row = $this->db->table($table)->where('id', (int) $valueText)->get()->getRowArray();
                if ($row !== null) {
                    $parts = [];
                    foreach ($candidateFields as $candidateField) {
                        if (isset($row[$candidateField]) && trim((string) $row[$candidateField]) !== '') {
                            $parts[] = trim((string) $row[$candidateField]);
                            if ($table !== 'items') {
                                break;
                            }
                        }
                    }
                    if ($parts !== []) {
                        return implode(' · ', $parts);
                    }
                }
            }
        }

        return match ($field) {
            'lifecycle_status', 'condition_status', 'source_type' => ucwords(strtolower(str_replace('_', ' ', $valueText))),
            'is_active' => $valueText === '1' ? 'Active' : 'Inactive',
            default => $valueText,
        };
    }

    private function writeActivity(
        int $tireId,
        string $actionType,
        ?string $fieldChanged,
        mixed $oldValue,
        mixed $newValue,
        ?string $comment,
        ?int $userId
    ): bool {
        if (! $this->db->tableExists('tire_activity_logs')) {
            return true;
        }

        try {
            $data = [
                'tire_id' => $tireId,
                'action_type' => strtoupper($actionType),
                'field_changed' => $fieldChanged,
                'old_value' => $this->activityValue($oldValue),
                'new_value' => $this->activityValue($newValue),
                'comment' => $comment === '' ? null : $comment,
            ];
            foreach (['changed_by', 'created_by'] as $field) {
                if ($this->db->fieldExists($field, 'tire_activity_logs')) $data[$field] = $userId;
            }
            foreach (['changed_at', 'created_at'] as $field) {
                if ($this->db->fieldExists($field, 'tire_activity_logs')) $data[$field] = date('Y-m-d H:i:s');
            }

            return $this->db->table('tire_activity_logs')->insert($data);
        } catch (Throwable $exception) {
            log_message('error', 'Tire activity log insert failed: {message}', ['message' => $exception->getMessage()]);

            return false;
        }
    }

    private function auditValues(object $tire): array
    {
        return [
            'serial_no' => $tire->serial_no,
            'barcode' => $tire->barcode,
            'item_id' => $tire->item_id,
            'tire_type_id' => $tire->tire_type_id,
            'tire_brand_id' => $tire->tire_brand_id,
            'condition_status' => $tire->condition_status,
            'lifecycle_status' => $tire->lifecycle_status,
            'source_type' => $tire->source_type,
            'source_reference' => $tire->source_reference,
            'supplier_id' => $tire->supplier_id,
            'warehouse_location_id' => $tire->warehouse_location_id,
            'current_vehicle_id' => $tire->current_vehicle_id ?? null,
            'current_position_id' => $tire->current_position_id ?? null,
            'installed_date' => $tire->installed_date ?? null,
            'installed_odometer_km' => $tire->installed_odometer_km ?? null,
            'received_date' => $tire->received_date,
            'long_storage_flag' => (int) $tire->long_storage_flag,
            'is_active' => (int) $tire->is_active,
        ];
    }

    private function runTransaction(callable $callback): bool
    {
        try {
            $this->db->transBegin();
            if (! $callback() || ! $this->db->transStatus()) {
                $this->db->transRollback();

                return false;
            }

            return $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tire Master transaction failed: {message}', ['message' => $exception->getMessage()]);

            return false;
        }
    }

    private function persistStorageCalculation(int $id, ?int $storageDays, bool $longStorage): void
    {
        $this->db->table('tires')->where('id', $id)->update([
            'storage_days' => $storageDays,
            'long_storage_flag' => $longStorage ? 1 : 0,
        ]);
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }

    private function nullablePositiveInt(mixed $value): ?int
    {
        $value = trim((string) ($value ?? ''));

        return $value !== '' && ctype_digit($value) && (int) $value > 0 ? (int) $value : null;
    }

    private function isValidDate(string $date): bool
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        return $parsed !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $parsed->format('Y-m-d') === $date;
    }
}
