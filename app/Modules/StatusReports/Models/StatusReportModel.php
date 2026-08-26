<?php

namespace App\Modules\StatusReports\Models;

use CodeIgniter\Model;

class StatusReportModel extends Model
{
    protected $table = 'status_follow_up';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title',
        'primary_email',
        'user_id',
        'region_id',
        'created_at',
    ];

    // Followed up customers (Past 7 days)
    public function getTotalFollowedUpCustomersPast7Days()
    {
        $query = $this->db->query("
            (SELECT 
                COUNT(DISTINCT sf.entity_id) AS total_followed_up_customers
            FROM 
                status_follow_up sf
            WHERE 
                sf.entity_type = 'client'
                AND sf.follow_up_date >= CURDATE() - INTERVAL 7 DAY)
        ");

        $result = $query->getRowArray();
        return $result['total_followed_up_customers'] ?? 0;
    }

    // Status follow-up (Past 7 days)
    public function getTotalStatusFollowUpsPast7Days()
    {
        $query = $this->db->query("
            (SELECT 
                COUNT(id) AS total_follow_ups
            FROM 
                status_follow_up
            WHERE 
                follow_up_date >= CURDATE() - INTERVAL 7 DAY)
        ");

        $result = $query->getRowArray();
        return $result['total_follow_ups'] ?? 0;
    }

    // Status follow-up (Past 1 hour)
    public function getTotalStatusFollowUpsPastHour()
    {
        $query = $this->db->query("
            (SELECT 
                COUNT(id) AS total_follow_ups
            FROM 
                status_follow_up
            WHERE 
                created_at >= NOW() - INTERVAL 1 HOUR)
        ");

        $result = $query->getRowArray();
        return $result['total_follow_ups'] ?? 0;
    }

    // Status follow-up (Past 24 hours)
    public function getTotalStatusFollowUpsPast24Hours()
    {
        $query = $this->db->query("
            (SELECT 
                COUNT(id) AS total_follow_ups
            FROM 
                status_follow_up
            WHERE 
                created_at >= NOW() - INTERVAL 24 HOUR)
        ");

        $result = $query->getRowArray();
        return $result['total_follow_ups'] ?? 0;
    }

    // STATUS FOLLOW-UP IN PAST 24 HOURS
    public function getStatusFollowUpsGroupedByHour()
    {
        $query = $this->db->query("
            (SELECT 
                HOUR(created_at) AS followup_hour,
                COUNT(id) AS total_follow_ups
            FROM 
                status_follow_up
            WHERE 
                created_at >= NOW() - INTERVAL 24 HOUR
            GROUP BY 
                HOUR(created_at)
            ORDER BY 
                followup_hour ASC)
        ");

        return $query->getResultArray();
    }

    // Customer follow-up overview (Past 30 days)
    public function getFollowUpsBreakdownByStatus(
        $startDate,
        $entityType = 'client',
    ) {
        $query = $this->db->query(
            "
            SELECT 
                status,
                COUNT(id) AS total_follow_ups
            FROM 
                status_follow_up
            WHERE 
                follow_up_date >= ? AND entity_type = ?
            GROUP BY 
                status
            ORDER BY 
                FIELD(status, 'pending', 'in_progress', 'on_hold', 'completed', 'failed')

        ",
            [$startDate, $entityType],
        );

        return $query->getResultArray();
    }

    // Follow-up aging report
    public function getFollowUpsByOverdueIntervals(
        $startDate,
        $entityType = 'client',
    ) {
        $query = $this->db->query(
            "
            SELECT
                CASE 
                    WHEN DATEDIFF(NOW(), follow_up_date) BETWEEN 1 AND 7 THEN '0-7 days'
                    WHEN DATEDIFF(NOW(), follow_up_date) BETWEEN 8 AND 14 THEN '8-14 days'
                    WHEN DATEDIFF(NOW(), follow_up_date) BETWEEN 15 AND 30 THEN '15-30 days'
                    WHEN DATEDIFF(NOW(), follow_up_date) > 30 THEN '30+ Days'
                    ELSE 'Not Overdue'
                END AS overdue_interval,
                COUNT(id) AS total_follow_ups
            FROM 
                $this->table
            WHERE 
                status = 'in_progress'
                AND follow_up_date < NOW()
                AND follow_up_date >= ?
                AND entity_type = ?
            GROUP BY 
                overdue_interval
            ORDER BY 
                CASE 
                    WHEN overdue_interval = '0-7 days' THEN 1
                    WHEN overdue_interval = '8-14 days' THEN 2
                    WHEN overdue_interval = '15-30 days' THEN 3
                    WHEN overdue_interval = '30+ days' THEN 4
                    ELSE 5
                END
        ",
            [$startDate, $entityType],
        );

        return $query->getResultArray();
    }

    // Monthly follow-up summary
    // Number of follow-ups created, completed, and overdue each week.
    // Comparison to the previous month.
    public function getWeeklyFollowUpMetrics($monthOffset = 0)
    {
        $query = $this->db->query(
            "
            SELECT 
                WEEK(follow_up_date, 1) AS week_number,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_count,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
                SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) AS failed_count
            FROM $this->table
            WHERE 
                MONTH(follow_up_date) = MONTH(CURRENT_DATE() - INTERVAL ? MONTH) 
                AND YEAR(follow_up_date) = YEAR(CURRENT_DATE() - INTERVAL ? MONTH)
            GROUP BY week_number
            ORDER BY week_number
        ",
            [$monthOffset, $monthOffset],
        );

        return $query->getResultArray();
    }

    public function getTeamPerformance($startDate, $endDate)
    {
        $query = $this->db->query(
            "
            SELECT 
                u.id AS user_id,
                CONCAT_WS(' ', u.first_name, u.last_name) AS team_member,
                COUNT(f.id) AS total_followups,
                SUM(CASE WHEN f.status = 'completed' THEN 1 ELSE 0 END) AS completed_followups,
                SUM(CASE WHEN f.status = 'in_progress' THEN 1 ELSE 0 END) AS inprogress_followups,
                SUM(CASE WHEN f.status = 'failed' THEN 1 ELSE 0 END) AS failed_followups,
                ROUND(
                    (SUM(CASE WHEN f.status = 'completed' THEN 1 ELSE 0 END) / COUNT(f.id)) * 100, 
                    2
                ) AS completion_rate
            FROM 
                users u
            LEFT JOIN 
                $this->table f ON u.id = f.user_id
            WHERE 
                f.follow_up_date BETWEEN ? AND ?
            GROUP BY 
                u.id, u.first_name
            ORDER BY 
                completion_rate DESC
        ",
            [$startDate, $endDate],
        );

        return $query->getResultArray();
    }

    // Customer Engagement Report
    // Purpose: Highlight customer engagement trends over time.
    public function getCustomerEngagement($startDate, $endDate)
    {
        $query = $this->db->query(
            "
            SELECT 
                f.entity_id,
                c.title AS customer_name,
                COUNT(f.id) AS total_followups,
                SUM(CASE WHEN f.status = 'completed' THEN 1 ELSE 0 END) AS completed_followups,
                SUM(CASE WHEN f.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_followups,
                ROUND(
                    (SUM(CASE WHEN f.status = 'completed' THEN 1 ELSE 0 END) / COUNT(f.id)) * 100, 
                    2
                ) AS engagement_rate
            FROM 
                $this->table f
            JOIN 
                clients c ON f.entity_id = c.id
            WHERE 
                f.entity_type = 'client' AND
                f.follow_up_date BETWEEN ? AND ?
            GROUP BY 
                f.entity_id, c.title
            ORDER BY 
                engagement_rate DESC
        ",
            [$startDate, $endDate],
        );

        return $query->getResultArray();
    }

    // To group status follow-ups made in the past 24 hours by sales agents
    public function getStatusFollowUpsGroupedBySalesAgentPast24Hours(
        $entityType = 'client',
    ) {
        $query = $this->db->query("
            (SELECT 
                u.first_name AS sales_agent,
                COUNT(sf.id) AS total_follow_ups
            FROM 
                status_follow_up sf
            JOIN 
                users u ON sf.user_id = u.id
            WHERE 
                sf.created_at >= NOW() - INTERVAL 24 HOUR AND
                sf.entity_type = '$entityType'
            GROUP BY 
                u.first_name
            ORDER BY 
                total_follow_ups DESC)
        ");

        return $query->getResultArray();
    }

    // Follow-ups by sales agents
    public function getStatusFollowUpsGroupedBySalesAgent($startDate, $endDate)
    {
        $query = $this->db->query(
            "
            SELECT 
                u.id AS user_id,
                CONCAT_WS(' ', u.first_name, u.last_name) AS team_member,
                COUNT(f.id) AS total_followups
                
            FROM 
                users u
            LEFT JOIN 
                $this->table f ON u.id = f.user_id
            WHERE 
                f.follow_up_date BETWEEN ? AND ?
            GROUP BY 
                u.id, u.first_name
            ORDER BY 
                team_member ASC
        ",
            [$startDate, $endDate],
        );

        return $query->getResultArray();
    }

    /**
     * Retrieves status follow-ups from the past three months and formats the data for Google Charts.
     *
     * This method queries the `status_follow_up` table to count follow-up records
     * grouped by date and status. It formats the data into a JSON structure suitable for
     * rendering a Google Charts visualization.
     *
     * @return string JSON-encoded data structure for Google Charts.
     */
    public function getStatusFollowUpsForLastThreeMonthsGoogleChart()
    {
        $startDate = date('Y-m-d H:i:s', strtotime('-89 days'));

        $query = $this->db->query(" 
        SELECT  
        UNIX_TIMESTAMP(CONCAT_WS(' ', DATE(follow_up_date))) AS aDate,
        DATE(follow_up_date) AS aDate2,
        COUNT(id) AS aCount,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS inprogress,
        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN id > 0 THEN 1 ELSE 0 END) AS general
        FROM status_follow_up
        WHERE DATE(follow_up_date) >= '$startDate' AND DATE(follow_up_date) < NOW() 
        GROUP BY UNIX_TIMESTAMP(CONCAT_WS(' ', DATE(follow_up_date))), DATE(follow_up_date)
        ORDER BY DATE(follow_up_date) ASC
    ");

        $activities = $query->getResultArray();

        $rows = [];
        $table = [];
        $table['cols'] = [
            [
                'label' => 'Days',
                'type' => 'datetime',
            ],
            [
                'label' => 'in-progress',
                'type' => 'number',
            ],
            [
                'label' => 'completed',
                'type' => 'number',
            ],
        ];

        foreach ($activities as $row) {
            $cDate = $row['aDate'];
            $cDate2 = $row['aDate2'];
            $general = $row['aCount'];
            $inProgress = $row['inprogress'];
            $completed = $row['completed'];

            $sub_array = [];
            $datetime = explode('.', $cDate);
            $sub_array[] = [
                'v' => 'Date(' . $datetime[0] . '000)',
            ];
            $sub_array[] = [
                'v' => $inProgress,
            ];
            $sub_array[] = [
                'v' => $completed,
            ];
            $rows[] = [
                'c' => $sub_array,
            ];
        }

        $table['rows'] = $rows;
        $chartdetails = json_encode($table);

        return $chartdetails;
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

    public function getStatusFollowUpVsSalesAgentStackedColumnChart(
        int $limit = 10,
    ) {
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
