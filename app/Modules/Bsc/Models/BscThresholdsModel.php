<?php

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Threshold;
use CodeIgniter\Model;

class BscThresholdsModel extends Model
{
    protected $table          = 'bsc_thresholds';
    protected $primaryKey     = 'id';
    protected $returnType     = Threshold::class;
    protected $useSoftDeletes  = true;

    protected $allowedFields = [
        'operator', 'min_value', 'max_value',
        'color', 'label', 'description', 'sort_order',
    ];

    protected $useTimestamps = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    public function getAllOrdered(): array
    {
        return $this->orderBy('sort_order', 'ASC')->findAll();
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