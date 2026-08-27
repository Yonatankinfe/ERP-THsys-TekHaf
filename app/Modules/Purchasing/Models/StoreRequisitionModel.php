<?php

namespace App\Modules\Purchasing\Models;
use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class StoreRequisitionModel extends Model
{
    protected $table = "store_requisitions";
    protected $primaryKey = "id";
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\StoreRequisition::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        "hash_id",
        "reference_number",
        "request_date",
        "requested_by",
        "department_id",
        "requested_by_user_id",
        "requested_by_user_at",
        "approver_supervisor_id",
        "approver_supervisor_at",
        "store_chief_id",
        "store_chief_at",
        "item_type",
        "is_converted_to_pr",
        "converted_at",
        "converted_by",
        "converted_to_pr_id",
        "notes",
        "approval_status",
        "approved_by",
        "approved_at",
        "created_by"
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = "datetime";
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deletedField = "deleted_at";

    protected $validationRules = [
        "reference_number" =>
            "required|is_unique[store_requisitions.reference_number,id,{id}]",
        "request_date" => "required|valid_date",
        "requested_by_user_id" => "required|numeric",
        "department_id" => "required|numeric",
        "item_type" =>
            "required|in_list[consumable,spare_parts,fixed_asset,electronics_appliances,building_materials,industrial_equipment,automotive_parts,equipment,service,other]"
    ];

    /**
     * Retrieve an sr by its ID.
     *
     * This method queries the database to find a single record
     * that matches the provided ID. If found, it returns
     * the sr; otherwise, it returns null.
     *
     * @param string $id The ID of the sr to retrieve.
     * @return object|null The retrieved sr object or null if not found.
     */
    public function getSRsById(int $id)
    {
        return $this->where("id", $id)->first();
    }

    /**
     * Retrieve an sr by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the sr; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the sr to retrieve.
     * @return object|null The retrieved sr object or null if not found.
     */
    public function getSRsByHashId(string $hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * Get SR with relations By ID
     */
    public function getSRWithRelationsById($id)
    {
        return $this->select(
            'store_requisitions.*, 
                              requestor.first_name as requestor_first_name,
                              requestor.last_name as requestor_last_name,
                              approver.first_name as approver_first_name,
                              approver.last_name as approver_last_name,
                              storekeeper.first_name as store_keeper_first_name,
                              storekeeper.last_name as store_keeper_last_name,
                              departments.title as department_name'
        )
            ->join(
                "users as requestor",
                "requestor.id = store_requisitions.requested_by_user_id",
                "left"
            )
            ->join(
                "users as approver",
                "approver.id = store_requisitions.approved_by",
                "left"
            )
            ->join(
                "users as storekeeper",
                "storekeeper.id = store_requisitions.converted_by",
                "left"
            )
            ->join(
                "departments",
                "departments.id = store_requisitions.department_id",
                "left"
            )
            ->where("store_requisitions.id", $id)
            ->first();
    }

    /**
     * Get SR with relations By Hash ID
     */
    public function getSRWithRelations($hashId)
    {
        return $this->select(
            'store_requisitions.*, 
                              requestor.first_name as requestor_first_name,
                              requestor.last_name as requestor_last_name,
                              approver.first_name as approver_first_name,
                              approver.last_name as approver_last_name,
                              storekeeper.first_name as store_keeper_first_name,
                              storekeeper.last_name as store_keeper_last_name,
                              departments.title as department_name'
        )
            ->join(
                "users as requestor",
                "requestor.id = store_requisitions.requested_by_user_id",
                "left"
            )
            ->join(
                "users as approver",
                "approver.id = store_requisitions.approved_by",
                "left"
            )
            ->join(
                "users as storekeeper",
                "storekeeper.id = store_requisitions.converted_by",
                "left"
            )
            ->join(
                "departments",
                "departments.id = store_requisitions.department_id",
                "left"
            )
            ->where("store_requisitions.hash_id", $hashId)
            ->first();
    }

    /**
     * Fetches SR with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'request_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */

    public function getSRsByFilters(array $filters = [])
    {
        $currentUser = auth()->user();
        $currentUserId = intval(auth()->id());

        // 1. Identify if the user is a Dept Head and get their Department IDs
        // Assuming 'employees' table links user_id to an employee record
        $db = \Config\Database::connect();
        $employee = $db
            ->table("employees")
            ->where("user_id", $currentUserId)
            ->get()
            ->getRow();

        $managedDeptIds = [];
        if ($employee) {
            // Use your existing logic to find departments where this employee is the head
            $deptModel = new \App\Modules\Departments\Models\DepartmentsModel();
            $departments = $deptModel->getDepartmentsByHeadEmployeeId(
                $employee->id
            );
            foreach ($departments as $dept) {
                $managedDeptIds[] = $dept->id;
            }
        }

        $builder = $this->db
            ->table("store_requisitions as sr")
            ->select(
                '
                sr.*,
                u.first_name,
                u.last_name,
                d.title as dept_name, 
                GROUP_CONCAT(DISTINCT v.plate_number SEPARATOR ", ") as plate_number,
                GROUP_CONCAT(DISTINCT sri.description SEPARATOR ", ") as item_description,              
                
                SUM(sri.quantity) AS sr_total
            '
            )
            ->join(
                "store_requisition_items as sri",
                "sri.store_requisition_id = sr.id",
                "left"
            )
            ->join("users as u", "u.id = sr.requested_by_user_id", "left")
            ->join("departments as d", "d.id = sr.department_id", "left")
            ->join("vehicles as v", "v.id = sri.vehicle_id", "left")
            ->join(
                "employees as emp",
                "emp.user_id = sr.requested_by_user_id",
                "left"
            );

        // --- START ROLE-BASED FILTERING ---
        $builder->groupStart();
        // Scenario 1: Own requests
        $builder->where("sr.requested_by_user_id", $currentUserId);

        // Scenario 2: Others' requests (non-drafts)
        $builder->orGroupStart();
        $builder->where("sr.approval_status !=", "draft");
        $builder->groupStart();
        if ($currentUser->can("storerequisitions.all_access")) {
            $builder->where("1=1");
        } elseif ($currentUser->inGroup("store_keeper")) {
            $builder->whereIn("sr.approval_status", [
                "approved",
                "converted_to_pr",
                "converted_to_po"
            ]);
        } else {
            // --- MODIFIED SECTION ---
            $builder->groupStart();
            // View direct reports
            $builder->where("emp.supervisor_id", $currentUserId);

            // OR view everything in managed departments
            if (!empty($managedDeptIds)) {
                $builder->orWhereIn("sr.department_id", $managedDeptIds);
            }
            $builder->groupEnd();
        }
        $builder->groupEnd();
        $builder->groupEnd();
        $builder->groupEnd();
        // --- END ROLE-BASED FILTERING ---

        // --- 3. APPLY ADDITIONAL FILTERS (Search/Dates) ---
        if (!empty($filters["start_date"])) {
            $builder->where("sr.request_date >=", $filters["start_date"]);
        }

        if (!empty($filters["end_date"])) {
            $builder->where("sr.request_date <=", $filters["end_date"]);
        }

        if (!empty($filters["department_name"])) {
            if (is_array($filters["department_name"])) {
                $builder->whereIn("d.title", $filters["department_name"]);
            } else {
                $builder->where("d.title", $filters["department_name"]);
            }
        }

        if (!empty($filters["vehicleId"])) {
            if (is_array($filters["vehicleId"])) {
                $builder->whereIn("sri.vehicle_id", $filters["vehicleId"]);
            } else {
                $builder->where("sri.vehicle_id", $filters["vehicleId"]);
            }
        }

        if (!empty($filters["requested_by_user_id"])) {
            if (is_array($filters["requested_by_user_id"])) {
                $builder->whereIn(
                    "sr.requested_by_user_id",
                    $filters["requested_by_user_id"]
                );
            } else {
                $builder->where(
                    "sr.requested_by_user_id",
                    $filters["requested_by_user_id"]
                );
            }
        }

        if (!empty($filters["approval_status"])) {
            if (is_array($filters["approval_status"])) {
                $builder->whereIn(
                    "sr.approval_status",
                    $filters["approval_status"]
                );
            } else {
                $builder->where(
                    "sr.approval_status",
                    $filters["approval_status"]
                );
            }
        }

        if (!empty($filters["item_search"])) {
            $search = $filters["item_search"];
            $builder
                ->groupStart()
                ->like("u.first_name", $search)
                ->orLike("u.last_name", $search)
                ->orLike("d.title", $search)
                ->orLike("sr.notes", $search)
                ->orLike("sr.approval_status", $search)
                ->orLike("sr.reference_number", $search)
                ->orLike("sri.description", $search)
                ->orLike("sri.code", $search)
                ->orLike("sri.unit_of_measure", $search)
                ->groupEnd();
        }

        $builder->groupBy(["sr.id"]);
        $builder->orderBy("sr.request_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Fetches ONLY Pending Requisitions (supervisor/procurement)
     * Filtered by Role Access
     */
    public function getPendingSRsByFilters(array $filters = [])
    {
        $currentUser = auth()->user();
        $user = auth()->user();
        $currentUserId = auth()->id();

        $employee = $this->db
            ->table("employees")
            ->where("user_id", $currentUserId)
            ->get()
            ->getRow();

        $managedDeptIds = [];
        if ($employee) {
            // Use your existing logic to find departments where this employee is the head
            $deptModel = new \App\Modules\Departments\Models\DepartmentsModel();
            $departments = $deptModel->getDepartmentsByHeadEmployeeId(
                $employee->id
            );
            foreach ($departments as $dept) {
                $managedDeptIds[] = $dept->id;
            }
        }

        $builder = $this->db
            ->table("store_requisitions as sr")
            ->select(
                '
                sr.*,
                u.first_name,
                u.last_name,
                d.title as dept_name, 
                GROUP_CONCAT(DISTINCT sri.description SEPARATOR ", ") as item_description,
                SUM(sri.quantity) AS sr_total
            '
            )
            ->join(
                "store_requisition_items as sri",
                "sri.store_requisition_id = sr.id",
                "left"
            )
            ->join("users as u", "u.id = sr.requested_by_user_id", "left")
            ->join("departments as d", "d.id = sr.department_id", "left")
            ->join(
                "employees as emp",
                "emp.user_id = sr.requested_by_user_id",
                "left"
            );

        // --- 1. ENFORCE PENDING STATUS ONLY ---
        // This method ONLY shows items waiting for action
        $builder->whereIn("sr.approval_status", [
            "pending_supervisor",
            "pending_procurement"
        ]);

        // --- 2. START ROLE-BASED VISIBILITY ---
        $builder->groupStart();
        // Scenario 1: Staff sees their own pending requests
        $builder->where("sr.requested_by_user_id", $currentUserId);

        // Scenario 2, 3, & 4: Logic for others
        $builder->orGroupStart();
        if ($currentUser->can("storerequisitions.all_access")) {
            // Scenario 3 & 4: Admin sees all pending
            $builder->where("1=1");
        } else {
            // Scenario 2: Supervisor sees their staff's pending records
            $builder->groupStart();
            // View direct reports
            $builder->where("emp.supervisor_id", $currentUserId);

            // OR view everything in managed departments
            if (!empty($managedDeptIds)) {
                $builder->orWhereIn("sr.department_id", $managedDeptIds);
            }
            $builder->groupEnd();
        }
        $builder->groupEnd();
        $builder->groupEnd();

        // --- 3. APPLY ADDITIONAL FILTERS (Search/Dates) ---
        if (!empty($filters["start_date"])) {
            $builder->where("sr.request_date >=", $filters["start_date"]);
        }
        if (!empty($filters["end_date"])) {
            $builder->where("sr.request_date <=", $filters["end_date"]);
        }

        if (!empty($filters["department_name"])) {
            if (is_array($filters["department_name"])) {
                $builder->whereIn("d.title", $filters["department_name"]);
            } else {
                $builder->where("d.title", $filters["department_name"]);
            }
        }

        if (!empty($filters["approval_status"])) {
            if (is_array($filters["approval_status"])) {
                $builder->whereIn(
                    "sr.approval_status",
                    $filters["approval_status"]
                );
            } else {
                $builder->where(
                    "sr.approval_status",
                    $filters["approval_status"]
                );
            }
        }

        if (!empty($filters["item_search"])) {
            $search = $filters["item_search"];
            $builder
                ->groupStart()
                ->like("u.first_name", $search)
                ->orLike("u.last_name", $search)
                ->orLike("sr.reference_number", $search)
                ->orLike("sri.description", $search)
                ->groupEnd();
        }

        $builder->groupBy("sr.id");
        $builder->orderBy("sr.request_date", "DESC");

        return $builder->get()->getResult();
    }

    /**
     * Gets total count of pending requisitions based on user role
     */
    public function countPendingForUser($userId, $user)
    {
        $userId = auth()->id();
        $user = auth()->user();

        $builder = $this->db
            ->table("store_requisitions as sr")
            ->join(
                "employees as emp",
                "emp.user_id = sr.requested_by_user_id",
                "left"
            )
            ->whereIn("sr.approval_status", [
                "pending_supervisor",
                "pending_procurement"
            ]);

        $builder->groupStart();
        // Scenario 1: Staff sees their own pending requests
        $builder->where("sr.requested_by_user_id", $userId);

        // Scenario 2, 3, & 4: Logic for others
        $builder->orGroupStart();
        if (
            $user->inGroup(
                "superadmin",
                "general_manager",
                "procurement_manager"
            )
        ) {
            // Scenario 3 & 4: Admin sees all pending
            $builder->where("1=1");
        } else {
            // Scenario 2: Supervisor sees their staff's pending records
            $builder->where("emp.supervisor_id", $userId);
        }
        $builder->groupEnd();
        $builder->groupEnd();

        return $builder->countAllResults();
    }

    /**
     * Calculates the grand total amount for a specific SR.
     *
     * @param int $srId The ID of the goods receiving voucher.
     * @return float The calculated grand total amount.
     */
    public function getGrandTotalQuantity(int $srId): float
    {
        $builder = $this->db->table("store_requisition_items");

        $builder->select("SUM(quantity) AS grand_total");
        $builder->where("store_requisition_id", $srId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Retrieves all items linked to a specific SR.
     * Joins the main SR table to its items table.
     * @param int $srId The ID of the SR.
     * @return array List of SR items as objects with item_id and quantity properties.
     */
    public function getSRItems(int $srId)
    {
        // Fetch item ID and the required quantity from the junction table
        return $this->db
            ->table("store_requisition_items")
            ->select("item_id, quantity")
            ->where("store_requisition_id", $srId)
            ->get()
            ->getResult();
    }

    /**
     * Gets the count of requisitions created today.
     */
    public function getRequisitionsToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where("DATE(request_date)", $today)
            ->whereIn("approval_status", [
                "pending",
                "pending_supervisor",
                "pending_procurement",
                "pending_gm",
                "approved",
                "converted_to_pr",
                "converted_to_po"
            ])
            ->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 7 days.
     */
    public function getRequisitionsLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where("DATE(request_date) >=", $sevenDaysAgo)
            ->whereIn("approval_status", [
                "pending",
                "pending_supervisor",
                "pending_procurement",
                "pending_gm",
                "approved",
                "converted_to_pr",
                "converted_to_po"
            ])
            ->countAllResults();
    }

    /**
     * Gets the count of requisitions created in the last 30 days.
     */
    public function getRequisitionsLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where("DATE(request_date) >=", $thirtyDaysAgo)
            ->whereIn("approval_status", [
                "pending",
                "pending_supervisor",
                "pending_procurement",
                "pending_gm",
                "approved",
                "converted_to_pr",
                "converted_to_po"
            ])
            ->countAllResults();
    }

    /**
     * Get Departments For Filters
     */
    public function getDepartmentsForFilters()
    {
        return $this->db
            ->table("store_requisitions sr")
            ->distinct()
            ->select("sr.department_id, d.title as department_name")
            ->join("departments d", "d.id = sr.department_id", "left")
            ->where("sr.department_id IS NOT NULL")
            ->orderBy("d.title", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get Vehicles For Filters
     */
    public function getVehiclesForFilters()
    {
        return $this->db
            ->table("store_requisition_items sri")
            ->distinct()
            ->select("sri.vehicle_id, v.plate_number")
            ->join("vehicles v", "v.id = sri.vehicle_id", "left")
            ->where("sri.vehicle_id > ", 0)
            ->orderBy("v.plate_number", "ASC")
            ->get()
            ->getResult();
    }

    /**
     * Get the latest reference number
     */
    public function getLatestReferenceNumber()
    {
        return $this->select("reference_number")
            ->orderBy("id", "DESC")
            ->first();
    }

    /**
     * Retrieves all free-text items (where item_id is NULL or 0) for a given purchase requisition.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @return array An array of item objects with raw material names and codes.
     */
    public function getFreeTextItems(int $requisitionId): array
    {
        return $this->db
            ->table("store_requisition_items")
            ->where("store_requisition_id", $requisitionId)
            ->groupStart()
            ->where("item_id IS NULL")
            ->orWhere("item_id", 0)
            ->groupEnd()
            ->get()
            ->getResult();
    }

    /**
     * Get Approved Store Requisitions
     */
    public function getApprovedSRs()
    {
        return $this->select("id, reference_number")
            ->whereIn("approval_status", [
                "approved",
                "issued",
                "converted_to_pr",
                "converted_to_po"
            ])
            ->orderBy("reference_number", "DESC")
            ->findAll();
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
     * Generates a unique and sequential reference number for purchasing documents (SR).
     *
     * The generated reference number follows the format: XXXXXXX
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type: 'store_requisitions'.
     * @return string The generated reference number, e.g., "0005051".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber(
        string $type = "store_requisitions"
    ): string {
        $db = \Config\Database::connect();
        $referenceNumber = "";

        // Start transaction to lock the tracker table row
        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table("purchasing_number_tracker")
            ->where(["type" => $type])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table("purchasing_number_tracker")
                ->where(["type" => $type])
                ->update(["last_number" => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table("purchasing_number_tracker")->insert([
                "type" => $type,
                "last_number" => $newNumber
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            // If the transaction failed, throw an exception
            throw new RuntimeException(
                "Failed to generate reference number for type: " . $type
            );
        }

        // Determine the prefix based on the type
        $prefix = match ($type) {
            "store_requisitions" => "SR",
            default => "SR" // Defaults to SR for 'store_requisitions'
        };

        // Format the reference number (e.g., "0005051")
        $referenceNumber = sprintf("%07d", $newNumber);

        return $referenceNumber;
    }

    /**
     * Generate the next sequential reference number for a Store Requisition (SR) for the current year.
     *
     * The reference number follows the format: XXXXXXX
     * - PI: A fixed prefix indicating Store Requisition.
     * - YYYY: The current year.
     * - XXXXXXX: A 7-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "SR-2025-0005051").
     * @return string The next formatted reference number (e.g., "SR-2025-0005051").
     */

    public function generateNextReferenceNumber($lastReference)
    {
        // If there is no last reference, start from 1
        if (!$lastReference || !$lastReference->reference_number) {
            return sprintf("%07d", 1);
        }

        $lastReferenceNumber = $lastReference->reference_number;

        // Check if the reference number is already in the 7-digit format
        if (preg_match('/^\d{7}$/', $lastReferenceNumber)) {
            // It's already a 7-digit number, just increment it
            $lastNumber = (int) $lastReferenceNumber;
            $newNumber = $lastNumber + 1;
            return sprintf("%07d", $newNumber);
        }

        // Try to extract number from hyphen-separated format
        $lastParts = explode("-", $lastReferenceNumber);

        // If we have multiple parts, try to find the numeric part
        if (count($lastParts) > 1) {
            // Look for the numeric part (could be in different positions)
            foreach ($lastParts as $part) {
                if (is_numeric($part)) {
                    $lastNumber = (int) $part;
                    $newNumber = $lastNumber + 1;
                    return sprintf("%07d", $newNumber);
                }
            }
        } else {
            // If it's not hyphen-separated, try to extract the number directly
            if (is_numeric($lastReferenceNumber)) {
                $lastNumber = (int) $lastReferenceNumber;
                $newNumber = $lastNumber + 1;
                return sprintf("%07d", $newNumber);
            }
        }

        // Fallback: if nothing works, start from 1
        return sprintf("%07d", 1);
    }
}
