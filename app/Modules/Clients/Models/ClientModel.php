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
        "notes",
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
     * @param string $searchTerm Search query
     * @param int $limit Maximum results to return
     * @return array
     */
    public function searchForAutocomplete($searchTerm, $limit = 10)
    {
        // Return early if search term is empty
        if (empty($searchTerm)) {
            return [];
        }
        
        $builder = $this->db->table("clients");
        $escapedQuery = $this->db->escapeString($searchTerm);
        
        // Split query into words
        $words = preg_split("/\s+/", trim($searchTerm));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });
        
        // Select columns
        $builder->select('clients.*');
        
        // Add relevance score with both exact and partial matching
        $builder->select(
            "(
                -- Exact matches (highest priority)
                (CASE WHEN clients.title = '{$escapedQuery}' THEN 100 ELSE 0 END) +
                (CASE WHEN clients.tin = '{$escapedQuery}' THEN 90 ELSE 0 END) +
                (CASE WHEN clients.phone = '{$escapedQuery}' THEN 85 ELSE 0 END) +
                (CASE WHEN clients.primary_email = '{$escapedQuery}' THEN 85 ELSE 0 END) +
                
                -- Starts with (high priority)
                (CASE WHEN clients.title LIKE '{$escapedQuery}%' THEN 80 ELSE 0 END) +
                (CASE WHEN clients.tin LIKE '{$escapedQuery}%' THEN 70 ELSE 0 END) +
                (CASE WHEN clients.phone LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +
                (CASE WHEN clients.primary_email LIKE '{$escapedQuery}%' THEN 65 ELSE 0 END) +
                
                -- Contains query (medium priority)
                (CASE WHEN clients.title LIKE '%{$escapedQuery}%' THEN 50 ELSE 0 END) +
                (CASE WHEN clients.tin LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
                (CASE WHEN clients.phone LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
                (CASE WHEN clients.phone2 LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
                (CASE WHEN clients.primary_email LIKE '%{$escapedQuery}%' THEN 35 ELSE 0 END) +
                (CASE WHEN clients.secondary_email LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
                (CASE WHEN clients.contact_person LIKE '%{$escapedQuery}%' THEN 40 ELSE 0 END) +
                (CASE WHEN clients.position LIKE '%{$escapedQuery}%' THEN 30 ELSE 0 END) +
                (CASE WHEN clients.notes LIKE '%{$escapedQuery}%' THEN 20 ELSE 0 END) +
                
                -- Soundex (phonetic matching)
                (CASE WHEN SOUNDEX(clients.title) = SOUNDEX('{$escapedQuery}') THEN 60 ELSE 0 END) +
                (CASE WHEN SOUNDEX(clients.contact_person) = SOUNDEX('{$escapedQuery}') THEN 50 ELSE 0 END) +
                
                -- Individual word matches (for multi-word queries)
                " . $this->buildClientWordScoreSQL($validWords) . "
            ) as relevance_score"
        );
        
        // Build search conditions with OR between words
        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder->orGroupStart()
                    ->like("clients.title", $word)
                    ->orLike("clients.tin", $word)
                    ->orLike("clients.phone", $word)
                    ->orLike("clients.phone2", $word)
                    ->orLike("clients.primary_email", $word)
                    ->orLike("clients.secondary_email", $word)
                    ->orLike("clients.contact_person", $word)
                    ->orLike("clients.position", $word)
                    ->orLike("clients.notes", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        } else {
            // Fallback for single character search
            $builder->groupStart()
                ->like("clients.title", $searchTerm)
                ->orLike("clients.tin", $searchTerm)
                ->orLike("clients.phone", $searchTerm)
                ->orLike("clients.contact_person", $searchTerm)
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
            $results = $this->applyClientFuzzyMatching($results, $searchTerm, $limit);
        }
        
        // Apply additional similarity scoring using PHP similar_text
        $results = $this->applyClientSimilarityScoring($results, $searchTerm);
        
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
                (CASE WHEN clients.tin LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
                (CASE WHEN clients.phone LIKE '%{$escapedWord}%' THEN 10 ELSE 0 END) +
                (CASE WHEN clients.contact_person LIKE '%{$escapedWord}%' THEN 12 ELSE 0 END) +
                (CASE WHEN clients.primary_email LIKE '%{$escapedWord}%' THEN 8 ELSE 0 END) +
                (CASE WHEN clients.position LIKE '%{$escapedWord}%' THEN 8 ELSE 0 END)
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
     * Apply PHP similar_text for fuzzy matching on clients
     */
    private function applyClientFuzzyMatching($existingResults, $searchTerm, $limit)
    {
        // Get all clients if no results, otherwise get more for comparison
        if (empty($existingResults)) {
            $allClients = $this->findAll();
        } else {
            // Already have some results, get additional similar clients
            $existingIds = array_column($existingResults, "id");
            $allClients = $this->whereNotIn("id", $existingIds)
                ->limit($limit * 3)
                ->findAll();
        }
        
        $similarItems = [];
        $queryLower = strtolower(trim($searchTerm));
        
        foreach ($allClients as $client) {
            // Skip if client doesn't have required properties
            if (!isset($client->id)) {
                continue;
            }
            
            $titleLower = strtolower($client->title ?? "");
            $tinLower = strtolower($client->tin ?? "");
            $phoneLower = strtolower($client->phone ?? "");
            $contactLower = strtolower($client->contact_person ?? "");
            $emailLower = strtolower($client->primary_email ?? "");
            $notesLower = strtolower($client->notes ?? "");
            
            // Calculate similarity scores for key fields
            similar_text($queryLower, $titleLower, $titleSimilarity);
            similar_text($queryLower, $tinLower, $tinSimilarity);
            similar_text($queryLower, $phoneLower, $phoneSimilarity);
            similar_text($queryLower, $contactLower, $contactSimilarity);
            similar_text($queryLower, $emailLower, $emailSimilarity);
            similar_text($queryLower, $notesLower, $notesSimilarity);
            
            // Check if query is substring in any field
            $isSubstring = (
                strpos($titleLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false ||
                strpos($emailLower, $queryLower) !== false ||
                strpos($notesLower, $queryLower) !== false
            );
            
            // Check if any word matches
            $words = explode(" ", $queryLower);
            $wordMatch = false;
            foreach ($words as $word) {
                if (strlen($word) >= 2) {
                    if (
                        strpos($titleLower, $word) !== false ||
                        strpos($tinLower, $word) !== false ||
                        strpos($phoneLower, $word) !== false ||
                        strpos($contactLower, $word) !== false ||
                        strpos($emailLower, $word) !== false ||
                        strpos($notesLower, $word) !== false
                    ) {
                        $wordMatch = true;
                        break;
                    }
                }
            }
            
            // Calculate max similarity across all fields
            $maxSimilarity = max(
                $titleSimilarity,
                $tinSimilarity,
                $phoneSimilarity,
                $contactSimilarity,
                $emailSimilarity,
                $notesSimilarity
            );
            
            // Include if similarity is above threshold
            if ($maxSimilarity > 30 || $isSubstring || $wordMatch) {
                // Convert client to array safely
                $clientArray = (array) $client;
                
                $clientArray["relevance_score"] = $maxSimilarity * 1.5;
                $clientArray["similarity"] = round($maxSimilarity, 1);
                $clientArray["title_similarity"] = round($titleSimilarity, 1);
                $clientArray["tin_similarity"] = round($tinSimilarity, 1);
                $clientArray["phone_similarity"] = round($phoneSimilarity, 1);
                $clientArray["contact_similarity"] = round($contactSimilarity, 1);
                
                $similarItems[] = (object) $clientArray;
            }
        }
        
        // Merge with existing results
        $mergedResults = array_merge($existingResults, $similarItems);
        
        // Remove duplicates safely
        $uniqueResults = [];
        $seenIds = [];
        foreach ($mergedResults as $result) {
            // Skip if result doesn't have an ID
            if (!isset($result->id)) {
                continue;
            }
            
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
    private function applyClientSimilarityScoring($results, $searchTerm)
    {
        if (empty($results)) {
            return $results;
        }
        
        $queryLower = strtolower(trim($searchTerm));
        
        foreach ($results as $result) {
            // Skip if result doesn't have required properties
            if (!isset($result->id) || !isset($result->title)) {
                continue;
            }
            
            $titleLower = strtolower($result->title ?? "");
            $tinLower = strtolower($result->tin ?? "");
            $phoneLower = strtolower($result->phone ?? "");
            $contactLower = strtolower($result->contact_person ?? "");
            $emailLower = strtolower($result->primary_email ?? "");
            $notesLower = strtolower($result->notes ?? "");
            
            // Calculate similarity for all fields
            similar_text($queryLower, $titleLower, $titleSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $notesLower, $notesSim);
            
            // Calculate word matches
            $wordMatchScore = 0;
            $queryWords = explode(" ", $queryLower);
            foreach ($queryWords as $word) {
                if (strlen($word) >= 2) {
                    if (stripos($titleLower, $word) !== false) $wordMatchScore += 10;
                    if (stripos($tinLower, $word) !== false) $wordMatchScore += 8;
                    if (stripos($phoneLower, $word) !== false) $wordMatchScore += 6;
                    if (stripos($contactLower, $word) !== false) $wordMatchScore += 8;
                    if (stripos($emailLower, $word) !== false) $wordMatchScore += 5;
                    if (stripos($notesLower, $word) !== false) $wordMatchScore += 3;
                }
            }
            
            // Calculate substring bonus
            $substringBonus = 0;
            if (strpos($titleLower, $queryLower) !== false) $substringBonus += 20;
            if (strpos($tinLower, $queryLower) !== false) $substringBonus += 15;
            if (strpos($phoneLower, $queryLower) !== false) $substringBonus += 12;
            if (strpos($contactLower, $queryLower) !== false) $substringBonus += 15;
            if (strpos($emailLower, $queryLower) !== false) $substringBonus += 10;
            
            // Calculate combined similarity score
            $maxSimilarity = max($titleSim, $tinSim, $phoneSim, $contactSim, $emailSim, $notesSim);
            
            // Add to existing relevance score
            $existingScore = isset($result->relevance_score) ? (float) $result->relevance_score : 0;
            $newScore = $existingScore + $maxSimilarity + $wordMatchScore + $substringBonus;
            
            // Store scores for debugging
            $result->relevance_score = $newScore;
            $result->similarity_score = round($maxSimilarity, 1);
            $result->word_match_score = $wordMatchScore;
            $result->substring_bonus = $substringBonus;
            
            // Store individual similarities for debugging
            $result->title_similarity = round($titleSim, 1);
            $result->tin_similarity = round($tinSim, 1);
            $result->phone_similarity = round($phoneSim, 1);
            $result->contact_similarity = round($contactSim, 1);
            $result->email_similarity = round($emailSim, 1);
            $result->notes_similarity = round($notesSim, 1);
        }
        
        // Sort by relevance score
        usort($results, function ($a, $b) {
            return ($b->relevance_score ?? 0) <=> ($a->relevance_score ?? 0);
        });
        
        return $results;
    }
    

    /**
     * Simplified version for client search
     */
    public function searchForAutocompleteSimple($searchTerm, $limit = 10)
    {
        // First, try database search
        $dbResults = $this->searchClientsDatabase($searchTerm, $limit * 2);

        // If results found and relevance is good, return them
        if (!empty($dbResults) && count($dbResults) >= 3) {
            return array_slice($dbResults, 0, $limit);
        }

        // Otherwise, apply fuzzy matching
        $fuzzyResults = $this->findSimilarClients($searchTerm, 30);

        // If we have fuzzy results, merge with database results
        if (!empty($fuzzyResults)) {
            return $this->mergeClientResults($dbResults, $fuzzyResults, $limit);
        }

        return array_slice($dbResults, 0, $limit);
    }

    /**
     * Database search only for clients (original method enhanced)
     */
    private function searchClientsDatabase($searchTerm, $limit = 10)
    {
        // Split query into words
        $words = preg_split("/\s+/", trim($searchTerm));
        $validWords = array_filter($words, function ($word) {
            return strlen($word) >= 2;
        });

        $builder = $this;

        if (!empty($validWords)) {
            $builder->groupStart();
            foreach ($validWords as $word) {
                $builder
                    ->orGroupStart()
                    ->like("title", $word)
                    ->orLike("tin", $word)
                    ->orLike("phone", $word)
                    ->orLike("phone2", $word)
                    ->orLike("primary_email", $word)
                    ->orLike("secondary_email", $word)
                    ->orLike("contact_person", $word)
                    ->orLike("position", $word)
                    ->orLike("notes", $word)
                    ->groupEnd();
            }
            $builder->groupEnd();
        } else {
            // Fallback for single character search
            $builder
                ->groupStart()
                ->like("title", $searchTerm)
                ->orLike("tin", $searchTerm)
                ->orLike("phone", $searchTerm)
                ->orLike("contact_person", $searchTerm)
                ->groupEnd();
        }

        return $builder->orderBy("title", "ASC")->findAll($limit);
    }

    /**
     * Find similar clients using PHP similar_text
     */
    public function findSimilarClients(
        $searchTerm,
        $threshold = 30,
        $limit = 10
    ) {
        $clients = $this->findAll();
        $similar = [];
        $queryLower = strtolower(trim($searchTerm));

        foreach ($clients as $client) {
            $titleLower = strtolower($client->title ?? "");
            $tinLower = strtolower($client->tin ?? "");
            $phoneLower = strtolower($client->phone ?? "");
            $contactLower = strtolower($client->contact_person ?? "");
            $emailLower = strtolower($client->primary_email ?? "");
            $notesLower = strtolower($client->notes ?? "");

            // Calculate similarity for each field
            similar_text($queryLower, $titleLower, $titleSim);
            similar_text($queryLower, $tinLower, $tinSim);
            similar_text($queryLower, $phoneLower, $phoneSim);
            similar_text($queryLower, $contactLower, $contactSim);
            similar_text($queryLower, $emailLower, $emailSim);
            similar_text($queryLower, $notesLower, $notesSim);

            $maxSimilarity = max(
                $titleSim,
                $tinSim,
                $phoneSim,
                $contactSim,
                $emailSim,
                $notesSim
            );

            // Check if query is substring
            $isSubstring =
                strpos($titleLower, $queryLower) !== false ||
                strpos($tinLower, $queryLower) !== false ||
                strpos($phoneLower, $queryLower) !== false ||
                strpos($contactLower, $queryLower) !== false;

            if ($maxSimilarity > $threshold || $isSubstring) {
                $clientArray = (array) $client;
                $clientArray["similarity"] = round($maxSimilarity, 1);
                $clientArray["title_similarity"] = round($titleSim, 1);
                $clientArray["tin_similarity"] = round($tinSim, 1);
                $clientArray["phone_similarity"] = round($phoneSim, 1);
                $similar[] = $clientArray;
            }
        }

        // Sort by similarity (highest first)
        usort($similar, function ($a, $b) {
            return $b["similarity"] <=> $a["similarity"];
        });

        return array_slice($similar, 0, $limit);
    }

    /**
     * Merge and sort client results
     */
    private function mergeClientResults($dbResults, $fuzzyResults, $limit)
    {
        $merged = [];
        $seenIds = [];

        // Add database results first
        foreach ($dbResults as $client) {
            if (!in_array($client->id, $seenIds)) {
                $seenIds[] = $client->id;
                $merged[] = $client;
            }
        }

        // Add fuzzy results
        foreach ($fuzzyResults as $client) {
            if (!in_array($client["id"], $seenIds)) {
                $seenIds[] = $client["id"];
                $merged[] = (object) $client;
            }
        }

        return array_slice($merged, 0, $limit);
    }
}
