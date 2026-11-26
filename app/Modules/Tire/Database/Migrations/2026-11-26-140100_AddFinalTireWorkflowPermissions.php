<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds the exact final tire workflow permissions and additive group grants. */
final class AddFinalTireWorkflowPermissions extends Migration
{
    private const PERMISSIONS = [
        'final_tire_approval' => 'Can make the final approval decision for an inspected tire request',
        'final_rejection' => 'Can reject an inspected tire request at final review',
        'tire_execution_execute' => 'Can execute an approved tire change and record its disposition',
        'inspection_requests_approve' => 'Can verify a tire inspection and forward it to the final authority',
    ];

    private const GROUPS = [
        'transport_head' => [
            'title' => 'Transport Head',
            'description' => 'Makes the final tire approval and rejection decision after the Garage Head forwards the inspection.',
        ],
    ];

    private const GRANTS = [
        'superadmin' => ['final_tire_approval', 'final_rejection', 'tire_execution_execute', 'inspection_requests_approve'],
        'transport_operation_manager' => ['final_tire_approval', 'final_rejection'],
        'transport_head' => ['final_tire_approval', 'final_rejection'],
        'garage_head' => ['inspection_requests_approve'],
        'mechanic' => ['tire_execution_execute'],
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $this->addSettingValues($class, 'permissions', self::PERMISSIONS);
        $this->addSettingValues($class, 'groups', self::GROUPS);
        $this->addGrants($class);
    }

    public function down(): void
    {
        // Keep grants and workflow evidence on rollback; permissions are additive.
    }

    private function addSettingValues(string $class, string $key, array $values): void
    {
        $setting = $this->setting($class, $key);
        if ($setting === null || ! is_string($setting->value)) return;
        $stored = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($stored)) return;

        $changed = false;
        foreach ($values as $name => $value) {
            if (! array_key_exists($name, $stored)) {
                $stored[$name] = $value;
                $changed = true;
            }
        }
        if ($changed) $this->save($setting->id, $stored);
    }

    private function addGrants(string $class): void
    {
        $setting = $this->setting($class, 'matrix');
        if ($setting === null || ! is_string($setting->value)) return;
        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $changed = false;
        foreach (self::GRANTS as $group => $permissions) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) $matrix[$group] = [];
            foreach ($permissions as $permission) {
                if (! in_array($permission, $matrix[$group], true)) {
                    $matrix[$group][] = $permission;
                    $changed = true;
                }
            }
        }
        if ($changed) $this->save($setting->id, $matrix);
    }

    private function setting(string $class, string $key): ?object
    {
        $builder = $this->db->table('settings')->where('class', $class)->where('key', $key);
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        return $builder->get()->getRow();
    }

    private function save(int|string $id, array $value): void
    {
        $this->db->table('settings')->where('id', $id)->update([
            'value' => serialize($value),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
