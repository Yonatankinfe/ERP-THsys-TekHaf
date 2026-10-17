<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Constants;

/**
 * Class InventoryPermissions
 *
 * Defines flat Bonfire 2 permission keys for the Inventory module
 * following the TEKHAF project's single-word domain naming convention:
 * - `warehouses.{action}`
 * - `stocktransfers.{action}`
 *
 * Used for role assignment, menu visibility, and controller authorization.
 */
final class InventoryPermissions
{
    // ──────────────────────────────────────────────
    //  Warehouses
    // ──────────────────────────────────────────────
    public const WAREHOUSES_LIST       = 'warehouses.list';
    public const WAREHOUSES_ALL_ACCESS = 'warehouses.all_access';
    public const WAREHOUSES_VIEW       = 'warehouses.view';
    public const WAREHOUSES_CREATE     = 'warehouses.create';
    public const WAREHOUSES_EDIT       = 'warehouses.edit';
    public const WAREHOUSES_DELETE     = 'warehouses.delete';
    public const WAREHOUSES_SETTINGS   = 'warehouses.settings';

    // ──────────────────────────────────────────────
    //  Stock Transfers
    // ──────────────────────────────────────────────
    public const STOCK_TRANSFERS_LIST       = 'stocktransfers.list';
    public const STOCK_TRANSFERS_ALL_ACCESS = 'stocktransfers.all_access';
    public const STOCK_TRANSFERS_VIEW       = 'stocktransfers.view';
    public const STOCK_TRANSFERS_CREATE     = 'stocktransfers.create';
    public const STOCK_TRANSFERS_EDIT       = 'stocktransfers.edit';
    public const STOCK_TRANSFERS_APPROVE    = 'stocktransfers.approve';
    public const STOCK_TRANSFERS_DISPATCH   = 'stocktransfers.dispatch';
    public const STOCK_TRANSFERS_RECEIVE    = 'stocktransfers.receive';
    public const STOCK_TRANSFERS_DELETE     = 'stocktransfers.delete';
    public const STOCK_TRANSFERS_DELETE_ALL = 'stocktransfers.delete_all';
    public const STOCK_TRANSFERS_REJECT     = 'stocktransfers.reject';
    public const STOCK_TRANSFERS_SETTINGS   = 'stocktransfers.settings';

    /**
     * Return all warehouse permission keys with human-readable descriptions.
     *
     * @return array<string, string>
     */
    public static function warehousePermissions(): array
    {
        return [
            self::WAREHOUSES_LIST       => 'Can view list of warehouses',
            self::WAREHOUSES_ALL_ACCESS => 'Can view all warehouses across the entire system (Super View)',
            self::WAREHOUSES_VIEW       => 'Can view warehouse details',
            self::WAREHOUSES_CREATE     => 'Can create new warehouses',
            self::WAREHOUSES_EDIT       => 'Can edit existing warehouses',
            self::WAREHOUSES_DELETE     => 'Can delete existing warehouses',
            self::WAREHOUSES_SETTINGS   => 'Can manage warehouse settings in admin area',
        ];
    }

    /**
     * Return all stock transfer permission keys with human-readable descriptions.
     *
     * @return array<string, string>
     */
    public static function stockTransferPermissions(): array
    {
        return [
            self::STOCK_TRANSFERS_LIST       => 'Can view list of stock transfers',
            self::STOCK_TRANSFERS_ALL_ACCESS => 'Can view all stock transfers across the entire system (Super View)',
            self::STOCK_TRANSFERS_VIEW       => 'Can view stock transfer details',
            self::STOCK_TRANSFERS_CREATE     => 'Can create new stock transfer requisitions',
            self::STOCK_TRANSFERS_EDIT       => 'Can edit existing stock transfers',
            self::STOCK_TRANSFERS_APPROVE    => 'Can approve or reject stock transfers',
            self::STOCK_TRANSFERS_DISPATCH   => 'Can execute stock transfer dispatches',
            self::STOCK_TRANSFERS_RECEIVE    => 'Can execute stock transfer receiving',
            self::STOCK_TRANSFERS_DELETE     => 'Can delete stock transfers',
            self::STOCK_TRANSFERS_DELETE_ALL     => 'Can bypass ownership check and delete all stock transfers',
            self::STOCK_TRANSFERS_REJECT     => 'Can reject requested stock transfers',
            self::STOCK_TRANSFERS_SETTINGS   => 'Can manage stock transfer settings',
        ];
    }

    /**
     * Return all Inventory module permissions combined.
     *
     * @return array<string, string>
     */
    public static function allPermissions(): array
    {
        return array_merge(
            self::warehousePermissions(),
            self::stockTransferPermissions(),
        );
    }
}
