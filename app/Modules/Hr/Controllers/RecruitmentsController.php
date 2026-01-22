<?php

namespace App\Modules\Recruitments\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Recruitments\Entities\Recruitment;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Employees\Models\EmployeesModel;
use App\Modules\Employees\Models\EmployeePositionsModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Jobs\Models\JobsModel;
use App\Modules\Promotions\Models\PromotionApplicationsModel;
use App\Modules\JobSettings\Models\PositionsModel as JobPositionsModel;
use App\Modules\JobSettings\Models\LevelModel;
use App\Models\SignupModel;
use App\Models\ApplicationsModel;
use App\Models\WorkexperanceModel;
use App\Models\EducationModel;

/**
 * Class RecruitmentsController
 *
 * @package App\Modules\Recruitments\Controllers
 */

class RecruitmentsController extends AdminController
{
    protected $recruitmentsFilter;
    protected $recruitmentsModel;
    protected $adminLink;
    protected $adminLinkJob;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Recruitments\Views\\';
    protected $modelPrefix = 'App\Modules\Recruitments\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        $this->recruitmentsFilter = model($this->modelPrefix . 'RecruitmentsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/recruitments/');
        $this->adminLinkJob  = site_url(ADMIN_AREA . '/jobs/');
    }

public function list()
{
    if (! auth()->user()->can('recruitments.list')) {
        return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
    }

    $this->recruitmentsFilter->filter($this->request->getGet('filters'));
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
    $jobsModel = new JobsModel();
    $sigingModel = new SignupModel();
    $departmentsModel = new DepartmentsModel();
    $educationModel = new EducationModel();

    $applicants = $sigingModel->findAll();
    $jobs = $jobsModel->filterOpenAndClosedJobs();
      // Define degree hierarchy for determining the highest degree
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
        'TVET_level_I' => 1
    ];
     // Fetch education details for applicants
    foreach ($applicants as &$applicant) {
        $educations = $educationModel
            ->where('applicant_id', $applicant['id'])
            ->where('deleted_at', null)
            ->findAll();

        $highestDegree = null;
        $highestRank = -1;

        foreach ($educations as $education) {
            $degreeRank = isset($degreeHierarchy[$education['degree_name']]) ? $degreeHierarchy[$education['degree_name']] : 0;
            if ($degreeRank > $highestRank) {
                $highestRank = $degreeRank;
                $highestDegree = $education;
            }
        }

        $applicant['highest_degree_name'] = $highestDegree ? $highestDegree['degree_name'] : 'None';
        $applicant['highest_degree_end_date'] = ($highestDegree && !empty($highestDegree['end_date'])) 
            ? $highestDegree['end_date'] 
            : null;
    }


    $view = $this->request->hasHeader('HX-Request')
        ? $this->viewPrefix . '_table'
        : $this->viewPrefix . 'list';

    return $this->render($view, [
        'headers' => [
            'id' => lang('Recruitments.id'),
            'title' => lang('Recruitments.title'),
            'excerpt' => lang('Recruitments.excerpt'),
            'category' => lang('Recruitments.category'),
            'updated_at' => lang('Recruitments.updated'),
        ],
        'showSelectAll' => true,
        'recruitments' => $recruitmentsModel,
        'applicants' => $applicants,
        'departmentsModel'=> $departmentsModel,
        'jobs' => $jobs,
        'pager' => $this->recruitmentsFilter->pager,
        'adminLink' => $this->adminLink,
    ]);
}
    public function create()
    {
        if (! auth()->user()->can('recruitments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
        $employeesModel = new EmployeesModel();
        $departmentModel = new DepartmentsModel();
        $recruitment = new Recruitment();

        // Fetch department and requester details
        $userId = auth()->user()->id ?? null;
        log_message('debug', 'Create: User ID: ' . ($userId ?? 'null'));

        $departmentName = 'N/A';
        $requesterName = 'Unknown';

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
        }

        $this->getHugeRTE();
        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'recruitment' => $recruitment,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
        ]);
    }

    

