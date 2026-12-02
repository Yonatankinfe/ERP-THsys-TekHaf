<?php

namespace App\Modules\FinancialDocuments\Models;

use CodeIgniter\Model;
use Bonfire\Users\Models\UserModel;

class FinancialDocumentModel extends Model
{
    protected $table = "financial_documents";
    protected $primaryKey = "id";

    protected $returnType = \App\Modules\FinancialDocuments\Entities\FinancialDocument::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        "hash_id",
        "user_id",
        "type",
        "issue_date",
        "due_date",
        "valid_until",
        "reference_number",
        "fs_number",
        "client_po",
        "po_number",
        "client_id",
        "bank_id",
        "sub_total_amount",
        "tax_amount",
        "net_amount",
        "grand_total_amount",
        "status",
        "payment_method",
        "payment_terms",
        "approval_status",
        "offer_validity",
        "delivery_time",
        "delivery_terms",
        "warranty_period",
        "after_sales_service_text",
        "training_text",
        "footer_text",
        "terms",
        "memos",
        "notes",
        "custom_field_1",
        "custom_field_2",
        "custom_field_3",
        "created_by",
        "approved_by",
        "approved_at",
        "rejected_by",
        "rejected_at",
        "deleted_at",
        "price_condition",
        "manufacturer",
        "country_of_origin",
        "year_of_manufacture"
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deleted_at = "deleted_at";

    // Define the valid options for offer_validity
    protected $offerValidityOptions = [
        "7" => "7 days",
        "10" => "10 days",
        "15" => "15 days",
        "30" => "30 days",
        "60" => "60 days"
    ];

    // Define the valid options for delivery_time
    protected $deliveryTimeOptions = [
        "1_2_days"   => "1-2 days",
        "2_3_days"   => "2-3 days",
        "3_5_days"   => "3-5 days",
        "5_7_days"   => "5-7 days",
        "7_10_days"  => "7-10 days",
        "10_14_days" => "10-14 days",
        "2_4_weeks"  => "2-4 weeks",
        "1_2_months" => "1-2 months",
        "2_4_months" => "2-4 months",
        "from_stock" => "From Stock, but on First Comes First Served basis.",
        "stock"      => "Stock",
    ]; 

    // Define the valid options for delivery_location
    protected $deliveryLocationOptions = [
        "mekelle_store" => "Mekelle Store",
        "addis_ababa_store" => "Addis Ababa Store",
        "on_site" => "On-site"
    ];

    // Define the valid options for delivery_time
    protected $paymentMethodOptions = [
        "bank_transfer" => "Bank transfer",
        "cash" => "Cash",
        "cheque" => "Cheque",
        "online_payment" => "Online payment",
        "other" => "Other"
    ];   

    protected $warrantyPeriodOptions = [
        "none"                                          => "No warranty",
        "3_months"                                      => "3 months",
        "6_months"                                      => "6 months",
        "1_year"                                        => "1 year",
        "2_years_or_2000_hr"                            => "2 years or 2000Hr (which comes first)",
        "2_years_or_2000_hr_and_6_months_for_implements" => "2 years or 2000Hr (which comes first) for tractors and 6 months for implements",
    ];


