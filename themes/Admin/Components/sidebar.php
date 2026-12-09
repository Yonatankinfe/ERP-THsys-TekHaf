<?php

$crm_links = [
    lang('Clients.clientTitle') => 'customers',
    lang('Clients.newClient')    => 'customers/new',
    //lang('Crm.afterSales')      => 'crm/aftersales',
];

// HR
$hr_links = [
    lang('Hr.employeeTitle')    => 'hr/employees',
    lang('Hr.leavesTitle')      => 'hr/leaves',
    lang('Hr.jobsTitle')        => 'hr/jobs',
    lang('Hr.recruitmentsTitle')=> 'hr/recruitments',
    lang('Hr.trainingTitle')    => 'hr/trainings',
    lang('Hr.transfersTitle')   => 'hr/transfers',
    lang('Hr.personnelsTitle')  => 'hr/personnels',
    lang('Hr.grievancessTitle') => 'hr/grievances',
    lang('Hr.disciplinesTitle') => 'hr/disciplines',
    lang('Hr.promotionsTitle')  => 'hr/promotions',
    lang('Hr.exitTitle')        => 'hr/exits',
];

$payroll_links = [
    lang('PayrollPeriods.payrollPeriodsTitle') => 'payroll/periods',
    'Work Entries'                             => 'payroll/work-entries',
    'Loans'                                    => 'loans',
];

$purchasing_links = [
    lang('Purchasing.storeRequisitionsTitle')    => 'purchasing/store-requisitions',
    lang('Purchasing.purchaseRequisitionsTitle') => 'purchasing/purchase-requisitions',
    lang('Purchasing.purchaseOrdersTitle')       => 'purchasing/purchase-orders',
    lang('Purchasing.goodsReceivingVouchersTitle')=> 'purchasing/goods-receiving',
    lang('Purchasing.storeIssueVouchersTitle')   => 'purchasing/store-issues',
    lang('Purchasing.suppliersTitle')            => 'purchasing/suppliers',
];

$transactions_links = [
    lang('FinancialDocuments.quoteTitle') => 'proformas',
    lang('FinancialDocuments.newQuote')   => 'proformas/new',
];

$maintenance_links = [
    lang('Maintenance.maintenanceTitle')               => 'maintenance/requests',
    lang('Maintenance.newMaintenanceRequestSidebarTitle') => 'maintenance/requests/new',
];

$inventory_links = [
    lang('Items.itemTitle')                     => 'items',
    lang('Parts.partTitle')                     => 'parts',
    lang('VehiclesIdentification.vehicleTitle') => 'tractors',
    lang('Inventory.warehousesTitle')           => 'inventory/warehouses',
    lang('Inventory.stockTransfersTitle')       => 'inventory/stock-transfers',
    lang('Items.adjustmentTitle')               => 'items/adjustment',
];

$vehicle_links = [
    lang('Vehicles.vehicleTitle') => 'vehicles',
    lang('Vehicles.newVehicle')    => 'vehicles/new',
];

$qpmmetric_links = [
    lang('Qpmmetrics.qpmmetricTitle') => 'qpmmetrics',
    'New period'                       => 'qpmmetrics/new',
];

$user_links = [
    lang('Users.usersModTitle') => 'users',
    'New user'                  => 'users/new',
];

$report_links = [
    'Reports snapshot'                      => 'reports/snapshot',
    'Leads reports'                         => 'reports/leads',
    'Status reports'                        => 'reports/status',
    'Proformas reports'                     => 'reports/proformas',
    'Sales reports'                         => 'reports/sales',
    lang('InventoryReports.pageTitle')      => 'reports/inventory',
    'Low stock items report'                => 'reports/inventory/low-stock-items',
    'Slow-moving / idle stock'              => 'reports/inventory/slow-moving-items',
    'Transaction history'                   => 'reports/inventory/transaction-history',
    lang('MaintenanceReports.pageTitle')    => 'reports/maintenance',
    'Parts usage by vehicle'                => 'reports/maintenance/parts-usage-by-vehicle',
    'Documents reports'                     => 'reports/documents',
    'Payroll reports'                       => 'payroll/reports',
];

// Settings Submenus
$payroll_settings_links = [
    'Payroll vehicles'            => 'payroll/vehicles',
    'Payroll income tax rules'    => 'payroll/income-tax-rules',
    'Payroll benefit types'       => 'payroll/benefit-types',
    'Payroll deduction types'     => 'payroll/deduction-types',
    'Payroll provident fund plans' => 'payroll/provident-fund-plans',
    'Payroll pension rules'       => 'payroll/pension-rules',
    'Salary settings'             => 'settings/job-settings',
];
$payroll_settings_paths = array_values($payroll_settings_links);

