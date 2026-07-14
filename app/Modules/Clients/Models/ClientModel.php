<?php

namespace App\Modules\Clients\Models;

use CodeIgniter\Model;
use App\Modules\Regions\Models\RegionsModel;

class ClientModel extends Model
{
    protected $table = "clients";
    protected $primaryKey = "id";

    protected $returnType = \App\Modules\Clients\Entities\Client::class; // default array
    protected $useSoftDeletes = true;

    public $regions = [];
    public $regionsKeys = [];

    protected $allowedFields = [
        "hash_id",
        "user_id",
        "region_id",
        "customer_status",
        "title",
        "tin",
        "vat",
        "gender",
        "address",
        "city",
        "sub_city",
        "place",
        "zone",
        "wereda",
        "kebele",
        "house_number",
        "web",
        "phone",
        "phone2",
        "phone3",
        "contact_person",
        "position",
        "primary_email",
        "secondary_email",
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

            "title" => [
                "label" => lang("Clients.labelClientNameOrPerson"),
                "rules" =>
                    "required|min_length[4]|max_length[250]|is_unique[clients.title,id,{id}]"
            ],
            "tin" => [
                "label" => lang("Clients.tin"),
                "rules" =>
                    'permit_empty|exact_length[10]|regex_match[/^[0-9]{10}$/]|is_unique[clients.tin,id,{id}]'
            ],
            "primary_email" => [
                "label" => lang("Clients.primaryEmail"),
                "rules" => "permit_empty|valid_email"
            ],
            "region_id" => [
                "label" => "Region",
                "rules" => "required"
            ],
            "place" => [
                "label" => "Place",
                "rules" => "trim|required|min_length[3]"
            ],
            "phone" => [
                "label" => lang("Clients.phone"),
                "rules" =>
                    "required|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]"
            ],
            "phone2" => [
                "label" => lang("Clients.phone2"),
                "rules" =>
                    "permit_empty|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]"
            ],
            "phone3" => [
                "label" => lang("Clients.phone3"),
                "rules" =>
                    "permit_empty|min_length[16]|max_length[16]|is_unique[clients.phone,id,{id}]|is_unique[clients.phone2,id,{id}]|is_unique[clients.phone3,id,{id}]"
            ]
        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getSalesRepresentatives()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        clients
        )"
        );

        return $query->getResultArray();
    }

    public function getClientsBySalesRepId($salesRepId = 0)
    {
        // code...
    }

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

    // Update client
    public function updateClient($id, $data)
    {
        $customer = $this->find($id);
        if ($customer->customer_status == "customer") {
            // Only allow updates to non-core fields
            $allowedFields = [
                "region_id",
                "tin",
                "vat",
                "gender",
                "address",
                "city",
                "sub_city",
                "place",
                "zone",
                "wereda",
                "kebele",
                "house_number",
                "web",
                "contact_person",
                "position",
                "primary_email",
                "secondary_email",
                "notes"
            ];
            $data = array_intersect_key($data, array_flip($allowedFields)); // Filter out disallowed fields
        }
        return $this->update($id, $data);
    }

    // Update lead customer
    public function updateLeadClient($id, $data)
    {
        $customer = $this->find($id);
        if ($customer->customer_status == "lead") {
            // Only allow updates to non-core fields
            $allowedFields = [
                "region_id",
                "tin",
                "vat",
                "gender",
                "address",
                "city",
                "sub_city",
                "place",
                "zone",
                "wereda",
                "kebele",
                "house_number",
                "web",
                "contact_person",
                "position",
                "primary_email",
                "secondary_email",
                "notes"
            ];
            $data = array_intersect_key($data, array_flip($allowedFields)); // Filter out disallowed fields
        }
        return $this->update($id, $data);
    }

    
    /**
     * Search clients with fuzzy matching and similarity scoring
     * Combines database search with PHP similar_text for better results
     *
     * @param string $query Search query
     * @param int $limit Maximum results to return
     * @return array
     */
    public function searchClients($query, $limit = 10)
    {
        $builder = $this->db->table("clients");
        $escapedQuery = $this->db->escapeString($query);

        // Split query into words
        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        // Select columns
        $builder->select('
        clients.id,
        clients.hash_id,
        clients.user_id,
        clients.customer_status,
        clients.title,
        clients.tin,
        clients.vat,
        clients.gender,
        clients.address,
        clients.city,
        clients.sub_city,
        clients.place,
        clients.zone,
        clients.wereda,
        clients.kebele,
        clients.house_number,
        clients.web,
        clients.phone,
        clients.phone2,
        clients.phone3,
        clients.contact_person,
        clients.position,
        clients.primary_email,
        clients.secondary_email,
        clients.notes,
        clients.region_id,
        regions.title as region_name
    ');

        // Add relevance score with both exact and partial matching
        $builder->select(
            "(
            -- Exact matches (highest priority)
            (CASE WHEN clients.title = '{$escapedQuery}' THEN 100 ELSE 0 END) +
            (CASE WHEN clients.tin = '{$escapedQuery}' THEN 95 ELSE 0 END) +
            (CASE WHEN clients.vat = '{$escapedQuery}' THEN 90 ELSE 0 END) +
            (CASE WHEN clients.phone = '{$escapedQuery}' THEN 85 ELSE 0 END) +
            (CASE WHEN clients.primary_email = '{$escapedQuery}' THEN 85 ELSE 0 END) +

            -- Starts with (high priority)
            (CASE WHEN clients.title LIKE '{$escapedQuery}%' THEN 80 ELSE 0 END) +
            (CASE WHEN clients.tin LIKE '{$escapedQuery}%' THEN 75 ELSE 0 END) +
            (CASE WHEN clients.vat LIKE '{$escapedQuery}%' THEN 70 ELSE 0 END) +
            (CASE WHEN clients.phone LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +
            (CASE WHEN clients.primary_email LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +

            -- Contains query (medium priority)
            (CASE WHEN clients.title LIKE '%{$escapedQuery}%' THEN 50 ELSE 0 END) +
            (CASE WHEN clients.tin LIKE '%{$escapedQuery}%' THEN 45 ELSE 0 END) +
            (CASE WHEN clients.vat LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
            (CASE WHEN clients.phone LIKE '%{$escapedQuery}%' THEN 38 ELSE 0 END) +
            (CASE WHEN clients.phone2 LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
            (CASE WHEN clients.phone3 LIKE '%{$escapedQuery}%' THEN 33 ELSE 0 END) +
            (CASE WHEN clients.primary_email LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
            (CASE WHEN clients.secondary_email LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
            (CASE WHEN clients.contact_person LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
            (CASE WHEN clients.position LIKE '%{$escapedQuery}%' THEN 28 ELSE 0 END) +
            (CASE WHEN clients.address LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +
            (CASE WHEN clients.city LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +
            (CASE WHEN clients.sub_city LIKE '%{$escapedQuery}%' THEN 22 ELSE 0 END) +
            (CASE WHEN clients.place LIKE '%{$escapedQuery}%' THEN 20 ELSE 0 END) +
            (CASE WHEN clients.zone LIKE '%{$escapedQuery}%' THEN 20 ELSE 0 END) +
            (CASE WHEN clients.wereda LIKE '%{$escapedQuery}%' THEN 20 ELSE 0 END) +
            (CASE WHEN clients.kebele LIKE '%{$escapedQuery}%' THEN 18 ELSE 0 END) +
            (CASE WHEN clients.house_number LIKE '%{$escapedQuery}%' THEN 15 ELSE 0 END) +
            (CASE WHEN clients.web LIKE '%{$escapedQuery}%' THEN 15 ELSE 0 END) +
            (CASE WHEN regions.title LIKE '%{$escapedQuery}%' THEN 25 ELSE 0 END) +

            -- Soundex (phonetic matching)
            (CASE WHEN SOUNDEX(clients.title) = SOUNDEX('{$escapedQuery}') THEN 60 ELSE 0 END) +
            (CASE WHEN SOUNDEX(clients.contact_person) = SOUNDEX('{$escapedQuery}') THEN 50 ELSE 0 END) +

            -- Individual word matches (for multi-word queries)
            " .
                $this->buildClientWordScoreSQL($validWords) .
                "
        ) as relevance_score"
        );

        // Join with regions table
        $builder->join("regions", "regions.id = clients.region_id", "left");

        // Build search conditions with OR between words
        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("clients.title", $word)
                    ->orLike("clients.tin", $word)
                    ->orLike("clients.vat", $word)
                    ->orLike("clients.phone", $word)
                    ->orLike("clients.phone2", $word)
                    ->orLike("clients.phone3", $word)
                    ->orLike("clients.primary_email", $word)
                    ->orLike("clients.secondary_email", $word)
                    ->orLike("clients.contact_person", $word)
                    ->orLike("clients.position", $word)
                    ->orLike("clients.address", $word)
                    ->orLike("clients.city", $word)
                    ->orLike("clients.sub_city", $word)
                    ->orLike("clients.place", $word)
                    ->orLike("clients.zone", $word)
                    ->orLike("clients.wereda", $word)
                    ->orLike("clients.kebele", $word)
                    ->orLike("clients.house_number", $word)
                    ->orLike("clients.web", $word)
                    ->orLike("regions.title", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        } else {
            // Fallback for single character search
            $builder
                ->groupStart()
                ->like("clients.title", $query)
                ->orLike("clients.tin", $query)
                ->orLike("clients.phone", $query)
                ->orLike("clients.contact_person", $query)
                ->orLike("clients.primary_email", $query)
                ->groupEnd();
        }

        // Get initial results from database
        $results = $builder
            ->orderBy("relevance_score", "DESC")
            ->orderBy("clients.title", "ASC")
            ->limit($limit * 2) // Get more results for re-scoring
            ->get()
            ->getResult();

        // If no results or low relevance, apply PHP similar_text for fuzzy matching
        if (empty($results) || $this->isClientLowRelevance($results)) {
            $results = $this->applyClientFuzzyMatching(
                $results,
                $query,
                $limit
            );
        }

        // Apply additional similarity scoring using PHP similar_text
        $results = $this->applyClientSimilarityScoring($results, $query);

        // Limit final results
        return array_slice($results, 0, $limit);
    }

    /**
     * Build SQL for individual word scoring for clients
     */
    private function buildClientWordScoreSQL($words)
    {
        if (empty($words)) {
            return "0";
        }

        $scoreParts = [];
        foreach ($words as $word) {
            $escapedWord = $this->db->escapeString($word);
            $scoreParts[] = "
            (CASE WHEN clients.title LIKE '%{$escapedWord}%' THEN 15 ELSE 0 END) +
            (CASE WHEN clients.tin LIKE '%{$escapedWord}%' THEN 13 ELSE 0 END) +
            (CASE WHEN clients.vat LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
            (CASE WHEN clients.phone LIKE '%{$escapedWord}%' THEN 10 ELSE 0 END) +
            (CASE WHEN clients.phone2 LIKE '%{$escapedWord}%' THEN 9 ELSE 0 END) +
            (CASE WHEN clients.phone3 LIKE '%{$escapedWord}%' THEN 9 ELSE 0 END) +
            (CASE WHEN clients.contact_person LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
            (CASE WHEN clients.position LIKE '%{$escapedWord}%' THEN 8 ELSE 0 END) +
            (CASE WHEN clients.primary_email LIKE '%{$escapedWord}%' THEN 8 ELSE 0 END) +
            (CASE WHEN clients.address LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END) +
            (CASE WHEN clients.city LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END) +
            (CASE WHEN clients.sub_city LIKE '%{$escapedWord}%' THEN 6 ELSE 0 END) +
            (CASE WHEN clients.place LIKE '%{$escapedWord}%' THEN 5 ELSE 0 END) +
            (CASE WHEN clients.zone LIKE '%{$escapedWord}%' THEN 5 ELSE 0 END) +
            (CASE WHEN clients.wereda LIKE '%{$escapedWord}%' THEN 5 ELSE 0 END) +
            (CASE WHEN clients.kebele LIKE '%{$escapedWord}%' THEN 4 ELSE 0 END) +
            (CASE WHEN regions.title LIKE '%{$escapedWord}%' THEN 7 ELSE 0 END)
        ";
        }

        return implode(" + ", $scoreParts);
    }

    /**
     * Check if client results have low relevance
     */
    private function isClientLowRelevance($results)
    {
        if (empty($results)) {
            return true;
        }

        $totalScore = 0;
        $count = count($results);

        foreach ($results as $result) {
            if (isset($result->relevance_score)) {
                $totalScore += $result->relevance_score;
            }
        }

        $averageScore = $totalScore / $count;

        return $averageScore < 20;
    }

    /**
     * Apply PHP similar_text for fuzzy matching on clients
     */
    private function applyClientFuzzyMatching($existingResults, $query, $limit)
    {
        $selectFields = '
        clients.id,
        clients.hash_id,
        clients.user_id,
        clients.customer_status,
        clients.title,
        clients.tin,
        clients.vat,
        clients.gender,
        clients.address,
        clients.city,
        clients.sub_city,
        clients.place,
        clients.zone,
        clients.wereda,
        clients.kebele,
        clients.house_number,
        clients.web,
        clients.phone,
        clients.phone2,
        clients.phone3,
        clients.contact_person,
        clients.position,
        clients.primary_email,
        clients.secondary_email,
        clients.notes,
        clients.region_id,
        regions.title as region_name
    ';

        if (empty($existingResults)) {
            $allClients = $this->select($selectFields)
                ->join("regions", "regions.id = clients.region_id", "left")
                ->findAll();
        } else {
            $existingIds = array_column($existingResults, "id");
            $allClients = $this->select($selectFields)
                ->join("regions", "regions.id = clients.region_id", "left")
                ->whereNotIn("clients.id", $existingIds)
                ->limit($limit * 3)
                ->findAll();
        }

        $similarItems = [];
        $queryLower = strtolower(trim($query));

        foreach ($allClients as $client) {
            $titleLower = strtolower($client->title ?? "");
            $tinLower = strtolower($client->tin ?? "");
            $vatLower = strtolower($client->vat ?? "");
            $phoneLower = strtolower($client->phone ?? "");
            $phone2Lower = strtolower($client->phone2 ?? "");
            $phone3Lower = strtolower($client->phone3 ?? "");
            $contactLower = strtolower($client->contact_person ?? "");
            $positionLower = strtolower($client->position ?? "");
            $emailLower = strtolower($client->primary_email ?? "");
            $addressLower = strtolower($client->address ?? "");
            $cityLower = strtolower($client->city ?? "");
            $subCityLower = strtolower($client->sub_city ?? "");
            $placeLower = strtolower($client->place ?? "");
            $zoneLower = strtolower($client->zone ?? "");
            $weredaLower = strtolower($client->wereda ?? "");
            $kebeleLower = strtolower($client->kebele ?? "");
            $regionLower = strtolower($client->region_name ?? "");

            similar_text($queryLower, $titleLower, $titleSimilarity);
            similar_text($queryLower, $tinLower, $tinSimilarity);
            similar_text($queryLower, $vatLower, $vatSimilarity);
            similar_text($queryLower, $phoneLower, $phoneSimilarity);
            similar_text($queryLower, $phone2Lower, $phone2Similarity);
            similar_text($queryLower, $phone3Lower, $phone3Similarity);
            similar_text($queryLower, $contactLower, $contactSimilarity);
            similar_text($queryLower, $positionLower, $positionSimilarity);
            similar_text($queryLower, $emailLower, $emailSimilarity);
            similar_text($queryLower, $addressLower, $addressSimilarity);
            similar_text($queryLower, $cityLower, $citySimilarity);
            similar_text($queryLower, $subCityLower, $subCitySimilarity);
            similar_text($queryLower, $placeLower, $placeSimilarity);
            similar_text($queryLower, $zoneLower, $zoneSimilarity);
            similar_text($queryLower, $weredaLower, $weredaSimilarity);
            similar_text($queryLower, $kebeleLower, $kebeleSimilarity);
            similar_text($queryLower, $regionLower, $regionSimilarity);

            $isSubstring =
                strpos($titleLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($vatLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($phone2Lower, $queryLower) !== false ||
                strpos($phone3Lower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false ||
                strpos($positionLower, $queryLower) !== false ||
                strpos($emailLower, $queryLower) !== false ||
                strpos($addressLower, $queryLower) !== false ||
                strpos($cityLower, $queryLower) !== false ||
                strpos($subCityLower, $queryLower) !== false ||
                strpos($placeLower, $queryLower) !== false ||
                strpos($zoneLower, $queryLower) !== false ||
                strpos($weredaLower, $queryLower) !== false ||
                strpos($kebeleLower, $queryLower) !== false ||
                strpos($regionLower, $queryLower) !== false ||
                strpos($queryLower, $titleLower) !== false;

            $words = explode(" ", $queryLower);
            $wordMatch = false;
            foreach ($words as $word) {
                if (strlen($word) >= 2) {
                    if (
                        strpos($titleLower, $word) !== false ||
                        strpos($tinLower, $word) !== false ||
                        strpos($vatLower, $word) !== false ||
                        strpos($phoneLower, $word) !== false ||
                        strpos($phone2Lower, $word) !== false ||
                        strpos($phone3Lower, $word) !== false ||
                        strpos($contactLower, $word) !== false ||
                        strpos($positionLower, $word) !== false ||
                        strpos($emailLower, $word) !== false ||
                        strpos($addressLower, $word) !== false ||
                        strpos($cityLower, $word) !== false ||
                        strpos($subCityLower, $word) !== false ||
                        strpos($placeLower, $word) !== false ||
                        strpos($zoneLower, $word) !== false ||
                        strpos($weredaLower, $word) !== false ||
                        strpos($kebeleLower, $word) !== false ||
                        strpos($regionLower, $word) !== false
                    ) {
                        $wordMatch = true;
                        break;
                    }
                }
            }

            $maxSimilarity = max(
                $titleSimilarity,
                $tinSimilarity,
                $vatSimilarity,
                $phoneSimilarity,
                $phone2Similarity,
                $phone3Similarity,
                $contactSimilarity,
                $positionSimilarity,
                $emailSimilarity,
                $addressSimilarity,
                $citySimilarity,
                $subCitySimilarity,
                $placeSimilarity,
                $zoneSimilarity,
                $weredaSimilarity,
                $kebeleSimilarity,
                $regionSimilarity
            );

            if ($maxSimilarity > 30 || $isSubstring || $wordMatch) {
                $similarItems[] = (object) [
                    "id" => $client->id,
                    "hash_id" => $client->hash_id,
                    "user_id" => $client->user_id,
                    "customer_status" => $client->customer_status,
                    "title" => $client->title,
                    "tin" => $client->tin,
                    "vat" => $client->vat,
                    "gender" => $client->gender,
                    "address" => $client->address,
                    "city" => $client->city,
                    "sub_city" => $client->sub_city,
                    "place" => $client->place,
                    "zone" => $client->zone,
                    "wereda" => $client->wereda,
                    "kebele" => $client->kebele,
                    "house_number" => $client->house_number,
                    "web" => $client->web,
                    "phone" => $client->phone,
                    "phone2" => $client->phone2,
                    "phone3" => $client->phone3,
                    "contact_person" => $client->contact_person,
                    "position" => $client->position,
                    "primary_email" => $client->primary_email,
                    "secondary_email" => $client->secondary_email,
                    "notes" => $client->notes,
                    "region_id" => $client->region_id,
                    "region_name" => $client->region_name ?? "",
                    "relevance_score" => $maxSimilarity * 1.5,
                    "similarity" => round($maxSimilarity, 1)
                ];
            }
        }

        // Merge with existing results and deduplicate
        $mergedResults = array_merge($existingResults, $similarItems);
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
     * Apply additional similarity scoring using PHP similar_text for clients
     */
    private function applyClientSimilarityScoring($results, $query)
    {
        if (empty($results)) {
            return $results;
        }

        $queryLower = strtolower(trim($query));

        foreach ($results as $result) {
            $titleLower = strtolower($result->title ?? "");
            $tinLower = strtolower($result->tin ?? "");
            $vatLower = strtolower($result->vat ?? "");
            $phoneLower = strtolower($result->phone ?? "");
            $phone2Lower = strtolower($result->phone2 ?? "");
            $phone3Lower = strtolower($result->phone3 ?? "");
            $contactLower = strtolower($result->contact_person ?? "");
            $positionLower = strtolower($result->position ?? "");
            $emailLower = strtolower($result->primary_email ?? "");
            $addressLower = strtolower($result->address ?? "");
            $cityLower = strtolower($result->city ?? "");
            $subCityLower = strtolower($result->sub_city ?? "");
            $placeLower = strtolower($result->place ?? "");
            $zoneLower = strtolower($result->zone ?? "");
            $weredaLower = strtolower($result->wereda ?? "");
            $kebeleLower = strtolower($result->kebele ?? "");
            $regionLower = strtolower($result->region_name ?? "");

            similar_text($queryLower, $titleLower, $titleSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $vatLower, $vatSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $phone2Lower, $phone2Sim);
            similar_text($queryLower, $phone3Lower, $phone3Sim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $positionLower, $positionSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $addressLower, $addressSim);
            similar_text($queryLower, $cityLower, $citySim);
            similar_text($queryLower, $subCityLower, $subCitySim);
            similar_text($queryLower, $placeLower, $placeSim);
            similar_text($queryLower, $zoneLower, $zoneSim);
            similar_text($queryLower, $weredaLower, $weredaSim);
            similar_text($queryLower, $kebeleLower, $kebeleSim);
            similar_text($queryLower, $regionLower, $regionSim);

            // Word match scoring
            $wordMatchScore = 0;
            $queryWords = explode(" ", $queryLower);
            foreach ($queryWords as $word) {
                if (strlen($word) >= 2) {
                    if (stripos($titleLower, $word) !== false) {
                        $wordMatchScore += 10;
                    }
                    if (stripos($tinLower, $word) !== false) {
                        $wordMatchScore += 9;
                    }
                    if (stripos($vatLower, $word) !== false) {
                        $wordMatchScore += 8;
                    }
                    if (stripos($phoneLower, $word) !== false) {
                        $wordMatchScore += 7;
                    }
                    if (stripos($phone2Lower, $word) !== false) {
                        $wordMatchScore += 6;
                    }
                    if (stripos($phone3Lower, $word) !== false) {
                        $wordMatchScore += 6;
                    }
                    if (stripos($contactLower, $word) !== false) {
                        $wordMatchScore += 8;
                    }
                    if (stripos($positionLower, $word) !== false) {
                        $wordMatchScore += 5;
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
                    if (stripos($subCityLower, $word) !== false) {
                        $wordMatchScore += 4;
                    }
                    if (stripos($placeLower, $word) !== false) {
                        $wordMatchScore += 3;
                    }
                    if (stripos($zoneLower, $word) !== false) {
                        $wordMatchScore += 3;
                    }
                    if (stripos($weredaLower, $word) !== false) {
                        $wordMatchScore += 3;
                    }
                    if (stripos($kebeleLower, $word) !== false) {
                        $wordMatchScore += 3;
                    }
                    if (stripos($regionLower, $word) !== false) {
                        $wordMatchScore += 4;
                    }
                }
            }

            // Substring bonus
            $substringBonus = 0;
            if (strpos($titleLower, $queryLower) !== false) {
                $substringBonus += 20;
            }
            if (strpos($tinLower, $queryLower) !== false) {
                $substringBonus += 18;
            }
            if (strpos($vatLower, $queryLower) !== false) {
                $substringBonus += 16;
            }
            if (strpos($phoneLower, $queryLower) !== false) {
                $substringBonus += 14;
            }
            if (strpos($phone2Lower, $queryLower) !== false) {
                $substringBonus += 12;
            }
            if (strpos($phone3Lower, $queryLower) !== false) {
                $substringBonus += 12;
            }
            if (strpos($contactLower, $queryLower) !== false) {
                $substringBonus += 15;
            }
            if (strpos($positionLower, $queryLower) !== false) {
                $substringBonus += 8;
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
            if (strpos($subCityLower, $queryLower) !== false) {
                $substringBonus += 6;
            }
            if (strpos($placeLower, $queryLower) !== false) {
                $substringBonus += 5;
            }
            if (strpos($zoneLower, $queryLower) !== false) {
                $substringBonus += 5;
            }
            if (strpos($weredaLower, $queryLower) !== false) {
                $substringBonus += 5;
            }
            if (strpos($kebeleLower, $queryLower) !== false) {
                $substringBonus += 4;
            }
            if (strpos($regionLower, $queryLower) !== false) {
                $substringBonus += 8;
            }

            $existingScore = isset($result->relevance_score)
                ? (float) $result->relevance_score
                : 0;

            $maxSimilarity = max(
                $titleSim,
                $tinSim,
                $vatSim,
                $phoneSim,
                $phone2Sim,
                $phone3Sim,
                $contactSim,
                $positionSim,
                $emailSim,
                $addressSim,
                $citySim,
                $subCitySim,
                $placeSim,
                $zoneSim,
                $weredaSim,
                $kebeleSim,
                $regionSim
            );

            $result->relevance_score =
                $existingScore +
                $maxSimilarity +
                $wordMatchScore +
                $substringBonus;
            $result->similarity_score = round($maxSimilarity, 1);
            $result->word_match_score = $wordMatchScore;
            $result->substring_bonus = $substringBonus;

            // Individual field similarities (useful for debugging)
            $result->title_similarity = round($titleSim, 1);
            $result->tin_similarity = round($tinSim, 1);
            $result->vat_similarity = round($vatSim, 1);
            $result->phone_similarity = round($phoneSim, 1);
            $result->phone2_similarity = round($phone2Sim, 1);
            $result->phone3_similarity = round($phone3Sim, 1);
            $result->contact_similarity = round($contactSim, 1);
            $result->position_similarity = round($positionSim, 1);
            $result->email_similarity = round($emailSim, 1);
            $result->address_similarity = round($addressSim, 1);
            $result->city_similarity = round($citySim, 1);
            $result->sub_city_similarity = round($subCitySim, 1);
            $result->place_similarity = round($placeSim, 1);
            $result->zone_similarity = round($zoneSim, 1);
            $result->wereda_similarity = round($weredaSim, 1);
            $result->kebele_similarity = round($kebeleSim, 1);
            $result->region_similarity = round($regionSim, 1);
        }

        usort($results, function ($a, $b) {
            return ($b->relevance_score ?? 0) <=> ($a->relevance_score ?? 0);
        });

        return $results;
    }

    /**
     * Simplified version: Hybrid search using both database and PHP fuzzy matching
     */
    public function searchClientsSimple($query, $limit = 15)
    {
        $dbResults = $this->searchClientsDatabase($query, $limit * 2);

        if (!empty($dbResults) && $this->hasClientGoodRelevance($dbResults)) {
            return array_slice($dbResults, 0, $limit);
        }

        $fuzzyResults = $this->findSimilarClients($query, 30);

        if (!empty($fuzzyResults)) {
            return $this->mergeAndSortClientResults(
                $dbResults,
                $fuzzyResults,
                $limit
            );
        }

        return array_slice($dbResults, 0, $limit);
    }

    /**
     * Database search only for clients
     */
    private function searchClientsDatabase($query, $limit = 15)
    {
        $builder = $this->db->table("clients");

        $builder->select('
        clients.id,
        clients.hash_id,
        clients.user_id,
        clients.customer_status,
        clients.title,
        clients.tin,
        clients.vat,
        clients.gender,
        clients.address,
        clients.city,
        clients.sub_city,
        clients.place,
        clients.zone,
        clients.wereda,
        clients.kebele,
        clients.house_number,
        clients.web,
        clients.phone,
        clients.phone2,
        clients.phone3,
        clients.contact_person,
        clients.position,
        clients.primary_email,
        clients.secondary_email,
        clients.notes,
        clients.region_id,
        regions.title as region_name
    ');

        $builder->join("regions", "regions.id = clients.region_id", "left");

        $words = preg_split("/\s+/", trim($query));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("clients.title", $word)
                    ->orLike("clients.tin", $word)
                    ->orLike("clients.vat", $word)
                    ->orLike("clients.phone", $word)
                    ->orLike("clients.phone2", $word)
                    ->orLike("clients.phone3", $word)
                    ->orLike("clients.primary_email", $word)
                    ->orLike("clients.secondary_email", $word)
                    ->orLike("clients.contact_person", $word)
                    ->orLike("clients.position", $word)
                    ->orLike("clients.address", $word)
                    ->orLike("clients.city", $word)
                    ->orLike("clients.sub_city", $word)
                    ->orLike("clients.place", $word)
                    ->orLike("clients.zone", $word)
                    ->orLike("clients.wereda", $word)
                    ->orLike("clients.kebele", $word)
                    ->orLike("regions.title", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        }

        return $builder
            ->orderBy("clients.title", "ASC")
            ->limit($limit)
            ->get()
            ->getResult();
    }

    /**
     * Check if client results have good relevance
     */
    private function hasClientGoodRelevance($results)
    {
        return !empty($results) && count($results) >= 3;
    }

    /**
     * Find similar clients using PHP similar_text
     */
    public function findSimilarClients($query, $threshold = 30, $limit = 10)
    {
        $clients = $this->select(
            '
        clients.id,
        clients.hash_id,
        clients.user_id,
        clients.customer_status,
        clients.title,
        clients.tin,
        clients.vat,
        clients.gender,
        clients.address,
        clients.city,
        clients.sub_city,
        clients.place,
        clients.zone,
        clients.wereda,
        clients.kebele,
        clients.house_number,
        clients.web,
        clients.phone,
        clients.phone2,
        clients.phone3,
        clients.contact_person,
        clients.position,
        clients.primary_email,
        clients.secondary_email,
        clients.notes,
        clients.region_id,
        regions.title as region_name
    '
        )
            ->join("regions", "regions.id = clients.region_id", "left")
            ->findAll();

        $similar = [];
        $queryLower = strtolower(trim($query));

        foreach ($clients as $client) {
            $titleLower = strtolower($client->title ?? "");
            $tinLower = strtolower($client->tin ?? "");
            $vatLower = strtolower($client->vat ?? "");
            $phoneLower = strtolower($client->phone ?? "");
            $phone2Lower = strtolower($client->phone2 ?? "");
            $phone3Lower = strtolower($client->phone3 ?? "");
            $contactLower = strtolower($client->contact_person ?? "");
            $positionLower = strtolower($client->position ?? "");
            $emailLower = strtolower($client->primary_email ?? "");
            $addressLower = strtolower($client->address ?? "");
            $cityLower = strtolower($client->city ?? "");
            $subCityLower = strtolower($client->sub_city ?? "");
            $placeLower = strtolower($client->place ?? "");
            $zoneLower = strtolower($client->zone ?? "");
            $weredaLower = strtolower($client->wereda ?? "");
            $kebeleLower = strtolower($client->kebele ?? "");
            $regionLower = strtolower($client->region_name ?? "");

            similar_text($queryLower, $titleLower, $titleSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $vatLower, $vatSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $phone2Lower, $phone2Sim);
            similar_text($queryLower, $phone3Lower, $phone3Sim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $positionLower, $positionSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $addressLower, $addressSim);
            similar_text($queryLower, $cityLower, $citySim);
            similar_text($queryLower, $subCityLower, $subCitySim);
            similar_text($queryLower, $placeLower, $placeSim);
            similar_text($queryLower, $zoneLower, $zoneSim);
            similar_text($queryLower, $weredaLower, $weredaSim);
            similar_text($queryLower, $kebeleLower, $kebeleSim);
            similar_text($queryLower, $regionLower, $regionSim);

            $maxSimilarity = max(
                $titleSim,
                $tinSim,
                $vatSim,
                $phoneSim,
                $phone2Sim,
                $phone3Sim,
                $contactSim,
                $positionSim,
                $emailSim,
                $addressSim,
                $citySim,
                $subCitySim,
                $placeSim,
                $zoneSim,
                $weredaSim,
                $kebeleSim,
                $regionSim
            );

            $isSubstring =
                strpos($titleLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($vatLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($phone2Lower, $queryLower) !== false ||
                strpos($phone3Lower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false ||
                strpos($positionLower, $queryLower) !== false ||
                strpos($emailLower, $queryLower) !== false ||
                strpos($addressLower, $queryLower) !== false ||
                strpos($cityLower, $queryLower) !== false ||
                strpos($subCityLower, $queryLower) !== false ||
                strpos($placeLower, $queryLower) !== false ||
                strpos($zoneLower, $queryLower) !== false ||
                strpos($weredaLower, $queryLower) !== false ||
                strpos($kebeleLower, $queryLower) !== false ||
                strpos($regionLower, $queryLower) !== false;

            if ($maxSimilarity > $threshold || $isSubstring) {
                $similar[] = [
                    "id" => $client->id,
                    "hash_id" => $client->hash_id,
                    "user_id" => $client->user_id,
                    "customer_status" => $client->customer_status,
                    "title" => $client->title,
                    "tin" => $client->tin,
                    "vat" => $client->vat,
                    "gender" => $client->gender,
                    "address" => $client->address,
                    "city" => $client->city,
                    "sub_city" => $client->sub_city,
                    "place" => $client->place,
                    "zone" => $client->zone,
                    "wereda" => $client->wereda,
                    "kebele" => $client->kebele,
                    "house_number" => $client->house_number,
                    "web" => $client->web,
                    "phone" => $client->phone,
                    "phone2" => $client->phone2,
                    "phone3" => $client->phone3,
                    "contact_person" => $client->contact_person,
                    "position" => $client->position,
                    "primary_email" => $client->primary_email,
                    "secondary_email" => $client->secondary_email,
                    "notes" => $client->notes,
                    "region_id" => $client->region_id,
                    "region_name" => $client->region_name ?? "",
                    "similarity" => round($maxSimilarity, 1),
                    "title_similarity" => round($titleSim, 1),
                    "tin_similarity" => round($tinSim, 1),
                    "vat_similarity" => round($vatSim, 1),
                    "phone_similarity" => round($phoneSim, 1),
                    "contact_similarity" => round($contactSim, 1)
                ];
            }
        }

        usort($similar, function ($a, $b) {
            return $b["similarity"] <=> $a["similarity"];
        });

        return array_slice($similar, 0, $limit);
    }

    /**
     * Merge and sort client results
     */
    private function mergeAndSortClientResults(
        $dbResults,
        $fuzzyResults,
        $limit
    ) {
        $merged = [];
        $seenIds = [];

        foreach ($dbResults as $client) {
            if (!in_array($client->id, $seenIds)) {
                $seenIds[] = $client->id;
                $merged[] = $client;
            }
        }

        foreach ($fuzzyResults as $client) {
            if (!in_array($client["id"], $seenIds)) {
                $seenIds[] = $client["id"];
                $merged[] = (object) $client;
            }
        }

        return array_slice($merged, 0, $limit);
    }
}
