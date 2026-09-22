<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\WorkEntry;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Payroll\Models\WorkEntryBatchesModel;
use App\Modules\Payroll\Models\WorkEntryGenerationLogsModel;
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
        'work_entry_batch_id',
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
            'work_entry_batch_id' => [
                'label' => 'Work Entry Batch',
                'rules' => 'permit_empty|numeric',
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

    public function hasAnyEntriesInRange(string $startDate, string $endDate, ?int $departmentId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->select('work_entries.id');

        $builder->where('work_entries.date >=', $startDate)
            ->where('work_entries.date <=', $endDate);

        if ($departmentId !== null) {
            $builder->join('employees', 'employees.id = work_entries.employee_id', 'inner')
                ->where('employees.department_id', $departmentId);
        }

        return ((int) $builder->countAllResults()) > 0;
    }

    public function getExistingDatesInRange(string $startDate, string $endDate, ?int $departmentId = null): array
    {
        $builder = $this->db->table($this->table)
            ->select('work_entries.date')
            ->distinct();

        $builder->where('work_entries.date >=', $startDate)
            ->where('work_entries.date <=', $endDate);

        if ($departmentId !== null) {
            $builder->join('employees', 'employees.id = work_entries.employee_id', 'inner')
                ->where('employees.department_id', $departmentId);
        }

        $rows = $builder->get()->getResultArray();
        $dates = [];
        foreach ($rows as $row) {
            if (! empty($row['date'])) {
                $dates[] = (string) $row['date'];
            }
        }

        sort($dates);
        return $dates;
    }

    /**
     * Generate work entries for all active employees within a date range
     *
     * @param string $startDate
     * @param string $endDate
     * @param int|null $departmentId
     * @param int|null $generatedBy
     * @return bool
     */
    public function generateWorkEntries(string $startDate, string $endDate, ?int $departmentId = null, ?int $generatedBy = null): bool
    {
        $employeesModel = new EmployeesModel();
        $workSettingsModel = new CompanyWorkSettingsModel();
        $generationLogsModel = new WorkEntryGenerationLogsModel();
        
        if ($departmentId !== null) {
            $employees = $employeesModel->withDeleted()->where('department_id', $departmentId)->findAll();
        } else {
            $employees = $employeesModel->withDeleted()->findAll();
        }
        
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

        $batchData = [
            'hash_id'       => $this->generateUniqueBatchHashId(),
            'start_date'    => $start->format('Y-m-d'),
            'end_date'      => $endInclusive->format('Y-m-d'),
            'department_id' => $departmentId,
            'generated_by'  => $generatedBy,
            'generated_at'  => date('Y-m-d H:i:s'),
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $this->db->table('work_entry_batches')->insert($batchData);
        $workEntryBatchId = (int) $this->db->insertID();
        if ($workEntryBatchId <= 0) {
            return false;
        }

        $interval = new \DateInterval('P1D');

        foreach ($employees as $employee) {
            $hasCriticalIssue = false;
            
            // Determine if employee should be logged based on employment status and termination date
            $shouldLog = false;
            $employmentStatus = strtolower(trim((string) ($employee->employment_status ?? '')));
            if (in_array($employmentStatus, ['active', 'probation'], true)) {
                $shouldLog = true;
            } elseif ($employmentStatus === 'terminated' && !empty($employee->terminated_date)) {
                // For terminated employees, only log if termination date is within or after the range start
                $terminatedDate = trim((string) $employee->terminated_date);
                if (!in_array($terminatedDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                    try {
                        $terminatedDateObj = new \DateTime($terminatedDate);
                        $rangeStart = clone $start;
                        $rangeStart->setTime(0, 0, 0);
                        $terminatedAt = clone $terminatedDateObj;
                        $terminatedAt->setTime(0, 0, 0);
                        if ($terminatedAt >= $rangeStart) {
                            $shouldLog = true;
                        }
                    } catch (\Throwable $e) {
                        // Invalid date, don't log
                    }
                }
            }
            
            if (!empty($employee->deleted_at)) {
                if ($shouldLog) {
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Employee is soft-deleted')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Employee is soft-deleted',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
            }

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

            if ($hireDate === '' || $hireDateObj === null) {
                if ($shouldLog) {
                    // Check if there's an existing pending log for this specific reason
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Hire date is missing')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Hire date is missing',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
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
                // Terminated employees can still have work entries generated within the selected range,
                // as long as their termination date is not before the selected start date.
                $rangeStart = clone $start;
                $rangeStart->setTime(0, 0, 0);

                $terminatedAt = clone $terminatedDateObj;
                $terminatedAt->setTime(0, 0, 0);

                if ($terminatedAt < $rangeStart) {
                    if ($shouldLog) {
                        // Check if there's an existing pending log for this specific reason
                        $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                         ->where('employee_id', $employee->id)
                                                         ->where('reason', 'Terminated before selected date range')
                                                         ->where('status', 'pending')
                                                         ->first();
                        
                        // Only insert if there's no existing pending log with this reason
                        if (!$existingLog) {
                            $generationLogsModel->insert([
                                'work_entry_batch_id' => $workEntryBatchId,
                                'employee_id'         => $employee->id,
                                'reason'              => 'Terminated before selected date range',
                                'status'              => 'pending'
                            ]);
                        }
                    }
                    $hasCriticalIssue = true;
                }
            } elseif (strtolower(trim((string) ($employee->employment_status ?? ''))) === 'terminated') {
                $hasCriticalIssue = true;
            }

            $basicSalary = $this->getEmployeeBasicSalary((int) $employee->id, $employee);
            if ($basicSalary <= 0) {
                if ($shouldLog) {
                    // Check if there's an existing pending log for this specific reason
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Basic salary is missing or zero')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Basic salary is missing or zero',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
            }

            // Skip generation if there are critical issues
            if ($hasCriticalIssue) {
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
                    $updateData = [
                        'work_entry_batch_id' => $workEntryBatchId,
                    ];

                    if ($existingEmploymentStatus !== $employmentStatus) {
                        $updateData['employment_status'] = $employmentStatus;
                    }

                    $this->where('id', $existing->id)
                        ->set($updateData)
                        ->update();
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
                      'work_entry_batch_id' => $workEntryBatchId,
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
        
        $this->updateLogStatusesAfterGeneration($workEntryBatchId, $generationLogsModel, $start, $endInclusive);
        
        return true;
    }

    public function generateMissingWorkEntriesForBatch(int $workEntryBatchId, ?int $departmentId = null, ?int $generatedBy = null, ?int $targetEmployeeId = null): bool
    {
        $employeesModel = new EmployeesModel();
        $workSettingsModel = new CompanyWorkSettingsModel();
        $generationLogsModel = new WorkEntryGenerationLogsModel();

        $batch = $this->db->table('work_entry_batches')
            ->select('id, start_date, end_date, department_id')
            ->where('id', $workEntryBatchId)
            ->get()
            ->getRowObject();

        if (! $batch) {
            return false;
        }

        if ($departmentId !== null && (int) ($batch->department_id ?? 0) !== $departmentId) {
            return false;
        }

        $workSettings = $workSettingsModel->getWorkSettings();
        $workingDays = $workSettingsModel->getWorkingDaysArray();

        if (! $workSettings) {
            return false;
        }

        $batchStartRaw = (string) ($batch->start_date ?? '');
        $batchEndRaw = (string) ($batch->end_date ?? '');
        if ($batchStartRaw === '' || $batchEndRaw === '') {
            return false;
        }

        try {
            $start = new \DateTime($batchStartRaw);
            $endInclusive = new \DateTime($batchEndRaw);
        } catch (\Throwable $e) {
            return false;
        }

        $query = $employeesModel->withDeleted();
        if ($departmentId !== null) {
            $query = $query->where('department_id', $departmentId);
        }
        if ($targetEmployeeId !== null) {
            $query = $query->where('id', $targetEmployeeId);
        }
        $employees = $query->findAll();
        $interval = new \DateInterval('P1D');

        foreach ($employees as $employee) {
            $hasCriticalIssue = false;
            
            // Determine if employee should be logged based on employment status and termination date
            $shouldLog = false;
            $employmentStatus = strtolower(trim((string) ($employee->employment_status ?? '')));
            if (in_array($employmentStatus, ['active', 'probation'], true)) {
                $shouldLog = true;
            } elseif ($employmentStatus === 'terminated' && !empty($employee->terminated_date)) {
                // For terminated employees, only log if termination date is within or after the range start
                $terminatedDateTrim = trim((string) $employee->terminated_date);
                if (!in_array($terminatedDateTrim, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                    try {
                        $terminatedDateCheck = new \DateTime($terminatedDateTrim);
                        $rangeStartCheck = clone $start;
                        $rangeStartCheck->setTime(0, 0, 0);
                        $terminatedAtCheck = clone $terminatedDateCheck;
                        $terminatedAtCheck->setTime(0, 0, 0);
                        // Log if termination date is within or after the range start
                        if ($terminatedAtCheck >= $rangeStartCheck) {
                            $shouldLog = true;
                        }
                    } catch (\Throwable $e) {
                        // Invalid date, don't log
                    }
                }
            }
            
            // Check soft-deleted
            if (!empty($employee->deleted_at)) {
                $this->db->table($this->table)
                    ->where('employee_id', $employee->id)
                    ->where('work_entry_batch_id', $workEntryBatchId)
                    ->delete();
                    
                if ($shouldLog) {
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Employee is soft-deleted')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Employee is soft-deleted',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
            }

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
                    $hireDateObj = null;
                    $hireDate = '';
                }
            }

            if ($hireDate === '' || $hireDateObj === null) {
                $this->db->table($this->table)
                    ->where('employee_id', $employee->id)
                    ->where('work_entry_batch_id', $workEntryBatchId)
                    ->delete();
                
                if ($shouldLog) {
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Hire date is missing')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Hire date is missing',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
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
                // Terminated employees can still have work entries generated within the selected range,
                // as long as their termination date is not before the selected start date.
                $rangeStartCheck = clone $start;
                $rangeStartCheck->setTime(0, 0, 0);

                $terminatedAtCheck = clone $terminatedDateObj;
                $terminatedAtCheck->setTime(0, 0, 0);

                if ($terminatedAtCheck < $rangeStartCheck) {
                    // Deleting any existing entries for this batch just in case
                    $this->db->table($this->table)
                        ->where('employee_id', $employee->id)
                        ->where('work_entry_batch_id', $workEntryBatchId)
                        ->delete();
                    
                    if ($shouldLog) {
                        // Check if there's an existing pending log for this specific reason
                        $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                         ->where('employee_id', $employee->id)
                                                         ->where('reason', 'Terminated before selected date range')
                                                         ->where('status', 'pending')
                                                         ->first();
                        
                        // Only insert if there's no existing pending log with this reason
                        if (!$existingLog) {
                            $generationLogsModel->insert([
                                'work_entry_batch_id' => $workEntryBatchId,
                                'employee_id'         => $employee->id,
                                'reason'              => 'Terminated before selected date range',
                                'status'              => 'pending'
                            ]);
                        }
                    }
                    $hasCriticalIssue = true;
                }
            } elseif (strtolower(trim((string) ($employee->employment_status ?? ''))) === 'terminated') {
                // If status is terminated but no date, assume they shouldn't have entries in this batch
                $this->db->table($this->table)
                    ->where('employee_id', $employee->id)
                    ->where('work_entry_batch_id', $workEntryBatchId)
                    ->delete();
                $hasCriticalIssue = true;
            }

            $basicSalary = $this->getEmployeeBasicSalary((int) $employee->id, $employee);
            if ($basicSalary <= 0) {
                $this->db->table($this->table)
                    ->where('employee_id', $employee->id)
                    ->where('work_entry_batch_id', $workEntryBatchId)
                    ->delete();
                    
                if ($shouldLog) {
                    // Check if there's an existing pending log for this specific reason
                    $existingLog = $generationLogsModel->where('work_entry_batch_id', $workEntryBatchId)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Basic salary is missing or zero')
                                                     ->where('status', 'pending')
                                                     ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $generationLogsModel->insert([
                            'work_entry_batch_id' => $workEntryBatchId,
                            'employee_id'         => $employee->id,
                            'reason'              => 'Basic salary is missing or zero',
                            'status'              => 'pending'
                        ]);
                    }
                }
                $hasCriticalIssue = true;
            }

            // Skip generation if there are critical issues
            if ($hasCriticalIssue) {
                continue;
            }

            $employeeStart = clone $start;
            $employeeEndInclusive = clone $endInclusive;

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
                    'date' => $dateString,
                ])->first();

                if ($existing) {
                    // Update batch ID if it was part of another batch or missing one
                    // and update employment status if it changed
                    $existingStatus = trim((string) ($existing->employment_status ?? 'Active'));
                    if ($existingStatus === '') $existingStatus = 'Active';

                    $updateData = [];
                    if ((int) ($existing->work_entry_batch_id ?? 0) !== $workEntryBatchId) {
                        $updateData['work_entry_batch_id'] = $workEntryBatchId;
                    }
                    if ($existingStatus !== $employmentStatus) {
                        $updateData['employment_status'] = $employmentStatus;
                    }

                    if (! empty($updateData)) {
                        $this->update($existing->id, $updateData);
                    }
                    continue;
                }

                $isWorkingDay = in_array($dayOfWeek, $workingDays);
                $isWeekend = ! $isWorkingDay;
                $isHoliday = false;

                $dayWorkTimes = $workSettingsModel->getWorkTimesForDay($dayOfWeek);
                $expectedHours = $isWorkingDay ? $workSettingsModel->getWorkDurationMinutes($dayOfWeek) / 60 : 0;

                $defaultClockIn = null;
                $defaultClockOut = null;
                $actualWorkHours = 0;

                if ($isWorkingDay) {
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
                    'work_entry_batch_id' => $workEntryBatchId,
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
                    'approved_at' => null,
                ];

                $this->insert($workEntry);
            }
        }

        if ($generatedBy !== null) {
            $this->db->table('work_entry_batches')
                ->where('id', $workEntryBatchId)
                ->update([
                    'generated_by' => $generatedBy,
                    'generated_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
        }

        $this->updateLogStatusesAfterGeneration($workEntryBatchId, $generationLogsModel, $start, $endInclusive);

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
                      departments.title as department_name,
                      web.start_date as batch_start_date, web.end_date as batch_end_date')
            ->join('employees', 'employees.id = work_entries.employee_id', 'left')
            ->join('users u', 'u.id = employees.user_id', 'left')
            ->join('departments', 'departments.id = employees.department_id', 'left')
            ->join('work_entry_batches web', 'web.id = work_entries.work_entry_batch_id', 'left')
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

        $batchesModel = model(\App\Modules\Payroll\Models\WorkEntryBatchesModel::class);
        $overlappingBatches = $batchesModel->getOverlappingBatches($startDate, $endDate, $departmentId);
        $batchIds = array_column($overlappingBatches, 'id');
        
        $skippedCount = 0;
        if (!empty($batchIds)) {
            $skippedCount = $this->db->table('work_entry_generation_logs')
                ->whereIn('work_entry_batch_id', $batchIds)
                ->where('status', 'pending')
                ->countAllResults();
        }

        return [
            'employees_with_entries'   => $countDistinctEmployees(static function ($b) {
            }),
            'employees_approved'       => $countDistinctEmployees(static function ($b) {
                $b->where('status', 'Approved');
            }),
             'employees_approved_or_onhold' => $countDistinctEmployees(static function ($b) {
                $b->groupStart()
                  ->where('status', 'Approved')
                  ->orWhere('status', 'Onhold')
                  ->groupEnd();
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
            'skipped_count'            => $skippedCount,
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

    public function getApprovedEntriesForBatch(int $batchId, ?int $departmentId = null): array
    {
        $this->resetQuery();

        $builder = $this->where('work_entry_batch_id', $batchId)
            ->where('status', 'Approved');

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

    public function batchHasPendingEntries(int $batchId, ?int $departmentId = null): bool
    {
        $this->resetQuery();

        $builder = $this->where('work_entry_batch_id', $batchId)
            ->where('status', 'Logged');

        if ($departmentId !== null) {
            $rows = $this->db->table('employees')
                ->select('id')
                ->where('department_id', $departmentId)
                ->get()
                ->getResultArray();

            $employeeIds = array_map(static fn ($r) => (int) $r['id'], $rows);

            if (empty($employeeIds)) {
                return false;
            }

            $builder->whereIn('employee_id', $employeeIds);
        }

        return (int) $builder->countAllResults() > 0;
    }

    public function batchHasApprovedEntries(int $batchId, ?int $departmentId = null): bool
    {
        $this->resetQuery();

        $builder = $this->where('work_entry_batch_id', $batchId)
            ->where('status', 'Approved');

        if ($departmentId !== null) {
            $rows = $this->db->table('employees')
                ->select('id')
                ->where('department_id', $departmentId)
                ->get()
                ->getResultArray();

            $employeeIds = array_map(static fn ($r) => (int) $r['id'], $rows);

            if (empty($employeeIds)) {
                return false;
            }

            $builder->whereIn('employee_id', $employeeIds);
        }

        return (int) $builder->countAllResults() > 0;
    }

    public function getPendingEntriesForBatch(int $batchId, ?int $departmentId = null): array
    {
        $this->resetQuery();

        $builder = $this->where('work_entry_batch_id', $batchId)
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

    private function generateUniqueBatchHashId(): string
    {
        do {
            $randomBytes = random_bytes(9);
            $hashId = bin2hex($randomBytes);

            $builder = $this->db->table('work_entry_batches');
            $exists = (int) $builder->where('hash_id', $hashId)->countAllResults();
        } while ($exists > 0);

        return $hashId;
    }

    /**
     * Count approved work entries in a date range, optionally filtered by batch or branch.
     *
     * @param string $startDate
     * @param string $endDate
     * @param int|null $batchId
     * @param int|null $branchId
     * @return int
     */
    public function countApprovedEntries(string $startDate, string $endDate, ?int $batchId = null, ?int $branchId = null): int
    {
        $builder = $this->db->table($this->table)
            ->select('work_entries.id');

        $builder->where('work_entries.date >=', $startDate)
            ->where('work_entries.date <=', $endDate)
            ->where('work_entries.status', 'Approved');

        if ($batchId !== null && $batchId > 0) {
            $builder->where('work_entries.work_entry_batch_id', $batchId);
        }

        if ($branchId !== null && $branchId > 0) {
            $builder->join('employees', 'employees.id = work_entries.employee_id', 'inner')
                ->where('employees.branch_id', $branchId);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Count unapproved (not Approved and not Onhold) work entries for a batch
     */
    public function countUnapprovedEntries(int $batchId): int
    {
        return (int) $this->where('work_entry_batch_id', $batchId)
                        ->whereNotIn('status', ['Approved', 'Onhold'])
                        ->countAllResults();
    }

    /**
     * Update log statuses after generation - mark as solved if the specific issue was resolved
     */
    private function updateLogStatusesAfterGeneration(int $workEntryBatchId, WorkEntryGenerationLogsModel $logsModel, \DateTime $rangeStart, \DateTime $rangeEnd): void
    {
        $pendingLogs = $logsModel->where('work_entry_batch_id', $workEntryBatchId)
                                ->where('status', 'pending')
                                ->findAll();

        if (empty($pendingLogs)) {
            return;
        }

        $generatedEmployeeIds = $this->select('employee_id')
            ->where('work_entry_batch_id', $workEntryBatchId)
            ->distinct()
            ->findColumn('employee_id');

        $generatedEmployeeIds = $generatedEmployeeIds ?? [];

        $employeeModel = new EmployeesModel();

        foreach ($pendingLogs as $log) {
            $employee = $employeeModel->withDeleted()->find($log->employee_id);
            if (!$employee) {
                continue;
            }

            $shouldMarkSolved = false;

            switch ($log->reason) {
                case 'Employee is soft-deleted':
                    $shouldMarkSolved = empty($employee->deleted_at);
                    break;

                case 'Hire date is missing':
                    // Mark as solved if hire date is now present
                    $hireDate = trim((string) ($employee->hire_date ?? ''));
                    if (in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                        $hireDate = '';
                    }
                    $shouldMarkSolved = !empty($hireDate);
                    break;

                case 'Terminated before selected date range':
                    // Check if termination date is now within or after the range, or if it's after the range end (not relevant)
                    $terminatedDate = trim((string) ($employee->terminated_date ?? ''));
                    if (in_array($terminatedDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                        $terminatedDate = '';
                    }
                    
                    if ($terminatedDate !== '') {
                        try {
                            $terminatedDateObj = new \DateTime($terminatedDate);
                            $rangeStartCheck = clone $rangeStart;
                            $rangeStartCheck->setTime(0, 0, 0);
                            $rangeEndCheck = clone $rangeEnd;
                            $rangeEndCheck->setTime(0, 0, 0);
                            $terminatedAt = clone $terminatedDateObj;
                            $terminatedAt->setTime(0, 0, 0);
                            
                            // Mark as solved if termination date is now within/after range start OR after range end (not relevant)
                            if ($terminatedAt >= $rangeStartCheck) {
                                $shouldMarkSolved = true;
                            }
                        } catch (\Throwable $e) {
                            // Invalid date, don't mark as solved
                        }
                    }
                    // Also mark as solved if work entries were generated
                    if (!$shouldMarkSolved) {
                        $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
                    }
                    break;

                case 'Hire date is after selected date range':
                    // Check if hire date is now within or before the range end
                    $hireDateCheck = trim((string) ($employee->hire_date ?? ''));
                    if (in_array($hireDateCheck, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                        $hireDateCheck = '';
                    }
                    
                    if ($hireDateCheck !== '') {
                        try {
                            $hireDateObj = new \DateTime($hireDateCheck);
                            $rangeEndCheck = clone $rangeEnd;
                            $rangeEndCheck->setTime(0, 0, 0);
                            $hireDateAt = clone $hireDateObj;
                            $hireDateAt->setTime(0, 0, 0);
                            
                            // Mark as solved if hire date is now within or before range end
                            if ($hireDateAt <= $rangeEndCheck) {
                                $shouldMarkSolved = true;
                            }
                        } catch (\Throwable $e) {
                            // Invalid date, don't mark as solved
                        }
                    }
                    // Also mark as solved if work entries were generated
                    if (!$shouldMarkSolved) {
                        $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
                    }
                    break;

                case 'Basic salary is missing or zero':
                    $shouldMarkSolved = $this->getEmployeeBasicSalary((int) $employee->id, $employee) > 0;
                    break;

                default:
                    $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
            }

            if ($shouldMarkSolved) {
                $logsModel->update($log->id, ['status' => 'solved']);
            }
        }
    }

    /**
     * Resolve employee's basic salary strictly from employee_positions (and level salary).
     *
     * @param int $employeeId
     * @param object|array|null $employee
     * @return float
     */
    public function getEmployeeBasicSalary(int $employeeId, $employee = null): float
    {
        if ($employeeId <= 0) {
            return 0.0;
        }

        $db = \Config\Database::connect();

        // 1. Check current/active position assignment
        $assignment = $db->table('employee_positions ep')
            ->select('ep.salary, levels.salary as level_salary')
            ->join('levels', 'levels.id = ep.level_id', 'left')
            ->where('ep.employee_id', $employeeId)
            ->groupStart()
                ->where('ep.end_date', null)
                ->orWhere('ep.end_date', '0000-00-00')
                ->orWhere('ep.end_date >=', date('Y-m-d'))
            ->groupEnd()
            ->orderBy('ep.id', 'DESC')
            ->get()
            ->getRow();

        // 2. Fallback to latest position assignment regardless of end_date
        if (! $assignment) {
            $assignment = $db->table('employee_positions ep')
                ->select('ep.salary, levels.salary as level_salary')
                ->join('levels', 'levels.id = ep.level_id', 'left')
                ->where('ep.employee_id', $employeeId)
                ->orderBy('ep.id', 'DESC')
                ->get()
                ->getRow();
        }

        if ($assignment) {
            $salary = (float) ($assignment->salary ?? 0);
            if ($salary <= 0 && ! empty($assignment->level_salary)) {
                $salary = (float) $assignment->level_salary;
            }
            if ($salary > 0) {
                return $salary;
            }
        }

        return 0.0;
    }
}
