<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReportsFilterIndexes extends Migration
{
    /**
     * @var array<int, array{table: string, name: string, columns: string}>
     */
    private array $indexes = [
        [
            'table'   => 'financial_documents',
            'name'    => 'idx_fd_reports_filter',
            'columns' => 'approval_status, type, issue_date, user_id, deleted_at',
        ],
        [
            'table'   => 'clients',
            'name'    => 'idx_clients_reports_filter',
            'columns' => 'created_at, user_id, region_id, deleted_at',
        ],
        [
            'table'   => 'client_item_interests',
            'name'    => 'idx_cii_reports_filter',
            'columns' => 'created_at, user_id, item_id, deleted_at',
        ],
        [
            'table'   => 'status_follow_up',
            'name'    => 'idx_sfu_reports_filter',
            'columns' => 'follow_up_date, user_id, deleted_at',
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $idx) {
            if (!$this->indexExists($idx['table'], $idx['name'])) {
                $this->db->query(
                    "CREATE INDEX `{$idx['name']}` ON `{$idx['table']}` ({$idx['columns']})"
                );
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $idx) {
            if ($this->indexExists($idx['table'], $idx['name'])) {
                $this->db->query(
                    "DROP INDEX `{$idx['name']}` ON `{$idx['table']}`"
                );
            }
        }
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $rows = $this->db->query(
            'SHOW INDEX FROM `' . $table . '` WHERE Key_name = ?',
            [$indexName]
        )->getResultArray();

        return $rows !== [];
    }
}
