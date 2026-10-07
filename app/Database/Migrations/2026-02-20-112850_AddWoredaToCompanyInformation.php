<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWoredaToCompanyInformation extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('woreda', 'company_informations')) {
            $fields = [
                'woreda' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
                    'after'      => 'city',
                ],
            ];

            $this->forge->addColumn('company_informations', $fields);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('woreda', 'company_informations')) {
            $this->forge->dropColumn('company_informations', 'woreda');
        }
    }
}