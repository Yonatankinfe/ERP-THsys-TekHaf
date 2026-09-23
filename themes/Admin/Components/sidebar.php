<?php

 $crm_links = [
    lang("Clients.clientTitle") => "customers",
    lang("Clients.newClient") => "customers/new",
    lang("Crm.afterSales") => "crm/aftersales"
];

// HR
 $hr_links = [
    lang("Hr.employeeTitle") => "hr/employees",
    lang("Hr.leavesTitle") => "hr/leaves",
    lang("Hr.jobsTitle") => "hr/jobs",
    lang("Hr.recruitmentsTitle") => "hr/recruitments",
    //lang('Hr.performancesTitle') => 'hr/performances',
    lang("Hr.trainingTitle") => "hr/trainings",
    lang("Hr.transfersTitle") => "hr/transfers",
    lang("Hr.personnelsTitle") => "hr/personnels",
    lang("Hr.grievancessTitle") => "hr/grievances",
    lang("Hr.disciplinesTitle") => "hr/disciplines",
    lang("Hr.promotionsTitle") => "hr/promotions",
    lang("Hr.exitTitle") => "hr/exits"
];

 $payroll_links = [
    lang("PayrollPeriods.payrollPeriodsTitle") => "payroll/periods",
    "Work Entries" => "payroll/work-entries",
    // 'Medical Excess' => 'payroll/medical-excess',
    "Loans" => "loans"
];

 $purchasing_links = [
    //'Dashboard' => 'purchasing',
    lang(
        "Purchasing.storeRequisitionsTitle"
    ) => "purchasing/store-requisitions",
    lang(
        "Purchasing.purchaseRequisitionsTitle"
    ) => "purchasing/purchase-requisitions",
    lang("Purchasing.purchaseOrdersTitle") => "purchasing/purchase-orders",
    lang(
        "Purchasing.goodsReceivingVouchersTitle"
    ) => "purchasing/goods-receiving",
    lang("Purchasing.storeIssueVouchersTitle") => "purchasing/store-issues",
    lang("Purchasing.suppliersTitle") => "purchasing/suppliers"
];

 $transactions_links = [
    lang("FinancialDocuments.quoteTitle") => "proformas",
    lang("FinancialDocuments.newQuote") => "proformas/new"
];

 $maintenance_links = [
    lang("Maintenance.maintenanceTitle") => "maintenance/requests",
    lang(
        "Maintenance.newMaintenanceRequestSidebarTitle"
    ) => "maintenance/requests/new"
];

 $inventory_links = [
    lang("Items.itemTitle") => "items",
    lang("Parts.partTitle") => "parts",
    lang("VehiclesIdentification.vehicleTitle") => "tractors",
    //lang('Items.warehouseLocationsTitle') => 'inventory/warehouse-locations',
    //lang('Inventory.stockTransferVoucherTitle') => 'inventory/stock-transfer',
    lang("Items.adjustmentTitle") => "items/adjustment"
];

 $vehicle_links = [
    lang("Vehicles.vehicleTitle") => "vehicles",
    lang("Vehicles.newVehicle") => "vehicles/new"
];

 $qpmmetric_links = [
    lang("Qpmmetrics.qpmmetricTitle") => "qpmmetrics",
    "New period" => "qpmmetrics/new"
];

 $user_links = [
    lang("Users.usersModTitle") => "users",
    "New user" => "users/new"
];

 $report_links = [
    "Reports snapshot" => "reports/snapshot",
    "Status reports" => "reports/status",
    "Proformas reports" => "reports/proformas",
    "Sales reports" => "reports/sales",
    lang("InventoryReports.pageTitle") => "reports/inventory",
    "Low stock items report" => "reports/inventory/low-stock-items",
    "Slow-moving / idle stock" => "reports/inventory/slow-moving-items",
    "Transaction history" => "reports/inventory/transaction-history",
    lang("MaintenanceReports.pageTitle") => "reports/maintenance",
    "Parts usage by vehicle" => "reports/maintenance/parts-usage-by-vehicle",
    "Documents reports" => "reports/documents",
    "Payroll reports" => "payroll/reports"
];

// Payroll
 $payroll_settings_links = [
    "Payroll vehicles" => "payroll/vehicles",
    "Payroll income tax rules" => "payroll/income-tax-rules",
    "Payroll benefit types" => "payroll/benefit-types",
    "Payroll deduction types" => "payroll/deduction-types",
    "Payroll provident fund plans" => "payroll/provident-fund-plans",
    "Payroll pension rules" => "payroll/pension-rules",
    "Salary settings" => "settings/job-settings"
];

 $payroll_settings_paths = array_values($payroll_settings_links);


