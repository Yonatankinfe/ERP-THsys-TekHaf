<?php

namespace App\Modules\Payroll\Services;

use App\Modules\Payroll\Entities\PayrollPeriod;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use App\Modules\Payroll\Models\WorkEntriesModel;
use App\Modules\Payroll\Models\IncomeTaxRulesModel;
use App\Modules\Payroll\Models\BenefitTypesModel;
use App\Modules\Payroll\Models\DeductionTypesModel;
use App\Modules\Payroll\Models\PensionRulesModel;
use App\Modules\Payroll\Models\ProvidentFundPlansModel;
use App\Modules\Payroll\Models\MedicalExcessModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Loans\Models\LoansModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Payroll\Models\EmployeeBenefitModel;
use App\Modules\Payroll\Models\EmployeeDeductionModel;

class PayrollGenerationService
{
    protected $payrollSheetsModel;
    protected $employeesModel;
    protected $employeeBenefitModel;
    protected $employeeDeductionModel;
    protected $workEntriesModel;
    protected $incomeTaxRulesModel;
    protected $benefitTypesModel;
    protected $deductionTypesModel;
    protected $pensionRulesModel;
    protected $providentFundPlansModel;
    protected $loansModel;
    protected $medicalExcessModel;
    protected $companyWorkSettingsModel;

    public function __construct()
    {
        $this->payrollSheetsModel           = new PayrollSheetsModel();
        $this->employeesModel               = new EmployeesModel();
        $this->employeeBenefitModel         = new EmployeeBenefitModel();
        $this->employeeDeductionModel       = new EmployeeDeductionModel();
        $this->workEntriesModel             = new WorkEntriesModel();
        $this->incomeTaxRulesModel          = new IncomeTaxRulesModel();
        $this->benefitTypesModel            = new BenefitTypesModel();
        $this->deductionTypesModel          = new DeductionTypesModel();
        $this->pensionRulesModel            = new PensionRulesModel();
        $this->providentFundPlansModel       = new ProvidentFundPlansModel();
        $this->loansModel                   = new LoansModel();
        $this->medicalExcessModel           = new MedicalExcessModel();
        $this->companyWorkSettingsModel     = new CompanyWorkSettingsModel();
    }

