<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class TrainingAttendeeModel extends Model
{
    protected $table          = 'training_attendees';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $branchCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'training_id',
        'employee_user_id',
        'training_hall',
        'seating_arrangement',
        'refreshments',
        'lunch',
        'certificate',
        'place',
        'photography',
        'feedback',
        'status',
        'schuludled_by',
        'schuludled_at',
        'result'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->branchCategories = [
            'News'    => lang('Trainings.labelNewsSingle'),
            'Article' => lang('Trainings.labelArticle'),
            'Training'    => lang('Trainings.labelTraining')];

        $this->categoriesKeys = implode(',', array_keys($this->branchCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }

    /**
     * getting the training attendees by training id
     * @return array|null
     */
    public function getTraningAttendeesByTrainingId($trainingId){
        return $this->db->table($this->table)->select('training_attendees.*, users.first_name, users.last_name, employees.employee_code')
                    ->join('users', 'users.id = training_attendees.employee_user_id', 'left')
                    ->join('employees', 'employees.user_id = users.id', 'left')
                    ->where('training_attendees.training_id', $trainingId)
                    ->get()->getResult();
    }

    /**
     * getting the training by hash id
     * @return object|null
     */
    public function getTraningByHashId($hash_id){
        return $this->where('hash_id', $hash_id)->first();
    }

    /**
     * Deletes all training attendees by training ID using the query builder.
     * 
     * @param int $trainingId The ID of the training.
     * @return int|false The number of affected rows or false on failure.
     */
    public function deleteTrainingAttendeesByTrainingId($trainingId)
    {
        return $this->db->table($this->table)
                    ->where('training_id', $trainingId)
                    ->delete();
    }

    /** 
    * getting the training details by training id
    *
    * @param int $trainingId
    * @return object|null
    */
    public function getTraningDetails($trainingId)
    {
        return $this->where('training_id', $trainingId)->first();
    }

    /**
     * getting selected fields of training attendees by training id
     * @return array|null
     */
    public function getSelectedFieldsAttendeesByTrainingId($trainingId){
        return $this->select('
                training_attendees.*,
                users.first_name,
                users.last_name,
                employees.employee_code,
                departments.title AS department_name
            ')
            ->join('users', 'users.id = training_attendees.employee_user_id', 'left')
            ->join('employees', 'employees.user_id = training_attendees.employee_user_id', 'left')
            ->join('departments', 'departments.id = employees.department_id', 'left')
            ->where('training_attendees.training_id', $trainingId)
            ->orderBy('users.first_name', 'ASC')
            ->findAll();
    }

    /**
     * getting selected fields of training attendees by training id and user
     * @return array|null
     */
    public function getSelectedFieldsAttendeesByTrainingIdAndUser($trainingId){
        return $this->select('
                training_attendees.*,
                users.first_name,
                users.last_name,
                employees.employee_code
            ')
            ->join('users', 'users.id = training_attendees.employee_user_id', 'left')
            ->join('employees', 'employees.user_id = training_attendees.employee_user_id', 'left')
            ->where('training_attendees.training_id', $trainingId)
            ->orderBy('users.first_name', 'ASC')
            ->findAll();

    }

    /**
     * getting selected fields of training attendee by hash id
     * @return object|null
     */
    public function getSelectedFieldsAttendeeByHashId($hash_id){
        return $this->select('
                training_attendees.*,
                users.first_name,
                users.last_name,
                employees.employee_code,
                departments.title AS department_name
            ')
            ->join('users', 'users.id = training_attendees.employee_user_id', 'left')
            ->join('employees', 'employees.user_id = training_attendees.employee_user_id', 'left')
            ->join('departments', 'departments.id = employees.department_id', 'left')
            ->where('training_attendees.hash_id', $hash_id)
            ->orderBy('users.first_name', 'ASC')
            ->first();
    }

    /**
     * get attendee by hash id
     * @param string $hash_id
     */
    public function getAttendeeByHashId($hash_id){
        return $this->where('hash_id', $hash_id)->first();
    }

    /**
     * update training attendee by training id
     * @param int $trainingId
     */
    public function updateTraningByID($trainingId, $scheduleData){
        return $this->where('training_id', $trainingId)->set($scheduleData)->update();
    }

    /**
     * get all training attendees by training id
     * @param int $trainingId
     * @return array|null
     */
    public function getAllTraning($trainingId){
        return $this->where('training_id', $trainingId)->findAll();
    }

    /**
     * get training attendees with user details
     * @return array|null
     */
    public function gettingTraningAttendeesByTrainingId($trainingId){
        return $this->select('
                training_attendees.*,
                users.first_name,
                users.last_name,
                employees.employee_code
            ')
            ->join('users', 'users.id = training_attendees.employee_user_id', 'left')
            ->join('employees', 'employees.user_id = training_attendees.employee_user_id', 'left')
            ->where('training_attendees.training_id', $trainingId)
            ->orderBy('users.first_name', 'ASC')
            ->findAll();
    }

    //getting the employee traning taken
    public function getCompletedTrainingsByUserId($userId)
    {
        $builder = $this->builder();
        
        $builder->select('
            training_attendees.*,
            training.name as training_name,
            training.start_date,
            training.end_date,
            training.hash_id as training_hash_id
        ');
        
        // Join with training table
        $builder->join('training', 'training.id = training_attendees.training_id', 'left');
        
        // Apply filters
        $builder->where('training_attendees.employee_user_id', $userId);
        $builder->where('training_attendees.status', 'attended');
        
        // Order by training end date (most recent first)
        $builder->orderBy('training.end_date', 'DESC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Event-triggered method to delete branch meta info if the branch is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $branch = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $branch) {
            return $data;
        }

        if (! empty($branch->allMeta())) {
            $branch->deleteResourceMeta();
        }

        return $data;
    }
    
}






