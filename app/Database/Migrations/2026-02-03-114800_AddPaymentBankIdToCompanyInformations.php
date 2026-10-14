<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaymentBankIdToCompanyInformations extends Migration
{
    public function up()
    {
        // Check if the column exists before adding it
        if (! $this->db->fieldExists('payment_bank_id', 'company_informations')) {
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
    }

    public function down()
    {
        // Check if the column exists before removing it
        if ($this->db->fieldExists('payment_bank_id', 'company_informations')) {
            $this->forge->dropColumn('company_informations', 'payment_bank_id');
        }
    }
}