<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds an editable description to tire brands and carries over existing remarks. */
final class AddDescriptionToTireBrands extends Migration
{
    private const TABLE = 'tire_brands';

    public function up(): void
    {
        if (! $this->db->fieldExists('description', self::TABLE)) {
            $this->forge->addColumn(self::TABLE, [
                'description' => ['type' => 'TEXT', 'null' => true, 'after' => 'brand_name'],
            ]);
        }

        $this->db->query(
            'UPDATE tire_brands SET description = remarks WHERE description IS NULL AND remarks IS NOT NULL'
        );
    }

    public function down(): void
    {
        if ($this->db->fieldExists('description', self::TABLE)) {
            $this->forge->dropColumn(self::TABLE, 'description');
        }
    }
}