$general_settings_links = [
    'Tax rates'   => 'settings/tax-rates',
    'Email'       => 'settings/email',
    'General'     => 'settings/general',
    'Consent'     => 'settings/consent',
    'Widgets'     => 'settings/widgets',
    'Users'       => 'settings/users',
    'User groups' => 'settings/groups',
];
$general_settings_paths = array_values($general_settings_links);

$settings_links = [
    'Company'             => 'settings/company',
    'BSC'                 => 'settings/bsc',
    'Tire'                => 'settings/tire-setting',
    'Document'            => 'settings/documents',
    'Item categories'     => 'items/categories',
    'Banks'               => 'settings/banks',
    'Departments'         => 'settings/departments',
    'Branches'            => 'settings/branches',
    'Predefined feedback' => 'settings/predefined-feedback',
];

$settings_paths = array_merge(
    array_values($settings_links),
    $payroll_settings_paths,
    $general_settings_paths
);

// Permission Check Helper
$authUser = auth()->user();
$canSee = static function (string ...$permissions) use ($authUser): bool {
    if ($authUser === null) {
        return false;
    }

    foreach ($permissions as $permission) {
        if ($authUser->can($permission)) {
            return true;
        }
    }

    return false;
};

// Module Visibility Conditions
$canSeeAdminSettings = $canSee('admin.settings');
$canSeeTirePolicy    = $canSee(
    'tirepolicy.view', 'tirepolicy.edit', 'tirepolicy.delete',
    'tireposition.view', 'tireposition.edit', 'tireposition.delete',
    'tireservicelocation.view', 'tireservicelocation.edit', 'tireservicelocation.delete',
    'tirebrand.view', 'tirebrand.edit', 'tirebrand.delete',
    'tirebrandcategory.view', 'tirebrandcategory.edit', 'tirebrandcategory.delete',
    'tirespecification.view', 'tirespecification.edit', 'tirespecification.delete'
);
$canSeeTireMaster    = $canSee(
    \App\Modules\Tire\Constants\TireMasterPermissions::VIEW,
    \App\Modules\Tire\Constants\TireMasterPermissions::CREATE,
    \App\Modules\Tire\Constants\TireMasterPermissions::EDIT,
    \App\Modules\Tire\Constants\TireMasterPermissions::DELETE
);
$canSeeTireAssignments = $canSee(
    'tireassignment.view', 'tireassignment.create', 'tireassignment.remove', 'tireassignment.reassign'
);
$canSeeTireDailyChecks = $canSee('tire.dailycheck.view', 'tire.dailycheck.create', 'tire.dailycheck.edit', 'tire.dailycheck.submit', 'tire.dailycheck.request');
$canSeeTireInspections = $canSee('tire.inspection.view', 'tire.inspection.view_inspected');
$tireAccess = new \App\Modules\Tire\Services\TireAccessService();
$sidebarUserId = (int) ($authUser->id ?? 0);
$canSeeDriverTirePortal = $tireAccess->canAccessTireModule($sidebarUserId)
    && ($tireAccess->canViewAll($sidebarUserId) || $tireAccess->hasPermission($sidebarUserId, \App\Modules\Tire\Constants\TireRequestPermissions::VIEW));
$canSeeTireRequests = $canSeeDriverTirePortal || $canSee('tire.request.view', 'tire.request.viewall');
$hasActiveTireResponsibility = $canSeeDriverTirePortal && $tireAccess->hasActiveTireAssignmentForUser($sidebarUserId);
$canSeeTireManagement = $canSeeTireMaster
    || $canSeeTireAssignments
    || $canSeeTirePolicy
    || $canSeeTireInspections
    || ($canSee('tire.request.viewall') || $tireAccess->canViewAll($sidebarUserId));
$canSeeDriverTire = ! $canSeeTireManagement
    && ($hasActiveTireResponsibility || $canSeeDriverTirePortal || $canSee('tire.request.view', 'tire.request.create', 'tire.vehicle.card.view', 'tirevehiclecard.view', 'tire.dailycheck.view'));
