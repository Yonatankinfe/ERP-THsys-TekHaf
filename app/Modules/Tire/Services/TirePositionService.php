<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Entities\TirePosition;
use App\Modules\Tire\Models\TirePositionsModel;
use Throwable;

/** Validation and business rules for Tire Position CRUD. */
class TirePositionService
{
    private const ASSET_TYPES = ['truck', 'trailer', 'spare'];
    private const AXLE_TYPES  = ['steering', 'drive', 'trailer', 'spare'];
    private const SIDES       = ['left', 'right', 'center'];

    public function __construct(private TirePositionsModel $model)
    {
    }

    /** @return list<TirePosition> */
    public function all(): array
    {
        return $this->model->getAllOrdered();
    }

    /** Returns only active positions for future tire placement selectors. */
    public function forAssetSelect(string $assetType): array
    {
        $assetType = strtolower(trim($assetType));
        if (! in_array($assetType, self::ASSET_TYPES, true)) {
            return [];
        }

        return $this->model->getActiveForAsset($assetType);
    }

    public function findByHashId(string $hashId): ?TirePosition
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
        $position = $this->findByHashId($hashId);
        if ($position === null) {
            return ['success' => false, 'message' => 'Tire position not found.'];
        }

        return $this->save((int) $position->id, $input, $userId);
    }

    public function delete(string $hashId): bool
    {
        $position = $this->findByHashId($hashId);

        return $position !== null && $this->model->delete((int) $position->id);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function setActive(string $hashId, int $isActive, ?int $userId): array
    {
        if (! in_array($isActive, [0, 1], true)) {
            return ['success' => false, 'errors' => ['Choose a valid active or inactive status.']];
        }

        $position = $this->findByHashId($hashId);
        if ($position === null) {
            return ['success' => false, 'message' => 'Tire position not found.'];
        }

        if ((int) $position->is_active === $isActive) {
            return ['success' => true];
        }

        if (! $this->model->update((int) $position->id, [
            'is_active'  => $isActive,
            'updated_by' => $userId,
        ])) {
            return ['success' => false, 'message' => 'Tire position status could not be updated.'];
        }

        return ['success' => true];
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(?int $id, array $input, ?int $userId): array
    {
        $input['asset_type']    = strtolower(trim((string) ($input['asset_type'] ?? '')));
        $input['position_code'] = strtoupper(trim((string) ($input['position_code'] ?? '')));
        $input['axle_type']     = strtolower(trim((string) ($input['axle_type'] ?? '')));
        $input['side']          = strtolower(trim((string) ($input['side'] ?? '')));
        $input['description']   = trim((string) ($input['description'] ?? ''));
        $input['is_active']     = trim((string) ($input['is_active'] ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'asset_type' => [
                'label' => 'Asset type',
                'rules' => 'required|in_list[' . implode(',', self::ASSET_TYPES) . ']',
            ],
            'position_code' => [
                'label' => 'Position code',
                'rules' => 'required|alpha_dash|min_length[2]|max_length[30]',
            ],
            'axle_type' => [
                'label' => 'Axle type',
                'rules' => 'required|in_list[' . implode(',', self::AXLE_TYPES) . ']',
            ],
            'side' => [
                'label' => 'Side',
                'rules' => 'permit_empty|in_list[' . implode(',', self::SIDES) . ']',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty|max_length[2000]',
            ],
            'is_active' => [
                'label' => 'Status',
                'rules' => 'required|in_list[0,1]',
            ],
        ]);

        if (! $validation->run($input)) {
            return ['success' => false, 'errors' => array_values($validation->getErrors())];
        }

        if ($this->model->positionCodeExists($input['asset_type'], $input['position_code'], $id)) {
            return ['success' => false, 'errors' => ['Position code must be unique for this asset type.']];
        }

        $data = [
            'asset_type'    => $input['asset_type'],
            'position_code' => $input['position_code'],
            'axle_type'     => $input['axle_type'],
            'side'          => $input['side'] !== '' ? $input['side'] : null,
            'description'   => $input['description'] !== '' ? $input['description'] : null,
            'is_active'     => (int) $input['is_active'],
            'updated_by'    => $userId,
        ];

        if ($id === null) {
            $data['hash_id']   = $this->model->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        try {
            if (! $this->model->save($id === null ? $data : ['id' => $id] + $data)) {
                return ['success' => false, 'message' => 'Tire position could not be saved.'];
            }

            return ['success' => true];
        } catch (Throwable $exception) {
            log_message('error', 'Tire position save failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire position could not be saved.'];
        }
    }
}
