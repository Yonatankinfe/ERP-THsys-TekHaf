<?php
namespace Config;
use Bonfire\Auth\Config\AuthGroups as BonfireAuthGroups;
use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends BonfireAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = "user";
    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        "superadmin" => [
            "title" => "Super Admin",
            "description" => "Complete control of the site.",
        ],
        "admin" => [
            "title" => "Admin",
            "description" => "Day to day administrators of the site.",
        ],
        "developer" => [
            "title" => "Developer",
            "description" => "Site programmers.",
        ],
        "user" => [
            "title" => "User",
            "description" =>
                "Has basic access to system features, such as viewing and editing their own profile information.",
        ],
        "beta" => [
            "title" => "Beta User",
            "description" => "Has access to beta-level features.",
        ],
        "employee_user" => [
            "title" => "Employee",
            "description" =>
                "Regular employee with limited access to assigned tasks and information.",
        ],
        "manager" => [
            "title" => "Manager",
            "description" =>
                "Access to manage teams, assign tasks, review performance, and approve budgets.",
        ],
        "salesrepresentative" => [
            "title" => "Sales Representative",
            "description" =>
                "Access to customer relationship management (CRM) tools, sales pipeline management, and reporting.",
        ],
        "customersupport" => [
            "title" => "Customer Support",
            "description" =>
                "Access to customer support tickets, knowledge base, and communication tools.",
        ],
        "marketing" => [
            "title" => "Marketing Manager (Old)",
            "description" =>
                "Have access to CRM tools, sales reports, and marketing resources. They can update and manage customer data, track lead generation efforts, and access analytics relevant to customer engagement. Their permissions focus on customer interaction data rather than internal operations.",
        ],
        "marketing_manager" => [
            "title" => "Marketing Manager",
            "description" =>
                "Have access to CRM tools, sales reports, and marketing resources. They can update and manage customer data, track lead generation efforts, and access analytics relevant to customer engagement. Their permissions focus on customer interaction data rather than internal operations.",
        ],
        "senior_marketing_dev" => [
            "title" => "Senior Marketing Development",
            "description" =>
                "Oversees market expansion strategies, analyzes sales performance, and manages high-level client and quote data.",
        ],
        "after_sales" => [
            "title" => "After Sales",
            "description" =>
                "The After Sales team is responsible for providing post-sale customer support, handling service requests, managing warranties and repairs, ensuring customer satisfaction, and maintaining ongoing customer relationships.",
        ],
        "financemanager" => [
            "title" => "Finance Manager",
            "description" =>
                "Manage financial records, budgets, billing information, and reporting. They have permissions to access and manage financial data, create invoices, process payments, and handle account-related tasks.",
        ],
        "finance" => [
            "title" => "Finance Officer",
            "description" =>
                "Access to prepare and examine financial records, ensure accuracy and compliance with laws and regulations, manage budgets and financial forecasting, perform audits and analyze financial data, handle tax returns and tax planning, monitor accounts payable and receivable, reconcile bank statements, advise on cost reduction and profitability, prepare financial reports and statements, ensure timely financial transactions.",
        ],
        "finance_payroll" => [
            "title" => "Finance Payroll",
            "description" =>
                "Processes payroll, manages employee salary information, and handles tax deductions.",
        ],
        "senior_finance_officer" => [
            "title" => "Senior Finance Officer",
            "description" =>
                "Handles finance operations with broader responsibilities, including payroll processing and reporting.",
        ],
        "junior_finance_officer" => [
            "title" => "Junior Finance Officer",
            "description" =>
                "Supports finance operations with limited responsibilities and restricted access compared to senior roles.",
        ],
        "procurement" => [
            "title" => "Procurement",
            "description" =>
                "The Procurement team is responsible for managing and overseeing the sourcing, purchasing, and vendor management processes.",
        ],
        "procurement_manager" => [
            "title" => "Procurement Manager",
            "description" =>
                "The Procurement team is responsible for managing and overseeing the sourcing, purchasing, and vendor management processes.",
        ],
        "procurement_officer" => [
            "title" => "Procurement Officer",
            "description" =>
                "Manages the day-to-day sourcing, purchasing, and vendor relationships under the direction of a manager.",
        ],
        "humanresources" => [
            "title" => "Human Resources",
            "description" =>
                "Have access to personnel data, including employee records, onboarding, and performance management tools. HR users manage sensitive information related to employees and work closely with management to support hiring, training, and employee engagement efforts.",
        ],
        "hr_manager" => [
            "title" => "Human Resources (HR) Manager",
            "description" =>
                "Have access to personnel data, including employee records, onboarding, and performance management tools. HR users manage sensitive information related to employees and work closely with management to support hiring, training, and employee engagement efforts.",
        ],
        "hr_payroll" => [
            "title" => "HR Payroll Officer",
            "description" =>
                "Can process salaries but has no access to employee disciplinary records.",
        ],
        "management" => [
            "title" => "General Management (old)",
            "description" =>
                "Company-wide decision-making, overseeing departments, and high-level reporting.",
        ],
        "general_management" => [
            "title" => "General Management",
            "description" =>
                "Company-wide decision-making, overseeing departments, and high-level reporting.",
        ],
        "general_manager" => [
            "title" => "General Manager",
            "description" =>
                "Access to manage teams, assign tasks, review performance, and approve budgets.",
        ],
        "maintenance_manager" => [
            "title" => "Maintenance Manager",
            "description" =>
                "Oversees all maintenance activities for the companys vehicles and equipment. This role involves scheduling preventive maintenance, managing the maintenance budget, leading the team of mechanics, and ensuring that all work is completed efficiently and to a high standard. The manager is responsible for developing and implementing maintenance strategies to extend the lifespan of assets, minimize operational disruptions, and maintain compliance with safety and environmental regulations.",
        ],
        "maintenance_officer" => [
            "title" => "Maintenance Officer",
            "description" =>
                "Provides administrative and operational support to the Maintenance Manager. This role is responsible for the logistical aspects of maintenance, including creating and scheduling maintenance activities, assigning tasks to mechanics, and tracking progress. The officer helps to ensure all maintenance-related records are accurate and up-to-date, but does not perform hands-on mechanical repairs or diagnostics.",
        ],
        "maintenance_team_manager" => [
            "title" => "Maintenance Team Manager",
            "description" =>
                "Directly supervises and coordinates the daily activities of the maintenance team, including mechanics and technicians. This role involves assigning tasks, monitoring workflow, ensuring adherence to schedules, and upholding high standards of workmanship and safety. The manager provides technical guidance, resolves immediate operational issues, and acts as the primary point of communication between the maintenance crew and the broader management team.",
        ],
        "maintenance_team_leader" => [
            "title" => "Maintenance Team Leader",
            "description" => "Follow-up mechanic.",
        ],
        "mechanic" => [
            "title" => "Mechanic",
            "description" =>
                "Responsible for the maintenance, repair, and diagnostics of the company fleet of vehicles and equipment. This role involves performing routine inspections, troubleshooting technical issues, and executing necessary repairs to ensure all assets are in optimal working condition. The mechanic works to minimize downtime, ensure compliance with safety standards, and maintain accurate service records. The role requires a strong understanding of mechanical, electrical, and hydraulic systems.",
        ],
        "transport_operation_manager" => [
            "title" => "Transport Operations Manager",
            "description" =>
                "Responsible for overseeing and optimizing the entire transport and logistics function of the company. This role involves strategic planning, fleet management, cost control, and ensuring compliance with industry regulations. The manager works closely with drivers, maintenance teams, and senior management to ensure efficient, safe, and cost-effective transport operations.",
        ],
        "transport_operation_officer" => [
            "title" => "Transport Operations Officer",
            "description" =>
                "Responsible for overseeing and managing daily transport operations, ensuring efficient vehicle utilization, and maintaining compliance with company policies and regulations. This role involves coordinating vehicle dispatch, monitoring fleet performance, tracking fuel consumption, and ensuring timely maintenance to minimize downtime. The officer works closely with drivers, mechanics, and management to optimize transport efficiency while maintaining safety and cost-effectiveness.",
        ],
        "store_keeper" => [
            "title" => "Store Keeper",
            "description" =>
                "The Store Keeper team is responsible for managing inventory, receiving and inspecting incoming goods, maintaining accurate stock records, organizing storage, and ensuring the timely issuance and distribution of materials.",
        ],
        "store_controller" => [
            "title" => "Store Controller",
            "description" =>
                "The Store Controller team is responsible for overseeing inventory accuracy through regular audits, analyzing stock levels to prevent shortages or overstocking, reconciling physical counts with system records, and optimizing warehouse workflows to ensure efficient supply chain operations.",
        ],
        "auditor" => [
            "title" => "Internal Auditor",
            "description" =>
                "Provides independent oversight, ensuring financial integrity, regulatory compliance, and system-wide data accuracy through read-only access.",
        ],
    ];
    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        "admin.access" => "Can access the sites admin area",
        "admin.settings" => "Can access the main site settings",
        "groups.settings" => "Can access the groups settings",
        "groups.edit" => "Can edit existing user groups",
        "users.list" => "Can view a list of users in the system",
        "users.manage-admins" => "Can manage other admins",
        "users.view" => "Can view user details",
        "users.create" => "Can create new non-admin users",
        "users.edit" => "Can edit existing non-admin users",
        "users.delete" => "Can delete existing non-admin users",
        "users.settings" => "Can manage User settings in admin area",
        "beta.access" => "Can access beta-level features",
        "site.viewOffline" => 'Can view the site even when in "offline" mode',
        "widgets.settings" => "Can view the settings for site Widgets",
        "consent.settings" => "Can view the settings for the Consent module",
        "recycler.view" => "Can view the Recycler area",
        "logs.view" => "Can view the logs",
        "logs.manage" => "Can manage the logs",
        "me.edit" => "Can edit user's own settings",
        "me.security" => "Can change user's own password",
        
        /*
        |--------------------------------------------------------------------------
        | Employees Permissions
        |--------------------------------------------------------------------------
        | These are permissions for managing the employees, including creation,
        | editing, and approval/rejection workflows.
        */
        "employees.list" => "Can view list of employees",
        "employees.all_access" =>
            "Can view all employees across the entire system (Super View)",
        "employees.view" => "Can view employees details",
        "employees.create" => "Can create new employees",
        "employees.edit" => "Can edit existing employees",
        "employees.edit.restricted_fields" =>
            "Can edit restricted employee fields (hire date, salary, employment & pension status)",
        "employees.delete" => "Can delete existing employees",
        "employees.settings" => "Can manage employees settings in admin area",
        "grievances.list" => "Can view list of grievance",
        "grievances.all_access" =>
            "Can view all grievance across the entire system (Super View)",
        "grievances.view" => "Can view grievance details",
        "grievances.create" => "Can create new grievance",
        "grievances.edit" => "Can edit existing grievance",
        "grievances.delete" => "Can delete existing grievance",
        "grievances.settings" => "Can manage grievance settings in admin area",
        "performances.list" => "Can view list of performances",
        "performances.all_access" =>
            "Can view all performances across the entire system (Super View)",
        "performances.view" => "Can view performance details",
        "performances.create" => "Can create new performance",
        "performances.edit" => "Can edit existing performance",
        "performances.delete" => "Can delete existing performances",
        "performances.settings" =>
            "Can manage performance settings in admin area",
        "personnels.list" => "Can view list of Personnel requests",
        "personnels.all_access" =>
            "Can view all Personnel requests across the entire system (Super View)",
        "personnels.view" => "Can view Personnel requests details",
        "personnels.create" => "Can create new Personnel requests",
        "personnels.edit" => "Can edit existing Personnel requests",
        "personnels.delete" => "Can delete existing Personnel requests",
        "personnels.settings" =>
            "Can manage Personnel requests settings in admin area",
        "jobs.list" => "Can view list of Jobs",
        "jobs.all_access" =>
            "Can view all jobs across the entire system (Super View)",
        "jobs.view" => "Can view Jobs details",
        "jobs.create" => "Can create new Jobs",
        "jobs.edit" => "Can edit existing Jobs",
        "jobs.delete" => "Can delete existing Jobs",
        "jobs.settings" => "Can manage Jobs settings in admin area",
        "positions.list" => "Can view positions list",
        "positions.view" => "Can view position details",
        "positions.create" => "Can create positions",
        "positions.edit" => "Can edit positions",
        "positions.delete" => "Can delete positions",
        "positions.export" => "Can export positions",
        "recruitment.list" => "Can view list of Recruitment",
        "recruitment.all_access" =>
            "Can view all Recruitment across the entire system (Super View)",
        "recruitment.view" => "Can view Recruitment details",
        "recruitment.create" => "Can create new Recruitment",
        "recruitment.edit" => "Can edit existing Recruitment",
        "recruitment.delete" => "Can delete existing Recruitment",
        "recruitment.settings" =>
            "Can manage Recruitment settings in admin area",
        "leaves.list" => "Can view list of Leave",
        "leaves.all_access" =>
            "Can view all leaves across the entire system (Super View)",
        "leaves.view" => "Can view Leave details",
        "leaves.create" => "Can create new Leave",
        "leaves.edit" => "Can edit existing Leave",
        "leaves.delete" => "Can delete existing Leave",
        "leaves.settings" => "Can manage Leave settings in admin area",
        //
        "transfers.list" => "Can view list of transfer request",
        "transfers.all_access" =>
            "Can view all transfer across the entire system (Super View)",
        "transfers.view" => "Can view transfer request details",
        "transfers.create" => "Can create new transfer",
        "transfers.edit" => "Can edit existing transfer",
        "transfers.delete" => "Can delete existing transfer",
        "transfers.settings" => "Can manage transfer settings in admin area",
        "transfers.approve" => "Can approve transfer transfer",
        "disciplines.list" => "Can view list of discipline",
        "disciplines.all_access" =>
            "Can view all discipline across the entire system (Super View)",
        "disciplines.view" => "Can view discipline details",
        "disciplines.create" => "Can create new discipline",
        "disciplines.edit" => "Can edit existing discipline",
        "disciplines.delete" => "Can delete existing discipline",
        "disciplines.settings" =>
            "Can manage discipline settings in admin area",
        "exits.list" => "Can list exit requests",
        "exits.all_access" =>
            "Can view all exits across the entire system (Super View)",
        "exits.view" => "Can view exit requests",
        "exits.create" => "Can create exit requests",
        "exits.edit" => "Can edit exit requests",
        "exits.review" =>
            "Can review exit requests and view internal workflow details",
        "exits.clearance" =>
            "Can manage exit clearance workflow and certificates",
        "exits.exit_interview" => "Can conduct and save exit interviews",
        "exits.clearance_templates" => "Can manage clearance templates",
        "exits.exit_profile" =>
            "Can view exit profile and related employee summaries",
        "exits.approve" => "Can review/approve/reject exit requests",
        "exits.terminate_employee" => "Can select and terminate employees",
        "exits.terminate_employee" => "Can select and terminate employees",
        "trainings.list" => "Can view list of trainings",
        "trainings.all_access" =>
            "Can view all trainings across the entire system (Super View)",
        "trainings.view" => "Can view training details",
        "trainings.create" => "Can create new training",
        "trainings.edit" => "Can edit existing training",
        "trainings.delete" => "Can delete existing training",
        "trainings.settings" => "Can manage training settings in admin area",
        "trainings.approve" => "Can approve training settings in admin area",
        /*

        |--------------------------------------------------------------------------

        | Payroll Permissions

        |--------------------------------------------------------------------------

        | These are permissions for managing the payroll, including creation,

        | editing, and approval/rejection workflows.

        */ 

        'payroll.list'          => 'Can view list of payroll',

        'payroll.all_access'   => 'Can view all payroll across the entire system (Super View)',

        'payroll.view'          => 'Can view payroll details',

        'payroll.create'        => 'Can create new payroll',

        'payroll.edit'          => 'Can edit existing payroll',

        'payroll.delete'        => 'Can delete existing payroll',

        'payroll.settings'      => 'Can manage payroll settings in admin area',

        'payroll.approve'       => 'Can approve payroll',

        'payroll.reject'        => 'Can reject payroll',
        'payroll.generate'      => 'Can generate payroll sheets',
        'payroll.regenerate'    => 'Can regenerate payroll sheets',
        'payroll.export'        => 'Can export payroll reports and sheets',
        'payroll.verify'        => 'Can verify payroll sheets',
        'payroll.mark_paid'     => 'Can mark payroll sheets as paid',
        'payroll.bulk_actions'  => 'Can perform bulk actions on payroll sheets',

        'payroll.generate'      => 'Can generate payroll sheets',

        'payroll.regenerate'    => 'Can regenerate payroll sheets',

        'payroll.export'        => 'Can export payroll reports and sheets',

        'payroll.verify'        => 'Can verify payroll sheets',

        'payroll.mark_paid'     => 'Can mark payroll sheets as paid',

        'payroll.bulk_actions'  => 'Can perform bulk actions on payroll sheets',

        /*
        |--------------------------------------------------------------------------
        | Benefits Permissions
        |--------------------------------------------------------------------------
        | These are permissions for managing the benefits, including creation,
        | editing, and deletion.
        */ 
        'benefits.list'          => 'Can view list of benefits',
        'benefits.all_access'    => 'Can view all benefits across the entire system (Super View)',
        'benefits.view'          => 'Can view benefits details',
        'benefits.create'        => 'Can create new benefits',
        'benefits.edit'          => 'Can edit existing benefits',
        'benefits.delete'        => 'Can delete existing benefits',
        'benefits.settings'      => 'Can manage benefits settings in admin area',

        /*
|--------------------------------------------------------------------------
| Clients Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the clients, including creation,
| editing, and approval/rejection workflows.
*/
        "clients.list" => "Can view a list of clients in the system",
        "clients.all_access" =>
            "Can view all clients across the entire system (Super View)",
        "clients.view" => "Can view client details",
        "clients.create" => "Can create new client",
        "clients.edit" => "Can edit existing client",
        "clients.delete" => "Can delete existing clients",
        "clients.settings" => "Can manage clients settings in admin area",
        // Departments module related permissions:
        "departments.list" => "Can view list of departments",
        "departments.view" => "Can view departments details",
        "departments.create" => "Can create new departments",
        "departments.edit" => "Can edit existing departments",
        "departments.delete" => "Can delete existing departments",
        "departments.settings" =>
            "Can manage departments settings in admin area",
        // Branches module related permissions:
        "branches.list" => "Can view list of branches",
        "branches.view" => "Can view branches details",
        "branches.create" => "Can create new branches",
        "branches.edit" => "Can edit existing branches",
        "branches.delete" => "Can delete existing branches",
        "branches.settings" => "Can manage branches settings in admin area",
        // Quality Performance Measurement (QPM) items module related permissions:
        "qpmitems.list" =>
            "Can view list of quality performance measurement (QPM) items",
        "qpmitems.view" =>
            "Can view quality qerformance measurement (QPM) item details",
        "qpmitems.create" =>
            "Can create new quality performance measurement (QPM) item",
        "qpmitems.edit" =>
            "Can edit existing quality performance measurement (QPM) item",
        "qpmitems.delete" =>
            "Can delete existing quality performance measurement (QPM) item",
        "qpmitems.settings" =>
            "Can manage quality performance measurement (QPM) item settings in admin area",
        // Quality Performance Measurement (QPM) metrics module related permissions:
        "qpmmetrics.list" =>
            "Can view list of quality performance measurement (QPM) qpmmetrics",
        "qpmmetrics.view" =>
            "Can view quality qerformance measurement (QPM) qpmmetric details",
        "qpmmetrics.create" =>
            "Can create new quality performance measurement (QPM) metric",
        "qpmmetrics.edit" =>
            "Can edit existing quality performance measurement (QPM) metric",
        "qpmmetrics.delete" =>
            "Can delete existing quality performance measurement (QPM) metric",
        "qpmmetrics.settings" =>
            "Can manage quality performance measurement (QPM) metric settings in admin area",
        // Quality Performance Measurement (QPM) metrics module related permissions:
        "qpmmeasurements.list" =>
            "Can view list of quality performance measurement (QPM) measurements",
        "qpmmeasurements.view" =>
            "Can view quality qerformance measurement (QPM) measurements details",
        "qpmmeasurements.create" =>
            "Can create new quality performance measurement (QPM) measurements",
        "qpmmeasurements.edit" =>
            "Can edit existing quality performance measurement (QPM) measurements",
        "qpmmeasurements.delete" =>
            "Can delete existing quality performance measurement (QPM) measurements",
        "qpmmeasurements.settings" =>
            "Can manage quality performance measurement (QPM) measurements settings in admin area",
        // Inventory (items) module related permissions:
        "items.list" => "Can view list of inventory items",
        "items.view" => "Can view inventory items details",
        "items.create" => "Can create new inventory item",
        "items.edit" => "Can edit existing inventory items",
        "items.delete" => "Can delete existing inventory items",
        "items.settings" => "Can manage inventory items settings in admin area",
        // Inventory (Parts) module related permissions:
        "parts.list" => "Can view list of parts",
        "parts.view" => "Can view parts details",
        "parts.create" => "Can create new parts",
        "parts.edit" => "Can edit existing parts",
        "parts.delete" => "Can delete existing parts",
        "parts.settings" => "Can manage parts settings in admin area",
        // Sales representatives module related permissions:
        "salesrepresentatives.list" => "Can view list of sales representatives",
        "salesrepresentatives.view" => "Can view sales representatives details",
        "salesrepresentatives.create" => "Can create new sales representative",
        "salesrepresentatives.edit" =>
            "Can edit existing sales representatives",
        "salesrepresentatives.delete" =>
            "Can delete existing sales representatives",
        "salesrepresentatives.settings" =>
            "Can manage sales representatives settings in admin area",
        // Regions module related permissions:
        "regions.list" => "Can view list of regions",
        "regions.view" => "Can view regions details",
        "regions.create" => "Can create new regions",
        "regions.edit" => "Can edit existing regions",
        "regions.delete" => "Can delete existing regions",
        "regions.settings" => "Can manage regions settings in admin area",
        // Predefined feedback module related permissions:
        "predefinedfeedback.list" => "Can view list of predefined feedback",
        "predefinedfeedback.view" => "Can view predefined feedback details",
        "predefinedfeedback.create" => "Can create new predefined feedback",
        "predefinedfeedback.edit" => "Can edit existing predefined feedback",
        "predefinedfeedback.delete" =>
            "Can delete existing predefined feedback",
        "predefinedfeedback.settings" =>
            "Can manage predefined feedback settings in admin area",
        // Status module related permissions:
        "statustracker.list" => "Can view list of status tracker",
        "statustracker.view" => "Can view status tracker details",
        "statustracker.create" => "Can create new status tracker",
        "statustracker.edit" => "Can edit existing status tracker",
        "statustracker.delete" => "Can delete existing status tracker",
        "statustracker.settings" =>
            "Can manage status tracker settings in admin area",
        // Reports module related permissions:
        "reports.list" => "Can view list of reports",
        "reports.all_access" =>
            "Can view all reports across the entire system (Super View)",
        "reports.settings" => "Can manage reports settings in admin area",
        "reports.proformas_over_time" =>
            "Can view reports of Proformas over time in admin area",
        "reports.sales_over_time" =>
            "Can view reports of Sales over time in admin area",
        "reports.leads_by_region" =>
            "Can view reports of Customer lead by regions in admin area",
        "reports.lead_interests_tractors" =>
            "Can view reports of Top customer lead interests by tractors in admin area",
        "reports.lead_interests_implements" =>
            "Can view reports of Top customer lead interests by implements in admin area",
        "reports.sales_agent_status" =>
            "Can view reports of Customer lead by sales agent in admin area",
        "reports.lead_item_interests" =>
            "Can view reports of Customer lead item interests in admin area",
        // Status reports module related permisions:
        "statusreports.list" => "Can view list of status reports",
        "statusreports.all_access" =>
            "Can view all status reports across the entire system (Super View)",
        "statusreports.settings" =>
            "Can manage status reports settings in admin area",
        // Quotes module related permissions:
        "quotes.list" => "Can view list of quotes",
        "quotes.all_access" =>
            "Can view all quotes across the entire system (Super View)",
        "quotes.view" => "Can view quote details",
        "quotes.create" => "Can create new quote",
        "quotes.edit" => "Can edit existing quote",
        "quotes.delete" => "Can delete existing quote",
        "quotes.settings" => "Can manage quotes settings in admin area",
        "quotes.approve" => "Can approve the quote",
        // Sales invoices module related permissions:
        "salesinvoices.list" => "Can view list of sales invoices",
        "salesinvoices.all_access" =>
            "Can view all sales invoices across the entire system (Super View)",
        "salesinvoices.view" => "Can view sales invoice details",
        "salesinvoices.create" => "Can create new sales invoice",
        "salesinvoices.edit" => "Can edit existing sales invoice",
        "salesinvoices.delete" => "Can delete existing sales invoice",
        "salesinvoices.settings" =>
            "Can manage sales invoices settings in admin area",
        "salesinvoices.approve" => "Can approve the sales invoice",
        // Banks module related permissions:
        "banks.list" => "Can view list of banks",
        "banks.view" => "Can view banks details",
        "banks.create" => "Can create new banks",
        "banks.edit" => "Can edit existing banks",
        "banks.delete" => "Can delete existing banks",
        "banks.settings" => "Can manage banks settings in admin area",
        // vehicle identification module related permissions:
        "vehicleidentification.list" =>
            "Can view list of vehicle identification",
        "vehicleidentification.view" =>
            "Can view vehicle identification details",
        "vehicleidentification.create" =>
            "Can create new vehicle identification",
        "vehicleidentification.edit" =>
            "Can edit existing vehicle identification",
        "vehicleidentification.delete" =>
            "Can delete existing vehicle identification",
        "vehicleidentification.settings" =>
            "Can manage vehicle identification settings in admin area",
        // Tax rates module related permissions:
        "taxrates.list" => "Can view list of tax rates",
        "taxrates.view" => "Can view tax rates details",
        "taxrates.create" => "Can create new tax rates",
        "taxrates.edit" => "Can edit existing tax rates",
        "taxrates.delete" => "Can delete existing tax rates",
        "taxrates.settings" => "Can manage tax rates settings in admin area",
        // Quote reports module related permissions:
        "quotereports.list" => "Can view list of proforma reports",
        "quotereports.all_access" =>
            "Can view all proforma reports across the entire system (Super View)",
        "quotereports.settings" =>
            "Can manage proforma reports settings in admin area",
        "quotereports.proformas_over_time" =>
            "Can view reports of Proformas over time in admin area",
        "quotereports.top_performing_products_by_revenue_potential" =>
            "Can view reports of top-performing products/services by revenue potential in admin area",
        "quotereports.proforma_invoices_generated_by_each_user" =>
            "Can view reports of proforma invoices generated by each user in admin area",
        "quotereports.monthly_comparisons_of_proforma_invoice_generation" =>
            "Can view monthly comparisons of proforma invoice generation reports in admin area",
        "quotereports.top_performing_products_by_category" =>
            "Can view top-performing products/services by category report in admin area",
        "quotereports.customer_segmentation_report" =>
            "Can view customer segmentation report report in admin area",
        // Sales reports module related permissions:
        "salesreports.list" => "Can view list of sales reports",
        "salesreports.all_access" =>
            "Can view all sales reports across the entire system (Super View)",
        "salesreports.settings" =>
            "Can manage sales reports settings in admin area",
        // Vehicles module related permissions:
        "vehicles.list" => "Can view list of vehicles",
        "vehicles.view" => "Can view vehicles details",
        "vehicles.create" => "Can create new vehicle",
        "vehicles.edit" => "Can edit existing vehicle",
        "vehicles.delete" => "Can delete existing vehicle",
        "vehicles.settings" => "Can manage vehicles settings in admin area",
        // Maintenance requests and activity module related permissions:
        "maintenancerequest.list" => "Can view list of maintenance requests",
        "maintenancerequest.all_access" =>
            "Can view all maintenance requests across the entire system (Super View)",
        "maintenancerequest.view" => "Can view maintenance request details",
        "maintenancerequest.create" => "Can create new maintenance request",
        "maintenancerequest.edit" => "Can edit existing maintenance request",
        "maintenancerequest.delete" =>
            "Can delete existing maintenance request",
        "maintenancerequest.settings" =>
            "Can manage maintenance request settings in admin area",
        "maintenancerequest.start" =>
            "Can start maintenance request in admin area",
        "maintenancerequest.complete" =>
            "Can start maintenance request in admin area",
        // Maintenance activity module related permissions:
        "maintenanceactivity.list" => "Can view list of maintenance activities",
        "maintenanceactivity.view" => "Can view maintenance activity",
        "maintenanceactivity.create" => "Can create new maintenance activity",
        "maintenanceactivity.edit" => "Can create new maintenance activity",
        "maintenanceactivity.delete" => "Can create new maintenance activity",
        // Maintenance reports module related permissions:
        "maintenancereport.list" => "Can view list of maintenance reports",
        "maintenancereport.all_access" =>
            "Can view all maintenance reports across the entire system (Super View)",
        "maintenancereport.view" => "Can view maintenance reports details",
        "maintenancereport.create" => "Can create new maintenance reports",
        "maintenancereport.edit" => "Can edit existing maintenance reports",
        "maintenancereport.delete" => "Can delete existing maintenance reports",
        "maintenancereport.settings" =>
            "Can manage maintenance reports settings in admin area",
        // Inventory reports module related permissions:
        "inventoryreport.list" => "Can view list of inventory reports",
        "inventoryreport.all_access" =>
            "Can view all inventory reports across the entire system (Super View)",
        "inventoryreport.view" => "Can view inventory reports details",
        "inventoryreport.create" => "Can create new inventory reports",
        "inventoryreport.edit" => "Can edit existing inventory reports",
        "inventoryreport.delete" => "Can delete existing inventory reports",
        "inventoryreport.settings" =>
            "Can manage inventory reports settings in admin area",
        /*
|--------------------------------------------------------------------------
| Pages Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the pages, including creation,
| editing, and approval/rejection workflows.
*/
        "pages.list" => "Can view list of pages",
        "pages.all_access" =>
            "Can view all pages across the entire system (Super View)",
        "pages.view" => "Can view pages details",
        "pages.create" => "Can create new pages",
        "pages.edit" => "Can edit existing pages",
        "pages.delete" => "Can delete existing pages",
        "pages.settings" => "Can manage pages settings in admin area",
        "pages.approve" => "Can edit existing pages",
        /*
|--------------------------------------------------------------------------
| Store Requisitions (SR) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing store requisitions, including creation,
| editing, and approval/rejection workflows.
*/
        "storerequisitions.list" =>
            "Can view a list of own and department-related store requisitions",
        "storerequisitions.all_access" =>
            "Can view all store requisitions across the entire system (Super View)",
        "storerequisitions.view" =>
            "Can view full details of a store requisition",
        "storerequisitions.create" =>
            "Can create and submit a new store requisition",
        "storerequisitions.edit" =>
            "Can edit an existing store requisition before approval",
        "storerequisitions.delete" =>
            "Can permanently remove a store requisition record",
        "storerequisitions.approve" =>
            "Can approve a pending store requisition in the workflow",
        "storerequisitions.reject" =>
            "Can reject or return a store requisition",
        "storerequisitions.print" =>
            "Can generate a PDF or print version of a store requisition",
        "storerequisitions.cancel" =>
            "Can cancel a submitted requisition before it is processed",
        "storerequisitions.generate_stv" =>
            "Can generate a Stock Transfer Voucher (STV) from an approved SR",
        "storerequisitions.generate_pr" =>
            "Can generate a Purchase Requisition (PR) from an approved SR",
        "storerequisitions.settings" =>
            "Can manage store requisition configurations and system settings",
        /*        
|--------------------------------------------------------------------------
| Purchase Requisitions (PR) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the purchase requisition, including creation,
| editing, and approval/rejection workflows.
*/
        "purchaserequisitions.list" => "Can view list of purchase requisitions",
        "purchaserequisitions.all_access" =>
            "Can view all purchase requisitions across the entire system (Super View)",
        "purchaserequisitions.view" =>
            "Can view details of a purchase requisition",
        "purchaserequisitions.create" =>
            "Can create a new purchase requisition",
        "purchaserequisitions.edit" =>
            "Can edit an existing purchase requisition",
        "purchaserequisitions.delete" => "Can delete a purchase requisition",
        "purchaserequisitions.approve" =>
            "Can approve a pending purchase requisition",
        "purchaserequisitions.reject" =>
            "Can reject a pending purchase requisition",
        "purchaserequisitions.settings" =>
            "Can manage purchase requisition settings in admin area",
        /*
|--------------------------------------------------------------------------
| Purchase Orders (PO) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the purchase orders, including creation,
| editing, and approval/rejection workflows.
*/
        "purchaseorders.list" => "Can view list of purchase orders",
        "purchaseorders.all_access" =>
            "Can view all purchase orders across the entire system (Super View)",
        "purchaseorders.view" => "Can view details of a purchase order",
        "purchaseorders.create" => "Can create a new purchase order",
        "purchaseorders.edit" => "Can edit an existing purchase order",
        "purchaseorders.delete" => "Can delete a purchase order",
        "purchaseorders.approve" => "Can approve a pending purchase order",
        "purchaseorders.send" => "Can send purchase orders to vendors",
        "purchaseorders.reject" => "Can reject a pending purchase order",
        "purchaseorders.settings" =>
            "Can manage purchase order settings in admin area",
        /*
|--------------------------------------------------------------------------
| Goods Receiving Vouchers (GRV) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the goods receiving vouchers, including creation,
| editing, and approval/rejection workflows.
*/
        "goodsreceiving.list" => "Can view list of goods receiving vouchers",
        "goodsreceiving.all_access" =>
            "Can view all goods receiving vouchers across the entire system (Super View)",
        "goodsreceiving.view" =>
            "Can view details of a goods receiving voucher",
        "goodsreceiving.create" => "Can create a new goods receiving voucher",
        "goodsreceiving.edit" => "Can edit an existing goods receiving voucher",
        "goodsreceiving.delete" => "Can delete a goods receiving voucher",
        "goodsreceiving.approve" => "Can approve a goods receiving voucher",
        "goodsreceiving.reject" => "Can reject a goods receiving voucher",
        "goodsreceiving.settings" =>
            "Can manage goods receiving voucher settings in admin area",
        /*
|--------------------------------------------------------------------------
| Store Issue Vouchers (SIV) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the store issue vouchers, including creation,
| editing, and approval/rejection workflows.
*/
        "storeissuevouchers.list" => "Can view a list of store issue vouchers",
        "storeissuevouchers.all_access" =>
            "Can view all store issue vouchers across the entire system (Super View)",
        "storeissuevouchers.view" =>
            "Can view details of a store issue voucher",
        "storeissuevouchers.create" => "Can create a new store issue voucher",
        "storeissuevouchers.edit" => "Can edit an existing store issue voucher",
        "storeissuevouchers.delete" => "Can delete a store issue voucher",
        "storeissuevouchers.approve" => "Can approve a store issue voucher",
        "storeissuevouchers.reject" => "Can reject a store issue voucher",
        "storeissuevouchers.settings" =>
            "Can manage store issue voucher settings in admin area",
        /*
|--------------------------------------------------------------------------
| Suppliers Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the suppliers, including creation,
| editing, and approval/rejection workflows.
*/
        "suppliers.list" => "Can view a list of suppliers in the system",
        "suppliers.view" => "Can view supplier details",
        "suppliers.create" => "Can create new supplier",
        "suppliers.edit" => "Can edit existing supplier",
        "suppliers.delete" => "Can delete existing suppliers",
        "suppliers.settings" => "Can manage supplier settings in admin area",
        /*
|--------------------------------------------------------------------------
| Warehouse Locations Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the warehouse locations, including creation,
| editing, and the deleting.
*/
        "warehouselocations.list" => "Can view list of warehouse locations",
        "warehouselocations.view" => "Can view warehouse location details",
        "warehouselocations.create" => "Can create new warehouse locations",
        "warehouselocations.edit" => "Can edit existing warehouse locations",
        "warehouselocations.delete" =>
            "Can delete existing warehouse locations",
        "warehouselocations.settings" =>
            "Can manage warehouse locations settings in admin area",
        /*
|--------------------------------------------------------------------------
| Stock Transfer Voucher (STV) Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the stock transfer voucher, including creation,
| editing, and the deleting.
*/
        "stocktransfer.list" => "Can view a list of stock transfer vouchers",
        "stocktransfer.view" => "Can view details of a stock transfer voucher",
        "stocktransfer.create" => "Can create a new stock transfer voucher",
        "stocktransfer.edit" => "Can edit an existing stock transfer voucher",
        "stocktransfer.delete" => "Can delete a stock transfer voucher",
        "stocktransfer.approve" => "Can approve a stock transfer voucher",
        "stocktransfer.reject" => "Can reject a stock transfer voucher",
        "stocktransfer.settings" =>
            "Can manage stock transfer voucher settings in admin area",
        /*
|--------------------------------------------------------------------------
| Items Adjustment Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the items adjustment, including creation,
| editing, and the deleting.
*/
        "itemsadjustment.list" => "Can view list of items adjustments",
        "itemsadjustment.view" => "Can view items adjustment details",
        "itemsadjustment.create" => "Can create new items adjustments",
        "itemsadjustment.edit" => "Can edit existing items adjustments",
        "itemsadjustment.delete" => "Can delete existing items adjustments",
        "itemsadjustment.settings" =>
            "Can manage items adjustments settings in admin area",
        /*
|--------------------------------------------------------------------------
| Documents Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the documents, including creation,
| editing, and the deleting.
*/
        "documents.list" => "Can view list of documents",
        "documents.all_access" =>
            "Can view all documents across the entire system (Super View)",
        "documents.view" => "Can view document details",
        "documents.create" => "Can upload new documents",
        "documents.edit" => "Can edit existing documents",
        "documents.delete" => "Can delete existing documents",
        "documents.settings" => "Can manage documents settings in admin area",
        /*
|--------------------------------------------------------------------------
| Loans Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the loans, including creation,
| editing, and the deleting.
*/
        "loans.list" => "Can view list of loans",
        "loans.all_access" =>
            "Can view all loans across the entire system (Super View)",
        "loans.view" => "Can view loan details",
        "loans.create" => "Can create new loans",
        "loans.edit" => "Can edit existing loans",
        "loans.delete" => "Can delete existing loans",
        "loans.settings" => "Can manage loans settings in admin area",
        "loans.approve" => "Can approve loans transfer",
        /*
|--------------------------------------------------------------------------
| Work entries Permissions
|--------------------------------------------------------------------------
| These are permissions for managing the loans, including creation,
| editing, and the deleting.
*/
        "workentries.list" => "Can view list of workentries",
        "workentries.all_access" =>
            "Can view all workentries across the entire system (Super View)",
        "workentries.view" => "Can view workentries details",
        "workentries.create" => "Can create new workentries",
        "workentries.edit" => "Can edit existing workentries",
        "workentries.delete" => "Can delete existing workentries",
        "workentries.settings" =>
            "Can manage workentries settings in admin area",
        "workentries.approve" => "Can approve workentries",
        "workentries.reject" => "Can reject workentries",
    ];
    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [



        'superadmin' => [

            'admin.*',

            'groups.*',

            'users.*',

            'beta.*',

            'widgets.*',

            'consent.*',

            'recycler.*',

            'site.*',

            'logs.*',

            'me.*',

            'pages.*',

            'departments.*',

            'qpmitems.*',

            'qpmmetrics.*',

            'qpmmeasurements.*',

            'items.*',

            'parts.*',

            'salesrepresentatives.*',

            'clients.*',

            'quotes.*',

            'salesinvoices.*',

            'invoices.*',

            'predefinedfeedback.*',

            'statustracker.*',

            'reports.*',

            'statusreports.*',

            'banks.*',

            'vehicleidentification.*',

            'taxrates.*',

            'branches.*',

            'quotereports.*',

            'salesreports.*',

            'vehicles.*',

            'maintenancerequest.*',

            'maintenanceactivity.*',

            'maintenancereport.*',

            'inventoryreport.*',

            'storerequisitions.*',

            'purchaserequisitions.*',

            'purchaseorders.*',

            'goodsreceiving.*',

            'storeissuevouchers.*',

            'warehouselocations.*',

            'stocktransfer.*',

            'suppliers.*',

            'itemsadjustment.*',

            'employees.list',

            'employees.all_access',

            'employees.view',

            'employees.create',

            'employees.edit',

            'employees.edit.restricted_fields',

            'employees.delete',

            'employees.settings',

            'jobs.*',

            'positions.*',

            'personnels.*',

            'leaves.*',

            'recruitments.*',

            'disciplines.*',

            'grievances.*',

            'performances.*',

            'payroll.*',

            'benefits.*',


            'trainings.*',

            'transfers.*',

            'documents.*',

            'loans.*',

            'exits.*',

            'workentries.*',

            

        ],

        'admin' => [

            'admin.access',

            'users.list',

            'users.create',

            'users.edit',

            'users.delete',

            'users.settings',

            'groups.settings',

            'beta.access',

            'widgets.*',

            'consent.*',

            'logs.view',

            'me.*',

            'pages.*',

            'departments.*',

            'qpmitems.*',

            'qpmmetrics.*',

            'qpmmeasurements.*',

            'items.*',

            'salesrepresentatives.*',

            'clients.*',

            'quotes.*',

            'salesinvoices.*',

            'invoices.*',

            'predefinedfeedback.*',

            'statustracker.*',

            'reports.*',

            'statusreports.*',

            'banks.*',

            'leaves.create',

            'leaves.list',

            'leaves.view',

            'quotereports.*',

            'salesreports.*',

            'vehicleidentification.*',

            'vehicles.*',

            'maintenancerequest.*',

            'maintenanceactivity.*',

            'parts.*',

            'regions.*',

            'maintenancereport.*',

            'inventoryreport.*',

            'storerequisitions.*',

            'purchaserequisitions.*',

            'documents.*',

            'exits.*',

            'workentries.list',

            'workentries.all_access',

            'workentries.view',

            

        ],

        'developer' => [

            'admin.access',

            'admin.settings',

            'users.list',

            'users.create',

            'users.edit',

            'users.settings',

            'groups.settings',

            'beta.*',

            'leaves.*',

            'site.viewOffline',

            'widgets.*',

            'consent.*',

            'recycler.*',

            'logs.*',

            'me.security',

            'storerequisitions.create',

            'storerequisitions.edit',

            'storerequisitions.list',

            'storerequisitions.view',   

            'purchaserequisitions.list',

            'purchaserequisitions.view',     

                        

        ],

        'user' => [],



        'beta' => ['beta.access'],

        'general_manager' => [

            'admin.access',

            'users.list',

            'users.create',

            'users.edit',

            'users.delete',

            'users.settings',

            'groups.settings',

            'beta.access',

            'me.security',

            'departments.*',

            'qpmitems.*',

            'qpmmetrics.*',

            'qpmmeasurements.*',

            'items.*',

            'parts.*',

            'salesrepresentatives.*',

            'clients.*',

            'quotes.*',

            'salesinvoices.*',

            'predefinedfeedback.*',

            'statustracker.*',

            'reports.*',

            'statusreports.*',

            'banks.*',

            'vehicleidentification.*',

            'taxrates.*',

            'branches.*',

            'quotereports.*',

            'salesreports.*',

            'vehicles.*',

            'maintenancerequest.*',

            'maintenanceactivity.*',

            'maintenancereport.*',

            'inventoryreport.*',

            'storerequisitions.*',

            'purchaserequisitions.*',

            'purchaseorders.*',

            'goodsreceiving.*',

            'storeissuevouchers.*',

            'warehouselocations.*',

            'stocktransfer.*',

            'suppliers.*',

            'itemsadjustment.*',

            'employees.list',

            'employees.all_access',

            'employees.view',

            'employees.create',

            'employees.edit',

            'employees.edit.restricted_fields',

            'employees.delete',

            'employees.settings',

            'jobs.*',

            'positions.list',

            'positions.view',

            'positions.create',

            'positions.edit',

            'positions.export',

            'personnels.*',

            'leaves.*',

            'recruitments.*',

            'disciplines.*',

            'grievances.*',

            'performances.*',

            'payroll.*',

            'trainings.*',

            'transfers.*',

            'documents.*',

            'loans.*',

            'exits.list',
            'exits.view',
            'exits.review',
            'exits.terminate_employee'                

        ],        

        'manager' => [

            'admin.access',

            'users.list',

            'users.create',

            'users.edit',

            'users.delete',

            'users.settings',

            'groups.settings',

            'beta.access',

            'leaves.*',

            'me.security',

            'departments.list',

            'departments.create',

            'qpmitems.create',

            'qpmmetrics.list',

            'qpmmetrics.create',

            'qpmmeasurements.create',

            'items.list',

            'items.create',

            'items.edit',

            'salesrepresentatives.list',

            'salesrepresentatives.create',

            'salesrepresentatives.edit',

            'salesrepresentatives.settings',

            'clients.list',

            'clients.all_access',

            'clients.create',

            'clients.edit',

            'clients.view',

            'reports.*',

            'statusreports.*',

            'banks.list',

            'quotereports.*',

            'salesreports.*',

            'vehicleidentification.*',

            'vehicles.*',

            'maintenancerequest.*',

            'parts.*',

            'quotes.*',

            'salesinvoices.*',

            'maintenancereport.*',

            'inventoryreport.*',

            'storerequisitions.list',

            'storerequisitions.all_access',

            'storerequisitions.view',   

            'purchaserequisitions.list',

            'purchaserequisitions.all_access',

            'purchaserequisitions.view',

            'purchaserequisitions.settings',  

            'purchaserequisitions.*',

            

        ],

        'marketing' => [

            'admin.access',

            'beta.access',            

            'me.security',

            'items.list',

            'items.settings',

            'items.view',

            'salesrepresentatives.list',

            'salesrepresentatives.settings',

            'salesrepresentatives.view',

            'clients.create',

            'clients.edit',

            'clients.list',

            'clients.all_access',

            'clients.settings',

            'clients.view',

            'quotes.*',

            'salesinvoices.list',

            'salesinvoices.all_access',

            'salesinvoices.view',            

            'reports.*',

            'statusreports.*',

            'quotereports.*',

            'salesreports.*',

            'inventoryreport.*',                        

            'banks.list',

            'banks.view',

            'departments.list',

            'departments.view',

            'predefinedfeedback.list',

            'predefinedfeedback.view',

            'storerequisitions.create',

            'storerequisitions.edit',

            'storerequisitions.list',

            'storerequisitions.view',

            'storerequisitions.approve',

            'purchaserequisitions.list',

            'purchaserequisitions.view',         

        ],

        'marketing_manager' => [

            'admin.access',

            'beta.access',            

            'me.security',

            'items.list',

            'items.view',

            'warehouselocations.list',

            'warehouselocations.view',

            'clients.*',

            'quotes.*',

            'salesinvoices.list',

            'salesinvoices.all_access',

            'salesinvoices.view',            

            'banks.list',

            'banks.view',

            'departments.list',

            'departments.view',

            'predefinedfeedback.list',

            'predefinedfeedback.view',

            'storerequisitions.create',

            'storerequisitions.edit',

            'storerequisitions.list',

            'storerequisitions.view',

            'storerequisitions.approve',

            'purchaserequisitions.list',

            'purchaserequisitions.view',

            'salesrepresentatives.list',

            'salesrepresentatives.view',

            'trainings.view',

            'trainings.list',            

            'leaves.list',

            'leaves.view',

            'leaves.create',

            'leaves.edit', 

            'loans.list',

            'loans.view',

            'exits.list',

            'exits.view',

            'exits.create',

            'exits.edit',

            'reports.*',

            'statusreports.*',

            'quotereports.*',

            'salesreports.*',

            'inventoryreport.*',



        ],       

    'senior_marketing_dev' => [

        'admin.access', 

        'admin.view',

        'me.security',

        

        // Client & Sales (Full Access)

        'clients.*',        

        'quotes.list',

        'quotes.view',

        'quotes.create',

        'quotes.edit',

        'quotes.print',

        'quotes.all_access',

        'salesinvoices.list',

        'salesinvoices.view',

        'salesinvoices.all_access',



        // Additional modules

        'leaves.list',

        'leaves.view',

        'leaves.create',

        'leaves.edit',

        'documents.*',

        

        // Core Marketing Data

        'items.list',

        'items.view',

        'branches.list',

        'branches.view',



        // Requisitions (View own/dept only - No all_access)

        'storerequisitions.create',

        'storerequisitions.edit',

        'storerequisitions.list',

        'storerequisitions.view',

        'purchaserequisitions.list',

        'purchaserequisitions.view',

        'purchaserequisitions.settings',



        // Reporting (Crucial for Marketing)

        'reports.*',

        'salesreports.*',

        'quotereports.*',        

        'statusreports.*',

        'inventoryreport.*',

    ],          

        'financemanager' => [

            'admin.access',

            'me.security',

            'clients.list',

            'clients.all_access',

            'clients.create',

            'clients.edit',

            'clients.view',

            'departments.list',

            'departments.view',

            'branches.list',

            'branches.view',

            'items.list',

            'items.view',

            'parts.list',

            'parts.view',

            'quotes.list',

            'quotes.all_access',

            'quotes.view',            

            'salesinvoices.*',

            'quotereports.*',

            'salesreports.*',

            'vehicleidentification.list',

            'vehicleidentification.view',

            'maintenancereport.*',

            'inventoryreport.*',

            'vehicles.list',

            'vehicles.view',

            'storerequisitions.list',

            'storerequisitions.all_access',

            'storerequisitions.view',   

            'purchaserequisitions.list',

            'purchaserequisitions.view',

            'itemsadjustment.list',

            'itemsadjustment.view',

            'warehouselocations.list',

            'warehouselocations.view',

            

            'employees.list',

            'employees.all_access',

            'employees.view',



            'workentries.list',

            'workentries.all_access',

            'workentries.view',

            'payroll.*',

            'loans.*',

            'leaves.list',

            'leaves.all_access',

            'leaves.create',

            'leaves.edit',

            'leaves.view',

            'banks.list',

            'banks.settings',

            'banks.view',

            'documents.*',            

        ],

        'finance' => [

            'admin.access',

            'me.security',

            'banks.list',

            'banks.view',

            'clients.list',

            'clients.all_access',

            'clients.create',

            'clients.edit',

            'clients.view',

            'items.list',

            'items.view',

            'parts.list',

            'parts.view',

            'quotes.list',

            'quotes.all_access',

            'quotes.view',

            'salesinvoices.*',

            'quotereports.*',

            'salesreports.*',

            'inventoryreport.*',            

            'vehicles.list',

            'vehicles.settings',

            'vehicles.view',

            'vehicleidentification.list',

            'vehicleidentification.view',

            'storerequisitions.create',

            'storerequisitions.edit',

            'storerequisitions.list',

            'storerequisitions.view', 

            'purchaserequisitions.list',

            'purchaserequisitions.view',

            'itemsadjustment.list',

            'itemsadjustment.view',

            'warehouselocations.list', 

            'warehouselocations.view',

            'employees.list',

            'employees.all_access',

            'employees.view',

            'workentries.list',

            'workentries.all_access',

            'workentries.view',

            'payroll.*',

            'loans.*',

            'leaves.list',

            'leaves.all_access',

            'leaves.create',

            'leaves.edit',

            'leaves.view',

            'banks.list',

            'banks.settings',

            'banks.view',

            'documents.*',             



        ],

        'senior_finance_officer' => [

            'admin.access',

            'me.security',

            

            // Sales & Billing (Daily Work)

            'salesinvoices.list',

            'salesinvoices.view',

            'salesinvoices.create',

            'salesinvoices.edit',   // Officers usually need to edit drafts

            'quotes.list',

            'quotes.view',

            //'quotes.create',

            //'quotes.edit',

            'clients.list',

            'clients.view',

            'clients.create',

            'clients.edit',

                  'users.*',



            // Reporting (Viewing only)

            'reports.list',

            'quotereports.list',

            'salesreports.list',

            'statusreports.list',



            // Banking & Tax (Viewing only)

            'banks.list',

            'banks.view',

            'taxrates.list',

            'taxrates.view',



            // Inventory & Pricing (Viewing only)

            'items.list',

            'items.view',

            'itemprices.list',

            'itemprices.view',

            'pricelevels.list',

            'pricelevels.view',

            'rawmaterials.list',

            'rawmaterials.view',

            'itemsadjustment.list',

            'itemsadjustment.view',   



            // Vouchers - View Only (to verify stock vs. payments)

            'goodsreceivingvouchers.list',

            'goodsreceivingvouchers.view',

            'goodsreceivingvouchers.print',

            'storeissuevouchers.list',

            'storeissuevouchers.view',

            'storeissuevouchers.print',

            'fprv.list',

            'fprv.view',

            'fpiv.list',

            'fpiv.view',             



            // Organization

            'departments.list',

            'departments.view',



            //payroll



            'payroll.list',

            'payroll.all_access',

            'payroll.view',

            'payroll.create',

            'payroll.edit',

            'payroll.generate',

            'payroll.regenerate',

            'payroll.export',

            'payroll.verify',

            'payroll.bulk_actions',

        ],

        'junior_finance_officer' => [

            'admin.access',

            'me.security',

            

            // Sales & Billing (Daily Work)

            'salesinvoices.list',

            'salesinvoices.view',

            'salesinvoices.create',

            'salesinvoices.edit',   // Officers usually need to edit drafts

            'quotes.list',

            'quotes.view',

            //'quotes.create',

            //'quotes.edit',

            'clients.list',

            'clients.view',

            'clients.create',

            'clients.edit',



            // Reporting (Viewing only)

            'reports.list',

            'quotereports.list',

            'salesreports.list',

            'statusreports.list',



            // Banking & Tax (Viewing only)

            'banks.list',

            'banks.view',

            'taxrates.list',

            'taxrates.view',



            // Inventory & Pricing (Viewing only)

            'items.list',

            'items.view',

            'itemprices.list',

            'itemprices.view',

            'pricelevels.list',

            'pricelevels.view',

            'rawmaterials.list',

            'rawmaterials.view',

            'itemsadjustment.list',

            'itemsadjustment.view',   

      

            // Vouchers - View Only (to verify stock vs. payments)

            'goodsreceivingvouchers.list',

            'goodsreceivingvouchers.view',

            'goodsreceivingvouchers.print',

            'storeissuevouchers.list',

            'storeissuevouchers.view',

            'storeissuevouchers.print',

            'fprv.list',

            'fprv.view',

            'fpiv.list',

            'fpiv.view',             



            // Organization

            'departments.list',

            'departments.view',



        

        ],

        'finance_payroll' => [

            'admin.access',

            'me.security',

            'clients.list',

            'clients.all_access',

            'clients.create',

            'clients.edit',

            'items.list',

            'items.create',

            'quotes.list',

            'quotes.all_access',

            'quotes.view',            

            'salesinvoices.*',

            'quotereports.*',

            'salesreports.*',

            'storerequisitions.create',

            'storerequisitions.edit',

            'storerequisitions.list',

            'storerequisitions.all_access',

            'storerequisitions.view',             

            'purchaserequisitions.list',

            'purchaserequisitions.view',

            'purchaserequisitions.settings',  

            'itemsadjustment.list',

            'itemsadjustment.view',

            'warehouselocations.list',   

            'warehouselocations.view',  

            'employees.list',

            'employees.all_access',

            'employees.view',

            'workentries.list',

            'workentries.all_access',

            'workentries.view',

            'loans.*',

            'leaves.list',

            'leaves.all_access',

            'leaves.create',

            'leaves.edit',

            'leaves.view',

            'banks.list',

            'banks.settings',

            'banks.view',

            'documents.*', 

            

            //payroll



            'payroll.list',

            'payroll.all_access',

            'payroll.view',

            'payroll.create',

            'payroll.edit',

            'payroll.generate',

            'payroll.regenerate',

            'payroll.export',

            'payroll.verify',

            'payroll.bulk_actions',

        ],

        'procurement' => [

            'admin.access',

            'me.security',

            'banks.list',

            'banks.settings',

            'banks.view',

            'vehicleidentification.*',

            'items.*',

            'vehicles.*',

            'parts.*',

            'quotereports.*',

            'salesreports.*',            

            'inventoryreport.*',

            'storerequisitions.list',

            'storerequisitions.all_access',

            'storerequisitions.view', 

            'purchaserequisitions.*',

            'purchaseorders.*',

            'goodsreceiving.*',

            'storeissuevouchers.*',

            'warehouselocations.*',

            'stocktransfer.*',

            'suppliers.*',   

            'itemsadjustment.*',         

                   

        ],

        'procurement_manager' => [

            'admin.access',

            'me.security',

            'banks.list',

            'banks.view',

            'vehicleidentification.*',

            'items.*',

            'vehicles.*',

            'parts.*',

            'quotereports.*',

            'inventoryreport.*',

            'storerequisitions.list',

            'storerequisitions.all_access',

            'storerequisitions.view', 

            'storerequisitions.approve',

            'storerequisitions.reject',

            'purchaserequisitions.*',

            'purchaseorders.*',

            'goodsreceiving.*',

            'storeissuevouchers.*',

            'warehouselocations.*',

            'stocktransfer.*',

            'suppliers.*',  

            'stocktransfer.*',

            'itemsadjustment.*',     

            'leaves.*',

            'performances.view',

            'performances.list',

            'trainings.view',

            'trainings.list',

            'documents.list',

            'documents.view',

            'documents.create',

            'documents.edit',

            'loans.list',

            'loans.view',

            'exits.list',

            'exits.view',

            'exits.create',

            'exits.edit',                   

        ],
        "admin" => [
            "admin.access",
            "users.list",
            "users.create",
            "users.edit",
            "users.delete",
            "users.settings",
            "groups.settings",
            "beta.access",
            "widgets.*",
            "consent.*",
            "logs.view",
            "me.*",
            "pages.*",
            "departments.*",
            "qpmitems.*",
            "qpmmetrics.*",
            "qpmmeasurements.*",
            "items.*",
            "salesrepresentatives.*",
            "clients.*",
            "quotes.*",
            "salesinvoices.*",
            "invoices.*",
            "predefinedfeedback.*",
            "statustracker.*",
            "reports.*",
            "statusreports.*",
            "banks.*",
            "leaves.create",
            "leaves.list",
            "leaves.view",
            "quotereports.*",
            "salesreports.*",
            "vehicleidentification.*",
            "vehicles.*",
            "maintenancerequest.*",
            "maintenanceactivity.*",
            "parts.*",
            "regions.*",
            "maintenancereport.*",
            "inventoryreport.*",
            "storerequisitions.*",
            "purchaserequisitions.*",
            "documents.*",
            "exits.*",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
        ],
        "developer" => [
            "admin.access",
            "admin.settings",
            "users.list",
            "users.create",
            "users.edit",
            "users.settings",
            "groups.settings",
            "beta.*",
            "leaves.*",
            "site.viewOffline",
            "widgets.*",
            "consent.*",
            "recycler.*",
            "logs.*",
            "me.security",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "user" => [],
        "beta" => ["beta.access"],
        "general_manager" => [
            "admin.access",
            "users.list",
            "users.create",
            "users.edit",
            "users.delete",
            "users.settings",
            "groups.settings",
            "beta.access",
            "me.security",
            "departments.*",
            "qpmitems.*",
            "qpmmetrics.*",
            "qpmmeasurements.*",
            "items.*",
            "parts.*",
            "salesrepresentatives.*",
            "clients.*",
            "quotes.*",
            "salesinvoices.*",
            "predefinedfeedback.*",
            "statustracker.*",
            "reports.*",
            "statusreports.*",
            "banks.*",
            "vehicleidentification.*",
            "taxrates.*",
            "branches.*",
            "quotereports.*",
            "salesreports.*",
            "vehicles.*",
            "maintenancerequest.*",
            "maintenanceactivity.*",
            "maintenancereport.*",
            "inventoryreport.*",
            "storerequisitions.*",
            "purchaserequisitions.*",
            "purchaseorders.*",
            "goodsreceiving.*",
            "storeissuevouchers.*",
            "warehouselocations.*",
            "stocktransfer.*",
            "suppliers.*",
            "itemsadjustment.*",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "employees.create",
            "employees.edit",
            "employees.edit.restricted_fields",
            "employees.delete",
            "employees.settings",
            "jobs.*",
            "positions.list",
            "positions.view",
            "positions.create",
            "positions.edit",
            "positions.export",
            "personnels.*",
            "leaves.*",
            "recruitments.*",
            "disciplines.*",
            "grievances.*",
            "performances.*",
            "payroll.*",
            "trainings.*",
            "transfers.*",
            "documents.*",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.review",
            "exits.terminate_employee",
        ],
        "manager" => [
            "admin.access",
            "users.list",
            "users.create",
            "users.edit",
            "users.delete",
            "users.settings",
            "groups.settings",
            "beta.access",
            "leaves.*",
            "me.security",
            "departments.list",
            "departments.create",
            "qpmitems.create",
            "qpmmetrics.list",
            "qpmmetrics.create",
            "qpmmeasurements.create",
            "items.list",
            "items.create",
            "items.edit",
            "salesrepresentatives.list",
            "salesrepresentatives.create",
            "salesrepresentatives.edit",
            "salesrepresentatives.settings",
            "clients.list",
            "clients.all_access",
            "clients.create",
            "clients.edit",
            "clients.view",
            "reports.*",
            "statusreports.*",
            "banks.list",
            "quotereports.*",
            "salesreports.*",
            "vehicleidentification.*",
            "vehicles.*",
            "maintenancerequest.*",
            "parts.*",
            "quotes.*",
            "salesinvoices.*",
            "maintenancereport.*",
            "inventoryreport.*",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.all_access",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
            "purchaserequisitions.*",
        ],
        "marketing" => [
            "admin.access",
            "beta.access",
            "me.security",
            "items.list",
            "items.settings",
            "items.view",
            "salesrepresentatives.list",
            "salesrepresentatives.settings",
            "salesrepresentatives.view",
            "clients.create",
            "clients.edit",
            "clients.list",
            "clients.all_access",
            "clients.settings",
            "clients.view",
            "quotes.*",
            "salesinvoices.list",
            "salesinvoices.all_access",
            "salesinvoices.view",
            "reports.*",
            "statusreports.*",
            "quotereports.*",
            "salesreports.*",
            "inventoryreport.*",
            "banks.list",
            "banks.view",
            "departments.list",
            "departments.view",
            "predefinedfeedback.list",
            "predefinedfeedback.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "storerequisitions.approve",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "marketing_manager" => [
            "admin.access",
            "beta.access",
            "me.security",
            "items.list",
            "items.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "clients.*",
            "quotes.*",
            "salesinvoices.list",
            "salesinvoices.all_access",
            "salesinvoices.view",
            "banks.list",
            "banks.view",
            "departments.list",
            "departments.view",
            "predefinedfeedback.list",
            "predefinedfeedback.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "storerequisitions.approve",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "salesrepresentatives.list",
            "salesrepresentatives.view",
            "trainings.view",
            "trainings.list",
            "leaves.list",
            "leaves.view",
            "leaves.create",
            "leaves.edit",
            "loans.list",
            "loans.view",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
            "reports.*",
            "statusreports.*",
            "quotereports.*",
            "salesreports.*",
            "inventoryreport.*",
        ],
        "senior_marketing_dev" => [
            "admin.access",
            "admin.view",
            "me.security",
            // Client & Sales (Full Access)
            "clients.*",
            "quotes.list",
            "quotes.view",
            "quotes.create",
            "quotes.edit",
            "quotes.print",
            "quotes.all_access",
            "salesinvoices.list",
            "salesinvoices.view",
            "salesinvoices.all_access",
            // Additional modules
            "leaves.list",
            "leaves.view",
            "leaves.create",
            "leaves.edit",
            "documents.*",
            // Core Marketing Data
            "items.list",
            "items.view",
            "branches.list",
            "branches.view",
            // Requisitions (View own/dept only - No all_access)
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
            // Reporting (Crucial for Marketing)
            "reports.*",
            "salesreports.*",
            "quotereports.*",
            "statusreports.*",
            "inventoryreport.*",
        ],
        "financemanager" => [
            "admin.access",
            "me.security",
            "clients.list",
            "clients.all_access",
            "clients.create",
            "clients.edit",
            "clients.view",
            "departments.list",
            "departments.view",
            "branches.list",
            "branches.view",
            "items.list",
            "items.view",
            "parts.list",
            "parts.view",
            "quotes.list",
            "quotes.all_access",
            "quotes.view",
            "salesinvoices.*",
            "quotereports.*",
            "salesreports.*",
            "vehicleidentification.list",
            "vehicleidentification.view",
            "maintenancereport.*",
            "inventoryreport.*",
            "vehicles.list",
            "vehicles.view",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "itemsadjustment.list",
            "itemsadjustment.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
            "payroll.*",
            "loans.*",
            "leaves.list",
            "leaves.all_access",
            "leaves.create",
            "leaves.edit",
            "leaves.view",
            "banks.list",
            "banks.settings",
            "banks.view",
            "documents.*",
        ],
        "finance" => [
            "admin.access",
            "me.security",
            "banks.list",
            "banks.view",
            "clients.list",
            "clients.all_access",
            "clients.create",
            "clients.edit",
            "clients.view",
            "items.list",
            "items.view",
            "parts.list",
            "parts.view",
            "quotes.list",
            "quotes.all_access",
            "quotes.view",
            "salesinvoices.*",
            "quotereports.*",
            "salesreports.*",
            "inventoryreport.*",
            "vehicles.list",
            "vehicles.settings",
            "vehicles.view",
            "vehicleidentification.list",
            "vehicleidentification.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "itemsadjustment.list",
            "itemsadjustment.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
            "payroll.*",
            "loans.*",
            "leaves.list",
            "leaves.all_access",
            "leaves.create",
            "leaves.edit",
            "leaves.view",
            "banks.list",
            "banks.settings",
            "banks.view",
            "documents.*",
        ],
        "senior_finance_officer" => [
            "admin.access",
            "me.security",
            // Sales & Billing (Daily Work)
            "salesinvoices.list",
            "salesinvoices.view",
            "salesinvoices.create",
            "salesinvoices.edit", // Officers usually need to edit drafts
            "quotes.list",
            "quotes.view",
            //'quotes.create',
            //'quotes.edit',
            "clients.list",
            "clients.view",
            "clients.create",
            "clients.edit",
            "users.*",
            // Reporting (Viewing only)
            "reports.list",
            "quotereports.list",
            "salesreports.list",
            "statusreports.list",
            // Banking & Tax (Viewing only)
            "banks.list",
            "banks.view",
            "taxrates.list",
            "taxrates.view",
            // Inventory & Pricing (Viewing only)
            "items.list",
            "items.view",
            "itemprices.list",
            "itemprices.view",
            "pricelevels.list",
            "pricelevels.view",
            "rawmaterials.list",
            "rawmaterials.view",
            "itemsadjustment.list",
            "itemsadjustment.view",
            // Vouchers - View Only (to verify stock vs. payments)
            "goodsreceivingvouchers.list",
            "goodsreceivingvouchers.view",
            "goodsreceivingvouchers.print",
            "storeissuevouchers.list",
            "storeissuevouchers.view",
            "storeissuevouchers.print",
            "fprv.list",
            "fprv.view",
            "fpiv.list",
            "fpiv.view",
            // Organization
            "departments.list",
            "departments.view",
            //payroll
            "payroll.list",
            "payroll.all_access",
            "payroll.view",
            "payroll.create",
            "payroll.edit",
            "payroll.generate",
            "payroll.regenerate",
            "payroll.export",
            "payroll.verify",
            "payroll.bulk_actions",
        ],
        "junior_finance_officer" => [
            "admin.access",
            "me.security",
            // Sales & Billing (Daily Work)
            "salesinvoices.list",
            "salesinvoices.view",
            "salesinvoices.create",
            "salesinvoices.edit", // Officers usually need to edit drafts
            "quotes.list",
            "quotes.view",
            //'quotes.create',
            //'quotes.edit',
            "clients.list",
            "clients.view",
            "clients.create",
            "clients.edit",
            // Reporting (Viewing only)
            "reports.list",
            "quotereports.list",
            "salesreports.list",
            "statusreports.list",
            // Banking & Tax (Viewing only)
            "banks.list",
            "banks.view",
            "taxrates.list",
            "taxrates.view",
            // Inventory & Pricing (Viewing only)
            "items.list",
            "items.view",
            "itemprices.list",
            "itemprices.view",
            "pricelevels.list",
            "pricelevels.view",
            "rawmaterials.list",
            "rawmaterials.view",
            "itemsadjustment.list",
            "itemsadjustment.view",
            // Vouchers - View Only (to verify stock vs. payments)
            "goodsreceivingvouchers.list",
            "goodsreceivingvouchers.view",
            "goodsreceivingvouchers.print",
            "storeissuevouchers.list",
            "storeissuevouchers.view",
            "storeissuevouchers.print",
            "fprv.list",
            "fprv.view",
            "fpiv.list",
            "fpiv.view",
            // Organization
            "departments.list",
            "departments.view",
        ],
        "finance_payroll" => [
            "admin.access",
            "me.security",
            "clients.list",
            "clients.all_access",
            "clients.create",
            "clients.edit",
            "items.list",
            "items.create",
            "quotes.list",
            "quotes.all_access",
            "quotes.view",
            "salesinvoices.*",
            "quotereports.*",
            "salesreports.*",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
            "itemsadjustment.list",
            "itemsadjustment.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
            "loans.*",
            "leaves.list",
            "leaves.all_access",
            "leaves.create",
            "leaves.edit",
            "leaves.view",
            "banks.list",
            "banks.settings",
            "banks.view",
            "documents.*",
            //payroll
            "payroll.list",
            "payroll.all_access",
            "payroll.view",
            "payroll.create",
            "payroll.edit",
            "payroll.generate",
            "payroll.regenerate",
            "payroll.export",
            "payroll.verify",
            "payroll.bulk_actions",
        ],
        "procurement" => [
            "admin.access",
            "me.security",
            "banks.list",
            "banks.settings",
            "banks.view",
            "vehicleidentification.*",
            "items.*",
            "vehicles.*",
            "parts.*",
            "quotereports.*",
            "salesreports.*",
            "inventoryreport.*",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.*",
            "purchaseorders.*",
            "goodsreceiving.*",
            "storeissuevouchers.*",
            "warehouselocations.*",
            "stocktransfer.*",
            "suppliers.*",
            "itemsadjustment.*",
        ],
        "procurement_manager" => [
            "admin.access",
            "me.security",
            "banks.list",
            "banks.view",
            "vehicleidentification.*",
            "items.*",
            "vehicles.*",
            "parts.*",
            "quotereports.*",
            "inventoryreport.*",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "storerequisitions.approve",
            "storerequisitions.reject",
            "purchaserequisitions.*",
            "purchaseorders.*",
            "goodsreceiving.*",
            "storeissuevouchers.*",
            "warehouselocations.*",
            "stocktransfer.*",
            "suppliers.*",
            "stocktransfer.*",
            "itemsadjustment.*",
            "leaves.*",
            "performances.view",
            "performances.list",
            "trainings.view",
            "trainings.list",
            "documents.list",
            "documents.view",
            "documents.create",
            "documents.edit",
            "loans.list",
            "loans.view",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
        ],
        "procurement_officer" => [
            "admin.access",
            "me.security",
            "banks.list",
            "items.*",
            "vehicleidentification.*",
            "vehicles.*",
            "parts.*",
            "quotereports.*",
            "inventoryreport.*",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaseorders.*",
            "goodsreceiving.list",
            "goodsreceiving.view",
            "storeissuevouchers.list",
            "storeissuevouchers.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "stocktransfer.list",
            "stocktransfer.view",
            "suppliers.*",
            "leaves.create",
            "leaves.edit",
            "leaves.list",
            "leaves.view",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
        ],
        "store_controller" => [
            "me.*",
            "items.*",
            "parts.*",
            "warehouselocations.*",
            "storerequisitions.*",
            "purchaserequisitions.*",
            "purchaseorders.*",
            "goodsreceiving.*",
            "storeissuevouchers.*",
            "stocktransfer.*",
            "itemsadjustment.*",
            "suppliers.*",
            "inventoryreport.*",
            "branches.list",
            "branches.view",
            "departments.list",
            "departments.view",
        ],
        "store_keeper" => [
            "admin.access",
            "me.security",
            "banks.list",
            "banks.view",
            "items.list",
            "items.view",
            "vehicleidentification.list",
            "vehicleidentification.settings",
            "vehicleidentification.view",
            "vehicles.list",
            "vehicles.settings",
            "vehicles.view",
            "parts.list",
            "parts.settings",
            "parts.view",
            "storerequisitions.*",
            "purchaserequisitions.list",
            "purchaserequisitions.all_access",
            "purchaserequisitions.view",
            "purchaserequisitions.create",
            "purchaserequisitions.edit",
            "purchaseorders.list",
            "purchaseorders.view",
            "goodsreceiving.*",
            "storeissuevouchers.*",
            "warehouselocations.*",
            "stocktransfer.*",
            "itemadjustment.*",
            "suppliers.*",
            "leaves.create",
            "leaves.edit",
            "leaves.list",
            "leaves.view",
        ],
        "employee_user" => [
            "admin.access",
            "me.security",
            "leaves.create",
            "leaves.edit",
            "leaves.list",
            "leaves.view",
            "trainings.view",
            "trainings.list",
            "documents.list",
            "documents.view",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "hr_manager" => [
            "admin.access",
            "me.security",
            "departments.*",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "employees.create",
            "employees.edit",
            "employees.edit.restricted_fields",
            "employees.delete",
            "employees.settings",
            "jobs.*",
            "positions.list",
            "positions.view",
            "positions.create",
            "positions.edit",
            "positions.export",
            "personnels.*",
            "leaves.*",
            "recruitments.*",
            "disciplines.*",
            "grievances.*",
            "performances.*",
            "workentries.*",
            "payroll.list",
            "payroll.all_access",
            "payroll.view",
            "trainings.*",
            "transfers.*",
            "documents.*",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
            "exits.approve",
            "exits.all_access",
            "branches.*",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
        ],
        "humanresources" => [
            "admin.access",
            "me.security",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "employees.create",
            "employees.edit",
            " employees.edit.restricted_fields",
            "employees.delete",
            "employees.settings",
            "jobs.*",
            "personnels.*",
            "leaves.*",
            "recruitments.*",
            "disciplines.*",
            "grievances.*",
            "performances.*",
            "payroll.list",
            "payroll.view",
            "trainings.*",
            "transfers.*",
            "documents.*",
            "loans.*",
            "exits.*",
            "reports.*",
            "branches.*",
            "storerequisitions.list",
            "storerequisitions.view",
        ],
        "hr_payroll" => ["admin.access", "me.security"],
        "salesrepresentative" => [
            "admin.access",
            "beta.access",
            "me.security",
            "banks.list",
            "banks.view",
            "clients.list",
            "clients.view",
            "clients.create",
            "clients.edit",
            "quotes.list",
            "quotes.view",
            "quotes.create",
            "quotes.edit",
            "salesinvoices.list",
            "salesinvoices.view",
            "items.list",
            "items.view",
            "leaves.create",
            "leaves.edit",
            "leaves.list",
            "leaves.view",
            "trainings.view",
            "trainings.list",
            "documents.list",
            "documents.view",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
            "predefinedfeedback.list",
            "predefinedfeedback.view",
            "vehicleidentification.list",
            "vehicleidentification.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "customersupport" => [
            "admin.access",
            "beta.access",
            "me.security",
            "banks.list",
            "banks.view",
            "clients.*",
            "items.list",
            "items.view",
            "predefinedfeedback.list",
            "predefinedfeedback.view",
            "quotes.*",
            "salesinvoices.list",
            "salesinvoices.view",
            "vehicleidentification.list",
            "vehicleidentification.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "leaves.create",
            "leaves.edit",
            "leaves.list",
            "leaves.view",
            "trainings.view",
            "trainings.list",
            "documents.list",
            "documents.view",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.create",
            "exits.edit",
        ],
        "transport_operation_manager" => [
            "admin.access",
            "me.security",
            "maintenancerequest.create",
            "maintenancerequest.edit",
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "maintenancereport.*",
            "vehicles.create",
            "vehicles.edit",
            "vehicles.list",
            "vehicles.view",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
            "leaves.*",
            "performances.view",
            "performances.list",
            "trainings.view",
            "trainings.list",
            "documents.*",
            "loans.*",
            "exits.list",
            "exits.view",
            "exits.edit",
            "exits.create",
        ],
        "transport_operation_officer" => [
            "admin.access",
            "me.security",
            "maintenancerequest.create",
            "maintenancerequest.edit",
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "vehicles.create",
            "vehicles.edit",
            "vehicles.list",
            "vehicles.settings",
            "vehicles.view",
            "maintenancereport.*",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
        ],
        "maintenance_manager" => [
            "admin.access",
            "me.security",
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "maintenancerequest.edit",
            "maintenancerequest.settings",
            "maintenancerequest.start",
            "maintenancerequest.complete",
            "maintenanceactivity.*",
            "vehicles.list",
            "vehicles.view",
            "parts.list",
            "parts.view",
            "parts.create",
            "parts.edit",
            "maintenancereport.*",
            "items.list",
            "items.view",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "leaves.*",
            "documents.*",
            "exits.list",
            "exits.view",
            "exits.edit",
            "exits.create",
        ],
        "maintenance_officer" => [
            "admin.access",
            "me.security",
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "maintenanceactivity.list",
            "maintenanceactivity.view",
            "maintenanceactivity.create",
            "maintenanceactivity.edit",
            "maintenancereport.list",
            "maintenancereport.view",
            "vehicles.list",
            "vehicles.view",
            "parts.list",
            "parts.view",
            "parts.create",
            "parts.edit",
            "items.list",
            "items.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
        ],
        "maintenance_team_manager" => [
            "admin.access",
            "me.security",
            "maintenancerequest.edit",
            "maintenancerequest.list",
            "maintenancerequest.settings",
            "maintenancerequest.view",
            "maintenancerequest.start",
            "maintenanceactivity.create",
            "maintenanceactivity.edit",
            "maintenanceactivity.view",
            "maintenanceactivity.settings",
            "vehicles.list",
            "vehicles.settings",
            "vehicles.view",
            "parts.list",
            "parts.view",
            "parts.settings",
            "parts.create",
            "parts.edit",
            "items.list",
            "items.view",
            "items.settings",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
            "purchaserequisitions.settings",
        ],
        "maintenance_team_leader" => [
            "admin.access",
            "me.security",
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "maintenanceactivity.list",
            "maintenanceactivity.view",
            "vehicles.list",
            "vehicles.view",
            "parts.list",
            "parts.view",
            "items.list",
            "items.view",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "mechanic" => [
            "admin.access",
            "me.security",
            "storerequisitions.create",
            "storerequisitions.edit",
            "storerequisitions.list",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.view",
        ],
        "general_management" => [
            "admin.access",
            "me.security",
            "admin.view",
            "banks.list",
            "banks.view",
            "departments.list",
            "departments.view",
            "disciplines.*",
            "grievances.*",
            "branches.list",
            "branches.view",
            "employees.list",
            "employees.all_access",
            "employees.view",
            "personnels.list",
            "personnels.view",
            "leaves.*",
            "performances.list",
            "performances.view",
            "recruitments.list",
            "recruitments.view",
            "exits.*",
            "items.list",
            "items.view",
            "parts.list",
            "parts.view",
            "suppliers.list",
            "suppliers.view",
            "clients.list",
            "clients.all_access",
            "clients.view",
            "quotes.list",
            "quotes.all_access",
            "quotes.view",
            "quotes.create",
            "quotes.edit",
            "salesinvoices.list",
            "salesinvoices.all_access",
            "salesinvoices.view",
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.all_access",
            "purchaserequisitions.view",
            "purchaseorders.list",
            "purchaseorders.all_access",
            "purchaseorders.view",
            "goodsreceiving.list",
            "goodsreceiving.all_access",
            "goodsreceiving.view",
            "storeissuevouchers.list",
            "storeissuevouchers.all_access",
            "storeissuevouchers.view",
            "reports.*",
            "statusreports.*",
            "quotereports.*",
            "salesreports.*",
            "inventoryreport.*",
            "maintenancereport.*",
            "statustracker.*",
            "documents.*",
            "itemsadjustment.list",
            "itemsadjustment.view",
            "jobs.list",
            "jobs.all_access",
            "jobs.view",
            "loans.list",
            "loans.view",
        ],
        "auditor" => [
            "admin.access",
            "admin.view",
            "me.security",
            // --- HR & EMPLOYEE AUDIT ---
            "employees.list",
            "employees.all_access",
            "employees.view",
            "grievances.list",
            "grievances.all_access",
            "grievances.view",
            "performances.list",
            "performances.all_access",
            "performances.view",
            "personnels.list",
            "personnels.all_access",
            "personnels.view",
            "jobs.list",
            "jobs.all_access",
            "jobs.view",
            "recruitment.list",
            "recruitment.all_access",
            "recruitment.view",
            "leaves.list",
            "leaves.all_access",
            "leaves.view",
            "transfers.list",
            "transfers.all_access",
            "transfers.view",
            "disciplines.list",
            "disciplines.all_access",
            "disciplines.view",
            "exits.list",
            "exits.all_access",
            "exits.create",
            "exits.edit",
            "exits.view",
            "trainings.list",
            "trainings.all_access",
            "trainings.view",
            // --- PAYROLL AND WORK ENTRIES AUDIT ---
            "payroll.list",
            "payroll.all_access",
            "payroll.view",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
            "workentries.list",
            "workentries.all_access",
            "workentries.view",
            // --- PROCUREMENT & STORE AUDIT ---
            "storerequisitions.list",
            "storerequisitions.all_access",
            "storerequisitions.view",
            "purchaserequisitions.list",
            "purchaserequisitions.all_access",
            "purchaserequisitions.view",
            "purchaserequisitions.print",
            "purchaseorders.list",
            "purchaseorders.all_access",
            "purchaseorders.view",
            "purchaseorders.print",
            "goodsreceiving.list",
            "goodsreceiving.all_access",
            "goodsreceiving.view",
            "goodsreceiving.print",
            "storeissuevouchers.list",
            "storeissuevouchers.all_access",
            "storeissuevouchers.view",
            "storeissuevouchers.print",
            "suppliers.list",
            "suppliers.all_access",
            "suppliers.view",
            // --- SALES & CLIENTS AUDIT ---
            "clients.list",
            "clients.all_access",
            "clients.view",
            "quotes.list",
            "quotes.all_access",
            "quotes.view",
            "quotes.print",
            "salesinvoices.list",
            "salesinvoices.all_access",
            "salesinvoices.view",
            "salesinvoices.print",
            // --- MAINTENANCE ---
            "maintenancerequest.list",
            "maintenancerequest.all_access",
            "maintenancerequest.view",
            "maintenanceactivity.list",
            "maintenanceactivity.all_access",
            // --- SYSTEM LOGS & REPORTS ---
            "reports.*",
            "inventoryreport.*",
            "salesreports.*",
            "maintenancereport.*",
            "quotereports.*",
            "statusreports.*",
            // --- GENERAL LISTS ---
            "banks.list",
            "banks.view",
            "departments.list",
            "departments.view",
            "branches.list",
            "branches.view",
            "items.list",
            "items.view",
            "itemsadjustment.list",
            "itemsadjustment.view",
            "parts.list",
            "parts.view",
            "vehicleidentification.list",
            "vehicleidentification.view",
            "stocktransfer.view",
            "stocktransfer.view",
            "warehouselocations.list",
            "warehouselocations.view",
            "vehicles.list",
            "vehicles.view",
            "documents.list",
            "documents.all_access",
            "documents.view",
        ],
    ];
}
