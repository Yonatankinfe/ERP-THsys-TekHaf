<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Constants\TirePolicyValueTypes;
use App\Modules\Bsc\Entities\Unit;
use App\Modules\Bsc\Services\UnitService;
use App\Modules\Tire\Entities\TirePolicyParameter;
use App\Modules\Tire\Models\TirePolicyParametersModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use Throwable;

/** Validation and business rules for Tire Policy CRUD. */
class TirePolicyService
{
    public function __construct(
        private TirePolicyParametersModel $model,
        private UnitService $unitService
    ) {
    }

    public function all(): array
    {
        return $this->model->getAllOrdered();
    }

    /** @return list<Unit> */
    public function unitsForSelect(?int $selectedUnitId = null): array
    {
        return array_values(array_filter(
            $this->unitService->all(),
            static fn (Unit $unit): bool => $unit->is_active || (int) $unit->id === $selectedUnitId
        ));
    }

    public function findByHashId(string $hashId): ?TirePolicyParameter
    {
        $parameter = $this->model->findByHashId($hashId);
        if ($parameter === null || ! $parameter->unit_id) {
            return $parameter;
        }

        $parameter->current_unit_name   = $parameter->unit_name;
        $parameter->current_unit_symbol = $parameter->unit_symbol;
        $unit = $this->unitService->find((int) $parameter->unit_id);
        if ($unit !== null) {
            $parameter->current_unit_name   = $unit->name;
            $parameter->current_unit_symbol = $unit->symbol;
        }

        return $parameter;
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function create(array $input, ?int $userId): array
    {
        return $this->save(null, $input, $userId);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function update(string $hashId, array $input, ?int $userId): array
    {
        $parameter = $this->findByHashId($hashId);
        if ($parameter === null) {
            return ['success' => false, 'message' => 'Tire policy parameter not found.'];
        }

        return $this->save((int) $parameter->id, $input, $userId, $parameter);
    }

    public function delete(string $hashId): bool
    {
        $parameter = $this->findByHashId($hashId);

        return $parameter !== null && $this->model->delete((int) $parameter->id);
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    public function setActive(string $hashId, int $isActive, ?int $userId): array
    {
        if (! in_array($isActive, [0, 1], true)) {
            return ['success' => false, 'errors' => ['Choose a valid active or inactive status.']];
        }

        $parameter = $this->findByHashId($hashId);
        if ($parameter === null) {
            return ['success' => false, 'message' => 'Tire policy parameter not found.'];
        }

        $id = (int) $parameter->id;

        if ((int) $parameter->is_active === $isActive) {
            return ['success' => true];
        }

        $db = \Config\Database::connect();
        if (! $db->transBegin()) {
            return ['success' => false, 'message' => 'Tire policy status could not be updated.'];
        }

        try {
            if (! $this->model->archiveVersion($parameter, $userId)) {
                $db->transRollback();

                return ['success' => false, 'message' => 'Previous Tire Policy values could not be archived.'];
            }

            if (! $this->model->update($id, [
                'is_active'  => $isActive,
                'updated_by' => $userId,
            ]) || ! $db->transStatus()) {
                $db->transRollback();

                return ['success' => false, 'message' => 'Tire policy status could not be updated.'];
            }

            if (! $db->transCommit()) {
                $db->transRollback();

                return ['success' => false, 'message' => 'Tire policy status could not be updated.'];
            }

            return ['success' => true];
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Tire policy status update failed: {message}', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tire policy status could not be updated.'];
        }
    }

    /** @return array{success: bool, errors?: list<string>, message?: string} */
    private function save(
        ?int $id,
        array $input,
        ?int $userId,
        ?TirePolicyParameter $existing = null
    ): array
    {
        $input['parameter_code'] = strtolower(trim((string) ($input['parameter_code'] ?? '')));
        $input['parameter_name'] = trim((string) ($input['parameter_name'] ?? ''));
        $input['value_type']     = strtolower(trim((string) ($input['value_type'] ?? '')));
        $input['value_number']   = trim((string) ($input['value_number'] ?? ''));
        $input['value_text']     = trim((string) ($input['value_text'] ?? ''));
        $input['unit_id']        = trim((string) ($input['unit_id'] ?? ''));
        $input['effective_date'] = trim((string) ($input['effective_date'] ?? ''));
        $input['description']    = trim((string) ($input['description'] ?? ''));

        if ($input['value_type'] === TirePolicyValueTypes::NUMBER) {
            $input['value_text'] = '';
        } elseif ($input['value_type'] === TirePolicyValueTypes::TEXT) {
            $input['value_number'] = '';
            $input['unit_id']      = '';
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'parameter_code' => [
                'label' => 'Parameter code',
                'rules' => 'required|alpha_dash|min_length[2]|max_length[80]',
            ],
            'parameter_name' => [
                'label' => 'Parameter name',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'value_type' => [
                'label' => 'Value type',
                'rules' => 'required|in_list[' . implode(',', TirePolicyValueTypes::TYPES) . ']',
            ],
            'unit_id' => [
                'label' => 'Unit',
                'rules' => 'permit_empty|is_natural_no_zero',
            ],
            'value_number' => [
                'label' => 'Numeric value',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|max_length[20]',
            ],
            'value_text' => [
                'label' => 'Text value',
                'rules' => 'permit_empty|max_length[2000]',
            ],
            'effective_date' => [
                'label' => 'Effective date',
                'rules' => 'required|valid_date[Y-m-d]',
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

        $code   = $input['parameter_code'];
        $number = $input['value_number'];
        $text   = $input['value_text'];

        if ($input['value_type'] === TirePolicyValueTypes::NUMBER && $number === '') {
            return ['success' => false, 'errors' => ['Enter a numeric value.']];
        }

        if ($input['value_type'] === TirePolicyValueTypes::TEXT && $text === '') {
            return ['success' => false, 'errors' => ['Enter a text value.']];
        }

        $unit = null;
        if ($input['value_type'] === TirePolicyValueTypes::NUMBER) {
            if ($input['unit_id'] === '') {
                return ['success' => false, 'errors' => ['Choose a unit from BSC Units.']];
            }

            $unit = $this->unitService->find((int) $input['unit_id']);
            if ($unit === null) {
                return ['success' => false, 'errors' => ['Choose a valid unit from BSC Units.']];
            }

            $isExistingUnit = $existing !== null && (int) $existing->unit_id === (int) $unit->id;
            if (! $unit->is_active && ! $isExistingUnit) {
                return ['success' => false, 'errors' => ['Choose an active unit from BSC Units.']];
            }
        }

        if ($number !== '') {
            $numberParts   = explode('.', $number, 2);
            $integerDigits = strlen(ltrim($numberParts[0], '0'));
            $decimalDigits = strlen($numberParts[1] ?? '');

            if ($integerDigits > 11 || $decimalDigits > 4) {
                return [
                    'success' => false,
                    'errors'  => ['Numeric values can have at most 11 digits before and 4 digits after the decimal point.'],
                ];
            }
        }

        if ($this->model->parameterCodeExists($code, $id)) {
            return ['success' => false, 'errors' => ['Parameter code must be unique.']];
        }

        $data = [
            'parameter_code' => $code,
            'parameter_name' => $input['parameter_name'],
            'value_number'   => $input['value_type'] === TirePolicyValueTypes::NUMBER ? (float) $number : null,
            'value_text'     => $input['value_type'] === TirePolicyValueTypes::TEXT ? $text : null,
            'unit_id'        => $unit?->id,
            'unit_name'      => $unit?->name,
            'unit_symbol'    => $unit?->symbol,
            'effective_date' => $input['effective_date'],
            'description'    => $input['description'] ?: null,
            'is_active'      => (int) $input['is_active'],
            'updated_by'     => $userId,
        ];

        if ($id === null) {
            $data['hash_id'] = $this->model->generateUniqueHashId();
            $data['created_by'] = $userId;
        }

        $db = \Config\Database::connect();
        $transactionStarted = false;

        try {
            if ($id !== null) {
                if ($existing === null) {
                    return ['success' => false, 'message' => 'Tire policy parameter not found.'];
                }

                if (! $db->transBegin()) {
                    return ['success' => false, 'message' => 'Tire policy parameter could not be updated.'];
                }

                $transactionStarted = true;

                if (! $this->model->archiveVersion($existing, $userId)) {
                    $db->transRollback();
                    $transactionStarted = false;

                    return ['success' => false, 'message' => 'Previous Tire Policy values could not be archived.'];
                }

                $saved = $this->model->update($id, $data);
                if (! $saved) {
                    $db->transRollback();
                    $transactionStarted = false;

                    return ['success' => false, 'message' => 'Tire policy parameter could not be updated.'];
                }

                if (! $db->transStatus()) {
                    $db->transRollback();
                    $transactionStarted = false;

                    return ['success' => false, 'message' => 'Tire policy parameter could not be updated.'];
                }

                if (! $db->transCommit()) {
                    $db->transRollback();
                    $transactionStarted = false;

                    return ['success' => false, 'message' => 'Tire policy parameter could not be updated.'];
                }

                $transactionStarted = false;
            } else {
                $saved = $this->model->insert($data, true);
            }

            return $saved
                ? ['success' => true]
                : ['success' => false, 'message' => 'Tire policy parameter could not be saved.'];
        } catch (DatabaseException $exception) {
            log_message('error', 'Tire policy parameter save failed: {message}', ['message' => $exception->getMessage()]);

            if ($transactionStarted) {
                $db->transRollback();
            }

            return str_contains(strtolower($exception->getMessage()), 'duplicate')
                ? ['success' => false, 'errors' => ['Parameter code must be unique.']]
                : ['success' => false, 'message' => 'Tire policy parameter could not be saved.'];
        } catch (Throwable $exception) {
            log_message('error', 'Tire policy parameter save failed: {message}', ['message' => $exception->getMessage()]);

            if ($transactionStarted) {
                $db->transRollback();
            }

            return ['success' => false, 'message' => 'Tire policy parameter could not be saved.'];
        }
    }
}
