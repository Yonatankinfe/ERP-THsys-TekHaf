<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores the uploaded QR code image path separately from a legacy QR value. */
final class AddQrCodeImageToTires extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('tires') && ! $this->db->fieldExists('qr_code_image', 'tires')) {
            $this->forge->addColumn('tires', [
                'qr_code_image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'qr_code'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('tires') && $this->db->fieldExists('qr_code_image', 'tires')) {
            $this->forge->dropColumn('tires', 'qr_code_image');
        }
    }
}
