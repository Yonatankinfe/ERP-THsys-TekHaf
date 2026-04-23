<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Transfer;
use CodeIgniter\Model;

class TransfersModel extends Model
{
    protected $table          = 'transfer';
    protected $primaryKey     = 'id';
    protected $returnType     = Transfer::class; // default array
    protected $useSoftDeletes = false;

    // should match the categories rule in_list
    public $transferCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'from_branch_id',
        'to_branch_id',
        'reason',	
        'effective_date',
        'status',
        'requested_by',
        'approved_by',
        'supervisor_id',
        'approved_at',
        'review_comment',
        'created_at',
        'updated_at',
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

        $this->transferCategories = [
            'News'    => lang('Transfers.labelNewsSingle'),
            'Article' => lang('Transfers.labelArticle'),
            'Transfer'    => lang('Transfers.labelTransfer')];

        $this->categoriesKeys = implode(',', array_keys($this->transferCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }


     /**
     * Get all transfer with approval_status = 'approved'
     *
     * @return array|Transfer[]
     */
    public function getApprovedTransfers()
    {
        return $this->where('approval_status', 'approved')
                    ->findAll();
    }

    /**
     * Get the name (title) of a transfer by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getTransfersName($id)
    {
        $transfer = $this->find($id);

        if ($transfer === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($transfer) ? ($transfer['title'] ?? null) : ($transfer->title ?? null);
    }

    /**
     * Get transfer by hash ID
     *
     * @param string $hashId Transfer hash ID
     * @return object|null Transfer object or null if not found
     */
    public function getTransferByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get transfer statistics by employee ID
     *
     * @param int $userId User ID
     * @return array Transfer statistics with employee details
     */
    public function getTransferStatsByEmployeeId($userId)
    {
        return $this->select('transfer.*, employees.cell_phone, employees.employee_code, employees.job_title, users.first_name, users.last_name')
                    ->join('employees', 'employees.id = transfer.employee_id')
                    ->join('users', 'users.id = employees.user_id')
                    ->whereIn('transfer.status', ['pending', 'hr_pending'])
                    ->where('transfer.supervisor_id', $userId)
                    ->findAll();
    }

    /**
     * Get count of all transfers by employee ID
     * @param int $employeeId Employee ID
     * @return int Count of transfers
     */
    public function getCountAllResultsByEmployeeId($employeeId)
    {
        return $this->where('employee_id', $employeeId)->countAllResults();
    }

    /**
     * Get count of pending transfers by employee ID
     * @param int $employeeId Employee ID
     * @return int Count of pending transfers
     */
    public function getCountPendingResultsByEmployeeId($employeeId)
    {
        return $this->whereIn('status', ['hr_pending', 'pending'])
                    ->where('employee_id', $employeeId)
                    ->countAllResults();
    }

    /**
     * Get count of rejected transfers by employee ID
     * @param int $employeeId Employee ID
     * @return int Count of rejected transfers
     */
    public function getCountRejectedResultsByEmployeeId($employeeId)
    {
        return $this->whereIn('status', ['rejected','hr_rejected'])
                    ->where('employee_id', $employeeId)
                    ->countAllResults();
    }

    /**
     * Get pending staff transfers for supervisor
     *
     * @param int $supervisorId Supervisor user ID
     * @return array Staff transfers with employee details
     */
    public function getPendingStaffTransfersForSupervisor($supervisorId)
    {
        return $this->select('transfer.*, employees.cell_phone, employees.employee_code, employees.job_title, users.first_name, users.last_name')
                    ->join('employees', 'employees.id = transfer.employee_id')
                    ->join('users', 'users.id = employees.user_id')
                    ->whereIn('transfer.status', ['pending', 'hr_pending'])
                    ->where('transfer.supervisor_id', $supervisorId)
                    ->findAll();
    }

    /**
     * Get transfers by employee ID
     *
     * @param int $employeeId Employee ID
     * @return array Transfers for employee
     */
    public function getTransfersByEmployeeId($employeeId)
    {
        return $this->where('employee_id', $employeeId)->findAll();
    }

    /**
     * Get monthly transfer statistics
     *
     * @return array Monthly statistics
     */
    public function getMonthlyTransferStats()
    {
        $startOfMonth = date('Y-m-01 00:00:00');
        $endOfMonth = date('Y-m-t 23:59:59');

        return [
            'hrPendingThisMonth' => $this->where('status', 'hr_pending')
                ->groupStart()
                ->where('created_at >=', $startOfMonth)
                ->where('created_at <=', $endOfMonth)
                ->groupEnd()
                ->countAllResults(),
            'hrApprovedThisMonth' => $this->where('status', 'approved')
                ->groupStart()
                ->where('created_at >=', $startOfMonth)
                ->where('created_at <=', $endOfMonth)
                ->groupEnd()
                ->countAllResults(),
            'hrRejectedThisMonth' => $this->where('status', 'hr_rejected')
                ->groupStart()
                ->where('created_at >=', $startOfMonth)
                ->where('created_at <=', $endOfMonth)
                ->groupEnd()
                ->countAllResults(),
        ];
    }

    /**
     * Get HR transfers with employee details
     *
     * @return array HR transfers with details
     */
    public function getHRTransfersWithDetails()
    {
        $transfers = $this->select('transfer.*, employees.cell_phone, employees.employee_code, employees.job_title, users.first_name, users.last_name')
                    ->join('employees', 'employees.id = transfer.employee_id')
                    ->join('users', 'users.id = employees.user_id')
                    ->whereIn('transfer.status', ['hr_pending', 'pending', 'approved', 'hr_rejected'])
                    ->findAll();

        // Format employee full name for each transfer
        foreach ($transfers as $transfer) {
            $empFirst = trim($transfer->first_name ?? '');
            $empLast = trim($transfer->last_name ?? '');
            if (!$empFirst && !$empLast) {
                $transfer->employee_full_name = 'N/B';
            } elseif ($empFirst && $empLast) {
                $transfer->employee_full_name = $empFirst . ' ' . $empLast;
            } else {
                $transfer->employee_full_name = $empFirst ?: $empLast;
            }

            $transfer->employee_name = (object)[
                'first_name' => $empFirst,
                'last_name' => $empLast
            ];

            $transfer->employee = (object)[
                'cell_phone' => $transfer->cell_phone ?? '',
                'email' => $transfer->email ?? '',
                'employee_code' => $transfer->employee_code ?? '',
                'job_title' => $transfer->job_title ?? ''
            ];
        }

        return $transfers;
    }

    /**
     * Get status display text
     *
     * @param string $status Status code
     * @return string Display text
     */
    public function getStatusDisplay($status)
    {
        return match($status) {
            'hr_pending' => 'HR Pending',
            'approved' => 'Approved',
            'pending' => 'Pending',
            'hr_rejected' => 'HR Rejected',
            default => ucfirst($status)
        };
    }

    /**
     * Approve a transfer and update employee branch
     *
     * @param object $transfer Transfer object
     * @param string $comment Approval comment
     * @param int $userId User ID who approved
     * @param string $now Current date
     * @return bool Save result
     */
    public function approveTransfer($transfer, $comment, $userId, $now)
    {
        $employeesModel = new \App\Modules\Hr\Models\EmployeesModel();
        
        $employee = $employeesModel->getEmployeeById($transfer->employee_id);
        if (!$employee) {
            return false;
        }

        // Update transfer status
        $transfer->status = 'approved';
        $transfer->review_comment = $comment;
        $transfer->approved_by = $userId;
        $transfer->approved_at = $now;

        // Update employee branch
        $employee->branch_id = $transfer->to_branch_id;

        // Save both records
        $this->save($transfer);
        return $employeesModel->save($employee);
    }

    /**
     * Supervisor approve a transfer
     *
     * @param object $transfer Transfer object
     * @param string $comment Approval comment
     * @param int $userId User ID who approved
     * @param string $now Current date
     * @return bool Save result
     */
    public function supervisorApproveTransfer($transfer, $comment, $userId, $now)
    {
        $transfer->status = 'hr_pending';
        $transfer->review_comment = $comment;
        $transfer->supervisor_id = $userId;
        $transfer->approved_at = $now;
        
        return $this->save($transfer);
    }

    /**
     * Request supervisor approval for a transfer
     *
     * @param object $transfer Transfer object
     * @return bool Save result
     */
    public function requestSupervisorApproval($transfer)
    {
        if ($transfer->supervisor_id == null) {
            $transfer->status = 'hr_pending';
        } else {
            $transfer->status = 'pending';
        }
        
        return $this->save($transfer);
    }

    /**
     * Supervisor reject a transfer
     *
     * @param object $transfer Transfer object
     * @param string $comment Rejection comment
     * @return bool Save result
     */
    public function supervisorRejectTransfer($transfer, $comment)
    {
        $transfer->status = 'rejected';
        $transfer->review_comment = $comment;
        
        return $this->save($transfer);
    }

    /**
     * Reject a transfer (HR action)
     *
     * @param object $transfer Transfer object
     * @return bool Save result
     */
    public function rejectTransfer($transfer)
    {
        $transfer->status = 'hr_rejected';
        return $this->save($transfer);
    }

    /**
     * Revert a transfer to draft status
     *
     * @param object $transfer Transfer object
     * @param string $comment Revert comment
     * @return bool Save result
     */
    public function revertToDraft($transfer, $comment)
    {
        $transfer->status = 'draft';
        $transfer->review_comment = $comment;
        
        return $this->save($transfer);
    }

    /**
     * Request approval for a transfer
     *
     * @param object $transfer Transfer object
     * @return bool Save result
     */
    public function requestApproval($transfer)
    {
        $transfer->approval_status = 'pending';
        return $this->save($transfer);
    }
    
    /**
     * Event-triggered method to delete transfer meta info if the transfer is being purged
     * from the system
     * @param array $data
     * @return array
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $transfer = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $transfer) {
            return $data;
        }

        if (! empty($transfer->allMeta())) {
            $transfer->deleteResourceMeta();
        }

        return $data;
    }
    
}







