<?php

namespace App\Modules\Purchasing\Constants;

// Feature-scoped permission strings (Goods-style: one prefix per area).
class PurchasingPermission
{
    /*
    |--------------------------------------------------------------------------
    | Store Requisitions (SR) Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing store requisitions, including creation,
    | editing, and approval/rejection workflows.
    */
    public const STORE_REQUISITIONS_LIST = "storerequisitions.list";
    public const STORE_REQUISITIONS_ALL_ACCESS = "storerequisitions.all_access";
    public const STORE_REQUISITIONS_VIEW = "storerequisitions.view";
    public const STORE_REQUISITIONS_CREATE = "storerequisitions.create";
    public const STORE_REQUISITIONS_EDIT = "storerequisitions.edit";
    public const STORE_REQUISITIONS_DELETE = "storerequisitions.delete";
    public const STORE_REQUISITIONS_APPROVE = "storerequisitions.approve";
    public const STORE_REQUISITIONS_REJECT = "storerequisitions.reject";
    public const STORE_REQUISITIONS_PRINT = "storerequisitions.print";
    public const STORE_REQUISITIONS_CANCEL = "storerequisitions.cancel";
    public const STORE_REQUISITIONS_GENERATE_STV = "storerequisitions.generate_stv";
    public const STORE_REQUISITIONS_GENERATE_PR = "storerequisitions.generate_pr";
    public const STORE_REQUISITIONS_SETTINGS = "storerequisitions.settings";

    /*
    |--------------------------------------------------------------------------
    | Purchase Requisitions (PR) Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing the purchase requisition, including creation,
    | editing, and approval/rejection workflows.
    */
    public const PURCHASE_REQUISITIONS_LIST = "purchaserequisitions.list";
    public const PURCHASE_REQUISITIONS_ALL_ACCESS = "purchaserequisitions.all_access";
    public const PURCHASE_REQUISITIONS_VIEW = "purchaserequisitions.view";
    public const PURCHASE_REQUISITIONS_CREATE = "purchaserequisitions.create";
    public const PURCHASE_REQUISITIONS_EDIT = "purchaserequisitions.edit";
    public const PURCHASE_REQUISITIONS_DELETE = "purchaserequisitions.delete";
    public const PURCHASE_REQUISITIONS_APPROVE = "purchaserequisitions.approve";
    public const PURCHASE_REQUISITIONS_REJECT = "purchaserequisitions.reject";
    public const PURCHASE_REQUISITIONS_SETTINGS = "purchaserequisitions.settings";

    /*
    |--------------------------------------------------------------------------
    | Purchase Orders (PO) Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing the purchase orders, including creation,
    | editing, and approval/rejection workflows.
    */
    public const PURCHASE_ORDERS_LIST = "purchaseorders.list";
    public const PURCHASE_ORDERS_ALL_ACCESS = "purchaseorders.all_access";
    public const PURCHASE_ORDERS_VIEW = "purchaseorders.view";
    public const PURCHASE_ORDERS_CREATE = "purchaseorders.create";
    public const PURCHASE_ORDERS_EDIT = "purchaseorders.edit";
    public const PURCHASE_ORDERS_DELETE = "purchaseorders.delete";
    public const PURCHASE_ORDERS_APPROVE = "purchaseorders.approve";
    public const PURCHASE_ORDERS_SEND = "purchaseorders.send";
    public const PURCHASE_ORDERS_REJECT = "purchaseorders.reject";
    public const PURCHASE_ORDERS_SETTINGS = "purchaseorders.settings";

    /*
    |--------------------------------------------------------------------------
    | Goods Receiving Vouchers (GRV) Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing the goods receiving vouchers, including creation,
    | editing, and approval/rejection workflows.
    */
    public const GOODS_RECEIVING_LIST = "goodsreceiving.list";
    public const GOODS_RECEIVING_ALL_ACCESS = "goodsreceiving.all_access";
    public const GOODS_RECEIVING_VIEW = "goodsreceiving.view";
    public const GOODS_RECEIVING_VIEW_ALL = "goodsreceiving.view_all";
    public const GOODS_RECEIVING_CREATE = "goodsreceiving.create";
    public const GOODS_RECEIVING_EDIT = "goodsreceiving.edit";
    public const GOODS_RECEIVING_EDIT_ALL = "goodsreceiving.edit_all";
    public const GOODS_RECEIVING_DELETE = "goodsreceiving.delete";
    public const GOODS_RECEIVING_DELETE_ALL = "goodsreceiving.delete_all";
    public const GOODS_RECEIVING_APPROVE = "goodsreceiving.approve";
    public const GOODS_RECEIVING_REJECT = "goodsreceiving.reject";
    public const GOODS_RECEIVING_PRINT = "goodsreceiving.print";
    public const GOODS_RECEIVING_EXPORT = "goodsreceiving.export";
    public const GOODS_RECEIVING_SETTINGS = "goodsreceiving.settings";

    /*
    |--------------------------------------------------------------------------
    | Store Issue Vouchers (SIV) Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing the store issue vouchers, including creation,
    | editing, and approval/rejection/issuance workflows.
    */
    public const STORE_ISSUE_VOUCHERS_LIST = "storeissuevouchers.list";
    public const STORE_ISSUE_VOUCHERS_ALL_ACCESS = "storeissuevouchers.all_access";
    public const STORE_ISSUE_VOUCHERS_VIEW = "storeissuevouchers.view";
    public const STORE_ISSUE_VOUCHERS_CREATE = "storeissuevouchers.create";
    public const STORE_ISSUE_VOUCHERS_EDIT = "storeissuevouchers.edit";
    public const STORE_ISSUE_VOUCHERS_DELETE = "storeissuevouchers.delete";
    public const STORE_ISSUE_VOUCHERS_SUBMIT = "storeissuevouchers.submit";
    public const STORE_ISSUE_VOUCHERS_APPROVE = "storeissuevouchers.approve";
    public const STORE_ISSUE_VOUCHERS_REJECT = "storeissuevouchers.reject";
    public const STORE_ISSUE_VOUCHERS_ISSUE = "storeissuevouchers.issue";
    public const STORE_ISSUE_VOUCHERS_SETTINGS = "storeissuevouchers.settings";

    /*
    |--------------------------------------------------------------------------
    | Suppliers Permissions
    |--------------------------------------------------------------------------
    | These are permissions for managing the suppliers, including creation,
    | editing, and approval/rejection workflows.
    */
    public const SUPPLIERS_LIST = "suppliers.list";
    public const SUPPLIERS_VIEW = "suppliers.view";
    public const SUPPLIERS_CREATE = "suppliers.create";
    public const SUPPLIERS_EDIT = "suppliers.edit";
    public const SUPPLIERS_DELETE = "suppliers.delete";
    public const SUPPLIERS_SETTINGS = "suppliers.settings";
}