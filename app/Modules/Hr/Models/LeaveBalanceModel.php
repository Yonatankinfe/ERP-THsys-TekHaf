<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Constants\LeaveConstants;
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
        return $this->whereIn('status', [LeaveConstants::STATUS_PENDING])->findAll();
    }

    /**
     * Count rejected balances
     *
     * @return int Count of rejected balances
     */
    public function countRejectedBalances(): int
    {
        return $this->where('status', LeaveConstants::STATUS_REJECTED)->countAllResults();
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
            $balanceTimestamp = $this->dateTimestamp($lb->data ?? null);
            $latestTimestamp = isset($latest[$eid])
                ? $this->dateTimestamp($latest[$eid]->data ?? null)
                : null;

            if (! isset($latest[$eid]) || $balanceTimestamp > $latestTimestamp) {
                $latest[$eid] = $lb;
            }
        }
        
        return $latest;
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

    private function dateTimestamp(mixed $value): int
    {
        if (! is_string($value) && ! is_numeric($value)) {
            return 0;
        }

        $value = trim((string) $value);
        if ($value === '') {
            return 0;
        }

        $timestamp = strtotime($value);
        return $timestamp === false ? 0 : $timestamp;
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
