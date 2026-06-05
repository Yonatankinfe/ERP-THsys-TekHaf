<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHashIdToEmployeeExits extends Migration
{
    public function up()
    {
        $fields = [
            'hash_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => true,
                'after'      => 'id',
            ],
        ];

        $this->forge->addColumn('employee_exits', $fields);

        $db = \Config\Database::connect();

        $builder = $db->table('employee_exits');
        $rows    = $builder->select('id')->where('hash_id', null)->get()->getResultArray();

        foreach ($rows as $row) {
            $hash = bin2hex(random_bytes(16));

            $db->table('employee_exits')
                ->where('id', (int) $row['id'])
                ->update(['hash_id' => $hash]);
        }

        $this->forge->modifyColumn('employee_exits', [
            'hash_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 32,
                'null'       => false,
            ],
        ]);

         try {
            $db->query('CREATE UNIQUE INDEX employee_exits_hash_id_uq ON employee_exits(hash_id)');
        } catch (\Throwable $e) {
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        try {
            $db->query('DROP INDEX employee_exits_hash_id_uq ON employee_exits');
        } catch (\Throwable $e) {
        }

        $this->forge->dropColumn('employee_exits', 'hash_id');
    }
}
