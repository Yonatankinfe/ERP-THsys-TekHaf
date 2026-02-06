<?php

namespace App\Modules\Loans\Models;

use CodeIgniter\Model;

class LoanPoliciesModel extends Model
{
    protected $table          = 'loan_policies';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'loan_type',
        'description',
        'interest_rate',
        'min_service_months',
        'max_principal_salary_multiplier',
        'max_principal_amount',
        'min_principal_amount',
        'max_repayment_months',
        'max_active_loans',
        'max_monthly_deduction_percent_of_salary',
        'allow_renewal',
        'min_paid_percent_for_renewal',
        'requires_guarantor',
        'min_guarantors',
        'max_guarantors',
        'requires_supervisor_approval',
        'requires_dept_head_approval',
        'requires_hr_approval',
        'requires_finance_approval',
        'requires_management_approval',
        'amount_threshold_for_dept_head',
        'amount_threshold_for_management',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public $validationRules   = [];
    protected $allowCallbacks = true;

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'loan_type' => [
                'label' => 'Loan type',
                'rules' => 'required|max_length[100]|is_unique[loan_policies.loan_type,id,{id}]',
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty|max_length[255]',
            ],
            'interest_rate' => [
                'label' => 'Interest rate',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'min_service_months' => [
                'label' => 'Minimum service months',
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
            'max_principal_salary_multiplier' => [
                'label' => 'Max principal salary multiplier',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'max_principal_amount' => [
                'label' => 'Max principal amount',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'min_principal_amount' => [
                'label' => 'Min principal amount',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'max_repayment_months' => [
                'label' => 'Max repayment months',
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
            'max_active_loans' => [
                'label' => 'Max active loans',
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
            'max_monthly_deduction_percent_of_salary' => [
                'label' => 'Max monthly deduction % of salary',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'allow_renewal' => [
                'label' => 'Allow renewal',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'min_paid_percent_for_renewal' => [
                'label' => 'Minimum paid % for renewal',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'requires_guarantor' => [
                'label' => 'Requires guarantor',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'min_guarantors' => [
                'label' => 'Minimum guarantors',
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
            'max_guarantors' => [
                'label' => 'Maximum guarantors',
                'rules' => 'permit_empty|integer|greater_than_equal_to[0]',
            ],
            'requires_supervisor_approval' => [
                'label' => 'Requires supervisor approval',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'requires_dept_head_approval' => [
                'label' => 'Requires department head approval',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'requires_hr_approval' => [
                'label' => 'Requires HR approval',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'requires_finance_approval' => [
                'label' => 'Requires finance approval',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'requires_management_approval' => [
                'label' => 'Requires management approval',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'amount_threshold_for_dept_head' => [
                'label' => 'Amount threshold for department head',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
            'amount_threshold_for_management' => [
                'label' => 'Amount threshold for management',
                'rules' => 'permit_empty|decimal|greater_than_equal_to[0]',
            ],
        ];
    }
}