public function show($hashId)
{
    if (! $hashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing recruitment identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $JobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $educationModel = new EducationModel();
    $workExperienceModel = new WorkexperanceModel();
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
    $applicant = $applicantModel->where('hash_id', $hashId)->first();
    

    //Check if applicant exists
    if (! $applicant) {
        return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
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
        'TVET_level_I' => 1
    ];

    // Fetch education details for the applicant
    $educations = $educationModel
        ->where('applicant_id', $applicant['id'])
        ->where('deleted_at', null)
        ->findAll();

    $highestDegree = null;
    $highestRank = -1;

    foreach ($educations as $education) {
        $degreeRank = isset($degreeHierarchy[$education['degree_name']]) ? $degreeHierarchy[$education['degree_name']] : 0;
        if ($degreeRank > $highestRank) {
            $highestRank = $degreeRank;
            $highestDegree = $education;
        }
    }

    $applicant['highest_degree_name'] = $highestDegree ? $highestDegree['degree_name'] : 'None';
    $applicant['highest_degree_end_date'] = ($highestDegree && !empty($highestDegree['end_date'])) 
        ? $highestDegree['end_date'] 
        : null;

    $workExperiences = $workExperienceModel->getByApplicantID($applicant['id']);
    $educationHistory = $educationModel->getByApplicantID($applicant['id']);

    
    $applications = $applicationsModel
        ->select('applications.*, jobs.hash_id as job_hash_id')
        ->join('jobs', 'jobs.id = applications.job_id', 'left')
        ->where('applications.applicant_id', $applicant['id'])
        ->where('applications.deleted_at', null)
        ->findAll();

    foreach ($applications as &$application) {
        $exam = $recruitmentsModel
            ->select('result, interviewer, expected_salary, remarks, created_at')
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $application->job_id)
            ->where('type', 'exam')
            ->where('deleted_at', null)
            ->first();

        $interview = $recruitmentsModel
            ->select('result, interviewer, expected_salary, remarks, created_at')
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $application->job_id)
            ->where('type', 'interview')
            ->where('deleted_at', null)
            ->first();

        $application->exam_result = $exam ? (int)$exam->result : 0;
        $application->exam_remarks = $exam ? ($exam->remarks ?? 'None') : 'None';
        $application->exam_date = $exam && $exam->created_at ? date('d M Y', strtotime($exam->created_at)) : 'N/A';
        $application->has_exam = (bool)$exam;

        $application->interview_result = $interview ? (int)$interview->result : 0;
        $application->interview_interviewer = $interview ? ($interview->interviewer ?? 'N/A') : 'N/A';
        $application->interview_expected_salary = $interview ? ($interview->expected_salary ?? 'N/A') : 'N/A';
        $application->interview_remarks = $interview ? ($interview->remarks ?? 'None') : 'None';
        $application->interview_date = $interview && $interview->created_at ? date('d M Y', strtotime($interview->created_at)) : 'N/A';
        $application->has_interview = (bool)$interview;

        $application->total_score = $application->exam_result + $application->interview_result;
    }
    return $this->render($this->viewPrefix . 'show', [
        'applicant' => $applicant,
        'applications' => $applications,
        'educationHistory' => $educationHistory,
        'workExperiences' => $workExperiences,
        'adminLink' => $this->adminLink
    ]);
}

public function internalShortlist($employeeHashId, $jobHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $employeesModel             = new EmployeesModel();
    $jobsModel                  = new JobsModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    log_message(
        'debug',
        'InternalShortlist: start for employee_hash_id={employeeHashId}, job_hash_id={jobHashId}',
        [
            'employeeHashId' => $employeeHashId,
            'jobHashId'      => $jobHashId,
        ]
    );

    $job = $jobsModel->where('jobs.hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs'))->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    log_message(
        'debug',
        'InternalShortlist: resolved job_id={jobId}, posted_date={postedDate}, employee_id={employeeId}',
        [
            'jobId'      => $job->id,
            'postedDate' => (string) ($job->posted_date ?? ''),
            'employeeId' => $employee->id,
        ]
    );

 $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    log_message(
        'debug',
        'InternalShortlist: updating promotion_application id={id}, job_id={jobId}, employee_id={employeeId}, applied_at={appliedAt}, old_status={status}',
        [
            'id'         => $application->id,
            'jobId'      => $application->job_id,
            'employeeId' => $application->employee_id,
            'appliedAt'  => (string) $application->applied_at,
            'status'     => $application->status,
        ]
    );

    $promotionApplicationsModel->update($application->id, ['status' => 'approved']);

    log_message(
        'debug',
        'InternalShortlist: updated promotion_application id={id} to status=approved',
        ['id' => $application->id]
    );

    return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                     ->with('message', 'Internal applicant shortlisted successfully.');
}

public function internalPromote($jobHashId, $employeeHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $jobsModel                  = new JobsModel();
    $employeesModel             = new EmployeesModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    $job = $jobsModel->where('jobs.hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs'))->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    helper('form');

    $formAction = site_url(ADMIN_AREA . '/recruitments/internal_promote_confirm/' . $jobHashId . '/' . $employeeHashId);

    return $this->render($this->viewPrefix . '_internal_promote', [
        'job'         => $job,
        'employee'    => $employee,
        'application' => $application,
        'formAction'  => $formAction,
        'adminLink'   => $this->adminLink,
    ]);
}

public function internalPromoteConfirm($jobHashId, $employeeHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $jobsModel                  = new JobsModel();
    $employeesModel             = new EmployeesModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    $job = $jobsModel->where('jobs.hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs'))->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    $employeesModel->update($employee->id, [
        'job_title'     => $job->title,
        'department_id' => $job->department,
        'job_code'      => $job->job_code,
    ]);

    try {
        $employeePositionsModel = new EmployeePositionsModel();
        $positionsModel         = new JobPositionsModel();
        $levelModel             = new LevelModel();
 $position = $positionsModel->withGradeLevel()
            ->where('positions.title', $job->title)
            ->orderBy('positions.is_active', 'DESC')
            ->orderBy('positions.id', 'ASC')
            ->first();

        if ($position) {
            // Close any current assignment by setting an end_date when it's open-ended
            $currentAssignment = $employeePositionsModel->getCurrentAssignment((int) $employee->id);
            if ($currentAssignment && empty($currentAssignment->end_date)) {
                $employeePositionsModel->update((int) $currentAssignment->id, [
                    'end_date' => date('Y-m-d'),
                ]);
            }

            // Determine salary from level if not explicitly set
            $salary = 0;
            if (! empty($position->level_id)) {
                $level = $levelModel->find((int) $position->level_id);
                if ($level && isset($level->salary)) {
                    $salary = (float) $level->salary;
                }
            }

            $employeePositionsModel->insert([
                'employee_id' => (int) $employee->id,
                'position_id' => (int) $position->id,
                'grade_id'    => (int) $position->grade_id,
                'level_id'    => (int) $position->level_id,
                'salary'      => $salary,
                'start_date'  => date('Y-m-d'),
                'end_date'    => null,
                'reason'      => 'Promotion to ' . ($job->title ?? ''),
            ]);
        }
    } catch (\Throwable $e) {
        log_message('error', 'InternalPromoteConfirm: failed to sync employee_positions: {error}', [
            'error' => $e->getMessage(),
        ]);
    }

    $promotionApplicationsModel->update($application->id, ['status' => 'promoted']);

    return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                     ->with('message', 'Employee promoted for this position.');
}

