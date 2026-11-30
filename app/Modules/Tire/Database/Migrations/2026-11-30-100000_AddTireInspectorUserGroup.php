<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Registers a focused Tire Inspector role and its inspection workflow grants. */
final class AddTireInspectorUserGroup extends Migration
{
    private const GROUP = 'tire_inspector';

    private const GROUP_DETAILS = [
        'title' => 'Tire Inspector',
        'description' => 'Inspects tire requests, records tire condition and measurements, and submits inspection findings to the Garage Head.',
    ];

    private const GRANTS = [
        'admin.access',
        'me.security',
        'tire.request.inspect',
        'tire.inspection.view',
        'tire.inspection.create',
        'tire.inspection.edit',
        'tire.inspection.submit',
        'inspection_requests.view',
        'inspection_requests.create',
        'inspection_requests.submit',
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $this->addGroupDefinition($class);
        $this->addGroupGrants($class);
    }

    public function down(): void
    {
        // Keep the role and grants so existing Tire Inspector accounts remain usable.
    }

    private function addGroupDefinition(string $class): void
    {
        $setting = $this->setting($class, 'groups');
        if ($setting === null || ! is_string($setting->value)) return;

        $groups = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($groups) || array_key_exists(self::GROUP, $groups)) return;

        $groups[self::GROUP] = self::GROUP_DETAILS;
        $this->save($setting->id, $groups);
    }

    private function addGroupGrants(string $class): void
    {
        $setting = $this->setting($class, 'matrix');
        if ($setting === null || ! is_string($setting->value)) return;

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $grants = $matrix[self::GROUP] ?? [];
        if (! is_array($grants)) return;

        $changed = false;
        foreach (self::GRANTS as $permission) {
            if (! in_array($permission, $grants, true)) {
                $grants[] = $permission;
                $changed = true;
            }
        }

        if (! $changed) return;
        $matrix[self::GROUP] = $grants;
        $this->save($setting->id, $matrix);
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
