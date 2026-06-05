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
     * Get annual leave type by code
     *
     * @param string $code Leave code (e.g., 'AN' for Annual Leave)
     * @return object|null Annual leave type object or null
     */
    public function getAnnualLeaveTypeByCode($code): ?object
    {
        return $this->where('leave_code', $code)->first();
    }

    /**
     * Get annual leave type (default method)
     *
     * @return object|null Annual leave type object or null
     */
    public function getAnnualLeaveType(): ?object
    {
        return $this->where('name', 'Annual Leave')
                    ->where('is_active', 1)
                    ->first();
    }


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

    /**
     * Get annual leave by code 
     * 
     * @return object|null 
     */
    public function getAnnualleave()
    {
        return $this->where('leave_code', 'AN')->first();
    }

}
