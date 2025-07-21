<?php

namespace App\Modules\MaintenanceReports\Models;

use CodeIgniter\Model;
use Bonfire\Users\Models\UserModel;

class MaintenanceReportsModel extends Model
{
    // You might not need a primaryTable here, as it's a reporting model
    // protected $table = 'maintenance_requests'; 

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


    /**
     * Retrieves monthly total vehicle downtime hours for completed maintenance requests.
     * Downtime is calculated as the difference between end_date and start_date.
     *
     * @param string $startDate The start date in 'YYYY-MM-DD' format.
     * @param string $endDate The end date in 'YYYY-MM-DD' format.
     * @return array An array of objects with 'month' (YYYY-MM) and 'total_downtime_hours'.
     */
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


}