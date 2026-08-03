<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('payroll-sheet/(:segment)', '\\App\\Modules\\Payroll\\Controllers\\PublicPayrollSheetController::show/$1');

$routes->get('erca/(:any)', '\\App\\Modules\\Payroll\\Controllers\\PublicErcaAssetsController::serve/$1');
$routes->get('erca/(:any)/(:any)', '\\App\\Modules\\Payroll\\Controllers\\PublicErcaAssetsController::serve/$1/$2');
$routes->get('erca/(:any)/(:any)/(:any)', '\\App\\Modules\\Payroll\\Controllers\\PublicErcaAssetsController::serve/$1/$2/$3');

$routes->get('payroll-sheet/(:segment)/erca/income-tax-summary', '\\App\\Modules\\Payroll\\Controllers\\PublicPayrollErcaController::incomeTaxSummary/$1');
$routes->get('payroll-sheet/(:segment)/erca/income-tax-details', '\\App\\Modules\\Payroll\\Controllers\\PublicPayrollErcaController::incomeTaxDetails/$1');
$routes->get('payroll-sheet/(:segment)/erca/pension-tax-summary', '\\App\\Modules\\Payroll\\Controllers\\PublicPayrollErcaController::pensionTaxSummary/$1');
$routes->get('payroll-sheet/(:segment)/erca/pension-tax-details', '\\App\\Modules\\Payroll\\Controllers\\PublicPayrollErcaController::pensionTaxDetails/$1');

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Payroll\Controllers'], static function ($routes) {
    $routes->group('payroll', static function ($routes) {
        // Main Payroll routes - redirect to Banks for now
        $routes->get('/', 'BanksController::index', ['as' => 'payroll-list']);
        $routes->get('list', 'BanksController::index');
        $routes->get('new', 'BanksController::create', ['as' => 'payroll-new']);
        $routes->post('create', 'BanksController::save', ['as' => 'payroll-create']);
        $routes->get('show/(:segment)', 'BanksController::show/$1', ['as' => 'payroll-show']);
        $routes->get('edit/(:segment)', 'BanksController::edit/$1', ['as' => 'payroll-edit']);
        $routes->post('update/(:segment)', 'BanksController::save/$1', ['as' => 'payroll-update']);
        $routes->post('delete/(:segment)', 'BanksController::delete/$1', ['as' => 'payroll-delete']);

        // Banks routes within Payroll module
        $routes->group('banks', static function ($routes) {
            $routes->get('/', 'BanksController::index', ['as' => 'payroll-banks-list']);
            $routes->get('create', 'BanksController::create', ['as' => 'payroll-banks-create']);
            $routes->post('save', 'BanksController::save', ['as' => 'payroll-banks-save']);
            $routes->get('show/(:segment)', 'BanksController::show/$1', ['as' => 'payroll-banks-show']);
            $routes->get('edit/(:segment)', 'BanksController::edit/$1', ['as' => 'payroll-banks-edit']);
            $routes->get('delete-modal/(:segment)', 'BanksController::deleteModal/$1', ['as' => 'payroll-banks-delete-modal']);
            $routes->post('delete/(:segment)', 'BanksController::delete/$1', ['as' => 'payroll-banks-delete']);
            $routes->get('debug', 'BanksController::debug', ['as' => 'payroll-banks-debug']);
        });

        // Vehicles routes within Payroll module
        $routes->group('vehicles', static function ($routes) {
            $routes->get('/', 'VehiclesController::index', ['as' => 'payroll-vehicles-list']);
            $routes->get('create', 'VehiclesController::create', ['as' => 'payroll- vehicles-create']);
            $routes->post('save', 'VehiclesController::save', ['as' => 'payroll- vehicles-save']);
            $routes->get('show/(:segment)', 'VehiclesController::show/$1', ['as' => 'payroll- vehicles-show']);
            $routes->get('edit/(:segment)', 'VehiclesController::edit/$1', ['as' => 'payroll- vehicles-edit']);
            $routes->get('delete/(:segment)', 'VehiclesController::delete/$1', ['as' => 'payroll- vehicles-delete']);
            $routes->get('debug', 'VehiclesController::debug', ['as' => 'payroll- vehicles-debug']);
            $routes->get('fixHashIds', 'VehiclesController::fixHashIds', ['as' => 'payroll- vehicles-fix-hash-ids']);
        });

        // Income Tax Rules routes within Payroll module
        $routes->group('income-tax-rules', static function ($routes) {
            $routes->get('/', 'IncomeTaxRulesController::index', ['as' => 'payroll-income-tax-rules-list']);
            $routes->get('create', 'IncomeTaxRulesController::create', ['as' => 'payroll-income-tax-rules-create']);
            $routes->post('save', 'IncomeTaxRulesController::save', ['as' => 'payroll-income-tax-rules-save']);
            $routes->get('show/(:segment)', 'IncomeTaxRulesController::show/$1', ['as' => 'payroll-income-tax-rules-show']);
            $routes->get('edit/(:segment)', 'IncomeTaxRulesController::edit/$1', ['as' => 'payroll-income-tax-rules-edit']);
            $routes->get('delete-modal/(:segment)', 'IncomeTaxRulesController::deleteModal/$1', ['as' => 'payroll-income-tax-rules-delete-modal']);
            $routes->post('delete/(:segment)', 'IncomeTaxRulesController::delete/$1', ['as' => 'payroll-income-tax-rules-delete']);
        });

        // Benefit Types routes within Payroll module
        $routes->group('benefit-types', static function ($routes) {
            $routes->get('/', 'BenefitTypesController::index', ['as' => 'payroll-benefit-types-list']);
            $routes->get('create', 'BenefitTypesController::create', ['as' => 'payroll-benefit-types-create']);
            $routes->post('save', 'BenefitTypesController::save', ['as' => 'payroll-benefit-types-save']);
            $routes->get('show/(:segment)', 'BenefitTypesController::show/$1', ['as' => 'payroll-benefit-types-show']);
            $routes->get('edit/(:segment)', 'BenefitTypesController::edit/$1', ['as' => 'payroll-benefit-types-edit']);
            $routes->get('delete-modal/(:segment)', 'BenefitTypesController::deleteModal/$1', ['as' => 'payroll-benefit-types-delete-modal']);
            $routes->post('delete/(:segment)', 'BenefitTypesController::delete/$1', ['as' => 'payroll-benefit-types-delete']);
        });

        // Benefits routes within Payroll module
        $routes->group('benefits', static function ($routes) {
            $routes->get('/', 'BenefitsController::index', ['as' => 'payroll-benefits-list']);
            $routes->get('create', 'BenefitsController::create', ['as' => 'payroll-benefits-create']);
            $routes->post('save', 'BenefitsController::save', ['as' => 'payroll-benefits-save']);
            $routes->get('show/(:segment)', 'BenefitsController::show/$1', ['as' => 'payroll-benefits-show']);
            $routes->get('edit/(:segment)', 'BenefitsController::edit/$1', ['as' => 'payroll-benefits-edit']);
            $routes->get('delete-modal/(:segment)', 'BenefitsController::deleteModal/$1', ['as' => 'payroll-benefits-delete-modal']);
            $routes->match(['GET', 'POST'], 'delete/(:segment)', 'BenefitsController::delete/$1', ['as' => 'payroll-benefits-delete']);
            $routes->get('delete', static function() { 
                return redirect()->to(site_url(ADMIN_AREA . '/payroll/benefits')); 
            }, ['as' => 'payroll-benefits-delete-noid']);
        });

        // Deduction Types routes within Payroll module
        $routes->group('deduction-types', static function ($routes) {
            $routes->get('/', 'DeductionTypesController::index', ['as' => 'payroll-deduction-types-list']);
            $routes->get('create', 'DeductionTypesController::create', ['as' => 'payroll-deduction-types-create']);
            $routes->post('save', 'DeductionTypesController::save', ['as' => 'payroll-deduction-types-save']);
            $routes->get('show/(:segment)', 'DeductionTypesController::show/$1', ['as' => 'payroll-deduction-types-show']);
            $routes->get('edit/(:segment)', 'DeductionTypesController::edit/$1', ['as' => 'payroll-deduction-types-edit']);
            $routes->get('delete-modal/(:segment)', 'DeductionTypesController::deleteModal/$1', ['as' => 'payroll-deduction-types-delete-modal']);
            $routes->post('delete/(:segment)', 'DeductionTypesController::delete/$1', ['as' => 'payroll-deduction-types-delete']);
        });
        // Provident Fund Plans routes within Payroll module
        $routes->group('provident-fund-plans', static function ($routes) {
            $routes->get('/', 'ProvidentFundPlansController::index', ['as' => 'payroll-provident-fund-plans-list']);
            $routes->get('create', 'ProvidentFundPlansController::create', ['as' => 'payroll-provident-fund-plans-create']);
            $routes->post('save', 'ProvidentFundPlansController::save', ['as' => 'payroll-provident-fund-plans-save']);
            $routes->get('show/(:segment)', 'ProvidentFundPlansController::show/$1', ['as' => 'payroll-provident-fund-plans-show']);
            $routes->get('edit/(:segment)', 'ProvidentFundPlansController::edit/$1', ['as' => 'payroll-provident-fund-plans-edit']);
            $routes->get('delete-modal/(:segment)', 'ProvidentFundPlansController::deleteModal/$1', ['as' => 'payroll-provident-fund-plans-delete-modal']);
            $routes->post('delete/(:segment)', 'ProvidentFundPlansController::delete/$1', ['as' => 'payroll-provident-fund-plans-delete']);
        });

        // Pension Rules routes within Payroll module
        $routes->group('pension-rules', static function ($routes) {
            $routes->get('/', 'PensionRulesController::index', ['as' => 'payroll-pension-rules-list']);
            $routes->get('create', 'PensionRulesController::create', ['as' => 'payroll-pension-rules-create']);
            $routes->post('save', 'PensionRulesController::save', ['as' => 'payroll-pension-rules-save']);
            $routes->get('show/(:segment)', 'PensionRulesController::show/$1', ['as' => 'payroll-pension-rules-show']);
            $routes->get('edit/(:segment)', 'PensionRulesController::edit/$1', ['as' => 'payroll-pension-rules-edit']);
            $routes->get('delete-modal/(:segment)', 'PensionRulesController::deleteModal/$1', ['as' => 'payroll-pension-rules-delete-modal']);
            $routes->post('delete/(:segment)', 'PensionRulesController::delete/$1', ['as' => 'payroll-pension-rules-delete']);
        });

        $routes->group('medical-excess', static function ($routes) {
            $routes->get('/', 'MedicalExcessController::index', ['as' => 'payroll-medical-excess-list']);
            $routes->get('create', 'MedicalExcessController::create', ['as' => 'payroll-medical-excess-create']);
            $routes->post('save', 'MedicalExcessController::save', ['as' => 'payroll-medical-excess-save']);
            $routes->get('show/(:segment)', 'MedicalExcessController::show/$1', ['as' => 'payroll-medical-excess-show']);
            $routes->get('edit/(:segment)', 'MedicalExcessController::edit/$1', ['as' => 'payroll-medical-excess-edit']);
            $routes->get('delete/(:segment)', 'MedicalExcessController::delete/$1', ['as' => 'payroll-medical-excess-delete']);
            $routes->post('calculate-balance', 'MedicalExcessController::calculateBalance', ['as' => 'payroll-medical-excess-calculate']);
        });
        $routes->group('work-entries', static function ($routes) {
            $routes->get('/', 'WorkEntriesController::index', ['as' => 'payroll-work-entries-list']);
            $routes->get('generate-modal', 'WorkEntriesController::loadGenerateModal', ['as' => 'payroll-work-entries-generate-modal']);
            $routes->get('regenerate-modal', 'WorkEntriesController::loadRegenerateModal', ['as' => 'payroll-work-entries-regenerate-modal']);
            $routes->get('mass-approve-modal', 'WorkEntriesController::massApproveModal', ['as' => 'payroll-work-entries-mass-approve-modal']);
            $routes->get('mass-unapprove-modal', 'WorkEntriesController::massUnapproveModal', ['as' => 'payroll-work-entries-mass-unapprove-modal']);
            $routes->post('mass-unapprove', 'WorkEntriesController::massUnapprove', ['as' => 'payroll-work-entries-mass-unapprove']);
            $routes->get('employee-approve-modal', 'WorkEntriesController::employeeApproveModal', ['as' => 'payroll-work-entries-employee-approve-modal']);
            $routes->post('generate', 'WorkEntriesController::generateEntries', ['as' => 'payroll-work-entries-generate']);
            $routes->get('show/(:segment)', 'WorkEntriesController::show/$1', ['as' => 'payroll-work-entries-show']);
            $routes->get('edit/(:segment)', 'WorkEntriesController::edit/$1', ['as' => 'payroll-work-entries-edit']);
            $routes->get('edit-modal/(:segment)', 'WorkEntriesController::editModal/$1', ['as' => 'payroll-work-entries-edit-modal']);
            $routes->post('save', 'WorkEntriesController::save', ['as' => 'payroll-work-entries-save']);
            $routes->post('approve/(:segment)', 'WorkEntriesController::approve/$1', ['as' => 'payroll-work-entries-approve']);
            $routes->post('reject/(:segment)', 'WorkEntriesController::reject/$1', ['as' => 'payroll-work-entries-reject']);
            $routes->post('mass-approve', 'WorkEntriesController::massApprove', ['as' => 'payroll-work-entries-mass-approve']);
            $routes->post('employee-bulk-update-status', 'WorkEntriesController::employeeBulkUpdateStatus', ['as' => 'payroll-work-entries-employee-bulk-update-status']);
           $routes->post('employee-regenerate-entries', 'WorkEntriesController::employeeRegenerateEntries', ['as' => 'payroll-work-entries-employee-regenerate-entries']);
            $routes->get('employee-regenerate-modal', 'WorkEntriesController::employeeRegenerateModal', ['as' => 'payroll-work-entries-employee-regenerate-modal']);
            $routes->get('delete/(:segment)', 'WorkEntriesController::delete/$1', ['as' => 'payroll-work-entries-delete']);
            $routes->get('ajax-calendar', 'WorkEntriesController::ajaxCalendar');
            $routes->get('ajax-skipped-employees-modal', 'WorkEntriesController::ajaxSkippedEmployeesModal');

            $routes->get('loadImportModal', 'WorkEntriesController::loadImportModal');
            $routes->get('downloadTemplate', 'WorkEntriesController::downloadTemplate');
            $routes->post('importAttendance', 'WorkEntriesController::importAttendance');
        });

        // Payroll Periods Routes
                

        $routes->group('periods', static function ($routes) {
            $routes->get('/', 'PayrollPeriodsController::index');
            $routes->get('create', 'PayrollPeriodsController::create');
            $routes->post('store', 'PayrollPeriodsController::store');
            $routes->get('show/(:segment)', 'PayrollPeriodsController::show/$1');
            $routes->get('edit/(:segment)', 'PayrollPeriodsController::edit/$1');
            $routes->post('update/(:segment)', 'PayrollPeriodsController::update/$1');
            $routes->get('delete/(:segment)', 'PayrollPeriodsController::delete/$1');
            $routes->get('delete-period-modal/(:segment)', 'PayrollPeriodsController::deletePeriodModal/$1');
            $routes->post('delete-period/(:segment)', 'PayrollPeriodsController::deletePeriod/$1');
            $routes->get('change-status-modal/(:segment)', 'PayrollPeriodsController::changeStatusModal/$1');
            $routes->post('change-status/(:segment)', 'PayrollPeriodsController::changeStatus/$1');
            $routes->post('bulk-change-status', 'PayrollPeriodsController::bulkChangeStatus');
            $routes->get('generate-next-modal', 'PayrollPeriodsController::generateNextModal');
            $routes->get('create-period-modal', 'PayrollPeriodsController::createModal');
            $routes->get('edit-period-modal/(:segment)', 'PayrollPeriodsController::editModal/$1');
            $routes->get('generate-for-branch-modal/(:segment)', 'PayrollPeriodsController::generateForBranchModal/$1');
            $routes->post('generate-next', 'PayrollPeriodsController::generateNext');
            $routes->post('ajax-action', 'PayrollPeriodsController::ajaxAction');
            $routes->get('generate-payroll/(:segment)', 'PayrollPeriodsController::generatePayroll/$1');
            $routes->get('generate-missing-payroll/(:segment)', 'PayrollPeriodsController::generateMissingPayroll/$1');
            $routes->get('generate-missing-payroll-modal/(:segment)', 'PayrollPeriodsController::generateMissingPayrollModal/$1');
            $routes->get('payroll-sheets/(:segment)', 'PayrollPeriodsController::viewPayrollSheets/$1');
            $routes->get('payroll-sheet-details/(:segment)', 'PayrollPeriodsController::viewPayrollSheetDetails/$1');
            $routes->get('verify-sheet-modal/(:segment)', 'PayrollPeriodsController::verifySheetModal/$1');
            $routes->get('approve-sheet-modal/(:segment)', 'PayrollPeriodsController::approveSheetModal/$1');
            $routes->get('paid-sheet-modal/(:segment)', 'PayrollPeriodsController::paidSheetModal/$1');
            $routes->get('back-to-verify-sheet-modal/(:segment)', 'PayrollPeriodsController::backToVerifySheetModal/$1');
            $routes->get('return-to-draft-sheet-modal/(:segment)', 'PayrollPeriodsController::returnToDraftSheetModal/$1');
            $routes->match(['GET', 'POST'], 'bulk-verify-modal/(:segment)', 'PayrollPeriodsController::bulkVerifyModal/$1');
            $routes->match(['GET', 'POST'], 'bulk-approve-modal/(:segment)', 'PayrollPeriodsController::bulkApproveModal/$1');
            $routes->match(['GET', 'POST'], 'bulk-paid-modal/(:segment)', 'PayrollPeriodsController::bulkPaidModal/$1');
            $routes->match(['GET', 'POST'], 'bulk-return-to-draft-modal/(:segment)', 'PayrollPeriodsController::bulkReturnToDraftModal/$1');
            $routes->match(['GET', 'POST'], 'bulk-back-to-verify-modal/(:segment)', 'PayrollPeriodsController::bulkBackToVerifyModal/$1');
            $routes->get('export-modal/(:segment)', 'PayrollPeriodsController::exportModal/$1');
            $routes->post('update-sheet-status/(:segment)', 'PayrollPeriodsController::updateSheetStatus/$1');
            $routes->post('bulk-update-status/(:segment)', 'PayrollPeriodsController::bulkUpdateStatus/$1');
            $routes->get('export-payroll/(:segment)', 'PayrollPeriodsController::exportPayroll/$1');
            $routes->get('delete-payroll-sheets/(:segment)', 'PayrollPeriodsController::deletePayrollSheets/$1');
            $routes->post('delete-payroll-sheet/(:segment)', 'PayrollPeriodsController::deletePayrollSheet/$1');
            $routes->get('delete-payroll-sheet-modal/(:segment)', 'PayrollPeriodsController::deletePayrollSheetModal/$1');
            $routes->get('regenerate-sheet-modal/(:segment)', 'PayrollPeriodsController::regenerateSheetModal/$1');
            $routes->match(['GET', 'POST'], 'regenerate-payroll-sheet/(:segment)', 'PayrollPeriodsController::regeneratePayrollSheet/$1');
            $routes->get('edit-sheet-modal/(:segment)', 'PayrollPeriodsController::editSheetModal/$1');
            $routes->post('update-payroll-sheet/(:segment)', 'PayrollPeriodsController::updatePayrollSheet/$1');
            $routes->get('ajax-skipped-employees-modal/(:segment)', 'PayrollPeriodsController::ajaxSkippedEmployeesModal/$1');
        });

 

        // Payroll Reports Routes
        $routes->group('reports', static function ($routes) {
            $routes->get('/', 'PayrollReportsController::index');
            $routes->get('export/(:segment)', 'PayrollReportsController::export/$1');
            $routes->get('print/(:segment)/(:segment)', 'PayrollReportsController::print/$1/$2');

            $routes->get('print-bank-letter/(:segment)/(:num)', 'PayrollReportsController::printBankLetter/$1/$2');
            $routes->get('print-bank-letters/(:segment)', 'PayrollReportsController::printBankLetters/$1');
            
            $routes->get('analytics/summary', 'PayrollReportsController::analyticsSummary');
            $routes->get('analytics/gross-pay-trend', 'PayrollReportsController::analyticsGrossPayTrend');
            $routes->get('analytics/branch-analysis', 'PayrollReportsController::analyticsBranchAnalysis');
            $routes->get('analytics/department-analysis', 'PayrollReportsController::analyticsDepartmentAnalysis');
            $routes->get('analytics/benefits-analysis', 'PayrollReportsController::analyticsBenefitsAnalysis');
            $routes->get('analytics/tax-analysis', 'PayrollReportsController::analyticsTaxAnalysis');
            $routes->get('analytics/absenteeism-analysis', 'PayrollReportsController::analyticsAbsenteeismAnalysis');
            $routes->get('analytics/overtime-analysis', 'PayrollReportsController::analyticsOvertimeAnalysis');
            $routes->get('analytics/salary-distribution', 'PayrollReportsController::analyticsSalaryDistribution');
        });

    });
});
