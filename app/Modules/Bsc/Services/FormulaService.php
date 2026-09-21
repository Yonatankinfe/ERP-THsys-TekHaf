<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use App\Modules\Bsc\Models\BscFormulasModel;
use Exception;

class FormulaService
{
    private BscFormulasModel $model;

    public function __construct(BscFormulasModel $model)
    {
        $this->model = $model;
    }

    protected function validationRules(): array
    {
        return [
            'name'        => ['label' => 'Name',        'rules' => 'required|min_length[2]|max_length[100]'],
            'expression'  => ['label' => 'Expression',  'rules' => 'required|max_length[255]'],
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
     * Select options for KPI forms: id => name — active only.
     */
    public function forSelect(): array
    {
        $options = [];

        foreach ($this->model->getAllOrdered() as $formula) {
            if ($formula->is_active) {
                $options[$formula->id] = $formula->name;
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
                : ['success' => false, 'errors' => ['Formula could not be saved to the database.']];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function validateAndUpdate(int $id, array $post): array
    {
        $formula = $this->model->find($id);
        if (! $formula) {
            return ['success' => false, 'message' => 'Formula not found.'];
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
            $ok = $this->model->update($id, $this->prepareData($post, $formula));

            return $ok
                ? ['success' => true]
                : ['success' => false, 'message' => 'Formula could not be updated.'];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function delete(int $id): bool
    {
        $formula = $this->model->find($id);
        if (! $formula) {
            return false;
        }

        return $this->model->delete($id);
    }

    public function toggle(int $id): bool
    {
        $formula = $this->model->find($id);
        if (! $formula) {
            return false;
        }

        return $this->model->update($id, ['is_active' => $formula->is_active ? 0 : 1]);
    }

    // ─────────────────────── Business rules ───────────────────────

    private function validateBusinessRules(array $post, ?int $exceptId = null): array
    {
        $errors = [];

        if ($this->model->nameExists(trim($post['name'] ?? ''), $exceptId)) {
            $errors[] = sprintf('A formula named "%s" already exists.', $post['name']);
        }

        $expressionError = $this->validateExpression($post['expression'] ?? '');
        if ($expressionError !== null) {
            $errors[] = $expressionError;
        }

        return $errors;
    }

    /**
     * Expressions are data, never code — validate them so they can be
     * evaluated safely later (placeholders + arithmetic only).
     */
    private function validateExpression(string $expression): ?string
    {
        if (! preg_match('/^[0-9a-zA-Z_\+\-\*\/\(\)\.\s\{\}]+$/', $expression)) {
            return 'The expression contains invalid characters. Allowed: numbers, letters, + - * / ( ) . and {placeholders}.';
        }

        if (substr_count($expression, '{') !== substr_count($expression, '}')) {
            return 'Curly braces must be balanced, e.g. {actual}.';
        }

        if (preg_match_all('/\{([^}]*)\}/', $expression, $m)) {
            foreach ($m[1] as $token) {
                if (! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $token)) {
                    return sprintf('"{s}" is not a valid variable name. Use letters, numbers and underscores, starting with a letter.', $token);
                }
            }
        }

        return null;
    }

    private function prepareData(array $post, ?object $existing = null): array
    {
        return [
            'name'        => trim($post['name'] ?? ''),
            'expression'  => preg_replace('/\s+/', ' ', trim($post['expression'] ?? '')),
            'description' => trim($post['description'] ?? '') ?: null,
            'sort_order'  => (int) ($existing->sort_order ?? $this->model->getNextSortOrder()),
            'is_active'   => isset($post['is_active']) ? 1 : 0,
        ];
    }
}