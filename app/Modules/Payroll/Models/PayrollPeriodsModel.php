<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\PayrollPeriod;
use CodeIgniter\Model;

class PayrollPeriodsModel extends Model
{
    protected $table          = 'payroll_periods';
    protected $primaryKey     = 'id';
    protected $returnType     = PayrollPeriod::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'work_entry_batch_id',
        'period_name',
        'period_year',
        'period_month',
        'start_date',
        'end_date',
        'status',
        'created_at'
    ];

    protected $validationRules = [
        'period_name' => 'required|max_length[255]',
        'work_entry_batch_id' => 'permit_empty|integer',
        'period_year' => 'required|integer|greater_than[2020]|less_than_equal_to[2050]',
        'period_month' => 'required|integer|greater_than[0]|less_than[13]',
        'start_date' => 'required|valid_date',
        'end_date' => 'required|valid_date',
        'status' => 'required|in_list[Draft,Processing,Completed,Locked]'
    ];

    protected $validationMessages = [
        'period_name' => [
            'required' => 'Period name is required',
            'max_length' => 'Period name cannot exceed 255 characters'
        ],
        'period_year' => [
            'required' => 'Period year is required',
            'integer' => 'Period year must be a valid number',
            'greater_than' => 'Period year must be greater than 2020',
            'less_than_equal_to' => 'Period year cannot exceed 2050'
        ],
        'period_month' => [
            'required' => 'Period month is required',
            'integer' => 'Period month must be a valid number',
            'greater_than' => 'Period month must be between 1 and 12',
            'less_than' => 'Period month must be between 1 and 12'
        ],
        'start_date' => [
            'required' => 'Start date is required',
            'valid_date' => 'Start date must be a valid date'
        ],
        'end_date' => [
            'required' => 'End date is required',
            'valid_date' => 'End date must be a valid date'
        ],
        'status' => [
            'required' => 'Status is required',
            'in_list' => 'Status must be one of: Draft, Processing, Completed, Locked'
        ]
    ];

    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = '';

    protected $beforeInsert = ['generateHashId'];
    protected $beforeUpdate = ['validateStatusTransition'];

    /**
     * Generate hash ID before insert
     */
    protected function generateHashId(array $data)
    {
        if (!isset($data['data']['hash_id'])) {
            $data['data']['hash_id'] = $this->generateUniqueHashId();
        }
        return $data;
    }

    /**
     * Generate unique hash ID
     */
    private function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(16));
        } while ($this->where('hash_id', $hashId)->first());

        return $hashId;
    }

    /**
     * Validate status transitions before update
     */
    protected function validateStatusTransition(array $data)
    {
        if (isset($data['data']['status']) && isset($data['id'])) {
            $current = $this->find($data['id'][0]);
            if ($current) {
                $currentStatus = $current->status;
                $newStatus = $data['data']['status'];
                
                $allowedTransitions = [
                    'Draft' => ['Processing', 'Completed'],
                    'Processing' => ['Completed', 'Draft'],
                    'Completed' => ['Locked', 'Processing'],
                    'Locked' => []
                ];
                
                if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
                    throw new \InvalidArgumentException("Cannot change status from {$currentStatus} to {$newStatus}");
                }
            }
        }
        return $data;
    }

    /**
     * Find payroll period by hash ID
     */
    public function findByHashId(string $hashId): ?PayrollPeriod
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get periods by year
     */
    public function getByYear(int $year): array
    {
        return $this->where('period_year', $year)
                   ->orderBy('period_month', 'ASC')
                   ->findAll();
    }

    /**
     * Get current period (latest non-locked period)
     */
    public function getCurrentPeriod(): ?PayrollPeriod
    {
        return $this->where('status !=', 'Locked')
                   ->orderBy('period_year', 'DESC')
                   ->orderBy('period_month', 'DESC')
                   ->first();
    }

    /**
     * Check if period exists for given year and month
     */
    public function periodExists(int $year, int $month, ?int $excludeId = null): bool
    {
        $builder = $this->where('period_year', $year)
                       ->where('period_month', $month);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics(): array
    {
        $totalPeriods = $this->countAll();
        $draftPeriods = $this->where('status', 'Draft')->countAllResults();
        $processingPeriods = $this->where('status', 'Processing')->countAllResults();
        $completedPeriods = $this->where('status', 'Completed')->countAllResults();
        $lockedPeriods = $this->where('status', 'Locked')->countAllResults();
        
        $currentYear = date('Y');
        $currentYearPeriods = $this->where('period_year', $currentYear)->countAllResults();
        
        return [
            'total_periods' => $totalPeriods,
            'draft_periods' => $draftPeriods,
            'processing_periods' => $processingPeriods,
            'completed_periods' => $completedPeriods,
            'locked_periods' => $lockedPeriods,
            'current_year_periods' => $currentYearPeriods
        ];
    }

    /**
     * Generate next period automatically
     */
    public function generateNextPeriod(): ?PayrollPeriod
    {
        $lastPeriod = $this->orderBy('period_year', 'DESC')
                          ->orderBy('period_month', 'DESC')
                          ->first();
        
        if (!$lastPeriod) {
            $year = (int) date('Y');
            $month = (int) date('n');
        } else {
            $year = $lastPeriod->period_year;
            $month = $lastPeriod->period_month + 1;
            
            if ($month > 12) {
                $month = 1;
                $year++;
            }
        }

        $currentYear  = (int) date('Y');
        $currentMonth = (int) date('n');
        if ($year > $currentYear || ($year === $currentYear && $month > $currentMonth)) {
            return null;
        }
        
        if ($this->periodExists($year, $month)) {
            return null;
        }
        
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        $periodName = "{$monthName} {$year}";
        
        $startDate = date('Y-m-01', mktime(0, 0, 0, $month, 1, $year));
        $endDate = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year));
        
        $data = [
            'period_name' => $periodName,
            'period_year' => $year,
            'period_month' => $month,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'Draft'
        ];
        
        $id = $this->insert($data);
        return $id ? $this->find($id) : null;
    }

    /**
     * Get periods with pagination and search
     */
    public function getPaginatedPeriods(int $perPage = 20, array $filters = []): array
    {
        $this->resetQuery();
        
        if (!empty($filters['year'])) {
            $this->where('period_year', $filters['year']);
        }
        
        if (!empty($filters['status'])) {
            $this->where('status', $filters['status']);
        }
        
        if (!empty($filters['search'])) {
            $this->groupStart()
                   ->like('period_name', $filters['search'])
                   ->orLike('period_year', $filters['search'])
                   ->groupEnd();
        }
        
        $total = $this->countAllResults(false);
        $periods = $this->orderBy('period_year', 'DESC')
            ->orderBy('period_month', 'DESC')
            ->paginate($perPage);
        
        return [
            'periods' => $periods,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $this->pager->getCurrentPage(),
            'total_pages' => $this->pager->getPageCount()
        ];
    }
        /**
     * Get filtered periods with search and filters
     */

    public function getFilteredPeriods(array $filters = []): array
    {
        if (!empty($filters['year'])) {
            $this->where('period_year', $filters['year']);
        }
        
        if (!empty($filters['status'])) {
            $this->where('status', $filters['status']);
        }
        
        if (!empty($filters['search'])) {
            $this->groupStart()
                 ->like('period_name', $filters['search'])
                 ->orLike('period_year', $filters['search'])
                 ->groupEnd();
        }
        
        return $this->orderBy('period_year', 'DESC')
                   ->orderBy('period_month', 'DESC')
                   ->findAll();
    }

    /**
     * Update period status without full validation
     */
    public function updateStatus(int $id, string $status): bool
    {
        // Validate status value
        if (!in_array($status, ['Draft', 'Processing', 'Completed', 'Locked'])) {
            throw new \InvalidArgumentException("Invalid status: {$status}");
        }
        
        // Update without validation to avoid requiring all fields
        return $this->update($id, ['status' => $status], false);
    }

    /**
     * Get period ID by work entry batch ID
     */
    public function getIdByBatchId(int $batchId): int
    {
        $row = $this->select('id')
                   ->where('work_entry_batch_id', $batchId)
                   ->first();
        
        return $row ? (int)$row->id : 0;
    }

    /**
     * Get all work entry batch IDs that are already used in periods
     */
    public function getUsedBatchIds(): array
    {
        $rows = $this->select('work_entry_batch_id')
                    ->where('work_entry_batch_id IS NOT NULL', null, false)
                    ->findAll();
        
        $ids = [];
        foreach ($rows as $row) {
            $id = (int)($row->work_entry_batch_id ?? 0);
            if ($id > 0) {
                $ids[] = $id;
            }
        }
        
        return array_values(array_unique($ids));
    }

    /**
     * Get gross pay and net pay trend for a date range
     */
    public function getPayTrend(string $startDate, string $endDate): array
    {
        return $this->db->table($this->table . ' pp')
            ->select('pp.period_name as label,
                      SUM(ps.gross_pay) as grossPay,
                      SUM(ps.net_pay) as netPay')
            ->join('payroll_sheets ps', 'ps.payroll_period_id = pp.id', 'left')
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->groupBy('pp.id, pp.period_name, pp.start_date')
            ->orderBy('pp.start_date', 'ASC')
            ->get()
            ->getResult();
    }
}