    /**
     * Generate payroll for all active employees in a period
     */
    public function generatePayrollForPeriod(PayrollPeriod $period, int $preparedBy, ?int $branchId = null, bool $skipExistingMessages = false): array
    {
        $results = [
            'success' => 0,
            'errors' => 0,
            'messages' => [],
            'blocked' => false,
        ];

        log_message(
            'critical',
            'PayrollGenerationService: start generatePayrollForPeriod period_id={periodId} {start}..{end} prepared_by={preparedBy} branch_id={branchId}',
            [
                'periodId'    => $period->id,
                'start'       => $period->start_date->format('Y-m-d'),
                'end'         => $period->end_date->format('Y-m-d'),
                'preparedBy'  => $preparedBy,
                'branchId'    => $branchId,
            ]
        );

        $db = \Config\Database::connect();

        $today = new \DateTimeImmutable('today');
        $periodStart = new \DateTimeImmutable($period->start_date->format('Y-m-d'));
        $periodEndInclusive = new \DateTimeImmutable($period->end_date->format('Y-m-d'));
        $isFuturePeriod = $periodStart > $today;

        $workEntriesBuilder = $db->table('work_entries')
            ->select('work_entries.id')
            ->where('work_entries.date >=', $period->start_date->format('Y-m-d'))
            ->where('work_entries.date <=', $period->end_date->format('Y-m-d'))
            ->where('work_entries.status', 'Approved');

        if ($branchId !== null && $branchId > 0) {
            $workEntriesBuilder
                ->join('employees', 'employees.id = work_entries.employee_id', 'inner')
                ->where('employees.branch_id', $branchId);
        }

        $approvedEntriesCount = (int) $workEntriesBuilder->countAllResults();

        log_message(
            'critical',
            'PayrollGenerationService: approvedEntriesCount={count} in range {start}..{end} branch_id={branchId}',
            [
                'count'    => $approvedEntriesCount,
                'start'    => $period->start_date->format('Y-m-d'),
                'end'      => $period->end_date->format('Y-m-d'),
                'branchId' => $branchId,
            ]
        );

        if ($isFuturePeriod) {
            $results['blocked'] = true;
            $results['messages'][] = 'This payroll period is in the future.';
            if ($approvedEntriesCount === 0) {
                $results['messages'][] = 'No approved work entry for this month, contact the HR.';
            }

            log_message(
                'critical',
                'PayrollGenerationService: blocked future period period_id={periodId} approvedEntriesCount={count}',
                [
                    'periodId' => $period->id,
                    'count'    => $approvedEntriesCount,
                ]
            );
            return $results;
        }

        if ($approvedEntriesCount === 0) {
            $results['blocked'] = true;
            $results['messages'][] = 'No approved work entry for this month, contact the HR.';

            log_message(
                'critical',
                'PayrollGenerationService: blocked no approved work entries period_id={periodId}',
                ['periodId' => $period->id]
            );
            return $results;
        }

        $builder = $db->table('employees')
            ->distinct()
            ->select('employees.*')
            ->join('work_entries', 'work_entries.employee_id = employees.id', 'inner')
            ->where('work_entries.date >=', $period->start_date->format('Y-m-d'))
            ->where('work_entries.date <=', $period->end_date->format('Y-m-d'));

        if ($branchId !== null && $branchId > 0) {
            $builder->where('employees.branch_id', $branchId);
        }

        $employeesData = $builder->get()->getResultArray();

        $employees = [];
        foreach ($employeesData as $employeeData) {
            $employees[] = new \App\Modules\Hr\Entities\Employee($employeeData);
        }

        if (empty($employees)) {
            $branchMsg = $branchId ? " in the selected branch" : "";
            $results['messages'][] = "No employees with work entries found{$branchMsg}";

            log_message(
                'critical',
                'PayrollGenerationService: no employees with work entries found period_id={periodId} branch_id={branchId}',
                [
                    'periodId'  => $period->id,
                    'branchId'  => $branchId,
                ]
            );
            return $results;
        }

        $logsModel = new \App\Modules\Payroll\Models\PayrollGenerationLogsModel();

        // Process each employee
        foreach ($employees as $employee) {
            $existingLog = null;
            $hasCriticalIssue = false;
            
            // Determine if employee should be logged based on employment status and termination date
            $shouldLog = false;
            $employmentStatus = strtolower(trim((string) ($employee->employment_status ?? '')));
            if (in_array($employmentStatus, ['active', 'probation'], true)) {
                $shouldLog = true;
            } elseif ($employmentStatus === 'terminated' && !empty($employee->terminated_date)) {
                // For terminated employees, only log if termination date is within or after the period start
                $terminatedDateTrim = trim((string) $employee->terminated_date);
                if (!in_array($terminatedDateTrim, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                    try {
                        $terminatedDateCheck = new \DateTime($terminatedDateTrim);
                        $periodStart = clone $period->start_date;
                        $periodStart->setTime(0, 0, 0);
                        $terminatedAtCheck = clone $terminatedDateCheck;
                        $terminatedAtCheck->setTime(0, 0, 0);
                        // Log if termination date is within or after the period start
                        if ($terminatedAtCheck >= $periodStart) {
                            $shouldLog = true;
                        }
                    } catch (\Throwable $e) {
                        // Invalid date, don't log
                    }
                }
            }
            
            try {
                // Check soft-deleted
                if (!empty($employee->deleted_at)) {
                    if ($shouldLog) {
                        $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                                 ->where('employee_id', $employee->id)
                                                 ->where('reason', 'Employee is soft-deleted')
                                                 ->where('status', 'pending')
                                                 ->first();
                        
                        if (!$existingLog) {
                            $logsModel->insert([
                                'payroll_period_id' => $period->id,
                                'employee_id'       => $employee->id,
                                'reason'            => 'Employee is soft-deleted',
                                'status'            => 'pending'
                            ]);
                        }
                    }
                    $hasCriticalIssue = true;
                }

                // Check hire date
                $hireDate = trim((string) ($employee->hire_date ?? ''));
                if (in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                    $hireDate = '';
                }
                
                $hireDateObj = null;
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
                        $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                                 ->where('employee_id', $employee->id)
                                                 ->where('reason', 'Hire date is missing')
                                                 ->where('status', 'pending')
                                                 ->first();
                        
                        if (!$existingLog) {
                            $logsModel->insert([
                                'payroll_period_id' => $period->id,
                                'employee_id'       => $employee->id,
                                'reason'            => 'Hire date is missing',
                                'status'            => 'pending'
                            ]);
                        }
                    }
                    $hasCriticalIssue = true;
                }

                // Check if hire date is after the period end date (employee not hired yet)
                if ($hireDateObj !== null) {
                    $periodEnd = clone $period->end_date;
                    $periodEnd->setTime(0, 0, 0);
                    $hireDateCheck = clone $hireDateObj;
                    $hireDateCheck->setTime(0, 0, 0);

                    if ($hireDateCheck > $periodEnd) {
                        if ($shouldLog) {
                            // Check if there's an existing pending log for this specific reason
                            $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                                     ->where('employee_id', $employee->id)
                                                     ->where('reason', 'Hire date is after period end date')
                                                     ->where('status', 'pending')
                                                     ->first();
                            
                            // Only insert if there's no existing pending log with this reason
                            if (!$existingLog) {
                                $logsModel->insert([
                                    'payroll_period_id' => $period->id,
                                    'employee_id'       => $employee->id,
                                    'reason'            => 'Hire date is after period end date',
                                    'status'            => 'pending'
                                ]);
                            }
                        }
                        $hasCriticalIssue = true;
                    }
                }

                $resolvedBasicSalary = $this->getEmployeeBasicSalary((int) $employee->id, $employee);
                if ($resolvedBasicSalary <= 0) {
                    if ($shouldLog) {
                        $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                                 ->where('employee_id', $employee->id)
                                                 ->where('reason', 'Basic salary is not set')
                                                 ->where('status', 'pending')
                                                 ->first();
                        
                        if (!$existingLog) {
                            $logsModel->insert([
                                'payroll_period_id' => $period->id,
                                'employee_id'       => $employee->id,
                                'reason'            => 'Basic salary is not set',
                                'status'            => 'pending'
                            ]);
                        }
                    }
                    $hasCriticalIssue = true;
                } else {
                    $employee->basic_salary = $resolvedBasicSalary;
                }

                if ($hasCriticalIssue) {
                    continue;
                }

                log_message(
                    'critical',
                    'PayrollGenerationService: employee loop employee_id={employeeId} employee_code={employeeCode}',
                    [
                        'employeeId'   => $employee->id,
                        'employeeCode' => $employee->employee_code,
                    ]
                );

                if ($this->payrollSheetsModel->existsForEmployeeInPeriod($employee->id, $period->id)) {
                    if (!$skipExistingMessages) {
                        $results['messages'][] = "Payroll already exists for employee {$employee->employee_code}";
                    }

                    log_message(
                        'critical',
                        'PayrollGenerationService: skip existsForEmployeeInPeriod employee_id={employeeId} period_id={periodId}',
                        [
                            'employeeId' => $employee->id,
                            'periodId'   => $period->id,
                        ]
                    );
                    continue;
                }

                $hasApprovedOrOnholdWorkEntries = (bool) $db->table('work_entries')
                    ->select('id')
                    ->where('employee_id', $employee->id)
                    ->where('date >=', $period->start_date->format('Y-m-d'))
                    ->where('date <=', $period->end_date->format('Y-m-d'))
                    ->whereIn('status', ['Approved', 'Onhold'])
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                if (! $hasApprovedOrOnholdWorkEntries) {
                    $results['messages'][] = "Skipped employee {$employee->employee_code}: no approved/onhold work entries for this period.";

                    if ($shouldLog) {
                        // Check if there's an existing pending log for this specific reason
                        $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                                 ->where('employee_id', $employee->id)
                                                 ->where('reason', 'No approved/onhold work entries')
                                                 ->where('status', 'pending')
                                                 ->first();
                        
                        if (!$existingLog) {
                            $logsModel->insert([
                                'payroll_period_id' => $period->id,
                                'employee_id'       => $employee->id,
                                'reason'            => 'No approved/onhold work entries',
                                'status'            => 'pending'
                            ]);
                        }
                    }

                    log_message(
                        'critical',
                        'PayrollGenerationService: skip no approved/onhold work entries employee_id={employeeId} period_id={periodId}',
                        [
                            'employeeId' => $employee->id,
                            'periodId'   => $period->id,
                        ]
                    );
                    continue;
                }

                $payrollSheet = $this->generatePayrollForEmployee($employee, $period, $preparedBy);

                if ($payrollSheet) {
                    $results['success']++;
                    $results['messages'][] = "Generated payroll for employee {$employee->employee_code}";

                    log_message(
                        'critical',
                        'PayrollGenerationService: generated payroll employee_id={employeeId} period_id={periodId}',
                        [
                            'employeeId' => $employee->id,
                            'periodId'   => $period->id,
                        ]
                    );
                } else {
                    $results['errors']++;
                    $results['messages'][] = "Failed to generate payroll for employee {$employee->employee_code}";

                    log_message(
                        'critical',
                        'PayrollGenerationService: generatePayrollForEmployee returned null/false employee_id={employeeId} period_id={periodId}',
                        [
                            'employeeId' => $employee->id,
                            'periodId'   => $period->id,
                        ]
                    );
                }
            } catch (\Exception $e) {
                $results['errors']++;
                $results['messages'][] = "Error generating payroll for {$employee->employee_code}: " . $e->getMessage();

                if (in_array(strtolower(trim((string) ($employee->employment_status ?? ''))), ['active', 'probation'], true)) {
                    $reason = $e->getMessage();
                    if (strpos($reason, 'has no basic salary set') !== false) {
                        $reason = 'Basic salary is not set';
                    } elseif (strlen($reason) > 250) {
                        $reason = substr($reason, 0, 250);
                    }

                    $existingLog = $logsModel->where('payroll_period_id', $period->id)
                                             ->where('employee_id', $employee->id)
                                             ->where('reason', $reason)
                                             ->where('status', 'pending')
                                             ->first();
                    
                    // Only insert if there's no existing pending log with this reason
                    if (!$existingLog) {
                        $logsModel->insert([
                            'payroll_period_id' => $period->id,
                            'employee_id'       => $employee->id,
                            'reason'            => $reason,
                            'status'            => 'pending'
                        ]);
                    }
                }

                log_message(
                    'critical',
                    'PayrollGenerationService: exception employee_id={employeeId} period_id={periodId} message={message}',
                    [
                        'employeeId' => $employee->id,
                        'periodId'   => $period->id,
                        'message'    => $e->getMessage(),
                    ]
                );
            }
        }

        $this->updateLogStatusesAfterGeneration($period, $logsModel);

