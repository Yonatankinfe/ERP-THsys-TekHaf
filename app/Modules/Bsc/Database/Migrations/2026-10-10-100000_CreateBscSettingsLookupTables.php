<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Creates the six BSC lookup / settings tables that the Models reference:
 *   bsc_formulas, bsc_perspectives, bsc_units, bsc_thresholds,
 *   bsc_objectives (FK → bsc_perspectives), bsc_kpis (FK → bsc_objectives).
 *
 * Tables are created in dependency order so that foreign-key constraints
 * can be applied in a single migration run.
 */
final class CreateBscSettingsLookupTables extends Migration
{
    public function up(): void
    {
        // ─── 1. bsc_formulas ────────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'expression'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'TEXT', 'null' => true],
            'sort_order'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('sort_order');
        $this->forge->createTable('bsc_formulas', true);

        // ─── 2. bsc_perspectives ────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'description' => ['type' => 'TEXT', 'null' => true],
            'weight'      => ['type' => 'DECIMAL', 'constraint' => '8,3', 'default' => 0.000],
            'sort_order'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'color'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'icon'        => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey('sort_order');
        $this->forge->addKey('is_active');
        $this->forge->createTable('bsc_perspectives', true);

        // ─── 3. bsc_units ───────────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'symbol'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'description' => ['type' => 'TEXT', 'null' => true],
            'sort_order'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'is_active'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('sort_order');
        $this->forge->createTable('bsc_units', true);

        // ─── 4. bsc_thresholds ──────────────────────────────────────
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'operator'    => ['type' => 'VARCHAR', 'constraint' => 10],
            'min_value'   => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'max_value'   => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'color'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'label'       => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'sort_order'  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('sort_order');
        $this->forge->createTable('bsc_thresholds', true);

        // ─── 5. bsc_objectives (depends on bsc_perspectives) ────────
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'perspective_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'weight'         => ['type' => 'DECIMAL', 'constraint' => '8,3', 'default' => 0.000],
            'sort_order'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('perspective_id');
        $this->forge->addKey('sort_order');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('perspective_id', 'bsc_perspectives', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bsc_objectives', true);

        // ─── 6. bsc_kpis (depends on bsc_objectives) ────────────────
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'objective_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'code'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'unit'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'polarity'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'higher_is_better'],
            'frequency'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'quarterly'],
            'weight'       => ['type' => 'DECIMAL', 'constraint' => '8,3', 'default' => 0.000],
            'sort_order'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('objective_id');
        $this->forge->addKey('sort_order');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('objective_id', 'bsc_objectives', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bsc_kpis', true);
    }

    public function down(): void
    {
        // Drop in reverse dependency order
        $this->forge->dropTable('bsc_kpis', true);
        $this->forge->dropTable('bsc_objectives', true);
        $this->forge->dropTable('bsc_thresholds', true);
        $this->forge->dropTable('bsc_units', true);
        $this->forge->dropTable('bsc_perspectives', true);
        $this->forge->dropTable('bsc_formulas', true);
    }
}
