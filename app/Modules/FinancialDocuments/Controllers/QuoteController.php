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
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Regions\Models\RegionsModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Banks\Models\BanksModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;
use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Company\Models\CompanyModel;
use App\Modules\Documents\Services\DocumentsService;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Services\DocumentsSettingsService;

class QuoteController extends AdminController
{
    protected $invoiceFilter;
    protected $financialDocumentModel;
    protected $empModel;
    protected $adminLink;
    protected $backLink;
    protected $salesRepFirstName;
    protected $salesRepLastName;
    protected $approvalStatus;
    protected $validUntilDefault;
    protected $financialDocumentType;
    public $today;
    public $now;

    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\FinancialDocuments\Views\\";
    protected $modelPrefix = "App\Modules\FinancialDocuments\Models\\";

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->invoiceFilter = model(
            $this->modelPrefix . "FinancialDocumentFilter"
        );

        $this->financialDocumentModel = new FinancialDocumentModel();
        $this->empModel = new EmployeesModel();

        $this->adminLink = site_url(ADMIN_AREA . "/proformas/");
        $this->backLink = site_url(ADMIN_AREA . "/proformas");
        $this->salesRepFirstName = 0;
        $this->salesRepLastName = 0;
        $this->financialDocumentType = "quote";
        $this->approvalStatus = "draft";
        $this->today = date("Y-m-d");
        $this->now = date("Y-m-d H:i:s");
        $this->validUntilDefault = date("Y-m-d", strtotime("+7 days"));
    }

    /**
     * Displays a list of quotes.
     */
    public function list()
    {
        $itsMe = auth()->user()->can("quotes.list") && auth()->id() > 0;
        $userId = auth()->id();

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $creators_list = $financialDocumentModel->getCreatorsWithNames();

        $users = new UserModel();
        $user = $users->find($userId);

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can("quotes.list");
        $hasAllAccess = $currentUser->can("quotes.all_access");

        $groups = setting("AuthGroups.groups");
        asort($groups);

        if (!$hasListPermission && !$hasAllAccess && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // Fetch proforma invoices based on user role and status
        $financialDocuments = $financialDocumentModel->getQuotesByUser2(
            $userId
        );

        $todaySum = $financialDocumentModel->sumFinancialDocumentTodayByUser(
            $userId,
            "quote"
        );

        if ($hasListPermission && $hasAllAccess) {
            $todaySum = $financialDocumentModel->sumFinancialDocumentToday(
                "quote"
            );

            $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
                "quote"
            );

            $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
                "quote"
            );
        } else {
            $todaySum = $financialDocumentModel->sumFinancialDocumentTodayByUser(
                $userId,
                "quote"
            );

            $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7DaysByUser(
                $userId,
                "quote"
            );

            $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30DaysByUser(
                $userId,
                "quote"
            );
        }

        $salesRepFirstName = esc($user->first_name);
        $salesRepLastName = esc($user->last_name);

        $view = $this->request->is("post")
            ? $this->viewPrefix . "quotes/_table"
            : $this->viewPrefix . "quotes/list";
        $data = [
            "financialDocuments" => $financialDocuments,
            "salesRepFirstName" => $salesRepFirstName,
            "salesRepLastName " => $salesRepLastName,
            "todaySum" => $todaySum,
            "past7DaysSum" => $past7DaysSum,
            "past30DaysSum" => $past30DaysSum,
            "creators_list" => $creators_list,
            "groups" => $groups,
            "itsMe" => $itsMe
        ];
        return $this->render($view, $data);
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
            $this->modelPrefix . "FinancialDocumentModel"
        );
        $financialDocument = new FinancialDocument();

        $bankModel = new BanksModel();
        // Fetch all banks
        $banks = $bankModel->orderBy("name", "ASC")->findAll();

        // Get the latest quote reference number (for the current year)
        $lastReferenceNumber = $financialDocumentModel
            ->select("reference_number")
            ->where("type", "quote")
            ->orderBy("id", "DESC")
            ->first();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber
        );

        $hash_id = $this->generateUniqueHashId();

        $offerValidityOptions = $financialDocumentModel->getOfferValidityOptions();

        $view = $this->viewPrefix . "quotes/form";
        $data = [
            "financialDocument" => $financialDocument,
            "hash_id" => $hash_id,
            "reference_number" => $referenceNumber,
            "offerValidityOptions" => $offerValidityOptions,
            "banks" => $banks,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        return $this->render($view, $data);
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
        $hasListPermission = $currentUser->can("quotes.list");
        $hasAllAccess = $currentUser->can("quotes.all_access");

        if (!auth()->user()->can("quotes.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $bankModel = new BanksModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("FinancialDocuments.quote")
                    ])
                );
        }

        // We check if the current user is assigned as the supervisor for the document creator
        $supervisor = $this->empModel->checkIsSupervisor(
            $financialDocument->user_id,
            $currentUserId
        );

        $user = $userModel->find($currentUserId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("quotes.view") &&
            intval($financialDocument->user_id) === $currentUserId;

        /*   if (
            !$user->inGroup('admin', 'superadmin', 'marketing', 'manager', 'general_manager') &&
            !$itsMe && !$supervisor
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        */

        if (!$hasListPermission && !$hasAllAccess && !$itsMe && !$supervisor) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $quoteType = ["quote"];

        // Check if the type is a quote
        $itsQuote = in_array($financialDocument->type, $quoteType);

        // Check if quote
        if (!$itsQuote) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("FinancialDocuments.notQuote"));
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id
        );

        // Get agent details
        $agent = $userModel->find($financialDocument->user_id);

        // Get approved by information
        $approver = $userModel->find($financialDocument->approved_by);

        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        // Load company-level documents selected as "used on proforma" and
        // make them available to the view as Gmail-style attachments.
        $proformaAttachments = [];

        try {
            $documentsSettingsService = new DocumentsSettingsService();
            $usedOnProforma = $documentsSettingsService->get(
                "is_used_on_proforma"
            );

            if (!empty($usedOnProforma)) {
                $documentTypeModel = new DocumentTypeModel();

                // Find the document types whose hash_id is selected in settings
                $selectedTypes = $documentTypeModel
                    ->whereIn("hash_id", $usedOnProforma)
                    ->findAll();

                if (!empty($selectedTypes)) {
                    $companyModel = new CompanyModel();
                    $company = $companyModel->first();

                    if ($company) {
                        $documentsService = new DocumentsService();

                        foreach ($selectedTypes as $type) {
                            $docs = $documentsService->getDocumentsFor(
                                "company_informations",
                                (int) $company->id,
                                (int) $type->id
                            );

                            if (!empty($docs)) {
                                $proformaAttachments = array_merge(
                                    $proformaAttachments,
                                    $docs
                                );
                            }
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // If anything fails, just show no attachments
            $proformaAttachments = [];
        }

        helper("form");

        $view = $this->viewPrefix . "quotes/show";
        $data = [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "approver" => $approver,
            "supervisor" => $supervisor,
            "client" => $client,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
            "proformaAttachments" => $proformaAttachments
        ];
        return $this->render($view, $data);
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

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $bankModel = new BanksModel();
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
                        lang("FinancialDocuments.quote")
                    ])
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $itsMe =
            auth()->user()->can("quotes.edit") &&
            intval($financialDocument->user_id) === $currentUserId &&
            $financialDocument->approval_status === "draft";

        // Check if the status is on draft status and group level
        if (!$user->inGroup("superadmin") && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        if (
            !$user->inGroup("superadmin") &&
            $financialDocument->approval_status === "approved"
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with(
                    "error",
                    lang(
                        "FinancialDocuments.notAuthorizedToUpdatedAlreadyApprovedQuote"
                    )
                );
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id
        );

        // Assigned HashId
        if (!empty($financialDocument->reference_number)) {
            $referenceNumber = $financialDocument->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $financialDocumentModel
                ->select("reference_number")
                ->where("type", "quote")
                ->orderBy("id", "DESC") // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber
            );
        }

        // Get agent details
        $agent = $userModel->find($financialDocument->user_id);

        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        // Get bank details
        $banks = $bankModel->orderBy("name", "ASC")->findAll();

        $offerValidityOptions = $financialDocumentModel->getOfferValidityOptions();

        helper("form");

        $view = $this->viewPrefix . "quotes/form";
        $data = [
            "hash_id" => $hash_id,
            "reference_number" => $referenceNumber,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "banks" => $banks,
            "offerValidityOptions" => $offerValidityOptions,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];
        return $this->render($view, $data);
    }

    /**
     * Duplicates an existing Proforma Invoice (quote) and its associated items.
     *
     * This method:
     * 1. Validates the provided invoice ID.
     * 2. Retrieves the original proforma invoice and its line items.
     * 3. Generates a new unique reference number for the duplicated invoice.
     * 4. Inserts a new invoice record into the database, copying relevant fields.
     * 5. Duplicates each item from the original invoice, linking them to the new invoice.
     * 6. Uses a database transaction to ensure atomicity (rollback on failure).
     *
     * Redirects the user to the newly created invoice’s edit page if successful,
     * or back to the proformas list page with an error message if any step fails.
     *
     * @param int|null $originalId The ID of the original proforma invoice to duplicate.
     * @return \CodeIgniter\HTTP\RedirectResponse
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the original invoice is not found.
     */

    public function duplicate($originalId = null)
    {
        if ($originalId === null) {
            return redirect()
                ->to("/admin/proformas")
                ->with("error", "Invalid Invoice ID.");
        }

        // 1. Load Models
        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $db = \Config\Database::connect();

        // 2. Fetch Original Invoice Data
        $originalInvoice = $financialDocumentModel->find($originalId);

        if (!$originalInvoice) {
            // Use CodeIgniter's 404 exception for better error handling
            throw PageNotFoundException::forPageNotFound(
                "Proforma invoice not found."
            );
        }

        // 3. Fetch Original Invoice Items
        $originalItems = $financialDocumentItemModel
            ->where("financial_document_id", $originalId)
            ->findAll();

        $referenceNumber = $this->generateReferenceNumber(
            $this->financialDocumentType
        );

        // --- Start Transaction ---
        $db->transStart();

        // 4. Prepare and Insert New Invoice Header
        $newInvoiceData = $originalInvoice;
        unset($newInvoiceData->id);
        $newInvoiceData->client_id = $originalInvoice->client_id;
        $newInvoiceData->bank_id = null;
        $newInvoiceData->reference_number = $referenceNumber;
        $newInvoiceData->issue_date = $this->today;
        $newInvoiceData->status = $this->approvalStatus;
        $newInvoiceData->type = $this->financialDocumentType;
        $newInvoiceData->created_at = $this->now;

        $hash_id = $this->generateUniqueHashId();

        $invoiceDataForDuplicate = [
            "hash_id" => $hash_id,
            "user_id" => auth()->id(),
            "type" => $this->financialDocumentType,
            "approval_status" => $this->approvalStatus,
            "client_id" => $originalInvoice->client_id,
            "bank_id" => null,
            "issue_date" => $this->today,
            "valid_until" => $this->validUntilDefault,
            "reference_number" => $referenceNumber,
            "sub_total_amount" => $originalInvoice->sub_total_amount,
            "tax_amount" => $originalInvoice->tax_amount,
            "grand_total_amount" => $originalInvoice->grand_total_amount,
            "payment_method" => $originalInvoice->payment_method,
            "offer_validity" => $originalInvoice->offer_validity,
            "delivery_time" => $originalInvoice->delivery_time,
            "warranty_period" => $originalInvoice->warranty_period,
            "after_sales_service_text" =>
                $originalInvoice->after_sales_service_text,
            "training_text" => $originalInvoice->training_text,
            "price_condition" => $originalInvoice->price_condition,
            "manufacturer" => $originalInvoice->manufacturer,
            "country_of_origin" => $originalInvoice->country_of_origin,
            "year_of_manufacture" => $originalInvoice->year_of_manufacture,
            "created_by" => auth()->id(),
            "created_at" => $this->now,
            "updated_at" => $this->now
        ];

        $newFinancialDocumentId = $financialDocumentModel->insert(
            $invoiceDataForDuplicate,
            true
        ); // Insert and get new ID

        // Check if header insertion was successful before proceeding
        if (!$newFinancialDocumentId) {
            $db->transRollback(); // Rollback transaction
            log_message(
                "error",
                "Failed to insert new invoice header during copy for original ID: " .
                    $originalId
            );
            return redirect()
                ->to("/admin/proformas")
                ->with("error", "Failed to copy proforma header.");
        }

        // 5. Prepare and insert new proforma items
        $newItemsData = [];

        if (!empty($originalItems)) {
            $newItemsData = [];

            foreach ($originalItems as $item) {
                $newItem = $item;
                unset($newItem["id"]);
                $newItem["financial_document_id"] = $newFinancialDocumentId; // Set the NEW invoice ID
                $newItemsData[] = $newItem;
            }

            if (!$financialDocumentItemModel->upsert($newItemsData)) {
                $db->transRollback(); // Rollback transaction
                log_message(
                    "error",
                    "Failed to insert new proforma items during copy for new proforma ID: " .
                        $newInvoiceId
                );
                return redirect()
                    ->to("/admin/proformas")
                    ->with("error", "Failed to copy proforma items.");
            }
        }

        // --- Complete Transaction ---
        $db->transComplete();

        // 6. Check Transaction Status and Redirect
        if ($db->transStatus() === false) {
            log_message(
                "error",
                "Transaction failed during invoice copy for original ID: " .
                    $originalId
            );
            return redirect()
                ->to("/admin/proformas")
                ->with(
                    "error",
                    "Failed to copy proforma due to a database error."
                );
        } else {
            return redirect()
                ->to("/admin/proformas/edit/" . $hash_id)
                ->with(
                    "primary",
                    "Proforma copied successfully. You are now editing the new copy."
                );
        }
    }

    public function save()
    {
        // Gather invoice data
        $financialDocumentId = $this->request->getPost("id");
        $financialDocumentHashId = $this->request->getPost("hash_id");

        $currentUrl = $this->adminLink . ($financialDocumentId ?: "new");
        $currentEditUrl =
            $this->adminLink . ("edit/" . $financialDocumentHashId ?: "new");

        if (!auth()->user()->can("quotes.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument =
            $financialDocumentId !== null
                ? $financialDocumentModel->find($financialDocumentId)
                : new FinancialDocument();

        // Load request data
        $requestData = $this->request->getPost();

        $validUntil = $this->request->getPost("valid_until");
        $clientId = $this->request->getPost("client_id");
        $bankId = $this->request->getPost("bank_id");
        $bankId = !empty($bankId) ? $bankId : null;

        $subTotal = $this->request->getPost("sub_total_amount");
        $taxAmount = $this->request->getPost("tax_amount");
        $grandTotal = $this->request->getPost("grand_total_amount");
        $deliveryTime = $this->request->getPost("delivery_time");
        $paymentMethod = $this->request->getPost("payment_method");
        $warrantyPeriod = $this->request->getPost("warranty_period");
        $afterSalesServiceText = $this->request->getPost(
            "after_sales_service_text"
        );
        $paymentTerms = $this->request->getPost("payment_terms");

        // Load input from the request
        $offerValidity = $this->request->getPost("offer_validity");
        $issueDate = $this->request->getPost("issue_date");

        // Calculate "Valid Until" date
        if (!empty($offerValidity) && !empty($issueDate)) {
            $validUntilDate = date(
                "Y-m-d",
                strtotime("+$offerValidity days", strtotime($issueDate))
            );
        } else {
            $validUntilDate = null;
        }

        $priceCondition = $this->request->getPost("price_condition");
        $manufacturer = $this->request->getPost("manufacturer");
        $countryOfOrigin = $this->request->getPost("country_of_origin");
        $yearOfManufacture = $this->request->getPost("year_of_manufacture");

        $trainingText = $this->request->getPost("training_text");

        $itemIdArray = $this->request->getPost("itemid");
        $type = "quote";
        $approvalStatus = "draft";

        $validation = \Config\Services::validation();

        // IMPORTANT: Your validation has issues - itemquantity is required|integer but you're using decimals
        $validationRules = [
            "client_id" => [
                "label" => lang("FinancialDocuments.labelCompanyOrPersonId"),
                "rules" => "required|integer"
            ],
            "company_name" => [
                "label" => lang("FinancialDocuments.labelCompanyOrPersonName"),
                "rules" => "required"
            ],
            "bank_id" => [
                "label" => "Bank ID",
                "rules" => "permit_empty|integer"
            ],
            "issue_date" => [
                "label" => lang("FinancialDocuments.labelQuoteDate"),
                "rules" => "required|valid_date[Y-m-d]"
            ],
            "reference_number" => [
                "label" => lang(
                    "FinancialDocuments.labelQuoteReferenceNumberPlaceholder"
                ),
                "rules" => "required"
            ],
            "valid_until" => [
                "label" => lang("FinancialDocuments.labelQuoteValidUntil"),
                "rules" => "permit_empty|valid_date[Y-m-d]"
            ],
            "itemid.*" => [
                "label" => lang("FinancialDocuments.labelItemId"),
                "rules" => "permit_empty|integer"
            ],
            "itemdescription.*" => [
                "label" => lang("FinancialDocuments.labelItemDescription"),
                "rules" => "required"
            ],
            "itemquantity.*" => [
                "label" => lang("FinancialDocuments.labelItemQuantity"),
                "rules" => "required|numeric|greater_than[0]"
            ],
            "itemprice.*" => [
                "label" => lang("FinancialDocuments.labelItemUnitPrice"),
                "rules" => "required|decimal|greater_than[0]"
            ],
            "line_total.*" => [
                "label" => lang("FinancialDocuments.labelItemLineTotal"),
                "rules" => "required|decimal|greater_than[0]"
            ],
            "sub_total_amount" => [
                "label" => lang("FinancialDocuments.labelInvoiceSubTotal"),
                "rules" => "required|decimal|greater_than[0]"
            ],
            "grand_total_amount" => [
                "label" => "grand total amount",
                "rules" => "required|decimal"
            ],
            "offer_validity" => [
                "label" => "Offer validity",
                "rules" => "required"
            ],
            "delivery_time" => [
                "label" => "Delivery time",
                "rules" => "required"
            ],
            "payment_method" => [
                "label" => "Payment method",
                "rules" => "required"
            ],
            "payment_terms" => [
                "label" => "Payment terms",
                "rules" => "required"
            ],
            "warranty_period" => [
                "label" => "Warranty period",
                "rules" => "required"
            ]
        ];

        if (!$this->validate($validationRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert("danger", "$message");
            }
            exit();
        }

        $db = \Config\Database::connect();
        $db->transStart(); // Start transaction

        try {
            // Handle create and update
            if (!empty($requestData["id"])) {
                // Update existing invoice
                $financialDocumentId = $requestData["id"];
                $hash_id = $requestData["hash_id"];
                $financialDocument->fill($this->request->getPost());
                $financialDocument->bank_id = $bankId;
                $financialDocument->grand_total_amount = $subTotal + $taxAmount;
                $financialDocument->payment_terms = $paymentTerms;

            // Header update
            if ($financialDocument->hasChanged()) {
                if (!$financialDocumentModel->save($financialDocument)) {
                    throw new \RuntimeException(
                        "Failed to update invoice header: " . implode(', ', $financialDocumentModel->errors() ?: ['unknown validation error'])
                    );
                }
            }



            } else {
                $hash_id = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);

                // Extract main invoice data
                $invoiceData = [
                    "hash_id" => $hash_id,
                    "user_id" => auth()->id(),
                    "type" => $type,
                    "approval_status" => $approvalStatus,
                    "client_id" => $clientId,
                    "bank_id" => $bankId,
                    "issue_date" => $issueDate,
                    "valid_until" => $validUntilDate,
                    "reference_number" => $referenceNumber,
                    "sub_total_amount" => $subTotal,
                    "tax_amount" => $taxAmount,
                    "net_amount"         => $subTotal + $taxAmount,
                    "grand_total_amount" => $grandTotal,
                    "payment_method" => $paymentMethod,
                    "payment_terms" => $paymentTerms, // ADDED: This was missing!
                    "offer_validity" => $offerValidity,
                    "delivery_time" => $deliveryTime,
                    "warranty_period" => $warrantyPeriod,
                    "after_sales_service_text" => $afterSalesServiceText,
                    "training_text" => $trainingText,
                    "price_condition" => $priceCondition,
                    "manufacturer" => $manufacturer,
                    "country_of_origin" => $countryOfOrigin,
                    "year_of_manufacture" => $yearOfManufacture,
                    "created_by" => auth()->id(),
                    "created_at" => date("Y-m-d H:i:s"),
                    "updated_at" => date("Y-m-d H:i:s")
                ];

                $financialDocumentId = $financialDocumentModel->insert(
                    $invoiceData,
                    true
                );

                if (!$financialDocumentId) {
                    throw new \RuntimeException(
                        "Failed to save invoice header: " . implode(', ', $financialDocumentModel->errors() ?: ['unknown validation error'])
                    );
                }


            }

                // Inside save() method, update the item processing loop:
                if (!empty($requestData["itemdescription"])) {
                    // Delete existing items
                    $financialDocumentItemModel
                        ->where("financial_document_id", $financialDocumentId)
                        ->delete();

                    foreach ($requestData["itemdescription"] as $index => $description) {
                        // Sanitize item_id: set to NULL if empty to satisfy foreign keys
                        $itemId = !empty($requestData["itemid"][$index]) ? $requestData["itemid"][$index] : null;
                        
                        // Sanitize tax_rate_id
                        $taxRateId = !empty($requestData["itemdefaulttaxrateid"][$index]) ? $requestData["itemdefaulttaxrateid"][$index] : null;

                        // Item insert
                        $itemData = [
                            "financial_document_id" => $financialDocumentId,
                            "item_id"                => $itemId,
                            "item_description"       => $description,
                            "unit_price"             => $requestData["itemprice"][$index],
                            "quantity"               => $requestData["itemquantity"][$index],
                            "line_amount"            => $requestData["line_total"][$index],
                            "tax_rate_id"            => $taxRateId,
                            "tax_rate"               => $requestData["itemdefaulttaxrateamount"][$index] ?? 0.15,
                            "tax_amount"             => $requestData["line_tax_amount"][$index] ?? 0.00, // ADD
                            "line_tax_amount"        => $requestData["line_tax_amount"][$index] ?? 0.00,
                            "line_total_amount"      => $requestData["line_total"][$index], // ADD — confirm vs. line_amount
                        ];

                        $financialDocumentItemModel->insert($itemData);
                    }
                }

            // Complete the transaction
            $db->transComplete();

            // Check transaction status
            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    "Transaction failed. Please check your database connection and foreign key constraints."
                );
            }

            session()->setFlashdata(
                "primary",
                lang("Bonfire.resourceSaved", [
                    lang("FinancialDocuments.quote")
                ])
            );

            return $this->response
                ->setHeader(
                    "HX-Redirect",
                    $this->adminLink . "edit/" . $hash_id
                )
                ->setStatusCode(200);
            } catch (\Exception $e) {
                // Rollback the transaction
                $db->transRollback();
                
                // Get the actual database error if available
                $dbError = '';
                if (isset($db)) {
                    $dbError = $db->error();
                    log_message('error', 'Database error: ' . print_r($dbError, true));
                }
                
                // Log everything for debugging
                log_message('error', 'Transaction failed: ' . $e->getMessage());
                log_message('error', 'Stack trace: ' . $e->getTraceAsString());
                log_message('error', 'Last query: ' . $db->getLastQuery());
                
                // Return a proper error response
                $errorMsg = "Error: " . $e->getMessage();
                if (!empty($dbError['message'])) {
                    $errorMsg .= "\nDB Error: " . $dbError['message'];
                }
                
                echo alert("danger", $errorMsg);
                exit();
            }
    }

    
    /**
     * Display the "print quote" form.
     */
    public function print($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can("quotes.view")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $bankModel = new BanksModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("FinancialDocuments.quote")
                    ])
                );
        }

        $user = $userModel->find($currentUserId);
        $groups = setting("AuthGroups.groups");
        asort($groups);

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can("quotes.list");
        $hasAllAccess = $currentUser->can("quotes.all_access");

        $itsMe =
            auth()->user()->can("quotes.view") &&
            intval($financialDocument->user_id) === $currentUserId;

        if (!$hasListPermission && !$hasAllAccess && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // If not approved yet, print will not show
        if ($financialDocument->approval_status !== "approved") {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("FinancialDocuments.notAuthorizedToPrint")
                );
        }

        // Assigned HashId
        if (!empty($financialDocument->hash_id)) {
            $hash_id = $financialDocument->hash_id;
        } else {
            // Generate a new hash_id
            $hash_id = $this->generateUniqueHashId();
        }

        $items = $financialDocumentItemModel->getItemsByDocumentId(
            $financialDocument->id
        );

        // Get agent details
        $agent = $userModel->find($financialDocument->user_id);

        $approvedBy = $financialDocument->approved_by ?? 0; // Using null coalescing operator

        // Get approved by information
        $approver = $userModel->find($approvedBy);

        //  Get client details
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");

        $view = $this->viewPrefix . "quotes/print";
        $data = [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "approver" => $approver,
            "client" => $client,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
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
            $financialDocumentId
        );

        if ($financialDocument === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [lang("Invoices.item")])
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
                lang("Bonfire.resourceDeleted", [lang("Invoices.item")])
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
                        lang("Invoices.salesrep")
                    ])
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
                lang("Bonfire.resourcesDeleted", [lang("Invoices.salesrep")])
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
                "only" => [$fieldName, "id"]
            ])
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
                $this->modelPrefix . "InvoiceModel"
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

    /**
     * Flatten an array of objects into a flat array of values.
     */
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
            $clientModel = new ClientModel();

            if (
                $user->inGroup(
                    "admin",
                    "superadmin",
                    "marketing",
                    "customersupport"
                )
            ) {
                // Search clients matching the term
                $clients = $clientModel->searchClients($searchTerm);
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
                    "value" => mb_strtoupper(strtolower(trim($client->title))),
                    "title" =>
                        mb_strtoupper(strtolower(trim($client->title))) .
                        " " .
                        $client->phone,
                    "tin" => $client->tin,
                    "phone" => $client->phone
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
            $taxRateModel = new TaxRatesModel();

            // Search clients matching the term
            $items = $itemModel->searchItems($searchTerm);

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $taxRate = null;
                // Retrieve the tax rate from the tax_rates table
                if (!empty($i->default_tax_rate_id)) {
                    $taxRate = $taxRateModel->find($i->default_tax_rate_id);
                }

                $itemValue =
                    $i->code . " | " . strtoupper(strtolower($i->title));
                $itemValue = strtoupper(strtolower($itemValue));
                $title = strtoupper(strtolower($i->title));
                $code = $i->code;
                $sellingPrice = $i->price;
                $rateId = $i->default_tax_rate_id;

                $itemValueNew =
                    $i->code . " - " . strtoupper(strtolower($i->title));

                $data[] = [
                    "id" => $i->id,
                    "value" => $itemValueNew,
                    "title" => $title,
                    "code" => $code,
                    "unit_price" => $sellingPrice,
                    "default_tax_rate_id" => $rateId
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
            $taxRateModel = new TaxRatesModel();

            // Search items matching the term
            $items = $itemModel
                ->where("code", $searchTerm)
                ->orderBy("title", "ASC")
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $i) {
                $taxRate = null;
                // Retrieve the tax rate from the tax_rates table
                if (!empty($i->default_tax_rate_id)) {
                    $taxRate = $taxRateModel->find($i->default_tax_rate_id);
                }

                $itemId = esc($i->id);
                $defaultTaxRateId = esc($i->default_tax_rate_id);
                $itemTitle = strtoupper(strtolower(esc($i->title)));
                $itemPrice = esc($i->price);
                $itemQuantity = 1;
                $itemLineTotal = $itemPrice * $itemQuantity;

                if ($itemPrice === null || $itemPrice == 0.0) {
                    $itemPrice = "1.00"; // Set default price
                }

                $data[] = [
                    "id" => $itemId,
                    "value" => $itemTitle,
                    "title" => $itemTitle,
                    "itemid" => $itemId,
                    "itemdescription" => $itemTitle,
                    "itemprice" => $itemPrice,
                    "itemquantity" => $itemQuantity,
                    "line_total" => $itemLineTotal,
                    "itemlinetotal" => $itemLineTotal,
                    "itemdefaulttaxrateid" => $defaultTaxRateId,
                    "itemdefaulttaxrateamount" => $taxRate
                        ? $taxRate->rate / 100
                        : 0 // Use tax rate or default to 0
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Get TinyMCE configuration
     */
    private function getTinyMCE()
    {
        $viewMeta = service("viewMeta");
        $viewMeta->addScript([
            "src" =>
                "https://cdn.tiny.cloud/1/" .
                config("Invoices")->tinymceApiKey .
                "/tinymce/6/tinymce.min.js",
            "referrerpolicy" => "origin"
        ]);
        $script = view("\App\Modules\Invoices\Views\_tinymce", [
            "locale" => $this->request->getLocale(),
            "url" => $this->adminLink . "validateField/content"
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

    /**
     * Generate reference number
     */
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
                "last_number" => $newNumber
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException("Failed to generate invoice number.");
        }

        // Format the invoice number (e.g., "PRO-2024-001" or "INV-2024-001")
        $prefix = $type === "quote" ? "PI" : "SI";
        $invoiceNumber = sprintf(
            "%s-%d-%04d",
            $prefix,
            $currentYear,
            $newNumber
        );

        return $invoiceNumber;
    }

    /**
     * Generate next reference number
     */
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
        return sprintf("%s-%d-%04d", $invoicePrefix, $currentYear, $newNumber);
    }

    /**
     * Load modal for draft quote to pending for approval
     */
    public function showApprovalRequestModal($hashId)
    {
        $currentUserId = intval(auth()->id());
        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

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
            $financialDocument->id
        );

        $agent = $userModel->find($financialDocument->user_id);
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");
        $view = $this->viewPrefix . "quotes/form_approval_request";
        $data = [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Load modal for return to draft request
     */
    public function showReturnToDraftRequestModal($hashId)
    {
        $currentUserId = intval(auth()->id());
        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);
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
            $financialDocument->id
        );

        $agent = $userModel->find($financialDocument->user_id);
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");

        $view = $this->viewPrefix . "quotes/form_return_to_draft_request";
        $data = [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Change draft quote to pending
     */
    public function returnToDraftRequestQuote(): ResponseInterface
    {
        // Get the hash_id from POST
        $hashId = $this->request->getPost("hash_id");

        // Validate input
        if (empty($hashId)) {
            return $this->response->setStatusCode(400)->setJSON([
                "status" => "error",
                "message" => "Invalid or missing hash_id."
            ]);
        }

        // Load the model
        $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        // Fetch the quote by hash_id
        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

        // Check if the document exists
        if (!$financialDocument) {
            log_message(
                "error",
                "Proforma invoice not found for hash_id: " . $hashId
            );
            return $this->response->setStatusCode(404)->setJSON([
                "status" => "error",
                "message" => "Proforma invoice not found."
            ]);
        }

        // Check if already in draft status
        if ($financialDocument->approval_status === "draft") {
            return $this->response->setStatusCode(400)->setJSON([
                "status" => "error",
                "message" =>
                    "This proforma invoice is already in draft status.",
                "redirect" => $this->adminLink
            ]);
        }

        // Prepare data for update
        $id = $financialDocument->id;
        $referenceNumber = $financialDocument->reference_number;
        $data = [
            "approval_status" => "draft",
            "updated_at" => $this->now
        ];

        // Attempt to update the document
        try {
            if ($financialDocumentModel->update($id, $data)) {
                // Set success flashdata
                session()->setFlashdata(
                    "primary",
                    "Proforma number {$referenceNumber} returned to draft successfully."
                );

                // Return HTMX-compatible response
                return $this->response->setStatusCode(200)->setJSON([
                    "status" => "success",
                    "message" => "Proforma number {$referenceNumber} returned to draft successfully.",
                    "redirect" => $this->adminLink
                ]);
            } else {
                log_message(
                    "error",
                    "Failed to update proforma invoice ID: " . $id
                );
                return $this->response->setStatusCode(500)->setJSON([
                    "status" => "error",
                    "message" => "Failed to update proforma invoice."
                ]);
            }
        } catch (\Exception $e) {
            log_message(
                "error",
                "Exception updating proforma invoice ID: " .
                    $id .
                    " - " .
                    $e->getMessage()
            );
            return $this->response->setStatusCode(500)->setJSON([
                "status" => "error",
                "message" =>
                    "An error occurred while updating the proforma invoice."
            ]);
        }
    }

    /**
     * Change draft quote to pending
     */
    public function approvalRequestQuote()
    {
        $hashId = $this->request->getPost("hash_id");

        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

        if (!$financialDocument) {
            return redirect()
                ->back()
                ->with("error", "Proforma invoice not found.");
        }

        if ($financialDocument->approval_status === "pending") {
            return alert(
                "danger",
                "This proforma invoice is already requested for approval."
            );
            exit();
        }

        $id = $financialDocument->id;
        $referenceNumber = $financialDocument->reference_number;

        $data = [
            "approval_status" => "pending"
        ];

        if ($financialDocumentModel->update($id, $data)) {
            session()->setFlashdata(
                "primary",
                "Proforma number " .
                    $referenceNumber .
                    " requested for approval successfully."
            );

            return $this->response
                ->setHeader("HX-Redirect", $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader("HX-Redirect", $this->adminLink)
            ->setStatusCode(200);
    }

    /**
     * Load modal for pending quote
     */
    public function showApprovalModal($hashId)
    {
        $currentUserId = intval(auth()->id());
        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $userModel = new UserModel();
        $clientModel = new ClientModel();
        $financialDocumentItemModel = new FinancialDocumentItemModel();
        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);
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
            $financialDocument->id
        );

        $agent = $userModel->find($financialDocument->user_id);
        $client = $clientModel->find($financialDocument->client_id);

        helper("form");
        $view = $this->viewPrefix . "quotes/form_approval";
        $data = [
            "hash_id" => $hash_id,
            "financialDocument" => $financialDocument,
            "items" => $items,
            "agent" => $agent,
            "client" => $client,
            "adminLink" => $this->adminLink
        ];

        return $this->render($view, $data);
    }

    /**
     * Approve pending quote
     */
    public function approveQuote()
    {
        $hashId = $this->request->getPost("hash_id");

        $financialDocumentModel = $financialDocumentModel = model(
            $this->modelPrefix . "FinancialDocumentModel"
        );

        $financialDocument = $financialDocumentModel->getQuoteByHashId($hashId);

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
            "approved_at" => date("Y-m-d H:i:s")
        ];

        if ($financialDocumentModel->update($id, $data)) {
            // Set flashdata for the next request
            session()->setFlashdata(
                "primary",
                "Proforma number " .
                    $referenceNumber .
                    " approved successfully."
            );

            return $this->response
                ->setHeader("HX-Redirect", $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader("HX-Redirect", $this->adminLink)
            ->setStatusCode(200);
    }

    /**
     * Update
     */
    public function update($id = null, $data = null): bool
    {
        $record = $this->find($id);

        if ($record && $record->approval_status === "approved") {
            throw new \RuntimeException(
                "Cannot update an approved proforma invoice."
            );
        }

        return parent::update($id, $data);
    }
}