$canSeeCrm           = $canSee('clients.list');
$canSeeHr            = $canSee('employees.list', 'leaves.list', 'jobs.view');
$canSeePayroll       = $canSee('payroll.view', 'payroll.list');
$canSeeTransactions  = $canSee('quotes.list', 'salesinvoices.list');
$canSeePurchasing    = $canSee(
    'storerequisitions.list',
    'purchaserequisitions.list',
    'purchaseorders.list',
    'goodsreceiving.list',
    'storeissuevouchers.list',
    'suppliers.list'
);
$canSeeMaintenance   = $canSee('maintenancerequest.list');
$canSeeDocuments     = $canSee('documents.list');
$canSeeInventory     = $canSee('items.view', 'parts.view', 'vehicleidentification.list', 'stocktransfer.view');
$canSeeVehicles      = $canSee('vehicles.view', 'vehicles.list');
$canSeeUsers         = $canSee('users.list');
$canSeeReports       = $canSee(
    'reports.list',
    'statusreports.list',
    'salesreports.list',
    'quotereports.list',
    'inventoryreport.list',
    'maintenancereport.list',
    'payroll.view'
);

$hr_report_links = [];
if ($canSee('reports.list')) {
    $hr_report_links['Overview'] = 'reports/snapshot';
    $hr_report_links['Employee'] = 'reports/employees';
}
if ($canSee('leaves.list')) {
    $hr_report_links['Leave'] = 'hr/leaves';
}
$hr_report_paths = array_values($hr_report_links);
$reports_sidebar_paths = array_merge(
    ['reports', 'status-reports', 'proforma-reports'],
    array_values($report_links),
    $hr_report_paths
);

?>

<a class="px-3 d-block fs-3 text-light text-decoration-none me-0" href="<?= site_url(ADMIN_AREA) ?>">
    <div class="site-stamp rounded d-inline-flex align-content-center justify-content-center">
        <?= substr(setting('Site.siteName') ?? 'THSYS', 0, 1) ?>
    </div>
    <span class="site-name"><?= setting('Site.siteName') ?? 'THSYS' ?></span>
</a>

