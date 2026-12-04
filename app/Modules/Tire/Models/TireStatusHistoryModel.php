<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use CodeIgniter\Model;

/** Append-only status history storage. */
class TireStatusHistoryModel extends Model
{
    protected $table         = 'tire_status_history';
    protected $primaryKey    = 'id';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'tire_id', 'old_status', 'new_status', 'reason', 'reference_type', 'reference_id', 'changed_by', 'changed_at',
    ];

    /** @return list<object> */
    public function historyForTire(int $tireId): array
    {
        $builder = $this->db->table($this->table . ' h')->select('h.*');
        if ($this->db->tableExists('users') && $this->db->fieldExists('username', 'users')) {
            $builder->select('users.username AS changed_by_name')
                ->join('users', 'users.id = h.changed_by', 'left');
        }

        return $builder->where('h.tire_id', $tireId)->orderBy('h.changed_at', 'DESC')->get()->getResult();
    }
}
