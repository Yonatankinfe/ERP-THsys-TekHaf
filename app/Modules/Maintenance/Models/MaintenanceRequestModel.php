<?php

namespace App\Modules\Maintenance\Models;

use CodeIgniter\Model;

class MaintenanceRequestModel extends Model
{
    protected $table = "maintenance_requests";
    protected $primaryKey = "id";

    protected $returnType = \App\Modules\Maintenance\Entities\MaintenanceRequest::class; // default array
    protected $useSoftDeletes = true;

    // should match the types and severity rule in_list
    public $requestTypes = [];
    public $typesKeys = [];

    public $requestSeverity = [];
    public $severityKeys = [];

    protected $allowedFields = [
        "hash_id",
        "order_number",
        "vehicle_id",
        "client_id",
        "reported_by",
        "requested_date",
        "type",
        "severity",
        "problem_description",
        "status",
        "assigned_mechanic",
        "start_date",
        "end_date",
        "ready_at",
        "inspected_by",
        "inspection_date",
        "rejection_reason",
        "transport_received_comment",
        "transport_satisfaction",
        "transport_received_date",
        "transport_received_by",
        "completion_confirmed_by",
        "rework_count",
    ];

    // Add status constants
    const STATUS_DRAFT = "draft";
    const STATUS_REQUESTED = "requested";
    const STATUS_PENDING = "pending";
    const STATUS_IN_PROGRESS = "in_progress";
    const STATUS_READY_FOR_INSPECTION = "ready_for_inspection";
    const STATUS_REWORK_REQUIRED = "rework_required";
    const STATUS_COMPLETED = "completed";
    const STATUS_RECEIVED = "received";
    const STATUS_CANCELLED = "cancelled";

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deleted_at = "deleted_at";

    public function __construct()
    {
        parent::__construct();

        $this->requestTypes = [
            "accident" => lang("Maintenance.labelAccident"),
            "brake" => lang("Maintenance.labelBrake"),
            "insurance" => lang("Maintenance.labelInsurance"),
            "preventative" => lang("Maintenance.labelPreventative"),
            "predictive" => lang("Maintenance.labelPredictive"),
            "corrective" => lang("Maintenance.labelCorrective"),
            "roadcall" => lang("Maintenance.labelRoadCall")
        ];

        $this->requestSeverity = [
            "light" => lang("Maintenance.labelLight"),
            "medium" => lang("Maintenance.labelMedium"),
            "heavy" => lang("Maintenance.labelHeavy")
        ];

        $this->typesKeys = implode(",", array_keys($this->requestTypes));

        $this->severityKeys = implode(",", array_keys($this->requestSeverity));

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric"
            ],

            "vehicle_id" => [
                "label" => lang("Maintenance.vehicleId"),
                "rules" => "required",
                "errors" => [
                    "required" =>
                        "The Vehicle plate number is required and cannot be empty."
                ]
            ],

            "type" => [
                "label" => lang("Maintenance.headingType"),
                "rules" => "required|in_list[" . $this->typesKeys . "]"
            ],

            "severity" => [
                "label" => lang("Maintenance.headingSeverity"),
                "rules" => "required|in_list[" . $this->severityKeys . "]"
            ],

