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

//use CodeIgniter\Database\Exceptions\DataException;

class QuoteController extends AdminController
{
    protected $invoiceFilter;
    protected $financialDocumentModel;
    protected $adminLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;
    protected $approvalStatus;

    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\FinancialDocuments\Views\\";
    protected $modelPrefix = "App\Modules\FinancialDocuments\Models\\";

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->invoiceFilter = model(
            $this->modelPrefix . "FinancialDocumentFilter",
        );
        $this->adminLink = site_url(ADMIN_AREA . "/proformas/");
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
        $this->approvalStatus = "draft";
    }

    public function list()
    {
        $itsMe = auth()->user()->can("quotes.list") && auth()->id() > 0;
        $userId = auth()->id();

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $users = new UserModel();

        $user = $users->find($userId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        if (!$user->inGroup("admin", "superadmin", "marketing") && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // Fetch proforma invoices based on user role and status
        $financialDocuments = $financialDocumentModel->getQuotesByUser($userId);
        $todaySum = $financialDocumentModel->sumFinancialDocumentTodayByUser($userId, 'quote');
        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7DaysByUser($userId, 'quote');
        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30DaysByUser($userId, 'quote');

        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        $view = $this->request->is("post")
            ? $this->viewPrefix . "_table"
            : $this->viewPrefix . "quote_list";

        return $this->render($view, [
            "financialDocuments" => $financialDocuments,
            "salesRepFirstName" => $salesRepFirstName,
            "salesRepLastName " => $salesRepLastName,
            "todaySum" => $todaySum,
            "past7DaysSum" => $past7DaysSum,
            "past30DaysSum" => $past30DaysSum,
            "groups" => $groups,
            "itsMe" => $itsMe,
        ]);
    }

    /**
     * Display the "new invoice" form.
     */
    public function create()
    {
        if (!auth()->user()->can("quotes.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );
        $financialDocument = new FinancialDocument();

        // Get the latest quote reference number (for the current year)
        $lastReferenceNumber = $financialDocumentModel
            ->select("reference_number")
            ->where("type", "quote")
            ->orderBy("id", "DESC") // Sort by id to get the latest
            ->first();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $hash_id = $this->generateUniqueHashId();

        return $this->render($this->viewPrefix . "quote_form", [
            "financialDocument" => $financialDocument,
            "hash_id" => $hash_id,
            "reference_number" => $referenceNumber,
            "adminLink" => $this->adminLink,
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

        if (!auth()->user()->can("quotes.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Invoices.invoice"),
                    ]),
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("quotes.view") &&
            intval($financialDocument->user_id) === $currentUserId;

        if (!$user->inGroup("admin", "superadmin", "marketing") && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        // $financialDocumentItems = $financialDocumentItemModel->find($financialDocument->id);

        // Get agent details
        $agent = $userModel->find($financialDocument->user_id);

        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");

        return $this->render($this->viewPrefix . "quote_show", [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink,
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

        if (!auth()->user()->can("quotes.edit")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model($this->modelPrefix . "InvoiceModel");

        $users = new UserModel();
        $regionsModel = new RegionsModel();
        $regions = $regionsModel->orderBy("title", "asc")->findAll();

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Invoices.invoice"),
                    ]),
                );
        }

        $user = $users->find($currentUserId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("quotes.edit") &&
            intval($financialDocument->user_id) === $currentUserId;

        if (!$user->inGroup("admin", "superadmin") && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        //$this->getTinyMCE();

        helper("form");
        return $this->render($this->viewPrefix . "form", [
            "invoice" => $financialDocument,
            "hash_id" => $hash_id,
            "regions" => $regions,

            "adminLink" => $this->adminLink,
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
        // Gather invoice data
        $financialDocumentId = $this->request->getPost("id");
        // $referenceNumber = $this->request->getPost('reference_number');
        $issueDate = $this->request->getPost("issue_date");
        $validUntil = $this->request->getPost("valid_until");
        $clientId = $this->request->getPost("client_id");
        $subTotal = $this->request->getPost("sub_total_amount");
        $grandTotal = $this->request->getPost("grand_total_amount");
        $grandTotal = $this->request->getPost("grand_total_amount");
        $itemIdArray = $this->request->getPost("itemid");

        // 'quote' or 'sales_invoice'
        $type = "quote";
        $approvalStatus = "draft";

        // Generate the reference number

        //need this link to use in ->to instead of ->back
        //(because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($financialDocumentId ?: "new");

        if (!auth()->user()->can("quotes.create")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = new FinancialDocumentModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument =
            $financialDocumentId !== null
                ? $financialDocumentModel->find($financialDocumentId)
                : new FinancialDocument();

        /**
         * if there is a salesrep id (so we run an update operation)
         * but such item is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($financialDocument === null) {
            return redirect()
                ->to($financialDocument)
                ->withInput()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("FinancialDocument.quote"),
                    ]),
                );
        }

        //  $financialDocument->fill($this->request->getPost());

        $validation = \Config\Services::validation();

        /** add validation rules of meta to the model */

        $validationRules = [
            "client_id" => [
                "label" => "company id",
                "rules" => "required|integer",
            ],
            "company_name" => [
                "label" => "company name",
                "rules" => "required",
            ],
            "issue_date" => [
                "label" => "proforma date",
                "rules" => "required",
            ],
            "reference_number" => [
                "label" => "proforma number",
                "rules" => "required",
            ],
            "valid_until" => [
                "label" => "valid until",
                "rules" => "required",
            ],
            "sub_total_amount" => [
                "label" => "sub total",
                "rules" => "required|decimal",
            ],
            "grand_total_amount" => [
                "label" => "grand total amount",
                "rules" => "required|decimal",
            ],
            "itemid.*" => [
                "label" => "item id",
                "rules" => "required|integer",
            ],
            "itemdescription.*" => [
                "label" => "item description",
                "rules" => "required",
            ],
            "itemquantity.*" => [
                "label" => "item quantity",
                "rules" => "required|integer|greater_than[0]",
            ],
            "itemprice.*" => [
                "label" => "item unit price",
                "rules" => "required|decimal|",
            ],
        ];

        $validationMessages = [
            "positive_decimal" =>
                "The {field} must be a positive decimal number.",
        ];

        if (!$this->validate($validationRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert("danger", "$message");
            }
            exit();
        }

        $hash_id = $this->generateUniqueHashId();
        $referenceNumber = $this->generateReferenceNumber($type);

        // Save invoice data
        $financialDocumentData = [
            "hash_id" => $this->generateUniqueHashId(),
            "user_id" => auth()->id(),
            "type" => $type,
            "approval_status" => $approvalStatus,
            "client_id" => $clientId,
            "issue_date" => $issueDate,
            "valid_until" => $validUntil,
            "reference_number" => $referenceNumber,
            "sub_total_amount" => $subTotal,
            "grand_total_amount" => $grandTotal,
            "created_by" => auth()->id(),
            "created_at" => date("Y-m-d H:i:s"),
            "updated_at" => date("Y-m-d H:i:s"),
        ];

        $financialDocumentId = $financialDocumentModel->insert(
            $financialDocumentData,
        );

        // Process item data
        $itemsData = [];

        $N = count($itemIdArray);

        for ($i = 0; $i < $N; $i++) {
            $itemId = $this->request->getPost("itemid")[$i];
            $itemDescription = $this->request->getPost("itemdescription")[$i];
            $itemPrice = $this->request->getPost("itemprice")[$i];
            $itemQuantity = $this->request->getPost("itemquantity")[$i];
            $lineTotal = $this->request->getPost("line_total")[$i];
            //return alert('primary', $getMessages);

            if ($itemId > 0) {
                $itemData = [
                    "financial_document_id" => $financialDocumentId,
                    "item_id" => $itemId,
                    "item_description" => $itemDescription,
                    "quantity" => $itemQuantity,
                    "unit_price" => $itemPrice,
                    "line_amount" => $itemQuantity * $itemPrice,
                ];

                $financialDocumentItemModel->insert($itemData);
            }
        }

        $getMessages = lang("Bonfire.resourceSaved", [
            lang("FinancialDocuments.quote"),
        ]);

        return alert("primary", $getMessages);
    }

    /**
     * Delete the specified user.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $financialDocumentId)
    {
        if (!auth()->user()->can("quotes.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model($this->modelPrefix . "InvoiceModel");
        /** @var User|null $user */
        $financialDocument = $financialDocumentModel->find(
            $financialDocumentId,
        );

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Invoices.item")]),
                );
        }

        if (!$financialDocumentModel->delete($financialDocument->id)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourceDeleted", [lang("Invoices.item")]),
            );
    }

    /**
     * Deletes multiple salesrep from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can("quotes.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $ids = $this->request->getPost("selects");

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourcesNotSelected", [
                        lang("Invoices.salesrep"),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $financialDocumentModel = model($this->modelPrefix . "InvoiceModel");

        if (!$financialDocumentModel->delete($ids)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourcesDeleted", [lang("Invoices.salesrep")]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $financialDocumentModel = model($this->modelPrefix . "InvoiceModel");
        $validation = \Config\Services::validation();
        $validation->setRules(
            $financialDocumentModel->getValidationRules([
                "only" => [$fieldName, "id"],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with item slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = "-";
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $financialDocumentModel = model(
                $this->modelPrefix . "InvoiceModel",
            );
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $financialDocumentModel
                ->asArray()
                ->select("slug")
                ->like("slug", $slug, "after")
                ->where("id !=", $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, "slug");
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
            // $itsMe = auth()->user()->can('quotes.create') && auth()->id() > 0;
            $userId = auth()->id();

            $users = new UserModel();

            $user = $users->find($userId);

            $groups = setting("AuthGroups.groups");
            asort($groups);

            $searchTerm = $this->request->getGet("term");
            // $searchTerm = $this->request->getPost('company_name');
            $clientModel = new ClientModel();

            if ($user->inGroup("admin", "superadmin", "marketing")) {
                // Search clients matching the term
                $clients = $clientModel
                    ->like("title", $searchTerm)
                    ->orLike("tin", $searchTerm)
                    ->orLike("phone", $searchTerm)
                    ->orderBy("title", "ASC")
                    ->findAll(10); // Limit to 10 results
            } else {
                // Search clients matching the term
                $clients = $clientModel
                    ->where("user_id", $userId)
                    ->groupStart()
                    ->like("title", $searchTerm)
                    ->orLike("tin", $searchTerm)
                    ->orLike("phone", $searchTerm)
                    ->groupEnd()
                    ->orderBy("title", "ASC")
                    ->findAll(10); // Limit to 10 results
            }

            // Prepare response data
            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    "id" => $client->id,
                    "value" => strtoupper(strtolower($client->title)),
                    "tin" => $client->tin,
                    "phone" => $client->phone,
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
            $searchTerm = $this->request->getGet("term");

            $itemModel = new ItemModel();

            // Search clients matching the term
            $items = $itemModel
                ->like("code", $searchTerm)
                ->orLike("title", $searchTerm)
                ->orLike("category_type", $searchTerm)
                ->orderBy("title", "ASC")
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $data[] = [
                    "id" => $i->id,
                    "value" => strtoupper(strtolower($i->title)),
                    "title" => strtoupper(strtolower($i->title)),
                    "code" => $i->code,
                    "unit_price" => $i->price,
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
            $searchTerm = $this->request->getGet("userid");

            $itemModel = new ItemModel();

            // Search clients matching the term
            $items = $itemModel
                ->like("code", $searchTerm)
                ->orLike("title", $searchTerm)
                ->orLike("category_type", $searchTerm)
                ->orderBy("title", "ASC")
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $data[] = [
                    "id" => $i->id,
                    "value" => strtoupper(strtolower($i->title)),
                    "title" => strtoupper(strtolower($i->title)),
                    "itemid" => $i->id,
                    "itemdescription" => $i->title,
                    "itemprice" => $i->price,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    private function getTinyMCE()
    {
        $viewMeta = service("viewMeta");
        $viewMeta->addScript([
            "src" =>
                "https://cdn.tiny.cloud/1/" .
                config("Invoices")->tinymceApiKey .
                "/tinymce/6/tinymce.min.js",
            "referrerpolicy" => "origin",
        ]);
        $script = view("\App\Modules\Invoices\Views\_tinymce", [
            "locale" => $this->request->getLocale(),
            "url" => $this->adminLink . "validateField/content",
        ]);
        $viewMeta->addRawScript($script);
    }

    //
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    // Generate reference number
    public function generateReferenceNumber($type = "quote")
    {
        $db = \Config\Database::connect();
        $currentYear = date("Y");
        $invoiceNumber = "";

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table("financial_document_number_tracker")
            ->where(["type" => $type, "year" => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table("financial_document_number_tracker")
                ->where(["type" => $type, "year" => $currentYear])
                ->update(["last_number" => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table("financial_document_number_tracker")->insert([
                "type" => $type,
                "year" => $currentYear,
                "last_number" => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException("Failed to generate invoice number.");
        }

        // Format the invoice number (e.g., "PRO-2024-001" or "INV-2024-001")
        $prefix = $type === "quote" ? "PI" : "SI";
        $invoiceNumber = sprintf(
            "%s-%d-%03d",
            $prefix,
            $currentYear,
            $newNumber,
        );

        return $invoiceNumber;
    }

    // lastReference

    private function generateNextReferenceNumber($lastReference)
    {
        $currentYear = date("Y");
        $invoicePrefix = "PI"; // Prefix for Quote invoices (e.g., "PI")

        // If there is a last invoice, extract its number
        if ($lastReference) {
            $lastReferenceNumber = $lastReference->reference_number;
            // Extract the numeric part after the year prefix
            $lastParts = explode("-", $lastReferenceNumber);

            // Check if last number is valid and in the same year
            if (count($lastParts) === 3 && $lastParts[1] == $currentYear) {
                $lastNumber = (int) $lastParts[2];
            } else {
                $lastNumber = 0; // If it's the first invoice of the year
            }
        } else {
            $lastNumber = 0; // No invoices yet, start from 0
        }

        // Increment the last number by 1
        $newNumber = $lastNumber + 1;

        // Generate the new invoice number
        return sprintf("%s-%d-%03d", $invoicePrefix, $currentYear, $newNumber);
    }


    /**
     * Load modal for draft quote to pending for approval
     */
    public function showApprovalRequestModal($hashId)
    {
        $currentUserId = intval(auth()->id());
        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();
        $user = $userModel->find($currentUserId);

        if (!$financialDocument || $financialDocument->type !== "quote") {
            return $this->response
                ->setStatusCode(404)
                ->setBody("Proforma Invoice not found.");
        }

        if (!empty($financialDocument->hash_id)) {

            $hash_id = $financialDocument->hash_id;

        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        $agent = $userModel->find($financialDocument->user_id);
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");
        return $this->render($this->viewPrefix . "quote_form_approval_request", [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink,
        ]);
    }


     /**
     * Change draft quote to pending
     */
    public function approvalRequestQuote()
    {
        $hashId = $this->request->getPost("hash_id");

        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();

        if (!$financialDocument) {
            return redirect()
                ->back()
                ->with("error", "Proforma invoice not found.");
        }

        if ($financialDocument->approval_status === "pending") {

            /*
            return redirect()
                ->back()
                ->with("error", "This proforma invoice is already requested for approval.");
                */

                return alert('danger', 'This proforma invoice is already requested for approval.');
                exit();
        }

        $id = $financialDocument->id;
        $referenceNumber = $financialDocument->reference_number;

        $data = [
            "approval_status" => "pending",
        ];

        if ($financialDocumentModel->update($id, $data)) {
           
    
     
     session()->setFlashdata('primary', 'Proforma number '.$referenceNumber.' requested for approval successfully.');

              
        return $this->response->setHeader('HX-Redirect', $this->adminLink)->setStatusCode(200);
   

         
        }

     


            return $this->response->setHeader('HX-Redirect', $this->adminLink)->setStatusCode(200);
    }




    /**
     * Load modal for pending quote
     */
    public function showApprovalModal($hashId)
    {
        $currentUserId = intval(auth()->id());
        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();
        $user = $userModel->find($currentUserId);

        if (!$financialDocument || $financialDocument->type !== "quote") {
            return $this->response
                ->setStatusCode(404)
                ->setBody("Proforma Invoice not found.");
        }

        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id,
        );

        $agent = $userModel->find($financialDocument->user_id);
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");
        return $this->render($this->viewPrefix . "quote_form_approval", [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink,
        ]);
    }

    /**
     * Approve pending quote
     */
    public function approveQuote()
    {
        $hashId = $this->request->getPost("hash_id");

        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel",
        );

        $financialDocument = $financialDocumentModel
            ->where("hash_id", $hashId)
            ->first();

        if (!$financialDocument) {
            return redirect()
                ->back()
                ->with("error", "Proforma invoice not found.");
        }

        if ($financialDocument->approval_status === "approved") {
            return redirect()
                ->back()
                ->with("error", "This proforma invoice is already approved.");
        }

        $id = $financialDocument->id;
        $referenceNumber = $financialDocument->reference_number;

        $data = [
            "approval_status" => "approved",
            "approved_by" => auth()->id(),
            "approved_at" => date("Y-m-d H:i:s"),
        ];

        if ($financialDocumentModel->update($id, $data)) {
            /* return redirect()
                ->to("/admin/proformas")
                ->with("success", "Proforma invoice approved successfully.");*/

    
                 // Set flashdata for the next request
     session()->setFlashdata('primary', 'Proforma number '.$referenceNumber.' approved successfully.');

               // echo 'Hello Biniam';
               // exit();
                // Respond with HX-Redirect header
        return $this->response->setHeader('HX-Redirect', $this->adminLink)->setStatusCode(200);
   

         
        }

     


            return $this->response->setHeader('HX-Redirect', $this->adminLink)->setStatusCode(200);
    }

    /**
     * Update
     */
    public function update($id = null, $data = null): bool
    {
        $record = $this->find($id);

        if ($record && $record->approval_status === "approved") {
            throw new \RuntimeException(
                "Cannot update an approved proforma invoice.",
            );
        }

        return parent::update($id, $data);
    }
}
