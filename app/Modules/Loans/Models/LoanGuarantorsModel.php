<?php

namespace App\Modules\Loans\Models;

use CodeIgniter\Model;

class LoanGuarantorsModel extends Model
{
    protected $table = 'loan_guarantors';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'loan_id',
        'guarantor_name',
        'relationship',
        'phone_number',
        'email',
        'address',
        'id_number',
        'employer',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'loan_id' => [
            'label' => 'Loan ID',
            'rules' => 'required|integer',
        ],
        'guarantor_name' => [
            'label' => 'Guarantor Name',
            'rules' => 'required|max_length[255]',
        ],
        'relationship' => [
            'label' => 'Relationship',
            'rules' => 'required|max_length[100]',
        ],
        'phone_number' => [
            'label' => 'Phone Number',
            'rules' => 'required|max_length[20]',
        ],
        'email' => [
            'label' => 'Email',
            'rules' => 'permit_empty|valid_email|max_length[255]',
        ],
        'address' => [
            'label' => 'Address',
            'rules' => 'required',
        ],
        'id_number' => [
            'label' => 'ID Number',
            'rules' => 'permit_empty|max_length[50]',
        ],
        'employer' => [
            'label' => 'Employer',
            'rules' => 'permit_empty|max_length[255]',
        ],
    ];

    /**
     * Get all guarantors for a specific loan
     *
     * @param int $loanId
     * @return array
     */
    public function getGuarantorsByLoan(int $loanId): array
    {
        return $this->where('loan_id', $loanId)->findAll();
    }

    /**
     * Delete all guarantors for a specific loan
     *
     * @param int $loanId
     * @return bool
     */
    public function deleteByLoan(int $loanId): bool
    {
        return $this->where('loan_id', $loanId)->delete();
    }
}