            "problem_description" => [
                "label" => lang("Maintenance.problemDescription"),
                "rules" => "required|min_length[10]"
            ]
        ];
    }

    /**
     * Get all maintenance requests with joined data in a single query
     *
     * @return array Returns all maintenance requests with related data
     */
    public function getAllMaintenanceRequestsWithDetails()
    {
        $db = \Config\Database::connect();

        $builder = $db
            ->table("maintenance_requests mr")
            ->select(
                '
                mr.*,
                v.plate_number,
                COALESCE(requester.first_name, "") as requester_first_name,
                COALESCE(requester.last_name, "") as requester_last_name,
                COALESCE(mechanic.first_name, "") as mechanic_first_name,
                COALESCE(mechanic.last_name, "") as mechanic_last_name,
                COALESCE(SUM(ma.unit_cost * ma.quantity), 0) as total_amount
            '
            )
            ->join("vehicles v", "v.id = mr.vehicle_id", "left")
            ->join("users requester", "requester.id = mr.reported_by", "left")
            ->join(
                "users mechanic",
                "mechanic.id = mr.assigned_mechanic",
                "left"
            )
            ->join(
                "maintenance_activities ma",
                "ma.maintenance_request_id = mr.id",
                "left"
            )
            ->groupBy("mr.id")
            ->orderBy("mr.requested_date", "DESC");

        $results = $builder->get()->getResult();

        // Process the results to format names and status badges
        foreach ($results as $request) {
            // Format requester name
            $request->requester_full_name = trim(
                $request->requester_first_name .
                    " " .
                    $request->requester_last_name
            );
            if (empty($request->requester_full_name)) {
                $request->requester_full_name = "No requester";
            } else {
                $request->requester_full_name = standardize_name(
                    $request->requester_full_name
                );
            }

            // Format mechanic name
            $request->mechanic_full_name = trim(
                $request->mechanic_first_name .
                    " " .
                    $request->mechanic_last_name
            );
            if (empty($request->mechanic_full_name)) {
                $request->mechanic_full_name = "Unassigned";
            } else {
                $request->mechanic_full_name = standardize_name(
                    $request->mechanic_full_name
                );
            }

            // Format status badge
            $request->status_badge = getApprovalBadge(esc($request->status));

            // Format total amount
            $request->formatted_total_amount = number_format(
                $request->total_amount,
                2
            );
        }

        return $results;
    }

    /**
     * Get maintenance requests with filtering options
     *
     * @param array $filters Optional filters (status, type, severity)
     * @return array Returns filtered maintenance requests with related data
     */
    public function getFilteredMaintenanceRequestsWithDetails($filters = [])
    {
        $db = \Config\Database::connect();

        $builder = $db
            ->table("maintenance_requests mr")
            ->select(
                '
                mr.*,
                v.plate_number,
                COALESCE(requester.first_name, "") as requester_first_name,
                COALESCE(requester.last_name, "") as requester_last_name,
                COALESCE(mechanic.first_name, "") as mechanic_first_name,
                COALESCE(mechanic.last_name, "") as mechanic_last_name,
                COALESCE(SUM(ma.unit_cost * ma.quantity), 0) as total_amount
            '
            )
            ->join("vehicles v", "v.id = mr.vehicle_id", "left")
            ->join("users requester", "requester.id = mr.reported_by", "left")
            ->join(
                "users mechanic",
                "mechanic.id = mr.assigned_mechanic",
                "left"
            )
            ->join(
                "maintenance_activities ma",
                "ma.maintenance_request_id = mr.id",
                "left"
            );

        // Apply filters
        if (!empty($filters["status"])) {
            $builder->where("mr.status", $filters["status"]);
        }

        if (!empty($filters["type"])) {
            $builder->where("LOWER(mr.type)", strtolower($filters["type"]));
        }

        if (!empty($filters["severity"])) {
            $builder->where(
                "LOWER(mr.severity)",
                strtolower($filters["severity"])
            );
        }

        $builder->groupBy("mr.id")->orderBy("mr.requested_date", "DESC");

        $results = $builder->get()->getResult();

        // Process the results to format names and status badges
        foreach ($results as $request) {
            // Format requester name
            $request->requester_full_name = trim(
                $request->requester_first_name .
                    " " .
                    $request->requester_last_name
            );
            if (empty($request->requester_full_name)) {
                $request->requester_full_name = "No requester";
            } else {
                $request->requester_full_name = standardize_name(
                    $request->requester_full_name
                );
            }

            // Format mechanic name
            $request->mechanic_full_name = trim(
                $request->mechanic_first_name .
                    " " .
                    $request->mechanic_last_name
            );
            if (empty($request->mechanic_full_name)) {
                $request->mechanic_full_name = "Unassigned";
            } else {
                $request->mechanic_full_name = standardize_name(
                    $request->mechanic_full_name
                );
            }

            // Format status badge
            $request->status_badge = getApprovalBadge(esc($request->status));

            // Format total amount
            $request->formatted_total_amount = number_format(
                $request->total_amount,
                2
            );
        }

        return $results;
    }

    /**
     * Get maintenance request by its ID.
     *
     * @param int $id The ID of the maintenance request
     * @return object|null Returns the maintenance request object or null if not found
     */
    public function getMaintenanceRequestById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the maintenance request by its ID
        return $this->where("id", $id)->first();
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequests()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        )"
        );

        return $query->getResultArray();
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequest(int $id)
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        WHERE id = $id
        )"
        );

        return $query->getResultArray();
    }

    /**
     * Get maintenance request by its hash_id.
     *
     * @param string $hashId The hash_id of the maintenance request
     * @return object|null Returns the maintenance request object or null if not found
     */
    public function getMaintenanceRequestByHashId(string $hashId)
    {
        // Ensure the hash_id is valid and not empty
        if (empty($hashId)) {
            return null;
        }

        // Perform the query to retrieve the maintenance request by its hash_id
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequestByVehicleId(int $vehicleId)
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        WHERE vehicle_id = $vehicleId
        )"
        );

        return $query->getResultArray();
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequestByClientId(int $clientId)
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        WHERE client_id = $clientId
        )"
        );

        return $query->getResultArray();
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequestByMechanicId(int $mechanicId)
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        WHERE assigned_mechanic = $mechanicId
        )"
        );

        return $query->getResultArray();
    }

    /**
     * @param false|integer
     *
     * */

    public function countCode(string $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);

        if ($id > 0) {
            $builder->where("id !=", $id);
        }

        $builder->where("code", trim($value), "like");

        return $builder->countAllResults();
    }

    /**
     * Check duplicate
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
     * Updates the status of a vehicles to 'under_maintenance'.
     *
     * @param int $vehicleId
     * @return bool
     */
    public function updateVehicleStatusToUnderMaintenance(int $vehicleId): bool
    {
        // Find the vehicleId
        $vehicle = $this->find($vehicleId);

        // Check if the vehicle exists and is in 'active' status
        if ($vehicle === null || $vehicle->status !== "active") {
            return false; // Vehicle not found or not in 'active' status
        }

        // Update the status to 'sold'
        $vehicle->status = "under_maintenance";

        // Save the updated vehicle record
        return $this->save($vehicle);
    }

    /**
     * Get a vehicle by its ID.
     *
     * @param int $id The ID of the vehicle
     * @return object|null Returns the vehicle object or null if not found
     */
    public function getVehicleById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the vehicle by its ID
        return $this->where("id", $id)->first();
    }

    /**
     * Get all maintenance requests.
     *
     * @return array|null Returns the maintenance requests array or null if not found
     */
    public function getAllMaintenanceRequests()
    {
        // Perform the query to retrieve all maintenance requests
        return $this->findAll();
    }

    /**
     * Count maintenance requests for today
     *
     * @return int
     */
    public function countMaintenanceRequestsToday(): int
    {
        // Define date range: today
        $today = date("Y-m-d");

        $builder = $this->where("DATE(requested_date) =", $today);

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count maintenance requests for the past 7 days
     *
     * @return int
     */
    public function countMaintenanceRequestsPast7Days(): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date("Y-m-d", strtotime("-7 days"));
        $today = date("Y-m-d");

        $builder = $this->where(
            "DATE(requested_date) >=",
            $sevenDaysAgo
        )->where("DATE(requested_date) <=", $today);

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count maintenance requests for the past 30 days
     *
     * @return int
     */
    public function countMaintenanceRequestsPast30Days(): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date("Y-m-d", strtotime("-30 days"));
        $today = date("Y-m-d");

        $builder = $this->where(
            "DATE(requested_date) >=",
            $thirtyDaysAgo
        )->where("DATE(requested_date) <=", $today);

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count maintenance requests within a given date range by status(s).
     * If no start and end dates are provided, defaults to the past 90 days.
     * @param string|null $startDate The start date (Y-m-d) or null to default to 90 days ago.
     * @param string|null $endDate The end date (Y-m-d) or null to default to today.
     * @return int
     */
    public function countMaintenanceRequestsCustomRange(
        $status,
        ?string $startDate = null,
        ?string $endDate = null
    ): int {
        // Set default date range if not provided
        $startDate = $startDate ?: date("Y-m-d", strtotime("-90 days"));
        $endDate = $endDate ?: date("Y-m-d");

        $builder = $this->where("DATE(requested_date) >=", $startDate)->where(
            "DATE(requested_date) <=",
            $endDate
        );

        // Check if $types is an array or a single string
        if (is_array($status)) {
            $builder->whereIn("status", $status);
        } else {
            $builder->where("status", $status);
        }

        $result = $builder->selectCount("id")->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Starts the maintenance request process by updating the status, assigning a mechanic,
     * and setting the start date.
     *
     * @param string $hashId The unique hash ID of the maintenance request.
     * @param int $mechanicId The ID of the assigned mechanic.
     * @param string $status The new status of the maintenance request (e.g., 'in_progress').
     * @return bool True if the update was successful, false otherwise.
     */
    public function startMaintenanceRequestByHashId(
        $hashId,
        $mechanicId,
        $status
    ) {
        return $this->where("hash_id", $hashId)
            ->set([
                "status" => $status,
                "assigned_mechanic" => $mechanicId,
                "start_date" => date("Y-m-d H:i:s")
            ])
            ->update();
    }

    /**
     * Helper method to get a list of users (mechanics) for filter dropdowns.
     * @return array An array of users (id, first_name, last_name).
     */
    public function getUsersForDropdown(): array
    {
        return $this->db
            ->table("users u")
            ->select("u.id, u.first_name, u.last_name")
            ->join("auth_groups_users agu", "agu.user_id = u.id")
            ->where("u.deleted_at IS NULL")
            ->whereIn("agu.group", [
                "maintenance_manager",
                "maintenance_officer",
                "maintenance_team_manager",
                "maintenance_team_leader",
                "mechanic"
            ])
            ->orderBy("u.first_name", "ASC")
            ->get()
            ->getResultArray();
    }

    /**
     * Step 4: Maintenance Manager marks as ready
     */
    public function markReadyForInspection($id)
    {
        return $this->update($id, [
            "status" => "ready_for_inspection",
            "ready_at" => date("Y-m-d H:i:s")
        ]);
    }

    /**
     * Step 5 (Option B): Transport rejects and sends back to Garage
     */
    public function sendToRework($id, $reason, $userId)
    {
        // Find current record to increment rework_count
        $request = $this->find($id);
        $currentReworkCount = $request->rework_count ?? 0;

        return $this->update($id, [
            "status" => "rework_required",
            "rejection_reason" => $reason,
            "inspected_by" => $userId,
            "rework_count" => $currentReworkCount + 1,
            "inspection_date" => date("Y-m-d H:i:s")
        ]);
    }

    /**
     * Get maintenance request with all related details in a single query
     *
     * @param string $hashId The hash_id of the maintenance request
     * @return object|null Returns the maintenance request object with all related data
     */
    public function getMaintenanceRequestWithDetailsByHashId(string $hashId)
    {
        if (empty($hashId)) {
            return null;
        }

        $db = \Config\Database::connect();

        $builder = $db
            ->table("maintenance_requests mr")
            ->select(
                '
            mr.*,
            v.plate_number,
            v.brand,
            v.vehicle_type,
            v.chassis_number,
            v.engine_number,
            v.status as vehicle_status,
            COALESCE(requester.first_name, "") as requester_first_name,
            COALESCE(requester.last_name, "") as requester_last_name,
            COALESCE(mechanic.first_name, "") as mechanic_first_name,
            COALESCE(mechanic.last_name, "") as mechanic_last_name,      
            COALESCE(inspector.first_name, "") as inspector_first_name,
            COALESCE(inspector.last_name, "") as inspector_last_name,
            COALESCE(receiver.first_name, "") as receiver_first_name,
            COALESCE(receiver.last_name, "") as receiver_last_name,            
            COALESCE(SUM(ma.unit_cost * ma.quantity), 0) as total_amount
        '
            )
            ->join("vehicles v", "v.id = mr.vehicle_id", "left")
            ->join("users requester", "requester.id = mr.reported_by", "left")
            ->join(
                "users mechanic",
                "mechanic.id = mr.assigned_mechanic",
                "left"
            )
            ->join("users inspector", "inspector.id = mr.inspected_by", "left")
            ->join("users receiver", "receiver.id = mr.transport_received_by", "left")
            ->join(
                "maintenance_activities ma",
                "ma.maintenance_request_id = mr.id",
                "left"
            )
            ->where("mr.hash_id", $hashId)
            ->groupBy("mr.id")
            ->get();

        $request = $builder->getRow();

        if ($request) {
            // Format names
            $request->requester_full_name = trim(
                $request->requester_first_name .
                    " " .
                    $request->requester_last_name
            );
            if (empty($request->requester_full_name)) {
                $request->requester_full_name = "Unknown";
            }

            $request->mechanic_full_name = trim(
                $request->mechanic_first_name .
                    " " .
                    $request->mechanic_last_name
            );
            if (empty($request->mechanic_full_name)) {
                $request->mechanic_full_name = "Not assigned";
            }

            $request->inspector_full_name = trim(
                $request->inspector_first_name .
                    " " .
                    $request->inspector_last_name
            );
            if (empty($request->inspector_full_name)) {
                $request->inspector_full_name = "N/A";
            }

            $request->receiver_full_name = trim(
                $request->receiver_first_name .
                    " " .
                    $request->receiver_last_name
            );
            if (empty($request->receiver_full_name)) {
                $request->receiver_full_name = "N/A";
            }


            // Format total amount
            $request->formatted_total_amount = number_format(
                $request->total_amount,
                2
            );
        }

        return $request;
    }

    /**
     * Get maintenance activities with part names in a single query
     *
     * @param int $maintenanceRequestId The maintenance request ID
     * @return array Returns activities with part names
     */
    public function getActivitiesWithPartDetails(int $maintenanceRequestId)
    {
        $db = \Config\Database::connect();

        return $db
            ->table("maintenance_activities ma")
            ->select(
                '
            ma.*,
            COALESCE(p.part_name, "No Part") as part_name
        '
            )
            ->join("parts p", "p.id = ma.item_id", "left")
            ->where("ma.maintenance_request_id", $maintenanceRequestId)
            ->orderBy("ma.activity_date", "DESC")
            ->get()
            ->getResultArray();
    }
}
