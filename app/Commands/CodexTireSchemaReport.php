<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Temporary read-only schema and prerequisite report for the tire workflow task. */
final class CodexTireSchemaReport extends BaseCommand
{
    protected $group = 'Codex';
    protected $name = 'codex:tire-schema-report';
    protected $description = 'Reports live tire schema and workflow prerequisites without reading application data.';

    public function run(array $params)
    {
        $db = db_connect();
        if (in_array('constraints-only', $params, true)) {
            foreach (['tire_inspections', 'tire_inspection_photos', 'audit_logs'] as $table) {
                if (! $db->tableExists($table)) { CLI::write("TABLE {$table}: MISSING", 'red'); continue; }
                $create = $db->query('SHOW CREATE TABLE `' . $table . '`')->getRowArray();
                $createSql = (string) ($create['Create Table'] ?? array_values($create)[1] ?? '');
                preg_match('/ENGINE=([^ ]+)/i', $createSql, $engine);
                CLI::write(sprintf('TABLE %s ENGINE=%s', $table, $engine[1] ?? '?'), 'yellow');
                foreach ($db->query('SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME, CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL ORDER BY CONSTRAINT_NAME, ORDINAL_POSITION', [$table])->getResult() as $fk) {
                    CLI::write(sprintf('  FK %s: %s -> %s.%s', $fk->CONSTRAINT_NAME, $fk->COLUMN_NAME, $fk->REFERENCED_TABLE_NAME, $fk->REFERENCED_COLUMN_NAME));
                }
                foreach (['submitted_at', 'rejected_by', 'rejected_at', 'decision_note', 'rework_note', 'requires_transport_head'] as $column) {
                    if ($table === 'tire_inspections') CLI::write(sprintf('  column %s=%s', $column, $db->fieldExists($column, $table) ? 'present' : 'missing'));
                }
            }
            return EXIT_SUCCESS;
        }

        if (in_array('permissions-only', $params, true)) {
            $authConfig = config('AuthGroups');
            $groups = ['superadmin', 'garage_head', 'tire_inspector', 'inspector', 'mechanic', 'transport_operation_officer', 'transport_operation_manager', 'employee_user'];
            CLI::write('CONFIG GROUPS', 'yellow');
            foreach ($groups as $group) CLI::write(sprintf('  %s=%s', $group, isset($authConfig->groups[$group]) ? 'yes' : 'no'));
            CLI::write('CONFIG PERMISSIONS', 'yellow');
            foreach (['inspection_requests.view', 'inspection_requests.approve', 'inspection_requests.reject', 'inspection_requests.create', 'inspection_requests.submit', 'tire.inspection.view'] as $permission) CLI::write(sprintf('  %s=%s', $permission, isset($authConfig->permissions[$permission]) ? 'yes' : 'no'));
            if ($db->tableExists('auth_groups')) {
                CLI::write('LIVE GROUPS', 'yellow');
                foreach ($db->table('auth_groups')->select('name, title')->whereIn('name', $groups)->orderBy('name')->get()->getResult() as $group) {
                    $members = $db->table('auth_groups_users')->where('group', $group->name)->countAllResults();
                    CLI::write(sprintf('  %s | %s | members=%d', $group->name, $group->title, $members));
                }
            }
            if ($db->tableExists('auth_groups_users')) {
                CLI::write('LIVE GROUP MEMBERSHIP COUNTS', 'yellow');
                foreach ($db->query('SELECT `group`, COUNT(*) AS members FROM auth_groups_users GROUP BY `group` ORDER BY `group`')->getResult() as $group) {
                    CLI::write(sprintf('  %s | members=%d', $group->group, $group->members));
                }
            }
            if ($db->tableExists('settings')) {
                CLI::write('SETTINGS KEY INVENTORY', 'yellow');
                foreach ($db->query('SELECT `class`, `key`, COUNT(*) AS rows_found FROM settings GROUP BY `class`, `key` HAVING `class` LIKE "%AuthGroups%" OR `key` IN ("permissions", "matrix") ORDER BY `class`, `key`')->getResult() as $row) {
                    CLI::write(sprintf('  %s | %s | rows=%d', $row->class, $row->key, $row->rows_found));
                }
            }
            $settingsClass = get_class($authConfig);
            foreach (['permissions', 'matrix'] as $key) {
                $builder = $db->table('settings')->where('class', $settingsClass)->where('key', $key);
                if ($db->fieldExists('context', 'settings')) $builder->where('context', null);
                $setting = $builder->get()->getRow();
                $value = $setting === null ? null : @unserialize((string) $setting->value, ['allowed_classes' => false]);
                if (! is_array($value)) continue;
                if ($key === 'permissions') {
                    CLI::write('SAVED PERMISSIONS', 'yellow');
                    foreach (['inspection_requests.view', 'inspection_requests.approve', 'inspection_requests.reject', 'inspection_requests.create', 'inspection_requests.submit', 'tire.inspection.view'] as $permission) CLI::write(sprintf('  %s=%s', $permission, array_key_exists($permission, $value) ? 'yes' : 'no'));
                } else {
                    CLI::write('SAVED INSPECTION GRANTS', 'yellow');
                    foreach ($groups as $group) {
                        $grants = array_values(array_filter((array) ($value[$group] ?? []), static fn ($permission): bool => str_contains(strtolower((string) $permission), 'inspection')));
                        CLI::write(sprintf('  %s=%s', $group, $grants === [] ? '-' : implode(',', $grants)));
                    }
                }
            }
            return EXIT_SUCCESS;
        }

        $tables = [
            'tire_requests', 'tires', 'tire_specifications', 'tire_assignments', 'tire_activity_logs',
            'tire_policy_parameters', 'employees', 'users', 'vehicles', 'tire_inspections',
            'tire_positions', 'tire_brand_categories', 'maintenance_activities', 'maintenance_requests',
            'work_orders', 'inventory_number_tracker', 'tire_policy_parameter_history', 'departments',
            'vehicle_assignments',
        ];
        if ($params !== []) $tables = array_values(array_intersect($tables, $params));

        foreach ($tables as $table) {
            if (! $db->tableExists($table)) {
                CLI::write("TABLE {$table}: MISSING", 'red');
                continue;
            }

            $create = $db->query('SHOW CREATE TABLE `' . $table . '`')->getRowArray();
            $createSql = (string) ($create['Create Table'] ?? array_values($create)[1] ?? '');
            preg_match('/ENGINE=([^ ]+)/i', $createSql, $engine);
            preg_match('/COLLATE=([^ ]+)/i', $createSql, $collation);
            CLI::write(sprintf("TABLE %s ENGINE=%s COLLATION=%s", $table, $engine[1] ?? '?', $collation[1] ?? '?'), 'yellow');
            foreach ($db->query('SHOW COLUMNS FROM `' . $table . '`')->getResultArray() as $column) {
                CLI::write(sprintf(
                    "  %s | %s | NULL=%s | KEY=%s | DEFAULT=%s | EXTRA=%s",
                    $column['Field'], $column['Type'], $column['Null'], $column['Key'] ?: '-',
                    $column['Default'] === null ? 'NULL' : (string) $column['Default'], $column['Extra'] ?: '-'
                ));
            }
        }

        CLI::write('POLICY VALUES', 'yellow');
        if ($db->tableExists('tire_policy_parameters')) {
            $codes = [
                'standard_tire_pressure', 'low_pressure_warning_percent', 'low_pressure_value',
                'minimum_truck_tread_depth', 'minimum_trailer_tread_depth', 'premium_brand_truck_limit',
                'premium_brand_total_life', 'china_brand_truck_limit', 'china_brand_total_life', 'long_storage_days',
            ];
            foreach ($db->table('tire_policy_parameters')->whereIn('parameter_code', $codes)->orderBy('parameter_code')->get()->getResult() as $row) {
                CLI::write(sprintf('  %s | %s | %s %s | active=%s | deleted=%s', $row->parameter_code, $row->value_number ?? $row->value_text ?? 'NULL', $row->unit_name ?? '', $row->unit_symbol ?? '', $row->is_active, $row->deleted_at === null ? 'no' : 'yes'));
            }
        }

        CLI::write('POLICY CORRECTION HISTORY', 'yellow');
        if ($db->tableExists('tire_policy_parameter_history')) {
            foreach ($db->table('tire_policy_parameter_history')->whereIn('parameter_code', ['premium_brand_total_life', 'china_brand_truck_limit'])->orderBy('changed_at', 'ASC')->get()->getResult() as $row) {
                CLI::write(sprintf('  %s | %s %s | %s | %s', $row->parameter_code, $row->value_number ?? 'NULL', $row->unit_name ?? '', $row->unit_symbol ?? '', $row->changed_at));
            }
        }

        CLI::write('POSITION COUNTS', 'yellow');
        if ($db->tableExists('tire_positions')) {
            foreach ($db->query("SELECT asset_type, COUNT(*) AS total, SUM(is_active = 1 AND deleted_at IS NULL) AS active FROM tire_positions GROUP BY asset_type ORDER BY asset_type")->getResult() as $row) {
                CLI::write(sprintf('  %s | total=%d | active=%d', $row->asset_type, $row->total, $row->active));
            }
            $position = $db->table('tire_positions')->where('asset_type', 'truck')->where('position_code', '1-1L')->get(1)->getRow();
            CLI::write('  truck 1-1L | ' . ($position === null ? 'MISSING' : 'deleted=' . ($position->deleted_at === null ? 'no' : 'yes') . ' | active=' . $position->is_active));
        }

        CLI::write('BRAND CATEGORIES', 'yellow');
        if ($db->tableExists('tire_brand_categories')) {
            foreach ($db->table('tire_brand_categories')->whereIn('category_name', ['Premium', 'China'])->get()->getResult() as $row) {
                CLI::write(sprintf('  %s | basis=%s | truck_limit=%s | total_life=%s', $row->category_name, $row->policy_basis ?? 'NULL', $row->truck_limit_km ?? 'NULL', $row->total_life_km ?? 'NULL'));
            }
        }

        CLI::write('CONFIGURED GROUPS AND INSPECTION PERMISSIONS', 'yellow');
        $authConfig = config('AuthGroups');
        foreach (['superadmin', 'garage_head', 'transport_operation_manager', 'tire_inspector', 'inspector', 'employee_user'] as $group) {
            CLI::write(sprintf('  config group %s=%s', $group, isset($authConfig->groups[$group]) ? 'yes' : 'no'));
        }
        foreach (['inspection_requests.view', 'inspection_requests.approve', 'inspection_requests.reject', 'inspection_requests.create', 'inspection_requests.submit', 'tire.inspection.view', 'tire.inspection.approve'] as $permission) {
            CLI::write(sprintf('  permission %s=%s', $permission, isset($authConfig->permissions[$permission]) ? 'yes' : 'no'));
        }

        $settingsClass = get_class($authConfig);
        foreach (['permissions', 'matrix'] as $key) {
            $builder = $db->table('settings')->where('class', $settingsClass)->where('key', $key);
            if ($db->fieldExists('context', 'settings')) $builder->where('context', null);
            $setting = $builder->get()->getRow();
            $value = $setting === null ? null : @unserialize((string) $setting->value, ['allowed_classes' => false]);
            if (! is_array($value)) continue;
            if ($key === 'permissions') {
                foreach (['inspection_requests.view', 'inspection_requests.approve', 'inspection_requests.reject', 'inspection_requests.create', 'inspection_requests.submit', 'tire.inspection.view'] as $permission) {
                    CLI::write(sprintf('  saved permission %s=%s', $permission, array_key_exists($permission, $value) ? 'yes' : 'no'));
                }
            } else {
                foreach (['superadmin', 'garage_head', 'transport_operation_manager', 'tire_inspector', 'inspector', 'employee_user'] as $group) {
                    $grants = array_values(array_filter((array) ($value[$group] ?? []), static fn ($permission): bool => str_contains(strtolower((string) $permission), 'inspection')));
                    CLI::write(sprintf('  saved group grants %s=%s', $group, $grants === [] ? '-' : implode(',', $grants)));
                }
            }
        }
    }
}