public function internalPerformanceResult($jobHashId, $employeeHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $jobsModel                  = new JobsModel();
    $employeesModel             = new EmployeesModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    helper('form');

    $formAction = site_url(ADMIN_AREA . '/recruitments/saveInternalPerformanceResult/' . $jobHashId . '/' . $employeeHashId);

    return $this->render($this->viewPrefix . '_internal_performance', [
        'job'         => $job,
        'employee'    => $employee,
        'application' => $application,
        'formAction'  => $formAction,
        'adminLink'   => $this->adminLink,
    ]);
}

public function internalPromotionApplication($jobHashId, $employeeHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $jobsModel                  = new JobsModel();
    $employeesModel             = new EmployeesModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    return $this->render($this->viewPrefix . '_internal_promotion_application', [
        'job'         => $job,
        'employee'    => $employee,
        'application' => $application,
        'adminLink'   => $this->adminLink,
    ]);
}

public function saveInternalPerformanceResult($jobHashId, $employeeHashId)
{
    if (! $employeeHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
    }

    $jobsModel                  = new JobsModel();
    $employeesModel             = new EmployeesModel();
    $promotionApplicationsModel = new PromotionApplicationsModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $employee = $employeesModel->where('employees.hash_id', $employeeHashId)->first();
    if (! $employee) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Employee not found.');
    }

    $applicationQuery = $promotionApplicationsModel
        ->where('job_id', $job->id)
        ->where('employee_id', $employee->id);

    if (! empty($job->posted_date)) {
        $applicationQuery->where('applied_at >=', $job->posted_date);
    }

    $application = $applicationQuery
        ->orderBy('applied_at', 'DESC')
        ->first();

    if (! $application) {
        return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                         ->with('error', 'Promotion application not found.');
    }

    $performance = (float) ($this->request->getPost('performance') ?? 0);
    $performance = max(0, min(100, $performance));
    $notes       = trim((string) ($this->request->getPost('performance_notes') ?? ''));

    $updateData = [
        'performance' => $performance,
    ];

    $updateData['performance_notes'] = $notes !== '' ? $notes : null;

    $promotionApplicationsModel->update($application->id, $updateData);

    return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                     ->with('message', 'Performance score updated successfully.');
}

   public function shortListApproval($applicantHashId, $jobHashId)
{
    if (! $applicantHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $educationModel = new EducationModel();
    $workExperienceModel = new WorkexperanceModel();
    $applicantModel = new SignupModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Fetch applicant by hash_id
    $applicant = $applicantModel->where('hash_id', $applicantHashId)->first();
    if (! $applicant) {
        return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
    }

    // Fetch education details for the applicant
     $workExperiences = $workExperienceModel->getByApplicantID($applicant['id']);
     $educationHistory = $educationModel->getByApplicantID($applicant['id']);

    // Fetch the specific application
    $application = $applicationsModel
        ->where('applicant_id', $applicant['id'])
        ->where('job_id', $job->id)
        ->where('deleted_at', null)
        ->first();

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
        'TVET_level_I' => 1
    ];

    // Fetch education details for the applicant
    $educations = $educationModel
        ->where('applicant_id', $applicant['id'])
        ->where('deleted_at', null)
        ->findAll();

    $highestDegree = null;
    $highestRank = -1;

    foreach ($educations as $education) {
        $degreeRank = isset($degreeHierarchy[$education['degree_name']]) ? $degreeHierarchy[$education['degree_name']] : 0;
        if ($degreeRank > $highestRank) {
            $highestRank = $degreeRank;
            $highestDegree = $education;
        }
    }

    // Assign highest degree details to the applicant
    $applicant['highest_degree_name'] = $highestDegree ? $highestDegree['degree_name'] : 'None';
    $applicant['highest_degree_end_date'] = ($highestDegree && !empty($highestDegree['end_date'])) 
        ? $highestDegree['end_date'] 
        : null;

       

    if (! $application) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
    }

     $applications = $applicationsModel
        ->select('applications.*, jobs.hash_id as job_hash_id')
        ->join('jobs', 'jobs.id = applications.job_id', 'left')
        ->where('applications.applicant_id', $applicant['id'])
        ->where('applications.deleted_at', null)
        ->findAll();

    helper('form');

    return $this->render($this->viewPrefix . '_shortlist', [
        'applicant' => $applicant,
        'job' => $job,
        'applications' => $applications,
        'workExperiences' => $workExperiences,
        'educationHistory' => $educationHistory,
        'application' => $application,
        'adminLink' => $this->adminLink,
    ]);
}

