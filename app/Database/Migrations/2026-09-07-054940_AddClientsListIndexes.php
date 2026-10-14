<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClientsListIndexes extends Migration
{
    /**
     * Indexes to manage on the clients table: index name => column.
     *
     * @var array<string, string>
     */
    private $indexes = [
        'idx_clients_user_id'    => 'user_id',
        'idx_clients_region_id'  => 'region_id',
        'idx_clients_created_at' => 'created_at',
        'idx_clients_title'      => 'title',
    ];

    public function up()
    {
        // Check if the table already exists before trying to modify it
        if (! $this->db->tableExists('clients')) {
            return;
        }

        foreach ($this->indexes as $index => $column) {
            // Check if the index already exists before trying to add it
            if (! $this->indexExists($index)) {
                $this->db->query("ALTER TABLE `clients` ADD INDEX `{$index}` (`{$column}`)");
            }
        }
    }

    public function down()
    {
        // Check if the table exists before trying to modify it
        if (! $this->db->tableExists('clients')) {
            return;
        }

        foreach ($this->indexes as $index => $column) {
            // Check if the index exists before trying to drop it
            if ($this->indexExists($index)) {
                $this->db->query("ALTER TABLE `clients` DROP INDEX `{$index}`");
            }
        }
    }

    /**
     * Check whether an index exists on the clients table.
     * CodeIgniter has no built-in indexExists() helper.
     */
    private function indexExists(string $indexName): bool
    {
        $row = $this->db->query(
            'SELECT INDEX_NAME
             FROM INFORMATION_SCHEMA.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND INDEX_NAME = ?',
            ['clients', $indexName]
        )->getRowArray();

        return $row !== null;
    }
}
