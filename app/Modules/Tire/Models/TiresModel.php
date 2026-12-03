<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\Tire;
use App\Modules\Tire\Constants\TireMasterValues;
use CodeIgniter\Model;
use Throwable;

/** Data access for serialized tires. */
class TiresModel extends Model
{
    protected $table          = 'tires';
    protected $primaryKey     = 'id';
    protected $returnType     = Tire::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id', 'serial_no', 'barcode', 'item_id', 'tire_type_id', 'tire_brand_id',
        'condition_status', 'lifecycle_status', 'supplier_id', 'warehouse_location_id', 'source_type',
        'source_reference', 'goods_receiving_item_id', 'manufacture_date', 'purchase_date', 'received_date',
        'purchase_cost', 'initial_tread_depth', 'latest_tread_depth', 'latest_pressure_bar', 'latest_measurement_date', 'total_life_km',
        'long_storage_flag', 'storage_days', 'current_assignment_id', 'current_vehicle_id', 'current_position_id',
        'current_installed_date', 'current_installed_odometer', 'installed_date', 'installed_odometer_km', 'remarks', 'is_active', 'created_by', 'updated_by',
    ];

    /** @return array{records: list<object>, total: int} */
    public function listForMaster(array $filters, int $longStorageDays): array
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
            'brand_id' => 'tires.tire_brand_id',
            'tire_type_id' => 'tires.tire_type_id',
            'item_id' => 'tires.item_id',
            'lifecycle_status' => 'tires.lifecycle_status',
            'condition_status' => 'tires.condition_status',
            'source_type' => 'tires.source_type',
            'supplier_id' => 'tires.supplier_id',
            'warehouse_id' => 'tires.warehouse_location_id',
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
            $thresholdDate = date('Y-m-d', strtotime('-' . $longStorageDays . ' days'));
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
        $total = (int) $countBuilder->countAllResults();
        $records = $builder->orderBy('tires.created_at', 'DESC')->get()->getResult();

        return ['records' => $records, 'total' => $total];
    }

    public function dashboardSummary(): array
    {
        return $this->db->table($this->table)
            ->select("COUNT(*) AS total, SUM(CASE WHEN lifecycle_status IN ('AVAILABLE', 'IN_STOCK', 'USABLE_STORE') THEN 1 ELSE 0 END) AS in_stock, SUM(CASE WHEN lifecycle_status IN ('IN_USE', 'INSTALLED', 'ISSUED') THEN 1 ELSE 0 END) AS installed, SUM(CASE WHEN lifecycle_status = 'UNDER_REPAIR' THEN 1 ELSE 0 END) AS under_repair", false)
            ->where('deleted_at', null)
            ->where('is_active', 1)
            ->get()
            ->getRowArray() ?? [];
    }

    public function findMasterRecordByHashId(string $hashId): ?object
    {
        if ($hashId === '') {
            return null;
        }

        return $this->tireListBuilder()
            ->where('tires.hash_id', $hashId)
            ->where('tires.deleted_at', null)
            ->get()
            ->getRow();
    }

    public function findHashIdById(int $id): ?string
    {
        $record = $this->db->table($this->table)->select('hash_id')->where('id', $id)->where('deleted_at', null)->get()->getRow();

        return $record === null ? null : (string) $record->hash_id;
    }

    /** @return list<object> */
    public function getTypeOptionsForMaster(): array
    {
        return $this->db->table('tire_specifications ts')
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
            ->where('ts.item_id >', 0)
            ->orderBy('tb.brand_name', 'ASC')
            ->orderBy('ts.tire_size', 'ASC')
            ->orderBy('ts.ply_rating', 'ASC')
            ->get()->getResult();
    }

    public function findTypeDetailsByHashId(string $hashId): ?object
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

    /** @return list<object> */
    public function getBrandOptions(bool $activeOnly): array
    {
        $builder = $this->db->table('tire_brands')->select('id, brand_name');
        if ($activeOnly) {
            $builder->where('is_active', 1)->where('deleted_at', null);
        }

        return $builder->orderBy('brand_name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getSupplierOptions(bool $includeDetails = false): array
    {
        if (! $includeDetails) {
            return $this->db->table('suppliers')->select('id, name')->orderBy('name', 'ASC')->get()->getResult();
        }

        $fields = ['id', 'name'];
        foreach (['supplier_code', 'code', 'contact_person', 'phone', 'primary_email', 'address', 'city', 'tin', 'is_active', 'status'] as $field) {
            if ($this->db->fieldExists($field, 'suppliers')) {
                $fields[] = $field;
            }
        }

        return $this->db->table('suppliers')->select(implode(', ', $fields))->orderBy('name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getSpecificationFilterOptions(): array
    {
        return $this->db->table('tire_specifications ts')
            ->select('ts.id, ts.tire_size, ts.ply_rating, ts.pattern, tb.brand_name')
            ->join('tire_brands tb', 'tb.id = ts.brand_id', 'left')
            ->orderBy('tb.brand_name', 'ASC')
            ->orderBy('ts.tire_size', 'ASC')
            ->get()->getResult();
    }

    /** @return list<object> */
    public function getWarehouseLocationOptions(bool $activeOnly, int $includeId = 0): array
    {
        if (! $this->db->tableExists('warehouse_locations')) {
            return [];
        }

        $canJoinWarehouses = $this->db->tableExists('warehouses')
            && $this->db->fieldExists('warehouse_id', 'warehouse_locations');
        $builder = $this->db->table('warehouse_locations wl')->select('wl.id, wl.name', false);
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
            if ($includeId > 0) $builder->orWhere('wl.id', $includeId);
            $builder->groupEnd();
        }
        if ($this->db->fieldExists('deleted_at', 'warehouse_locations')) {
            $builder->groupStart()->where('wl.deleted_at', null);
            if ($includeId > 0) $builder->orWhere('wl.id', $includeId);
            $builder->groupEnd();
        }

        return $builder->orderBy('wl.name', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getVehicleOptions(int $includeId = 0): array
    {
        if (! $this->db->tableExists('vehicles') || ! $this->db->fieldExists('plate_number', 'vehicles')) {
            return [];
        }

        $builder = $this->db->table('vehicles')->select('id, plate_number');
        foreach (['brand', 'model', 'vehicle_type', 'status', 'deleted_at', 'current_odometer'] as $field) {
            if ($this->db->fieldExists($field, 'vehicles')) $builder->select($field);
        }
        if ($this->db->fieldExists('status', 'vehicles')) {
            $builder->groupStart()->where('status', 'active');
            if ($includeId > 0) $builder->orWhere('id', $includeId);
            $builder->groupEnd();
        }
        if ($this->db->fieldExists('deleted_at', 'vehicles')) {
            $builder->groupStart()->where('deleted_at', null);
            if ($includeId > 0) $builder->orWhere('id', $includeId);
            $builder->groupEnd();
        }

        return $builder->orderBy('plate_number', 'ASC')->get()->getResult();
    }

    /** @return list<object> */
    public function getTirePositionOptions(): array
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

        return $builder->orderBy('asset_type', 'ASC')->orderBy('position_code', 'ASC')->get()->getResult();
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

    public function hasTable(string $table): bool
    {
        return $this->db->tableExists($table);
    }

    public function hasColumn(string $table, string $column): bool
    {
        return $this->db->tableExists($table) && $this->db->fieldExists($column, $table);
    }

    public function hasValue(string $field, string $value, ?int $exceptId = null): bool
    {
        if (! in_array($field, ['serial_no', 'barcode'], true)) {
            return false;
        }

        $builder = $this->db->table($this->table)->select('id')->where($field, $value);
        if ($exceptId !== null) $builder->where('id !=', $exceptId);

        return $builder->get()->getRow() !== null;
    }

    public function supplierExists(int $supplierId): bool
    {
        return $this->db->table('suppliers')->where('id', $supplierId)->countAllResults() > 0;
    }

    public function findWarehouseLocation(int $locationId): ?object
    {
        if (! $this->db->tableExists('warehouse_locations')) return null;

        return $this->db->table('warehouse_locations')->where('id', $locationId)->get()->getRow();
    }

    public function findPosition(int $positionId, bool $excludeDeleted = false): ?object
    {
        if (! $this->db->tableExists('tire_positions')) return null;
        $builder = $this->db->table('tire_positions')->where('id', $positionId);
        if ($excludeDeleted && $this->db->fieldExists('deleted_at', 'tire_positions')) $builder->where('deleted_at', null);

        return $builder->get()->getRow();
    }

    public function isValidCurrentVehicle(int $vehicleId): bool
    {
        if (! $this->db->tableExists('vehicles')) return false;
        $builder = $this->db->table('vehicles')->where('id', $vehicleId);
        if ($this->db->fieldExists('deleted_at', 'vehicles')) $builder->where('deleted_at', null);
        if ($this->db->fieldExists('status', 'vehicles')) $builder->where('status', 'active');

        return $builder->countAllResults() > 0;
    }

    public function isValidCurrentPosition(int $positionId): bool
    {
        if (! $this->db->tableExists('tire_positions')) return false;
        $builder = $this->db->table('tire_positions')->where('id', $positionId);
        if ($this->db->fieldExists('is_active', 'tire_positions')) $builder->where('is_active', 1);
        if ($this->db->fieldExists('deleted_at', 'tire_positions')) $builder->where('deleted_at', null);

        return $builder->countAllResults() > 0;
    }

    public function updateTireFields(int $id, array $fields): bool
    {
        return (bool) $this->db->table($this->table)->where('id', $id)->update($fields);
    }

    public function persistStorageCalculation(int $id, ?int $storageDays, bool $longStorage): bool
    {
        return (bool) $this->db->table($this->table)->where('id', $id)->update([
            'storage_days' => $storageDays,
            'long_storage_flag' => $longStorage ? 1 : 0,
        ]);
    }

    public function hasTransactions(int $tireId): bool
    {
        foreach (['tire_stock_movements', 'tire_movements', 'tire_assignments', 'tire_inspections', 'tire_replacements', 'tire_transactions'] as $table) {
            if (! $this->db->tableExists($table) || ! $this->db->fieldExists('tire_id', $table)) continue;
            if ($this->db->table($table)->where('tire_id', $tireId)->countAllResults() > 0) return true;
        }

        return false;
    }

    public function getActivityHistory(int $tireId): array
    {
        if (! $this->db->tableExists('tire_activity_logs')) return [];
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

    public function findReferenceRow(string $table, int $id): ?array
    {
        if (! in_array($table, ['suppliers', 'warehouse_locations', 'tire_specifications', 'tire_brands', 'tire_positions', 'vehicles', 'items'], true)
            || ! $this->db->tableExists($table)) {
            return null;
        }

        return $this->db->table($table)->where('id', $id)->get()->getRowArray();
    }

    public function insertAuditLog(array $data): bool
    {
        if (! $this->db->tableExists('audit_logs')) return true;
        try {
            return $this->db->table('audit_logs')->insert($data);
        } catch (Throwable $exception) {
            log_message('error', 'Tire audit log insert failed: {message}', ['message' => $exception->getMessage()]);

            return false;
        }
    }

    public function insertActivityLog(array $data, ?int $userId): bool
    {
        if (! $this->db->tableExists('tire_activity_logs')) return true;
        try {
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

    private function tireListBuilder()
    {
        $hasAssignments = $this->db->tableExists('tire_assignments');
        $hasWarehouseLocations = $this->db->tableExists('warehouse_locations');
        $canJoinWarehouses = $hasWarehouseLocations
            && $this->db->tableExists('warehouses')
            && $this->db->fieldExists('warehouse_id', 'warehouse_locations');
        $hasSuppliers = $this->db->tableExists('suppliers');
        $hasCurrentVehicle = $this->db->fieldExists('current_vehicle_id', $this->table) && $this->db->tableExists('vehicles');
        $hasCurrentPosition = $this->db->fieldExists('current_position_id', $this->table) && $this->db->tableExists('tire_positions');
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
            foreach (['contact_person' => 'supplier_contact_person', 'phone' => 'supplier_phone', 'primary_email' => 'supplier_email', 'tin' => 'supplier_tin', 'address' => 'supplier_address', 'city' => 'supplier_city', 'is_active' => 'supplier_is_active', 'status' => 'supplier_status'] as $field => $alias) {
                if ($this->db->fieldExists($field, 'suppliers')) $select[] = 'suppliers.' . $field . ' AS ' . $alias;
            }
            $supplierCodeField = $this->db->fieldExists('supplier_code', 'suppliers')
                ? 'supplier_code'
                : ($this->db->fieldExists('code', 'suppliers') ? 'code' : null);
            $select[] = $supplierCodeField === null ? 'suppliers.id AS supplier_code' : 'suppliers.' . $supplierCodeField . ' AS supplier_code';
        }
        if ($hasWarehouseLocations) {
            foreach (['zone_identifier' => 'location_zone_identifier', 'location_type' => 'location_type', 'capacity' => 'location_capacity', 'current_occupancy' => 'location_current_occupancy', 'is_active' => 'location_is_active'] as $field => $alias) {
                if ($this->db->fieldExists($field, 'warehouse_locations')) $select[] = 'warehouse_locations.' . $field . ' AS ' . $alias;
            }
        }
        if ($hasCurrentVehicle) {
            foreach (['plate_number', 'brand', 'model', 'vehicle_type'] as $field) {
                if ($this->db->fieldExists($field, 'vehicles')) $select[] = 'current_vehicle.' . $field . ' AS current_vehicle_' . $field;
            }
        }
        if ($hasCurrentPosition) {
            foreach (['asset_type', 'position_code', 'axle_type', 'side'] as $field) {
                if ($this->db->fieldExists($field, 'tire_positions')) $select[] = 'current_position.' . $field . ' AS current_position_' . $field;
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

        $builder = $this->db->table($this->table)->select($select, false)
            ->join('items', 'items.id = tires.item_id', 'left')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->join('tire_specifications', 'tire_specifications.id = tires.tire_type_id', 'left')
            ->join('tire_brands', 'tire_brands.id = tires.tire_brand_id', 'left')
            ->join('tire_brand_categories', 'tire_brand_categories.id = tire_brands.category_id', 'left');
        if ($hasSuppliers) $builder->join('suppliers', 'suppliers.id = tires.supplier_id', 'left');
        if ($hasWarehouseLocations) $builder->join('warehouse_locations', 'warehouse_locations.id = tires.warehouse_location_id', 'left');
        if ($canJoinWarehouses) $builder->join('warehouses', 'warehouses.id = warehouse_locations.warehouse_id', 'left');
        if ($hasCurrentVehicle) $builder->join('vehicles current_vehicle', 'current_vehicle.id = tires.current_vehicle_id', 'left');
        if ($hasCurrentPosition) $builder->join('tire_positions current_position', 'current_position.id = tires.current_position_id', 'left');
        if ($hasAssignments) {
            $builder->join('tire_assignments active_assignment', "active_assignment.tire_id = tires.id AND active_assignment.status = 'ACTIVE' AND active_assignment.deleted_at IS NULL", 'left', false);
            if ($this->db->tableExists('vehicles') && $this->db->fieldExists('current_odometer', 'vehicles')) {
                $builder->join('vehicles active_vehicle', 'active_vehicle.id = active_assignment.vehicle_id', 'left');
            }
        }

        return $builder;
    }

    private function isValidDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = \DateTimeImmutable::getLastErrors();

        return $parsed !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            && $parsed->format('Y-m-d') === $date;
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