public function examResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $application = null;

    if ($applicant) {
        // External application must exist
        $application = $applicationsModel
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $job->id)
            ->where('deleted_at', null)
            ->first();

        if (! $application) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }
    }

    helper('form');

    // For the exam view we only need a hash_id to build the form action
    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_exam', [
        'applicant'   => $applicantForView,
        'job'         => $job,
        'application' => $application,
        'adminLink'   => $this->adminLink,
    ]);
}

public function technicalExamResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $application = null;

    if ($applicant) {
        // External application must exist (for external applicants)
        $application = $applicationsModel
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $job->id)
            ->where('deleted_at', null)
            ->first();

        if (! $application) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }
    }

    helper('form');

    // For the exam view we only need a hash_id to build the form action
    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_exam', [
        'applicant'   => $applicantForView,
        'job'         => $job,
        'application' => $application,
        'adminLink'   => $this->adminLink,
        'modalTitle'  => 'Technical Exam',
        'formAction'  => $this->adminLink . 'saveTechnicalExamResult/' . $applicantForView['hash_id'] . '/' . $jobHashId,
    ]);
}

public function editInterviewResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $jobsModel         = new JobsModel();
    $applicantModel    = new SignupModel();
    $employeesModel    = new EmployeesModel();
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant    = $applicantModel->where('hash_id', $personHashId)->first();
    $employee     = null;
    $recruitments = null;

    $recruitmentQuery = $recruitmentsModel
        ->where('job_id', $job->id)
        ->where('type', 'interview')
        ->where('deleted_at', null);

    if ($applicant) {
        $recruitmentQuery->where('applicant_id', $applicant['id']);
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitmentQuery->where('employee_id', $employee->id);
    }

    $recruitments = $recruitmentQuery->first();

    if (! $recruitments) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
    }

    helper('form');

    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_edit_interview_result', [
        'applicant'    => $applicantForView,
        'job'          => $job,
        'recruitments' => $recruitments,
        'adminLink'    => $this->adminLink,
    ]);
}

public function editExamResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $jobsModel        = new JobsModel();
    $applicantModel   = new SignupModel();
    $employeesModel   = new EmployeesModel();
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant    = $applicantModel->where('hash_id', $personHashId)->first();
    $employee     = null;
    $recruitments = null;

    if ($applicant) {
        $recruitments = $recruitmentsModel
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $job->id)
            ->where('type', 'exam')
            ->where('deleted_at', null)
            ->first();
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitments = $recruitmentsModel
            ->where('employee_id', $employee->id)
            ->where('job_id', $job->id)
            ->where('type', 'exam')
            ->where('deleted_at', null)
            ->first();
    }

    if (! $recruitments) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
    }

    helper('form');

    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_edit_exam_result', [
        'applicant'    => $applicantForView,
        'job'          => $job,
        'recruitments' => $recruitments,
        'adminLink'    => $this->adminLink,
    ]);
}

public function editExam($personHashId, $jobHashId)
{
    $recruitmentModel = model($this->modelPrefix . 'RecruitmentsModel');
    $jobsModel        = new JobsModel();
    $applicantModel   = new SignupModel();
    $employeesModel   = new EmployeesModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee  = null;

    $recruitmentQuery = $recruitmentModel
        ->where('job_id', $job->id)
        ->where('type', 'exam')
        ->where('deleted_at', null);

    if ($applicant) {
        $recruitmentQuery->where('applicant_id', $applicant['id']);
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitmentQuery->where('employee_id', $employee->id);
    }

    $recruitment = $recruitmentQuery->first();

    if (! $recruitment) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('error', 'Recruitment record not found.');
    }

    $data = [
        'date'       => $this->request->getPost('exam_date'),
        'result'     => $this->request->getPost('result'),
        'remarks'    => $this->request->getPost('remark'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $updated = $recruitmentModel->update($recruitment->id, $data);

    if ($updated) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Exam results updated successfully.');
    }

    return redirect()->back()->withInput()->with('error', 'Failed to update exam results.');
}

public function editTechnicalExamResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $jobsModel        = new JobsModel();
    $applicantModel   = new SignupModel();
    $employeesModel   = new EmployeesModel();
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant    = $applicantModel->where('hash_id', $personHashId)->first();
    $employee     = null;
    $recruitments = null;

    if ($applicant) {
        $recruitments = $recruitmentsModel
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $job->id)
            ->where('type', 'technical_exam')
            ->where('deleted_at', null)
            ->first();
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitments = $recruitmentsModel
            ->where('employee_id', $employee->id)
            ->where('job_id', $job->id)
            ->where('type', 'technical_exam')
            ->where('deleted_at', null)
            ->first();
    }

    if (! $recruitments) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
    }

    helper('form');

    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_edit_exam_result', [
        'applicant'    => $applicantForView,
        'job'          => $job,
        'recruitments' => $recruitments,
        'adminLink'    => $this->adminLink,
        'modalTitle'   => 'Technical Exam',
        'formAction'   => $this->adminLink . 'editTechnicalExam/' . $applicantForView['hash_id'] . '/' . $jobHashId,
    ]);
}

