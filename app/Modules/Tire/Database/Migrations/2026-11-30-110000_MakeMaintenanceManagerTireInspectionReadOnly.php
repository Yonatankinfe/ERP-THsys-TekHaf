<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Keeps Maintenance Manager inspection access read-only. */
final class MakeMaintenanceManagerTireInspectionReadOnly extends Migration
{
    private const GROUP = 'maintenance_manager';

    private const READ_GRANTS = [
        'tire.inspection.view_inspected',
    ];

    private const WRITE_GRANTS = [
        'tire.inspection.create',
        'tire.inspection.edit',
        'tire.inspection.submit',
        'tire.inspection.submit_for_approval',
        'tire.inspection.reject',
        'inspection_requests.create',
        'inspection_requests.submit',
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $builder = $this->db->table('settings')->where('class', $class)->where('key', 'matrix');
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) return;

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $grants = $matrix[self::GROUP] ?? [];
        if (! is_array($grants)) return;

        $updatedGrants = array_values(array_diff($grants, self::WRITE_GRANTS));
        foreach (self::READ_GRANTS as $permission) {
            if (! in_array($permission, $updatedGrants, true)) $updatedGrants[] = $permission;
        }

        if ($updatedGrants === $grants) return;
        $matrix[self::GROUP] = $updatedGrants;
        $this->db->table('settings')->where('id', $setting->id)->update([
            'value' => serialize($matrix),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down(): void
    {
        // Do not restore write permissions automatically when rolling back.
    }
}
