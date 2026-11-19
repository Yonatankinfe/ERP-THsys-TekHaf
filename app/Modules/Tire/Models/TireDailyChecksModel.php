<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireDailyCheck;
use CodeIgniter\Model;

/** Data access for driver daily tire check headers. */
class TireDailyChecksModel extends Model
{
    protected $table          = 'tire_daily_checks';
    protected $primaryKey     = 'id';
    protected $returnType     = TireDailyCheck::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'check_number',
        'check_date',
        'vehicle_id',
        'trailer_id',
        'driver_employee_id',
        'driver_user_id',
        'odometer',
        'location',
        'checked_at',
        'overall_status',
        'positions_checked',
        'flagged_count',
        'safety_fail_count',
        'request_created',
        'status',
        'submitted_at',
        'override_duplicate',
        'override_reason',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireDailyCheck
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