public function editTechnicalExam($personHashId, $jobHashId)
{
    $recruitmentModel = model($this->modelPrefix . 'RecruitmentsModel');
    $jobsModel        = new JobsModel();
    $applicantModel   = new SignupModel();
    $employeesModel   = new EmployeesModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee  = null;

    $recruitmentQuery = $recruitmentModel
        ->where('job_id', $job->id)
        ->where('type', 'technical_exam')
        ->where('deleted_at', null);

    if ($applicant) {
        $recruitmentQuery->where('applicant_id', $applicant['id']);
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitmentQuery->where('employee_id', $employee->id);
    }

    $recruitment = $recruitmentQuery->first();

    if (! $recruitment) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('error', 'Recruitment record not found.');
    }

    $data = [
        'date'       => $this->request->getPost('exam_date'),
        'result'     => $this->request->getPost('result'),
        'remarks'    => $this->request->getPost('remark'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    $updated = $recruitmentModel->update($recruitment->id, $data);

    if ($updated) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Technical exam results updated successfully.');
    }

    return redirect()->back()->withInput()->with('error', 'Failed to update technical exam results.');
}

public function editInterview($personHashId, $jobHashId)
{
    $recruitmentModel = model($this->modelPrefix . 'RecruitmentsModel');
    $jobsModel        = new JobsModel();
    $applicantModel   = new SignupModel();
    $employeesModel   = new EmployeesModel();

    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee  = null;

    $recruitmentQuery = $recruitmentModel
        ->where('job_id', $job->id)
        ->where('type', 'interview')
        ->where('deleted_at', null);

    if ($applicant) {
        $recruitmentQuery->where('applicant_id', $applicant['id']);
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $recruitmentQuery->where('employee_id', $employee->id);
    }

    $recruitment = $recruitmentQuery->first();

    if (! $recruitment) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('error', 'Interview record not found.');
    }

    $data = [
        'date'            => $this->request->getPost('interview_date'),
        'result'          => $this->request->getPost('result'),
        'interviewer'     => $this->request->getPost('interviewerInput'),
        'expected_salary' => $this->request->getPost('expected_salary'),
        'remarks'         => $this->request->getPost('remarkInput'),
        'updated_at'      => date('Y-m-d H:i:s'),
    ];

    $updated = $recruitmentModel->update($recruitment->id, $data);

    if ($updated) {
        return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Interview results updated successfully.');
    }

    return redirect()->back()->withInput()->with('error', 'Failed to update interview results.');
}

