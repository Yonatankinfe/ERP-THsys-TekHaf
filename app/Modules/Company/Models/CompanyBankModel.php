<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class CompanyBankModel extends Model
{
    protected $table          = 'company_bank';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'company_id',
        'bank_id',
        'account_number',
        'branch_name',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function getCompanyBanksWithDetails(int $companyId): array
    {
        return $this->db->table('company_bank cb')
            ->select('cb.*, COALESCE(b.name, b.bank_name) as bank_name')
            ->join('banks b', 'b.id = cb.bank_id', 'left')
            ->where('cb.company_id', $companyId)
            ->orderBy('cb.id', 'DESC')
            ->get()
            ->getResultObject();
    }
}
