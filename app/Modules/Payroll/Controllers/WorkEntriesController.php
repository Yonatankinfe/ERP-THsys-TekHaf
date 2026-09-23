<?php

namespace App\Modules\Payroll\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Payroll\Entities\WorkEntry;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Payroll\Models\WorkEntryBatchesModel;

class WorkEntriesController extends AdminController
{
    protected $workEntriesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Payroll\Views\WorkEntries\\';
    protected $modelPrefix = 'App\Modules\Payroll\Models\\';

    protected function getScopedDepartmentId(): ?int
    {
        if (auth()->user()->can('workentries.all_access')) {
            return null;
        }

        $employeesModel = model(EmployeesModel::class);
        $employee = $employeesModel->getEmployeeByUserId((int) auth()->user()->id);
        $employeeId = (int) ($employee->id ?? 0);

        if ($employeeId > 0) {
            $departmentsModel = model(DepartmentsModel::class);
            $headDepartment = $departmentsModel->getEmployeeDepartment($employeeId);
            $headDepartmentId = (int) ($headDepartment->id ?? 0);
            if ($headDepartmentId > 0) {
                return $headDepartmentId;
            }
        }

        $departmentId = (int) ($employee->department_id ?? 0);
        return $departmentId > 0 ? $departmentId : null;
    }

    protected function canAccessWorkEntry(?object $workEntry): bool
    {
        if ($workEntry === null) {
            return false;
        }

        if (auth()->user()->can('workentries.all_access')) {
            return true;
        }

        $employeesModel = model(EmployeesModel::class);
        $employee = $employeesModel->find((int) ($workEntry->employee_id ?? 0));
        if ($employee === null) {
            return false;
        }

        $scopedDepartmentId = $this->getScopedDepartmentId();
        if ($scopedDepartmentId === null) {
            return false;
        }

        return (int) ($employee->department_id ?? 0) > 0
            && (int) ($employee->department_id ?? 0) === $scopedDepartmentId;
    }

    protected function canAccessEmployeeId(int $employeeId): bool
    {
        if ($employeeId <= 0) {
            return false;
        }

        if (auth()->user()->can('workentries.all_access')) {
            return true;
        }

        $employeesModel = model(EmployeesModel::class);
        $employee = $employeesModel->find($employeeId);
        if ($employee === null) {
            return false;
        }

        $scopedDepartmentId = $this->getScopedDepartmentId();
        if ($scopedDepartmentId === null) {
            return false;
        }

        return (int) ($employee->department_id ?? 0) > 0
            && (int) ($employee->department_id ?? 0) === $scopedDepartmentId;
    }

    protected function organizeEntriesForCalendar(array $workEntries, int $year, int $month): array
    {
        $daysInMonth = (int) cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $employees = [];
        $batchByDay = [];
        $batches = [];

        foreach ($workEntries as $entry) {
            $employeeId = (int) ($entry->employee_id ?? 0);
            if ($employeeId <= 0) {
                continue;
            }

            if (! isset($employees[$employeeId])) {
                $firstName = trim((string) ($entry->first_name ?? ''));
                $fatherName = trim((string) ($entry->father_name ?? ''));
                $fullName = trim($firstName . ' ' . $fatherName);

                $employees[$employeeId] = [
                    'id'              => $employeeId,
                    'name'            => $fullName,
                    'employee_code'   => $entry->employee_code ?? null,
                    'employee_number' => $entry->employee_number ?? null,
                    'department_id'   => $entry->department_id ?? null,
                    'department_name' => $entry->department_name ?? null,
                    'entries'         => [],
                ];
            }

            $dateString = (string) ($entry->date ?? '');
            if ($dateString === '') {
                continue;
            }

            $day = (int) date('j', strtotime($dateString));
            if ($day < 1 || $day > $daysInMonth) {
                continue;
            }

            $employees[$employeeId]['entries'][$day] = $entry;

            $batchId = (int) ($entry->work_entry_batch_id ?? 0);
            if ($batchId > 0) {
                $batchByDay[$day] = $batchId;

                if (! isset($batches[$batchId])) {
                    $batches[$batchId] = [
                        'id' => $batchId,
                        'start_date' => (string) ($entry->batch_start_date ?? ''),
                        'end_date' => (string) ($entry->batch_end_date ?? ''),
                    ];
                }
            }
        }

        $employeesList = array_values($employees);
        usort($employeesList, static function (array $a, array $b): int {
            return strcmp((string) ($a['name'] ?? ''), (string) ($b['name'] ?? ''));
        });

        return [
            'year'       => $year,
            'month'      => $month,
            'daysInMonth' => $daysInMonth,
            'employees'   => $employeesList,
            'batchByDay'  => $batchByDay,
            'batches'     => array_values($batches),
        ];
    }

