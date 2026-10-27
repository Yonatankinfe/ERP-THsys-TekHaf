<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Creates the configurable Tire Management System policy parameter table. */
final class CreateTirePolicyParameters extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'parameter_code' => ['type' => 'VARCHAR', 'constraint' => 80],
            'parameter_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'value_number'   => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'value_text'     => ['type' => 'TEXT', 'null' => true],
            'effective_date' => ['type' => 'DATE'],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('parameter_code');
        $this->forge->addKey('effective_date');
        $this->forge->addKey('is_active');
        $this->forge->createTable('tire_policy_parameters', true);

        // Policy history is append-only so later edits cannot rewrite values
        // that were in force for an earlier effective date.
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'source_parameter_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'parameter_code'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'parameter_name'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'value_number'        => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'value_text'          => ['type' => 'TEXT', 'null' => true],
            'effective_date'      => ['type' => 'DATE'],
            'description'         => ['type' => 'TEXT', 'null' => true],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'changed_by'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'changed_at'          => ['type' => 'DATETIME'],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['source_parameter_id', 'effective_date']);
        $this->forge->addKey(['parameter_code', 'effective_date']);
        $this->forge->addForeignKey('source_parameter_id', 'tire_policy_parameters', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('tire_policy_parameter_history', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_policy_parameter_history', true);
        $this->forge->dropTable('tire_policy_parameters', true);
    }
}
