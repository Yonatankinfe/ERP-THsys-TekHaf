<?php

namespace App\Modules\Branches\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Branches\Entities\Branch;
use Bonfire\Core\AdminController;
use App\Modules\Employees\Models\EmployeesModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;


use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();


// use CodeIgniter\Database\Exceptions\DataException;

class BranchesController extends AdminController
{
    protected $branchesFilter;
    protected $branchesModel;
    protected $adminLink;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Branches\Views\\';
    protected $modelPrefix = 'App\Modules\Branches\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->branchesFilter = model($this->modelPrefix . 'BranchesFilter');
        $this->adminLink   = site_url(ADMIN_AREA . '/branches/');
    }

    public function list()
    {
        if (! auth()->user()->can('branches.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->branchesFilter->filter($this->request->getGet('filters'));
        $userModel = new UserModel();

        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                            ->join('employees', 'employees.user_id = users.id', 'inner')
                            ->where('users.deleted_at', null)
                            ->where('employees.deleted_at', null)
                            ->findAll();

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'headers' => [
                'id'         => lang('Branches.id'),
                'title'      => lang('Branches.title'),
                'excerpt'    => lang('Branches.excerpt'),
                'category'   => lang('Branches.category'),
                'updated_at' => lang('Branches.updated'),
            ],
            'showSelectAll' => true,
            'employeesAll'   => $employeesAll,
            'branches'         => $this->branchesFilter->findAll(),//$this->branchesFilter->paginate(setting('Site.perbranch')),
            'pager'         => $this->branchesFilter->pager,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Display the "new branch" form.
     */
    public function create()
    {
        if (! auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        $branch       = new Branch();
        // dd($branch->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));
        $this->getHugeRTE();

        $userModel = new UserModel();
        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                    ->join('employees', 'employees.user_id = users.id', 'inner')
                    ->where('users.deleted_at', null)
                    ->where('employees.deleted_at', null)
                    ->findAll();


        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'branch'           => $branch,
            'employeesAll'   => $employeesAll,
            'adminLink'      => $this->adminLink,
            
        ]);
    }
 public function approvalForm($hash_id)
    {
        if (! auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        $branch = $branchesModel->where('hash_id', $hash_id)->first();

        if (! $branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_approval', [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ]);
    }
    

     public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        $branch = $branchesModel->where('hash_id', $hash_id)->first();

        if (! $branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_back_to_draft', [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ]);
    }
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('branches.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        $branch = $branchesModel->where('hash_id', $hash_id)->first();

        if (! $branch) {
            return redirect()->to($this->adminLink)->with('error', lang('Branches.branchNotFound'));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_reject', [
            'branch' => $branch,
            'adminLink' => $this->adminLink,
        ]);
    }
   /**
     * Display the Edit form for a single branch.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'branchesModel');

        $branch = $branchesModel->where('hash_id', $hashId)->first();

        $restrictedStatuses = ['approved', 'rejected', 'ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($branch->approval_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        if ($branch === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('branches.branch')]));
        }
        $userModel = new UserModel();
        $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                                ->join('employees', 'employees.user_id = users.id', 'inner')
                                ->where('users.deleted_at', null)
                                ->where('employees.deleted_at', null)
                                ->findAll();

        $this->getHugeRTE();

        helper('form');

        return $this->render($this->viewPrefix . 'form', [
            'branch'           => $branch,
            'employeesAll'     => $employeesAll,
            'adminLink'      => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a branch.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $branchId = $this->request->getPost('id');
        // need this link to use in ->to instead of ->back
        // (because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($branchId ?: 'new');

        if (! auth()->user()->can('branches.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'branchesModel');

        $branch = $branchId !== null
            ? $branchesModel->find($branchId)
            : new branch();

        /**
         * if there is a branch id (so we run an update operation)
         * but such branch is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($branch === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('branches.branch')]));
        }

        /** set the post values to the object */
        
        $branch->fill($this->request->getPost());
        /** storing the id to store the updated by value  */
        $userId = auth()->user()->id ?? null;

        if (empty($branch->hash_id)) {
        
            $branch->created_by = $userId;

        // If you want to store the user ID instead, use this:
            $branch->hash_id = $this->generateUniqueHashId();
    }else{
        // set updated_by for existing record
        $branch->updated_by = $userId;
    }
    

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($branchesModel->validationRules, $branch->validationRules('meta')));

        // $branchesModel->checkRules();

        /** attempt validate */
        if (! $validation->run($branch->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($branch->hasChanged('branch_name')||
            $branch->hasChanged('employee_id')||
            $branch->hasChanged('description')||
            $branch->hasChanged('status')||
            $branch->hasChanged('country')||
            $branch->hasChanged('phone_number')||
            $branch->hasChanged('email')||
            $branch->hasChanged('address')||
            $branch->hasChanged('city')||
            $branch->hasChanged('postal_code')||
            $branch->hasChanged('opening_date')
        ) {
            $branchesModel->save($branch);
        }

        if (! isset($branch->id) || ! is_numeric(($branch->id))) {
            $branch->id = $branchesModel->getInsertID();
        }

        $branch->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink .'edit/'.  $branch->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('branches.branch')]));
    }
   
    public function show($hashId){
            if (!$hashId) {
                return redirect()->to($this->adminLink .'/')->with('error', 'Missing branch identifier.');
            }

            $branchesModel = model($this->modelPrefix . 'BranchesModel');
            $branch = $branchesModel->where('hash_id', $hashId)->first();
            $userModel = new UserModel();
    
            if (!$branch) {
                log_message('error', "No branch founded: '{$hashId}'");
            }

            $employeesAll = $userModel->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.cell_phone')
                            ->join('employees', 'employees.user_id = users.id', 'inner')
                            ->where('users.deleted_at', null)
                            ->where('employees.deleted_at', null)
                            ->findAll();
            
            return $this->render($this->viewPrefix . 'show', [
                'branch'           => $branch,
                'employeesAll'     => $employeesAll,
                'adminLink'      => $this->adminLink,
                
            ]);
    }


    public function approve($hashId)
            {
            $branchesModel = model($this->modelPrefix . 'BranchesModel');
            $branch = $branchesModel->where('hash_id', $hashId)->first();

            if (!$branch) {
                 return redirect()->back()->with('error', 'Branch not found.');
            }

                $comment = $this->request->getPost('comment');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
                
            
                $branch->approval_status = 'approved'; 
                $branch->approval_comment = $comment;
                $branch->approved_by = auth()->user()->id;
                $branch->approved_at = $now;
                $branchesModel->save($branch);

                return redirect()->to($this->adminLink . 'show/' . $branch->hash_id)->with('message', lang('Branches.successfullApproved', [$branch->title]));
            }


            public function rejected($hashId)
            {


            $branchesModel = model($this->modelPrefix . 'BranchesModel');
            $branch = $branchesModel->where('hash_id', $hashId)->first();

            if (!$branch) {
                 return redirect()->back()->with('error', 'Branch not found.');
            }

                $comment = $this->request->getPost('comment_rejection');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
                $branch->approval_status = 'rejected'; 
                $branch->rejected_comment = $comment;
                $branch->rejected_by = auth()->user()->id;
                $branch->rejected_at = $now;
                $branchesModel->save($branch);

                return redirect()->to($this->adminLink . 'show/' . $branch->hash_id)->with('message', lang('Branches.successfullRejected', [$branch->title]));
            }


             public function backToDraft($hashId)
            {


            $branchesModel = model($this->modelPrefix . 'BranchesModel');
            $branch = $branchesModel->where('hash_id', $hashId)->first();

            if (!$branch) {
                 return redirect()->back()->with('error', 'Branch not found.');
            }

                $comment = $this->request->getPost('comment_back-to-draft');
                $now = date('Y-m-d');// if the time is needed add this H:i:s
            
            
                $branch->approval_status = 'draft';
                $branch->revert_comment = $comment;
                $branch->revert_by = auth()->user()->id;
                $branch->revert_at = $now;
                
                
                $branchesModel->save($branch);

                return redirect()->to($this->adminLink)->with('message', lang('Branches.successfullConvertedToDraft', [$branch->title]));
            }


    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $branchId)
    {
        if (! auth()->user()->can('branches.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        /** @var User|null $user */
        $branch = $branchesModel->find($branchId);

        if ($branch === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Branches.branch')]));
        }

        if (! $branchesModel->delete($branch->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Branches.branch')]));
    }

    /**
     * Deletes multiple branches from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('branches.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Branches.branches')]));
        }
        $ids = array_keys($ids);

        $branchesModel = model($this->modelPrefix . 'BranchesModel');

        if (! $branchesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Branches.branches')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $branchesModel = model($this->modelPrefix . 'BranchesModel');
        $validation = Services::validation();
        $validation->setRules($branchesModel->getValidationRules(['only' => [$fieldName, 'id']]));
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
        $script = view('\App\Modules\Branches\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }
    public function requestApproval($hashId)



        {
    
            $branchesModel = model($this->modelPrefix . 'BranchesModel');
            $branch = $branchesModel->where('hash_id', $hashId)->first();

            if (!$branch) {
               return redirect()->back()->with('error', 'Branch not found.');
            }

            $branch->approval_status = 'pending'; // or whatever status you use
            $branchesModel->save($branch);

            return $this->response->setJSON(['status' => 'success']);
        }





    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $branchModel = new BranchModel();
        // while ($branchModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }
}
