<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

// WorkExperienceModel
class WorkexperanceModel extends Model
{
    protected $table          = 'work_experience';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = true;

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

    protected $validationRules = [
        
        

    ];


   public function getByApplicantID($applicantId)
{
    return $this->where('applicant_id', $applicantId)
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