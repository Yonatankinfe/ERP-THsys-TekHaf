<?php

namespace App\Modules\Departments\Models;

use CodeIgniter\Model;

class DepartmentsModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Departments\Entities\Department::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $departmentCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'hash_id',
        'title',
        'employee_id',
        'description',
        'status',
        'approval_status',
        'approved_by',
        'rejected_by',
        'approved_at',
        'approval_comment',
        'rejected_at',
        'rejected_comment',
        'created_by',
        'updated_by',
        'revert_by',
        'revert_at',
        'revert_comment',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        /* $this->departmentCategories = [
            'Finance'    => lang('Departments.labelFinance'),
            'Marketing' => lang('Departments.labelMarketing'),
            'Department'    => lang('Departments.labelDepartment')];

        $this->categoriesKeys = implode(',', array_keys($this->departmentCategories));
        */

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'title' => [
                'label' => lang('Departments.title'),
                'rules' => 'required|min_length[6]|max_length[100]',
            ],
            'description' => [
                'label' => lang('Departments.description'),
                'rules' => 'permit_empty|min_length[6]',
            ],
        ];
    }

    /**
     *
     * @return array|null
     */
    public function getDepartments()
    {
        $query = $this->db->query('(SELECT * FROM ' . $this->table . ') ');

        return $query->getResultArray();
    }

    // Custom method to get sorted departments
    public function getSortedDepartments($orderBy = 'title', $order = 'ASC')
    {
        return $this->orderBy($orderBy, $order)->findAll();
    }

    

    /**
     * Get the name (title) of a department by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getDepartmentsName($id)
    {
        $department = $this->find($id);

        if ($department === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($department)
            ? $department['title'] ?? null
            : $department->title ?? null;
    }

     /**
     * Event-triggered method to delete department meta info if the department is being purged
     * from the system
     */

     /**
     * Get all departments with approval_status = 'approved'
     *
     * @return array|Department[]
     */
    public function getApprovedDepartments()
    {
        return $this->where('approval_status', 'approved')
                    ->orderBy('title', 'ASC')
                    ->findAll();
    }


    /*
    * get the department head that are 
    * active not 0 or null 
    * and not soft deleted 
    *
    * Get all active department heads with user and employee details
    * @return array
    */
    public function getDepartmentHeadsWithDetails()
    {
        return $this->select('
            departments.id AS department_id,
            departments.title AS department_name,
            employees.id AS employee_id,
            employees.employee_code,
            employees.cell_phone AS phone,
            users.first_name,
            users.last_name,
            users.id AS user_id
        ')
        ->join('employees', 'employees.id = departments.employee_id', 'left')
        ->join('users', 'users.id = employees.user_id', 'left')
        ->where('departments.deleted_at', null)
        ->where('departments.status', 'active')
        ->where('departments.employee_id IS NOT NULL')
        ->where('departments.employee_id !=', 0)
        ->where('employees.user_id IS NOT NULL') // safety
        ->findAll();
    }

    /*
    * delete meta 
    */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (!$data['purge']) {
            return $data;
        }

        $department = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (!$department) {
            return $data;
        }

        if (!empty($department->allMeta())) {
            $department->deleteResourceMeta();
        }

        return $data;
    }

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
    
}
