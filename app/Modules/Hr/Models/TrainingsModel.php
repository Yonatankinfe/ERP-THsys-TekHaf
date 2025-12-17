<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Training;
use CodeIgniter\Model;

class TrainingsModel extends Model
{
    protected $table          = 'training';
    protected $primaryKey     = 'id';
    protected $returnType     = Training::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $branchCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'name',
        'start_date',
        'end_date',
        'learning_strategy',
        'plan',
        'type',
        'entity_id',
        'attendee',
        'mode',
        'training_hall',
        'trainer_name',
        'training_provider',
        'estimated_cost',
        'request_date',
        'justification',
        'status',
        'training_type',
        'attachment'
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
     * Get all branch with approval_status = 'approved'
     *
     * @return array|Training[]
     */
    public function getApprovedTrainings()
    {
        return $this->where('approval_status', 'approved')
                    ->findAll();
    }

    

/**
 * Get the name (branch_name) of a branch by its ID
 *
 * @param int $id
 * @return string|null
 */
public function getTrainingsNames($id)
{
    $branch = $this->find($id);

    if($branch === null) {
        return null;
    }

    return is_array($branch) ? ($branch['branch_name'] ?? null) : ($branch->branch_name ?? null);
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






