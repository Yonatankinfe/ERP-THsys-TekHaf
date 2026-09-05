<?php
namespace App\Modules\FinancialDocuments\Services;

use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;
use App\Modules\FinancialDocuments\Constants\QuoteStatus;
use App\Modules\FinancialDocuments\Entities\FinancialDocument;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\TaxRates\Models\TaxRatesModel;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Users\Models\UserModel;
use CodeIgniter\I18n\Time;
use Exception;

class QuoteService
{
    private FinancialDocumentModel $fdModel;
    private FinancialDocumentItemModel $fdItemModel;
    private ClientModel $clientModel;
    private EmployeesModel $employeeModel;
    private UserModel $userModel;
    private ItemModel $itemModel;
    private TaxRatesModel $taxRateModel;

    public function __construct(
        FinancialDocumentModel $fdModel,
        FinancialDocumentItemModel $fdItemModel,
        ClientModel $clientModel,
        UserModel $userModel,
        EmployeesModel $employeeModel,
        ItemModel $itemModel,
        TaxRatesModel $taxRateModel,
    ) {
        $this->fdModel = $fdModel;
        $this->fdItemModel = $fdItemModel;
        $this->clientModel = $clientModel;
        $this->userModel = $userModel;
        $this->employeeModel = $employeeModel;
        $this->itemModel = $itemModel;
        $this->taxRateModel = $taxRateModel;
    }

/**
 * Get filtered quotes for DataTables
 * Using the same pattern as GRV with proper JOIN and GROUP BY
 */
public function getFilteredQuotes(array $filters): array
{
    // Start builder with select to avoid column conflicts
    $builder = $this->fdModel;
    
    $userId = auth()->id();    

    $user = $this->userModel->find($userId);

    $currentUser = auth()->user();
    $hasListPermission = $currentUser->can("quotes.list");
    $hasAllAccess = $currentUser->can("quotes.all_access");



    $builder->select("
        financial_documents.*, 
        CONCAT(clients.title, 
        CASE 
        WHEN banks.name IS NOT NULL 
        THEN CONCAT(' (', banks.name, ')') 
        ELSE '' 
        END
        ) AS client_with_bank
        ");

        // Join with the clients table to get the client name (title)
    $builder->join(
        "clients",
        "clients.id = financial_documents.client_id",
        "left"
    );

        // Join with the banks table to get the bank name
    $builder->join(
        "banks",
        "banks.id = financial_documents.bank_id",
        "left"
    );  

        // Check user role and filter records accordingly
    if ($hasListPermission && $hasAllAccess) {
            // Admin, Superadmin, or Marketing: Get pending and approved quotes
        $builder
        ->where("financial_documents.type", "quote")
        ->groupStart()
        ->whereIn("financial_documents.approval_status", [
            "pending",
            "approved"
        ])
                ->orWhere("financial_documents.user_id", $userId) // Explicitly specify financial_documents.user_id
                ->groupEnd();
            } else {
            // For other users: Get all quotes for the logged-in user
                $builder
                ->where("financial_documents.type", "quote")
                ->where("financial_documents.user_id", $userId);
            }              


    /*
    $builder = $this->fdModel
        ->select('financial_documents.*')
        ->where('financial_documents.type', 'quote')  // Specify table
        ->where('financial_documents.deleted_at', null);  // Specify table

        */

    // Apply date filters
        if (!empty($filters['start_date'])) {
            $builder->where('financial_documents.issue_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('financial_documents.issue_date <=', $filters['end_date']);
        }

    // Status filter
        if (!empty($filters['approval_status'])) {
            $builder->where('financial_documents.approval_status', $filters['approval_status']);
        }

    // Client filter
        if (!empty($filters['client_id'])) {
            $builder->where('financial_documents.client_id', $filters['client_id']);
        }

    // Created by filter
        if (!empty($filters['created_by'])) {
            $builder->where('financial_documents.user_id', $filters['created_by']);
        }

    // Reference number filter
        if (!empty($filters['reference_number'])) {
            $builder->like('financial_documents.reference_number', $filters['reference_number']);
        }

    // ============================================================
    // ENHANCED SEARCH - Proper table prefixes
    // ============================================================
        if (!empty($filters['item_search'])) {
            $search = $filters['item_search'];

        // Start a group for all search conditions
            $builder->groupStart();

        // 1. Search in quote main fields
            $builder->groupStart()
            ->like('financial_documents.reference_number', $search)
            ->orLike('financial_documents.memos', $search)
            ->orLike('financial_documents.notes', $search)
            ->orLike('financial_documents.terms', $search)
            ->orLike('financial_documents.price_condition', $search)
            ->orLike('financial_documents.manufacturer', $search)
            ->orLike('financial_documents.country_of_origin', $search)
            ->orLike('financial_documents.po_number', $search)
            ->orLike('financial_documents.fs_number', $search)
            ->groupEnd();

        // 2. Search in client fields (JOIN with clients)
            $builder->join('clients c', 'c.id = financial_documents.client_id', 'left');
            $builder->join("banks b", "b.id = financial_documents.bank_id","left");
            $builder->orGroupStart()
            ->like('c.title', $search)
            ->orLike('c.tin', $search)
            ->orLike('c.phone', $search)
            ->orLike('c.phone2', $search)
            ->groupEnd();

        // 3. Search in item fields (JOIN with items)
            $builder->join('financial_document_items fdi', 'fdi.financial_document_id = financial_documents.id', 'left');
            $builder->orGroupStart()
            ->like('fdi.item_description', $search)
            ->groupEnd();

            $builder->groupEnd();
        }

    // ============================================================
    // GROUP BY to prevent duplicates from JOINs
    // ============================================================
        $builder->groupBy('financial_documents.id');

        return $builder->orderBy('financial_documents.created_at', 'DESC')->findAll();
    }

    /**
     * Get quotes with user-based filtering
     */
    public function getQuotesByUser(
        int $userId,
        bool $hasAllAccess = false,
    ): array {
        return $this->fdModel->getQuotesByUser2($userId);
    }

    /**
     * Get quote statistics
     */
    public function getQuoteStatistics(
        int $userId,
        bool $hasAllAccess = false,
    ): array {
        if ($hasAllAccess) {
            return [
                'today' => $this->fdModel->sumFinancialDocumentToday('quote'),
                'past7Days' => $this->fdModel->sumFinancialDocumentPast7Days(
                    'quote',
                ),
                'past30Days' => $this->fdModel->sumFinancialDocumentPast30Days(
                    'quote',
                ),
            ];
        }

        return [
            'today' => $this->fdModel->sumFinancialDocumentTodayByUser(
                $userId,
                'quote',
            ),
            'past7Days' => $this->fdModel->sumFinancialDocumentPast7DaysByUser(
                $userId,
                'quote',
            ),
            'past30Days' => $this->fdModel->sumFinancialDocumentPast30DaysByUser(
                $userId,
                'quote',
            ),
        ];
    }

    /**
     * Get quote by hash ID
     */
    public function getQuoteByHash(string $hashId): ?object
    {
        return $this->fdModel->getQuoteByHashId($hashId);
    }

    /**
     * Get quote by ID
     */
    public function getQuoteById(int $id): ?object
    {
        return $this->fdModel->getQuoteById($id);
    }

    /**
     * Get quote with all details
     */
    public function getQuoteDetailsById(int $id): array
    {
        $userId = auth()->id();
        $quote = $this->getQuoteById($id);
        if (!$quote) {
            return [
                'quote' => null,
                'items' => [],
                'client' => null,
                'agent' => null,
                'approver' => null,
                'supervisor' => null,
            ];
        }

        return [
            'quote' => $quote,
            'items' => $this->fdItemModel->getItemsByDocumentId($quote->id),
            'client' => $this->clientModel->find($quote->client_id),
            'agent' => $this->userModel->find($quote->user_id),
            'approver' => $this->userModel->find($quote->approved_by ?? 0),
            'supervisor' => $this->employeeModel->checkIsSupervisor(
                $quote->user_id,
                $userId,
            ),
        ];
    }


    /**
     * Get quote with all details
     */
    public function getQuoteDetails(string $hashId): array
    {
        $userId = auth()->id();
        $quote = $this->getQuoteByHash($hashId);
        if (!$quote) {
            return [
                'quote' => null,
                'items' => [],
                'client' => null,
                'agent' => null,
                'approver' => null,
                'supervisor' => null,
            ];
        }

        return [
            'quote' => $quote,
            'items' => $this->fdItemModel->getItemsByDocumentId($quote->id),
            'client' => $this->clientModel->find($quote->client_id),
            'agent' => $this->userModel->find($quote->user_id),
            'approver' => $this->userModel->find($quote->approved_by ?? 0),
            'supervisor' => $this->employeeModel->checkIsSupervisor(
                $quote->user_id,
                $userId,
            ),
        ];
    }




    /**
     * Validation rules for quote
     */
    protected function getValidationRules(): array
    {
        return [
            'client_id' => ['label' => 'Client', 'rules' => 'required|integer'],
            'issue_date' => [
                'label' => 'Issue date',
                'rules' => 'required|valid_date[Y-m-d]',
            ],
            'reference_number' => [
                'label' => 'Reference number',
                'rules' => 'required',
            ],
            'offer_validity' => [
                'label' => 'Offer validity',
                'rules' => 'required',
            ],
            'delivery_time' => [
                'label' => 'Delivery time',
                'rules' => 'required',
            ],
            'payment_method' => [
                'label' => 'Payment method',
                'rules' => 'required',
            ],
            'payment_terms' => [
                'label' => 'Payment terms',
                'rules' => 'required',
            ],
            'warranty_period' => [
                'label' => 'Warranty period',
                'rules' => 'required',
            ],

            'itemid.*' => [
                'label' => 'Item',
                'rules' => 'permit_empty|integer',
            ],
            'itemdescription.*' => [
                'label' => 'Item description',
                'rules' => 'required',
            ],
            'itemquantity.*' => [
                'label' => 'Quantity',
                'rules' => 'required|numeric|greater_than[0]',
            ],
            'itemprice.*' => [
                'label' => 'Unit price',
                'rules' => 'required|numeric|greater_than[0]',
            ],
        ];
    }

    /**
     * Validate and save quote
     */
    public function validateAndSave(
        array $postData,
        ?int $quoteId = null,
    ): array {
        $validation = \Config\Services::validation();
        $validation->setRules($this->getValidationRules());

        if (!$validation->withRequest(service('request'))->run()) {
            return [
                'success' => false,
                'errors' => $validation->getErrors(),
            ];
        }

        // Process items
        $items = $this->prepareItemsData($postData);

        if (empty($items)) {
            return [
                'success' => false,
                'message' =>
                'Please add at least one item with quantity and price.',
            ];
        }

        $quoteData = [
            'client_id' => $postData['client_id'],
            'issue_date' => $postData['issue_date'],
            'offer_validity' => $postData['offer_validity'],
            'delivery_time' => $postData['delivery_time'],
            'delivery_location' => $postData['delivery_location'] ?? null,
            'payment_method' => $postData['payment_method'],
            'payment_terms' => $postData['payment_terms'] ?? null,
            'warranty_period' => $postData['warranty_period'] ?? null,
            'after_sales_service_text' =>
            $postData['after_sales_service_text'] ?? null,
            'training_text' => $postData['training_text'] ?? null,
            'price_condition' => $postData['price_condition'] ?? null,
            'manufacturer' => $postData['manufacturer'] ?? null,
            'country_of_origin' => $postData['country_of_origin'] ?? null,
            'year_of_manufacture' => $postData['year_of_manufacture'] ?? null,
            'bank_id' => !empty($postData['bank_id'])
            ? $postData['bank_id']
            : null,
            'items' => $items,
            'approval_status' =>
            $postData['approval_status'] ?? QuoteStatus::DRAFT,
        ];

        return $this->saveQuote($quoteData, $quoteId);
    }

    /**
     * Prepare items data from POST
     */
    private function prepareItemsData(array $postData): array
    {
        $items = [];
        $itemIds = $postData['itemid'] ?? [];
        $descriptions = $postData['itemdescription'] ?? [];
        $quantities = $postData['itemquantity'] ?? [];
        $prices = $postData['itemprice'] ?? [];
        $taxRates = $postData['itemdefaulttaxrateamount'] ?? [];
        $taxRateIds = $postData['itemdefaulttaxrateid'] ?? [];
        $lineTotals = $postData['line_total'] ?? [];
        $lineTaxAmounts = $postData['line_tax_amount'] ?? [];

        foreach ($itemIds as $index => $itemId) {
            if (empty($descriptions[$index] ?? '')) {
                continue;
            }

            $quantity = (float) ($quantities[$index] ?? 0);
            $unitPrice = (float) ($prices[$index] ?? 0);

            if ($quantity <= 0 || $unitPrice <= 0) {
                continue;
            }

            $items[] = [
                'item_id' => !empty($itemId) ? (int) $itemId : null,
                'item_description' => $descriptions[$index] ?? '',
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'tax_rate' => (float) ($taxRates[$index] ?? 0.15),
                'tax_rate_id' => !empty($taxRateIds[$index])
                ? (int) $taxRateIds[$index]
                : null,
                'line_amount' => (float) ($lineTotals[$index] ?? 0),
                'line_tax_amount' => (float) ($lineTaxAmounts[$index] ?? 0),
            ];
        }

        return $items;
    }

    /**
     * Create or update quote
     */
    public function saveQuote(array $data, ?int $quoteId = null): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Validate if editable
            if ($quoteId) {
                $existing = $this->fdModel->find($quoteId);
                if (
                    $existing &&
                    !QuoteStatus::isEditable($existing->approval_status)
                ) {
                    throw new Exception('Quote cannot be modified');
                }
            }

            // Calculate totals
            $totals = $this->calculateTotals($data['items'] ?? []);

            // Prepare quote data
            $quoteData = $this->prepareQuoteData($data, $totals);

            $isNew = empty($quoteId);
            $newHashId = null;

            if ($isNew) {
                $newHashId = $this->generateHashId();
                $newReferenceNumber = $this->generateReferenceNumber('quote');

                $quoteData['hash_id'] = $newHashId;
                $quoteData['reference_number'] = $newReferenceNumber;
                $quoteData['user_id'] = auth()->id();
                $quoteData['created_by'] = auth()->id();
                $quoteData['created_at'] = Time::now()->toDateTimeString();

                $documentId = $this->fdModel->insert($quoteData, true);
            } else {
                $this->fdModel->update($quoteId, $quoteData);
                $documentId = $quoteId;
                $existing = $this->fdModel->find($quoteId);
                $newHashId = $existing->hash_id ?? null;
            }

            // Save items
            if (isset($data['items']) && is_array($data['items'])) {
                $this->saveQuoteItems($documentId, $data['items']);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return [
                    'success' => false,
                    'message' => 'Database transaction failed',
                ];
            }

            $db->transComplete();

            return [
                'success' => true,
                'quote_id' => $documentId,
                'hash_id' => $newHashId,
            ];
        } catch (Exception $e) {
            $db->transRollback();
            log_message('error', 'Quote save failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Calculate totals from items
     */
    private function calculateTotals(array $items): array
    {
        $subTotal = 0;
        $taxAmount = 0;

        foreach ($items as $item) {
            $quantity = (float) ($item['quantity'] ?? 0);
            $unitPrice = (float) ($item['unit_price'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);

            $lineTotal = $unitPrice * $quantity;
            $lineTax = $lineTotal * $taxRate;

            $subTotal += $lineTotal;
            $taxAmount += $lineTax;
        }

        return [
            'sub_total' => $subTotal,
            'tax_amount' => $taxAmount,
            'grand_total' => $subTotal + $taxAmount,
        ];
    }

    /**
     * Prepare quote data for saving
     */
    private function prepareQuoteData(array $data, array $totals): array
    {
        $issueDate = $data['issue_date'] ?? Time::now()->toDateString();
        $offerValidity = (int) ($data['offer_validity'] ?? 0);

        $validUntil = null;
        if ($offerValidity > 0) {
            $validUntil = date(
                'Y-m-d',
                strtotime("+$offerValidity days", strtotime($issueDate)),
            );
        }

        return [
            'type' => 'quote',
            'client_id' => $data['client_id'] ?? null,
            'bank_id' => $data['bank_id'] ?? null,
            'issue_date' => $issueDate,
            'valid_until' => $validUntil,
            'sub_total_amount' => $totals['sub_total'],
            'tax_amount' => $totals['tax_amount'],
            'net_amount' => $totals['grand_total'],
            'grand_total_amount' => $totals['grand_total'],
            'payment_method' => $data['payment_method'] ?? null,
            'payment_terms' => $data['payment_terms'] ?? null,
            'offer_validity' => $offerValidity,
            'delivery_time' => $data['delivery_time'] ?? null,
            'delivery_location' => $data['delivery_location'] ?? null,
            'warranty_period' => $data['warranty_period'] ?? null,
            'after_sales_service_text' =>
            $data['after_sales_service_text'] ?? null,
            'training_text' => $data['training_text'] ?? null,
            'price_condition' => $data['price_condition'] ?? null,
            'manufacturer' => $data['manufacturer'] ?? null,
            'country_of_origin' => $data['country_of_origin'] ?? null,
            'year_of_manufacture' => $data['year_of_manufacture'] ?? null,
            'approval_status' => $data['approval_status'] ?? QuoteStatus::DRAFT,
            'updated_at' => Time::now()->toDateTimeString(),
            'updated_by' => auth()->id(),
        ];
    }

    /**
     * Save quote items
     */
    private function saveQuoteItems(int $documentId, array $items): void
    {
        $this->fdItemModel
        ->where('financial_document_id', $documentId)
        ->delete();

        foreach ($items as $item) {
            if (empty($item['item_description'])) {
                continue;
            }

            $quantity = (float) ($item['quantity'] ?? 0);
            $unitPrice = (float) ($item['unit_price'] ?? 0);
            $taxRate = (float) ($item['tax_rate'] ?? 0);

            $lineTotal = $unitPrice * $quantity;
            $lineTax = $lineTotal * $taxRate;

            $itemData = [
                'financial_document_id' => $documentId,
                'item_id' => $item['item_id'] ?? null,
                'item_description' => $item['item_description'] ?? '',
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'line_amount' => $lineTotal,
                'tax_rate_id' => $item['tax_rate_id'] ?? null,
                'tax_rate' => $taxRate,
                'line_tax_amount' => $lineTax,
                'line_total_amount' => $lineTotal + $lineTax,
            ];

            $this->fdItemModel->insert($itemData);
        }
    }

    /**
     * Duplicate quote
     */
    public function duplicateQuote(int $originalId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $original = $this->fdModel->find($originalId);
            if (!$original) {
                throw new Exception('Original quote not found');
            }

            $items = $this->fdItemModel
            ->where('financial_document_id', $originalId)
            ->findAll();

            $newHashId = $this->generateHashId();
            $newReferenceNumber = $this->generateReferenceNumber('quote');

            $newQuoteData = [
                'hash_id' => $newHashId,
                'user_id' => auth()->id(),
                'type' => 'quote',
                'approval_status' => QuoteStatus::DRAFT,
                'client_id' => $original->client_id,
                'issue_date' => Time::now()->toDateString(),
                'valid_until' => date('Y-m-d', strtotime('+3 days')),
                'reference_number' => $newReferenceNumber,
                'sub_total_amount' => $original->sub_total_amount ?? 0,
                'tax_amount' => $original->tax_amount ?? 0,
                'grand_total_amount' => $original->grand_total_amount ?? 0,
                'payment_method' => $original->payment_method,
                'payment_terms' => $original->payment_terms,
                'offer_validity' => $original->offer_validity,
                'delivery_time' => $original->delivery_time,
                'delivery_location' => $original->delivery_location,
                'warranty_period' => $original->warranty_period,
                'after_sales_service_text' =>
                $original->after_sales_service_text,
                'training_text' => $original->training_text,
                'price_condition' => $original->price_condition,
                'manufacturer' => $original->manufacturer,
                'country_of_origin' => $original->country_of_origin,
                'year_of_manufacture' => $original->year_of_manufacture,
                'created_by' => auth()->id(),
                'created_at' => Time::now()->toDateTimeString(),
                'updated_at' => Time::now()->toDateTimeString(),
            ];

            $newId = $this->fdModel->insert($newQuoteData, true);

            if (!$newId) {
                throw new Exception('Failed to create duplicate quote');
            }

            foreach ($items as $item) {
                if (is_object($item)) {
                    $item = (array) $item;
                }
                unset($item['id']);
                $item['financial_document_id'] = $newId;
                $this->fdItemModel->insert($item);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return [
                    'success' => false,
                    'message' => 'Database transaction failed',
                ];
            }

            $db->transComplete();

            return [
                'success' => true,
                'new_id' => $newId,
                'hash_id' => $newHashId,
            ];
        } catch (Exception $e) {
            $db->transRollback();
            log_message(
                'error',
                'Proforma duplication failed: ' . $e->getMessage(),
            );
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Update quote status
     */
    public function updateStatus(
        string $hashId,
        string $newStatus,
        ?int $userId = null,
    ): array {
        $quote = $this->getQuoteByHash($hashId);
        if (!$quote) {
            return ['success' => false, 'message' => 'Quote not found'];
        }

        $allowedTransitions = [
            QuoteStatus::DRAFT => [QuoteStatus::PENDING],
            QuoteStatus::PENDING => [
                QuoteStatus::APPROVED,
                QuoteStatus::REJECTED,
                QuoteStatus::DRAFT,
            ],
            QuoteStatus::APPROVED => [
                QuoteStatus::CONVERTED,
                QuoteStatus::DRAFT,
            ],
            QuoteStatus::REJECTED => [QuoteStatus::DRAFT],
            QuoteStatus::CONVERTED => [],
        ];

        if (!isset($allowedTransitions[$quote->approval_status])) {
            return [
                'success' => false,
                'message' =>
                'Invalid status transition from "' .
                $quote->approval_status .
                '"',
            ];
        }

        if (
            !in_array($newStatus, $allowedTransitions[$quote->approval_status])
        ) {
            $allowed = implode(
                ', ',
                $allowedTransitions[$quote->approval_status],
            );
            return [
                'success' => false,
                'message' => "Status transition from '{$quote->approval_status}' to '{$newStatus}' not allowed. Allowed: {$allowed}",
            ];
        }

        $updateData = [
            'approval_status' => $newStatus,
            'updated_at' => Time::now()->toDateTimeString(),
            'updated_by' => $userId ?? auth()->id(),
        ];

        if ($newStatus === QuoteStatus::DRAFT) {
            $updateData['approved_by'] = null;
            $updateData['approved_at'] = null;
        }

        if ($newStatus === QuoteStatus::APPROVED) {
            $updateData['approved_by'] = $userId ?? auth()->id();
            $updateData['approved_at'] = Time::now()->toDateTimeString();
        }

        if ($this->fdModel->update($quote->id, $updateData)) {
            return [
                'success' => true,
                'message' =>
                "Proforma status updated to '" .
                QuoteStatus::getLabel($newStatus) .
                "' successfully.",
            ];
        }

        return ['success' => false, 'message' => 'Failed to update status'];
    }

    /**
     * Delete quote
     */
    public function deleteQuote(int $quoteId): bool
    {
        $quote = $this->fdModel->find($quoteId);
        if (!$quote || $quote->approval_status === QuoteStatus::APPROVED) {
            return false;
        }

        $this->fdItemModel->where('financial_document_id', $quoteId)->delete();
        return $this->fdModel->delete($quoteId);
    }

    /**
     * Get linked invoice
     */
    public function getLinkedInvoice(int $quoteId): ?object
    {
        return $this->fdModel->getLinkedSalesInvoice($quoteId);
    }

    /**
     * Generate unique hash ID
     */
    public function generateHashId(): string
    {
        return bin2hex(random_bytes(9));
    }

    /**
     * Generate reference number
     */
    public function generateReferenceNumber(string $type = 'quote'): string
    {
        $db = \Config\Database::connect();
        $currentYear = date('Y');

        $db->transStart();

        $query = $db
        ->table('financial_document_number_tracker')
        ->where(['type' => $type, 'year' => $currentYear])
        ->get();

        if ($query->getNumRows() > 0) {
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;
            $db->table('financial_document_number_tracker')
            ->where(['type' => $type, 'year' => $currentYear])
            ->update(['last_number' => $newNumber]);
        } else {
            $newNumber = 1;
            $db->table('financial_document_number_tracker')->insert([
                'type' => $type,
                'year' => $currentYear,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate reference number');
        }

        $prefix = $type === 'quote' ? 'PI' : 'SI';
        return sprintf('%s-%d-%04d', $prefix, $currentYear, $newNumber);
    }

    /**
     * Generate next reference number
     */
    public function generateNextReferenceNumber($lastReference): string
    {
        $currentYear = date('Y');
        $invoicePrefix = 'PI';

        if ($lastReference) {
            $lastReferenceNumber = $lastReference->reference_number;
            $lastParts = explode('-', $lastReferenceNumber);

            if (count($lastParts) === 3 && $lastParts[1] == $currentYear) {
                $lastNumber = (int) $lastParts[2];
            } else {
                $lastNumber = 0;
            }
        } else {
            $lastNumber = 0;
        }

        $newNumber = $lastNumber + 1;
        return sprintf('%s-%d-%04d', $invoicePrefix, $currentYear, $newNumber);
    }

    /**
     * Get form options
     */
    public function getFormOptions(): array
    {
        return [
            'offer_validity' => $this->fdModel->getOfferValidityOptions(),
            'delivery_time' => $this->fdModel->getDeliveryTimeOptions(),
            'delivery_location' => $this->fdModel->getDeliveryLocationOptions(),
            'payment_method' => $this->fdModel->getPaymentMethodOptions(),
            'warranty_period' => $this->fdModel->getWarrantyPeriodOptions(),
            'statuses' => [
                QuoteStatus::DRAFT => 'Draft',
                QuoteStatus::PENDING => 'Pending',
                QuoteStatus::APPROVED => 'Approved',
                QuoteStatus::CONVERTED => 'Converted',
                QuoteStatus::REJECTED => 'Rejected',
            ],
        ];
    }

    /**
     * Search clients for autocomplete
     */
    public function searchClients(
        string $searchTerm,
        int $userId,
        bool $isAdmin = false,
    ): array {
        return $this->clientModel->searchClients($searchTerm);
    }

    /**
     * Search items for autocomplete
     */
    public function searchItems(string $searchTerm): array
    {
        $items = $this->itemModel->searchItems($searchTerm);
        $results = [];

        foreach ($items as $item) {
            $taxRate = null;
            if (!empty($item->default_tax_rate_id)) {
                $taxRate = $this->taxRateModel->find(
                    $item->default_tax_rate_id,
                );
            }

            $results[] = [
                'id' => $item->id,
                'value' => $item->code . ' - ' . $item->title,
                'title' => $item->title,
                'code' => $item->code,
                'unit_price' => $item->price ?? 0,
                'default_tax_rate_id' => $item->default_tax_rate_id,
                'tax_rate' => $taxRate ? $taxRate->rate / 100 : 0.15,
            ];
        }

        return $results;
    }

    /**
     * Get item details by code for autocomplete (itemAutocompleteTwo)
     *
     * @param string $code The item code to search for
     * @return array Detailed item data for the form
     */
    public function getItemByCode(string $code): array
    {
        // Search items matching the code exactly
        $items = $this->itemModel
        ->where('code', $code)
        ->orderBy('title', 'ASC')
        ->findAll(10);

        $data = [];

        foreach ($items as $item) {
            $taxRate = null;
            if (!empty($item->default_tax_rate_id)) {
                $taxRate = $this->taxRateModel->find(
                    $item->default_tax_rate_id,
                );
            }

            $itemPrice = (float) ($item->price ?? 0);
            $itemQuantity = 1;
            $itemLineTotal = $itemPrice * $itemQuantity;

            // Set default price if null or zero
            if ($itemPrice === 0.0) {
                $itemPrice = 1.0;
            }

            $data[] = [
                'id' => $item->id,
                'value' => strtoupper($item->title),
                'title' => strtoupper($item->title),
                'itemid' => $item->id,
                'itemdescription' => strtoupper($item->title),
                'itemprice' => $itemPrice,
                'itemquantity' => $itemQuantity,
                'line_total' => $itemLineTotal,
                'itemlinetotal' => $itemLineTotal,
                'itemdefaulttaxrateid' => $item->default_tax_rate_id,
                'itemdefaulttaxrateamount' => $taxRate
                ? $taxRate->rate / 100
                : 0,
            ];
        }

        return $data;
    }
}
