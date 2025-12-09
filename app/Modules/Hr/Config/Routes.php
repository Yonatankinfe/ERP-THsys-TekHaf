<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Employees\Controllers'], static function ($routes) {
    //  Manage Employees
    /*$routes->match(['GET', 'POST'], 'employee', 'EmployeesController::listEmployees', ['as' => 'employees-list']);
    
    $routes->post('employee/save', 'EmployeesController::save');
    $routes->post('employee/update/(:segment)', 'EmployeesController::update/$1');
    $routes->get('employee/show/(:segment)', 'EmployeesController::show/$1');
    $routes->get('employee/edit/(:segment)', 'EmployeesController::edit/$1');
    */
  
    $routes->match(['GET', 'POST'], 'employees', 'EmployeesController::list', ['as' => 'employees-list']);
    $routes->get('employees/new', 'EmployeesController::create', ['as' => 'employee-new']);
    $routes->get('employees/show/(:any)', 'EmployeesController::show/$1', ['as' => 'employee-show']);

    $routes->get('employees/edit/(:any)', 'EmployeesController::edit/$1', ['as' => 'employee-edit']);

    $routes->post('employees/save', 'EmployeesController::save');
    $routes->get('employees/(:num)/delete', 'EmployeesController::delete/$1', ['as' => 'employee-delete']);

    $routes->post('employees/attachment/(:any)', 'EmployeesController::Attachment/$1');

    $routes->post('employees/delete-batch', 'EmployeesController::deleteBatch');
    $routes->post('employees/validateField/(:any)', 'EmployeesController::validateField/$1');
    $routes->post('employees/AddWorkExperanceEmployee/(:any)', 'EmployeesController::addWorkExperanceEmployee/$1');
    $routes->post('employees/AddEmployeeEducation/(:any)', 'EmployeesController::addEmployeeEducation/$1');
    $routes->post('employees/RemoveEmployeeWorkExperience/(:any)', 'EmployeesController::removeEmployeeWorkExperience/$1');
    $routes->post('employees/RemoveEmployeeEducationHistory/(:any)', 'EmployeesController::removeEmployeeEducationHistory/$1');
    $routes->post('employees/editWorkExperanceEmployee/(:any)', 'EmployeesController::editWorkExperanceEmployee/$1');
    $routes->post('employees/editEducationForApplicant/(:any)', 'EmployeesController::editEducationForApplicant/$1');
    $routes->post('employees/medicalAttachment/(:any)', 'EmployeesController::medicalAttachment/$1');
    $routes->post('employees/personalGuarantorAttachment/(:any)', 'EmployeesController::personalGuarantorAttachment/$1');
    $routes->post('employees/experienceAttachment/(:any)', 'EmployeesController::experienceAttachment/$1');
    $routes->post('employees/RemovePersonalGuarantor/(:any)', 'EmployeesController::removePersonalGuarantor/$1');
    $routes->post('employees/RemoveExperience/(:any)', 'EmployeesController::removeExperience/$1');
    $routes->post('employees/RemoveMedical/(:any)', 'EmployeesController::removeMedical/$1');
    $routes->post('employees/RemovePolice/(:any)', 'EmployeesController::removePolice/$1');

    //htmx
    $routes->get('employees/addWorkExperienceEmployee/(:any)', 'EmployeesController::addWorkExperienceEmployee/$1');
    $routes->get('employees/addEducationEmployee/(:any)', 'EmployeesController::addEducationEmployee/$1');
    $routes->get('employees/remove_applicant_work_experience/(:any)', 'EmployeesController::removeWorkExperanceEmployee/$1');
    $routes->get('employees/remove_employee_education/(:any)', 'EmployeesController::removeEducationEmployee/$1');
    $routes->get('employees/edit_employee_work_experience/(:any)', 'EmployeesController::editEmployeeWorkExperience/$1');
    $routes->get('employees/edit_employee_education/(:any)', 'EmployeesController::editEmployeeEducation/$1');
    $routes->get('employees/addDocument/(:any)', 'EmployeesController::addDocument/$1');
    $routes->get('employees/addMedicalDocument/(:any)', 'EmployeesController::addMedicalDocument/$1');
    $routes->get('employees/addPersonalGuarantorDocument/(:any)', 'EmployeesController::addPersonalGuarantorDocument/$1');
    $routes->get('employees/addExperienceDocument/(:any)', 'EmployeesController::addExperienceDocument/$1');
    $routes->get('employees/personal_guarantor_document_remove/(:any)', 'EmployeesController::removePersonalGuarantorDocument/$1');
    $routes->get('employees/experience_document_remove/(:any)', 'EmployeesController::removeExperienceDocument/$1');
    $routes->get('employees/medical_document_remove/(:any)', 'EmployeesController::removeMedicalDocument/$1');
    $routes->get('employees/police_document_remove/(:any)', 'EmployeesController::removePoliceDocument/$1');
    $routes->post('employees/search', 'EmployeesController::search');

    
    // Payroll routes - GET for forms, POST for saving
    $routes->get('employees/addBankAccount/(:any)', 'EmployeesController::addBankAccount/$1');
    $routes->post('employees/saveBankAccount/(:any)', 'EmployeesController::saveBankAccount/$1');
    $routes->get('employees/addBenefit/(:any)', 'EmployeesController::addBenefit/$1');
    $routes->post('employees/saveBenefit/(:any)', 'EmployeesController::saveBenefit/$1');
    $routes->get('employees/assignVehicle/(:any)', 'EmployeesController::assignVehicle/$1');
    $routes->post('employees/saveVehicleAssignment/(:any)', 'EmployeesController::saveVehicleAssignment/$1');
    $routes->post('employees/savePayrollSettings', 'EmployeesController::savePayrollSettings');
    $routes->get('employees/getPayrollSettings/(:any)', 'EmployeesController::getPayrollSettings/$1');
    $routes->get('employees/getBankAccounts/(:any)', 'EmployeesController::getBankAccounts/$1');
    $routes->get('employees/getBenefits/(:any)', 'EmployeesController::getBenefits/$1');
    $routes->get('employees/getVehicleAssignments/(:any)', 'EmployeesController::getVehicleAssignments/$1');
    $routes->get('employees/getEmployeeByHashId/(:any)', 'EmployeesController::getEmployeeByHashId/$1');
    $routes->post('employees/removeBankAccount/(:any)', 'EmployeesController::removeBankAccount/$1');
    $routes->delete('employees/removeBenefit/(:any)', 'EmployeesController::removeBenefit/$1');
    $routes->post('employees/returnVehicle/(:any)', 'EmployeesController::returnVehicle/$1');
    // Deduction routes
$routes->get('employees/addDeduction/(:any)', 'EmployeesController::addDeduction/$1');
$routes->post('employees/saveDeduction/(:any)', 'EmployeesController::saveDeduction/$1');
$routes->get('employees/getDeductions/(:any)', 'EmployeesController::getDeductions/$1');
$routes->delete('employees/removeDeduction/(:any)', 'EmployeesController::removeDeduction/$1');

$routes->get('employees/loadRemoveBankAccountModal/(:num)', 'EmployeesController::loadRemoveBankAccountModal/$1');
$routes->get('employees/loadRemoveBenefitModal/(:any)', 'EmployeesController::loadRemoveBenefitModal/$1');
$routes->post('employees/removeBenefit/(:segment)', 'EmployeesController::removeBenefit/$1');

$routes->get('employees/loadRemoveDeductionModal/(:any)', 'EmployeesController::loadRemoveDeductionModal/$1');
$routes->post('employees/removeDeduction/(:segment)', 'EmployeesController::removeDeduction/$1');
});
