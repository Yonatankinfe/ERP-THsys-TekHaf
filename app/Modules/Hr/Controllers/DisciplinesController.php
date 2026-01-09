<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Discipline;
use Bonfire\Core\AdminController;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;


use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();


// use CodeIgniter\Database\Exceptions\DataException;

class DisciplinesController extends AdminController
{
    protected $disciplinesFilter;
    protected $disciplinesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->disciplinesFilter = model($this->modelPrefix . 'DisciplinesFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/disciplines/');
    }

   public function list()
    {
        $userModel = new UserModel();
        $disciplineModel = model($this->modelPrefix . 'DisciplinesModel');


        if (! auth()->user()->can('disciplines.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                                    ->join('employees', 'employees.user_id = users.id', 'inner')
                                    ->where('users.deleted_at', null)
                                    ->where('employees.deleted_at', null)
                                    ->findAll();

        // Counts for stats
        $pendingCases = $disciplineModel->where('status', 'pending')->countAllResults();

        $currentMonthStart = date('Y-m-01 00:00:00');
        $currentMonthEnd = date('Y-m-t 23:59:59');
        $thisMonthCases = $disciplineModel->where('created_at >=', $currentMonthStart)
                                         ->where('created_at <=', $currentMonthEnd)
                                         ->countAllResults();

        // Assuming $this->disciplinesFilter is set up to select necessary fields: id, hash_id, employee_id, status, policy_violated, created_at
        $this->disciplinesFilter->filter($this->request->getGet('filters'));

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'disciplines/_table'
            : $this->viewPrefix . 'disciplines/list';

        return $this->render($view, [
            'disciplines'         => $this->disciplinesFilter->findAll(),
            'employeesAll'   => $employeesAll,
            'pendingCases' => $pendingCases,
            'thisMonthCases' => $thisMonthCases,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Display the "new discipline" form.
     */
public function create()
{
    if (! auth()->user()->can('disciplines.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
    $discipline       = $disciplinesModel;

    $userModel      = model(UserModel::class);
    $employeesAll   = $userModel
        ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone, employees.telephone_number')
        ->join('employees', 'employees.user_id = users.id', 'inner')
        ->where('users.deleted_at', null)
        ->where('employees.employment_status','active')
        ->where('employees.deleted_at', null)
        ->orderBy("users.first_name", "ASC")
        ->limit(15)
        ->findAll();

    $this->getHugeRTE();
    helper('form');

    return $this->render($this->viewPrefix . 'disciplines/form', [
        'discipline'    => $discipline,
        'employeesAll'  => $employeesAll,   // <-- now includes employee_id
        'adminLink'     => $this->adminLink,
    ]);
}
    public function search(): ResponseInterface
    {
        $userModel      = model(UserModel::class);
        $searchQuery    = trim($this->request->getPost('employee_search') ?? '');

        $builder = $userModel
            ->select('users.id, users.first_name, users.last_name, employees.employee_code')
            ->join('employees', 'employees.user_id = users.id', 'inner')   // only real employees
            ->where('users.deleted_at', null)      // active users
            ->where('employees.deleted_at', null); // active employee record

        if ($searchQuery !== '') {
            $builder->groupStart()
                    ->like('users.first_name',  $searchQuery, 'both', true)
                    ->orLike('users.last_name', $searchQuery, 'both', true)
                    ->orLike('employees.employee_code', $searchQuery, 'both', true)
                    ->groupEnd();
        }

        $employees = $builder->limit(50)->findAll();

        // ---------- Render the list ----------
        $html = '';
        if (empty($employees)) {
            $html .= '<li class="dropdown-item text-center text-muted py-2">No employees found</li>';
        } else {
            foreach ($employees as $e) {
                $fullName = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $code     = $e->employee_code ?? 'N/A';

                $html .= <<<LI
                <li>
                    <a class="dropdown-item select-employee" href="#"
                    data-value="{$e->id}" data-text="{$fullName}">
                        <div class="fw-bold">{$fullName}</div>
                        <small class="text-muted d-block">{$code}</small>
                    </a>
                </li>
                LI;
            }
        }

        return $this->response
                    ->setHeader('Content-Type', 'text/html')
                    ->setBody($html);
    }
    public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $discipline = $disciplinesModel->where('hash_id', $hash_id)->first();

        if (! $discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Disciplines.disciplineNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/_approval', [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $discipline = $disciplinesModel->where('hash_id', $hash_id)->first();

        if (! $discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Disciplines.disciplineNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/_back_to_draft', [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $discipline = $disciplinesModel->where('hash_id', $hash_id)->first();

        if (! $discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Disciplines.disciplineNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/_reject', [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ]);
    }

     public function showForm($hash_id){

        $userModel = new UserModel;

        if (! auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                            ->join('employees', 'employees.user_id = users.id', 'inner')
                            ->where('users.deleted_at', null)
                            ->where('employees.deleted_at', null)
                            ->findAll();
        $discipline = $disciplinesModel->where('hash_id', $hash_id)->first();

        if (! $discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Disciplines.disciplineNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/_show', [
            'discipline' => $discipline,
            'employeesAll' => $employeesAll,
            'adminLink' => $this->adminLink,
        ]);
     }

        public function requestForm($hash_id)
    {
        if (! auth()->user()->can('disciplines.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $discipline = $disciplinesModel->where('hash_id', $hash_id)->first();

        if (! $discipline) {
            return redirect()->to($this->adminLink)->with('error', lang('Disciplines.disciplineNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/_request_approval', [
            'discipline' => $discipline,
            'adminLink' => $this->adminLink,
        ]);
    }
   /**
     * Display the Edit form for a single discipline.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        $userModel = new UserModel;

        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'disciplinesModel');

        $discipline = $disciplinesModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'pending','ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($discipline->approval_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }
        if ($discipline === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('disciplines.discipline')]));
        }

        $employeesAll   = $userModel
            ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code')
            ->join('employees', 'employees.user_id = users.id', 'inner')
            ->where('users.deleted_at', null)
            ->where('employees.deleted_at', null)
            //->limit(50)
            ->findAll();

        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'disciplines/form', [
            'discipline'           => $discipline,
            'employeesAll' => $employeesAll,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a discipline.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $disciplineId = $this->request->getPost('id');
        // need this link to use in ->to instead of ->back
        // (because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($disciplineId ?: 'new');

        if (! auth()->user()->can('disciplines.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'disciplinesModel');

        $discipline = $disciplineId !== null
            ? $disciplinesModel->find($disciplineId)
            : new discipline();

        /**
         * if there is a discipline id (so we run an update operation)
         * but such discipline is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($discipline === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('disciplines.discipline')]));
        }

        /** set the post values to the object */
        
        $discipline->fill($this->request->getPost());
        /** storing the id to store the updated by value  */
        $userId = auth()->user()->id ?? null;

        if (empty($discipline->hash_id)) {
        
            $discipline->created_by = $userId;

        // If you want to store the user ID instead, use this:
            $discipline->hash_id = $this->generateUniqueHashId();
    }else{
        // set updated_by for existing record
        $discipline->updated_by = $userId;
    }
    

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($disciplinesModel->validationRules, $discipline->validationRules('meta')));

        // $disciplinesModel->checkRules();

        /** attempt validate */
        if (! $validation->run($discipline->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($discipline->hasChanged('employee_id')||
            $discipline->hasChanged('offence_type')||
            $discipline->hasChanged('date_of_incident')||
            $discipline->hasChanged('date_reported')||
            $discipline->hasChanged('offence_type')||
            $discipline->hasChanged('description_hidden')||
            $discipline->hasChanged('status')||
            $discipline->hasChanged('policy_violated')||
            $discipline->hasChanged('findings_summary')||
            $discipline->hasChanged('action_details')||
            $discipline->hasChanged('severity')) {
            $disciplinesModel->save($discipline);
        }

        if (! isset($discipline->id) || ! is_numeric(($discipline->id))) {
            $discipline->id = $disciplinesModel->getInsertID();
        }

        $discipline->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink .'edit/'.  $discipline->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('disciplines.discipline')]));
    }
   
    public function show($hashId){
            if (!$hashId) {
                return redirect()->to($this->adminLink .'/')->with('error', 'Missing discipline identifier.');
            }

            $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
            $discipline = $disciplinesModel->where('hash_id', $hashId)->first();
    
            if (!$discipline) {
                log_message('error', "No discipline founded: '{$hashId}'");
            }
            
            return $this->render($this->viewPrefix . 'disciplines/show', [
                'discipline'           => $discipline,
                'adminLink'      => $this->adminLink,
                
            ]);
    }


    public function approve($hashId)
            {
            $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
            $discipline = $disciplinesModel->where('hash_id', $hashId)->first();

            if (!$discipline) {
                 return redirect()->back()->with('error', 'Discipline not found.');
            }

                $comment = $this->request->getPost('comment');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
                
            
                $discipline->approval_status = 'approved'; 
                $discipline->approval_comment = $comment;
                $discipline->approved_by = auth()->user()->id;
                $discipline->approved_at = $now;
                $disciplinesModel->save($discipline);

                return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Disciplines.successfullApproved', [$discipline->title]));
            }


            public function rejected($hashId)
            {


            $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
            $discipline = $disciplinesModel->where('hash_id', $hashId)->first();

            if (!$discipline) {
                 return redirect()->back()->with('error', 'Discipline not found.');
            }

                $comment = $this->request->getPost('comment_rejection');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
                $discipline->approval_status = 'rejected'; 
                $discipline->rejected_comment = $comment;
                $discipline->rejected_by = auth()->user()->id;
                $discipline->rejected_at = $now;
                $disciplinesModel->save($discipline);

                return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Disciplines.successfullRejected', [$discipline->title]));
            }


             public function backToDraft($hashId)
            {


            $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
            $discipline = $disciplinesModel->where('hash_id', $hashId)->first();

            if (!$discipline) {
                 return redirect()->back()->with('error', 'Discipline not found.');
            }

                $comment = $this->request->getPost('comment_back-to-draft');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
            
                $discipline->approval_status = 'draft';
                $discipline->revert_comment = $comment;
                $discipline->revert_by = auth()->user()->id;
                $discipline->revert_at = $now;
                
                
                $disciplinesModel->save($discipline);

                return redirect()->to($this->adminLink)->with('message', lang('Disciplines.successfullConvertedToDraft', [$discipline->title]));
            }


    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $disciplineId)
    {
        if (! auth()->user()->can('disciplines.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        /** @var User|null $user */
        $discipline = $disciplinesModel->find($disciplineId);

        if ($discipline === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Disciplines.discipline')]));
        }

        if (! $disciplinesModel->delete($discipline->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Disciplines.discipline')]));
    }

    /**
     * Deletes multiple disciplines from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('disciplines.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Disciplines.disciplines')]));
        }
        $ids = array_keys($ids);

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');

        if (! $disciplinesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Disciplines.disciplines')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $validation = Services::validation();
        $validation->setRules($disciplinesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Hr\Views\disciplines\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }
    public function requestApproval($hashId)
    {

        $disciplinesModel = model($this->modelPrefix . 'DisciplinesModel');
        $discipline = $disciplinesModel->where('hash_id', $hashId)->first();

        if (!$discipline) {
            return redirect()->back()->with('error', 'Discipline not found.');
        }

        $discipline->approval_status = 'pending'; // or whatever status you use
        $disciplinesModel->save($discipline);

        return redirect()->to($this->adminLink . 'show/' . $discipline->hash_id)->with('message', lang('Disciplines.successfullRequested', [$discipline->title]));
    }





    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $disciplineModel = new DisciplineModel();
        // while ($disciplineModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}
