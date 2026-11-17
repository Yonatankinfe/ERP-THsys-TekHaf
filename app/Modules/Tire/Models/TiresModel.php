<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\Tire;
use CodeIgniter\Model;

/** Data access for serialized tires. */
class TiresModel extends Model
{
    protected $table          = 'tires';
    protected $primaryKey     = 'id';
    protected $returnType     = Tire::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id', 'serial_no', 'barcode', 'item_id', 'tire_type_id', 'tire_specification_id', 'tire_brand_id',
        'condition_status', 'lifecycle_status', 'supplier_id', 'warehouse_location_id', 'source_type',
        'source_reference', 'goods_receiving_item_id', 'manufacture_date', 'purchase_date', 'received_date',
        'purchase_cost', 'initial_tread_depth', 'latest_tread_depth', 'latest_pressure_bar', 'latest_measurement_date', 'total_life_km',
        'long_storage_flag', 'storage_days', 'current_assignment_id', 'current_vehicle_id', 'current_position_id',
        'current_installed_date', 'current_installed_odometer', 'installed_date', 'installed_odometer_km', 'remarks', 'is_active', 'created_by', 'updated_by',
    ];

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
