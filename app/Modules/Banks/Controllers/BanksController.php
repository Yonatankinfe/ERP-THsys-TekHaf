<?php

namespace App\Modules\Banks\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Banks\Entities\Bank;


class BanksController extends AdminController
{
    protected $banksFilter;
    protected $banksModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Banks\Views\\';
    protected $modelPrefix = 'App\Modules\Banks\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->banksFilter = model($this->modelPrefix . 'BanksFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/settings/banks/');
    }

    public function list()
    {
        if (!auth()->user()->can('banks.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        // will need to replace next with
        $this->banksFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';


        return $this->render($view, [
            'headers' => [
                
                'name'         => lang('Banks.bank_name'),
                'swift_code'       => lang('Banks.swift_code'),
                'contact_number'       => lang('Banks.contact_number'),
                'website'       => lang('Banks.website'),
                'established_year'       => lang('Banks.established_year'),
                
            ],
            
            'banks'         => $this->banksFilter->paginate(setting('Site.perPage')),
            'pager'         => $this->banksFilter->pager,
        ]);
    }


    /**
     * Display the "new page" form.
     */
    public function create()
    {
        if (!auth()->user()->can('banks.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $banksModel = model($this->modelPrefix . 'BanksModel');
        $bank       = new Bank();
       

        $this->getTinyMCE();

        return $this->render($this->viewPrefix . 'form', [
            'bank' => $bank,
            'adminLink' => $this->adminLink,
            
        ]);
    }

    /**
     * Display the Edit form for a single page.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(int $bankId)
    {
        if (!auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $banksModel = model($this->modelPrefix . 'BanksModel');

        $bank = $banksModel->withDeleted()->find($bankId);
        if ($bank === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Banks.page')]));
        }

        $this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'bank'   => $bank,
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
        $bankId = $this->request->getPost('id');
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($bankId ?: 'new');

        if (!auth()->user()->can('banks.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $banksModel = model($this->modelPrefix . 'BanksModel');

        $bank = $bankId !== null
            ? $banksModel->find($bankId)
            : new Bank();

        /**
         * if there is a page id (so we run an update operation)
         * but such page is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($bank === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('Banks.page')]));
        }

        /** set the post values to the object */
        // foreach ($this->request->getPost() as $key => $value) {
        //     $bank->$key = $value;
        // }
        $bank->fill($this->request->getPost());

        /** update slug if needed; should this go into entity? */
        $bank->slug = $this->updateSlug($bank->slug, $bank->name, ($bank->id ?? null));
        $bank->excerpt = mb_substr(strip_tags($bank->name), 0, 100) . '...';

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($banksModel->validationRules, $bank->validationRules('meta')));

        //$banksModel->checkRules();

        /** attempt validate */
        if (! $validation->run($bank->toArray())) {
            //dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($bank->hasChanged('name') || $bank->hasChanged('branch_name') || $bank->hasChanged('swift_code') || $bank->hasChanged('contact_number') || $bank->hasChanged('head_office_address') || $bank->hasChanged('website') || $bank->hasChanged('established_year')) {
            $banksModel->save($bank);
        }

        if (!isset($bank->id) || !is_numeric(($bank->id))) {
            $bank->id = $banksModel->getInsertID();
        }

        $bank->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink . $bank->id)->with('message', lang('Bonfire.resourceSaved', [lang('Banks.bank')]));
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $bankId)
    {
        if (!auth()->user()->can('banks.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $banksModel = model($this->modelPrefix . 'BanksModel');
        /** @var User|null $user */
        $bank = $banksModel->find($bankId);

        if ($bank === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Banks.page')]));
        }

        if (!$banksModel->delete($bank->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Banks.page')]));
    }


    /**
     * Deletes multiple banks from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('banks.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Banks.banks')]));
        }
        $ids = array_keys($ids);

        $banksModel = model($this->modelPrefix . 'BanksModel');

        if (!$banksModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Banks.banks')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $banksModel = model($this->modelPrefix . 'BanksModel');
        $validation = \Config\Services::validation();
        $validation->setRules($banksModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }


    // deal with page slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $banksModel = model($this->modelPrefix . 'BanksModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $banksModel->asArray()->select('slug')->like('slug', $slug, 'after')->where('id !=', $pgId)->findAll();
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
            'src' => 'https://cdn.tiny.cloud/1/' . config('Banks')->tinymceApiKey . '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin'
        ]);
        $script = view('\App\Modules\Banks\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }
}
