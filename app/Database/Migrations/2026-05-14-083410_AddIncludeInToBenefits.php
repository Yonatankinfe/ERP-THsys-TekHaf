<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIncludeInToBenefits extends Migration
{
    public function up()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('include_in', 'benefits')) {
            $this->forge->addColumn('benefits', [
                'include_in' => [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'after'   => 'description',
                    'comment' => 'Stores where the benefit should be included (e.g., payroll_sheet, income_tax)',
                ],
            ]);
        }
    }

    public function down()
    {
        // Check if the column exists before trying to drop it
        if ($this->db->fieldExists('include_in', 'benefits')) {
            $this->forge->dropColumn('benefits', 'include_in');
        }
    }
}