<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSortOrderToBenefits extends Migration
{
    public function up()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('sort_order', 'benefits')) {
            $this->forge->addColumn('benefits', [
                'sort_order' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'include_in',
                ],
            ]);
        }
    }

    public function down()
    {
        // Check if the column exists before trying to drop it
        if ($this->db->fieldExists('sort_order', 'benefits')) {
            $this->forge->dropColumn('benefits', 'sort_order');
        }
    }
}