public function backToPending($jobHashId, $applicantHashId)
{
    if (! $applicantHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Fetch applicant by hash_id
    $applicant = $applicantModel->where('hash_id', $applicantHashId)->first();
    
    // Fetch the specific application
    

    helper('form');

    return $this->render($this->viewPrefix . '_back_to_pending', [
        'applicant' => $applicant,
        'job' => $job,
        'adminLink' => $this->adminLink,
    ]);
}


public function backToPendingApplicant($jobHashId,$applicantHashId)
{
    $recruitmentModel = model($this->modelPrefix . 'RecruitmentsModel');
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $applicationsModel = new ApplicationsModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Fetch applicant by hash_id
    $applicant = $applicantModel->where('hash_id', $applicantHashId)->first();
    if (! $applicant) {
        return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
    }

    // Fetch the specific recruitment record
    $recruitment = $recruitmentModel
        ->where('applicant_id', $applicant['id'])
        ->where('job_id', $job->id)
        ->where('deleted_at', null)
        ->first();

    // Fetch the specific application record
    $application = $applicationsModel
        ->where('applicant_id', $applicant['id'])
        ->where('job_id', $job->id)
        ->where('deleted_at', null)
        ->first();

    if (! $recruitment && ! $application) {
        return redirect()->to($this->adminLink)->with('error', 'No recruitment or application record found.');
    }

    // Prepare data for update
    $data = [
        'status' => 'pending',
        'updated_at' => date('Y-m-d H:i:s')
    ];

    // Update the recruitment record if it exists
    $recruitmentUpdated = true;
    if ($recruitment) {
        $recruitmentUpdated = $recruitmentModel->update($recruitment->id, $data);
        if (! $recruitmentUpdated) {
            log_message('error', 'Failed to update recruitment record for applicant_id: ' . $applicant['id'] . ', job_id: ' . $job->id);
        }
    }

    // Update the application record if it exists
    $applicationUpdated = true;
    if ($application) {
        $applicationUpdated = $applicationsModel->update($application->id, $data);
        if (! $applicationUpdated) {
            log_message('error', 'Failed to update application record for applicant_id: ' . $applicant['id'] . ', job_id: ' . $job->id);
        }
    }

    if ($recruitmentUpdated && $applicationUpdated) {
        return redirect()->to(site_url('admin/jobs/show/' . $jobHashId))->with('success', 'Applicant status updated to pending successfully.');
    } else {
        return redirect()->back()->with('error', 'Failed to update applicant status.');
    }
}
public function editApplicantProfile($hash_id)
{
    $signupModel = new SignupModel(); // Instantiate the model directly
    $applicant = $signupModel->where('hash_id', $hash_id)->first();

    // Check if applicant exists
    if (!$applicant) {
        // Handle case where no applicant is found (e.g., redirect or show error)
        return redirect()->to('/dashboard')->with('error', 'Applicant not found');
    }

    helper('form');

    return $this->render($this->viewPrefix . '_edit_applicant_profile', [
       'applicant' => $applicant,
        'adminLink' => $this->adminLink,
    ]);

   
}

public function editApplicantEducation($hash_id)
{
    $signupModel = new SignupModel(); 
    $educationModel = new EducationModel();
    $educationHistory = $educationModel->where('hash_id', $hash_id)->first();
        if (!$educationHistory) {
            return redirect()->to('/dashboard')->with('error', 'Education not found');
        }

    helper('form');

    return $this->render($this->viewPrefix . '_edit_applicant_education', [
       'educationHistory' => $educationHistory,
        'adminLink' => $this->adminLink,
    ]);  
}
 public function removeEducationApplicant($hash_id)
    {
        $educationModel = new EducationModel();
        $educationHistory = $educationModel->where('hash_id', $hash_id)->first();
        if (!$educationHistory) {
            return redirect()->to('/dashboard')->with('error', 'Education history not found');
        }

        helper('form');
         return $this->render($this->viewPrefix . '_remove_applicant_education', [
            'educationHistory' => $educationHistory,
            'adminLink' => $this->adminLink,
    ]);
    }

    

    public function editWorkApplicantExperance($hash_id){

        $signupModel = new SignupModel(); 
        $workExperienceModel = new WorkexperanceModel();
        $workExperience = $workExperienceModel->where('hash_id', $hash_id)->first();
        $applicant = $signupModel->where('id', $workExperience['applicant_id'])->first();

        if (!$workExperience) {
            return redirect()->to('/dashboard')->with('error', 'Work experience not found');
        }

        // Prepare data for update
        $data = [
            'id' => $workExperience['id'], // Include the primary key
            'role' => $this->request->getPost('role'),
            'institution' => $this->request->getPost('institution'),
            'start_date' => $this->request->getPost('start_date'),
            'cgpa' => $this->request->getPost('cgpa'),
            'end_date' => $this->request->getPost('end_date'),
        ];

        if ($workExperienceModel->save($data)) {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('success', 'Work experience updated successfully');
        } else {
            $errors = $workExperienceModel->errors();
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Work experience updated unsuccessfully');

        }
    }
    

       public function removeApplicantWorkExperience($hash_id)
    {
        $workExperienceModel = new WorkexperanceModel();
        $workExperience = $workExperienceModel->where('hash_id', $hash_id)->first();
        if (!$workExperience) {
            return redirect()->to('/dashboard')->with('error', 'Work experience not found');
        }

       

        return $this->render($this->viewPrefix . '_remove_applicant_work_experance', [
            'workExperience' => $workExperience,
            'adminLink' => $this->adminLink,
        ]);
    }



public function removeApplicantWorkExperance($hash_id)
{
    $workExperienceModel = new WorkexperanceModel();
    $signupModel = new SignupModel();

    // Find record by hash_id
    $workExperience = $workExperienceModel->where('hash_id', $hash_id)->first();

    if (!$workExperience) {
        return redirect()->to('/dashboard')->with('error', 'Work experience not found');
    }

    // Get the applicant ID
    $applicantID = $workExperience['applicant_id'];

    // Calculate duration of the work experience being deleted
    $startDate = !empty($workExperience['start_date']) ? new \DateTime($workExperience['start_date']) : null;
    $endDate = !empty($workExperience['end_date']) ? new \DateTime($workExperience['end_date']) : new \DateTime();
    $durationToSubtract = 0;

    if ($startDate && $endDate) {
        $interval = $startDate->diff($endDate);
        $durationToSubtract = $interval->y + ($interval->m / 12); // Convert months to fraction of years
    }

    // Get the current total work experience from signup model
    $applicant = $signupModel->find($applicantID);
    $currentTotalExperience = $applicant['total_work_experience_years'] ?? 0;

    // Recalculate total by subtracting the deleted experience duration
    $newTotalExperience = max(0, $currentTotalExperience - $durationToSubtract);

    // Set current timestamp for soft delete
    $now = date('Y-m-d H:i:s');

    // Update the deleted_at column for soft delete
    $updated = $workExperienceModel
        ->where('id', $workExperience['id'])
        ->set(['deleted_at' => $now])
        ->update();

    if ($updated) {
        // Update the total work experience in signup model
        $signupModel->update($applicantID, [
            'total_work_experience_years' => round($newTotalExperience, 2),
            'updated_at' => $now
        ]);

     
        return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('success', 'Work experience deleted successfully');

    } else {
        return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Work experience not found');

    }
}

  public function editApplicantWorkExperience($hash_id){

        $workExperienceModel = new WorkexperanceModel();
        $workExperience = $workExperienceModel->where('hash_id', $hash_id)->first();
        if (!$workExperience) {
            return redirect()->to($this->adminLink)->with('error', 'Work experience not found');
        }

        

         helper('form');
         return $this->render($this->viewPrefix . '_edit_applicant_work_experance', [
            'workExperience' => $workExperience,
            'adminLink' => $this->adminLink,
    ]);
}

    


    public function removeApplicantEducation($hash_id)
{
    $signupModel = new SignupModel(); 
   $educationModel = new EducationModel();

    // Find record by hash_id
    $educationHistory = $educationModel->where('hash_id', $hash_id)->first();
    $applicant = $signupModel->where('id', $educationHistory['applicant_id'])->first();

    if (!$educationHistory) {
        return redirect()->to($this->adminLink)->with('error', 'Education not found');
    }

    // Set current timestamp for soft delete
    $now = date('Y-m-d H:i:s');

    // Update the deleted_at column instead of deleting
    $updated = $educationModel
        ->where('id', $educationHistory['id'])
        ->set(['deleted_at' => $now])
        ->update();

    if ($updated) {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('success', 'Education removed successfully');
    } else {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Error education not removed');
    }
}

public function editEducationForApplicant($hash_id){

    $signupModel = new SignupModel(); 
    $educationModel = new EducationModel();
    $education = $educationModel->where('hash_id', $hash_id)->first();
    $applicant = $signupModel->where('id', $education['applicant_id'])->first();
    if (!$education) {
        return redirect()->to($this->adminLink)->with('error', 'Education record not found');
    }

    // Prepare data for update
    $data = [
        'id' => $education['id'], // Include the primary key
        'degree_name' => $this->request->getPost('degree_name'),
        'field_of_study' => $this->request->getPost('field_of_study'),
        'institution' => $this->request->getPost('institution'),
        'start_date' => $this->request->getPost('start_date'),
        'end_date' => $this->request->getPost('end_date'),
        'cgpa' => $this->request->getPost('cgpa'),
        'updated_at' => date('Y-m-d H:i:s'),
    ];

    if ($educationModel->save($data)) {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('success', 'Education updated successfully');
    } else {
        $errors = $educationModel->errors();
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Error Updating education');
    }
}
public function applicantProfile($hash_id)
{
        $signupModel = new SignupModel();
        $applicant = $signupModel->where('hash_id', $hash_id)->first();

        if (!$applicant) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }

        
         $dob = $this->request->getPost('date_of_birth');
         $address = $this->request->getPost('address');
         $gender = $this->request->getPost('gender');
         $languageNames = $this->request->getPost('languages[name]');
         $languageLevels = $this->request->getPost('languages[level]');

         $languageString = '';
        if (!empty($languageNames) && !empty($languageLevels)) {
            $languages = [];
            foreach ($languageNames as $index => $name) {
                if (!empty($name) && !empty($languageLevels[$index])) {
                    $languages[] = "{$name}:{$languageLevels[$index]}";
                }
            }
            $languageString = implode(',', $languages);
        }
         
        // Prepare data for update
        $data = [
            'id' => $applicant['id'], // Include the primary key
            'date_of_birth' => $dob,
            'address' => $address,
            'gender' => $gender,
            'skills' => implode(',', array_filter($this->request->getPost('skills'), 'trim')), // Convert skills array to comma-separated string
            'language' => $languageString ?: null,
        ];

        if ($signupModel->save($data)) {
            return redirect()->to($this->adminLink.'show/'.$hash_id)->with('success', 'Profile updated successfully');
        } else {
            $errors = $signupModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors ?: ['Unable to update profile']);
        }

}

