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
use App\Modules\Departments\Entities\Department;

//use CodeIgniter\Database\Exceptions\DataException;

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
        /** user code below */
        $this->pagesFilter = model($this->modelPrefix . 'DepartmentsFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/departments/');
    }

    public function list()
    {
        if (!auth()->user()->can('departments.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->pagesFilter->filter($this->request->getPost('filters'));

        $departmentModel = model($this->modelPrefix . 'DepartmentsModel');
        $departments = $departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();        

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            'headers' => [
                'title'         => lang('Departments.title'),
                'head_of_department'       => lang('Departments.headOfDepartment'),
                'number_of_employees'       => lang('Departments.numberOfStaff'),
                'budget'       => lang('Departments.budget'),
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

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
        $department       = new Department();
        //dd($department->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'department' => $department,
            'adminLink' => $this->adminLink,
           // 'departmentCategories' => $departmentsModel->departmentCategories,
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

        $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');

        $department = $departmentsModel->withDeleted()->find($departmentId);
        if ($department === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Departments.department')]));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'department'   => $department,
            'adminLink' => $this->adminLink,
            'departmentCategories' => $departmentsModel->departmentCategories,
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

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $department->$key = $value;
        // }
        $department->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $department->slug = $this->updateSlug($department->slug, $department->title, ($department->id ?? null));
        $department->excerpt = mb_substr(strip_tags($department->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($departmentsModel->validationRules, $department->validationRules('meta')));

        //$departmentsModel->checkRules();

        /** attempt validate */
        if (! $validation->run($department->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($department->hasChanged('title') || $department->hasChanged('slug') || $department->hasChanged('description') || $department->hasChanged('head_of_department') || $department->hasChanged('number_of_employees') || $department->hasChanged('budget') || $department->hasChanged('category')) {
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


    // deal with department slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $departmentsModel = model($this->modelPrefix . 'DepartmentsModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $departmentsModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? ($slug . $sep . $i) : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = array();
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    private function getTinyMCE()
    {

        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.tiny.cloud/1/' . config('Departments')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Departments\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/description',
        ]);
        $viewMeta->addRawScript($script);
    }
}
