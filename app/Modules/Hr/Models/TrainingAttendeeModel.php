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






