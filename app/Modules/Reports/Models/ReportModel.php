<?php

namespace App\Modules\Reports\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'primary_email', 'region_id', 'created_at'];

    /**
     * Get client data grouped by region.
     *
     * @return array
     */
    public function getClientsByRegion()
    {
        return $this->select('regions.title AS region_name, COUNT(clients.id) AS client_count')
                    ->join('regions', 'regions.id = clients.region_id')
                    ->groupBy('regions.title')
                    ->findAll();
    }

    /**
     * Get detailed client data with region info.
     *
     * @return array
     */
    public function getDetailedClientsByRegion()
    {
        return $this->select('clients.id, clients.title AS client_name, clients.primary_email, regions.title AS region_name, clients.created_at')
                    ->join('regions', 'regions.id = clients.region_id')
                    ->orderBy('regions.title', 'ASC')
                    ->findAll();
    }
}
