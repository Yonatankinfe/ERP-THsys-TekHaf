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
use Config\Database;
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

        $jobsBuilder = $this->jobsModel
            ->where('job_type', 'internal')
            ->where('status', 'open')
            ->where('deleted_at', null);

        if ($category) {
            $jobsBuilder = $jobsBuilder->where('category', $category);
        }
        if ($department) {
            $jobsBuilder = $jobsBuilder->where('department', $department);
        }
        if ($search) {
            $jobsBuilder = $jobsBuilder->groupStart()
                ->like('title', $search)
                ->orLike('job_summary', $search)
                ->groupEnd();
        }

        $db = Database::connect();
        $categories = $db->table('jobs')
                         ->select('category AS title')
                         ->distinct()
                         ->where('job_type', 'internal')
                         ->where('status', 'open')
                         ->where('deleted_at', null)
                         ->get()
                         ->getResult();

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
        return $this->render('App\Modules\Hr\Views\promotions\index', $data);
    }

    public function show($hashId)
    {
        if (! $hashId) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Job not found.');
        }

        $job = $this->jobsModel->where('hash_id', $hashId)->first();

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
            $employeeRecord = $this->employeesModel->where('user_id', $user->id)->first();

            if ($employeeRecord) {
                $employeeId = $employeeRecord->id;

                log_message(
                    'debug',
                    'Promotions apply: job_hash_id={hashId}, job_id={jobId}, posted_date={postedDate}, employee_id={employeeId}, user_id={userId}',
                    [
                        'hashId'     => $hashId,
                        'jobId'      => $job->id,
                        'postedDate' => (string) ($job->posted_date ?? ''),
                        'employeeId' => $employeeId,
                        'userId'     => $user->id,
                    ]
                );

                $employeeYears = $this->calculateYearsInPosition($employeeId);

                $alreadyAppliedQuery = $this->promotionApplicationsModel
                    ->where('job_id', $job->id)
                    ->where('employee_id', $employeeId);

                if (! empty($job->posted_date)) {
                    $alreadyAppliedQuery->where('applied_at >=', $job->posted_date);
                }

                $alreadyApplied = $alreadyAppliedQuery->first();

                log_message(
                    'debug',
                    'Promotions apply: alreadyApplied={alreadyApplied} for job_id={jobId}, employee_id={employeeId}',
                    [
                        'alreadyApplied' => $alreadyApplied ? 'yes' : 'no',
                        'jobId'          => $job->id,
                        'employeeId'     => $employeeId,
                    ]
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

        return $this->render('App\Modules\Hr\Views\promotions\show', $data);
    }

    public function applyModal($hashId)
    {
           if (! auth()->loggedIn()) {
        return $this->response->setStatusCode(403);
    }

        $job = $this->jobsModel->where('hash_id', $hashId)->first();

        if (! $job && function_exists('decode_id')) {
            $decodedId = decode_id($hashId);
            if ($decodedId) {
                $job = $this->jobsModel->find($decodedId);
            }
        }

        if (! $job || $job->job_type !== 'internal') {
            return $this->response->setStatusCode(404);
        }

      
    return view('App\Modules\Hr\Views\promotions\_apply_modal', [
        'hashId' => $hashId,
        'errors' => session('errors') ?? [],
    ]);

}

    public function apply($hashId)
    {
        

        if (! auth()->loggedIn() ) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'Only employees can apply for internal vacancies.');
        }

        $job = $this->jobsModel->where('hash_id', $hashId)->first();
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
        $employeeRecord = $this->employeesModel->where('user_id', $user->id)->first();

        if (! $employeeRecord) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'Employee profile not found.');
        }

        $employeeId = $employeeRecord->id;

       
        $alreadyAppliedQuery = $this->promotionApplicationsModel
            ->where('job_id', $jobId)
            ->where('employee_id', $employeeId);

        if (! empty($job->posted_date)) {
            $alreadyAppliedQuery->where('applied_at >=', $job->posted_date);
        }

        $alreadyApplied = $alreadyAppliedQuery->first();

        if ($alreadyApplied) {
            return redirect()->to(url_to('promotions-show', $hashId))
                ->with('error', 'You have already applied for this promotion.');
        }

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

        $this->promotionApplicationsModel->insert([
            'job_id'            => $jobId,
            'employee_id'       => $employeeId,
            'applied_at'        => Time::now()->toDateTimeString(),
            'performance'       => null,
            'years_in_position' => $yearsInPosition,
            'cover_letter'      => $coverLetter,
            'status'            => 'pending',
        ]);

        $insertId = $this->promotionApplicationsModel->getInsertID();
        log_message(
            'debug',
            'Promotions apply: inserted promotion_application id={id} for job_id={jobId}, employee_id={employeeId}, years_in_position={years}, applied_at>={postedDate}',
            [
                'id'        => $insertId,
                'jobId'     => $jobId,
                'employeeId'=> $employeeId,
                'years'     => $yearsInPosition,
                'postedDate'=> (string) ($job->posted_date ?? ''),
            ]
        );

        return redirect()->to(url_to('promotions-show', $hashId))->with('success', 'Application submitted successfully!');
    }

    private function calculateYearsInPosition(int $employeeId): ?float
    {
        $latestPosition = $this->employeePositionModel
            ->where('employee_id', $employeeId)
            ->orderBy('start_date', 'DESC')
            ->first();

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