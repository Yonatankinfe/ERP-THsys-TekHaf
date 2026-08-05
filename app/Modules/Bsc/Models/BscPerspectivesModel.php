<?php

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Perspective;
use CodeIgniter\Model;

class BscPerspectivesModel extends Model
{
    protected $table          = 'bsc_perspectives';
    protected $primaryKey     = 'id';
    protected $returnType     = Perspective::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name', 'code', 'description', 'weight', 'sort_order', 
        'color', 'icon', 'is_active', 'created_by', 'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function getActivePerspectives()
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }

    public function getAllOrdered()
    {
        return $this->orderBy('sort_order', 'ASC')->findAll();
    }

    public function getByCode($code)
    {
        return $this->where('code', $code)->first();
    }

    public function getTotalActiveWeight(): float
    {
        $result = $this->selectSum('weight')->where('is_active', 1)->first();
        return (float) ($result->weight ?? 0);
    }

    public function getNextSortOrder(): int
    {
        $max = $this->selectMax('sort_order')->first();
        return ($max && isset($max->sort_order)) ? (int) $max->sort_order + 1 : 1;
    }

    public function toggleActive($id, $userId = null)
    {
        $perspective = $this->find($id);
        if (!$perspective) return false;

        $perspective->is_active = $perspective->is_active ? 0 : 1;
        if ($userId !== null) $perspective->updated_by = $userId;

        return $this->save($perspective);
    }

    public function reorder(array $orderedIds)
    {
        $this->db->transStart();
        foreach ($orderedIds as $index => $id) {
            $this->update($id, ['sort_order' => $index]);
        }
        $this->db->transComplete();
        return $this->db->transStatus();
    }
}