<?php

namespace App\Modules\MaintenanceReports\Models;

use CodeIgniter\Model;
use Bonfire\Users\Models\UserModel;

class MaintenanceReportsModel extends Model
{
    // You might not need a primaryTable here, as it's a reporting model
    // protected $table = 'maintenance_requests'; 

    protected $table = 'maintenance_activities';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    public function getTotalMaintenanceCost(string $startDate, string $endDate)
    {
        return $this->db->table('maintenance_activities ma')
                        ->selectSum('ma.labor_cost', 'total_labor_cost')
                        ->selectSum('ma.parts_cost', 'total_parts_cost')
                        ->join('maintenance_requests mr', 'mr.id = ma.maintenance_request_id')
                        ->where('mr.end_date >=', $startDate)
                        ->where('mr.end_date <=', $endDate)
                        ->get()
                        ->getRow();
    }

    public function getMaintenanceCostByVehicleType(string $startDate, string $endDate)
    {
        return $this->db->table('maintenance_activities ma')
                        ->select('vt.name as vehicle_type_name, SUM(ma.labor_cost) as total_labor, SUM(ma.parts_cost) as total_parts')
                        ->join('maintenance_requests mr', 'mr.id = ma.maintenance_request_id')
                        ->join('vehicles v', 'v.id = mr.vehicle_id')
                        ->join('vehicle_types vt', 'vt.id = v.vehicle_type_id')
                        ->where('mr.end_date >=', $startDate)
                        ->where('mr.end_date <=', $endDate)
                        ->groupBy('vt.name')
                        ->get()
                        ->getResultArray();
    }


    /**
     * Retrieves monthly total maintenance costs (labor + parts) for a given period.
     *
     * @param string $startDate The start date in 'YYYY-MM-DD' format.
     * @param string $endDate The end date in 'YYYY-MM-DD' format.
     * @return array An array of objects with 'month' (YYYY-MM) and 'total_cost'.
     */
    public function getMonthlyMaintenanceCosts(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('maintenance_activities ma');
        $builder->select("DATE_FORMAT(ma.activity_date, '%Y-%m') as month, SUM(ma.quantity * ma.unit_cost) as total_cost");
        $builder->join('maintenance_requests mr', 'mr.id = ma.maintenance_request_id');
        $builder->where('mr.status', 'completed'); // Only consider completed maintenance for cost
        $builder->where('mr.start_date >=', $startDate);
        $builder->where('mr.end_date <=', $endDate);
        $builder->groupBy("DATE_FORMAT(ma.activity_date, '%Y-%m')");
        $builder->orderBy("month", "ASC");

        $query = $builder->get();
        return $query->getResultArray(); // Use getResultArray() for easier data processing in controller
    }

    /**
     * Retrieves monthly count of maintenance requests for a given period.
     *
     * @param string $startDate The start date in 'YYYY-MM-DD' format.
     * @param string $endDate The end date in 'YYYY-MM-DD' format.
     * @param string $statusFilter Optional: Filter by maintenance request status (e.g., 'completed', 'all').
     * @return array An array of objects with 'month' (YYYY-MM) and 'request_count'.
     */
    public function getMonthlyMaintenanceRequestCounts(string $startDate, string $endDate, string $statusFilter = 'all'): array
    {
        $builder = $this->db->table('maintenance_requests');
        $builder->select("DATE_FORMAT(requested_date, '%Y-%m') as month, COUNT(id) as request_count");

        if ($statusFilter !== 'all') {
            $builder->where('status', $statusFilter);
        }

        $builder->where('requested_date >=', $startDate);
        $builder->where('requested_date <=', $endDate);
        $builder->groupBy("DATE_FORMAT(requested_date, '%Y-%m')");
        $builder->orderBy("month", "ASC");

        $query = $builder->get();
        return $query->getResultArray();
    } 


/*
    public function getMonthlyVehicleDowntimeHours(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('maintenance_requests');
        $builder->select("DATE_FORMAT(end_date, '%Y-%m') as month, SUM(TIMESTAMPDIFF(HOUR, start_date, end_date)) as total_downtime_hours");
        $builder->where('status', 'completed'); // Only count downtime for completed maintenance
        $builder->where('start_date IS NOT NULL'); // Ensure start date exists
        $builder->where('end_date IS NOT NULL');   // Ensure end date exists
        $builder->where('end_date >=', $startDate);
        $builder->where('end_date <=', $endDate);
        // Ensure end_date is after start_date to avoid negative durations
        $builder->where('end_date >= start_date');
        $builder->groupBy("DATE_FORMAT(end_date, '%Y-%m')");
        $builder->orderBy("month", "ASC");

        $query = $builder->get();
        return $query->getResultArray();
    }
    */

