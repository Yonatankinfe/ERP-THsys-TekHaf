<?php

declare(strict_types=1);

namespace App\Modules\Hr\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds user attribution fields expected by the leave balance model and service. */
final class AddAuditUsersToLeaveBalances extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('leave_balances')) {
            return;
        }

        $fields = [];
        foreach (['created_by', 'updated_by'] as $field) {
            if (! $this->db->fieldExists($field, 'leave_balances')) {
                $fields[$field] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ];
            }
        }

        if ($fields !== []) {
            $this->forge->addColumn('leave_balances', $fields);
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('leave_balances')) {
            return;
        }

        foreach (['updated_by', 'created_by'] as $field) {
            if ($this->db->fieldExists($field, 'leave_balances')) {
                $this->forge->dropColumn('leave_balances', $field);
            }
        }
    }
}
