<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Leave;
use CodeIgniter\Model;

class LeavesModel extends Model
{
    protected $table          = 'leaves';
    protected $primaryKey     = 'id';
    protected $returnType     = Leave::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $leaveCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days_needed',
        'return_date',
        'phone_number',
        'city',
        'kebele_wereda',
        'house_number',
        'reason',
        'status',
        'comment',
        'commented_at',
        'approver_id',
        'submitted_at'
        ,'approved_at',
        'rejected_at',
        'cancelled_at',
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
    public function getApprovedLeaves()
    {
        return $this->where('approval_status', 'approved')
                    ->findAll();
    }

     public function getByEmployee($employeeId): array
    {
        return $this->where('employee_id', $employeeId)->findAll();
    }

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