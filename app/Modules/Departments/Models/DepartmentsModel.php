<?php

namespace App\Modules\Departments\Models;

use CodeIgniter\Model;

class DepartmentsModel extends Model
{
    protected $table      = 'departments';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Departments\Entities\Department::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $departmentCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'title',
        'description',
        'location',
        'head_of_department',
        'number_of_employees',
        'budget',
        'excerpt',
        'slug',
        'category',
        'deleted_at'
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deleted_at    = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->departmentCategories = [
            'Finance'    => lang('Departments.labelFinance'),
            'Marketing' => lang('Departments.labelMarketing'),
            'Department'    => lang('Departments.labelDepartment')];

        $this->categoriesKeys = implode(',', array_keys($this->departmentCategories));

        $this->validationRules = [
            'id'    => [
                'rules' => 'permit_empty|numeric'
            ],
            'title'    => [
                'label' => lang('Departments.title'),
                'rules' => 'required|min_length[6]|max_length[100]'
            ],
            'description'  => [
                'label' => lang('Departments.description'),
                'rules' => 'permit_empty|min_length[6]'
            ],
            'head_of_department' => [
                'label' => lang('Departments.head_of_department'),
                'rules' => 'permit_empty|min_length[6]|max_length[250]'
            ],
            
            
           /* 'slug'     => [
                'label' => lang('Departments.urlSlug'),
                'rules' => 'permit_empty|valid_url|is_unique[departments.slug,id,{id}]|min_length[3]|max_length[250]'
            ],*/
            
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
}