public function interviewResult($jobHashId, $personHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id (first parameter)
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first using the second parameter
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $application = null;

    if ($applicant) {
        // External application must exist
        $application = $applicationsModel
            ->where('applicant_id', $applicant['id'])
            ->where('job_id', $job->id)
            ->where('deleted_at', null)
            ->first();

        if (! $application) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }
    } else {
        $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }
    }

    helper('form');

    $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

    return $this->render($this->viewPrefix . '_interview', [
        'applicant'   => $applicantForView,
        'job'         => $job,
        'application' => $application,
        'adminLink'   => $this->adminLink,
    ]);
}


public function applicantToEmployee($applicantHashId,$jobHashId)
{
      if (! $applicantHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $educationModel = new EducationModel();
    $workExperienceModel = new WorkexperanceModel();
    $applicantModel = new SignupModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Fetch applicant by hash_id
    $applicant = $applicantModel->where('hash_id', $applicantHashId)->first();
    if (! $applicant) {

    }

    // Fetch education details for the applicant
     $workExperiences = $workExperienceModel->getByApplicantID($applicant['id']);
     $educationHistory = $educationModel->getByApplicantID($applicant['id']);

    // Fetch the specific application
    $application = $applicationsModel
        ->where('applicant_id', $applicant['id'])
        ->where('job_id', $job->id)
        ->where('deleted_at', null)
        ->first();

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
        'TVET_level_I' => 1
    ];

    // Fetch education details for the applicant
    $educations = $educationModel
        ->where('applicant_id', $applicant['id'])
        ->where('deleted_at', null)
        ->findAll();

    $highestDegree = null;
    $highestRank = -1;

    foreach ($educations as $education) {
        $degreeRank = isset($degreeHierarchy[$education['degree_name']]) ? $degreeHierarchy[$education['degree_name']] : 0;
        if ($degreeRank > $highestRank) {
            $highestRank = $degreeRank;
            $highestDegree = $education;
        }
    }

    // Assign highest degree details to the applicant
    $applicant['highest_degree_name'] = $highestDegree ? $highestDegree['degree_name'] : 'None';
    $applicant['highest_degree_end_date'] = ($highestDegree && !empty($highestDegree['end_date'])) 
        ? $highestDegree['end_date'] 
        : null;

       

    if (! $application) {
        return redirect()->to($this->adminLink)->with('error', 'Application not found.');
    }

     $applications = $applicationsModel
        ->select('applications.*, jobs.hash_id as job_hash_id')
        ->join('jobs', 'jobs.id = applications.job_id', 'left')
        ->where('applications.applicant_id', $applicant['id'])
        ->where('applications.deleted_at', null)
        ->findAll();

  

    helper('form');

    return $this->render($this->viewPrefix . '_applicant_to_employee', [
        'applicant' => $applicant,
        'job' => $job,
        'application' => $application,
        'adminLink' => $this->adminLink,
    ]);
}

