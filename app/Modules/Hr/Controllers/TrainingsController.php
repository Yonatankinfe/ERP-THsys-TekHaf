<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Training;
use App\Modules\Hr\Models\TrainingAttendeeModel;
use App\Modules\Hr\Models\TrainingEvaluationModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\DocumentsModel;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;




// use CodeIgniter\Database\Exceptions\DataException;

class TrainingsController extends AdminController
{
    protected $trainingsFilter;
    protected $trainingsModel;
    protected $adminLink;
    protected $userModel;
    protected $employeeModel;
    protected $trainingModel;
    protected $employeesModel;
    protected $evaluationModel;
    protected $departmentsModel;
    protected $trainingEvaluationModel;
    protected $documentsModel;
    protected $trainingAttendeeModel;
    protected $attendeeModel;
    protected $traning;
    protected $theme       = 'Admin';
    protected $viewPrefix  = 'App\Modules\Hr\Views\\';
    protected $modelPrefix = 'App\Modules\Hr\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->trainingsFilter = model($this->modelPrefix . 'TrainingsFilter');
        $this->trainingsModel  = model($this->modelPrefix . 'TrainingsModel');
        $this->trainingModel  = model($this->modelPrefix . 'TrainingsModel');
        $this->trainingAttendeeModel = model($this->modelPrefix . 'TrainingAttendeeModel');
        $this->adminLink   = site_url(ADMIN_AREA . '/hr/trainings/');
        $this->traning = model($this->modelPrefix . 'TrainingsModel');
        $this->evaluationModel = new TrainingEvaluationModel();
        $this->userModel   = new UserModel();
        $this->documentsModel = new DocumentsModel();
        $this->employeeModel = new EmployeesModel();
        $this->employeesModel = new EmployeesModel();
        $this->trainingEvaluationModel = new TrainingEvaluationModel();
        $this->departmentsModel = new DepartmentsModel();
        $this->attendeeModel = new TrainingAttendeeModel();
    }

    /**
     * List all trainings
     * @return void
     */
    public function list()
    {
        if (! auth()->user()->can('trainings.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }
        
        $userId = auth()->user()->id;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);

        if (!$employee) {
            // fallback if no employee linked (rare)
            $isDepartmentHead = $isBranchOfficer = false;
        } else {
            // Check if this employee is a Department Head
            $deptHead = $this->departmentsModel->getDepartmentByHeadEmployeeId($employee->id);
            $isDepartmentHead = !empty($deptHead);
            $deptName = $deptHead ? $deptHead->title : null;
        }

        // === Rest of your existing logic (stats, calendar, etc.) ===
        $allTrainings = $this->trainingsModel->findAll();
        $trainingByCurrentUser = $this->trainingsModel->getTraningByUserId($userId);
        $scheduledCount = $this->trainingsModel->getTrainingsCountByStatusByWeekly($status = 'scheduled');
        $requestedCount = $this->trainingsModel->getTrainingsCountByStatusAndUser('pending', $userId);
        $requestedCountTab = $this->trainingsModel->getTrainingsCountByStatusAndUser('draft', $userId) +
        $this->trainingsModel->getTrainingsCountByStatusAndUser('pending', $userId);
        $totalTaken = $this->trainingsModel->getTrainingsCountByStatusAndUser('pending', $userId);

        // Calendar Events ...
        $calendarEvents = [];
        foreach ($trainingByCurrentUser as $t) {
            if ($t->start_date) {
                $event = [
                    'id'    => $t->id,
                    'title' => $t->name,
                    'start' => $t->start_date,
                    'end'   => $t->end_date ? date('Y-m-d', strtotime($t->end_date . ' +1 day')) : null,
                    'url'   => $this->adminLink . 'requestShow/' . $t->hash_id,
                ];

                switch ($t->status) {
                    case 'approved':
                    case 'scheduled':
                        $event['backgroundColor'] = $event['borderColor'] = '#198754';
                        break;
                    case 'completed':
                        $event['backgroundColor'] = $event['borderColor'] = '#0d6efd';
                        break;
                    case 'rejected':
                        $event['backgroundColor'] = $event['borderColor'] = '#fd0d0dff';
                        break;
                    case 'draft':
                        $event['backgroundColor'] = $event['borderColor'] = '#6c757d';
                        break;
                    case 'pending':
                        $event['backgroundColor'] = $event['borderColor'] = '#fd7e14';
                        break;
                    default:
                        $event['backgroundColor'] = $event['borderColor'] = '#6f42c1';
                }
                $calendarEvents[] = $event;
            }
        }


        $pendingRequests = $this->trainingsModel->getTraningByUserId($userId);
        $employees = $this->employeeModel->findAll();
        $departments = $this->departmentsModel->getDepartmentsWithStatus($status = 'active');


        $data =  [
            'scheduledCount'   => $scheduledCount,
            'requestedCount'   => $requestedCount,
            'totalTaken'       => $totalTaken,
            'calendarEvents'   => json_encode($calendarEvents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'pendingRequests'  => $pendingRequests,
            'requestedCountTab' => $requestedCountTab,
            'adminLink'        => $this->adminLink,
            'deptHead'       => $deptHead,
            'deptName'          => $deptName,
            'employees'       => $employees,
            'departments'     => $departments,
            'isDepartmentHead' => $isDepartmentHead ?? false
        ];

        $view = $this->viewPrefix . 'trainings/list';

        return $this->render($view, $data);
    }

    /**
     * Display the "new training" form.
     */
    public function create()
    {
        if (! auth()->user()->can('trainings.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $this->getHugeRTE();
        helper('form');
        
        $data = [
            'adminLink'      => $this->adminLink,

        ];

        $view = $this->viewPrefix . 'trainings/form';

        return $this->render($view, $data);
    }
    
    /**
     * Display the "request training" form.
     * @return string|RedirectResponse
     */
    public function requestForm()
    {
        if (! auth()->user()->can('trainings.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->user()->id;
        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        $employeeID = $employee->id;

        helper('form');
        
        $data = [
            'adminLink'      => $this->adminLink,
            'employeeID'    => $employeeID,
        ];

        $view = $this->viewPrefix . 'trainings/_request';

        return $this->render($view, $data);
    }

    /**
     * Display the "request training for employee" form.
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function requestTrainingEmployee($hash_id){

        $training = $this->traning->getTraningByHashId($hash_id);
        
        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }
       helper('form');
    
       $view = $this->viewPrefix . 'trainings/_request_employee_pending';

       $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];  

        return $this->render($view, $data);
    }
    
    /**
     * Request pending for employee training
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function requestPendingEmployee($hash_id)
    {
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $data = [
            'id'     => $training->id,     // ensure this matches your PK
            'status' => 'pending'
        ];

        if ($this->trainingsModel->save($data)) {
            return redirect()->to($this->adminLink)->with('success', 'Training requested successfully.');
        }

        return redirect()->to($this->adminLink)->with('error', 'Failed to request training. Please try again.');
    }

    /**
     * Display the "request training for department" form.
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function requestTrainingDepartment($hash_id){

        $training = $this->trainingsModel->getTraningByHashId($hash_id);
        
        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }
       helper('form');

       $view = $this->viewPrefix . 'trainings/_request_department_pending';

       $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    
    /**
     * Request pending for department training
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function requestFormDepartment($hash_id)
    {
        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $departmentid = $department->id; 
        $employeesResult = $this->employeesModel->getEmployeesByDepartmentId($departmentid);
        
        $data = [
            'department'     => $department,
            'employeesResult' => $employeesResult,
            'adminLink'      => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/requestDepartment';
        return $this->render($view, $data);

    }
    
    /**
     * Display the training schedule for a specific training.
     * 
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function traningSchedule($hash_id)
    {
        $employeesAll = $this->userModel->getEmployeesWithDetails();
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $attendees = $this->trainingAttendeeModel->getTraningAttendeesByTrainingId($training->id);
        $trainerUserID = null; 
        $trainerName   = null;

        if (!empty($training->trainer_name)) {
            $trainerUserID = $this->employeeModel->getEmployeeById($training->trainer_name); // Make sure $this->employeeModel exists or adjust this logic
            if ($trainerUserID && !empty($trainerUserID->user_id)) {
                $trainerName = $this->userModel->getEmployeeNameByUserId($trainerUserID->user_id);
            }
        }

        helper('form');
        
        $view = $this->viewPrefix . 'trainings/traningSchedule';

        $data = [
            'training'            => $training,
            'attendees'           => $attendees,
            'trainerUserID'       => $trainerUserID,
            'trainerName'         => $trainerName ?? null,
            'employeesAll'        => $employeesAll,
            'adminLink'           => $this->adminLink
        ];

        return $this->render($view, $data);
    }
    
    /**
     * View Training Schedule
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function viewSchedule($hash_id)
    {
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (!$training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        // Get all attendees with attendance status
        $attendees = $this->trainingAttendeeModel->getSelectedFieldsAttendeesByTrainingId($training->id);
        $trainerUserID = null; 
        $trainerName   = null;

        if (!empty($training->trainer_name)) {

            $trainerUserID = $this->employeeModel->getEmployeeById($training->trainer_name);

            if ($trainerUserID && !empty($trainerUserID->user_id)) {
                $trainerName = $this->userModel->getEmployeeNameByUserId($trainerUserID->user_id);
            }
        }

        helper('form');
        $data =[
            'training'   => $training,
            'attendees'  => $attendees,
            'trainerUserID' => $trainerUserID,
            'trainerName'   => $trainerName ?? null,
            'adminLink'  => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/viewSchedule';

        return $this->render($view , $data);
    }

    /**
     * View Attendee Details and Evaluation Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function viewAttendee($hash_id)
    {
        $attendee = $this->trainingAttendeeModel->getSelectedFieldsAttendeeByHashId($hash_id);

        if (!$attendee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.attendeeNotFound'));
        }

        // Step 1: Get ALL evaluations for this training (from any employee)
        $allEvaluations = $this->trainingEvaluationModel->getTrainingEvaluationsByTrainingId($attendee->training_id);

        // Step 2: Extract UNIQUE questions per level
        $uniqueQuestions = [];
        foreach ($allEvaluations as $eval) {
            if (!empty(trim($eval->question))) {
                $uniqueQuestions[$eval->evaluation_level][$eval->question] = true;
            }
        }

        // Convert to simple array and sort
        foreach ($uniqueQuestions as $level => &$questions) {
            $questions = array_keys($questions);
            sort($questions);
        }

        // Step 3: Get THIS employee's answers (for pre-filling)
        $employeeAnswers = [];
        $thisEmployeeEvals = $this->trainingEvaluationModel->getTrainingEmployeeEvaluations($attendee->training_id, $attendee->employee_user_id);

        foreach ($thisEmployeeEvals as $eval) {
            $employeeAnswers[$eval->evaluation_level][$eval->question] = $eval->answer;
        }

        helper('form');
        $data = [
            'attendee'         => $attendee,
            'uniqueQuestions'  => $uniqueQuestions,
            'employeeAnswers'  => $employeeAnswers,
            'adminLink'        => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'trainings/_view_attendee';
        return $this->render($view , $data);
    }

    /**
     * Save Attendee Evaluation
     * @return RedirectResponse
     */
    public function saveAttendeeEvaluation(){

        $trainingsModel        = model($this->modelPrefix . 'TrainingsModel');
        $trainingAttendeeModel = new TrainingAttendeeModel();
        $trainingEvaluationModel = new TrainingEvaluationModel();
        
        $hash_id = $this->request->getPost('hash_id');
        $attended = $this->request->getPost('attended');
        $evaluations = $this->request->getPost('evaluations');

        // Update attendance status
        if(!$hash_id){
            return redirect()->to($this->adminLink)->with('error', 'Invalid attendee identifier.');
        }

        $trainingAttendee = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);
        $traniningID = $trainingAttendee->training_id;
        $traningHashID = $trainingsModel->getTraningById($traniningID);

        // Check if attendee exists
        if(!$trainingAttendee){
            return redirect()->to($this->adminLink)->with('error', 'Attendee not found.');
        }

        // Update attendance status
        $trainingAttendee->status = ($attended === '1') ? 'attended' : 'not_attended';
        $this->trainingAttendeeModel->save($trainingAttendee);


     
        if ($attended && !empty($evaluations)) {
            $attendee = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);
            
            foreach ($evaluations as $level => $questions) {
                foreach ($questions as $question => $answer) {
                    if (!empty($answer)) {
                        $data = [
                            'hash_id' => bin2hex(random_bytes(16)),
                            'training_id' => $attendee->training_id,
                            'employee_id' => $attendee->employee_user_id,
                            'evaluation_level' => $level,
                            'question' => $question,
                            'answer' => $answer
                        ];
                        $trainingEvaluationModel->insert($data);
                    }
                }
            }
        }
        
        return redirect()->to($this->adminLink.'viewSchedule/'.$traningHashID->hash_id)->with('success', 'Evaluation saved successfully');
    }

    /**
     * Back to Draft Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
     public function backToDraftForm($hash_id)
    {
        if (! auth()->user()->can('trainings.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        helper('form');

        $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];

        $view  = $this->viewPrefix . 'trainings/_back_to_draft';

        return $this->render($view, $data);
    }
    
    /**
     * Remove Employee From Training
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function removeEmployeeFrom($hash_id){
        if(!$hash_id){
            return redirect()->to($this->adminLink)->with('error', 'Invalid attendee identifier.');
        }

       $trainingAttendee = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);

       helper('form');

       $data = [
            'trainingAttendee' => $trainingAttendee,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/_remove_employee';

       return $this->render($view, $data);
    }

    /**
     * Remove Employee From Training
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function removeEmployee($hash_id){

        if(!$hash_id){
            return redirect()->to($this->adminLink)->with('error', 'Invalid attendee identifier.');
        }

        
        $trainingAttendee = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);

        $trainingAttendee->status = 'not_attended';
        $this->trainingAttendeeModel->save($trainingAttendee);
        $traniningID = $trainingAttendee->training_id;
        $traningHashID = $this->trainingsModel->getTraningById($traniningID);

         return redirect()->to($this->adminLink.'viewSchedule/'.$traningHashID->hash_id)->with('success', 'Removed from the attendee list');
    }

    /**
     * finishin/closing Traning evaluation module
     * @param string $hashID
     * @return string|RedirectResponce
     */
    public function finishEvaluation($hash_id){

        if(!$hash_id){
            return redirect()->to($this->adminLink)->with('error', 'Invalid attendee identifier.');
        }

        
        $training = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);

         if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

         $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];


        $view = $this->viewPrefix . 'trainings/_finish_evaluation';

        return $this->render($view , $data);
    }

    /**
     * finishin/closing Traning evaluation
     * @param string $hashID
     * @return string|RedirectResponce
     * 
     */
    public function finishEvaluationEmployee($hash_id){

        if(!$hash_id){
            return redirect()->to($this->adminLink)->with('error', 'Invalid attendee identifier.');
        }

        
        $trainingAttendee = $this->trainingAttendeeModel->getAttendeeByHashId($hash_id);

        if (! $trainingAttendee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $trainingAttendee->result = 'Completed';
        $this->trainingAttendeeModel->save($trainingAttendee);
        $traniningID = $trainingAttendee->training_id;
        $traningHashID = $this->trainingsModel->getTraningById($traniningID);

         return redirect()->to($this->adminLink.'viewSchedule/'.$traningHashID->hash_id)->with('success', 'Finished the evaluation');


    }
    
    /**
     * Complete Traning Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function completeTraningForm($hash_id){

        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        helper('form');

        $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];


        $view = $this->viewPrefix . 'trainings/_complete_training';

        return $this->render($view , $data);
    }

    /**
     * Complete Traning
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function completeTraning($hash_id){

        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        
         $training->status = 'completed';
         $this->trainingsModel->save($training);

        return redirect()->to($this->adminLink . 'viewSchedule/'.$hash_id)->with('success', 'Training successfully completed.');

       
    }

    /**
     * Rejected Traning Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function rejectedForm($hash_id)
    {
        if (! auth()->user()->can('trainings.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        helper('form');
        $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'trainings/_reject';

        return $this->render($view, $data);
    }

    /**
     * Save Training Schedule
     * @param string $hashId
     * @return RedirectResponse
     */
   public function saveSchedule($hashId)
    {
        // Find training
        $training = $this->trainingModel->getTraningByHashId($hashId);
        if (!$training) {
            return redirect()->back()->with('error', 'Training not found.');
        }

        // Get training type from form
        $trainingType = $this->request->getPost('training_type');
        if (!in_array($trainingType, ['internal', 'external'])) {
            return redirect()->back()->with('error', 'Invalid training type selected.');
        }

        // Determine status based on training type
        $status = ($trainingType === 'internal') ? 'scheduled' : 'ceo_pending';

        // === 1. Update Training Status and Type ===
        $this->trainingModel->update($training->id, [
            'status' => $status,
            'trainer_name' => $this->request->getPost('trainer_id'),
            'training_provider' => $this->request->getPost('external_provider'),
            'training_type' => $trainingType
        ]);

        // === 2. Save Scheduling Details to All Attendees ===
        $scheduleData = [
            'training_hall'       => $this->request->getPost('training_hall'),
            'seating_arrangement' => $this->request->getPost('seating_arrangement'),
            'refreshments'        => $this->request->getPost('refreshments') ? 1 : 0,
            'lunch'               => $this->request->getPost('lunch') ? 1 : 0,
            'certificate'         => $this->request->getPost('certificate') ? 1 : 0,
            'photography'         => $this->request->getPost('photography') ? 1 : 0,
            'place'               => $this->request->getPost('place'),
            'status'              => $status,
            'schuludled_by'       => auth()->user()->id,
            'schuludled_at'       => date('Y-m-d H:i:s')
        ];

        $scheduleData = array_filter($scheduleData, fn($value) => $value !== null && ($value !== '' || is_numeric($value)));
        $this->attendeeModel->updateTraningByID($training->id, $scheduleData);

        // === 3. Handle File Uploads ===
        $uploadPath = ROOTPATH . 'public/uploads/documents/training';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $uploadedDocumentIds = [];
        $uploadErrors = [];
        $files = $this->request->getFiles();

        // --- A. Course Outline (OPTIONAL for ALL types - Document Type 6) ---
        if (isset($files['course_outline']) && $files['course_outline']->isValid()) {
            $courseOutline = $files['course_outline'];
            
            if (!$courseOutline->hasMoved()) {
                $allowedMimes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                ];
                
                if (in_array($courseOutline->getMimeType(), $allowedMimes)) {
                    $newName = $courseOutline->getRandomName();
                    $courseOutline->move($uploadPath, $newName);

                    $docData = [
                        'hash_id'         => $this->generateUniqueHashId(),
                        'document_number' => 'TR-CO-' . date('Y') . '-' . mt_rand(1000, 9999),
                        'document_type'   => '', // Course Outline
                        'type_id'         => '6',
                        'path'            => 'uploads/documents/training/' . $newName,
                        'document_id'     => $training->id,
                        'uploaded_by'     => auth()->user()->id,
                        'uploaded_at'     => date('Y-m-d H:i:s'),
                        'generated_date'  => date('Y-m-d'),
                        'created_at'      => date('Y-m-d H:i:s'),
                        'updated_at'      => date('Y-m-d H:i:s'),
                        'title'           => $courseOutline->getClientName()
                    ];

                    $docId = $this->documentsModel->insert($docData);
                    if ($docId) {
                        $uploadedDocumentIds[] = $docId;
                    }
                } else {
                    $uploadErrors[] = 'Course outline - Invalid file type. Only PDF and Word documents allowed.';
                }
            }
        }

        // --- B. Trainer Documents (Still REQUIRED ONLY for External - Document Type 7) ---
        if ($trainingType === 'external') {
            if (isset($files['trainer_documents'])) {
                $trainerDocs = $files['trainer_documents'];
                $hasValidDoc = false;
                
                foreach ($trainerDocs as $uploadedFile) {
                    if ($uploadedFile->isValid() && !$uploadedFile->hasMoved()) {
                        $hasValidDoc = true;
                        $allowedMimes = [
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                        ];
                        
                        if (!in_array($uploadedFile->getMimeType(), $allowedMimes)) {
                            $uploadErrors[] = $uploadedFile->getClientName() . ' - Invalid file type. Only PDF and Word documents allowed.';
                            continue;
                        }

                        $newName = $uploadedFile->getRandomName();
                        $uploadedFile->move($uploadPath, $newName);

                        $docData = [
                            'hash_id'         => $this->generateUniqueHashId(),
                            'document_number' => 'TR-TD-' . date('Y') . '-' . str_pad($training->id, 4, '0', STR_PAD_LEFT) . '-' . mt_rand(1000, 9999),
                            'document_type'   => '', // Trainer Documents
                            'type_id'         => '7',
                            'path'            => 'uploads/documents/training/' . $newName,
                            'document_id'     => $training->id,
                            'uploaded_by'     => auth()->user()->id,
                            'uploaded_at'     => date('Y-m-d H:i:s'),
                            'generated_date'  => date('Y-m-d'),
                            'created_at'      => date('Y-m-d H:i:s'),
                            'updated_at'      => date('Y-m-d H:i:s'),
                            'title'           => $uploadedFile->getClientName()
                        ];

                        $docId = $this->documentsModel->insert($docData);
                        if ($docId) {
                            $uploadedDocumentIds[] = $docId;
                        }
                    }
                }

                // Check if at least one trainer document was uploaded for external training
                if (!$hasValidDoc) {
                    return redirect()->back()->with('error', 'At least one trainer document is required for external training.');
                }
            } else {
                return redirect()->back()->with('error', 'Trainer documents are required for external training.');
            }
        }

        // Save all uploaded document IDs to training record
        if (!empty($uploadedDocumentIds)) {
            $this->trainingModel->update($training->id, [
                'attachment' => json_encode($uploadedDocumentIds)
            ]);
        }

        // === 4. Save Evaluation Questions ===
        $evaluations = $this->request->getPost('evaluation') ?? [];

        if (!empty($evaluations)) {
            $evaluationData = [];
            $levelMap = ['1'=>'level_1', '2'=>'level_2', '3'=>'level_3', '4'=>'level_4', '5'=>'level_5'];
            $attendees = $this->attendeeModel->getAllTraning($training->id);

            foreach ($evaluations as $levelNum => $questions) {
                $levelKey = $levelMap[$levelNum] ?? null;
                if (!$levelKey) continue;

                foreach ($questions as $question) {
                    $question = trim($question);
                    if ($question === '') continue;

                    foreach ($attendees as $attendee) {
                        $evaluationData[] = [
                            'hash_id'          => $this->generateUniqueHashId(),
                            'training_id'      => $training->id,
                            'employee_id'      => $attendee->employee_user_id,
                            'evaluation_level' => $levelKey,
                            'question'         => $question,
                            'answer'           => 'Pending'
                        ];
                    }
                }
            }

            if (!empty($evaluationData)) {
                $this->evaluationModel->insertBatch($evaluationData);
            }
        }

        // === Success Message ===
        $message = "Training successfully scheduled as " . ucfirst($trainingType) . "!";
        if (!empty($uploadedDocumentIds)) {
            $message .= " " . count($uploadedDocumentIds) . " document(s) uploaded successfully.";
        }
        if (!empty($uploadErrors)) {
            $message .= " However, " . count($uploadErrors) . " file(s) failed: " . implode('; ', $uploadErrors);
        }

        return redirect()->to($this->adminLink)->with('success', $message);
    }

    /** 
     * External Training Page
     * @return string
     */
    public function externalTraining()
    {
        $allPending = $this->traning->getTraningByStatus('ceo_pending');

        if ($allPending === false || empty($allPending)) {
            $allPending = [];
        }

        // Helper to get start/end of periods
        $now         = date('Y-m-d');
        $weekStart   = date('Y-m-d', strtotime('monday this week'));
        $monthStart  = date('Y-m-01');
        $yearStart   = date('Y-01-01');

        // Counts
        $thisWeekCount  = 0;
        $thisMonthCount = 0;
        $thisYearCount  = 0;

        foreach ($allPending as $req) {
            $reqDate = date('Y-m-d', strtotime($req->created_at ?? $req->request_date ?? 'now'));

            if ($reqDate >= $weekStart)  $thisWeekCount++;
            if ($reqDate >= $monthStart) $thisMonthCount++;
            if ($reqDate >= $yearStart)  $thisYearCount++;
        }

        $totalPending = count($allPending);

        helper('form');

        $data = [
            'training'     => $allPending,
            'thisWeekCount'  => $thisWeekCount,
            'thisMonthCount' => $thisMonthCount,
            'thisYearCount'  => $thisYearCount,
            'totalPending'   => $totalPending,
            'adminLink'      => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/externalTraining';

        return $this->render($view, $data);
    }

    /**
     * Show Training Request Details
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function requestShow($hash_id){


        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (!$training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $attendees = $this->trainingAttendeeModel->getSelectedFieldsAttendeesByTrainingId($training->id);
        $getTrainingDetails = $this->trainingAttendeeModel->getTraningDetails($training->id);
        $trainerUserID = null; 
        $trainerName   = null;

        if (!empty($training->trainer_name)) {

            $trainerUserID = $this->employeeModel->getEmployeeById($training->trainer_name);

            if ($trainerUserID && !empty($trainerUserID->user_id)) {
                $trainerName = $this->userModel->getEmployeeNameByUserId($trainerUserID->user_id);
            }
        }

        
        // Fetch attachments
        $attachments = [];
        if ($training->attachment) {
            $attachmentIds = json_decode($training->attachment, true);
            if (is_array($attachmentIds)) {
                $attachments = $this->documentsModel->getDocumentsByIdsForTraning($attachmentIds);
            }
        }

        helper('form');

        $data =[
            'training'   => $training,
            'attendees'  => $attendees,
            'getTrainingDetails' => $getTrainingDetails,
            'trainerUserID' => $trainerUserID,
            'trainerName'   => $trainerName ?? null,
            'attachments' => $attachments,
            'adminLink'  => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/showTraining';

        return $this->render($view, $data);
    
    }

    /**
     * displaying the closed evaluation form
     * @return string|RedirectResponse
     */
    public function viewAttendeeClosed($hash_id){

       $attendee = $this->trainingAttendeeModel->getSelectedFieldsAttendeeByHashId($hash_id);

        if (!$attendee) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.attendeeNotFound'));
        }

        // Step 1: Get ALL evaluations for this training (from any employee)
        $allEvaluations = $this->trainingEvaluationModel->getTrainingEvaluationsByTrainingId($attendee->training_id);

        // Step 2: Extract UNIQUE questions per level
        $uniqueQuestions = [];
        foreach ($allEvaluations as $eval) {
            if (!empty(trim($eval->question))) {
                $uniqueQuestions[$eval->evaluation_level][$eval->question] = true;
            }
        }

        // Convert to simple array and sort
        foreach ($uniqueQuestions as $level => &$questions) {
            $questions = array_keys($questions);
            sort($questions);
        }

        // Step 3: Get THIS employee's answers (for pre-filling)
        $employeeAnswers = [];
        $thisEmployeeEvals = $this->trainingEvaluationModel->getTrainingEmployeeEvaluations($attendee->training_id, $attendee->employee_user_id);

        foreach ($thisEmployeeEvals as $eval) {
            $employeeAnswers[$eval->evaluation_level][$eval->question] = $eval->answer;
        }

        helper('form');
        $data = [
            'attendee'         => $attendee,
            'uniqueQuestions'  => $uniqueQuestions,
            'employeeAnswers'  => $employeeAnswers,
            'adminLink'        => $this->adminLink,
        ];
        $view = $this->viewPrefix . 'trainings/_show_evaluation';
        return $this->render($view , $data);

    }

    /**
     * Re-Schedule Training Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function reSchedule($hash_id)
    {
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        // Get all attendees with names and employee code
        $attendees = $this->trainingAttendeeModel->getSelectedFieldsAttendeesByTrainingIdAndUser($training->id);
        $traningVenueAndRefreshmentDetails = $this->trainingAttendeeModel->where('training_id', $training->id)->first();
        //$traningVenueAndRefreshmentDetails = $this->trainingAttendeeModel->getTraningVenueAndRefreshmentDetails($training->id);
        // Get all employees
        $employeesResult = $this->userModel->getEmployeesByUserIDList();

        helper('form');

        $data = [
            'training' => $training,
            'traningVenueAndRefreshmentDetails' => $traningVenueAndRefreshmentDetails,
            'attendees' => $attendees,
            'employeesResult' => $employeesResult,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/reScheduled';

        return $this->render($view, $data);

    }

    /**
     * Edit Training Request
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function requestEdit($hash_id)
    {
        if (! auth()->user()->can('trainings.edit')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        // Get all attendees with names and employee code
        $attendees = $this->trainingAttendeeModel->gettingTraningAttendeesByTrainingId($training->id);
        $employeesResult = $this->userModel->getEmployeesWithDetailsTraning();

        helper('form');

        $data = [
            'training' => $training,
            'attendees' => $attendees,
            'employeesResult' => $employeesResult,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/editRequest';

        return $this->render($view, $data);
    }

    /**
     * Update Training Request
     * @param string $hash_id
     * @return RedirectResponse
     */
    public function updateRequest($hash_id)
    {
        if (! auth()->user()->can('trainings.edit')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }


        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $postData = $this->request->getPost([
            'name', 'strategy', 'start_date', 'end_date',
            'justification', 'plan_type', 'mode', 'provider', 'estimated_cost'
        ]);

        if (! $this->trainingsModel->update($training->id, $postData)) {
            return redirect()->back()->withInput()->with('error', lang('Hr.updateFailed'));
        }

        // Handle attendees
        $userIds = $this->request->getPost('user_ids') ?? [];

        // Hard delete existing attendees directly via DB to bypass callbacks
        $this->trainingAttendeeModel->deleteTrainingAttendeesByTrainingId($training->id);


        // Insert new attendees
        foreach ($userIds as $userId) {
            $attendeeData = [
                'hash_id' => bin2hex(random_bytes(16)),
                'training_id' => $training->id,
                'employee_user_id' => $userId,
                'status'          => 'pending',
                'place'           => $training->location ?? $postData['mode'] ?? null,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
            $this->trainingAttendeeModel->insert($attendeeData);
        }

        return redirect()->to($this->adminLink.'requestShow/'.$hash_id)->with('message', lang('Hr.trainingUpdated'));
    }

    /**
     * Approve External Training Request Form
     * @param string $hash_id
     * @return string|RedirectResponse
     */
    public function externalTrainingApproveFrom($hash_id)
    {
        $training = $this->traning->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }
       helper('form');

        $data = [
            'training' => $training,
            'adminLink' => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/_external_training_approve';
       return $this->render($view, $data);
    }

    /**
     * Overview Dashboard
     * @return string
     */
    public function overView()
    {

    $filter     = $this->request->getGet('filter') ?? 'this_month';
    $startInput = $this->request->getGet('start_date');
    $endInput   = $this->request->getGet('end_date');

    if ($startInput && $endInput) {
            $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
            $endDate   = date('Y-m-d 23:59:59', strtotime($endInput));
            $title     = date('M j', strtotime($startInput)) . ' - ' . date('M j, Y', strtotime($endInput));
        } else {
            switch ($filter) {
                case 'past_30':  $startDate = date('Y-m-d 00:00:00', strtotime('-30 days')); $title = 'Past 30 Days'; break;
                case 'past_60':  $startDate = date('Y-m-d 00:00:00', strtotime('-60 days')); $title = 'Past 60 Days'; break;
                case 'past_90':  $startDate = date('Y-m-d 00:00:00', strtotime('-90 days')); $title = 'Past 90 Days'; break;
                case 'this_month':
                default:         $startDate = date('Y-m-01 00:00:00'); $title = date('F Y'); break;
            }
            $endDate = date('Y-m-d 23:59:59');
        }

        // Cards (always this month)
        $scheduledThisMonth = $this->traning->getTraningScheduledThisMonth();
        $requestsThisMonth = $this->traning->getRequestsThisMonth();
        $externalPending = $this->traning->getTraningExternalPending();
        $completedThisMonth = $this->traning->getTraningThisMonth();

        // === CHART DATA ===
        $chartData = $this->buildChartData($this->traning, $startDate, $endDate);
        // === FULLCALENDAR EVENTS (All Scheduled + Completed) ===
        $allTrainings = $this->traning->getTrainingEmployeeStatus();


            $calendarEvents = [];
            foreach ($allTrainings as $t) {
                if (!$t->start_date) continue;

                $title = $t->name . ' - ' . ($t->first_name . ' ' . $t->last_name);

                $event = [
                    'id'    => $t->id,
                    'title' => $title,
                    'start' => $t->start_date,
                    'end'   => $t->end_date ? date('Y-m-d', strtotime($t->end_date . ' +1 day')) : null,
                    'url' => base_url('admin/hr/trainings/show/' . $t->hash_id),
                ];

                // Color by status
                $event['backgroundColor'] = $event['borderColor'] = match($t->status) {
                    'scheduled' => '#28a745',
                    'completed' => '#0d6efd',
                    'rejected'  => '#f90b0bff',
                    'pending'  => '#fd9d0dff',
                    'ceo_pending'  => '#610dfdff',
                    default     => '#6c757d'
                };

                $calendarEvents[] = $event;
            }


            $trainings = $this->traning->getSelectedEmployeesAndDepartments();

            // Group by status
            $pending    = array_filter($trainings, fn($t) => in_array($t->status, ['pending', 'draft']));
            $scheduled  = array_filter($trainings, fn($t) => $t->status === 'scheduled');
            $completed  = array_filter($trainings, fn($t) => $t->status === 'completed');

            // Group by department, branch, employee
            $byDept     = [];
            $byBranch   = [];
            $byEmployee = [];

            foreach ($trainings as $t) {
                $dept = $t->department_name ?? 'Unknown Department';
                $branch = $t->branch_name ?? 'Unknown Branch';
                $emp = ($t->first_name . ' ' . $t->last_name);

                $byDept[$dept][] = $t;
                $byBranch[$branch][] = $t;
                $byEmployee[$emp][] = $t;
            }

            // Sort by count descending
            uasort($byDept, fn($a, $b) => count($b) <=> count($a));
            uasort($byBranch, fn($a, $b) => count($b) <=> count($a));
            uasort($byEmployee, fn($a, $b) => count($b) <=> count($a));

            $data =[
                'scheduledThisMonth'  => $scheduledThisMonth,
                'requestsThisMonth'   => $requestsThisMonth,
                'externalPending'     => $externalPending,
                'completedThisMonth'  => $completedThisMonth,
                'pendingTrainings'    => $pending,
                'scheduledTrainings'  => $scheduled,
                'completedTrainings'  => $completed,
                'byDepartment'        => $byDept,
                'byBranch'            => $byBranch,
                'byEmployee'          => $byEmployee,
                'donutData'           => $chartData['donut'],
                'deptChart'           => $chartData['department'],
                'employeeChart'       => $chartData['employee'],
                'calendarEvents'      => json_encode($calendarEvents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'filter'              => $filter,
                'startDate'           => $startDate ? date('Y-m-d', strtotime($startDate)) : '',
                'endDate'             => $endDate ? date('Y-m-d', strtotime($endDate)) : '',
                'periodTitle'         => $title,
                'adminLink'          => $this->adminLink,   
                'pageTitle'           => 'Training Dashboard'
            ];

            $view = $this->viewPrefix . 'trainings/overview';

            return $this->render($view, $data);
    }


   /**
    * Get chart data based on filter or date range.
    * @return \CodeIgniter\HTTP\Response
    */
    public function getChartData()
    {
       

        $filter     = $this->request->getGet('filter') ?? 'this_month';
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        if ($startInput && $endInput) {
            $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
            $endDate   = date('Y-m-d 23:59:59', strtotime($endInput));
            $title     = date('M j', strtotime($startInput)) . ' - ' . date('M j, Y', strtotime($endInput));
        } else {
            switch ($filter) {
                case 'past_30':  $startDate = date('Y-m-d 00:00:00', strtotime('-30 days')); $title = 'Past 30 Days'; break;
                case 'past_60':  $startDate = date('Y-m-d 00:00:00', strtotime('-60 days')); $title = 'Past 60 Days'; break;
                case 'past_90':  $startDate = date('Y-m-d 00:00:00', strtotime('-90 days')); $title = 'Past 90 Days'; break;
                case 'this_month':
                default:         $startDate = date('Y-m-01 00:00:00'); $title = date('F Y'); break;
            }
            $endDate = date('Y-m-d 23:59:59');
        }

        $chartData = $this->buildChartData($this->traning, $startDate, $endDate);
        $data = [
            'success'       => true,
            'donutData'     => $chartData['donut'],
            'deptChart'     => $chartData['department'],
            'employeeChart' => $chartData['employee'],
            'periodTitle'   => $title
        ];
        return $this->response->setJSON($data);
    }

    /**
     * Build chart data for given date range.
     * @param TrainingsModel $traning The training model.
     * @param string $startDate The start date.
     * @param string $endDate The end date.
     */
    private function buildChartData($traning, $startDate, $endDate)
    {
        $status = $traning->getSelectedStatus($startDate, $endDate);

        $donut = [['Status', 'Count']];
        $map = ['pending'=>'Pending','scheduled'=>'Scheduled','completed'=>'Completed','draft'=>'Draft','rejected'=>'Rejected'];
        foreach ($status as $s) {
            $label = $map[$s->status] ?? ucfirst($s->status);
            $donut[] = [$label, (int)$s->count];
        }
        if (count($donut) <= 1) $donut[] = ['No Data', 1];

        $dept = $traning->getSelectedDepartments($startDate, $endDate);

        $deptChart = [['Department', 'Requests']];
        foreach ($dept as $d) {
            $deptChart[] = [$d->dept ?? 'Unknown', (int)$d->total];
        }

        $emp = $this->traning->getSelectedEmployees($startDate, $endDate, 10);

        $empChart = [['Employee', 'Requests']];
        foreach ($emp as $e) {
            $empChart[] = [$e->name ?: 'Unknown', (int)$e->total];
        }
        $data = [
            'donut'      => $donut,
            'department' => $deptChart,
            'employee'   => $empChart
        ];

        return $data;
    }

    /** 
     * Show the back to draft form.
     * @param string $hash_id The hash ID of the training to convert.
     * @return string|RedirectResponse
     */
    public function backToDraftFrom($hash_id){

        $training = $this->traning->getTrainingByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        helper('form');

        $data = [
            'training'           => $training,
            'adminLink'      => $this->adminLink,
        ];
    
        $view = $this->viewPrefix . 'trainings/_back_to_draft';
        return $this->render($view, $data);

    }

    /**
     * Show the reject training form.
     * @param string $hash_id The hash ID of the training to reject.
     * @return string|RedirectResponse
     */
    public function rejectTrainingForm($hash_id){
        $training = $this->traning->getTrainingByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

       helper('form');

       $data =[
            'training'           => $training,
            'adminLink'      => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/_reject';
        return $this->render($view, $data);

    }

    /**
     * Reject a training request.
     * @param string $hash_id The hash ID of the training to reject.
     * @return RedirectResponse
     */
    public function rejectTraining($hash_id){

        $training = $this->traning->getTrainingByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

         $training->status = 'rejected';
         $this->traning->save($training);

        return redirect()->to($this->adminLink . 'traningNeedRequest')->with('success', 'Training successfully rejected.');

    }
    
    /**
     * Convert a training back to draft status.
     * @param string $hash_id The hash ID of the training to convert.
     * @return RedirectResponse
     */
    public function backToDraft($hash_id){

        $training = $this->traning->getTrainingByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

         $training->status = 'draft';
         $this->traning->save($training);

        return redirect()->to($this->adminLink . 'traningNeedRequest')->with('success', 'Training converted to draft successfully.');
    }

    /**
     * Approve an external training request.
     * @param string $hash_id The hash ID of the training to approve.
     * @return RedirectResponse
     */
    public function externalTrainingApprove($hash_id)
    {
        $training = $this->traning->getTrainingByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $training->status = 'scheduled';
        $this->traning->save($training);

        return redirect()->to($this->adminLink . 'externalTraining')->with('success', 'Training approved successfully.');

    }

    /**
     * Display the Edit form for a single training.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $training = $this->trainingsModel->getTrainingByHashId($hashId);

        $restrictedStatuses = ['approved', 'rejected', 'ceo_pending', 'hr_pending'];
        // Check if the current request has a restricted status
        if (in_array($training->approval_status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup('superadmin')) {
                return redirect()->back()->with('error', 'You are not authorized to edit this request.');
            }
        }

        if ($training === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('trainings.training')]));
        }

        $this->getHugeRTE();

        helper('form');

        $data = [
            'training'   => $training,
            'adminLink'  => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/form';

        return $this->render($view, $data);
    }

    /**
     * Creates new or saves an edited a training.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $trainingId = $this->request->getPost('id');
        // need this link to use in ->to instead of ->back
        // (because it is messed up by htmx validation calls)
        $currentUrl = $this->adminLink . ($trainingId ?: 'new');

        if (! auth()->user()->can('trainings.edit')) {
            return redirect()->to($currentUrl)->with('error', lang('Bonfire.notAuthorized'));
        }

        $training = $trainingId !== null
            ? $this->trainingsModel->find($trainingId)
            : new training();

        /**
         * if there is a training id (so we run an update operation)
         * but such training is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($training === null) {
            return redirect()->to($currentUrl)->withInput()->with('error', lang('Bonfire.resourceNotFound', [lang('trainings.training')]));
        }

        /** set the post values to the object */
        
        $training->fill($this->request->getPost());
        /** storing the id to store the updated by value  */
        $userId = auth()->user()->id ?? null;

        if (empty($training->hash_id)) {
        
            $training->created_by = $userId;

        // If you want to store the user ID instead, use this:
            $training->hash_id = $this->generateUniqueHashId();
    }else{
        // set updated_by for existing record
        $training->updated_by = $userId;
    }
    

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(array_merge($this->trainingsModel->validationRules, $training->validationRules('meta')));


        /** attempt validate */
        if (! $validation->run($training->toArray())) {
            // dd($validation->getErrors());
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }

        /** do the saving */
        if ($training->hasChanged('training_name')||
            $training->hasChanged('description')||
            $training->hasChanged('status')||
            $training->hasChanged('country')||
            $training->hasChanged('phone_number')||
            $training->hasChanged('email')||
            $training->hasChanged('address')||
            $training->hasChanged('city')||
            $training->hasChanged('postal_code')||
            $training->hasChanged('opening_date')
        ) {
            $this->trainingsModel->save($training);
        }

        if (! isset($training->id) || ! is_numeric(($training->id))) {
            $training->id = $this->trainingsModel->getInsertID();
        }

        $training->syncMeta($this->request->getPost('meta') ?? []);

        return redirect()->to($this->adminLink .'edit/'.  $training->hash_id)->with('message', lang('Bonfire.resourceSaved', [lang('trainings.training')]));
    }

    /**
     * Displays a single training based on its hash ID.
     * @param string $hashId The hash ID of the training.
     * @return string|RedirectResponse
     */
    public function show($hashId)
    {
        if (!$hashId) {
            return redirect()->to($this->adminLink .'/')->with('error', 'Missing training identifier.');
        }

        $training = $this->trainingsModel->getTrainingByHashId($hashId);
        $trainingID = $training->id ?? null;
        $traningAttendees = $this->trainingAttendeeModel->getTraningAttendeesByTrainingId($trainingID);

        if (!$training) {
            log_message('error', "No training founded: '{$hashId}'");
        }

        $data = [
            'training'   => $training,
            'traningAttendees' => $traningAttendees,
            'adminLink'  => $this->adminLink,
        ];

        $view = $this->viewPrefix . 'trainings/show';

        return $this->render($view, $data);
    }

    /**
     * Displays trainings for a specific department.
     * @param string $hash_id The hash ID of the department.
     * @return string|RedirectResponse
     */
    public function department($hash_id)
    {
        $userId = auth()->user()->id;


        $employee = $this->employeesModel->getEmployeeByUserId($userId);
        $deptHead = $this->departmentsModel->getDepartmentByHeadEmployeeId($employee->id);
        $department = $this->departmentsModel->getDepartmentByHashId($hash_id);

        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }

        $departmentId = $department->id;
        $deptTrainings = $this->trainingsModel->getDepartmentTrainings($department->id);
        $pendingRequests = $this->trainingsModel->getTrainingRequestsForDepartment($departmentId);
        $scheduledCount = $requestedCount = $completedCount = 0;
        $calendarEvents = [];

        foreach ($deptTrainings as $t) {
            if (in_array($t->status, ['approved', 'scheduled'])) $scheduledCount++;
            if (in_array($t->status, ['pending'])) $requestedCount++;
            if ($t->status === 'completed') $completedCount++;

            if ($t->start_date && $t->start_date !== '0000-00-00') {
                $event = [
                    'title' => $t->name,
                    'start' => $t->start_date,
                    'end'   => $t->end_date && $t->end_date !== '0000-00-00'
                        ? date('Y-m-d', strtotime($t->end_date . ' +1 day'))
                        : null,
                    'url'   => site_url(ADMIN_AREA . '/hr/trainings/requestShow/' . $t->hash_id),
                ];

                $color = match ($t->status) {
                    'approved',              =>'#198754',
                    'scheduled',             => '#198754',
                    'completed',             => '#0d6efd',
                    'pending',              => '#fd7e14',
                    'rejected'              => '#f90b0bff',
                    'ceo_pending',          => '#830ef8ff',
                    'draft',                => '#6c757d',
                    default                 => '#6c757d',
                };
                $event['backgroundColor'] = $event['borderColor'] = $color;
                $calendarEvents[] = $event;
            }
        }

        $data = [
            'adminLink'       => $this->adminLink,
            'department'      => $department,
            'deptTrainings'   => $deptTrainings,
            'employeesResult' => $employeesResult ?? [],
            'deptHead'      => $deptHead,
            'scheduledCount'  => $scheduledCount,
            'requestedCount'  => $requestedCount,
            'completedCount'  => $completedCount,
            'calendarEvents'  => json_encode($calendarEvents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'pendingRequests' => $pendingRequests,
        ];

        $view = $this->viewPrefix . 'trainings/department';


        return $this->render($view, $data);
    }  

    /**
     * Handles the submission of a new training request by an employee.
     * @return RedirectResponse
     * @throws Exception
     */
    public function requestTraining()
    {
        // Current logged-in user
        $userId = auth()->user()->id;

        // Find the employee record of the current user
        $employee = $this->employeeModel->getEmployeeByUserId($userId);
        if (!$employee) {
            return redirect()->back()->with('error', 'Employee profile not found.');
        }

        // Gather form data
        $title           = $this->request->getPost('training_title');
        $start_date      = $this->request->getPost('start_date');
        $end_date        = $this->request->getPost('end_date');
        $strategy        = $this->request->getPost('strategy');
        $justification   = $this->request->getPost('justification');
        $plan_type       = $this->request->getPost('plan_type');
        $mode            = $this->request->getPost('mode');
        $provider        = $this->request->getPost('provider');
        $estimated_cost  = $this->request->getPost('estimated_cost');

        // Prepare training data
        $trainingData = [
            'hash_id'           => $this->generateUniqueHashId(),
            'employee_id'       => $employee->id,
            'name'              => $title,
            'start_date'        => $start_date,
            'entity_id'         => $userId,
            'end_date'          => $end_date,
            'learning_strategy' => $strategy,
            'justification'     => $justification,
            'plan'              => $plan_type ?? null,
            'mode'              => $mode ?? null,
            'training_provider' => $provider ?? null,
            'estimated_cost'    => $estimated_cost ? (float)$estimated_cost : null,
            'request_date'      => date('Y-m-d H:i:s'),
            'status'            => 'draft',
            'type'              => 'user', // individual request
        ];

        $db = db_connect();
        $db->transStart();

        // 1. Insert the training request
        $trainingId = $this->trainingsModel->insert($trainingData);
        if (!$trainingId) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Failed to create training request.');
        }

        // 2. Add the requester as attendee in training_attendees table
        $attendeeData = [
            'hash_id'          => bin2hex(random_bytes(16)),
            'training_id'      => $trainingId,
            'employee_user_id' => $userId,                    // stores user_id
            'employee_id'      => $employee->id,              // stores employee record id
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ];

        if (!$this->attendeeModel->insert($attendeeData)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Training created but failed to add you as attendee.');
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Transaction failed. Please try again.');
        }

        // Success!
        return redirect()
            ->to($this->adminLink)
            ->with('message', lang('Hr.successfullyRequested', [$title]));
    }

    /**
     * Saves a new training request from the form.
     * @return RedirectResponse
     * @throws Exception
     */
    public function saveRequest()
    {

        $title           = $this->request->getPost('title');
        $type            = $this->request->getPost('type');
        $strategy        = $this->request->getPost('strategy');
        $start_date      = $this->request->getPost('start_date');
        $end_date        = $this->request->getPost('end_date');
        $justification   = $this->request->getPost('justification');
        $plan_type       = $this->request->getPost('plan_type');
        $mode            = $this->request->getPost('mode');
        $provider        = $this->request->getPost('provider');
        $estimated_cost  = $this->request->getPost('estimated_cost');
        $userIds         = $this->request->getPost('user_ids') ?? []; // ← array of user_id

        $userId     = auth()->user()->id;
        $employee   = $this->employeeModel->getEmployeeByUserId($userId);
        $branchID   = $employee->branch_id;

        $data = [
            'hash_id'           => $this->generateUniqueHashId(),
            'employee_id'       => $employee->id,
            'name'              => $title,
            'type'              => 'branch',
            'entity_id'         => $branchID,
            'category'          => $type ?? 'internal',
            'learning_strategy' => $strategy,
            'start_date'        => $start_date,
            'end_date'          => $end_date,
            'justification'     => $justification,
            'plan'              => $plan_type ?? null,
            'mode'              => $mode ?? null,
            'training_provider' => $provider ?? null,
            'estimated_cost'    => $estimated_cost ? (float)$estimated_cost : null,
            'request_date'      => date('Y-m-d H:i:s'),
            'status'            => 'draft',
            'created_by'        => $userId,
            // 'attendee' column is now IGNORED — we use training_attendees table
        ];

        $db = db_connect();
        $db->transStart();

        $trainingId = $this->trainingsModel->insert($data);
        if (!$trainingId) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Failed to save training request.');
        }

        // Insert attendees properly
        if (!empty($userIds)) {
            $attendeeData = [];
            foreach ($userIds as $userId) {
                $attendeeData[] = [
                    'hash_id'          => bin2hex(random_bytes(16)),
                    'training_id'      => $trainingId,
                    'employee_user_id' => (int)$userId,
                    'created_at'       => date('Y-m-d H:i:s'),
                ];
            }
            $this->attendeeModel->insertBatch($attendeeData);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to save participants.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Training request saved successfully!');
    }
        
    /**
     * Display the list of training requests.
     * @return string
     */
    public function traningNeedRequest()
    {
        $select = "
            training.*,
            departments.title AS department_name,
            requester.first_name AS requester_first_name,
            requester.last_name AS requester_last_name,
            COALESCE(CONCAT(requester.first_name, ' ', requester.last_name), 'System') AS requested_by_name,
            employee.first_name AS employee_first_name,
            employee.last_name AS employee_last_name,
            COALESCE(CONCAT(employee.first_name, ' ', employee.last_name), '—') AS employee_name
        ";

        // === Branch Trainings ===
        $trainingDepartments = $this->trainingModel->getTraningDepartments($select);

        // === Individual (User) Trainings ===
        $trainingIndividuals = $this->trainingModel->getTraningIndividuals($select);


        // Merge all
        $allTrainings = array_merge($trainingDepartments, $trainingIndividuals);

        // Counters & Calendar
        $requestedCount = $scheduledCount = $completedCount = 0;
        $calendarEvents = [];

        $scheduledTrainings = array_filter($allTrainings, function($t) {
            return in_array($t->status, ['scheduled', 'approved']) 
                && !empty($t->start_date) 
                && $t->start_date !== '0000-00-00';
        });

        // Sort by start_date
        usort($scheduledTrainings, function($a, $b) {
            return strtotime($a->start_date) <=> strtotime($b->start_date);
        });

        // Categorize by time period
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week'));
        $startOfMonth = date('Y-m-01');
        $endOfMonth   = date('Y-m-t');

        $scheduledToday = [];
        $scheduledThisWeek = [];
        $scheduledThisMonth = [];

        foreach ($scheduledTrainings as $t) {
            $date = $t->start_date;

            if ($date === $today) {
                $scheduledToday[] = $t;
            }
            if ($date >= $startOfWeek && $date <= $endOfWeek) {
                $scheduledThisWeek[] = $t;
            }
            if ($date >= $startOfMonth && $date <= $endOfMonth) {
                $scheduledThisMonth[] = $t;
            }
        }

        foreach ($allTrainings as $t) {
            // Priority fallback
            $t->priority = $t->priority ?? match ($t->plan ?? '') {
                'Short-term' => 'High',
                'Long-term'  => 'Normal',
                default      => 'Low',
            };

            $t->status = $t->status ?? 'pending';

            // Counts
            if (in_array($t->status, ['draft', 'pending'])) $requestedCount++;
            if (in_array($t->status, ['approved', 'scheduled'])) $scheduledCount++;
            if ($t->status === 'completed') $completedCount++;

            // Calendar events
            if (!empty($t->start_date) && $t->start_date !== '0000-00-00') {
                $title = $t->name;
                if ($t->type === 'user' && $t->employee_name !== '—') {
                    $title .= " ({$t->employee_name})";
                } elseif ($t->type === 'department' && $t->department_name) {
                    $title .= " (Dept: {$t->department_name})";
                }

                $event = [
                    'title' => $title,
                    'start' => $t->start_date,
                    'end'   => !empty($t->end_date) && $t->end_date !== '0000-00-00'
                        ? date('Y-m-d', strtotime($t->end_date . ' +1 day'))
                        : null,
                    'url'   => site_url(ADMIN_AREA . '/hr/trainings/requestShow/' . ($t->hash_id ?? '')),
                ];

                $event['backgroundColor'] = $event['borderColor'] = match ($t->status) {
                    'approved', 'scheduled' => '#198754',
                    'completed'             => '#0d6efd',
                    'ceo_pending'           => '#3d31c0ff',
                    'rejected'              => '#f90b0bff',
                    'draft',        =>'#6c757d',
                    'pending'      => '#fd7e14',
                    default                 => '#6c757d',
                };

                $calendarEvents[] = $event;
            }
        }  

        $data = [
            'adminLink'           => $this->adminLink,
            'trainingDepartments' => $trainingDepartments,
            'trainingIndividuals' => $trainingIndividuals,
            'requestedCount'      => $requestedCount,
            'scheduledToday'      => $scheduledToday,
            'scheduledThisWeek'   => $scheduledThisWeek,
            'scheduledThisMonth'  => $scheduledThisMonth,
            'scheduledCount'      => $scheduledCount,
            'completedCount'      => $completedCount,
            'totalTrainings'      => count($allTrainings),
            'calendarEvents'      => json_encode($calendarEvents, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ];

        $view = $this->viewPrefix . 'trainings/trainingNeedRequest';
        return $this->render($view, $data);
    }

   /**
     * Re-schedule a training session.
     * @param string $hash_id
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function reScheduleTraning($hash_id)
    {
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        // ================== ONLY update the real training fields ==================
        $postData = $this->request->getPost([
            'name', 'strategy', 'start_date', 'end_date',
            'justification', 'plan_type', 'mode', 'provider', 'estimated_cost'
        ]);

        if (! $this->trainingsModel->update($training->id, $postData)) {
            return redirect()->back()->withInput()->with('error', lang('Hr.updateFailed'));
        }

        // ================== CAPTURE VENUE + SERVICES (these go to attendees) ==================
        $venueData = [
            'place'              => $this->request->getPost('place'),
            'seating_arrangement'=> $this->request->getPost('seating_arrangement'),
            'refreshments'       => $this->request->getPost('refreshments') !== null ? 1 : 0,
            'lunch'              => $this->request->getPost('lunch') !== null ? 1 : 0,
            'certificate'        => $this->request->getPost('certificate') !== null ? 1 : 0,
            'photography'        => $this->request->getPost('photography') !== null ? 1 : 0,
        ];

        // ================== HANDLE ATTENDEES ==================
        $userIds = $this->request->getPost('user_ids') ?? [];

        // Hard delete existing
        $this->trainingAttendeeModel->deleteTrainingAttendeesByTrainingId($training->id);

        // Re-insert with NEW venue details
        foreach ($userIds as $userId) {
            $attendeeData = [
                'hash_id'          => bin2hex(random_bytes(16)),
                'training_id'      => $training->id,
                'employee_user_id' => $userId,
                'status'           => 'scheduled',

                // ←←← THESE ARE NOW SAVED CORRECTLY ←←←
                'place'            => $venueData['place'],
                'seating_arrangement' => $venueData['seating_arrangement'],
                'refreshments'     => $venueData['refreshments'],
                'lunch'            => $venueData['lunch'],
                'certificate'      => $venueData['certificate'],
                'photography'      => $venueData['photography'],

                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];
            $this->trainingAttendeeModel->insert($attendeeData);
        }

        return redirect()->to($this->adminLink.'requestShow/'.$hash_id)
                        ->with('message', lang('Hr.trainingUpdated'));
    }

    /**
     * Schedule a pending external training request.
     * 
     * @param string $hash_id The hash ID of the training to schedule.
     * @return RedirectResponse
     */
    public function schedulePendingExternalRequest($hash_id)
    {
        
        $training = $this->trainingsModel->getTraningByHashId($hash_id);

        if (! $training) {
            return redirect()->to($this->adminLink)->with('error', lang('Hr.trainingNotFound'));
        }

        $data = [
            'id'     => $training->id,     // ensure this matches your PK
            'status' => 'scheduled', // new status
        ];

        if ($this->trainingsModel->save($data)) {
            return redirect()->to($this->adminLink)->with('success', 'Training requested successfully schulduled.');
        }

        return redirect()->to($this->adminLink)->with('error', 'Failed to request training. Please try again.');

    }

    /**
     * Save a new training request for a department.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function saveRequestDepartment()
    {

        $title           = $this->request->getPost('title');
        $type            = $this->request->getPost('type');
        $strategy        = $this->request->getPost('strategy');
        $start_date      = $this->request->getPost('start_date');
        $end_date        = $this->request->getPost('end_date');
        $justification   = $this->request->getPost('justification');
        $plan_type       = $this->request->getPost('plan_type');
        $mode            = $this->request->getPost('mode');
        $provider        = $this->request->getPost('provider');
        $estimated_cost  = $this->request->getPost('estimated_cost');
        $userIds         = $this->request->getPost('user_ids') ?? []; // ← array of user_id

        $userId     = auth()->user()->id;
        $employee   = $this->employeeModel->getEmployeeByUserId($userId);
        $departmentID   = $employee->department_id;

        $data = [
            'hash_id'           => $this->generateUniqueHashId(),
            'employee_id'       => $employee->id,
            'name'              => $title,
            'type'              => 'department',
            'entity_id'         => $departmentID,
            'category'          => $type ?? 'internal',
            'learning_strategy' => $strategy,
            'start_date'        => $start_date,
            'end_date'          => $end_date,
            'justification'     => $justification,
            'plan'              => $plan_type ?? null,
            'mode'              => $mode ?? null,
            'training_provider' => $provider ?? null,
            'estimated_cost'    => $estimated_cost ? (float)$estimated_cost : null,
            'request_date'      => date('Y-m-d H:i:s'),
            'status'            => 'draft',
            'created_by'        => $userId,
            // 'attendee' column is now IGNORED — we use training_attendees table
        ];

        $db = db_connect();
        $db->transStart();

        $trainingId = $this->trainingsModel->insert($data);
        if (!$trainingId) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Failed to save training request.');
        }

        // Insert attendees properly
        if (!empty($userIds)) {
            $attendeeData = [];
            foreach ($userIds as $userId) {
                $attendeeData[] = [
                    'hash_id'          => bin2hex(random_bytes(16)),
                    'training_id'      => $trainingId,
                    'employee_user_id' => (int)$userId,
                    'created_at'       => date('Y-m-d H:i:s'),
                ];
            }
            $this->attendeeModel->insertBatch($attendeeData);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to save participants.');
        }

        return redirect()->to($this->adminLink)->with('message', 'Training request saved successfully!');
    }

    /**
     * Reject the specified training.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function rejected($hashId)
    {
        $training = $this->trainingsModel->getTraningByHashId($hashId);

        if (!$training) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $comment = $this->request->getPost('comment_rejection');
        $now = date('Y-m-d');
    
        $training->approval_status = 'rejected'; 
        $training->rejected_comment = $comment;
        $training->rejected_by = auth()->user()->id;
        $training->rejected_at = $now;
        $this->trainingsModel->save($training);

        return redirect()->to($this->adminLink . 'show/' . $training->hash_id)->with('message', lang('Hr.successfullRejected', [$training->title]));
    }

    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $trainingId)
    {
        if (! auth()->user()->can('trainings.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        /** @var User|null $user */
        $training = $this->trainingsModel->find($trainingId);

        if ($training === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.training')]));
        }

        if (! $this->trainingsModel->delete($training->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.training')]));
    }

    /**
     * Deletes multiple trainings from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (! auth()->user()->can('trainings.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.trainings')]));
        }
        $ids = array_keys($ids);


        if (! $this->trainingsModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.trainings')]));
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules($this->trainingsModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Load HugeRTE scripts and initialization
     * @return void
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'            => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Trainings\Views\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
        
    }

    /**
     * Request approval for a training
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function requestApproval($hashId)
    {

        $training = $this->trainingsModel->getTraningByHashId($hashId);

        if (!$training) {
            return redirect()->back()->with('error', 'Branch not found.');
        }

        $training->approval_status = 'pending';
        $this->trainingsModel->save($training);

        return $this->response->setJSON(['status' => 'success']);
    }

    /**
     * Generate a unique hash ID for training requests.
     * @return string
     * @throws Exception
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);


        $hashId = bin2hex($randomBytes);


        return $hashId;
    }
}