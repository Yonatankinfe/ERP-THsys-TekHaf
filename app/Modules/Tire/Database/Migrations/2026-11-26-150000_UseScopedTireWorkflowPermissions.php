<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Replaces legacy unscoped tire workflow permissions in saved Shield settings. */
final class UseScopedTireWorkflowPermissions extends Migration
{
    private const ALIASES = [
        'final_tire_approval' => 'tire.final.approve',
        'final_rejection' => 'tire.final.reject',
        'tire_execution_execute' => 'tire.execution.execute',
        'inspection_requests_approve' => 'tire.inspection.submit_for_approval',
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $this->remap($class, 'permissions');
        $this->remap($class, 'matrix');
    }

    public function down(): void
    {
        // Keep canonical permission names and grants after rollback.
    }

    private function remap(string $class, string $key): void
    {
        $builder = $this->db->table('settings')->where('class', $class)->where('key', $key);
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) return;

        $stored = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($stored)) return;

        if ($key === 'permissions') {
            foreach (self::ALIASES as $legacy => $canonical) {
                if (! array_key_exists($legacy, $stored)) continue;
                if (! array_key_exists($canonical, $stored)) $stored[$canonical] = $stored[$legacy];
                unset($stored[$legacy]);
            }
        } else {
            foreach ($stored as $group => $permissions) {
                if (! is_array($permissions)) continue;
                $normalized = [];
                foreach ($permissions as $permission) {
                    if (is_string($permission)) $permission = self::ALIASES[$permission] ?? $permission;
                    if (! in_array($permission, $normalized, true)) $normalized[] = $permission;
                }
                $stored[$group] = $normalized;
            }
        }

        $this->db->table('settings')->where('id', $setting->id)->update([
            'value' => serialize($stored),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
