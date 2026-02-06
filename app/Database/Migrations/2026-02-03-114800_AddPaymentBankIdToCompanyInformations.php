<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentBankIdToCompanyInformations extends Migration
{
    public function up()
    {
        $fields = [
            'payment_bank_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'house_number',
            ],
        ];

        $this->forge->addColumn('company_informations', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('company_informations', 'payment_bank_id');
    }
}
