<?php

namespace App\Modules\Reports\Models;

use CodeIgniter\Model;

class LeadCustomerReportModel extends Model
{
    protected $table = 'clients';  // Adjust to your actual table name
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'region', 'is_lead', 'created_at'];

    /**
     * Fetches lead customer count by region.
     *
     * @return array
     */
    public function getLeadCustomersByRegion()
    {
        // Fetch lead clients grouped by region
        return $this->select('region, COUNT(id) as lead_count')
                    ->where('is_lead', 1) // Assuming 'is_lead' flag identifies leads
                    ->groupBy('region')
                    ->orderBy('lead_count', 'DESC') // Order by lead count, optional
                    ->findAll();
    }

    /**
     * Fetch detailed lead customer data for a specific region.
     *
     * @param string $region
     * @return array
     */
    public function getLeadCustomerDetailsByRegion($region)
    {
        return $this->select('name, region, created_at')
                    ->where('is_lead', 1)
                    ->where('region', $region)
                    ->orderBy('created_at', 'DESC') // Order by date, optional
                    ->findAll();
    }
}
