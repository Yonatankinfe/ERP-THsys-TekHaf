<?php

namespace App\Modules\Departments\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;

use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Departments\Entities\Department;

class DepartmentsController extends AdminController
{
    protected $departmentsFilter;
    protected $departmentsModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Departments\Views\\';
    protected $modelPrefix = 'App\Modules\Departments\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        
        // $this->pagesFilter = model($this->modelPrefix . 'DepartmentsFilter');
        $this->departmentsModel = new DepartmentsModel();
        $this->adminLink = site_url(ADMIN_AREA . '/settings/departments/');
    }

    /**
     * Display the "new department" form.
     */  

    public function list()
    {
        if (!auth()->user()->can('departments.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departments = $this->departmentsModel->getSortedDepartments();

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            'headers' => [
                'title'         => lang('Departments.title'),
                'updated_at'    => lang('Departments.updated'),
            ],            
            'departments'         => $departments,
            
        ]);
    }


    /**
     * Display the "new department" form.
     */
    public function create()
    {
        if (!auth()->user()->can('departments.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $department       = new Department();

        
        return $this->render($this->viewPrefix . 'form', [
            'department' => $department,
            'adminLink' => $this->adminLink,
           
        ]);
    }

    /**
     * Display the Edit form for a single department.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $departmentId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $department = $this->departmentsModel->withDeleted()->find($departmentId);
        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'department'   => $department,
            'adminLink' => $this->adminLink,
            
        ]);
    }

    /**
     * Creates new or saves an edited a department.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $departmentId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($departmentId ?: 'new');

        if (!auth()->user()->can('departments.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');

        $department = $departmentId !== null
            ? $departmentsModel->find($departmentId)
            : new Department();

        /**
         * if there is a department id (so we run an update operation)
         * but such department is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($department === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        $department->fill($this->request->getPost());

        if (empty($department->hash_id)) {
            $department->hash_id = $this->departmentsModel->generateUniqueHashId();
        }       


        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($departmentsModel->validationRules, $department->validationRules('meta')));

        /** attempt validate */
        if (! $validation->run($department->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($department->hasChanged('title') || $department->hasChanged('description')) {
            $departmentsModel->save($department);
        }

        if (!isset($department->id) || !is_numeric(($department->id))) {
            $department->id = $departmentsModel->getInsertID();
        }

        $department->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $department->id)->with('message', lang('Bonfire.resourceSaved', [lang('Departments.department')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $departmentId)
    {
        if (!auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        /** @var User|null $user */
        $department = $departmentsModel->find($departmentId);

        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        if (!$departmentsModel->delete($department->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Departments.department')]));
    }


    /**
     * Deletes multiple departments from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('departments.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Departments.departments')]));
        }
        $ids = array_keys($ids);

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');

        if (!$departmentsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Departments.departments')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $validation = \Config\Services::validation();
        $validation->setRules($departmentsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }



    private function flattenArray($array, $key)
    {
        $result = array();
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }


}
