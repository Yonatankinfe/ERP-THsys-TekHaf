<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class LeavePlanModel extends Model
{
    protected $table          = 'leave_plans';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'plan_date',
        'leave_type',
        'status',
        'approver_id',
        'total_days',
        'comments',
        'created_at',
        'updated_at',
        'created_by',
        'deleted_at'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    /**
     * Leave plan date model instance
     * 
     * @var LeavePlanDateModel
     */
    protected $leavePlanDateModel;

    public function __construct()
    {
        parent::__construct();
        
        // Initialize dependencies
        $this->leavePlanDateModel = model($this->modelPrefix . 'LeavePlanDateModel');
        
        $this->leaveCategories = [
            'News'    => lang('Leaves.labelNewsSingle'),
            'Article' => lang('Leaves.labelArticle'),
            'Leave'    => lang('Leaves.labelLeave')
        ];

        $this->categoriesKeys = implode(',', array_keys($this->leaveCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }

    /**
     * Save multiple leave plans
     *
     * @param array $plans Array of plan data
     * @param int $approverId Approver user ID
     * @return array Result with success status and message
     */
    public function saveMultiplePlans(array $plans, int $approverId): array
    {
        $this->db->transBegin();
        
        $successCount = 0;
        $errors = [];

        try {
            foreach ($plans as $empId => $planData) {
                $employeeId = $planData['employee_id'] ?? $empId;
                $totalDays = (int) ($planData['total_days'] ?? 0);
                $startDates = $planData['start_dates'] ?? [];
                $endDates = $planData['end_dates'] ?? [];

                // Validate date ranges
                if (count($startDates) !== count($endDates) || empty($startDates)) {
                    $errors[] = "Invalid date ranges for employee ID {$employeeId}.";
                    continue;
                }

                // Soft delete existing plans for this employee
                $this->softDeletePlansForEmployee($employeeId);

                // Prepare new plan data
                $planInsertData = [
                    'employee_id' => $employeeId,
                    'hash_id' => bin2hex(random_bytes(9)),
                    'plan_date' => date('Y-m-d'),
                    'leave_type' => 'annual',
                    'status' => 'planned',
                    'approver_id' => $approverId,
                    'total_days' => $totalDays,
                ];

                // Insert new plan
                if (!$this->insert($planInsertData)) {
                    $errors[] = "Failed to save plan for employee ID {$employeeId}: " . implode(' ', $this->errors());
                    continue;
                }

                $planId = $this->getInsertID();

                // Save date ranges for the plan
                $dateErrors = $this->savePlanDates($planId, $startDates, $endDates);
                
                if (!empty($dateErrors)) {
                    $errors = array_merge($errors, $dateErrors);
                } else {
                    $successCount++;
                }
            }

            if (!empty($errors)) {
                $this->db->transRollback();
                return [
                    'success' => false,
                    'message' => implode('<br>', $errors)
                ];
            }

            $this->db->transCommit();
            
            return [
                'success' => true,
                'message' => "{$successCount} leave plans saved successfully."
            ];

        } catch (\Exception $e) {
            $this->db->transRollback();
            
            log_message('error', 'Error saving leave plans: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to save leave plans: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Save plan dates for a leave plan
     *
     * @param int $planId Plan ID
     * @param array $startDates Array of start dates
     * @param array $endDates Array of end dates
     * @return array Array of errors
     */
    private function savePlanDates(int $planId, array $startDates, array $endDates): array
    {
        $errors = [];
        
        for ($i = 0; $i < count($startDates); $i++) {
            $startDate = $startDates[$i];
            $endDate = $endDates[$i];

            // Validate dates
            if (!strtotime($startDate) || !strtotime($endDate) || strtotime($endDate) < strtotime($startDate)) {
                $errors[] = "Invalid dates for plan ID {$planId}: {$startDate} to {$endDate}.";
                continue;
            }

            // Calculate days taken
            $start = new \DateTime($startDate);
            $end = new \DateTime($endDate);
            $daysTaken = $end->diff($start)->days + 1;

            // Prepare date data
            $dateInsertData = [
                'plan_id' => $planId,
                'hash_id' => bin2hex(random_bytes(9)),
                'start_date' => $startDate,
                'end_date' => $endDate,
                'days_taken' => $daysTaken,
                'half_day' => 0,
                'reason' => '',
            ];

            // Insert date range
            if (!$this->leavePlanDateModel->insert($dateInsertData)) {
                $errors[] = "Failed to save date range for plan ID {$planId}: " . implode(' ', $this->leavePlanDateModel->errors());
            }
        }
        
        return $errors;
    }

    /**
     * Get leave plan for an employee
     *
     * @param int $employeeId Employee ID
     * @return object|null Plan object or null
     */
    public function getPlanForEmployee($employeeId): ?object
    {
        return $this->where('employee_id', $employeeId)->first();
    }

    /**
     * Get the latest plan for an employee
     *
     * @param int $employeeId Employee ID
     * @return object|null Plan object or null
     */
    public function getLatestPlanForEmployee($employeeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('created_at', 'desc')
                    ->first();
    }

    /**
     * Soft delete all plans for an employee
     *
     * @param int $employeeId Employee ID
     * @return bool Delete result
     */
    public function softDeletePlansForEmployee($employeeId): bool
    {
        $existingPlans = $this->where('employee_id', $employeeId)->findAll();
        
        if (!empty($existingPlans)) {
            foreach ($existingPlans as $oldPlan) {
                $this->delete($oldPlan->id);
                $this->leavePlanDateModel->where('plan_id', $oldPlan->id)->delete();
            }
        }
        
        return true;
    }

    /**
     * Get leave name by ID
     *
     * @param int $id Leave ID
     * @return string|null Leave name or null
     */
    public function getLeavesName($id): ?string
    {
        $leave = $this->find($id);

        if ($leave === null) {
            return null;
        }

        return is_array($leave) ? ($leave['title'] ?? null) : ($leave->title ?? null);
    }

    /**
     * Event-triggered method to delete plan meta info if purged
     */
    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $plan = $this->withDeleted()->find($data['id'][0]);

        if ($plan && !empty($plan->allMeta())) {
            $plan->deleteResourceMeta();
        }

        return $data;
    }
}