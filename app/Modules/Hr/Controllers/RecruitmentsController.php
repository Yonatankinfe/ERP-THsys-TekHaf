<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Recruitment;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\EmployeePositionsModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\JobsModel;
use App\Modules\Hr\Models\PromotionApplicationsModel;
use App\Modules\Hr\Models\PositionsModel as JobPositionsModel;
use App\Modules\Hr\Models\LevelModel;
use App\Modules\Hr\Models\SignupModel;
use App\Modules\Hr\Models\ApplicationsModel;
use App\Modules\Hr\Models\WorkexperanceModel;
use App\Modules\Hr\Models\EducationModel;

/**
 * Class RecruitmentsController
 *
 * @package App\Modules\Recruitments\Controllers
 */

class RecruitmentsController extends AdminController
{
    protected $recruitmentsFilter;
    protected $recruitmentsModel;
    protected $recruitments;
    protected $adminLink;
    protected $adminLinkJob;
    protected $jobsModel;
    protected $sigingModel;
    protected $departmentsModel;
    protected $applicationsModel;
    protected $workExperienceModel;
    protected $educationModel;
    protected $applicantModel;
    protected $employeePositionsModel;
    protected $positionsModel;
    protected $levelModel;
    protected $userModel; 
    protected $promotionApplicationsModel; 
    protected $employeesModel;
    protected $departmentModel;
    protected $recruitment;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->recruitmentsFilter = model($this->modelPrefix . 'RecruitmentsFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/recruitments/');
        $this->adminLinkJob  = site_url(ADMIN_AREA . '/hr/jobs/');
        $this->recruitmentsModel = model($this->modelPrefix . 'RecruitmentsModel');
        $this->recruitments = model($this->modelPrefix . 'RecruitmentsModel');
        $this->applicantModel = new SignupModel();
        $this->jobsModel = new JobsModel();
        $this->sigingModel = new SignupModel();
        $this->departmentsModel = new DepartmentsModel();
        $this->employeesModel = new EmployeesModel();
        $this->educationModel = new EducationModel();
        $this->userModel = new UserModel();
        $this->employeePositionsModel = new EmployeePositionsModel();
        $this->positionsModel = new JobPositionsModel();
        $this->levelModel = new LevelModel();
        $this->applicationsModel = new ApplicationsModel();
        $this->workExperienceModel = new WorkexperanceModel();
        $this->promotionApplicationsModel = new PromotionApplicationsModel(); 
        $this->departmentModel = new DepartmentsModel(); 
    }

    /**
     * Display list of Recruitments.
     *
     * @return string
     */
    public function list()
    {
        if (! auth()->user()->can('recruitments.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        //$this->recruitmentsFilter->filter($this->request->getGet('filters'));

        $applicants = $this->sigingModel->findAll();
        $jobs = $this->jobsModel->filterOpenAndClosedJobs();
        // Define degree hierarchy for determining the highest degree
        $degreeHierarchy = [
            'doctorate_phd' => 6,
            'masters_degree' => 5,
            'bachelors_degree' => 4,
            'advanced_diploma' => 3,
            'diploma' => 2,
            'certificate' => 1,
            'professional_certification' => 1,
            'tvet_level_v' => 5,
            'tvet_level_iv' => 4,
            'tvet_level_iii' => 3,
            'tvet_level_ii' => 2,
            'tvet_level_i' => 1
        ];
        // Fetch education details for applicants
        foreach ($applicants as &$applicant) {
                $educations = $this->educationModel->getByApplicantID($applicant['id']);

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
            ? $this->viewPrefix . 'recruitments/_table'
            : $this->viewPrefix . 'recruitments/list';

        $data = [
            'headers' => [
                'id' => lang('Hr.id'),
                'title' => lang('Hr.title'),
                'excerpt' => lang('Hr.excerpt'),
                'category' => lang('Hr.category'),
                'updated_at' => lang('Hr.updated'),
            ],
            'showSelectAll' => true,
            'recruitments' => $this->recruitmentsModel,
            'applicants' => $applicants,
            'departmentsModel'=> $this->departmentsModel,
            'jobs' => $jobs,
            'pager' => $this->recruitmentsFilter->pager,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view,$data);
    }

    /**
     * Display a form to create a new Recruitment.
     *
     * @return string
     */
    public function create()
    {
        if (! auth()->user()->can('recruitments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }
        // Fetch department and requester details
        $userId = auth()->user()->id ?? null;

        $departmentName = 'N/A';
        $requesterName = 'Unknown';

        if ($userId) {
            $employee = $this->employeesModel->getEmployeeByUserId($userId);

            if ($employee && $employee->department_id) {
                $department = $this->departmentModel->find($employee->department_id);
                $departmentName = $department->title ?? 'N/A';
                $requesterName = ($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '');
            } else {
                // Fallback to users table
                $user = $this->userModel->find($userId);
                log_message('debug', 'Create: User: ' . print_r($user, true));
                if ($user) {
                    $requesterName = ($user->first_name ?? '') . ' ' . ($user->last_name ?? '');
                }
            }
        }

        $this->getHugeRTE();
        helper('form');

        $data = [
            'recruitment' => $this->recruitment,
            'adminLink'        => $this->adminLink,
            'departmentName'   => $departmentName,
            'requesterName'    => $requesterName,
        ];
        $view = $this->viewPrefix . 'recruitments/form';
        return $this->render($view,$data);
    }

    /**
     * Display details of a specific recruitment/applicant.
     *
     * @param string $hashId
     */
    public function show($hashId)
    {
        if (! $hashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing recruitment identifier.');
        }

        $applicant = $this->applicantModel->getApplicantByHashID($hashId);

        //Check if applicant exists
        if (! $applicant) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        $degreeHierarchy = [
            'doctorate_phd' => 6,
            'masters_degree' => 5,
            'bachelors_degree' => 4,
            'advanced_diploma' => 3,
            'diploma' => 2,
            'certificate' => 1,
            'professional_certification' => 1,
            'tvet_level_v' => 5,
            'tvet_level_iv' => 4,
            'tvet_level_iii' => 3,
            'tvet_level_ii' => 2,
            'tvet_level_i' => 1
        ];

        // Fetch education details for the applicant
        $educations = $this->educationModel->getEducationModel($applicant['id']);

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

        $workExperiences = $this->workExperienceModel->getByApplicantID($applicant['id']);
        $educationHistory = $this->educationModel->getByApplicantID($applicant['id']);
        $applications = $this->applicationsModel->getApplicationsAndJob($applicant['id']);

        foreach ($applications as &$application) {
            $exam = $this->recruitmentsModel->getApplicantExam($applicant['id'],$application->job_id);
            $interview = $this->recruitmentsModel->getApplicantInterview($applicant['id'], $application->job_id);
        
            // Assign exam and interview results to the application object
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

        $data =  [
            'applicant' => $applicant,
            'applications' => $applications,
            'educationHistory' => $educationHistory,
            'workExperiences' => $workExperiences,
            'adminLink' => $this->adminLink
        ];

        $view = $this->viewPrefix . 'recruitments/show';

        return $this->render($view,$data);
    }

    /**
     * Shortlist an internal applicant for a job promotion.
     * @param string $employeeHashId
     * @param string $jobHashId
     */
    public function internalShortlist($employeeHashId, $jobHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }

        $promotionApplicationsModel = new PromotionApplicationsModel();

    

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to(site_url(ADMIN_AREA . 'hr/jobs'))->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . 'hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }



        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery->orderBy('applied_at', 'DESC')->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }

      

        $this->promotionApplicationsModel->update($application->id, ['status' => 'approved']);

    

        return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                        ->with('message', 'Internal applicant shortlisted successfully.');
    }


    /**
     * Promote an internal applicant for a job promotion.
     * @param string $employeeHashId
     * @param string $jobHashId
     */
    public function internalPromote($jobHashId, $employeeHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }

        $promotionApplicationsModel = new PromotionApplicationsModel();

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to(site_url(ADMIN_AREA . '/jobs'))->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . '/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }

        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery
            ->orderBy('applied_at', 'DESC')
            ->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }

        helper('form');

        $formAction = site_url(ADMIN_AREA . '/hr/recruitments/internal_promote_confirm/' . $jobHashId . '/' . $employeeHashId);

        $data = [
            'job'         => $job,
            'employee'    => $employee,
            'application' => $application,
            'formAction'  => $formAction,
            'adminLink'   => $this->adminLink,
        ];
                $view = $this->viewPrefix . 'recruitments/_internal_promote';

        return $this->render($view,$data);
    }

    /**
     * Confirm promotion of an internal applicant for a job promotion.
     * @param string $employeeHashId
     * @param string $jobHashId
     */
    public function internalPromoteConfirm($jobHashId, $employeeHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs'))->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }

        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery
            ->orderBy('applied_at', 'DESC')
            ->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }

        $this->employeesModel->update($employee->id, [
            'job_title'     => $job->title,
            'department_id' => $job->department,
            'job_code'      => $job->job_code,
        ]);

        try {

            $position = $this->positionsModel->withGradeLevel()->getPositionDetailsByTitle($job->title);

            if ($position) {
                // Close any current assignment by setting an end_date when it's open-ended
                $currentAssignment = $this->employeePositionsModel->getCurrentAssignment((int) $employee->id);
                if ($currentAssignment && empty($currentAssignment->end_date)) {
                    $this->employeePositionsModel->update((int) $currentAssignment->id, [
                        'end_date' => date('Y-m-d'),
                        'changed_by' => auth()->user()->id ?? null,
                        'changed_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                // Determine salary from level if not explicitly set
                $salary = 0;
                if (! empty($position->level_id)) {
                    $level = $this->levelModel->find((int) $position->level_id);
                    if ($level && isset($level->salary)) {
                        $salary = (float) $level->salary;
                    }
                }

                $this->employeePositionsModel->insert([
                    'employee_id' => (int) $employee->id,
                    'position_id' => (int) $position->id,
                    'grade_id'    => (int) $position->grade_id,
                    'level_id'    => (int) $position->level_id,
                    'salary'      => $salary,
                    'start_date'  => date('Y-m-d'),
                    'end_date'    => null,
                    'reason'      => 'Promotion to ' . ($job->title ?? ''),
                    'changed_by'  => auth()->user()->id ?? null,
                    'changed_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'InternalPromoteConfirm: failed to sync employee_positions: {error}', [
                'error' => $e->getMessage(),
            ]);
        }

        $this->promotionApplicationsModel->update($application->id, ['status' => 'promoted']);

        return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                        ->with('message', 'Employee promoted for this position.');
    }

    /**
     * Display performance result form for an internal applicant.
     *
     * @param string $jobHashId
     * @param string $employeeHashId
     * @return string|RedirectResponse
     */
    public function internalPerformanceResult($jobHashId, $employeeHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }

        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery->orderBy('applied_at', 'DESC')->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }

        helper('form');

        $formAction = site_url(ADMIN_AREA . '/hr/recruitments/saveInternalPerformanceResult/' . $jobHashId . '/' . $employeeHashId);

        $data = [
            'job'         => $job,
            'employee'    => $employee,
            'application' => $application,
            'formAction'  => $formAction,
            'adminLink'   => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_internal_performance';
        return $this->render($view,$data);
    }
      

    /**
     * Display promotion application details for an internal applicant.
     *
     * @param string $jobHashId
     * @param string $employeeHashId
     * @return string|RedirectResponse
     */
    public function internalPromotionApplication($jobHashId, $employeeHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }


        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }

        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery
            ->orderBy('applied_at', 'DESC')
            ->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }
        $data = [
            'job'         => $job,
            'employee'    => $employee,
            'application' => $application,
            'adminLink'   => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'recruitments/_internal_promotion_application';
        return $this->render($view,$data);
    }

    /**
     * Save performance result for an internal applicant.
     *
     * @param string $jobHashId
     * @param string $employeeHashId
     * @return RedirectResponse
     */
    public function saveInternalPerformanceResult($jobHashId, $employeeHashId)
    {
        if (! $employeeHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing employee or job identifier.');
        }


        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $employee = $this->employeesModel->getEmployeeByHashID($employeeHashId);
        if (! $employee) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Employee not found.');
        }

        $applicationQuery = $this->promotionApplicationsModel->getPromotionApplicationByJobAndEmployee($job->id, $employee->id);

        if (! empty($job->posted_date)) {
            $applicationQuery->where('applied_at >=', $job->posted_date);
        }

        $application = $applicationQuery
            ->orderBy('applied_at', 'DESC')
            ->first();

        if (! $application) {
            return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                            ->with('error', 'Promotion application not found.');
        }

        $performance = (float) ($this->request->getPost('performance') ?? 0);
        $performance = max(0, min(100, $performance));
        $notes       = trim((string) ($this->request->getPost('performance_notes') ?? ''));

        $updateData = [
            'performance' => $performance,
        ];

        $updateData['performance_notes'] = $notes !== '' ? $notes : null;

        $this->promotionApplicationsModel->update($application->id, $updateData);

        return redirect()->to(site_url(ADMIN_AREA . '/hr/jobs/show/' . $jobHashId))
                        ->with('message', 'Performance score updated successfully.');
    }

    /**
     * Display shortlist approval form for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $applicantHashId
     * @param string $jobHashId
     */
    public function shortListApproval($applicantHashId, $jobHashId)
    {
        if (! $applicantHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Fetch applicant by hash_id
        $applicant = $this->applicantModel->getApplicantByHashID($applicantHashId);
        if (! $applicant) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        // Fetch education details for the applicant
        $workExperiences = $this->workExperienceModel->getByApplicantID($applicant['id']);
        $educationHistory = $this->educationModel->getByApplicantID($applicant['id']);
        $application = $this->applicationsModel->getApplicantApplicationByJobId($applicant['id'], $job->id);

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
        $educations = $this->educationModel->getApplicantEducationByApplicantId($applicant['id']);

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

        $applications = $this->applicationsModel->getApplicantApplicationsWithJobHash($applicant['id']);

        helper('form');

        $data =[
            'applicant' => $applicant,
            'job' => $job,
            'applications' => $applications,
            'workExperiences' => $workExperiences,
            'educationHistory' => $educationHistory,
            'application' => $application,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/recruitments/_shortlist';

        return $this->render($view ,$data);
    }

    /**
     * Display exam result form for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function examResult($jobHashId, $personHashId)
    {
        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $application = null;

        if ($applicant) {
            // External application must exist
            
            $application = $this->applicationsModel->getApplicantApplicationByJobId($applicant['id'], $job->id);

            if (! $application) 
                {
                    return redirect()->to($this->adminLink)->with('error', 'Application not found.');
                }
            } else {
                $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
                if (! $employee) {
                    return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
                }
            }

        helper('form');

        // For the exam view we only need a hash_id to build the form action
        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

        $data =  [
            'applicant'   => $applicantForView,
            'job'         => $job,
            'application' => $application,
            'adminLink'   => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_exam';
        return $this->render($view,$data);
    }

    /**
     * Display technical exam result form for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     * 
     */
    public function technicalExamResult($jobHashId, $personHashId)
    {

        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $application = null;

        if ($applicant) {
            $application = $this->applicationsModel->getApplicantApplicationByJobId($applicant['id'], $job->id);

            if (! $application) 
                {
                    return redirect()->to($this->adminLink)->with('error', 'Application not found.');
                }
            } else {
                $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
                if (! $employee) {
                    return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
                }

            }

        helper('form');

        // For the exam view we only need a hash_id to build the form action
        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

        $data =[
                'applicant'   => $applicantForView,
                'job'         => $job,
                'application' => $application,
                'adminLink'   => $this->adminLink,
                'modalTitle'  => 'Technical Exam',
                'formAction'  => $this->adminLink . 'saveTechnicalExamResult/' . $applicantForView['hash_id'] . '/' . $jobHashId,
            ];
        $view = $this->viewPrefix . 'recruitments/_exam';


        return $this->render($view,$data);
    }

    /**
     * Edit interview results for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function editInterviewResult($jobHashId, $personHashId)
    {

        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant    = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee     = null;
        $recruitments = null;

        $recruitmentQuery = $this->recruitmentsModel->getJobInterviewByJobId($job->id);

        if ($applicant) {
            $recruitmentQuery->getApplicantById($applicant['id']);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitmentQuery->getEmployeeById($employee->id);
        }

        $recruitments = $recruitmentQuery->first();

        if (! $recruitments && $employee) {

            $insertData = [
                'hash_id'          => $this->generateUniqueHashId(),
                'employee_id'      => $employee->id,
                'job_id'           => $job->id,
                'application_type' => 'internal',
                'type'             => 'interview',
                'created_at'       => date('Y-m-d H:i:s'),
            ];

            $newId = $this->recruitmentsModel->insert($insertData);

            $recruitments = $this->recruitmentsModel->getInterviewForEmployee($employee->id, $job->id);
        }

        if (! $recruitments) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }

        helper('form');

        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

        $data = [
            'applicant'    => $applicantForView,
            'job'          => $job,
            'recruitments' => $recruitments,
            'adminLink'    => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_edit_interview_result';

        return $this->render($view, $data);
    }

    /**
     * Edit exam results for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function editExamResult($jobHashId, $personHashId)
    {
      if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant    = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee     = null;
        $recruitments = null;

        if ($applicant) {
            $recruitments = $this->recruitmentsModel->getApplicantExam($applicant['id'], $job->id);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitments = $this->recruitmentsModel->getExamForEmployee($employee->id, $job->id);
        }

        if (! $recruitments && $employee) {

            $insertData = [
                'hash_id'          => $this->generateUniqueHashId(),
                'employee_id'      => $employee->id,
                'job_id'           => $job->id,
                'application_type' => 'internal',
                'type'             => 'exam',
                'created_at'       => date('Y-m-d H:i:s'),
            ];

            $newId = $this->recruitmentsModel->insert($insertData);

            $recruitments = $this->recruitmentsModel->getExamForEmployee($employee->id, $job->id);
        }

        if (! $recruitments) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }

        helper('form');

        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

        $data = [
            'applicant'    => $applicantForView,
            'job'          => $job,
            'recruitments' => $recruitments,
            'adminLink'    => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_edit_exam_result';

        return $this->render($view, $data);
    }

    /**
     * Edit exam results for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function editExam($personHashId, $jobHashId)
    {
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee  = null;

        $recruitmentQuery = $this->recruitmentsModel->getExamByJobId($job->id);

        if ($applicant) {
            $recruitmentQuery->getApplicantById($applicant['id']);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitmentQuery->getEmployeeById($employee->id);
        }

        $recruitment = $recruitmentQuery->first();

        if (! $recruitment) {
            return redirect()->to(site_url('admin/hr/jobs/show/' . $jobHashId))->with('error', 'Recruitment record not found.');
        }

        $data = [
            'date'       => $this->request->getPost('exam_date'),
            'result'     => $this->request->getPost('result'),
            'remarks'    => $this->request->getPost('remark'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $updated = $this->recruitmentsModel->update($recruitment->id, $data);

        if ($updated) {
            return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Exam results updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update exam results.');
    }

    /**
     * Edit technical exam results for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     * 
     */
    public function editTechnicalExamResult($jobHashId, $personHashId)
    {

        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant    = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee     = null;
        $recruitments = null;

        if ($applicant) {
            $recruitments = $this->recruitmentsModel->getApplicantTechnicalExam($applicant['id'], $job->id);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitments = $this->recruitmentsModel->getTechnicalExamForEmployee($employee->id, $job->id);
        }

        if (! $recruitments && $employee) {

            $insertData = [
                'hash_id'          => $this->generateUniqueHashId(),
                'employee_id'      => $employee->id,
                'job_id'           => $job->id,
                'application_type' => 'internal',
                'type'             => 'technical_exam',
                'created_at'       => date('Y-m-d H:i:s'),
            ];

            $newId = $this->recruitmentsModel->insert($insertData);

            $recruitments = $this->recruitmentsModel->getTechnicalExamForEmployee($employee->id, $job->id);
        }

        if (! $recruitments) {
            return redirect()->to($this->adminLink)->with('error', 'Application not found.');
        }

        helper('form');

        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];
        $data = [
            'applicant'    => $applicantForView,
            'job'          => $job,
            'recruitments' => $recruitments,
            'adminLink'    => $this->adminLink,
            'modalTitle'   => 'Technical Exam',
            'formAction'   => $this->adminLink . 'editTechnicalExam/' . $applicantForView['hash_id'] . '/' . $jobHashId,
        ];

        $view = $this->viewPrefix . 'recruitments/_edit_exam_result';
        return $this->render($view,$data);
    }

    /**
     * Edit technical exam results for an applicant.
     *  
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     * 
     */
    public function editTechnicalExam($personHashId, $jobHashId)
    {
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee  = null;

        $recruitmentQuery = $this->recruitmentsModel->getTechnicalExamByJobId($job->id);

        if ($applicant) {
            $recruitmentQuery->getApplicantById($applicant['id']);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitmentQuery->getEmployeeById($employee->id);
        }

        $recruitment = $recruitmentQuery->first();

        if (! $recruitment) {
            return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('error', 'Recruitment record not found.');
        }

        $data = [
            'date'       => $this->request->getPost('exam_date'),
            'result'     => $this->request->getPost('result'),
            'remarks'    => $this->request->getPost('remark'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $updated = $this->recruitmentsModel->update($recruitment->id, $data);

        if ($updated) {
            return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Technical exam results updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update technical exam results.');
    }

    /**
     * Edit interview results for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function editInterview($personHashId, $jobHashId)
    {

        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee  = null;

        $recruitmentQuery = $this->recruitmentsModel->getInterviewByJobId($job->id);

        if ($applicant) {
            $recruitmentQuery->getApplicantById($applicant['id']);
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }

            $recruitmentQuery->getEmployeeById($employee->id);

        }

        $recruitment = $recruitmentQuery->first();

        if (! $recruitment) {
            return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('error', 'Interview record not found.');
        }

        $data = [
            'date'            => $this->request->getPost('interview_date'),
            'result'          => $this->request->getPost('result'),
            'interviewer'     => $this->request->getPost('interviewerInput'),
            'expected_salary' => $this->request->getPost('expected_salary'),
            'remarks'         => $this->request->getPost('remarkInput'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        $updated = $this->recruitmentsModel->update($recruitment->id, $data);

        if ($updated) {
            return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Interview results updated successfully.');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update interview results.');
    }


    /**
     * Show confirmation modal to move applicant back to pending status.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $applicantHashId
     */
    public function backToPending($jobHashId, $applicantHashId)
    {
        if (! $applicantHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }


        // Fetch job by hash_id
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Fetch applicant by hash_id
        $applicant = $this->applicantModel->getApplicantByHashID($applicantHashId);
        
        // Fetch the specific application
        

        helper('form');

        $data = [
            'applicant' => $applicant,
            'job' => $job,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_back_to_pending';

        return $this->render($view,$data);
    }

    /**
     * Move applicant back to pending status.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $jobHashId
     * @param string $applicantHashId
     */
    public function backToPendingApplicant($jobHashId,$applicantHashId)
    {
        // Fetch job by hash_id
        $job = $this->jobsModel->getJobByHashID($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Fetch applicant by hash_id
        $applicant = $this->applicantModel->getApplicantByHashID($applicantHashId);
        if (! $applicant) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        
        $recruitment = $this->recruitmentsModel->getApplicantRecruitmentByJobAndApplicant($applicant['id'], $job->id);

        $application = $this->applicationsModel->getApplicationByApplicantAndJob($applicant['id'], $job->id);
        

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
            $recruitmentUpdated = $this->recruitmentModel->update($recruitment->id, $data);
          
        }

        // Update the application record if it exists
        $applicationUpdated = true;
        if ($application) {
            $applicationUpdated = $this->applicationsModel->update($application->id, $data);
         
        }

        if ($recruitmentUpdated && $applicationUpdated) {
            return redirect()->to(site_url('admin/hr/jobs/show/' . $jobHashId))->with('message', 'Applicant status updated to pending successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to update applicant status.');
        }
    }

    /**
     * get edit profile view for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function editApplicantProfile($hash_id)
    {
        $applicant = $this->sigingModel->getByHashId($hash_id);

        // Check if applicant exists
        if (!$applicant) {
            return redirect()->to('/dashboard')->with('error', 'Applicant not found');
        }

        helper('form');

        $data = [
            'applicant' => $applicant,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'recruitments/_edit_applicant_profile';

        return $this->render($view,$data );
    }

    /**
     * get edit education view for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function editApplicantEducation($hash_id)
    {
        $sigingModel = new SignupModel(); 
        $educationModel = new EducationModel();
        $educationHistory = $this->educationModel->getByHashId($hash_id);
            if (!$educationHistory) {
                return redirect()->to('/dashboard')->with('error', 'Education not found');
            }

        helper('form');

        $data = [
            'educationHistory' => $educationHistory,
            'adminLink' => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'recruitments/_edit_applicant_education';

        return $this->render($view,$data);  
    }

    /**
     * get remove education view for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function removeEducationApplicant($hash_id)
    {
        $educationHistory = $this->educationModel->getByHashId($hash_id);
        if (!$educationHistory) {
            return redirect()->to('/dashboard')->with('error', 'Education history not found');
        }

        helper('form');

        $data =  [
                    'educationHistory' => $educationHistory,
                    'adminLink' => $this->adminLink,
                ];
        $view = $this->viewPrefix . 'recruitments/_remove_applicant_education';
        
        return $this->render($view,$data);
    }

    
    /**
     * Update work experience for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     * 
     */
    public function editWorkApplicantExperance($hash_id){

        $workExperience = $this->workExperienceModel->getByHashId($hash_id);
        $applicant = $this->sigingModel->getWorkExperienceById($workExperience['applicant_id']);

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

        if ($this->workExperienceModel->save($data)) {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('message', 'Work experience updated successfully');
        } else {
            $errors = $this->workExperienceModel->errors();
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Work experience updated unsuccessfully');

        }
    }
    
    /**
     * get remove work experience view for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function removeApplicantWorkExperience($hash_id)
    {
        $workExperience = $this->workExperienceModel->getByHashId($hash_id);
        if (!$workExperience) {
            return redirect()->to('/dashboard')->with('error', 'Work experience not found');
        }
        $view = $this->viewPrefix . 'recruitments/_remove_applicant_work_experance';
        $data = [
            'workExperience' => $workExperience,
            'adminLink' => $this->adminLink,
        ];
        return $this->render($view,$data);
    }

    /**
     * Remove work experience for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     * 
     */
    public function removeApplicantWorkExperance($hash_id)
    {

        // Find record by hash_id
        $workExperience = $this->workExperienceModel->getByHashId($hash_id);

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
        $applicant = $this->sigingModel->find($applicantID);
        $currentTotalExperience = $applicant['total_work_experience_years'] ?? 0;

        $newTotalExperience = max(0, $currentTotalExperience - $durationToSubtract);

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        // Update the deleted_at column for soft delete
        
        $updated = $this->workExperienceModel->updateWorkExperienceHashId($hash_id,$now);

        if ($updated) {
            // Update the total work experience in signup model
            $this->sigingModel->update($applicantID, [
                'total_work_experience_years' => round($newTotalExperience, 2),
                'updated_at' => $now
            ]);

        
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('message', 'Work experience deleted successfully');

        } else {
            return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Work experience not found');

        }
    }

    /**
     * Update work experience for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function editApplicantWorkExperience($hash_id)
    {

            $workExperience = $this->workExperienceModel->getByHashId($hash_id);
            if (!$workExperience) {
                return redirect()->to($this->adminLink)->with('error', 'Work experience not found');
            }

            helper('form');

            $data = [
                'workExperience' => $workExperience,
                'adminLink' => $this->adminLink,
            ];

            $view = $this->viewPrefix . 'recruitments/_edit_applicant_work_experance';

            return $this->render($view,$data);
        }

    /**
     * Remove education for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function removeApplicantEducation($hash_id)
    {
        // Find record by hash_id
        $educationHistory = $this->educationModel->getByHashId($hash_id);
        $applicant = $this->sigingModel->getEducationByApplicantId($educationHistory['applicant_id']);

        if (!$educationHistory) {
            return redirect()->to($this->adminLink)->with('error', 'Education not found');
        }

        // Set current timestamp for soft delete
        $now = date('Y-m-d H:i:s');

        $educationHistoryId = $educationHistory['id'];

        // Update the deleted_at column instead of deleting
        $updated = $this->educationModel->updateEducationHistory($educationHistoryId,$now);

        if ($updated) {
                return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('message', 'Education removed successfully');
        } else {
                return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Error education not removed');
        }
    }

    /**
     * Update education for applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function editEducationForApplicant($hash_id){

        $education = $this->educationModel->getByHashId($hash_id);
        $applicant = $this->sigingModel->getEducationByApplicantId($education['applicant_id']);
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

        if ($this->educationModel->save($data)) {
                return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('message', 'Education updated successfully');
        } else {
            $errors = $this->educationModel->errors();
                return redirect()->to($this->adminLink.'show/'.$applicant['hash_id'])->with('error', 'Error Updating education');
        }
    }

    /**
     * Update applicant profile.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $hash_id
     */
    public function applicantProfile($hash_id)
    {
        $applicant = $this->sigingModel->getByHashId($hash_id);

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
            'id' => $applicant['id'], 
            'date_of_birth' => $dob,
            'address' => $address,
            'gender' => $gender,
            'skills' => implode(',', array_filter($this->request->getPost('skills'), 'trim')), // Convert skills array to comma-separated string
            'language' => $languageString ?: null,
        ];

        if ($this->sigingModel->save($data)) {
            return redirect()->to($this->adminLink.'show/'.$hash_id)->with('message', 'Profile updated successfully');
        } else {
            $errors = $this->sigingModel->errors();
            return redirect()->back()->withInput()->with('errors', $errors ?: ['Unable to update profile']);
        }

    }

    /**
     * Show interview result form.
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\HTTP\Response
     * @param string $jobHashId
     * @param string $personHashId
     */
    public function interviewResult($jobHashId, $personHashId)
    {
        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id (first parameter)
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first using the second parameter
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $application = null;

        if ($applicant) {
            // External application must exist
            $application = $this->applicationsModel->getApplicationForJob($applicant['id'], $job->id);

            if (! $application) {
                return redirect()->to($this->adminLink)->with('error', 'Application not found.');
            }
        } else {
            $employee = $this->employeesModel->getEmployeeByPersonHashID($personHashId);
            if (! $employee) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
            }
        }

        helper('form');

        $applicantForView = $applicant ?: ['hash_id' => $employee->hash_id];

        $data = [
            'applicant'   => $applicantForView,
            'job'         => $job,
            'application' => $application,
            'adminLink'   => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'recruitments/_interview';
        return $this->render($view,$data);
    }

    /**
     * Convert an applicant to an employee.
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\HTTP\Response
     * @param string $applicantHashId
     */
    public function applicantToEmployee($applicantHashId,$jobHashId)
    {
        if (! $applicantHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Fetch applicant by hash_id
        $applicant = $this->applicantModel->getByHashId($applicantHashId);
        if (! $applicant) {
                return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        // Fetch education details for the applicant
        $workExperiences = $this->workExperienceModel->getByApplicantID($applicant['id']);
        $educationHistory = $this->educationModel->getByApplicantID($applicant['id']);

        // Fetch the specific application
        $application = $this->applicationsModel->getApplicationForJob($applicant['id'], $job->id);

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
        $educations = $this->educationModel->getByApplicantID($applicant['id']);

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


        $applications = $this->applicationsModel->getApplicantApplicationsWithJobHash($applicant['id']);

        helper('form');

        $data = [
            'applicant' => $applicant,
            'job' => $job,
            'application' => $application,
            'adminLink' => $this->adminLink,
        ];
    
        $view = $this->viewPrefix . 'recruitments/_applicant_to_employee';

        return $this->render($view,$data);
    }

    /**
     * Save interview result for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $personHashId
     */
    public function saveInterviewResult($personHashId, $jobHashId)
    {
        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $applicantId = null;
        $employeeId = null;
        $applicationType = null;

        if ($applicant) {
            $applicantId = $applicant['id'];
            $applicationType = 'external';
        } else {
                $employee = $this->employeesModel->getEmployeeByPersonHashId($personHashId);      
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
            'type'              => 'interview',
            'result'            => $this->request->getPost('result'),
            'remarks'           => $this->request->getPost('remarkInput'),
            'date'              => $this->request->getPost('interview_date'),
            'expected_salary'   => $this->request->getPost('expected_salary'),
            'interviewer'       => $this->request->getPost('interviewerInput'),
            'hash_id'           => $this->generateUniqueHashId(),
            'created_at'        => date('Y-m-d H:i:s'),
        ];
        $this->recruitmentsModel->insert($data);
        return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Interview result saved successfully.');
    }

    /**
     * Save exam result for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $personHashId
     */
    public function saveExamResult($personHashId, $jobHashId)
    {
        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $applicantId = null;
        $employeeId = null;
        $applicationType = null;

        if ($applicant) {
            $applicantId = $applicant['id'];
            $applicationType = 'external';
        } else {
        $employee = $this->employeesModel->getEmployeeByPersonHashId($personHashId);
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

        $this->recruitmentsModel->insert($data);
        return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Exam result saved successfully.');
    }

    /**
     * Save technical exam result for an applicant.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $personHashId
     */
    public function saveTechnicalExamResult($personHashId, $jobHashId)
    {
        if (! $personHashId || ! $jobHashId) {
            return redirect()->to($this->adminLink)->with('error', 'Missing applicant or job identifier.');
        }

        // Fetch job by hash_id
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        // Try external applicant first
        $applicant = $this->applicantModel->getApplicantByPersonalHashID($personHashId);
        $employee = null;
        $applicantId = null;
        $employeeId = null;
        $applicationType = null;

        if ($applicant) {
            $applicantId = $applicant['id'];
            $applicationType = 'external';
        } else {

            $employee = $this->employeesModel->getEmployeeByPersonHashId($personHashId);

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

        $this->recruitmentsModel->insert($data);
        return redirect()->to(site_url('admin/hr/jobs/show/'. $jobHashId))->with('message', 'Technical exam result saved successfully.');
    }

    /**
     * Shortlist an applicant for a job.
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @param string $applicantHashId
     * @param string $jobHashId
     */
    public function shortlist($applicantHashId, $jobHashId)
    {
        // Fix: Use the model's table property
        $applicant = $this->applicantModel->getByHashId($applicantHashId);

        if (! $applicant) {
            return redirect()->to($this->adminLink)->with('error', 'Applicant not found.');
        }

        // Fix: Use the model's table property
        $job = $this->jobsModel->getByHashId($jobHashId);
        if (! $job) {
            return redirect()->to($this->adminLink)->with('error', 'Job not found.');
        }

        $application = $this->applicationsModel->getByApplicantAndJob($applicant['id'], $job->id);

        if (! $application) {
            return redirect()->to(site_url('admin/hr/jobs/show/' . $jobHashId))
                ->with('error', 'Application not found.');
        }

        $application->status = 'shortlisted';
        $this->applicationsModel->save($application);

        return redirect()->to(site_url('admin/hr/jobs/show/' . $jobHashId))
            ->with('message', lang('Recruitment.successfullShortListed'));
    }

    /**
     * Delete a recruitment.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $recruitmentId)
    {
        if (! auth()->user()->can('recruitments.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $recruitment = $this->recruitmentsModel->find($recruitmentId);

        if ($recruitment === null) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.recruitment')]));
        }

        if (! $this->recruitmentsModel->delete($recruitment->id)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.recruitment')]));
    }

    /**
     * Delete multiple recruitments.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('recruitments.delete')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.recruitments')]));
        }
        $ids = array_keys($ids);

        if (! $this->recruitmentsModel->delete($ids)) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.recruitments')]));
    }

    /**
     * Load HugeRTE scripts and initialization.
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Hr\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate a unique hash ID.
     * @return string
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);
        return $hashId;
    }
}