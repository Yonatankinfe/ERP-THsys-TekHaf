<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWoredaToCompanyInformation extends Migration
{
public function up()
{
    $this->forge->addColumn('company_informations', [
        'woreda' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
            'null'       => true,
            'after'      => 'address',
        ],
        'subcity' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
            'null'       => true,
            'after'      => 'woreda', 
        ],
    ]);
}

public function down()
{
    $this->forge->dropColumn('company_informations', ['woreda', 'subcity']);
}
}
