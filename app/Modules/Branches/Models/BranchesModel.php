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
     * Get branches for dropdown/selects (approved branches ordered by name).
     *
     * @return array|Branch[]
     */
    public function getBranchesForDropdown()
    {
        return $this->getApprovedBranchs();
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






