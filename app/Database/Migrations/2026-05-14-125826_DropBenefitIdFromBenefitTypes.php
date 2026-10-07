<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropBenefitIdFromBenefitTypes extends Migration
{
    public function up()
    {
        // Check if the column exists before trying to drop it
        if ($this->db->fieldExists('benefit_id', 'benefit_types')) {
            // First drop the foreign key
            $this->forge->dropForeignKey('benefit_types', 'fk_benefit_types_benefits');

            // Then drop the column
            $this->forge->dropColumn('benefit_types', 'benefit_id');
        }
    }

    public function down()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('benefit_id', 'benefit_types')) {
            $this->forge->addColumn('benefit_types', [
                'benefit_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
            ]);

            $this->forge->addForeignKey('benefit_id', 'benefits', 'id', 'CASCADE', 'CASCADE', 'fk_benefit_types_benefits');
            $this->forge->processIndexes('benefit_types');
        }
    }
}