<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIncludeInToBenefits extends Migration
{
    public function up()
    {
        $this->forge->addColumn('benefits', [
            'include_in' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'description',
                'comment' => 'Stores where the benefit should be included (e.g., payroll_sheet, income_tax)',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('benefits', 'include_in');
    }
}
