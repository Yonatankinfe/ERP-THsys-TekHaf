<?php

declare(strict_types=1);

namespace App\Modules\Reports\Models;

use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\ValueObjects\ReportFilter;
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
     * Returns active users belonging to the Sales Engineer group.
     *
     * @return array<int, array{id: int, full_name: string}>
     */
    public function getSalesEngineers(): array
    {
        $rows = $this->db->table('users')
            ->select("users.id, TRIM(CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.last_name, ''))) AS full_name, users.username")
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id')
            ->where('auth_groups_users.group', ReportConstants::GROUP_SALES_ENGINEER)
            ->where('users.deleted_at IS NULL')
            ->where('users.active', 1)
            ->orderBy('users.first_name', 'ASC')
            ->orderBy('users.last_name', 'ASC')
            ->get()
            ->getResultArray();

        $result = [];
        foreach ($rows as $row) {
            $name     = trim((string) ($row['full_name'] ?? ''));
            $result[] = [
                'id'        => (int) $row['id'],
                'full_name' => $name !== '' ? $name : (string) ($row['username'] ?? ('User #' . $row['id'])),
            ];
        }

        return $result;
    }

    /**
     * Get client data grouped by region within the active filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getClientsByRegion(?ReportFilter $filter = null): array
    {
        $filter ??= ReportFilter::default();

        $builder = $this->db->table('clients')
            ->select('regions.short_title AS region_name, COUNT(clients.id) AS client_count')
            ->join('regions', 'regions.id = clients.region_id')
            ->where('clients.deleted_at IS NULL')
            ->where('clients.created_at >=', $filter->dateFrom . ' 00:00:00')
            ->where('clients.created_at <', $filter->exclusiveEndDate() . ' 00:00:00');

        if ($filter->userIds !== []) {
            $builder->whereIn('clients.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('regions.id')
            ->orderBy('client_count', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get detailed client data with region info.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getDetailedClientsByRegion(?ReportFilter $filter = null): array
    {
        $filter ??= ReportFilter::default();

        $builder = $this->db->table('clients')
            ->select('clients.id, clients.title AS client_name, clients.primary_email, regions.title AS region_name, clients.created_at')
            ->join('regions', 'regions.id = clients.region_id')
            ->where('clients.deleted_at IS NULL')
            ->where('clients.created_at >=', $filter->dateFrom . ' 00:00:00')
            ->where('clients.created_at <', $filter->exclusiveEndDate() . ' 00:00:00');

        if ($filter->userIds !== []) {
            $builder->whereIn('clients.user_id', $filter->userIds);
        }

        return $builder
            ->orderBy('regions.title', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get clients data grouped by sales agent within the active filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getClientsBySalesAgent(?ReportFilter $filter = null): array
    {
        $filter ??= ReportFilter::default();

        $builder = $this->db->table('clients')
            ->select("CONCAT(users.first_name, ' ', users.last_name) AS agent_full_name, users.first_name AS agent_first_name, users.last_name AS agent_last_name, COUNT(clients.id) AS client_count")
            ->join('users', 'users.id = clients.user_id')
            ->where('clients.deleted_at IS NULL')
            ->where('clients.created_at >=', $filter->dateFrom . ' 00:00:00')
            ->where('clients.created_at <', $filter->exclusiveEndDate() . ' 00:00:00');

        if ($filter->userIds !== []) {
            $builder->whereIn('clients.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('users.id')
            ->orderBy('client_count', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get Top Items by Interest Count within the active filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTopItemsByInterest(
        string $categoryType = 'tractors',
        int $limit = 10,
        ?ReportFilter $filter = null,
    ): array {
        $filter ??= ReportFilter::default();

        $builder = $this->db->table('client_item_interests')
            ->select('items.id AS item_id, items.title AS item_name, SUM(client_item_interests.quantity) AS count_interest')
            ->join('items', 'items.id = client_item_interests.item_id')
            ->where('items.category_type', $categoryType)
            ->where('client_item_interests.deleted_at IS NULL')
            ->where('client_item_interests.created_at >=', $filter->dateFrom . ' 00:00:00')
            ->where('client_item_interests.created_at <', $filter->exclusiveEndDate() . ' 00:00:00');

        if ($filter->userIds !== []) {
            $builder->whereIn('client_item_interests.user_id', $filter->userIds);
        }

        return $builder
            ->groupBy('items.id, items.title')
            ->having('SUM(client_item_interests.quantity) >=', 1)
            ->orderBy('count_interest', 'DESC')
            ->orderBy('items.title', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Customer status follow-up grouped dynamically by year, month, and sales agent.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getStatusFollowUpVsSalesAgentStackedColumnChart(
        int $limit = 10,
        ?ReportFilter $filter = null,
    ): array {
        $filter ??= ReportFilter::default();

        $builder = $this->db->table('status_follow_up')
            ->select("YEAR(status_follow_up.follow_up_date) AS status_year, MONTH(status_follow_up.follow_up_date) AS status_month, status_follow_up.user_id, TRIM(CONCAT(COALESCE(users.first_name, ''), ' ', COALESCE(users.last_name, ''))) AS agent_name, COUNT(status_follow_up.id) AS count_status")
            ->join('users', 'users.id = status_follow_up.user_id', 'left')
            ->where('status_follow_up.deleted_at IS NULL')
            ->where('status_follow_up.follow_up_date IS NOT NULL')
            ->where('status_follow_up.follow_up_date >=', $filter->dateFrom)
            ->where('status_follow_up.follow_up_date <', $filter->exclusiveEndDate());

        if ($filter->userIds !== []) {
            $builder->whereIn('status_follow_up.user_id', $filter->userIds);
        }

        $rawRows = $builder
            ->groupBy('status_year, status_month, status_follow_up.user_id')
            ->orderBy('status_year', 'ASC')
            ->orderBy('status_month', 'ASC')
            ->get()
            ->getResultArray();

        if ($rawRows === []) {
            return [];
        }

        // Compute total follow-ups per agent to keep top N columns + 'others'
        $agentTotals = [];
        $agentLabels = [];
        foreach ($rawRows as $row) {
            $uid   = (int) ($row['user_id'] ?? 0);
            $cnt   = (int) ($row['count_status'] ?? 0);
            $label = trim((string) ($row['agent_name'] ?? ''));
            if ($label === '') {
                $label = 'User ' . $uid;
            }
            $agentTotals[$uid] = ($agentTotals[$uid] ?? 0) + $cnt;
            $agentLabels[$uid] = $label;
        }

        arsort($agentTotals);
        $topAgentIds = array_slice(array_keys($agentTotals), 0, max(1, $limit), true);
        $topSet      = array_flip($topAgentIds);

        // Pivot into month buckets matching ReportManager.renderStackedColumnChart()
        $buckets = [];
        foreach ($rawRows as $row) {
            $y   = (int) $row['status_year'];
            $m   = (int) $row['status_month'];
            $key = sprintf('%04d-%02d', $y, $m);

            if (!isset($buckets[$key])) {
                $buckets[$key] = [
                    'status_year'  => $y,
                    'status_month' => $m,
                    'count_status' => 0,
                ];
                foreach ($topAgentIds as $aid) {
                    $buckets[$key][$agentLabels[$aid]] = 0;
                }
                if (count($agentTotals) > count($topAgentIds)) {
                    $buckets[$key]['others'] = 0;
                }
            }

            $uid = (int) ($row['user_id'] ?? 0);
            $cnt = (int) ($row['count_status'] ?? 0);
            $buckets[$key]['count_status'] += $cnt;

            if (isset($topSet[$uid])) {
                $buckets[$key][$agentLabels[$uid]] += $cnt;
            } elseif (isset($buckets[$key]['others'])) {
                $buckets[$key]['others'] += $cnt;
            }
        }

        return array_values($buckets);
    }
}
