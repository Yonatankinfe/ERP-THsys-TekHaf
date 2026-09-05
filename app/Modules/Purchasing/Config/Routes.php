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

            // Quick view modal
            $routes->get('quick-view/(:num)', 'StoreRequisitionController::quickView/$1', ['as' => 'storerequisitions-quick-view']);

            // Other CRUD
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
            $routes->get('showRequisitionFormSubmitForApproval/(:any)', 'StoreRequisitionController::showRequisitionFormSubmitForApproval/$1', ['as' => 'show-requisition-form-submit-for-approval']); 

            $routes->get('showRequisitionFormSubmitForPendingSupervisor/(:any)', 'StoreRequisitionController::showRequisitionFormSubmitForPendingSupervisor/$1', ['as' => 'show-store-requisition-form-submit-for-pending-supervisor']);
            $routes->post('submitForPendingSupervisor', 'StoreRequisitionController::submitForPendingSupervisor');

            // Request for pending_procurement (Change from pending_supervisor to pending_procurement)
            $routes->get('showRequisitionFormSubmitForPendingProcurement/(:any)', 'StoreRequisitionController::showRequisitionFormSubmitForPendingProcurement/$1', ['as' => 'show-store-requisition-form-submit-for-pending-procurement']);    

            // Changer status from pending_supervisor to pending_procurement
            // Submitted by supervisor
            $routes->post('forwardToProcurement', 'StoreRequisitionController::forwardToProcurement');
            $routes->get('showReturnToDraftForm/(:any)', 'StoreRequisitionController::showReturnToDraftForm/$1', ['as' => 'show-store-requisition-form-return-to-draft']);
            $routes->post('returnToDraft', 'StoreRequisitionController::returnToDraft');
            $routes->get('showRequisitionFormForApproveProcurement/(:any)', 'StoreRequisitionController::showRequisitionFormForApproveProcurement/$1', ['as' => 'show-store-requisition-form-for-approve-procurement']);
            $routes->post('approveProcurementRequisition', 'StoreRequisitionController::approveProcurementRequisition');
            $routes->get('free-text-items', 'StoreRequisitionController::getFreeTextItems', ['as' => 'store-requisition-free-text-items']);
            $routes->get('showItemConversionModal/(:num)', 'StoreRequisitionController::showItemConversionModal/$1', ['as' => 'show-store-item-conversion-modal']);

            // Route to convert a Store Requisition to a Purchase Requisition
            $routes->get('convert-pr/(:num)', 'StoreRequisitionController::convertPr/$1', ['as' => 'store-requisition-convert-pr']);
            // Final approve
            $routes->post('approve', 'StoreRequisitionController::approve');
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
        $routes->get('delete/(:any)', 'PurchaseRequisitionsController::delete/$1', ['as' => 'purchaserequisition-delete']);
        $routes->post('validateField/(:any)', 'PurchaseRequisitionsController::validateField/$1');

            // Autocomplete by jQuery
        $routes->post('add-item-row', 'PurchaseRequisitionsController::addItemRow');
        $routes->get('searchItems', 'PurchaseRequisitionsController::searchItems');
        $routes->get('getItemDetails', 'PurchaseRequisitionsController::getItemDetails');
        $routes->get('print/(:any)', 'PurchaseRequisitionsController::print/$1', ['as' => 'purchaserequisition-print']);
        $routes->get('duplicate/(:num)', 'PurchaseRequisitionsController::duplicate/$1', ['as' => 'purchaserequisition-duplicate']);

            // Request for approval (Change from draft pending)
        $routes->get('showPRFormSubmitForApproval/(:any)', 'PurchaseRequisitionsController::showPRFormSubmitForApproval/$1', ['as' => 'show-pr-form-submit-for-approval']); 

        $routes->get('showReturnToDraftForm/(:any)', 'PurchaseRequisitionsController::showReturnToDraftForm/$1', ['as' => 'show-requisition-form-return-to-draft']);
        $routes->get('showRequisitionFormForApproveRequisition/(:any)', 'PurchaseRequisitionsController::showRequisitionFormForApproveRequisition/$1', ['as' => 'show-requisition-form-approve-requisition']);
        $routes->post('submitForApproval', 'PurchaseRequisitionsController::submitForApproval'); 
        $routes->post('returnToDraft', 'PurchaseRequisitionsController::returnToDraft');   
        $routes->post('approveRequisition', 'PurchaseRequisitionsController::approveRequisition');
        $routes->post('approve', 'PurchaseRequisitionsController::approve');
        
            // Route to convert a Purchase Requisition to a Purchase Order
        $routes->get('convert-po/(:num)', 'PurchaseRequisitionsController::convertPo/$1', ['as' => 'purchase-requisition-convert-po']);
        
    });

        // Purchase Orders Master Routes ---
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
        
            // Autocomplete by jQuery
        $routes->get('searchSupplier', 'PurchaseOrderController::searchSupplier');
        $routes->get('searchItems', 'PurchaseOrderController::searchItems');
        $routes->get('getItemDetails', 'PurchaseOrderController::getItemDetails');
        $routes->get('print/(:any)', 'PurchaseOrderController::print/$1', ['as' => 'purchaseorder-print']);
        $routes->get('duplicate/(:num)', 'PurchaseOrderController::duplicate/$1', ['as' => 'purchaseorder-duplicate']);

            // Request for approval (Change from draft pending)
        $routes->get('showPOFormSubmitForApproval/(:any)', 'PurchaseOrderController::showPOFormSubmitForApproval/$1', ['as' => 'show-po-form-submit-for-approval']);  
        $routes->post('approve', 'PurchaseOrderController::approve');       

            // Order status changes
        $routes->get('showPOFormForApproval/(:any)', 'PurchaseOrderController::showPOFormForApproval/$1', ['as' => 'show-po-form-for-approval']);
        $routes->get('showReturnToDraftForm/(:any)', 'PurchaseOrderController::showReturnToDraftForm/$1', ['as' => 'show-po-form-return-to-draft']);
        $routes->get('showPOFormForApprovePO/(:any)', 'PurchaseOrderController::showPOFormForApprovePO/$1', ['as' => 'show-po-form-approve-po']);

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
            //$routes->post('approve/(:segment)', 'PurchaseOrderController::approve/$1', ['as' => 'purchaseorder-approve']);
        $routes->post('reject/(:segment)', 'PurchaseOrderController::reject/$1', ['as' => 'purchaseorder-reject']);
        $routes->post('send-to-vendor/(:segment)', 'PurchaseOrderController::sendToVendor/$1', ['as' => 'purchaseorder-send']);
        $routes->post('cancel/(:segment)', 'PurchaseOrderController::cancel/$1', ['as' => 'purchaseorder-cancel']);
    });

        // --- Goods Receiving Vouchers Routes ---
    $routes->group('purchasing/goods-receiving', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'GoodsReceivingController::list', ['as' => 'grv-list']);
        $routes->get('get-table-data', 'GoodsReceivingController::getTableData');
        $routes->get('get-goods-receiving-data', 'GoodsReceivingController::getGoodsReceivingTableData');
        
            // Quick view modal
        $routes->get('quick-view/(:any)', 'GoodsReceivingController::quickView/$1', ['as' => 'grv-quick-view']);

        $routes->get('show/(:any)', 'GoodsReceivingController::show/$1', ['as' => 'grv-show']);       
        $routes->get('new', 'GoodsReceivingController::create', ['as' => 'grv-new']);
        $routes->post('save', 'GoodsReceivingController::save');
        $routes->get('edit/(:any)', 'GoodsReceivingController::edit/$1', ['as' => 'grv-edit']);
        $routes->get('print/(:any)', 'GoodsReceivingController::print/$1', ['as' => 'grv-print']);
        $routes->post('delete/(:num)', 'GoodsReceivingController::delete/$1');
        $routes->post('get-po-items', 'GoodsReceivingController::getPOItems');        
        $routes->post('add-item-row', 'GoodsReceivingController::addItemRow');        
        $routes->get('searchSupplier', 'GoodsReceivingController::searchSupplier');
        $routes->get('searchItems', 'GoodsReceivingController::searchItems');
        $routes->get('getItemDetails', 'GoodsReceivingController::getItemDetails');
        
        $routes->post('approve/(:num)', 'GoodsReceivingController::approve/$1', ['as' => 'grv-approve']);

            // Route to convert a Purchase Order to a Goods Receiving Voucher
        $routes->get('grv-convert-modal/(:num)', 'GoodsReceivingController::showGrvConvertModal/$1', ['as' => 'grv-convert-modal']);
        $routes->post('create-from-po', 'GoodsReceivingController::createFromPO', ['as' => 'grv-create-from-po']);

            /*

            $routes->get('get-table-data', 'GoodsReceivingController::getTableData');
            $routes->get('new', 'GoodsReceivingController::create');
            $routes->post('save', 'GoodsReceivingController::save');
            $routes->get('show/(:segment)', 'GoodsReceivingController::show/$1');
            $routes->get('edit/(:segment)', 'GoodsReceivingController::edit/$1');
            $routes->get('print/(:segment)', 'GoodsReceivingController::print/$1');
            $routes->post('delete/(:num)', 'GoodsReceivingController::delete/$1');
            $routes->post('approve/(:num)', 'GoodsReceivingController::approve/$1');
            
            // HTMX routes
            $routes->post('get-po-items', 'GoodsReceivingController::getPOItems');
            $routes->post('add-item-row', 'GoodsReceivingController::addItemRow');
            $routes->get('convert-modal/(:num)', 'GoodsReceivingController::showConvertModal/$1');
            $routes->post('create-from-po', 'GoodsReceivingController::createFromPO');
            
            // Autocomplete
            $routes->get('search-supplier', 'GoodsReceivingController::searchSupplier');
            $routes->get('search-items', 'GoodsReceivingController::searchItems');

            */


        });

        // --- Store Issue Vouchers Routes ---
    $routes->group('purchasing/store-issues', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'StoreIssueController::list', ['as' => 'store-issue-vouchers-list']);
        $routes->get('get-store-issue-vouchers-data', 'StoreIssueController::getStoreIssueVouchersTableData'); 

            // Quick view modal
        $routes->get('quick-view/(:num)', 'StoreIssueController::quickView/$1', ['as' => 'store-issue-vouchers-quick-view']);
        
        $routes->get('new', 'StoreIssueController::create', ['as' => 'store-issue-voucher-new']);
        $routes->get('edit/(:any)', 'StoreIssueController::edit/$1', ['as' => 'store-issue-voucher-edit']);
        $routes->get('show/(:any)', 'StoreIssueController::show/$1', ['as' => 'store-issue-voucher-show']);
        $routes->get('print/(:any)', 'StoreIssueController::print/$1', ['as' => 'store-issue-voucher-print']);
        $routes->get('print-gate-pass/(:any)', 'StoreIssueController::printGatePass/$1', ['as' => 'store-issue-voucher-print-gate-pass']);
        $routes->get('duplicate/(:num)', 'StoreIssueController::duplicate/$1', ['as' => 'store-issue-voucher-duplicate']);        
        $routes->post('save', 'StoreIssueController::save', ['as' => 'store-issue-vouchers-save']);
        $routes->post('add-item-row', 'StoreIssueController::addItemRow');
        $routes->get('searchItems', 'StoreIssueController::searchItems');
        $routes->get('getItemDetails', 'StoreIssueController::getItemDetails');
        $routes->post('update-status/(:num)', 'StoreIssueController::updateStatus/$1', ['as' => 'siv-update-status']);
        $routes->post('approve/(:num)', 'StoreIssueController::approveSIV/$1', ['as' => 'store-issue-voucher-approve']);
        $routes->get('searchCustomer', 'StoreIssueController::searchCustomer');
        
            // Approval routes
        $routes->get('approval-modal/(:num)', 'StoreIssueController::approvalModal/$1', ['as' => 'store-issue-voucher-approval-modal']);
        $routes->get('approval-content/(:num)', 'StoreIssueController::getApprovalContent/$1', ['as' => 'store-issue-voucher-approval-content']);
        $routes->post('process-approval', 'StoreIssueController::processApproval', ['as' => 'store-issue-voucher-process-approval']);               

            // Add this route for fixing inconsistent totals
        $routes->get('fix-totals', 'StoreIssueController::fixInconsistentTotals', ['as' => 'store-issue-vouchers-fix-totals']);
        
            // Or if using POST for security
        $routes->post('fix-totals', 'StoreIssueController::fixInconsistentTotals', ['as' => 'store-issue-vouchers-fix-totals']);
        
            // routes
        $routes->get('close-modal', 'StoreIssueController::closeModal');        
        
    });

        // --- Suppliers Routes ---
    $routes->group('purchasing/suppliers', static function ($routes) {
        $routes->match(['GET', 'POST'], '/', 'SupplierController::list', ['as' => 'suppliers-list']);
        $routes->get('get-suppliers-data', 'SupplierController::getSuppliersTableData');        
        $routes->get('new', 'SupplierController::create', ['as' => 'supplier-new']);
        $routes->get('show/(:any)', 'SupplierController::show/$1', ['as' => 'supplier-show']);
        $routes->get('edit/(:any)', 'SupplierController::edit/$1', ['as' => 'supplier-edit']);        
        $routes->post('save', 'SupplierController::save');
        $routes->post('validateField/(:any)', 'SupplierController::validateField/$1');        
        $routes->get('get-purchase-orders-by-supplier-id-data/(:num)', 'PurchaseOrderController::getPurchaseOrdersBySupplierIdTableData/$1');
        $routes->get('get-goods-receiving-vouchers-by-supplier-id-data/(:num)', 'GoodsReceivingController::getGoodsReceivingVouchersBySupplierIdTableData/$1');
    });        
}); 