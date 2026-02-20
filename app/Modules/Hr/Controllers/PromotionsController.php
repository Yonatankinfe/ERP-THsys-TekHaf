<?php

namespace App\Modules\Hr\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\JobsModel;
use App\Modules\Hr\Models\PromotionApplicationsModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\EmployeePositionsModel;
use Bonfire\Users\Models\UserModel;
use CodeIgniter\I18n\Time;
use App\Modules\Departments\Models\DepartmentsModel;
use Config\Services;

class PromotionsController extends AdminController
{
    protected $jobsModel;
    protected $promotionApplicationsModel;
    protected $employeesModel; 
    protected $employeePositionModel;
    protected $usersModel;
    protected $departmentModel;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Hr\Views\\';

    public function __construct()
    {
        $this->jobsModel = new JobsModel();
        $this->promotionApplicationsModel = new PromotionApplicationsModel();
        $this->employeesModel = new EmployeesModel();
        $this->employeePositionModel = new EmployeePositionsModel();
        $this->usersModel = new UserModel();
        $this->departmentModel = new DepartmentsModel();
    }

    public function index()
    {
        $category   = $this->request->getGet('category');
        $department = $this->request->getGet('department');
        $search     = $this->request->getGet('search');

        $jobsBuilder = $this->jobsModel->getInternalOpenJobsBuilder($category, $department, $search);

        $categories = $this->jobsModel->getInternalOpenJobCategories();

        $data = [
            'site_title'         => 'Internal Vacancies',
            'jobs'               => $jobsBuilder->findAll(),
            'categories'         => $categories,
            'departments'        => $this->departmentModel->findAll(),
            'selectedCategory'   => $category,
            'selectedDepartment' => $department,
            'searchQuery'        => $search,
        ];

        helper('text');
        return $this->render($this->viewPrefix . 'promotions/index', $data);
    }

    public function show($hashId)
    {
        if (! $hashId) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Job not found.');
        }

        $job = $this->jobsModel->getByHashId($hashId);

        if (! $job && function_exists('decode_id')) {
            $decodedId = decode_id($hashId);
            if ($decodedId) {
                $job = $this->jobsModel->find($decodedId);
                if ($job) {
                    $hashId = $job->hash_id;
                }
            }
        }

