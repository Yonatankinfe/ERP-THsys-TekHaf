<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class LeaveBalanceModel extends Model
{
    protected $table          = 'leave_balances';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'leave_type_id',
        'current_balance',
        'data',
        'note',
        'status',
        'created_by',
        'updated_by',
        'deleted_at'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;

    /**
     * @var LeaveBalanceYearlyModel
     */
    protected $yearlyModel;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    /**
     * Employees model instance
     * 
     * @var EmployeesModel
     */
    protected $employeesModel;

    public function __construct()
    {
        parent::__construct();
        
        // Initialize dependencies
        $this->employeesModel = model($this->modelPrefix . 'EmployeesModel');
        
        // ← NEW: Load the yearly breakdown model
        $this->yearlyModel = new \App\Modules\Hr\Models\LeaveBalanceYearlyModel();

        $this->leaveCategories = [
            'News'    => lang('Leaves.labelNewsSingle'),
            'Article' => lang('Leaves.labelArticle'),
            'Leave'    => lang('Leaves.labelLeave')
        ];

        $this->categoriesKeys = implode(',', array_keys($this->leaveCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
        ];
    }

    /**
     * Get employees without leave balance, including their latest position title.
     *
     * @return array Array of employees with position details
     */
    public function getEmployeesWithoutBalance(): array
    {
        $db = \Config\Database::connect();
        
        // Build subquery for the latest ACTIVE employee_positions row per employee
        $subQuery = $db->table('employee_positions')
            ->select('employee_id, MAX(start_date) as max_start_date, MAX(id) as max_id')
            ->where('end_date IS NULL OR end_date >= CURDATE()')
            ->groupBy('employee_id');
        
        $subQuerySql = $subQuery->getCompiledSelect();
        
        return $db->table('employees e')
            ->select(
                'e.*, ' .
                'u.first_name, u.last_name, ' .
                'p.title as position_title'
            )
            ->join('users u', 'e.user_id = u.id', 'left')
            ->join('leave_balances lb', 'e.id = lb.employee_id', 'left')
            ->join('employee_positions ep', 'e.id = ep.employee_id', 'left')
            ->join('(' . $subQuerySql . ') latest_ep', 'ep.employee_id = latest_ep.employee_id AND ep.start_date = latest_ep.max_start_date AND ep.id = latest_ep.max_id', 'left')
            ->join('positions p', 'ep.position_id = p.id', 'left')
            ->where('lb.employee_id IS NULL')
            ->groupBy('e.id') // Ensures one row per employee
            ->orderBy('u.first_name', 'ASC')
            ->get()
            ->getResult();
    }
    
    /**
     * Get yearly breakdown for a specific leave balance
     *
     * @param int $leaveBalanceId
     * @return array
     */
    public function getYearlyBreakdown(int $leaveBalanceId): array
    {
        return $this->yearlyModel->getAllYearlyBalances($leaveBalanceId);
    }


    /**
     * Get employees that HAVE leave balance - UNIQUE per employee (latest record only)
     *
     * Now returns **one row per employee** (no duplicates even if they have multiple leave types).
     * For each employee we take only their **latest** leave balance entry (by highest id).
     * Keeps the exact same latest-position logic as getEmployeesWithoutBalance().
     *
     * @return array Array of objects
     */
    public function getEmployeesWithBalance(): array
    {
        $db = \Config\Database::connect();

        // === SUBQUERY 1: Latest leave balance per employee (by MAX id) ===
        $latestBalanceSub = $db->table('leave_balances')
            ->select('employee_id, MAX(id) as latest_id')
            ->where('deleted_at IS NULL')
            ->groupBy('employee_id');

        $latestBalanceSql = $latestBalanceSub->getCompiledSelect();

        // === SUBQUERY 2: Latest active position ===
        $subQueryPosition = $db->table('employee_positions')
            ->select('employee_id, MAX(start_date) as max_start_date, MAX(id) as max_id')
            ->where('end_date IS NULL OR end_date >= CURDATE()')
            ->groupBy('employee_id');

        $positionSql = $subQueryPosition->getCompiledSelect();

        // === MAIN QUERY ===
        return $db->table('employees e')
            ->select(
                'lb.id, lb.hash_id,lb.current_balance, lb.note, lb.status, ' .
                'e.id as employee_id, ' .
                'e.employment_status, ' .
                'u.first_name, u.last_name, ' .
                'CONCAT(u.first_name, " ", u.last_name) as full_name, ' .
                'p.title as position_title'
            )
            ->join('(' . $latestBalanceSql . ') latest_lb', 'e.id = latest_lb.employee_id', 'inner')
            ->join('leave_balances lb', 'latest_lb.latest_id = lb.id', 'inner')
            ->join('users u', 'e.user_id = u.id', 'left')
            ->join('(' . $positionSql . ') latest_ep', 'e.id = latest_ep.employee_id', 'left')
            ->join('employee_positions ep',
                'ep.employee_id = latest_ep.employee_id 
                    AND ep.start_date = latest_ep.max_start_date 
                    AND ep.id = latest_ep.max_id', 'left')
            ->join('positions p', 'ep.position_id = p.id', 'left')
            ->orderBy('u.first_name', 'ASC')
            ->get()
            ->getResult();
    }

    

    /**
     * Reject a renewal request
     *
     * @param object $leaveBalance Leave balance object
     * @return bool Update result
     */
    public function rejectRenewalRequest($leaveBalance): bool
    {
        $this->db->transBegin();

        try {
            // Update current balance status
            $this->where('id', $leaveBalance->id)
                 ->set(['status' => 'rejected'])
                 ->update();

            // Create new balance record
            $newBalanceData = [
                'employee_id' => $leaveBalance->employee_id,
                'hash_id' => bin2hex(random_bytes(9)),
                'data' => date('Y-m-d'),
                'leave_type_id' => '2',
                'current_balance' => '0',
            ];

            $this->insert($newBalanceData);

            $this->db->transCommit();
            return true;

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error rejecting renewal: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get balance by hash ID
     *
     * @param string $hashId Balance hash ID
     * @return object|null Balance object or null
     */
    public function getBalanceByHashId($hashId): ?object
    {
        return $this->where('hash_id', $hashId)->first();
    }

      
    /**
     * Get the latest balance for an employee
     *
     * @param int $employeeId Employee ID
     * @return object|null Balance object or null
     */
    public function getLatestBalanceForEmployee($employeeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('created_at', 'desc')
                    ->first();
    }

    /**
     * Get all balances for an employee
     *
     * @param int $employeeId Employee ID
     * @return array Array of balances
     */
    public function getAllBalancesForEmployee($employeeId): array
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('created_at', 'desc')
                    ->findAll();
    }

    /**
     * Get the latest annual balance for an employee
     *
     * @param int $employeeId Employee ID
     * @param int $leaveTypeId Leave type ID
     * @return object|null Balance object or null
     */
    public function getLatestAnnualBalanceForEmployee($employeeId, $leaveTypeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->where('leave_type_id', $leaveTypeId)
                    ->orderBy('data', 'desc')
                    ->first();
    }

    /**
     * Get pending balances
     *
     * @return array Array of pending balances
     */
    public function getPendingBalances(): array
    {
        return $this->whereIn('status', ['pending'])->findAll();
    }

    /**
     * Count rejected balances
     *
     * @return int Count of rejected balances
     */
    public function countRejectedBalances(): int
    {
        return $this->where('status', 'rejected')->countAllResults();
    }

    /**
     * Get latest balances per employee
     *
     * @return array Array of latest balances
     */
    public function getLatestBalancesPerEmployee(): array
    {
        $all = $this->findAll();
        $latest = [];
        
        foreach ($all as $lb) {
            $eid = $lb->employee_id;
            if (!isset($latest[$eid]) || strtotime($lb->data) > strtotime($latest[$eid]->data)) {
                $latest[$eid] = $lb;
            }
        }
        
        return $latest;
    }

    /**
     * Compute eligible employees for renewal
     *
     * @param array $latest Array of latest balances
     * @param array $leaveTypesObj Array of leave types
     * @param array $empMap Employee name mapping
     * @param array $employees Array of employees
     * @return array Array of eligible employees
     */
    public function getEligibleForRenewal(array $latest, array $leaveTypesObj, array $empMap, array $employees): array
    {
        $eligible = [];
        
        foreach ($latest as $lb) {
            $status = $lb->status ?? null;
            
            
                $firstEntry = $this->getFirstEntryForEmployee($lb->employee_id);
                
                if ($firstEntry) {
                    $firstDate = $firstEntry->data;
                    $yearsWorked = (time() - strtotime($firstDate)) / (365.25 * 24 * 3600);
                    $ltId = $lb->leave_type_id;
                    
                    if (isset($leaveTypesObj[$ltId])) {
                        $lt = $leaveTypesObj[$ltId];
                        $gap = $lt->incremental_gap;
                        $qty = $lt->quantity;
                        $renewalAmount = $yearsWorked < $gap ? $qty : $qty + floor($yearsWorked / $gap);
                        $totalRenewalAmount = $renewalAmount + (float)$lb->current_balance;
                        $emp = $employees[$lb->employee_id] ?? null;

                        if (!$emp || $emp->employment_status === 'terminated') 
                        {
                            continue; // Skip terminated employees
                        }


                        $hiredDate = $emp->hire_date ?? $firstDate;
                        
                        $eligible[] = (object) [
                            'lb' => $lb,
                            'employee_name' => $empMap[$lb->employee_id] ?? 'N/A',
                            'hired_date' => $hiredDate,
                            'renewal_amount' => $totalRenewalAmount
                        ];
                    }
                }
            }
        
        
        return $eligible;
    }

    /**
     * Get employees with carry-forward warnings who haven't requested
     *
     * @param array $latest Array of latest balances
     * @param array $leaveBalance Array of leave balances
     * @param array $leaveTypesObj Array of leave types
     * @param array $empMap Employee name mapping
     * @param array $employees Array of employees
     * @return array Array of employees not requested
     */
    public function getNotRequestedCarryForward(array $latest, array $leaveBalance, array $leaveTypesObj, array $empMap, array $employees): array
    {
        $notRequested = [];
        $annualLeaveType = $leaveTypesObj[array_search('Annual Leave', array_column($leaveTypesObj, 'name'))] ?? null;
        
        if ($annualLeaveType) {
            $carry_forward_expiry_months = (int)$annualLeaveType->carry_forward_expiry_months;
            $renewalMonth = (int)$annualLeaveType->renewed_date;
            $currentMonth = (int)date('n');
            
            if ($carry_forward_expiry_months > 0 && $renewalMonth > 0 && $currentMonth === $renewalMonth) {
                foreach ($latest as $lb) {
                    if ($lb->leave_type_id != $annualLeaveType->id) continue;
                    
                    $status = $lb->status ?? null;
                    if ($status === 'pending' || $status === 'approved') continue;
                    
                    $hasPositiveBalance = is_numeric($lb->current_balance) && $lb->current_balance > 0;
                    
                    if ($hasPositiveBalance) {
                        $allEmployeeBalances = $this->where('employee_id', $lb->employee_id)
                                                    ->where('leave_type_id', $annualLeaveType->id)
                                                    ->orderBy('data', 'asc')
                                                    ->findAll();
                        
                        if (count($allEmployeeBalances) > 0) {
                            $earliestBalanceDate = strtotime($allEmployeeBalances[0]->data);
                            $monthsEmployed = (time() - $earliestBalanceDate) / (30.44 * 24 * 60 * 60);
                            $hasBeenEmployedLongEnough = $monthsEmployed >= $carry_forward_expiry_months;
                            $divisionResult = $monthsEmployed / $carry_forward_expiry_months;
                            $fractional = $divisionResult - floor($divisionResult);
                            $isDecimalResult = ($fractional > 0 && $fractional < 0.8);
                            $hasPendingRequest = false;
                            
                            foreach ($leaveBalance as $pendingLb) {
                                if ($pendingLb->employee_id == $lb->employee_id && $pendingLb->leave_type_id == $annualLeaveType->id) {
                                    $hasPendingRequest = true;
                                    break;
                                }
                            }
                            
                            if ($hasBeenEmployedLongEnough && !$isDecimalResult && !$hasPendingRequest) {
                                $emp = $employees[$lb->employee_id] ?? null;
                                $hiredDate = $emp->hire_date ?? date('Y-m-d', $earliestBalanceDate);
                                
                                $notRequested[] = (object) [
                                    'lb' => $lb,
                                    'employee_name' => $empMap[$lb->employee_id] ?? 'N/A',
                                    'hired_date' => $hiredDate,
                                    'leave_amount' => (float) $lb->current_balance
                                ];
                            }
                        }
                    }
                }
            }
        }
        
        return $notRequested;
    }

    /**
     * Get the first balance entry for an employee
     *
     * @param int $employeeId Employee ID
     * @return object|null First balance entry or null
     */
    public function getFirstEntryForEmployee($employeeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->orderBy('data', 'ASC')
                    ->first();
    }

    /**
     * Update the status of a balance
     *
     * @param string $hashId Balance hash ID
     * @param string $status New status
     * @return bool Update result
     */
    public function updateBalanceStatus($hashId, $status): bool
    {
        return $this->where('hash_id', $hashId)
                    ->set(['status' => $status])
                    ->update();
    }

    /**
     * Insert a new balance record
     *
     * @param int $employeeId Employee ID
     * @param int $leaveTypeId Leave type ID
     * @param float $newBalance New balance amount
     * @param string $now Current date
     * @return bool Insert result
     */
    public function insertNewBalance($employeeId, $leaveTypeId, $newBalance, $now): bool
    {
        return $this->insert([
            'hash_id' => bin2hex(random_bytes(9)),
            'employee_id' => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'current_balance' => $newBalance,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * Get the latest balance for an employee and type
     *
     * @param int $employeeId Employee ID
     * @param int $leaveTypeId Leave type ID
     * @return object|null Balance object or null
     */
    public function getLatestBalanceForEmployeeAndType($employeeId, $leaveTypeId): ?object
    {
        return $this->where('employee_id', $employeeId)
                    ->where('leave_type_id', $leaveTypeId)
                    ->orderBy('updated_at', 'DESC')
                    ->first();
    }

    /**
     * Add new leave balance for an employee + save yearly breakdown
     *
     * @param object $employee
     * @param array  $postData
     * @param int    $userId
     * @return array ['success' => bool, 'message' => string]
     */
    public function addNewBalanceForEmployee($employee, array $postData, int $userId): array
    {
        $this->db->transStart();

        // Validate date format
        $dataDate = $postData['data_date'] ?? null;
        if ($dataDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataDate)) {
            $this->db->transRollback();
            return [
                'success' => false,
                'message' => lang('Hr.invalidDateFormat')
            ];
        }

        // ========================
        // 1. Create main leave_balance record
        // ========================
        $insertData = [
            'hash_id'         => bin2hex(random_bytes(9)),
            'employee_id'     => $employee->id,
            'leave_type_id'   => 2,                    // Annual Leave
            'current_balance' => (float)($postData['amount'] ?? 0),
            'data'            => $dataDate,
            'note'            => $postData['reason'] ?? null,
            'status'          => 1,                    // active
            // IMPORTANT: Do NOT pass created_at / updated_at / created_by / updated_by
            // The model has $useTimestamps = true, so it handles timestamps automatically.
        ];

        if (!$this->insert($insertData)) {
            $this->db->transRollback();
            $errorMsg = implode(', ', $this->errors());
            if (empty($errorMsg)) {
                $errorMsg = 'Database error (check if columns exist)';
            }
            return [
                'success' => false,
                'message' => lang('Hr.addBalanceFailed') . ': ' . $errorMsg
            ];
        }

        $leaveBalanceId = $this->db->insertID();

        // ========================
        // 2. Save yearly breakdown (leave_balance_yearly table)
        // ========================
        $years   = $postData['breakdown_year']   ?? [];
        $amounts = $postData['breakdown_amount'] ?? [];

        foreach ($years as $i => $year) {
            $year   = (int)($year ?? 0);
            $amount = (float)($amounts[$i] ?? 0);

            if ($year >= 2000 && $amount >= 0) {
                $this->yearlyModel->createYearlyBalance(
                    $leaveBalanceId,
                    $year,
                    $amount
                );
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return [
                'success' => false,
                'message' => lang('Hr.somethingWentWrong')
            ];
        }

        return [
            'success' => true,
            'message' => lang('Hr.balanceAddedSuccessfully') ?? 'Leave balance and yearly breakdown saved successfully.'
        ];
    }
    
    /**
     * Update leave balance + sync yearly breakdown
     *
     * @param object $leaveBalance
     * @param array  $postData
     * @param int    $userId
     * @return array ['success' => bool, 'message' => string]
     */
    public function updateBalanceWithYearlyBreakdown($leaveBalance, array $postData, int $userId): array
    {
        $this->db->transStart();

        // ========================
        // 1. Update main leave_balance record
        // ========================
        $updateData = [
            'current_balance' => (float)($postData['currentBalance'] ?? $leaveBalance->current_balance),
            'note'            => trim($postData['updateNote'] ?? ''),
            'updated_by'      => $userId,
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        if (!$this->update($leaveBalance->id, $updateData)) {
            $this->db->transRollback();
            return [
                'success' => false,
                'message' => lang('Hr.updateFailed') ?? 'Failed to update balance.'
            ];
        }

        // ========================
        // 2. Sync yearly breakdown (delete old → insert new)
        // ========================
        $leaveBalanceId = $leaveBalance->id;

        // Delete all existing yearly records for this balance
        $this->yearlyModel->where('leave_balance_id', $leaveBalanceId)->delete();

        // Insert new ones
        $years   = $postData['breakdown_year']   ?? [];
        $amounts = $postData['breakdown_amount'] ?? [];

        foreach ($years as $i => $year) {
            $year   = (int)($year ?? 0);
            $amount = (float)($amounts[$i] ?? 0);

            if ($year >= 2000 && $amount >= 0) {
                $this->yearlyModel->createYearlyBalance(
                    $leaveBalanceId,
                    $year,
                    $amount
                );
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return [
                'success' => false,
                'message' => lang('Hr.somethingWentWrong')
            ];
        }

        return [
            'success' => true,
            'message' => lang('Hr.balanceUpdatedSuccessfully') ?? 'Leave balance and yearly breakdown updated successfully.'
        ];
    }
    
    /**
     * Get comprehensive leave balance dashboard data
     *
     * @param object $leaveTypeModel Leave type model
     * @param object $employeesModel Employees model
     * @param object $userModel User model
     * @return array Dashboard data
     */
    public function getLeaveBalanceDashboardData($leaveTypeModel, $employeesModel, $users): array
    {
        // Fetch pending leave balance requests
        $leaveBalance = $this->whereIn('status', ['pending'])->findAll();

        // Fetch employees
        $employees = $employeesModel->findAll();
        $employeesMap = [];
        $empMap = [];

        // Fetch all users to map first/last names
        
        $userMap = [];
        foreach ($users as $u) {
            $userMap[$u->id] = $u;
        }

        // Populate employee map with first + last name from users via user_id
        foreach ($employees as $e) {
            $fullName = 'N/A';
            if (isset($userMap[$e->user_id])) {
                $user = $userMap[$e->user_id];
                $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            } elseif (!empty($e->fullname)) {
                $fullName = $e->fullname;
            } elseif (!empty($e->name)) {
                $fullName = $e->name;
            }
            $empMap[$e->id] = $fullName;
            $employeesMap[$e->id] = $e;
        }

        // Fetch leave types
        $leaveTypes = $leaveTypeModel->findAll();
        $leaveTypesObj = [];
        foreach ($leaveTypes as $lt) {
            $leaveTypesObj[$lt->id] = $lt;
        }

        // All leave balances
        $allLeaveBalances = $this->findAll();

        // Count rejected
        $rejectedCount = 0;
        foreach ($allLeaveBalances as $lb) {
            if ($lb->status === 'rejected') {
                $rejectedCount++;
            }
        }

        // Get latest leave balance record per employee
        $latest = $this->getLatestBalancesPerEmployee();

        // Find employees eligible for renewal
        $eligible = $this->getEligibleForRenewal($latest, $leaveTypesObj, $empMap, $employeesMap);

        // Find employees with carry-forward warnings who haven't requested
        $notRequested = $this->getNotRequestedCarryForward($latest, $leaveBalance, $leaveTypesObj, $empMap, $employeesMap);

        // Counts
        $eligibleCount = count($eligible);
        $pendingCount = count($leaveBalance);
        $notRequestedCount = count($notRequested);

        $countActiveEmployee = $employeesModel->countActiveEmployee();

        return [
            'countActiveEmployee' => $countActiveEmployee, 
            'leaveBalance' => $leaveBalance,
            'eligible' => $eligible,
            'notRequested' => $notRequested,
            'empMap' => $empMap,
            'pendingCount' => $pendingCount,
            'rejectedCount' => $rejectedCount,
            'eligibleCount' => $eligibleCount,
            'notRequestedCount' => $notRequestedCount
        ];
    }

    /**
     * Approve a renewal request
     *
     * @param object $leaveBalance Leave balance object
     * @return bool Update result
     */
    public function approveRenewalRequest($leaveBalance): bool
    {
        $now = date('Y-m-d');
        
        return $this->where('id', $leaveBalance->id)
                    ->set(['status' => 'approved', 'updated_at' => $now])
                    ->update();
    }

    /**
     * Process bulk renewal requests
     *
     * @param array $rows Array of renewal data
     * @return array Result with success status and message
     */
    public function processBulkRenewal(array $rows): array
    {
        $inserted = 0;
        $errors = [];

        foreach ($rows as $row) {
            $employeeId = (int) ($row['employee_id'] ?? 0);
            $leaveTypeId = (int) ($row['leave_type_id'] ?? 0);
            $currentBalance = (float) ($row['current_balance'] ?? 0);

            if (!$employeeId || !$leaveTypeId || $currentBalance < 0) {
                $errors[] = "Invalid data for employee ID {$employeeId}";
                continue;
            }

            // Prepare data for insertion
            $data = [
                'hash_id' => bin2hex(random_bytes(8)),
                'employee_id' => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'current_balance' => $currentBalance,
                'status' => 'approved',
                'data' => date('Y-m-d H:i:s'),
                'note' => 'Bulk Renewal',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Insert into DB
            if ($this->insert($data)) {
                $inserted++;
            } else {
                $errors[] = implode(', ', $this->errors());
            }
        }

        if ($inserted > 0) {
            return [
                'success' => true,
                'message' => "Successfully inserted {$inserted} renewal requests."
            ];
        }

        return [
            'success' => false,
            'message' => 'No records inserted. ' . implode('; ', $errors)
        ];
    }

    /**
     * Event-triggered method to delete balance meta info if purged
     */
    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $balance = $this->withDeleted()->find($data['id'][0]);

        if ($balance && !empty($balance->allMeta())) {
            $balance->deleteResourceMeta();
        }

        return $data;
    }
}