    /**
     * Retrieves monthly total vehicle downtime hours with a 2.5-day allowance per request.
     * 2.5 days = 60 hours. Any maintenance shorter than 60 hours counts as 0 downtime.
     *
     * @param string $startDate The start date in 'YYYY-MM-DD' format.
     * @param string $endDate The end date in 'YYYY-MM-DD' format.
     * @return array
     */
    /*public function getMonthlyVehicleDowntimeHours(string $startDate, string $endDate): array
    {
        $allowanceHours = 60; // 2.5 days
        $maxPossibleInMonth = 744; // 31 days * 24 hours
        
        $builder = $this->db->table('maintenance_requests');
        
        // 1. Calculate raw hours
        // 2. Subtract allowance (60 hrs)
        // 3. Ensure not negative (GREATEST 0)
        // 4. Cap at max monthly hours (LEAST 744) to prevent data entry errors from ruining the report
        $downtimeCalc = "SUM(
            LEAST($maxPossibleInMonth, 
                GREATEST(0, TIMESTAMPDIFF(HOUR, start_date, end_date) - $allowanceHours)
            )
        )";
        
        $builder->select("DATE_FORMAT(end_date, '%Y-%m') as month, $downtimeCalc as total_downtime_hours");
        
        $builder->where('status', 'completed');
        $builder->where('start_date IS NOT NULL');
        $builder->where('end_date IS NOT NULL');
        $builder->where('end_date >=', $startDate);
        $builder->where('end_date <=', $endDate);
        $builder->where('end_date >= start_date');
        
        $builder->groupBy("DATE_FORMAT(end_date, '%Y-%m')");
        $builder->orderBy("month", "ASC");

        return $builder->get()->getResultArray();
    }*/


    public function getMonthlyVehicleDowntimeHours(string $startDate, string $endDate): array
    {
        // Fixed fleet allowance as per Transport Dept: 40 vehicles * 60 hours = 2400
        $fleetMonthlyAllowance = 2400; 
        
        $builder = $this->db->table('maintenance_requests');
        
        // We sum the RAW hours first
        $rawDowntimeCalc = "SUM(TIMESTAMPDIFF(HOUR, start_date, end_date))";
        
        $builder->select("DATE_FORMAT(end_date, '%Y-%m') as month, $rawDowntimeCalc as raw_hours");
        
        $builder->where('status', 'completed');
        $builder->where('start_date IS NOT NULL');
        $builder->where('end_date IS NOT NULL');
        $builder->where('end_date >=', $startDate);
        $builder->where('end_date <=', $endDate);
        $builder->where('end_date >= start_date');
        
        $builder->groupBy("DATE_FORMAT(end_date, '%Y-%m')");
        $builder->orderBy("month", "ASC");

        $results = $builder->get()->getResultArray();

        // Now apply the 2400 hour deduction to the total
        foreach ($results as &$row) {
            $row['total_downtime_hours'] = max(0, $row['raw_hours'] - $fleetMonthlyAllowance);
        }

        return $results;
    }    


    /**
     * Calculates total available hours for the fleet in a given month.
     * Formula: 40 vehicles * 24 hours * days in month
     */
    public function getFleetCapacityHours(string $yearMonth): int
    {
        $numVehicles = 40; 
        // Get number of days in the provided 'YYYY-MM' (e.g., 31 for January)
        $daysInMonth = (int)date('t', strtotime($yearMonth . "-01")); 
        
        return $numVehicles * 24 * $daysInMonth;
    }

    /**
     * Calculates the fixed monthly fleet allowance as requested by Transport.
     * Formula: 40 vehicles * 60 hours = 2400 hours
     */
    public function getFixedFleetAllowance(): int
    {
        $numVehicles = 40;
        $allowancePerVehicle = 60; // 2.5 days
        
        return $numVehicles * $allowancePerVehicle;
    }

    /**
     * Retrieves Top 5 vehicles by maintenance cost.
     *
     * @param string $startDate The start date in 'YYYY-MM-DD' format.
     * @param string $endDate The end date in 'YYYY-MM-DD' format.
     * @return array An array of objects with 'month' (YYYY-MM) and 'total_maintenance_cost'.
     */