        return $results;
    }

    public function generatePayrollForEmployee($employee, PayrollPeriod $period, int $preparedBy): ?object
    {
        $basicSalary = $this->getEmployeeBasicSalary((int) ($employee->id ?? 0), $employee);
        if ($basicSalary <= 0) {
            throw new \Exception("Employee {$employee->employee_code} has no basic salary set");
        }
        if (is_object($employee)) {
            $employee->basic_salary = $basicSalary;
        }

        $periodStart = new \DateTimeImmutable($period->start_date->format('Y-m-d'));
        $periodEndInclusive = new \DateTimeImmutable($period->end_date->format('Y-m-d'));

        $employmentStart = $periodStart;
        $hireDate = trim((string) ($employee->hire_date ?? ''));
        if (in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
            $hireDate = '';
        }
        if ($hireDate !== '') {
            try {
                $hireDateObj = new \DateTimeImmutable($hireDate);
                if ($hireDateObj > $employmentStart) {
                    $employmentStart = $hireDateObj;
                }
            } catch (\Throwable $e) {
                log_message(
                    'critical',
                    'PayrollGenerationService: invalid hire_date employee_id={employeeId} employee_code={employeeCode} hire_date={hireDate} message={message}',
                    [
                        'employeeId'   => $employee->id,
                        'employeeCode' => $employee->employee_code,
                        'hireDate'     => $hireDate,
                        'message'      => $e->getMessage(),
                    ]
                );
                $hireDate = '';
            }
        }

        $employmentEndInclusive = $periodEndInclusive;
        $terminatedDate = trim((string) ($employee->terminated_date ?? ''));
        if (in_array($terminatedDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
            $terminatedDate = '';
        }
        if ($terminatedDate !== '') {
            try {
                $terminatedDateObj = new \DateTimeImmutable($terminatedDate);
                if (isset($hireDateObj) && $terminatedDateObj < $hireDateObj) {
                    log_message(
                        'critical',
                        'PayrollGenerationService: terminated_date earlier than hire_date; ignoring termination employee_id={employeeId} employee_code={employeeCode} hire_date={hireDate} terminated_date={terminatedDate}',
                        [
                            'employeeId'     => $employee->id,
                            'employeeCode'   => $employee->employee_code,
                            'hireDate'       => $hireDate,
                            'terminatedDate' => $terminatedDate,
                        ]
                    );
                    $terminatedDate = '';
                    unset($terminatedDateObj);
                } elseif ($terminatedDateObj < $employmentEndInclusive) {
                    $employmentEndInclusive = $terminatedDateObj;
                }
            } catch (\Throwable $e) {
                log_message(
                    'critical',
                    'PayrollGenerationService: invalid terminated_date employee_id={employeeId} employee_code={employeeCode} terminated_date={terminatedDate} message={message}',
                    [
                        'employeeId'     => $employee->id,
                        'employeeCode'   => $employee->employee_code,
                        'terminatedDate' => $terminatedDate,
                        'message'        => $e->getMessage(),
                    ]
                );
                $terminatedDate = '';
            }
        }

        log_message(
            'critical',
            'PayrollGenerationService: employment window computed employee_id={employeeId} employee_code={employeeCode} hire_date={hireDate} terminated_date={terminatedDate} period={start}..{end} effective={employmentStart}..{employmentEnd}',
            [
                'employeeId'       => $employee->id,
                'employeeCode'     => $employee->employee_code,
                'hireDate'         => $hireDate,
                'terminatedDate'   => $terminatedDate,
                'start'            => $periodStart->format('Y-m-d'),
                'end'              => $periodEndInclusive->format('Y-m-d'),
                'employmentStart'  => $employmentStart->format('Y-m-d'),
                'employmentEnd'    => $employmentEndInclusive->format('Y-m-d'),
            ]
        );

        if ($employmentStart > $employmentEndInclusive) {
            log_message(
                'critical',
                'PayrollGenerationService: employee outside employment window employee_id={employeeId} period={start}..{end} employment={employmentStart}..{employmentEnd}',
                [
                    'employeeId'       => $employee->id,
                    'employeeCode'     => $employee->employee_code,
                    'hireDate'         => $hireDate,
                    'terminatedDate'   => $terminatedDate,
                    'start'            => $periodStart->format('Y-m-d'),
                    'end'              => $periodEndInclusive->format('Y-m-d'),
                    'employmentStart'  => $employmentStart->format('Y-m-d'),
                    'employmentEnd'    => $employmentEndInclusive->format('Y-m-d'),
                ]
            );

            return null;
        }

        $db = \Config\Database::connect();
        $hasApprovedWorkEntriesInWindow = (bool) $db->table('work_entries')
            ->select('id')
            ->where('employee_id', $employee->id)
            ->where('date >=', $employmentStart->format('Y-m-d'))
            ->where('date <=', $employmentEndInclusive->format('Y-m-d'))
            ->where('status', 'Approved')
            ->limit(1)
            ->get()
            ->getRowArray();

        $hasOnholdWorkEntriesInWindow = (bool) $db->table('work_entries')
            ->select('id')
            ->where('employee_id', $employee->id)
            ->where('date >=', $employmentStart->format('Y-m-d'))
            ->where('date <=', $employmentEndInclusive->format('Y-m-d'))
            ->where('status', 'Onhold')
            ->limit(1)
            ->get()
            ->getRowArray();

        $shouldMarkPayrollOnhold = (! $hasApprovedWorkEntriesInWindow) && $hasOnholdWorkEntriesInWindow;

        if (! $hasApprovedWorkEntriesInWindow && ! $hasOnholdWorkEntriesInWindow) {
            log_message(
                'critical',
                'PayrollGenerationService: skip no approved/onhold work entries within employment window employee_id={employeeId} employee_code={employeeCode} employment={employmentStart}..{employmentEnd}',
                [
                    'employeeId'      => $employee->id,
                    'employeeCode'    => $employee->employee_code,
                    'employmentStart' => $employmentStart->format('Y-m-d'),
                    'employmentEnd'   => $employmentEndInclusive->format('Y-m-d'),
                ]
            );
            return null;
        }

        $hasUnhiredOrTerminatedDaysInPeriod = (bool) $db->table('work_entries')
            ->select('id')
            ->where('employee_id', $employee->id)
            ->where('date >=', $periodStart->format('Y-m-d'))
            ->where('date <=', $periodEndInclusive->format('Y-m-d'))
            ->whereIn('employment_status', ['Unhired', 'Terminated'])
            ->limit(1)
            ->get()
            ->getRowArray();

        $expectedWorkingDays = 30;
        $workedDays = 0;
        $dailyRate = $expectedWorkingDays > 0 ? ($basicSalary / $expectedWorkingDays) : 0.0;

        if (! $hasUnhiredOrTerminatedDaysInPeriod) {
            $proratedBasicSalary = $basicSalary;
            $standardWorkingHours = $this->calculateStandardWorkingHours($period);

            log_message(
                'critical',
                'PayrollGenerationService: full basic salary (no Unhired/Terminated days) employee_id={employeeId} employee_code={employeeCode} basicSalary={basicSalary} period={start}..{end}',
                [
                    'employeeId'   => $employee->id,
                    'employeeCode' => $employee->employee_code,
                    'basicSalary'  => $basicSalary,
                    'start'        => $periodStart->format('Y-m-d'),
                    'end'          => $periodEndInclusive->format('Y-m-d'),
                ]
            );
        } else {
            $workedDays = (int) ($db->table('work_entries')
                ->select('COUNT(DISTINCT work_entries.date) AS days', false)
                ->where('work_entries.employee_id', $employee->id)
                ->where('work_entries.date >=', $employmentStart->format('Y-m-d'))
                ->where('work_entries.date <=', $employmentEndInclusive->format('Y-m-d'))
                ->where('work_entries.employment_status', 'Active')
                ->whereIn('work_entries.status', ['Approved', 'Onhold'])
                ->get()
                ->getRow('days') ?? 0);

            $earnedBasicSalary = $dailyRate * $workedDays;
            $proratedBasicSalary = $earnedBasicSalary;
            $standardWorkingHours = $this->calculateStandardWorkingHours($period) * min(1, ($workedDays / $expectedWorkingDays));

            log_message(
                'critical',
                'PayrollGenerationService: work-entry proration (Unhired/Terminated present) employee_id={employeeId} employee_code={employeeCode} basicSalary={basicSalary} expectedWorkingDays={expectedWorkingDays} workedDays={workedDays} dailyRate={dailyRate} earnedBasicSalary={earnedBasicSalary} employment={employmentStart}..{employmentEnd}',
                [
                    'employeeId'          => $employee->id,
                    'employeeCode'        => $employee->employee_code,
                    'basicSalary'         => $basicSalary,
                    'expectedWorkingDays' => $expectedWorkingDays,
                    'workedDays'          => $workedDays,
                    'dailyRate'           => $dailyRate,
                    'earnedBasicSalary'   => $earnedBasicSalary,
                    'employmentStart'     => $employmentStart->format('Y-m-d'),
                    'employmentEnd'       => $employmentEndInclusive->format('Y-m-d'),
                ]
            );
        }

        $overtimePay = $this->calculateOvertimePay(
            $employee->id,
            $employmentStart,
            $employmentEndInclusive,
            $standardWorkingHours
        );

        $taxableBenefits = $this->calculateTaxableBenefits($employee->id, $period);
        $nonTaxableBenefits = $this->calculateNonTaxableBenefits($employee->id, $period);
        $totalBenefits = $taxableBenefits + $nonTaxableBenefits;

        $absenceCalculation = $this->calculateAbsenceDeduction(
            $employee->id,
            $employmentStart,
            $employmentEndInclusive,
            $basicSalary,
            $expectedWorkingDays
        );

        $pensionCalculation = $this->calculatePensionContributions($employee, $proratedBasicSalary);
        $providentFundCalculation = $this->calculateProvidentFundContributions($employee, $proratedBasicSalary);

        // Calculate original gross pay (without employer pension) for net pay calculation
        $originalGrossPay = $proratedBasicSalary - $absenceCalculation['absence_deduction'] + $overtimePay + $totalBenefits;
        
        // Calculate gross pay WITH employer pension for reporting
        $grossPay = $originalGrossPay + $pensionCalculation['employer_amount'];

        $taxableIncome = $originalGrossPay - $nonTaxableBenefits;
        $incomeTax = $this->calculateIncomeTax($taxableIncome);
        $otherDeductions = $this->calculateOtherDeductions($employee->id, $period);

        $totalDeductions = $pensionCalculation['employee_amount'] + 
                          $providentFundCalculation['employee_share_amount'] + 
                          $incomeTax + 
                          $otherDeductions['cost_sharing'] + 
                          $otherDeductions['life_insurance'] + 
                          $otherDeductions['medical_excess_deduction'] + 
                          $otherDeductions['labour_union'] + 
                          $otherDeductions['penalty'] + 
                          $otherDeductions['staff_loan_short_term'] + 
                          $otherDeductions['staff_loan_long_term'] + 
                          $otherDeductions['telephone_excess_deduction'] + 
                          $otherDeductions['provident_fund_bank_balance_deduction'] + 
                          $otherDeductions['other_deductions'];

        $netPay = $originalGrossPay - $totalDeductions;

        // Prepare payroll data
        $payrollData = [
            'payroll_period_id' => $period->id,
            'employee_id' => $employee->id,
            'basic_salary' => $basicSalary,
            'absence_days' => $absenceCalculation['absence_days'],
            'absence_deduction' => $absenceCalculation['absence_deduction'],
            'expected_working_days' => $absenceCalculation['expected_working_days'] ?? 0,
            'actual_working_days' => $absenceCalculation['actual_working_days'] ?? 0,
            'overtime_pay' => $overtimePay,
            'gross_pay' => $grossPay,
            'pension_rule_code' => $pensionCalculation['rule_code'],
            'pension_employee_rate' => $pensionCalculation['employee_rate'],
            'pension_employer_rate' => $pensionCalculation['employer_rate'],
            'pension_employee_amount' => $pensionCalculation['employee_amount'],
            'pension_employer_amount' => $pensionCalculation['employer_amount'],
            'provident_fund_plan_code' => $providentFundCalculation['plan_code'],
            'provident_fund_employee_share_percent' => $providentFundCalculation['employee_share_percent'],
            'provident_fund_employer_share_percent' => $providentFundCalculation['employer_share_percent'],
            'provident_fund_employee_share_amount' => $providentFundCalculation['employee_share_amount'],
            'provident_fund_employer_share_amount' => $providentFundCalculation['employer_share_amount'],
            'provident_fund_total_deposited' => $providentFundCalculation['total_deposited'],
            'income_tax' => $incomeTax,
            'cost_sharing' => $otherDeductions['cost_sharing'],
            'life_insurance' => $otherDeductions['life_insurance'],
            'medical_excess_deduction' => $otherDeductions['medical_excess_deduction'],
            'labour_union' => $otherDeductions['labour_union'],
            'penalty' => $otherDeductions['penalty'],
            'staff_loan_short_term' => $otherDeductions['staff_loan_short_term'],
            'staff_loan_long_term' => $otherDeductions['staff_loan_long_term'],
            'telephone_excess_deduction' => $otherDeductions['telephone_excess_deduction'],
            'provident_fund_bank_balance_deduction' => $otherDeductions['provident_fund_bank_balance_deduction'],
            'other_deductions' => $otherDeductions['other_deductions'],
            'total_deductions' => $totalDeductions,
            'net_pay' => $netPay,
            'taxable_income' => $taxableIncome,
            'status' => $shouldMarkPayrollOnhold ? 'Onhold' : 'Draft',
            'prepared_by' => $preparedBy,
        ];

        $payrollSheetId = $this->payrollSheetsModel->insert($payrollData);

        if ($payrollSheetId) {
            $db = \Config\Database::connect();
            $now = date('Y-m-d H:i:s');

            $benefitRows = $this->payrollSheetsModel->getBenefitsForEmployeesInPeriod(
                [(int) $employee->id],
                $period->start_date->format('Y-m-d'),
                $period->end_date->format('Y-m-d')
            );

            foreach ($benefitRows as $benefitRow) {
                $db->table('payroll_sheet_benefits')->insert([
                    'payroll_sheet_id' => (int) $payrollSheetId,
                    'employee_id'      => (int) $employee->id,
                    'benefit_name'     => (string) ($benefitRow->benefit_name ?? ''),
                    'amount'           => (float) ($benefitRow->amount ?? 0),
                    'is_taxable'       => (int) (bool) ($benefitRow->is_taxable ?? false),
                    'created_at'       => $now,
                ]);
            }

            $deductionRows = $this->payrollSheetsModel->getDeductionsForEmployeesInPeriod(
                [(int) $employee->id],
                $period->start_date->format('Y-m-d'),
                $period->end_date->format('Y-m-d')
            );

            foreach ($deductionRows as $deductionRow) {
                $amount = 0.0;
                $method = strtolower(trim((string) ($deductionRow->calculation_method ?? '')));
                if ($method === 'percentage') {
                    $amount = ((float) $basicSalary * (float) ($deductionRow->rate ?? 0)) / 100;
                } elseif ($method === 'fixed') {
                    $amount = (float) ($deductionRow->fixed_amount ?? 0);
                }

                $db->table('payroll_sheet_deductions')->insert([
                    'payroll_sheet_id' => (int) $payrollSheetId,
                    'employee_id'      => (int) $employee->id,
                    'deduction_name'   => (string) ($deductionRow->deduction_name ?? ''),
                    'amount'           => $amount,
                    'created_at'       => $now,
                ]);
            }

            // $this->logPayrollCalculation(
            //     $employee,
            //     $period,
            //     $payrollData,
            //     $absenceCalculation,
            //     $overtimePay,
            //     $taxableBenefits,
            //     $pensionCalculation,
            //     $providentFundCalculation,
            //     $taxableIncome,
            //     $incomeTax,
            //     $otherDeductions,
            //     $grossPay,
            //     $totalDeductions,
            //     $netPay,
            //     (int) $payrollSheetId
            // );

            return $this->payrollSheetsModel->find($payrollSheetId);
        }

        return null;
    }

    /**
     * Calculate absence deduction based on work entries
     */
    protected function calculateAbsenceDeduction(
        int $employeeId,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDateInclusive,
        float $basicSalary,
        int $expectedWorkingDays
    ): array
    {
        $workEntries = $this->workEntriesModel
            ->where('employee_id', $employeeId)
            ->where('date >=', $startDate->format('Y-m-d'))
            ->where('date <=', $endDateInclusive->format('Y-m-d'))
            ->findAll();

        if (empty($workEntries)) {
            return [
                'absence_days' => 0,
                'absence_deduction' => 0,
                'expected_working_days' => $expectedWorkingDays,
                'actual_working_days' => $expectedWorkingDays,
            ];
        }

        $absentDays = 0;
        
        // Count working days and absences
        foreach ($workEntries as $entry) {
            if (! $entry->absent) {
                continue;
            }

            $type = strtolower(trim((string) ($entry->absent_type ?? '')));
        
            if ($type === '' || $type === 'illegal') {
                $absentDays++;
            }
        }

        $actualWorkingDays = max(0, $expectedWorkingDays - $absentDays);
        $absenceDeduction = 0;

        // Calculate deduction based on daily rate
        if ($absentDays > 0 && $expectedWorkingDays > 0) {
            $dailyRate = $basicSalary / $expectedWorkingDays;
            $absenceDeduction = $dailyRate * $absentDays;
        }

        return [
            'absence_days' => $absentDays,
            'absence_deduction' => $absenceDeduction,
            'expected_working_days' => $expectedWorkingDays,
            'actual_working_days' => $actualWorkingDays
        ];
    }

    /**
     * Calculate overtime pay with different rates for different overtime types
     */
    protected function calculateOvertimePay(
        int $employeeId,
        \DateTimeImmutable $startDate,
        \DateTimeImmutable $endDateInclusive,
        float $standardWorkingHours
    ): float
    {
        $workEntries = $this->workEntriesModel
            ->where('employee_id', $employeeId)
            ->where('date >=', $startDate->format('Y-m-d'))
            ->where('date <=', $endDateInclusive->format('Y-m-d'))
            ->where('status', 'Approved')
            ->findAll();

        if (empty($workEntries)) {
            return 0;
        }

        // Get employee's basic salary for hourly rate calculation
        $basicSalary = $this->getEmployeeBasicSalary($employeeId);
        if ($basicSalary <= 0 || $standardWorkingHours <= 0) {
            return 0;
        }
        $hourlyRate = $basicSalary / $standardWorkingHours;

        $totalOvertimePay = 0;
        $overtimeRates = [
            'normal_days_overtime' => 1.5,    // 1.5x for normal days
            'night_overtime' => 1.75,         // 1.75x for night shifts
            'weekend_overtime' => 2.0,        // 2.0x for weekends
            'holiday_overtime' => 2.5         // 2.5x for holidays
        ];

        // Calculate overtime for each entry
        foreach ($workEntries as $entry) {
            $normalOvertimeHours = $entry->normal_days_overtime ?? 0;
            $nightOvertimeHours = $entry->night_overtime ?? 0;
            $weekendOvertimeHours = $entry->weekend_overtime ?? 0;
            $holidayOvertimeHours = $entry->holiday_overtime ?? 0;

            if ($normalOvertimeHours > 0) {
                $rate = $hourlyRate * $overtimeRates['normal_days_overtime'];
                $totalOvertimePay += $normalOvertimeHours * $rate;
            }

            if ($nightOvertimeHours > 0) {
                $rate = $hourlyRate * $overtimeRates['night_overtime'];
                $totalOvertimePay += $nightOvertimeHours * $rate;
            }

            if ($weekendOvertimeHours > 0) {
                $rate = $hourlyRate * $overtimeRates['weekend_overtime'];
                $totalOvertimePay += $weekendOvertimeHours * $rate;
            }

            if ($holidayOvertimeHours > 0) {
                $rate = $hourlyRate * $overtimeRates['holiday_overtime'];
                $totalOvertimePay += $holidayOvertimeHours * $rate;
            }
        }

        return $totalOvertimePay;
    }

    protected function calculateExpectedWorkingDaysInRange(\DateTimeImmutable $startDate, \DateTimeImmutable $endDateInclusive): int
    {
        $workingDays = $this->companyWorkSettingsModel->getWorkingDaysArray();
        if (empty($workingDays)) {
            return 0;
        }

        $interval = new \DateInterval('P1D');
        $endExclusive = $endDateInclusive->modify('+1 day');
        $period = new \DatePeriod($startDate, $interval, $endExclusive);

        $count = 0;
        foreach ($period as $date) {
            $dayOfWeek = $date->format('D');
            if (in_array($dayOfWeek, $workingDays, true)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Calculate standard working hours based on company work settings
     */
    protected function calculateStandardWorkingHours(PayrollPeriod $period): float
    {
        $workSettings = $this->companyWorkSettingsModel->getWorkSettings();
        
        if (!$workSettings) {
            return 176; // Default: 22 days × 8 hours
        }

        $workingDays = $this->companyWorkSettingsModel->getWorkingDaysArray();
        $weeklyWorkingHours = 0;
        $allDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        // Calculate weekly hours based on company settings
        foreach ($allDays as $day) {
            if (in_array($day, $workingDays)) {
                if ($this->companyWorkSettingsModel->isHalfDay($day)) {
                    $dayHours = $this->companyWorkSettingsModel->getWorkDurationMinutes($day) / 60;
                    $weeklyWorkingHours += $dayHours;
                } else {
                    $dayHours = $this->companyWorkSettingsModel->getWorkDurationMinutes() / 60;
                    $weeklyWorkingHours += $dayHours;
                }
            }
        }
        
        // Convert to monthly hours (4.33 weeks per month)
        $monthlyStandardHours = $weeklyWorkingHours * 4.33;
        
        return $monthlyStandardHours > 0 ? $monthlyStandardHours : 176;
    }

    /**
     * Calculate taxable benefits for an employee
     */
    protected function calculateTaxableBenefits(int $employeeId, PayrollPeriod $period): float
    {
        $totalBenefits = 0;

        $db = \Config\Database::connect();
        $benefits = $db->table('employee_benefits')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('deleted_at IS NULL')
            ->where('effective_date <=', $period->end_date->format('Y-m-d'))
            ->groupStart()
                ->where('end_date IS NULL')
                ->orWhere('end_date >=', $period->start_date->format('Y-m-d'))
            ->groupEnd()
            ->get()
            ->getResultArray();

        foreach ($benefits as $benefit) {
            $benefitTypeData = $db->table('benefit_types')
                ->select('name, is_taxable, calculation_method, percentage_rate, percentage_base, default_amount')
                ->where('id', $benefit['benefit_type_id'])
                ->get()
                ->getRowArray();

            if (! $benefitTypeData) {
                continue;
            }

            $benefitAmount = 0;
            $calculationMethod = $benefitTypeData['calculation_method'] ?? 'Fixed';

            if ($calculationMethod === 'Percentage') {
                $percentageRate = (float) ($benefitTypeData['percentage_rate'] ?? 0);

                $percentageBaseRaw = $benefitTypeData['percentage_base'] ?? 'basic_salary';
                $percentageBase = strtolower(trim((string) $percentageBaseRaw));
                if ($percentageBase === '' || $percentageBase === 'n/a' || $percentageBase === 'na') {
                    $percentageBase = 'basic_salary';
                }

                $baseAmount = 0.0;
                if ($percentageBase === 'basic_salary') {
                    $baseAmount = $this->getEmployeeBasicSalary($employeeId);
                }

                $benefitAmount = ($baseAmount * $percentageRate) / 100;
            } else {
                $benefitAmount = (float) ($benefitTypeData['default_amount'] ?? 0);
            }

            if (! empty($benefitTypeData['is_taxable'])) {
                $totalBenefits += $benefitAmount;
            }
        }

        return $totalBenefits;
    }

    protected function calculateNonTaxableBenefits(int $employeeId, PayrollPeriod $period): float
    {
        $totalBenefits = 0;

        $db = \Config\Database::connect();
        $benefits = $db->table('employee_benefits')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('deleted_at IS NULL')
            ->where('effective_date <=', $period->end_date->format('Y-m-d'))
            ->groupStart()
                ->where('end_date IS NULL')
                ->orWhere('end_date >=', $period->start_date->format('Y-m-d'))
            ->groupEnd()
            ->get()
            ->getResultArray();

        foreach ($benefits as $benefit) {
            $benefitTypeData = $db->table('benefit_types')
                ->select('name, is_taxable, calculation_method, percentage_rate, percentage_base, default_amount')
                ->where('id', $benefit['benefit_type_id'])
                ->get()
                ->getRowArray();

            if (! $benefitTypeData) {
                continue;
            }

            $benefitAmount = 0;
            $calculationMethod = $benefitTypeData['calculation_method'] ?? 'Fixed';

            if ($calculationMethod === 'Percentage') {
                $percentageRate = (float) ($benefitTypeData['percentage_rate'] ?? 0);

                $percentageBaseRaw = $benefitTypeData['percentage_base'] ?? 'basic_salary';
                $percentageBase = strtolower(trim((string) $percentageBaseRaw));
                if ($percentageBase === '' || $percentageBase === 'n/a' || $percentageBase === 'na') {
                    $percentageBase = 'basic_salary';
                }

                $baseAmount = 0.0;
                if ($percentageBase === 'basic_salary') {
                    $baseAmount = $this->getEmployeeBasicSalary($employeeId);
                }

                $benefitAmount = ($baseAmount * $percentageRate) / 100;
            } else {
                $benefitAmount = (float) ($benefitTypeData['default_amount'] ?? 0);
            }

            if (empty($benefitTypeData['is_taxable'])) {
                $totalBenefits += $benefitAmount;
            }
        }

        return $totalBenefits;
    }

    /**
     * Calculate pension contributions (employee and employer)
     */
    protected function calculatePensionContributions($employee, float $basicSalary): array
    {
        $pensionRuleCode = $employee->pension_rule_code ?? null;

        // if (isset($employee->employment_status) && strtolower($employee->employment_status) === 'probation') {
        //     return [
        //         'rule_code' => $pensionRuleCode,
        //         'employee_rate' => 0,
        //         'employer_rate' => 0,
        //         'employee_amount' => 0,
        //         'employer_amount' => 0,
        //     ];
        // }

        // Skip pension if no specific pension rule is selected
        if (!$pensionRuleCode) {
            return [
                'rule_code' => null,
                'employee_rate' => 0,
                'employer_rate' => 0,
                'employee_amount' => 0,
                'employer_amount' => 0,
            ];
        }

        // Get specific pension rule
        $pensionRule = $this->pensionRulesModel
            ->where('rule_code', $pensionRuleCode)
            ->where('status', 'Active')
            ->first();

        if (!$pensionRule) {
            return [
                'rule_code' => $pensionRuleCode,
                'employee_rate' => 0,
                'employer_rate' => 0,
                'employee_amount' => 0,
                'employer_amount' => 0,
            ];
        }
        
        $employeeRate = $pensionRule->employee_contribution_rate;
        $employerRate = $pensionRule->employer_contribution_rate;

        $employeeAmount = ($basicSalary * $employeeRate) / 100;
        $employerAmount = ($basicSalary * $employerRate) / 100;

        return [
            'rule_code' => $pensionRuleCode,
            'employee_rate' => $employeeRate,
            'employer_rate' => $employerRate,
            'employee_amount' => $employeeAmount,
            'employer_amount' => $employerAmount,
        ];
    }

    /**
     * Calculate provident fund contributions
     */
    protected function calculateProvidentFundContributions($employee, float $basicSalary): array
    {
        $planCode = $employee->provident_fund_plan_code ?? null;
        
        // Skip if no provident fund plan
        if (!$planCode) {
            return [
                'plan_code' => null,
                'employee_share_percent' => 0,
                'employer_share_percent' => 0,
                'employee_share_amount' => 0,
                'employer_share_amount' => 0,
                'total_deposited' => 0,
            ];
        }

        $plan = $this->providentFundPlansModel
            ->where('plan_code', $planCode)
            ->first();

        if (!$plan) {
            return [
                'plan_code' => $planCode,
                'employee_share_percent' => 0,
                'employer_share_percent' => 0,
                'employee_share_amount' => 0,
                'employer_share_amount' => 0,
                'total_deposited' => 0,
            ];
        }
        
        $employeeSharePercent = $plan->employee_share_percent;
        $employerSharePercent = $plan->employer_share_percent;

        $employeeAmount = ($basicSalary * $employeeSharePercent) / 100;
        $employerAmount = ($basicSalary * $employerSharePercent) / 100;
        $totalDeposited = $employeeAmount + $employerAmount;

        return [
            'plan_code' => $planCode,
            'employee_share_percent' => $employeeSharePercent,
            'employer_share_percent' => $employerSharePercent,
            'employee_share_amount' => $employeeAmount,
            'employer_share_amount' => $employerAmount,
            'total_deposited' => $totalDeposited,
        ];
    }

    /**
     * Calculate income tax using Ethiopian tax brackets
     */
    protected function calculateIncomeTax(float $taxableIncome): float
    {
        $taxRules = $this->incomeTaxRulesModel
            ->where('status', 'Active')
            ->where('effective_date <=', date('Y-m-d'))
            ->orderBy('min_amount', 'ASC')
            ->findAll();

        if (empty($taxRules)) {
            return 0;
        }

        // Find applicable tax bracket
        $applicableRule = null;
        foreach ($taxRules as $rule) {
            if ($rule->max_amount === null) {
                // Last bracket (no upper limit)
                if ($taxableIncome >= $rule->min_amount) {
                    $applicableRule = $rule;
                    break;
                }
            } else {
                if ($taxableIncome >= $rule->min_amount && $taxableIncome <= $rule->max_amount) {
                    $applicableRule = $rule;
                    break;
                }
            }
        }

        if (!$applicableRule) {
            return 0;
        }

        $taxBeforeDeduction = ($taxableIncome * $applicableRule->tax_rate) / 100;
        $finalTax = max(0, $taxBeforeDeduction - $applicableRule->fixed_deduction);

        return $finalTax;
    }

    /**
     * Calculate various other deductions
     */
    protected function calculateOtherDeductions(int $employeeId, PayrollPeriod $period): array
    {
        $deductions = [
            'cost_sharing' => 0,
            'life_insurance' => 0,
            'medical_excess_deduction' => 0,
            'labour_union' => 0,
            'penalty' => 0,
            'staff_loan_short_term' => 0,
            'staff_loan_long_term' => 0,
            'telephone_excess_deduction' => 0,
            'provident_fund_bank_balance_deduction' => 0,
            'other_deductions' => 0,
        ];

        $db = \Config\Database::connect();
        $employeeDeductions = $db->table('employee_deductions')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('deleted_at IS NULL')
            ->where('effective_date <=', $period->end_date->format('Y-m-d'))
            ->groupStart()
                ->where('end_date IS NULL')
                ->orWhere('end_date >=', $period->start_date->format('Y-m-d'))
            ->groupEnd()
            ->get()
            ->getResultArray();

        // Get basic salary for percentage calculations
        $basicSalary = $this->getEmployeeBasicSalary($employeeId);

        // Process each deduction
        foreach ($employeeDeductions as $deduction) {
            $deductionTypeData = $db->table('deduction_types')
                ->select('name, calculation_method, rate, fixed_amount')
                ->where('id', $deduction['deduction_type_id'])
                ->get()
                ->getRowArray();
                
            if (!$deductionTypeData) {
                continue;
            }
            
            $deductionAmount = 0;
            $calculationMethod = $deductionTypeData['calculation_method'] ?? 'Fixed';
            
            if ($calculationMethod === 'Percentage') {
                $rate = $deductionTypeData['rate'] ?? 0;
                $deductionAmount = ($basicSalary * $rate) / 100;
            } else {
                $deductionAmount = $deductionTypeData['fixed_amount'] ?? 0;
            }
            
            // Map to appropriate field
            $fieldName = $this->mapDeductionTypeToField($deductionTypeData['name']);
            
            if (isset($deductions[$fieldName])) {
                $deductions[$fieldName] += $deductionAmount;
            } else {
                $deductions['other_deductions'] += $deductionAmount;
            }
        }

        // Add loan and medical deductions
        $loanDeductions = $this->calculateLoanDeductions($employeeId, $period);
        $deductions['staff_loan_short_term'] += $loanDeductions['short_term'];
        $deductions['staff_loan_long_term'] += $loanDeductions['long_term'];
        $deductions['medical_excess_deduction'] = $this->calculateMedicalExcessDeduction($employeeId, $period);

        return $deductions;
    }

    /**
     * Map deduction type name to payroll sheet field
     */
    protected function mapDeductionTypeToField(string $deductionTypeName): string
    {
        $mapping = [
            'Cost Sharing' => 'cost_sharing',
            'Life Insurance' => 'life_insurance',
            'Labour Union' => 'labour_union',
            'Penalty' => 'penalty',
            'Telephone Excess' => 'telephone_excess_deduction',
            'Provident Fund Bank Balance' => 'provident_fund_bank_balance_deduction',
        ];

        return $mapping[$deductionTypeName] ?? 'other_deductions';
    }

    /**
     * Calculate loan deductions for the period.
     *
     * Deduct only for approved active loans, starting from the *next* payroll period
     * after the loan start_date (asked date).
     */
    protected function calculateLoanDeductions(int $employeeId, PayrollPeriod $period): array
    {
        $deductions = [
            'short_term' => 0,
            'long_term' => 0,
        ];

        $db = \Config\Database::connect();
        $loans = $db->table('loans')
            ->where('employee_id', $employeeId)
            ->where('status', 'Active')
            ->where('request_status', 'approved')
            ->where('start_date <', $period->start_date->format('Y-m-d'))
            ->get()
            ->getResultArray();

        foreach ($loans as $loan) {
            $monthlyPayment = (float) ($loan['monthly_payment'] ?? 0);
            $loanType = $loan['loan_type'] ?? '';
            $totalInstallments = (int) ($loan['total_installments'] ?? 0);
            $paidInstallments = (int) ($loan['paid_installments'] ?? 0);
            $loanId = (int) ($loan['id'] ?? 0);
            $principalAmount = (float) ($loan['principal_amount'] ?? 0);

            if ($loanId <= 0 || $monthlyPayment <= 0 || $totalInstallments <= 0) {
                continue;
            }

            if ($paidInstallments >= $totalInstallments) {
                continue;
            }

            $alreadyDeductedThisPeriod = $db->table('loan_transactions')
                ->where('loan_id', $loanId)
                ->where('payroll_period_id', $period->id)
                ->countAllResults();

            if ($alreadyDeductedThisPeriod > 0) {
                continue;
            }

            $newPaidInstallments = $paidInstallments + 1;

            // Calculate interest and principal portions
            $totalAmount = $monthlyPayment * $totalInstallments;
            $totalInterest = $totalAmount - $principalAmount;
            $interestPerInstallment = $totalInstallments > 0 ? ($totalInterest / $totalInstallments) : 0;
            $principalPerInstallment = $monthlyPayment - $interestPerInstallment;

            $remainingInstallments = $totalInstallments - $newPaidInstallments;
            $remainingBalance = $remainingInstallments * $monthlyPayment;

            $policy = $db->table('loan_policies')
                ->where('loan_type', $loanType)
                ->get()
                ->getRowArray();

            $maxRepaymentMonths = (int) ($policy['max_repayment_months'] ?? $totalInstallments);
            $shortTermThreshold = 12;
            $isShortTerm = $maxRepaymentMonths > 0 && $maxRepaymentMonths <= $shortTermThreshold;

            if ($isShortTerm) {
                $deductions['short_term'] += $monthlyPayment;
            } else {
                $deductions['long_term'] += $monthlyPayment;
            }

            $transactionData = [
                'hash_id' => md5(uniqid('loan_txn_', true)),
                'loan_id' => $loanId,
                'payroll_period_id' => $period->id,
                'transaction_date' => $period->end_date->format('Y-m-d'),
                'installment_number' => $newPaidInstallments,
                'payment_amount' => $monthlyPayment,
                'principal_paid' => $principalPerInstallment,
                'interest_paid' => $interestPerInstallment,
                'remaining_balance' => $remainingBalance,
                'transaction_type' => 'Payroll Deduction',
                'notes' => "Payroll period: {$period->period_name}",
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $db->table('loan_transactions')->insert($transactionData);

            $db->table('loans')
                ->where('id', $loanId)
                ->update(['paid_installments' => $newPaidInstallments]);

            // Mark as paid if all installments completed
            if ($newPaidInstallments >= $totalInstallments) {
                $db->table('loans')
                    ->where('id', $loanId)
                    ->update(['status' => 'Paid']);
            }
        }

        return $deductions;
    }

    /**
     * Calculate medical excess deduction
     */
    protected function calculateMedicalExcessDeduction(int $employeeId, PayrollPeriod $period): float
    {
        $db = \Config\Database::connect();
        $medicalExcess = $db->table('medical_excess')
            ->where('employee_id', $employeeId)
            ->get()
            ->getRowArray();

        if (!$medicalExcess) {
            return 0;
        }

        $currentBalance = $medicalExcess['current_balance'] ?? 0;
        
        if ($currentBalance <= 0) {
            return 0;
        }

        $monthlyDeduction = max(100, $currentBalance * 0.10);
        $actualDeduction = min($monthlyDeduction, $currentBalance);

        return $actualDeduction;
    }

    /**
     * Regenerate payroll for a specific employee in a period
     */
    public function regeneratePayrollForEmployee(int $employeeId, PayrollPeriod $period, int $preparedBy): ?object
    {
        $existingSheet = $this->payrollSheetsModel
            ->where('employee_id', $employeeId)
            ->where('payroll_period_id', $period->id)
            ->first();

        if ($existingSheet) {
            $this->payrollSheetsModel->delete($existingSheet->id);
        }

        $employee = $this->employeesModel->find($employeeId);
        if (!$employee) {
            throw new \Exception("Employee not found");
        }

        return $this->generatePayrollForEmployee($employee, $period, $preparedBy);
    }
    /**
     * Write a detailed log entry for an employee's payroll calculation.
     *
     * Output file: writable/logs/payroll-calculations-YYYY-mm-dd.log
     */
    // protected function logPayrollCalculation(
    //     $employee,
    //     PayrollPeriod $period,
    //     array $payrollData,
    //     array $absenceCalculation,
    //     float $overtimePay,
    //     float $taxableBenefits,
    //     array $pensionCalculation,
    //     array $providentFundCalculation,
    //     float $taxableIncome,
    //     float $incomeTax,
    //     array $otherDeductions,
    //     float $grossPay,
    //     float $totalDeductions,
    //     float $netPay,
    //     ?int $payrollSheetId = null
    //     ): void {
    //     try {
    //         $logDir = WRITEPATH . 'logs';

    //         if (! is_dir($logDir)) {
    //             return;
    //         }

    //         $filePath = $logDir . DIRECTORY_SEPARATOR . 'payroll-calculations-' . date('Y-m-d') . '.log';
    //         $timestamp = date('Y-m-d H:i:s');
    //         $prefix = '[' . $timestamp . '] ';

    //         $basicSalary = (float) ($payrollData['basic_salary'] ?? 0);
    //         $absenceDays = (int) ($absenceCalculation['absence_days'] ?? 0);
    //         $absenceDeduction = (float) ($absenceCalculation['absence_deduction'] ?? 0);
    //         $employerPension = (float) ($pensionCalculation['employer_amount'] ?? 0);
    //         $originalGrossPay = $grossPay - $employerPension;

    //         $lines = [];
    //         $lines[] = $prefix . '===== PAYROLL CALCULATION START =====';
    //         $lines[] = $prefix . 'Employee: ' . ($employee->employee_code ?? 'N/A') . ' (ID: ' . $employee->id . ')';
    //         $lines[] = $prefix . 'Period: ' . ($period->period_name ?? '') . ' (' . $period->start_date->format('Y-m-d') . ' to ' . $period->end_date->format('Y-m-d') . ')';
    //         $lines[] = $prefix . '💰 Basic Salary: ' . number_format($basicSalary, 2) . ' ETB';

    //         $lines[] = $prefix . '🕰️ Calculating overtime pay...';
    //         $lines[] = $prefix . '🕰️ Overtime Pay: ' . number_format($overtimePay, 2) . ' ETB';

    //         $lines[] = $prefix . '🚫 Calculating absence deduction...';
    //         if ($absenceDays === 0 && $absenceDeduction == 0.0) {
    //             $lines[] = $prefix . 'ℹ️ No work entries found, absence deduction: 0 ETB';
    //         }
    //         $lines[] = $prefix . '🚫 Absence Deduction: ' . number_format($absenceDeduction, 2) . ' ETB';

    //         $lines[] = $prefix . '🎁 Calculating taxable benefits...';
    //         $lines[] = $prefix . '🎁 Taxable Benefits: ' . number_format($taxableBenefits, 2) . ' ETB';

    //         $lines[] = $prefix . '📈 Calculating Gross Pay (with Employer Pension)...';
    //         $lines[] = $prefix . '📈 Original Gross Pay (without employer pension): ' . number_format($originalGrossPay, 2) . ' ETB';
    //         $lines[] = $prefix . '📈 Employer Pension Added: + ' . number_format($employerPension, 2) . ' ETB';
    //         $lines[] = $prefix . '📈 Final Gross Pay (with employer pension): ' . number_format($grossPay, 2) . ' ETB';
    //         $lines[] = $prefix . '📈 Note: Net Pay is calculated from Original Gross Pay (without employer pension)';

    //         $lines[] = $prefix . '🏦 Calculating Pension Contributions...';
    //         if (empty($pensionCalculation['rule_code']) && (float) ($pensionCalculation['employee_amount'] ?? 0) === 0.0) {
    //             $lines[] = $prefix . '⚠️ No pension rule set, skipping pension calculation';
    //         } else {
    //             $lines[] = $prefix . '💳 Pension Employee Amount: ' . number_format((float) ($pensionCalculation['employee_amount'] ?? 0), 2) . ' ETB';
    //             $lines[] = $prefix . '💳 Pension Employer Amount (Added to Gross Pay): ' . number_format($employerPension, 2) . ' ETB';
    //         }

    //         $lines[] = $prefix . '💳 Calculating Provident Fund Contributions...';
    //         if (empty($providentFundCalculation['plan_code'])) {
    //             $lines[] = $prefix . '⚠️ No provident fund plan set, skipping provident fund calculation';
    //         } else {
    //             $lines[] = $prefix . '💳 Provident Fund Employee Share: ' . number_format((float) ($providentFundCalculation['employee_share_amount'] ?? 0), 2) . ' ETB';
    //             $lines[] = $prefix . '💳 Provident Fund Employer Share: ' . number_format((float) ($providentFundCalculation['employer_share_amount'] ?? 0), 2) . ' ETB';
    //             $lines[] = $prefix . '💳 Provident Fund Total Deposited: ' . number_format((float) ($providentFundCalculation['total_deposited'] ?? 0), 2) . ' ETB';
    //         }

    //         $lines[] = $prefix . '📊 Calculating Taxable Income...';
    //         $lines[] = $prefix . '📊 Taxable Income = Original Gross Pay - Non-taxable Benefits';
    //         $lines[] = $prefix . '📊 Taxable Income = ' . number_format($originalGrossPay, 2) . ' - ' . number_format((float) ($pensionCalculation['employee_amount'] ?? 0), 2);
    //         $lines[] = $prefix . '📊 Taxable Income: ' . number_format($taxableIncome, 2) . ' ETB';

    //         $lines[] = $prefix . '💸 Calculating Income Tax...';
    //         $lines[] = $prefix . '💸 Taxable Income for tax calculation: ' . number_format($taxableIncome, 2) . ' ETB';
    //         $lines[] = $prefix . '💸 Final Income Tax: ' . number_format($incomeTax, 2) . ' ETB';

    //         $lines[] = $prefix . '🔧 Calculating Other Deductions...';
    //         $lines[] = $prefix . '📊 Other Deductions Summary:';
    //         foreach ($otherDeductions as $key => $value) {
    //             $amount = (float) $value;
    //             if ($amount == 0.0) {
    //                 continue;
    //             }
    //             $label = ucwords(str_replace('_', ' ', $key));
    //             $lines[] = $prefix . '📊   ' . $label . ': ' . number_format($amount, 2) . ' ETB';
    //         }

    //         // Detailed total deductions breakdown
    //         $pensionEmployee   = (float) ($pensionCalculation['employee_amount'] ?? 0);
    //         $pfEmployee        = (float) ($providentFundCalculation['employee_share_amount'] ?? 0);
    //         $incomeTaxAmount   = (float) $incomeTax;
    //         $costSharing       = (float) ($otherDeductions['cost_sharing'] ?? 0);
    //         $lifeInsurance     = (float) ($otherDeductions['life_insurance'] ?? 0);
    //         $medicalExcess     = (float) ($otherDeductions['medical_excess_deduction'] ?? 0);
    //         $labourUnion       = (float) ($otherDeductions['labour_union'] ?? 0);
    //         $penalty           = (float) ($otherDeductions['penalty'] ?? 0);
    //         $staffLoans        = (float) ($otherDeductions['staff_loan_short_term'] ?? 0) + (float) ($otherDeductions['staff_loan_long_term'] ?? 0);
    //         $telephoneExcess   = (float) ($otherDeductions['telephone_excess_deduction'] ?? 0);
    //         $pfBankBalance     = (float) ($otherDeductions['provident_fund_bank_balance_deduction'] ?? 0);
    //         $otherDeductionsAmt = (float) ($otherDeductions['other_deductions'] ?? 0);

    //         $lines[] = $prefix . '🧮 Calculating Total Deductions...';
    //         $lines[] = $prefix . '🧮 Total Deductions = Pension Employee + Provident Fund Employee + Income Tax + Cost Sharing + Life Insurance + Medical Excess + Labour Union + Penalty + Staff Loans + Telephone Excess + PF Bank Balance + Other Deductions';
    //         $lines[] = $prefix . '🧮 Total Deductions = '
    //             . number_format($pensionEmployee, 2) . ' + '
    //             . number_format($pfEmployee, 2) . ' + '
    //             . number_format($incomeTaxAmount, 2) . ' + '
    //             . number_format($costSharing, 2) . ' + '
    //             . number_format($lifeInsurance, 2) . ' + '
    //             . number_format($medicalExcess, 2) . ' + '
    //             . number_format($labourUnion, 2) . ' + '
    //             . number_format($penalty, 2) . ' + '
    //             . number_format($staffLoans, 2) . ' + '
    //             . number_format($telephoneExcess, 2) . ' + '
    //             . number_format($pfBankBalance, 2) . ' + '
    //             . number_format($otherDeductionsAmt, 2);
    //         $lines[] = $prefix . '🧮 Total Deductions: ' . number_format($totalDeductions, 2) . ' ETB';

    //         $lines[] = $prefix . '💰 Calculating Net Pay...';
    //         $lines[] = $prefix . '💰 Net Pay = Original Gross Pay - Total Deductions';
    //         $lines[] = $prefix . '💰 Net Pay = ' . number_format($originalGrossPay, 2) . ' - ' . number_format($totalDeductions, 2);
    //         $lines[] = $prefix . '💰 Net Pay: ' . number_format($netPay, 2) . ' ETB';

    //         $lines[] = $prefix . '💾 Saving payroll sheet to database...';
    //         if ($payrollSheetId !== null) {
    //             $lines[] = $prefix . '✅ Payroll sheet saved successfully! ID: ' . $payrollSheetId;
    //         }
    //         $lines[] = $prefix . '===== PAYROLL CALCULATION COMPLETED =====';
    //         $lines[] = '';

    //         $text = implode(PHP_EOL, $lines) . PHP_EOL;

    //         @file_put_contents($filePath, $text, FILE_APPEND | LOCK_EX);
    //     } catch (\Throwable $e) {
    //     }
    // }

    /**
     * Update log statuses after generation - mark as solved if the specific issue was resolved
     */
    private function updateLogStatusesAfterGeneration(PayrollPeriod $period, \App\Modules\Payroll\Models\PayrollGenerationLogsModel $logsModel): void
    {
        log_message('critical', 'PayrollGenerationService: updateLogStatusesAfterGeneration called for period_id={periodId}', [
            'periodId' => $period->id
        ]);

        $pendingLogs = $logsModel->where('payroll_period_id', $period->id)
                                ->where('status', 'pending')
                                ->findAll();

        log_message('critical', 'PayrollGenerationService: found {count} pending logs', [
            'count' => count($pendingLogs)
        ]);

        if (empty($pendingLogs)) {
            return;
        }

        // Get employees who were successfully generated in this period
        $generatedEmployeeIds = $this->payrollSheetsModel->select('employee_id')
            ->where('payroll_period_id', $period->id)
            ->distinct()
            ->findColumn('employee_id');

        $generatedEmployeeIds = $generatedEmployeeIds ?? [];

        log_message('critical', 'PayrollGenerationService: generated employee ids: {ids}', [
            'ids' => implode(',', $generatedEmployeeIds)
        ]);

        // Get employee model to check current states
        $employeeModel = new \App\Modules\Hr\Models\EmployeesModel();

        foreach ($pendingLogs as $log) {
            log_message('critical', 'PayrollGenerationService: checking log id={logId} employee_id={empId} reason={reason}', [
                'logId' => $log->id,
                'empId' => $log->employee_id,
                'reason' => $log->reason
            ]);

            $employee = $employeeModel->withDeleted()->find($log->employee_id);
            if (!$employee) {
                log_message('critical', 'PayrollGenerationService: employee not found, skipping');
                continue;
            }

            $shouldMarkSolved = false;

            switch ($log->reason) {
                case 'Employee is soft-deleted':
                    $shouldMarkSolved = empty($employee->deleted_at);
                    log_message('critical', 'PayrollGenerationService: soft-deleted check - deleted_at={deletedAt} shouldMarkSolved={should}', [
                        'deletedAt' => $employee->deleted_at ?? 'null',
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
                    break;

                case 'Hire date is missing':
                    $hireDate = trim((string) ($employee->hire_date ?? ''));
                    if (in_array($hireDate, ['0000-00-00', '0000-00-00 00:00:00'], true)) {
                        $hireDate = '';
                    }
                    $shouldMarkSolved = !empty($hireDate);
                    log_message('critical', 'PayrollGenerationService: hire date check - hireDate={hireDate} shouldMarkSolved={should}', [
                        'hireDate' => $hireDate ?: 'empty',
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
                    break;

                case 'Hire date is after period end date':
                    $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
                    log_message('critical', 'PayrollGenerationService: hire date after period check - shouldMarkSolved={should}', [
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
                    break;

                case 'Basic salary is not set':
                    $resolvedSalary = $this->getEmployeeBasicSalary((int) $employee->id, $employee);
                    $shouldMarkSolved = $resolvedSalary > 0;
                    log_message('critical', 'PayrollGenerationService: Basic salary check for employee_id={empId} - salary={salary} shouldMarkSolved={should}', [
                        'empId' => $log->employee_id,
                        'salary' => $resolvedSalary,
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
                    break;

                case 'No approved/onhold work entries':
                    $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
                    log_message('critical', 'PayrollGenerationService: no work entries check - shouldMarkSolved={should}', [
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
                    break;

                default:
                    $shouldMarkSolved = in_array($log->employee_id, $generatedEmployeeIds, true);
                    log_message('critical', 'PayrollGenerationService: default check - shouldMarkSolved={should}', [
                        'should' => $shouldMarkSolved ? 'yes' : 'no'
                    ]);
            }

            if ($shouldMarkSolved) {
                $logsModel->update($log->id, ['status' => 'solved']);
                log_message('critical', 'PayrollGenerationService: marked log id={logId} as solved', [
                    'logId' => $log->id
                ]);
            } else {
                log_message('critical', 'PayrollGenerationService: did NOT mark log id={logId} as solved', [
                    'logId' => $log->id
                ]);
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