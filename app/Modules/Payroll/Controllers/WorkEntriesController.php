<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\WorkEntry;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class WorkEntriesController extends AdminController
{
    protected $workEntriesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\WorkEntries\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->workEntriesModel = model($this->modelPrefix . 'WorkEntriesModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/work-entries/');
    }

    public function index()
    {
        if (! auth()->user()->can('payroll.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

                $year = (int)($this->request->getGet('year') ?? date('Y'));
                $month = (int)($this->request->getGet('month') ?? date('n'));
        
        $workEntries = $this->workEntriesModel
        ->select('work_entries.*, users.first_name,
                  employees.employee_code, employees.employee_number, employees.department_id,
                  departments.title as department_name')
        ->join('employees', 'employees.id = work_entries.employee_id', 'left')
        ->join('users', 'users.id = employees.user_id', 'left')
        ->join('departments', 'departments.id = employees.department_id', 'left')
        ->where('YEAR(work_entries.date)', $year)
        ->where('MONTH(work_entries.date)', $month)
        ->orderBy('users.first_name, work_entries.date')
        ->findAll();

        $stats = $this->workEntriesModel->getWorkEntriesStats();
        
        $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);
        $departmentsModel = model('App\Modules\Departments\Models\DepartmentsModel');
        $departments = $departmentsModel->select('id, title')
                               ->where('status', 'Active')
                               ->orderBy('title', 'ASC')
                               ->findAll();

        return $this->render($this->viewPrefix . 'index', [
            'workEntries' => $workEntries,
            'calendarData' => $calendarData,
            'stats' => $stats,
            'currentYear' => $year,
            'currentMonth' => $month,
            'adminLink' => $this->adminLink,
            'departments' => $departments,
        ]);
    }

  

    /**
     * Generate work entries for date range
     */
    public function generateEntries()
    {
        if (! auth()->user()->can('payroll.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');

        if (!$startDate || !$endDate) {
            return redirect()->to($this->adminLink)->with('error', 'Start date and end date are required.');
        }

        if (strtotime($startDate) > strtotime($endDate)) {
            return redirect()->to($this->adminLink)->with('error', 'Start date cannot be after end date.');
        }

        $success = $this->workEntriesModel->generateWorkEntries($startDate, $endDate);

        if ($success) {
            return redirect()->to($this->adminLink)->with('message', 'Work entries generated successfully for the selected date range.');
        } else {
            return redirect()->to($this->adminLink)->with('error', 'Failed to generate work entries. Please check company work settings.');
        }
    }

    /**
     * Show individal work entry details
     */
    public function show($hashId)
    {
        if (! auth()->user()->can('payroll.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->where('hash_id', $hashId)->first();

        if (!$workEntry) {
            return redirect()->to($this->adminLink)->with('error', 'Work entry not found.');
        }

        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $employee = $employeesModel->find($workEntry->employee_id);

        return $this->render($this->viewPrefix . 'show', [
            'workEntry' => $workEntry,
            'employee' => $employee,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Edit work entry
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->where('hash_id', $hashId)->first();

        if ($workEntry === null) {
            return redirect()->back()->with('error', 'Work entry not found.');
        }
        $companyModel = model('App\Modules\Company\Models\CompanyWorkSettingsModel');
        $workSettings = $companyModel->first(); 
        
        $companyWorkSettings = [
            'daily_work_hours' => $workSettings->daily_work_hours ?? 8,
            'break_hours' => $workSettings->break_hours ?? 1,
            'work_start_time' => $workSettings->work_start_time ?? '08:30',
            'work_end_time' => $workSettings->work_end_time ?? '17:30',
        ];
        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $employee = $employeesModel->find($workEntry->employee_id);

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'workEntry' => $workEntry,
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'companyWorkSettings' => $companyWorkSettings,
        ]);
    }

    /**
     * Save work entry changes
     */
    public function save()
    {
        $workEntryId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        $currentUrl = $this->adminLink . ($hashId ? 'edit/' . $hashId : '');

        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $workEntryId !== null
            ? $this->workEntriesModel->find($workEntryId)
            : new WorkEntry();

        if ($workEntry === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', 'Work entry not found.');
        }

        $allowedFields = [
            'clock_in', 'clock_out', 'work_time', 'overtime_time',
            'late_minutes', 'early_minutes', 'absent', 'exception',
            'calculated_hours', 'calculated_overtime_hours',
            'normal_days_overtime', 'night_overtime', 'weekend_overtime', 'holiday_overtime',
            'is_weekend', 'is_holiday'
        ];
        foreach ($allowedFields as $field) {
            $value = $this->request->getPost($field);
            
            if (in_array($field, ['absent', 'is_weekend', 'is_holiday'])) {
                $workEntry->{$field} = $value ? 1 : 0;
            }
            elseif ($value !== null) {
                $workEntry->{$field} = $value;
            }
        }

        $validation = Services::validation();
        $validation->setRules($this->workEntriesModel->validationRules);

        if (! $validation->run($workEntry->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($this->workEntriesModel->save($workEntry)) {
            return redirect()->to($this->adminLink)->with('message', 'Work entry updated successfully.');
        } else {
            return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to update work entry.');
        }
    }

    /**
     * Approve work entry
     */
    public function approve($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $success = $this->workEntriesModel->updateStatus($hashId, 'Approved', auth()->user()->id);

        if ($success) {
            return redirect()->back()->with('message', 'Work entry approved successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to approve work entry.');
        }
    }

    /**
     * Reject work entry
     */
    public function reject($hashId)
    {
        if (! auth()->user()->can('payroll.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $success = $this->workEntriesModel->updateStatus($hashId, 'Rejected', auth()->user()->id);

        if ($success) {
            return redirect()->back()->with('message', 'Work entry rejected successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to reject work entry.');
        }
    }

    /**
     * Mass approve work entries for a specific period
     */
    public function massApprove()
    {
        if (! auth()->user()->can('payroll.edit')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Bonfire.notAuthorized')
            ]);
        }

        $year = $this->request->getPost('year');
        $month = $this->request->getPost('month');
        $departmentId = $this->request->getPost('department_id');

        if (!$year || !$month) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Year and month are required.'
            ]);
        }

        try {
            $builder = $this->workEntriesModel
                ->where('YEAR(work_entries.date)', $year)
                ->where('MONTH(work_entries.date)', $month)
                ->where('work_entries.status', 'Logged'); 

            if (!empty($departmentId)) {
                $builder->join('employees', 'employees.id = work_entries.employee_id', 'left')
                        ->where('employees.department_id', $departmentId);
            }

            $workEntries = $builder->findAll();

            if (empty($workEntries)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'No pending work entries found for the selected period.'
                ]);
            }

            $approvedCount = 0;
            $failedCount = 0;
            $userId = auth()->user()->id;

            foreach ($workEntries as $entry) {
                $success = $this->workEntriesModel->updateStatus($entry->hash_id, 'Approved', $userId);
                if ($success) {
                    $approvedCount++;
                } else {
                    $failedCount++;
                }
            }

            $message = "Successfully approved {$approvedCount} work entries.";
            if ($failedCount > 0) {
                $message .= " Failed to approve {$failedCount} entries.";
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => $message,
                'approved_count' => $approvedCount,
                'failed_count' => $failedCount
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Mass approval error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred during mass approval: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete work entry
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('payroll.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->where('hash_id', $hashId)->first();

        if ($workEntry === null) {
            return redirect()->back()->with('error', 'Work entry not found.');
        }

        if (! $this->workEntriesModel->delete($workEntry->id)) {
            return redirect()->back()->with('error', 'Failed to delete work entry.');
        }

        return redirect()->back()->with('message', 'Work entry deleted successfully.');
    }

    /**
     * Organize work entries for calendar display
     */
    private function organizeEntriesForCalendar($workEntries, $year, $month)
    {
        $calendar = [];
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        
        $employees = [];
        foreach ($workEntries as $entry) {
            $employeeKey = $entry->employee_id;
            if (!isset($employees[$employeeKey])) {
                $employees[$employeeKey] = [
                    'id' => $entry->employee_id,
    'name' => trim(($entry->first_name ?? '') . ' ' . ($entry->middle_name ?? '') . ' ' . ($entry->last_name ?? '')),
    'employee_code' => $entry->employee_code ?? '',
    'employee_number' => $entry->employee_number ?? '',
    'department_id' => $entry->department_id ?? '',
    'department_name' => $entry->department_name ?? '',
    'entries' => []
                ];

    log_message('debug', 'Employee: ' . $employees[$employeeKey]['name'] . 
    ', Dept ID: ' . $employees[$employeeKey]['department_id'] . 
    ', Dept Name: ' . $employees[$employeeKey]['department_name']);
            }
        }
        
        foreach ($workEntries as $entry) {
            $day = (int)date('j', strtotime($entry->date));
            $employees[$entry->employee_id]['entries'][$day] = $entry;
        }
        
        return [
            'employees' => $employees,
            'daysInMonth' => $daysInMonth,
            'year' => $year,
            'month' => $month,
            'monthName' => date('F', mktime(0, 0, 0, $month, 1, $year))
        ];
    }


/**
 * AJAX endpoint for calendar data
 */
public function ajaxCalendar()
{
    $year = (int)($this->request->getGet('year') ?? date('Y'));
    $month = (int)($this->request->getGet('month') ?? date('n'));
    
    $workEntries = $this->workEntriesModel
        ->select('work_entries.*, users.first_name,
                  employees.employee_code, employees.employee_number, employees.department_id,
                  departments.title as department_name')
        ->join('employees', 'employees.id = work_entries.employee_id', 'left')
        ->join('users', 'users.id = employees.user_id', 'left')
        ->join('departments', 'departments.id = employees.department_id', 'left')
        ->where('YEAR(work_entries.date)', $year)
        ->where('MONTH(work_entries.date)', $month)
        ->orderBy('users.first_name, work_entries.date')
        ->findAll();
    
    $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);
    
    return $this->render($this->viewPrefix . '_calendar_table', [
        'calendarData' => $calendarData,
        'adminLink' => $this->adminLink,
    ]);
}
    /**
     * Display the generate work entries modal
     */
    public function loadGenerateModal()
    {
        if (! auth()->user()->can('payroll.create')) {
            return $this->response->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        }

        $workSettingsModel = model('App\Modules\Company\Models\CompanyWorkSettingsModel');
        $workSettings = $workSettingsModel->getWorkSettings();
        $workingDays = $workSettingsModel->getWorkingDaysArray();

        return $this->render($this->viewPrefix . '_generate_modal', [
            'workSettings' => $workSettings,
            'workingDays' => $workingDays,
        ]);
    }

    /**
 * Display the import attendance modal
 */
public function loadImportModal()
{
    if (! auth()->user()->can('payroll.create')) {
        return $this->response->setJSON(['error' => lang('Bonfire.notAuthorized')]);
    }

    return $this->render($this->viewPrefix . '_import_modal', []);
}
/**
 * Download Excel template for attendance import
 */
public function downloadTemplate()
{
    if (! auth()->user()->can('payroll.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    try {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Define column headers with their Excel column letters
        $headers = [
            'A' => lang('WorkEntries.columnEmpNo'),
            'B' => lang('WorkEntries.columnAcNo'),
            'C' => '',
            'D' => lang('WorkEntries.columnName'),
            'E' => '',
            'F' => lang('WorkEntries.columnDate'),
            'G' => lang('WorkEntries.columnTimetable'),
            'H' => lang('WorkEntries.columnOnDuty'),
            'I' => lang('WorkEntries.columnOffDuty'),
            'J' => lang('WorkEntries.columnClockIn'),
            'K' => lang('WorkEntries.columnClockOut'),
            'L' => lang('WorkEntries.columnNormalHours'),
            'M' => lang('WorkEntries.columnRealTime'),
            'N' => lang('WorkEntries.columnLateMinutes'),
            'O' => lang('WorkEntries.columnEarlyMinutes'),
            'P' => lang('WorkEntries.columnAbsent'),
            'Q' => lang('WorkEntries.columnOtTime'),
            'R' => lang('WorkEntries.columnWorkTime'),
            'S' => lang('WorkEntries.columnException'),
            'T' => '',
            'U' => '',
            'V' => '',
            'W' => '',
            'X' => '',
            'Y' => lang('WorkEntries.columnHoliday'),
            'Z' => lang('WorkEntries.columnAttTime'),
            'AA' => lang('WorkEntries.columnNdaysOt'),
            'AB' => lang('WorkEntries.columnWeekendOt'),
            'AC' => lang('WorkEntries.columnHolidayOt'),
        ];
        
        foreach ($headers as $column => $header) {
            $sheet->setCellValue($column . '1', $header);
        }
        
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ];
        
        $sheet->getStyle('A1:AC1')->applyFromArray($headerStyle);
        
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('AA')->setAutoSize(true);
        $sheet->getColumnDimension('AB')->setAutoSize(true);
        $sheet->getColumnDimension('AC')->setAutoSize(true);
        $sheet->getRowDimension(1)->setRowHeight(25);
        
        $sheet->setCellValue('A2', '001');
        $sheet->setCellValue('B2', 'AC001');
        $sheet->setCellValue('D2', 'John Doe');
        $sheet->setCellValue('F2', date('Y-m-d'));
        $sheet->setCellValue('G2', 'General');
        $sheet->setCellValue('H2', '08:30');
        $sheet->setCellValue('I2', '17:30');
        $sheet->setCellValue('J2', '08:25');
        $sheet->setCellValue('K2', '17:35');
        $sheet->setCellValue('L2', '8.00');
        $sheet->setCellValue('M2', '8.17');
        $sheet->setCellValue('N2', '0');
        $sheet->setCellValue('O2', '0');
        $sheet->setCellValue('P2', '0');
        $sheet->setCellValue('Q2', '0.17');
        $sheet->setCellValue('R2', '8.17');
        $sheet->setCellValue('S2', '');
        $sheet->setCellValue('Y2', '0');
        $sheet->setCellValue('Z2', '8.17');
        $sheet->setCellValue('AA2', '0.17');
        $sheet->setCellValue('AB2', '0');
        $sheet->setCellValue('AC2', '0');
        
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'attendance_import_template_' . date('Y-m-d') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
        
    } catch (\Exception $e) {
        log_message('error', 'Template download error: ' . $e->getMessage());
        return redirect()->to($this->adminLink)->with('error', 'Failed to generate template: ' . $e->getMessage());
    }
}
/**
 * Import attendance data from Excel file
 */
public function importAttendance()
{
    if (! auth()->user()->can('payroll.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $file = $this->request->getFile('attendance_file');
    
    if (!$file || !$file->isValid()) {
        return redirect()->to($this->adminLink)->with('error', 'Please select a valid Excel file.');
    }

    $allowedExtensions = ['xlsx', 'xls', 'csv'];
    $fileExtension = $file->getClientExtension();
    
    if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
        return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Please upload .xlsx, .xls, or .csv files only.');
    }

    try {
        $extensionMap = [
            'xlsx' => 'Xlsx',
            'xls' => 'Xls', 
            'csv' => 'Csv'
        ];
        
        $readerType = $extensionMap[strtolower($fileExtension)] ?? null;
        
        if (!$readerType) {
            return redirect()->to($this->adminLink)->with('error', 'Unsupported file format.');
        }

        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($readerType);
        $reader->setReadDataOnly(true);
        
        if ($readerType === 'Csv') {
            $reader->setDelimiter(',');
            $reader->setEnclosure('"');
            $reader->setSheetIndex(0);
        }
        
        $spreadsheet = $reader->load($file->getTempName());
        $worksheet = $spreadsheet->getActiveSheet();
        
        $employeesModel = model('App\Modules\Employees\Models\EmployeesModel');
        $imported = 0;
        $updated = 0;
        $errors = [];

        $highestRow = $worksheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            try {
                $acNo = $worksheet->getCell('B' . $row)->getValue();
                $name = $worksheet->getCell('D' . $row)->getValue(); 
                $date = $worksheet->getCell('F' . $row)->getFormattedValue(); 
                $timetable = $worksheet->getCell('G' . $row)->getValue(); 
                $onDuty = $worksheet->getCell('H' . $row)->getValue(); 
                $offDuty = $worksheet->getCell('I' . $row)->getValue(); 
                $clockIn = $worksheet->getCell('J' . $row)->getValue(); 
                $clockOut = $worksheet->getCell('K' . $row)->getValue();
                $normal = $worksheet->getCell('L' . $row)->getValue(); 
                $realTime = $worksheet->getCell('M' . $row)->getValue(); 
                $lateMinutes = $worksheet->getCell('N' . $row)->getValue(); 
                $early = $worksheet->getCell('O' . $row)->getValue(); 
                $absent = $worksheet->getCell('P' . $row)->getValue();
                $otTime = $worksheet->getCell('Q' . $row)->getValue(); 
                $workTime = $worksheet->getCell('R' . $row)->getValue();
                $exception = $worksheet->getCell('S' . $row)->getValue(); 
                $mustCIn = $worksheet->getCell('T' . $row)->getValue(); 
                $mustCOut = $worksheet->getCell('U' . $row)->getValue(); 
                $department = $worksheet->getCell('V' . $row)->getValue(); 
                $normalDays = $worksheet->getCell('W' . $row)->getValue(); 
                $weekend = $worksheet->getCell('X' . $row)->getValue(); 
                $holiday = $worksheet->getCell('Y' . $row)->getValue(); 
                $attTime = $worksheet->getCell('Z' . $row)->getValue(); 
                $normalDays2 = $worksheet->getCell('AA' . $row)->getValue(); 
                $weekend2 = $worksheet->getCell('AB' . $row)->getValue();
                $holiday2 = $worksheet->getCell('AC' . $row)->getValue(); 

                if (empty($acNo) && empty($name)) continue;

                $employee = null;
                if (!empty($acNo)) {
                    $employee = $employeesModel->where('employee_number', $acNo)
                                            ->orWhere('employee_code', $acNo)
                                            ->first();
                }
                if (!$employee && !empty($name)) {
                    $employee = $employeesModel->like('CONCAT(first_name, " ", IFNULL(middle_name, ""), " ", last_name)', $name)->first();
                }

                if (!$employee) {
                    $errors[] = "Row $row: Employee not found (AC: $acNo, Name: $name)";
                    continue;
                }

                $workDate = date('Y-m-d', strtotime($date));

                $existingEntry = $this->workEntriesModel->where([
                    'employee_id' => $employee->id,
                    'date' => $workDate
                ])->first();

                $workEntryData = [
                    'employee_id' => $employee->id,
                    'date' => $workDate,
                    'timetable' => $timetable,
                    'on_duty' => $this->parseTime($onDuty),
                    'off_duty' => $this->parseTime($offDuty),
                    'clock_in' => $this->parseTime($clockIn),
                    'clock_out' => $this->parseTime($clockOut),
                    'normal' => $this->parseDecimal($normal),
                    'real_time' => $this->parseDecimal($realTime),
                    'late_minutes' => $this->parseDecimal($lateMinutes),
                    'early_minutes' => $this->parseDecimal($early),
                    'absent' => $this->parseBoolean($absent),
                    'work_time' => $this->parseDecimal($workTime),
                    'exception' => $exception,
                    'overtime_time' => $this->parseDecimal($otTime),
                    'normal_days_overtime' => $this->parseDecimal($normalDays),
                    'weekend_overtime' => $this->parseDecimal($weekend2), 
                    'holiday_overtime' => $this->parseDecimal($holiday2), 
                    'is_weekend' => $this->parseBoolean($weekend),
                    'is_holiday' => $this->parseBoolean($holiday),
                    'normal_days' => $this->parseDecimal($normalDays2), 
                    'calculated_hours' => $this->parseDecimal($workTime),
                    'calculated_overtime_hours' => $this->parseDecimal($otTime),
                    'status' => 'Logged'
                ];

                if ($existingEntry) {
                    $workEntryData['id'] = $existingEntry->id;
                    $this->workEntriesModel->save($workEntryData);
                    $updated++;
                } else {
                    $workEntryData['hash_id'] = $this->generateUniqueHashId();
                    $this->workEntriesModel->save($workEntryData);
                    $imported++;
                }

            } catch (\Exception $e) {
                $errors[] = "Row $row: " . $e->getMessage();
            }
        }

        $message = "Import completed! Imported: $imported, Updated: $updated";
        if (!empty($errors)) {
            log_message('error', 'Attendance import errors: ' . implode(', ', $errors));
        }

        return redirect()->to($this->adminLink)->with('message', $message);

    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
        return redirect()->to($this->adminLink)->with('error', 'Excel file error: ' . $e->getMessage() . '. Please ensure you uploaded a valid Excel file.');
    } catch (\Exception $e) {
        return redirect()->to($this->adminLink)->with('error', 'Import failed: ' . $e->getMessage());
    }
}
private function parseDecimal($value)
{
    if (empty($value) || !is_numeric($value)) return 0.00;
    return floatval($value);
}
private function parseBoolean($value)
{
    if (empty($value)) return 0;
    
    $value = strtolower(trim($value));
    $trueValues = ['true', 'yes', '1', 't', 'y'];
    $falseValues = ['false', 'no', '0', 'f', 'n'];
    
    if (in_array($value, $trueValues)) return 1;
    if (in_array($value, $falseValues)) return 0;
    
    return $value ? 1 : 0;
}

private function parseTime($timeValue)
{
    if (empty($timeValue)) return null;
    
    if (is_numeric($timeValue)) {
        // Excel decimal time format
        $hours = floor($timeValue * 24);
        $minutes = floor(($timeValue * 24 * 60) % 60);
        return sprintf('%02d:%02d:00', $hours, $minutes);
    }
    
    if (preg_match('/(\d{1,2}):(\d{2})/', $timeValue, $matches)) {
        return sprintf('%02d:%02d:00', $matches[1], $matches[2]);
    }
    
    return null;
}

private function parseHours($hoursValue)
{
    if (empty($hoursValue) || !is_numeric($hoursValue)) return 0;
    return $hoursValue < 1 ? $hoursValue * 24 : $hoursValue;
}

private function generateUniqueHashId(): string
{
    do {
        $hashId = bin2hex(random_bytes(9));
    } while ($this->workEntriesModel->where('hash_id', $hashId)->first());
    
    return $hashId;
}

}
    