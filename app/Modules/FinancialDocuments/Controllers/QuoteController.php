<?php

namespace App\Modules\FinancialDocuments\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\FinancialDocuments\Entities\FinancialDocument;
use Bonfire\Users\Models\UserModel;
use App\Modules\Regions\Models\RegionsModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Items\Models\ItemModel;

//use CodeIgniter\Database\Exceptions\DataException;

class QuoteController extends AdminController
{
    protected $invoiceFilter;
    protected $invoiceModel;
    protected $adminLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\FinancialDocuments\Views\\';
    protected $modelPrefix = 'App\Modules\FinancialDocuments\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->invoiceFilter = model($this->modelPrefix . 'FinancialDocumentFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/proformas/');
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
    }

    public function list()
    {
        $itsMe = auth()->user()->can('quotes.list') && auth()->id() > 0;
        $userId = auth()->id();

        $financialDocumentModel = model($this->modelPrefix . 'FinancialDocumentModel');

        $users = new UserModel();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $user = $users->find($userId);

        $financialDocuments = $financialDocumentModel->where('user_id', $userId)->findAll();
        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($user->inGroup('admin', 'superadmin')) {
            //$invoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $financialDocuments = $financialDocumentModel->where('type','quote')->findAll();
            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            $financialDocuments = $financialDocumentModel->where(['type' => 'quote','user_id' => $userId])->findAll();
            $salesRepFirstName = esc($user->first_name);
            $salesRepLastName = esc($user->last_name);
        }

        // will need to replace next with
       // $this->invoiceFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list_quote';

        return $this->render($view, [
            'financialDocuments' => $financialDocuments,
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
        ]);
    }

    /**
     * Display the "new invoice" form.
     */
    public function create()
    {
        if (!auth()->user()->can('quotes.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model($this->modelPrefix . 'FinancialDocumentModel');
        $financialDocument = new FinancialDocument();

             

        $hash_id = $this->generateUniqueHashId();

        return $this->render($this->viewPrefix . 'form_quote', [
            'financialDocument' => $financialDocument,
            'hash_id' => $hash_id,
            'adminLink' => $this->adminLink,
        ]);
    }


    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('quotes.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');

        $users = new UserModel();
        $regions = new RegionsModel();

        $invoice = $invoiceModel->where('hash_id', $hashId)->first();

        if ($invoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.invoice')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('quotes.edit') &&
            intval($invoice->user_id) === $currentUserId;

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($invoice->hash_id)) {
            $hash_id = $invoice->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $this->getTinyMCE();

        // Get added by full name
        $agent = $users->find($invoice->user_id);
        $region = $regions->find($invoice->region_id);

        if ($region === null) {

            $regionTitle = 'Not encoded';
        
        } else {
        
        $regionTitle = $region->title;

        }
        


        helper('form');

        return $this->render($this->viewPrefix . 'show', [
            'hash_id' => $hash_id,
            'invoice' => $invoice,            
            'agent' => $agent,
            'regionTitle' => $regionTitle,
            'adminLink' => $this->adminLink,
        ]);
    }


    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('quotes.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $invoice = $invoiceModel->where('hash_id', $hashId)->first();

        if ($invoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.invoice')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('quotes.edit') &&
            intval($invoice->user_id) === $currentUserId;

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($invoice->hash_id)) {
            $hash_id = $invoice->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        //$this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'invoice' => $invoice,
            'hash_id' => $hash_id,
            'regions' => $regions,

            'adminLink' => $this->adminLink,
        ]);
    }



    

    /**
     * Creates new or saves an edited a invoice.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $invoiceId = $this->request->getPost('id');
        $title = $this->request->getPost('title');
        $title = trim($title);
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($invoiceId ?: 'new');

        if (!auth()->user()->can('quotes.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');

        $invoice =
            $invoiceId !== null ? $invoiceModel->find($invoiceId) : new Invoice();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($invoice === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.invoice')]),
                );
        }

        $invoice->fill($this->request->getPost());        


        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $invoiceModel->validationRules,
                $invoice->validationRules('meta'),
            ),
        );

        //$invoiceModel->checkRules();

        /** attempt validate */
        if (!$validation->run($invoice->toArray())) {
            //dd($validation->getErrors());
            // return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
            //$getErrorsMessages = $validation->getErrors();

            foreach ($validation->getErrors() as $message) {
                echo  alert('danger', "$message");
            }
            exit();
        }

        /** do the saving */
        if (
            $invoice->hasChanged('hash_id') ||
            $invoice->hasChanged('user_id') ||
            $invoice->hasChanged('region_id') ||
            $invoice->hasChanged('title') ||
            $invoice->hasChanged('tin') ||
            $invoice->hasChanged('vat') ||
            $invoice->hasChanged('gender') ||
            $invoice->hasChanged('address') ||
            $invoice->hasChanged('city') ||
            $invoice->hasChanged('sub_city') ||
            $invoice->hasChanged('place') ||
            $invoice->hasChanged('zone') ||
            $invoice->hasChanged('wereda') ||
            $invoice->hasChanged('kebele') ||
            $invoice->hasChanged('house_number') ||
            $invoice->hasChanged('web') ||
            $invoice->hasChanged('contact_person') ||
            $invoice->hasChanged('phone') ||
            $invoice->hasChanged('position') ||
            $invoice->hasChanged('primary_email') ||
            $invoice->hasChanged('secondary_email') ||
            $invoice->hasChanged('updated_at') ||
            $invoice->hasChanged('notes')
        ) {
            if ($invoiceId > 0) {

                $countTitle = $invoiceModel->checkDuplicate(
                    'title',
                    $title,
                    $invoiceId,
                );

                // Check if the invoice already has a hash_id
                if (!empty($invoice->hash_id)) {
                    $invoice->hash_id = $invoice->hash_id;
                } else {
                    // Generate a new hash_id
                    $invoice->hash_id = $this->generateUniqueHashId();
                }

                $invoice->updated_at = date('Y-m-d H:i:s');

            } else {
                $countTitle = $invoiceModel->checkDuplicate('title', $title);
                $invoice->hash_id = $this->generateUniqueHashId();
            }

            if ($countTitle === 0) {

                $invoiceModel->save($invoice);
            } else {
                echo alert('danger', lang('Invoices.titleAlreadyExists'));
                exit();
            }

        }

        if (!isset($invoice->id) || !is_numeric($invoice->id)) {
            $invoice->id = $invoiceModel->getInsertID();
        }

        $invoice->syncMeta($this->request->getPost('meta') ?? []);

        /* return redirect()->to($this->adminLink . $invoice->id)->with('message', lang('Bonfire.resourceSaved', [lang('Invoices.invoice')]) ); */

        $getMessages = lang('Bonfire.resourceSaved', [lang('Invoices.invoice')]);

        return alert('primary', $getMessages);

        //exit();
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $invoiceId)
    {
        if (!auth()->user()->can('quotes.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');
        /** @var User|null $user */
        $invoice = $invoiceModel->find($invoiceId);

        if ($invoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.item')]),
                );
        }

        if (!$invoiceModel->delete($invoice->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('Invoices.item')]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('quotes.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourcesNotSelected', [
                        lang('Invoices.salesrep'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');

        if (!$invoiceModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Invoices.salesrep')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $invoiceModel = model($this->modelPrefix . 'InvoiceModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $invoiceModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $invoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $invoiceModel
                ->asArray()
                ->select('slug')
                ->like('slug', $slug, 'after')
                ->where('id !=', $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? $slug . $sep . $i : $slug;
        }
        return $inputSlug;
    }

    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }


     /**
     *  
     */
    public function clientAutocomplete()
    {
        
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');
           // $searchTerm = $this->request->getPost('company_name');
            $clientModel = new ClientModel();
            
            // Search clients matching the term
            $clients = $clientModel->like('title', $searchTerm)
                                    ->orLike('tin', $searchTerm)
                                    ->orLike('phone', $searchTerm)
                                    ->orderBy('title', 'ASC')
                                    ->findAll(10); // Limit to 10 results
            
            // Prepare response data
            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    'id' => $client->id,
                    'value' => strtoupper(strtolower($client->title)),
                    'tin' => $client->tin,
                    'phone' => $client->phone,
                    
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
       
    }


    /**
     *  
     */
    public function itemAutocomplete()
    {
        
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');
            //$searchTerm = $this->request->getGet('term');
           // $searchTerm = $this->request->getPost('company_name');
            $itemModel = new ItemModel();
            
            // Search clients matching the term
            $items = $itemModel->like('code', $searchTerm)
                                    ->orLike('title', $searchTerm)
                                    ->orLike('category_type', $searchTerm)
                                    ->orderBy('title', 'ASC')
                                    ->findAll(10); // Limit to 10 results
            
            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $data[] = [
                    'id' => $i->id,
                    'value' => strtoupper(strtolower($i->title)),
                    'title' => strtoupper(strtolower($i->title)),
                    'code' => $i->code,
                    'unit_price' => $i->price,
                    
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
       
    }


        public function itemAutocompleteTwo()
    {
        
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('userid');
            //$searchTerm = $this->request->getGet('term');
           // $searchTerm = $this->request->getPost('company_name');
            $itemModel = new ItemModel();
            
            // Search clients matching the term
            $items = $itemModel->like('code', $searchTerm)
                                    ->orLike('title', $searchTerm)
                                    ->orLike('category_type', $searchTerm)
                                    ->orderBy('title', 'ASC')
                                    ->findAll(10); // Limit to 10 results
            
            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $data[] = [
                    'id' => $i->id,
                    'value' => strtoupper(strtolower($i->code)),
                    'title' => strtoupper(strtolower($i->title)),
                    'price' => $i->price,
                    
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
       
    }


    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Invoices')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Invoices\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
