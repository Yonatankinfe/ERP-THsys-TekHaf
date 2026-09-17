<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Services;

use Andegna\DateTime as EthiopianDateTime;
use App\Modules\Bsc\Models\BscPeriodsModel;
use Exception;

/**
 * Business rules for BSC scoring periods.
 *
 * Periods are CREATED with plain Gregorian dates. The Ethiopian YEAR is
 * derived on the server with the andegna/calendar library and stored in
 * `year`. The quarter is NOT stored — it is only derived on the fly for
 * the default name and the same-quarter validation.
 */
class PeriodService
{
    private BscPeriodsModel $model;

    public function __construct(BscPeriodsModel $model)
    {
        $this->model = $model;
    }

    protected function validationRules(): array
    {
        return [
            'name'        => ['label' => 'Name',        'rules' => 'permit_empty|max_length[100]'],
            'start_date'  => ['label' => 'Start date',  'rules' => 'required|valid_date[Y-m-d]'],
            'end_date'    => ['label' => 'End date',    'rules' => 'required|valid_date[Y-m-d]'],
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
                : ['success' => false, 'errors' => ['Period could not be saved to the database.']];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function validateAndUpdate(int $id, array $post): array
    {
        $period = $this->model->find($id);
        if (! $period) {
            return ['success' => false, 'message' => 'Period not found.'];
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
            $ok = $this->model->update($id, $this->prepareData($post, $period));

            return $ok
                ? ['success' => true]
                : ['success' => false, 'message' => 'Period could not be updated.'];
        } catch (Exception $e) {
            return ['success' => false, 'errors' => [$e->getMessage()]];
        }
    }

    public function delete(int $id): bool
    {
        $period = $this->model->find($id);
        if (! $period) {
            return false;
        }

        return $this->model->delete($id);
    }

    public function toggle(int $id): bool
    {
        $period = $this->model->find($id);
        if (! $period) {
            return false;
        }

        return $this->model->update($id, ['is_active' => $period->is_active ? 0 : 1]);
    }

    // ─────────────────────── Business rules ───────────────────────

    private function validateBusinessRules(array $post, ?int $exceptId = null): array
    {
        $start = $post['start_date'];
        $end   = $post['end_date'];

        // 1) Chronological order.
        if (strtotime($start) >= strtotime($end)) {
            return ['Start date must be earlier than end date.'];
        }

        // 2) Both dates must belong to the SAME Ethiopian quarter.
        //    (Derived with andegna/calendar — nothing is stored.
        //     Delete this block if free-form date ranges are wanted;
        //     the overlap rule below still prevents duplicates.)
        try {
            $startEth = $this->ethQuarter($start);
            $endEth   = $this->ethQuarter($end);
        } catch (Exception $e) {
            return ['Could not convert the dates to the Ethiopian calendar: ' . $e->getMessage()];
        }

        if ($startEth['year'] !== $endEth['year'] || $startEth['quarter'] !== $endEth['quarter']) {
            return [sprintf(
                'The start and end dates must belong to the same Ethiopian quarter (start: Q%d of %d E.C., end: Q%d of %d E.C.).',
                $startEth['quarter'],
                $startEth['year'],
                $endEth['quarter'],
                $endEth['year']
            )];
        }

        // 3) Periods may not overlap each other (prevents duplicate quarters).
        $errors = [];
        foreach ($this->model->findOverlapping($start, $end, $exceptId) as $other) {
            $errors[] = sprintf(
                'The dates overlap the existing period "%s" (%s → %s).',
                $other['name'],
                date('M d, Y', strtotime($other['start_date'])),
                date('M d, Y', strtotime($other['end_date']))
            );
        }

        return $errors;
    }

    /**
     * Ethiopian (year, month, quarter) a Gregorian Y-m-d belongs to.
     *
     * @return array{year:int, month:int, quarter:int}
     */
    private function ethQuarter(string $ymd): array
    {
        $eth   = new EthiopianDateTime(new \DateTime($ymd));
        $year  = (int) $eth->format('Y');
        $month = (int) $eth->format('n'); // 1 - 13

        return [
            'year'    => $year,
            'month'   => $month,
            'quarter' => min(4, intdiv($month - 1, 3) + 1), // Pagume (13) belongs to Q4
        ];
    }

    private function prepareData(array $post, ?object $existing = null): array
    {
        $eth  = $this->ethQuarter($post['start_date']);
        $name = trim($post['name'] ?? '');

        return [
            // quarter is derived on the fly — only used for the default name
            'name'        => $name !== '' ? $name : sprintf('Q%d %d E.C.', $eth['quarter'], $eth['year']),
            'year'        => $eth['year'], // derived — Ethiopian year
            'sort_order'  => (int) ($existing->sort_order ?? $this->model->getNextSortOrder()),
            'start_date'  => $post['start_date'],
            'end_date'    => $post['end_date'],
            'description' => trim($post['description'] ?? '') ?: null,
            'is_active'   => isset($post['is_active']) ? 1 : 0,
        ];
    }
}