public function saveInterviewResult($personHashId, $jobHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $applicantId = null;
    $employeeId = null;
    $applicationType = null;

    if ($applicant) {
        $applicantId = $applicant['id'];
        $applicationType = 'external';
    } else {
$employee = $employeesModel->where('employees.hash_id', $personHashId)->first();        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }
        $employeeId = $employee->id;
        $applicationType = 'internal';
    }

    // Prepare data for saving
    $data = [
        'applicant_id'      => $applicantId,
        'employee_id'       => $employeeId,
        'application_type'  => $applicationType,
        'job_id'            => $job->id,
        'type'              => 'interview',
        'result'            => $this->request->getPost('result'),
        'remarks'           => $this->request->getPost('remarkInput'),
        'date'              => $this->request->getPost('interview_date'),
        'expected_salary'   => $this->request->getPost('expected_salary'),
        'interviewer'       => $this->request->getPost('interviewerInput'),
        'hash_id'           => $this->generateUniqueHashId(),
        'created_at'        => date('Y-m-d H:i:s'),
    ];
    $recruitmentsModel->insert($data);
    return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Interview result saved successfully.');
}

public function saveExamResult($personHashId, $jobHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $applicantId = null;
    $employeeId = null;
    $applicationType = null;

    if ($applicant) {
        $applicantId = $applicant['id'];
        $applicationType = 'external';
    } else {
$employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
        if (! $employee) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }
        $employeeId = $employee->id;
        $applicationType = 'internal';
    }

    // Prepare data for saving
    $data = [
        'applicant_id'      => $applicantId,
        'employee_id'       => $employeeId,
        'application_type'  => $applicationType,
        'job_id'            => $job->id,
        'type'              => 'exam',
        'result'            => $this->request->getPost('result'),
        'remarks'           => $this->request->getPost('remark'),
        'date'              => $this->request->getPost('exam_date'),
        'hash_id'           => $this->generateUniqueHashId(),
        'created_at'        => date('Y-m-d H:i:s'),
    ];

    $recruitmentsModel->insert($data);
    return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Exam result saved successfully.');
}

public function saveTechnicalExamResult($personHashId, $jobHashId)
{
    if (! $personHashId || ! $jobHashId) {
        return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
    }

    $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
    $applicationsModel = new ApplicationsModel();
    $jobsModel = new JobsModel();
    $applicantModel = new SignupModel();
    $employeesModel = new EmployeesModel();

    // Fetch job by hash_id
    $job = $jobsModel->where('hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    // Try external applicant first
    $applicant = $applicantModel->where('hash_id', $personHashId)->first();
    $employee = null;
    $applicantId = null;
    $employeeId = null;
    $applicationType = null;

    if ($applicant) {
        $applicantId = $applicant['id'];
        $applicationType = 'external';
    } else {
    $employee = $employeesModel->where('employees.hash_id', $personHashId)->first();
    if (! $employee) {
        return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
    }
    $employeeId = $employee->id;
    $applicationType = 'internal';
}

    // Prepare data for saving
    $data = [
        'applicant_id'      => $applicantId,
        'employee_id'       => $employeeId,
        'application_type'  => $applicationType,
        'job_id'            => $job->id,
        'type'              => 'technical_exam',
        'result'            => $this->request->getPost('result'),
        'remarks'           => $this->request->getPost('remark'),
        'date'              => $this->request->getPost('exam_date'),
        'hash_id'           => $this->generateUniqueHashId(),
        'created_at'        => date('Y-m-d H:i:s'),
    ];

    $recruitmentsModel->insert($data);
    return redirect()->to(site_url('admin/jobs/show/'. $jobHashId))->with('success', 'Technical exam result saved successfully.');
}

public function shortlist($applicantHashId, $jobHashId)
{
    $applicationsModel = new ApplicationsModel();
    $applicantModel    = new SignupModel();
    $jobsModel         = new JobsModel();

    // Fix: Use the model's table property
    $applicant = $applicantModel->where($applicantModel->table . '.hash_id', $applicantHashId)->first();
    if (! $applicant) {
        return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
    }

    // Fix: Use the model's table property
    $job = $jobsModel->where($jobsModel->table . '.hash_id', $jobHashId)->first();
    if (! $job) {
        return redirect()->to($this->adminLink)->with('error', 'Job not found.');
    }

    $application = $applicationsModel
        ->where('applicant_id', $applicant['id'])
        ->where('job_id', $job->id)
        ->where('deleted_at', null)
        ->first();

    if (! $application) {
        return redirect()->to(site_url('admin/jobs/show/' . $jobHashId))
            ->with('error', 'Application not found.');
    }

    $application->status = 'shortlisted';
    $applicationsModel->save($application);

    return redirect()->to(site_url('admin/jobs/show/' . $jobHashId))
        ->with('message', lang('Recruitment.successfullShortListed'));
}

    public function delete(int $recruitmentId)
    {
        if (! auth()->user()->can('recruitments.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
        $recruitment = $recruitmentsModel->find($recruitmentId);

        if ($recruitment === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Recruitments.recruitment')]));
        }

        if (! $recruitmentsModel->delete($recruitment->id)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Recruitments.recruitment')]));
    }

    public function deleteBatch()
    {
        if (! auth()->user()->can('recruitments.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourcesNotSelected', [lang('Recruitments.recruitments')]));
        }
        $ids = array_keys($ids);

        $recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');

        if (! $recruitmentsModel->delete($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourcesDeleted', [lang('Recruitments.recruitments')]));
    }

   


 

    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Recruitments\Views\_hugerte', [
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