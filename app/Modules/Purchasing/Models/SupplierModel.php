<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    protected $table = "suppliers";
    protected $primaryKey = "id";
    protected $returnType = \App\Modules\Purchasing\Entities\Supplier::class;
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        "id",
        "hash_id",
        "user_id",
        "region_id",
        "name",
        "tin",
        "vat",
        "contact_person",
        "phone",
        "phone_secondary",
        "position",
        "primary_email",
        "secondary_email",
        "web",
        "address",
        "city",
        "sub_city",
        "place",
        "zone",
        "wereda",
        "kebele",
        "house_number",
        "lead_time_days",
        "minimum_order_quantity",
        "notes"
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deleted_at = "deleted_at";

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric"
            ],

            "name" => [
                "label" => lang("Purchasing.labelSupplierName"),
                "rules" =>
                    "required|min_length[4]|max_length[250]|is_unique[suppliers.name,id,{id}]"
            ],
            "tin" => [
                "label" => lang("Purchasing.labelTin"),
                "rules" =>
                    'permit_empty|exact_length[10]|regex_match[/^[0-9]{10}$/]|is_unique[suppliers.tin,id,{id}]'
            ],

            "phone" => [
                "label" => lang("Purchasing.labelPhone"),
                "rules" => "permit_empty|min_length[10]|max_length[16]"
            ],
            "primary_email" => [
                "label" => lang("Purchasing.labelEmailAddress"),
                "rules" => "permit_empty|valid_email"
            ]
        ];
    }

    /**
     *
     *
     */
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

    /**
     * Retrieve an supplier by its ID.
     *
     * This method queries the database to find a single record
     * that matches the provided ID. If found, it returns
     * the supplier; otherwise, it returns null.
     *
     * @param string $id The ID of the supplier to retrieve.
     * @return object|null The retrieved supplier object or null if not found.
     */
    public function getSupplierById(int $id)
    {
        return $this->find($id);
    }

    /**
     * Retrieve an supplier by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the supplier; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the supplier to retrieve.
     * @return object|null The retrieved supplier object or null if not found.
     */
    public function getSupplierByHashId(string $hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * Gets a list of suppliers formatted for a select dropdown.
     *
     * @return array An associative array of supplier IDs and their names.
     */
    public function getSuppliersForSelect()
    {
        // Fetch all suppliers and order them by the 'name' column in ascending order.
        $suppliers = $this->orderBy("name", "ASC")->findAll();

        $suppliersForSelect = [];
        foreach ($suppliers as $supplier) {
            $suppliersForSelect[$supplier->id] = $supplier->name;
        }

        return $suppliersForSelect;
    }

    public function getActiveSuppliers()
    {
        return $this->where("is_active", 1)->orderBy("name", "ASC")->findAll();
    }

    /**
     * Fetches suppliers with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'name', 'phone', 'email').
     * @return array Of objects representing supplier records.
     */
    public function getSuppliersByFilters(array $filters = [])
    {
        $builder = $this->db->table("suppliers as s")->select("s.*");

        // Apply filters
        if (!empty($filters["search"])) {
            $builder
                ->groupStart()
                ->like("s.name", $filters["search"])
                ->orLike("s.contact_person", $filters["search"])
                ->orLike("s.phone", $filters["search"])
                ->orLike("s.primary_email", $filters["search"])
                ->groupEnd();
        }

        // Default order
        $builder->orderBy("s.name", "ASC");

        return $builder->get()->getResult();
    }

    /**
     * Gets the count of active suppliers.
     */
    public function getActiveSuppliersCount(): int
    {
        return $this->where("deleted_at", null)->countAllResults();
    }

    /**
     * Gets the count of inactive suppliers.
     */
    public function getInactiveSuppliersCount(): int
    {
        return $this->onlyDeleted()->countAllResults();
    }

    /**
     * Gets the count of suppliers created today.
     */
    public function getSuppliersToday(): int
    {
        $today = \CodeIgniter\I18n\Time::today()->toDateString();

        return $this->where("DATE(created_at)", $today)->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 7 days.
     */
    public function getSuppliersLast7Days(): int
    {
        $sevenDaysAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(7)
            ->toDateString();

        return $this->where(
            "DATE(created_at) >=",
            $sevenDaysAgo
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 30 days.
     */
    public function getSuppliersLast30Days(): int
    {
        $thirtyDaysAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(30)
            ->toDateString();

        return $this->where(
            "DATE(created_at) >=",
            $thirtyDaysAgo
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last 365 days.
     */
    public function getSuppliersLast365Days(): int
    {
        $oneYearAgo = \CodeIgniter\I18n\Time::now()
            ->subDays(365)
            ->toDateString();

        return $this->where(
            "DATE(created_at) >=",
            $oneYearAgo
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the current month.
     */
    public function getSuppliersCurrentMonth(): int
    {
        $currentMonth = \CodeIgniter\I18n\Time::now()->toDateString();

        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date("Y-m")
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the current year.
     */
    public function getSuppliersCurrentYear(): int
    {
        return $this->where("YEAR(created_at)", date("Y"))->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last month.
     */
    public function getSuppliersLastMonth(): int
    {
        $lastMonth = \CodeIgniter\I18n\Time::now()
            ->subMonths(1)
            ->toDateString();

        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date("Y-m", strtotime($lastMonth))
        )->countAllResults();
    }

    /**
     * Gets the count of suppliers created in the last year.
     */
    public function getSuppliersLastYear(): int
    {
        $lastYear = \CodeIgniter\I18n\Time::now()->subYears(1)->toDateString();

        return $this->where(
            "YEAR(created_at)",
            date("Y", strtotime($lastYear))
        )->countAllResults();
    }

    /**
     * Gets the count of all suppliers.
     */
    public function getAllSuppliersCount(): int
    {
        return $this->countAllResults();
    }

    /**
     * Gets the count of suppliers by status.
     *
     * @param string $status The status to filter by ('active', 'inactive').
     * @return int The count of suppliers with the specified status.
     */
    public function getSuppliersCountByStatus(string $status): int
    {
        if ($status === "active") {
            return $this->where("deleted_at", null)->countAllResults();
        } elseif ($status === "inactive") {
            return $this->onlyDeleted()->countAllResults();
        }
        return 0;
    }

    /**
     * Gets the count of suppliers by creation period.
     *
     * @param string $period The period to filter by ('today', 'last7days', 'last30days', 'last365days', 'currentmonth', 'currentyear', 'lastmonth', 'lastyear', 'all').
     * @return int The count of suppliers created within the specified period.
     */
    public function getSuppliersCountByPeriod(string $period): int
    {
        switch ($period) {
            case "today":
                return $this->getSuppliersToday();
            case "last7days":
                return $this->getSuppliersLast7Days();
            case "last30days":
                return $this->getSuppliersLast30Days();
            case "last365days":
                return $this->getSuppliersLast365Days();
            case "currentmonth":
                return $this->getSuppliersCurrentMonth();
            case "currentyear":
                return $this->getSuppliersCurrentYear();
            case "lastmonth":
                return $this->getSuppliersLastMonth();
            case "lastyear":
                return $this->getSuppliersLastYear();
            case "all":
                return $this->getAllSuppliersCount();
            default:
                return 0;
        }
    }

    /**
     * Search suppliers with fuzzy matching and similarity scoring
     * Combines database search with PHP similar_text for better results
     *
     * @param string $query Search query
     * @param int $limit Maximum results to return
     * @return array
     */
    public function searchSuppliers($query, $limit = 15)
    {
        $builder = $this->db->table("suppliers");
        $escapedQuery = $this->db->escapeString($query);

        // Split query into words
        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        // Select columns
        $builder->select('
        suppliers.id,
        suppliers.hash_id,
        suppliers.code,
        suppliers.name,
        suppliers.tin,
        suppliers.vat,
        suppliers.contact_person,
        suppliers.phone,
        suppliers.phone_secondary,
        suppliers.primary_email,
        suppliers.secondary_email,
        suppliers.address,
        suppliers.city,
        suppliers.region_id,
        regions.title as region_name
    ');

        // Add relevance score with both exact and partial matching
        $builder->select(
            "(
            -- Exact matches (highest priority)
            (CASE WHEN suppliers.name = '{$escapedQuery}' THEN 100 ELSE 0 END) +
            (CASE WHEN suppliers.code = '{$escapedQuery}' THEN 95 ELSE 0 END) +
            (CASE WHEN suppliers.tin = '{$escapedQuery}' THEN 90 ELSE 0 END) +
            (CASE WHEN suppliers.phone = '{$escapedQuery}' THEN 85 ELSE 0 END) +
            (CASE WHEN suppliers.primary_email = '{$escapedQuery}' THEN 85 ELSE 0 END) +
            
            -- Starts with (high priority)
            (CASE WHEN suppliers.name LIKE '{$escapedQuery}%' THEN 80 ELSE 0 END) +
            (CASE WHEN suppliers.code LIKE '{$escapedQuery}%' THEN 75 ELSE 0 END) +
            (CASE WHEN suppliers.tin LIKE '{$escapedQuery}%' THEN 70 ELSE 0 END) +
            (CASE WHEN suppliers.phone LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +
            (CASE WHEN suppliers.primary_email LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +
            
            -- Contains query (medium priority)
            (CASE WHEN suppliers.name LIKE '%{$escapedQuery}%' THEN 50 ELSE 0 END) +
            (CASE WHEN suppliers.code LIKE '%{$escapedQuery}%' THEN 45 ELSE 0 END) +
            (CASE WHEN suppliers.tin LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
            (CASE WHEN suppliers.vat LIKE '%{$escapedQuery}%' THEN 38 ELSE 0 END) +
            (CASE WHEN suppliers.phone LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
            (CASE WHEN suppliers.phone_secondary LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
            (CASE WHEN suppliers.primary_email LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
            (CASE WHEN suppliers.secondary_email LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
            (CASE WHEN suppliers.contact_person LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
            (CASE WHEN suppliers.address LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +
            (CASE WHEN suppliers.city LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +
            (CASE WHEN regions.title LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +
            
            -- Soundex (phonetic matching)
            (CASE WHEN SOUNDEX(suppliers.name) = SOUNDEX('{$escapedQuery}') THEN 60 ELSE 0 END) +
            (CASE WHEN SOUNDEX(suppliers.contact_person) = SOUNDEX('{$escapedQuery}') THEN 50 ELSE 0 END) +
            
            -- Individual word matches (for multi-word queries)
            " .
                $this->buildSupplierWordScoreSQL($validWords) .
                "
        ) as relevance_score"
        );

        // Join with regions table
        $builder->join("regions", "regions.id = suppliers.region_id", "left");

        // Build search conditions with OR between words
        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("suppliers.name", $word)
                    ->orLike("suppliers.code", $word)
                    ->orLike("suppliers.tin", $word)
                    ->orLike("suppliers.vat", $word)
                    ->orLike("suppliers.phone", $word)
                    ->orLike("suppliers.phone_secondary", $word)
                    ->orLike("suppliers.primary_email", $word)
                    ->orLike("suppliers.secondary_email", $word)
                    ->orLike("suppliers.contact_person", $word)
                    ->orLike("suppliers.address", $word)
                    ->orLike("suppliers.city", $word)
                    ->orLike("regions.title", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        } else {
            // Fallback for single character search
            $builder
                ->groupStart()
                ->like("suppliers.name", $query)
                ->orLike("suppliers.code", $query)
                ->orLike("suppliers.tin", $query)
                ->orLike("suppliers.phone", $query)
                ->orLike("suppliers.contact_person", $query)
                ->groupEnd();
        }

        // Get initial results from database
        $results = $builder
            ->orderBy("relevance_score", "DESC")
            ->orderBy("suppliers.name", "ASC")
            ->limit($limit * 2) // Get more results for re-scoring
            ->get()
            ->getResult();

        // If no results or low relevance, apply PHP similar_text for fuzzy matching
        if (empty($results) || $this->isSupplierLowRelevance($results)) {
            $results = $this->applySupplierFuzzyMatching(
                $results,
                $query,
                $limit
            );
        }

        // Apply additional similarity scoring using PHP similar_text
        $results = $this->applySupplierSimilarityScoring($results, $query);

        // Limit final results
        return array_slice($results, 0, $limit);
    }

    /**
     * Build SQL for individual word scoring for suppliers
     */
    private function buildSupplierWordScoreSQL($words)
    {
        if (empty($words)) {
            return "0";
        }

        $scoreParts = [];
        foreach ($words as $word) {
            $escapedWord = $this->db->escapeString($word);
            $scoreParts[] = "
            (CASE WHEN suppliers.name LIKE '%{$escapedWord}%' THEN 15 ELSE 0 END) +
            (CASE WHEN suppliers.code LIKE '%{$escapedWord}%' THEN 13 ELSE 0 END) +
            (CASE WHEN suppliers.tin LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
            (CASE WHEN suppliers.vat LIKE '%{$escapedWord}%' THEN 11 ELSE 0 END) +
            (CASE WHEN suppliers.phone LIKE '%{$escapedWord}%' THEN 10 ELSE 0 END) +
            (CASE WHEN suppliers.contact_person LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
            (CASE WHEN suppliers.primary_email LIKE '%{$escapedWord}%' THEN 8 ELSE 0 END) +
            (CASE WHEN suppliers.address LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END) +
            (CASE WHEN suppliers.city LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END) +
            (CASE WHEN regions.title LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END)
        ";
        }

        return implode(" + ", $scoreParts);
    }

    /**
     * Check if supplier results have low relevance
     */
    private function isSupplierLowRelevance($results)
    {
        if (empty($results)) {
            return true;
        }

        // Check if average relevance is below threshold
        $totalScore = 0;
        $count = count($results);

        foreach ($results as $result) {
            if (isset($result->relevance_score)) {
                $totalScore += $result->relevance_score;
            }
        }

        $averageScore = $totalScore / $count;

        // If average score is low, try fuzzy matching
        return $averageScore < 20;
    }

    /**
     * Apply PHP similar_text for fuzzy matching on suppliers
     */
    private function applySupplierFuzzyMatching(
        $existingResults,
        $query,
        $limit
    ) {
        // Get all suppliers if no results, otherwise get more for comparison
        if (empty($existingResults)) {
            $allSuppliers = $this->select(
                '
            suppliers.id,
            suppliers.hash_id,
            suppliers.code,
            suppliers.name,
            suppliers.tin,
            suppliers.vat,
            suppliers.contact_person,
            suppliers.phone,
            suppliers.phone_secondary,
            suppliers.primary_email,
            suppliers.secondary_email,
            suppliers.address,
            suppliers.city,
            suppliers.region_id,
            regions.title as region_name
        '
            )
                ->join("regions", "regions.id = suppliers.region_id", "left")
                ->findAll();
        } else {
            // Already have some results, get additional similar suppliers
            $existingIds = array_column($existingResults, "id");
            $allSuppliers = $this->select(
                '
            suppliers.id,
            suppliers.hash_id,
            suppliers.code,
            suppliers.name,
            suppliers.tin,
            suppliers.vat,
            suppliers.contact_person,
            suppliers.phone,
            suppliers.phone_secondary,
            suppliers.primary_email,
            suppliers.secondary_email,
            suppliers.address,
            suppliers.city,
            suppliers.region_id,
            regions.title as region_name
        '
            )
                ->join("regions", "regions.id = suppliers.region_id", "left")
                ->whereNotIn("suppliers.id", $existingIds)
                ->limit($limit * 3)
                ->findAll();
        }

        $similarItems = [];
        $queryLower = strtolower(trim($query));

        foreach ($allSuppliers as $supplier) {
            $nameLower = strtolower($supplier->name ?? "");
            $codeLower = strtolower($supplier->code ?? "");
            $tinLower = strtolower($supplier->tin ?? "");
            $vatLower = strtolower($supplier->vat ?? "");
            $phoneLower = strtolower($supplier->phone ?? "");
            $contactLower = strtolower($supplier->contact_person ?? "");
            $emailLower = strtolower($supplier->primary_email ?? "");
            $addressLower = strtolower($supplier->address ?? "");
            $cityLower = strtolower($supplier->city ?? "");
            $regionLower = strtolower($supplier->region_name ?? "");

            // Calculate similarity scores
            similar_text($queryLower, $nameLower, $nameSimilarity);
            similar_text($queryLower, $codeLower, $codeSimilarity);
            similar_text($queryLower, $tinLower, $tinSimilarity);
            similar_text($queryLower, $vatLower, $vatSimilarity);
            similar_text($queryLower, $phoneLower, $phoneSimilarity);
            similar_text($queryLower, $contactLower, $contactSimilarity);
            similar_text($queryLower, $emailLower, $emailSimilarity);
            similar_text($queryLower, $addressLower, $addressSimilarity);
            similar_text($queryLower, $cityLower, $citySimilarity);
            similar_text($queryLower, $regionLower, $regionSimilarity);

            // Check if query is substring
            $isSubstring =
                strpos($nameLower, $queryLower) !== false ||
                strpos($codeLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($vatLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false ||
                strpos($emailLower, $queryLower) !== false ||
                strpos($addressLower, $queryLower) !== false ||
                strpos($cityLower, $queryLower) !== false ||
                strpos($regionLower, $queryLower) !== false ||
                strpos($queryLower, $nameLower) !== false ||
                strpos($queryLower, $codeLower) !== false;

            // Check if any word matches
            $words = explode(" ", $queryLower);
            $wordMatch = false;
            foreach ($words as $word) {
                if (strlen($word) >= 2) {
                    if (
                        strpos($nameLower, $word) !== false ||
                        strpos($codeLower, $word) !== false ||
                        strpos($tinLower, $word) !== false ||
                        strpos($vatLower, $word) !== false ||
                        strpos($phoneLower, $word) !== false ||
                        strpos($contactLower, $word) !== false ||
                        strpos($emailLower, $word) !== false ||
                        strpos($addressLower, $word) !== false ||
                        strpos($cityLower, $word) !== false ||
                        strpos($regionLower, $word) !== false
                    ) {
                        $wordMatch = true;
                        break;
                    }
                }
            }

            $maxSimilarity = max(
                $nameSimilarity,
                $codeSimilarity,
                $tinSimilarity,
                $vatSimilarity,
                $phoneSimilarity,
                $contactSimilarity,
                $emailSimilarity,
                $addressSimilarity,
                $citySimilarity,
                $regionSimilarity
            );

            // Include if similarity is above threshold
            if ($maxSimilarity > 30 || $isSubstring || $wordMatch) {
                $supplierArray = [
                    "id" => $supplier->id,
                    "hash_id" => $supplier->hash_id,
                    "code" => $supplier->code,
                    "name" => $supplier->name,
                    "tin" => $supplier->tin,
                    "vat" => $supplier->vat,
                    "contact_person" => $supplier->contact_person,
                    "phone" => $supplier->phone,
                    "phone_secondary" => $supplier->phone_secondary,
                    "primary_email" => $supplier->primary_email,
                    "secondary_email" => $supplier->secondary_email,
                    "address" => $supplier->address,
                    "city" => $supplier->city,
                    "region_id" => $supplier->region_id,
                    "region_name" => $supplier->region_name ?? "",
                    "relevance_score" => $maxSimilarity * 1.5,
                    "similarity" => round($maxSimilarity, 1)
                ];

                $similarItems[] = (object) $supplierArray;
            }
        }

        // Merge with existing results
        $mergedResults = array_merge($existingResults, $similarItems);

        // Remove duplicates
        $uniqueResults = [];
        $seenIds = [];
        foreach ($mergedResults as $result) {
            if (!in_array($result->id, $seenIds)) {
                $seenIds[] = $result->id;
                $uniqueResults[] = $result;
            }
        }

        return $uniqueResults;
    }

    /**
     * Apply additional similarity scoring using PHP similar_text for suppliers
     */
    private function applySupplierSimilarityScoring($results, $query)
    {
        if (empty($results)) {
            return $results;
        }

        $queryLower = strtolower(trim($query));

        foreach ($results as $result) {
            $nameLower = strtolower($result->name ?? "");
            $codeLower = strtolower($result->code ?? "");
            $tinLower = strtolower($result->tin ?? "");
            $vatLower = strtolower($result->vat ?? "");
            $phoneLower = strtolower($result->phone ?? "");
            $contactLower = strtolower($result->contact_person ?? "");
            $emailLower = strtolower($result->primary_email ?? "");
            $addressLower = strtolower($result->address ?? "");
            $cityLower = strtolower($result->city ?? "");
            $regionLower = strtolower($result->region_name ?? "");

            // Calculate similarity
            similar_text($queryLower, $nameLower, $nameSim);
            similar_text($queryLower, $codeLower, $codeSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $vatLower, $vatSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $addressLower, $addressSim);
            similar_text($queryLower, $cityLower, $citySim);
            similar_text($queryLower, $regionLower, $regionSim);

            // Calculate word matches
            $wordMatchScore = 0;
            $queryWords = explode(" ", $queryLower);
            foreach ($queryWords as $word) {
                if (strlen($word) >= 2) {
                    if (stripos($nameLower, $word) !== false) {
                        $wordMatchScore += 10;
                    }
                    if (stripos($codeLower, $word) !== false) {
                        $wordMatchScore += 9;
                    }
                    if (stripos($tinLower, $word) !== false) {
                        $wordMatchScore += 8;
                    }
                    if (stripos($vatLower, $word) !== false) {
                        $wordMatchScore += 7;
                    }
                    if (stripos($phoneLower, $word) !== false) {
                        $wordMatchScore += 6;
                    }
                    if (stripos($contactLower, $word) !== false) {
                        $wordMatchScore += 8;
                    }
                    if (stripos($emailLower, $word) !== false) {
                        $wordMatchScore += 5;
                    }
                    if (stripos($addressLower, $word) !== false) {
                        $wordMatchScore += 5;
                    }
                    if (stripos($cityLower, $word) !== false) {
                        $wordMatchScore += 4;
                    }
                    if (stripos($regionLower, $word) !== false) {
                        $wordMatchScore += 4;
                    }
                }
            }

            // Calculate substring bonus
            $substringBonus = 0;
            if (strpos($nameLower, $queryLower) !== false) {
                $substringBonus += 20;
            }
            if (strpos($codeLower, $queryLower) !== false) {
                $substringBonus += 18;
            }
            if (strpos($tinLower, $queryLower) !== false) {
                $substringBonus += 15;
            }
            if (strpos($vatLower, $queryLower) !== false) {
                $substringBonus += 14;
            }
            if (strpos($phoneLower, $queryLower) !== false) {
                $substringBonus += 12;
            }
            if (strpos($contactLower, $queryLower) !== false) {
                $substringBonus += 15;
            }
            if (strpos($emailLower, $queryLower) !== false) {
                $substringBonus += 10;
            }
            if (strpos($addressLower, $queryLower) !== false) {
                $substringBonus += 8;
            }
            if (strpos($cityLower, $queryLower) !== false) {
                $substringBonus += 8;
            }
            if (strpos($regionLower, $queryLower) !== false) {
                $substringBonus += 8;
            }

            // Add to existing relevance score
            $existingScore = isset($result->relevance_score)
                ? (float) $result->relevance_score
                : 0;
            $maxSimilarity = max(
                $nameSim,
                $codeSim,
                $tinSim,
                $vatSim,
                $phoneSim,
                $contactSim,
                $emailSim,
                $addressSim,
                $citySim,
                $regionSim
            );
            $newScore =
                $existingScore +
                $maxSimilarity +
                $wordMatchScore +
                $substringBonus;

            // Store both scores for debugging
            $result->relevance_score = $newScore;
            $result->similarity_score = round($maxSimilarity, 1);
            $result->word_match_score = $wordMatchScore;
            $result->substring_bonus = $substringBonus;

            // Store individual similarities for debugging
            $result->name_similarity = round($nameSim, 1);
            $result->code_similarity = round($codeSim, 1);
            $result->tin_similarity = round($tinSim, 1);
            $result->vat_similarity = round($vatSim, 1);
            $result->phone_similarity = round($phoneSim, 1);
            $result->contact_similarity = round($contactSim, 1);
            $result->email_similarity = round($emailSim, 1);
            $result->address_similarity = round($addressSim, 1);
            $result->city_similarity = round($citySim, 1);
            $result->region_similarity = round($regionSim, 1);
        }

        // Sort by relevance score
        usort($results, function ($a, $b) {
            return ($b->relevance_score ?? 0) <=> ($a->relevance_score ?? 0);
        });

        return $results;
    }

    /**
     * Simplified version: Hybrid search using both database and PHP fuzzy matching
     * This is easier to use and maintain
     */
    public function searchSuppliersSimple($query, $limit = 15)
    {
        // First, try database search
        $dbResults = $this->searchSuppliersDatabase($query, $limit * 2);

        // If results found and relevance is good, return them
        if (!empty($dbResults) && $this->hasSupplierGoodRelevance($dbResults)) {
            return array_slice($dbResults, 0, $limit);
        }

        // Otherwise, apply fuzzy matching
        $fuzzyResults = $this->findSimilarSuppliers($query, 30);

        // If we have fuzzy results, merge with database results
        if (!empty($fuzzyResults)) {
            return $this->mergeAndSortSupplierResults(
                $dbResults,
                $fuzzyResults,
                $limit
            );
        }

        return array_slice($dbResults, 0, $limit);
    }

    /**
     * Database search only for suppliers
     */
    private function searchSuppliersDatabase($query, $limit = 15)
    {
        $builder = $this->db->table("suppliers");

        $builder->select('
        suppliers.id,
        suppliers.hash_id,
        suppliers.code,
        suppliers.name,
        suppliers.tin,
        suppliers.vat,
        suppliers.contact_person,
        suppliers.phone,
        suppliers.phone_secondary,
        suppliers.primary_email,
        suppliers.secondary_email,
        suppliers.address,
        suppliers.city,
        suppliers.region_id,
        regions.title as region_name
    ');

        $builder->join("regions", "regions.id = suppliers.region_id", "left");

        // Split query into words
        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("suppliers.name", $word)
                    ->orLike("suppliers.code", $word)
                    ->orLike("suppliers.tin", $word)
                    ->orLike("suppliers.vat", $word)
                    ->orLike("suppliers.phone", $word)
                    ->orLike("suppliers.phone_secondary", $word)
                    ->orLike("suppliers.primary_email", $word)
                    ->orLike("suppliers.secondary_email", $word)
                    ->orLike("suppliers.contact_person", $word)
                    ->orLike("suppliers.address", $word)
                    ->orLike("suppliers.city", $word)
                    ->orLike("regions.title", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        }

        return $builder
            ->orderBy("suppliers.name", "ASC")
            ->limit($limit)
            ->get()
            ->getResult();
    }

    /**
     * Check if supplier results have good relevance
     */
    private function hasSupplierGoodRelevance($results)
    {
        return !empty($results) && count($results) >= 3;
    }

    /**
     * Find similar suppliers using PHP similar_text
     */
    public function findSimilarSuppliers($query, $threshold = 30, $limit = 10)
    {
        $suppliers = $this->select(
            '
        suppliers.id,
        suppliers.hash_id,
        suppliers.code,
        suppliers.name,
        suppliers.tin,
        suppliers.vat,
        suppliers.contact_person,
        suppliers.phone,
        suppliers.phone_secondary,
        suppliers.primary_email,
        suppliers.secondary_email,
        suppliers.address,
        suppliers.city,
        suppliers.region_id,
        regions.title as region_name
    '
        )
            ->join("regions", "regions.id = suppliers.region_id", "left")
            ->findAll();

        $similar = [];
        $queryLower = strtolower(trim($query));

        foreach ($suppliers as $supplier) {
            $nameLower = strtolower($supplier->name ?? "");
            $codeLower = strtolower($supplier->code ?? "");
            $tinLower = strtolower($supplier->tin ?? "");
            $vatLower = strtolower($supplier->vat ?? "");
            $phoneLower = strtolower($supplier->phone ?? "");
            $contactLower = strtolower($supplier->contact_person ?? "");
            $emailLower = strtolower($supplier->primary_email ?? "");
            $addressLower = strtolower($supplier->address ?? "");
            $cityLower = strtolower($supplier->city ?? "");
            $regionLower = strtolower($supplier->region_name ?? "");

            // Calculate similarity for each field
            similar_text($queryLower, $nameLower, $nameSim);
            similar_text($queryLower, $codeLower, $codeSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $vatLower, $vatSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $addressLower, $addressSim);
            similar_text($queryLower, $cityLower, $citySim);
            similar_text($queryLower, $regionLower, $regionSim);

            $maxSimilarity = max(
                $nameSim,
                $codeSim,
                $tinSim,
                $vatSim,
                $phoneSim,
                $contactSim,
                $emailSim,
                $addressSim,
                $citySim,
                $regionSim
            );

            // Check if query is substring
            $isSubstring =
                strpos($nameLower, $queryLower) !== false ||
                strpos($codeLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($vatLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false ||
                strpos($emailLower, $queryLower) !== false ||
                strpos($addressLower, $queryLower) !== false ||
                strpos($cityLower, $queryLower) !== false ||
                strpos($regionLower, $queryLower) !== false;

            if ($maxSimilarity > $threshold || $isSubstring) {
                $supplierArray = [
                    "id" => $supplier->id,
                    "hash_id" => $supplier->hash_id,
                    "code" => $supplier->code,
                    "name" => $supplier->name,
                    "tin" => $supplier->tin,
                    "vat" => $supplier->vat,
                    "contact_person" => $supplier->contact_person,
                    "phone" => $supplier->phone,
                    "phone_secondary" => $supplier->phone_secondary,
                    "primary_email" => $supplier->primary_email,
                    "secondary_email" => $supplier->secondary_email,
                    "address" => $supplier->address,
                    "city" => $supplier->city,
                    "region_id" => $supplier->region_id,
                    "region_name" => $supplier->region_name ?? "",
                    "similarity" => round($maxSimilarity, 1),
                    "name_similarity" => round($nameSim, 1),
                    "code_similarity" => round($codeSim, 1),
                    "tin_similarity" => round($tinSim, 1),
                    "vat_similarity" => round($vatSim, 1),
                    "phone_similarity" => round($phoneSim, 1),
                    "contact_similarity" => round($contactSim, 1)
                ];
                $similar[] = $supplierArray;
            }
        }

        // Sort by similarity (highest first)
        usort($similar, function ($a, $b) {
            return $b["similarity"] <=> $a["similarity"];
        });

        return array_slice($similar, 0, $limit);
    }

    /**
     * Merge and sort supplier results
     */
    private function mergeAndSortSupplierResults(
        $dbResults,
        $fuzzyResults,
        $limit
    ) {
        $merged = [];
        $seenIds = [];

        // Add database results first
        foreach ($dbResults as $supplier) {
            if (!in_array($supplier->id, $seenIds)) {
                $seenIds[] = $supplier->id;
                $merged[] = $supplier;
            }
        }

        // Add fuzzy results
        foreach ($fuzzyResults as $supplier) {
            if (!in_array($supplier["id"], $seenIds)) {
                $seenIds[] = $supplier["id"];
                $merged[] = (object) $supplier;
            }
        }

        return array_slice($merged, 0, $limit);
    }
}
