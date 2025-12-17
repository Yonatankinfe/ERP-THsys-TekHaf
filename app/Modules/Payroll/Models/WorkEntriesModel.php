<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\WorkEntry;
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
                'rules' => 'required|in_list[Logged,Approved,Rejected]',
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
        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $workSettingsModel = model('App\Modules\Company\Models\CompanyWorkSettingsModel');
        
        $employees = $employeesModel->findAll();
        
        $workSettings = $workSettingsModel->getWorkSettings();
        $workingDays = $workSettingsModel->getWorkingDaysArray();
        
        if (!$workSettings) {
            return false;
        }

        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $end->modify('+1 day'); 
        
        $interval = new \DateInterval('P1D');
        $period = new \DatePeriod($start, $interval, $end);

        foreach ($employees as $employee) {
            foreach ($period as $date) {
                $dateString = $date->format('Y-m-d');
                $dayOfWeek = $date->format('D');
                
                $existing = $this->where([
                    'employee_id' => $employee->id,
                    'date' => $dateString
                ])->first();
                
                if ($existing) {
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
                      'approved_by' => null,
                      'approved_at' => null
                  ];
                $this->insert($workEntry);
            }
        }
        
        return true;
    }

    /**
     * Get work entries for a specific month and year
     *
     * @param int $year
     * @param int $month
     * @return array
     */
    public function getWorkEntriesByMonth(int $year, int $month): array
    {
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = date('Y-m-t', strtotime($startDate));
        
        return $this->select('work_entries.*, u.first_name, u.last_name')
                    ->join('employees e', 'e.id = work_entries.employee_id')
                    ->join('users u', 'u.id = e.user_id')
                    ->where('work_entries.date >=', $startDate)
                    ->where('work_entries.date <=', $endDate)
                    ->orderBy('u.first_name')
                    ->orderBy('work_entries.date')
                    ->findAll();
    }

    /**
     * Get work entries statistics
     *
     * @return array
     */
    public function getWorkEntriesStats(): array
    {
        $currentMonth = date('Y-m');
        
        return [
            'total_entries' => $this->countAll(),
            'current_month_entries' => $this->where('DATE_FORMAT(date, "%Y-%m")', $currentMonth)->countAllResults(),
            'pending_approvals' => $this->where('status', 'Logged')->countAllResults(),
            'approved_entries' => $this->where('status', 'Approved')->countAllResults()
        ];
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
    public function updateStatus(string $hashId, string $status, int $approvedBy = null): bool
    {
        $data = [
            'status' => $status,
            'approved_by' => $approvedBy,
            'approved_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null
        ];
        
        return $this->where('hash_id', $hashId)->set($data)->update();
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
