<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Models;

use App\Modules\Bsc\Entities\Formula;
use CodeIgniter\Model;

class BscFormulasModel extends Model
{
    protected $table          = 'bsc_formulas';
    protected $primaryKey     = 'id';
    protected $returnType     = Formula::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = ['name', 'expression', 'description', 'sort_order', 'is_active'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function getAllOrdered(): array
    {
        return $this->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->select('id')
            ->where('name', $name)
            ->where('deleted_at', null);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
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