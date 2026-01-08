<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Purchasing\Controllers'], static function ($routes) {


    // --- Item Conversion Master Routes ---

    $routes->group('purchasing/item-conversion', static function ($routes) {

        $routes->get('show-modal/(:num)', 'ItemConversionController::showModal/$1', ['as' => 'item-conversion-show-modal']);
        $routes->post('link-existing', 'ItemConversionController::linkExisting', ['as' => 'item-conversion-link-existing']);
        $routes->post('create-new', 'ItemConversionController::createNew', ['as' => 'item-conversion-create-new']);
        $routes->get('search', 'ItemConversionController::searchItems', ['as' => 'item-conversion-search']);
    });     

    // --- Store Requisitions Master Routes ---
    $routes->group('purchasing/store-requisitions', static function ($routes) {

    // Main CRUD Operations
    $routes->match(['GET', 'POST'], '/', 'StoreRequisitionController::list', ['as' => 'storerequisitions-list']);
    $routes->match(['GET', 'POST'], 'pending', 'StoreRequisitionController::pending', ['as' => 'storerequisitions-pending-list']);

    $routes->get('all', 'StoreRequisitionController::showAll');
    $routes->get('get-store-requisitions-data', 'StoreRequisitionController::getRequisitionsTableData');
    $routes->get('get-pending-store-requisitions-data', 'StoreRequisitionController::getPendingRequisitionsTableData');
    $routes->get('get-pending-count', 'StoreRequisitionController::getPendingCount');

    $routes->get('new', 'StoreRequisitionController::create', ['as' => 'storerequisition-new']);
    $routes->get('edit/(:any)', 'StoreRequisitionController::edit/$1', ['as' => 'storerequisition-edit']);
    $routes->get('show/(:any)', 'StoreRequisitionController::show/$1', ['as' => 'storerequisition-show']);
    $routes->post('save', 'StoreRequisitionController::save');
    $routes->get('delete/(:num)', 'StoreRequisitionController::delete/$1', ['as' => 'storerequisition-delete']);
    $routes->post('delete-batch', 'StoreRequisitionController::deleteBatch');
    $routes->post('validateField/(:any)', 'StoreRequisitionController::validateField/$1');

    // Utility Routes (Autocomplete, Printing, Duplication)
    $routes->post('add-item-row', 'StoreRequisitionController::addItemRow');
    $routes->get('searchItems', 'StoreRequisitionController::searchItems');
    $routes->get('getItemDetails', 'StoreRequisitionController::getItemDetails');
    $routes->get('print/(:any)', 'StoreRequisitionController::print/$1', ['as' => 'storerequisition-print']);
    $routes->get('duplicate/(:num)', 'StoreRequisitionController::duplicate/$1', ['as' => 'storerequisition-duplicate']);

    // Workflow/Approval Routes draft,pending_supervisor,approved_by_supervisor,pending_procurement,approved_by_procurement
    // approved_by_supervisor (no need)
    
    // Request for pending_supervisor (Change from draft to pending_supervisor)
    $routes->get('showRequisitionFormSubmitForPendingSupervisor/(:any)', 'StoreRequisitionController::showRequisitionFormSubmitForPendingSupervisor/$1', ['as' => 'show-store-requisition-form-submit-for-pending-supervisor']);

    $routes->post('submitForPendingSupervisor', 'StoreRequisitionController::submitForPendingSupervisor');

    // Request for pending_procurement (Change from pending_supervisor to pending_procurement)
    $routes->get('showRequisitionFormSubmitForPendingProcurement/(:any)', 'StoreRequisitionController::showRequisitionFormSubmitForPendingProcurement/$1', ['as' => 'show-store-requisition-form-submit-for-pending-procurement']);    

    // Changer status from pending_supervisor to pending_procurement
    // Submitted by supervisor
    $routes->post('forwardToProcurement', 'StoreRequisitionController::forwardToProcurement');


    // Return to draft
    $routes->get('showReturnToDraftForm/(:any)', 'StoreRequisitionController::showReturnToDraftForm/$1', ['as' => 'show-store-requisition-form-return-to-draft']);
    $routes->post('returnToDraft', 'StoreRequisitionController::returnToDraft');

    // Request for approved_by_procurement (Change from pending_procurement to approved)
    $routes->get('showRequisitionFormForApproveProcurement/(:any)', 'StoreRequisitionController::showRequisitionFormForApproveProcurement/$1', ['as' => 'show-store-requisition-form-for-approve-procurement']);
    $routes->post('approveProcurementRequisition', 'StoreRequisitionController::approveProcurementRequisition');

    // Store Requisition Items that have item_id IS NULL (Free Text Handling)
    $routes->get('free-text-items', 'StoreRequisitionController::getFreeTextItems', ['as' => 'store-requisition-free-text-items']);
    $routes->get('showItemConversionModal/(:num)', 'StoreRequisitionController::showItemConversionModal/$1', ['as' => 'show-store-item-conversion-modal']);

    // Route to convert a Store Requisition to a Purchase Requisition
    $routes->get('convert-pr/(:num)', 'StoreRequisitionController::convertPr/$1', ['as' => 'store-requisition-convert-pr']);

    });


    // --- Purchase Requisitions Master Routes ---
    $routes->group('purchasing/purchase-requisitions', static function ($routes) {

    $routes->match(['GET', 'POST'],'/', 'PurchaseRequisitionsController::list', ['as' => 'purchaserequisitions-list']);
    $routes->get('all', 'PurchaseRequisitionsController::showAll');  
    $routes->get('get-purchase-requisitions-data', 'PurchaseRequisitionsController::getRequisitionsTableData');
    $routes->get('new', 'PurchaseRequisitionsController::create', ['as' => 'purchaserequisition-new']);
    $routes->get('edit/(:any)', 'PurchaseRequisitionsController::edit/$1', ['as' => 'purchaserequisition-edit']);
    $routes->get('show/(:any)', 'PurchaseRequisitionsController::show/$1', ['as' => 'purchaserequisition-show']);
    $routes->post('save', 'PurchaseRequisitionsController::save');
    $routes->get('delete/(:num)', 'PurchaseRequisitionsController::delete/$1', ['as' => 'purchaserequisition-delete']);
    $routes->post('delete-batch', 'PurchaseRequisitionsController::deleteBatch');
    $routes->post('validateField/(:any)', 'PurchaseRequisitionsController::validateField/$1');

    // Autocomplete by jQuery
    $routes->post('add-item-row', 'PurchaseRequisitionsController::addItemRow');
    $routes->get('searchItems', 'PurchaseRequisitionsController::searchItems');
    $routes->get('getItemDetails', 'PurchaseRequisitionsController::getItemDetails');
    $routes->get('print/(:any)', 'PurchaseRequisitionsController::print/$1', ['as' => 'purchaserequisition-print']);
    $routes->get('duplicate/(:num)', 'PurchaseRequisitionsController::duplicate/$1', ['as' => 'purchaserequisition-duplicate']);

    // Request for approval (Change from draft pending)
    $routes->get('showRequisitionFormSubmitForApproval/(:any)', 'PurchaseRequisitionsController::showRequisitionFormSubmitForApproval/$1', ['as' => 'show-requisition-form-submit-for-approval']);  

    $routes->get('showReturnToDraftForm/(:any)', 'PurchaseRequisitionsController::showReturnToDraftForm/$1', ['as' => 'show-requisition-form-return-to-draft']);
    
    $routes->get('showRequisitionFormForApproveRequisition/(:any)', 'PurchaseRequisitionsController::showRequisitionFormForApproveRequisition/$1', ['as' => 'show-requisition-form-approve-requisition']);

    $routes->post('submitForApproval', 'PurchaseRequisitionsController::submitForApproval'); 
    $routes->post('returnToDraft', 'PurchaseRequisitionsController::returnToDraft');   
    $routes->post('approveRequisition', 'PurchaseRequisitionsController::approveRequisition');
    $routes->post('approve', 'PurchaseRequisitionsController::approve');



});    



    

    // Purchase Orders  Master Routes ---

    $routes->group('purchasing/purchase-orders', static function ($routes) {

    $routes->match(['GET', 'POST'], '/', 'PurchaseOrderController::list', ['as' => 'purchaseorders-list']);
    $routes->get('all', 'PurchaseOrderController::showAll');
    $routes->get('get-purchase-orders-data', 'PurchaseOrderController::getPurchaseOrdersTableData');

    $routes->get('new', 'PurchaseOrderController::create', ['as' => 'purchaseorder-new']);
    $routes->get('edit/(:any)', 'PurchaseOrderController::edit/$1', ['as' => 'purchaseorder-edit']);
    $routes->get('show/(:any)', 'PurchaseOrderController::show/$1', ['as' => 'purchaseorder-show']);
    $routes->get('print/(:any)', 'PurchaseOrderController::print/$1', ['as' => 'purchaseorder-print']);

    $routes->post('save', 'PurchaseOrderController::save');
    $routes->get('(delete/:num)', 'PurchaseOrderController::delete/$1', ['as' => 'purchaseorder-delete']);
    $routes->post('delete-batch', 'PurchaseOrderController::deleteBatch');
    $routes->post('validateField/(:any)', 'PurchaseOrderController::validateField/$1');

    // Autocomplete by jQuery
    $routes->get('searchSupplier', 'PurchaseOrderController::searchSupplier');
    $routes->get('searchItems', 'PurchaseOrderController::searchItems');
    $routes->get('getItemDetails', 'PurchaseOrderController::getItemDetails');
    $routes->get('print/(:any)', 'PurchaseOrderController::print/$1', ['as' => 'purchaseorder-print']);
    $routes->get('duplicate/(:num)', 'PurchaseOrderController::duplicate/$1', ['as' => 'purchaseorder-duplicate']);

    // Order status changes
    $routes->get('showPOFormForApproval/(:any)', 'PurchaseOrderController::showPOFormForApproval/$1', ['as' => 'show-po-form-for-approval']);
    $routes->get('showReturnToDraftForm/(:any)', 'PurchaseOrderController::showReturnToDraftForm/$1', ['as' => 'show-po-form-return-to-draft']);
    $routes->get('showPOFormForApprovePO/(:any)', 'PurchaseOrderController::showPOFormForApprovePO/$1', ['as' => 'show-po-form-approve-po']);
    //$routes->post('submitForApproval', 'PurchaseOrderController::submitForApproval');
    $routes->post('returnToDraft', 'PurchaseOrderController::returnToDraft');
    $routes->post('approvePO', 'PurchaseOrderController::approvePO');

    $routes->get('newSupplier', 'PurchaseOrderController::newSupplier', ['as' => 'new-supplier']);
    $routes->post('saveSupplier', 'PurchaseOrderController::saveSupplier');
    $routes->post('validateSupplierField/(:any)', 'PurchaseOrderController::validateSupplierField/$1');

    // Route to convert a Purchase Requisition to a Purchase Order
    $routes->get('convert-modal/(:num)', 'PurchaseOrderController::showConvertModal/$1', ['as' => 'po-convert-modal']);  
    $routes->post('create-from-pr', 'PurchaseOrderController::createFromPR', ['as' => 'po-create-from-pr']);

    // Purchase Order Approval Workflow
    $routes->post('submit-for-approval/(:segment)', 'PurchaseOrderController::submitForApproval/$1', ['as' => 'purchaseorder-submit']);
    $routes->post('approve/(:segment)', 'PurchaseOrderController::approve/$1', ['as' => 'purchaseorder-approve']);
    $routes->post('reject/(:segment)', 'PurchaseOrderController::reject/$1', ['as' => 'purchaseorder-reject']);
    $routes->post('send-to-vendor/(:segment)', 'PurchaseOrderController::sendToVendor/$1', ['as' => 'purchaseorder-send']);
    $routes->post('cancel/(:segment)', 'PurchaseOrderController::cancel/$1', ['as' => 'purchaseorder-cancel']);    

    });




    // Routes for Goods Receiving Vouchers
    $routes->match(['GET', 'POST'], 'purchasing/goods-receiving', 'GoodsReceivingVouchersController::list', ['as' => 'grv-list']);
    
    $routes->get('purchasing/goods-receiving/get-goods-receiving-vouchers-data', 'GoodsReceivingVouchersController::getGoodsReceivingVouchersTableData');

    $routes->get('purchasing/goods-receiving/show/(:any)', 'GoodsReceivingVouchersController::show/$1', ['as' => 'grv-show']);

