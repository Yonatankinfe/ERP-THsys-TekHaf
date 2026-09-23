<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use Bonfire\Core\AdminController;
use App\Modules\Company\Models\CompanyModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserIdentityModel;
use App\Modules\Company\Models\LeaveTypeModel;
use App\Modules\Hr\Models\EmployeesWorkExperienceModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Services\DocumentsService;
use App\Modules\Hr\Models\EmployeesEducationHistoryModel;
use App\Modules\Hr\Models\TrainingAttendeeModel;
use App\Modules\Hr\Models\TrainingsModel;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\EmployeeDeductionModel;
use App\Modules\Hr\Models\VehicleAssignmentModel;
use App\Modules\Hr\Models\EmployeeBenefitModel;
use App\Modules\Hr\Models\EmployeeBankModel;
use App\Modules\Hr\Models\GradeModel;
use App\Modules\Hr\Models\LevelModel;
use App\Modules\Hr\Models\PositionsModel;
use App\Modules\Hr\Models\EmployeePositionsModel;
use App\Modules\Hr\Models\ExitsModel;
use App\Modules\Hr\Models\ExitInterviewsModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Payroll\Models\ProvidentFundPlansModel;
use App\Modules\Payroll\Models\PensionRulesModel;
use App\Modules\Payroll\Models\DeductionTypesModel;
use App\Modules\Payroll\Models\BenefitTypesModel;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Modules\Banks\Models\BanksModel;
use App\Modules\Hr\Entities\Employee;
use App\Modules\Company\Models\HolidaysModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Payroll\Models\PayrollSheetsModel;
use App\Modules\Payroll\Models\WorkEntriesModel;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use DateTime;
use DateInterval;
use TCPDF;
use Andegna\DateTime as EthiopianDateTime;
use App\Services\EmployeePdfService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;


/**
 * Class EmployeesController
 *
 * Handles administrative tasks for managing employees, including listing, creating, editing,
 * saving, and deleting employee records.
 */
class EmployeesController extends AdminController
{
    /**
     * @var EmployeesFilter|null The filter model for employees.
     */
    protected $employeesFilter;

    /**
     * @var EmployeesModel|null The model for employee data operations.
     */
    protected $employeesModel;

    /**
     * @var string The base URL for admin employee routes.
     */
    protected $adminLink;
    protected $departmentsModel;
    protected $branchesModel;
    protected $employee;
    protected $users;
    protected $UserIdentityModel;
    protected $usersModel;
    protected $documentsModel;
    protected $documentsService;
    protected $providentFundModel;
    protected $trainingAttendeeModel;
    protected $workExperiencesEmployeeModel;
    protected $educationHistoryModel;
    protected $trainingsModel;
    protected $leaveBalanceModel;
    protected $leaveTypeModel;
    protected $now;
    protected $spreadsheet;
    protected $employeeDeductionModel;
    protected $bankModel;
    protected $deductionTypesModel;
    protected $vehicleAssignmentModel;
    protected $employeeBenefitModel;
    protected $employeeBankModel;
    protected $positionModel;
    protected $pensionRulesModel;
    protected $benefitTypeModel;
    protected $benefitTypesModel;
    protected $date;
    protected $documentTypeModel;
    protected $companyWorkSettingsModel;
    protected $holidaysModel;

    protected $payrollSheetsModel; 
    /**
     * @var string The theme used for rendering views.
     */
    protected $theme = "Admin";

    /**
     * @var string The prefix for view paths.
     */
    protected $viewPrefix = "App\Modules\Hr\Views\\";

    /**
     * @var string The prefix for model paths.
     */
    protected $modelPrefix = "App\Modules\Hr\Models\\";

    /**
     * Initializes the controller, setting up request, response, logger, and employee filter.
     *
     * @param RequestInterface $request The HTTP request object.
     * @param ResponseInterface $response The HTTP response object.
     * @param LoggerInterface $logger The logger instance.
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->employeesFilter = model($this->modelPrefix . "EmployeesFilter");
        $this->employeesModel = model($this->modelPrefix . "EmployeesModel");
        $this->backLink = site_url(ADMIN_AREA . "/hr/employees");
        $this->adminLink = site_url(ADMIN_AREA . "/hr/employees/");
        $this->departmentsModel = new DepartmentsModel();
        $this->branchesModel = new BranchesModel();
        $this->employee = new Employee();
        $this->users = new UserModel();
        $this->usersModel = new UserModel();
        $this->documentsModel = new DocumentsModel();
        $this->documentsService = new DocumentsService();
        $this->providentFundModel = new ProvidentFundPlansModel();
        $this->pensionRulesModel = new PensionRulesModel();
        $this->workExperiencesEmployeeModel = new EmployeesWorkExperienceModel();
        $this->educationHistoryModel = new EmployeesEducationHistoryModel();
        $this->trainingAttendeeModel = new TrainingAttendeeModel();
        $this->trainingsModel = new TrainingsModel();
        $this->leaveBalanceModel = new LeaveBalanceModel();
        $this->leaveTypeModel = new LeaveTypeModel();
        $this->employeeDeductionModel = new EmployeeDeductionModel();
        $this->bankModel = new BanksModel();
        $this->deductionTypesModel = new DeductionTypesModel();
        $this->now = date("Y-m-d H:i:s");
        $this->vehicleAssignmentModel = new VehicleAssignmentModel();
        $this->employeeBenefitModel = new EmployeeBenefitModel();
        $this->employeeBankModel = new EmployeeBankModel();
        $this->benefitTypeModel = new BenefitTypesModel();
        $this->UserIdentityModel = new UserIdentityModel();
        $this->documentTypeModel = new DocumentTypeModel();
        $this->positionModel = new PositionsModel();
        $this->companyWorkSettingsModel = new CompanyWorkSettingsModel();
        $this->holidaysModel = new HolidaysModel();
        $this->benefitTypesModel = new BenefitTypesModel();
        $this->spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $this->payrollSheetsModel = new payrollSheetsModel();
    }

    /**
     * Displays a list of employees with filtering and pagination.
     *
     * @return RedirectResponse|string Returns a redirect if unauthorized, or renders the employee list view.
     */
    public function list()
    {
        if (!auth()->user()->can("employees.list")) {
            return redirect()->to(ADMIN_AREA)->with("error", lang("Bonfire.notAuthorized"));
        }

        // Keep only what we need for stats & dropdowns (very fast)
        $employeesForStats = $this->employeesModel->findAllWithLatestPosition();
        $workingDays = $this->companyWorkSettingsModel->getWorkingDaysArray();
        $underPensionCount =$this->employeesModel->underPensionCount();       
        $counts = $this->employeesModel->getEmploymentStatusCounts();
        $positionsWithCounts = $this->positionModel->getPositionsWithEmployeeCounts();
        $branchesWithCounts = $this->branchesModel->getBranchesWithEmployeeCounts();


        $holidays = $this->holidaysModel->findAll();
        $holidayDates = array_map(fn($h) => $h->date, $holidays);





        $data = [
            "employeeStatusCounts"     => $counts["active_or_probation"],
            "terminatedEmployeeCount"  => $counts["terminated"],
            "activeEmployeeCount"      => $counts["active"],
            "probationEmployeeCount"   => $counts["probation"],
            "suspendedEmployeeCount"   => $counts["suspended"],
            "underPensionCount"        => $underPensionCount,
            "positionsWithCounts"      => $positionsWithCounts,
            "branchesWithCounts"       => $branchesWithCounts,
            "workingDays"              => $workingDays,
            "holidayDates"             => $holidayDates,
            "adminLink"                => $this->adminLink,
            "backLink"                 => $this->backLink,
        ];

        $view = $this->request->hasHeader("HX-Request")
            ? $this->viewPrefix . "employees/_table"
            : $this->viewPrefix . "employees/list";

        return $this->render($view, $data);
    }

    
    /**
     * Display the Employee List Download modal with column selector
     */
    public function employeeListDownload()
    {
        helper('form');

        $columnOptions = [
            'full_name'           => 'Full Name',
            'grand_father_name'   => 'Grand Father Name',
            'basic_salary'        => 'Base Salary',
            'gender'              => 'Gender',
            'job_title_display'   => 'Position',
            'employee_code'       => 'Employee Code',
            'employee_number'     => 'Employee Number',
            'employment_status'   => 'Employment Status',
            'pension_rule_code'   => 'Is Under Pension',
            'branch_name'         => 'Branch',
            'department_display'  => 'Department',
            'date_of_birth'       => 'Date of Birth',
            'place_of_assignment' => 'Place of Assignment',
            'marital_status'      => 'Marital Status',
            'nationality'         => 'Nationality',
            'national_id_number'  => 'National ID Number',
            'physical_status'     => 'Physical Status',
            'postal_address'      => 'Postal Address',
            'telephone_number'    => 'Telephone Number',
            'company_id_number'   => 'Company ID Number',
            'file_number'         => 'File Number',
            'tin_number'          => 'TIN Number',
            'primary_bank_account' => 'Primary Bank Account',
            'cell_phone'          => 'Cell Phone',
            'supervisor_name'     => 'Supervisor Name',
            'language'            => 'Language',
            'secondary_email'     => 'Secondary Email',
            'orientation'         => 'Orientation',
            'induction'           => 'Induction',
            'hire_date_formatted' => 'Hire Date',
            'tenure'              => 'Tenure',
            'terminated_date'     => 'Terminated Date',
            'terminated_reason'   => 'Terminated Reason',
            'grade'               => 'Grade',
            'contract_working_days' => 'Contract Working Days',
        ];

        $defaultColumns = ['full_name', 'gender', 'job_title_display', 'basic_salary'];

        $data = [
            'adminLink'       => $this->adminLink,
            'columnOptions'   => $columnOptions,
            'defaultColumns'  => $defaultColumns,
        ];

        $view = $this->viewPrefix . 'employees/_employee_list';
        return $this->render($view, $data);
    }

    /**
     * Process the Employee List Download request, generate Excel file, and send it as a response
     * 
     * @return void
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
    public function downloadEmployeeList()
    {
        if (!auth()->user()->can("employees.list")) {
            return $this->response->setStatusCode(403)->setBody('Unauthorized');
        }

        $selectedColumns = $this->request->getPost('columns') ?? [];
        if (empty($selectedColumns)) {
            $selectedColumns = ['full_name', 'gender', 'job_title_display', 'basic_salary'];
        }

        $statusFilter = $this->request->getPost('status_filter');

        $employees = $this->employeesModel->getFilteredEmployeesForDatatable(
            'all', '', null, null, $statusFilter, null, null, null, null, null,
            '=', 0, null, null, null
        );

        usort($employees, fn($a, $b) => strcasecmp($a->full_name ?? '', $b->full_name ?? ''));

        $primaryBankMap = [];
        if (!empty($employees)) {
            $employeeIds = array_map(fn($emp) => $emp->id, $employees);
            
            $bankResults = $this->employeeBankModel->getEmployeeBankAccount($employeeIds);
            

            foreach ($bankResults as $bank) {
                $primaryBankMap[$bank->employee_id] = trim($bank->bank_name . ' - ' . $bank->account_number);
            }
        }

        // Column labels
        $columnLabels = [
            'full_name'           => 'Full Name',
            'grand_father_name'   => 'Grand Father Name',
            'basic_salary'        => 'Base Salary',
            'gender'              => 'Gender',
            'job_title_display'   => 'Position',
            'employee_code'       => 'Employee Code',
            'employee_number'     => 'Employee Number',
            'employment_status'   => 'Employment Status',
            'branch_name'         => 'Branch',
            'department_display'  => 'Department',
            'date_of_birth'       => 'Date of Birth',
            'pension_rule_code'   => 'Is Under Pension',
            'place_of_assignment' => 'Place of Assignment',
            'marital_status'      => 'Marital Status',
            'nationality'         => 'Nationality',
            'national_id_number'  => 'National ID Number',
            'physical_status'     => 'Physical Status',
            'postal_address'      => 'Postal Address',
            'telephone_number'    => 'Telephone Number',
            'company_id_number'   => 'Company ID Number',
            'file_number'         => 'File Number',
            'tin_number'          => 'TIN Number',
            'cell_phone'          => 'Cell Phone',
            'supervisor_name'     => 'Supervisor Name',
            'language'            => 'Language',
            'secondary_email'     => 'Secondary Email',
            'orientation'         => 'Orientation',
            'induction'           => 'Induction',
            'hire_date_formatted' => 'Hire Date',
            'tenure'              => 'Tenure',
            'terminated_date'     => 'Terminated Date',
            'terminated_reason'   => 'Terminated Reason',
            'grade'               => 'Grade',
            'contract_working_days' => 'Contract Working Days',
            'primary_bank_account' => 'Primary Bank Account',
        ];

        // Headers
        $headers = [];
        foreach ($selectedColumns as $col) {
            $headers[] = $columnLabels[$col] ?? ucwords(str_replace('_', ' ', $col));
        }

        // Data rows
        $dataRows = [];
        foreach ($employees as $emp) {
            $row = [];
            foreach ($selectedColumns as $col) {
                if ($col === 'primary_bank_account') {
                    $value = $primaryBankMap[$emp->id] ?? 'N/A';
                } else {
                    $value = $emp->{$col} ?? '';

                    if ($col === 'full_name') {
                        $value = strtoupper($value);
                    } elseif ($col === 'gender') {
                        $value = ucfirst($value);
                    } elseif ($col === 'job_title_display') {
                        $value = strtoupper($value);
                    } elseif ($col === 'supervisor_name') {
                        $value = strtoupper($value);
                    } elseif ($col === 'physical_status') {
                        $value = strtoupper($value);
                    } elseif ($col === 'employment_status') {
                        $value = ucfirst(strtolower($value));
                    } elseif ($col === 'basic_salary') {
                        $value = number_format((float)$value, 2);
                    } elseif (in_array($col, ['date_of_birth', 'hire_date_formatted', 'terminated_date'])) {
                        $value = !empty($value) ? date('M j, Y', strtotime($value)) : '';
                    }
                }

                $row[] = $value;
            }
            $dataRows[] = $row;
        }

        $sheet = $this->spreadsheet->getActiveSheet();

        $sheet->fromArray($headers, null, 'A1');
        if (!empty($dataRows)) {
            $sheet->fromArray($dataRows, null, 'A2');
        }

        foreach (range('A', $sheet->getHighestColumn()) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->freezePane('A2');

        $filename = 'employee_list_' . date('Y_m_d_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($this->spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * This method is called by the Employee List this diplay the whole employee
     * in new page with the selected column and then the user can download it as PDF
     * 
     * @return void
     * @throws \PhpOffice\PhpSpreadsheet\Exception
     */
  public function printEmployeeList()
    {
        $columnOptions = [
            'full_name' => 'Full Name',
            'grand_father_name' => 'Grand Father Name',
            'gender' => 'Gender',
            'job_title_display' => 'Position',
            'basic_salary' => 'Base Salary',
            'pension_rule_code' => 'Is Under Pension',
            'primary_email' => 'Email',
            'employee_code' => 'Employee Code',
            'employee_number' => 'Employee Number',
            'employment_status' => 'Employment Status',
            'branch_name' => 'Branch',
            'department_display' => 'Department',
            'date_of_birth' => 'Date of Birth',
            'place_of_assignment' => 'Place of Assignment',
            'marital_status' => 'Marital Status',
            'nationality' => 'Nationality',
            'national_id_number' => 'National ID Number',
            'physical_status' => 'Physical Status',
            'postal_address' => 'Postal Address',
            'telephone_number' => 'Telephone Number',
            'company_id_number' => 'Company ID Number',
            'file_number' => 'File Number',
            'tin_number' => 'TIN Number',
            'primary_bank_account' => 'Primary Bank Account',
            'cell_phone' => 'Cell Phone',
            'supervisor_name' => 'Supervisor Name',
            'language' => 'Language',
            'secondary_email' => 'Secondary Email',
            'orientation' => 'Orientation',
            'induction' => 'Induction',
            'hire_date_formatted' => 'Hire Date',
            'tenure' => 'Tenure',
            'terminated_date' => 'Terminated Date',
            'terminated_reason' => 'Terminated Reason',
            'grade' => 'Grade',
            'pension_id_number' => 'Pension ID Number',
            'contract_working_days' => 'Contract Working Days',
            'benefits' => 'Benefits',                   
        ];
        $defaultColumns = ['full_name', 'gender', 'job_title_display', 'basic_salary'];

        $employees = $this->employeesModel->getFilteredEmployeesForDatatable(
            'all', '', null, null, null, null, null, null, null, null,
            '=', 0, null, null, null
        );

        usort($employees, fn($a, $b) => strcasecmp($a->full_name ?? '', $b->full_name ?? ''));

        $emailMap = [];
        if (!empty($employees)) {
            $userIds = array_filter(array_map(fn($emp) => $emp->user_id ?? null, $employees));
            if (!empty($userIds)) {
                $db = \Config\Database::connect();
                $emailResults = $db->table('auth_identities')
                    ->select('user_id, secret')
                    ->whereIn('user_id', $userIds)
                    ->where('type', 'email_password')
                    ->get()
                    ->getResult();
                foreach ($emailResults as $emailRow) {
                    $emailMap[$emailRow->user_id] = $emailRow->secret;
                }
            }
        }
        foreach ($employees as $emp) {
            $emp->primary_email = $emailMap[$emp->user_id] ?? 'N/A';
        }

        $primaryBankMap = [];
        if (!empty($employees)) {
            $employeeIds = array_map(fn($emp) => $emp->id, $employees);
            $db = \Config\Database::connect();
            $bankResults = $db->table('employee_bank eb')
                ->select('eb.employee_id, eb.account_number, b.name as bank_name')
                ->join('banks b', 'b.id = eb.bank_id')
                ->whereIn('eb.employee_id', $employeeIds)
                ->where('eb.is_primary', 1)
                ->where('eb.status', 'Active')
                ->get()
                ->getResult();
            foreach ($bankResults as $bank) {
                $primaryBankMap[$bank->employee_id] = trim($bank->bank_name . ' - ' . $bank->account_number);
            }
        }
        foreach ($employees as $emp) {
            $emp->primary_bank_account = $primaryBankMap[$emp->id] ?? 'N/A';
        }
        
        $allBenefitTypes = [];
        $allBenefitNames = [];
        $benefitTypesModel = $this->benefitTypesModel;
        $allBenefitTypes = $benefitTypesModel->getAllBenefitType();
           
        $allBenefitNames = array_map(fn($bt) => $bt->name, $allBenefitTypes);

        $benefitsMap = [];
        if (!empty($employees)) {
            $employeeIds = array_map(fn($emp) => $emp->id, $employees);
            $benefitResults = $this->employeeBenefitModel->getAllEmployeebenefit($employeeIds);            

            foreach ($benefitResults as $ben) {
                if (!isset($benefitsMap[$ben->employee_id])) {
                    $benefitsMap[$ben->employee_id] = [];
                }
                $amount = $ben->default_amount !== null
                    ? number_format((float)$ben->default_amount, 2)
                    : ' - ';
                $benefitsMap[$ben->employee_id][$ben->benefit_name] = $amount;
            }
        }

        foreach ($employees as $emp) {
            $emp->benefit_amounts = $benefitsMap[$emp->id] ?? [];
        }

        // ==================== NEW: FETCH ALL ACTIVE BENEFIT TYPES (for dynamic columns) ====================
        // These will become individual columns when user selects "Benefits"
        $allBenefitTypes = [];
        $allBenefitNames = [];
        $benefitTypesModel = new \App\Modules\Payroll\Models\BenefitTypesModel();
        $allBenefitTypes = $benefitTypesModel
            ->where('status', 'Active')
            ->orderBy('name', 'ASC')
            ->findAll();
        $allBenefitNames = array_map(fn($bt) => $bt->name, $allBenefitTypes);
        // ==================================================================================================

        // ==================== NEW: PRE-FETCH EMPLOYEE BENEFITS (per-benefit map) ====================
        // Uses employee_benefits + benefit_types
        // Amount = benefit_types.default_amount (explicitly ignores employee_benefits.amount)
        // Each employee gets: benefit_amounts[benefit_name] = formatted default amount
        $benefitsMap = [];
        if (!empty($employees)) {
            $employeeIds = array_map(fn($emp) => $emp->id, $employees);
            $db = \Config\Database::connect();
            $benefitResults = $db->table('employee_benefits eb')
                ->select('eb.employee_id, bt.name as benefit_name, bt.default_amount')
                ->join('benefit_types bt', 'bt.id = eb.benefit_type_id')
                ->whereIn('eb.employee_id', $employeeIds)
                ->where('eb.status', 'Active')
                ->where('eb.deleted_at IS NULL')
                ->where('bt.status', 'Active')
                ->where('eb.effective_date <=', date('Y-m-d'))
                ->groupStart()
                    ->where('eb.end_date >=', date('Y-m-d'))
                    ->orWhere('eb.end_date IS NULL')
                ->groupEnd()
                ->orderBy('bt.name', 'ASC')
                ->get()
                ->getResult();

            foreach ($benefitResults as $ben) {
                if (!isset($benefitsMap[$ben->employee_id])) {
                    $benefitsMap[$ben->employee_id] = [];
                }
                $amount = $ben->default_amount !== null
                    ? number_format((float)$ben->default_amount, 2)
                    : '0.00';
                $benefitsMap[$ben->employee_id][$ben->benefit_name] = $amount;
            }
        }

        // Attach benefit map to each employee (replaces the old single-string $emp->benefits)
        foreach ($employees as $emp) {
            $emp->benefit_amounts = $benefitsMap[$emp->id] ?? [];
        }
        // ============================================================================

        $data = [
            'adminLink' => $this->adminLink,
            'columnOptions' => $columnOptions,
            'defaultColumns' => $defaultColumns,
            'employees' => $employees,
            'allBenefitNames' => $allBenefitNames,   // ← passed to JS for dynamic columns
        ];

        return $this->render($this->viewPrefix . 'employees/print', $data);
    }

