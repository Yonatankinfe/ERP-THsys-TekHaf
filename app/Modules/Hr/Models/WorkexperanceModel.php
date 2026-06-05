<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

// WorkExperienceModel
// The correct spell must be WorkExperienceModel
// MUST BE CHANGE WorkExperienceModel
class WorkexperanceModel extends Model
{
    protected $table          = 'work_experience';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'applicant_id',
        'hash_id',
        'role',
        'start_date',
        'end_date',
        'institution',
        'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [];

    /**
     * getByApplicantID
     * @param $applicantId int
     */
   public function getByApplicantID($applicantId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('deleted_at', null)
                    ->findAll();
    }
    
    /**
     * Update work experience by hash id
     * @param string $hash_id
     * @param array $now
     * @return bool
     */ 
    public function updateWorkExperienceHashId($hash_id, $now)
    {
        return $this->where('hash_id', $hash_id)
                    ->set(['deleted_at' => $now])
                    ->update();
    }

    /**
     * Get work experience by hash id
     *  @param string $hashId
     * @return array
     */
    public function getByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    protected $validationMessages = [];

    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];

    public function __construct()
    {
        parent::__construct();
    }  
}