<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EducationModel extends Model
{
    protected $table          = 'education_history';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'applicant_id',
        'hash_id',
        'degree_name',
        'field_of_study',
        'institution',
        'start_date',
        'cgpa',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        
        

    ];

    /**
     * Get educations for applicant
     * @param int $applicantId
     * @return array
     */
    public function getEducationsForApplicant($applicantId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * Get education by hash id
     * @param string $hashId
     * @return array
     */
    public function getByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * update education history
     * 
     * @param $education id and $data
     * 
     */
    public function updateEducationHistory($educationHistoryId,$now)
    {
        return $this->where('id', $educationHistoryId)
                    ->set(['deleted_at' => $now])
                    ->update();
    }

    /**
     * Get applicant education by applicant id
     * @param int $applicantId
     * @return array
     */    
    public function getApplicantEducationByApplicantId($applicantId)
    {
        return $this->where('applicant_id', $applicantId)
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * 
     * Get education records for a specific applicant.
     * @param int $applicatID 
     * 
     */
    public function getEducationModel($applicantID)
    {
        return  $this->where('applicant_id', $applicantID)
                ->where('deleted_at', null)
                ->findAll();
    }

    /**
     * Get education by hash id
     * @param string $hashId
     * @return array
     */
    public function getEducationByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }
    
    /**
     * get applicant by id
     * 
     * @param int $applicantID
     * @return array
     */
    public function getByApplicantID($applicantID) {
        return $this
            ->where('applicant_id', $applicantID)
            ->where('deleted_at', null)
            ->findAll();
    }

    




    protected $validationMessages = [];

    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];

    public function __construct()
    {
        parent::__construct();
    }

  
}