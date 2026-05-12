<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class BenefitsModel extends Model
{
    protected $table          = 'benefits';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'name',
        'description',
        'status',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $beforeInsert = ['generateHashId'];

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[benefits.hash_id,id,{id}]',
            ],
            'name' => [
                'label' => 'Benefit',
                'rules' => 'required|max_length[255]|is_unique[benefits.name,id,{id}]',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    protected function generateHashId(array $data)
    {
        if (empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }

        return $data;
    }

    public function findByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function getActiveBenefits()
    {
        return $this->where('status', 'Active')->findAll();
    }
}