$routes->get('purchasing/goods-receiving/edit/(:any)', 'GoodsReceivingVouchersController::edit/$1', ['as' => 'grv-edit']);

    $routes->get('purchasing/goods-receiving/print/(:any)', 'GoodsReceivingVouchersController::print/$1', ['as' => 'grv-print']);
    $routes->get('purchasing/goods-receiving/new', 'GoodsReceivingVouchersController::create', ['as' => 'grv-new']);
    $routes->post('purchasing/goods-receiving/get-po-items', 'GoodsReceivingVouchersController::getPOItems');
    $routes->post('purchasing/goods-receiving/save', 'GoodsReceivingVouchersController::save');
    $routes->get('purchasing/goods-receiving/searchSupplier', 'GoodsReceivingVouchersController::searchSupplier');
    $routes->get('purchasing/goods-receiving/searchItems', 'GoodsReceivingVouchersController::searchItems');
    $routes->get('purchasing/goods-receiving/getItemDetails', 'GoodsReceivingVouchersController::getItemDetails');
    $routes->post('purchasing/goods-receiving/approve/(:num)', 'GoodsReceivingVouchersController::approveGRV/$1', ['as' => 'grv-approve']);

    // Store Issue Vouchers
    $routes->get('purchasing/store-issues', 'StoreIssueVouchersController::list', ['as' => 'store-issue-vouchers-list']);
    $routes->get('purchasing/store-issues/get-store-issue-vouchers-data', 'StoreIssueVouchersController::getStoreIssueVouchersTableData');

    $routes->get('purchasing/store-issues/new', 'StoreIssueVouchersController::create', ['as' => 'store-issue-voucher-new']);
    $routes->get('purchasing/store-issues/edit/(:any)', 'StoreIssueVouchersController::edit/$1', ['as' => 'store-issue-voucher-edit']);
    $routes->get('purchasing/store-issues/show/(:any)', 'StoreIssueVouchersController::show/$1', ['as' => 'store-issue-voucher-show']);
    $routes->get('purchasing/store-issues/print/(:any)', 'StoreIssueVouchersController::print/$1', ['as' => 'store-issue-voucher-print']);
    $routes->get('purchasing/store-issues/duplicate/(:num)', 'StoreIssueVouchersController::duplicate/$1', ['as' => 'store-issue-voucher-duplicate']);

    $routes->post('purchasing/store-issues/save', 'StoreIssueVouchersController::save', ['as' => 'store-issue-vouchers-save']);
    $routes->post('purchasing/store-issues/add-item-row', 'StoreIssueVouchersController::addItemRow');
    $routes->get('purchasing/store-issues/searchItems', 'StoreIssueVouchersController::searchItems');
    $routes->get('purchasing/store-issues/getItemDetails', 'StoreIssueVouchersController::getItemDetails');

    $routes->post('purchasing/store-issues/update-status/(:num)', 'StoreIssueVouchersController::updateStatus/$1', ['as' => 'siv-update-status']);
    $routes->post('purchasing/store-issues/approve/(:num)', 'StoreIssueVouchersController::approveSIV/$1', ['as' => 'store-issue-voucher-approve']);

    // Routes for Suppliers
    $routes->match(['GET', 'POST'], 'purchasing/suppliers', 'SupplierController::list', ['as' => 'suppliers-list']);
    $routes->get('purchasing/suppliers/new', 'SupplierController::create', ['as' => 'supplier-new']);
    $routes->get('purchasing/suppliers/get-suppliers-data', 'SupplierController::getSuppliersTableData');
    $routes->get('purchasing/suppliers/show/(:any)', 'SupplierController::show/$1', ['as' => 'supplier-show']);
    $routes->get('purchasing/suppliers/edit/(:any)', 'SupplierController::edit/$1', ['as' => 'supplier-edit']);
    $routes->post('purchasing/suppliers/save', 'SupplierController::save');
    $routes->post('purchasing/suppliers/validateField/(:any)', 'SupplierController::validateField/$1');
    $routes->get('purchasing/suppliers/get-purchase-orders-by-supplier-id-data/(:num)', 'PurchaseOrderController::getPurchaseOrdersBySupplierIdTableData/$1');

    $routes->get('purchasing/suppliers/get-goods-receiving-vouchers-by-supplier-id-data/(:num)', 'GoodsReceivingVouchersController::getGoodsReceivingVouchersBySupplierIdTableData/$1');
        
});
