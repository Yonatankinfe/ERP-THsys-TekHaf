<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSortOrderToBenefits extends Migration
{
    public function up()
    {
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

    public function down()
    {
        $this->forge->dropColumn('benefits', 'sort_order');
    }
}
