<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Leave;
use CodeIgniter\Model;

class LeavePlanDateModel extends Model
{
    protected $table          = 'leave_plan_dates';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $leaveCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'plan_id',
        'start_date',
        'end_date',
        'days_taken',
        'half_day',
        'reason',
        'created_at',
        'updated_at',
        'created_by',
        'deleted_at'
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

        $this->leaveCategories = [
            'News'    => lang('Leaves.labelNewsSingle'),
            'Article' => lang('Leaves.labelArticle'),
            'Leave'    => lang('Leaves.labelLeave')];

        $this->categoriesKeys = implode(',', array_keys($this->leaveCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]

        ];
    }

    /**
     * Event-triggered method to delete leave meta info if the leave is being purged
     * from the system
     */

     /**
     * Get all leaves with approval_status = 'approved'
     *
     * @return array|Leave[]
     */
   

    /**
 * Get the name (title) of a leave by its ID
 *
 * @param int $id
 * @return string|null
 */
public function getLeavesName($id)
    {
        $leave = $this->find($id);

        if ($leave === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($leave) ? ($leave['title'] ?? null) : ($leave->title ?? null);
    }

    /**
     * get all plan by plan id 
     * 
     * @return Array
     */
    public function getAllPlanById($planId)
    {
        return $this->where('plan_id', $planId)->findAll();
    }
    
    /**
     * delate metta 
     *
     * @param Array
     * @return $data 
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $leave = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $leave) {
            return $data;
        }

        if (! empty($leave->allMeta())) {
            $leave->deleteResourceMeta();
        }

        return $data;
    }
    
}







