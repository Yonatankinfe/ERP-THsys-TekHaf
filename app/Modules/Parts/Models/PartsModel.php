<?php

namespace App\Modules\Parts\Models;

use CodeIgniter\Model;

class PartsModel extends Model
{
    protected $table = 'parts';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Parts\Entities\Part::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $partCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'hash_id',
        'slug',
        'part_number',
        'part_name',
        'description',
        'unit_price',
        'selling_price',
        'category_id',
        'category',
        'supplier_id',
        'manufacturer',
        'brand',
        'unit_of_measure',
        'stock_quantity',
        'reorder_level',
        'status',
        'location',
        'notes',
        'deleted_at',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'part_number' => [
                'label' => lang('Parts.partNumber'),
                'rules' =>
                    'required|is_unique[parts.part_number,id,{id}]|min_length[3]|max_length[250]',
            ],
            'part_name' => [
                'label' => lang('Parts.partName'),
                'rules' => 'required|min_length[3]',
            ],
            'description' => [
                'label' => lang('Parts.description'),
                'rules' => 'required|min_length[3]',
            ],
            'unit_price' => [
                'label' => lang('Parts.unitPrice'),
                'rules' => 'permit_empty|decimal',
            ],
            'slug' => [
                'label' => lang('Parts.urlSlug'),
                'rules' =>
                    'permit_empty|valid_url|is_unique[parts.slug,id,{id}]|min_length[3]|max_length[250]',
            ],
        ];
    }

    /**
     * Get part by its hash_id.
     *
     * @param string $hashId The hash_id of the part
     * @return object|null Returns the part object or null if not found
     */
    public function getPartByHashId(string $hashId)
    {
        // Ensure the hash_id is valid and not empty
        if (empty($hashId)) {
            return null;
        }

        // Perform the query to retrieve the part by its hash_id
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get part by its slug.
     *
     * @param string $slug The slug of the part
     * @return object|null Returns the part object or null if not found
     */
    public function getPartBySlug($slug)
    {
        // Ensure the slug is valid and not empty
        if (empty($slug)) {
            return null;
        }

        // Perform the query to retrieve the part by its slug
        return $this->where('slug', $slug)->first();
    }

    /**
     * Get part by its ID.
     *
     * @param int $id The ID of the part
     * @return object|null Returns the part object or null if not found
     */
    public function getPartById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the part by its ID
        return $this->where('id', $id)->first();
    }

    /**
     * Get all parts.
     *
     * @return array|null Returns the parts array or null if not found
     */
    public function getAllParts()
    {
        // Perform the query to retrieve all parts
        return $this->findAll();
    }

    /**
     * Count parts for today
     *
     * @return int
     */
    public function countPartsToday(): int
    {
        // Define date range: today
        $today = date('Y-m-d');

        $builder = $this->where('DATE(created_at) =', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count parts for the past 7 days
     *
     * @return int
     */
    public function countPartsPast7Days(): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
        $today = date('Y-m-d');

        $builder = $this->where(
            'DATE(created_at) >=',
            $sevenDaysAgo,
        )->where('DATE(created_at) <=', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count parts for the past 30 days
     *
     * @return int
     */
    public function countPartsPast30Days(): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $today = date('Y-m-d');

        $builder = $this->where(
            'DATE(created_at) >=',
            $thirtyDaysAgo,
        )->where('DATE(created_at) <=', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Retrieves the 'part_number' value of an part based on its ID.
     *
     * @param int $id The ID of the part.
     * @return string|null The 'part_number' of the part if found, otherwise null.
     */
    public function getPartNumberById($id) 
    {
        $part = $this->where('id', $id)->first();
        return $part ? $part->part_number : null;
    }
    
    /**
     * Retrieves the 'part_name' value of an part based on its ID.
     *
     * @param int $id The ID of the part.
     * @return string|null The 'part_name' of the part if found, otherwise null.
     */
    public function getPartNameById($id) 
    {
        $part = $this->where('id', $id)->first();
        return $part ? $part->part_name : null;
    }

    /**
     * Get parts by category id.
     *
     * @param int $categoryId The category id of the part
     * @return array|null Returns the parts array or null if not found
     */
    public function getPartsByCategoryId($categoryId)
    {
        // Ensure the category id is valid and not empty
        if (empty($categoryId)) {
            return null;
        }

        // Perform the query to retrieve the parts by its category id
        return $this->where('category_id', $categoryId)->findAll();
    }
    
    /**
     * Get parts by supplier id.
     *
     * @param int $supplierId The supplier id of the part
     * @return array|null Returns the parts array or null if not found
     */
    public function getPartsBySupplierId($supplierId)
    {
        // Ensure the supplier id is valid and not empty
        if (empty($supplierId)) {
            return null;
        }

        // Perform the query to retrieve the parts by its supplier id
        return $this->where('supplier_id', $supplierId)->findAll();
    }
    
    /**
     * Fetches the parts used history of a specific part by joining maintenance requests and vehicles.
     * 
     * Retrieves records where the part was used, filtered
     * and returns them sorted by activity date (newest first).
     *
     * @param int $partId The ID of the part to fetch parts used history for.
     * @return array[] An array of associative arrays containing parts history data.
     *                Each array includes:
     *                - plate_number (string) 
     *                - activity_date (string) 
     *                - Activity_type (string) 
     *                - unit_used (int/float) 
     *                - unit_cost (float) 
     *                - total_amount (float) 
     * @throws DatabaseException If the query fails.
     */

    /*
        tables
* maintenance_requests (`id`, `hash_id`, `order_number`, `vehicle_id`, `client_id`, `reported_by`, `requested_date`, `type`, `severity`, `problem_description`, `status`, `assigned_mechanic`, `start_date`, `end_date`, `created_at`, `updated_at`, `deleted_at`)

* maintenance_activities (`id`, `maintenance_request_id`, `activity_type`, `activity_date`, `item_id`, `description`, `quantity`, `unit_cost`, `total_amount`, `status`, `completed_by`, `assigned_to`, `notes`, `created_at`, `updated_at`, `deleted_at`)

* vehicles (`id`, `hash_id`, `slug`, `plate_number`, `brand`, `model`, `year`, `vehicle_type`, `owner_type`, `owner_id`, `chassis_number`, `engine_number`, `status`, `created_at`, `updated_at`, `deleted_at`)

    */
    public function getPartUsedHistory($partId)
    {
        
        return $this->db->table('maintenance_activities')
            
            ->select('
                vehicles.plate_number,
                maintenance_requests.order_number,
                maintenance_activities.activity_type,
                maintenance_activities.activity_date,
                maintenance_activities.quantity AS unit_used,
                maintenance_activities.unit_cost,
                (maintenance_activities.quantity * maintenance_activities.unit_cost) AS total_used
            ')
            // Join with maintenance_requests to get document metadata
            ->join(
                'maintenance_requests', 
                'maintenance_requests.id = maintenance_activities.maintenance_request_id'
            )
            // Join with vehicles to get vehicle information
            ->join(
                'vehicles', 
                'vehicles.id = maintenance_requests.vehicle_id'
            )
            // Filter by the target part ID
            ->where('maintenance_activities.item_id', $partId)
            // Sort by issue date (newest first)
            ->orderBy('maintenance_activities.activity_date', 'DESC')
            // Execute query and return as associative array
            ->get()
            ->getResultArray();
    }  
    
}
