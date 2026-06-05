<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\Bank;
use CodeIgniter\Model;

class BanksModel extends Model
{
    protected $table          = 'banks';
    protected $primaryKey     = 'id';
    protected $returnType     = Bank::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'bank_name', 'status', 'created_at', 'updated_at', 'hash_id'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[banks.hash_id,id,{id}]',
            ],
            'bank_name' => [
                'label' => 'Bank name',
                'rules' => 'required|is_unique[banks.bank_name,id,{id}]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    /**
     * Get all active banks
     *
     * @return array|Bank[]
     */
    public function getActiveBanks()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get the name of a bank by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getBankName($id)
    {
        $bank = $this->find($id);

        if ($bank === null) {
            return null;
        }

        return is_array($bank) ? ($bank['bank_name'] ?? null) : ($bank->bank_name ?? null);
    }

    /**
     * Get banks by status
     *
     * @param string $status
     * @return array|Bank[]
     */
    public function getBanksByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Find a bank by its hash_id.
     *
     * @param string $hashId
     * @return Bank|null
     */
    public function findByHashId(string $hashId): ?Bank
    {
        return $this->where('hash_id', $hashId)->first();
    }
}
