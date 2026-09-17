<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Period;
use CodeIgniter\Model;

class BscPeriodsModel extends Model
{
    protected $table          = 'bsc_periods';
    protected $primaryKey     = 'id';
    protected $returnType     = Period::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name', 'year', 'sort_order',
        'start_date', 'end_date', 'description', 'is_active',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    /**
     * All periods — manual drag & drop order.
     */
    public function getAllOrdered(): array
    {
        return $this->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }

    /**
     * Periods whose date range overlaps the given one (soft-deleted ignored).
     * This alone prevents duplicate quarters/periods — no quarter column needed.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findOverlapping(string $startDate, string $endDate, ?int $exceptId = null): array
    {
        $builder = $this->db->table($this->table)
            ->select('id, name, start_date, end_date')
            ->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate)
            ->where('deleted_at', null);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getResultArray();
    }

    public function getNextSortOrder(): int
    {
        $max = $this->selectMax('sort_order')->first();

        return ($max && isset($max->sort_order)) ? (int) $max->sort_order + 1 : 1;
    }

    public function reorder(array $orderedIds): bool
    {
        $this->db->transStart();
        foreach ($orderedIds as $index => $id) {
            $this->update($id, ['sort_order' => $index]);
        }
        $this->db->transComplete();

        return $this->db->transStatus();
    }
}