    public function getTop5VehiclesByMaintenanceCost()
    {
        return $this->db->table('vehicles v')
            ->select('v.year, v.brand, v.plate_number, SUM(ma.quantity * ma.unit_cost) AS total_maintenance_cost')
            ->join('maintenance_requests mr', 'mr.vehicle_id = v.id', 'left')
            ->join('maintenance_activities ma', 'ma.maintenance_request_id = mr.id', 'left')
            ->groupBy('v.id, v.year, v.brand, v.plate_number')
            ->orderBy('total_maintenance_cost', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();
    }

    /**
     * Retrieves the top N vehicles by total maintenance cost within a specified date range.
     *
     * @param int $limit The number of top vehicles to retrieve (e.g., 5).
     * @param string $startDate The start date (YYYY-MM-DD) for filtering maintenance requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering maintenance requests.
     * @return array An array of associative arrays, each representing a top vehicle.
     */
    public function getTopVehiclesByMaintenanceCost(string $startDate, string $endDate, int $limit = 5): array
    {
        $builder = $this->db->table('vehicles v');
        $builder->select('v.id as vehicle_id, v.plate_number, v.year, v.brand, SUM(ma.quantity * ma.unit_cost) AS total_maintenance_cost');
        $builder->join('maintenance_requests mr', 'mr.vehicle_id = v.id', 'left');
        $builder->join('maintenance_activities ma', 'ma.maintenance_request_id = mr.id', 'left');
        $builder->where('mr.status', 'completed');
        $builder->where('mr.end_date >=', $startDate);
        $builder->where('mr.end_date <=', $endDate);
        // Ensure that there was an actual cost
        $builder->having('total_maintenance_cost IS NOT NULL AND total_maintenance_cost > 0');
        $builder->groupBy('v.id, v.plate_number, v.year, v.brand');
        $builder->orderBy('total_maintenance_cost', 'DESC');
        $builder->limit($limit);

        $query = $builder->get();
        return $query->getResultArray();
    }

    /**
     * Retrieves the top N mechanics by the number of completed maintenance requests
     * within a specified date range.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering completed requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering completed requests.
     * @param int $limit The number of top mechanics to retrieve (e.g., 5).
     * @return array An array of associative arrays, each representing a top mechanic.
     */
    public function getTopMechanicsByCompletedRequests(string $startDate, string $endDate, int $limit = 5): array
    {
        $builder = $this->db->table('maintenance_requests mr');
        // Join with the users table to get mechanic names
        $builder->select('u.id as user_id, CONCAT(u.first_name, " ", u.last_name) as mechanic_name, COUNT(mr.id) as completed_requests_count');
        $builder->join('users u', 'u.id = mr.assigned_mechanic');
        $builder->where('mr.status', 'completed'); // Only count completed requests
        $builder->where('mr.end_date >=', $startDate); // Filter by the date when the request was completed
        $builder->where('mr.end_date <=', $endDate);
        // Ensure that a mechanic was assigned and requests were completed
        $builder->having('completed_requests_count > 0');
        $builder->groupBy('u.id, u.first_name, u.last_name'); // Group by mechanic
        $builder->orderBy('completed_requests_count', 'DESC'); // Order by count
        $builder->limit($limit); // Limit to top N

        $query = $builder->get();
        return $query->getResultArray();
    }    


    /**
     * Retrieves the distribution of maintenance request statuses within a specified date range.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering requests.
     * @return array An array of associative arrays, each with 'status' and 'request_count'.
     */
    public function getMaintenanceStatusDistribution(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('maintenance_requests');
        $builder->select('status, COUNT(id) as request_count');
        $builder->where('requested_date >=', $startDate); // Filter by request initiation date
        $builder->where('requested_date <=', $endDate);
        $builder->groupBy('status');
        $builder->orderBy('status', 'ASC'); // Order alphabetically by status for consistent display

        $query = $builder->get();
        return $query->getResultArray();
    }    


    /**
     * Retrieves the distribution of total maintenance cost by mechanic within a specified date range.
     * Only considers completed maintenance requests.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering completed requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering completed requests.
     * @return array An array of associative arrays, each with 'mechanic_name' and 'total_cost'.
     */
    public function getMaintenanceCostDistributionByMechanic(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('maintenance_requests mr');
        $builder->select('CONCAT(u.first_name, " ", u.last_name) as mechanic_name, SUM(ma.quantity * ma.unit_cost) as total_cost');
        $builder->join('users u', 'u.id = mr.assigned_mechanic', 'left');
        $builder->join('maintenance_activities ma', 'ma.maintenance_request_id = mr.id', 'left');
        $builder->where('mr.status', 'completed'); // Only count costs for completed maintenance
        $builder->where('mr.end_date >=', $startDate); // Filter by the completion date of the request
        $builder->where('mr.end_date <=', $endDate);
        // Ensure there's a cost and a mechanic assigned
        $builder->having('total_cost IS NOT NULL AND total_cost > 0 AND mechanic_name IS NOT NULL');
        $builder->groupBy('u.id, mechanic_name'); // Group by mechanic
        $builder->orderBy('total_cost', 'DESC'); // Order by cost for better visual hierarchy

        $query = $builder->get();
        return $query->getResultArray();
    }    

    /**
     * Retrieves the distribution of total maintenance cost by status within a specified date range.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering requests.
     * @return array An array of associative arrays, each with 'status' and 'total_cost'.
     */
    public function getMaintenanceCostDistributionByStatus(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('maintenance_requests mr');
        $builder->select('mr.status, SUM(ma.quantity * ma.unit_cost) as total_cost');
        $builder->join('maintenance_activities ma', 'ma.maintenance_request_id = mr.id', 'left');
        $builder->where('mr.requested_date >=', $startDate); // Filter by request initiation date
        $builder->where('mr.requested_date <=', $endDate);
        // Ensure there's an actual cost associated with the status
        $builder->having('total_cost IS NOT NULL AND total_cost > 0');
        $builder->groupBy('mr.status');
        $builder->orderBy('mr.status', 'ASC'); // Order alphabetically by status for consistent display

        $query = $builder->get();
        return $query->getResultArray();
    }



    /**
     * Retrieves the distribution of total maintenance cost by vehicle age group
     * for completed maintenance requests within a specified date range.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering completed requests.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering completed requests.
     * @return array An array of associative arrays, each with 'age_group' and 'total_cost'.
     */
    public function getMaintenanceCostDistributionByVehicleAgeGroup(string $startDate, string $endDate): array
    {
        $builder = $this->db->table('vehicles v');
        $currentYear = date('Y');

        $builder->select("
            CASE
                WHEN ({$currentYear} - v.year) <= 2 THEN '0-2 years old'
                WHEN ({$currentYear} - v.year) BETWEEN 3 AND 5 THEN '3-5 years old'
                WHEN ({$currentYear} - v.year) BETWEEN 6 AND 9 THEN '6-9 years old'
                ELSE '10+ years old'
            END AS age_group,
            SUM(ma.quantity * ma.unit_cost) AS total_cost
        ");
        $builder->join('maintenance_requests mr', 'mr.vehicle_id = v.id', 'left');
        $builder->join('maintenance_activities ma', 'ma.maintenance_request_id = mr.id', 'left');
        $builder->where('mr.status', 'completed');
        $builder->where('mr.end_date >=', $startDate);
        $builder->where('mr.end_date <=', $endDate);
        $builder->having('total_cost IS NOT NULL AND total_cost > 0');
        $builder->groupBy('age_group');
        $builder->orderBy("
            CASE
                WHEN ({$currentYear} - v.year) <= 2 THEN 1
                WHEN ({$currentYear} - v.year) BETWEEN 3 AND 5 THEN 2
                WHEN ({$currentYear} - v.year) BETWEEN 6 AND 9 THEN 3
                ELSE 4
            END
        ");

        $query = $builder->get();
        return $query->getResultArray();
    } 


    /**
     * Retrieves detailed vehicle maintenance history based on activities.
     * Includes filters for date range and specific vehicle plate number.
     *
     * @param string $startDate The start date (YYYY-MM-DD) for filtering requests by requested_date.
     * @param string $endDate The end date (YYYY-MM-DD) for filtering requests by requested_date.
     * @param string|null $plateNumber Optional: Filter by vehicle plate number.
     * @return array An array of associative arrays, each representing a detailed maintenance activity.
     */
    public function getDetailedVehicleMaintenanceHistory(string $startDate, string $endDate, ?string $plateNumber = null): array
    {
        $builder = $this->db->table('maintenance_activities ma');
        $builder->select('
            v.plate_number,
            v.brand as vehicle_brand,
            v.model as vehicle_model,
            v.year as vehicle_year,
            mr.order_number,
            mr.requested_date,
            mr.type,
            mr.problem_description,
            mr.status as request_status,
            mr.start_date as request_start_date,
            mr.end_date as request_end_date,
            CONCAT(assigned_mech.first_name, " ", assigned_mech.last_name) as assigned_mechanic_name,
            ma.activity_type,
            ma.activity_date,
            ma.description as activity_description,
            p.part_name,
            p.part_number,
            ma.quantity,
            ma.unit_cost,
            (ma.quantity * ma.unit_cost) AS total_amount,
            CONCAT(completed_by_user.first_name, " ", completed_by_user.last_name) as completed_by_name,
            ma.notes as activity_notes
        ');
        $builder->join('maintenance_requests mr', 'mr.id = ma.maintenance_request_id', 'left');
        $builder->join('vehicles v', 'v.id = mr.vehicle_id', 'left');
        $builder->join('users assigned_mech', 'assigned_mech.id = mr.assigned_mechanic', 'left'); // For mechanic assigned to request
        $builder->join('users completed_by_user', 'completed_by_user.id = ma.completed_by', 'left'); // For user who completed the activity
        $builder->join('parts p', 'p.id = ma.item_id', 'left'); // LEFT JOIN as item_id might be null for labor activities

        // Filter by requested date range for the maintenance request
        $builder->where('mr.requested_date >=', $startDate);
        $builder->where('mr.requested_date <=', $endDate);

        // Optional filter by plate number
        if ($plateNumber) {
            $builder->where('v.plate_number', $plateNumber);
        }

        $builder->orderBy('mr.requested_date', 'DESC'); // Order by request date, newest first
        $builder->orderBy('ma.activity_date', 'DESC'); // Then by activity date for chronological history

        $query = $builder->get();
        return $query->getResultArray();
    }    


    /**
     * Retrieves current open maintenance requests.
     * Open requests are defined as those not 'completed', 'cancelled', or 'rejected'.
     * Includes optional filters for vehicle plate number and assigned mechanic.
     *
     * @param string|null $plateNumber Optional: Filter by vehicle plate number.
     * @param int|null $assignedMechanicId Optional: Filter by assigned mechanic user ID.
     * @return array An array of associative arrays, each representing an open maintenance request.
     */
    public function getCurrentOpenMaintenanceRequests(?string $plateNumber = null, ?int $assignedMechanicId = null): array
    {
        $builder = $this->db->table('maintenance_requests mr');
        $builder->select('
            mr.order_number,
            mr.requested_date,
            mr.type as request_type,
            mr.severity,
            mr.problem_description,
            mr.status as request_status,
            mr.start_date,
            mr.created_at as request_created_at,
            v.plate_number,
            v.brand as vehicle_brand,
            v.model as vehicle_model,
            v.year as vehicle_year,
            CONCAT(assigned_mech.first_name, " ", assigned_mech.last_name) as assigned_mechanic_name,
            CONCAT(reported_by_user.first_name, " ", reported_by_user.last_name) as reported_by_name
        ');
        $builder->join('vehicles v', 'v.id = mr.vehicle_id', 'left');
        $builder->join('users assigned_mech', 'assigned_mech.id = mr.assigned_mechanic', 'left'); // For mechanic assigned to request
        $builder->join('users reported_by_user', 'reported_by_user.id = mr.reported_by', 'left'); // For the user who reported the request

        // Filter for "open" statuses (not completed, cancelled)
        $builder->whereNotIn('mr.status', ['completed', 'cancelled']);
        $builder->where('mr.deleted_at IS NULL'); // Ensure not soft-deleted

        // Optional filter by plate number
        if ($plateNumber) {
            $builder->where('v.plate_number', $plateNumber);
        }

        // Optional filter by assigned mechanic
        if ($assignedMechanicId) {
            $builder->where('mr.assigned_mechanic', $assignedMechanicId);
        }

        $builder->orderBy('mr.requested_date', 'ASC'); // Oldest open requests first (higher priority)
        $builder->orderBy('mr.severity', 'DESC'); // Then by severity, highest first

        $query = $builder->get();
        return $query->getResultArray();
    }       


    /**
     * Retrieves current overdue maintenance requests based on requested_date and a defined threshold.
     * Overdue requests are defined as those that are open and were requested more than X days ago.
     * Includes optional filters for vehicle plate number and assigned mechanic.
     *
     * @param string|null $plateNumber Optional: Filter by vehicle plate number.
     * @param int|null $assignedMechanicId Optional: Filter by assigned mechanic user ID.
     * @param int $overdueThresholdDays Number of days after requested_date for a request to be considered overdue. Defaults to 7.
     * @return array An array of associative arrays, each representing an overdue maintenance request.
     */
    public function getOverdueMaintenanceRequests(?string $plateNumber = null, ?int $assignedMechanicId = null, int $overdueThresholdDays = 7): array
    {
        $builder = $this->db->table('maintenance_requests mr');
        $builder->select('
            mr.order_number,
            mr.requested_date,
            mr.type as request_type,
            mr.severity,
            mr.problem_description,
            mr.status as request_status,
            mr.start_date,
            mr.end_date,
            mr.created_at as request_created_at,
            v.plate_number,
            v.brand as vehicle_brand,
            v.model as vehicle_model,
            v.year as vehicle_year,
            CONCAT(assigned_mech.first_name, " ", assigned_mech.last_name) as assigned_mechanic_name,
            CONCAT(reported_by_user.first_name, " ", reported_by_user.last_name) as reported_by_name
        ');
        $builder->join('vehicles v', 'v.id = mr.vehicle_id', 'left');
        $builder->join('users assigned_mech', 'assigned_mech.id = mr.assigned_mechanic', 'left');
        $builder->join('users reported_by_user', 'reported_by_user.id = mr.reported_by', 'left');

        $builder->whereNotIn('mr.status', ['completed', 'cancelled', 'rejected']);
        $builder->where("DATE_ADD(mr.requested_date, INTERVAL {$overdueThresholdDays} DAY) < CURDATE()");
        $builder->where('mr.deleted_at IS NULL');

        if ($plateNumber) {
            $builder->where('v.plate_number', $plateNumber);
        }

        if ($assignedMechanicId) {
            $builder->where('mr.assigned_mechanic', $assignedMechanicId);
        }

        $builder->orderBy("DATE_ADD(mr.requested_date, INTERVAL {$overdueThresholdDays} DAY)", 'ASC', false);
        $builder->orderBy('mr.severity', 'DESC');

        $query = $builder->get();
        return $query->getResultArray();
    } 



    /**
     * Helper method to get a list of users (mechanics) for filter dropdowns.
     * @return array An array of users (id, first_name, last_name).
     */
    public function getUsersForDropdown(): array
    {
        return $this->db->table('users u')
            ->select('u.id, u.first_name, u.last_name')
            ->join('auth_groups_users agu', 'agu.user_id = u.id')
            ->where('u.deleted_at IS NULL')
            ->whereIn('agu.group', [
                'maintenance_manager',
                'maintenance_officer',
                'maintenance_team_manager',
                'maintenance_team_leader',
                'mechanic'
            ])
            ->orderBy('u.first_name', 'ASC')
            ->get()
            ->getResultArray();
    }


    /**
     * Helper method to get a list of vehicles for filter dropdowns.
     * @return array An array of vehicles (id, plate_number).
     */
    public function getVehiclesForDropdown(): array
    {
        return $this->db->table('vehicles')
                        ->select('id, plate_number')
                        ->where('deleted_at IS NULL')
                        ->orderBy('plate_number', 'ASC')
                        ->get()
                        ->getResultArray();
    }

    /**
     * Fetches spare parts usage records with optional filters.
     *
     * @param array $filters An associative array of filters.
     * @return array Of objects representing parts usage records.
     */
    public function getPartsUsageByVehicle(array $filters = [])
    {
        $builder = $this->db->table('maintenance_activities as ma')
                            ->select('
                                v.plate_number,
                                v.brand as vehicle_brand,
                                v.model as vehicle_model,
                                mr.order_number,
                                mr.start_date,
                                mr.end_date,
                                p.part_name,
                                p.part_number,
                                ma.quantity,
                                ma.unit_cost,
                                ma.total_amount
                            ')
                            ->join('maintenance_requests as mr', 'mr.id = ma.maintenance_request_id')
                            ->join('vehicles as v', 'v.id = mr.vehicle_id')
                            ->join('parts as p', 'p.id = ma.item_id'); // Assuming ma.item_id links to p.id

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('mr.start_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('mr.end_date <=', $filters['end_date']);
        }
        if (!empty($filters['plate_number'])) {
            $builder->like('v.plate_number', $filters['plate_number']);
        }
        if (!empty($filters['part_search'])) {
            $builder->groupStart()
                        ->like('p.part_name', $filters['part_search'])
                        ->orLike('p.part_number', $filters['part_search'])
                    ->groupEnd();
        }

        $builder->orderBy('mr.start_date', 'DESC');

        return $builder->get()->getResult();
    }    


}