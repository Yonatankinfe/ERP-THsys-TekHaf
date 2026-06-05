<?php

namespace App\Modules\Branches\Models;

use App\Modules\Branches\Entities\Branch;
use CodeIgniter\Model;

class BranchesModel extends Model
{
    protected $table          = 'branches';
    protected $primaryKey     = 'id';
    protected $returnType     = Branch::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $branchCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'branch_name',
        'description',
        'status',
        'country',
        'phone_number',
        'email',
        'address',
        'city',
        'approval_status',
        'approved_by',
        'approved_at',
        'postal_code',
        'approval_comment',
        'rejected_by',
        'opening_date',
        'rejected_at',
        'rejected_comment',
        'revert_by',
        'revert_at',
        'revert_comment',
        'created_by',
        'updated_by'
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
            'News'    => lang('Branches.labelNewsSingle'),
            'Article' => lang('Branches.labelArticle'),
            'Branch'    => lang('Branches.labelBranch')];

        $this->categoriesKeys = implode(',', array_keys($this->branchCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
           'branch_name' => [
                'label' => 'Branch name',
                'rules' => 'required|is_unique[branches.branch_name,id,{id}]',//if i need to setup lenght limit
           ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required',
            ],
            
            'phone_number' => [
                'label' => 'Phone number',
                'rules' => 'required',
            ],
            'country' => [
                'label' => 'Country',
                'rules' => 'required',
            ],

        ];
    }

     /**
     * Get all branch with approval_status = 'approved'
     *
     * @return array|Branch[]
     */
    public function getApprovedBranchs()
    {
        return $this->where('approval_status', 'approved')
                    ->orderBy('branch_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get all branches
     * @return array|Branch[]
     * 
     */
    public function getApprovedBranches()
    {
        return $this->where('approval_status', 'approved')
                    ->orderBy('branch_name', 'ASC')
                    ->findAll();
    }
    
    /**
     * Get branches for dropdowns (id and branch_name, not deleted, ordered by name).
     *
     * @return array|Branch[]
     */
    public function getBranchesForDropdown()
    {
        return $this->select('id, branch_name')
                    ->orderBy('branch_name', 'ASC')
                    ->findAll();
    }

    /**
     * Get approved branches + employee counts for the filter dropdown
     * (including "Not Assigned" for branch_id IS NULL or 0)
     */
    public function getBranchesWithEmployeeCounts()
    {
        $approvedBranches = $this->getApprovedBranches();

        $counts = $this->db->table('employees')
            ->select('branch_id, COUNT(*) as employee_count')
            ->where('deleted_at', null)
            ->groupBy('branch_id')
            ->get()->getResultArray();

        $countMap = [];
        foreach ($counts as $row) {
            $key = ($row['branch_id'] === null || $row['branch_id'] == 0) ? 'null' : $row['branch_id'];
            $countMap[$key] = (int)$row['employee_count'];
        }

        $noAssignedCount = $countMap['null'] ?? 0;

        $list = [];
        foreach ($approvedBranches as $branch) {
            $count = $countMap[$branch->id] ?? 0;
            $list[] = [
                'id'      => $branch->id,
                'display' => trim($branch->branch_name ?? 'Unnamed') . ' (' . $count . ')'
            ];
        }

        // Not Assigned
        $list[] = [
            'id'      => 'unassigned',
            'display' => 'Not Assigned (' . $noAssignedCount . ')'
        ];

        return $list;
    }

    /**
     * Get the name (branch_name) of a branch by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getBranchsNames($id)
    {
        $branch = $this->find($id);

        if($branch === null) {
            return null;
        }

        return is_array($branch) ? ($branch['branch_name'] ?? null) : ($branch->branch_name ?? null);
    }

    /**
     * Get branch by hash ID
     *
     * @param string $hashId Branch hash ID
     * @return object|null Branch object or null if not found
     */
    public function getBranchByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }


    /**
     * Approve a branch
     *
     * @param object $branch Branch object
     * @param string $comment Approval comment
     * @param int $userId User ID who approved
     * @param string $now Current date
     * @return bool Save result
     */
    public function approveBranch($branch, $comment, $userId, $now)
    {
        $branch->approval_status = 'approved';
        $branch->approval_comment = $comment;
        $branch->approved_by = $userId;
        $branch->approved_at = $now;
        
        return $this->save($branch);
    }

    /**
     * Reject a branch
     *
     * @param object $branch Branch object
     * @param string $comment Rejection comment
     * @param int $userId User ID who rejected
     * @param string $now Current date
     * @return bool Save result
     */
    public function rejectBranch($branch, $comment, $userId, $now)
    {
        $branch->approval_status = 'rejected';
        $branch->rejected_comment = $comment;
        $branch->rejected_by = $userId;
        $branch->rejected_at = $now;
        
        return $this->save($branch);
    }

    /**
     * Get employee's current branch
     *
     * @param int $branchId Branch ID
     * @return object|null Branch object or null if not found
     */
    public function getEmployeeBranch($branchId)
    {
        return $this->where('branches.id', $branchId)
                    ->where('approval_status', 'approved')
                    ->first();
    }

    /**
     * Revert a branch to draft status
     *
     * @param object $branch Branch object
     * @param string $comment Revert comment
     * @param int $userId User ID who reverted
     * @param string $now Current date
     * @return bool Save result
     */
    public function revertToDraft($branch, $comment, $userId, $now)
    {
        $branch->approval_status = 'draft';
        $branch->revert_comment = $comment;
        $branch->revert_by = $userId;
        $branch->revert_at = $now;
        
        return $this->save($branch);
    }

    /**
     * Request approval for a branch
     *
     * @param object $branch Branch object
     * @return bool Save result
     */
    public function requestApproval($branch)
    {
        $branch->approval_status = 'pending';
        return $this->save($branch);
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






