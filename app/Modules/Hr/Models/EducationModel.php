<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EducationModel extends Model
{
    protected $table          = 'education_history';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = true;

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