// General
 $general_settings_links = [
    "Tax rates" => "settings/tax-rates",
    "Email" => "settings/email",
    "General" => "settings/general",
    "Consent" => "settings/consent",
    "Widgets" => "settings/widgets",
    "Users" => "settings/users",
    "User groups" => "settings/groups"
];

 $general_settings_paths = array_values($general_settings_links);


// Settings
 $settings_paths = [
    "Company" => "settings/company",
    "BSC" => "settings/bsc",
    "Document" => "settings/documents",
    "Item categories" => "items/categories",
    "Banks" => "settings/banks",
    "Departments" => "settings/departments",
    "Branches" => "settings/branches",
    "Predefined feedback" => "settings/predefined-feedback",

];

 $settings_paths = array_merge($settings_paths, $payroll_settings_paths, $general_settings_paths);



 $settings_links = [
    "Company" => "settings/company",
    //Bsc settings
    "BSC" => "settings/bsc",
    "Document" => "settings/documents",
    "Item categories" => "items/categories",
    "Banks" => "settings/banks",
    "Departments" => "settings/departments",
    "Branches" => "settings/branches",
    "Predefined feedback" => "settings/predefined-feedback",
];


 $documents_links = [
    "Documents" => "documents"
];
 $bsc_links = [
    "Bsc" => "Bsc"
];

// Define the array once at the top (OLD)
 $settings_urls = [
    "settings/company",
    "settings/banks",
    "settings/consent",
    "settings/departments",
    "settings/email",
    "settings/general",
    "settings/predefined-feedback",
    "settings/itemprices",
    "settings/pricelevels",
    "settings/job-settings",
    "settings/tax-rates",
    "settings/groups",
    "settings/users",
    "settings/widgets",
    "settings/standard-boms",
    "settings/warehouses/assignments",
    "payroll/vehicles",
    "payroll/income-tax-rules",
    "payroll/benefit-types",
    "payroll/deduction-types",
    "payroll/provident-fund-plans",
    "payroll/pension-rules"
];

?> 

<a class="px-3 d-block fs-3 text-light text-decoration-none me-0" href="<?= site_url(
    ADMIN_AREA
) ?>">
    <div class="site-stamp rounded d-inline-flex align-content-center justify-content-center">
        <?= substr(setting("Site.siteName") ?? "bonfire", 0, 1) ?>
    </div>
    <span class="site-name"><?= setting("Site.siteName") ?? "bonfire" ?></span>
</a>


<div class="pt-3">    
    
    <!-- Dashboard -->
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA)
                ? "active"
                : "" ?>" href="<?= site_url(ADMIN_AREA) ?>" title="<?= lang(
    "Bonfire.dashboard"
) ?>">
                <i class="fas fa-home"></i>
                <span><?= lang("Bonfire.dashboard") ?></span>
            </a>
        </li>
    </ul>
    


