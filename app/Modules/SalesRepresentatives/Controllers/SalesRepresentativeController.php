<?php

namespace App\Modules\SalesRepresentatives\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\SalesRepresentatives\Entities\SalesRepresentative;

//use CodeIgniter\Database\Exceptions\DataException;

class SalesRepresentativeController extends AdminController
{
    protected $salesRepFilter;
    protected $salesRepModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\SalesRepresentatives\Views\\';
    protected $modelPrefix = 'App\Modules\SalesRepresentatives\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->salesRepFilter = model($this->modelPrefix . 'SalesRepresentativeFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/salesrep/');
    }

    public function list()
    {
        if (!auth()->user()->can('salesrepresentatives.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }


        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');
        //$salesrep = $salesRepModel->getSalesRepresentatives();
        $salesrep = $salesRepModel->findAll();

        // will need to replace next with
        $this->salesRepFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';



         return $this->render($view, [
            'headers' => [
                
                'first_name'            => lang('SalesRepresentatives.firstName'),
                'last_name'         => lang('SalesRepresentatives.lastName'),
                'email'       => lang('SalesRepresentatives.email'),
                'phone'       => lang('SalesRepresentatives.phone'),
                
            ],
            'showSelectAll' => true,
            'salesrep' => $salesrep,
            
        ]);


         
    }


    /**
     * Display the "new item" form.
     */
    public function create()
    {
        if (!auth()->user()->can('salesrepresentatives.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');
        $salesRep       = new SalesRepresentative();
        //dd($salesRep->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'salesRep' => $salesRep,
            'adminLink' => $this->adminLink,
            ]);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $salesRepId)
    {
        if (!auth()->user()->can('salesrepresentatives.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');

        $salesRep = $salesRepModel->withDeleted()->find($salesRepId);
        if ($salesRep === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('SalesRepresentatives.salesRep')]));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'salesRep'   => $salesRep,
            'adminLink' => $this->adminLink,          
            
            
        ]);
    }

    /**
     * Creates new or saves an edited a salesRep.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $salesRepId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($salesRepId ?: 'new');

        if (!auth()->user()->can('salesrepresentatives.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');

        $salesRep = $salesRepId !== null
            ? $salesRepModel->find($salesRepId)
            : new SalesRepresentative();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($salesRep === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('SalesRepresentatives.salesRep')]));
        }

        

        $salesRep->fill($this->request->getPost());

       

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($salesRepModel->validationRules, $salesRep->validationRules('meta')));

        //$salesRepModel->checkRules();

        /** attempt validate */
        if (! $validation->run($salesRep->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($salesRep->hasChanged('first_name') || $salesRep->hasChanged('last_name') || $salesRep->hasChanged('email') || $salesRep->hasChanged('phone')) {
            $salesRepModel->save($salesRep);
        }

        if (!isset($salesRep->id) || !is_numeric(($salesRep->id))) {
            $salesRep->id = $salesRepModel->getInsertID();
        }

        $salesRep->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $salesRep->id)->with('message', lang('Bonfire.resourceSaved', [lang('SalesRepresentatives.salesRep')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $salesRepId)
    {
        if (!auth()->user()->can('salesrepresentatives.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');
        /** @var User|null $user */
        $salesRep = $salesRepModel->find($salesRepId);

        if ($salesRep === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('SalesRepresentatives.item')]));
        }

        if (!$salesRepModel->delete($salesRep->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('SalesRepresentatives.item')]));
    }


    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('salesrepresentatives.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('SalesRepresentatives.salesrep')]));
        }
        $ids = array_keys($ids);

        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');

        if (!$salesRepModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('SalesRepresentatives.salesrep')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');
        $validation = \Config\Services::validation();
        $validation->setRules($salesRepModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $salesRepModel = model($this->modelPrefix . 'SalesRepresentativeModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $salesRepModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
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
            'src' => 'https://cdn.tiny.cloud/1/' . config('SalesRepresentatives')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\SalesRepresentatives\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }
}
