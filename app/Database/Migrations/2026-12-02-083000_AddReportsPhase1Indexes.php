<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReportsPhase1Indexes extends Migration
{
    /**
     * @var array<int, array{table: string, name: string, columns: string}>
     */
    private array $indexes = [
        [
            'table'   => 'financial_documents',
            'name'    => 'idx_fd_attention_expiring',
            'columns' => 'approval_status, valid_until, type, deleted_at',
        ],
        [
            'table'   => 'financial_document_items',
            'name'    => 'idx_fdi_doc_item',
            'columns' => 'financial_document_id, item_id',
        ],
        [
            'table'   => 'items',
            'name'    => 'idx_items_health_filter',
            'columns' => 'type, deleted_at, is_in_active, minimum_stock, current_quantity',
        ],
        [
            'table'   => 'inventory_transactions',
            'name'    => 'idx_inv_tx_slow_moving',
            'columns' => 'transaction_type, item_id, transaction_date',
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