    // Define the valid options for type
    protected $salesTypeOptions = [
        "cash_sales_invoice" => "Cash sales",
        "credit_sales_invoice" => "Credit sales"
    ];

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric"
            ],
            "reference_number" => [
                "label" => lang("FinancialDocuments.reference_number"),
                "rules" => "required"
            ],

            "sub_total_amount" => [
                "label" => lang("FinancialDocuments.sub_total_amount"),
                "rules" => "required|decimal"
            ],

            "grand_total_amount" => [
                "label" => lang("FinancialDocuments.grand_total_amount"),
                "rules" => "required|decimal"
            ]
        ];
    }

    /**
     * Get financial documents based on user role and status.
     *
     * @param object $user
     * @return array
     */
    public function getQuotesByUser($userId)
    {
        $builder = $this->builder();

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        // Check if the user is in one of the specified groups
        if ($user->inGroup("admin", "superadmin", "marketing", "manager")) {
            // Admin, Superadmin, or Marketing: Get pending and approved quote
            $builder
            ->where("type", "quote")
            ->groupStart()
            ->whereIn("approval_status", ["pending", "approved"])
            ->orWhere("user_id", $userId)
            ->groupEnd();
        } else {
            // For other users: Get all quote for the logged-in user
            $builder->where("type", "quote")->where("user_id", $userId);
        }

        return $builder->get()->getResult();
    }

    /**
     * Get financial documents based on user role and status.
     *
     * @param int $userId
     * @return array
     */
    public function getQuotesByUser2($userId)
    {
        $builder = $this->builder();

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $currentUser = auth()->user();
        $hasListPermission = $currentUser->can("quotes.list");
        $hasAllAccess = $currentUser->can("quotes.all_access");

        // Select financial documents with the client name and bank name in brackets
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

            return $builder->get()->getResult();
        }

    // Check duplication
        public function checkDuplicate($column, $value, int $id = 0)
        {
            $builder = $this->db->table($this->table);
            if ($id > 0) {
                $builder->where("id !=", $id);
            }
            $builder->where($column, trim($value), "like");
            $result = $builder->countAllResults();
            return intval($result);
        }

    // Get offer validity lable
        public function getOfferValidityLabel($offerValidity)
        {
            switch ($offerValidity) {
                case 7:
                return "7 days";
                case 10:
                return "10 days";
                case 15:
                return "15 days";
                case 21:
                return "21 days";
                case 30:
                return "30 days";
                case 60:
                return "60 days";
                case "from_stock":
                return "At stock";
                default:
                return "Undefined";
            }
        }

    // Get delivery time lable
        public function getDeliveryTimeLabel($deliveryTime)
        {
            switch ($deliveryTime) {
                case "1_2_days":
                return "1-2 days";
                case "2_3_days":
                return "2-3 days";
                case "3_5_days":
                return "3-5 days";
                case "5_7_days":
                return "5-7 days";
                case "7_10_days":
                return "7-10 days";
                case "10_14_days":
                return "10-14 days";
                case "2_4_weeks":
                return "2-4 weeks";

                case "1_2_months":
                return "1-2 months";

                case "2_4_months":
                return "2-4 months";

                case "from_stock":
                return "From Stock, but on First Comes First Served basis.";
                case "stock":
                return "Stock";

                default:
                return "Undefined";
            }
        }

    // Get payment method lable
        public function getPaymentMethodLabel($paymentMethod)
        {
            switch ($paymentMethod) {
                case "bank_transfer":
                return "Bank transfer";
                case "cash":
                return "Cash";
                case "cheque":
                return "Cheque";
                case "online_payment":
                return "Online payment";
                case "other":
                return "Other";
                default:
                return "Undefined";
            }
        }

    // Get warranty period lable
        public function getWarrantyPeriodLabel($warrantyPeriod)
        {
            switch ($warrantyPeriod) {
                case "none":
                return "No warranty";
                case "3_months":
                return "3 months";
                case "6_months":
                return "6 months";
                case "1_year":
                return "1 year";
                case "2_years_or_2000_hr":
                return "2 years or 2000Hr (which comes first)";
                case "2_years_or_2000_hr_and_6_months_for_implements":
                return "2 years or 2000Hr (which comes first) for tractors and 6 months for implements";
                default:
                return "Undefined";
            }
        }

    /**
     * Get the available options for offer validity.
     *
     * @return array
     */
    public function getOfferValidityOptions(): array
    {
        return $this->offerValidityOptions;
    }

    /**
     * Validate offer validity input.
     *
     * @param string|null $value
     * @return bool
     */
    public function validateOfferValidity(?string $value): bool
    {
        return array_key_exists($value, $this->offerValidityOptions);
    }

    /**
     * Get the available options for delivery location.
     *
     * @return array
     */
    public function getDeliveryLocationOptions(): array
    {
        return $this->deliveryLocationOptions;
    }


    /**
     * Get the available options for delivery time.
     *
     * @return array
     */
    public function getDeliveryTimeOptions(): array
    {
        return $this->deliveryTimeOptions;
    }


    /**
     * Validate offer validity input.
     *
     * @param string|null $value
     * @return bool
     */
    public function validateDeliveryTime(?string $value): bool
    {
        return array_key_exists($value, $this->deliveryTimeOptions);
    }


    /**
     * Get the available options for payment method.
     *
     * @return array
     */
    public function getPaymentMethodOptions(): array
    {
        return $this->paymentMethodOptions;
    }

    /**
     * Validate payment method input.
     *
     * @param string|null $value
     * @return bool
     */
    public function validatePaymentMethod(?string $value): bool
    {
        return array_key_exists($value, $this->paymentMethodOptions);
    }



    /**
     * Get the available options for warranty period.
     *
     * @return array
     */
    public function getWarrantyPeriodOptions(): array
    {
        return $this->warrantyPeriodOptions;
    }

    /**
     * Validate warranty period input.
     *
     * @param string|null $value
     * @return bool
     */
    public function validateWarrantyPeriod(?string $value): bool
    {
        return array_key_exists($value, $this->warrantyPeriodOptions);
    }
    

    // Get sales type lable
    public function getSalesTypeLabel($type)
    {
        switch ($type) {
            case "cash_sales_invoice":
            return "Cash sales";

            case "credit_sales_invoice":
            return "Credit sales";

            default:
            return "Undefined";
        }
    }

    /**
     * Get the available options for sales type.
     *
     * @return array
     */
    public function getSalesTypeOptions(): array
    {
        return $this->salesTypeOptions;
    }

    /**
     * Validate sales type input.
     *
     * @param string|null $value
     * @return bool
     */
    public function validateSalesType(?string $value): bool
    {
        return array_key_exists($value, $this->salesTypeOptions);
    }

    /**
     * Sum Financial Document (today) by user_id.
     *
     * @param int $userId
     * @return float
     */
    public function sumFinancialDocumentTodayByUser(
        int $userId,
        string $type = "quote"
    ): float {
        $today = date("Y-m-d");

        $result = $this->where("type", $type)
        ->where("user_id", $userId)
        ->where("approval_status", "approved")
        ->where("DATE(issue_date)", $today)
        ->selectSum("grand_total_amount")
        ->get()
        ->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum Financial Documents for the past 7 days by user_id.
     *
     * @param int $userId
     * @return float
     */
    public function sumFinancialDocumentPast7DaysByUser(
        int $userId,
        string $type = "quote"
    ): float {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date("Y-m-d", strtotime("-7 days"));
        $today = date("Y-m-d");

        // Query the database for the sum
        $result = $this->where("type", $type)
        ->where("user_id", $userId)
        ->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $sevenDaysAgo)
        ->where("DATE(issue_date) <=", $today)
        ->selectSum("grand_total_amount")
        ->get()
        ->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum FinancialDocuments for the past 30 days by user_id and type.
     *
     * @param int $userId The ID of the user.
     * @param string $type The document type (e.g., 'quote').
     * @return float
     */
    public function sumFinancialDocumentPast30DaysByUser(
        int $userId,
        string $type
    ): float {
        $thirtyDaysAgo = date("Y-m-d", strtotime("-30 days"));
        $today = date("Y-m-d");

        // Query the database for the sum
        $result = $this->where("type", $type)
        ->where("user_id", $userId)
        ->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $thirtyDaysAgo)
        ->where("DATE(issue_date) <=", $today)
        ->selectSum("grand_total_amount")
        ->get()
        ->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum Financial Documents for today by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['quote', 'cash_sales_invoice']).
     * @return float
     */
    public function sumFinancialDocumentToday($types): float
    {
        $today = date("Y-m-d");

        // Prepare the query
        $builder = $this->where("approval_status", "approved")->where(
            "DATE(issue_date)",
            $today
        );

        // Check if $types is an array or a single string
        if (is_array($types)) {
            $builder->whereIn("type", $types); // Use whereIn for multiple types
        } else {
            $builder->where("type", $types); // Single type
        }

        // Query the database for the sum
        $result = $builder->selectSum("grand_total_amount")->get()->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum Financial Documents for the past 7 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['quote', 'cash_sales_invoice']).
     * @return float
     */
    public function sumFinancialDocumentPast7Days($types): float
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date("Y-m-d", strtotime("-7 days"));
        $today = date("Y-m-d");

        // Prepare the query
        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $sevenDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        // Check if $types is an array or a single string
        if (is_array($types)) {
            $builder->whereIn("type", $types); // Use whereIn for multiple types
        } else {
            $builder->where("type", $types); // Single type
        }

        // Query the database for the sum
        $result = $builder->selectSum("grand_total_amount")->get()->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum FinancialDocuments for the past 30 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @return float
     */
    public function sumFinancialDocumentPast30Days($types): float
    {
        $thirtyDaysAgo = date("Y-m-d", strtotime("-30 days"));
        $today = date("Y-m-d");

        // Prepare the query
        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $thirtyDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        // Check if $types is an array or a single string
        if (is_array($types)) {
            $builder->whereIn("type", $types); // Use whereIn for multiple types
        } else {
            $builder->where("type", $types); // Single type
        }

        // Query the database for the sum
        $result = $builder->selectSum("grand_total_amount")->get()->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Sum FinancialDocuments for the past 90 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @return float
     */
    public function sumFinancialDocumentPast90Days($types): float
    {
        $ninetyDaysAgo = date("Y-m-d", strtotime("-90 days"));
        $today = date("Y-m-d");

        // Prepare the query
        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $ninetyDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        // Check if $types is an array or a single string
        if (is_array($types)) {
            $builder->whereIn("type", $types); // Use whereIn for multiple types
        } else {
            $builder->where("type", $types); // Single type
        }

        // Query the database for the sum
        $result = $builder->selectSum("grand_total_amount")->get()->getRow();

        // Return the sum or 0.0 if no results found
        return $result->grand_total_amount ?? 0.0;
    }

    /**
     * Get chart data grouped by date for specified financial document types.
     *
     * This method retrieves the total `grand_total_amount` grouped by date for specific financial
     * document types (e.g., 'quote', 'credit_sales_invoice', 'cash_sales_invoice'). It supports an
     * optional date range for filtering the data, with a default range of the last 90 days.
     *
     * @param array $types       The financial document types to include (e.g., ['quote']).
     * @param string $start_date Optional start date for the date range (format: 'Y-m-d').
     * @param string $end_date   Optional end date for the date range (format: 'Y-m-d').
     * @return array             An array of grouped data (date and grand_total_amount).
     */
    public function getChartDataByType(
        $types = ["quote"],
        $start_date = null,
        $end_date = null
    ) {
        // Default date range: Last 90 days
        if (is_null($start_date)) {
            $start_date = date("Y-m-d", strtotime("-90 days"));
        }
        if (is_null($end_date)) {
            $end_date = date("Y-m-d"); // Current date
        }

        // Query to fetch data grouped by date within the specified range
        return $this->select(
            "DATE(issue_date) as date, SUM(grand_total_amount) as grand_total_amount"
        )
            ->whereIn("type", $types) // Filter by document types
            ->where("DATE(issue_date) >=", $start_date) // Start date filter
            ->where("DATE(issue_date) <=", $end_date) // End date filter
            ->where("approval_status", "approved") // Status approved
            ->groupBy("DATE(issue_date)") // Group by issue date
            ->orderBy("DATE(issue_date)", "ASC") // Sort by issue date (ascending)
            ->findAll();
        }

    /**
     * Returns total amount and document count for approved documents in a half-open
     * date range [from, exclusiveEnd) optionally filtered by Sales Engineer user IDs.
     *
     * @param array<string>|string $types
     * @param int[]                $userIds
     * @return array{total_amount: float, doc_count: int}
     */
    public function getPeriodAggregate(
        array|string $types,
        string $from,
        string $exclusiveEnd,
        array $userIds = [],
    ): array {
        $docTypes = (array) $types;

        $builder = $this->db->table($this->table)
            ->select('COALESCE(SUM(grand_total_amount), 0) AS total_amount, COUNT(id) AS doc_count')
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'approved')
            ->whereIn('type', $docTypes)
            ->where('issue_date >=', $from)
            ->where('issue_date <', $exclusiveEnd);

        if ($userIds !== []) {
            $builder->whereIn('user_id', $userIds);
        }

        $row = $builder->get()->getRowArray();

        return [
            'total_amount' => (float) ($row['total_amount'] ?? 0.0),
            'doc_count'    => (int) ($row['doc_count'] ?? 0),
        ];
    }

    /**
     * Returns trend buckets (by day, week, or month) for approved documents in the filter range.
     *
     * @param array<string>|string $types
     * @return array<int, array{bucket: string, total_amount: float}>
     */
    public function getTrendDataFiltered(
        array|string $types,
        \App\Modules\Reports\ValueObjects\ReportFilter $filter,
    ): array {
        $docTypes = (array) $types;
        $grouping = $filter->grouping();

        if ($this->db->DBDriver === 'SQLite3') {
            $bucketExpr = match ($grouping) {
                'month' => "strftime('%Y-%m-01', issue_date)",
                'week'  => "date(issue_date, '-' || ((CAST(strftime('%w', issue_date) AS INTEGER) + 6) % 7) || ' days')",
                default => "strftime('%Y-%m-%d', issue_date)",
            };
        } else {
            $bucketExpr = match ($grouping) {
                'month' => "DATE_FORMAT(issue_date, '%Y-%m-01')",
                'week'  => "DATE_FORMAT(DATE_SUB(issue_date, INTERVAL WEEKDAY(issue_date) DAY), '%Y-%m-%d')",
                default => "DATE_FORMAT(issue_date, '%Y-%m-%d')",
            };
        }

        $builder = $this->db->table($this->table)
            ->select("{$bucketExpr} AS bucket, COALESCE(SUM(grand_total_amount), 0) AS total_amount", false)
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'approved')
            ->whereIn('type', $docTypes)
            ->where('issue_date >=', $filter->dateFrom)
            ->where('issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('bucket')
            ->orderBy('bucket', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Cash vs Credit sales split (headline basis: grand_total_amount, incl. VAT).
     *
     * @return array<string, array{amount: float, count: int}>
     */
    public function getCashCreditSplit(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $builder = $this->db->table($this->table)
            ->select('type, COALESCE(SUM(grand_total_amount), 0) AS total_amount, COUNT(id) AS doc_count')
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'approved')
            ->whereIn('type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('issue_date >=', $filter->dateFrom)
            ->where('issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('user_id', $filter->userIds);
        }

        $rows   = $builder->groupBy('type')->get()->getResultArray();
        $result = [
            \App\Modules\Reports\Config\ReportConstants::DOC_CASH_SALES_INVOICE   => ['amount' => 0.0, 'count' => 0],
            \App\Modules\Reports\Config\ReportConstants::DOC_CREDIT_SALES_INVOICE => ['amount' => 0.0, 'count' => 0],
        ];

        foreach ($rows as $row) {
            $t = (string) $row['type'];
            if (isset($result[$t])) {
                $result[$t] = [
                    'amount' => (float) ($row['total_amount'] ?? 0.0),
                    'count'  => (int) ($row['doc_count'] ?? 0),
                ];
            }
        }

        return $result;
    }

    /**
     * Returns Sales by real item_categories (line-total basis: quantity * unit_price, excl. VAT).
     *
     * @return array<int, array{category_id: int|null, category_name: string, units: float, revenue: float}>
     */
    public function getSalesByCategoryFiltered(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("i.category_id, COALESCE(ic.name, 'Uncategorized') AS category_name, COALESCE(SUM(fdi.quantity), 0) AS units, COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS revenue", false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->join('items i', 'i.id = fdi.item_id', 'left')
            ->join('item_categories ic', 'ic.id = i.category_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('i.category_id, category_name')
            ->orderBy('revenue', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Sales items by client region & category (line-total basis: quantity * unit_price, excl. VAT).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSalesItemsByRegion(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("
                c.region_id,
                COALESCE(NULLIF(TRIM(r.short_title), ''), NULLIF(TRIM(r.title), ''), 'Undefined') AS region_name,
                i.category_id,
                COALESCE(ic.name, 'Uncategorized') AS category_name,
                i.id AS item_id,
                COALESCE(i.code, '') AS item_code,
                COALESCE(NULLIF(TRIM(i.title), ''), fdi.item_description) AS item_name,
                COALESCE(SUM(fdi.quantity), 0) AS quantity,
                COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS revenue
            ", false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->join('items i', 'i.id = fdi.item_id', 'left')
            ->join('item_categories ic', 'ic.id = i.category_id', 'left')
            ->join('clients c', 'c.id = fd.client_id', 'left')
            ->join('regions r', 'r.id = c.region_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('c.region_id, region_name, i.category_id, category_name, i.id, item_code, item_name')
            ->orderBy('revenue', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Revenue by client region (line-total basis: quantity * unit_price, excl. VAT).
     *
     * @return array<int, array{region_id: int|null, region_name: string, units: float, revenue: float}>
     */
    public function getRevenueByRegion(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("
                c.region_id,
                COALESCE(NULLIF(TRIM(r.short_title), ''), NULLIF(TRIM(r.title), ''), 'Undefined') AS region_name,
                COALESCE(SUM(fdi.quantity), 0) AS units,
                COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS revenue
            ", false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->join('clients c', 'c.id = fd.client_id', 'left')
            ->join('regions r', 'r.id = c.region_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('c.region_id, region_name')
            ->orderBy('revenue', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Top N customers by sales revenue (line-total basis, excl. VAT).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTopCustomersByRevenue(\App\Modules\Reports\ValueObjects\ReportFilter $filter, int $limit = 5): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("
                fd.client_id,
                c.hash_id AS client_hash_id,
                COALESCE(NULLIF(TRIM(c.title), ''), 'Unknown') AS client_name,
                COUNT(DISTINCT fd.id) AS doc_count,
                COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS revenue
            ", false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->join('clients c', 'c.id = fd.client_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('fd.client_id, client_hash_id, client_name')
            ->orderBy('revenue', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Top N items by sales revenue (line-total basis, excl. VAT).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTopItemsByRevenue(\App\Modules\Reports\ValueObjects\ReportFilter $filter, int $limit = 5): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("
                i.id AS item_id,
                COALESCE(i.code, '') AS item_code,
                COALESCE(NULLIF(TRIM(i.title), ''), fdi.item_description) AS item_name,
                COALESCE(SUM(fdi.quantity), 0) AS units,
                COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS revenue
            ", false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->join('items i', 'i.id = fdi.item_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('i.id, item_code, item_name')
            ->orderBy('revenue', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Returns Sales Engineer leaderboard (proformas issued + sales invoiced, headline basis incl. VAT).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEngineerLeaderboard(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $builder = $this->db->table('financial_documents fd')
            ->select("
                fd.user_id,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, ''))), ''), u.username, CONCAT('User #', fd.user_id)) AS engineer_name,
                SUM(CASE WHEN fd.type = 'quote' THEN 1 ELSE 0 END) AS proforma_count,
                COALESCE(SUM(CASE WHEN fd.type = 'quote' THEN fd.grand_total_amount ELSE 0 END), 0) AS proforma_value,
                SUM(CASE WHEN fd.type IN ('cash_sales_invoice', 'credit_sales_invoice') THEN 1 ELSE 0 END) AS sales_count,
                COALESCE(SUM(CASE WHEN fd.type IN ('cash_sales_invoice', 'credit_sales_invoice') THEN fd.grand_total_amount ELSE 0 END), 0) AS sales_value
            ", false)
            ->join('users u', 'u.id = fd.user_id', 'left')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', ['quote', 'cash_sales_invoice', 'credit_sales_invoice'])
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('fd.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('fd.user_id, engineer_name')
            ->orderBy('sales_value', 'DESC')
            ->orderBy('proforma_value', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Returns monthly totals for the last 12 complete months + current month (13 months).
     * Ignores date range, respects Sales Engineer userIds.
     *
     * @param int[] $userIds
     * @return array<int, array<string, mixed>>
     */
    public function get12MonthTrend(array $userIds = [], ?string $todayYmd = null): array
    {
        $tz    = new \DateTimeZone(\App\Modules\Reports\Config\ReportConstants::TIMEZONE);
        $today = $todayYmd
            ? \DateTimeImmutable::createFromFormat('!Y-m-d', $todayYmd, $tz)
            : new \DateTimeImmutable('today', $tz);

        $startMonth = $today->modify('first day of this month')->sub(new \DateInterval('P12M'));
        $exclEnd    = $today->add(new \DateInterval('P1D'));

        $ymExpr = $this->db->DBDriver === 'SQLite3'
            ? "strftime('%Y-%m', issue_date)"
            : "DATE_FORMAT(issue_date, '%Y-%m')";

        $builder = $this->db->table($this->table)
            ->select("
                {$ymExpr} AS ym,
                SUM(CASE WHEN type = 'quote' THEN 1 ELSE 0 END) AS proforma_count,
                COALESCE(SUM(CASE WHEN type = 'quote' THEN grand_total_amount ELSE 0 END), 0) AS proforma_total,
                SUM(CASE WHEN type IN ('cash_sales_invoice', 'credit_sales_invoice') THEN 1 ELSE 0 END) AS sales_count,
                COALESCE(SUM(CASE WHEN type IN ('cash_sales_invoice', 'credit_sales_invoice') THEN grand_total_amount ELSE 0 END), 0) AS sales_total
            ", false)
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'approved')
            ->whereIn('type', ['quote', 'cash_sales_invoice', 'credit_sales_invoice'])
            ->where('issue_date >=', $startMonth->format('Y-m-d'))
            ->where('issue_date <', $exclEnd->format('Y-m-d'));

        if ($userIds !== []) {
            $builder->whereIn('user_id', $userIds);
        }

        $rows   = $builder->groupBy('ym')->orderBy('ym', 'ASC')->get()->getResultArray();
        $rowMap = [];
        foreach ($rows as $r) {
            $rowMap[(string) $r['ym']] = $r;
        }

        $series = [];
        $cursor = $startMonth;
        $endM   = $today->modify('first day of this month');
        while ($cursor <= $endM) {
            $ym       = $cursor->format('Y-m');
            $r        = $rowMap[$ym] ?? null;
            $series[] = [
                'ym'             => $ym,
                'label'          => $cursor->format('M Y'),
                'proforma_count' => (int) ($r['proforma_count'] ?? 0),
                'proforma_total' => (float) ($r['proforma_total'] ?? 0.0),
                'sales_count'    => (int) ($r['sales_count'] ?? 0),
                'sales_total'    => (float) ($r['sales_total'] ?? 0.0),
            ];
            $cursor = $cursor->add(new \DateInterval('P1M'));
        }

        return $series;
    }

    /**
     * Returns "today" attention counts: expiring approved proformas (next 7 days) & pending approvals.
     *
     * @param int[] $userIds
     * @return array{expiring_proformas: int, pending_approvals: int}
     */
    public function getAttentionCounts(array $userIds = [], ?string $todayYmd = null): array
    {
        $tz    = new \DateTimeZone(\App\Modules\Reports\Config\ReportConstants::TIMEZONE);
        $today = $todayYmd
            ? \DateTimeImmutable::createFromFormat('!Y-m-d', $todayYmd, $tz)
            : new \DateTimeImmutable('today', $tz);

        $in7Days = $today->add(new \DateInterval('P7D'))->format('Y-m-d');

        $expBuilder = $this->db->table($this->table)
            ->where('deleted_at IS NULL')
            ->where('type', \App\Modules\Reports\Config\ReportConstants::DOC_QUOTE)
            ->where('approval_status', 'approved')
            ->where('valid_until >=', $today->format('Y-m-d'))
            ->where('valid_until <=', $in7Days);

        if ($userIds !== []) {
            $expBuilder->whereIn('user_id', $userIds);
        }

        $pendBuilder = $this->db->table($this->table)
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'pending');

        if ($userIds !== []) {
            $pendBuilder->whereIn('user_id', $userIds);
        }

        return [
            'expiring_proformas' => (int) $expBuilder->countAllResults(),
            'pending_approvals'  => (int) $pendBuilder->countAllResults(),
        ];
    }

    /**
     * Reconciliation helper: compares headline (grand_total) vs line (quantity * unit_price) for approved sales.
     *
     * @return array{grand_total: float, sub_total: float, tax_total: float, line_total: float}
     */
    public function getSalesBasisReconciliation(\App\Modules\Reports\ValueObjects\ReportFilter $filter): array
    {
        $hdrBuilder = $this->db->table($this->table)
            ->select('COALESCE(SUM(grand_total_amount), 0) AS grand_total, COALESCE(SUM(sub_total_amount), 0) AS sub_total, COALESCE(SUM(tax_amount), 0) AS tax_total')
            ->where('deleted_at IS NULL')
            ->where('approval_status', 'approved')
            ->whereIn('type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('issue_date >=', $filter->dateFrom)
            ->where('issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $hdrBuilder->whereIn('user_id', $filter->userIds);
        }
        $hdr = $hdrBuilder->get()->getRowArray();

        $lineBuilder = $this->db->table('financial_documents fd')
            ->select('COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS line_total', false)
            ->join('financial_document_items fdi', 'fdi.financial_document_id = fd.id')
            ->where('fd.deleted_at IS NULL')
            ->where('fd.approval_status', 'approved')
            ->whereIn('fd.type', \App\Modules\Reports\Config\ReportConstants::SALES_DOC_TYPES)
            ->where('fd.issue_date >=', $filter->dateFrom)
            ->where('fd.issue_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $lineBuilder->whereIn('fd.user_id', $filter->userIds);
        }
        $line = $lineBuilder->get()->getRowArray();

        return [
            'grand_total' => (float) ($hdr['grand_total'] ?? 0.0),
            'sub_total'   => (float) ($hdr['sub_total'] ?? 0.0),
            'tax_total'   => (float) ($hdr['tax_total'] ?? 0.0),
            'line_total'  => (float) ($line['line_total'] ?? 0.0),
        ];
    }

    /**
     * Get chart data grouped by date for specified financial document types.
     *
     * This method retrieves the count of financial documents grouped by date for specific financial
     * document types (e.g., 'quote', 'credit_sales_invoice', 'cash_sales_invoice'). It supports an
     * optional date range for filtering the data, with a default range of the last 90 days.
     *
     * @param array $types       The financial document types to include (e.g., ['quote']).
     * @param string $start_date Optional start date for the date range (format: 'Y-m-d').
     * @param string $end_date   Optional end date for the date range (format: 'Y-m-d').
     * @return array             An array of grouped data (date and document count).
     */

    public function getFinancialDocumentTrendByQuantityAndType(
        $types = ["quote"],
        $start_date = null,
        $end_date = null
    ) {
        // Default date range: Last 90 days
        if (is_null($start_date)) {
            $start_date = date("Y-m-d", strtotime("-90 days"));
        }
        if (is_null($end_date)) {
            $end_date = date("Y-m-d"); // Current date
        }

        // Query to fetch data grouped by date within the specified range
        return $this->select(
            "DATE(issue_date) as date, COUNT(id) as document_count"
        )
            ->whereIn("type", $types) // Filter by document types
            ->where("DATE(issue_date) >=", $start_date) // Start date filter
            ->where("DATE(issue_date) <=", $end_date) // End date filter
            ->where("approval_status", "approved") // Status approved
            ->groupBy("DATE(issue_date)") // Group by issue date
            ->orderBy("DATE(issue_date)", "ASC") // Sort by issue date (ascending)
            ->findAll();
        }

    /**
     * Retrieves financial documents based on their type and the associated client ID.
     *
     * This method fetches financial documents from the `financial_documents` table that match
     * the specified type(s) and client ID. It allows filtering by one or more document types
     * (e.g., 'quote', 'sales_invoice') and a specific client.
     *
     * @param array $type An array of document types to filter by (e.g., ['quote', 'sales_invoice']).
     * @param int $clientId The ID of the client whose financial documents need to be retrieved.
     * @return array|null Returns an array of financial documents if found, or null if no matching records exist.
     */
    public function getFinancialDocumentByClientId(
        array $type = ["quote"],
        int $clientId = 0
    ) {
        if (empty($clientId)) {
            return null; // Ensure a valid client ID is provided
        }

        return $this->whereIn("type", $type) // Filter by the specified document types
            ->where("client_id", $clientId) // Filter by the provided client ID
            ->findAll(); // Retrieve all matching records
        }

    /**
     * Count Financial Documents for the past 7 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @return int
     */
    public function countFinancialDocumentPast7Days($types): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date("Y-m-d", strtotime("-7 days"));
        $today = date("Y-m-d");

        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $sevenDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        if (is_array($types)) {
            $builder->whereIn("type", $types);
        } else {
            $builder->where("type", $types);
        }

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count FinancialDocuments for the past 30 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @return int
     */
    public function countFinancialDocumentPast30Days($types): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date("Y-m-d", strtotime("-30 days"));
        $today = date("Y-m-d");

        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $thirtyDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        if (is_array($types)) {
            $builder->whereIn("type", $types);
        } else {
            $builder->where("type", $types);
        }

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count FinancialDocuments for the past 90 days by type(s).
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @return int
     */
    public function countFinancialDocumentPast90Days($types): int
    {
        // Define date range: past 90 days and today
        $ninetyDaysAgo = date("Y-m-d", strtotime("-90 days"));
        $today = date("Y-m-d");

        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $ninetyDaysAgo)
        ->where("DATE(issue_date) <=", $today);

        if (is_array($types)) {
            $builder->whereIn("type", $types);
        } else {
            $builder->where("type", $types);
        }

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Get the top-performing products or services based on revenue potential
     * from financial documents of type 'quote' within a specified date range.
     *
     * This method calculates the total revenue potential for each product/service
     * by multiplying the quantity with the unit price, then sorts them in descending order.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @param int $limit The number of top-performing products/services to return (default: 10).
     * @return array An array containing the top-performing products/services with revenue potential.
     */
    public function getTopQuotePerformingProducts(
        $startDate = null,
        $endDate = null,
        $limit = 10
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents to filter by type 'quote' and date range
        $builder
        ->select(
            "financial_document_items.item_id, items.title, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS revenue_potential"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->join("items", "items.id = financial_document_items.item_id")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.approval_status", "approved");

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by item and sort by revenue potential
        $builder
        ->groupBy("financial_document_items.item_id")
        ->orderBy("revenue_potential", "DESC")
        ->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Get the total amount of proforma invoices (quotes) generated per region within a date range.
     *
     * This method joins the financial_documents table with clients and regions
     * and calculates the total amount of proforma invoices per region.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @return array An array containing the regions and the total amount of proforma invoices generated.
     */
    public function getQuoteAmountsPerRegion($startDate = null, $endDate = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents, clients, and regions
        $builder
        ->select(
            "regions.short_title AS region_name, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->join("clients", "clients.id = financial_documents.client_id")
        ->join("regions", "regions.id = clients.region_id")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.approval_status", "approved");

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by region and order by total amount
        $builder
        ->groupBy("regions.short_title")
        ->orderBy("total_amount", "DESC");

        return $builder->get()->getResultArray();
    }

    /**
     * Get the monthly comparison of proforma invoice generation.
     *
     * This method calculates the total revenue of proforma invoices (quotes)
     * grouped by month and compares them over time.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @return array An array containing the total revenue of proforma invoices grouped by month.
     */
    public function getMonthlyProformaComparison(
        $startDate = null,
        $endDate = null
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents to filter by type 'quote'
        $builder
        ->select(
            "DATE_FORMAT(financial_documents.issue_date, '%Y-%m') AS month, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->where("financial_documents.type", "quote");

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by month and sort in ascending order
        $builder->groupBy("month")->orderBy("month", "ASC");

        return $builder->get()->getResultArray();
    }

    /**
     * Get the proforma invoices generated by each user.
     *
     * This method calculates the total revenue of proforma invoices (quotes)
     * grouped by user and retrieves the number of proforma invoices generated by each user.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @return \CodeIgniter\HTTP\Response JSON response containing the total revenue of proforma invoices grouped by user.
     */
    public function getProformaInvoicesByUser(
        string $startDate = null,
        string $endDate = null
    ): array {
        // Default to last 90 days if no dates are provided
        if (empty($startDate) || empty($endDate)) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d"); // Today
        }

        // Query to fetch proforma invoice count and amount per user
        $query = $this->db->query(
            "
            SELECT 
            u.id AS user_id,
            CONCAT(u.first_name, ' ', u.last_name) AS full_name,
            COUNT(fd.id) AS total_proforma_count,
            COALESCE(SUM(fdi.quantity * fdi.unit_price), 0) AS total_proforma_amount
            FROM users u
            LEFT JOIN financial_documents fd ON u.id = fd.user_id
            LEFT JOIN financial_document_items fdi ON fd.id = fdi.financial_document_id
            WHERE fd.type = 'quote'
            AND fd.issue_date BETWEEN ? AND ?
            GROUP BY u.id, u.first_name
            ORDER BY total_proforma_amount DESC
            ",
            [$startDate, $endDate]
        );

        return $query->getResultArray();
    }

    /**
     * Get the monthly comparison of financial document generation.
     *
     * This method calculates the total revenue of financial documents (quotes, cash sales invoices, credit sales invoices, etc.)
     * grouped by month and compares them over time.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param array $documentTypes An array of financial document types to include (e.g., ['quote', 'cash_sales_invoice', 'credit_sales_invoice']).
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @return array An array containing the total revenue of financial documents grouped by month.
     */
    public function getMonthlyFinancialDocumentsComparison(
        array $documentTypes,
        $startDate = null,
        $endDate = null
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents to filter by the specified types
        $builder
        ->select(
            "DATE_FORMAT(financial_documents.issue_date, '%Y-%m') AS month, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->whereIn("financial_documents.type", $documentTypes);

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by month and sort in ascending order
        $builder->groupBy("month")->orderBy("month", "ASC");

        return $builder->get()->getResultArray();
    }

    /**
     * Get the total amount of financial documents (quotes, cash sales invoices and credit sales invoices) generated per region within a date range.
     *
     * This method joins the financial_documents table with clients and regions
     * and calculates the total amount of financial documents per region.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @return array An array containing the regions and the total amount of financial documents generated.
     */
    public function getFinancialDocumentsAmountsPerRegion(
        array $documentTypes,
        $startDate = null,
        $endDate = null
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents, clients, and regions
        $builder
        ->select(
            "regions.short_title AS region_name, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->join("clients", "clients.id = financial_documents.client_id")
        ->join("regions", "regions.id = clients.region_id")
        ->whereIn("financial_documents.type", $documentTypes)
        ->where("financial_documents.approval_status", "approved");

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by region and order by total amount
        $builder
        ->groupBy("regions.short_title")
        ->orderBy("total_amount", "DESC");

        return $builder->get()->getResultArray();
    }

    /**
     * Get the top-performing products or services
     * from financial documents of type within a specified date range.
     *
     * This method calculates the total financial documents for each product/service
     * by multiplying the quantity with the unit price, then sorts them in descending order.
     *
     * If no date range is provided, it defaults to the last 90 days.
     *
     * @param string|null $startDate The start date for filtering financial documents (format: 'Y-m-d').
     * @param string|null $endDate   The end date for filtering financial documents (format: 'Y-m-d').
     * @param int $limit The number of top-performing products/services to return (default: 10).
     * @return array An array containing the top-performing products/services.
     */
    public function getTopFinancialDocumentsPerformingProducts(
        array $documentTypes,
        $startDate = null,
        $endDate = null,
        $limit = 10
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Ensure we join with financial_documents to filter by type 'quote' and date range
        $builder
        ->select(
            "financial_document_items.item_id, items.title, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS revenue_potential"
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->join("items", "items.id = financial_document_items.item_id")
        ->whereIn("financial_documents.type", $documentTypes)
        ->where("financial_documents.approval_status", "approved");

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by item and sort by revenue potential
        $builder
        ->groupBy("financial_document_items.item_id")
        ->orderBy("revenue_potential", "DESC")
        ->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Get the top-performing products or services by user-selected categories
     * from financial documents within a specified date range.
     *
     * @param array $documentTypes The financial document types to filter
     * @param array $categoryIds The category IDs to filter (dynamic from database)
     * @param string|null $startDate The start date for filtering
     * @param string|null $endDate The end date for filtering
     * @param int $limit The number of top-performing products/services per category
     * @return array An array containing the top-performing products/services grouped by category
     */
    public function getTopPerformingProductsByCategory(
        array $documentTypes,
        array $categoryIds,
        $startDate = null,
        $endDate = null,
        $limit = 10
    ): array {
        // If no categories provided, return empty array
        if (empty($categoryIds)) {
            return [];
        }

        $db = \Config\Database::connect();
        $builder = $db->table("financial_document_items");

        // Join with item_categories to get category details
        $builder
        ->select(
            '
            items.category_id,
            items.category_type,
            item_categories.name AS category_name,
            item_categories.description AS category_description,
            financial_document_items.item_id, 
            items.title, 
            items.code,
            items.part_number,
            items.manufacturer_name,
            items.model_number,
            SUM(financial_document_items.quantity * financial_document_items.unit_price) / SUM(financial_document_items.quantity) AS avg_selling_price,
            SUM(financial_document_items.quantity) AS total_quantity,
            SUM(financial_document_items.quantity * financial_document_items.unit_price) AS revenue_potential,
            COUNT(DISTINCT financial_documents.id) AS document_count,
            MAX(financial_documents.issue_date) AS last_sale_date
            '
        )
        ->join(
            "financial_documents",
            "financial_documents.id = financial_document_items.financial_document_id"
        )
        ->join("items", "items.id = financial_document_items.item_id")
        ->join(
            "item_categories",
            "item_categories.id = items.category_id",
            "left"
        )
        ->whereIn("financial_documents.type", $documentTypes)
        ->where("financial_documents.approval_status", "approved")
        ->where("financial_documents.deleted_at", null);

        // Apply user-selected categories filter using category_id (numeric)
        if (!empty($categoryIds)) {
            $builder->whereIn("items.category_id", $categoryIds);
        }

        // If no date range is provided, default to the last 90 days
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by category_id and item
        $builder
        ->groupBy(
            "items.category_id, items.category_type, item_categories.name, financial_document_items.item_id"
        )
        ->orderBy("item_categories.name", "ASC")
        ->orderBy("revenue_potential", "DESC");

        $results = $builder->get()->getResultArray();

        // Organize results by category_id with a limit per category
        $topPerformingByCategory = [];
        foreach ($results as $row) {
            $categoryId = $row["category_id"];
            $categoryName = $row["category_name"] ?? $row["category_type"]; // Fallback to category_type if name is null

            // Use category_id as the key
            if (!isset($topPerformingByCategory[$categoryId])) {
                $topPerformingByCategory[$categoryId] = [
                    "category_id" => $categoryId,
                    "category_type" => $row["category_type"],
                    "category_name" => $categoryName,
                    "category_description" =>
                    $row["category_description"] ?? "",
                    "items" => []
                ];
            }

            // Add item to the category if it hasn't reached the limit
            if (
                count($topPerformingByCategory[$categoryId]["items"]) < $limit
            ) {
                $topPerformingByCategory[$categoryId]["items"][] = $row;
            }
        }

        // Optional: Convert to simple array with category_name as key for backward compatibility
        $simpleResult = [];
        foreach ($topPerformingByCategory as $categoryData) {
            $key = $categoryData["category_name"]; // Use category_name as key
            $simpleResult[$key] = $categoryData["items"];
        }

        // If you want to keep the full data structure with category_id, return this instead:
        // return $topPerformingByCategory;

        return $simpleResult;
    }

    /**
     * Get Customer Segmentation for Quotes.
     *
     * This method fetches the customer segmentation report based on the quotes they have been issued.
     * It includes the total number of quotes, total value of quotes, average quote value,
     * total sales made, and the quote conversion rate (percentage of quotes converted to sales)
     * for each customer.
     *
     * @param string|null $startDate - The start date for the date range filter (optional). Defaults to 90 days ago if not provided.
     * @param string|null $endDate - The end date for the date range filter (optional). Defaults to today's date if not provided.
     * @param int $limit - The number of results to return (optional). Defaults to 10 if not provided.
     *
     * @return array - An associative array with the following columns:
     *      - customer_name (string): Name of the customer.
     *      - total_quotes (int): Total number of quotes issued to the customer.
     *      - total_quote_value (float): The total value of the customer's quotes.
     *      - avg_quote_value (float): The average value of the quotes for the customer.
     *      - total_sales (int): The total number of sales made for this customer.
     *      - quote_conversion_rate (float): The percentage of quotes that have been converted to sales.
     *
     * The method calculates the quote conversion rate using the formula:
     *      (Total Sales / Total Quotes) * 100
     *
     * It filters quotes by the "approved" status and calculates metrics for customers with quotes
     * within the specified date range.
     *
     * Example Usage:
     *      $report = getCustomerSegmentationForQuotes('2024-01-01', '2024-01-31', 10);
     *      // This fetches data for quotes issued between 2024-01-01 and 2024-01-31, limiting to 10 results.
     */
    public function getCustomerSegmentationForQuotes(
        $startDate = null,
        $endDate = null,
        $limit = 10
    ) {
        $db = \Config\Database::connect();
        $builder = $db->table("financial_documents");

        $builder
        ->select(
            '
            clients.customer_status AS customer_category,
            clients.title AS customer_name,
            COUNT(CASE WHEN financial_documents.type = "quote" THEN financial_documents.id END) AS total_quotes,
            COALESCE(SUM(CASE WHEN financial_documents.type = "quote" THEN financial_documents.sub_total_amount END), 0) AS total_quote_value,
            COALESCE(AVG(CASE WHEN financial_documents.type = "quote" THEN financial_documents.sub_total_amount END), 0) AS avg_quote_value,
            COUNT(CASE WHEN financial_documents.type IN ("sales_invoice", "cash_sales_invoice", "credit_sales_invoice") THEN financial_documents.id END) AS total_sales,
            COALESCE(SUM(CASE WHEN financial_documents.type IN ("sales_invoice", "cash_sales_invoice", "credit_sales_invoice") THEN financial_documents.sub_total_amount END), 0) AS total_sales_value,
            (
            CASE 
            WHEN COALESCE(SUM(CASE WHEN financial_documents.type = "quote" THEN financial_documents.sub_total_amount END), 0) > 0
            THEN 
            LEAST(
            ROUND(
            (
            COALESCE(SUM(CASE WHEN financial_documents.type IN ("sales_invoice", "cash_sales_invoice", "credit_sales_invoice") THEN financial_documents.sub_total_amount END), 0)
            / COALESCE(SUM(CASE WHEN financial_documents.type = "quote" THEN financial_documents.sub_total_amount END), 0)
            ) * 100, 2
            ), 
            100
            )
            ELSE 0
            END
            ) AS quote_conversion_rate
            '
        )
        ->join("clients", "clients.id = financial_documents.client_id")
        ->where("financial_documents.approval_status", "approved");

        // Default date range: last 90 days if not provided
        if (!$startDate || !$endDate) {
            $startDate = date("Y-m-d", strtotime("-90 days"));
            $endDate = date("Y-m-d");
        }

        // Apply date filter
        $builder->where("financial_documents.issue_date >=", $startDate);
        $builder->where("financial_documents.issue_date <=", $endDate);

        // Group by customer and order by quote value
        $builder
        ->groupBy("clients.id")
            ->having("total_quotes >", 0) // Exclude customers with no quotes
            ->orderBy("total_quote_value", "DESC")
            ->limit($limit);

            return $builder->get()->getResultArray();
        }

    /**
     * Sums the total amount of financial documents based on their type and the associated client ID.
     *
     * This method calculates the total sum of financial documents from the `financial_documents` table
     * that match the specified type(s) and client ID. It allows filtering by one or more document types
     * (e.g., 'quote', 'cash_sales_invoice', 'credit_sales_invoice') and a specific client.
     *
     * @param array $type An array of document types to filter by (e.g., ['quote', 'sales_invoice']).
     * @param int $clientId The ID of the client whose financial document sum needs to be calculated.
     * @return float Returns the total sum of financial documents if found, or 0 if no matching records exist.
     */
    public function sumFinancialDocumentByClientId(
        array $type = ["quote"],
        int $clientId = 0
    ) {
        if (empty($clientId)) {
            return 0; // Ensure a valid client ID is provided
        }

        return $this->whereIn("type", $type) // Filter by the specified document types
            ->where("client_id", $clientId) // Filter by the provided client ID
            ->selectSum("grand_total_amount") // Sum the grand_total_amount column
            ->get()
            ->getRow()->grand_total_amount ?? 0; // Return the sum or 0 if no records exist
        }

    /**
     * Count FinancialDocuments within a given date range by type(s).
     * If no start and end dates are provided, defaults to the past 90 days.
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @param string|null $startDate The start date (Y-m-d) or null to default to 90 days ago.
     * @param string|null $endDate The end date (Y-m-d) or null to default to today.
     * @return int
     */
    public function countFinancialDocuments(
        $types,
        ?string $startDate = null,
        ?string $endDate = null
    ): int {
        // Set default date range if not provided
        $startDate = $startDate ?: date("Y-m-d", strtotime("-90 days"));
        $endDate = $endDate ?: date("Y-m-d");

        $builder = $this->where("approval_status", "approved")
        ->where("DATE(issue_date) >=", $startDate)
        ->where("DATE(issue_date) <=", $endDate);

        if (is_array($types)) {
            $builder->whereIn("type", $types);
        } else {
            $builder->where("type", $types);
        }

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Sum FinancialDocuments within a given date range by type(s).
     * Defaults to the past 90 days if no date range is provided.
     *
     * @param array|string $types The document type(s) (e.g., 'quote', or ['cash_sales_invoice', 'credit_sales_invoice']).
     * @param string|null $startDate The start date (optional).
     * @param string|null $endDate The end date (optional).
     * @return float
     */
    public function sumFinancialDocuments(
        $types,
        $startDate = null,
        $endDate = null
    ): float {
        // Set default date range (past 90 days) if no date range is provided
        $startDate = $startDate ?? date("Y-m-d", strtotime("-90 days"));
        $endDate = $endDate ?? date("Y-m-d");

        // Prepare the query
        $builder = $this->db
        ->table("financial_documents")
        ->select(
            "SUM(financial_document_items.quantity * financial_document_items.unit_price) AS sales"
        )
        ->join(
            "financial_document_items",
            "financial_document_items.financial_document_id = financial_documents.id"
        )
        ->where("financial_documents.approval_status", "approved")
        ->where("DATE(financial_documents.issue_date) >=", $startDate)
        ->where("DATE(financial_documents.issue_date) <=", $endDate);

        // Check if $types is an array or a single string
        if (is_array($types)) {
            $builder->whereIn("financial_documents.type", $types);
        } else {
            $builder->where("financial_documents.type", $types);
        }

        // Query the database for the sum
        $result = $builder->get()->getRow();

        // Return the sum or 0.0 if no results found
        return $result->sales ?? 0.0;
    }

    /**
     * Get top sales by category within a specified date range and document types.
     *
     * This method calculates the total sales amount by category, optionally filtered
     * by document types and a custom date range. If no date range is provided, defaults to the past 3 months.
     *
     * @param array|string $types The document type(s) to filter (e.g., 'sales_invoice', ['cash_sales_invoice', 'credit_sales_invoice'])
     * @param string|null $startDate The start date for the report (optional, defaults to 3 months ago)
     * @param string|null $endDate The end date for the report (optional, defaults to today)
     * @return array An array of objects containing category types and their total sales
     */
    public function getTopFinancialDocumentsByCategory(
        $types,
        $startDate = null,
        $endDate = null
    ) {
        $startDate = $startDate ?? date("Y-m-d", strtotime("-3 months"));
        $endDate = $endDate ?? date("Y-m-d");

        $builder = $this->db
        ->table("financial_documents")
        ->select(
            "items.category_type, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_document_items",
            "financial_document_items.financial_document_id = financial_documents.id"
        )
        ->join("items", "items.id = financial_document_items.item_id")
        ->where("financial_documents.approval_status", "approved")
        ->where("DATE(financial_documents.issue_date) >=", $startDate)
        ->where("DATE(financial_documents.issue_date) <=", $endDate);

        if (is_array($types)) {
            $builder->whereIn("financial_documents.type", $types);
        } else {
            $builder->where("financial_documents.type", $types);
        }

        $builder
        ->groupBy("items.category_type")
        ->orderBy("total_amount", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Get sales distribution by customer within a specified date range and document types.
     *
     * This method calculates the total sales amount per customer, optionally filtered
     * by document types and a custom date range. Defaults to the past 3 months if no date range is provided.
     *
     * @param array|string $types The document type(s) to filter (e.g., 'sales_invoice', ['cash_sales_invoice', 'credit_sales_invoice'])
     * @param string|null $startDate The start date for the report (optional, defaults to 3 months ago)
     * @param string|null $endDate The end date for the report (optional, defaults to today)
     * @return array An array of objects containing customer names and their total sales
     */
    public function getFinancialDocumentsDistributionByCustomer(
        $types,
        $startDate = null,
        $endDate = null
    ) {
        $startDate = $startDate ?? date("Y-m-d", strtotime("-3 months"));
        $endDate = $endDate ?? date("Y-m-d");

        $builder = $this->db
        ->table("financial_documents")
        ->select(
            "clients.title AS customer_name, SUM(financial_document_items.quantity * financial_document_items.unit_price) AS total_amount"
        )
        ->join(
            "financial_document_items",
            "financial_document_items.financial_document_id = financial_documents.id"
        )
        ->join("clients", "clients.id = financial_documents.client_id")
        ->where("financial_documents.approval_status", "approved")
        ->where("DATE(financial_documents.issue_date) >=", $startDate)
        ->where("DATE(financial_documents.issue_date) <=", $endDate);

        if (is_array($types)) {
            $builder->whereIn("financial_documents.type", $types);
        } else {
            $builder->where("financial_documents.type", $types);
        }

        $builder
        ->groupBy("clients.id")
        ->orderBy("total_amount", "DESC")
        ->limit(10);

        return $builder->get()->getResult();
    }

    /**
     * Get a single financial document (Proforma Invoice or Quote) by ID.
     *
     * @param int $proformaId
     * @return object|null
     */
    public function getQuoteById($proformaId)
    {
        $builder = $this->builder();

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

        // Filter by ID
        $builder->where("financial_documents.id", $proformaId);

        return $builder->get()->getRow(); // Fetch a single result
    }

    /**
     * Get a single financial document (Proforma Invoice or Quote) by HASHID.
     *
     * @param int $proformaId
     * @return object|null
     */
    public function getQuoteByHashId($hashId)
    {
        $builder = $this->builder();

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

        // Filter by ID
        $builder->where("financial_documents.hash_id", $hashId);

        return $builder->get()->getRow();
    }

    /**
     *
     */
    public function getCreatorsWithNames(string $type = "quote")
    {
        return $this->db
        ->table("financial_documents fd")
        ->distinct()
        ->select("fd.user_id, fd.created_by, u.first_name, u.last_name")
        ->join("users u", "u.id = fd.created_by", "left")
        ->where("fd.type", "quote")
        ->where("fd.created_by IS NOT NULL")
        ->orderBy("u.first_name", "ASC")
        ->get()
        ->getResultArray();
    }

    /**
     *
     */
    public function getSalesByCategory($clientId)
    {
        $categories = [
            "cash_sales_invoice",
            "credit_sales_invoice",
            "sales_invoice"
        ];

        return $this->db
        ->table("financial_document_items fdi")
        ->select(
            "items.category_type as category, SUM(fd.grand_total_amount) as total_sales"
        )
        ->join(
            "financial_documents fd",
            "fd.id = fdi.financial_document_id"
        )
        ->join("items", "items.id = fdi.item_id")
        ->where("fd.client_id", $clientId)
        ->whereIn("fd.type", $categories)
            ->where("fd.deleted_at", null) // Ensure we don't count deleted invoices
            ->groupBy("items.category_type")
            ->orderBy("total_sales", "DESC")
            ->get()
            ->getResultArray();
        }

    /**
     * Report 1: Proforma to Sales Conversion within date range
     * Shows all Proformas and their converted Sales Invoices
     *
     * @param string $startDate Format: Y-m-d
     * @param string $endDate Format: Y-m-d
     * @return array
     */
    public function getProformaToSalesConversionReport(
        string $startDate,
        string $endDate
    ): array {
        // Get all proformas (quotes) within the date range that have been converted
        $proformas = $this->select(
            '
            financial_documents.id as proforma_id,
            financial_documents.reference_number as proforma_number,
            financial_documents.issue_date as proforma_date,
            financial_documents.user_id as sales_engineer_id,
            financial_documents.client_id,
            financial_documents.sub_total_amount as proforma_amount,
            financial_documents.grand_total_amount as proforma_grand_total,
            financial_documents.approval_status as proforma_status,
            financial_documents.created_at as proforma_created_at,
            CONCAT(u.first_name, " ", u.last_name) as sales_engineer_name
            '
        )
        ->join("users u", "u.id = financial_documents.user_id", "left")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.issue_date >=", $startDate)
        ->where("financial_documents.issue_date <=", $endDate)
        ->where("financial_documents.deleted_at IS NULL")
        ->orderBy("financial_documents.issue_date", "DESC")
        ->findAll();

        // Get converted sales invoices for these proformas
        $result = [];
        foreach ($proformas as $proforma) {
            $convertedInvoice = $this->select(
                '
                financial_documents.id as invoice_id,
                financial_documents.type as invoice_type,
                financial_documents.fs_number as invoice_number,
                financial_documents.issue_date as invoice_date,
                financial_documents.sub_total_amount as invoice_amount,
                financial_documents.grand_total_amount as invoice_grand_total,
                financial_documents.status as invoice_status,
                financial_documents.approval_status as invoice_approval_status
                '
            )
            ->where(
                "financial_documents.converted_from_id",
                $proforma["proforma_id"]
            )
            ->whereIn("financial_documents.type", [
                "cash_sales_invoice",
                "credit_sales_invoice"
            ])
            ->where("financial_documents.deleted_at IS NULL")
            ->first();

            $result[] = [
                "proforma_id" => $proforma["proforma_id"],
                "proforma_number" => $proforma["proforma_number"],
                "proforma_date" => $proforma["proforma_date"],
                "proforma_amount" => floatval($proforma["proforma_amount"]),
                "sales_engineer_id" => $proforma["sales_engineer_id"],
                "sales_engineer_name" => $proforma["sales_engineer_name"],
                "client_id" => $proforma["client_id"],
                "is_converted" => $convertedInvoice ? true : false,
                "conversion_date" => $convertedInvoice
                ? $convertedInvoice["invoice_date"]
                : null,
                "invoice_id" => $convertedInvoice
                ? $convertedInvoice["invoice_id"]
                : null,
                "invoice_number" => $convertedInvoice
                ? $convertedInvoice["invoice_number"]
                : null,
                "invoice_amount" => $convertedInvoice
                ? floatval($convertedInvoice["invoice_amount"])
                : null,
                "invoice_type" => $convertedInvoice
                ? $convertedInvoice["invoice_type"]
                : null,
                "invoice_status" => $convertedInvoice
                ? $convertedInvoice["invoice_status"]
                : null,
                "days_to_convert" => $this->calculateDaysToConvert(
                    $proforma["proforma_date"],
                    $convertedInvoice ? $convertedInvoice["invoice_date"] : null
                )
            ];
        }

        // Calculate summary statistics
        $summary = $this->calculateConversionSummary(
            $result,
            $startDate,
            $endDate
        );

        return [
            "date_range" => ["start" => $startDate, "end" => $endDate],
            "details" => $result,
            "summary" => $summary
        ];
    }

    /**
     * Report 2: Proforma Issued ➡️ Sales Invoice ➡️ Conversion Rate for each Sales Engineer
     *
     * @param string $startDate Format: Y-m-d
     * @param string $endDate Format: Y-m-d
     * @return array
     */
    public function getSalesEngineerConversionRateReport(
        string $startDate,
        string $endDate
    ): array {
        // Get all proformas grouped by sales engineer
        $proformasByEngineer = $this->select(
            '
            financial_documents.user_id as sales_engineer_id,
            CONCAT(u.first_name, " ", u.last_name) as sales_engineer_name,
            COUNT(financial_documents.id) as total_proformas_issued,
            SUM(financial_documents.grand_total_amount) as total_proforma_value
            '
        )
        ->join("users u", "u.id = financial_documents.user_id", "left")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.issue_date >=", $startDate)
        ->where("financial_documents.issue_date <=", $endDate)
        ->where("financial_documents.deleted_at IS NULL")
        ->groupBy("financial_documents.user_id")
        ->orderBy("total_proformas_issued", "DESC")
        ->findAll();

        $result = [];
        foreach ($proformasByEngineer as $engineer) {
            // Get converted invoices count for this engineer's proformas
            $conversionData = $this->select(
                '
                COUNT(DISTINCT financial_documents.id) as converted_count,
                SUM(financial_documents.grand_total_amount) as converted_value,
                AVG(DATEDIFF(inv.issue_date, financial_documents.issue_date)) as avg_conversion_days
                '
            )
            ->join(
                "financial_documents as inv",
                "inv.converted_from_id = financial_documents.id",
                "inner"
            )
            ->where("financial_documents.type", "quote")
            ->where(
                "financial_documents.user_id",
                $engineer["sales_engineer_id"]
            )
            ->where("financial_documents.issue_date >=", $startDate)
            ->where("financial_documents.issue_date <=", $endDate)
            ->whereIn("inv.type", [
                "cash_sales_invoice",
                "credit_sales_invoice"
            ])
            ->where("financial_documents.deleted_at IS NULL")
            ->where("inv.deleted_at IS NULL")
            ->first();

            // Get detailed converted proformas with their invoices
            $convertedDetails = $this->getEngineerConvertedDetails(
                $engineer["sales_engineer_id"],
                $startDate,
                $endDate
            );

            $totalProformas = intval($engineer["total_proformas_issued"]);
            $convertedCount = intval($conversionData["converted_count"] ?? 0);
            $conversionRate =
            $totalProformas > 0
            ? ($convertedCount / $totalProformas) * 100
            : 0;

            $result[] = [
                "sales_engineer_id" => $engineer["sales_engineer_id"],
                "sales_engineer_name" => $engineer["sales_engineer_name"],
                "total_proformas_issued" => $totalProformas,
                "total_proforma_value" => floatval(
                    $engineer["total_proforma_value"]
                ),
                "converted_count" => $convertedCount,
                "converted_value" => floatval(
                    $conversionData["converted_value"] ?? 0
                ),
                "conversion_rate" => round($conversionRate, 2),
                "avg_conversion_days" => round(
                    $conversionData["avg_conversion_days"] ?? 0,
                    1
                ),
                "pending_conversion_count" => $totalProformas - $convertedCount,
                "pending_conversion_value" =>
                floatval($engineer["total_proforma_value"]) -
                floatval($conversionData["converted_value"] ?? 0),
                "converted_details" => $convertedDetails
            ];
        }

        // Calculate overall conversion rate
        $overallData = $this->getOverallConversionStats($startDate, $endDate);

        return [
            "date_range" => ["start" => $startDate, "end" => $endDate],
            "engineers" => $result,
            "overall" => $overallData
        ];
    }

    /**
     * Get detailed converted proformas for a specific engineer
     *
     * @param int $engineerId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    private function getEngineerConvertedDetails(
        int $engineerId,
        string $startDate,
        string $endDate
    ): array {
        return $this->select(
            '
            financial_documents.id as proforma_id,
            financial_documents.reference_number as proforma_number,
            financial_documents.issue_date as proforma_date,
            financial_documents.grand_total_amount as proforma_amount,
            inv.id as invoice_id,
            inv.fs_number as invoice_number,
            inv.issue_date as invoice_date,
            inv.type as invoice_type,
            inv.grand_total_amount as invoice_amount,
            c.company_name as client_name
            '
        )
        ->join(
            "financial_documents as inv",
            "inv.converted_from_id = financial_documents.id",
            "inner"
        )
        ->join("clients c", "c.id = financial_documents.client_id", "left")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.user_id", $engineerId)
        ->where("financial_documents.issue_date >=", $startDate)
        ->where("financial_documents.issue_date <=", $endDate)
        ->whereIn("inv.type", [
            "cash_sales_invoice",
            "credit_sales_invoice"
        ])
        ->where("financial_documents.deleted_at IS NULL")
        ->where("inv.deleted_at IS NULL")
        ->orderBy("financial_documents.issue_date", "DESC")
        ->findAll();
    }

    /**
     * Get overall conversion statistics
     *
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    private function getOverallConversionStats(
        string $startDate,
        string $endDate
    ): array {
        $totalProformas = $this->where("type", "quote")
        ->where("issue_date >=", $startDate)
        ->where("issue_date <=", $endDate)
        ->where("deleted_at IS NULL")
        ->countAllResults();

        $convertedProformas = $this->distinct()
        ->select("financial_documents.id")
        ->join(
            "financial_documents as inv",
            "inv.converted_from_id = financial_documents.id",
            "inner"
        )
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.issue_date >=", $startDate)
        ->where("financial_documents.issue_date <=", $endDate)
        ->whereIn("inv.type", [
            "cash_sales_invoice",
            "credit_sales_invoice"
        ])
        ->where("financial_documents.deleted_at IS NULL")
        ->where("inv.deleted_at IS NULL")
        ->countAllResults();

        $totalProformaValue =
        $this->selectSum("grand_total_amount")
        ->where("type", "quote")
        ->where("issue_date >=", $startDate)
        ->where("issue_date <=", $endDate)
        ->where("deleted_at IS NULL")
        ->get()
        ->getRow()->grand_total_amount ?? 0;

        $convertedValue =
        $this->select("SUM(inv.grand_total_amount) as converted_value")
        ->join(
            "financial_documents as inv",
            "inv.converted_from_id = financial_documents.id",
            "inner"
        )
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.issue_date >=", $startDate)
        ->where("financial_documents.issue_date <=", $endDate)
        ->whereIn("inv.type", [
            "cash_sales_invoice",
            "credit_sales_invoice"
        ])
        ->where("financial_documents.deleted_at IS NULL")
        ->where("inv.deleted_at IS NULL")
        ->get()
        ->getRow()->converted_value ?? 0;

        return [
            "total_proformas_issued" => $totalProformas,
            "total_proformas_converted" => $convertedProformas,
            "overall_conversion_rate" =>
            $totalProformas > 0
            ? round(($convertedProformas / $totalProformas) * 100, 2)
            : 0,
            "total_proforma_value" => floatval($totalProformaValue),
            "total_converted_value" => floatval($convertedValue),
            "value_conversion_rate" =>
            $totalProformaValue > 0
            ? round(($convertedValue / $totalProformaValue) * 100, 2)
            : 0
        ];
    }

    /**
     * Helper: Calculate days between proforma issue and invoice issue
     *
     * @param string $proformaDate
     * @param string|null $invoiceDate
     * @return int|null
     */
    private function calculateDaysToConvert(
        ?string $proformaDate,
        ?string $invoiceDate
    ): ?int {
        if (!$proformaDate || !$invoiceDate) {
            return null;
        }

        $proforma = new \DateTime($proformaDate);
        $invoice = new \DateTime($invoiceDate);
        $interval = $proforma->diff($invoice);

        return $interval->days;
    }

    /**
     * Calculate conversion summary statistics
     *
     * @param array $reportData
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    private function calculateConversionSummary(
        array $reportData,
        string $startDate,
        string $endDate
    ): array {
        $totalProformas = count($reportData);
        $convertedCount = 0;
        $totalProformaAmount = 0;
        $totalConvertedAmount = 0;
        $conversionDays = [];

        foreach ($reportData as $item) {
            $totalProformaAmount += $item["proforma_amount"];
            if ($item["is_converted"]) {
                $convertedCount++;
                $totalConvertedAmount += $item["invoice_amount"];
                if ($item["days_to_convert"] !== null) {
                    $conversionDays[] = $item["days_to_convert"];
                }
            }
        }

        $avgConversionDays = !empty($conversionDays)
        ? array_sum($conversionDays) / count($conversionDays)
        : 0;

        return [
            "total_proformas_issued" => $totalProformas,
            "total_proformas_converted" => $convertedCount,
            "total_proformas_pending" => $totalProformas - $convertedCount,
            "conversion_rate" =>
            $totalProformas > 0
            ? round(($convertedCount / $totalProformas) * 100, 2)
            : 0,
            "total_proforma_amount" => round($totalProformaAmount, 2),
            "total_converted_amount" => round($totalConvertedAmount, 2),
            "conversion_value_rate" =>
            $totalProformaAmount > 0
            ? round(
                ($totalConvertedAmount / $totalProformaAmount) * 100,
                2
            )
            : 0,
            "average_conversion_days" => round($avgConversionDays, 1)
        ];
    }

    /**
     * Get all proformas that are pending conversion (issued but not yet converted to invoice)
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */
    public function getPendingConversionProformas(
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        $builder = $this->select(
            '
            financial_documents.id,
            financial_documents.reference_number as proforma_number,
            financial_documents.issue_date,
            financial_documents.grand_total_amount,
            financial_documents.client_id,
            CONCAT(u.first_name, " ", u.last_name) as sales_engineer_name,
            c.company_name as client_name
            '
        )
        ->join("users u", "u.id = financial_documents.user_id", "left")
        ->join("clients c", "c.id = financial_documents.client_id", "left")
        ->where("financial_documents.type", "quote")
        ->where("financial_documents.approval_status", "approved")
        ->where("financial_documents.deleted_at IS NULL")
        ->whereNotIn("financial_documents.id", function ($subquery) {
            $subquery
            ->select("converted_from_id")
            ->from("financial_documents")
            ->whereIn("type", [
                "cash_sales_invoice",
                "credit_sales_invoice"
            ])
            ->where("converted_from_id IS NOT NULL")
            ->where("deleted_at IS NULL");
        });

        if ($startDate) {
            $builder->where("financial_documents.issue_date >=", $startDate);
        }
        if ($endDate) {
            $builder->where("financial_documents.issue_date <=", $endDate);
        }

        return $builder
        ->orderBy("financial_documents.issue_date", "ASC")
        ->findAll();
    }

    /**
     * Get monthly conversion trends
     *
     * @param int $year
     * @return array
     */
    public function getMonthlyConversionTrends(int $year): array
    {
        $months = range(1, 12);
        $trends = [];

        foreach ($months as $month) {
            $startDate = sprintf("%d-%02d-01", $year, $month);
            $endDate = date("Y-m-t", strtotime($startDate));

            $stats = $this->getOverallConversionStats($startDate, $endDate);

            $trends[] = [
                "month" => date("F", mktime(0, 0, 0, $month, 1)),
                "month_number" => $month,
                "year" => $year,
                "proformas_issued" => $stats["total_proformas_issued"],
                "proformas_converted" => $stats["total_proformas_converted"],
                "conversion_rate" => $stats["overall_conversion_rate"],
                "proforma_value" => $stats["total_proforma_value"],
                "converted_value" => $stats["total_converted_value"]
            ];
        }

        return $trends;
    }

    /**
     * Get the sales invoice that was converted from a proforma invoice.
     *
     * @param int $proformaId The ID of the proforma invoice.
     * @return object|null The sales invoice record.
     */

    public function getLinkedSalesInvoice($proformaId)
    {
        // Look for the record that was "converted from" this ID
        return $this->where("converted_from_id", $proformaId)
        ->whereIn("type", [
            "sales_invoice",
            "cash_sales_invoice",
            "credit_sales_invoice"
        ])
        ->first();
    }

/**
 * Count quotes created today
 */
public function countQuotesToday(): int
{
    $today = date('Y-m-d');
    return $this->where('type', 'quote')
    ->where('DATE(created_at)', $today)
    ->countAllResults();
}

/**
 * Count quotes created in the past 7 days
 */
public function countQuotesPast7Days(): int
{
    $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
    return $this->where('type', 'quote')
    ->where('DATE(created_at) >=', $sevenDaysAgo)
    ->countAllResults();
}

/**
 * Count quotes created in the past 30 days
 */
public function countQuotesPast30Days(): int
{
    $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
    return $this->where('type', 'quote')
    ->where('DATE(created_at) >=', $thirtyDaysAgo)
    ->countAllResults();
}

/**
 * Get clients with quote counts for filter dropdown
 */
public function getClientsWithQuoteCounts(): array
{
    $db = \Config\Database::connect();
    
    $results = $db->table('financial_documents fd')
    ->select('c.id, c.title, COUNT(fd.id) as quote_count')
    ->join('clients c', 'c.id = fd.client_id')
    ->where('fd.type', 'quote')
    ->where('fd.deleted_at', null)
    ->groupBy('c.id, c.title')
    ->orderBy('c.title', 'ASC')
    ->get()
    ->getResultArray();
    
    $clients = [];
    foreach ($results as $result) {
        $clients[] = [
            'id' => $result['id'],
            'display' => $result['title'] . ' (' . $result['quote_count'] . ' quotes)'
        ];
    }
    
    return $clients;
}


    public function getClientIdsWithDocuments(array $types, array $clientIds): array
    {
        if ($types === [] || $clientIds === []) {
            return [];
        }

        $found = [];

        foreach (array_chunk($clientIds, 1000) as $chunk) {
            $rows = $this->select('client_id')
                ->whereIn('type', $types)
                ->whereIn('client_id', $chunk)
                ->groupBy('client_id')
                ->asArray()
                ->findAll();

            foreach ($rows as $r) {
                $found[(int) $r['client_id']] = true;
            }
        }

        return $found; // [client_id => true]
    }



}