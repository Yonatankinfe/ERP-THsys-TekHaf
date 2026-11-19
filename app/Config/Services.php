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

    // ===================================================================
    // BSC Module Services
    // ===================================================================

    public static function perspectiveService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('perspectiveService');
        }

        return new \App\Modules\Bsc\Services\PerspectiveService(
            model('App\Modules\Bsc\Models\BscPerspectivesModel'),
            model('App\Modules\Bsc\Models\BscObjectivesModel'),
            model('App\Modules\Bsc\Models\BscKpisModel')
        );
    }

    public static function objectiveService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('objectiveService');
        }

        return new \App\Modules\Bsc\Services\ObjectiveService(
            model('App\Modules\Bsc\Models\BscObjectivesModel'),
            model('App\Modules\Bsc\Models\BscPerspectivesModel')
        );
    }

    public static function kpiService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('kpiService');
        }

        return new \App\Modules\Bsc\Services\KpiService(
            model('App\Modules\Bsc\Models\BscKpisModel'),
            model('App\Modules\Bsc\Models\BscObjectivesModel')
        );
    }

    public static function thresholdService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('thresholdService');
        }

        return new \App\Modules\Bsc\Services\ThresholdService(
            model('App\Modules\Bsc\Models\BscThresholdsModel')
        );
    }

    public static function periodService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('periodService');
        }

        return new \App\Modules\Bsc\Services\PeriodService(
            model('App\Modules\Bsc\Models\BscPeriodsModel')
        );
    }

    public static function unitService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('unitService');
        }

        return new \App\Modules\Bsc\Services\UnitService(
            model('App\Modules\Bsc\Models\BscUnitsModel')
        );
    }

    public static function formulaService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('formulaService');
        }

        return new \App\Modules\Bsc\Services\FormulaService(
            model('App\Modules\Bsc\Models\BscFormulasModel')
        );
    }

    public static function scorecardService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('scorecardService');
        }

        return new \App\Modules\Bsc\Services\ScorecardService(
            service('perspectiveService'),
            service('thresholdService'),
            service('periodService'),
            service('unitService')
        );
    }

    /**
     * The department head's own KPI cascade.
     *
     * Unlike the other BSC services this one builds its own models, because
     * the tables it owns (bsc_department_kpis / bsc_department_kpi_targets)
     * are private to the cascade and no Settings service reads them.
     */
    public static function departmentKpiService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('departmentKpiService');
        }

        return new \App\Modules\Bsc\Services\DepartmentKpiService();
    }

    public static function employeeKpiService(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('employeeKpiService');
        }

        return new \App\Modules\Bsc\Services\EmployeeKpiService();
    }

    // ===================================================================
    // Quote Module Services
    // ===================================================================

    public static function quoteService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('quoteService');
        }
        
        return new \App\Modules\FinancialDocuments\Services\QuoteService(
            model('App\Modules\FinancialDocuments\Models\FinancialDocumentModel'),
            model('App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel'),
            model('App\Modules\Clients\Models\ClientModel'),
            model('Bonfire\Users\Models\UserModel'),
            model('App\Modules\Hr\Models\EmployeesModel'),
            model('App\Modules\Items\Models\ItemModel'),
            model('App\Modules\TaxRates\Models\TaxRatesModel')
        );
    }

    public static function quotePermissionService($getShared = true)
    {

        if ($getShared) {
            return static::getSharedInstance('quotePermissionService');
        }

        return new \App\Modules\FinancialDocuments\Services\QuotePermissionService(
            model('Bonfire\Users\Models\UserModel')
        );

    }

    // ===================================================================
    // Stock Transfers Module Services
    // ===================================================================
    public static function stockTransferService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance("stockTransferService");
        }

        return new \App\Modules\Inventory\Services\StockTransferService(
            model(
                "App\Modules\Inventory\Models\StockTransferModel"
            ),
            model(
                "App\Modules\Inventory\Models\StockTransferItemModel"
            ),
            model("App\Modules\Inventory\Models\WarehouseModel")
        );
    }


    public static function stockTransferPermissionService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('stockTransferPermissionService');
        }

        return new \App\Modules\Inventory\Services\StockTransferPermissionService(
            model('Bonfire\Users\Models\UserModel')
        );
    } 


    // ===================================================================
    // Client Module Permissions adn Services
    // ===================================================================
    public static function clientPermissions(bool $getShared = true): \App\Modules\Clients\Services\ClientPermissionService
    {
        if ($getShared) return static::getSharedInstance('clientPermissions');
        return new \App\Modules\Clients\Services\ClientPermissionService();
    }

    public static function clientService(bool $getShared = true): \App\Modules\Clients\Services\ClientService
    {
        if ($getShared) return static::getSharedInstance('clientService');
        
        return new \App\Modules\Clients\Services\ClientService(
            new \App\Modules\Clients\Models\ClientModel(),
            new \App\Modules\Clients\Models\ClientInterestModel(),
            new \Bonfire\Users\Models\UserModel(),
            new \App\Modules\Regions\Models\RegionsModel(),
            new \App\Modules\StatusTracker\Models\StatusTrackerModel(),
            new \App\Modules\FinancialDocuments\Models\FinancialDocumentModel(),
            static::clientPermissions(false)
        );
    }       

    public static function tirePolicyService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tirePolicyService');
        }

        return new \App\Modules\Tire\Services\TirePolicyService(
            model('App\Modules\Tire\Models\TirePolicyParametersModel'),
            service('unitService')
        );
    }

    public static function tirePositionService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tirePositionService');
        }

        return new \App\Modules\Tire\Services\TirePositionService(
            model('App\Modules\Tire\Models\TirePositionsModel')
        );
    }

    public static function tireServiceLocationService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireServiceLocationService');
        }

        return new \App\Modules\Tire\Services\TireServiceLocationService(
            model('App\Modules\Tire\Models\TireServiceLocationsModel')
        );
    }

    public static function tireBrandCategoryService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireBrandCategoryService');
        }

        return new \App\Modules\Tire\Services\TireBrandCategoryService(
            model('App\Modules\Tire\Models\TireBrandCategoriesModel'),
            service('tirePolicyService')
        );
    }

    public static function tireBrandService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireBrandService');
        }

        return new \App\Modules\Tire\Services\TireBrandService(
            model('App\Modules\Tire\Models\TireBrandsModel'),
            service('tireBrandCategoryService')
        );
    }

    public static function tireSpecificationService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireSpecificationService');
        }

        return new \App\Modules\Tire\Services\TireSpecificationService(
            model('App\Modules\Tire\Models\TireSpecificationsModel'),
            service('tireBrandService'),
            service('tirePolicyService')
        );
    }

    public static function tireMasterService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireMasterService');
        }

        return new \App\Modules\Tire\Services\TireMasterService(
            model('App\Modules\Tire\Models\TiresModel'),
            model('App\Modules\Tire\Models\TireStatusHistoryModel'),
            service('tireSpecificationService'),
            service('tireAssignmentService')
        );
    }

    public static function tireAssignmentService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireAssignmentService');
        }

        return new \App\Modules\Tire\Services\TireAssignmentService();
    }

    public static function tireDailyCheckService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('tireDailyCheckService');
        }

        return new \App\Modules\Tire\Services\TireDailyCheckService();
    }
}
