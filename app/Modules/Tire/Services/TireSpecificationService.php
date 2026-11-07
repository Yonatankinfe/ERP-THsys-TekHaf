<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireAxleTypes;
use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Constants\TireSpecificationTypes;
use App\Modules\Tire\Entities\TireSpecification;
use App\Modules\Tire\Models\TireSpecificationsModel;
use Throwable;

/** Validation and policy-default behavior for reusable tire specifications. */
class TireSpecificationService
{
    public function __construct(
        private TireSpecificationsModel $model,
        private TireBrandService $brandService,
        private TirePolicyService $policyService
    ) {
    }

    /** @return list<TireSpecification> */
    public function all(): array
    {
        return $this->applyPolicyDefaults($this->model->getAllOrdered());
    }

    /** Only active tire specifications on active brands are offered for new tire registration. */
    public function forSelect(): array
    {
        return $this->applyPolicyDefaults($this->model->getActiveForSelect());
    }

    /** @return array<string, float|string|null> */
    public function policyDefaults(): array
    {
        $defaults = [];
        foreach (TireSpecificationTypes::POLICY_CODES as $code) {
            $defaults[$code] = null;
            $defaults[TireSpecificationTypes::POLICY_UNIT_KEYS[$code]] = TireSpecificationTypes::POLICY_UNITS[$code];
        }

        $today = date('Y-m-d');

        foreach ($this->policyService->all() as $parameter) {
            $code = (string) $parameter->parameter_code;

            if (! $parameter->is_active || $parameter->value_number === null
                || (string) $parameter->effective_date > $today
                || ! in_array($code, TireSpecificationTypes::POLICY_CODES, true)) {
                continue;
            }

            $defaults[$code]    = (float) $parameter->value_number;
            $unitKey            = TireSpecificationTypes::POLICY_UNIT_KEYS[$code];
            $defaultUnit        = TireSpecificationTypes::POLICY_UNITS[$code];
            $defaults[$unitKey] = (string) (($parameter->current_unit_symbol ?? $parameter->unit_symbol) ?: $defaultUnit);
        }

        return $defaults;
    }

    /** @return list<object> Inventory items categorized as tires, including inactive rows for clear UI feedback. */
    public function itemOptions(): array
    {
        return db_connect()->table('items')
            ->select('items.id, items.code, items.title, items.is_in_active')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('items.deleted_at', null)
            ->groupStart()
                ->whereIn('ic.name', TireMasterValues::TIRE_CATEGORY_NAMES)
                ->orWhereIn('items.category_type', TireMasterValues::TIRE_CATEGORY_TYPES)
            ->groupEnd()
            ->orderBy('items.title', 'ASC')
            ->get()->getResult();
    }

