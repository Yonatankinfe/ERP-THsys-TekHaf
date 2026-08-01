<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */


    public static function goodsReceivingService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('goodsReceivingService');
        }
        
        return new \App\Modules\Purchasing\Services\GoodsReceivingService(
            model('App\Modules\Purchasing\Models\GoodsReceivingModel'),
            model('App\Modules\Purchasing\Models\GoodsReceivingItemModel'),
            model('App\Modules\Purchasing\Models\PurchaseOrderModel'),
            model('App\Modules\Purchasing\Models\PurchaseOrderItemModel'),
            model('App\Modules\Items\Models\ItemModel'),
            model('App\Modules\Items\Models\ItemLedgerModel'),
            model('App\Modules\Inventory\Models\WarehouseLocationModel'),
            model('App\Modules\Purchasing\Models\SupplierModel'),
            model('Bonfire\Users\Models\UserModel')
        );
    }

    public static function goodsReceivingPermissionService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('goodsReceivingPermissionService');
        }
        
        return new \App\Modules\Purchasing\Services\GoodsReceivingPermissionService(
            model('Bonfire\Users\Models\UserModel')
        );
    }
    
    public static function itemService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('itemService');
        }
        
        return new \App\Modules\Items\Services\ItemService(
            model('App\Modules\Items\Models\ItemModel'),
            model('App\Modules\Items\Models\ItemCategoryModel'),
            model('App\Modules\Items\Models\ItemSpecificationModel'),
            model('App\Modules\Items\Models\SpecificationGroupModel'),
            model('App\Modules\Items\Models\SpecificationParameterModel')
        );
    }

    public static function itemPermissionService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('itemPermissionService');
        }
        
        return new \App\Modules\Items\Services\ItemPermissionService(
            model('Bonfire\Users\Models\UserModel')
        );
    }    
    
}
