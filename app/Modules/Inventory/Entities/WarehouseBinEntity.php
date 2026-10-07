<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Class WarehouseBinEntity
 *
 * Domain Entity representing a storage bin/shelf location within a Warehouse.
 *
 * @property int|null    $id
 * @property int         $warehouse_id
 * @property string      $code
 * @property string|null $description
 * @property bool|int    $is_active
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 */
class WarehouseBinEntity extends Entity
{
    /**
     * Map field types for auto-casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id'           => 'integer',
        'warehouse_id' => 'integer',
        'is_active'    => 'boolean',
    ];

    /**
     * Date fields to convert to Time instances.
     *
     * @var list<string>
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Determine if bin is active.
     */
    public function isActive(): bool
    {
        return (bool) ($this->attributes['is_active'] ?? false);
    }

    /**
     * Render THSys standard status badge for bin active state.
     */
    public function getStatusBadge(): string
    {
        if ($this->isActive()) {
            return '<span class="badge bg-success">Active</span>';
        }

        return '<span class="badge bg-secondary">Inactive</span>';
    }

    /**
     * Mutator for bin code.
     */
    public function setCode(string $code): self
    {
        $this->attributes['code'] = strtoupper(trim($code));

        return $this;
    }
}
