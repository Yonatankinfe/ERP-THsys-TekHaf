<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBenefitGroupItemsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'benefit_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'benefit_type_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('benefit_id', 'benefits', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('benefit_type_id', 'benefit_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('benefit_group_items');

        // Transfer existing relationships
        $db = \Config\Database::connect();
        $benefitTypes = $db->table('benefit_types')->select('id, benefit_id')->get()->getResult();
        
        foreach ($benefitTypes as $bt) {
            if ($bt->benefit_id > 0) {
                $db->table('benefit_group_items')->insert([
                    'benefit_id'      => $bt->benefit_id,
                    'benefit_type_id' => $bt->id,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('benefit_group_items');
    }
}
