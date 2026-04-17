<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\WorkEntry;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\Model;

class WorkEntriesModel extends Model
{
    protected $table          = 'work_entries';
    protected $primaryKey     = 'id';
    protected $returnType     = WorkEntry::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'employee_id',
        'date',
        'timetable',
        'on_duty',
        'off_duty',
        'clock_in',
        'clock_out',
        'normal',
        'real_time',
        'late_minutes',
        'early_minutes',
        'absent',
        'absent_type',
        'work_time',
        'exception',
        'overtime_time',
        'normal_days_overtime',
        'night_overtime',
        'weekend_overtime',
        'holiday_overtime',
        'is_weekend',
        'is_holiday',
        'normal_days',
        'calculated_hours',
        'calculated_overtime_hours',
        'status',
        'employment_status',
        'approved_by',
        'approved_at',
        'created_at',
        'updated_at'
    ];
    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'label' => 'ID',
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[work_entries.hash_id,id,{id}]',
            ],
            'employee_id' => [
                'label' => 'Employee',
                'rules' => 'required|numeric',
            ],
            'date' => [
                'label' => 'Date',
                'rules' => 'required',
            ],
            'calculated_hours' => [
                'label' => 'Calculated Hours',
                'rules' => 'required|numeric',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Logged,Approved,Rejected,Onhold]',
            ],
            'employment_status' => [
                'label' => 'Employment Status',
                'rules' => 'permit_empty|in_list[Active,Unhired,Terminated]',
            ],
        ];
    }

    /**
     * Generate work entries for all active employees within a date range
     *
     * @param string $startDate
     * @param string $endDate
     * @return bool
     */
    public function generateWorkEntries(string $startDate, string $endDate): bool
    {
        $employeesModel = new EmployeesModel();
        $workSettingsModel = new CompanyWorkSettingsModel();
        
        $employees = $employeesModel->findAll();
        
        $workSettings = $workSettingsModel->getWorkSettings();
        $workingDays = $workSettingsModel->getWorkingDaysArray();
        
        if (!$workSettings) {
            return false;
        }

        try {
            $start = new \DateTime($startDate);
            $endInclusive = new \DateTime($endDate);
        } catch (\Throwable $e) {
            return false;
        }

        $currentMonthYear = (new \DateTime('now'))->format('Y-m');
        if ($start->format('Y-m') !== $currentMonthYear || $endInclusive->format('Y-m') !== $currentMonthYear) {
            return false;
        }

        $interval = new \DateInterval('P1D');

        foreach ($employees as $employee) {
            $employeeStart = clone $start;
            $employeeEndInclusive = clone $endInclusive;

            $hireDateObj = null;
            $terminatedDateObj = null;

            $hireDate = trim((string) ($employee->hire_date ?? ''));
            if (in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                $hireDate = '';
            }
            if ($hireDate !== '') {
                try {
                    $hireDateObj = new \DateTime($hireDate);
                } catch (\Throwable $e) {
                    $hireDate = '';
                    $hireDateObj = null;
                }
            }

            $terminatedDate = trim((string) ($employee->terminated_date ?? ''));
            if (in_array($terminatedDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                $terminatedDate = '';
            }
            if ($terminatedDate !== '') {
                try {
                    $terminatedDateObj = new \DateTime($terminatedDate);
                    if ($hireDateObj instanceof \DateTime && $terminatedDateObj < $hireDateObj) {
                        $terminatedDate = '';
                        $terminatedDateObj = null;
                    }
                } catch (\Throwable $e) {
                    $terminatedDate = '';
                    $terminatedDateObj = null;
                }
            }

            if ($terminatedDateObj instanceof \DateTime) {
                if ($terminatedDateObj->format('Y-m') !== $currentMonthYear) {
                    continue;
                }
            } elseif (strtolower(trim((string) ($employee->employment_status ?? ''))) === 'terminated') {
                continue;
            }

            $employeeEndExclusive = clone $employeeEndInclusive;
            $employeeEndExclusive->modify('+1 day');

            $period = new \DatePeriod($employeeStart, $interval, $employeeEndExclusive);

            foreach ($period as $date) {
                $dateString = $date->format('Y-m-d');
                $dayOfWeek = $date->format('D');

                $employmentStatus = 'Active';
                if ($hireDateObj instanceof \DateTime && $date < $hireDateObj) {
                    $employmentStatus = 'Unhired';
                } elseif ($terminatedDateObj instanceof \DateTime && $date > $terminatedDateObj) {
                    $employmentStatus = 'Terminated';
                }
                
                $existing = $this->where([
                    'employee_id' => $employee->id,
                    'date' => $dateString
                ])->first();
                
                if ($existing) {
                    $existingEmploymentStatus = trim((string) ($existing->employment_status ?? ''));
                    if ($existingEmploymentStatus === '') {
                        $existingEmploymentStatus = 'Active';
                    }
                    if ($existingEmploymentStatus !== $employmentStatus) {
                        $this->where('id', $existing->id)
                            ->set(['employment_status' => $employmentStatus])
                            ->update();
                    }
                    continue; 
                }

                $isWorkingDay = in_array($dayOfWeek, $workingDays);
                $isWeekend = !$isWorkingDay;
                $isHoliday = false; 
                
                  // Get work times for this specific day (considers half-day settings)
                  $dayWorkTimes = $workSettingsModel->getWorkTimesForDay($dayOfWeek);
                  $expectedHours = $isWorkingDay ? $workSettingsModel->getWorkDurationMinutes($dayOfWeek) / 60 : 0;
                
                  $defaultClockIn = null;
                  $defaultClockOut = null;
                  $actualWorkHours = 0;
                  
                  if ($isWorkingDay) {
                      // Use day-specific work times (handles half-days)
                      $defaultClockIn = $dayWorkTimes['start_time'];
                      $defaultClockOut = $dayWorkTimes['end_time'];
                      
                      $actualWorkHours = $expectedHours;
                  }

                  if ($employmentStatus !== 'Active') {
                      $defaultClockIn = null;
                      $defaultClockOut = null;
                      $expectedHours = 0;
                      $actualWorkHours = 0;
                      $isWorkingDay = false;
                      $isWeekend = false;
                  }
                  
                  $workEntry = [
                      'hash_id' => $this->generateUniqueHashId(),
                      'employee_id' => $employee->id,
                      'date' => $dateString,
                      'timetable' => $isWorkingDay ? 'OfficeH' : 'OFF',
                      'on_duty' => $isWorkingDay ? $workSettings->work_start_time : null,
                      'off_duty' => $isWorkingDay ? $workSettings->work_end_time : null,
                      'clock_in' => $defaultClockIn,  
                      'clock_out' => $defaultClockOut,
                      'normal' => $expectedHours,
                      'real_time' => $actualWorkHours,
                      'late_minutes' => 0,
                      'early_minutes' => 0, 
                      'absent' => false,
                      'work_time' => $actualWorkHours, 
                      'exception' => null,
                      'overtime_time' => 0, 
                      'normal_days_overtime' => 0,
                      'weekend_overtime' => 0,
                      'holiday_overtime' => 0, 
                      'night_overtime' => 0,
                      'is_weekend' => $isWeekend,
                      'is_holiday' => $isHoliday,
                      'normal_days' => $isWorkingDay ? 1 : 0,
                      'calculated_hours' => $actualWorkHours, 
                      'calculated_overtime_hours' => 0,
                      'status' => 'Logged',
                      'employment_status' => $employmentStatus,
                      'approved_by' => null,
                      'approved_at' => null
                  ];
                $this->insert($workEntry);
            }
        }
        
        return true;
    }

    /**
     * Get work entries for a specific month and year with employee and department info
     * used for the Work Entries calendar.
     *
     * @param int $year
     * @param int $month
     * @return array
     */
    public function getCalendarEntriesByMonth(int $year, int $month, ?int $departmentId = null): array
    {
        $this->resetQuery();

        $builder = $this
            ->select('work_entries.*, u.first_name, u.last_name as father_name,
                      employees.employee_code, employees.employee_number, employees.department_id,
                      departments.title as department_name')
            ->join('employees', 'employees.id = work_entries.employee_id', 'left')
            ->join('users u', 'u.id = employees.user_id', 'left')
            ->join('departments', 'departments.id = employees.department_id', 'left')
            ->where('YEAR(work_entries.date)', $year)
            ->where('MONTH(work_entries.date)', $month);

        if ($departmentId !== null) {
            $builder->where('employees.department_id', $departmentId);
        }

        return $builder
            ->orderBy('u.first_name, work_entries.date')
            ->findAll();
    }

    /**
     * Get work entries statistics
     *
     * @return array
     */
    public function getWorkEntriesStats(int $year, int $month, ?int $departmentId = null): array
    {
        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        $countDistinctEmployees = function (callable $configure) use ($startDate, $endDate, $departmentId): int {
            $builder = $this->db->table($this->table)
                ->select('COUNT(DISTINCT employee_id) AS cnt', false)
                ->where('date >=', $startDate)
                ->where('date <=', $endDate);

            if ($departmentId !== null) {
                $builder->join('employees', 'employees.id = work_entries.employee_id', 'left')
                    ->where('employees.department_id', $departmentId);
            }

            $configure($builder);

            return (int) ($builder->get()->getRow('cnt') ?? 0);
        };

        return [
            'employees_with_entries'   => $countDistinctEmployees(static function ($b) {
            }),
            'employees_approved'       => $countDistinctEmployees(static function ($b) {
                $b->where('status', 'Approved');
            }),
            'employees_with_overtime'  => $countDistinctEmployees(static function ($b) {
                $b->groupStart()
                    ->where('overtime_time >', 0)
                    ->orWhere('calculated_overtime_hours >', 0)
                    ->orWhere('normal_days_overtime >', 0)
                    ->orWhere('night_overtime >', 0)
                    ->orWhere('weekend_overtime >', 0)
                    ->orWhere('holiday_overtime >', 0)
                ->groupEnd();
            }),
            'employees_absent'         => $countDistinctEmployees(static function ($b) {
                $b->where('absent', 1);
            }),
            'employees_onhold'         => $countDistinctEmployees(static function ($b) {
                $b->where('status', 'Onhold');
            }),
        ];
    }

    /**
     * Get all pending (Logged) work entries for a specific year/month,
     * optionally filtered by department.
     *
     * @param int      $year
     * @param int      $month
     * @param int|null $departmentId
     *
     * @return array|WorkEntry[]
     */
    public function getPendingEntriesForMonth(int $year, int $month, ?int $departmentId = null)
    {
        $this->resetQuery();

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        $builder = $this->where('date >=', $startDate)
            ->where('date <=', $endDate)
            ->where('status', 'Logged');

        if ($departmentId !== null) {
            $rows = $this->db->table('employees')
                ->select('id')
                ->where('department_id', $departmentId)
                ->get()
                ->getResultArray();

            $employeeIds = array_map(static fn ($r) => (int) $r['id'], $rows);

            if (empty($employeeIds)) {
                return [];
            }

            $builder->whereIn('employee_id', $employeeIds);
        }

        return $builder->findAll();
    }

    /**
     * Find a single work entry by its hash ID.
     *
     * @param string $hashId
     * @return WorkEntry|null
     */
    public function findByHashId(string $hashId): ?WorkEntry
    {
        return $this->where('hash_id', $hashId)->first();
    }

    public function findByEmployeeIdAndDate(int $employeeId, string $date): ?WorkEntry
    {
        return $this->where([
                'employee_id' => $employeeId,
                'date' => $date,
            ])->first();
    }

    /**
     * Get work entries by employee and date range
     *
     * @param int $employeeId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getEmployeeWorkEntries(int $employeeId, string $startDate, string $endDate): array
    {
        return $this->where('employee_id', $employeeId)
                    ->where('date >=', $startDate)
                    ->where('date <=', $endDate)
                    ->orderBy('date')
                    ->findAll();
    }

    /**
     * Update work entry status
     *
     * @param string $hashId
     * @param string $status
     * @param int $approvedBy
     * @return bool
     */
    public function updateStatus(string $hashId, string $status, ?int $approvedBy = null): bool
    {
        $data = [
            'status' => $status,
            'approved_by' => $approvedBy,
            'approved_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null
        ];

        $updated = $this->where('hash_id', $hashId)->set($data)->update();
        if ($updated === false) {
            return false;
        }

        return $this->db->affectedRows() > 0;
    }

    public function updateStatusById(int $id, string $status, ?int $approvedBy = null): bool
    {
        $data = [
            'status'      => $status,
            'approved_by' => $approvedBy,
            'approved_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null,
        ];

        $updated = $this->update($id, $data);
        if ($updated === false) {
            return false;
        }

        return $this->db->affectedRows() > 0;
    }

    public function bulkUpdateEmployeeStatusByDateRange(int $employeeId, string $startDate, string $endDate, string $status, ?int $approvedBy = null): int
    {
        $data = [
            'status'      => $status,
            'approved_by' => $status === 'Approved' ? $approvedBy : null,
            'approved_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null,
        ];

        $this->db->table($this->table)
            ->where('employee_id', $employeeId)
            ->where('date >=', $startDate)
            ->where('date <=', $endDate)
            ->set($data)
            ->update();

        return $this->db->affectedRows();
    }

    /**
     * Generate a unique hash ID for work entries
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        do {
            $randomBytes = random_bytes(9);
            $hashId = bin2hex($randomBytes);
        } while ($this->where('hash_id', $hashId)->first());
        
        return $hashId;
    }
}