    /**
     * AJAX endpoint for both tables (All Employees + Probation).
     * Called by DataTables ajax.
     */
    public function getEmployeesData()
    {
        if (!auth()->user()->can("employees.list")) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $tab          = $this->request->getVar('tab') ?? 'all';
        $search       = trim($this->request->getVar('search') ?? '');
        $jobTitle     = $this->request->getVar('job_title');
        $gender       = $this->request->getVar('gender');
        $status       = $this->request->getVar('status');
        $pension      = $this->request->getVar('pension');
        $hireFrom     = $this->request->getVar('hire_from');
        $hireTo       = $this->request->getVar('hire_to');
        $birthFrom    = $this->request->getVar('birth_from');
        $birthTo      = $this->request->getVar('birth_to');
        $salaryOp     = $this->request->getVar('salary_op') ?? '=';
        $salaryAmt    = (float) $this->request->getVar('salary_amt');
        $isSupervisor = $this->request->getVar('is_supervisor');
        $department   = $this->request->getVar('department');
        $branch       = $this->request->getVar('branch');

        $result = $this->employeesModel->getFilteredEmployeesForDatatable(
            $tab, $search, $jobTitle, $gender, $status, $pension,
            $hireFrom, $hireTo, $birthFrom, $birthTo,
            $salaryOp, $salaryAmt, $isSupervisor,$department,$branch
        );

        return $this->response->setJSON([
            'data' => $result   
        ]);
    }

    /**
     * Exports employee data to Excel.
     * 
     * @return void
     */
   public function exportEmployeeExcel()
    {
        $columns = json_decode($this->request->getPost('columns'), true);
        $activeOnly = (bool) $this->request->getPost('active_only');

        if (empty($columns)) {
            return redirect()->back()->with('error', 'No columns selected');
        }

        // Get employees
        $employees = $this->employeesModel->getFilteredEmployeesForDatatable(
            'all', '', null, null, null, null, null, null, null, null,
            '=', 0, null, null, null
        );

        if ($activeOnly) {
            $employees = array_filter($employees, function ($emp) {
                $status = strtolower($emp->employment_status ?? '');
                return $status === 'active' || $status === 'probation';
            });
            $employees = array_values($employees);
        }

        usort($employees, fn($a, $b) => strcasecmp($a->full_name ?? '', $b->full_name ?? ''));

        $emailMap = [];
        if (!empty($employees)) {
            $userIds = array_filter(array_map(fn($e) => $e->user_id ?? null, $employees));
            if (!empty($userIds)) {
                $db = \Config\Database::connect();
                $emailResults = $db->table('auth_identities')
                    ->select('user_id, secret')
                    ->whereIn('user_id', $userIds)
                    ->where('type', 'email_password')
                    ->get()
                    ->getResult();
                foreach ($emailResults as $row) {
                    $emailMap[$row->user_id] = $row->secret;
                }
            }
        }
        foreach ($employees as $emp) {
            $emp->primary_email = $emailMap[$emp->user_id] ?? 'N/A';
        }
        // =========================================================================================

        // ... existing benefits code stays the same
        $allBenefitNames = array_column(
            $this->benefitTypesModel->getAllBenefitType(),
            'name'
        );

        $benefitsMap = [];
        $employeeIds = array_map(fn($e) => $e->id, $employees);

        $benefitResults = $this->employeeBenefitModel->getAllEmployeebenefit($employeeIds);

        foreach ($benefitResults as $ben) {
            $benefitsMap[$ben->employee_id][$ben->benefit_name] =
                $ben->default_amount !== null
                    ? number_format((float)$ben->default_amount, 2)
                    : '-';
        }

        foreach ($employees as $emp) {
            $emp->benefit_amounts = $benefitsMap[$emp->id] ?? [];
        }

        // Create spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $row = 1;
        $colIndex = 1;

        // Selected columns
        foreach ($columns as $col) {
            $sheet->setCellValue(
                Coordinate::stringFromColumnIndex($colIndex) . $row,
                $col
            );
            $colIndex++;
        }

        $row = 2;

        foreach ($employees as $emp) {
            $colIndex = 1;

            foreach ($columns as $col) {
                // Handle benefits
                if (in_array($col, $allBenefitNames)) {
                    $value = $emp->benefit_amounts[$col] ?? '-';
                } else {
                    $value = $emp->$col ?? '—';
                }

                // Formatting rules
                if ($col === 'full_name') {
                    $value = strtoupper($value);
                }

                if ($col === 'basic_salary') {
                    $value = number_format((float)$value, 2);
                }

                $sheet->setCellValue(
                    Coordinate::stringFromColumnIndex($colIndex) . $row,
                    $value
                );

                $colIndex++;
            }

            $row++;
        }

        $filename = "employees_export_" . date('Y_m_d_H_i_s') . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save("php://output");
        exit;
    }

