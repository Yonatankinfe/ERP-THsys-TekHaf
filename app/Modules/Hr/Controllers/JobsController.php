<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Job;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Hr\Models\ApplicationsModel;
use App\Modules\Hr\Models\SignupModel;
use App\Modules\Hr\Models\EducationModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\PersonnelsModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\RecruitmentsModel;
use App\Modules\Hr\Models\PositionsModel;
use App\Modules\Hr\Models\PromotionApplicationsModel;
use App\Modules\Hr\Models\JobSettingsModel;
use App\Modules\Hr\Models\DisciplinesModel;

class JobsController extends AdminController
{
    protected $jobsFilter;
    protected $jobsModel;
    protected $departmentsModel;
    protected $adminLink;
    protected $personnelsModel;
    protected $applicationsModel;
    protected $adminLinktoPR;
    protected $adminLinktoRC;
    protected $sigingModel;
    protected $educationModel;
    protected $recruitmentsModel;   
    protected $employeesModel;

    protected $employeesModelInternal;
    protected $promotionApplicationsModel;
    protected $jobSettingsModel;
    protected $disciplinesModel;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->jobsFilter = model($this->modelPrefix . 'JobsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/jobs/');
        $this->departmentsModel = new DepartmentsModel();
        $this->personnelsModel   = new PersonnelsModel();
        $this->applicationsModel  = new ApplicationsModel();
        $this->sigingModel        = new SignupModel();
        $this->educationModel     = new EducationModel();
        $this->recruitmentsModel  = new RecruitmentsModel();
        $this->disciplinesModel   = new DisciplinesModel();
        $this->employeesModel     = new EmployeesModel();
        $this->jobSettingsModel = new JobSettingsModel();
        $this->promotionApplicationsModel = new PromotionApplicationsModel();
        $this->employeesModelInternal     = new EmployeesModel();
        $this->jobsModel        = model($this->modelPrefix . 'JobsModel');
        $this->adminLinktoPR   = site_url(ADMIN_AREA . '/hr/personnels/');
        $this->adminLinktoRC   = site_url(ADMIN_AREA . '/recruitments/');
    }

 public function list()
    {

        if (! auth()->user()->can('jobs.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // Log the current user ID for debugging
        $userId = auth()->id();
        log_message('debug', 'List: Current User ID: ' . ($userId ?? 'null'));

        // Log the model prefix for debugging
        log_message('debug', 'Model Prefix: ' . $this->modelPrefix);

        // Apply any additional filters from GET parameters
        $this->jobsFilter->filter($this->request->getGet('filters'));
        // Determine role: HR/admin vs employee
        $user      = auth()->user();
        $isHr      = $user && $user->inGroup('superadmin', 'admin', 'ceo', 'hr_manager');
        $isEmployee = $user && $user->inGroup('employee_user') && ! $isHr;

        if ($isEmployee) {
            // Employees: see only open internal jobs (vacancies view)
            $jobs = $this->jobsModel->getJobInternalOpen();

            $openedJobs = count($jobs);
            $context    = 'internal';
        } else {
            // HR/admin and other privileged users: full management view
            $jobs       = $this->jobsModel->filterByUser($userId);
            $openedJobs = $this->jobsModel->countOpenJobs();
            $context    = 'all';
        }

        // Log the number of requests retrieved
        log_message('debug', 'List: Approved Personnel Requests Count: ' . count($jobs));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'jobs/_table'
            : $this->viewPrefix . 'jobs/list';
        helper('text');
        $departmentList = $this->departmentsModel->getApprovedDepartments();

        $data = [
            'headers' => [
                'id'            => lang('Personnel_Requests.id'),
                'title'         => lang('Personnel_Requests.title'),
                'position_title' => lang('Personnel_Requests.position_title'),
                'excerpt'       => lang('Personnel_Requests.excerpt'),
                'category'      => lang('Personnel_Requests.category'),
                'updated_at'    => lang('Personnel_Requests.updated'),
            ],
            'showSelectAll' => true,
            'openedJobs'    => $openedJobs,
            'jobs'          => $jobs,
            'pager'         => $this->jobsFilter->pager,
            'departments'   => $departmentList,
            'adminLink'     => $this->adminLink,
            'context'       => $context,
        ];

        return $this->render($view, $data);
    }

    /**
     * Internal vacancies list: shows open internal jobs only, using the same list view.
     */
    public function internalVacancies()
    {
        if (! auth()->user()->can('jobs.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = new DepartmentsModel();
        $jobsModel        = model($this->modelPrefix . 'JobsModel');

        // Only open internal jobs visible in this page
        $jobs = $jobsModel->where('status', 'open')
                          ->where('job_type', 'internal')
                          ->where('deleted_at', null)
                          ->findAll();

        $view = $this->viewPrefix . 'jobs/list';
        helper('text');
        $departmentList = $departmentsModel->getApprovedDepartments();

        return $this->render($view, [
            'headers' => [
                'id'            => lang('Personnel_Requests.id'),
                'title'         => lang('Personnel_Requests.title'),
                'position_title' => lang('Personnel_Requests.position_title'),
                'excerpt'       => lang('Personnel_Requests.excerpt'),
                'category'      => lang('Personnel_Requests.category'),
                'updated_at'    => lang('Personnel_Requests.updated'),
            ],
            'showSelectAll' => false,
            'openedJobs'    => count($jobs),
            'jobs'          => $jobs,
            'pager'         => null,
            'departments'   => $departmentList,
            'adminLink'     => $this->adminLink,
            'context'       => 'internal',
        ]);
    }


public function create()
    {
        if (! auth()->user()->can('jobs.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();
        $personnelRequestsModel = new PersonnelsModel();
        $job = new Job();
        $positionsModel = new PositionsModel();
        $positions = $positionsModel->getActivePositions();
        $jobSettingsModel = new JobSettingsModel();
        $jobSettings      = $jobSettingsModel->getSettings();
        // Fetch department, requester details, and personnel requests
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Create: User ID: ' . ($userId ?? 'null'));

        $departmentName = 'N/A';
        $requesterName = 'Unknown';
        $personnel_requests = [];

        if ($userId) {
            $employee = $employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Create: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Create: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                log_message('debug', 'Create: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }

            // Fetch approved personnel requests for the current user
            $personnel_requests = $personnelRequestsModel->filterByUserjob($userId);
        }

        $this->getHugeRTE();
        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'job' => $job,
            'adminLink' => $this->adminLink,
            'departmentName' => $departmentName,
            'requesterName' => $requesterName,
            'personnel_requests' => $personnel_requests,
            'positions' => $positions,
            'jobSettings'       => $jobSettings,

        ]);
    }

    public function edit($hashId)
    {
        if (! auth()->user()->can('jobs.edit')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();
        $personnelRequestsModel = new PersonnelsModel();
        $positionsModel = new PositionsModel();
        $jobSettingsModel = new JobSettingsModel();
        $jobSettings      = $jobSettingsModel->getSettings();
        $job = $jobsModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($job->request_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        if ($job === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('jobs.job')]));
        }

        // Fetch department, requester details, and personnel requests
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Edit: User ID: ' . ($userId ?? 'null'));

        // Prioritize stored values if they exist
        $departmentName = $job->department_name ?? 'N/A';
        $requesterName = $job->requester_name ?? 'Unknown';
        $personnel_requests = [];

        if ($userId) {
            $employee = $employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Edit: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Edit: Department: ' . print_r($department, true));
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                log_message('debug', 'Edit: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }

            // Fetch approved personnel requests for the current user
            $personnel_requests = $personnelRequestsModel->filterByUserjob($userId);
        }

        $positions = $positionsModel->getActivePositions();
        $this->getHugeRTE();
        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'job' => $job,
            'adminLink' => $this->adminLink,
            'departmentName' => $departmentName,
            'requesterName' => $requesterName,
            'personnel_requests' => $personnel_requests,
            'positions' => $positions,
            'jobSettings'       => $jobSettings,

        ]);
    }

    /**
     * save function for saving the form 
     * @return redirect responce 
     */
   public function save()
    {
        $jobId = $this->request->getPost('id');
        $currentUrl = $this->adminLink . ($jobId ?: 'new');

        if (! auth()->user()->can('jobs.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $jobsModel = model($this->modelPrefix . 'jobsModel');
        $job = $jobId !== null ? $jobsModel->find($jobId) : new Job();

        if ($job === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('jobs.job')]));
        }

        // Get user and department information
        $userId = auth()->user()->id ?? null;
        $departmentId = null;

        if ($userId) {
            $departmentModel = new DepartmentsModel;
            $employee = $this->employeesModel->where('user_id', $userId)->first();
            log_message('debug', 'Save: Employee: ' . print_r($employee, true));

            if ($employee && $employee->department_id) {
                $department = $departmentModel->find($employee->department_id);
                log_message('debug', 'Save: Department: ' . print_r($department, true));
                $departmentId = $employee->department_id;
            }
        }

        // Get POST data and process required_skills
        $postData = $this->request->getPost();

        // Determine job type from POST (fallback to existing job value)
        $jobType = $postData['job_type'] ?? ($job->job_type ?? 'external');

        // Base flags from checkboxes
        $postData['use_external_interview']      = $this->request->getPost('use_external_interview') ? 1 : 0;
        $postData['use_external_written_exam']   = $this->request->getPost('use_external_written_exam') ? 1 : 0;
        $postData['use_external_technical_exam'] = $this->request->getPost('use_external_technical_exam') ? 1 : 0;
        $postData['use_internal_performance']    = $this->request->getPost('use_internal_performance') ? 1 : 0;
        $postData['use_internal_tenure']         = $this->request->getPost('use_internal_tenure') ? 1 : 0;

        // Initialize internal screening flags
        $postData['use_internal_written_exam']   = 0;
        $postData['use_internal_interview']      = 0;
        $postData['use_internal_technical_exam'] = 0;

        if ($jobType === 'internal') {
            // For internal jobs, external screening flags are not used
            $postData['use_external_interview']      = 0;
            $postData['use_external_written_exam']   = 0;
            $postData['use_external_technical_exam'] = 0;

            // Mirror the three screening checkboxes into internal flags only
            $postData['use_internal_written_exam']   = $this->request->getPost('use_external_written_exam') ? 1 : 0;
            $postData['use_internal_interview']      = $this->request->getPost('use_external_interview') ? 1 : 0;
            $postData['use_internal_technical_exam'] = $this->request->getPost('use_external_technical_exam') ? 1 : 0;
        }

        // Convert required_skills array to comma-separated string
        if (isset($postData['required_skills']) && is_array($postData['required_skills'])) {
            $postData['required_skills'] = implode(',', $postData['required_skills']);
        }

        // Handle categories
        if (isset($postData['categories']) && is_array($postData['categories'])) {
            $categories = array_filter($postData['categories'], fn($category) => trim($category) !== '');
            $postData['category'] = implode(',', $categories); // Serialize to string for the 'category' column
        } else {
            $postData['category'] = '';
        }

        // Set the post values to the object
        $job->fill($postData);
        $job->department = $departmentId; // Assign department_id to the job
        $job->requested_by = $userId;

        if (empty($job->hash_id)) {
            $job->created_by = $userId;
            $job->hash_id = $this->generateUniqueHashId();
        } else {
            $job->updated_by = $userId;
        }

        $validation = Services::validation();
        $validation->setRules(array_merge($jobsModel->validationRules, $job->validationRules('meta')));

        if (! $validation->run($job->toArray())) {
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        // Save only if relevant fields have changed
        if ($job->hasChanged('title') ||
            $job->hasChanged('job_code') ||
            $job->hasChanged('job_summary') ||
            $job->hasChanged('request_number') ||
            $job->hasChanged('number_of_positions') ||
            $job->hasChanged('minimum_qualifications') ||
            $job->hasChanged('preferred_qualifications') ||
            $job->hasChanged('responsibilities') ||
            $job->hasChanged('requested_by') ||
            $job->hasChanged('salary_min') ||
            $job->hasChanged('salary_max') ||
            $job->hasChanged('salary_benefits_visible') ||
            $job->hasChanged('benefits') ||
            $job->hasChanged('position_type') ||
            $job->hasChanged('job_type') ||
            $job->hasChanged('required_skills') ||
            $job->hasChanged('posted_date') ||
            $job->hasChanged('closing_date') ||
            $job->hasChanged('registration_place') ||
            $job->hasChanged('status') ||
            $job->hasChanged('category') ||
            $job->hasChanged('department') || 
            $job->hasChanged('experience_level') ||
            $job->hasChanged('field_of_study') ||
            $job->hasChanged('cgpa') ||
            $job->hasChanged('education_level') ||
            $job->hasChanged('required_work_experience') ||
            $job->hasChanged('internal_performance_requirement') ||
            $job->hasChanged('internal_years_at_position') ||
            $job->hasChanged('private_remark') ||
            $job->hasChanged('public_remark') ||
            $job->hasChanged('use_external_interview') ||
            $job->hasChanged('use_external_written_exam') ||
            $job->hasChanged('use_external_technical_exam') ||
            $job->hasChanged('use_internal_performance') ||
            $job->hasChanged('use_internal_tenure')
        ) {
            $jobsModel->save($job);
        }

        if (! isset($job->id) || ! is_numeric($job->id)) {
            $job->id = $jobsModel->getInsertID();
        }

        $job->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . 'edit/' . $job->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('Jobs.job')]));
    }   

   /**
     * Show details of a specific job.
     * @param string $hashId
     * @return RedirectResponse|string
     */
    public function show($hashId)
    {
        if (! $hashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing job identifier.');
        }

        $job = $this->jobsModel->getJobByHashId($hashId);

        if (! $job) {
            log_message('error', "No job found: '{$hashId}'");
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Fetch personnel request by request_number
        $personnelRequestsModel  = $this->personnelsModel;
        $applicantModel         = $this->applicationsModel;
        $sigingModel            = $this->sigingModel;
        $educationModel         = $this->educationModel;
        $recruitmentsModel      = $this->recruitmentsModel;
        $disciplinesModel       = $this->disciplinesModel;
        $promotionApplicationsModel = $this->promotionApplicationsModel;
        $employeesModelInternal = $this->employeesModelInternal;

        // Company-wide weighting settings
        $jobSettings      = $this->jobSettingsModel->getSettings();

        $extInterviewWeight      = 0.0;
        $extExamWeight           = 0.0;
        $extTechnicalWeight      = 0.0;
        $intExamWeight           = 0.0; 
        $intTechnicalWeight      = 0.0;
        $intInterviewWeight      = 0.0;
        $intPerfWeight           = 0.0;
        $intPersonnelFileWeight  = 0.0;
        $intTenureWeight         = 0.0;

        if ($jobSettings) {
            $extInterviewWeight      = (float) ($jobSettings->external_interview_weight ?? 0);
            $extExamWeight           = (float) ($jobSettings->external_written_exam_weight ?? 0);
            $extTechnicalWeight      = (float) ($jobSettings->external_technical_exam_weight ?? 0);
            $intExamWeight           = (float) ($jobSettings->internal_exam_weight ?? 0);
            $intTechnicalWeight      = (float) ($jobSettings->internal_technical_exam_weight ?? 0);
            $intInterviewWeight      = (float) ($jobSettings->internal_interview_weight ?? 0);
            $intPerfWeight           = (float) ($jobSettings->internal_performance_weight ?? 0);
            $intPersonnelFileWeight  = (float) ($jobSettings->internal_personnel_file_weight ?? 0);
            $intTenureWeight         = (float) ($jobSettings->internal_tenure_weight ?? 0);
        }

        $requestNumber    = $job->request_number;
        $personnelRequest = $personnelRequestsModel->getRequestByRequestNumber($requestNumber);
        $application  = $applicantModel->getJobApplications($job->id);
        $applicantIds = array_column($application, 'applicant_id');

        $applicants = ! empty($applicantIds)
            ? $sigingModel->getApplicantsByIds($applicantIds)
            : [];

        $internalApplicants = [];

        if ($job->job_type === 'internal') {
            $promotionApplicationsBuilder = $promotionApplicationsModel->getPromotionApplicationsByJobId($job->id);

            if (!empty($job->posted_date)) {
                $promotionApplicationsBuilder->getPromotionByJobDate($job->posted_date);
            }
            $promotionApplications = $promotionApplicationsBuilder->findAll();

            $useInternalExam = !empty($job->use_internal_written_exam);
            $useInternalTechnical = !empty($job->use_internal_technical_exam);
            $useInternalInterview = !empty($job->use_internal_interview);
            $useInternalPerf = !empty($job->use_internal_performance);
            $useInternalPersonnel = !empty($job->use_internal_tenure);

            foreach ($promotionApplications as $promotionApplication) {
                $employee = $employeesModelInternal->getEmployeeById($promotionApplication->employee_id);
                if (!$employee) {
                    continue;
                }
                $fullName = trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? ''));

                $exam = $recruitmentsModel->getExamForEmployee($employee->id, $job->id);
                $interview = $recruitmentsModel->getInterviewForEmployee($employee->id, $job->id);
                $technical = $recruitmentsModel->getTechnicalExamForEmployee($employee->id, $job->id);

                $examResult = $exam ? (int) $exam->result : 0;
                $interviewResult = $interview ? (int) $interview->result : 0;
                $technicalResult = $technical ? (int) $technical->result : 0;
                $performanceScore = (float) ($promotionApplication->performance ?? 0);
                $yearsInPosition = (float) ($promotionApplication->years_in_position ?? 0);
                $internalExamScore = $technical ? $technicalResult : $examResult;
                $personnelFileScore = 100.0;

                $cutoffDate = Time::now()->subYears(2)->toDateString();
                $disciplineCases = $disciplinesModel->getRecentDisciplineCases($employee->id, $cutoffDate);

                $lettersCount = 0;
                $hasFinalWarning = false;
                foreach ($disciplineCases as $case) {
                    $actionTaken = is_array($case)
                        ? ($case['action_taken'] ?? null)
                        : ($case->action_taken ?? null);
                    if (in_array($actionTaken, ['verbal_warning', 'written_warning', 'final_written_warning'], true)) {
                        $lettersCount++;
                        if ($actionTaken === 'final_written_warning') {
                            $hasFinalWarning = true;
                        }
                    }
                }
                if ($hasFinalWarning) {
                    $personnelFileScore = 0.0;
                } else {
                    $lettersCount = min($lettersCount, 5);
                    $personnelFileScore = (5 - $lettersCount) * 20.0; // 0–5 mapped to 0–100
                }

                $totalWeight = 0.0;
                $weightedScore = 0.0;
                if ($useInternalExam && $intExamWeight > 0) {
                    $totalWeight += $intExamWeight;
                    $weightedScore += $examResult * $intExamWeight;
                }
                if ($useInternalTechnical && $intTechnicalWeight > 0) {
                    $totalWeight += $intTechnicalWeight;
                    $weightedScore += $technicalResult * $intTechnicalWeight;
                }
                if ($useInternalInterview && $intInterviewWeight > 0) {
                    $totalWeight += $intInterviewWeight;
                    $weightedScore += $interviewResult * $intInterviewWeight;
                }
                if ($useInternalPerf && $intPerfWeight > 0) {
                    $totalWeight += $intPerfWeight;
                    $weightedScore += $performanceScore * $intPerfWeight;
                }
                $tenureScore = 0.0;
                if ($yearsInPosition > 0) {
                    if (!empty($job->internal_years_at_position) && (float) $job->internal_years_at_position > 0) {
                        $requiredYears = (float) $job->internal_years_at_position;
                        $ratio = $requiredYears > 0 ? min($yearsInPosition / $requiredYears, 1.0) : 0.0;
                        $tenureScore = max(0.0, min(100.0, $ratio * 100.0));
                    } else {
                        $normalizedYears = min($yearsInPosition, 10.0);
                        $tenureScore = max(0.0, min(100.0, ($normalizedYears / 10.0) * 100.0));
                    }
                }
                if ($useInternalPersonnel && $intTenureWeight > 0) {
                    $totalWeight += $intTenureWeight;
                    $weightedScore += $tenureScore * $intTenureWeight;
                }
                if ($useInternalPersonnel && $intPersonnelFileWeight > 0) {
                    $totalWeight += $intPersonnelFileWeight;
                    $weightedScore += $personnelFileScore * $intPersonnelFileWeight;
                }
                if ($totalWeight > 0) {
                    $weightedScore = $weightedScore / $totalWeight;
                } else {
                    $weightedScore = $examResult + $interviewResult;
                }
                $weightedScore = (int) round(max(0, min(100, $weightedScore)));

                $internalApplicants[] = [
                    'employee_hash_id' => $employee->hash_id,
                    'employee_id' => $employee->id,
                    'full_name' => $fullName !== '' ? $fullName : ($employee->employee_number ?? 'N/A'),
                    'employee_number' => $employee->employee_number ?? null,
                    'department_name' => $employee->department_name ?? null,
                    'years_in_position' => $promotionApplication->years_in_position,
                    'performance' => $promotionApplication->performance,
                    'applied_at' => $promotionApplication->applied_at,
                    'status' => $promotionApplication->status,
                    'exam_result' => $examResult,
                    'interview_result' => $interviewResult,
                    'technical_exam_result' => $technicalResult,
                    'has_exam' => (bool) $exam,
                    'has_interview' => (bool) $interview,
                    'has_technical_exam' => (bool) $technical,
                    'total_score' => $weightedScore,
                ];
            }
            log_message(
                'debug',
                'Job show (internal): built {count} internalApplicants entries for this job',
                ['count' => count($internalApplicants)]
            );
        }

        $degreeHierarchy = [
            'doctorate/phD' => 6,
            'master\'s_Degree' => 5,
            'bachelor\'s_degree' => 4,
            'advanced_diploma' => 3,
            'diploma' => 2,
            'certificate' => 1,
            'professional_certification' => 1,
            'TVET_level_V' => 5,
            'TVET_level_IV' => 4,
            'TVET_level_III' => 3,
            'TVET_level_II' => 2,
            'TVET_level_I' => 1,
        ];

        foreach ($applicants as &$applicant) {
            $educations = $educationModel->getEducationsForApplicant($applicant['id']);
            $highestDegree = null;
            $highestRank = -1;
            foreach ($educations as $education) {
                $degreeRank = isset($degreeHierarchy[$education['degree_name']])
                    ? $degreeHierarchy[$education['degree_name']]
                    : 0;
                if ($degreeRank > $highestRank) {
                    $highestRank = $degreeRank;
                    $highestDegree = $education;
                }
            }
            $applicant['highest_degree_name'] = $highestDegree ? $highestDegree['degree_name'] : 'None';
            $applicant['highest_degree_end_date'] = ($highestDegree && !empty($highestDegree['end_date']))
                ? $highestDegree['end_date']
                : null;

            $applicationRecord = $applicantModel->getApplicationForJob($applicant['id'], $job->id);
            $applicant['score'] = $applicationRecord ? $applicationRecord->score : null;
            $applicant['status'] = $applicationRecord ? $applicationRecord->status : null;

            $exam = $recruitmentsModel->getExamForApplicant($applicant['id'], $job->id);
            $interview = $recruitmentsModel->getInterviewForApplicant($applicant['id'], $job->id);

            $applicant['exam_result'] = $exam ? (int) $exam->result : 0;
            $applicant['interview_result'] = $interview ? (int) $interview->result : 0;
            $applicant['has_exam'] = (bool) $exam;
            $applicant['has_interview'] = (bool) $interview;
            $applicant['total_score'] = $applicant['exam_result'] + $applicant['interview_result'];
        }

        $department = $job->department_id
            ? $this->departmentsModel->find($job->department_id)
            : null;
        // Add department name to the job
        $job->department_name = $department ? $department->title : 'N/B';

        $data = [
            'job' => $job,
            'applicants' => $applicants,
            'internalApplicants' => $internalApplicants,
            'personnelRequest' => $personnelRequest,
            'adminLink' => $this->adminLink,
            'adminLinktoPR' => $this->adminLinktoPR,
            'adminLinktoRC' => $this->adminLinktoRC,
        ];
        $view = $this->viewPrefix . '/jobs/show';
        return $this->render($view, $data);
    }
    /**
     * get search 
     */
    public function search()
    {
        $userId = auth()->id();

        $context = $this->request->getPost('context');

        $searchQuery = $this->request->getPost('searchJobs');
        $statuses = $this->request->getPost('status') ?? [];
        $location = $this->request->getPost('location');
        $education = $this->request->getPost('education');
        $experienceLevels = $this->request->getPost('experience') ?? [];
        $positionTypes = $this->request->getPost('position_type') ?? [];
        $jobTypes = $this->request->getPost('job_type') ?? [];
        $workExperience = $this->request->getPost('work_experience');
        $categories = $this->request->getPost('categories') ?? [];
        $departments = $this->request->getPost('departments') ?? [];

        $experienceLevels = array_map('strtolower', $experienceLevels);

        $jobsModel = model($this->modelPrefix . 'JobsModel');

        $query = $jobsModel;

        if ($context === 'internal') {
        
            $query->where('status', 'open')
                ->where('job_type', 'internal')
                ->where('deleted_at', null);
        } else {
        
            if ($userId) {
                $query->groupStart()
                    ->where('status !=', 'draft')
                    ->orGroupStart()
                        ->where('status', 'draft')
                        ->where('requested_by', $userId)
                    ->groupEnd()
                    ->groupEnd();
            } else {
                $query->where('status !=', 'draft');
            }
        }

        // Apply additional filters
        if (!empty($searchQuery)) {
            $query->like('title', trim($searchQuery), 'both', true);
        }
        if (!empty($statuses)) {
            $query->whereIn('status', $statuses);
        }
        if (!empty($location)) {
            $query->like('registration_place', trim($location), 'both', true);
        }
        if (!empty($education)) {
            $query->like('education_level', trim($education), 'both', true);
        }
        if (!empty($experienceLevels)) {
            $query->whereIn('experience_level', $experienceLevels);
        }
        if (!empty($positionTypes)) {
            $query->whereIn('position_type', $positionTypes);
        }
        if (!empty($jobTypes)) {
            $query->whereIn('job_type', $jobTypes);
        }
        if (!empty($workExperience)) {
            $query->where('required_work_experience >=', (int)$workExperience);
        }
        if (!empty($categories)) {
            $validCategories = array_filter(array_map('trim', $categories));
            if (!empty($validCategories)) {
                $query->groupStart();
                foreach ($validCategories as $category) {
                    $query->like('category', $category, 'both', true);
                }
                $query->groupEnd();
            }
        }

        if (!empty($departments)) {
            $validDepartments = array_filter(array_map('trim', $departments));
            if (!empty($validDepartments)) {
                $query->groupStart();
                foreach ($validDepartments as $department) {
                    $query->like('department', $department, 'both', true);
                }
                $query->groupEnd();
            }
        }

    
        // Execute the query
        $userId = auth()->id();
        $jobs = $query->findAll();
        helper('text');

        // Render the full index view with filtered jobs
        return $this->render($this->viewPrefix . 'jobs/_job_card', [
            'jobs' => $jobs,
            'adminLink' => $this->adminLink,
        ]);
    }



   public function approve($hashId)
{
    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $job = $jobsModel->where('hash_id', $hashId)->first();

    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
    }

    $now = date('Y-m-d');
    
    // Check if closing date is the same as current date
    if ($job->closing_date == $now || $job->closing_date < $now) {
        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('error', 'Please update the closing date. It cannot be the same as the current date.');
    }else{
            $job->status = 'open';
            $job->action_by = auth()->user()->id;
             $job->hr_reviewed_at = $now;
            $job->posted_date = $now;
            $jobsModel->save($job);
            return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('Jobs.successfullPosted'));

    }



}
    public function rejected($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        function getauthid(){

        }

        $comment = $this->request->getPost('ceo_comments');
        $now = date('Y-m-d');

        $job->status = 'rejected';
        $job->action_by = auth()->user()->id;
        $job->hr_comment = $comment;
        $job->hr_reviewed_at = $now;
        $jobsModel->save($job);

        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('Jobs.successfullRejected', [$job->title]));
    }

    public function backToDraft($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $job->status = 'draft';
        $job->hr_comment = $comment;
        $job->action_by = auth()->user()->id;
        $job->hr_reviewed_at = $now;
        $jobsModel->save($job);

        return redirect()->to($this->adminLink)->with('message', lang('Jobs.successfullConvertedToDraft', [$job->title]));
    }

     public function rejectedCeoForm($hash_id)
    {
        if (! auth()->user()->can('jobs.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $jobs = $jobsModel->where('hash_id', $hash_id)->first();

        if (! $jobs) {
            return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_reject', [
            'job' => $jobs,
            'adminLink' => $this->adminLink,
        ]);
    }
    /* public function rejectedby($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $job->request_status = 'hr_rejected';
        $job->hr_comments = $comment;
        //$job->rejected_by = auth()->user()->id;
        $job->hr_reviewed_at = $now;
        $jobsModel->save($job);

        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('Jobs.successfullRejected'));
    }*/
    

    public function delete(int $jobId)
    {
        if (! auth()->user()->can('jobs.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->find($jobId);

        if ($job === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Jobs.job')]));
        }

        if (! $jobsModel->delete($job->id)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Jobs.job')]));
    }

    public function deleteBatch()
    {
        if (! auth()->user()->can('jobs.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourcesNotSelected', [lang('Jobs.jobs')]));
        }
        $ids = array_keys($ids);

        $jobsModel = model($this->modelPrefix . 'JobsModel');

        if (! $jobsModel->delete($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourcesDeleted', [lang('Jobs.jobs')]));
    }

    public function validateField(string $fieldName): string
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $validation = Services::validation();
        $validation->setRules($jobsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    public function requestApproval($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job request not found.');
        }

        $job->status = 'hr_pending';
        $job->requested_by = auth()->user()->id;
        $jobsModel->save($job);

        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('jobs.successfullRequested'));
    }
        public function requestceoApproval($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $job->request_status = 'ceo_pending';
        $job->action_by = auth()->user()->id;

        $jobsModel->save($job);

        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('jobs.successfullRequested'));
    }
     public function requestForm($hash_id)
{
    if (! auth()->user()->can('jobs.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $jobs = $jobsModel->where('hash_id', $hash_id)->first();

    if (! $jobs) {
        return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . '_request_approval', [
        'job' => $jobs,
        'adminLink' => $this->adminLink,
    ]);
}
     public function requestCeoForm($hash_id)
{
    if (! auth()->user()->can('jobs.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $jobs = $jobsModel->where('hash_id', $hash_id)->first();

    if (! $jobs) {
        return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . '_request_approval_ceo', [
        'job' => $jobs,
        'adminLink' => $this->adminLink,
    ]);
}
     public function rejectedHrForm($hash_id)
{
    if (! auth()->user()->can('jobs.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $jobs = $jobsModel->where('hash_id', $hash_id)->first();

    if (! $jobs) {
        return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . '_reject_hr', [
        'job' => $jobs,
        'adminLink' => $this->adminLink,
    ]);
}
     public function backToDraftForm($hash_id)
{
    if (! auth()->user()->can('jobs.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $jobs = $jobsModel->where('hash_id', $hash_id)->first();

    if (! $jobs) {
        return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . '_back_to_draft', [
        'job' => $jobs,
        'adminLink' => $this->adminLink,
    ]);
}
     public function approvalFormCeo($hash_id)
{
    if (! auth()->user()->can('jobs.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $jobsModel = model($this->modelPrefix . 'JobsModel');
    $jobs = $jobsModel->where('hash_id', $hash_id)->first();

    if (! $jobs) {
        return redirect()->to($this->adminLink)->with('error', lang('PersonnelRequests.requestNotFound'));
    }

    helper('form');

    return $this->render($this->viewPrefix . '_approval', [
        'job' => $jobs,
        'adminLink' => $this->adminLink,
    ]);
}

 public function rejectedByHR($hashId)
    {
        $jobsModel = model($this->modelPrefix . 'JobsModel');
        $job = $jobsModel->where('hash_id', $hashId)->first();

        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Personnel request not found.');
        }

        $comment = $this->request->getPost('hr_comments');
        $now = date('Y-m-d');

        $job->request_status = 'hr_rejected';
        $job->hr_comments = $comment;
        $job->action_by = auth()->user()->id;
        $job->hr_reviewed_at = $now;
        $jobsModel->save($job);

        return redirect()->to($this->adminLink . 'show/' . $job->hash_id)->with('message', lang('Jobs.successfullRejected'));
    }

    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Jobs\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}