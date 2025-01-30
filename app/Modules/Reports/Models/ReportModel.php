<?php

namespace App\Modules\Reports\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table = 'clients';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title',
        'primary_email',
        'user_id',
        'region_id',
        'created_at',
    ];

    /**
     * Get client data grouped by region.
     *
     * @return array
     */
    public function getClientsByRegion()
    {
        return $this->select(
            'regions.short_title AS region_name, COUNT(clients.id) AS client_count',
        )
            ->join('regions', 'regions.id = clients.region_id')
            ->groupBy('regions.id')
            ->orderBy('client_count', 'DESC')
            ->findAll();
    }

    /**
     * Get detailed client data with region info.
     *
     * @return array
     */
    public function getDetailedClientsByRegion()
    {
        return $this->select(
            'clients.id, clients.title AS client_name, clients.primary_email, regions.title AS region_name, clients.created_at',
        )
            ->join('regions', 'regions.id = clients.region_id')
            ->orderBy('regions.title', 'ASC')
            ->findAll();
    }

    /**
     * Get clients data grouped by sales agent.
     *
     * @return array
     */
    public function getClientsBySalesAgent()
    {
        return $this->select(
            'concat(users.first_name," ",users.last_name) AS agent_full_name,  users.first_name AS agent_first_name, users.last_name AS agent_last_name, COUNT(clients.id) AS client_count',
        )
            ->join('users', 'users.id = clients.user_id')
            ->groupBy('users.id')
            ->orderBy('client_count', 'DESC')
            ->findAll();
    }

    /**
     * Get Top Items by Interest Count
     *
     * @param int $limit Number of top items to retrieve.
     * @return array List of top items with interest counts.
     */

    public function getTopItemsByInterest(
        $categoryType = 'tractors',
        int $limit = 10,
    ) {
        $sql = "
            (SELECT items.id AS item_id, items.title AS item_name, SUM(client_item_interests.quantity) AS count_interest FROM items, client_item_interests WHERE items.id = client_item_interests.item_id AND items.category_type = '$categoryType'
GROUP BY client_item_interests.item_id HAVING SUM(client_item_interests.quantity) >= 1 ORDER BY items.title ASC)
        ";

        $query = $this->db->query($sql, [$limit]);

        // Return the results as an array
        return $query->getResultArray();
    }

    /**
     * Customer status follow-up by sales agent
     *
     * @param int $limit Number of top Customer status follow-up by sales agent to retrieve.
     * @return array List of top Customer status follow-up with sales agent counts.
     */

    public function getStatusFollowUpVsSalesAgentStackedColumnChart(int $limit = 10)
   {
    $startCustomDays = date('Y-m-d', strtotime('-89 days'));
    $modifiedCustomDays = date('Y-m-01', strtotime($startCustomDays));

    $sql = "
        SELECT * FROM (
            SELECT 
                YEAR(follow_up_date) as status_year, 
                MONTH(follow_up_date) AS status_month, 
                COUNT(user_id) as count_status,   
                SUM(CASE WHEN user_id = 11 THEN 1 ELSE 0 END) as brhanegonfa,
                SUM(CASE WHEN user_id = 19 THEN 1 ELSE 0 END) as dagimmelese,   
                SUM(CASE WHEN user_id = 6 THEN 1 ELSE 0 END) as fevenmulualem,     
                SUM(CASE WHEN user_id = 22 THEN 1 ELSE 0 END) as netsanetmanasbot,
                SUM(CASE WHEN user_id = 8 THEN 1 ELSE 0 END) as danieltewelde,
                SUM(CASE WHEN user_id = 23 THEN 1 ELSE 0 END) as gizmanmuhi,
                SUM(CASE WHEN user_id = 14 THEN 1 ELSE 0 END) as hanaseifu,
                SUM(CASE WHEN user_id = 7 THEN 1 ELSE 0 END) as kirosbokre,
                SUM(CASE WHEN user_id = 16 THEN 1 ELSE 0 END) as merontesfay,
                SUM(CASE WHEN user_id = 10 THEN 1 ELSE 0 END) as biniamgetachew,
                SUM(CASE WHEN user_id = 99 THEN 1 ELSE 0 END) as others
            FROM status_follow_up 
            WHERE follow_up_date >= ?
            GROUP BY status_year, status_month
            ORDER BY status_year ASC, status_month ASC
        ) AS sorted_results
        LIMIT ?
    ";

    $query = $this->db->query($sql, [$modifiedCustomDays, $limit]);

    // Return the results as an array
    return $query->getResultArray();
    
    }
}