    /**
     * Displays the form for creating a new employee.
     *
     * @return string Renders the employee creation form.
     */
    public function create()
    {
        if (!auth()->user()->can("employees.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $employees = $this->usersModel
            ->select(
                "users.id, users.first_name, users.last_name, employees.employee_code",
            )
            ->join("employees", "employees.user_id = users.id", "left")
            ->orderBy("users.first_name", "ASC")
            ->findAll();

        $canEditRestrictedFields = auth()->user()->can("employees.edit_restricted_fields");

        $this->getHugeRTE();
        helper("form");

        $data = [
            "employees" => $employees,
            "branches" => $this->branchesModel->getApprovedBranchs(),
            "departments" => $this->departmentsModel->getApprovedDepartments(),
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "canEditRestrictedFields" => $canEditRestrictedFields,
            'viewPrefix' => $this->viewPrefix,
        ];

        $jobStructure = $this->getJobStructureFormData(null);

        return $this->render(
            $this->viewPrefix . "employees/form",
            $data + $this->loadPayrollData() + $jobStructure,
        );
    }

    /**
     * Displays the form for editing an existing employee.
     *
     * @param string $hashId The unique hash ID of the employee.
     * @return RedirectResponse|string Returns a redirect if unauthorized or employee not found, or renders the edit form.
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can("employees.edit")) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }
        
        $canEditRestrictedFields = auth()->user()->can("employees.edit_restricted_fields");
        
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();
        $hash_id = $employee->hash_id;
        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Employees.employee"),
                    ]),
                );
        }

        $this->getHugeRTE();
        helper("form");
        $userId = $employee->user_id ?? null;
        $user = $this->users->find($userId);
        $emplyeeID = $employee->id;


        $policeDocument = $this->documentsModel->getDocument(
            $emplyeeID,
            "Employee");
        $employeeDocumentsByOwner = $this->documentsService->getDocumentsFor(
            'employees',
            $emplyeeID
        );

        $allEmployeeDocuments = [];

        foreach ($employeeDocumentsByOwner as $doc) {
            if (! isset($doc->id)) {
                continue;
            }
            $allEmployeeDocuments[$doc->id] = $doc;
        }

        $allEmployeeDocuments = array_values($allEmployeeDocuments);

        $policeDocument = $this->findLatestDocumentByPrefix(
            $allEmployeeDocuments,
            'PC/TH/'
        );
        $medicalDocument = $this->findLatestDocumentByPrefix(
            $allEmployeeDocuments,
            'MC/TH/'
        );
        $personalGuarantorDocument = $this->findLatestDocumentByPrefix(
            $allEmployeeDocuments,
            'PG/TH/'
        );
        $experienceDocuments = $this->findAllDocumentsByPrefix(
            $allEmployeeDocuments,
            'EL/TH/'
        );


        $workExperiences = $this->workExperiencesEmployeeModel->getByEmployeeID(
            $emplyeeID,
        );
        $educationHistory = $this->educationHistoryModel->getByEmployeeID(
            $emplyeeID,
        );

        $employees = $this->usersModel
            ->select(
                "users.id, users.first_name, users.last_name, employees.employee_code",
            )
            ->join("employees", "employees.user_id = users.id", "left")
            ->orderBy("users.first_name", "ASC")
            ->findAll();

        if (
            $employee->supervisor_id == null ||
            $employee->supervisor_id == 0 ||
            $employee->supervisor_id == $user->id
        ) {
            $supervisor = "N/A";
        } else {
            $supervisorNumber = $employee->supervisor_id;
            $supervisorID = $this->usersModel
                ->where("users.id", $supervisorNumber)
                ->first();
            $supervisor =
                $supervisorID->first_name . " " . $supervisorID->last_name;
        }

        // Load payroll data
        $payrollData = $this->loadPayrollData();
        $payrollData = array_merge(
            $payrollData,
            $this->loadEmployeePayrollData($employee->id),
        );
        $providentFundPlans = $this->providentFundModel->getActivePlans();
        $pensionRules = $this->pensionRulesModel->getActivePensionRules();
        $placeOfAssignment = $employee->place_of_assignment;


        

        $workingDays = $this->companyWorkSettingsModel->getWorkingDaysArray();   // e.g. ['Mon','Tue','Wed','Thu','Fri']
        $holidays = $this->holidaysModel->findAll();
        $holidayDates = array_map(fn($h) => $h->date, $holidays);



        $data = [
            "canEditRestrictedFields" => $canEditRestrictedFields,
            "employees" => $employees,
            "employee" => $employee,
            "user" => $user,
            "hash_id" => $hash_id,
            "supervisor" => $supervisor,
            "placeOfAssignment" => $placeOfAssignment,
            "workExperiences" => $workExperiences,
            "policeDocument" => $policeDocument,
            "personalGuarantorDocument" => $personalGuarantorDocument,
            "medicalDocument" => $medicalDocument,
            "educationHistory" => $educationHistory,
            "experienceDocuments" => $experienceDocuments,
            "branches" => $this->branchesModel->getApprovedBranchs(),
            "departments" => $this->departmentsModel->getApprovedDepartments(),
            "providentFundPlans" => $providentFundPlans,
            "pensionRules" => $pensionRules,
            'workingDays'  => $workingDays,
            'holidayDates' => $holidayDates,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            'viewPrefix' => $this->viewPrefix,
        ];

        $view = $this->viewPrefix . "employees/form";
        $jobStructure = $this->getJobStructureFormData((int) $employee->id);

        return $this->render($view, $data + $jobStructure);
    }

    //Adding employee work expernace
    public function addWorkExperienceEmployee($hashId)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Load the add work experience view
        helper("form");
        return $this->render(
            $this->viewPrefix . "/employees/_add_work_experience_employee",
            [
                "employee" => $employee,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    /**
     * Handles the POST request to add work experience entries for an employee.
     * Validates the input data, saves each work experience entry, and returns a JSON response indicating success or failure.
     * 
     * @param string $hashId The unique hash ID of the employee to which the work experience entries will be added.
     * @return \CodeIgniter\HTTP\Response JSON response indicating the result of the operation.
     */
    public function addWorkExperanceEmployee($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        // Get employee
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            if ($isHtmx) {
                 echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                 exit();
            }
        }

        $employeeID = $employee->id;

        // Get POST arrays
        $roles        = $this->request->getPost("role");
        $institutions = $this->request->getPost("institution");
        $startDates   = $this->request->getPost("start_date");
        $endDates     = $this->request->getPost("end_date");

        // Basic validation (arrays must exist and have same length)
        if (
            empty($roles) ||
            count($roles) !== count($institutions) ||
            count($roles) !== count($startDates) ||
            count($roles) !== count($endDates)
        ) {
            echo alert('danger', lang("Bonfire.invalidFormData", [lang("Hr.workExperience")]));
            exit();
        }

        $success = true;
        $errors  = [];

        // Loop and save each entry
        for ($i = 0; $i < count($roles); $i++) {
            $data = [
                "hash_id"     => $this->generateUniqueHashId(),
                "employee_id" => $employeeID,
                "job_title"   => $roles[$i],
                "company"     => $institutions[$i],
                "start_date"  => !empty($startDates[$i]) ? $startDates[$i] : null,
                "end_date"    => !empty($endDates[$i]) ? $endDates[$i] : null,
                "created_at"  => date("Y-m-d H:i:s"),
                "updated_at"  => date("Y-m-d H:i:s"),
            ];

            if (!$this->workExperiencesEmployeeModel->insert($data)) {
                $success = false;
                $errors[] = lang("Bonfire.resourceNotSaved", [lang("Hr.workExperience")]) . " (Entry " . ($i + 1) . ")";
            }
        }

        $editUrl = $this->adminLink . "edit/" . $employee->hash_id;


        
    if ($success) {

        if ($isHtmx) {
                echo alert('primary', 'Work experience history added successfully.');
                // Matches your save() method pattern
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                </script>';
                exit();
            }

        

        return $this->response
            ->setHeader(
                'HX-Redirect',
                $this->adminLink . 'edit/' . $employee->hash_id,
            )
            ->setStatusCode(200);
    }

        // PARTIAL OR FULL ERROR
         if ($isHtmx) {
            echo alert('danger', "Error adding work experience: ");
            exit();
        }
    }

    //adding education for employee from for adding
    public function addEducationEmployee($hashId)
    {
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hashId);

        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Load the add work experience view
        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_add_education_history_employee",
            [
                "employee" => $employee,
                "adminLink" => $this->adminLink,
            ],
        );
    }

  public function addEmployeeEducation($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hashId);

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()->back()->with('error', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
        }

        $employeeID = $employee->id;
        
        // Get form data as arrays
        $degrees       = $this->request->getPost("degree_name")    ?? [];
        $fieldsOfStudy = $this->request->getPost("field_of_study") ?? [];
        $institutions  = $this->request->getPost("institution")    ?? [];
        $startDates    = $this->request->getPost("start_date")     ?? [];
        $endDates      = $this->request->getPost("end_date")       ?? [];
        $cgpas         = $this->request->getPost("cgpa")           ?? [];

        // Basic array length validation
        $count = count($degrees);
        if (
            $count === 0 ||
            $count !== count($fieldsOfStudy) ||
            $count !== count($institutions) ||
            $count !== count($startDates) ||
            $count !== count($endDates) ||
            $count !== count($cgpas)
        ) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.invalidFormData", [lang("Hr.education")]));
                exit();
            }
            return redirect()->back()->with('error', lang("Bonfire.invalidFormData", [lang("Hr.education")]));
        }

        // Validate each row and collect errors (similar to save() method pattern)
        $validation = \Config\Services::validation();
        $rowsToInsert = [];
        $errors = [];
        $hasErrors = false;

        for ($i = 0; $i < $count; $i++) {
            $degree      = trim((string)($degrees[$i]       ?? ''));
            $field       = trim((string)($fieldsOfStudy[$i] ?? ''));
            $institution = trim((string)($institutions[$i]  ?? ''));
            $startDate   = trim((string)($startDates[$i]    ?? ''));
            $endDate     = trim((string)($endDates[$i]      ?? ''));
            $cgpa        = trim((string)($cgpas[$i]         ?? ''));

            // Skip completely empty rows
            if ($degree === '' && $field === '' && $institution === '' && $startDate === '' && $endDate === '' && $cgpa === '') {
                continue;
            }

            // Validation rules for each entry following the pattern from save()
            $validation->reset();
            $validation->setRules([
                'degree_name' => [
                    'label' => 'Qualification',
                    'rules' => 'required|min_length[2]|max_length[255]',
                ],
                'institution' => [
                    'label' => 'Institution',
                    'rules' => 'required|min_length[2]|max_length[255]',
                ],
                'start_date' => [
                    'label' => 'Start Date',
                    'rules' => 'required|valid_date',
                ],
                'end_date' => [
                    'label' => 'End Date',
                    'rules' => 'required|valid_date',
                ],
                'field_of_study' => [
                    'label' => 'Field of Study',
                    'rules' => 'permit_empty|max_length[255]',
                ],
                'cgpa' => [
                    'label' => 'CGPA',
                    'rules' => 'permit_empty|decimal|max_length[10]',
                ],
            ]);

            // Prepare data for validation
            $rowData = [
                'degree_name' => $degree,
                'institution' => $institution,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'field_of_study' => $field,
                'cgpa' => $cgpa,
            ];

            if (!$validation->run($rowData)) {
                $hasErrors = true;
                // Collect all validation errors for this entry
                $fieldErrors = $validation->getErrors();
                $errorMessages = [];
                
                // Map validation errors to user-friendly messages
                foreach ($fieldErrors as $field => $error) {
                    // Customize error messages for better UX
                    if ($field === 'degree_name') {
                        $errorMessages[] = 'Degree is required.';
                    } elseif ($field === 'institution') {
                        $errorMessages[] = 'Institution is required.';
                    } elseif ($field === 'start_date') {
                        $errorMessages[] = 'Start date is required and must be a valid date.';
                    } elseif ($field === 'end_date') {
                        $errorMessages[] = 'End date is required and must be a valid date.';
                    } elseif ($field === 'cgpa') {
                        $errorMessages[] = 'CGPA must be a valid decimal number.';
                    } elseif ($field === 'field_of_study') {
                        $errorMessages[] = 'Field of study exceeds maximum length.';
                    } else {
                        $errorMessages[] = $error;
                    }
                }
                
                $errors[] = implode( $errorMessages);
                continue;
            }

            // Additional business logic validation (like end_date > start_date)
            if (!empty($startDate) && !empty($endDate)) {
                $startDateTime = \DateTime::createFromFormat('Y-m-d', $startDate);
                $endDateTime = \DateTime::createFromFormat('Y-m-d', $endDate);
                
                if ($startDateTime && $endDateTime && $endDateTime < $startDateTime) {
                    $hasErrors = true;
                    $errors[] = "Entry " . ($i + 1) . ": End date must be after start date.";
                    continue;
                }
            }

            // If all validations pass, prepare for insertion
            $rowsToInsert[] = [
                "hash_id"        => $this->generateUniqueHashId(),
                "employee_id"    => $employeeID,
                "degree_name"    => $degree,
                "field_of_study" => $field !== '' ? $field : null,
                "institution"    => $institution,
                "start_date"     => $startDate,
                "end_date"       => $endDate,
                "cgpa"           => $cgpa !== '' ? $cgpa : null,
                "created_at"     => date("Y-m-d H:i:s"),
                "updated_at"     => date("Y-m-d H:i:s"),
            ];
        }

        // If there are validation errors, display them and stop (similar to save() pattern)
        if ($hasErrors || !empty($errors)) {
            $errorMsg = implode(" | ", $errors);
            if ($isHtmx) {
                // Display all errors (same pattern as save() method)
                foreach ($errors as $error) {
                    echo alert('danger', $error);
                }
                exit();
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        // Check if we have any valid rows to insert
        if (empty($rowsToInsert)) {
            $errorMsg = lang("Bonfire.invalidFormData", [lang("Hr.education")]);
            if ($isHtmx) {
                echo alert('danger', $errorMsg);
                exit();
            }
            return redirect()->back()->with('error', $errorMsg);
        }

        // Attempt to save all valid entries
        $success = true;
        $saveErrors = [];
        foreach ($rowsToInsert as $idx => $data) {
            if (!$this->educationHistoryModel->insert($data)) {
                $success = false;
                $saveErrors[] = lang("Bonfire.resourceNotSaved", [lang("Hr.education")]) . " (Entry " . ($idx + 1) . ")";
            }
        }

        $editUrl = $this->adminLink . "edit/" . $employee->hash_id;

        if ($success) {
            if ($isHtmx) {
                $alert = alert('primary', 'Education history added successfully.');
                $closeModal = '<div _="on load remove .show from #modal then remove .show from #modal-backdrop"></div>';
                $oobList = $this->renderEducationListFragment($hashId);
                
                return $this->response->setBody($alert . $closeModal . $oobList);
            }
            
            return redirect()
                ->to($editUrl)
                ->with('message', 'Education history added successfully.');
        }

        $errorMsg = implode("; ", $saveErrors) ?: lang("Bonfire.resourceNotSaved", [lang("Hr.education")]);

        if ($isHtmx) {
            echo alert('danger', $errorMsg);
            exit();
        }

        return redirect()
            ->to($editUrl)
            ->with('error', $errorMsg);
    }
    /**
     * Renders the education history list fragment for a given employee hash ID.
     * 
     * @param string $hashId The unique hash ID of the employee.
     * @return string The rendered HTML fragment of the education history list.
     */
    public function educationListEmployee($hash_id)
    {
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hash_id);

        if (!$employee) {
            return $this->response->setStatusCode(404);
        }

        $educationHistory = $this->educationHistoryModel->removeById($employee->id);

        $view = $this->viewPrefix . "employees/_education_history_employee_list";

        $data = [
            'hash_id'          => $hash_id,
            "employee"         => $employee,
            "educationHistory" => $educationHistory,
            "adminLink"        => $this->adminLink,
        ];

        $rendered = $this->render($view, $data);

        // Force no caching regardless of what render() returns
        if ($rendered instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $rendered
                ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->setHeader('Pragma', 'no-cache');
        }

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setBody((string) $rendered);
    }

    /**
     * Saves a new or existing employee record, including associated user data.
     *
     * @return RedirectResponse|void Redirects with success or error messages.
     * @throws ReflectionException If there is an issue with model operations.
     */
    public function save()
    {
        $employeeId = $this->request->getPost("id");
        $hashId     = $this->request->getPost("hash_id");

        $documentTypes = [
            "offer_letter",
            "permanent_letter",
            "police_certificate",
            "medical_certificate",
            "personal_guarantor",
            "experience_certificate",
        ];

        $currentUrl = $employeeId && $hashId ? $this->adminLink . "edit/" . $hashId : $this->adminLink . "new";
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

       if (!auth()->user()->can("employees.edit")) {
        if ($isHtmx) {
            echo alert('danger', lang("Bonfire.notAuthorized"));
            exit();
        }
        return redirect()
            ->to($currentUrl)
            ->with("error", lang("Bonfire.notAuthorized"));
        }

        $employee = $employeeId !== null ? $this->employeesModel->find($employeeId) : new Employee();

        		if ($employee === null) {
			echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
			exit();
		}

		$postData     = $this->request->getPost();

        $canEditRestrictedFields = auth()->user()->can('employees.edit_restricted_fields');
				$providedEmail = trim($postData["primary_email"] ?? '');

        if (array_key_exists('basic_salary', $postData)
            && (! array_key_exists('position_salary', $postData)
                || $postData['position_salary'] === null
                || $postData['position_salary'] === '')
        ) {
            $postData['position_salary'] = $postData['basic_salary'];
        }

		$userData = [
			"is_employee" => "yes",
			"active"      => 1,
        ];

        if (isset($postData["first_name"])) {
            $userData["first_name"] = $postData["first_name"];
        }

        if (isset($postData["last_name"])) {
            $userData["last_name"] = $postData["last_name"];
        }

        $randomEmail = null;
        if ($providedEmail !== '') {
            $userData["email"] = $providedEmail;
        } else {
            $randomEmail       = random_int(10000000, 99999999) . '@gmail.com';
            $userData["email"] = $randomEmail;
        }
        

        $validation = \Config\Services::validation();  

        $userRules = [
            "first_name"        => [
                "label" => "First name",
                "rules" => "required|min_length[2]|max_length[255]",
            ],
            "last_name"         => [
                "label" => "Last name",
                "rules" => "required|min_length[2]|max_length[255]",
            ],
            "grand_father_name" => [
                "label" => "Grand father name",
                "rules" => "required|min_length[2]|max_length[255]",
            ],

             'branch_id' => [
                'label' => 'Branch name',
                'rules' => 'required|is_natural_no_zero',
            ],            
            'department_id' => [
                'label' => 'Department name',
                'rules' => 'required|is_natural_no_zero',
            ],
            'hire_date' => [
                'label' => 'Hire date',
                'rules' => 'required|valid_date',
            ],

            'employment_status' => [
                'label' => 'Employment status',
                'rules' => 'required',
            ],

           
        ];

        if (!$this->validate($userRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        if ($employeeId === null) {
            $userData["username"] = $this->generateUniqueUsername(
                $userData["first_name"] ?? '',
                $userData["last_name"] ?? '',
            );

            $password             = bin2hex(random_bytes(8));
            $userData["password"] = $password;

            if (!$this->validate($userRules)) {
                if ($isHtmx) {
                    foreach ($this->validate($userRules)->getErrors() as $message) {
                        echo alert('danger', "$message");
                    }
                    exit();
                }
                return redirect()
                    ->to($currentUrl)
                    ->withInput()
                    ->with("errors", $this->validator->getErrors());
            }

            // Check for unique email
            $email    = $userData["email"];
            $isRandom = ($providedEmail === '');

            $identityModel = model(UserIdentityModel::class);

            while (true) {
                $existing = $identityModel->where(['type' => 'email_password', 'secret' => $email])->first();

                if (!$existing) {
                    break;
                }

                if (!$isRandom) {
                    echo alert('danger', 'Email already in use.');
                    exit();
                    return redirect()
                        ->to($currentUrl)
                        ->withInput()
                        ->with("error", "Email already in use.");
                }

                $email = random_int(10000000, 99999999) . '@gmail.com';
            }

            $userData["email"] = $email;

            $userId = $this->usersModel->insert($userData);

            if ($userId === false) {
                echo alert('danger', $this->usersModel->errors());
                    exit();
                return redirect()
                    ->to($currentUrl)
                    ->withInput()
                    ->with("errors", $this->usersModel->errors());
            }

            $user = $this->usersModel->find($userId);

            $postData["user_id"] = $userId;

            $identity = $user->getEmailIdentity();

            if ($identity === null) {
                helper("text");
                $user->createEmailIdentity([
                    "email"    => $userData["email"],
                    "password" => $password,
                ]);
            }
        } else {
            $user = $this->usersModel->find($employee->user_id);

            if ($user) {
                if (!$this->validate($userRules)) {
                    foreach ($validate->getErrors() as $message) {
                        echo alert('danger', "$message");
                    }
                    //echo alert('danger', $this->validator->getErrors());
                    exit();
                  
                }

                // For update, only check unique if changing email
                if (array_key_exists("email", $userData)) {
                    $identityModel = model(UserIdentityModel::class);
                    $existing      = $identityModel->where(['type' => 'email_password', 'secret' => $userData["email"]])->first();

                    if ($existing && $existing->user_id != $user->id) {
                         echo alert('danger', "Email already in use.");
                             exit();
                       
                    }
                }

                $this->usersModel->update($user->id, $userData);

                $identity = $user->getEmailIdentity();

                if ($identity) {
                    if ($providedEmail !== '') {
                        $identity->secret = $providedEmail;
                    }

                    if ($identity->hasChanged()) {
                        model(UserIdentityModel::class)->save($identity);
                    }
                }
            }
        }

        if (auth()->user()->can("users.edit")) {
            $groups = $postData["groups"] ?? ($employeeId === null ? ['employee_user'] : $user->getGroups());

            if (!auth()->user()->can("users.manage-admins")) {
                foreach ($groups as $key => $group) {
                    if (
                        !$user->inGroup($group) &&
                        in_array($group, ["admin", "superadmin"], true)
                    ) {
                        unset($groups[$key]);
                    }
                }

                foreach ($user->getGroups() as $group) {
                    if (
                        in_array($group, ["admin", "superadmin"], true) &&
                        !in_array($group, $groups, true)
                    ) {
                        $groups[] = $group;
                    }
                }
            }

            $user->syncGroups(...$groups);
        }

        $user->syncMeta($postData["meta"] ?? []);

        $languages = [];

        if (
            !empty($postData["languages"]["name"]) &&
            !empty($postData["languages"]["level"])
        ) {
            $languageNames  = $postData["languages"]["name"];
            $languageLevels = $postData["languages"]["level"];

            foreach ($languageNames as $index => $name) {
                if (!empty($name) && !empty($languageLevels[$index])) {
                    $languages[] = "{$name}:{$languageLevels[$index]}";
                }
            }
        }

        $postData["language"] = implode(",", $languages);

        if (
            isset($postData["supervisor_id"]) &&
            (!is_numeric($postData["supervisor_id"]) || $postData["supervisor_id"] == 0)
        ) {
            unset($postData["supervisor_id"]); // Remove invalid supervisor_id to preserve existing value
        } elseif (
            isset($postData["supervisor_id"]) &&
            $postData["supervisor_id"] > 0
        ) {
            // Validate supervisor_id exists in users table
            $supervisor = $this->usersModel->find($postData["supervisor_id"]);

            if (!$supervisor) {
                    echo alert('danger', "Invalid supervisor ID selected.");
                        exit();
               
            }
        }

        if ($employeeId !== null && ! $canEditRestrictedFields) {
            $postData['hire_date'] = $employee->hire_date;
            $postData['employment_status'] = $employee->employment_status;
            //$postData['basic_salary'] = $employee->basic_salary;
            $postData['position_salary'] = $employee->basic_salary;
            $postData['is_under_pension'] = $employee->is_under_pension;
            $postData['pension_rule_code'] = $employee->pension_rule_code;
        }

        $employee->fill($postData);

        if (!empty($postData['probation_end_date'])) {
            $employee->probation_end_date = $postData['probation_end_date'];
        } else {
            $employee->probation_end_date = null;   // clear → back to automatic
        }



        $employmentStatus = strtolower(trim((string) ($employee->employment_status ?? '')));

        if ($employmentStatus === 'terminated') {
            if (empty($employee->terminated_date)) {
                echo alert('danger', 'Termination date is required when employee is terminated.');
                exit();
            }
        }

        if ($employmentStatus === 'active' || $employmentStatus === 'probation') {
            $employee->terminated_date = null;
        }

        if (empty($employee->hash_id)) {
            $employee->hash_id         = $this->generateUniqueHashId();
            $employee->grand_father_name = $postData["grand_father_name"] ?? '---'; // Ensure required field is set

            $uniqueHash              = substr(md5(uniqid(mt_rand(), true)), 0, 5);
            $employeeCode            = 'EM_' . $uniqueHash;
            $employee->employee_code = $employeeCode;
        }

        if (
            empty($employee->date_of_birth) ||
            $employee->date_of_birth === "0000-00-00"
        ) {
            $employee->date_of_birth = null; // DB-friendly
        }

        if (empty($employee->hash_id)) {
            $employee->hash_id = $this->generateUniqueHashId();
        }

        // Generate employee number for new employees
        if (is_null($employee->employee_number)) {
            $employee->employee_number = $this->employeesModel->generateEmployeeNumber();
        }

        

        $validation = Services::validation();
        $validation->setRules(array_merge($this->employeesModel->validationRules, $employee->validationRules('meta'), [
            'branch_id'     => 'required|is_natural_no_zero',
            'department_id' => 'required|is_natural_no_zero',
            'hire_date' => 'required',
        ]));

        if (!$validation->run($employee->toArray())) {

            if ($isHtmx) {
                foreach ($validation->getErrors() as $field => $error) {
                    $friendlyMessage = $error; // default message

                    // Custom friendly messages for these two fields
                    if ($field === 'branch_id') {
                        $friendlyMessage = 'Branch is required.';
                    }
                    elseif ($field === 'department_id') {
                        $friendlyMessage = 'Department is required.';
                    }
                    elseif ($field === 'hire_date') {
                        $friendlyMessage = 'Hire date is required.';
                    }
                    // You can add more custom messages here if needed

                    echo alert('danger', $friendlyMessage);
                }
                exit();
            }

            // Non-HTMX fallback (unchanged)
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with("errors", $validation->getErrors());
        }


        // Save the employee - CI's Model handles insert vs update automatically
        if (
            $employee->hasChanged("first_name") ||
            $employee->hasChanged("middle_name") ||
            $employee->hasChanged("branch_id") ||
            $employee->hasChanged("department_id") ||
            $employee->hasChanged("last_name") ||
            $employee->hasChanged("gender") ||
            $employee->hasChanged("date_of_birth") ||
            $employee->hasChanged("nationality") ||
            $employee->hasChanged("physical_status") ||
            $employee->hasChanged("postal_address") ||
            $employee->hasChanged("telephone_number") ||
            $employee->hasChanged("company_id_number") ||
            $employee->hasChanged("pension_id_number") ||
            $employee->hasChanged("file_number") ||
            $employee->hasChanged("incident_ref_first_name") ||
            $employee->hasChanged("incident_ref_middle_name") ||
            $employee->hasChanged("incident_ref_last_name") ||
            $employee->hasChanged("incident_ref_city") ||
            $employee->hasChanged("incident_ref_woreda_kebele") ||
            $employee->hasChanged("incident_ref_home_number") ||
            $employee->hasChanged("incident_ref_pobox") ||
            $employee->hasChanged("incident_ref_telephone_number") ||
            $employee->hasChanged("spouse_first_name") ||
            $employee->hasChanged("spouse_middle_name") ||
            $employee->hasChanged("spouse_last_name") ||
            $employee->hasChanged("spouse_city") ||
            $employee->hasChanged("spouse_woreda_kebele") ||
            $employee->hasChanged("spouse_home_number") ||
            $employee->hasChanged("spouse_pobox") ||
            $employee->hasChanged("spouse_telephone_number") ||
            $employee->hasChanged("is_under_pension") ||
            $employee->hasChanged("job_title") ||
            $employee->hasChanged("probation_end_date") ||
            $employee->hasChanged("start_date") ||
            $employee->hasChanged("place_of_birth_region") ||
            $employee->hasChanged("place_of_birth_city") ||
            $employee->hasChanged("residual_city") ||
            $employee->hasChanged("residual_woreda_kebele") ||
            $employee->hasChanged("residual_home_number") ||
            $employee->hasChanged("residual_region") ||
            $employee->hasChanged("language") ||
            $employee->hasChanged("place_of_birth_woreda_kebele") ||
            $employee->hasChanged("employee_code") ||
            $employee->hasChanged("marital_status") ||
            $employee->hasChanged("hire_date") ||
            $employee->hasChanged("supervisor_id") ||
            $employee->hasChanged("contract_working_days") ||
            $employee->hasChanged("terminated_date") ||
            $employee->hasChanged("terminated_reason") ||
            $employee->hasChanged("grade") ||
            $employee->hasChanged("basic_salary") ||
            $employee->hasChanged("job_code") ||
            $employee->hasChanged("tin_number") ||
            $employee->hasChanged("cell_phone") ||
            $employee->hasChanged("notes") ||
            $employee->hasChanged("orientation") ||
            $employee->hasChanged("induction") ||
            $employee->hasChanged("about") ||
            $employee->hasChanged("photo") ||
            $employee->hasChanged("secondary_email") ||
            $employee->hasChanged("taxable_allowance") ||
            $employee->hasChanged("supervisor") ||
            $employee->hasChanged("employment_status") ||
            $employee->hasChanged("other_taxable_benefits") ||
            $employee->hasChanged("non_taxable_allowance") ||
            $employee->hasChanged("place_of_assignment") ||
            $employee->hasChanged("national_id_number") ||
            $employee->hasChanged("labour_union_member") ||
            $employee->hasChanged("provident_fund_plan_code") ||
            $employee->hasChanged("pension_rule_code") ||
            $employee->hasChanged("provident_fund_bank_account")
        ) {
            $this->employeesModel->save($employee);
        }

        if (!isset($employee->id) || !is_numeric($employee->id)) {
            $employee->id = $this->employeesModel->getInsertID();
            // Reload employee to get full data if needed
            $employee = $this->employeesModel->find($employee->id);
        }

        if ($employee->id) {
            $this->persistEmployeePosition((int) $employee->id, $postData);
            
            // Update future unapproved work entries if the employee is terminated
            if (strtolower(trim((string) ($employee->employment_status ?? ''))) === 'terminated' && !empty($employee->terminated_date)) {
                $workEntriesModel = new WorkEntriesModel();
                $workEntriesModel->where('employee_id', $employee->id)
                    ->where('date >', $employee->terminated_date)
                    ->where('status !=', 'Approved')
                    ->set([
                        'employment_status' => 'Terminated',
                        'timetable'         => 'OFF',
                        'on_duty'           => null,
                        'off_duty'          => null,
                        'clock_in'          => null,
                        'clock_out'         => null,
                        'normal'            => 0,
                        'real_time'         => 0,
                        'work_time'         => 0,
                        'calculated_hours'  => 0,
                        'normal_days'       => 0,
                        'is_weekend'        => 0,
                        'is_holiday'        => 0
                    ])
                    ->update();
            }
        }

        $userID  = auth()->user()->id;


        // Calculate and store annual leave balance for new employees if hire_date is set
        if ($employeeId === null && $employee->hire_date) {
            $annualType = $this->leaveTypeModel->getAnnualleave();

            if ($annualType) {
                $hireDate    = new \DateTime($employee->hire_date);
                $hireMonth   = (int) $hireDate->format('m');
                $hireYear    = (int) $hireDate->format('Y');

                $renewalMonth = (int) $annualType->renewed_date; // 1–12

                // Find the NEXT renewal date on or after hire date
                // If hire month <= renewal month in same year, renewal is this year
                // Otherwise, renewal is next year
                if ($hireMonth <= $renewalMonth) {
                    $nextRenewalYear = $hireYear;
                } else {
                    $nextRenewalYear = $hireYear + 1;
                }

                $nextRenewalDate = new \DateTime("{$nextRenewalYear}-{$renewalMonth}-01");

                // Total months in a cycle
                $totalMonths = 12;

                // Months from hire month to next renewal month (inclusive of renewal, exclusive of hire)
                // i.e. how many months the employee will WORK before first renewal
                if ($hireMonth <= $renewalMonth) {
                    $monthsRemaining = $renewalMonth - $hireMonth;
                } else {
                    $monthsRemaining = (12 - $hireMonth) + $renewalMonth;
                }

                // If hired exactly on renewal month → full balance
                if ($monthsRemaining === 0) {
                    $balance = $annualType->quantity;
                } else {
                    $balance = $annualType->quantity * ($monthsRemaining / $totalMonths);

                    // Custom rounding: round normally except .5 stays as .5
                    $integerPart = floor($balance);
                    $frac        = $balance - $integerPart;

                    if ($frac > 0.5) {
                        $balance = ceil($balance);
                    } elseif ($frac < 0.5) {
                        $balance = floor($balance);
                    } else {
                        $balance = $integerPart + 0.5; // keep .5
                    }
                }

                // Insert leave balance
                $leaveData = [
                    'employee_id'     => $employee->id,
                    'hash_id'         => $this->generateUniqueHashId(),
                    'leave_type_id'   => $annualType->id,
                    'current_balance' => $balance,
                    'data'            => $employee->hire_date,
                    'note'            => 'Initial annual leave balance',
                    'status'          => 'active',
                ];

                $this->leaveBalanceModel->insert($leaveData);
            }
        }

        $editUrl    = $this->adminLink . "edit/" . $employee->hash_id;
        $successMsg = lang("Bonfire.resourceSaved", [lang("Hr.employee")]);

        if ($isHtmx) {
            echo alert('primary', $successMsg);
            // This forces a FULL page load (prevents HTMX from injecting the edit page inside the new page)
            echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                  </script>';
            exit();
        }

        // Normal browser redirect (for non-HTMX submissions)
        return redirect()
            ->to($editUrl)
            ->with("message", $successMsg);
        
    }

    /**
     * Retrieves all holiday dates from the database.
     * 
     * @return array An array of holiday dates in 'Y-m-d' format.
     */
    private function getAllHolidayDates(): array
    {
        return array_column($this->holidaysModel->findAll(), 'date');
    }

    /**
     * Add N working days to a start date (PHP version).
     */
    private function addWorkingDaysPHP(DateTime $startDate, int $numWorkingDays, array $workingDays, array $holidays): DateTime
    {
        $date = clone $startDate;
        $date->modify('+1 day'); // start counting from the day after hire
        $added = 0;

        while ($added < $numWorkingDays) {
            $dayName = $date->format('D'); // Mon, Tue, etc.
            $dateStr = $date->format('Y-m-d');
            if (in_array($dayName, $workingDays) && !in_array($dateStr, $holidays)) {
                $added++;
            }
            if ($added < $numWorkingDays) {
                $date->modify('+1 day');
            }
        }
        return $date;
    }

    /**
     * Calculate working days between today and end date (PHP version).
     */
    private function calculateWorkingDaysLeftPHP(DateTime $today, DateTime $endDate, array $workingDays, array $holidays): int
    {
        $count = 0;
        $current = clone $today;
        $current->setTime(0, 0, 0);
        $end = clone $endDate;
        $end->setTime(0, 0, 0);

        if ($current <= $end) {
            // future – count from tomorrow
            $current->modify('+1 day');
            while ($current <= $end) {
                $dayName = $current->format('D');
                $dateStr = $current->format('Y-m-d');
                if (in_array($dayName, $workingDays) && !in_array($dateStr, $holidays)) {
                    $count++;
                }
                $current->modify('+1 day');
            }
        } else {
            // overdue – count backwards from yesterday
            $current->modify('-1 day');
            while ($current >= $end) {
                $dayName = $current->format('D');
                $dateStr = $current->format('Y-m-d');
                if (in_array($dayName, $workingDays) && !in_array($dateStr, $holidays)) {
                    $count--;
                }
                $current->modify('-1 day');
            }
        }
        return $count;
    }

    /**
     * Displays the details of a specific employee.
     *
     * @param string $hashId The unique hash ID of the employee.
     * @return RedirectResponse|string Redirects if employee not found, or renders the employee details view.
     */
    public function show($hashId)
    {
        $pdfService = new EmployeePdfService();

        if (!$hashId) {
            return redirect()
                ->to($this->adminLink . "/")
                ->with("error", "Missing employee identifier.");
        }

        $employee = $this->employeesModel
            ->withDeleted()
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->adminLink . "/")
                ->with("error", "Employee not found.");
        }

        $userId = $employee->user_id ?? null;
        $user = $this->users->find($userId);
        $departmentId = $employee->department_id ?? null;
        $branchId = $employee->branch_id ?? null;
        $departments = $this->departmentsModel->getDepartmentsName($departmentId);
        $branches = $this->branchesModel->getBranchsNames($branchId);

        $workExperiencesEmployee = $this->workExperiencesEmployeeModel->getByEmployeeID($employee->id);
        $educationHistory = $this->educationHistoryModel->getByEmployeeID($employee->id);
        $employeePositionsModel = new EmployeePositionsModel();
        $positionHistory = $employeePositionsModel->getHistory((int) $employee->id);

        $workExpPositionHistory = [];
        try {
            $dedupedWorkExpHistory = [];
            foreach (($positionHistory ?? []) as $assignment) {
                $keyParts = [
                    (string) ($assignment->position_title ?? ''),
                    (string) ($assignment->grade_code ?? ''),
                    (string) ($assignment->grade_name ?? ''),
                    (string) ($assignment->level_number ?? ''),
                    (string) ($assignment->salary ?? ''),
                    (string) ($assignment->start_date ?? ''),
                    (string) ($assignment->end_date ?? ''),
                ];
                $key = implode('|', $keyParts);

                $changedAt = $assignment->changed_at ?? null;
                $endDate   = $assignment->end_date ?? null;
                $startDate = $assignment->start_date ?? null;

                $ts = 0;
                if (! empty($changedAt)) {
                    $ts = (int) strtotime((string) $changedAt);
                } elseif (! empty($endDate)) {
                    $ts = (int) strtotime((string) $endDate);
                } elseif (! empty($startDate)) {
                    $ts = (int) strtotime((string) $startDate);
                }

                if (! isset($dedupedWorkExpHistory[$key]) || $ts >= (int) ($dedupedWorkExpHistory[$key]['ts'] ?? 0)) {
                    $dedupedWorkExpHistory[$key] = ['ts' => $ts, 'row' => $assignment];
                }
            }

            $workExpPositionHistory = array_values(array_map(static fn ($item) => $item['row'], $dedupedWorkExpHistory));
            usort($workExpPositionHistory, static function ($a, $b) {
                $aTs = ! empty($a->start_date ?? null) ? (int) strtotime((string) ($a->start_date)) : 0;
                $bTs = ! empty($b->start_date ?? null) ? (int) strtotime((string) ($b->start_date)) : 0;
                if ($aTs === $bTs) {
                    $aChanged = ! empty($a->changed_at ?? null) ? (int) strtotime((string) ($a->changed_at)) : 0;
                    $bChanged = ! empty($b->changed_at ?? null) ? (int) strtotime((string) ($b->changed_at)) : 0;
                    return $aChanged <=> $bChanged;
                }
                return $aTs <=> $bTs;
            });
        } catch (\Throwable $e) {
            $workExpPositionHistory = [];
        }

        $employeeBanks = [];
        try {
            $employeeBanks = $this->getEmployeeBanks((int) $employee->id);
        } catch (\Throwable $e) {
            $employeeBanks = [];
        }

        $employeeBenefits = [];
        try {
            $employeeBenefits = $this->getEmployeeBenefits((int) $employee->id);
        } catch (\Throwable $e) {
            $employeeBenefits = [];
        }

        $payrollHistory = [];
        try {
            $payrollHistory = $this->payrollSheetsModel->getEmployeeHistoryWithPeriod((int) $employee->id, 24);
        } catch (\Throwable $e) {
            $payrollHistory = [];
        }

        $changedByUsers = [];
        try {
            $changedByIds = [];
            foreach ($positionHistory as $assignment) {
                $id = $assignment->changed_by ?? null;
                if ($id !== null && $id !== '' && is_numeric($id)) {
                    $changedByIds[(int) $id] = true;
                }
            }

            $changedByIds = array_keys($changedByIds);

            if (! empty($changedByIds)) {
                $changedByUsers = $this->employeesModel->getUserFullNamesByIds($changedByIds);
            }
        } catch (\Throwable $e) {
            $changedByUsers = [];
        }

        $status = $employee->employment_status ?? "-";
        $badgeClass = "bg-success text-dark";
        $probationMessage = "";

        // Set badge class based on status
        switch ($status) {
            case "active":
                $badgeClass = "bg-success-subtle text-success-emphasis";
                break;
            case "pending":
                $badgeClass = "bg-warning-subtle text-warning-emphasis";
                break;
            case "probation":
                $badgeClass = "bg-info-subtle text-info-emphasis";
                break;
            case "terminated":
                $badgeClass = "bg-danger-subtle text-danger-emphasis";
                break;
            case "suspended":
                $badgeClass = "bg-dark-subtle text-dark-emphasis";
                break;
        }

        // ====================== UNIFIED PROBATION DAYS LEFT (WITH DATABASE UPDATE) ======================
        $workingDaysRaw = $this->companyWorkSettingsModel->getWorkingDaysArray();
        $workingDays    = array_map('trim', $workingDaysRaw);
        $holidays       = $this->getAllHolidayDates(); // array of 'Y-m-d'

        $daysLeft       = null;
        $isManualOverride = false;
        $statusChanged = false;

        // Only for employees with 'probation' status and hire_date
        if ($status === 'probation' && !empty($employee->hire_date)) {
            $today = new DateTime();
            $today->setTime(0, 0, 0);

            // 1. Manual probation_end_date? Use calendar days.
            if (!empty($employee->probation_end_date) && $employee->probation_end_date !== '0000-00-00') {
                $endDate = DateTime::createFromFormat('Y-m-d', $employee->probation_end_date);
                if ($endDate) {
                    $endDate->setTime(0, 0, 0);
                    $interval = $today->diff($endDate);
                    $daysLeft = $interval->days * ($interval->invert ? -1 : 1); // positive if future, negative if past
                    $isManualOverride = true;
                }
            }

            // 2. No manual date – use working days calculation
            if ($daysLeft === null) {
                $hireDateObj = DateTime::createFromFormat('Y-m-d', $employee->hire_date);
                if ($hireDateObj) {
                    $hireDateObj->setTime(0, 0, 0);
                    $isSupervisor = (trim($employee->supervisor ?? '') === 'Yes');
                    $totalWorkingDays = $isSupervisor ? 90 : 60;

                    $endDateObj = $this->addWorkingDaysPHP($hireDateObj, $totalWorkingDays, $workingDays, $holidays);
                    $daysLeft = $this->calculateWorkingDaysLeftPHP($today, $endDateObj, $workingDays, $holidays);
                }
            }

            // Build the message and optionally update status in the database
            if ($daysLeft !== null) {
                if ($daysLeft <= 0) {
                    // Update employee status to 'active' in the database
                    $updateData = [
                        'id' => $employee->id,
                        'employment_status' => 'active',
                        'status_updated_at' => date('Y-m-d H:i:s')
                    ];
                    if ($this->employeesModel->save($updateData)) {
                        $status = 'active';
                        $badgeClass = 'bg-success-subtle text-success-emphasis';
                        $probationMessage = ''; // clear any message
                        $statusChanged = true;
                    } else {
                        // Log error but keep local status as active for display
                        log_message('error', 'Failed to update employee status to active for ID ' . $employee->id);
                        $status = 'active';
                        $badgeClass = 'bg-success-subtle text-success-emphasis';
                        $probationMessage = '';
                    }
                } else {
                    $dayWord = $isManualOverride ? 'day' : 'working day';
                    $probationMessage = "
                        <div class='alert alert-info mt-3 d-inline-flex align-items-center gap-2' role='alert'>
                            <i data-lucide='calendar' style='width:18px;'></i>
                            <strong>Probation: {$daysLeft} {$dayWord}s remaining</strong>
                            " . ($isManualOverride ? "<small class='ms-2 text-warning'>• Manual end date</small>" : "") . "
                        </div>
                    ";
                }
            }
        }

        // If status changed to active, also update the leave balances if needed? (optional)
        if ($statusChanged) {
            // You can add logic here to grant annual leave if desired
        }

        $emplyeeID = $employee->id;

        // Load documents (unchanged)
        $employeeDocumentsByOwner = $this->documentsService->getDocumentsFor('employees', $emplyeeID);
        $allEmployeeDocuments = [];
        foreach ($employeeDocumentsByOwner as $doc) {
            if (! isset($doc->id)) {
                continue;
            }
            $allEmployeeDocuments[$doc->id] = $doc;
        }
        $allEmployeeDocuments = array_values($allEmployeeDocuments);

        $policeDocument = $this->findLatestDocumentByPrefix($allEmployeeDocuments, 'PC/AI/');
        $medicalDocument = $this->findLatestDocumentByPrefix($allEmployeeDocuments, 'MC/AI/');
        $personalGuarantorDocument = $this->findLatestDocumentByPrefix($allEmployeeDocuments, 'PG/AI/');
        $experienceDocuments = $this->findAllDocumentsByPrefix($allEmployeeDocuments, 'EL/AI/');

        $supervisorNumber = $employee->supervisor_id;

        if ($this->request->getGet("generate_pdf") == 1) {
            return $pdfService->generate($employee, $user, "offer_letter");
        }

        if ($this->request->getGet("generate_permanent") == 1) {
            return $pdfService->generate($employee, $user, "permanent_letter", $status);
        }

        $completedTrainings = $this->trainingAttendeeModel->getCompletedTrainingsByUserId($userId);
        $employeeLoans = [];
        $employeeLoanStats = [
            'total'      => 0,
            'active'     => 0,
            'paid'       => 0,
            'defaulted'  => 0,
            'principal'  => 0.0,
        ];

        try {
            $loansModel = $this->loansModel;
            $employeeLoans = $loansModel->getLoansWithEmployeeDetails((int) $employee->id);
            if (! empty($employeeLoans)) {
                $employeeLoanStats['total'] = count($employeeLoans);
                foreach ($employeeLoans as $loan) {
                    $loanStatus = $loan['status'] ?? null;
                    if ($loanStatus === 'Active') {
                        $employeeLoanStats['active']++;
                    } elseif ($loanStatus === 'Paid') {
                        $employeeLoanStats['paid']++;
                    } elseif ($loanStatus === 'Defaulted') {
                        $employeeLoanStats['defaulted']++;
                    }
                    $employeeLoanStats['principal'] += (float) ($loan['principal_amount'] ?? 0);
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        if ($supervisorNumber !== null && $supervisorNumber != 0) {
            $supervisorID = $this->users->where("users.id", $supervisorNumber)->first();
            $supervisor = $supervisorID->first_name . " " . $supervisorID->last_name;
        } else {
            $supervisor = "N/B";
        }

        $employeeJobTitle = $this->employeesModel->getLatestPositionTitle($emplyeeID);

        $latestExit = null;
        $latestExitInterview = null;
        try {
            $exitsModel = new ExitsModel();
            $latestExit = $exitsModel
                ->where('employee_id', (int) $employee->id)
                ->orderBy('requested_at', 'DESC')
                ->first();
            if (! $latestExit) {
                $latestExit = $exitsModel
                    ->where('employee_id', (int) $employee->id)
                    ->orderBy('id', 'DESC')
                    ->first();
            }
            if ($latestExit && ! empty($latestExit['id'])) {
                $exitInterviewsModel = new ExitInterviewsModel();
                $latestExitInterview = $exitInterviewsModel
                    ->where('employee_exit_id', (int) $latestExit['id'])
                    ->orderBy('id', 'DESC')
                    ->first();
            }
        } catch (\Throwable $e) {
            $latestExit = null;
            $latestExitInterview = null;
        }

        $view = $this->viewPrefix . "employees/show";
        $data = [
            "policeDocument" => $policeDocument,
            "supervisor" => $supervisor,
            "medicalDocument" => $medicalDocument,
            "personalGuarantorDocument" => $personalGuarantorDocument,
            "experienceDocuments" => $experienceDocuments,
            "employee" => $employee,
            "user" => $user,
            "educationHistory" => $educationHistory,
            "workExperiencesEmployee" => $workExperiencesEmployee,
            "departments" => $departments,
            "branches" => $branches,
            "adminLink" => $this->adminLink,
            "status" => $status,
            "badgeClass" => $badgeClass,
            "probationMessage" => $probationMessage,
            "completedTrainings" => $completedTrainings ?? [],
            'positionHistory' => $positionHistory,
            'workExpPositionHistory' => $workExpPositionHistory,
            'changedByUsers' => $changedByUsers,
            'employeeJobTitle' => $employeeJobTitle,
            'employeeLoans' => $employeeLoans,
            'employeeLoanStats' => $employeeLoanStats,
            'latestExit' => $latestExit,
            'latestExitInterview' => $latestExitInterview,
            'employeeBanks' => $employeeBanks,
            'employeeBenefits' => $employeeBenefits,
            'payrollHistory' => $payrollHistory,
        ];

        return $this->render($view, $data);
    }

    /**
     * Add N working days (PHP version of the JS function used in list view)
     */
   // private function addWorkingDaysPHP(DateTime $startDate, int $numWorkingDays, array $workingDaysList): DateTime
    //{
    //    $date  = clone $startDate;
    //    $added = 0;

        // Hire date itself counts as day 1 if it's a working day
    //    $startDayName = $date->format('D'); // Mon, Tue, Wed...
    //    if (in_array($startDayName, $workingDaysList)) {
    //        $added = 1;
    //    }

    //    while ($added < $numWorkingDays) {
    //        $date->modify('+1 day');
    //        $dayName = $date->format('D');
    //        if (in_array($dayName, $workingDaysList)) {
    //            $added++;
    //       }
    //    }
    //    return $date;
    //}

    /**
     * Count remaining working days from tomorrow until end date (inclusive)
     */
    //private function calculateWorkingDaysLeftPHP(DateTime $today, DateTime $endDate, array $workingDaysList): int
    //{
    //  if ($endDate < $today) {
    //      return 0;
    // }

    //  $count   = 0;
    //  $current = clone $today;
    //  $current->modify('+1 day');   // start counting from tomorrow

    //  $end = clone $endDate;

    // while ($current <= $end) {
    //     $dayName = $current->format('D');
    //     if (in_array($dayName, $workingDaysList)) {
    //         $count++;
    //    }
    //    $current->modify('+1 day');
    // }
    // return $count;
    // }

 public function payslipModal(string $hashId)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee       = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return $this->response->setStatusCode(404)->setBody('Employee not found');
        }

        helper('form');

        $defaultEndDate   = date('Y-m-d');
        $defaultStartDate = date('Y-m-d', strtotime('-1 month', strtotime($defaultEndDate)));

        return $this->render($this->viewPrefix . 'employees/_payslip_modal', [
            'employee'         => $employee,
            'adminLink'        => $this->adminLink,
            'defaultStartDate' => $defaultStartDate,
            'defaultEndDate'   => $defaultEndDate,
        ]);
    }
   public function generatePayslip(string $hashId)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee       = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return $this->response->setStatusCode(404)->setBody('Employee not found');
        }

        $startDate = $this->request->getPost('start_date');
        $endDate   = $this->request->getPost('end_date');
        $errors = [];

        if (empty($startDate)) {
            $errors['start_date'] = 'Start date is required.';
        }

        if (empty($endDate)) {
            $errors['end_date'] = 'End date is required.';
        }

        if (empty($errors)) {
            try {
                $start = new \DateTime($startDate);
                $end   = new \DateTime($endDate);

                if ($end < $start) {
                    $errors['end_date'] = 'End date must be on or after start date.';
                }
            } catch (\Exception $e) {
                $errors['start_date'] = 'Invalid date format.';
            }
        }

        if (! empty($errors)) {
            helper('form');

            return $this->render($this->viewPrefix . '_payslip_modal', [
                'employee'         => $employee,
                'adminLink'        => $this->adminLink,
                'defaultStartDate' => $startDate ?: date('Y-m-d'),
                'defaultEndDate'   => $endDate ?: date('Y-m-d'),
                'errors'           => $errors,
            ]);
        }

        $db = \Config\Database::connect();

        $builder = $db->table('payroll_sheets ps')
            ->select('ps.*, pp.period_name, pp.start_date, pp.end_date')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('ps.employee_id', $employee->id)
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->orderBy('pp.start_date', 'ASC');

        $sheets = $builder->get()->getResult();

        $companyModel = new CompanyModel();
        $company      = $companyModel->first();

        return $this->render($this->viewPrefix . 'employees/_payslip_preview', [
            'employee'  => $employee,
            'company'   => $company,
            'sheets'    => $sheets,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function payslipPrint(string $hashId)
    {
        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee       = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return $this->response->setStatusCode(404)->setBody('Employee not found');
        }

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        if (empty($startDate) || empty($endDate)) {
            return redirect()->to($this->adminLink . 'show/' . esc($hashId))->with('error', 'Invalid date range.');
        }

        $db = \Config\Database::connect();

        $builder = $db->table('payroll_sheets ps')
            ->select('ps.*, pp.period_name, pp.start_date, pp.end_date')
            ->join('payroll_periods pp', 'pp.id = ps.payroll_period_id')
            ->where('ps.employee_id', $employee->id)
            ->where('pp.start_date >=', $startDate)
            ->where('pp.end_date <=', $endDate)
            ->orderBy('pp.start_date', 'ASC');

        $sheets = $builder->get()->getResult();

        $companyModel = new CompanyModel();
        $company      = $companyModel->first();

        return $this->render($this->viewPrefix . 'employees/_payslip_print', [
            'employee'  => $employee,
            'company'   => $company,
            'sheets'    => $sheets,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'adminLink' => $this->adminLink,
        ]);
    }
          
     /**
     * display import module
     * 
     * @return 
     */
    public function importEmployeeShow()
    {
        helper("form");

        $data = [
            "adminLink" => $this->adminLink,
        ];
        $view = $this->viewPrefix . "employees/_import";
        return $this->render($view, $data);
    }

    /**
     * Create employee and user using CSV or XLSX file
     * 
     * @return Redirect Response 
     */
    public function import()
    {
        if (!auth()->user()->can("employees.edit")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $file = $this->request->getFile('upload_file'); // Assume the input name is 'upload_file'

        if (!$file || !$file->isValid()) {
            echo alert('danger', "No valid file uploaded.");
            exit();
        }

        $extension = strtolower($file->getExtension());
        if (!in_array($extension, ['csv', 'xlsx'])) {
            echo alert('danger', "Unsupported file format. Only CSV or XLSX files are allowed. (XLS not supported without external libraries.)");
            exit();
        }

        try {
            $filePath = $file->getTempName();
            $rows = [];

            if ($extension === 'csv') {
                // Native CSV parsing
                $handle = fopen($filePath, 'r');
                if ($handle === false) {
                    throw new \Exception("Failed to open CSV file.");
                }
                $tempRows = [];
                while (($row = fgetcsv($handle)) !== false) {
                    $tempRows[] = $row;
                }
                fclose($handle);

                $header = array_shift($tempRows);
                // Normalize header keys: remove parenthetical notes, lowercase, replace spaces with underscores
                foreach ($header as &$h) {
                    // Remove parenthetical notes
                    $h = preg_replace('/\s*\(.*?\)\s*/', '', $h);
                    // Then normalize
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                // Recombine rows with headers
                foreach ($tempRows as $row) {
                    // Pad if necessary
                    $row = array_pad($row, count($header), '');
                    $rows[] = array_combine($header, $row);
                }

            } elseif ($extension === 'xlsx') {
                // Native XLSX parsing using ZipArchive and SimpleXML
                $zip = new \ZipArchive();
                if ($zip->open($filePath) !== true) {
                    throw new \Exception("Failed to open XLSX file.");
                }

                // Extract shared strings
                $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
                if ($sharedStringsXml === false) {
                    throw new \Exception("Invalid XLSX file: missing sharedStrings.xml.");
                }
                $strings = simplexml_load_string($sharedStringsXml);
                if ($strings === false) {
                    throw new \Exception("Failed to parse sharedStrings.xml.");
                }
                $stringArr = [];
                foreach ($strings->si as $si) {
                    $stringArr[] = (string) $si->t;
                }

                // Extract worksheet data (assuming sheet1.xml, first sheet only)
                $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                if ($sheetXml === false) {
                    throw new \Exception("Invalid XLSX file: missing sheet1.xml.");
                }
                $sheet = simplexml_load_string($sheetXml);
                if ($sheet === false) {
                    throw new \Exception("Failed to parse sheet1.xml.");
                }

                // Parse rows with column indices
                $tempRows = [];
                foreach ($sheet->sheetData->row as $xmlRow) {
                    $rowData = [];
                    foreach ($xmlRow->c as $c) {
                        $attr = $c->attributes();
                        $ref = (string) $attr['r']; // e.g., "C3"
                        preg_match('/([A-Z]+)(\d+)/', $ref, $matches);
                        $colLetter = $matches[1];
                        $colIndex = 0;
                        for ($i = 0; $i < strlen($colLetter); $i++) {
                            $colIndex = $colIndex * 26 + (ord(strtoupper($colLetter[$i])) - ord('A') + 1);
                        }
                        $colIndex--; // 0-based index
                        if (isset($attr['t']) && $attr['t'] == 's') {
                            $index = (int) $c->v;
                            $value = isset($stringArr[$index]) ? $stringArr[$index] : '';
                        } else {
                            $value = (string) $c->v;
                        }
                        $rowData[$colIndex] = $value;
                    }
                    $tempRows[] = $rowData;
                }
                $zip->close();

                // Determine max columns
                $maxCols = 0;
                foreach ($tempRows as $r) {
                    if (!empty($r)) {
                        $maxCols = max($maxCols, max(array_keys($r)) + 1);
                    }
                }

                // Fill sparse rows
                for ($i = 0; $i < count($tempRows); $i++) {
                    $full = array_fill(0, $maxCols, '');
                    foreach ($tempRows[$i] as $k => $v) {
                        $full[$k] = trim($v); // Trim here for cleanliness
                    }
                    $tempRows[$i] = $full;
                }

                // First row is header
                $header = array_shift($tempRows);
                // Normalize header keys: remove parenthetical notes, lowercase, replace spaces with underscores
                foreach ($header as &$h) {
                    // Remove parenthetical notes
                    $h = preg_replace('/\s*\(.*?\)\s*/', '', $h);
                    // Then normalize
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                // Recombine data rows with headers
                foreach ($tempRows as $row) {
                    $rows[] = array_combine($header, $row);
                }
            }

            // Now process the $rows as before (array of associative arrays)
            $successCount = 0;
            $errorMessages = [];
            $rowIndex = 2; // Start from row 2 (after header)

            foreach ($rows as $data) {
                if (empty(trim(implode('', array_values($data))))) {
                    $rowIndex++;
                    continue;
                }

                // Map to postData keys using normalized headers
                $postData = [];
                $postData['first_name'] = trim($data['first_name'] ?? '');
                $postData['last_name'] = trim($data['last_name'] ?? '');
                $postData['grand_father_name'] = trim($data['grand_father_name'] ?? '---');
                $postData['primary_email'] = trim($data['email'] ?? '');
                $postData['telephone_number'] = trim($data['telephone_number'] ?? '');
                $postData['gender'] = trim($data['gender'] ?? '');
                $postData['date_of_birth'] = trim($data['date_of_birth'] ?? '');
                $postData['hire_date'] = trim($data['hire_date'] ?? '');

                // Proceed with user and employee creation (mimicking save() logic for new entries)
                $employeeId = null;
                $employee = new Employee();

                $providedEmail = $postData["primary_email"];
                $userData = [
                    "is_employee" => "yes",
                    "active" => 1,
                    "first_name" => $postData["first_name"],
                    "last_name" => $postData["last_name"],
                ];

                $randomEmail = null;
                if ($providedEmail !== '') {
                    $userData["email"] = $providedEmail;
                } else {
                    $randomEmail = random_int(10000000, 99999999) . '@gmail.com';
                    $userData["email"] = $randomEmail;
                }

                $userRules = [
                    "first_name" => "required|min_length[2]|max_length[255]",
                    "last_name" => "required|min_length[2]|max_length[255]",
                    //"grand_father_name" => "min_length[2]|max_length[255]",
                    "primary_email" => "permit_empty|valid_email",
                ];

                $validator = Services::validation();
                $validator->setRules($userRules);
                if (!$validator->run($postData)) {
                    $errorMessages[] = "Row {$rowIndex}: " . implode(', ', $validator->getErrors());
                    $rowIndex++;
                    continue;
                }

                $userData["username"] = $this->generateUniqueUsername(
                    $userData["first_name"],
                    $userData["last_name"],
                );
                $password = bin2hex(random_bytes(8));
                $userData["password"] = $password;

                // Check for unique email
                $email = $userData["email"];
                $isRandom = ($providedEmail === '');
                $identityModel = model(UserIdentityModel::class);
                while (true) {
                    $existing = $identityModel->where(['type' => 'email_password', 'secret' => $email])->first();
                    if (!$existing) {
                        break;
                    }
                    if (!$isRandom) {
                        $errorMessages[] = "Row {$rowIndex}: Email already in use.";
                        $rowIndex++;
                        continue 2; // Skip to next row
                    }
                    $email = random_int(10000000, 99999999) . '@gmail.com';
                }
                $userData["email"] = $email;

                $userId = $this->usersModel->insert($userData);
                if ($userId === false) {
                    $errorMessages[] = "Row {$rowIndex}: " . implode(', ', $this->usersModel->errors());
                    $rowIndex++;
                    continue;
                }

                $user = $this->usersModel->find($userId);
                $postData["user_id"] = $userId;

                $identity = $user->getEmailIdentity();
                if ($identity === null) {
                    helper("text");
                    $user->createEmailIdentity([
                        "email" => $userData["email"],
                        "password" => $password,
                    ]);
                }

                $groups = ['employee_user'];
                if (auth()->user()->can("users.manage-admins")) {
                    // Additional group logic if needed, but skipping for import
                }
                $user->syncGroups(...$groups);

                $user->syncMeta($postData["meta"] ?? []);

                // Languages (not in file, so empty)
                $postData["language"] = '';

                // Handle supervisor_id (not in file, unset)
                unset($postData["supervisor_id"]);

                $employee->fill($postData);
                $employee->hash_id = $this->generateUniqueHashId();
                $employee->grand_father_name = $postData["grand_father_name"] ?? '---';
                $uniqueHash = substr(md5(uniqid(mt_rand(), true)), 0, 5);
                $employee->employee_code = 'EM_' . $uniqueHash;
                $employee->physical_status = 'fit';

                if (empty($employee->date_of_birth) || $employee->date_of_birth === "0000-00-00") {
                    $employee->date_of_birth = $this->date;
                }

                if (empty($employee->hire_date) || $employee->hire_date === "0000-00-00") {
                    $employee->hire_date = $this->date;
                }

                // Generate employee number
                if (is_null($employee->employee_number)) {
                    $employee->employee_number = $this->employeesModel->generateEmployeeNumber();
                }

                // Employee validation (adjust rules as needed for import)
                $validation = Services::validation();
                $validation->setRules(array_merge($this->employeesModel->validationRules, $employee->validationRules('meta'), [
                    // enter validation 
                ]));

                if (!$validation->run($employee->toArray())) {
                    $errorMessages[] = "Row {$rowIndex}: " . implode(', ', $validation->getErrors());
                    $rowIndex++;
                    continue;
                }

                // Save employee
                $this->employeesModel->save($employee);

                if (!isset($employee->id) || !is_numeric($employee->id)) {
                    $employee->id = $this->employeesModel->getInsertID();
                }

                $successCount++;
                $rowIndex++;
            }

            $message = "Imported {$successCount} employees successfully.";
            if (!empty($errorMessages)) {
                $message .= " Errors: " . implode('; ', $errorMessages);
            }

            echo alert('primary', $message);

        } catch (\Exception $e) {
            echo alert('warning', $message);  
        }
    }


    //process employee leave amount and status
    private function processEmployeeStatusAndLeave(
        $employee,
        $employeesModel,
        $leaveBalanceModel,
        $leaveTypeModel
    ) {
        $status = $employee->employment_status ?? "probation";
        $badgeClass = "bg-success-subtle text-success-emphasis";
        $probationMessage = "";

        if ($status !== "probation" || empty($employee->hire_date)) {
            return [
                "status" => $status,
                "badgeClass" => $badgeClass,
                "probationMessage" => $probationMessage,
            ];
        }

        try {
            $startDate = new DateTime($employee->hire_date);
            $currentDate = new DateTime();

            $isSupervisor =
                isset($employee->supervisor) &&
                strcasecmp($employee->supervisor, "yes") === 0;
            $probationDays = $isSupervisor ? 90 : 60;
            $endDate = clone $startDate;
            $endDate->add(new DateInterval("P{$probationDays}D"));

            $interval = $currentDate->diff($endDate);
            $daysRemaining = $interval->invert
                ? -$interval->days
                : $interval->days;

            log_message(
                "debug",
                sprintf(
                    "Employee ID %d: hire_date=%s, startDate=%s, endDate=%s, daysRemaining=%d",
                    $employee->id,
                    $employee->hire_date,
                    $startDate->format("Y-m-d"),
                    $endDate->format("Y-m-d"),
                    $daysRemaining,
                ),
            );

            if ($daysRemaining > 10) {
                return [
                    "status" => $status,
                    "badgeClass" => $badgeClass,
                    "probationMessage" => $probationMessage,
                ];
            }

            if ($daysRemaining <= 10 && $daysRemaining > 0) {
                return [
                    "status" => $status,
                    "badgeClass" => "bg-warning-subtle text-warning-emphasis",
                    "probationMessage" => "<div class='alert alert-warning mt-3' role='alert'>
                            <i data-lucide='alert-triangle' class='me-2' style='width:16px;'></i>
                            Warning: Only {$daysRemaining} days remaining in probation period. Please schedule performance evaluation.
                        </div>",
                ];
            }

            $currentDateTime = $currentDate->format("Y-m-d H:i:s");
            $data = [
                "id" => $employee->id,
                "employment_status" => "active",
                "status_updated_at" => $currentDateTime,
            ];

            if (!$this->employeesModel->save($data)) {
                throw new Exception(
                    "Failed to update employee status: " .
                    json_encode($this->employeesModel->errors()),
                );
            }

            $status = "active";
            $badgeClass = "bg-success-subtle text-success-emphasis";
            $probationMessage = "<div class='alert alert-success mt-3' role='alert'>
                    <i data-lucide='check-circle' class='me-2' style='width:16px;'></i>
                    Probation period has ended. Employee status updated to Active.
                </div>";

            return [
                "status" => $status,
                "badgeClass" => $badgeClass,
                "probationMessage" => $probationMessage,
            ];
        } catch (Exception $e) {
            $errorMessage =
                "Error processing employee ID {$employee->id}: " .
                $e->getMessage();
            log_message("error", $errorMessage);
            return [
                "status" => $status,
                "badgeClass" => "bg-danger-subtle text-danger-emphasis",
                "probationMessage" => "<div class='alert alert-danger mt-3' role='alert'>
                        <i data-lucide='alert-circle' class='me-2' style='width:16px;'></i>
                        {$errorMessage}
                    </div>",
            ];
        }
    }
          //serch for employee supervisor
    public function search(): ResponseInterface
    {
        $this->userModel = new UserModel();
        $searchQuery = trim($this->request->getPost("employee_search") ?? "");

        // Build the base query for employees only
        $builder = $this->userModel
            ->select(
                "users.id, users.first_name, users.last_name, employees.employee_code",
            )
            ->join("employees", "employees.user_id = users.id", "left");

        if (!empty($searchQuery)) {
            $builder
                ->groupStart()
                ->like("users.first_name", $searchQuery, "both", true)
                ->orLike("users.last_name", $searchQuery, "both", true)
                ->orLike("employees.employee_code", $searchQuery, "both", true)
                ->groupEnd();
        }

        // Limit results for performance (e.g., top 50 matches)
        $employees = $builder->limit(50)->findAll();

        // Render the employee list as HTML fragment
        $output = "";
        if (empty($employees)) {
            $output .=
                '<li class="dropdown-item text-center text-muted py-2">No employees found</li>';
        } else {
            foreach ($employees as $employee) {
                $fullName = trim(
                    ($employee->first_name ?? "") .
                    " " .
                    ($employee->last_name ?? ""),
                );
                $output .=
                    '
                <li>
                    <a class="dropdown-item select-employee" href="#" data-value="' .
                    esc($employee->id) .
                    '" data-text="' .
                    esc($fullName) .
                    '">
                        <div class="fw-bold">' .
                    esc($fullName) .
                    '</div>
                        <small class="text-muted d-block">' .
                    esc($employee->employee_code ?? "N/A") .
                    '</small>
                    </a>
                </li>';
            }
        }

        return $this->response->setBody($output);
    }
    // adding document for employee other attachment
    public function addDocument($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        helper("form");
        return $this->render($this->viewPrefix . "/employees/_add_attachment", [
            "employee" => $employee,
            "adminLink" => $this->adminLink,
            "documentTypes" => $this->documentTypeModel
                ->orderBy("name", "ASC")
                ->findAll(),
        ]);
    }


    //adding employee medical document
    public function addMedicalDocument($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "/employees/_add_medical_attachment",
            [
                "employee" => $employee,
                "adminLink" => $this->adminLink,
                "documentTypes" => $this->documentTypeModel
                    ->orderBy("name", "ASC")
                    ->findAll(),
            ],
        );
    }

    public function workExperienceLetterModal(string $hashId)
    {
        if ($hashId === '') {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee identifier.');
        }

        $employeesModel = model($this->modelPrefix . 'EmployeesModel');
        $employee       = $employeesModel->where('employees.hash_id', $hashId)->first();

        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Employees.employee')]));
        }

        $users   = new UserModel();
        $user    = $users->find($employee->user_id ?? null);
        $company = (new CompanyModel())->first();

        $employeePositionsModel = new EmployeePositionsModel();
        $positionHistory        = $employeePositionsModel->getHistory((int) $employee->id);

        $workExpPositionHistory = [];
        try {
            $dedupedWorkExpHistory = [];
            foreach (($positionHistory ?? []) as $assignment) {
                $keyParts = [
                    (string) ($assignment->position_title ?? ''),
                    (string) ($assignment->department_name ?? ''),
                ];
                $key = implode('|', $keyParts);

                $changedAt = $assignment->changed_at ?? null;
                $endDate   = $assignment->end_date ?? null;
                $startDate = $assignment->start_date ?? null;

                $ts = 0;
                if (! empty($changedAt)) {
                    $ts = (int) strtotime((string) $changedAt);
                } elseif (! empty($endDate)) {
                    $ts = (int) strtotime((string) $endDate);
                } elseif (! empty($startDate)) {
                    $ts = (int) strtotime((string) $startDate);
                }

                if (! isset($dedupedWorkExpHistory[$key])) {
                    $dedupedWorkExpHistory[$key] = ['ts' => $ts, 'row' => $assignment];
                } else {
                    // Merge: keep earliest start date and latest end date
                    $existing = $dedupedWorkExpHistory[$key]['row'];
                    $existingStartDate = $existing->start_date ?? null;
                    $existingEndDate = $existing->end_date ?? null;
                    $newStartDate = $assignment->start_date ?? null;
                    $newEndDate = $assignment->end_date ?? null;

                    // Update start date if new one is earlier
                    if (! empty($newStartDate) && (empty($existingStartDate) || strtotime($newStartDate) < strtotime($existingStartDate))) {
                        $existing->start_date = $newStartDate;
                    }

                    
                    if (empty($newEndDate)) {
                        // New entry has no end date (current), so merged should have no end date
                        $existing->end_date = null;
                    } elseif (! empty($newEndDate) && (empty($existingEndDate) || strtotime($newEndDate) > strtotime($existingEndDate))) {
                        // New entry has a later end date
                        $existing->end_date = $newEndDate;
                    }

                    // Keep the most recent timestamp
                    if ($ts >= (int) ($dedupedWorkExpHistory[$key]['ts'] ?? 0)) {
                        $dedupedWorkExpHistory[$key]['ts'] = $ts;
                    }
                }
            }

            $workExpPositionHistory = array_values(array_map(static fn ($item) => $item['row'], $dedupedWorkExpHistory));
            usort($workExpPositionHistory, static function ($a, $b) {
                $aTs = ! empty($a->start_date ?? null) ? (int) strtotime((string) ($a->start_date)) : 0;
                $bTs = ! empty($b->start_date ?? null) ? (int) strtotime((string) ($b->start_date)) : 0;
                if ($aTs === $bTs) {
                    $aChanged = ! empty($a->changed_at ?? null) ? (int) strtotime((string) ($a->changed_at)) : 0;
                    $bChanged = ! empty($b->changed_at ?? null) ? (int) strtotime((string) ($b->changed_at)) : 0;
                    return $aChanged <=> $bChanged;
                }
                return $aTs <=> $bTs;
            });
        } catch (\Throwable $e) {
            $workExpPositionHistory = [];
        }

        if (empty($positionHistory)) {
            return redirect()->to($this->adminLink . 'show/' . $hashId)
                ->with('error', 'No internal position history available for this employee.');
        }

        $employeeName      = trim(($employee->first_name ?? '') . ' ' . ($employee->father_name ?? '') . ' ' . ($employee->last_name ?? ''));
        $employeeFirstName = $employee->first_name ?? $employeeName;

        $employeeAddressParts = array_filter([
            $employee->residual_city ?? null,
            $employee->residual_region ?? null,
            $employee->residual_woreda_kebele ?? null,
        ]);
        $employeeAddress = implode(', ', $employeeAddressParts);

        $employeePhone = '';
        if (! empty($employee->cell_phone)) {
            $employeePhone = '+251 ' . $employee->cell_phone;
        } elseif (! empty($employee->telephone_number)) {
            $employeePhone = '+251 ' . $employee->telephone_number;
        }

        $employeeEmail = $user->email ?? ($employee->secondary_email ?? '');

        $overallStart = null;
        $overallEnd   = null;

        foreach ($workExpPositionHistory as $assignment) {
            if (! empty($assignment->start_date) && ($overallStart === null || strtotime($assignment->start_date) < strtotime($overallStart))) {
                $overallStart = $assignment->start_date;
            }

            if (! empty($assignment->end_date) && ($overallEnd === null || strtotime($assignment->end_date) > strtotime($overallEnd))) {
                $overallEnd = $assignment->end_date;
            }
        }

        if ($overallEnd === null && (($employee->employment_status ?? null) === 'terminated') && ! empty($employee->terminated_date)) {
            $overallEnd = $employee->terminated_date;
        }

        $overallStartText = $overallStart ? date('M Y', strtotime($overallStart)) : '';
        $overallEndText   = $overallEnd ? date('M Y', strtotime($overallEnd)) : 'Present';

        $letterDate = date('M d, Y');

        // Set pronouns based on employee gender
        $gender = strtolower(trim((string) ($employee->gender ?? '')));
        if ($gender == 'male') {
            $employeePronounSubject    = 'he';
            $employeePronounPossessive = 'his';
        } elseif ($gender == 'female') {
            $employeePronounSubject    = 'she';
            $employeePronounPossessive = 'her';
        } else {
            $employeePronounSubject    = 'they';
            $employeePronounPossessive = 'their';
        }

        $companyName    = $company->company_name ?? 'Company Name';
        $signatoryName  = $company->general_manager_name ?? 'HR Manager';
        $signatoryTitle = 'General Manager';

        $companyLogoUrl = '';
        if ($company && ! empty($company->logo)) {
            $normalizedLogo = str_replace('\\', '/', trim((string) $company->logo, "\\/"));
            if (strpos($normalizedLogo, 'public/') === 0) {
                $normalizedLogo = substr($normalizedLogo, strlen('public/'));
            }

            if ($normalizedLogo !== '') {
                $companyLogoUrl = base_url($normalizedLogo);
            }
        }

        $companyAddressParts = array_filter([
            $company->address ?? null,
            $company->subcity ?? null,
            $company->woreda ?? null,
            $company->city ?? null,
            $company->region ?? null,
            $company->country ?? null,
        ], static fn ($v) => trim((string) $v) !== '');
        $companyAddress = implode(', ', array_map('trim', array_map('strval', $companyAddressParts)));

        $companyPhone = trim((string) ($company->telephone_number ?? ''));
        $companyEmail = trim((string) ($company->email ?? ''));
        $companyWebsite = trim((string) ($company->website ?? ''));

        return $this->render($this->viewPrefix . '/employees/_work_experience_letter_modal', [
            'adminLink'                => $this->adminLink,
            'employee'                 => $employee,
            'employeeName'             => $employeeName,
            'employeeFirstName'        => $employeeFirstName,
            'employeeAddress'          => $employeeAddress,
            'employeePhone'            => $employeePhone,
            'employeeEmail'            => $employeeEmail,
            'positionHistory'          => $positionHistory,
            'workExpPositionHistory'   => $workExpPositionHistory,
            'overallStartText'         => $overallStartText,
            'overallEndText'           => $overallEndText,
            'letterDate'               => $letterDate,
            'companyName'              => $companyName,
            'employeePronounSubject'   => $employeePronounSubject,
            'employeePronounPossessive'=> $employeePronounPossessive,
            'signatoryName'            => $signatoryName,
            'signatoryTitle'           => $signatoryTitle,
            'company'                  => $company,
            'companyLogoUrl'           => $companyLogoUrl,
            'companyAddress'           => $companyAddress,
            'companyPhone'             => $companyPhone,
            'companyEmail'             => $companyEmail,
            'companyWebsite'           => $companyWebsite,
        ]);

    }
    
    // medical attachment form employee
    public function medicalAttachment($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.document")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $file = $this->request->getFile("medical_certificate");

        if ($file && $file->isValid()) {
            $fileSize = $file->getSize();
            $uploadedBy = function_exists("auth") && auth()->user()
                ? auth()->id()
                : null;
            if ($file->getMimeType() !== "application/pdf") {
                if ($isHtmx) {
                    echo alert('danger', "Only PDF files are allowed for medical certificate.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Only PDF files are allowed for medical certificate.",
                    );
            }

            $newName = $file->getRandomName();

            $documentTypeId = (int) $this->request->getPost("document_type_id");
            $docType = $documentTypeId
                ? $this->documentTypeModel->find($documentTypeId)
                : null;

            $lastDocument = $this->documentsModel->getLatestDocumentByType("MC/AI/");

            $nextNumber =   random_int(1, 999);

            $documentNumber = "MC/TH/" . sprintf("%03d", $nextNumber);

            $uploadPath =
                ROOTPATH . "public/uploads/documents/medical_certificate";

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message(
                    "error",
                    "Failed to upload file for medical certificate: " .
                    $file->getErrorString(),
                );
                if ($isHtmx) {
                    echo alert('danger', "Failed to upload medical certificate.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with("error", "Failed to upload medical certificate.");
            }
            $type = "medical_certificate";
           
            $filePath = "uploads/documents/{$type}/{$newName}";

            $documentData = [
                "hash_id" => $this->generateUniqueHashId(),
                "title" => $this->request->getPost("title"),
                "description" => $this->request->getPost("description"),
                "document_type" => $docType->name ?? null,
                "document_number" => $documentNumber,
                "document_types" => "employees",
                "document_type_id" => $documentTypeId ?: null,
                "employee_id" => $employee->id,
                "type_id" => $employee->id,
                "uploaded_by" => $uploadedBy,
                "updated_by" => $uploadedBy,
                "uploaded_at" => date("Y-m-d H:i:s"),
                "status" => "pending",
                "path" => $filePath,
                "file_size" => $fileSize,

                //'generated_date' => date('Y-m-d H:i:s'),
                //'file_name' => $newName,
            ];

            if (!$this->documentsModel->insert($documentData)) {
                log_message(
                    "error",
                    "Failed to save document details for medical certificate: " .
                    json_encode($this->documentsModel->errors()),
                );
                if ($isHtmx) {
                    echo alert('danger', "Failed to save document details for medical certificate.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Failed to save document details for medical certificate.",
                    );
            }
        }
        if ($isHtmx) {
                    echo alert('primary', 'Medical certificate deleted successfully.');
                    // Matches your delete() method pattern
                    echo '<script>
                        setTimeout(() => {
                            window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                        }, 1100);
                    </script>';
                    exit();
                }
        return redirect()
            ->to($this->adminLink . "edit/" . $employee->hash_id)
            ->with(
                "message",
                lang("Bonfire.resourceSaved", [lang("Hr.employee")]),
            );
    }

    //adding personal guarantor document for employee
    public function addPersonalGuarantorDocument($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }
        $hash_id = $employee->hash_id;

        helper("form");
        return $this->render(
            $this->viewPrefix . "/employees/_add_personal_guarantor_attachment",
            [
                "employee" => $employee,
                "hash_id" => $hash_id,
                "adminLink" => $this->adminLink,
                "documentTypes" => $this->documentTypeModel
                    ->orderBy("name", "ASC")
                    ->findAll(),
            ],
        );
    }

    //adding personal guarantor document for employee
    public function personalGuarantorAttachment($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

    
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', "Invalid employee ID.");
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $file = $this->request->getFile("personal_guarantor");

        if ($file && $file->isValid()) {
            $fileSize = $file->getSize();
            $uploadedBy = function_exists("auth") && auth()->user()
                ? auth()->id()
                : null;
            if ($file->getMimeType() !== "application/pdf") {
                if ($isHtmx) {
                    echo alert('danger', "Only PDF files are allowed for personal guarantor document.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Only PDF files are allowed for personal guarantor document.",
                    );
            }

            $newName = $file->getRandomName();

            $documentTypeId = (int) $this->request->getPost("document_type_id");
            $docType = $documentTypeId
                ? $this->documentTypeModel->find($documentTypeId)
                : null;

            $lastDocument = $this->documentsModel->getLatestDocumentByType("PG/AI/");

            $nextNumber =  random_int(1, 999);

            $documentNumber = "PG/TH/" . sprintf("%03d", $nextNumber);

            $uploadPath =
                ROOTPATH . "public/uploads/documents/personal_guarantor";

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message(
                    "error",
                    "Failed to upload file for personal guarantor: " .
                    $file->getErrorString(),
                );
                if ($isHtmx) {
                    echo alert('danger', "Failed to upload personal guarantor document.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Failed to upload personal guarantor document.",
                    );
            }

            $filePath = "uploads/documents/personal_guarantor/{$newName}";

            $documentData = [
                "hash_id" => $this->generateUniqueHashId(),
                "title" => $this->request->getPost("title"),
                "description" => $this->request->getPost("description"),
                "document_type" => $docType->name ?? null,
                "document_number" => $documentNumber,
                "document_types" => "employees",
                "document_type_id" => $documentTypeId ?: null,
                "employee_id" => $employee->id,
                "type_id" => $employee->id,
                "uploaded_by" => $uploadedBy,
                "updated_by" => $uploadedBy,
                "uploaded_at" => date("Y-m-d H:i:s"),
                "status" => "pending",
                "path" => $filePath,
                "file_size" => $fileSize,
                // 'generated_date' => date('Y-m-d H:i:s'),
                // 'file_name' => $newName,
            ];

            if (!$this->documentsModel->insert($documentData)) {
                log_message(
                    "error",
                    "Failed to save document details for personal guarantor: " .
                    json_encode($this->documentsModel->errors()),
                );
                if ($isHtmx) {
                    echo alert('danger', "Failed to save document details for personal guarantor document.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Failed to save document details for personal guarantor document.",
                    );
            }
        }
        if ($isHtmx) {
            echo alert('primary', 'Personal guarantor document uploaded successfully.');
            // Matches your delete() method pattern
            echo '<script>
                setTimeout(() => {
                    window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                }, 1100);
            </script>';
            exit();
        }
        return redirect()
            ->to($this->adminLink . "edit/" . $employee->hash_id)
            ->with(
                "message",
                lang("Bonfire.resourceSaved", [lang("Hr.employee")]),
            );
    }

    //Adding expernace document for employee form
    public function addExperienceDocument($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "/employees/_add_experience_attachment",
            [
                "employee" => $employee,
                "adminLink" => $this->adminLink,
                "documentTypes" => $this->documentTypeModel
                    ->orderBy("name", "ASC")
                    ->findAll(),
            ],
        );
    }

    //Adding expernace document for employee form
    public function experienceAttachment($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', "Invalid employee ID.");
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $file = $this->request->getFile("experience_letter");

        if ($file && $file->isValid()) {
            $fileSize = $file->getSize();
            $uploadedBy = function_exists("auth") && auth()->user()
                ? auth()->id()
                : null;
            if ($file->getMimeType() !== "application/pdf") {
                if ($isHtmx) {
                    echo alert('danger', "Only PDF files are allowed for experience letter.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Only PDF files are allowed for experience letter.",
                    );
            }

            $newName = $file->getRandomName();

            $documentTypeId = (int) $this->request->getPost("document_type_id");
            $docType = $documentTypeId
                ? $this->documentTypeModel->find($documentTypeId)
                : null;

            $lastDocument = $this->documentsModel->getLatestDocumentByType("EL/AI/");

            $nextNumber = random_int(1, 999);

            $documentNumber = "EL/TH/" . sprintf("%03d", $nextNumber);

            $uploadPath =
                ROOTPATH . "public/uploads/documents/experience_letter";

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!$file->move($uploadPath, $newName)) {
                log_message(
                    "error",
                    "Failed to upload file for experience letter: " .
                    $file->getErrorString(),
                );
                if ($isHtmx) {
                    echo alert('danger', "Failed to upload experience letter.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with("error", "Failed to upload experience letter.");
            }

            $filePath = "uploads/documents/experience_letter/{$newName}";

            $documentData = [
                "hash_id" => $this->generateUniqueHashId(),
                "title" => $this->request->getPost("title"),
                "description" => $this->request->getPost("description"),
                "document_type" => $docType->name ?? null,
                "document_number" => $documentNumber,
                "document_types" => "employees",
                "document_type_id" => $documentTypeId ?: null,
                "employee_id" => $employee->id,
                "type_id" => $employee->id,
                "uploaded_by" => $uploadedBy,
                "updated_by" => $uploadedBy,
                "uploaded_at" => date("Y-m-d H:i:s"),
                "status" => "pending",
                "path" => $filePath,
                "file_size" => $fileSize,
                // 'generated_date' => date('Y-m-d H:i:s'),
                // 'file_name' => $newName,
            ];

            if (!$this->documentsModel->insert($documentData)) {
                log_message(
                    "error",
                    "Failed to save document details for experience letter: " .
                    json_encode($this->documentsModel->errors()),
                );
                if($isHtmx) {
                    echo alert('danger', "Failed to save document details for experience letter.");
                    exit();
                }
                return redirect()
                    ->to($this->backLink)
                    ->withInput()
                    ->with(
                        "error",
                        "Failed to save document details for experience letter.",
                    );
            }
        }
        
        if ($isHtmx) {
            echo alert('primary', 'Experience letter uploaded successfully.');
            // Matches your delete() method pattern
            echo '<script>
                setTimeout(() => {
                    window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                }, 1100);
            </script>';
            exit();
        }
        return redirect()
            ->to($this->adminLink . "edit/" . $employee->hash_id)
            ->with(
                "message",
                lang("Bonfire.resourceSaved", [lang("Hr.employee")]),
            );
    }

    //attachment for employee
    public function attachment($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Load Employee model
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        // Fetch employee by hash_id
        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', "Invalid employee ID.");
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $documentTypes = ["police_certificate"];

        foreach ($documentTypes as $type) {
            $file = $this->request->getFile($type);

            if ($file) {
                $fileSize = $file->getSize();
                $uploadedBy = function_exists("auth") && auth()->user()
                    ? auth()->id()
                    : null;
                // Validate PDF only
                if ($file->getMimeType() !== "application/pdf") {
                    if ($isHtmx) {
                        echo alert('danger', "Only PDF files are allowed for " . str_replace("_", " ", $type) . ".");
                        exit();
                    }
                    return redirect()
                        ->to($this->backLink)
                        ->withInput()
                        ->with(
                            "error",
                            "Only PDF files are allowed for " .
                            str_replace("_", " ", $type) .
                            ".",
                        );
                }

                // Generate unique filename
                $newName = $file->getRandomName();

                $documentTypeId = (int) $this->request->getPost("document_type_id");
                $docType = $documentTypeId
                    ? $this->documentTypeModel->find($documentTypeId)
                    : null;

                $lastDocument = $this->documentsModel->getLatestDocumentByType("PC/AI/");

                $nextNumber = $lastDocument
                    ? (int) preg_replace(
                        "/^PC\/TH\//",
                        "",
                        $lastDocument->document_number,
                    ) + 1
                    : 1;
                
                 $nextNumber =   random_int(1, 999);

                $documentNumber = "PC/TH/" . sprintf("%03d", $nextNumber);

                // Define upload path
                $uploadPath = ROOTPATH . "public/uploads/documents/" . $type;

                // Create directory if it doesn't exist
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }

                // Move file
                if (!$file->move($uploadPath, $newName)) {
                    log_message(
                        "error",
                        "Failed to upload file for " .
                        $type .
                        ": " .
                        $file->getErrorString(),
                    );
                    if ($isHtmx) {
                        echo alert('danger', "Failed to upload " . str_replace("_", " ", $type) . ".");
                        exit();
                    }
                    return redirect()
                        ->to($this->backLink)
                        ->withInput()
                        ->with(
                            "error",
                            "Failed to upload " .
                            str_replace("_", " ", $type) .
                            ".",
                        );
                }
                $filePath = "uploads/documents/{$type}/{$newName}";
                // Prepare document data
                $documentData = [
                    "hash_id" => $this->generateUniqueHashId(), // Ensure this method exists
                    "title" => $this->request->getPost("title"),
                    "description" => $this->request->getPost("description"),
                    "document_type" => $docType->name ?? null,
                    "document_number" => $documentNumber,
                    "document_types" => "employees",
                    "document_type_id" => $documentTypeId ?: null,
                    "employee_id" => $employee->id,
                    "type_id" => $employee->id,
                    "uploaded_by" => $uploadedBy,
                    "updated_by" => $uploadedBy,
                    "uploaded_at" => date("Y-m-d H:i:s"),
                    "status" => "pending",
                    "path" => $filePath,
                    "file_size" => $fileSize,
                    //'generated_date' => date('Y-m-d H:i:s'),
                    //'file_name' => $newName,
                ];

                // Insert into documents table
                if (!$this->documentsModel->insert($documentData)) {
                    log_message(
                        "error",
                        "Failed to save document details for " .
                        $type .
                        ": " .
                        json_encode($this->documentsModel->errors()),
                    );
                    if ($isHtmx) {
                        echo alert('danger', "Failed to save document details for " . str_replace("_", " ", $type) . ".");
                        exit();
                    }
                    return redirect()
                        ->to($this->backLink)
                        ->withInput()
                        ->with(
                            "error",
                            "Failed to save document details for " .
                            str_replace("_", " ", $type) .
                            ".",
                        );
                }
            }
        }
        
        $editUrl = $this->adminLink . "edit/" . $employee->hash_id;
         if ($isHtmx) {
            echo alert('primary', "Documents uploaded successfully.");
            // Same JS redirect pattern you already use in save()
            echo '<script>
                setTimeout(() => {
                    window.location.href = "' . $editUrl . '";
                }, 1100);
            </script>';
            exit();
        }


        return redirect()
            ->to($editUrl)
            ->with(
                "message",
                lang("Bonfire.resourceSaved", [lang("Hr.employee")]),
            );
    }

    //remove employee personal document in edit from
    public function removePersonalGuarantorDocument($hash_id)
    {
        $document = $this->documentsModel->where("hash_id", $hash_id)->first();

        if (!$document) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Document not found.");
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_remove_personal_guarantor_attachment",
            [
                "document" => $document,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    //remove employee personal document in edit
    public function removePersonalGuarantor($hash_id)
    {
         $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $document = $this->documentsModel
            ->where("hash_id", $hash_id)
            //->where("document_type", "personal_guarantor")
            ->first();

        if ($document === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.document")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.document"),
                    ]),
                );
        }

        $employeeId = isset($document->type_id)
            ? (int) $document->type_id
            : (isset($document->type_id) ? (int) $document->type_id : 0);

        $employee = $employeeId > 0 ? $this->employeesModel->find($employeeId) : null;
        if ($employee === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Set current timestamp for soft delete

        // Update the deleted_at column instead of deleting
        $updated = $this->documentsModel
            ->where("id", $document->id)
            ->set(["deleted_at" => $this->now])
            ->update();

        if ($updated) {
            if ($isHtmx) {
                    echo alert('primary', 'Personal guarantor document deleted successfully.');
                    // Matches your delete() method pattern
                    echo '<script>
                        setTimeout(() => {
                            window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                        }, 1100);
                    </script>';
                    exit();
                }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with(
                    "message",
                    "Personal guarantor document deleted successfully",
                );
        } else {
            if ($isHtmx) {
                    echo alert('danger', "Personal guarantor document deletion failed.");
                    exit();
                }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Personal guarantor document deletion failed");
        }
    }

    //remove employee experience document from/module
    public function removeExperienceDocument($hash_id)
    {
        $document = $this->documentsModel->where("hash_id", $hash_id)->first();

        if (!$document) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Document not found.");
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "/employees/_remove_experience_attachment",
            [
                "document" => $document,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    //remove employee experience document
    public function removeExperience($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $document = $this->documentsModel
            ->where("hash_id", $hash_id)
            ->first();

        if ($document === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.document")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.document"),
                    ]),
                );
        }

        $employeeId = isset($document->employee_id)
            ? (int) $document->employee_id
            : (isset($document->type_id) ? (int) $document->type_id : 0);

        $employee = $employeeId > 0 ? $this->employeesModel->find($employeeId) : null;
        if ($employee === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Set current timestamp for soft delete

        // Update the deleted_at column instead of deleting
        $updated = $this->documentsModel
            ->where("id", $document->id)
            ->set(["deleted_at" => $this->now])
            ->update();

        if ($updated) {
            if ($isHtmx) {
                    echo alert('primary', 'Experience letter deleted successfully.');
                    // Matches your delete() method pattern
                    echo '<script>
                        setTimeout(() => {
                            window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                        }, 1100);
                    </script>';
                    exit();
                }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("message", "Experience letter deleted successfully");
        } else {
            if ($isHtmx) {
                    echo alert('danger', "Experience letter deletion failed.");
                    exit();
                }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Experience letter deletion failed");
        }
    }

    //remove employee medical document module
    public function removeMedicalDocument($hash_id)
    {
        $document = $this->documentsModel->where("hash_id", $hash_id)->first();

        if (!$document) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Document not found.");
        }

        helper("form");
        return $this->render($this->viewPrefix . "employees/_remove_medical_attachment", [
            "document" => $document,
            "adminLink" => $this->adminLink,
        ]);
    }

    //remove employee medical document
    public function removeMedical($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $document = $this->documentsModel
            ->where("hash_id", $hash_id)
            ->first();

        if ($document === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.document")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.document"),
                    ]),
                );
        }

        $employeeId = isset($document->type_id)
            ? (int) $document->type_id
            : (isset($document->type_id) ? (int) $document->type_id : 0);

        $employee = $employeeId > 0 ? $this->employeesModel->find($employeeId) : null;
        if ($employee === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Update the deleted_at column instead of deleting
        $updated = $this->documentsModel
            ->where("id", $document->id)
            ->set(["deleted_at" => $this->now])
            ->update();

        if ($updated) {
                if ($isHtmx) {
                    echo alert('primary', 'Medical certificate deleted successfully.');
                    // Matches your delete() method pattern
                    echo '<script>
                        setTimeout(() => {
                            window.location.href = "' . $this->adminLink . 'edit/' . $employee->hash_id . '";
                        }, 1100);
                    </script>';
                    exit();
                }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("message", "Medical certificate deleted successfully");
        } else {
            if ($isHtmx) {
                echo alert('danger', "Medical certificate deletion failed");
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Medical certificate deletion failed");
        }
    }

    //remove police  document from
    public function removePoliceDocument($hash_id)
    {
        $document = $this->documentsModel->where("hash_id", $hash_id)->first();

        if (!$document) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Document not found.");
        }

        helper("form");
        return $this->render($this->viewPrefix . "employees/_remove_police_attachment", [
            "document" => $document,
            "adminLink" => $this->adminLink,
        ]);
    }

    //remove police  document
    public function removePolice($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $document = $this->documentsModel
            ->where("hash_id", $hash_id)
            ->first();

        if ($document === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.document")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.document"),
                    ]),
                );
        }

        $employeeId = isset($document->type_id)
            ? (int) $document->type_id
            : (isset($document->type_id) ? (int) $document->type_id : 0);

        $employee = $employeeId > 0 ? $this->employeesModel->find($employeeId) : null;
        if ($employee === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        // Update the deleted_at column instead of deleting
        $updated = $this->documentsModel
            ->where("id", $document->id)
            ->set(["deleted_at" => $this->now])
            ->update();

        if ($updated) {

            $editUrl = $this->adminLink . "edit/" . $employee->hash_id;

            if($isHtmx) {
                echo alert('primary', 'Police certificate deleted successfully.');
                // Matches your delete() method pattern
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                </script>';
                exit();
            }

            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("message", "Police certificate deleted successfully");
        } else {
            if($isHtmx) {
                echo alert('danger', "Police certificate deletion failed");
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Police certificate deletion failed");
        }
    }

    //edit  employee work experance  document from
    public function editEmployeeWorkExperience($hash_id)
    {
        $workExperience = $this->workExperiencesEmployeeModel
            ->where("hash_id", $hash_id)
            ->first();
        if (!$workExperience) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_edit_employee_workexperance",
            [
                "workExperience" => $workExperience,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    //edit  employee education  document from
    public function editEmployeeEducation($hash_id)
    {
        $educationHistory = $this->educationHistoryModel->getByHashId($hash_id);
        
        if (!$educationHistory) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_edit_employee_education_history",
            [
                "educationHistory" => $educationHistory,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    /**
     * Edit education history for an applicant.
     * 
     * @param string $hashId The hash ID of the education history record.
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\HTTP
     */
    public function editEducationForApplicant($hashId)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        // Find the education record
        $educationHistory = $this->educationHistoryModel->getByHashId($hashId);

        if (!$educationHistory) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.education")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
        }

        // Get the employee from education record
        $employee = $this->employeesModel->find($educationHistory->employee_id);
        
        if (!$employee) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
        }

        // Get form data
        $degree      = trim($this->request->getPost('degree_name') ?? '');
        $field       = trim($this->request->getPost('field_of_study') ?? '');
        $institution = trim($this->request->getPost('institution') ?? '');
        $startDate   = trim($this->request->getPost('start_date') ?? '');
        $endDate     = trim($this->request->getPost('end_date') ?? '');
        $cgpa        = trim($this->request->getPost('cgpa') ?? '');

        // Validation setup following save() pattern
        $validation = \Config\Services::validation();
        $validation->reset();
        $validation->setRules([
            'degree_name' => [
                'label' => 'Degree/Qualification',
                'rules' => 'required|min_length[2]|max_length[255]',
            ],
            'institution' => [
                'label' => 'Institution',
                'rules' => 'required|min_length[2]|max_length[255]',
            ],
            'start_date' => [
                'label' => 'Start Date',
                'rules' => 'required|valid_date',
            ],
            'end_date' => [
                'label' => 'End Date',
                'rules' => 'required|valid_date',
            ],
            'field_of_study' => [
                'label' => 'Field of Study',
                'rules' => 'permit_empty|max_length[255]',
            ],
            'cgpa' => [
                'label' => 'CGPA',
                'rules' => 'permit_empty|decimal|max_length[10]',
            ],
        ]);

        // Prepare data for validation
        $postData = [
            'degree_name' => $degree,
            'institution' => $institution,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'field_of_study' => $field,
            'cgpa' => $cgpa,
        ];

        // Check if all required fields are present (before validation)
        if (empty($degree) || empty($institution) || empty($startDate) || empty($endDate)) {
            if ($isHtmx) {
                $errorMessages = [];
                if (empty($degree)) $errorMessages[] = 'Degree/Qualification is required.';
                if (empty($institution)) $errorMessages[] = 'Institution is required.';
                if (empty($startDate)) $errorMessages[] = 'Start date is required.';
                if (empty($endDate)) $errorMessages[] = 'End date is required.';
                
                foreach ($errorMessages as $message) {
                    echo alert('danger', $message);
                }
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with('error', 'Please fill in all required fields.');
        }

        // Run validation
        if (!$validation->run($postData)) {
            if ($isHtmx) {
                $errors = $validation->getErrors();
                foreach ($errors as $field => $error) {
                    // Custom friendly messages
                    if ($field === 'degree_name') {
                        echo alert('danger', 'Degree/Qualification is required.');
                    } elseif ($field === 'institution') {
                        echo alert('danger', 'Institution is required.');
                    } elseif ($field === 'start_date') {
                        echo alert('danger', 'Start date is required and must be a valid date.');
                    } elseif ($field === 'end_date') {
                        echo alert('danger', 'End date is required and must be a valid date.');
                    } elseif ($field === 'cgpa') {
                        echo alert('danger', 'CGPA must be a valid decimal number.');
                    } else {
                        echo alert('danger', $error);
                    }
                }
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with('errors', $validation->getErrors());
        }

        // Additional business logic: end_date must be after start_date
        if (!empty($startDate) && !empty($endDate)) {
            $startDateTime = \DateTime::createFromFormat('Y-m-d', $startDate);
            $endDateTime = \DateTime::createFromFormat('Y-m-d', $endDate);
            
            if ($startDateTime && $endDateTime && $endDateTime < $startDateTime) {
                if ($isHtmx) {
                    echo alert('danger', 'End date must be after start date.');
                    exit();
                }
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with('error', 'End date must be after start date.');
            }
        }

        // Prepare data for update
        $data = [
            "id" => $educationHistory->id,
            "degree_name" => $degree,
            "field_of_study" => !empty($field) ? $field : null,
            "institution" => $institution,
            "start_date" => $startDate,
            "end_date" => $endDate,
            "cgpa" => !empty($cgpa) ? $cgpa : null,
        ];

        $editUrl = $this->adminLink . "edit/" . $employee->hash_id;

        // Attempt to save the education record
        if ($this->educationHistoryModel->save($data)) {
            if ($isHtmx) {
                $alert = alert('primary', 'Education history updated successfully.');
                $closeModal = '<div _="on load remove .show from #modal then remove .show from #modal-backdrop"></div>';
                $oobList = $this->renderEducationListFragment($employee->hash_id);

                return $this->response->setBody($alert . $closeModal . $oobList);
            }
            return redirect()
                ->to($editUrl)
                ->with("message", "Education history updated successfully");
        } else {
            $errors = $this->educationHistoryModel->errors();

            if ($isHtmx) {
                // Show detailed errors if available
                if (!empty($errors)) {
                    foreach ($errors as $error) {
                        echo alert('danger', $error);
                    }
                } else {
                    echo alert('danger', "Education history updated unsuccessfully");
                }
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", !empty($errors) ? implode(", ", $errors) : "Education history updated unsuccessfully");
        }
    }


   /**
    * Render the education history list fragment for an employee.
    *
    * @param string $hashId The hash ID of the employee.
    * @return string The rendered HTML fragment.
    */
    private function renderEducationListFragment(string $hashId): string
    {
        $employee = $this->employeesModel->getEmployeeByPersonHashID($hashId);

        if (!$employee) {
            return '';
        }

        $educationHistory = $this->educationHistoryModel->getEducationHistoryByEmployeeId($employee->id);

        return view($this->viewPrefix . "employees/_education_history_employee_list", [
            "hash_id"          => $hashId,
            "employee"         => $employee,
            "educationHistory" => $educationHistory,
            "adminLink"        => $this->adminLink,
        ]);
    }

    // edit work expernace for employee
    public function editWorkExperanceEmployee($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $workExperanceModel = new EmployeesWorkExperienceModel();
        $workExperience = $workExperanceModel
            ->where("hash_id", $hash_id)
            ->first();
        $employee = $workExperience->employee_id;
        $employee = $this->employeesModel->find($employee);

        if ($workExperience === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.employee")]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }
        // Prepare data for update
        $data = [
            "id" => $workExperience->id, // Include the primary key
            "job_title" => $this->request->getPost("role"),
            "company" => $this->request->getPost("institution"),
            "start_date" => $this->request->getPost("start_date"),
            "cgpa" => $this->request->getPost("cgpa"),
            "end_date" => $this->request->getPost("end_date"),
        ];

        $editUrl = $this->adminLink . "edit/" . $employee->hash_id;


        if ($workExperanceModel->save($data)) {
            if ($isHtmx) {
                echo alert('primary', 'Work experience updated successfully.');
                // Matches your save() method pattern
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                </script>';
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("primary", "Work experience updated successfully");
        } else {
            $errors = $workExperanceModel->errors();

                if ($isHtmx) {
                    echo alert('danger', "Work experience updated unsuccessfully");
                    exit();
                }

            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Work experience updated unsuccessfully");
        }
    }

    //remove work expernace employee
    public function removeWorkExperanceEmployee($hash_id)
    {
        $workExperience = $this->workExperiencesEmployeeModel
            ->where("hash_id", $hash_id)
            ->first();
        if (!$workExperience) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_remove_employee_workexperance",
            [
                "workExperience" => $workExperience,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    public function removeEmployeeWorkExperience($hash_id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $workExperience = $this->workExperiencesEmployeeModel
            ->where("hash_id", $hash_id)
            ->first();

        $employee = $workExperience->employee_id;
        $employee = $this->employeesModel->find($employee);

        if ($workExperience === null) {
            if ($isHtmx) {
                echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.workExperience") ?? "record"]));
                exit();
            }
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.workExperience"),
                    ]),
                );
           
        }

        // Update the deleted_at column instead of deleting
        $updated = $this->workExperiencesEmployeeModel
            ->where("id", $workExperience->id)
            ->set(["deleted_at" => $this->now])
            ->update();

        if ($updated) {
           
            $editUrl = $this->adminLink . "edit/" . $employee->hash_id;

            if ($isHtmx) {
                echo alert('primary', 'Work experience deleted successfully.');
                // Same JS redirect pattern you already use in save()
                echo '<script>
                    setTimeout(() => {
                        window.location.href = "' . $editUrl . '";
                    }, 1100);
                </script>';
                exit();
            }


            return redirect()
                ->to($editUrl)
                ->with('message', 'Work experience deleted successfully.');


        } else {
            if ($isHtmx) {
                echo alert('danger', 'Failed to delete work experience.');
                exit();
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with('error', 'Failed to delete work experience.');
        }
    }

    public function removeEducationEmployee($hash_id)
    {
        $educationHistory = $this->educationHistoryModel
            ->where("hash_id", $hash_id)
            ->first();
        if (!$educationHistory) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_remove_employee_education_history",
            [
                "educationHistory" => $educationHistory,
                "adminLink" => $this->adminLink,
            ],
        );
    }

   public function removeEmployeeEducationHistory($hash_id)
{
    $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

    $educationHistory = $this->educationHistoryModel
        ->where("hash_id", $hash_id)
        ->first();

    if ($educationHistory === null) {
        if ($isHtmx) {
            echo alert('danger', lang("Bonfire.resourceNotFound", [lang("Hr.educationHistory") ?? "record"]));
            exit();
        }
        return redirect()->to($this->adminLink)->with('error', 'Resource not found');
    }

    $employee = $this->employeesModel->find($educationHistory->employee_id);

    if (!$employee) {
        if ($isHtmx) {
            echo alert('danger', "Employee not found.");
            exit();
        }
        return redirect()->to($this->adminLink)->with('error', 'Employee not found');
    }

    $editUrl = $this->adminLink . "edit/" . $employee->hash_id;

    // Soft delete — use an explicit timestamp, not $this->now
    $updated = $this->educationHistoryModel
        ->where("id", $educationHistory->id)
        ->set(["deleted_at" => date("Y-m-d H:i:s")])
        ->update();

    if ($updated) {
        if ($isHtmx) {
            $alert      = alert('primary', 'Education history deleted successfully.');
            $closeModal = '<div _="on load remove .show from #modal then remove .show from #modal-backdrop"></div>';
            $oobList    = $this->renderEducationListFragment($employee->hash_id);

            return $this->response->setBody($alert . $closeModal . $oobList);
        }

        return redirect()
            ->to($editUrl)
            ->with('message', 'Education history deleted successfully.');
    }

    // Failed case
    if ($isHtmx) {
        echo alert('danger', 'Failed to delete education history.');
        exit();
    }

    return redirect()
        ->to($editUrl)
        ->with('error', 'Failed to delete education history.');
}

    /**
     * Deletes a specific employee from the database.
     *
     * @param int $employeeId The ID of the employee to delete.
     * @return RedirectResponse Redirects with success or error messages.
     */
    public function delete(int $employeeId)
    {
        if (!auth()->user()->can("employees.delete")) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $employee = $this->employeesModel->find($employeeId);

        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Hr.employee"),
                    ]),
                );
        }

        if (!$this->employeesModel->delete($employee->id)) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->to($this->backLink)
            ->with(
                "message",
                lang("Bonfire.resourceDeleted", [lang("Hr.employee")]),
            );
    }

    /**
     * Deletes multiple employees based on selected IDs.
     *
     * @return RedirectResponse Redirects with success or error messages.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can("employees.delete")) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $ids = $this->request->getPost("selects");

        if (empty($ids)) {
            return redirect()
                ->to($this->backLink)
                ->with(
                    "error",
                    lang("Bonfire.resourcesNotSelected", [
                        lang("Hr.employees"),
                    ]),
                );
        }

        $ids = array_keys($ids);
        $this->employeesModel = model($this->modelPrefix . "EmployeesModel");

        if (!$this->employeesModel->delete($ids)) {
            return redirect()
                ->to($this->backLink)
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->to($this->backLink)
            ->with(
                "message",
                lang("Bonfire.resourcesDeleted", [lang("Hr.employees")]),
            );
    }

    /**
     * Validates a specific field for an employee.
     *
     * @param string $fieldName The name of the field to validate.
     * @return string The validation error message, if any.
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules(
            $this->employeesModel->getValidationRules([
                "only" => [$fieldName, "id"],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Adds the HugeRTE (TinyMCE) script to the view metadata for rich text editing.
     */
    private function getHugeRTE()
    {
        $viewMeta = service("viewMeta");
        $viewMeta->addScript([
            "src" => "https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js",
            "referrerpolicy" => "origin",
        ]);
        $script = view("\App\Modules\Hr\Views/employees/_hugerte", [
            "locale" => $this->request->getLocale(),
            "url" => $this->adminLink . "validateField/content",
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generates a unique hash ID for an employee.
     *
     * @return string A unique hexadecimal hash ID.
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }

    /**
     * Generates a unique username based on first and last names.
     *
     * @param string $firstName The employee's first name.
     * @param string $lastName The employee's last name.
     * @return string A unique username.
     */
    private function generateUniqueUsername(
        string $firstName,
        string $lastName
    ): string {
        $baseUsername = strtolower(trim($firstName) . "." . trim($lastName));
        $baseUsername = preg_replace("/[^a-z0-9.]/", "", $baseUsername);
        $username = $baseUsername;
        $counter = 1;

        while ($this->usersModel->where("username", $username)->first()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $randomBytes = random_bytes(9);
        $encryptedUsername = substr(bin2hex($randomBytes), 0, 10);

        return $encryptedUsername;
    }

    // PAYROLL METHODS

    /**
     * Load payroll-related data for form
     */
    private function loadPayrollData()
    {
        return [
            "banks" => $this->getBanks(),
            "benefitTypes" => $this->getBenefitTypes(),
            "availableVehicles" => $this->getAvailableVehicles(),
            "pensionRules" => $this->getPensionRules(),
            "providentFundPlans" => $this->getProvidentFundPlans(),
        ];
    }

    /**
     * Load job structure meta (positions, grades, levels) for forms.
     */
    private function getJobStructureFormData(?int $employeeId = null): array
    {
        $positionsModel          = new PositionsModel();
        $gradeModel              = new GradeModel();
        $levelModel              = new LevelModel();
        $employeePositionsModel  = new EmployeePositionsModel();

        $positions = $positionsModel->getActivePositions();
        $grades    = $gradeModel
            ->where('deleted_at', null)
            ->orderBy('code', 'ASC')
            ->findAll();
        $levels    = $levelModel
            ->where('deleted_at', null)
            ->orderBy('level_number', 'ASC')
            ->findAll();

        $levelsGrouped = [];
        foreach ($levels as $level) {
            $gradeKey                    = (string) $level->grade_id;
            $levelsGrouped[$gradeKey][] = [
                'id'           => (int) $level->id,
                'grade_id'     => (int) $level->grade_id,
                'level_number' => (int) $level->level_number,
                'salary'       => (float) $level->salary,
                'label'        => sprintf('Level %s', $level->level_number),
            ];
        }

        $positionsMeta = [];
        foreach ($positions as $position) {
            $positionsMeta[(string) $position->id] = [
                'grade_id' => $position->grade_id,
                'level_id' => $position->level_id,
                'title'    => $position->title,
            ];
        }

        $gradeMeta = [];
        foreach ($grades as $grade) {
            $gradeMeta[(string) $grade->id] = [
                'code' => $grade->code,
                'name' => $grade->name,
                'base_salary' => $grade->base_salary,
                'ceiling_salary' => $grade->ceiling_salary,
            ];
        }

        $assignment = null;
        $history    = [];
        $changedByUsers = [];

        if ($employeeId) {
            $assignment = $employeePositionsModel->getCurrentAssignment($employeeId);
            $history    = $employeePositionsModel->getHistory($employeeId);

            try {
                $changedByIds = [];
                foreach ($history as $assignmentRow) {
                    $id = $assignmentRow->changed_by ?? null;
                    if ($id !== null && $id !== '' && is_numeric($id)) {
                        $changedByIds[(int) $id] = true;
                    }
                }

                $changedByIds = array_keys($changedByIds);
                if (! empty($changedByIds)) {
                    $changedByUsers = $this->employeesModel->getUserFullNamesByIds($changedByIds);
                }
            } catch (\Throwable $e) {
                $changedByUsers = [];
            }
        }

        return [
            'positionsOptions'   => $positions,
            'gradesOptions'      => $grades,
            'levelsOptions'      => $levels,
            'levelsGrouped'      => $levelsGrouped,
            'positionsMetaMap'   => $positionsMeta,
            'gradeMetaMap'       => $gradeMeta,
            'positionAssignment' => $assignment,
            'positionHistory'    => $history,
            'changedByUsers'      => $changedByUsers,
        ];
    }

    /**
     * Load employee payroll assignments
     */
    private function loadEmployeePayrollData($employeeId)
    {
        return [
            "employeeBanks" => $this->getEmployeeBanks($employeeId),
            "employeeBenefits" => $this->getEmployeeBenefits($employeeId),
            "employeeVehicles" => $this->getEmployeeVehicles($employeeId),
        ];
    }

    private function getBanks()
    {
        $bankModel = $this->bankModel;

        return $bankModel->getBanks();
    }

    private function getBenefitTypes()
    {
        return $this->benefitTypeModel->getActiveBenefitTypes();
    }

    private function getPensionRules()
    {
        return $this->pensionRulesModel->where("status", "Active")->findAll();
    }

    private function getProvidentFundPlans()
    {
        return $this->providentFundModel->where("status", "Active")->findAll();
    }

    private function getAvailableVehicles()
    {
        return $this->vehicleAssignmentModel->getAvailableVehicles();
    }

    private function getEmployeeBanks($employeeId)
    {
        return $this->employeeBankModel->getEmployeeBanksWithDetails(
            $employeeId,
        );
    }

    private function getEmployeeBenefits($employeeId)
    {
        return $this->employeeBenefitModel->getEmployeeBenefitsWithDetails(
            $employeeId,
        );
    }

    private function getEmployeeVehicles($employeeId)
    {
        return $this->vehicleAssignmentModel->getEmployeeVehiclesWithDetails(
            $employeeId,
        );
    }

    /**
     * Load modal for editing a specific employee position assignment.
     */
    public function editPositionAssignment(int $assignmentId)
    {
        $employeePositionsModel = new EmployeePositionsModel();
        $assignment             = $employeePositionsModel->find($assignmentId);

        if (! $assignment) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Position assignment not found.');
        }

        $employee = $this->employeesModel->find($assignment->employee_id ?? 0);
        if (! $employee) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Employee not found for this position assignment.');
        }

        // Load job structure options for dropdowns
        $positionsModel = new PositionsModel();
        $gradeModel     = new GradeModel();
        $levelModel     = new LevelModel();

        $positionsOptions = $positionsModel->getActivePositions();
        $gradesOptions    = $gradeModel
            ->where('deleted_at', null)
            ->orderBy('code', 'ASC')
            ->findAll();
        $levelsOptions    = $levelModel
            ->where('deleted_at', null)
            ->orderBy('level_number', 'ASC')
            ->findAll();

        helper('form');

        return $this->render($this->viewPrefix . 'employees/_edit_position_assignment', [
            'assignment'       => $assignment,
            'employee'         => $employee,
            'positionsOptions' => $positionsOptions,
            'gradesOptions'    => $gradesOptions,
            'levelsOptions'    => $levelsOptions,
            'adminLink'        => $this->adminLink,
        ]);
    }

    /**
     * Handle update of an employee position assignment.
     */
    public function updatePositionAssignment(int $assignmentId)
    {
        $employeePositionsModel = new EmployeePositionsModel();
        $assignment             = $employeePositionsModel->find($assignmentId);

        if (! $assignment) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Position assignment not found.');
        }

        $employee = $this->employeesModel->find($assignment->employee_id ?? 0);
        if (! $employee) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Employee not found for this position assignment.');
        }

        $data = [
            'id'          => $assignmentId,
            'position_id' => $this->request->getPost('position_id'),
            'grade_id'    => $this->request->getPost('grade_id') ?: $this->request->getPost('position_grade_id'),
            'level_id'    => $this->request->getPost('level_id') ?: $this->request->getPost('position_level_id'),
            'salary'      => $this->request->getPost('salary') ?: $this->request->getPost('position_salary'),
            'start_date'  => $this->request->getPost('start_date') ?: $this->request->getPost('position_start_date'),
            'end_date'    => $this->request->getPost('end_date') ?: $this->request->getPost('position_end_date') ?: null,
            'reason'      => $this->request->getPost('reason') ?: $this->request->getPost('position_reason'),
            'changed_by'  => auth()->user()->id ?? null,
            'changed_at'  => date('Y-m-d H:i:s'),
        ];

        if (! $employeePositionsModel->save($data)) {
            $errors = $employeePositionsModel->errors();

            return redirect()
                ->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', implode(', ', (array) $errors));
        }

        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', 'Position assignment updated successfully');
    }

    /**
     * Load confirmation modal for removing a position assignment.
     */
    public function loadRemovePositionAssignmentModal(int $assignmentId)
    {
        $employeePositionsModel = new EmployeePositionsModel();
        $assignment             = $employeePositionsModel->find($assignmentId);

        if (! $assignment) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Position assignment not found.');
        }

        $employee = $this->employeesModel->find($assignment->employee_id ?? 0);
        if (! $employee) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Employee not found for this position assignment.');
        }

        helper('form');

        return $this->render($this->viewPrefix . 'employees/_remove_position_assignment', [
            'assignment' => $assignment,
            'employee'   => $employee,
            'adminLink'  => $this->adminLink,
        ]);
    }

    /**
     * Remove a specific position assignment record.
     */
    public function removePositionAssignment(int $assignmentId)
    {
        $employeePositionsModel = new EmployeePositionsModel();
        $assignment             = $employeePositionsModel->find($assignmentId);

        if (! $assignment) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Position assignment not found.');
        }

        $employee = $this->employeesModel->find($assignment->employee_id ?? 0);
        if (! $employee) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Employee not found for this position assignment.');
        }

        if (! $employeePositionsModel->delete($assignmentId)) {
            return redirect()
                ->to($this->adminLink . 'edit/' . $employee->hash_id)
                ->with('error', 'Failed to remove position assignment.');
        }

        return redirect()
            ->to($this->adminLink . 'edit/' . $employee->hash_id)
            ->with('message', 'Position assignment removed successfully');
    }

    /**
     * Persist the employee's current position assignment.
     */
    private function persistEmployeePosition(int $employeeId, array $postData): void
    {
        log_message(
            'info',
            '[PAYROLL][POSITION] Incoming position payload for employee ID '
            . $employeeId
            . ': '
            . json_encode([
                'position_id' => $postData['position_id'] ?? null,
                'position_grade_id' => $postData['position_grade_id'] ?? null,
                'position_level_id' => $postData['position_level_id'] ?? null,
                'position_salary' => $postData['position_salary'] ?? null,
                'position_start_date' => $postData['position_start_date'] ?? null,
                'position_end_date' => $postData['position_end_date'] ?? null,
                'position_reason' => $postData['position_reason'] ?? null,
                'employee_position_id' => $postData['employee_position_id'] ?? null,
            ])
        );

        $positionId   = $postData['position_id'] ?? null;
        $gradeId      = $postData['position_grade_id'] ?? null;
        $levelId      = $postData['position_level_id'] ?? null;
        $salary       = $postData['position_salary'] ?? null;
        $startDate    = $postData['position_start_date'] ?? ($postData['hire_date'] ?? date('Y-m-d'));
        $endDate      = $postData['position_end_date'] ?? null;
        $reason       = $postData['position_reason'] ?? null;
        $assignmentId = $postData['employee_position_id'] ?? null;

        if ($startDate === '') {
            $startDate = null;
        }
        if ($endDate === '') {
            $endDate = null;
        }
        if (empty($startDate)) {
            $startDate = $postData['hire_date'] ?? date('Y-m-d');
        }

        if (empty($positionId) || empty($gradeId)) {
       
            return;
        }

        if (($salary === null || $salary === '') && ! empty($levelId)) {
            $levelModel = new LevelModel();
            $level      = $levelModel->find($levelId);
            if ($level) {
                $salary = $level->salary;
            }
        }

        if (empty($levelId)) {
            $levelId = null;
        }

        $assignmentData = [
            'employee_id' => $employeeId,
            'position_id' => $positionId,
            'grade_id'    => $gradeId,
            'level_id'    => $levelId,
            'salary'      => $salary ?? 0,
            'start_date'  => $startDate,
            'end_date'    => $endDate ?: null,
            'reason'      => $reason ?: null,
            'changed_by'  => auth()->user()->id ?? null,
            'changed_at'  => date('Y-m-d H:i:s'),
        ];

        $employeePositionsModel = new EmployeePositionsModel();

        if ($assignmentId) {
            $currentAssignment = $employeePositionsModel->find($assignmentId);

            if ($currentAssignment) {
                $coreChanged =
                    ((int) $currentAssignment->position_id !== (int) $positionId) ||
                    ((int) $currentAssignment->grade_id !== (int) $gradeId) ||
                    ((int) $currentAssignment->level_id !== (int) $levelId);

                if ($coreChanged) {
                    $previousEndDate = $endDate ?: $startDate;
                    $previousEndDate = $previousEndDate ?: date('Y-m-d');

            

                    $employeePositionsModel->update($assignmentId, [
                        'end_date' => $previousEndDate,
                        'changed_by' => auth()->user()->id ?? null,
                        'changed_at' => date('Y-m-d H:i:s'),
                    ]);

                    $newAssignmentData = $assignmentData;
                    $newAssignmentData['start_date'] = $startDate;
                    $newAssignmentData['end_date']   = null;

               
                    $employeePositionsModel->insert($newAssignmentData);
                } else {
                
                    $employeePositionsModel->update($assignmentId, $assignmentData);
                }
            } else {
                log_message(
                    'warning',
                    '[PAYROLL][POSITION] Provided employee_position_id '
                    . $assignmentId
                    . ' not found, inserting new assignment for employee ID '
                    . $employeeId
                    . ' with data: '
                    . json_encode($assignmentData)
                );
                $employeePositionsModel->insert($assignmentData);
            }
        } else {
       
            $employeePositionsModel->insert($assignmentData);
        }
    }

    public function addBankAccount($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $banks = $this->getBanks();

        helper("form");
        return $this->render($this->viewPrefix . "/employees/_add_bank_account", [
            "employee" => $employee,
            "adminLink" => $this->adminLink,
            "banks" => $banks,
        ]);
    }

    public function editBankAccount($accountId)
    {
        $account = $this->employeeBankModel->find($accountId);
        if (! $account) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Invalid bank account.');
        }

        $employee = $this->employeesModel->find($account['employee_id'] ?? null);
        if (! $employee) {
            return redirect()
                ->to($this->backLink)
                ->with('error', 'Invalid employee.');
        }

        $banks = $this->getBanks();

        helper('form');
        return $this->render($this->viewPrefix . '/employees/_edit_bank_account', [
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'banks' => $banks,
            'account' => $account,
        ]);
    }

    public function saveBankAccount($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'primary' => false,
                    'error'   => 'Invalid employee ID.',
                ]);
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $accountId = $this->request->getPost('account_id');
        $bankId = $this->request->getPost("bank_id");
        $accountNumber = $this->request->getPost("account_number");
        $isPrimary = $this->request->getPost("is_primary") ? 1 : 0;

        $existingAccount = null;
        if ($accountId) {
            $existingAccount = $this->employeeBankModel->find($accountId);
            if (! $existingAccount || (int) ($existingAccount['employee_id'] ?? 0) !== (int) $employee->id) {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(404)->setJSON([
                        'success' => false,
                        'primary' => false,
                        'error'   => 'Invalid bank account.',
                    ]);
                }
                return redirect()
                    ->to($this->backLink)
                    ->with('error', 'Invalid bank account.');
            }
        } else {
            $existingAccount = $this->employeeBankModel
                ->where("employee_id", $employee->id)
                ->where("bank_id", $bankId)
                ->first();
        }

        $data = [
            "employee_id" => $employee->id,
            "bank_id" => $bankId,
            "account_number" => $accountNumber,
            "is_primary" => $isPrimary,
            "status" => "Active",
        ];

        if ($existingAccount) {
            $existingId = is_array($existingAccount) ? ($existingAccount['id'] ?? null) : ($existingAccount->id ?? null);
            if ($existingId && $this->employeeBankModel->update($existingId, $data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'primary' => true,
                        'message' => 'Bank account updated successfully',
                    ]);
                }
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Bank account updated successfully");
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success' => false,
                        'primary' => false,
                        'error'   => 'Failed to update bank account: ' . implode(', ', $this->employeeBankModel->errors()),
                    ]);
                }
                return redirect()
                    ->to($this->backLink)
                    ->with(
                        "error",
                        "Failed to update bank account: " .
                        implode(", ", $this->employeeBankModel->errors()),
                    );
            }
        } else {
            if ($this->employeeBankModel->insert($data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'primary' => true,
                        'message' => 'Bank account added successfully',
                    ]);
                }
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Bank account added successfully");
            } else {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success' => false,
                        'primary' => false,
                        'error'   => 'Failed to add bank account: ' . implode(', ', $this->employeeBankModel->errors()),
                    ]);
                }
                return redirect()
                    ->to($this->backLink)
                    ->with(
                        "error",
                        "Failed to add bank account: " .
                        implode(", ", $this->employeeBankModel->errors()),
                    );
            }
        }
    }
    public function addBenefit($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $benefitTypes = $this->getBenefitTypes();

        helper("form");
        $view = $this->viewPrefix . "/employees/_add_benefit";
        $data = [
            "employee" => $employee,
            "adminLink" => $this->adminLink,
            "benefitTypes" => $benefitTypes,
        ];
        return $this->render($view, $data);
    }

    public function saveBenefit($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'primary' => false,
                    'error'   => 'Invalid employee ID.',
                ]);
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $data = [
            "employee_id" => $employee->id,
            "benefit_type_id" => $this->request->getPost("benefit_type_id"),
            "effective_date" => $this->request->getPost("effective_date"),
            "end_date" => $this->request->getPost("end_date") ?: null,
            "status" => "Active",
        ];

        if ($this->employeeBenefitModel->insert($data)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'primary' => true,
                    'message' => 'Benefit added successfully',
                ]);
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("message", "Benefit added successfully");
        }

        $errorMessage =
            "Failed to add benefit: " .
            implode(", ", $this->employeeBenefitModel->errors());
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'primary' => false,
                'error'   => $errorMessage,
            ]);
        }
        return redirect()->to($this->backLink)->with("error", $errorMessage);
    }

    public function assignVehicle($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $availableVehicles = $this->getAvailableVehicles();

        helper("form");
        return $this->render($this->viewPrefix . "/employees/_assign_vehicle", [
            "employee" => $employee,
            "adminLink" => $this->adminLink,
            "availableVehicles" => $availableVehicles,
        ]);
    }

    public function saveVehicleAssignment($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'primary' => false,
                    'error'   => 'Invalid employee ID.',
                ]);
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $data = [
            "hash_id" => bin2hex(random_bytes(16)),
            "employee_id" => $employee->id,
            "vehicle_id" => $this->request->getPost("vehicle_id"),
            "assigned_date" => $this->request->getPost("assigned_date"),
            "status" => "Active",
        ];

        try {
            if ($this->vehicleAssignmentModel->insert($data)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'success' => true,
                        'primary' => true,
                        'message' => 'Vehicle assigned successfully',
                    ]);
                }
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Vehicle assigned successfully");
            } else {
                $errors = $this->vehicleAssignmentModel->errors();
                $errorMessage = !empty($errors)
                    ? implode(", ", $errors)
                    : "Failed to assign vehicle";
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(422)->setJSON([
                        'success' => false,
                        'primary' => false,
                        'error'   => $errorMessage,
                    ]);
                }
                return redirect()
                    ->to($this->backLink)
                    ->with("error", $errorMessage);
            }
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'primary' => false,
                    'error'   => $e->getMessage(),
                ]);
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", $e->getMessage());
        }
    }

    public function getBankAccounts($hashId)
    {
        log_message(
            "info",
            "[GET_BANK_ACCOUNTS] Received request for hash ID: " . $hashId,
        );

        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            log_message(
                "error",
                "[GET_BANK_ACCOUNTS] Employee not found for hash ID: " .
                $hashId,
            );
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Employee not found",
            ]);
        }

        log_message(
            "info",
            "[GET_BANK_ACCOUNTS] Found employee - ID: " . $employee->id,
        );

        $rawAccounts = $this->employeeBankModel
            ->where("employee_id", $employee->id)
            ->findAll();

        $bankAccounts = $this->employeeBankModel->getEmployeeBanksWithDetails(
            $employee->id,
        );

        return $this->response->setJSON($bankAccounts);
    }
    public function getBenefits($hashId)
    {
        log_message(
            "info",
            "[GET_BENEFITS] Received request for hash ID: " . $hashId,
        );

        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            log_message(
                "error",
                "[GET_BENEFITS] Employee not found for hash ID: " . $hashId,
            );
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Employee not found",
            ]);
        }

        log_message(
            "info",
            "[GET_BENEFITS] Found employee - ID: " . $employee->id,
        );

        $benefits = $this->employeeBenefitModel->getEmployeeBenefitsWithDetails(
            $employee->id,
        );

        return $this->response->setJSON($benefits);
    }

    public function getVehicleAssignments($hashId)
    {
        log_message(
            "info",
            "[GET_VEHICLE_ASSIGNMENTS] Received request for hash ID: " .
            $hashId,
        );

        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            log_message(
                "error",
                "[GET_VEHICLE_ASSIGNMENTS] Employee not found for hash ID: " .
                $hashId,
            );
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Employee not found",
            ]);
        }

        log_message(
            "info",
            "[GET_VEHICLE_ASSIGNMENTS] Found employee - ID: " . $employee->id,
        );

        $vehicles = $this->vehicleAssignmentModel->getEmployeeVehiclesWithDetails(
            $employee->id,
        );

        return $this->response->setJSON($vehicles);
    }
      private function findLatestDocumentByPrefix(array $documents, string $prefix): ?object
        {
            $filtered = [];

            foreach ($documents as $doc) {
                if (!isset($doc->document_number)) {
                    continue;
                }

                $number = (string) $doc->document_number;

                if (strpos($number, $prefix) === 0) {
                    $filtered[] = $doc;
                }
            }

            if (empty($filtered)) {
                return null;
            }

            usort($filtered, function ($a, $b) {
                $aId = isset($a->id) ? (int) $a->id : 0;
                $bId = isset($b->id) ? (int) $b->id : 0;

                return $bId <=> $aId;
            });

            return $filtered[0];
        }

        /**
         * Helper: from a list of document objects, return all documents whose
         * document_number starts with the given prefix, ordered from newest to oldest.
         */
        private function findAllDocumentsByPrefix(array $documents, string $prefix): array
        {
            $filtered = [];

            foreach ($documents as $doc) {
                if (!isset($doc->document_number)) {
                    continue;
                }

                $number = (string) $doc->document_number;

                if (strpos($number, $prefix) === 0) {
                    $filtered[] = $doc;
                }
            }

            usort($filtered, function ($a, $b) {
                $aId = isset($a->id) ? (int) $a->id : 0;
                $bId = isset($b->id) ? (int) $b->id : 0;

                return $bId <=> $aId;
            });

            return array_values($filtered);
        }

  public function savePayrollSettings()
{
    if (! $this->request->isAJAX()) {
        return $this->response->setStatusCode(400)->setJSON([
            'success' => false,
            'primary' => false,
            'message' => 'Invalid request',
        ]);
    }

    $employeeId     = $this->request->getPost("employee_id");
    $employeeHashId = $this->request->getPost("employee_hash_id");

    if (! $employeeHashId && ! $employeeId) {
        return $this->response->setStatusCode(422)->setJSON([
            'success' => false,
            'primary' => false,
            'message' => 'Employee identifier is required',
        ]);
    }

    $employee = null;

    if ($employeeHashId) {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $employeeHashId)
            ->first();
    }

    if (! $employee && $employeeId) {
        $employee = $this->employeesModel
            ->where("user_id", $employeeId)
            ->first();
    }

    if (! $employee) {
        return $this->response->setStatusCode(404)->setJSON([
            'success' => false,
            'primary' => false,
            'message' => 'Employee not found',
        ]);
    }

    $canEditRestrictedFields = auth()->user()->can('employees.edit_restricted_fields');

    $basicSalary = $this->request->getPost("basic_salary");
    $pensionRuleCode = $this->request->getPost("pension_rule_code");

    if (! $canEditRestrictedFields) {
        $basicSalary = $employee->basic_salary;
        $pensionRuleCode = $employee->pension_rule_code;
    }

    $data = [
        "basic_salary" => $basicSalary,
        "labour_union_member" => $this->request->getPost("labour_union_member"),
        "provident_fund_plan_code" => $this->request->getPost("provident_fund_plan_code"),
        "pension_rule_code" => $pensionRuleCode,
        "provident_fund_bank_account" => $this->request->getPost("provident_fund_bank_account"),
    ];

    $postData = $this->request->getPost();

    if (! $canEditRestrictedFields) {
        $postData['position_salary'] = $employee->basic_salary;
    }

    $this->persistEmployeePosition((int) $employee->id, $postData);

    $updated = $this->employeesModel->update($employee->id, $data);

    if ($updated) {
        return $this->response->setJSON([
            'success' => true,
            'primary' => true,
            'message' => 'Payroll settings saved successfully',
        ]);
    }

    $errors = $this->employeesModel->errors();

    return $this->response->setStatusCode(422)->setJSON([
        'success' => false,
        'primary' => false,
        'message' => 'Failed to save payroll settings',
        'errors'  => $errors,
    ]);
}
    public function removeBankAccount($accountId)
    {
        $account = $this->employeeBankModel->find($accountId);

        if (!$account) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Bank account not found");
        }

        $employee = $this->employeesModel->find($account["employee_id"]);
        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Employee not found");
        }

        try {
            if ($this->employeeBankModel->delete($accountId)) {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Bank account removed successfully");
            } else {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("error", "Failed to remove bank account");
            }
        } catch (\Exception $e) {
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Error: " . $e->getMessage());
        }
    }

    public function loadRemoveBenefitModal($benefitHashId)
    {
        $benefit = $this->employeeBenefitModel
            ->where("hash_id", $benefitHashId)
            ->first();

        if (!$benefit) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Benefit not found.');
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_remove_benefit_confirmation",
            [
                "benefitHashId" => $benefitHashId,
                "benefit" => $benefit,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    public function removeBenefit($benefitHashId)
    {
        $benefit = $this->employeeBenefitModel
            ->where("hash_id", $benefitHashId)
            ->first();

        if (!$benefit) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Benefit not found");
        }

        $employee = $this->employeesModel->find($benefit["employee_id"]);
        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Employee not found");
        }

        try {
            if (
                $this->employeeBenefitModel
                    ->where("hash_id", $benefitHashId)
                    ->delete(null, true)
            ) {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Benefit removed successfully");
            } else {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("error", "Failed to remove benefit");
            }
        } catch (\Exception $e) {
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Error: " . $e->getMessage());
        }
    }
    public function loadRemoveDeductionModal($deductionHashId)
    {
        $deduction = $this->employeeDeductionModel
            ->where("hash_id", $deductionHashId)
            ->first();

        if (!$deduction) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Deduction not found.');
        }

        helper("form");
        return $this->render(
            $this->viewPrefix . "employees/_remove_deduction_confirmation",
            [
                "deductionHashId" => $deductionHashId,
                "deduction" => $deduction,
                "adminLink" => $this->adminLink,
            ],
        );
    }

    public function removeDeduction($deductionHashId)
    {
        $deduction = $this->employeeDeductionModel
            ->where("hash_id", $deductionHashId)
            ->first();

        if (!$deduction) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Deduction not found");
        }

        $employee = $this->employeesModel->find($deduction["employee_id"]);
        if ($employee === null) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Employee not found");
        }

        try {
            if (
                $this->employeeDeductionModel
                    ->where("hash_id", $deductionHashId)
                    ->delete()
            ) {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("message", "Deduction removed successfully");
            } else {
                return redirect()
                    ->to($this->adminLink . "edit/" . $employee->hash_id)
                    ->with("error", "Failed to remove deduction");
            }
        } catch (\Exception $e) {
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("error", "Error: " . $e->getMessage());
        }
    }

    public function returnVehicle($assignmentHashId)
    {
        $input = json_decode($this->request->getBody(), true);

        $data = [
            "return_date" => $input["return_date"] ?? date("Y-m-d"),
            "status" => "Returned",
        ];

        if (
            $this->vehicleAssignmentModel
                ->where("hash_id", $assignmentHashId)
                ->set($data)
                ->update()
        ) {
            return $this->response->setJSON([
                'success' => true,
                'primary' => true,
                'message' => 'Vehicle returned successfully',
            ]);
        }

        return $this->response->setStatusCode(422)->setJSON([
            'success' => false,
            'primary' => false,
            'error'   => 'Failed to return vehicle',
        ]);
    }

    //add deduction for employee
    public function addDeduction($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $deductionTypes = $this->getDeductionTypes();

        helper("form");
        $view = $this->viewPrefix . "/employees/_add_deduction";
        $data = [
            "employee" => $employee,
            "adminLink" => $this->adminLink,
            "deductionTypes" => $deductionTypes,
        ];
        return $this->render($view, $data);
    }

    private function getDeductionTypes()
    {
        return $this->deductionTypesModel->where("status", "Active")->findAll();
    }

    public function saveDeduction($hash_id)
    {
        $employee = $this->employeesModel
            ->where("employees.hash_id", $hash_id)
            ->first();

        if (!$employee) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'primary' => false,
                    'error'   => 'Invalid employee ID.',
                ]);
            }
            return redirect()
                ->to($this->backLink)
                ->with("error", "Invalid employee ID.");
        }

        $data = [
            "employee_id" => $employee->id,
            "deduction_type_id" => $this->request->getPost("deduction_type_id"),
            "amount" => $this->request->getPost("amount"),
            "effective_date" => $this->request->getPost("effective_date"),
            "end_date" => $this->request->getPost("end_date") ?: null,
            "status" => "Active",
        ];

        if ($this->employeeDeductionModel->insert($data)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'primary' => true,
                    'message' => 'Deduction added successfully',
                ]);
            }
            return redirect()
                ->to($this->adminLink . "edit/" . $employee->hash_id)
                ->with("message", "Deduction added successfully");
        }

        $errorMessage =
            "Failed to add deduction: " .
            implode(", ", $this->employeeDeductionModel->errors());
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(422)->setJSON([
                'success' => false,
                'primary' => false,
                'error'   => $errorMessage,
            ]);
        }
        return redirect()->to($this->backLink)->with("error", $errorMessage);
    }

    //get deduction for employee
    public function getDeductions($hashId)
    {
        log_message(
            "info",
            "[GET_DEDUCTIONS] Received request for hash ID: " . $hashId,
        );

        try {
            $employee = $this->employeesModel
                ->where("employees.hash_id", $hashId)
                ->first();

            if (!$employee) {
                log_message(
                    "error",
                    "[GET_DEDUCTIONS] Employee not found for hash ID: " .
                    $hashId,
                );
                return $this->response->setJSON([
                    "primary" => false,
                    "message" => "Employee not found",
                ]);
            }

            log_message(
                "info",
                "[GET_DEDUCTIONS] Found employee - ID: " . $employee->id,
            );

            $deductions = $this->employeeDeductionModel->getEmployeeDeductionsWithDetails(
                $employee->id,
            );

            log_message(
                "info",
                "[GET_DEDUCTIONS] Retrieved " .
                count($deductions) .
                " deductions",
            );

            return $this->response->setJSON($deductions);
        } catch (\Exception $e) {
            log_message(
                "error",
                "[GET_DEDUCTIONS] Exception: " . $e->getMessage(),
            );
            log_message(
                "error",
                "[GET_DEDUCTIONS] Stack trace: " . $e->getTraceAsString(),
            );
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Error loading deductions: " . $e->getMessage(),
            ]);
        }
    }

    //load remove bankaccount
    public function loadRemoveBankAccountModal($accountId)
    {
        log_message("debug", "Deduction found: " . ($accountId ? "yes" : "no"));

        $view = $this->viewPrefix . "employees/_remove_bank_account_confirmation";
        $data = [
            "accountId" => $accountId,
            "adminLink" => $this->adminLink,
        ];
        return $this->render($view, $data);
    }

     /**
     * Get payroll settings for an employee
     */
      public function getPayrollSettings($hashId)
    {
        // Prevent caching
        $this->response->setHeader(
            "Cache-Control",
            "no-store, no-cache, must-revalidate, max-age=0",
        );
        $this->response->setHeader("Pragma", "no-cache");

        try {
            $employee = $this->employeesModel
                ->where("employees.hash_id", $hashId)
                ->first();

            if (! $employee) {
                return $this->response->setJSON([
                    "primary" => false,
                    "message" => "Employee not found",
                ]);
            }

            // Get employee payroll settings
            $payrollSettings = [
                "basic_salary" => $employee->basic_salary,
                "labour_union_member" => $employee->labour_union_member,
                "provident_fund_plan_code" => $employee->provident_fund_plan_code,
                "pension_rule_code" => $employee->pension_rule_code,
                "provident_fund_bank_account" => $employee->provident_fund_bank_account,
            ];


            $employeePositionsModel = new EmployeePositionsModel();
            $currentAssignment      = $employeePositionsModel->getCurrentAssignment((int) $employee->id);

            if ($currentAssignment) {
                $payrollSettings["position_id"]          = $currentAssignment->position_id ?? null;
                $payrollSettings["position_grade_id"]    = $currentAssignment->grade_id ?? null;
                $payrollSettings["position_level_id"]    = $currentAssignment->level_id ?? null;
                $payrollSettings["position_salary"]      = $currentAssignment->salary ?? null;
                $payrollSettings["position_start_date"]  = $currentAssignment->start_date ?? null;
                $payrollSettings["position_end_date"]    = $currentAssignment->end_date ?? null;
                $payrollSettings["position_reason"]      = $currentAssignment->reason ?? null;
                $payrollSettings["employee_position_id"] = $currentAssignment->id ?? null;
            }

            return $this->response->setJSON([
                "primary"  => true,
                "employee" => $payrollSettings,
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Error loading payroll settings.",
            ]);
        }
    }

    
          
    /**
     * Get employee data by hash ID for AJAX requests
     */
    public function getEmployeeByHashId($hashId)
    {
        log_message(
            "info",
            "[GET_EMPLOYEE_BY_HASH] Received request for hash ID: " . $hashId,
        );

        $employee = $this->employeesModel
            ->where("employees.hash_id", $hashId)
            ->first();

        if (!$employee) {
            log_message(
                "error",
                "[GET_EMPLOYEE_BY_HASH] Employee not found for hash ID: " .
                $hashId,
            );
            return $this->response->setJSON([
                "primary" => false,
                "message" => "Employee not found",
            ]);
        }

        log_message(
            "info",
            "[GET_EMPLOYEE_BY_HASH] Found employee - ID: " .
            $employee->id .
            ", Name: " .
            ($employee->first_name ?? "N/A") .
            " " .
            ($employee->father_name ?? "N/A"),
        );

        return $this->response->setJSON([
            "primary" => true,
            "employee" => [
                "id" => $employee->id,
                "hash_id" => $employee->hash_id,
                "first_name" => $employee->first_name,
                "father_name" => $employee->father_name,
                "employee_code" => $employee->employee_code,
            ],
        ]);
    }
}
