<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Hr\Controllers'], static function ($routes) {

    //  Manage Employees 
    $routes->group('hr/employees', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'EmployeesController::list', ['as' => 'employees-list']);
        $routes->get('new', 'EmployeesController::create', ['as' => 'employee-new']);
        $routes->get('show/(:any)', 'EmployeesController::show/$1', ['as' => 'employee-show']);
        $routes->get('edit/(:any)', 'EmployeesController::edit/$1', ['as' => 'employee-edit']);
        $routes->post('save', 'EmployeesController::save');
        $routes->get('work-experience-letter-modal/(:any)', 'EmployeesController::workExperienceLetterModal/$1', ['as' => 'employee-work-experience-letter-modal']);
        $routes->get('educationListEmployee/(:any)', 'EmployeesController::educationListEmployee/$1', ['as' => 'employee-education-list']);
        $routes->get('hr/employees/(:num)/delete', 'EmployeesController::delete/$1', ['as' => 'employee-delete']);
        $routes->post('attachment/(:any)', 'EmployeesController::attachment/$1');
        $routes->post('delete-batch', 'EmployeesController::deleteBatch');
        $routes->get('get-employees-data', 'EmployeesController::getEmployeesData');
        $routes->post('validateField/(:any)', 'EmployeesController::validateField/$1');
        $routes->post('AddWorkExperanceEmployee/(:any)', 'EmployeesController::addWorkExperanceEmployee/$1');
        $routes->post('AddEmployeeEducation/(:any)', 'EmployeesController::addEmployeeEducation/$1');
        $routes->post('RemoveEmployeeWorkExperience/(:any)', 'EmployeesController::removeEmployeeWorkExperience/$1');
        $routes->post('RemoveEmployeeEducationHistory/(:any)', 'EmployeesController::removeEmployeeEducationHistory/$1');
        $routes->post('editWorkExperanceEmployee/(:any)', 'EmployeesController::editWorkExperanceEmployee/$1');
        $routes->post('editEducationForApplicant/(:any)', 'EmployeesController::editEducationForApplicant/$1');
        $routes->post('medicalAttachment/(:any)', 'EmployeesController::medicalAttachment/$1');
        $routes->post('personalGuarantorAttachment/(:any)', 'EmployeesController::personalGuarantorAttachment/$1');
        $routes->post('experienceAttachment/(:any)', 'EmployeesController::experienceAttachment/$1');
        $routes->post('RemovePersonalGuarantor/(:any)', 'EmployeesController::removePersonalGuarantor/$1');
        $routes->post('RemoveExperience/(:any)', 'EmployeesController::removeExperience/$1');
        $routes->post('RemoveMedical/(:any)', 'EmployeesController::removeMedical/$1');
        $routes->post('RemovePolice/(:any)', 'EmployeesController::removePolice/$1');
        $routes->get('addWorkExperienceEmployee/(:any)', 'EmployeesController::addWorkExperienceEmployee/$1');
        $routes->get('addEducationEmployee/(:any)', 'EmployeesController::addEducationEmployee/$1');
        $routes->get('remove_applicant_work_experience/(:any)', 'EmployeesController::removeWorkExperanceEmployee/$1');
        $routes->get('remove_employee_education/(:any)', 'EmployeesController::removeEducationEmployee/$1');
        $routes->get('edit_employee_work_experience/(:any)', 'EmployeesController::editEmployeeWorkExperience/$1');
        $routes->get('edit_employee_education/(:any)', 'EmployeesController::editEmployeeEducation/$1');
        $routes->get('addDocument/(:any)', 'EmployeesController::addDocument/$1');
        $routes->get('addMedicalDocument/(:any)', 'EmployeesController::addMedicalDocument/$1');
        $routes->get('addPersonalGuarantorDocument/(:any)', 'EmployeesController::addPersonalGuarantorDocument/$1');
        $routes->get('addExperienceDocument/(:any)', 'EmployeesController::addExperienceDocument/$1');
        $routes->get('personal_guarantor_document_remove/(:any)', 'EmployeesController::removePersonalGuarantorDocument/$1');
        $routes->get('experience_document_remove/(:any)', 'EmployeesController::removeExperienceDocument/$1');
        $routes->get('medical_document_remove/(:any)', 'EmployeesController::removeMedicalDocument/$1');
        $routes->get('police_document_remove/(:any)', 'EmployeesController::removePoliceDocument/$1');
        $routes->post('search', 'EmployeesController::search');
        $routes->get('addBankAccount/(:any)', 'EmployeesController::addBankAccount/$1');
        $routes->post('saveBankAccount/(:any)', 'EmployeesController::saveBankAccount/$1');
        $routes->get('addBenefit/(:any)', 'EmployeesController::addBenefit/$1');
        $routes->post('saveBenefit/(:any)', 'EmployeesController::saveBenefit/$1');
        $routes->get('assignVehicle/(:any)', 'EmployeesController::assignVehicle/$1');
        $routes->post('saveVehicleAssignment/(:any)', 'EmployeesController::saveVehicleAssignment/$1');
        $routes->post('savePayrollSettings', 'EmployeesController::savePayrollSettings');
        $routes->get('getPayrollSettings/(:any)', 'EmployeesController::getPayrollSettings/$1');
        $routes->get('getBankAccounts/(:any)', 'EmployeesController::getBankAccounts/$1');
        $routes->get('getBenefits/(:any)', 'EmployeesController::getBenefits/$1');
        $routes->get('getVehicleAssignments/(:any)', 'EmployeesController::getVehicleAssignments/$1');
        $routes->get('getEmployeeByHashId/(:any)', 'EmployeesController::getEmployeeByHashId/$1');
        $routes->get('editBankAccount/(:num)', 'EmployeesController::editBankAccount/$1');
        $routes->post('removeBankAccount/(:any)', 'EmployeesController::removeBankAccount/$1');
        $routes->delete('employees/removeBenefit/(:any)', 'EmployeesController::removeBenefit/$1');
        $routes->post('returnVehicle/(:any)', 'EmployeesController::returnVehicle/$1');
        $routes->get('addDeduction/(:any)', 'EmployeesController::addDeduction/$1');
        $routes->post('saveDeduction/(:any)', 'EmployeesController::saveDeduction/$1');
        $routes->get('getDeductions/(:any)', 'EmployeesController::getDeductions/$1');
        $routes->delete('employees/removeDeduction/(:any)', 'EmployeesController::removeDeduction/$1');
        $routes->get('loadRemoveBankAccountModal/(:num)', 'EmployeesController::loadRemoveBankAccountModal/$1');
        $routes->get('loadRemoveBenefitModal/(:any)', 'EmployeesController::loadRemoveBenefitModal/$1');
        $routes->post('removeBenefit/(:segment)', 'EmployeesController::removeBenefit/$1');
        $routes->get('loadRemoveDeductionModal/(:any)', 'EmployeesController::loadRemoveDeductionModal/$1');
        $routes->post('removeDeduction/(:segment)', 'EmployeesController::removeDeduction/$1');
        $routes->post('import', 'EmployeesController::import');
        $routes->get('import-employee-show', 'EmployeesController::importEmployeeShow', ['as' => 'employee-importEmployeeShow']);
        $routes->get('payslip-modal/(:any)', 'EmployeesController::payslipModal/$1');
        $routes->get('employee-list-download-modal', 'EmployeesController::employeeListDownload',['as' => 'employee-employeeListDownload']);
        $routes->post('download-employee-list', 'EmployeesController::downloadEmployeeList');
        $routes->post('export-excel', 'EmployeesController::exportEmployeeExcel');
        $routes->get('print-employee-list', 'EmployeesController::printEmployeeList',['as' => 'employee-print-employee-list']);
        $routes->post('generatePayslip/(:any)', 'EmployeesController::generatePayslip/$1');
        $routes->get('payslip-print/(:any)', 'EmployeesController::payslipPrint/$1');

        // Employee position assignments (position history)

        $routes->get('editPositionAssignment/(:num)', 'EmployeesController::editPositionAssignment/$1');
        $routes->post('updatePositionAssignment/(:num)', 'EmployeesController::updatePositionAssignment/$1');
        $routes->get('loadRemovePositionAssignmentModal/(:num)', 'EmployeesController::loadRemovePositionAssignmentModal/$1');
        $routes->post('removePositionAssignment/(:num)', 'EmployeesController::removePositionAssignment/$1');

    });


    //Leaves
    $routes->group('hr/leaves', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'LeavesController::list', ['as' => 'leaves-list']);
        $routes->get('get-leave-requests-data', 'LeavesController::getLeaveRequestsData');
        $routes->get('new', 'LeavesController::create', ['as' => 'leave-new']);
        $routes->get('addLeaveBalance', 'LeavesController::addLeaveBalance');
        $routes->get('edit/(:any)', 'LeavesController::edit/$1', ['as' => 'leave-edit']);
        $routes->get('downloadLeaveImportFormat', 'LeavesController::downloadLeaveImportFormat', ['as' => 'leave-downloadImportFormat']);
        $routes->post('approve/(:any)', 'LeavesController::approve/$1');
        $routes->post('delete-document/(:num)', 'LeavesController::deleteDocument/$1');
        $routes->post('rejected/(:any)', 'LeavesController::rejected/$1');
        $routes->post('edit-request/(:any)', 'LeavesController::editRequest/$1');
        $routes->post('backtodraft/(:any)', 'LeavesController::backToDraft/$1');
        $routes->post('request-approval/(:any)', 'LeavesController::requestApproval/$1');
        $routes->post('addNewBalance/(:any)', 'LeavesController::addNewBalance/$1');
        $routes->get('requestLeaveBalance', 'LeavesController::requestLeaveBalance');
        $routes->get('import-leave','LeavesController::importLeaveShow',['as' => 'leave-import']);
        $routes->post('savePlan', 'LeavesController::savePlan');
        $routes->post('importLeave', 'LeavesController::importLeave');
        $routes->post('requestApprovalLeave/(:any)', 'LeavesController::requestApprovalLeave/$1');
        $routes->post('requestRenewalBalance/(:any)', 'LeavesController::requestRenewalBalance/$1');
        $routes->post('rejectRenewalRequest/(:any)', 'LeavesController::rejectRenewalRequest/$1');
        $routes->post('approveRenewalRequest/(:any)', 'LeavesController::approveRenewalRequest/$1');
        $routes->post('bulkRenewalSave', 'LeavesController::bulkRenewalSave');
        $routes->get('rejectRequestForm/(:any)', 'LeavesController::rejectRequestForm/$1');
        $routes->get('edit-Balance-From/(:any)','LeavesController::editBalanceFrom/$1');
        $routes->post('updateLeaveBalance/(:any)', 'LeavesController::updateLeaveBalance/$1');
        $routes->get('approvalRequestForm/(:any)', 'LeavesController::approvalRequestForm/$1');
        $routes->get('requestRenewal/(:any)', 'LeavesController::requestRenewal/$1');
        $routes->get('showPlan/(:any)', 'LeavesController::showPlan/$1');
        $routes->get('createPlan/(:any)', 'LeavesController::createPlan/$1');
        $routes->get('request-approvalfrom/(:any)', 'LeavesController::requestApprovalForm/$1');
        $routes->get('showLeave/(:any)', 'LeavesController::showLeave/$1');
        $routes->get('view/(:any)', 'LeavesController::viewLeave/$1', ['as' => 'leave-show']);
        $routes->get('approvalform/(:any)', 'LeavesController::approvalForm/$1', ['as' => 'leave-approvalform']);
        $routes->get('backtodraftform/(:any)', 'LeavesController::backtoDraftForm/$1', ['as' => 'leave-backtodraftform']);
        $routes->get('rejectedform/(:any)?', 'LeavesController::rejectedForm/$1', ['as' => 'leave-rejectedform']);
        $routes->get('requestform/(:any)?', 'LeavesController::requestForm/$1', ['as' => 'leave-requestform']);
        $routes->get('requestLeave/(:any)', 'LeavesController::requestLeave/$1', ['as' => 'leave-requestLeave']);
        $routes->post('save', 'LeavesController::save');
        $routes->get('editLeave/(:any)', 'LeavesController::editLeave/$1');
        $routes->get('leaves/(:num)/delete', 'LeavesController::delete/$1', ['as' => 'leave-delete']);
        $routes->post('delete-batch', 'LeavesController::deleteBatch');
        $routes->get('show', 'LeavesController::showAll');
        $routes->get('addbalance/(:any)', 'LeavesController::addBalance/$1');
        $routes->post('validateField/(:any)', 'LeavesController::validateField/$1');

    });

    $routes->group('hr/disciplines', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'DisciplinesController::list', ['as' => 'disciplines-list']);
        $routes->get('new', 'DisciplinesController::create', ['as' => 'discipline-new']);
        $routes->get('show/(:any)', 'DisciplinesController::show/$1', ['as' => 'discipline-show']);
        $routes->get('edit/(:any)', 'DisciplinesController::edit/$1', ['as' => 'discipline-edit']);
        $routes->post('request-approval/(:any)', 'DisciplinesController::requestApproval/$1');
        $routes->post('approve/(:any)', 'DisciplinesController::approve/$1');
        $routes->post('rejected/(:any)', 'DisciplinesController::rejected/$1');
        $routes->post('backtodraft/(:any)', 'DisciplinesController::backToDraft/$1');
        $routes->get('approvalform/(:any)', 'DisciplinesController::approvalForm/$1', ['as' => 'discipline-approvalform']);
        $routes->get('showForm/(:any)', 'DisciplinesController::showForm/$1');
        $routes->get('rejectedform/(:any)?', 'DisciplinesController::rejectedForm/$1', ['as' => 'discipline-rejectedform']);
        $routes->get('requestform/(:any)?', 'DisciplinesController::requestForm/$1', ['as' => 'discipline-requestform']);
        $routes->post('search', 'DisciplinesController::search');
        $routes->post('save', 'DisciplinesController::save');
        $routes->get('disciplines/(:num)/delete', 'DisciplinesController::delete/$1', ['as' => 'discipline-delete']);
        $routes->post('delete-batch', 'DisciplinesController::deleteBatch');
        $routes->post('validateField/(:any)', 'DisciplinesController::validateField/$1');

    });

    //performances

    $routes->group('hr/bsc', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'PerformancesController::list', ['as' => 'performances-list']);
        $routes->get('new', 'PerformancesController::create', ['as' => 'performance-new']);
        $routes->get('newGoal/(:any)', 'PerformancesController::newGoal/$1', ['as' => 'performance-newGoal']);
        $routes->get('show/(:any)', 'PerformancesController::show/$1', ['as' => 'performance-show']);
        $routes->get('edit/(:any)', 'PerformancesController::edit/$1', ['as' => 'performance-edit']);
        $routes->get('newTasks/(:any)', 'PerformancesController::newTasks/$1', ['as' => 'performance-newTasks']);
        $routes->get('newTasks/(:any)', 'PerformancesController::newTasks/$1', ['as' => 'performance-newTasks']);
        $routes->post('saveTask/(:any)', 'PerformancesController::saveTask/$1', ['as' => 'performance-saveTask']);
        $routes->get('(:num)/delete', 'PerformancesController::delete/$1', ['as' => 'performance-delete']);
        $routes->get('edit-form/(:any)', 'PerformancesController::editForm/$1', ['as' => 'performance-editform']);
        $routes->post('delete-batch', 'PerformancesController::deleteBatch');
        $routes->post('editPerformanceSave/(:any)', 'PerformancesController::editPerformanceSave/$1');
        $routes->post('validateField/(:any)', 'PerformancesController::validateField/$1');
        $routes->post('newPerformanceSave', 'PerformancesController::newPerformanceSave', ['as' => 'performance-newPerformanceSave']);
        $routes->post('saveScore/(:any)', 'PerformancesController::saveScore/$1', ['as' => 'performance-saveScore']);
        $routes->post('save', 'PerformancesController::save');
        $routes->post('activePerformance/(:any)', 'PerformancesController::activePerformance/$1', ['as' => 'performance-activePerformance']);
        $routes->post('submitDepartmentPerformance/(:any)', 'PerformancesController::submitDepartmentPerformance/$1', ['as' => 'submitDepartmentPerformance']);
        $routes->post('saveGoalSetting/(:any)', 'PerformancesController::saveGoalSetting/$1');
        $routes->post('completePerformnace/(:any)', 'PerformancesController::completePerformnace/$1', ['as' => 'performance-completePerformnace']);
        $routes->get('departmentShow/(:any)', 'PerformancesController::departmentShow/$1', ['as' => 'performance-departmentShow']);
        $routes->get('showDepartmentCEO/(:segment)/(:segment)', 'PerformancesController::showDepartmentCEO/$1/$2', ['as' => 'performance-showDepartmentCEO']);
        $routes->get('overView/(:any)', 'PerformancesController::overView/$1', ['as' => 'performance-overView']);
        $routes->post('closePerfomance/(:any)', 'PerformancesController::closePerfomance/$1', ['as' => 'performance-closePerfomance']);
        $routes->post('saveSubGoalScore/(:any)', 'PerformancesController::saveSubGoalScore/$1', ['as' => 'performance-saveSubGoalScore']);
        $routes->get('activePerformanceForm/(:any)', 'PerformancesController::activePerformanceForm/$1', ['as' => 'performance-activePerformanceForm']);
        $routes->get('startPerformanceForm', 'PerformancesController::startPerformanceForm', ['as' => 'performance-newPerformance']);
        $routes->get('approvalform/(:any)', 'PerformancesController::approvalForm/$1', ['as' => 'performance-approvalform']);
        $routes->get('backtodraftform/(:any)', 'PerformancesController::backToDraftForm/$1', ['as' => 'performance-backtodraftform']);
        $routes->get('rejectedform/(:any)?', 'PerformancesController::rejectedForm/$1', ['as' => 'performance-rejectedform']);
        $routes->get('requestform/(:any)?', 'PerformancesController::requestForm/$1', ['as' => 'performance-requestform']);
        $routes->get('addScore/(:any)', 'PerformancesController::addScore/$1', ['as' => 'performance-addScore']);
        $routes->get('editGoal/(:any)', 'PerformancesController::editGoal/$1', ['as' => 'performance-editGoal']);
        $routes->get('addScoreForSubGoal/(:any)', 'PerformancesController::addScoreForSubGoal/$1', ['as' => 'performance-addScoreForSubGoal']);
    });



    $routes->group('hr/personnels', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'PersonnelController::list', ['as' => 'personnels-list']);
        $routes->post('search', 'PersonnelController::search');
        $routes->post('save', 'PersonnelController::save');
        $routes->post('delete-batch', 'PersonnelController::deleteBatch');
        $routes->post('validateField/(:any)', 'PersonnelController::validateField/$1');
        $routes->post('request-approval/(:any)', 'PersonnelController::requestApproval/$1');
        $routes->post('requestceo/(:any)', 'PersonnelController::requestCeoApproval/$1');
        $routes->post('approve/(:any)', 'PersonnelController::approve/$1');
        $routes->post('rejected/(:any)', 'PersonnelController::rejected/$1');
        $routes->post('backtodraft/(:any)', 'PersonnelController::backToDraft/$1');
        $routes->post('rejectedbyHR/(:any)', 'PersonnelController::rejectedByHR/$1');
        $routes->get('new', 'PersonnelController::create', ['as' => 'personnels-new']);
        $routes->get('show/(:any)', 'PersonnelController::show/$1', ['as' => 'personnels-show']);
        $routes->get('edit/(:any)', 'PersonnelController::edit/$1', ['as' => 'personnels-edit']);
        $routes->get('approvalform/(:any)', 'PersonnelController::approvalForm/$1', ['as' => 'personnels-approvalform']);
        $routes->get('backtodraftform/(:any)', 'PersonnelController::backToDraftForm/$1', ['as' => 'personnels-backtodraftform']);
        $routes->get('requestform/(:any)?', 'PersonnelController::requestForm/$1', ['as' => 'personnels-requestform']);
        $routes->get('requestceoform/(:any)?', 'PersonnelController::requestCeoForm/$1', ['as' => 'personnels-requestceoform']);
        $routes->get('rejectedhrform/(:any)?', 'PersonnelController::rejectedHrForm/$1', ['as' => 'personnels-rejectedhrform']);
        $routes->get('approvalformceo/(:any)?', 'PersonnelController::approvalFormCeo/$1', ['as' => 'personnels-approvalformceo']);
        $routes->get('rejectedceoForm/(:any)?', 'PersonnelController::rejectedCeoForm/$1', ['as' => 'personnels-rejectedceoForm']);
        $routes->get('personnels/(:num)/delete', 'PersonnelController::delete/$1', ['as' => 'personnels-delete']);
    });

    //grievances
    $routes->group('hr/grievances', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'GrievancesController::list', ['as' => 'grievances-list']);
        $routes->get('new', 'GrievancesController::create', ['as' => 'grievance-new']);
        $routes->get('show/(:any)', 'GrievancesController::show/$1', ['as' => 'grievance-show']);
        $routes->get('edit/(:any)', 'GrievancesController::edit/$1', ['as' => 'grievance-edit']);
        $routes->post('request-approval/(:any)', 'GrievancesController::requestApproval/$1');
        $routes->get('request', 'GrievancesController::request');
        $routes->post('resolve/(:any)', 'GrievancesController::resolve/$1');
        $routes->post('approve/(:any)', 'GrievancesController::approve/$1');
        $routes->post('rejected/(:any)', 'GrievancesController::rejected/$1');
        $routes->post('backtodraft/(:any)', 'GrievancesController::backToDraft/$1');
        $routes->post('sendCaseToHr/(:any)', 'GrievancesController::sendCaseToHr/$1');
        $routes->post('appeal/(:any)', 'GrievancesController::appeal/$1');
        $routes->post('finalAppealDecision/(:any)', 'GrievancesController::finalAppealDecision/$1');
        $routes->get('sendCase/(:any)', 'GrievancesController::sendCase/$1');
        $routes->get('finalDescision/(:any)', 'GrievancesController::finalDescision/$1');
        $routes->get('closeCase/(:any)', 'GrievancesController::closeCase/$1');
        $routes->get('appealCase/(:any)', 'GrievancesController::appealCase/$1');
        $routes->get('approvalform/(:any)', 'GrievancesController::approvalForm/$1', ['as' => 'grievance-approvalform']);
        $routes->get('backtodraftform/(:any)', 'GrievancesController::backToDraftForm/$1', ['as' => 'grievance-backtodraftform']);
        $routes->get('rejectedform/(:any)?', 'GrievancesController::rejectedForm/$1', ['as' => 'grievance-rejectedform']);
        $routes->get('requestform/(:any)?', 'GrievancesController::requestForm/$1', ['as' => 'grievance-requestform']);
        $routes->post('save', 'GrievancesController::save');
        $routes->get('(:num)/delete', 'GrievancesController::delete/$1', ['as' => 'grievance-delete']);
        $routes->post('delete-batch', 'GrievancesController::deleteBatch');
        $routes->post('validateField/(:any)', 'GrievancesController::validateField/$1');

    });

    //Training
    $routes->group('hr/trainings', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'TrainingsController::list', ['as' => 'trainings-list']);
        $routes->get('new', 'TrainingsController::create', ['as' => 'training-new']);
        $routes->get('show/(:any)', 'TrainingsController::show/$1', ['as' => 'training-show']);
        $routes->get('edit/(:any)', 'TrainingsController::edit/$1', ['as' => 'training-edit']);
        $routes->get('requestFormBranch/(:any)', 'TrainingsController::requestFormBranch/$1');
        $routes->get('department/(:any)', 'TrainingsController::department/$1');
        $routes->get('branch/(:any)', 'TrainingsController::branch/$1');
        $routes->get('traningNeedRequest', 'TrainingsController::traningNeedRequest');
        $routes->get('traningSchedule/(:any)', 'TrainingsController::traningSchedule/$1');
        $routes->get('requestFormDepartment/(:any)', 'TrainingsController::requestFormDepartment/$1');
        $routes->get('viewSchedule/(:any)', 'TrainingsController::viewSchedule/$1');
        $routes->get('externalTraining', 'TrainingsController::externalTraining');
        $routes->get('requestShow/(:any)', 'TrainingsController::requestShow/$1');
        $routes->get('requestEdit/(:any)', 'TrainingsController::requestEdit/$1');
        $routes->get('overView', 'TrainingsController::overView');
        $routes->get('data', 'TrainingsController::getChartData');
        $routes->post('saveSchedule/(:any)', 'TrainingsController::saveSchedule/$1');
        $routes->post('updateRequest/(:any)', 'TrainingsController::updateRequest/$1');
        $routes->post('reScheduleTraning/(:any)', 'TrainingsController::reScheduleTraning/$1');
        $routes->get('reSchedule/(:any)', 'TrainingsController::reSchedule/$1');
        $routes->post('rejectTraining/(:any)', 'TrainingsController::rejectTraining/$1');
        $routes->post('externalTrainingApprove/(:any)', 'TrainingsController::externalTrainingApprove/$1');
        $routes->post('request-approval/(:any)', 'TrainingsController::requestApproval/$1');
        $routes->post('approve', 'TrainingsController::approve');
        $routes->post('saveRequest', 'TrainingsController::saveRequest');
        $routes->post('saveRequestDepartment', 'TrainingsController::saveRequestDepartment');
        $routes->post('rejected/(:any)', 'TrainingsController::rejected/$1');
        $routes->post('backtodraft/(:any)', 'TrainingsController::backToDraft/$1');
        $routes->post('requestTraining', 'TrainingsController::requestTraining');
        $routes->post('requestPendingEmployee/(:any)', 'TrainingsController::requestPendingEmployee/$1');
        $routes->post('removeEmployee/(:any)', 'TrainingsController::removeEmployee/$1');
        $routes->post('completeTraning/(:any)', 'TrainingsController::completeTraning/$1');
        $routes->get('completeTraningForm/(:any)', 'TrainingsController::completeTraningForm/$1');
        $routes->get('finishEvaluation/(:any)', 'TrainingsController::finishEvaluation/$1');
        $routes->post('finishEvaluationEmployee/(:any)', 'TrainingsController::finishEvaluationEmployee/$1');
        $routes->get('viewAttendeeClosed/(:any)', 'TrainingsController::viewAttendeeClosed/$1');
        $routes->get('rejectTrainingForm/(:any)', 'TrainingsController::rejectTrainingForm/$1');
        $routes->get('removeEmployeeFrom/(:any)', 'TrainingsController::removeEmployeeFrom/$1');
        $routes->get('backTodraft/(:any)', 'TrainingsController::backToDraftFrom/$1');
        $routes->get('requestTrainingEmployee/(:any)', 'TrainingsController::requestTrainingEmployee/$1');
        $routes->get('requestTrainingBranch/(:any)', 'TrainingsController::requestTrainingBranch/$1');
        $routes->get('requestTrainingDepartment/(:any)', 'TrainingsController::requestTrainingDepartment/$1');
        $routes->get('viewAttendee/(:any)', 'TrainingsController::viewAttendee/$1');
        $routes->get('requestForm', 'TrainingsController::requestForm');
        $routes->get('backtodraftform/(:any)', 'TrainingsController::backToDraftForm/$1', ['as' => 'training-backtodraftform']);
        $routes->get('rejectedform/(:any)?', 'TrainingsController::rejectedForm/$1', ['as' => 'training-rejectedform']);
        $routes->get('externalTrainingApproveFrom/(:any)', 'TrainingsController::externalTrainingApproveFrom/$1');
        $routes->post('schedulePendingExternalRequest/(:any)', 'TrainingsController::schedulePendingExternalRequest/$1');
        $routes->get('(:num)/delete', 'TrainingsController::delete/$1', ['as' => 'training-delete']);
        $routes->post('save', 'TrainingsController::save');
        $routes->post('saveAttendeeEvaluation/', 'TrainingsController::saveAttendeeEvaluation');
        $routes->post('delete-batch', 'TrainingsController::deleteBatch');
        $routes->post('validateField/(:any)', 'TrainingsController::validateField/$1');
     });
        // Promotions
    $routes->group('hr/promotions', static function ($routes) {

        $routes->get('/', 'PromotionsController::index', ['as' => 'promotions-index']);
        $routes->get('show/(:any)', 'PromotionsController::show/$1', ['as' => 'promotions-show']);
        $routes->post('apply/(:any)', 'PromotionsController::apply/$1', ['as' => 'promotions-apply']);
        $routes->get('apply-modal/(:any)', 'PromotionsController::applyModal/$1', ['as' => 'promotions-apply-modal']);

    });

    // Jobs
    $routes->group('hr/jobs', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'JobsController::list', ['as' => 'jobs-list']);
        $routes->get('internal-vacancies', 'JobsController::internalVacancies', ['as' => 'jobs-internal-vacancies']);
        $routes->get('new', 'JobsController::create', ['as' => 'job-new']);
        $routes->get('show/(:any)', 'JobsController::show/$1', ['as' => 'job-show']);
        $routes->get('edit/(:any)', 'JobsController::edit/$1', ['as' => 'job-edit']);
        $routes->post('request-approval/(:any)', 'JobsController::requestApproval/$1');
        $routes->post('validateField/(:any)', 'JobsController::validateField/$1');
        $routes->post('requestceo/(:any)', 'JobsController::requestceoApproval/$1');
        $routes->post('approve/(:any)', 'JobsController::approve/$1');
        $routes->post('rejected/(:any)', 'JobsController::rejected/$1');
        $routes->post('backtodraft/(:any)', 'JobsController::backToDraft/$1');
        $routes->post('rejectedbyHR/(:any)', 'JobsController::rejectedByHR/$1');
        $routes->post('search', 'JobsController::search', ['as' => 'jobs-search']);
        $routes->post('save', 'JobsController::save');
        $routes->get('(:num)/delete', 'JobsController::delete/$1', ['as' => 'job-delete']);
        $routes->post('delete-batch', 'JobsController::deleteBatch');
        $routes->get('rejectedceoForm/(:any)?', 'JobsController::rejectedCeoForm/$1', ['as' => 'jobs-rejectedceoForm']);
        $routes->get('approvalform/(:any)', 'JobsController::approvalform/$1', ['as' => 'jobs-approvalform']);
        $routes->get('backtodraftform/(:any)', 'JobsController::backToDraftForm/$1', ['as' => 'jobs-backtodraftform']);
        $routes->get('rejectedform/(:any)?', 'JobsController::rejectedform/$1', ['as' => 'jobs-rejectedform']);
        $routes->get('requestform/(:any)?', 'JobsController::requestForm/$1', ['as' => 'jobs-requestform']);
        $routes->get('requestceoform/(:any)?', 'JobsController::requestCeoForm/$1', ['as' => 'jobs-requestceoform']);
        $routes->get('rejectedhrform/(:any)?', 'JobsController::rejectedHrForm/$1', ['as' => 'jobs-rejectedhrform']);
        $routes->get('approvalformceo/(:any)?', 'JobsController::approvalFormCeo/$1', ['as' => 'jobs-approvalformceo']);

    });


    //Recruitments

 $routes->group('hr/recruitments', static function ($routes) {


$routes->match(['GET', 'POST'], '/', 'RecruitmentsController::list', ['as' => 'recruitments-list']);
$routes->post('request-approval/(:any)', 'RecruitmentsController::requestApproval/$1');
$routes->post('requestceo/(:any)', 'RecruitmentsController::requestceoApproval/$1');
$routes->post('approve/(:any)', 'RecruitmentsController::approve/$1');
$routes->post('rejected/(:any)', 'RecruitmentsController::rejected/$1');
$routes->post('backtodraft/(:any)', 'RecruitmentsController::backtodraft/$1');
$routes->post('rejectedbyHR/(:any)', 'RecruitmentsController::rejectedbyHR/$1');
$routes->post('shortlist/(:segment)/(:segment)', 'RecruitmentsController::shortlist/$1/$2');
$routes->post('internal_shortlist/(:segment)/(:segment)', 'RecruitmentsController::internalShortlist/$1/$2');

$routes->post('saveExamResult/(:segment)/(:segment)', 'RecruitmentsController::saveExamResult/$1/$2');
$routes->post('saveInterviewResult/(:segment)/(:segment)', 'RecruitmentsController::saveInterviewResult/$1/$2');

$routes->post('saveTechnicalExamResult/(:segment)/(:segment)', 'RecruitmentsController::saveTechnicalExamResult/$1/$2');
$routes->post('editTechnicalExam/(:segment)/(:segment)', 'RecruitmentsController::editTechnicalExam/$1/$2');

$routes->post('editExam/(:segment)/(:segment)', 'RecruitmentsController::editExam/$1/$2');
$routes->post('applicantProfile/(:segment)', 'RecruitmentsController::applicantProfile/$1');
$routes->post('editInterview/(:segment)/(:segment)', 'RecruitmentsController::editInterview/$1/$2');
$routes->post('backToPendingApplicant/(:segment)/(:segment)', 'RecruitmentsController::backToPendingApplicant/$1/$2');
$routes->post('editEducationForApplicant/(:segment)', 'RecruitmentsController::editEducationForApplicant/$1');
$routes->post('removeApplicantEducation/(:segment)', 'RecruitmentsController::removeApplicantEducation/$1');
$routes->post('editWorkApplicantExperance/(:segment)', 'RecruitmentsController::editWorkApplicantExperance/$1');
$routes->post('removeApplicantWorkExperance/(:segment)', 'RecruitmentsController::removeApplicantWorkExperance/$1');

$routes->post('saveInternalPerformanceResult/(:segment)/(:segment)', 'RecruitmentsController::saveInternalPerformanceResult/$1/$2');
$routes->post('internal_promote_confirm/(:segment)/(:segment)', 'RecruitmentsController::internalPromoteConfirm/$1/$2');

$routes->post('search', 'RecruitmentsController::search');
$routes->post('save', 'RecruitmentsController::save');
$routes->post('delete-batch', 'RecruitmentsController::deleteBatch');
$routes->post('validateField/(:any)', 'RecruitmentsController::validateField/$1');

$routes->get('new', 'RecruitmentsController::create', ['as' => 'recruitment-new']);
$routes->get('show/(:any)', 'RecruitmentsController::show/$1', ['as' => 'recruitment-show']);
$routes->get('edit/(:any)', 'RecruitmentsController::edit/$1', ['as' => 'recruitment-edit']);
$routes->get('(:num)/delete', 'RecruitmentsController::delete/$1', ['as' => 'recruitment-delete']);

$routes->get('shortlistapproval/(:segment)/(:segment)', 'RecruitmentsController::shortListApproval/$1/$2', ['as' => 'recruitment-shortlistapproval']);
$routes->get('exam_result/(:segment)/(:segment)', 'RecruitmentsController::examResult/$1/$2', ['as' => 'recruitment-examResult']);
$routes->get('interview_result/(:segment)/(:segment)', 'RecruitmentsController::interviewResult/$1/$2', ['as' => 'recruitment-interviewResult']);
$routes->get('edit_exam_result/(:segment)/(:segment)', 'RecruitmentsController::editExamResult/$1/$2');

$routes->get('technical_exam_result/(:segment)/(:segment)', 'RecruitmentsController::technicalExamResult/$1/$2');
$routes->get('edit_technical_exam_result/(:segment)/(:segment)', 'RecruitmentsController::editTechnicalExamResult/$1/$2');

$routes->get('internal_performance_result/(:segment)/(:segment)', 'RecruitmentsController::internalPerformanceResult/$1/$2');
$routes->get('internal_promotion_application/(:segment)/(:segment)', 'RecruitmentsController::internalPromotionApplication/$1/$2');
$routes->get('internal_promote/(:segment)/(:segment)', 'RecruitmentsController::internalPromote/$1/$2');

$routes->get('editApplicantProfile/(:segment)', 'RecruitmentsController::editApplicantProfile/$1');
$routes->get('edit_interview_result/(:segment)/(:segment)', 'RecruitmentsController::editInterviewResult/$1/$2');
$routes->get('back_to_pending/(:segment)/(:segment)', 'RecruitmentsController::backToPending/$1/$2');
$routes->get('edit_applicant_education/(:segment)', 'RecruitmentsController::editApplicantEducation/$1');
$routes->get('remove_applicant_education/(:segment)', 'RecruitmentsController::removeEducationApplicant/$1');
$routes->get('edit_applicant_work_experience/(:segment)', 'RecruitmentsController::editApplicantWorkExperience/$1');
$routes->get('remove_applicant_work_experience/(:segment)', 'RecruitmentsController::removeApplicantWorkExperience/$1');
$routes->get('applicant_to_employee/(:segment)/(:segment)', 'RecruitmentsController::applicantToEmployee/$1/$2');


});



    //Transfers

    $routes->group('hr/transfers', static function ($routes) {

        $routes->match(['GET', 'POST'], '/', 'TransfersController::list', ['as' => 'transfers-list']);
        $routes->post('delete-batch', 'TransfersController::deleteBatch');
        $routes->post('validateField/(:any)', 'TransfersController::validateField/$1');
        $routes->post('requestSupervisor/(:any)', 'TransfersController::requestSupervisor/$1');
        $routes->post('save', 'TransfersController::save');
        $routes->post('rejected/(:any)', 'TransfersController::rejected/$1');
        $routes->post('approve/(:any)', 'TransfersController::approve/$1');
        $routes->post('supervisorApprove/(:any)', 'TransfersController::supervisorApprove/$1');
        $routes->post('rejectedSupervisor/(:any)', 'TransfersController::rejectedSupervisor/$1');
        $routes->post('backtodraftSupervisor/(:any)', 'TransfersController::backToDraftSupervisor/$1');
        $routes->get('new', 'TransfersController::create', ['as' => 'transfer-new']);
        $routes->get('approvalform/(:any)', 'TransfersController::approvalForm/$1', ['as' => 'transfer-approvalform']);
        $routes->get('backtodraftform/(:any)', 'TransfersController::backToDraftForm/$1', ['as' => 'transfer-backtodraftform']);
        $routes->get('rejectForm/(:any)?', 'TransfersController::rejectForm/$1', ['as' => 'transfer-rejectedform']);
        $routes->get('show/(:any)', 'TransfersController::show/$1', ['as' => 'transfer-show']);
        $routes->get('edit/(:any)', 'TransfersController::edit/$1', ['as' => 'transfer-edit']);
        $routes->get('(:num)/delete', 'TransfersController::delete/$1', ['as' => 'transfer-delete']);
        $routes->get('requestes', 'TransfersController::requestes');
        $routes->get('showForm/(:any)', 'TransfersController::showForm/$1');
        $routes->get('approveForm/(:any)', 'TransfersController::approveForm/$1');
        $routes->get('rejectSupervisorForm/(:any)', 'TransfersController::rejectSupervisorForm/$1');
        $routes->get('backToDraftSupervisorForm/(:any)', 'TransfersController::backToDraftSupervisorForm/$1');
        $routes->get('approveSupervisorForm/(:any)', 'TransfersController::approveSupervisorForm/$1');
        $routes->get('requestSupervisorForm/(:any)', 'TransfersController::requestSupervisorForm/$1');

    });

    //Exits
