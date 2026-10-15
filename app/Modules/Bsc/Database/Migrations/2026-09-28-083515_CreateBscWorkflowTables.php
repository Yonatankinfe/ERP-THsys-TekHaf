<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Doc Phases 3–8 workflow tables (governance, execution, reaction, rewards,
 * close). Import batches/rows are deferred to the next phase per the doc.
 */
final class CreateBscWorkflowTables extends Migration
{
    public function up(): void
    {
        // -- bsc_approvals (Phase 3 — sign-off log) --
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'entity_type'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'entity_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'state'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'submitted'],
            'submitted_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'reviewer_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'decision_comment' => ['type' => 'TEXT', 'null' => true],
            'decided_at'       => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addKey('state');
        $this->forge->createTable('bsc_approvals', true);

        // -- bsc_kpi_tasks (Phase 4/5 — execution tree: month → week → day → sub) --
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'parent_task_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'kpi_link_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'period_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'level'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'month'],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'planned_value'      => ['type' => 'DECIMAL', 'constraint' => '15,4', 'default' => 0],
            'actual_pct'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'achieved_value'     => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'not_started'],
            'owner_id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'source_minutes_doc' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('parent_task_id');
        $this->forge->addKey('kpi_link_id');
        $this->forge->addKey('period_id');
        $this->forge->createTable('bsc_kpi_tasks', true);

        // -- bsc_scores (Phase 5 — grades for every level) --
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'entity_type'   => ['type' => 'VARCHAR', 'constraint' => 30],
            'entity_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'score'         => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'ach_pct'       => ['type' => 'DECIMAL', 'constraint' => '7,2'],
            'contribution'  => ['type' => 'DECIMAL', 'constraint' => '8,3', 'null' => true],
            'rank_position' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
            'impact_score'  => ['type' => 'DECIMAL', 'constraint' => '7,2', 'null' => true],
            'is_final'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addKey(['version_id', 'period_id']);
        $this->forge->createTable('bsc_scores', true);

        // -- bsc_data_quality_logs (Phase 5.4) --
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'check_name'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'entity_type' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'entity_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'message'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'severity'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'warning'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bsc_data_quality_logs', true);

        // -- bsc_comments (Phase 6 — mandatory "why" on red KPIs) --
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'entity_type'     => ['type' => 'VARCHAR', 'constraint' => 50],
            'entity_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'commentary_text' => ['type' => 'TEXT'],
            'attachment'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->createTable('bsc_comments', true);

        // -- bsc_corrective_actions (Phase 6 — the fix plan) --
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'entity_type'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'entity_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'description'        => ['type' => 'TEXT'],
            'owner_id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'deadline'           => ['type' => 'DATE', 'null' => true],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'open'],
            'followup_frequency' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'created_by'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addKey('owner_id');
        $this->forge->addKey('status');
        $this->forge->createTable('bsc_corrective_actions', true);

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'corrective_action_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'status_note'        => ['type' => 'VARCHAR', 'constraint' => 500],
            'pct_complete'       => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'created_by'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('corrective_action_id');
        $this->forge->addForeignKey('corrective_action_id', 'bsc_corrective_actions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_corrective_action_updates', true);

        // -- bsc_notifications (Phase 6.4) --
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'rule_type'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'body'       => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'read_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'is_read']);
        $this->forge->createTable('bsc_notifications', true);

        // -- bsc_initiatives (Phase 7 — bonus activities) --
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'performer_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'department_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'kpi_link_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'objective_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'planned_outcome' => ['type' => 'VARCHAR', 'constraint' => 500],
            'actual_outcome'  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'proposed'],
            'verified_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'verified_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('performer_id');
        $this->forge->addKey('department_id');
        $this->forge->addKey('status');
        $this->forge->createTable('bsc_initiatives', true);

        // -- bsc_incentives (Phase 7 — bonus rules) --
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'basis'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'kpi_score'],
            'applies_to'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'employee'],
            'min_score'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'max_score'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'reward_type'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'reward_value' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('basis');
        $this->forge->createTable('bsc_incentives', true);

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'incentive_id'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'source'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'bsc_score_id'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'initiative_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'employee_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'department_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'granted_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'granted_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('incentive_id');
        $this->forge->addForeignKey('incentive_id', 'bsc_incentives', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('bsc_incentive_awards', true);

        // -- bsc_appraisal_links (Phase 8 — HR bridge) --
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'bsc_score_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'employee_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'appraisal_grade' => ['type' => 'VARCHAR', 'constraint' => 5],
            'decision_type'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'acknowledged_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('bsc_score_id');
        $this->forge->createTable('bsc_appraisal_links', true);

        // -- bsc_report_logs (Phase 8.1 — report evidence registry) --
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'report_type'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'period_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'file_path'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_type'    => ['type' => 'VARCHAR', 'constraint' => 10],
            'generated_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['report_type', 'period_id']);
        $this->forge->createTable('bsc_report_logs', true);

        // -- bsc_fiscal_closures (Phase 8.3 — year-end lock) --
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'scope_year'          => ['type' => 'SMALLINT', 'constraint' => 4, 'unsigned' => true],
            'final_company_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'closure_note'        => ['type' => 'TEXT', 'null' => true],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'approved_by'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'approved_at'         => ['type' => 'DATETIME', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('scope_year');
        $this->forge->createTable('bsc_fiscal_closures', true);

        // -- audit_logs (Phase 8.4 — append-only, whole module) --
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'entity_type' => ['type' => 'VARCHAR', 'constraint' => 50],
            'entity_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'old_values'  => ['type' => 'TEXT', 'null' => true],
            'new_values'  => ['type' => 'TEXT', 'null' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity_type', 'entity_id']);
        $this->forge->addKey('user_id');
        $this->forge->createTable('audit_logs', true);
    }

    public function down(): void
    {
        foreach ([
            'audit_logs', 'bsc_fiscal_closures', 'bsc_report_logs', 'bsc_appraisal_links',
            'bsc_incentive_awards', 'bsc_incentives', 'bsc_initiatives', 'bsc_notifications',
            'bsc_corrective_action_updates', 'bsc_corrective_actions', 'bsc_comments',
            'bsc_data_quality_logs', 'bsc_scores', 'bsc_kpi_tasks', 'bsc_approvals',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}