<div class="pt-3">
    <!-- Dashboard -->
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA) ?>" title="<?= lang('Bonfire.dashboard') ?>">
                <i class="fas fa-home"></i>
                <span><?= lang('Bonfire.dashboard') ?></span>
            </a>
        </li>
    </ul>

    <?php if ($canSeeDriverTire): ?>
    <ul class="nav flex-column px-0">
        <li class="nav-item">
            <a class="nav-link <?= (url_is(ADMIN_AREA . '/tires*') || url_is(ADMIN_AREA . '/vehicles/*/tire-card*')) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/tires/my-requests') ?>" title="Tires">
                <i class="fas fa-dot-circle" aria-hidden="true"></i>
                <span>Tires</span>
            </a>
        </li>
    </ul>
    <?php elseif ($canSeeTireManagement): ?>
    <ul class="nav flex-column px-0">
        <li class="nav-item">
            <a class="nav-link <?= is_active_url(['tires']) ? 'active' : '' ?>" data-bs-toggle="collapse" href="#tiresGroup" role="button" aria-expanded="<?= is_active_collapse(['tires']) ? 'true' : 'false' ?>" aria-controls="tiresGroup">
                <i class="fas fa-dot-circle" aria-hidden="true"></i> <span>Tires <i class="fas fa-angle-down float-end"></i></span>
            </a>
            <div class="collapse <?= is_active_collapse(['tires']) ? 'show' : '' ?>" id="tiresGroup">
                <ul class="nav flex-column px-0">
                    <?php if ($canSeeTireMaster): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (url_is(ADMIN_AREA . '/tires') || url_is(ADMIN_AREA . '/tires/list*') || url_is(ADMIN_AREA . '/tires/new*')) ? 'active' : '' ?>" href="<?= url_to('tire-master-list') ?>">
                            <span>Tire Master</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($canSeeTireAssignments): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_url(['tires/assignments']) ?>" href="<?= url_to('tire-assignment-list') ?>">
                            <span>Tire Assignments</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($canSeeTireDailyChecks): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_url(['tires/daily-checks']) ?>" href="<?= url_to('tire-daily-check-list') ?>">
                            <span>Driver Daily Check</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($canSeeTireInspections): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/tires/inspections*') ? 'active' : '' ?>" href="<?= url_to('tire-inspection-list') ?>">
                            <span>Tire Inspection</span>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if ($canSeeTireRequests): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (url_is(ADMIN_AREA . '/tires/my-requests') || url_is(ADMIN_AREA . '/tires/my-requests/*')) && ! url_is(ADMIN_AREA . '/tires/my-requests/create') ? 'active' : '' ?>" href="<?= url_to('tire-my-requests') ?>">
                            <span><?= $tireAccess->canViewAll($sidebarUserId) ? 'Tire Requests' : 'My Tire Requests' ?></span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </li>
    </ul>
    <?php endif; ?>

    <?php if (isset($menu)): ?>
        <?php foreach ($menu->collections() as $collection): ?>
            <?php if ($collection->hasVisibleItems()): ?>
                <div>
                    <ul class="nav flex-column px-0 fd-none d-none">
                        <?php if ($collection->isCollapsible()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $collection->isActive() ? 'active' : '' ?>" href="#">
                                    <?= $collection->icon ?>
                                    <span><?= $collection->title ?></span>
                                </a>
                            </li>
                            <ul class="nav subnav flex-column mb-2 <?= $collection->isActive() ? 'active' : 'flyout' ?>">
                                <li class="nav-item nav-title">
                                    <a class="nav-link">
                                        <?= $collection->title ?>
                                    </a>
                                </li>
                        <?php endif; ?>

                        <?php foreach ($collection->items() as $item): ?>
                            <?php if ($item->userCanSee()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= url_is($item->url . '*') ? 'active' : '' ?>" href="<?= $item->url ?>">
                                        <?php if (!$collection->isCollapsible()): ?>
                                            <?= $item->icon ?>
                                        <?php endif; ?>
                                        <span><?= $item->title ?></span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($collection->isCollapsible()): ?>
                            </ul>
                        <?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <div>
        <ul class="nav flex-column px-0">

            <?php if ($canSeeCrm): ?>
            <!-- CRM Group -->
           
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['customers', 'crm/aftersales']) ?>" data-bs-toggle="collapse" href="#crmGroup" role="button">
                    <i class="fas fa-users"></i> <span>CRM<i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['customers', 'crm/aftersales']) ?>" id="crmGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($crm_links as $crm => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $crm ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>



            <?php if ($canSeeHr): ?>
            <!-- HR Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['hr']) ?>" data-bs-toggle="collapse" href="#hrGroup" role="button">
                    <i class="fas fa-id-card"></i> <span>HR<i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['hr']) ?>" id="hrGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($hr_links as $hr => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $hr ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeePayroll): ?>
            <!-- Payroll Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['payroll/periods', 'payroll/work-entries', 'loans']) ?>" data-bs-toggle="collapse" href="#payrollGroup" role="button">
                    <i class="fas fa-money-check-alt"></i> <span>Payroll<i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['payroll/periods', 'payroll/work-entries', 'loans']) ?>" id="payrollGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($payroll_links as $payroll => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $payroll ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeTransactions): ?>
            <!-- Transactions Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['proformas', 'sales-invoices']) ?>" data-bs-toggle="collapse" href="#transactionsGroup" role="button">
                    <i class="fas fa-credit-card"></i> <span>Transactions <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['proformas', 'sales-invoices']) ?>" id="transactionsGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($transactions_links as $label => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $label ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url(['sales-invoices']) ?>" href="<?= site_url(ADMIN_AREA . '/sales-invoices') ?>">
                                <span><?= lang('FinancialDocuments.salesInvoiceTitle') ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url(ADMIN_AREA . '/sales-invoices/new') ?>">
                                <span><?= lang('FinancialDocuments.newSalesInvoice2') ?></span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeePurchasing): ?>
            <!-- Purchasing Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['purchasing']) ?>" data-bs-toggle="collapse" href="#purchasingGroup" role="button">
                    <i class="fas fa-shopping-cart"></i> <span>Purchasing<i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['purchasing']) ?>" id="purchasingGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($purchasing_links as $purchasing => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $purchasing ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeMaintenance): ?>
            <!-- Maintenance Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['maintenance']) ?>" data-bs-toggle="collapse" href="#maintenanceGroup" role="button" aria-expanded="false" aria-controls="maintenanceGroup">
                    <i class="fas fa-wrench"></i> <span><?= lang('Maintenance.maintenanceTitle') ?> <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['maintenance']) ?>" id="maintenanceGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($maintenance_links as $maintenance => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $maintenance ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeDocuments): ?>
            <!-- Documents Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['documents']) ?>" href="<?= site_url(ADMIN_AREA . '/documents') ?>">
                    <i class="fas fa-folder-open"></i> <span>Documents</span>
                </a>
            </li>
            <?php endif; ?>

            

                    <!-- BSC Group -->

            <?php if ($canSeeInventory): ?>
            <!-- Inventory Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['items', 'parts', 'tractors', 'inventory']) ?>" data-bs-toggle="collapse" href="#inventoryGroup" role="button">
                    <i class="fas fa-cube"></i> <span>Inventory <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['items', 'parts', 'tractors', 'inventory']) ?>" id="inventoryGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($inventory_links as $inventory => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url([$url]) ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $inventory ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeVehicles): ?>
            <!-- Vehicles Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['vehicles']) ?>" data-bs-toggle="collapse" href="#vehiclesGroup" role="button" aria-expanded="false" aria-controls="vehiclesGroup">
                    <i class="fas fa-truck"></i> <span>Vehicles <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['vehicles']) ?>" id="vehiclesGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($vehicle_links as $vehicle => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $vehicle ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeUsers): ?>
            <!-- Users Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url(['users']) ?>" data-bs-toggle="collapse" href="#usersGroup" role="button" aria-expanded="false" aria-controls="usersGroup">
                    <i class="fas fa-users"></i> <span><?= lang('Users.usersModTitle') ?> <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse(['users']) ?>" id="usersGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($user_links as $user => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $user ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeReports): ?>
            <!-- Reports Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url($reports_sidebar_paths) ?>" data-bs-toggle="collapse" href="#reportsGroup" role="button" aria-expanded="<?= is_active_collapse($reports_sidebar_paths) ? 'true' : 'false' ?>" aria-controls="reportsGroup">
                    <i class="fas fa-chart-column"></i> <span>Reports <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse($reports_sidebar_paths) ? 'show' : '' ?>" id="reportsGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($report_links as $report => $url): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $report ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                        <?php if ($hr_report_links !== []): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url($hr_report_paths) ? 'active' : '' ?>"
                               data-bs-toggle="collapse"
                               href="#reportsHrGroup"
                               role="button"
                               aria-expanded="<?= is_active_collapse($hr_report_paths) ? 'true' : 'false' ?>"
                               aria-controls="reportsHrGroup">
                                <i class="fas fa-users"></i>
                                <span>HR <i class="fas fa-angle-down float-end"></i></span>
                            </a>
                            <div class="collapse <?= is_active_collapse($hr_report_paths) ? 'show' : '' ?>" id="reportsHrGroup">
                                <ul class="nav flex-column ps-3">
                                    <?php foreach ($hr_report_links as $label => $url): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                            <span><?= esc($label) ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

            <?php if ($canSeeAdminSettings || $canSeeTirePolicy): ?>
            <!-- Settings Group -->
            <li class="nav-item">
                <a class="nav-link <?= is_active_url($settings_paths) ? 'active' : '' ?>" data-bs-toggle="collapse" href="#settingsGroup" role="button" aria-expanded="false" aria-controls="settingsGroup">
                    <i class="fas fa-cog"></i> <span>Settings <i class="fas fa-angle-down float-end"></i></span>
                </a>
                <div class="collapse <?= is_active_collapse($settings_paths) ? 'show' : '' ?>" id="settingsGroup">
                    <ul class="nav flex-column px-0">
                        <?php foreach ($settings_links as $setting => $url): ?>
                        <?php if ($url === 'settings/tire-setting' ? $canSeeTirePolicy : $canSeeAdminSettings): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url([$url]) ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                <span><?= $setting ?></span>
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($canSeeAdminSettings): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url($payroll_settings_paths) ? 'active' : '' ?>" data-bs-toggle="collapse" href="#settingsPayrollGroup" role="button" aria-expanded="<?= is_active_collapse($payroll_settings_paths) ? 'true' : 'false' ?>" aria-controls="settingsPayrollGroup">
                                <span>Payroll <i class="fas fa-angle-down float-end"></i></span>
                            </a>
                            <div class="collapse <?= is_active_collapse($payroll_settings_paths) ? 'show' : '' ?>" id="settingsPayrollGroup">
                                <ul class="nav flex-column ps-3">
                                    <?php foreach ($payroll_settings_links as $label => $url): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                            <span><?= $label ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= is_active_url($general_settings_paths) ? 'active' : '' ?>" data-bs-toggle="collapse" href="#settingsGeneralGroup" role="button" aria-expanded="<?= is_active_collapse($general_settings_paths) ? 'true' : 'false' ?>" aria-controls="settingsGeneralGroup">
                                <span>General <i class="fas fa-angle-down float-end"></i></span>
                            </a>
                            <div class="collapse <?= is_active_collapse($general_settings_paths) ? 'show' : '' ?>" id="settingsGeneralGroup">
                                <ul class="nav flex-column ps-3">
                                    <?php foreach ($general_settings_links as $label => $url): ?>
                                    <li class="nav-item">
                                        <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                                            <span><?= $label ?></span>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </li>
            <?php endif; ?>

        </ul>
    </div>
</div>
