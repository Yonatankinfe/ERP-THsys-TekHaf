<?php

namespace App\Modules\StatusTracker\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\StatusTracker\Entities\StatusTracker;

//use CodeIgniter\Database\Exceptions\DataException;

class StatusTrackerController extends AdminController
{
    protected $statusTrackerFilter;
    protected $statusTrackerModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\StatusTracker\Views\\';
    protected $modelPrefix = 'App\Modules\StatusTracker\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->statusTrackerFilter = model($this->modelPrefix . 'StatusTrackerFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/status-tracker/');
    }

    public function list()
    {
        if (!auth()->user()->can('statustracker.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
         $statusTrackerModel = model(
            $this->modelPrefix . 'StatusTrackerModel',
        );

        $statustracker = $statusTrackerModel->findAll();

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            
            'statustracker' => $statustracker,
            
        ]);
    }


    /**
     * Display the "new page" form.
     */
    public function create()
    {
        if (!auth()->user()->can('statustracker.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');
        $statustracker       = new StatusTracker();
        //dd($page->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

       // $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'statusTracker' => $statustracker,
            'adminLink' => $this->adminLink,
            
        ]);
    }

    /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $pageId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');

        $statustracker = $statusTrackerModel->withDeleted()->find($pageId);
        if ($statustracker === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('StatusTracker.page')]));
        }

       // $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'statusTracker'   => $statustracker,
            'adminLink' => $this->adminLink,
            
        ]);
    }

    /**
     * Creates new or saves an edited a page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $statusTrackerId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($statusTrackerId ?: 'new');

        if (!auth()->user()->can('statustracker.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');

        $statusTracker = $statusTrackerId !== null
            ? $statusTrackerModel->find($statusTrackerId)
            : new StatusTracker();

        /**
         * if there is a page id (so we run an update operation)
         * but such page is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($statusTracker === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('StatusTracker.page')]));
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $page->$key = $value;
        // }
        $statusTracker->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $statusTracker->slug = $this->updateSlug($statusTracker->slug, $statusTracker->title, ($statusTracker->id ?? null));
        $statusTracker->excerpt = mb_substr(strip_tags($statusTracker->content), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($statusTrackerModel->validationRules, $statusTracker->validationRules('meta')));

        //$statusTrackerModel->checkRules();

        /** attempt validate */
        if (! $validation->run($statusTracker->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($statusTracker->hasChanged('title') || $statusTracker->hasChanged('slug') || $statusTracker->hasChanged('content') || $statusTracker->hasChanged('category')) {
            $statusTrackerModel->save($statusTracker);
        }

        if (!isset($statusTracker->id) || !is_numeric(($statusTracker->id))) {
            $statusTracker->id = $statusTrackerModel->getInsertID();
        }

        $statusTracker->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $statusTracker->id)->with('message', lang('Bonfire.resourceSaved', [lang('StatusTracker.page')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $pageId)
    {
        if (!auth()->user()->can('statustracker.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');
        /** @var User|null $user */
        $page = $statusTrackerModel->find($pageId);

        if ($page === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('StatusTracker.page')]));
        }

        if (!$statusTrackerModel->delete($page->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('StatusTracker.page')]));
    }


    /**
     * Deletes multiple statustracker from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('statustracker.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('StatusTracker.pages')]));
        }
        $ids = array_keys($ids);

        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');

        if (!$statusTrackerModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('StatusTracker.pages')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');
        $validation = \Config\Services::validation();
        $validation->setRules($statusTrackerModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with page slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $statusTrackerModel = model($this->modelPrefix . 'StatusTrackerModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $statusTrackerModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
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
            'src' => 'https://cdn.tiny.cloud/1/' . config('StatusTracker')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\StatusTracker\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }
}