$routes->group('hr/exits', static function ($routes) {
    $routes->match(['GET', 'POST'], '/', 'ExitsController::list', ['as' => 'exits-list']);
    $routes->get('requestExit/(:any)', 'ExitsController::requestExit/$1');
    $routes->post('request-approval/(:any)', 'ExitsController::requestApproval/$1');
    $routes->get('edit/(:num)', 'ExitsController::edit/$1');
    $routes->post('update/(:num)', 'ExitsController::update/$1');
    $routes->get('request-confirm/(:num)', 'ExitsController::confirmRequest/$1');
    $routes->post('request-submit/(:num)', 'ExitsController::submitRequest/$1');
    $routes->get('back-to-draft-confirm/(:num)', 'ExitsController::confirmBackToDraft/$1');
    $routes->post('back-to-draft/(:num)', 'ExitsController::backToDraft/$1');
    $routes->get('back-to-draft/(:num)', 'ExitsController::backToDraft/$1');
    $routes->get('review/(:num)', 'ExitsController::review/$1');
    $routes->get('approve-confirm/(:num)', 'ExitsController::confirmApprove/$1');
    $routes->post('approve/(:num)', 'ExitsController::approve/$1');
    $routes->post('terminate/(:num)', 'ExitsController::terminate/$1');
    $routes->post('reject/(:num)', 'ExitsController::reject/$1');
    $routes->get('delete/(:num)', 'ExitsController::confirmDelete/$1');
    $routes->post('delete/(:num)', 'ExitsController::delete/$1');
    // clearance
    $routes->group('clearance', static function ($routes) {
        $routes->get('list/(:any)', 'ExitsController::clearanceList/$1');
        $routes->get('confirmUpdateClearanceByHash/(:any)', 'ExitsController::confirmUpdateClearanceByHash/$1', ['as' => 'show-clearance-update-modal']);
        $routes->post('update/(:num)', 'ExitsController::updateClearance/$1');
        $routes->get('certificate-modal/(:segment)', 'ExitsController::clearanceCertificateModal/$1');
        $routes->get('certificate/(:segment)', 'ExitsController::clearanceCertificate/$1');
        $routes->get('templates', 'ExitsController::clearanceTemplates');
        $routes->post('templates/save', 'ExitsController::saveClearanceTemplate');
        $routes->get('templates/delete-modal/(:num)', 'ExitsController::confirmDeleteClearanceTemplate/$1');
        $routes->post('templates/delete/(:num)', 'ExitsController::deleteClearanceTemplate/$1');
    
    });
    $routes->get('exit-profile/(:any)', 'ExitsController::exitProfile/$1');
    $routes->get('exit-questionnaire/(:any)', 'ExitsController::exitQuestionnaire/$1');
    $routes->post('exit-questionnaire/save/(:any)', 'ExitsController::saveExitQuestionnaire/$1');
    $routes->get('exit-interview/(:any)', 'ExitsController::exitInterview/$1');
    $routes->post('exit-interview/(:num)', 'ExitsController::saveExitInterview/$1');
});
});
