<?php

namespace App\Modules\Qpmitems\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Qpmitems\Entities\Qpmitem;

//use CodeIgniter\Database\Exceptions\DataException;

class QpmitemsController extends AdminController
{
    protected $qpmitemsFilter;
    protected $qpmitemsModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Qpmitems\Views\\';
    protected $modelPrefix = 'App\Modules\Qpmitems\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->pagesFilter = model($this->modelPrefix . 'qpmitemsFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/qpmitems/');
    }

    public function list()
    {
        if (!auth()->user()->can('qpmitems.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->pagesFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            'headers' => [
                'id'            => lang('Qpmitems.id'),
                'title'         => lang('Qpmitems.title'),
                'target_value'       => lang('Qpmitems.targetValue'),
                'measurement_unit'       => lang('Qpmitems.measurementUnit'),
                'measurement_frequency'       => lang('Qpmitems.measurementFrequency'),
                'updated_at'    => lang('Qpmitems.updated'),
            ],
            'showSelectAll' => true,
            'qpmitems'         => $this->pagesFilter->paginate(setting('Site.perPage')),
            'pager'         => $this->pagesFilter->pager,
        ]);
    }


    /**
     * Display the "new qpmitem" form.
     */
    public function create()
    {
        if (!auth()->user()->can('qpmitems.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');
        $qpmitem       = new Qpmitem();
        //dd($qpmitem->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'qpmitem' => $qpmitem,
            'adminLink' => $this->adminLink,
           // 'qpmitemCategories' => $qpmitemsModel->qpmitemCategories,
        ]);
    }

    /**
     * Display the Edit form for a single qpmitem.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $qpmitemId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');

        $qpmitem = $qpmitemsModel->withDeleted()->find($qpmitemId);
        if ($qpmitem === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Qpmitems.qpmitem')]));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'qpmitem'   => $qpmitem,
            'adminLink' => $this->adminLink,
            'qpmitemCategories' => $qpmitemsModel->qpmitemCategories,
        ]);
    }

    /**
     * Creates new or saves an edited a qpmitem.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $qpmitemId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($qpmitemId ?: 'new');

        if (!auth()->user()->can('qpmitems.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');

        $qpmitem = $qpmitemId !== null
            ? $qpmitemsModel->find($qpmitemId)
            : new Qpmitem();

        /**
         * if there is a qpmitem id (so we run an update operation)
         * but such qpmitem is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($qpmitem === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Qpmitems.qpmitem')]));
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $qpmitem->$key = $value;
        // }
        $qpmitem->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $qpmitem->slug = $this->updateSlug($qpmitem->slug, $qpmitem->title, ($qpmitem->id ?? null));
        $qpmitem->excerpt = mb_substr(strip_tags($qpmitem->description), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($qpmitemsModel->validationRules, $qpmitem->validationRules('meta')));

        //$qpmitemsModel->checkRules();

        /** attempt validate */
        if (! $validation->run($qpmitem->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($qpmitem->hasChanged('title') || $qpmitem->hasChanged('slug') || $qpmitem->hasChanged('description') || $qpmitem->hasChanged('target_value') || $qpmitem->hasChanged('measurement_unit') || $qpmitem->hasChanged('measurement_frequency') || $qpmitem->hasChanged('is_active')) {
            $qpmitemsModel->save($qpmitem);
        }

        if (!isset($qpmitem->id) || !is_numeric(($qpmitem->id))) {
            $qpmitem->id = $qpmitemsModel->getInsertID();
        }

        $qpmitem->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $qpmitem->id)->with('message', lang('Bonfire.resourceSaved', [lang('Qpmitems.qpmitem')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $qpmitemId)
    {
        if (!auth()->user()->can('qpmitems.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');
        /** @var User|null $user */
        $qpmitem = $qpmitemsModel->find($qpmitemId);

        if ($qpmitem === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Qpmitems.qpmitem')]));
        }

        if (!$qpmitemsModel->delete($qpmitem->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Qpmitems.qpmitem')]));
    }


    /**
     * Deletes multiple qpmitems from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('qpmitems.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Qpmitems.qpmitems')]));
        }
        $ids = array_keys($ids);

        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');

        if (!$qpmitemsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Qpmitems.qpmitems')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');
        $validation = \Config\Services::validation();
        $validation->setRules($qpmitemsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with qpmitem slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $qpmitemsModel = model($this->modelPrefix . 'QpmitemsModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $qpmitemsModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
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
            'src' => 'https://cdn.tiny.cloud/1/' . config('Qpmitems')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Qpmitems\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/description',
        ]);
        $viewMeta->addRawScript($script);
    }
}
