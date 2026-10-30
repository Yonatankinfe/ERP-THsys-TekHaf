<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Entities\TireServiceLocation;
use App\Modules\Tire\Models\TireServiceLocationsModel;
use Throwable;

/** Validation and business rules for tire service location CRUD. */
class TireServiceLocationService
{
    public function __construct(private TireServiceLocationsModel $model)
    {
    }

    /** @return list<TireServiceLocation> */
    public function all(): array
    {
        return $this->model->getAllOrdered();
    }

    /** Returns only active, approved tire service points for transaction selectors. */
    public function forTireServiceSelect(): array
    {
        return $this->model->getSelectableServicePoints();
    }

    /** Recheck a submitted service location before accepting a tire service transaction. */
    public function isSelectableForTireService(string $hashId): bool
    {
        return $this->model->findSelectableServicePoint($hashId) !== null;
    }

    public function findByHashId(string $hashId): ?TireServiceLocation
    {
        return $this->model->findByHashId($hashId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function create(array $input, ?int $userId): array
    {
        return $this->save(null, $input, $userId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function update(string $hashId, array $input, ?int $userId): array
    {
        $location = $this->findByHashId($hashId);
        if ($location === null) {
            return ['success' => false, 'message' => 'Tire service location not found.'];
        }

        return $this->save((int) $location->id, $input, $userId);
    }

    public function delete(string $hashId): bool
    {
        $location = $this->findByHashId($hashId);

        return $location !== null && $this->model->delete((int) $location->id);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(?int $id, array $input, ?int $userId): array
    {
        $input['branch_name'] = trim((string) ($input['branch_name'] ?? ''));
        $input['location'] = trim((string) ($input['location'] ?? ''));
        $input['is_tire_service_point'] = trim((string) ($input['is_tire_service_point'] ?? '0'));
        $input['is_active'] = trim((string) ($input['is_active'] ?? '0'));
        $input['remarks'] = trim((string) ($input['remarks'] ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'branch_name' => [
                'label' => 'Branch name',
                'rules' => 'required|max_length[120]',
            ],
            'location' => [
                'label' => 'Location',
                'rules' => 'required|max_length[255]',
            ],
            'is_tire_service_point' => [
                'label' => 'Tire service point',
                'rules' => 'required|in_list[0,1]',
            ],
            'is_active' => [
                'label' => 'Status',
                'rules' => 'required|in_list[0,1]',
            ],
            'remarks' => [
                'label' => 'Remarks',
                'rules' => 'permit_empty|max_length[2000]',
            ],
        ]);

        if (! $validation->run($input)) {
            return ['success' => false, 'errors' => array_values($validation->getErrors())];
        }

        if ($this->model->branchNameExists($input['branch_name'], $id)) {
            return ['success' => false, 'errors' => [lang('Tire.serviceLocationNameUnique')]];
        }

        $data = [
            'branch_name'           => $input['branch_name'],
            'location'              => $input['location'],
            'is_tire_service_point' => (int) $input['is_tire_service_point'],
            'is_active'             => (int) $input['is_active'],
            'remarks'               => $input['remarks'] !== '' ? $input['remarks'] : null,
            'updated_by'            => $userId,
        ];

        if ($id === null) {
            $data['hash_id'] = $this->model->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        try {
            if (! $this->model->save($id === null ? $data : ['id' => $id] + $data)) {
                return ['success' => false, 'message' => 'Tire service location could not be saved.'];
            }

            return ['success' => true];
        } catch (Throwable $exception) {
            log_message('error', 'Tire service location save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire service location could not be saved.'];
        }
    }
}