    protected function initialize()
    {
        if ($this->request->hasHeader('HX-Request')) {
            service('toolbar')->disable();
        }
    }

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->workEntriesModel = model($this->modelPrefix . 'WorkEntriesModel');
        $this->adminLink = site_url(ADMIN_AREA . '/payroll/work-entries/');
    }

    protected function renderIndexForPeriod(int $year, int $month)
    {
        $departmentId = $this->getScopedDepartmentId();
        $workEntries  = $this->workEntriesModel->getCalendarEntriesByMonth($year, $month, $departmentId);
        $stats        = $this->workEntriesModel->getWorkEntriesStats($year, $month, $departmentId);
        $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);

        $departmentsModel = model(DepartmentsModel::class);
        $departments      = $departmentsModel->getActiveDepartments();

        $view = $this->viewPrefix . 'index';
        $data = [
            'workEntries'  => $workEntries,
            'calendarData' => $calendarData,
            'stats'        => $stats,
            'currentYear'  => $year,
            'currentMonth' => $month,
            'adminLink'    => $this->adminLink,
            'departments'  => $departments,
        ];

        return $this->render($view, $data);
    }

    public function index()
    {
        if (! auth()->user()->can('workentries.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $year = (int)($this->request->getGet('year') ?? date('Y'));
        $month = (int)($this->request->getGet('month') ?? date('n'));

        $departmentId = $this->getScopedDepartmentId();

        $workEntries = $this->workEntriesModel->getCalendarEntriesByMonth($year, $month, $departmentId);
        $stats = $this->workEntriesModel->getWorkEntriesStats($year, $month, $departmentId);
        $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);
        $departmentsModel = model(DepartmentsModel::class);
        $departments = $departmentsModel->getActiveDepartments();

        $view = $this->viewPrefix . 'index';
        $data = [
            'workEntries' => $workEntries,
            'calendarData' => $calendarData,
            'stats' => $stats,
            'currentYear' => $year,
            'currentMonth' => $month,
            'adminLink' => $this->adminLink,
            'departments' => $departments,
        ];

        return $this->render($view, $data);
    }

    /**
     * Generate work entries for date range
     */
    public function generateEntries()
    {
        if (! auth()->user()->can('workentries.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $existingBatchId = (int) ($this->request->getPost('existing_batch_id') ?? 0);
        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');

        if (! $startDate || ! $endDate) {
            return redirect()->to($this->adminLink)->with('error', 'Start date and end date are required.');
        }

        if (strtotime($startDate) > strtotime($endDate)) {
            return redirect()->to($this->adminLink)->with('error', 'Start date cannot be after end date.');
        }

        $departmentId = $this->getScopedDepartmentId();
        $generatedBy = (int) auth()->user()->id;

        $batchesModel = model(WorkEntryBatchesModel::class);
        if ($existingBatchId > 0) {
            $success = $this->workEntriesModel->generateMissingWorkEntriesForBatch($existingBatchId, $departmentId, $generatedBy);
            if ($success) {
                return redirect()->to($this->adminLink)->with('message', 'Missing work entries generated successfully for the selected batch.');
            }

            return redirect()->to($this->adminLink)->with('error', 'Failed to generate missing work entries for the selected batch.');
        }

        if ($batchesModel->hasOverlappingBatch($startDate, $endDate, $departmentId)) {
            return redirect()->to($this->adminLink)
                ->with('error', 'Work entries already exist for the selected date range. Please choose a different range.');
        }

        $success = $this->workEntriesModel->generateWorkEntries($startDate, $endDate, $departmentId, $generatedBy);

        if ($success) {
            return redirect()->to($this->adminLink)->with('message', 'Work entries generated successfully for the selected date range.');
        } else {
            return redirect()->to($this->adminLink)->with('error', 'Failed to generate work entries. Please check company work settings.');
        }
    }

    /**
     * Show individual work entry details
     */
    public function show($hashId)
    {
        if (! auth()->user()->can('workentries.view')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);

        if (!$workEntry) {
            return redirect()->to($this->adminLink)->with('error', 'Work entry not found.');
        }

        if (! $this->canAccessWorkEntry($workEntry)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeesModel = model(EmployeesModel::class);
        $employee       = $employeesModel->find($workEntry->employee_id);

        $approvedByName = null;
        if (! empty($workEntry->approved_by)) {
            $db = \Config\Database::connect();
            $approver = $db->table('users')
                ->select('first_name, last_name, username')
                ->where('id', (int) $workEntry->approved_by)
                ->get()
                ->getRowArray();

            if (! empty($approver)) {
                $fullName = trim((string) (($approver['first_name'] ?? '') . ' ' . ($approver['last_name'] ?? '')));
                $approvedByName = $fullName !== '' ? $fullName : ($approver['username'] ?? null);
            }
        }

        $view = $this->viewPrefix . 'show';
        $data = [
            'workEntry' => $workEntry,
            'employee' => $employee,
            'approvedByName' => $approvedByName,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Edit work entry
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('workentries.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);

        if ($workEntry === null) {
            return redirect()->back()->with('error', 'Work entry not found.');
        }

        if (! $this->canAccessWorkEntry($workEntry)) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $companyModel = model(CompanyWorkSettingsModel::class);
        $workSettings = $companyModel->first();

        $dayOfWeek = $workEntry->date ? date('D', strtotime((string) $workEntry->date)) : null;
        $workTimesForDay = $dayOfWeek ? $companyModel->getWorkTimesForDay($dayOfWeek) : null;

        $companyWorkSettings = [
            'daily_work_hours' => $workSettings->daily_work_hours ?? 8,
            'break_hours' => $workSettings->break_hours ?? 1,
            'work_start_time' => $workTimesForDay['start_time'] ?? ($workSettings->work_start_time ?? '08:30'),
            'work_end_time' => $workTimesForDay['end_time'] ?? ($workSettings->work_end_time ?? '17:30'),
        ];

        $employeesModel = model(EmployeesModel::class);
        $employee       = $employeesModel->find($workEntry->employee_id);

        helper('form');
   $canEdit = auth()->user()->can('workentries.edit');
        if (($workEntry->employment_status ?? 'Active') !== 'Active') {
            $canEdit = false;
        }
        $view = $this->viewPrefix . 'form';
        $data = [
            'workEntry' => $workEntry,
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'companyWorkSettings' => $companyWorkSettings,
                        'canEdit' => $canEdit,

        ];

        return $this->render($view, $data);
    }

    public function editModal($hashId)
    {
        if (! auth()->user()->can('workentries.view') && ! auth()->user()->can('workentries.edit')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);

        if ($workEntry === null) {
            return $this->response->setStatusCode(404)->setBody('Work entry not found.');
        }

        if (! $this->canAccessWorkEntry($workEntry)) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $companyModel  = model(CompanyWorkSettingsModel::class);
        $workSettings  = $companyModel->first();
        $dayOfWeek = $workEntry->date ? date('D', strtotime((string) $workEntry->date)) : null;
        $workTimesForDay = $dayOfWeek ? $companyModel->getWorkTimesForDay($dayOfWeek) : null;

        $companyWorkSettings = [
            'daily_work_hours' => $workSettings->daily_work_hours ?? 8,
            'break_hours' => $workSettings->break_hours ?? 1,
            'work_start_time' => $workTimesForDay['start_time'] ?? ($workSettings->work_start_time ?? '08:30'),
            'work_end_time' => $workTimesForDay['end_time'] ?? ($workSettings->work_end_time ?? '17:30'),
        ];

        $employeesModel = model(EmployeesModel::class);
        $employee       = $employeesModel->find($workEntry->employee_id);

        helper('form');
        $canEdit = auth()->user()->can('workentries.edit');

        return view($this->viewPrefix . '_edit_modal', [
            'workEntriesView' => $this->viewPrefix,
            'workEntry' => $workEntry,
            'employee' => $employee,
            'adminLink' => $this->adminLink,
            'companyWorkSettings' => $companyWorkSettings,
                        'canEdit' => $canEdit,

            'errors' => [],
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

        $isHtmx = $this->request->hasHeader('HX-Request');

        if (! auth()->user()->can('workentries.edit')) {
            if ($isHtmx) {
                return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
            }

            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $workEntryId !== null
            ? $this->workEntriesModel->find($workEntryId)
            : new WorkEntry();

        if ($workEntry === null) {
            if ($isHtmx) {
                return $this->response->setStatusCode(404)->setBody('Work entry not found.');
            }

            return redirect()->to($currentUrl)->withInput()->with('error', 'Work entry not found.');
        }

        if (! $this->canAccessWorkEntry($workEntry)) {
            if ($isHtmx) {
                return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
            }

            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $allowedFields = [
            'clock_in', 'clock_out', 'work_time', 'overtime_time',
            'late_minutes', 'early_minutes', 'absent', 'absent_type', 'exception',
            'calculated_hours', 'calculated_overtime_hours',
            'normal_days_overtime', 'night_overtime', 'weekend_overtime', 'holiday_overtime',
            'is_weekend', 'is_holiday'
        ];
        foreach ($allowedFields as $field) {
            $value = $this->request->getPost($field);

            if (in_array($field, ['absent', 'is_weekend', 'is_holiday'])) {
                $workEntry->{$field} = $value ? 1 : 0;
            } elseif ($value !== null) {
                $workEntry->{$field} = $value;
            }
        }

        if ((int) ($workEntry->absent ?? 0) !== 1) {
            $workEntry->absent_type = null;
        }

        $entryDate = $workEntry->date ?? null;
        $dayOfWeek = $entryDate ? date('D', strtotime((string) $entryDate)) : null;
        if ($dayOfWeek) {
            $companyModel  = model(CompanyWorkSettingsModel::class);
            $workTimesForDay = $companyModel->getWorkTimesForDay($dayOfWeek);

            $clockIn  = trim((string) ($workEntry->clock_in ?? ''));
            $clockOut = trim((string) ($workEntry->clock_out ?? ''));

            $isWorkingDayEntry = ((float) ($workEntry->normal ?? 0)) > 0;

            if ($isWorkingDayEntry && (int) ($workEntry->absent ?? 0) !== 1 && $clockIn !== '' && $clockOut !== '') {
                $scheduledStart = trim((string) ($workTimesForDay['start_time'] ?? ''));
                $scheduledEnd   = trim((string) ($workTimesForDay['end_time'] ?? ''));

                if ($scheduledStart !== '' && $scheduledEnd !== '') {
                    $clockInTs = strtotime('2000-01-01 ' . $clockIn);
                    $clockOutTs = strtotime('2000-01-01 ' . $clockOut);
                    $startTs = strtotime('2000-01-01 ' . $scheduledStart);
                    $endTs = strtotime('2000-01-01 ' . $scheduledEnd);

                    if ($clockInTs !== false && $clockOutTs !== false && $startTs !== false && $endTs !== false) {
                        $lateMinutes = 0;
                        if ($clockInTs > $startTs) {
                            $lateMinutes = (int) round(($clockInTs - $startTs) / 60);
                        }

                        $earlyMinutes = 0;
                        if ($clockOutTs < $endTs) {
                            $earlyMinutes = (int) round(($endTs - $clockOutTs) / 60);
                        }

                        $workEntry->late_minutes = $lateMinutes;
                        $workEntry->early_minutes = $earlyMinutes;
                    }
                }
            }
        }

        $normalOvertime  = (float) ($workEntry->normal_days_overtime ?? 0);
        $nightOvertime   = (float) ($workEntry->night_overtime ?? 0);
        $weekendOvertime = (float) ($workEntry->weekend_overtime ?? 0);
        $holidayOvertime = (float) ($workEntry->holiday_overtime ?? 0);

        $totalOvertime = $normalOvertime + $nightOvertime + $weekendOvertime + $holidayOvertime;

        if ((int) ($workEntry->absent ?? 0) === 1) {
            $totalOvertime = 0.0;
            $workEntry->normal_days_overtime = 0;
            $workEntry->night_overtime = 0;
            $workEntry->weekend_overtime = 0;
            $workEntry->holiday_overtime = 0;
        }

        $workEntry->calculated_overtime_hours = $totalOvertime;
        $workEntry->overtime_time = $totalOvertime;

        $validation = Services::validation();
        $validation->setRules($this->workEntriesModel->validationRules);

        if (! $validation->run($workEntry->toArray())) {
            if ($isHtmx) {
                $companyModel  = model(CompanyWorkSettingsModel::class);
                $workSettings  = $companyModel->first();
                $entryDate = $workEntry->date ?? null;
                $dayOfWeek = $entryDate ? date('D', strtotime((string) $entryDate)) : null;
                $workTimesForDay = $dayOfWeek ? $companyModel->getWorkTimesForDay($dayOfWeek) : null;
                $companyWorkSettings = [
                    'daily_work_hours' => $workSettings->daily_work_hours ?? 8,
                    'break_hours' => $workSettings->break_hours ?? 1,
                    'work_start_time' => $workTimesForDay['start_time'] ?? ($workSettings->work_start_time ?? '08:30'),
                    'work_end_time' => $workTimesForDay['end_time'] ?? ($workSettings->work_end_time ?? '17:30'),
                ];

                $employeesModel = model(EmployeesModel::class);
                $employee       = $employeesModel->find($workEntry->employee_id);

                helper('form');

                return $this->response
                    ->setStatusCode(422)
                    ->setBody(view($this->viewPrefix . '_edit_modal', [
                        'workEntriesView' => $this->viewPrefix,
                        'workEntry' => $workEntry,
                        'employee' => $employee,

                        'adminLink' => $this->adminLink,
                        'companyWorkSettings' => $companyWorkSettings,
                        'errors' => $validation->getErrors(),
                    ]));
            }

            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        if ($this->workEntriesModel->save($workEntry)) {
            if ($isHtmx) {
                $entryDate = $workEntry->date ?? null;
                $year  = $entryDate ? (int) date('Y', strtotime($entryDate)) : (int) date('Y');
                $month = $entryDate ? (int) date('n', strtotime($entryDate)) : (int) date('n');

                return $this->response
                    ->setHeader('HX-Trigger', json_encode([
                        'closeModal' => true,
                        'refreshWorkEntriesCalendar' => [
                            'year' => $year,
                            'month' => $month,
                        ],
                    ]))
                    ->setStatusCode(204);
            }

            return redirect()->to($this->adminLink)->with('message', 'Work entry updated successfully.');
        }

        if ($isHtmx) {
            return $this->response->setStatusCode(500)->setBody('Failed to update work entry.');
        }

        return redirect()->to($currentUrl)->withInput()->with('error', 'Failed to update work entry.');
    }

    /**
     * Approve work entry
     */
    public function approve($hashId)
    {
        if (! auth()->user()->can('workentries.approve')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);
        if (! $this->canAccessWorkEntry($workEntry)) {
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
        if (! auth()->user()->can('workentries.reject')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);
        if (! $this->canAccessWorkEntry($workEntry)) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $success = $this->workEntriesModel->updateStatus($hashId, 'Rejected', auth()->user()->id);

        if ($success) {
            return redirect()->back()->with('message', 'Work entry rejected successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to reject work entry.');
        }
    }

    public function massApproveModal()
    {
        if (! auth()->user()->can('workentries.approve')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));

        if ($month < 1 || $month > 12) {
            $month = (int) date('n');
        }

        $departmentsModel = model(DepartmentsModel::class);
        $departments      = $departmentsModel->getActiveDepartments();

        $monthName = date('F', mktime(0, 0, 0, $month, 1));

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $monthStartDate = date('Y-m-01', strtotime($baseDate));
        $monthEndDate   = date('Y-m-t', strtotime($baseDate));

        $scopedDepartmentId = $this->getScopedDepartmentId();
        $batchesModel = model(WorkEntryBatchesModel::class);
        $workEntryBatches = $batchesModel->getOverlappingBatches($monthStartDate, $monthEndDate, $scopedDepartmentId);

        if (! empty($workEntryBatches)) {
            $workEntryBatches = array_values(array_filter(
                $workEntryBatches,
                function ($batch) use ($scopedDepartmentId) {
                    $batchId = (int) ($batch->id ?? 0);
                    if ($batchId <= 0) {
                        return false;
                    }
                    return $this->workEntriesModel->batchHasPendingEntries($batchId, $scopedDepartmentId);
                }
            ));
        }

        return view($this->viewPrefix . '_mass_approve_modal', [
            'adminLink'    => $this->adminLink,
            'year'         => $year,
            'month'        => $month,
            'monthName'    => $monthName,
            'departments'  => $departments,
            'workEntryBatches' => $workEntryBatches,
        ]);
    }

    public function massUnapproveModal()
    {
        if (! auth()->user()->can('workentries.approve')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));

        if ($month < 1 || $month > 12) {
            $month = (int) date('n');
        }

        $departmentsModel = model(DepartmentsModel::class);
        $departments      = $departmentsModel->getActiveDepartments();

        $monthName = date('F', mktime(0, 0, 0, $month, 1));

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $monthStartDate = date('Y-m-01', strtotime($baseDate));
        $monthEndDate   = date('Y-m-t', strtotime($baseDate));

        $scopedDepartmentId = $this->getScopedDepartmentId();
        $batchesModel = model(WorkEntryBatchesModel::class);
        $workEntryBatches = $batchesModel->getOverlappingBatches($monthStartDate, $monthEndDate, $scopedDepartmentId);

        if (! empty($workEntryBatches)) {
            $workEntryBatches = array_values(array_filter(
                $workEntryBatches,
                function ($batch) use ($scopedDepartmentId) {
                    $batchId = (int) ($batch->id ?? 0);
                    if ($batchId <= 0) {
                        return false;
                    }
                    return $this->workEntriesModel->batchHasApprovedEntries($batchId, $scopedDepartmentId);
                }
            ));
        }

        return view($this->viewPrefix . '_mass_unapprove_modal', [
            'adminLink'    => $this->adminLink,
            'year'         => $year,
            'month'        => $month,
            'monthName'    => $monthName,
            'departments'  => $departments,
            'workEntryBatches' => $workEntryBatches,
        ]);
    }
public function massUnapprove()
{
    if (! auth()->user()->can('workentries.approve')) {
        $message = lang('Bonfire.notAuthorized');
        if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $message,
            ]);
        }

        session()->setFlashdata('error', $message);
        return $this->renderIndexForPeriod((int) date('Y'), (int) date('n'));
    }

    $year         = (int) $this->request->getPost('year');
    $month        = (int) $this->request->getPost('month');
    $departmentId = $this->request->getPost('department_id');
    $batchId      = (int) ($this->request->getPost('work_entry_batch_id') ?? 0);

    if ($batchId <= 0) {
        $message = 'Work entry range is required.';
        if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $message,
            ]);
        }

        session()->setFlashdata('error', $message);
        return $this->renderIndexForPeriod((int) date('Y'), (int) date('n'));
    }

    $departmentFilter = ($departmentId !== null && $departmentId !== '')
        ? (int) $departmentId
        : null;

    $scopedDepartmentId = $this->getScopedDepartmentId();
    if ($scopedDepartmentId !== null) {
        $departmentFilter = $scopedDepartmentId;
    }

    $workEntries = $this->workEntriesModel->getApprovedEntriesForBatch($batchId, $departmentFilter);
    if (empty($workEntries)) {
        $message = 'No approved work entries found for the selected period.';
        return redirect()
            ->to($this->adminLink)
            ->with('error', $message);
    }

    $unapprovedCount = 0;
    $failedCount     = 0;

    foreach ($workEntries as $entry) {
        $success = $this->workEntriesModel->updateStatus($entry->hash_id, 'Logged', null);
        if ($success) {
            $unapprovedCount++;
        } else {
            $failedCount++;
        }
    }

    $message = "Successfully unapproved {$unapprovedCount} work entries.";
    if ($failedCount > 0) {
        $message .= " {$failedCount} failed.";
    }

    return redirect()
        ->to($this->adminLink . '?year=' . $year . '&month=' . $month)
        ->with('message', $message);
}
    public function employeeApproveModal()
    {
        if (! auth()->user()->can('workentries.approve')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $employeeId = (int) ($this->request->getGet('employee_id') ?? 0);
        $year       = (int) ($this->request->getGet('year') ?? date('Y'));
        $month      = (int) ($this->request->getGet('month') ?? date('n'));

        if ($employeeId <= 0) {
            return $this->response->setStatusCode(400)->setBody('Employee is required.');
        }

        if (! $this->canAccessEmployeeId($employeeId)) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        if ($month < 1 || $month > 12) {
            $month = (int) date('n');
        }

        $employeesModel = model(EmployeesModel::class);
        $employeeRow    = $employeesModel->getEmployeeRowWithUserName($employeeId);

        if (! $employeeRow) {
            return $this->response->setStatusCode(404)->setBody('Employee not found.');
        }

        $employeeName = trim((string) ($employeeRow['first_name'] ?? '') . ' ' . (string) ($employeeRow['last_name'] ?? ''));
        $monthName    = date('F', mktime(0, 0, 0, $month, 1));
        $baseDate = sprintf('%04d-%02d-01', $year, $month);
        $monthStartDate = date('Y-m-01', strtotime($baseDate));
        $monthEndDate   = date('Y-m-t', strtotime($baseDate));
        $unapprovedCount = $this->workEntriesModel
            ->where('employee_id', $employeeId)
            ->where('date >=', $monthStartDate)
            ->where('date <=', $monthEndDate)
            ->where('status !=', 'Approved')
            ->countAllResults();
            
        $isAllApproved = ($unapprovedCount === 0);
        return view($this->viewPrefix . '_employee_approve_modal', [
            'adminLink'     => $this->adminLink,
            'employeeId'    => $employeeId,
            'employeeName'  => $employeeName,
            'year'          => $year,
            'month'         => $month,
            'monthName'     => $monthName,
             'isAllApproved' => $isAllApproved,

        ]);
    }



    public function employeeRegenerateModal()
    {
        if (! auth()->user()->can('workentries.create')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $employeeId = (int) $this->request->getGet('employee_id');
        $year       = (int) $this->request->getGet('year');
        $month      = (int) $this->request->getGet('month');

        if ($employeeId <= 0 || $year <= 0 || $month <= 0) {
            return $this->response->setStatusCode(400)->setBody('Invalid parameters.');
        }

        if (! $this->canAccessEmployeeId($employeeId)) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $employeesModel = model(EmployeesModel::class);
        $employeeRow    = $employeesModel->getEmployeeRowWithUserName($employeeId);

        if (! $employeeRow) {
            return $this->response->setStatusCode(404)->setBody('Employee not found.');
        }

        $employeeName = trim((string) ($employeeRow['first_name'] ?? '') . ' ' . (string) ($employeeRow['last_name'] ?? ''));
        $monthName    = date('F', mktime(0, 0, 0, $month, 1));

        return view($this->viewPrefix . '_employee_regenerate_modal', [
            'adminLink'     => $this->adminLink,
            'employeeId'    => $employeeId,
            'employeeName'  => $employeeName,
            'year'          => $year,
            'month'         => $month,
            'monthName'     => $monthName,
        ]);
    }

    public function employeeRegenerateEntries()
    {
        if (! auth()->user()->can('workentries.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeeId = (int) $this->request->getPost('employee_id');
        $year       = (int) $this->request->getPost('year');
        $month      = (int) $this->request->getPost('month');

        if ($employeeId <= 0 || $year <= 0 || $month <= 0) {
            return redirect()->to($this->adminLink)->with('error', 'Employee, year and month are required.');
        }

        if (! $this->canAccessEmployeeId($employeeId)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $baseDate       = sprintf('%04d-%02d-01', $year, $month);
        $monthStartDate = date('Y-m-01', strtotime($baseDate));
        $monthEndDate   = date('Y-m-t', strtotime($baseDate));

        // Delete unapproved entries for this employee in this date range
        $db = \Config\Database::connect();
        $db->table('work_entries')
            ->where('employee_id', $employeeId)
            ->where('date >=', $monthStartDate)
            ->where('date <=', $monthEndDate)
            ->where('status !=', 'Approved')
            ->delete();

        $batchesModel = model(\App\Modules\Payroll\Models\WorkEntryBatchesModel::class);
        $batches = $batchesModel->getOverlappingBatches($monthStartDate, $monthEndDate, null);

        $generatedBy = (int) auth()->user()->id;
        $success = false;

        if (!empty($batches)) {
            foreach ($batches as $batch) {
                if ($this->workEntriesModel->generateMissingWorkEntriesForBatch((int) $batch->id, null, $generatedBy, $employeeId)) {
                    $success = true;
                }
            }
        }

        if ($success) {
            return redirect()->to($this->adminLink)->with('message', 'Unapproved work entries regenerated successfully for the employee.');
        } else {
            return redirect()->to($this->adminLink)->with('message', 'No unapproved work entries were regenerated. It is possible they are already approved or no active batches exist.');
        }
    }
    public function employeeBulkUpdateStatus()
    {
        if (! auth()->user()->can('workentries.approve')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeeId = (int) $this->request->getPost('employee_id');
        $year       = (int) $this->request->getPost('year');
        $month      = (int) $this->request->getPost('month');
        $status     = trim((string) $this->request->getPost('status'));

        if ($employeeId <= 0 || $year <= 0 || $month <= 0) {
            return redirect()->to($this->adminLink)->with('error', 'Employee, year and month are required.');
        }

        if (! $this->canAccessEmployeeId($employeeId)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        if (! in_array($status, ['Approved', 'Onhold'], true)) {
            return redirect()->to($this->adminLink)->with('error', 'Invalid status.');
        }

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        $departmentId = $this->getScopedDepartmentId();

        $existingDates = [];
        $batchesModel = model(WorkEntryBatchesModel::class);
        $overlappingBatches = $batchesModel->getOverlappingBatches($startDate, $endDate, $departmentId);

        if (! empty($overlappingBatches)) {
            $rangeStart = new \DateTimeImmutable($startDate);
            $rangeEnd = new \DateTimeImmutable($endDate);

            foreach ($overlappingBatches as $batch) {
                $batchStartRaw = (string) ($batch->start_date ?? '');
                $batchEndRaw = (string) ($batch->end_date ?? '');
                if ($batchStartRaw === '' || $batchEndRaw === '') {
                    continue;
                }

                try {
                    $batchStart = new \DateTimeImmutable($batchStartRaw);
                    $batchEnd = new \DateTimeImmutable($batchEndRaw);
                } catch (\Throwable $e) {
                    continue;
                }

                if ($batchStart > $rangeEnd || $batchEnd < $rangeStart) {
                    continue;
                }

                $effectiveStart = $batchStart > $rangeStart ? $batchStart : $rangeStart;
                $effectiveEnd = $batchEnd < $rangeEnd ? $batchEnd : $rangeEnd;

                for ($d = $effectiveStart; $d <= $effectiveEnd; $d = $d->modify('+1 day')) {
                    $existingDates[] = $d->format('Y-m-d');
                }
            }

            $existingDates = array_values(array_unique($existingDates));
            sort($existingDates);
        }

        $approvedBy = $status === 'Approved' ? auth()->user()->id : null;
        $this->workEntriesModel->bulkUpdateEmployeeStatusByDateRange($employeeId, $startDate, $endDate, $status, $approvedBy);

        return redirect()->to($this->adminLink . '?year=' . $year . '&month=' . $month)
            ->with('message', 'Work entries updated successfully.');
    }

    /**
     * Mass approve work entries
     */
    public function massApprove()
    {
        if (! auth()->user()->can('workentries.approve')) {
            $message = lang('Bonfire.notAuthorized');
            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $message,
                ]);
            }

            session()->setFlashdata('error', $message);
            return $this->renderIndexForPeriod((int) date('Y'), (int) date('n'));
        }

        $year         = (int) $this->request->getPost('year');
        $month        = (int) $this->request->getPost('month');
        $departmentId = $this->request->getPost('department_id');
        $batchId      = (int) ($this->request->getPost('work_entry_batch_id') ?? 0);

        if ($batchId <= 0) {
            $message = 'Work entry range is required.';
            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $message,
                ]);
            }

            session()->setFlashdata('error', $message);
            return $this->renderIndexForPeriod((int) date('Y'), (int) date('n'));
        }

        $departmentFilter = ($departmentId !== null && $departmentId !== '')
            ? (int) $departmentId
            : null;

        $scopedDepartmentId = $this->getScopedDepartmentId();
        if ($scopedDepartmentId !== null) {
            $departmentFilter = $scopedDepartmentId;
        }

        $workEntries = $this->workEntriesModel->getPendingEntriesForBatch($batchId, $departmentFilter);
        if (empty($workEntries)) {
            $message = 'No pending work entries found for the selected period.';
            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $message,
                ]);
            }

            return redirect()
                ->to($this->adminLink)
                ->with('error', $message);
        }

        $approvedCount = 0;
        $failedCount   = 0;
        $userId        = auth()->user()->id;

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
            $message .= " {$failedCount} failed.";
        }

        if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
            return $this->response->setJSON([
                'success'        => true,
                'message'        => $message,
                'approved_count' => $approvedCount,
                'failed_count'   => $failedCount,
            ]);
        }

        session()->setFlashdata('message', $message);

        $departmentId = $this->getScopedDepartmentId();
        $workEntries = $this->workEntriesModel->getCalendarEntriesByMonth($year, $month, $departmentId);
        $stats       = $this->workEntriesModel->getWorkEntriesStats($year, $month, $departmentId);
        $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);

        $departmentsModel = model(DepartmentsModel::class);
        $departments      = $departmentsModel->getActiveDepartments();

        $view = $this->viewPrefix . 'index';
        $data = [
            'workEntries'   => $workEntries,
            'calendarData'  => $calendarData,
            'stats'         => $stats,
            'currentYear'   => $year,
            'currentMonth'  => $month,
            'adminLink'     => $this->adminLink,
            'departments'   => $departments,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete work entry
     */
    public function delete($hashId)
    {
        if (! auth()->user()->can('workentries.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $workEntry = $this->workEntriesModel->findByHashId($hashId);

        if ($workEntry === null) {
            return redirect()->back()->with('error', 'Work entry not found.');
        }

        if (! $this->canAccessWorkEntry($workEntry)) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        if (! $this->workEntriesModel->delete($workEntry->id)) {
            return redirect()->back()->with('error', 'Failed to delete work entry.');
        }

        return redirect()->back()->with('message', 'Work entry deleted successfully.');
    }


   

    /**
     * AJAX endpoint for calendar data
     */
    public function ajaxCalendar()
    {
        if (! auth()->user()->can('workentries.list')) {
            return $this->response->setStatusCode(403)->setBody(lang('Bonfire.notAuthorized'));
        }

        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));

        $departmentId = $this->getScopedDepartmentId();
        $workEntries  = $this->workEntriesModel->getCalendarEntriesByMonth($year, $month, $departmentId);
        $calendarData = $this->organizeEntriesForCalendar($workEntries, $year, $month);
        $stats        = $this->workEntriesModel->getWorkEntriesStats($year, $month, $departmentId);

        $stats = $this->workEntriesModel->getWorkEntriesStats($year, $month, $departmentId);

        $view = $this->viewPrefix . '_calendar_table';
        $data = [
            'calendarData' => $calendarData,
            'stats'        => $stats,
            'adminLink'    => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the generate work entries modal
     */
    public function loadGenerateModal()
    {
        if (! auth()->user()->can('workentries.create')) {
            return $this->response->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        }

        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        $departmentId = $this->getScopedDepartmentId();

        $existingDates = [];
        $batchesModel = model(WorkEntryBatchesModel::class);
        $overlappingBatches = $batchesModel->getOverlappingBatches($startDate, $endDate, $departmentId);

        if (! empty($overlappingBatches)) {
            $rangeStart = new \DateTimeImmutable($startDate);
            $rangeEnd   = new \DateTimeImmutable($endDate);

            foreach ($overlappingBatches as $batch) {
                $batchStartRaw = (string) ($batch->start_date ?? '');
                $batchEndRaw   = (string) ($batch->end_date ?? '');
                if ($batchStartRaw === '' || $batchEndRaw === '') {
                    continue;
                }

                try {
                    $batchStart = new \DateTimeImmutable($batchStartRaw);
                    $batchEnd   = new \DateTimeImmutable($batchEndRaw);
                } catch (\Throwable $e) {
                    continue;
                }

                if ($batchStart > $rangeEnd || $batchEnd < $rangeStart) {
                    continue;
                }

                for ($d = $batchStart; $d <= $batchEnd; $d = $d->modify('+1 day')) {
                    $existingDates[] = $d->format('Y-m-d');
                }
            }

            $existingDates = array_values(array_unique($existingDates));
            sort($existingDates);
        }

        $workSettingsModel = model(CompanyWorkSettingsModel::class);
        $workSettings      = $workSettingsModel->getWorkSettings();
        $workingDays       = $workSettingsModel->getWorkingDaysArray();

        $view = $this->viewPrefix . '_generate_modal';
        $data = [
            'workSettings'       => $workSettings,
            'workingDays'        => $workingDays,
            'startDate'          => $startDate,
            'endDate'            => $endDate,
            'existingDates'      => $existingDates,
            'overlappingBatches' => $overlappingBatches,
        ];

        return $this->render($view, $data);
    }

    public function loadRegenerateModal()
    {
        if (! auth()->user()->can('workentries.create')) {
            return $this->response->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        }

        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        $departmentId = $this->getScopedDepartmentId();

        $batchesModel = model(WorkEntryBatchesModel::class);
        $overlappingBatches = $batchesModel->getOverlappingBatches($startDate, $endDate, $departmentId);

        $view = $this->viewPrefix . '_regenerate_modal';
        $data = [
            'overlappingBatches' => $overlappingBatches,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the import attendance modal
     */
    public function loadImportModal()
    {
        if (! auth()->user()->can('workentries.create')) {
            return $this->response->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        }

        $view = $this->viewPrefix . '_import_modal';
        $data = [];

        return $this->render($view, $data);
    }

    /**
     * Download Excel template for attendance import (CSV version - no PHP Spreadsheet needed)
     */
    public function downloadTemplate()
    {
        if (! auth()->user()->can('workentries.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        try {
            $headers = [
                lang('WorkEntries.columnEmpNo'),
                lang('WorkEntries.columnAcNo'),
                '',
                lang('WorkEntries.columnName'),
                '',
                lang('WorkEntries.columnDate'),
                lang('WorkEntries.columnTimetable'),
                lang('WorkEntries.columnOnDuty'),
                lang('WorkEntries.columnOffDuty'),
                lang('WorkEntries.columnClockIn'),
                lang('WorkEntries.columnClockOut'),
                lang('WorkEntries.columnNormalHours'),
                lang('WorkEntries.columnRealTime'),
                lang('WorkEntries.columnLateMinutes'),
                lang('WorkEntries.columnEarlyMinutes'),
                lang('WorkEntries.columnAbsent'),
                lang('WorkEntries.columnOtTime'),
                lang('WorkEntries.columnWorkTime'),
                lang('WorkEntries.columnException'),
                '',
                '',
                '',
                '',
                '',
                lang('WorkEntries.columnHoliday'),
                lang('WorkEntries.columnAttTime'),
                lang('WorkEntries.columnNdaysOt'),
                lang('WorkEntries.columnWeekendOt'),
                lang('WorkEntries.columnHolidayOt'),
            ];

            $exampleRow = [
                '001',
                'AC001',
                '',
                'John Doe',
                '',
                date('Y-m-d'),
                'General',
                '08:30',
                '17:30',
                '08:25',
                '17:35',
                '8.00',
                '8.17',
                '0',
                '0',
                '0',
                '0.17',
                '8.17',
                '',
                '',
                '',
                '',
                '',
                '',
                '0',
                '8.17',
                '0.17',
                '0',
                '0',
            ];

            $filename = 'attendance_import_template_' . date('Y-m-d') . '.csv';

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: max-age=0');
            header('Pragma: public');

            $output = fopen('php://output', 'w');
            fputcsv($output, $headers);
            fputcsv($output, $exampleRow);
            fclose($output);
            exit;
        } catch (\Exception $e) {
            log_message('error', 'Template download error: ' . $e->getMessage());
            return redirect()->to($this->adminLink)->with('error', 'Failed to generate template: ' . $e->getMessage());
        }
    }

    /**
     * Import attendance data from Excel/CSV file using native PHP (no PHP Spreadsheet)
     */

    public function importAttendance()
    {
        if (! auth()->user()->can('workentries.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $file = $this->request->getFile('attendance_file');

        if (! $file || ! $file->isValid()) {
            return redirect()->to($this->adminLink)->with('error', 'Please select a valid Excel/CSV file.');
        }

        $allowedExtensions = ['xlsx', 'csv'];
        $fileExtension = $file->getClientExtension();
        
        if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
            return redirect()->to($this->adminLink)->with('error', 'Invalid file type. Please upload .xlsx or .csv files only.');
        }

        try {
            $filePath = $file->getTempName();
            $rows = [];

            if ($fileExtension === 'csv') {
                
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
                foreach ($header as &$h) {
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                foreach ($tempRows as $row) {
                    $row = array_pad($row, count($header), '');
                    $rows[] = array_combine($header, $row);
                }

            } elseif ($fileExtension === 'xlsx') {
                if (!class_exists('ZipArchive')) {
                    throw new \Exception('ZipArchive extension is not enabled on this server. Please contact your hosting provider.');
                }

                $zip = new \ZipArchive();
                if ($zip->open($filePath) !== true) {
                    throw new \Exception("Failed to open XLSX file. File may be corrupted.");
                }

                $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
                if ($sharedStringsXml === false) {
                    throw new \Exception("Invalid XLSX file: missing sharedStrings.xml.");
                }
                
                libxml_use_internal_errors(true);
                $strings = simplexml_load_string($sharedStringsXml);
                if ($strings === false) {
                    throw new \Exception("Failed to parse sharedStrings.xml.");
                }
                
                $stringArr = [];
                foreach ($strings->si as $si) {
                    $stringArr[] = (string) $si->t;
                }

                $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
                if ($sheetXml === false) {
                    throw new \Exception("Invalid XLSX file: missing sheet1.xml.");
                }
                
                $sheet = simplexml_load_string($sheetXml);
                if ($sheet === false) {
                    throw new \Exception("Failed to parse sheet1.xml.");
                }

                $tempRows = [];
                foreach ($sheet->sheetData->row as $xmlRow) {
                    $rowData = [];
                    foreach ($xmlRow->c as $c) {
                        $attr = $c->attributes();
                        $ref = (string) $attr['r'];
                        preg_match('/([A-Z]+)(\d+)/', $ref, $matches);
                        $colLetter = $matches[1];
                        $colIndex = 0;
                        
                        for ($i = 0; $i < strlen($colLetter); $i++) {
                            $colIndex = $colIndex * 26 + (ord(strtoupper($colLetter[$i])) - ord('A') + 1);
                        }
                        $colIndex--; 
                        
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

                $maxCols = 0;
                foreach ($tempRows as $r) {
                    if (!empty($r)) {
                        $maxCols = max($maxCols, max(array_keys($r)) + 1);
                    }
                }

                for ($i = 0; $i < count($tempRows); $i++) {
                    $full = array_fill(0, $maxCols, '');
                    foreach ($tempRows[$i] as $k => $v) {
                        $full[$k] = $v;
                    }
                    $tempRows[$i] = $full;
                }

                $header = array_shift($tempRows);
                foreach ($header as &$h) {
                    $h = strtolower(preg_replace('/\s+/', '_', trim($h)));
                }
                unset($h);

                foreach ($tempRows as $row) {
                    $rows[] = array_combine($header, $row);
                }
            }

            $employeesModel = model(EmployeesModel::class);
            $imported = 0;
            $updated = 0;
            $errors = [];
            
            $rowIndex = 2; 
            foreach ($rows as $data) {
                try {
                    if (empty(trim(implode('', array_values($data))))) {
                        $rowIndex++;
                        continue;
                    }

                    $acNo = $data['acno'] ?? $data['emp_no'] ?? $data['employee_number'] ?? '';
                    $name = $data['name'] ?? $data['employee_name'] ?? '';
                    $date = $data['date'] ?? $data['work_date'] ?? '';
                    $timetable = $data['timetable'] ?? $data['schedule'] ?? 'General';
                    $onDuty = $data['on_duty'] ?? $data['start_time'] ?? '';
                    $offDuty = $data['off_duty'] ?? $data['end_time'] ?? '';
                    $clockIn = $data['clock_in'] ?? $data['punch_in'] ?? '';
                    $clockOut = $data['clock_out'] ?? $data['punch_out'] ?? '';
                    $normal = $data['normal_hours'] ?? $data['normal'] ?? '';
                    $realTime = $data['real_time'] ?? $data['actual_hours'] ?? '';
                    $lateMinutes = $data['late_minutes'] ?? $data['late'] ?? '';
                    $early = $data['early_minutes'] ?? $data['early'] ?? '';
                    $absent = $data['absent'] ?? $data['absence'] ?? '';
                    $otTime = $data['ot_time'] ?? $data['overtime'] ?? '';
                    $workTime = $data['work_time'] ?? $data['total_hours'] ?? '';
                    $exception = $data['exception'] ?? $data['remark'] ?? '';
                    $holiday = $data['holiday'] ?? $data['is_holiday'] ?? '';
                    $attTime = $data['att_time'] ?? $data['attendance_hours'] ?? '';
                    $normalDays2 = $data['ndays_ot'] ?? $data['normal_ot'] ?? '';
                    $weekend2 = $data['weekend_ot'] ?? $data['weekend_overtime'] ?? '';
                    $holiday2 = $data['holiday_ot'] ?? $data['holiday_overtime'] ?? '';

                    if (empty($acNo) && empty($name)) {
                        $rowIndex++;
                        continue;
                    }

                    $employee = null;

                    if (!empty($acNo)) {
                        $employee = $employeesModel->findByAcNoSimple($acNo);
                    }

                    if (!$employee && !empty($name)) {
                        $employee = $employeesModel->findByNameSimple($name);
                    }

                    if (!$employee) {
                        $errors[] = "Row {$rowIndex}: Employee not found (AC: $acNo, Name: $name)";
                        $rowIndex++;
                        continue;
                    }

                    $workDate = date('Y-m-d', strtotime($date));
                    if ($workDate == '1970-01-01') {
                        $errors[] = "Row {$rowIndex}: Invalid date format for '$date'";
                        $rowIndex++;
                        continue;
                    }

                    $existingEntry = $this->workEntriesModel->findByEmployeeIdAndDate($employee->id, $workDate);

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
                        'normal_days_overtime' => $this->parseDecimal($normalDays2),
                        'weekend_overtime' => $this->parseDecimal($weekend2),
                        'holiday_overtime' => $this->parseDecimal($holiday2),
                        'is_weekend' => $this->isWeekend($workDate) ? 1 : 0,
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

                    $rowIndex++;

                } catch (\Exception $e) {
                    $errors[] = "Row {$rowIndex}: " . $e->getMessage();
                    $rowIndex++;
                }
            }

            $message = "Import completed! Imported: $imported, Updated: $updated";
            if (!empty($errors)) {
                $errorCount = count($errors);
                $message .= ". Errors: " . implode(', ', array_slice($errors, 0, 5));
                if ($errorCount > 5) {
                    $message .= " and " . ($errorCount - 5) . " more";
                }
                log_message('error', 'Attendance import errors: ' . implode('; ', $errors));
            }

            return redirect()->to($this->adminLink)->with('message', $message);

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

    private function isWeekend($date)
    {
        $dayOfWeek = date('N', strtotime($date));
        return ($dayOfWeek >= 6); // 6 = Saturday, 7 = Sunday
    }

    private function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(9));
        } while ($this->workEntriesModel->where('hash_id', $hashId)->first());
        
        return $hashId;
    }

    public function ajaxSkippedEmployeesModal()
    {
        $year  = (int) ($this->request->getGet('year') ?? date('Y'));
        $month = (int) ($this->request->getGet('month') ?? date('n'));
        $departmentId = $this->getScopedDepartmentId();

        $baseDate  = sprintf('%04d-%02d-01', $year, $month);
        $startDate = date('Y-m-01', strtotime($baseDate));
        $endDate   = date('Y-m-t', strtotime($baseDate));

        // Get overlapping batches
        $batchesModel = model(\App\Modules\Payroll\Models\WorkEntryBatchesModel::class);
        $overlappingBatches = $batchesModel->getOverlappingBatches($startDate, $endDate, $departmentId);
        
        $batchIds = array_column($overlappingBatches, 'id');
        
        $skipped = [];
        if (!empty($batchIds)) {
            $logsModel = new \App\Modules\Payroll\Models\WorkEntryGenerationLogsModel();
            $skipped = $logsModel->select('work_entry_generation_logs.*, users.first_name, users.last_name, employees.hash_id')
                ->join('employees', 'employees.id = work_entry_generation_logs.employee_id')
                ->join('users', 'users.id = employees.user_id')
                ->whereIn('work_entry_batch_id', $batchIds)
                ->where('work_entry_generation_logs.status', 'pending')
                ->findAll();
        }

        $view = $this->viewPrefix . '_skipped_modal';
        return $this->response->setJSON([
            'html' => view($view, ['skipped' => $skipped])
        ]);
    }
}