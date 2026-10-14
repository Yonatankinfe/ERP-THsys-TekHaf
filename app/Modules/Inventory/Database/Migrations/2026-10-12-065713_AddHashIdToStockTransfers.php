<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHashIdToStockTransfers extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('stock_transfers')) {
            return;
        }

        if (! $this->db->fieldExists('hash_id', 'stock_transfers')) {
            $fields = [
                'hash_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ];

            $this->forge->addColumn('stock_transfers', $fields);

            $db = \Config\Database::connect();
            $builder = $db->table('stock_transfers');
            $rows = $builder->select('id')->where('hash_id', null)->get()->getResultArray();

            foreach ($rows as $row) {
                $hash = bin2hex(random_bytes(16));
                $db->table('stock_transfers')
                   ->where('id', (int) $row['id'])
                   ->update(['hash_id' => $hash]);
            }

            $this->forge->modifyColumn('stock_transfers', [
                'hash_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'null'       => false,
                ],
            ]);

            try {
                $db->query('CREATE UNIQUE INDEX stock_transfers_hash_id_uq ON stock_transfers(hash_id)');
            } catch (\Throwable $e) {
            }
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('stock_transfers')) {
            return;
        }

        $db = \Config\Database::connect();

        try {
            $db->query('DROP INDEX stock_transfers_hash_id_uq ON stock_transfers');
        } catch (\Throwable $e) {
        }

        if ($this->db->fieldExists('hash_id', 'stock_transfers')) {
            $this->forge->dropColumn('stock_transfers', 'hash_id');
        }
    }
}