<?php
namespace App\Modules\Purchasing\Models;
use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class PurchaseRequisitionModel extends Model
{
    protected $table = 'purchase_requisitions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\PurchaseRequisition::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
   protected $allowedFields = [
        'hash_id',
        'reference_number',
        'request_date',
        'requested_by',
        'requested_by_user_id',
        'requested_by_user_at',
        'department_id',
        'store_requisition_id',
        'is_converted_from_sr',
        'item_type',
        'sourcing_type',
        'sourcing_method',
        'priority',
        'approval_status',
        'is_converted_to_po',
        'converted_at',
        'converted_by',
        'converted_to_po_id',
        'purpose',
        'notes',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    public $validationRules = [];
    public $now;
    public $today;

    // Callbacks to generate the requisition number (no need for now)
    //protected $beforeInsert = ['generateRequisitionNumber'];

    // 'consumable','spare_parts','fixed_asset','electronics_appliances','building_materials','industrial_equipment','automotive_parts','equipment','service','other'

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'reference_number' =>
                'required|is_unique[purchase_requisitions.reference_number]',
            'request_date' => 'required|valid_date',
            'requested_by' => 'required|numeric',
            'department_id' => 'required|numeric',
            'store_requisition_id' => 'permit_empty|numeric',
            'item_type' =>
                'required|in_list[consumable,spare_parts,fixed_asset,electronics_appliances,building_materials,industrial_equipment,automotive_parts,equipment,service,other]',
            'sourcing_type' => 'required|in_list[local,foreign]',
            'priority' => 'required|in_list[low,normal,urgent,top_urgent]',
            'approval_status' =>
                'required|in_list[draft,pending,pending_procurement,pending_gm,approved,rejected,converted_to_po]',
        ];

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');
    }

    /**
     *
     *
     */
    public function getRequisitions($conditions = [])
    {
        $builder = $this->db->table('purchase_requisitions pr');
        $builder->select(
            'pr.*, u.username as requester, d.title as department',
        );
        $builder->join('users u', 'u.id = pr.requested_by');
        $builder->join('departments d', 'd.id = pr.department_id');

        if (!empty($conditions)) {
            $builder->where($conditions);
        }

        //return $builder->get()->getResultArray();
        return $builder->get()->getResult();
    }

    /**
     *
     *
     */
    public function getRequisitionWithItems($id)
    {
        $requisition = $this->find($id);
        if (!$requisition) {
            return null;
        }

        $items = $this->db
            ->table('purchase_requisition_items pri')
            ->select(
                'pri.*, 
                CASE 
                    WHEN pri.item_type = "raw_material" THEN rm.name
                    WHEN pri.item_type = "finished_goods" THEN i.title
                    ELSE pri.specifications
                END as item_name,
                CASE 
                    WHEN pri.item_type = "raw_material" THEN rm.code
                    WHEN pri.item_type = "finished_goods" THEN i.code
                    ELSE ""
                END as item_code',
            )
            ->join(
                'raw_materials rm',
                'rm.id = pri.item_id AND pri.item_type = "raw_material"',
                'left',
            )
            ->join(
                'items i',
                'i.id = pri.item_id AND pri.item_type = "finished_goods"',
                'left',
            )
            ->where('pri.purchase_requisition_id', $id)
            ->get()
            ->getResultArray();

        $requisition['items'] = $items;
        return $requisition;
    }

    /**
     * Automatically generates a unique requisition number before a new record is inserted.
     * Format: PR-YYYY-MM-0001
     */

    protected function generateRequisitionNumber(array $data)
    {
        $yearMonth = date('Y-m');
        $prefix = 'PR-' . $yearMonth . '-';

        // Find the last requisition number for the current month
        $lastRequisition = $this->select('reference_number')
            ->like('reference_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $number = 1;
        if ($lastRequisition) {
            $lastNumber = explode('-', $lastRequisition->reference_number);
            $number = intval(end($lastNumber)) + 1;
        }

        $data['data']['reference_number'] = $prefix . sprintf('%04d', $number);
        $data['data']['approval_status'] = 'draft'; // Set default status

        return $data;
    }


    /**
     * Retrieve an pr by its ID.
     *
     * This method queries the database to find a single record
     * that matches the provided ID. If found, it returns
     * the sr; otherwise, it returns null.
     *
     * @param string $id The ID of the pr to retrieve.
     * @return object|null The retrieved sr object or null if not found.
     */
    public function getPRsById(int $id)
    {
        return $this->where('id', $id)->first();
    }    


    /**
     * Retrieve an requisition by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the requisition; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the requisition to retrieve.
     * @return object|null The retrieved requisition object or null if not found.
     */
    public function getRequisitionsByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }


    // Add this method for optimized single requisition loading
    public function getRequisitionWithRelations($hashId)
    {
        return $this->select('purchase_requisitions.*, 
                              requestor.first_name as requestor_first_name,
                              requestor.last_name as requestor_last_name,
                              approver.first_name as approver_first_name,
                              approver.last_name as approver_last_name,
                              departments.title as department_name')
                    ->join('users as requestor', 'requestor.id = purchase_requisitions.requested_by', 'left')
                    ->join('users as approver', 'approver.id = purchase_requisitions.approved_by', 'left')
                    ->join('departments', 'departments.id = purchase_requisitions.department_id', 'left')
                    ->where('purchase_requisitions.hash_id', $hashId)
                    ->first();
    }  

    /**
     * Fetches purchase requisitions with role-based visibility and optional filters.
     * Uses supervisor hierarchy from employees table for approval workflow.
     *
     * @param array $filters An associative array of filters.
     * @return array Of objects representing transaction records.
     */
    public function getRequisitionsByFilters(array $filters = [])
    {
        $builder = $this->db
            ->table('purchase_requisitions as pr')
            ->select(
                '
                pr.*,
                requester.first_name as requester_first_name,
                requester.last_name as requester_last_name,
                CONCAT(requester.first_name, " ", requester.last_name) AS requester_full_name,
                creator.first_name as creator_first_name,
                creator.last_name as creator_last_name,
                CONCAT(creator.first_name, " ", creator.last_name) AS creator_full_name,
                d.title as dept_name,
                emp.employee_code,
                emp.department_id as requester_department_id,
                emp.supervisor_id as requester_supervisor_id,

            ',
            )
            ->join(
                'purchase_requisition_items as pri',
                'pri.purchase_requisition_id = pr.id',
                'left',
            )
            ->join(
                'users as requester',
                'requester.id = pr.requested_by',
                'left',
            )
            ->join('users as creator', 'creator.id = pr.created_by', 'left')
            ->join('employees as emp', 'emp.user_id = pr.requested_by', 'left')
            ->join('departments as d', 'd.id = pr.department_id', 'left');

        // --- START ROLE-BASED VISIBILITY LOGIC ---
        $userId = auth()->id();
        $user = auth()->user();
        
        $currentUser = auth()->user();
        $currentUserId = intval(auth()->id());

        // Validate user authentication
        if (!$currentUser || !$currentUserId) {
            log_message(
                'error',
                'Unauthorized access attempt to getRequisitionsByFilters',
            );
            return [];
        }

        // Get current user's employee record (if exists)
        $currentEmployee = $this->db
            ->table('employees')
            ->where('user_id', $currentUserId)
            ->get()
            ->getRow();

        if ($currentUser->can('purchaserequisitions.all_access')) {
            // Superadmin: Sees ALL records without restriction
            log_message(
                'info',
                "Superadmin {$currentUserId} accessing all requisitions",
            );
        } elseif ($currentUser->inGroup('general_manager')) {
            // GM: Only sees PRs awaiting their approval or already approved
            $builder->whereIn('pr.approval_status', ['pending_gm', 'approved', 'converted_to_po']);
            log_message(
                'info',
                "GM {$currentUserId} accessing pending_gm/approved requisitions",
            );
        } elseif ($currentUser->inGroup('procurement_manager', 'procurement_officer')) {
            // Procurement Manager: Sees PRs from their stage onwards
            $builder->whereIn('pr.approval_status', [
                'draft',
                'pending',
                'pending_procurement',
                'pending_gm',
                'approved',
                'converted_to_po',
            ]);
            log_message(
                'info',
                "Procurement Manager {$currentUserId} accessing workflow requisitions",
            );
        } elseif ($currentEmployee && $currentEmployee->supervisor == 'Yes') {
            // SUPERVISOR ROLE: User is marked as supervisor in employees table
            // Sees PRs from their subordinates + their own PRs

            // Get all subordinate user IDs
            $subordinates = $this->db
                ->table('employees')
                ->select('user_id')
                //->where('supervisor_id', $currentEmployee->id)
                ->where('supervisor_id', $currentUserId)
                ->where('user_id IS NOT NULL')
                ->get()
                ->getResult();

            $subordinateUserIds = array_column($subordinates, 'user_id');
            $subordinateUserIds[] = $currentUserId; // Include supervisor's own records

            if (!empty($subordinateUserIds)) {
                $builder
                    ->groupStart()
                    // PRs from subordinates (exclude their drafts)
                    ->groupStart()
                    ->whereIn('pr.requested_by', $subordinateUserIds)
                    ->where('pr.approval_status !=', 'draft')
                    ->groupEnd()
                    // OR supervisor's own records (including their drafts)
                    ->orGroupStart()
                    ->where('pr.created_by', $currentUserId)
                    ->groupEnd()
                    ->groupEnd();

                log_message(
                    'info',
                    "Supervisor {$currentUserId} accessing " .
                        count($subordinateUserIds) .
                        ' subordinate requisitions',
                );
            } else {
                // Supervisor with no subordinates - see only their own
                $builder
                    ->groupStart()
                    ->where('pr.created_by', $currentUserId)
                    ->orWhere('pr.requested_by', $currentUserId)
                    ->groupEnd();

                log_message(
                    'warning',
                    "Supervisor {$currentUserId} has no subordinates assigned",
                );
            }
        } else {
            // DEFAULT: Regular employees (storekeepers, requesters, etc.)
            // Can only see their own PRs
            $builder
                ->groupStart()
                // Own drafts (created by them)
                ->groupStart()
                ->where('pr.created_by', $currentUserId)
                ->groupEnd()
                // OR their submitted requests (but not drafts from others)
                ->orGroupStart()
                ->where('pr.requested_by', $currentUserId)
                ->where('pr.approval_status !=', 'draft')
                ->groupEnd()
                ->groupEnd();

            log_message(
                'info',
                "User {$currentUserId} accessing own requisitions only",
            );
        }
        // --- END ROLE-BASED VISIBILITY LOGIC ---

        // --- START FILTER APPLICATION ---

        // Date Range Filter
        if (!empty($filters['start_date'])) {
            $builder->where('pr.request_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('pr.request_date <=', $filters['end_date']);
        }

        // Priority Filter (Top Urgent, Urgent, Normal)
        if (!empty($filters['priority'])) {
            if (is_array($filters['priority'])) {
                $builder->whereIn('pr.priority', $filters['priority']);
            } else {
                $builder->where('pr.priority', $filters['priority']);
            }
        }

        // Approval Status Filter
        if (!empty($filters['approval_status'])) {
            if (is_array($filters['approval_status'])) {
                $builder->whereIn(
                    'pr.approval_status',
                    $filters['approval_status'],
                );
            } else {
                $builder->where(
                    'pr.approval_status',
                    $filters['approval_status'],
                );
            }
        }

        // Department Filter
        if (!empty($filters['department_id'])) {
            if (is_array($filters['department_id'])) {
                $builder->whereIn(
                    'pr.department_id',
                    $filters['department_id'],
                );
            } else {
                $builder->where('pr.department_id', $filters['department_id']);
            }
        }

        // Search Filter (searches across multiple fields)
        if (!empty($filters['item_search'])) {
            $searchTerm = $filters['item_search'];
            $builder
                ->groupStart()
                ->like('requester.first_name', $searchTerm)
                ->orLike('requester.last_name', $searchTerm)
                ->orLike(
                    'CONCAT(requester.first_name, " ", requester.last_name)',
                    $searchTerm,
                )
                ->orLike('d.title', $searchTerm)
                ->orLike('pr.reference_number', $searchTerm)
                ->orLike('pr.purpose', $searchTerm)
                ->orLike('emp.employee_code', $searchTerm)
                ->groupEnd();
        }

        // Reference Number Filter (exact match)
        if (!empty($filters['reference_number'])) {
            $builder->where(
                'pr.reference_number',
                $filters['reference_number'],
            );
        }

        // Created By Filter (for admin reports)
        if (!empty($filters['created_by']) && $currentUser->can('purchaserequisitions.all_access')) {
            $builder->where('pr.created_by', $filters['created_by']);
        }

        // Requested By Filter (for admin reports)
        if (!empty($filters['requested_by']) && $currentUser->can('purchaserequisitions.all_access')) {
            $builder->where('pr.requested_by', $filters['requested_by']);
        }

        // Supervisor Filter (for viewing specific supervisor's team)
        if (!empty($filters['supervisor_id'])) {
            $builder
                ->join(
                    'employees as emp_filter',
                    'emp_filter.user_id = pr.requested_by',
                    'left',
                )
                ->where('emp_filter.supervisor_id', $filters['supervisor_id']);
        }

        // --- END FILTER APPLICATION ---

        // Group by PR ID to avoid duplicates from LEFT JOIN
        $builder->groupBy('pr.id');

        // Default sorting: Most recent first
        $sortField = $filters['sort_by'] ?? 'pr.request_date';
        $sortOrder = $filters['sort_order'] ?? 'DESC';
        $builder->orderBy($sortField, $sortOrder);

        // Execute query
        try {
            $results = $builder->get()->getResult();
            log_message(
                'info',
                'Retrieved ' .
                    count($results) .
                    " requisitions for user {$currentUserId}",
            );
            return $results;
        } catch (\Exception $e) {
            log_message(
                'error',
                'Error fetching requisitions: ' . $e->getMessage(),
            );
            log_message('error', 'SQL: ' . $builder->getCompiledSelect());
            return [];
        }
    }

    /**
     * Helper method: Check if current user is a supervisor
     *
     * @return bool
     */
    public function isSupervisor()
    {
        $userId = auth()->id();

        $employee = $this->db
            ->table('employees')
            ->where('user_id', $userId)
            ->where('supervisor', 1)
            ->get()
            ->getRow();

        return !empty($employee);
    }

    /**
     * Helper method: Get all subordinates for current user
     *
     * @return array Array of employee objects
     */
    public function getMySubordinates()
    {
        $userId = auth()->id();

        // Get current user's employee record
        $currentEmployee = $this->db
            ->table('employees')
            ->where('user_id', $userId)
            ->get()
            ->getRow();

        if (!$currentEmployee) {
            return [];
        }

        // Get subordinates
        $subordinates = $this->db
            ->table('employees as e')
            ->select(
                'e.*, u.first_name, u.last_name, u.username, d.title as department_name',
            )
            ->join('users as u', 'u.id = e.user_id', 'left')
            ->join('departments as d', 'd.id = e.department_id', 'left')
            ->where('e.supervisor_id', $currentEmployee->id)
            ->get()
            ->getResult();

        return $subordinates;
    }

    /**
     * Calculates the total monetary value of all issued inventory within a date range.
     * Assumes you have a `inventory_transactions` table and an `items` table.
     * `transaction_type` should be 'sale',.
     *
     * @param string $startDate
     * @param string $endDate
     * @return float The total value.
     */
    public function getTotalRequestedQuantity(
        string $startDate,
        string $endDate,
    ): int {
        $builder = $this->db->table('purchase_requisitions as requisitions');

        $builder->select(
            'COUNT(requisitions.id) as total_requested_quantity',
            false,
        );
        $builder->where('requisitions.request_date >=', $startDate);
        $builder->where('requisitions.request_date <=', $endDate);

        $query = $builder->get();
        $result = $query->getRow();

        return $result->total_issued_value ?? 0;
    }

    /**
     * Gets the count of requisitions created today.
     */
    public function getRequisitionsToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where('DATE(request_date)', $today)->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 7 days.
     */
    public function getRequisitionsLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where(
            'DATE(request_date) >=',
            $sevenDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 30 days.
     */
    public function getRequisitionsLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where(
            'DATE(request_date) >=',
            $thirtyDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets a list of requisitions formatted for a select dropdown.
     *
     * @return array An associative array of requisition IDs and their reference numbers.
     */
    public function getRequisitionsForSelect()
    {
        // Fetch all requisitions and order them by the 'reference_number' column in ascending order.
        $requisitions = $this->orderBy('reference_number', 'DESC')->findAll();

        $requisitionsForSelect = [];
        foreach ($requisitions as $requisition) {
            $requisitionsForSelect[$requisition->id] =
                $requisition->reference_number;
        }

        return $requisitionsForSelect;
    }

    /**
     * Creates a Purchase Requisition from a Store Requisition
     *
     * This method performs the core conversion logic, transforming a Store Requisition
     * (internal inventory request) into a Purchase Requisition (external procurement document).
     * It operates within a database transaction to ensure data consistency and integrity.
     *
     * Process Flow:
     * 1. Retrieves the source Store Requisition and its items
     * 2. Generates a new reference number for the Purchase Requisition
     * 3. Creates the Purchase Requisition header with mapped data
     * 4. Copies and transforms items from SR to PR format
     * 5. Marks the source SR as converted to prevent duplicate conversions
     *
     * Database Transaction Benefits:
     * - Atomic operation: All steps succeed or fail together
     * - Data consistency: Prevents partial conversions
     * - Rollback capability: Automatically reverts on errors
     * - Integrity: Maintains referential relationships between documents
     *
     * @param int $srId The ID of the Store Requisition to convert
     * @return int|false Returns the new Purchase Requisition ID on success, false on failure
     *
     * @throws \Exception Propagates database exceptions if transaction fails
     *
     * Dependencies:
     * - Relies on sequential reference number generation (getLatestReferenceNumber, generateNextReferenceNumber)
     * - Assumes specific database schema with required fields
     * - Requires 'is_converted_to_pr' field in store_requisitions table
     *
     * Data Mapping Notes:
     * - department_id: Copied directly for organizational context
     * - requested_by_user_id: Preserves original requester for accountability
     * - store_requisition_id: Creates audit trail linking PR back to SR
     * - approval_status: Set to 'draft' for Storekeeper review before submission
     * - item_type/sourcing_type/priority: Default values can be configured based on business rules
     */
    public function createFromStoreRequisition($srId)
    {
        // Initialize database connection for transaction management
        $db = \Config\Database::connect();

        // Initialize Store Requisition model (though not used in current implementation,
        // kept for potential future business logic validation)
        $srModel = model(StoreRequisitionModel::class);

        /**
         * STEP 1: Retrieve Source Data
         * Fetches the Store Requisition header and its line items.
         * Consider adding validation here to ensure:
         * - SR exists and is in a convertible state
         * - SR hasn't already been converted
         * - User has permission to convert this SR
         */
        /*  $sr = $db->table('store_requisitions')
                 ->where('id', $srId)
                 ->get()
                 ->getRow();
                 */
        $sr = $srModel->getSRsById($srId);

        $srItems = $db
            ->table('store_requisition_items')
            ->where('store_requisition_id', $srId)
            ->get()
            ->getResult();

        // Validate that SR exists before proceeding
        if (!$sr) {
            throw new \Exception("Store Requisition #{$srId} not found");
        }

        // Validate that SR hasn't already been converted
        if (!empty($sr->is_converted_to_pr)) {
            throw new \Exception(
                "Store Requisition #{$srId} has already been converted to a Purchase Requisition",
            );
        }

        // Begin database transaction to ensure all operations succeed or fail together
        $db->transStart();

        /**
         * STEP 2: Generate Reference Number
         * Creates a sequential reference number for the new Purchase Requisition.
         * Business Rules:
         * - Typically follows company numbering scheme (e.g., PR-2024-00123)
         * - Sequential for easy tracking and auditing
         * - Should be unique and non-repeating
         */
        $lastReferenceNumber = $this->getLatestReferenceNumber();
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $hashId = $this->generateUniqueHashId();
        $storekeeperId = auth()->id();

        /**
         * STEP 3: Create Purchase Requisition Header
         * Maps data from Store Requisition to Purchase Requisition with appropriate defaults.
         * Field Mapping Strategy:
         * - Direct copies: Data that transfers 1:1 (department_id, requested_by_user_id)
         * - System-generated: Reference numbers, timestamps
         * - Business logic defaults: Item type, sourcing, priority
         * - Audit trail: Link back to original SR, conversion notes
         */
        $prData = [
            // System-generated identifier
            'hash_id' => $hashId,
            'reference_number' => $referenceNumber,
            'request_date' => $this->today,

            // Direct mapping from SR
            'department_id' => $sr->department_id,
            'requested_by' => $sr->requested_by_user_id,
            'requested_by_user_id' => $sr->requested_by_user_id, // The original staff member
            'created_by' => $storekeeperId, // THE STOREKEEPER

            // Timestamps and system data
            'requested_by_user_at' => $this->now,
            'created_at' => $this->now,
            'updated_at' => $this->now,

            // Audit trail - links PR back to source SR
            'store_requisition_id' => $srId,
            'is_converted_from_sr' => 1,

            // Business logic defaults (consider making these configurable)
            'approval_status' => 'draft', // Requires Storekeeper review before submission
            'item_type' => 'consumable', // Default, could be derived from item analysis
            'sourcing_type' => 'local', // Default, could be based on supplier analysis
            'priority' => 'normal', // Default, could inherit from SR priority

            // Informational notes for tracking
            'notes' =>
                'Converted from Store Requisition #' .
                $sr->reference_number .
                (isset($sr->purpose) ? ' - Purpose: ' . $sr->purpose : ''),
        ];

        // Insert PR header and capture the new ID for item linking
        $db->table('purchase_requisitions')->insert($prData);
        $newPrId = $db->insertID();

        /**
         * STEP 4: Create Purchase Requisition Items
         * Transforms SR items to PR items with necessary field mapping.
         * Key Considerations:
         * - Item quantities are copied directly (no adjustment)
         * - Descriptions are preserved for clarity
         * - Unit of measure maintains consistency
         * - Additional PR-specific fields (budget codes, cost centers) could be added here
         */

        foreach ($srItems as $item) {
            $prItemData = [
                // Link to parent PR
                'purchase_requisition_id' => $newPrId,

                // Default values (could be item-category specific)
                'item_type' => 'consumable',

                // Item details from SR
                'item_id' => $item->item_id,
                'code' => $item->code,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_of_measure' => $item->unit_of_measure,

                // Optional fields to consider adding:
                'estimated_price' => 0.0, // For budget tracking
                'budget_code' => null, // For financial tracking
                'required_date' => $this->today, // Based on delivery needs
                // 'specifications' => $item->specifications, // If available
            ];

            $db->table('purchase_requisition_items')->insert($prItemData);
        }

        /**
         * STEP 5: Update Source Store Requisition
         * Marks the original SR as converted to prevent duplicate conversions.
         * Business Rules:
         * - The 'is_converted_to_pr' flag controls UI visibility (hides convert button)
         * - Original SR remains as historical record
         * - Consider also updating status field if SR lifecycle includes "converted" state
         * 'draft','pending','pending_supervisor','pending_procurement','approved','rejected','issued','converted_to_pr','converted_to_po'
         */
        $db->table('store_requisitions')
            ->where('id', $srId)
            ->update([
                'is_converted_to_pr' => 1,
                'converted_at' => $this->now,
                'converted_to_pr_id' => $newPrId,
                'approval_status' => 'converted_to_pr',
                'converted_by' => $storekeeperId, // TRACK WHO DID IT
            ]);

        // Complete transaction - automatically commits if all operations succeed
        $db->transComplete();

        /**
         * Return Results:
         * - Success: Returns new PR ID for redirection to edit page
         * - Failure: Returns false, transaction automatically rolls back
         *
         * Post-Conversion Considerations:
         * 1. The PR is in 'draft' status and requires Storekeeper review
         * 2. Storekeeper should add vendor details, pricing, and terms
         * 3. Approval workflow would begin after Storekeeper submits
         * 4. Consider triggering notifications to purchasing department
         */
        return $db->transStatus() ? $hashId : false;
    }


    /**
     * Retrieves the 'reference_number' value of purchase_requisitions based on its ID.
     *
     * @param int $id The ID of the purchase_requisition.
     * @return string|null The 'reference_number' of the purchase_requisition if found, otherwise null.
     */
    public function getReferenceNumberById($id)
    {
        $record = $this->where('id', $id)->first();
        return $record ? $record->reference_number : null;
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
     * Get the latest reference number
     */
    public function getLatestReferenceNumber()
    {
        return $this->select('reference_number')
            ->orderBy('id', 'DESC')
            ->first();
    }

    /**
     * Generate the next sequential reference number for a Purchase Requisition (SR) for the current year.
     *
     * The reference number follows the format: XXXXXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXXXXX: A 7-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-0005051").
     * @return string The next formatted reference number (e.g., "PR-0005051").
     */

    public function generateNextReferenceNumber($lastReference)
    {
        // If there is no last reference, start from 1
        if (!$lastReference || !$lastReference->reference_number) {
            return sprintf('%07d', 1);
        }

        $lastReferenceNumber = $lastReference->reference_number;

        // Check if the reference number is already in the 7-digit format
        if (preg_match('/^\d{7}$/', $lastReferenceNumber)) {
            // It's already a 7-digit number, just increment it
            $lastNumber = (int) $lastReferenceNumber;
            $newNumber = $lastNumber + 1;
            return sprintf('%07d', $newNumber);
        }

        // Try to extract number from hyphen-separated format
        $lastParts = explode('-', $lastReferenceNumber);

        // If we have multiple parts, try to find the numeric part
        if (count($lastParts) > 1) {
            // Look for the numeric part (could be in different positions)
            foreach ($lastParts as $part) {
                if (is_numeric($part)) {
                    $lastNumber = (int) $part;
                    $newNumber = $lastNumber + 1;
                    return sprintf('%07d', $newNumber);
                }
            }
        } else {
            // If it's not hyphen-separated, try to extract the number directly
            if (is_numeric($lastReferenceNumber)) {
                $lastNumber = (int) $lastReferenceNumber;
                $newNumber = $lastNumber + 1;
                return sprintf('%07d', $newNumber);
            }
        }

        // Fallback: if nothing works, start from 1
        return sprintf('%07d', 1);
    }
}
