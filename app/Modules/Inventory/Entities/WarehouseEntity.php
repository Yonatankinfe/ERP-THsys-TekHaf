<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Class WarehouseEntity
 *
 * Domain Entity representing a physical or logical Warehouse in THSys ERP.
 *
 * @property int|null    $id
 * @property string      $code
 * @property string      $name
 * @property string|null $location_address
 * @property bool|int    $is_active
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 */
class WarehouseEntity extends Entity
{
    /**
     * Map field types for auto-casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id'        => 'integer',
        'is_active' => 'boolean',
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
     * Determine if warehouse is active.
     */
    public function isActive(): bool
    {
        return (bool) ($this->attributes['is_active'] ?? false);
    }

    /**
     * Render THSys standard status badge for warehouse active state.
     */
    public function getStatusBadge(): string
    {
        if ($this->isActive()) {
            return '<span class="badge bg-success">Active</span>';
        }

        return '<span class="badge bg-secondary">Inactive</span>';
    }

    /**
     * Mutator for warehouse code (ensures uppercase format).
     */
    public function setCode(string $code): self
    {
        $this->attributes['code'] = strtoupper(trim($code));

        return $this;
    }

    /**
     * Mutator for warehouse name (trimmed string).
     */
    public function setName(string $name): self
    {
        $this->attributes['name'] = trim($name);

        return $this;
    }
}
