<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscUnitsModel;
use Exception;

class UnitService
{
    private BscUnitsModel $model;

    public function __construct(BscUnitsModel $model)
    {
        $this->model = $model;
    }

    protected function validationRules(): array
    {
        return [
            'name'        => ['label' => 'Name',        'rules' => 'required|min_length[2]|max_length[50]'],
            'symbol'      => ['label' => 'Symbol',      'rules' => 'required|max_length[20]'],
            'description' => ['label' => 'Description', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    public function all(): array
    {
        return $this->model->getAllOrdered();
    }

    public function find(int $id)
    {
        return $this->model->find($id);
    }

    /**
     * Select options for KPI forms: name => "Name (Symbol)" — active only.
     */
    public function forSelect(): array
    {
        $options = [];

        foreach ($this->model->getAllOrdered() as $unit) {
            if ($unit->is_active) {
                $options[$unit->name] = $unit->label();
            }
        }

        return $options;
    }

    public function reorder(array $orderedIds): bool
    {
        return $this->model->reorder($orderedIds);
    }

    public function validateAndSave(array $post): array
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (! $validation->run($post)) {
            return ['success' => false, 'errors' => $validation->getErrors()];
        }

        $errors = $this->validateBusinessRules($post);
        if (! empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            $ok = $this->model->save($this->prepareData($post));

            return $ok
                ? ['success' => true]
                : ['success' => false, 'errors' => ['Unit could not be saved to the database.']];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function validateAndUpdate(int $id, array $post): array
    {
        $unit = $this->model->find($id);
        if (! $unit) {
            return ['success' => false, 'message' => 'Unit not found.'];
        }

        $validation = \Config\Services::validation();
        $validation->setRules($this->validationRules());

        if (! $validation->run($post)) {
            return ['success' => false, 'errors' => $validation->getErrors()];
        }

        $errors = $this->validateBusinessRules($post, $id);
        if (! empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            $ok = $this->model->update($id, $this->prepareData($post, $unit));

            return $ok
                ? ['success' => true]
                : ['success' => false, 'message' => 'Unit could not be updated.'];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function delete(int $id): bool
    {
        $unit = $this->model->find($id);
        if (! $unit) {
            return false;
        }

        return $this->model->delete($id);
    }

    public function toggle(int $id): bool
    {
        $unit = $this->model->find($id);
        if (! $unit) {
            return false;
        }

        return $this->model->update($id, ['is_active' => $unit->is_active ? 0 : 1]);
    }

    // ─────────────────────── Business rules ───────────────────────

    private function validateBusinessRules(array $post, ?int $exceptId = null): array
    {
        $errors = [];
        $name   = strtolower(trim($post['name'] ?? ''));

        if ($this->model->nameExists($name, $exceptId)) {
            $errors[] = sprintf('A unit named "%s" already exists.', $post['name']);
        }

        return $errors;
    }

    private function prepareData(array $post, ?object $existing = null): array
    {
        return [
            'name'        => strtolower(trim($post['name'] ?? '')),
            'symbol'      => trim($post['symbol'] ?? ''),
            'description' => trim($post['description'] ?? '') ?: null,
            'sort_order'  => (int) ($existing->sort_order ?? $this->model->getNextSortOrder()),
            'is_active'   => isset($post['is_active']) ? 1 : 0,
        ];
    }
}