        if (! $job || $job->job_type !== 'internal') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Job not found or not an internal vacancy.');
        }

        $departmentName = 'N/A';
        if (! empty($job->department)) {
            $department = $this->departmentModel->find($job->department);
            $departmentName = $department->title ?? 'N/A';
        }

        $user = auth()->user();
        $canApply = false;
        $alreadyApplied = false;
        $employeeRecord = null;
        $employeeYears = null;
        $meetsYearRequirement = null;
        $employeePerformance = null;

        if ($user) {
            $canApply = $user->inGroup('employee_user');
            $employeeRecord = $this->employeesModel->findByUserId($user->id);

            if ($employeeRecord) {
                $employeeId = $employeeRecord->id;


                $employeeYears = $this->calculateYearsInPosition($employeeId);

                $alreadyApplied = $this->promotionApplicationsModel->findExistingApplication(
                    $job->id,
                    $employeeId,
                    $job->posted_date ?? null
                );

                if ($job->internal_years_at_position) {
                    $meetsYearRequirement = $employeeYears !== null
                        ? $employeeYears >= (float) $job->internal_years_at_position
                        : null;
                }
            } else {
                $canApply = false;
            }
        }

        $data = [
            'site_title'        => 'Internal Vacancy: ' . ($job->title ?? ''),
            'job'               => $job,
            'hashId'            => $hashId,
            'alreadyApplied'    => $alreadyApplied,
            'canApply'          => $canApply,
            'departmentName'    => $departmentName,
            'employeeYears'     => $employeeYears,
            'meetsYearRequirement' => $meetsYearRequirement,
            'yearRequirement'   => (float) ($job->internal_years_at_position ?? 0),
            'performanceRequirement' => (float) ($job->internal_performance_requirement ?? 0),
            'employeePerformance' => $employeePerformance,
        ];

        return $this->render($this->viewPrefix . 'promotions/show', $data);
    }

    public function applyModal($hashId)
    {
           if (! auth()->loggedIn()) {
        return $this->response->setStatusCode(403);
    }

        $job = $this->jobsModel->getByHashId($hashId);

        if (! $job && function_exists('decode_id')) {
            $decodedId = decode_id($hashId);
            if ($decodedId) {
                $job = $this->jobsModel->find($decodedId);
            }
        }

        if (! $job || $job->job_type !== 'internal') {
            return $this->response->setStatusCode(404);
        }

        $user = auth()->user();
        $employeeRecord = $user ? $this->employeesModel->findByUserId($user->id) : null;

        $existingApplication = null;
        if ($employeeRecord) {
            $existingApplication = $this->promotionApplicationsModel->findExistingApplication(
                $job->id,
                $employeeRecord->id,
                $job->posted_date ?? null
            );
        }

        return view($this->viewPrefix . 'promotions/_apply_modal', [
            'hashId' => $hashId,
            'errors' => session('errors') ?? [],
            'existingApplication' => $existingApplication,
        ]);

}

    public function apply($hashId)
    {
        

        if (! auth()->loggedIn() ) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'Only employees can apply for internal vacancies.');
        }

        $job = $this->jobsModel->getByHashId($hashId);

        if (! $job && function_exists('decode_id')) {
            $decodedId = decode_id($hashId);
            if ($decodedId) {
                $job = $this->jobsModel->find($decodedId);
            }
        }
        $jobId = $job->id ?? null;

        if (! $job || $job->job_type !== 'internal') {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'Job not found or not an internal vacancy.');
        }

        $user = auth()->user();
        $employeeRecord = $this->employeesModel->findByUserId($user->id);

        if (! $employeeRecord) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'Employee profile not found.');
        }

        $employeeId = $employeeRecord->id;

       
        $alreadyApplied = $this->promotionApplicationsModel->findExistingApplication(
            $jobId,
            $employeeId,
            $job->posted_date ?? null
        );

        $validation = Services::validation();
        $validation->setRules([
            'cover_letter' => 'required|min_length[50]|max_length[4000]',
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $coverLetter = trim($this->request->getPost('cover_letter'));
        $yearsInPosition = $this->calculateYearsInPosition($employeeId);

        if ($alreadyApplied) {
            $this->promotionApplicationsModel->save([
                'id'                => $alreadyApplied->id,
                'job_id'            => $jobId,
                'employee_id'       => $employeeId,
                'applied_at'        => Time::now()->toDateTimeString(),
                'performance'       => $alreadyApplied->performance ?? null,
                'years_in_position' => $yearsInPosition,
                'cover_letter'      => $coverLetter,
                'status'            => $alreadyApplied->status ?? 'pending',
            ]);

            return redirect()->to(url_to('promotions-show', $hashId))->with('success', 'Application updated successfully!');
        }

        $this->promotionApplicationsModel->insert([
            'job_id'            => $jobId,
            'employee_id'       => $employeeId,
            'applied_at'        => Time::now()->toDateTimeString(),
            'performance'       => null,
            'years_in_position' => $yearsInPosition,
            'cover_letter'      => $coverLetter,
            'status'            => 'pending',
        ]);

        return redirect()->to(url_to('promotions-show', $hashId))->with('success', 'Application submitted successfully!');
    }

    private function calculateYearsInPosition(int $employeeId): ?float
    {
        $latestPosition = $this->employeePositionModel->getLatestByEmployeeId($employeeId);

        if (! $latestPosition || empty($latestPosition->start_date)) {
            return null;
        }

        try {
            $startDate = Time::parse($latestPosition->start_date);
            $difference = $startDate->difference(Time::now());
            $years = $difference->getYears();
            $months = $difference->getMonths();

            return round($years + ($months / 12), 2);
        } catch (\Throwable $e) {
            return null;
        }
    }
}