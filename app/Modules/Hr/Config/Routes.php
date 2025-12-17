<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Hr\Controllers'], static function ($routes) {
    
    //  Manage Employees  
    $routes->match(['GET', 'POST'], 'hr/employees', 'EmployeesController::list', ['as' => 'employees-list']);
    $routes->get('hr/employees/new', 'EmployeesController::create', ['as' => 'employee-new']);
    $routes->get('hr/employees/show/(:any)', 'EmployeesController::show/$1', ['as' => 'employee-show']);
    $routes->get('hr/employees/edit/(:any)', 'EmployeesController::edit/$1', ['as' => 'employee-edit']);
    $routes->post('hr/employees/save', 'EmployeesController::save');
    $routes->get('hr/employees/(:num)/delete', 'EmployeesController::delete/$1', ['as' => 'employee-delete']);
    $routes->post('hr/employees/attachment/(:any)', 'EmployeesController::Attachment/$1');
    $routes->post('hr/employees/delete-batch', 'EmployeesController::deleteBatch');
    $routes->post('hr/employees/validateField/(:any)', 'EmployeesController::validateField/$1');
    $routes->post('hr/employees/AddWorkExperanceEmployee/(:any)', 'EmployeesController::addWorkExperanceEmployee/$1');
    $routes->post('hr/employees/AddEmployeeEducation/(:any)', 'EmployeesController::addEmployeeEducation/$1');
    $routes->post('hr/employees/RemoveEmployeeWorkExperience/(:any)', 'EmployeesController::removeEmployeeWorkExperience/$1');
    $routes->post('hr/employees/RemoveEmployeeEducationHistory/(:any)', 'EmployeesController::removeEmployeeEducationHistory/$1');
    $routes->post('hr/employees/editWorkExperanceEmployee/(:any)', 'EmployeesController::editWorkExperanceEmployee/$1');
    $routes->post('hr/employees/editEducationForApplicant/(:any)', 'EmployeesController::editEducationForApplicant/$1');
    $routes->post('hr/employees/medicalAttachment/(:any)', 'EmployeesController::medicalAttachment/$1');
    $routes->post('hr/employees/personalGuarantorAttachment/(:any)', 'EmployeesController::personalGuarantorAttachment/$1');
    $routes->post('hr/employees/experienceAttachment/(:any)', 'EmployeesController::experienceAttachment/$1');
    $routes->post('hr/employees/RemovePersonalGuarantor/(:any)', 'EmployeesController::removePersonalGuarantor/$1');
    $routes->post('hr/employees/RemoveExperience/(:any)', 'EmployeesController::removeExperience/$1');
    $routes->post('hr/employees/RemoveMedical/(:any)', 'EmployeesController::removeMedical/$1');
    $routes->post('hr/employees/RemovePolice/(:any)', 'EmployeesController::removePolice/$1');

    //htmx
    $routes->get('hr/employees/addWorkExperienceEmployee/(:any)', 'EmployeesController::addWorkExperienceEmployee/$1');
    $routes->get('hr/employees/addEducationEmployee/(:any)', 'EmployeesController::addEducationEmployee/$1');
    $routes->get('hr/employees/remove_applicant_work_experience/(:any)', 'EmployeesController::removeWorkExperanceEmployee/$1');
    $routes->get('hr/employees/remove_employee_education/(:any)', 'EmployeesController::removeEducationEmployee/$1');
    $routes->get('hr/employees/edit_employee_work_experience/(:any)', 'EmployeesController::editEmployeeWorkExperience/$1');
    $routes->get('hr/employees/edit_employee_education/(:any)', 'EmployeesController::editEmployeeEducation/$1');
    $routes->get('hr/employees/addDocument/(:any)', 'EmployeesController::addDocument/$1');
    $routes->get('hr/employees/addMedicalDocument/(:any)', 'EmployeesController::addMedicalDocument/$1');
    $routes->get('hr/employees/addPersonalGuarantorDocument/(:any)', 'EmployeesController::addPersonalGuarantorDocument/$1');
    $routes->get('hr/employees/addExperienceDocument/(:any)', 'EmployeesController::addExperienceDocument/$1');
    $routes->get('hr/employees/personal_guarantor_document_remove/(:any)', 'EmployeesController::removePersonalGuarantorDocument/$1');
    $routes->get('hr/employees/experience_document_remove/(:any)', 'EmployeesController::removeExperienceDocument/$1');
    $routes->get('hr/employees/medical_document_remove/(:any)', 'EmployeesController::removeMedicalDocument/$1');
    $routes->get('hr/employees/police_document_remove/(:any)', 'EmployeesController::removePoliceDocument/$1');
    $routes->post('hr/employees/search', 'EmployeesController::search');

    // Payroll routes - GET for forms, POST for saving
    $routes->get('hr/employees/addBankAccount/(:any)', 'EmployeesController::addBankAccount/$1');
    $routes->post('hr/employees/saveBankAccount/(:any)', 'EmployeesController::saveBankAccount/$1');
    $routes->get('hr/employees/addBenefit/(:any)', 'EmployeesController::addBenefit/$1');
    $routes->post('hr/employees/saveBenefit/(:any)', 'EmployeesController::saveBenefit/$1');
    $routes->get('hr/employees/assignVehicle/(:any)', 'EmployeesController::assignVehicle/$1');
    $routes->post('hr/employees/saveVehicleAssignment/(:any)', 'EmployeesController::saveVehicleAssignment/$1');
    $routes->post('hr/employees/savePayrollSettings', 'EmployeesController::savePayrollSettings');
    $routes->get('hr/employees/getPayrollSettings/(:any)', 'EmployeesController::getPayrollSettings/$1');
    $routes->get('hr/employees/getBankAccounts/(:any)', 'EmployeesController::getBankAccounts/$1');
    $routes->get('hr/employees/getBenefits/(:any)', 'EmployeesController::getBenefits/$1');
    $routes->get('hr/employees/getVehicleAssignments/(:any)', 'EmployeesController::getVehicleAssignments/$1');
    $routes->get('hr/employees/getEmployeeByHashId/(:any)', 'EmployeesController::getEmployeeByHashId/$1');
    $routes->post('hr/employees/removeBankAccount/(:any)', 'EmployeesController::removeBankAccount/$1');
    $routes->delete('employees/removeBenefit/(:any)', 'EmployeesController::removeBenefit/$1');
    $routes->post('hr/employees/returnVehicle/(:any)', 'EmployeesController::returnVehicle/$1');

    // Deduction routes
    $routes->get('hr/employees/addDeduction/(:any)', 'EmployeesController::addDeduction/$1');
    $routes->post('hr/employees/saveDeduction/(:any)', 'EmployeesController::saveDeduction/$1');
    $routes->get('hr/employees/getDeductions/(:any)', 'EmployeesController::getDeductions/$1');
    $routes->delete('employees/removeDeduction/(:any)', 'EmployeesController::removeDeduction/$1');
    $routes->get('hr/employees/loadRemoveBankAccountModal/(:num)', 'EmployeesController::loadRemoveBankAccountModal/$1');
    $routes->get('hr/employees/loadRemoveBenefitModal/(:any)', 'EmployeesController::loadRemoveBenefitModal/$1');
    $routes->post('hr/employees/removeBenefit/(:segment)', 'EmployeesController::removeBenefit/$1');

    $routes->get('hr/employees/loadRemoveDeductionModal/(:any)', 'EmployeesController::loadRemoveDeductionModal/$1');
    $routes->post('hr/employees/removeDeduction/(:segment)', 'EmployeesController::removeDeduction/$1');
});
