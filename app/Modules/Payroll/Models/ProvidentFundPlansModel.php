<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\ProvidentFundPlan;
use CodeIgniter\Model;

class ProvidentFundPlansModel extends Model
{
    protected $table          = 'provident_fund_plans';
    protected $primaryKey     = 'id';
    protected $returnType     = ProvidentFundPlan::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'hash_id', 'plan_code', 'plan_name', 'employee_share_percent', 
        'employer_share_percent', 'status', 'created_at', 'updated_at'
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
                'rules' => 'permit_empty|is_unique[provident_fund_plans.hash_id,id,{id}]',
            ],
            'plan_code' => [
                'label' => 'Plan Code',
                'rules' => 'permit_empty|max_length[50]',
            ],
            'plan_name' => [
                'label' => 'Plan Name',
                'rules' => 'required|max_length[255]|is_unique[provident_fund_plans.plan_name,id,{id}]',
            ],
            'employee_share_percent' => [
                'label' => 'Employee Share Percentage',
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'employer_share_percent' => [
                'label' => 'Employer Share Percentage',
                'rules' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[100]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Inactive]',
            ],
        ];
    }

    /**
     * Get all active provident fund plans
     *
     * @return array
     */
    public function getActivePlans()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get all active provident fund plans
     *
     * @return array|ProvidentFundPlan[]
     */
    public function getActiveProvidentFundPlans()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get provident fund plan by plan code
     *
     * @param string $planCode
     * @return ProvidentFundPlan|null
     */
    public function findByPlanCode(string $planCode)
    {
        return $this->where('plan_code', $planCode)->first();
    }

    /**
     * Get provident fund plan by plan name
     *
     * @param string $planName
     * @return ProvidentFundPlan|null
     */
    public function findByPlanName(string $planName)
    {
        return $this->where('plan_name', $planName)->first();
    }

    /**
     * Get provident fund plans by status
     *
     * @param string $status
     * @return array|ProvidentFundPlan[]
     */
    public function getProvidentFundPlansByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get provident fund plans with specific employee share percentage
     *
     * @param float $percentage
     * @return array|ProvidentFundPlan[]
     */
    public function getProvidentFundPlansByEmployeeShare(float $percentage)
    {
        return $this->where('employee_share_percent', $percentage)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get provident fund plans with specific employer share percentage
     *
     * @param float $percentage
     * @return array|ProvidentFundPlan[]
     */
    public function getProvidentFundPlansByEmployerShare(float $percentage)
    {
        return $this->where('employer_share_percent', $percentage)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get provident fund plans with total contribution percentage
     *
     * @param float $minTotal
     * @param float $maxTotal
     * @return array|ProvidentFundPlan[]
     */
    public function getProvidentFundPlansByTotalContribution(float $minTotal = 0, float $maxTotal = 100)
    {
        return $this->where('(employee_share_percent + employer_share_percent) >=', $minTotal)
                    ->where('(employee_share_percent + employer_share_percent) <=', $maxTotal)
                    ->where('status', 'Active')
                    ->findAll();
    }

    /**
     * Get provident fund plan statistics
     *
     * @return array
     */
    public function getProvidentFundPlanStats()
    {
        return [
            'total' => $this->countAllResults(),
            'active' => $this->where('status', 'Active')->countAllResults(false),
            'inactive' => $this->where('status', 'Inactive')->countAllResults(false),
            'avg_employee_share' => $this->selectAvg('employee_share_percent')->where('status', 'Active')->get()->getRow()->employee_share_percent ?? 0,
            'avg_employer_share' => $this->selectAvg('employer_share_percent')->where('status', 'Active')->get()->getRow()->employer_share_percent ?? 0,
        ];
    }

    /**
     * Get plans for dropdown/select options
     *
     * @return array
     */
    public function getPlansForDropdown()
    {
        $plans = $this->select('id, plan_code, plan_name')
                     ->where('status', 'Active')
                     ->orderBy('plan_name', 'ASC')
                     ->findAll();

        $options = [];
        foreach ($plans as $plan) {
            $options[$plan->id] = $plan->plan_code . ' - ' . $plan->plan_name;
        }

        return $options;
    }
}