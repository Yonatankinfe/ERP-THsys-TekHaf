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
        $longStorageDays = $this->longStorageDays();
        $result = $this->tiresModel->listForMaster($filters, $longStorageDays);
        $rows = $result['records'];
        $total = $result['total'];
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
                $this->tiresModel->persistStorageCalculation((int) $row->id, $row->storage_days, $row->long_storage_flag);
            }
        }

        return ['records' => $rows, 'total' => $total];
    }

    /** @return array{total: int, in_stock: int, installed: int, under_repair: int} */
    public function dashboardSummary(): array
    {
        $summary = $this->tiresModel->dashboardSummary();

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

        $row = $this->tiresModel->findMasterRecordByHashId($hashId);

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
        $hashId = $this->tiresModel->findHashIdById($id);

        return $hashId === null ? null : $this->findTireByHashId($hashId);
    }

    /** @return list<object> Linked specifications with registration eligibility metadata. */
    public function tireTypesForSelect(): array
    {
        $rows = $this->tiresModel->getTypeOptionsForMaster();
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
        $brands = $this->tiresModel->getBrandOptions(true);
        $suppliers = $this->tiresModel->getSupplierOptions(true);
        $locations = $this->tiresModel->getWarehouseLocationOptions(true, (int) ($tire->warehouse_location_id ?? 0));
        $vehicles = $this->tiresModel->getVehicleOptions((int) ($tire->current_vehicle_id ?? 0));
        $positions = $this->tiresModel->getTirePositionOptions();
        usort($positions, static function (object $left, object $right): int {
            $assetOrder = strcmp((string) $left->asset_type, (string) $right->asset_type);
            if ($assetOrder !== 0) return $assetOrder;
            $leftNumber = preg_match('/^(\d+)-/', (string) $left->position_code, $leftMatch) ? (int) $leftMatch[1] : PHP_INT_MAX;
            $rightNumber = preg_match('/^(\d+)-/', (string) $right->position_code, $rightMatch) ? (int) $rightMatch[1] : PHP_INT_MAX;

            return $leftNumber === $rightNumber
                ? strcmp((string) $left->position_code, (string) $right->position_code)
                : $leftNumber <=> $rightNumber;
        });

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
        $brands = $this->tiresModel->getBrandOptions(false);
        $tireTypes = $this->tiresModel->getSpecificationFilterOptions();
        $suppliers = $this->tiresModel->getSupplierOptions();
        $locations = $this->tiresModel->getWarehouseLocationOptions(false);
        $vehicles = $this->tiresModel->getVehicleOptions();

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

        return $serialNo !== '' && ! $this->tiresModel->hasValue('serial_no', $serialNo, $tireId);
    }

    /** True when a barcode is blank or available, excluding the current record on edit. */
    public function validateBarcode(?string $barcode, ?int $tireId = null): bool
    {
        $barcode = strtoupper(trim((string) $barcode));

        return $barcode === '' || ! $this->tiresModel->hasValue('barcode', $barcode, $tireId);
    }

    public function getTireTypeDetails(string $hashId): ?object
    {
        return $this->tiresModel->findTypeDetailsByHashId($hashId);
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
            $saved = $this->tiresModel->updateTireFields((int) $tire->id, [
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
            $saved = $this->tiresModel->updateTireFields((int) $tire->id, [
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
        return $this->tiresModel->hasTransactions($tireId);
    }

    public function statusHistory(int $tireId): array
    {
        return $this->historyModel->historyForTire($tireId);
    }

    /** @return list<object> */
    public function activityHistory(int $tireId): array
    {
        return $this->tiresModel->getActivityHistory($tireId);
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
        return $this->tiresModel->longStorageDays();
    }

    private function saveTire(?object $existing, array $input, ?int $userId, bool $formSave = false, bool $allowSerialCorrection = false): array
    {
        $errors = [];
        $id = $existing === null ? null : (int) $existing->id;
        $locked = $id !== null && $this->tiresModel->hasTransactions($id);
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
        if ($supplierId !== null && ! $this->tiresModel->supplierExists($supplierId)) {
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
            if (! $this->tiresModel->hasTable('warehouse_locations')) {
                $errors[] = 'Warehouse locations are not configured.';
            } else {
                $location = $this->tiresModel->findWarehouseLocation($locationId);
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
        $selectedPosition = $currentPositionId === null ? null : $this->tiresModel->findPosition($currentPositionId, true);
        $positionIsSpare = $selectedPosition !== null && $selectedPosition->asset_type === 'spare';
        if ($isInUse && $currentAssignment === null && $responsibleEmployeeId === null) {
            $errors[] = 'Responsible employee is required.';
        }
        if ($isInUse && $currentVehicleId === null && ! $positionIsSpare) $errors[] = 'Choose a valid current vehicle or trailer.';
        if ($isInUse && $currentVehicleId !== null && $this->tiresModel->hasTable('vehicles')) {
            if (! $this->tiresModel->isValidCurrentVehicle($currentVehicleId) && (int) ($existing->current_vehicle_id ?? 0) !== $currentVehicleId) {
                $errors[] = 'Choose an active current vehicle or trailer.';
            }
        }
        if ($isInUse && $currentPositionId === null) {
            $errors[] = 'Choose a valid current tire position.';
        }
        if ($isInUse && $currentPositionId !== null && $this->tiresModel->hasTable('tire_positions')) {
            if (! $this->tiresModel->isValidCurrentPosition($currentPositionId) && (int) ($existing->current_position_id ?? 0) !== $currentPositionId) {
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
            if ($this->tiresModel->hasColumn('tires', $field)) {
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

    private function writeAudit(int $tireId, string $action, ?array $oldValues, ?array $newValues, ?int $userId): bool
    {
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

        return $this->tiresModel->insertAuditLog($data);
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
            $row = $this->tiresModel->findReferenceRow($table, (int) $valueText);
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
        $data = [
            'tire_id' => $tireId,
            'action_type' => strtoupper($actionType),
            'field_changed' => $fieldChanged,
            'old_value' => $this->activityValue($oldValue),
            'new_value' => $this->activityValue($newValue),
            'comment' => $comment === '' ? null : $comment,
        ];

        return $this->tiresModel->insertActivityLog($data, $userId);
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
