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
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;



class SalesInvoicesController extends AdminController
{
    protected $salesInvoiceFilter;
    protected $salesInvoiceModel;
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
        $this->salesInvoiceFilter = model(
            $this->modelPrefix . 'FinancialDocumentFilter',
        );
        $this->adminLink = site_url(ADMIN_AREA . '/sales-invoices/');
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
    }


    // Sales invoices list
    public function list()
    {
        $itsMe = auth()->user()->can('salesinvoices.list') && auth()->id() > 0;
        $userId = auth()->id();

        $salesInvoiceModel = model($this->modelPrefix . 'FinancialDocumentModel');

        $users = new UserModel();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $user = $users->find($userId);

        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        if ($user->inGroup('admin', 'superadmin', '')) {
            //$salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $salesInvoice = $salesInvoiceModel->where('type', 'sales_invoice')->findAll();
            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            $salesInvoice = $salesInvoiceModel->where('type', 'sales_invoice')->findAll();
            $salesRepFirstName = esc($user->first_name);
            $salesRepLastName = esc($user->last_name);
        }

        // will need to replace next with
        $this->salesInvoiceFilter->filter($this->request->getPost('filters'));

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'sales_invoice_list';

        return $this->render($view, [
            'salesInvoice' => $salesInvoice,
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
        if (!auth()->user()->can('salesinvoices.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . 'FinancialDocumentModel',
        );
        $financialDocument = new FinancialDocument();

        $hash_id = $this->generateUniqueHashId();

        return $this->render($this->viewPrefix . 'sales_invoice_form', [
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

        if (!auth()->user()->can('invoices.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');

        $users = new UserModel();
        $regions = new RegionsModel();

        $salesInvoice = $salesInvoiceModel->where('hash_id', $hashId)->first();

        if ($salesInvoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Invoices.invoice'),
                    ]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('invoices.edit') &&
            intval($salesInvoice->user_id) === $currentUserId;

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($salesInvoice->hash_id)) {
            $hash_id = $salesInvoice->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $this->getTinyMCE();

        // Get added by full name
        $agent = $users->find($salesInvoice->user_id);
        $region = $regions->find($salesInvoice->region_id);

        if ($region === null) {
            $regionTitle = 'Not encoded';
        } else {
            $regionTitle = $region->title;
        }

        helper('form');

        return $this->render($this->viewPrefix . 'show', [
            'hash_id' => $hash_id,
            'invoice' => $salesInvoice,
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

        if (!auth()->user()->can('invoices.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $salesInvoice = $salesInvoiceModel->where('hash_id', $hashId)->first();

        if ($salesInvoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Invoices.invoice'),
                    ]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('invoices.edit') &&
            intval($salesInvoice->user_id) === $currentUserId;

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($salesInvoice->hash_id)) {
            $hash_id = $salesInvoice->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        //$this->getTinyMCE();

        helper('form');
        return $this->render($this->viewPrefix . 'form', [
            'invoice' => $salesInvoice,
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
        $salesInvoiceId = $this->request->getPost('id');
        $title = $this->request->getPost('title');
        $title = trim($title);
        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($salesInvoiceId ?: 'new');

        if (!auth()->user()->can('invoices.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesInvoiceModel = model($this->modelPrefix . 'FinancialDocumentModel');

        $salesInvoice =
            $salesInvoiceId !== null
                ? $salesInvoiceModel->find($salesInvoiceId)
                : new Invoice();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($salesInvoice === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Invoices.invoice'),
                    ]),
                );
        }

        $salesInvoice->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $salesInvoiceModel->validationRules,
                $salesInvoice->validationRules('meta'),
            ),
        );

        //$salesInvoiceModel->checkRules();

        /** attempt validate */
        if (!$validation->run($salesInvoice->toArray())) {
            //dd($validation->getErrors());
            // return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
            //$getErrorsMessages = $validation->getErrors();

            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        /** do the saving */
        if (
            $salesInvoice->hasChanged('hash_id') ||
            $salesInvoice->hasChanged('user_id') ||
            $salesInvoice->hasChanged('region_id') ||
            $salesInvoice->hasChanged('title') ||
            $salesInvoice->hasChanged('tin') ||
            $salesInvoice->hasChanged('vat') ||
            $salesInvoice->hasChanged('gender') ||
            $salesInvoice->hasChanged('address') ||
            $salesInvoice->hasChanged('city') ||
            $salesInvoice->hasChanged('sub_city') ||
            $salesInvoice->hasChanged('place') ||
            $salesInvoice->hasChanged('zone') ||
            $salesInvoice->hasChanged('wereda') ||
            $salesInvoice->hasChanged('kebele') ||
            $salesInvoice->hasChanged('house_number') ||
            $salesInvoice->hasChanged('web') ||
            $salesInvoice->hasChanged('contact_person') ||
            $salesInvoice->hasChanged('phone') ||
            $salesInvoice->hasChanged('position') ||
            $salesInvoice->hasChanged('primary_email') ||
            $salesInvoice->hasChanged('secondary_email') ||
            $salesInvoice->hasChanged('updated_at') ||
            $salesInvoice->hasChanged('notes')
        ) {
            if ($salesInvoiceId > 0) {
                $countTitle = $salesInvoiceModel->checkDuplicate(
                    'title',
                    $title,
                    $salesInvoiceId,
                );

                // Check if the invoice already has a hash_id
                if (!empty($salesInvoice->hash_id)) {
                    $salesInvoice->hash_id = $salesInvoice->hash_id;
                } else {
                    // Generate a new hash_id
                    $salesInvoice->hash_id = $this->generateUniqueHashId();
                }

                $salesInvoice->updated_at = date('Y-m-d H:i:s');
            } else {
                $countTitle = $salesInvoiceModel->checkDuplicate('title', $title);
                $salesInvoice->hash_id = $this->generateUniqueHashId();
            }

            if ($countTitle === 0) {
                $salesInvoiceModel->save($salesInvoice);
            } else {
                echo alert('danger', lang('Invoices.titleAlreadyExists'));
                exit();
            }
        }

        if (!isset($salesInvoice->id) || !is_numeric($salesInvoice->id)) {
            $salesInvoice->id = $salesInvoiceModel->getInsertID();
        }

        $salesInvoice->syncMeta($this->request->getPost('meta') ?? []);

        /* return redirect()->to($this->adminLink . $salesInvoice->id)->with('message', lang('Bonfire.resourceSaved', [lang('Invoices.invoice')]) ); */

        $getMessages = lang('Bonfire.resourceSaved', [
            lang('Invoices.invoice'),
        ]);

        return alert('primary', $getMessages);

        //exit();
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $salesInvoiceId)
    {
        if (!auth()->user()->can('invoices.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
        /** @var User|null $user */
        $salesInvoice = $salesInvoiceModel->find($salesInvoiceId);

        if ($salesInvoice === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Invoices.item')]),
                );
        }

        if (!$salesInvoiceModel->delete($salesInvoice->id)) {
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
        if (!auth()->user()->can('invoices.delete')) {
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

        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');

        if (!$salesInvoiceModel->delete($ids)) {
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
        $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $salesInvoiceModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $salesInvoiceModel = model($this->modelPrefix . 'InvoiceModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $salesInvoiceModel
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


    /**
     *
     */
    public function clientAutocomplete()
    {
        if ($this->request->isAJAX()) {
            // $itsMe = auth()->user()->can('quotes.create') && auth()->id() > 0;
            $userId = auth()->id();

            $users = new UserModel();

            $user = $users->find($userId);

            $groups = setting('AuthGroups.groups');
            asort($groups);

            $searchTerm = $this->request->getGet('term');
            // $searchTerm = $this->request->getPost('company_name');
            $clientModel = new ClientModel();

            if ($user->inGroup('admin', 'superadmin', 'marketing', 'finance', 'financemanager')) {
                // Search clients matching the term
                $clients = $clientModel
                    ->like('title', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->orLike('primary_email', $searchTerm)
                    ->orderBy('title', 'ASC')
                    ->findAll(10); // Limit to 10 results
            } else {
                // Search clients matching the term
                $clients = $clientModel
                    ->where('user_id', $userId)
                    ->groupStart()
                    ->like('title', $searchTerm)
                    ->orLike('tin', $searchTerm)
                    ->orLike('phone', $searchTerm)
                    ->groupEnd()
                    ->orderBy('title', 'ASC')
                    ->findAll(10); // Limit to 10 results
            }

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

            $itemModel = new ItemModel();

            // Search clients matching the term
            $items = $itemModel
                ->like('code', $searchTerm)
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

    // itemAutocompleteTwo must be used
    public function itemAutocompleteTwo()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('userid');

            $itemModel = new ItemModel();

            // Search clients matching the term
            $items = $itemModel
                ->like('code', $searchTerm)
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
                    'itemid' => $i->id,
                    'itemdescription' => $i->title,
                    'itemprice' => $i->price,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }
}
