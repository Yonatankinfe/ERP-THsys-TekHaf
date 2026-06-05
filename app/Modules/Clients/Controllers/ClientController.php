<?php

namespace App\Modules\Clients\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Clients\Entities\Client;
use Bonfire\Users\Models\UserModel;
use App\Modules\Regions\Models\RegionsModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\PredefinedFeedback\Models\PredefinedFeedbackModel;
use App\Modules\StatusTracker\Models\StatusTrackerModel;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;

class ClientController extends AdminController
{
    protected $clientFilter;
    protected $clientModel;
    protected $interestModel;
    protected $adminLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Clients\Views\\';
    protected $modelPrefix = 'App\Modules\Clients\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->clientFilter = model($this->modelPrefix . 'ClientFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/customers/');
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
    }

    protected function initialize()
    {
        // Disable Debug Toolbar for HTMX requests
        if ($this->request->hasHeader('HX-Request')) {
            service('toolbar')->disable();
        }
    }

    /**
     *
     */
    public function list()
    {
        $itsMe = auth()->user()->can('clients.list') && auth()->id() > 0;

        return $this->render($this->viewPrefix . 'list', [
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the "new client" form.
     */
    public function create()
    {
        if (!auth()->user()->can('clients.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUserId = intval(auth()->id());

        $users = new UserModel();
        $user = $users->find($currentUserId);

        $clientModel = model($this->modelPrefix . 'ClientModel');
        $client = new Client();

        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $hash_id = $this->generateUniqueHashId();

        // Check if the user is a super admin
        $isSuperAdmin = $user->inGroup('superadmin'); // Bonfire way to check super admin

        return $this->render($this->viewPrefix . 'clients/form', [
            'client' => $client,
            'hash_id' => $hash_id,
            'regions' => $regions,
            'isSuperAdmin' => $isSuperAdmin,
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
        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('clients.list');
        $hasViewPermission = $currentUser->can('clients.view');
        $hasAllAccess      = $currentUser->can('clients.all_access');          

        if (!auth()->user()->can('clients.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();
        $regions = new RegionsModel();
        $interestModel = new ClientInterestModel();
        $statusTrackerModel = new StatusTrackerModel();
        $financialDocumentModel = new FinancialDocumentModel();

        $client = $clientModel->where('hash_id', $hashId)->first();

        // Define the document types for quote to sum
        $quoteDocumentTypes = ['quote'];

        // Define the document types for sales to sum
        $salesDocumentTypes = ['cash_sales_invoice', 'credit_sales_invoice'];

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('clients.view') &&
            intval($client->user_id) === $currentUserId;

        if (!$hasListPermission && !$hasAllAccess && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($client->hash_id)) {
            $hash_id = $client->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $interests = $interestModel->getInterestsByClientId($client->id);
        $statuses = $statusTrackerModel->getStatusFollowUpByEntityId(
            'client',
            $client->id,
        );
        $quotes = $financialDocumentModel->getFinancialDocumentByClientId(
            $quoteDocumentTypes,
            $client->id,
        );
        $sales = $financialDocumentModel->getFinancialDocumentByClientId(
            $salesDocumentTypes,
            $client->id,
        );

        // Get added by full name
        $agent = $users->find($client->user_id);
        $region = $regions->find($client->region_id);

        if ($region === null) {
            $regionTitle = 'Not encoded';
        } else {
            $regionTitle = $region->title;
        }

        // Get the total sum of financial documents for the client
        $proformasTotalAmountToDate = $financialDocumentModel->sumFinancialDocumentByClientId(
            $quoteDocumentTypes,
            $client->id,
        );
        $salesTotalAmountToDate = $financialDocumentModel->sumFinancialDocumentByClientId(
            $salesDocumentTypes,
            $client->id,
        );

        helper('form');

        return $this->render($this->viewPrefix . 'clients/show', [
            'hash_id' => $hash_id,
            'client' => $client,
            'agent' => $agent,
            'regionTitle' => $regionTitle,
            'interests' => $interests,
            'statuses' => $statuses,
            'quotes' => $quotes,
            'sales' => $sales,
            'proformasTotalAmountToDate' => $proformasTotalAmountToDate,
            'salesTotalAmountToDate' => $salesTotalAmountToDate,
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

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $client = $clientModel->where('hash_id', $hashId)->first();

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('clients.edit') &&
            intval($client->user_id) === $currentUserId;

        if (!$user->inGroup('admin', 'superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Check if the user is a super admin
        $isSuperAdmin = $user->inGroup('superadmin'); // Bonfire way to check super admin

        // Assigned HashId
        if (!empty($client->hash_id)) {
            $hash_id = $client->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        helper('form');
        return $this->render($this->viewPrefix . 'clients/form', [
            'client' => $client,
            'hash_id' => $hash_id,
            'regions' => $regions,
            'isSuperAdmin' => $isSuperAdmin,
            'adminLink' => $this->adminLink,
        ]);
    }

   
   /**
 * Creates new or saves an edited a client.
 *
 * @return \CodeIgniter\HTTP\RedirectResponse|void
 *
 * @throws ReflectionException
 */
public function save()
{
    $clientId = $this->request->getPost('id');
    $clientHashId = $this->request->getPost('hash_id');
    $title = $this->request->getPost('title');

    $currentUrl = $this->adminLink . 'edit/' . ($clientHashId ?: 'new');

    if (!auth()->user()->can('clients.edit')) {
        return redirect()
            ->to($currentUrl)
            ->with('error', lang('Bonfire.notAuthorized'));
    }

    $clientModel = model($this->modelPrefix . 'ClientModel');
    $db = \Config\Database::connect();

    $db->transStart(); // Start the transaction

    $client = $clientId !== null ? $clientModel->find($clientId) : new Client();

    if ($client === null) {
        $db->transRollback(); // Rollback the transaction
        return redirect()
            ->to($currentUrl)
            ->withInput()
            ->with(
                'error',
                lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
            );
    }

    // Check if user is Sales Person and this is an existing client
    $isSalesPerson = auth()->user()->inGroup('salesrepresentative');
    
    $postData = $this->request->getPost();
    
    // If this is a Sales Person editing an existing client
    if ($clientId !== null && $isSalesPerson) {
        // Get the client's current status
        $customerStatus = $client->customer_status;
        $client->hash_id = $clientHashId;
        
        // Assigned HashId
        if (!empty($client->hash_id)) {
            $client->hash_id = $clientHashId;
        } else {
            // Generate a new hash_id
            $client->hash_id = $this->generateUniqueHashId();
        }
        
        // Remove restricted fields from post data
        $restrictedFields = ['title', 'phone'];
        foreach ($restrictedFields as $field) {
            if (isset($postData[$field])) {
                // Remove from post data so it won't be updated
                unset($postData[$field]);
            }
        }
        
        // Now fill with the filtered data
        $client->fill($postData);
        
        // Use the appropriate update method based on customer status
        if ($customerStatus == 'customer') {
            $result = $clientModel->updateClient($clientId, $postData);
        } elseif ($customerStatus == 'lead') {
            $result = $clientModel->save($client);
        } else {
            // For other statuses, use regular save but with filtered data
            $result = $clientModel->save($client);
        }
        
        if (!$result) {
            $db->transRollback();
            
            echo alert('danger', lang('Bonfire.resourceSaveFailed'));
            exit();
        }
        
        $hasChanged = true; // We've already performed the update
    } else {
        // For admins or new clients, proceed normally
        $client->fill($postData);

                // Assigned HashId
        if (!empty($client->hash_id)) {
            $client->hash_id = $clientHashId;
        } else {
            // Generate a new hash_id
            $client->hash_id = $this->generateUniqueHashId();
        }
        
        $phoneValues = [
            'phone' => trim((string) ($client->phone ?? '')),
            'phone2' => trim((string) ($client->phone2 ?? '')),
            'phone3' => trim((string) ($client->phone3 ?? '')),
        ];
        $nonEmptyPhones = array_filter($phoneValues, static function ($value) {
            return $value !== '';
        });

        if (count($nonEmptyPhones) !== count(array_unique($nonEmptyPhones))) {
            $db->transRollback();

            echo alert('danger', lang('Clients.duplicateClientPhones'));
            exit();
        }

        $validation = \Config\Services::validation();
        $validation->setRules(
            array_merge(
                $clientModel->validationRules,
                $client->validationRules('meta'),
            ),
        );

        if (!$validation->run($client->toArray())) {
            $db->transRollback(); // Rollback the transaction

            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }

            exit();
        }

        // Get the fields that are allowed to be updated from your model
        $fieldsToWatch = $clientModel->allowedFields;

        $hasChanged = false;

        foreach ($fieldsToWatch as $field) {
            // Check if the field has changed
            if ($client->hasChanged($field)) {
                $hasChanged = true;
                break; // Stop looking once we find one change
            }
        }

        if ($hasChanged) {
            $clientModel->save($client);
        }
    }

    if (!isset($client->id) || !is_numeric($client->id)) {
        $client->id = $clientModel->getInsertID();
    }

    $db->transComplete(); // Complete the transaction

    if ($db->transStatus() === false) {
        // Transaction failed
        return redirect()
            ->to($currentUrl)
            ->with('error', lang('Bonfire.resourceSaveFailed'));
    }

    session()->setFlashdata(
        'primary',
        lang('Bonfire.resourceSaved', [lang('Clients.client')]),
    );

    return $this->response
        ->setHeader(
            'HX-Redirect',
            $this->adminLink . 'edit/' . $client->hash_id,
        )
        ->setStatusCode(200);
}   


    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $clientId)
    {
        if (!auth()->user()->can('clients.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');
        /** @var User|null $user */
        $client = $clientModel->find($clientId);

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.item')]),
                );
        }

        if (!$clientModel->delete($client->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [lang('+.item')]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('clients.delete')) {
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
                        lang('Clients.salesrep'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $clientModel = model($this->modelPrefix . 'ClientModel');

        if (!$clientModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [lang('Clients.salesrep')]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $clientModel = model($this->modelPrefix . 'ClientModel');
        $validation = \Config\Services::validation();
        $validation->setRules(
            $clientModel->getValidationRules(['only' => [$fieldName, 'id']]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $clientModel = model($this->modelPrefix . 'ClientModel');
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $clientModel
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

    //
    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function newInterest($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $itemsModel = new ItemModel();
        $interestLevels = getInterestLevels();

        $regions = $regionsModel->orderBy('title', 'asc')->findAll();
        $items = $itemsModel->orderBy('title', 'asc')->findAll();

        $client = $clientModel->where('hash_id', $hashId)->first();

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('clients.edit') &&
            intval($client->user_id) === $currentUserId;

        if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'marketing',
                'customersupport',
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($client->hash_id)) {
            $hash_id = $client->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        //$this->getTinyMCE();

        //helper('form');
        return $this->render($this->viewPrefix . 'interest_follow_up/form', [
            'client' => $client,
            'hash_id' => $hash_id,
            'items' => $items,
            'interestLevels' => $interestLevels,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a client.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function saveInterest()
    {
        if (!auth()->user()->can('clients.edit')) {
            //return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
            echo alert('danger', lang('Bonfire.notAuthorized'));
            exit();
        }

        $clientInterestModel = model(
            $this->modelPrefix . 'ClientInterestModel',
        );

        $validation = \Config\Services::validation();

        $rules = [
            'item_id' => [
                'label' => 'Item code',
                'rules' => 'required',
            ],
            'interest_level' => [
                'label' => 'Interest level',
                'rules' => 'required',
            ],
            'quantity' => [
                'label' => 'Interest quantity',
                'rules' => 'required|numeric',
            ],

            'notes' => [
                'label' => 'Remark',
                'rules' => 'permit_empty|min_length[3]',
            ],
        ];

        // If validation fails, redisplay the form with error messages
        if (!$this->validate($rules)) {
            // return view('create_user', ['validation' => $this->validator]);

            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        // Assume these values are coming from form input
        $userId = auth()->id();
        $clientId = $this->request->getPost('client_id');
        $itemId = $this->request->getPost('item_id');
        $quantity = $this->request->getPost('quantity');
        $interestLevel = $this->request->getPost('interest_level');
        $notes = $this->request->getPost('notes');

        // Count the current interests for the user, client, and item
        $existingInterests = $clientInterestModel->countInterestsForUser(
            $userId,
            $clientId,
            $itemId,
        );

        if ($existingInterests > 0) {
            // Interest already exists - handle this case as needed

            echo alert(
                'danger',
                'This client is already interested in this item for the given agent.',
            );
            exit();
        }

        // Prepare data for insertion
        $clientInterestData = [
            'user_id' => auth()->id(),
            'item_id' => $this->request->getPost('item_id'),
            'client_id' => $this->request->getPost('client_id'),
            'quantity' => $this->request->getPost('quantity'),
            'interest_level' => $this->request->getPost('interest_level'),
            'notes' => $this->request->getPost('notes'),
        ];

        // Insert data into the database
        $clientInterestModel = new ClientInterestModel();

        $clientInterestModel->insert($clientInterestData);

        echo alert(
            'primary',
            lang('Bonfire.resourceSaved', ['customer item interest']),
        );

        echo '<textarea hx-swap-oob="true" name="notes" id="notes" class="form-control" rows="3"  placeholder="Remarks"></textarea>';

        echo '<select hx-swap-oob="true" class="form-select" id="quantity" name="quantity" required>
            <option value="">Select interest quantity</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            </select>';

        echo '<select hx-swap-oob="true" class="form-select" id="interest_level" name="interest_level" required>
            <option value="">Select interest</option>
            <option value="0">No interest</option>
            <option value="1">Low interest</option>
            <option value="2">Medium interest</option>
            <option value="3">High interest</option>
            </select>';

        echo '<input type="submit" hx-swap-oob="true" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="Save interest">';

        exit();
    }

    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function newStatusFollowUp($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('clients.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();
        //$regionsModel = new RegionsModel();
        //$itemsModel = new ItemModel();
        $interestLevels = getInterestLevels();

        $predefinedFeedbackModel = new PredefinedFeedbackModel();

        // $regions = $regionsModel->orderBy('title', 'asc')->findAll();
        //$items = $itemsModel->orderBy('title', 'asc')->findAll();

        $client = $clientModel->where('hash_id', $hashId)->first();

        $predefinedFeedbacks = $predefinedFeedbackModel
            ->where('event', 'postsales')
            ->orderBy('feedback_text', 'asc')
            ->findAll();

        if ($client === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [lang('Clients.client')]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $itsMe =
            auth()->user()->can('clients.edit') &&
            intval($client->user_id) === $currentUserId;

        if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'marketing',
                'customersupport',
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Assigned HashId
        if (!empty($client->hash_id)) {
            $hash_id = $client->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        helper('form');
        return $this->render($this->viewPrefix . 'status_follow_up/form', [
            'client' => $client,
            'hash_id' => $hash_id,
            'predefinedFeedbacks' => $predefinedFeedbacks,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Creates new or saves an edited a client.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function saveStatusFollowUp()
    {
        if (!auth()->user()->can('clients.edit')) {
            echo alert('danger', lang('Bonfire.notAuthorized'));
            exit();
        }

        $clientInterestModel = model(
            $this->modelPrefix . 'ClientInterestModel',
        );

        $validation = \Config\Services::validation();

        $rules = [
            'feedback_id' => [
                'label' => 'Predefined feedback',
                'rules' => 'required',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required',
            ],
            'priority' => [
                'label' => 'Priority',
                'rules' => 'required',
            ],
            'next_follow_up_date' => [
                'label' => 'Next follow-up date',
                'rules' => 'required',
            ],

            'notes' => [
                'label' => 'Remarks',
                'rules' => 'permit_empty|min_length[3]',
            ],
        ];

        // If validation fails, redisplay the form with error messages
        if (!$this->validate($rules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        // Assume these values are coming from form input
        $userId = auth()->id();
        $clientId = $this->request->getPost('client_id');
        $feedbackId = $this->request->getPost('feedback_id');
        $priority = $this->request->getPost('priority');
        $notes = $this->request->getPost('notes');
        $entityType = $this->request->getPost('entity_type');
        $entityId = $this->request->getPost('entity_id');
        $status = $this->request->getPost('status');
        $followUpDate = $this->request->getPost('follow_up_date');
        $nextFollowUpDate = $this->request->getPost('next_follow_up_date');

        // Count the current interests for the user, client, and item

        // Prepare data for insertion
        $clientStatusFollowUpData = [
            'user_id' => $userId,
            'feedback_id' => $feedbackId,
            'client_id' => $clientId,
            'status' => $status,
            'priority' => $priority,
            'notes' => $notes,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'follow_up_date' => $followUpDate,
            'next_follow_up_date' => $nextFollowUpDate,
            'created_by' => $userId,
            'updated_by' => $userId,
        ];

        // Insert data into the database
        $statusTrackerModel = new StatusTrackerModel();

        $statusTrackerModel->insert($clientStatusFollowUpData);

        echo alert(
            'primary',
            lang('Bonfire.resourceSaved', ['customer status follow-up']),
        );

        echo '<select class="form-select" hx-swap-oob="true" id="priority" name="priority" required>
        <option value="">Select priority</option>
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        </select>';

        echo '<input type="submit" hx-swap-oob="true" class="btn btn-primary px-4 rounded-pill" id="btnSave" name="btnSave" value="Save status">';

        exit();
    }

    /**
     *
     */
    public function allClients()
    {
        $itsMe = auth()->user()->can('clients.list') && auth()->id() > 0;
        $userId = auth()->id();

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('clients.list');
        $hasAllAccess      = $currentUser->can('clients.all_access');        

        $clientFilter = model($this->modelPrefix . 'ClientFilter');

        $users = new UserModel();
        $user = $users->find($userId);

        $groups = setting('AuthGroups.groups');
        asort($groups);

        $agents = $users
            ->select('users.*')
            ->join('clients', 'clients.user_id = users.id', 'inner')
            ->where('clients.user_id >', 0)
            ->groupBy('users.id')
            ->orderBy('users.first_name', 'asc')
            ->findAll();

        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        if (!$hasListPermission && !$hasAllAccess && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = $this->request->getGet('filters') ?? [];

        if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'marketing_manager',
                'senior_marketing_dev',
                'customersupport',
                'financemanager',
                'finance',
                'senior_finance_officer',
                'junior_finance_officer',
                'auditor',
            )
        ) {
            $clientFilter->where('user_id', $userId);
        }

        $client = $clientFilter->filter($filters)->findAll();
        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        if (
            $user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'marketing_manager',
                'senior_marketing_dev',
                'customersupport',
                'financemanager',
                'finance',
                'senior_finance_officer',
                'junior_finance_officer',
                'auditor',
            )
        ) {
            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        }

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . '_all_customers_list'
            : $this->viewPrefix . '_all_customers_list';

        return $this->render($view, [
            'client' => $client,
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
            'adminLink' => $this->adminLink,
            'regions' => $regions,
            'filters' => $filters,
            'agents' => $agents,
        ]);
    }

    /*
    
    */
    public function followedUpList()
    {
        $itsMe = auth()->user()->can('clients.list') && auth()->id() > 0;
        $userId = auth()->id();
        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('clients.list');
        $hasAllAccess      = $currentUser->can('clients.all_access');          

        //$clientModel = model($this->modelPrefix . 'ClientModel');

        $users = new UserModel();
        $statusTrackerModel = new StatusTrackerModel();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $agents = $users
            ->select('users.*')
            ->join('clients', 'clients.user_id = users.id', 'inner')
            ->where('clients.user_id >', 0)
            ->groupBy('users.id')
            ->orderBy('users.first_name', 'asc')
            ->findAll();
        $user = $users->find($userId);

        $filters = $this->request->getGet('filters') ?? [];

        //$clients = $clientModel->where('user_id', $userId)->findAll();
        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

       if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'customersupport',
                'auditor',
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        if (
            $user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'customersupport',
                'after_sales',
                'auditor',
            )
        ) {
            // $client = $clientModel->findAll();
            $customersFollowedUp = $statusTrackerModel->getFollowedUp(
                'client',
                $userId,
            );

            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            // $client = $clientModel->where('user_id', $userId)->findAll();
            $customersFollowedUp = $statusTrackerModel->getFollowedUpByAgent(
                'client',
                $userId,
            );

            $salesRepFirstName = esc($user->first_name);
            $salesRepLastName = esc($user->last_name);
        }

        if (
            $user->inGroup('salesrepresentative') &&
            !empty($customersFollowedUp)
        ) {
            $financialDocumentModel = new FinancialDocumentModel();
            $salesDocumentTypes = [
                'cash_sales_invoice',
                'credit_sales_invoice',
            ];

            $customersFollowedUp = array_filter($customersFollowedUp, function (
                $row,
            ) use ($financialDocumentModel, $salesDocumentTypes) {
                $clientId = $row->id ?? null;
                if (empty($clientId)) {
                    return true;
                }

                $salesDocs = $financialDocumentModel->getFinancialDocumentByClientId(
                    $salesDocumentTypes,
                    $clientId,
                );

                return empty($salesDocs);
            });

            $customersFollowedUp = array_values($customersFollowedUp);
        }

        if (!empty($customersFollowedUp)) {
            $customersFollowedUp = array_filter($customersFollowedUp, function (
                $row,
            ) {
                $statusRaw = (string) ($row->status ?? '');
                $statusKey = strtolower(trim($statusRaw));

                return !in_array($statusKey, ['failed', 'completed'], true);
            });

            $customersFollowedUp = array_values($customersFollowedUp);
        }

        if (!empty($filters) && !empty($customersFollowedUp)) {
            $clientModel = model($this->modelPrefix . 'ClientModel');

            $searchTerm = isset($filters['search'])
                ? trim((string) $filters['search'])
                : '';
            $searchTermLower = strtolower($searchTerm);

            $regionFilter = isset($filters['region_id'])
                ? trim((string) $filters['region_id'])
                : '';
            $dateFrom = isset($filters['date_from'])
                ? trim((string) $filters['date_from'])
                : '';
            $dateTo = isset($filters['date_to'])
                ? trim((string) $filters['date_to'])
                : '';

            $agentFilter = isset($filters['agent_id'])
                ? trim((string) $filters['agent_id'])
                : '';
            $statusFilter = isset($filters['status'])
                ? trim((string) $filters['status'])
                : '';

            $clientCache = [];

            $customersFollowedUp = array_filter($customersFollowedUp, function (
                $row,
            ) use (
                $clientModel,
                &$clientCache,
                $searchTermLower,
                $regionFilter,
                $dateFrom,
                $dateTo,
                $agentFilter,
                $statusFilter,
            ) {
                $title = $row->title ?? '';
                $tin = $row->tin ?? '';
                $contactPerson = $row->contact_person ?? '';
                $phone = $row->phone ?? '';
                $phone2 = $row->phone2 ?? '';
                $phone3 = $row->phone3 ?? '';
                $status = $row->status ?? '';
                $feedbackText = $row->feedback_text ?? '';

                if ($searchTermLower !== '') {
                    $haystack = strtolower(
                        $title .
                            ' ' .
                            $tin .
                            ' ' .
                            $contactPerson .
                            ' ' .
                            $phone .
                            ' ' .
                            $phone2 .
                            ' ' .
                            $phone3 .
                            ' ' .
                            $status .
                            ' ' .
                            $feedbackText,
                    );

                    if (strpos($haystack, $searchTermLower) === false) {
                        return false;
                    }
                }

                if ($regionFilter !== '') {
                    $clientId = $row->id ?? null;
                    if (empty($clientId)) {
                        return false;
                    }

                    if (!array_key_exists($clientId, $clientCache)) {
                        $clientCache[$clientId] = $clientModel->find($clientId);
                    }

                    $client = $clientCache[$clientId];
                    $rowRegionId = $client->region_id ?? null;

                    if ((int) $rowRegionId !== (int) $regionFilter) {
                        return false;
                    }
                }

                if ($agentFilter !== '') {
                    $rowAgentId = (int) ($row->user_id ?? 0);
                    if ($rowAgentId !== (int) $agentFilter) {
                        return false;
                    }
                }

                if ($statusFilter !== '') {
                    $rowStatusKey = strtolower(trim((string) ($row->status ?? '')));
                    if ($rowStatusKey !== strtolower(trim($statusFilter))) {
                        return false;
                    }
                }

                if ($dateFrom !== '' || $dateTo !== '') {
                    $nextFollowUpDate =
                        (string) ($row->next_follow_up_date ?? '');
                    $rowDate = substr($nextFollowUpDate, 0, 10);

                    if ($rowDate === '') {
                        return false;
                    }

                    if ($dateFrom !== '' && $rowDate < $dateFrom) {
                        return false;
                    }
                    if ($dateTo !== '' && $rowDate > $dateTo) {
                        return false;
                    }
                }

                return true;
            });

            $customersFollowedUp = array_values($customersFollowedUp);
        }

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . '_followed_up_list';

        return $this->render($view, [
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
            'customersFollowedUp' => $customersFollowedUp,
            'adminLink' => $this->adminLink,
            'filters' => $filters,
            'agents' => $agents,
        ]);
    }

    /**
     *
     */
    public function unFollowedList()
    {
        $itsMe = auth()->user()->can('clients.list') && auth()->id() > 0;
        $userId = auth()->id();
        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can('clients.list');
        $hasAllAccess      = $currentUser->can('clients.all_access');  

        $users = new UserModel();
        $statusTrackerModel = new StatusTrackerModel();

        $agents = $users
            ->select('users.*')
            ->join('clients', 'clients.user_id = users.id', 'inner')
            ->where('clients.user_id >', 0)
            ->groupBy('users.id')
            ->orderBy('users.first_name', 'asc')
            ->findAll();

        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy('title', 'asc')->findAll();

        $user = $users->find($userId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        $filters = $this->request->getGet('filters') ?? [];

        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

         if (
            !$user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'customersupport',
                'auditor',
            ) &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

         if (
            $user->inGroup(
                'admin',
                'superadmin',
                'manager',
                'general_manager',
                'general_management',
                'marketing',
                'customersupport',
                'auditor',
            )
        ) {
            $customersNotFollowedUp = $statusTrackerModel->getCustomersWithoutFollowUp(
                'client',
                $userId,
            );

            $result = $users->where('id', 1)->first();
            $salesRepFirstName = 0;
            $salesRepLastName = 0;
        } else {
            $customersNotFollowedUp = $statusTrackerModel->getCustomersNotFollowedUpByAgent(
                $userId,
            );
        }

        if (!empty($filters) && !empty($customersNotFollowedUp)) {
            $clientModel = model($this->modelPrefix . 'ClientModel');

            $searchTerm = isset($filters['search'])
                ? trim((string) $filters['search'])
                : '';
            $searchTermLower = strtolower($searchTerm);

            $regionFilter = isset($filters['region_id'])
                ? trim((string) $filters['region_id'])
                : '';
            $agentFilter = isset($filters['agent_id'])
                ? trim((string) $filters['agent_id'])
                : '';
            $locationFilter = isset($filters['location'])
                ? trim((string) $filters['location'])
                : '';
            $locationFilterLower = strtolower($locationFilter);

            $createdFrom = isset($filters['created_from'])
                ? trim((string) $filters['created_from'])
                : '';
            $createdTo = isset($filters['created_to'])
                ? trim((string) $filters['created_to'])
                : '';

            $clientCache = [];

            $customersNotFollowedUp = array_filter(
                $customersNotFollowedUp,
                function ($row) use (
                    $clientModel,
                    &$clientCache,
                    $searchTermLower,
                    $regionFilter,
                    $agentFilter,
                    $locationFilterLower,
                    $createdFrom,
                    $createdTo,
                ) {
                    $title = (string) ($row['title'] ?? '');
                    $tin = (string) ($row['tin'] ?? '');
                    $contactPerson = (string) ($row['contact_person'] ?? '');
                    $phone = (string) ($row['phone'] ?? '');

                    if ($searchTermLower !== '') {
                        $haystack = strtolower(
                            $title .
                                ' ' .
                                $tin .
                                ' ' .
                                $contactPerson .
                                ' ' .
                                $phone,
                        );

                        if (strpos($haystack, $searchTermLower) === false) {
                            return false;
                        }
                    }

                    $needsClient =
                        $regionFilter !== '' ||
                        $locationFilterLower !== '' ||
                        $createdFrom !== '' ||
                        $createdTo !== '';

                    $client = null;

                    if ($needsClient) {
                        $clientId = $row['id'] ?? null;
                        if (empty($clientId)) {
                            return false;
                        }

                        if (!array_key_exists($clientId, $clientCache)) {
                            $clientCache[$clientId] = $clientModel->find(
                                $clientId,
                            );
                        }

                        $client = $clientCache[$clientId];
                    }

                    if ($regionFilter !== '' && $client) {
                        $rowRegionId = $client->region_id ?? null;
                        if ((int) $rowRegionId !== (int) $regionFilter) {
                            return false;
                        }
                    }

                    if ($agentFilter !== '') {
                        $rowAgentId = (int) ($row['user_id'] ?? 0);
                        if ($rowAgentId !== (int) $agentFilter) {
                            return false;
                        }
                    }

                    if ($locationFilterLower !== '' && $client) {
                        $place = strtolower((string) ($client->place ?? ''));
                        $city = strtolower((string) ($client->city ?? ''));
                        $zone = strtolower((string) ($client->zone ?? ''));
                        $wereda = strtolower((string) ($client->wereda ?? ''));
                        $kebele = strtolower((string) ($client->kebele ?? ''));
                        $address = strtolower(
                            (string) ($client->address ?? ''),
                        );

                        $combined =
                            $place .
                            ' ' .
                            $city .
                            ' ' .
                            $zone .
                            ' ' .
                            $wereda .
                            ' ' .
                            $kebele .
                            ' ' .
                            $address;
                        if (strpos($combined, $locationFilterLower) === false) {
                            return false;
                        }
                    }

                    if (($createdFrom !== '' || $createdTo !== '') && $client) {
                        $createdAt = (string) ($client->created_at ?? '');
                        $createdDate = substr($createdAt, 0, 10);

                        if ($createdDate === '') {
                            return false;
                        }

                        if (
                            $createdFrom !== '' &&
                            $createdDate < $createdFrom
                        ) {
                            return false;
                        }
                        if ($createdTo !== '' && $createdDate > $createdTo) {
                            return false;
                        }
                    }

                    return true;
                },
            );

            $customersNotFollowedUp = array_values($customersNotFollowedUp);
        }

        $view = $this->viewPrefix . '_un_followed_list';

        return $this->render($view, [
            'salesRepFirstName' => $salesRepFirstName,
            'salesRepLastName ' => $salesRepLastName,
            'groups' => $groups,
            'itsMe' => $itsMe,
            'customersNotFollowedUp' => $customersNotFollowedUp,
            'adminLink' => $this->adminLink,
            'filters' => $filters,
            'agents' => $agents,
            'regions' => $regions,
        ]);
    }

    /**
     * Get TinyMCE
     */
    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Clients')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Clients\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}