    public function findByHashId(string $hashId): ?TireSpecification
    {
        $specification = $this->model->findByHashId($hashId);

        return $specification === null ? null : $this->applyPolicyDefaults([$specification])[0];
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function create(array $input, ?int $userId): array
    {
        return $this->save(null, $input, $userId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function update(string $hashId, array $input, ?int $userId): array
    {
        $specification = $this->model->findByHashId($hashId);
        if ($specification === null) {
            return ['success' => false, 'message' => 'Tire specification not found.'];
        }

        return $this->save((int) $specification->id, $input, $userId, (int) $specification->brand_id);
    }

    public function delete(string $hashId): bool
    {
        $specification = $this->model->findByHashId($hashId);

        return $specification !== null && $this->model->delete((int) $specification->id);
    }

    /** @param list<TireSpecification> $specifications
     *  @return list<TireSpecification>
     */
    private function applyPolicyDefaults(array $specifications): array
    {
        $defaults = $this->policyDefaults();
        foreach ($specifications as $specification) {
            $specification->effective_standard_pressure = $specification->standard_pressure ?? $defaults['standard_tire_pressure'];
            $specification->standard_pressure_unit = $defaults['standard_tire_pressure_unit'];
            $specification->effective_minimum_truck_tread_mm = $specification->minimum_truck_tread_mm ?? $defaults['minimum_truck_tread_depth'];
            $specification->minimum_truck_tread_unit = $defaults['minimum_truck_tread_unit'];
            $specification->effective_minimum_trailer_tread_mm = $specification->minimum_trailer_tread_mm ?? $defaults['minimum_trailer_tread_depth'];
            $specification->minimum_trailer_tread_unit = $defaults['minimum_trailer_tread_unit'];
        }

        return $specifications;
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(?int $id, array $input, ?int $userId, ?int $existingBrandId = null): array
    {
        foreach ([
            'brand_hash_id', 'item_id', 'description', 'tire_size', 'pattern', 'tube_type', 'standard_pressure',
            'expected_distance_km', 'minimum_truck_tread_mm', 'minimum_trailer_tread_mm', 'is_active',
        ] as $field) {
            $input[$field] = trim((string) ($input[$field] ?? ''));
        }
        $input['tire_size'] = preg_replace('/\s+/', ' ', $input['tire_size']) ?? $input['tire_size'];
        $input['pattern'] = preg_replace('/\s+/', ' ', $input['pattern']) ?? $input['pattern'];
        $input['tube_type'] = strtolower($input['tube_type']);

        $validation = \Config\Services::validation();
        $validation->setRules([
            'brand_hash_id'          => ['label' => 'Brand', 'rules' => 'required|max_length[40]'],
            'item_id'                => ['label' => 'Tire inventory item', 'rules' => 'required|is_natural_no_zero|is_not_unique[items.id]'],
            'description'            => ['label' => 'Description', 'rules' => 'permit_empty|max_length[2000]'],
            'tire_size'              => ['label' => 'Tire size', 'rules' => 'required|min_length[3]|max_length[50]'],
            'ply_rating'             => ['label' => 'Ply rating', 'rules' => 'required|integer|greater_than[0]|max_length[3]'],
            'pattern'                => ['label' => 'Pattern', 'rules' => 'required|min_length[2]|max_length[100]'],
            'tube_type'              => ['label' => 'Tube or tubeless', 'rules' => 'required|in_list[' . implode(',', TireSpecificationTypes::TUBE_TYPES) . ']'],
            'standard_pressure'      => ['label' => 'Standard pressure override', 'rules' => 'permit_empty|numeric|greater_than[0]|max_length[10]'],
            'expected_distance_km'   => ['label' => 'Expected distance coverage', 'rules' => 'required|numeric|greater_than[0]|max_length[12]'],
            'minimum_truck_tread_mm' => ['label' => 'Minimum truck tread override', 'rules' => 'permit_empty|numeric|greater_than[0]|max_length[8]'],
            'minimum_trailer_tread_mm' => ['label' => 'Minimum trailer tread override', 'rules' => 'permit_empty|numeric|greater_than[0]|max_length[8]'],
            'is_active'              => ['label' => 'Status', 'rules' => 'required|in_list[0,1]'],
        ]);

        if (! $validation->run($input)) {
            return ['success' => false, 'errors' => array_values($validation->getErrors())];
        }

        $item = db_connect()->table('items')
            ->select('items.id')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('items.id', (int) $input['item_id'])
            ->where('items.is_in_active', 1)
            ->where('items.deleted_at', null)
            ->groupStart()
                ->whereIn('ic.name', TireMasterValues::TIRE_CATEGORY_NAMES)
                ->orWhereIn('items.category_type', TireMasterValues::TIRE_CATEGORY_TYPES)
            ->groupEnd()
            ->get()->getRow();
        if ($item === null) {
            return ['success' => false, 'errors' => ['Choose an active inventory item categorized as a tire.']];
        }

        $suitableAxleTypes = $input['suitable_axle_types'] ?? [];
        if (! is_array($suitableAxleTypes)) {
            $suitableAxleTypes = [];
        }
        $suitableAxleTypes = array_filter(
            $suitableAxleTypes,
            static fn ($axleType): bool => is_string($axleType) || is_numeric($axleType)
        );
        $suitableAxleTypes = array_values(array_unique(array_map(
            static fn ($axleType): string => strtolower(trim((string) $axleType)),
            $suitableAxleTypes
        )));
        if ($suitableAxleTypes === [] || array_diff($suitableAxleTypes, TireAxleTypes::AXLE_TYPES) !== []) {
            return ['success' => false, 'errors' => ['Choose one or more suitable axle types.']];
        }

        $brand = $this->brandService->findByHashId($input['brand_hash_id']);
        if ($brand === null || (! $brand->is_active && (int) $brand->id !== $existingBrandId)) {
            return ['success' => false, 'errors' => ['Choose an active tire brand.']];
        }

        $plyRating = (int) $input['ply_rating'];
        if ($this->model->specificationExists((int) $brand->id, $input['tire_size'], $plyRating, $input['pattern'], $id)) {
            return ['success' => false, 'errors' => ['This brand, size, ply rating, and pattern combination already exists.']];
        }

        $defaults = $this->policyDefaults();
        $pressure = $input['standard_pressure'] !== '' ? (float) $input['standard_pressure'] : $defaults['standard_tire_pressure'];
        $truckTread = $input['minimum_truck_tread_mm'] !== '' ? (float) $input['minimum_truck_tread_mm'] : $defaults['minimum_truck_tread_depth'];
        $trailerTread = $input['minimum_trailer_tread_mm'] !== '' ? (float) $input['minimum_trailer_tread_mm'] : $defaults['minimum_trailer_tread_depth'];
        $missingDefaults = [];
        if ($pressure === null) {
            $missingDefaults[] = 'standard pressure';
        }
        if ($truckTread === null) {
            $missingDefaults[] = 'minimum truck tread';
        }
        if ($trailerTread === null) {
            $missingDefaults[] = 'minimum trailer tread';
        }
        if ($missingDefaults !== []) {
            return ['success' => false, 'errors' => ['Enter ' . implode(', ', $missingDefaults) . ' or configure the corresponding active Tire Policy values.']];
        }

        $data = [
            'brand_id'                 => (int) $brand->id,
            'item_id'                  => (int) $input['item_id'],
            'description'              => $input['description'] !== '' ? $input['description'] : null,
            'tire_size'                => $input['tire_size'],
            'ply_rating'               => $plyRating,
            'pattern'                  => $input['pattern'],
            'suitable_axle_types'      => implode(',', $suitableAxleTypes),
            'tube_type'                => $input['tube_type'],
            'standard_pressure'        => $input['standard_pressure'] !== '' ? (float) $input['standard_pressure'] : null,
            'expected_distance_km'     => (float) $input['expected_distance_km'],
            'minimum_truck_tread_mm'   => $input['minimum_truck_tread_mm'] !== '' ? (float) $input['minimum_truck_tread_mm'] : null,
            'minimum_trailer_tread_mm' => $input['minimum_trailer_tread_mm'] !== '' ? (float) $input['minimum_trailer_tread_mm'] : null,
            'is_active'                => (int) $input['is_active'],
            'updated_by'               => $userId,
        ];

        if ($id === null) {
            $data['hash_id']   = $this->model->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        try {
            $saved = $this->model->save($id === null ? $data : ['id' => $id] + $data);

            return $saved
                ? ['success' => true]
                : ['success' => false, 'message' => 'Tire specification could not be saved.'];
        } catch (Throwable $exception) {
            log_message('error', 'Tire specification save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire specification could not be saved.'];
        }
    }
}
