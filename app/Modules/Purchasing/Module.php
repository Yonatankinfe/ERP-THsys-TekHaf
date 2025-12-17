<?php

namespace App\Modules\Purchasing;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Purchasing\Models\PurchaseRequisitionModel;

class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu
        $sidebar = service('menus');

        // Store Requisitions
        $storeRequisitions    = new MenuItem([
            'title'           => lang('Purchasing.storeRequisitionsTitle'),
            'namedRoute'      => 'storerequisitions-list',
            'fontAwesomeIcon' => 'fas fa-box',
            'permission'      => 'storerequisitions.list',
        ]);        
        $sidebar->menu('sidebar')->collection('content')->addItem($storeRequisitions);        

        // Purchase Requisitions
        $purchaseRequisitions    = new MenuItem([
            'title'           => lang('Purchasing.purchaseRequisitionsTitle'),
            'namedRoute'      => 'purchaserequisitions-list',
            'fontAwesomeIcon' => 'fas fa-credit-card',
            'permission'      => 'purchaserequisitions.list',
        ]);        
        $sidebar->menu('sidebar')->collection('content')->addItem($purchaseRequisitions);


        // Purchase Orders
        $purchaseOrders    = new MenuItem([
            'title'           => lang('Purchasing.purchaseOrdersTitle'),
            'namedRoute'      => 'purchaseorders-list',
            'fontAwesomeIcon' => 'fas fa-credit-card',
            'permission'      => 'purchaseorders.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($purchaseOrders);   


        // Goods Receiving Vouchers
        $goodsReceivingVoucher    = new MenuItem([
            'title'           => lang('Purchasing.goodsReceivingVouchersTitle'),
            'namedRoute'      => 'grv-list',
            'fontAwesomeIcon' => 'fas fa-truck-arrow-right',
            'permission'      => 'goodsreceivingvouchers.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($goodsReceivingVoucher);   

        
        // Store Issue Vouchers
        $storeIssueVouchers    = new MenuItem([
            'title'           => lang('Purchasing.storeIssueVouchersTitle'),
            'namedRoute'      => 'store-issue-vouchers-list',
            'fontAwesomeIcon' => 'fas fa-dolly-flatbed',
            'permission'      => 'storeissuevouchers.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($storeIssueVouchers);          


        // Suppliers
        $suppliers    = new MenuItem([
            'title'           => lang('Purchasing.suppliersTitle'),
            'namedRoute'      => 'suppliers-list',
            'fontAwesomeIcon' => 'fas fa-industry',
            'permission'      => 'suppliers.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($suppliers);                        
             


    }
}