<?php if (isset($menu)): ?>
        <?php foreach ($menu->collections() as $collection): ?>
            <?php if ($collection->hasVisibleItems()): ?>
                <div>
                    <ul class="nav flex-column px-0 fd-none d-none">
                        <?php if ($collection->isCollapsible()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $collection->isActive()
                                    ? "active"
                                    : "" ?>" href="#">
                                    <?= $collection->icon ?>
                                    <span><?= $collection->title ?></span>
                                </a>
                            </li>
                            <ul class="nav subnav flex-column mb-2  <?= $collection->isActive()
                                ? "active"
                                : "flyout" ?>">
                                <li class="nav-item nav-title">
                                    <a class="nav-link">
                                        <?= $collection->title ?>
                                    </a>
                                </li>
                        <?php endif; ?>

                        <?php foreach ($collection->items() as $item): ?>
                            <?php if ($item->userCanSee()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= url_is(
                                        $item->url . "*"
                                    )
                                        ? "active"
                                        : "" ?>" href="<?= $item->url ?>">
                                        <?php if (
                                            !$collection->isCollapsible()
                                        ): ?>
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






<!-- My code start -->
<div>
    <ul class="nav flex-column px-0">

      <!-- CRM Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "customers"
            ]) ?>" data-bs-toggle="collapse" href="#crmGroup" role="button">
                <i class="fas fa-users"></i> <span>CRM<i class="fas fa-angle-down float-end"></i></span>
            </a>            
            <div class="collapse <?= is_active_collapse([
                "customers"
            ]) ?>" id="crmGroup">
                <ul class="nav flex-column px-0">
                    <?php foreach ($crm_links as $crm => $url): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                            ? "active"
                            : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                            <span><?= $crm ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </li>


      <!-- HR Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "hr"
            ]) ?>" data-bs-toggle="collapse" href="#hrGroup" role="button">
                <i class="fas fa-id-card"></i> <span>HR<i class="fas fa-angle-down float-end"></i></span>
            </a>            
            <div class="collapse <?= is_active_collapse([
                "hr"
            ]) ?>" id="hrGroup">
                <ul class="nav flex-column px-0">
                    <?php foreach ($hr_links as $hr => $url): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                            ? "active"
                            : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                            <span><?= $hr ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </li>        

        <!-- Payroll Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "payroll/periods",
                "payroll/work-entries",
                "loans"
            ]) ?>" data-bs-toggle="collapse" href="#payrollGroup" role="button">
                <i class="fas fa-money-check-alt"></i> <span>Payroll<i class="fas fa-angle-down float-end"></i></span>
            </a>            
            <div class="collapse <?= is_active_collapse([
                "payroll/periods",
                "payroll/work-entries",
                "loans"
            ]) ?>" id="payrollGroup">
                <ul class="nav flex-column px-0">
                    <?php foreach ($payroll_links as $payroll => $url): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                            ? "active"
                            : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                            <span><?= $payroll ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </li>        

        <!-- Transactions Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "proformas",
                "sales-invoices"
            ]) ?>" data-bs-toggle="collapse" href="#transactionsGroup" role="button">
                <i class="fas fa-credit-card"></i> <span>Transactions <i class="fas fa-angle-down float-end"></i></span>
            </a>

                <div class="collapse <?= is_active_collapse([
                    "proformas",
                    "sales-invoices"
                ]) ?>" id="transactionsGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_url([
                            "proformas"
                        ]) ?>" href="<?= site_url(
    ADMIN_AREA . "/proformas"
) ?>">
                            <span><?= lang(
                                "FinancialDocuments.quoteTitle"
                            ) ?></span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url(
                            ADMIN_AREA . "/proformas/new"
                        ) ?>">
                            <span><?= lang(
                                "FinancialDocuments.newQuote"
                            ) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_url([
                            "sales-invoices"
                        ]) ?>" href="<?= site_url(
    ADMIN_AREA . "/sales-invoices"
) ?>">
                            <span><?= lang(
                                "FinancialDocuments.salesInvoiceTitle"
                            ) ?></span>
                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link" href="<?= site_url(
                            ADMIN_AREA . "/sales-invoices/new"
                        ) ?>">
                            <span><?= lang(
                                "FinancialDocuments.newSalesInvoice2"
                            ) ?></span>
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>


        <!-- Purchasing Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "purchasing"
            ]) ?>" data-bs-toggle="collapse" href="#purchasingGroup" role="button">
                <i class="fas fa-credit-card"></i> <span>Purchasing<i class="fas fa-angle-down float-end"></i></span>
            </a>            
            <div class="collapse <?= is_active_collapse([
                "purchasing"
            ]) ?>" id="purchasingGroup">
                <ul class="nav flex-column px-0">
                    <?php foreach ($purchasing_links as $purchasing => $url): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                            ? "active"
                            : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                            <span><?= $purchasing ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </li> 



        <!-- Maintenance Group -->
        <li class="nav-item">
        <a class="nav-link <?= is_active_url([
            "maintenance"
        ]) ?>" data-bs-toggle="collapse" href="#maintenanceGroup" role="button" aria-expanded="false" aria-controls="maintenanceGroup">
        <i class="fas fa-wrench"></i> <span><?= lang(
            "Maintenance.maintenanceTitle"
        ) ?>
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse <?= is_active_collapse([
            "maintenance"
        ]) ?>" id="maintenanceGroup">
        <ul class="nav flex-column px-0">
            <?php foreach (
                $maintenance_links
                as $maintenance => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                        ? "active"
                        : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                        <span><?= $maintenance ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Documents Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url(["documents"]) ?>" href="<?= site_url(
    ADMIN_AREA . "/documents"
) ?>">
                <i class="fas fa-folder-open"></i><span>Documents</span>
            </a>
        </li>

        <!-- BSC Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url(["bsc", "hr/bsc"]) ?>" href="<?= site_url(ADMIN_AREA . "/hr/bsc") ?>">
                <i class="fas fa-chart-line"></i><span>BSC</span>
            </a>
        </li>

        <!-- Qpmmetrics Group -->
        <li class="nav-item d-none">
        <a class="nav-link <?= is_active_url([
            "qpmmetrics"
        ]) ?>" data-bs-toggle="collapse" href="#qpmmetricsGroup" role="button" aria-expanded="false" aria-controls="qpmmetricsGroup">
        <i class="fas fa-tachometer"></i> <span>QPM metrics
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse <?= is_active_collapse([
            "qpmmetrics"
        ]) ?>" id="qpmmetricsGroup">
        <ul class="nav flex-column px-0">
            <?php foreach (
                $qpmmetric_links
                as $qpmmetric => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                        ? "active"
                        : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                        <span><?= $qpmmetric ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Inventory Group -->
        <li class="nav-item">
            <a class="nav-link <?= is_active_url([
                "items",
                "parts",
                "tractors"
            ]) ?>" data-bs-toggle="collapse" href="#inventoryGroup" role="button">
                <i class="fas fa-cube"></i> <span>Inventory
                <i class="fas fa-angle-down float-end"></i></span>
            </a>
            <div class="collapse <?= is_active_collapse([
                "items",
                "parts",
                "tractors"
            ]) ?>" id="inventoryGroup">
                <ul class="nav flex-column px-0">

                <?php foreach ($inventory_links as $inventory => $url): ?>  
                    <li class="nav-item">
                        <a class="nav-link <?= is_active_url([
                            "$url"
                        ]) ?>" href="<?= site_url(ADMIN_AREA . "/" . $url) ?>">
                        <span><?= $inventory ?></span>
                        </a>
                    </li>
            <?php endforeach; ?>                    
                   
                </ul>
            </div>
        </li>

        <!-- Vehicles Group -->
        <li class="nav-item">
        <a class="nav-link <?= is_active_url([
            "vehicles"
        ]) ?>" data-bs-toggle="collapse" href="#vehiclesGroup" role="button" aria-expanded="false" aria-controls="vehiclesGroup">
        <i class="fas fa-truck"></i> <span>Vehicles
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse <?= is_active_collapse([
            "vehicles"
        ]) ?>" id="vehiclesGroup">
        <ul class="nav flex-column px-0">
            <?php foreach (
                $vehicle_links
                as $vehicle => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                        ? "active"
                        : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                        <span><?= $vehicle ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Users Group -->
        <li class="nav-item">
        <a class="nav-link <?= is_active_url([
            "users"
        ]) ?>" data-bs-toggle="collapse" href="#usersGroup" role="button" aria-expanded="false" aria-controls="usersGroup">
        <i class="fas fa-users"></i> <span><?= lang("Users.usersModTitle") ?>
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse <?= is_active_collapse([
            "users"
        ]) ?>" id="usersGroup">
        <ul class="nav flex-column px-0">
            <?php foreach (
                $user_links
                as $user => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                        ? "active"
                        : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                        <span><?= $user ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Reports Group -->
        <li class="nav-item">
        <a class="nav-link <?= is_active_url([
            "reports",
            "status-reports",
            "reports/snapshot",
            "reports/status",
            "reports/proformas",
            "reports/sales",
            "reports/inventory",
            "reports/maintenance",
            "payroll/reports"
        ]) ?>" data-bs-toggle="collapse" href="#reportsGroup" role="button" aria-expanded="false" aria-controls="reportsGroup">
        <i class="fas fa-chart-column"></i> <span>Reports
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        
        <div class="collapse <?= is_active_collapse([
            "reports",
            "status-reports",
            "proforma-reports",
            "reports/snapshot",
            "reports/status",
            "reports/proformas",
            "reports/sales",
            "reports/inventory",
            "reports/maintenance",
            "payroll/reports"
        ]) ?>" id="reportsGroup">

        <ul class="nav flex-column px-0">
            <?php foreach (
                $report_links
                as $report => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . "/" . $url)
                        ? "active"
                        : "" ?>" href="<?= site_url(
    ADMIN_AREA . "/" . $url
) ?>">
                        <span><?= $report ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Settings Group -->
        <li class="nav-item">
        <a class="nav-link <?= is_active_url(
            $settings_paths
        ) ?>" data-bs-toggle="collapse" href="#settingsGroup" role="button" aria-expanded="false" aria-controls="settingsGroup">

        <i class="fas fas fa-cog"></i> <span>Settings
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        
         <div class="collapse <?= is_active_collapse(
             $settings_paths
         ) ?>" id="settingsGroup">            
        <ul class="nav flex-column px-0">

            <?php foreach (
                $settings_links
                as $setting => $url
            ): ?>  <li class="nav-item">
                    <a class="nav-link <?= is_active_url([
                        "$url"
                    ]) ?>" href="<?= site_url(ADMIN_AREA . "/" . $url) ?>">
                        <span><?= $setting ?></span>
                    </a>
                </li>
            <?php endforeach; ?>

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


        </ul>
        </div>
        </li>        

</ul>
</div>
               
<!-- My code end -->
   
</div> 