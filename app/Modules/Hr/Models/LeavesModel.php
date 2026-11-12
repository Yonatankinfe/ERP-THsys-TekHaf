<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Leave;
use CodeIgniter\Model;

class LeavesModel extends Model
{
    protected $table          = 'leaves';
    protected $primaryKey     = 'id';
    protected $returnType     = Leave::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days_needed',
        'return_date',
        'phone_number',
        'city',
        'kebele_wereda',
        'house_number',
        'reason',
        'status',
        'comment',
        'commented_at',
        'approver_id',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'cancelled_at',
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

    public function __construct()
    {
        parent::__construct();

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
     * Approve a leave request
     *
     * @param object $leave Leave object
     * @param int $userId User ID who approved
     * @param object $leaveBalanceModel Leave balance model
     * @param object $leaveTypeModel Leave type model
     * @param object $documentsModel Documents model
     * @param object $leaveBalanceYearlyModel LeaveBalanceYearlyModel (NEW)
     * @return array Result with success status and message
     */
    public function approveLeaveRequest($leave, $userId, $leaveBalanceModel, $leaveTypeModel, $documentsModel, $leaveBalanceYearlyModel): array
    {
        $now = date('Y-m-d');

        // Start transaction
        $this->db->transBegin();

        try {
            // Update leave status
            $this->where('id', $leave->id)
                 ->set([
                     'status' => 'approved',
                     'approved_at' => $now,
                     'updated_at' => $now
                 ])
                 ->update();

            // Update related documents
            $documentsModel
                ->where('document_types', 'leaves')
                ->where('type_id', $leave->id)
                ->where('deleted_at', null)
                ->set(['status' => 'approved'])
                ->update();

            // Get leave type to check if it's annual leave
            $leaveType = $leaveTypeModel->where('id', $leave->leave_type_id)->first();
            
            // Update balance for annual leave only
            if ($leaveType && strtolower($leaveType->name) === 'annual leave') {
                $this->updateLeaveBalance($leave, $leaveBalanceModel,$leaveBalanceYearlyModel, $now);

      
                //
            }

            $this->db->transCommit();
            
            return [
                'success' => true,
                'message' => 'Leave approved successfully.'
            ];

        } catch (\Exception $e) {
            $this->db->transRollback();
            
            log_message('error', 'Error approving leave: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to approve leave: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update leave balance for annual leave + handle yearly breakdown correctly
     */
    private function updateLeaveBalance($leave, $leaveBalanceModel, $leaveBalanceYearlyModel, $now): bool
    {
        // Get the latest balance record
        $latestBalance = $leaveBalanceModel
            ->where('employee_id', $leave->employee_id)
            ->where('leave_type_id', $leave->leave_type_id)
            ->orderBy('updated_at', 'DESC')
            ->first();

        if (!$latestBalance) {
            return false;
        }

        $oldLeaveBalanceId = $latestBalance->id;

        $previousBalance = (float) $latestBalance->current_balance;
        $daysRequested   = (float) ($leave->days_needed ?? 0);

        $newBalance = $previousBalance - $daysRequested;
        if ($newBalance < 0) {
            $newBalance = 0;
        }

        $actualDeducted = $previousBalance - $newBalance;

        // Create new balance snapshot (audit/history)
        $insertSuccess = $leaveBalanceModel->insert([
            'hash_id'         => bin2hex(random_bytes(9)),
            'employee_id'     => $leave->employee_id,
            'leave_type_id'   => $leave->leave_type_id,
            'current_balance' => $newBalance,
            'created_at'      => $now,
            'updated_at'      => $now,
        ]);

        if (!$insertSuccess) {
            return false;
        }

        $newLeaveBalanceId = $leaveBalanceModel->db->insertID();

        // === YEARLY BREAKDOWN DEDUCTION (FIXED) ===
        if ($actualDeducted > 0 && $leaveBalanceYearlyModel) {
            // This now correctly spills over to next years
            $leaveBalanceYearlyModel->deductFromYearlyBalances(
                $oldLeaveBalanceId,
                $actualDeducted
            );

            // Copy the updated (post-deduction) yearly breakdown to the new record
            $allYearly = $leaveBalanceYearlyModel
                ->where('leave_balance_id', $oldLeaveBalanceId)
                ->findAll();

            foreach ($allYearly as $y) {
                $leaveBalanceYearlyModel->createYearlyBalance(
                    $newLeaveBalanceId,
                    $y->year,
                    (float)$y->balance,
                    $y->note ?? null
                );
            }
        }

        return true;
    }

    /**
     * Reject a leave request
     *
     * @param object $leave Leave object
     * @return bool Save result
     */
    public function rejectLeave($leave): bool
    {
        $now = date('Y-m-d');
        
        return $this->where('id', $leave->id)
                    ->set([
                        'status' => 'rejected',
                        'updated_at' => $now
                    ])
                    ->update();
    }

    /**
     * Revert a leave to draft status
     *
     * @param object $leave Leave object
     * @param string $comment Revert comment
     * @param int $userId User ID who reverted
     * @return bool Save result
     */
    public function revertToDraft($leave, $comment, $userId): bool
    {
        $now = date('Y-m-d');
        
        return $this->where('id', $leave->id)
                    ->set([
                        'status' => 'draft',
                        'comment' => $comment,
                        'commented_at' => $now,
                        'updated_at' => $now
                    ])
                    ->update();
    }

    /**
     * Get all leaves with approval_status = 'approved'
     *
     * @return array|Leave[]
     */
    public function getApprovedLeaves(): array
    {
        return $this->where('status', 'approved')->findAll();
    }

    /**
     * Get leaves by employee ID
     *
     * @param int $employeeId Employee ID
     * @return array Array of leaves
     */
    public function getByEmployee($employeeId): array
    {
        return $this->where('employee_id', $employeeId)->findAll();
    }

    /**
     * Get requests submitted before a selected request for the same employee.
     * These entries form the employee's previous-request history.
     *
     * @param int $employeeId
     * @param int $beforeLeaveId Current request to exclude
     * @param string|null $createdAt Current request's creation timestamp
     * @return array
     */
    public function getPastRequestsForEmployee(int $employeeId, int $beforeLeaveId, ?string $createdAt): array
    {
        $builder = $this->db->table('leaves l')
            ->select('l.id, l.hash_id, l.leave_type_id, l.start_date, l.end_date, l.return_date, l.days_needed, l.status, l.created_at, l.submitted_at, lt.name AS leave_type_name')
            ->join('leave_types lt', 'lt.id = l.leave_type_id', 'left')
            ->where('l.employee_id', $employeeId)
            ->where('l.submitted_at IS NOT NULL', null, false)
            ->where('l.deleted_at', null);

        if ($createdAt !== null && $createdAt !== '') {
            $builder->groupStart()
                ->where('l.created_at <', $createdAt)
                ->orGroupStart()
                    ->where('l.created_at', $createdAt)
                    ->where('l.id <', $beforeLeaveId)
                ->groupEnd()
            ->groupEnd();
        } else {
            $builder->where('l.id <', $beforeLeaveId);
        }

        return $builder
            ->orderBy('l.created_at', 'DESC')
            ->orderBy('l.id', 'DESC')
            ->get()
            ->getResult();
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
     * Get leave by hash ID
     *
     * @param string $hashId Leave hash ID
     * @return object|null Leave object or null
     */
    public function getLeaveByHashId($hashId): ?object
    {
        return $this->where('hash_id', $hashId)->first();
    }



    /**
     * Insert a new leave record
     *
     * @param array $data Leave data
     * @return int|false Insert ID or false
     */
    public function insertLeave(array $data)
    {
        return $this->insert($data) ? $this->getInsertID() : false;
    }

    /**
     * Update leave status to pending
     *
     * @param string $hashId Leave hash ID
     * @return bool Update result
     */
    public function updateToPending($hashId): bool
    {
        $now = date('Y-m-d H:i:s');
        return $this->where('hash_id', $hashId)
                    ->set(['status' => 'pending', 'submitted_at' => $now, 'updated_at' => $now])
                    ->update();
    }

    /**
     * Get leaves by statuses
     *
     * @param array $statuses Array of statuses
     * @return array Array of leaves
     */
    public function getLeavesByStatuses(array $statuses): array
    {
        return $this->whereIn('status', $statuses)->findAll();
    }

    /**
     * Get leave counts by type
     *
     * @param array $statuses Array of statuses
     * @return array Array of leave counts
     */
    public function getLeaveCountsByType(array $statuses): array
    {
        return $this->select('leave_types.name, COUNT(leaves.id) as count')
                    ->join('leave_types', 'leave_types.id = leaves.leave_type_id')
                    ->whereIn('leaves.status', $statuses)
                    ->groupBy('leave_types.id, leave_types.name')
                    ->findAll();
    }

    /**
     * Get monthly leave counts for the past 12 months
     *
     * @return array Array of monthly counts
     */
    public function getMonthlyLeaveCounts(): array
    {
        return $this->select("DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(id) as count")
                    ->whereIn('status', ['approved'])
                    ->where('start_date >=', date('Y-m-d', strtotime('-12 months')))
                    ->groupBy('month')
                    ->orderBy('month', 'ASC')
                    ->findAll();
    }

    /**
     * Get requests for an approver with specified statuses
     *
     * @param int $approverId Approver ID
     * @param array $statuses Array of statuses
     * @return array Array of requests
     */
    public function getRequestsForApprover($approverId, array $statuses): array
    {
        return $this->whereIn('status', $statuses)
                    ->orderBy('created_at', 'desc')
                    ->findAll();
    }
    /**
     * Generate a unique hash ID
     *
     * @return string Unique hash ID
     */
    public function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        return bin2hex($randomBytes);
    }




    /**
     * Get leave requests with details.
     *
     * - Department head → sees leaves from employees in their department(s)
     * - Everyone else   → sees leaves assigned to them as approver
     *
     * @param int $userId
     * @param int $employeeId
     * @return array
     */
    public function getPendingRequestsWithDetails($userId, $employeeId): array
    {
        $deptModel = new \App\Modules\Departments\Models\DepartmentsModel();

        $department = $deptModel
            ->where('employee_id', $employeeId)
            ->first();

        $builder = $this->select('
                leaves.*, 
                users.first_name, 
                users.last_name, 
                employees.cell_phone, 
                leave_types.name as leave_type_name
            ')
            ->join('employees', 'employees.id = leaves.employee_id', 'LEFT')
            ->join('users', 'users.id = employees.user_id', 'LEFT')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'LEFT')
            ->whereIn('leaves.status', ['pending', 'approved', 'rejected']);

        if (!empty($department)) {
            $builder->where('employees.department_id', $department->id);
        } else {
            $builder->where('leaves.approver_id', $userId);
        }

        return $builder
            ->orderBy('leaves.created_at', 'DESC')
            ->findAll();
    }


   
    /**
     * Get all leave requests for privileged users (GM / all_access).
     *
     * Rules:
     *  - pending / approved / rejected  → show for EVERY employee
     *  - draft                          → show only for the current employee
     *
     * @param int $currentEmployeeId  The logged-in user's employee ID
     * @return array
     */
    public function getAllLeavesForPrivilegedUser(int $currentEmployeeId): array
    {
        $nonDraft = $this->db->table('leaves')
            ->select('
                leaves.*,
                users.first_name,
                users.last_name,
                employees.cell_phone,
                leave_types.name as leave_type_name
            ')
            ->join('employees',   'employees.id = leaves.employee_id',     'left')
            ->join('users',       'users.id = employees.user_id',          'left')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'left')
            ->whereIn('leaves.status', ['pending', 'approved', 'rejected'])
            ->orderBy('leaves.created_at', 'DESC')
            ->get()
            ->getResultObject();
    
        $ownDrafts = $this->db->table('leaves')
            ->select('
                leaves.*,
                users.first_name,
                users.last_name,
                employees.cell_phone,
                leave_types.name as leave_type_name
            ')
            ->join('employees',   'employees.id = leaves.employee_id',     'left')
            ->join('users',       'users.id = employees.user_id',          'left')
            ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'left')
            ->where('leaves.status',      'draft')
            ->where('leaves.employee_id', $currentEmployeeId)
            ->orderBy('leaves.created_at', 'DESC')
            ->get()
            ->getResultObject();
    
        return array_merge($nonDraft, $ownDrafts);
    }


    /**
     * 
     * 
     */
    public function getAllPendingLeaves(): array
    {
        return $this->select('leaves.*, users.first_name, users.last_name, employees.cell_phone, leave_types.name as leave_type_name')
                    ->join('employees', 'employees.id = leaves.employee_id', 'LEFT')
                    ->join('users', 'users.id = employees.user_id', 'LEFT')
                    ->join('leave_types', 'leave_types.id = leaves.leave_type_id', 'LEFT')
                    ->whereIn('leaves.status', ['pending'])
                    ->orderBy('leaves.created_at', 'desc')
                    ->findAll();
    }

    /**
     * Count pending requests for an employee
     *
     * @param int $employeeId Employee ID
     * @return int Count of pending requests
     */
    public function countPendingRequestsForEmployee($employeeId): int
    {
        return $this->where('employee_id', $employeeId)
                    ->where('status', 'pending')
                    ->countAllResults();
    }

    /**
     * Count requests for an employee with specified statuses
     *
     * @param int $employeeId Employee ID
     * @param array $statuses Array of statuses
     * @return int Count of requests
     */
    public function countRequestsForEmployee($employeeId, array $statuses): int
    {
        return $this->where('employee_id', $employeeId)
                    ->whereIn('status', $statuses)
                    ->countAllResults();
    }

    /**
     * Get sum of used days in a period for a leave type
     *
     * @param int $employeeId Employee ID
     * @param int $leaveTypeId Leave type ID
     * @param string $expiryDate Expiry date
     * @return object|null Sum object or null
     */
    public function getUsedDaysInPeriod($employeeId, $leaveTypeId, $expiryDate): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->where('leave_type_id', $leaveTypeId)
                    ->where('start_date >=', $expiryDate)
                    ->whereIn('status', ['approved', 'pending'])
                    ->selectSum('days_needed')
                    ->first();
    }

    /**
     * Get the last leave entry for an employee and type
     *
     * @param int $employeeId Employee ID
     * @param int $leaveTypeId Leave type ID
     * @return object|null Leave object or null
     */
    public function getLastLeaveEntry($employeeId, $leaveTypeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->where('leave_type_id', $leaveTypeId)
                    ->orderBy('created_at', 'DESC')
                    ->first();
    }

    public function checkRenewalEligibility($employeeId, $leaveBalance, $annualLeaveType): bool
{
    // Move the renewal eligibility logic from controller to here
    // (This was in the controller's private method)
    $carryForwardExpiryMonths = (int)$annualLeaveType->carry_forward_expiry_months;
    
    // Condition 1: Current balance must be a number and not 0
    //if (!is_numeric($leaveBalance->current_balance) || $leaveBalance->current_balance == 0) {
    //  return false;
    //}

    // Condition 2: Check if employee has NOT finished current balance
    //$expiryDate = date('Y-m-d', strtotime("-{$carryForwardExpiryMonths} months"));
    
    //$usedDays = $this->getUsedDaysInPeriod($employeeId, $annualLeaveType->id, $expiryDate);
    //$totalUsed = $usedDays ? (float)$usedDays->days_needed : 0;
    
    //if ($totalUsed >= $leaveBalance->current_balance) {
        //return false;
    //}

    // Condition 3: Check if renewed_date month equals current month
    // if (!empty($annualLeaveType->renewed_date)) {
    //     $renewedMonth = date('m', strtotime($annualLeaveType->renewed_date));
    //     $currentMonth = date('m');
        
    //     if ($renewedMonth != $currentMonth) {
    //         return false;
    //     }
    // }

    // Condition 4: Last entry status should not be pending
    //$lastLeaveEntry = $this->getLastLeaveEntry($employeeId, $annualLeaveType->id);
    
    // if ($lastLeaveEntry && $lastLeaveEntry->status === 'pending') {
    //  return false;
    //}

    return true;
}

    /**
     * Event-triggered method to delete leave meta info if purged
     */
    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $leave = $this->withDeleted()->find($data['id'][0]);

        if ($leave && !empty($leave->allMeta())) {
            $leave->deleteResourceMeta();
        }

        return $data;
    }
}
