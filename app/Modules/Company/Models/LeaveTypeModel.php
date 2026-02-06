<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class LeaveTypeModel extends Model
{
    protected $table          = 'leave_types';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // or your Entity class if you have one
    protected $useSoftDeletes = true;

    protected $allowedFields = [
    'id',
    'hash_id',
    'name',
    'leave_code',
    'description',
    'is_paid',
    'max_days_per_year',
    'carry_forward',
    'max_carry_forward_days',
    'max_accumulation_days',
    'carry_forward_expiry_months',
    'applicable_gender',
    'minimum_notice_days',
    'probation_period_eligible',
    'allow_half_day',
    'document_required',
    'is_encashable',
    'quantity',
    'incremental_gap',		
	'renewed_date',
    'is_active',
    'created_at',
    'updated_at',
    'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';


    /**
    * Get a specific leave type by its hash ID
    *
    * @param string $hashId
    * @return object|null
    */
    public function getLeaveTypeByHashId(string $hashId): ?object
    {
        return $this->where('hash_id', $hashId)
                    ->where('deleted_at', null)
                    ->first();
    }
}
