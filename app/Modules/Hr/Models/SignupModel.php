<?php

namespace App\Modules\Hr\Models;
use CodeIgniter\Model;

class SignupModel extends Model
{
    protected $table          = 'applicants';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array'; // Changed to object if needed Signup::class
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'hash_id',
        'username',
        'password_hash',
        'date_of_birth',
        'email',
        'language',
        'skills',
        'phone_number',
        'address',
        'gender',
        'first_name',
        'father_name',
        'grand_father_name',
        'total_work_experience_years',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'first_name' => [
            'rules' => 'required|alpha_space|max_length[50]',
            'errors' => [
                'required' => 'First name is required',
                'alpha_space' => 'First name can only contain letters and spaces',
                'max_length' => 'First name cannot exceed 50 characters'
            ]
        ],
        'father_name' => [
            'rules' => 'required|alpha_space|max_length[50]',
            'errors' => [
                'required' => 'Father\'s name is required',
                'alpha_space' => 'Father\'s name can only contain letters and spaces',
                'max_length' => 'Father\'s name cannot exceed 50 characters'
            ]
        ],
        'grand_father_name' => [
            'rules' => 'required|alpha_space|max_length[50]',
            'errors' => [
                'required' => 'Grandfather\'s name is required',
                'alpha_space' => 'Grandfather\'s name can only contain letters and spaces',
                'max_length' => 'Grandfather\'s name cannot exceed 50 characters'
            ]
        ],
        'email' => [
            'rules' => 'required|valid_email|is_unique[applicants.email]',
            'errors' => [
                'required' => 'Email is required',
                'valid_email' => 'Please enter a valid email address',
                'is_unique' => 'This email is already registered'
            ]
        ],
        'phone_number' => [
            'rules' => 'required|numeric|min_length[9]|max_length[10]',
            'errors' => [
                'required' => 'Phone number is required',
                'numeric' => 'Phone number must contain only numbers',
                'min_length' => 'Phone number must be at least 9 digits',
                'max_length' => 'Phone number cannot exceed 10 digits'
            ]
        ],

    ];

    /**
     * get the applicant by id
     * @param id
     * @return array
     */ 
    public function getApplicantsByIds($applicantIds){
        return $this->whereIn('id', $applicantIds)
                    ->findAll();
    }
    
    /** 
     * Get applicant by hash id
     * @param string $applicantHashId
     * @return object|null
     */
    public function getByHashId($applicantHashId)
    {
        return $this->where('hash_id', $applicantHashId)->first();
    }

    /**
     * Get applicant by 
     * @param string $personHashId
     * @return object|null
     */
    public function getApplicantByPersonalHashID($personHashId)
    {
        return $this->where('hash_id', $personHashId)->first();
    }

    /**
     * 
     * 
     */
    public function getEmployeesDetailsByEmployeeID()
    {
        return $this->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                                    ->join('employees', 'employees.user_id = users.id', 'inner')
                                    ->where('users.deleted_at', null)
                                    ->where('employees.deleted_at', null)
                                    ->findAll();

    }

    /**
     * get education by applicant id
     * @param int $applicantId
     * @return array
     */
    public function getEducationByApplicantId($applicantId)
    {
        return $this->where('id', $applicantId)
                    ->first();
    }

    /**
     * Get work experience by applicant id
     * @param int $workExperience
     * @return array
     */
    public function getWorkExperienceById($workExperience)
    {
        return $this->where('id', $workExperience)
                    ->first();
    }
    
     /**
     *
     * Get application by hash id
     * @param string $hashId
     * 
     */
    public function getApplicantByHashID($hashId)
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