<?php

namespace App\Modules\Hr\Controllers;

use Config\Services;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Hr\Entities\Performance;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Hr\Models\DocumentsModel;
use App\Modules\Hr\Models\PerformancesEvaluationModel;
use App\Modules\Hr\Models\PerformancesAssignmentModel;
use App\Modules\Hr\Models\PerformancesGoalsModel;
use App\Modules\Hr\Models\PerformancesSubGoalModel;

// use CodeIgniter\Database\Exceptions\DataException;

class PerformancesController extends AdminController
{
    protected $performancesFilter;
    protected $performancesModel;
    protected $adminLink;
    protected $departmentModel;
    protected $documentsModel;
    protected $backLink;
    protected $userModel;
    protected $employeeModel;
    protected $performancesAssignmentModel;
    protected $performancesEvaluationModel;
    protected $performancesSubGoalModel;
    protected $performancesGoalsModel;
    protected $theme = "Admin";
    protected $viewPrefix = "App\Modules\Hr\Views\\";
    protected $modelPrefix = "App\Modules\Hr\Models\\";
    protected $userId;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->performancesFilter = model($this->modelPrefix . "PerformancesFilter");
        $this->performancesModel = model($this->modelPrefix . "PerformancesModel");
        $this->performancesAssignmentModel = new PerformancesAssignmentModel();
        $this->performancesGoalsModel = new PerformancesGoalsModel();
        $this->performancesEvaluationModel = new PerformancesEvaluationModel();
        $this->performancesSubGoalModel = new PerformancesSubGoalModel();
        $this->backLink = site_url(ADMIN_AREA . "/hr/performances");
        $this->adminLink = site_url(ADMIN_AREA . "/hr/performances/");
        $this->departmentModel = new DepartmentsModel();
        $this->employeeModel = new EmployeesModel();
        $this->userModel = new UserModel();
        $this->documentsModel = new DocumentsModel();
        $this->userId = auth()->user()->id;
    }

    /*
    * list view for performance ceo page and department head
    */
    public function list()
    {
        if (!auth()->user()->can("performances.list")) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $currentUserId = auth()->id();

        // Get current employee's ID if needed (for assignment count)
        $employee = $this->employeeModel->where('user_id', $currentUserId)->first();
        $employeeAssignedCount = $employee 
            ? $this->performancesAssignmentModel->countByStatus('assigned', $employee->id)
            : 0;

        $employeeInReviewCount = $employee 
            ? $this->performancesAssignmentModel->countByStatus('in_review', $employee->id)
            : 0;

        $employeeCompletedCount = $employee 
            ? $this->performancesAssignmentModel->countByStatus('completed', $employee->id)
            : 0;

        // Get raw data
        $allPerformancesRaw = $this->performancesModel->findAll();
        $draftPerformancesRaw = $this->performancesModel->getPerformancesByStatus('draft');
        $activePerformances = $this->performancesModel->getPerformancesByStatus('active');
        $completedPerformancesRaw = $this->performancesModel->getPerformancesByStatus('completed');

        // Filter: Show all non-drafts + drafts only if created by current user
        $filteredAllPerformances = [];
        $filteredDraftPerformances = [];
        $filteredCompletedPerformances = [];

        foreach ($allPerformancesRaw as $perf) {
            if ($perf->status !== 'draft' || $perf->created_by == $currentUserId) {
                $filteredAllPerformances[] = $perf;
            }
        }

        foreach ($draftPerformancesRaw as $perf) {
            if ($perf->created_by == $currentUserId) {
                $filteredDraftPerformances[] = $perf;
            }
        }

        // Completed are usually visible to all (non-draft)
        $filteredCompletedPerformances = $completedPerformancesRaw;

        // Recalculate counts to match what user actually sees
        $totalCount = count($filteredAllPerformances);
        $draftCount = count($filteredDraftPerformances);
        $activeCount = $this->performancesModel->countByStatus('active'); // active is always visible
        $completedCount = count($filteredCompletedPerformances);

        $view = $this->request->hasHeader("HX-Request")
            ? $this->viewPrefix . "performances/_table"
            : $this->viewPrefix . "performances/list";

        $data = [
            "headers" => [
                "id" => lang("Performances.id"),
                "title" => lang("Performances.title"),
                "excerpt" => lang("Performances.excerpt"),
                "category" => lang("Performances.category"),
                "updated_at" => lang("Performances.updated"),
            ],
            'allPerformances' => $filteredAllPerformances,
            'draftPerformances' => $filteredDraftPerformances,
            'completedPerformances' => $filteredCompletedPerformances,
            'totalCount' => $totalCount,
            'draftCount' => $draftCount,
            'employeeCompletedCount' => $employeeCompletedCount,
            'employeeInReviewCount' => $employeeInReviewCount,
            'activeCount' => $activeCount,
            'completedCount' => $completedCount,
            'employeeAssinedPerformance' => $employeeAssignedCount,
            'userModel' => $this->userModel,
            "showSelectAll" => true,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the "new performance" form.
     */
    public function create()
    {
        if (!auth()->user()->can("performances.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        // dd($performance->id);
        // TODO: transfer this to templates / views and make automatic
        // $viewMeta = service('viewMeta');
        // $viewMeta->setTitle('Sukurti puslapį' . ' | ' . setting('Site.siteName'));
        
        
        $this->getHugeRTE();

        $view = $this->viewPrefix . "performances/"."form";
        $data = [
            "performance" => $this->performancesModel,
            "userId" => $this->userId,
            "adminLink" => $this->adminLink,
            "backLink" => $this->backLink
        ];

        helper("form");

        return $this->render($view,$data);
    }

    //creating the first performance from
    public function startPerformanceForm(){

        helper("form");
          $data = [
            "adminLink" => $this->adminLink,
        ];
        $view = $this->viewPrefix . "performances/"."_new_performance";
        

        return $this->render($view,$data);
    }

    /*
    * Saving the performance starter data's
    * adding many document's
    */
    public function newPerformanceSave()
        {
            $data = [
                'hash_id' => $this->generateUniqueHashId(),
                'title' => $this->request->getPost('title'),
                'description' => $this->request->getPost('description'),
                'start_date' => $this->request->getPost('start_date'),
                'end_date' => $this->request->getPost('end_date'),
                'status' => $this->request->getPost('status'),
                'total_weight' => $this->request->getPost('total_weight'),
                'created_by' => auth()->id(),
            ];

            // Save the new performance
            if ($this->performancesModel->insert($data)) {
                $performanceId = $this->performancesModel->insertID();

                // Handle multiple attachments (optional)
                $uploadPath = ROOTPATH . 'public/uploads/documents/performance';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $uploadedDocumentIds = [];
                $uploadErrors = [];
                $files = $this->request->getFiles()['performance_attachments'] ?? [];
                $allowedMimes = [
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'image/png',
                    'image/jpeg'
                ];

                $index = 1;
                foreach ($files as $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        if (in_array($file->getMimeType(), $allowedMimes)) {
                            $newName = $file->getRandomName();
                            $file->move($uploadPath, $newName);

                            $docData = [
                                'hash_id' => $this->generateUniqueHashId(),
                                'document_number' => 'PR-GO-' . date('Y') . '-' . str_pad($performanceId, 4, '0', STR_PAD_LEFT) . '-' . $index,
                                'document_type' => '',
                                'type_id' => '8', // Assuming a type_id for performance attachments; adjust if needed
                                'path' => 'uploads/documents/performance/' . $newName,
                                'document_id' => $performanceId,
                                'uploaded_by' => auth()->id(),
                                'uploaded_at' => date('Y-m-d H:i:s'),
                                'generated_date' => date('Y-m-d'),
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                                'title' => $file->getClientName()
                            ];

                            $docId = $this->documentsModel->insert($docData);
                            if ($docId) {
                                $uploadedDocumentIds[] = $docId;
                            }
                        } else {
                            $uploadErrors[] = $file->getClientName() . ' - Invalid file type.';
                        }
                    }
                    $index++;
                }

                // Save uploaded document IDs to performance record
                if (!empty($uploadedDocumentIds)) {
                    $this->performancesModel->update($performanceId, [
                        'attachment' => json_encode($uploadedDocumentIds)
                    ]);
                }



                // Prepare success message
                $message = lang('Performances.successfullyCreated', [$data['title']]);
                if (!empty($uploadedDocumentIds)) {
                    $message .= " " . count($uploadedDocumentIds) . " document(s) uploaded successfully.";
                }
                if (!empty($uploadErrors)) {
                    $message .= " However, " . count($uploadErrors) . " file(s) failed: " . implode('; ', $uploadErrors);
                }

                return redirect()
                    ->to($this->adminLink)
                    ->with('message', $message);
            }

        return redirect()
            ->to($this->backLink)
            ->with('error', lang('Performances.createFailed'));

    }

    /*
    * display the conformation message 
    */
    public function activePerformanceForm($hashId){

        $performance = $this->performancesModel->where("hash_id", $hash_id)->first();

        if (!$performance) {
            return redirect()->to($this->backLink)->with("error", "Performance not found.");
        }

        helper("form");

        return $this->render($this->viewPrefix . "_approve_performance", [
            "performance" => $performance,
            "adminLink" => $this->adminLink,
        ]);

    }

    /*
    * changing the performance status form drat to approve 
    */
    public function activePerformance($hashId)
    {
        if (!$hashId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance ID is required'
            ]);
        }

        $performance = $this->performancesModel->where("hash_id", $hashId)->first();
        
        if (!$performance) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance not found'
            ]);
        }

        $data = [
            'status' => 'active', // or 'approved' depending on your needs
        ];

        $updated = $this->performancesModel
            ->where('hash_id', $hashId)
            ->set($data)
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => lang('Performances.successfullyApproved', [$performance->title])
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Performances.createFailed')
        ]);
    }

    /*
    * submitting the performance evaluation to CEO
    * accpet's   performance assinment hash_id
    */
    public function submitDepartmentPerformance($hashId)
    {
        if (!$hashId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance ID is required'
            ]);
        }



        $performancesAssignment = $this->performancesAssignmentModel->where("hash_id", $hashId)->first();
        
        if (!$performancesAssignment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance not found'
            ]);
        }

        $data = [
            'status' => 'in_review', // or 'approved' depending on your needs
        ];

        $updated = $this->performancesAssignmentModel
            ->where('hash_id', $hashId)
            ->set($data)
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => lang('Performances.successfullSubmitted')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Performances.createFailed')
        ]);
    }


    /*
    * Goal setting or goal creating acceptes hashId 
    * list's all department head form department table
    * craetes starter goal for the performance's 
    */
   public function newGoal($hashId)
    {
        $performance = $this->performancesModel->where("hash_id", $hashId)->first();
        if (!$performance) {
            return redirect()->back()->with('error', 'Performance not found.');
        }
        $performanceId = $performance->id;

        // Get department heads with full details
        $departmentHeads = $this->departmentModel->getDepartmentHeadsWithDetails();

        // Fetch assigned employee IDs for this performance
        $assignedEmployees = $this->performancesAssignmentModel
            ->where('performance_id', $performanceId)
            ->findColumn('employee_id') ?? [];

        // Format full name and set assignment status for dropdown
        foreach ($departmentHeads as &$head) {
            $head->full_name = trim($head->first_name . ' ' . $head->last_name);
            $head->phone = $head->phone ?? 'N/A';
            $head->employee_code = $head->employee_code ?? 'N/A';
            $head->isAssigned = in_array($head->employee_id, $assignedEmployees) ? 'Assigned' : 'Not Assigned';
        }
        unset($head);

        // === Fetch attached documents ===
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            // Decode the JSON array of document IDs: e.g., "[146,147]" → [146, 147]
            $attachmentIds = json_decode($performance->attachment, true);
            // Validate it's a proper array
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
                // Fetch all documents where id is in the array
                $performanceDocument = $this->documentsModel
                    ->whereIn('id', $attachmentIds)
                    ->findAll();
            }
        }

        helper('form');
        $data = [
            'performance' => $performance,
            'performanceDocument' => $performanceDocument, // Now contains actual document records
            'departmentHeads' => $departmentHeads,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink
        ];
        $view = $this->viewPrefix . 'performances/setGoal';
        return $this->render($view, $data);
    }

    /*
     * Saving the goal setting data for the performance
     * Adding multiple evaluation criteria as goals with optional documents
     */
    public function saveGoalSetting($hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        if (!$performance) {
            return redirect()
                ->back()
                ->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;
        // Load departments to map department names to head employee IDs
        $departmentHeads = $this->departmentModel
            ->select('employee_id as id, title as department_name')
            ->where('employee_id >', 0)
            ->findAll();
        $deptToHead = [];
        foreach ($departmentHeads as $head) {
            $deptToHead[$head->department_name] = $head->id;
        }
        // Get posted goals data (assuming view names adjusted as per instructions)
        $goals = $this->request->getPost('goals');
        $files = $this->request->getFiles()['goals'] ?? [];
        if (empty($goals)) {
            return redirect()
                ->back()
                ->with('error', 'No goals provided.');
        }
        // Collect all unique head_ids
        $allHeads = [];
        foreach ($goals as $mainIndex => $main) {
            $mainDepts = $main['departments'] ?? [];
            $subGoals = $main['sub_goals'] ?? [];
            $headsForMain = array_filter(array_map(fn($d) => $deptToHead[$d] ?? null, $mainDepts));
            foreach ($subGoals as $sub) {
                $subDepts = $sub['departments'] ?? [];
                $subHeads = array_filter(array_map(fn($d) => $deptToHead[$d] ?? null, $subDepts));
                $headsForMain = array_merge($headsForMain, $subHeads);
            }
            $headsForMain = array_unique($headsForMain);
            if (empty($headsForMain)) {
                return redirect()
                    ->back()
                    ->with('error', 'Please assign at least one department to each goal or its sub-goals.');
            }
            $allHeads = array_merge($allHeads, $headsForMain);
        }
        $allHeads = array_unique($allHeads);
        if (empty($allHeads)) {
            return redirect()
                ->back()
                ->with('error', 'No departments selected.');
        }
        // Create assignments for each unique head
        $headToAssignment = [];
        foreach ($allHeads as $headId) {
            $assignmentData = [
                'hash_id' => $this->generateUniqueHashId(),
                'performance_id' => $performanceId,
                'employee_id' => $headId,
                'supervisor_id' => auth()->id(),
                'assigned_by' => auth()->id(),
                'status' => 'assigned',
                'evaluated_by' => auth()->id()
            ];
            if (!$this->performancesAssignmentModel->insert($assignmentData)) {
                return redirect()
                    ->back()
                    ->with('error', lang('Performances.assignmentFailed'));
            }
            $headToAssignment[$headId] = $this->performancesAssignmentModel->insertID();
        }
        // Optional: Validate total weight on server-side
        $mainWeights = [];
        foreach ($goals as $main) {
            $mainWeights[] = (float) ($main['weight'] ?? 0);
        }
        $totalWeight = array_sum($mainWeights);
        if ($totalWeight > ($performance->total_weight ?? 100)) {
            return redirect()
                ->back()
                ->with('error', 'Total weight exceeds the allowed limit.');
        }
        // Prepare models and upload path
        $goalsModel = $this->performancesGoalsModel;
        $evaluationModel = $this->performancesEvaluationModel;
        $documentsModel = $this->documentsModel;
        $subGoalModel = $this->performancesSubGoalModel;
        $uploadPath = ROOTPATH . 'public/uploads/documents/performance_evaluation';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'image/png',
            'image/jpeg'
        ];
        $overallUploadErrors = [];
        $totalUploadedDocs = 0;
        // Process each main goal
        foreach ($goals as $mainIndex => $main) {
            $mainDesc = $main['description'] ?? '';
            $mainWeight = (float) ($main['weight'] ?? 0);
            $mainDepts = $main['departments'] ?? [];
            $subGoals = $main['sub_goals'] ?? [];
            $mainFiles = $files[$mainIndex]['attachment'] ?? [];
            if (!is_array($mainFiles)) {
                $mainFiles = [$mainFiles];
            }
            // Upload files once for this main goal
            $uploadedDocs = [];
            $uploadErrors = [];
            foreach ($mainFiles as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $mime = $file->getMimeType();
                    if (in_array($mime, $allowedMimes)) {
                        $newName = $file->getRandomName();
                        $file->move($uploadPath, $newName);
                        $uploadedDocs[] = [
                            'title' => $file->getClientName(),
                            'mime' => $mime,
                            'path' => 'uploads/documents/performance_evaluation/' . $newName
                        ];
                        $totalUploadedDocs++;
                    } else {
                        $uploadErrors[] = $file->getClientName() . ' - Invalid file type.';
                    }
                }
            }
            if (!empty($uploadErrors)) {
                $overallUploadErrors = array_merge($overallUploadErrors, $uploadErrors);
            }
            // Collect all heads for this main (including from subs)
            $headsForMain = array_filter(array_map(fn($d) => $deptToHead[$d] ?? null, $mainDepts));
            foreach ($subGoals as $sub) {
                $subDepts = $sub['departments'] ?? [];
                $subHeads = array_filter(array_map(fn($d) => $deptToHead[$d] ?? null, $subDepts));
                $headsForMain = array_merge($headsForMain, $subHeads);
            }
            $headsForMain = array_unique($headsForMain);
            // Create goal, docs, evaluation, and sub-goals for each head
            foreach ($headsForMain as $headId) {
                $goalData = [
                    'hash_id' => $this->generateUniqueHashId(),
                    'performance_id' => $performanceId,
                    'parent_goal_id' => $performanceId,
                    'title' => $mainDesc,
                    'weight' => $mainWeight,
                    'assigned_to' => $headId,
                    'assigned_by' => auth()->id(),
                    'status' => 'pending',
                ];
                if (!$goalsModel->insert($goalData)) {
                    return redirect()
                        ->back()
                        ->with('error', lang('Performances.goalCreateFailed'));
                }
                $goalId = $goalsModel->insertID();
                // Create document entries for this goal (sharing paths)
                $uploadedDocumentIds = [];
                $index = 1;
                foreach ($uploadedDocs as $doc) {
                    $docData = [
                        'hash_id' => $this->generateUniqueHashId(),
                        'document_number' => 'PR-EV-' . date('Y') . '-' . str_pad($goalId, 4, '0', STR_PAD_LEFT) . '-' . str_pad($index, 2, '0', STR_PAD_LEFT),
                        'document_type' => '',
                        'type_id' => '8',
                        'path' => $doc['path'],
                        'document_id' => $goalId,
                        'uploaded_by' => auth()->id(),
                        'uploaded_at' => date('Y-m-d H:i:s'),
                        'generated_date' => date('Y-m-d'),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                        'title' => $doc['title']
                    ];
                    if ($documentsModel->insert($docData)) {
                        $uploadedDocumentIds[] = $documentsModel->insertID();
                    }
                    $index++;
                }
                // Create evaluation
                $assignmentId = $headToAssignment[$headId];
                $evaluationData = [
                    'hash_id' => $this->generateUniqueHashId(),
                    'performance_assignment_id' => $assignmentId,
                    'performance_goal_id' => $goalId,
                    'target_weight' => $mainWeight,
                    'achieved_weight' => 0,
                    'score' => null,
                    'comments' => null,
                    'attachments' => !empty($uploadedDocumentIds) ? json_encode($uploadedDocumentIds) : null,
                    'evaluated_by' => auth()->id(),
                    'evaluation_date' => null,
                    'created_by' => auth()->id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                if (!$evaluationModel->insert($evaluationData)) {
                    return redirect()
                        ->back()
                        ->with('error', lang('Performances.evaluationCreateFailed'));
                }
                // Create sub-goals
                foreach ($subGoals as $subIndex => $sub) {
                    $subDesc = $sub['description'] ?? '';
                    $subWeight = (float) ($sub['weight'] ?? 0);
                    $subDepts = $sub['departments'] ?? [];
                    $subHeads = array_filter(array_map(fn($d) => $deptToHead[$d] ?? null, $subDepts));
                    if (empty($subDepts) || in_array($headId, $subHeads)) {
                        $subData = [
                            'hash_id' => $this->generateUniqueHashId(),
                            'performance_id' => $performanceId,
                            'parent_goal' => $goalId,
                            'task' => $subDesc,
                            'weight' => $subWeight,
                            'score' => null,
                            'status' => 'pending',
                            'assigned_to' => $headId,
                            'assigned_by' => auth()->id(),
                            'reason' => null,
                            'checked_at' => null,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                        $subGoalModel->insert($subData);
                    }
                }
            }
        }
        // Prepare success message
        $message = lang('Performances.goalsSuccessfullyCreated');
        if ($totalUploadedDocs > 0) {
            $message .= " " . $totalUploadedDocs . " document(s) uploaded successfully.";
        }
        if (!empty($overallUploadErrors)) {
            $message .= " However, " . count($overallUploadErrors) . " file(s) failed: " . implode('; ', $overallUploadErrors);
        }
        return redirect()
            ->to($this->adminLink)
            ->with('message', $message);
    }

    /*
    * Display the performance goal
    * all the detail included in it
    */
    public function show($hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        if (!$performance) {
            return redirect()
                ->back()
                ->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;
        // Fetch performance documents
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            $attachmentIds = json_decode($performance->attachment, true);
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
               
                $performanceDocument = $this->documentsModel->getDocumentsByIds($attachmentIds);
            }
        }
  
        $performance->creator = $this->userModel->find($performance->created_by);
        // Fetch all assignments with joined details
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails($performanceId,$additionalConditions = [],$orderBy = 'employee_users.first_name', $orderDirection = 'ASC');
        // For each assignment, fetch goals and evaluations
        foreach ($assignments as &$assignment) {
            // Fetch goals for this employee in this performance
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();
            foreach ($goals as &$goal) {
                // Fetch evaluation for this goal and assignment
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                if ($evaluation) {
                    // Fetch evaluation attachments
                    $evaluation->documents = [];
                    if (!empty($evaluation->attachments)) {
                        $attachIds = json_decode($evaluation->attachments, true);
                        if (is_array($attachIds) && !empty($attachIds)) {
                            $evaluation->documents = $this->documentsModel->getDocumentsByIds($attachIds);
                        }
                    }
                    // Fetch evaluator name from users table
                    $evaluation->evaluator = null;
                    if ($evaluation->evaluated_by) {
                        $evaluatorUser = $this->userModel->find($evaluation->evaluated_by);
                        if ($evaluatorUser) {
                            $evaluation->evaluator = $evaluatorUser;
                        }
                    }
                } else {
                    $evaluation = null;
                }
                $goal->evaluation = $evaluation;
                // Fetch sub-goals for this goal
                $subGoals = $this->performancesSubGoalModel
                    ->where('parent_goal', $goal->id)
                    ->where('assigned_to', $assignment->employee_id)
                    ->findAll();
                $goal->sub_goals = $subGoals;
            }
            $assignment->goals = $goals;
            // Fetch assigner details if needed
            if ($assignment->assigned_by) {
                $assignment->assigner = $this->userModel->find($assignment->assigned_by);
            }
            // Fetch evaluator and reviewer for assignment if set
            if ($assignment->evaluated_by) {
                $assignment->evaluator = $this->userModel->find($assignment->evaluated_by);
            }
            if ($assignment->reviewed_by) {
                $assignment->reviewer = $this->userModel->find($assignment->reviewed_by);
            }
        }
        unset($assignment);
        helper('form');
        $data = [
            'performance' => $performance,
            'performanceDocument' => $performanceDocument,
            'assignments' => $assignments,
            'backLink' => $this->backLink,
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . "performances/show";
        return $this->render($view, $data);
    }

    /*
     * new task assigning page for
     * department head to employee's
     */
    public function newTasks($hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        

        if (!$performance) {
            return redirect()
                ->back()
                ->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;
        // Fetch performance documents
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            $attachmentIds = json_decode($performance->attachment, true);
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
                $performanceDocument = $this->documentsModel->getDocumentsByIds($attachmentIds);
            }
        }

        $performance->creator = $this->userModel->find($performance->created_by);
        // Fetch all assignments with joined details
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails($performanceId, $additionalConditions = [], $orderBy = 'employee_users.first_name', $orderDirection = 'ASC');
        // For each assignment, fetch goals and evaluations
        foreach ($assignments as &$assignment) {
            // Fetch goals for this employee in this performance
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();
            foreach ($goals as &$goal) {
                // Fetch evaluation for this goal and assignment
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                if ($evaluation) {
                    // Fetch evaluation attachments
                    $evaluation->documents = [];
                    if (!empty($evaluation->attachments)) {
                        $attachIds = json_decode($evaluation->attachments, true);
                        if (is_array($attachIds) && !empty($attachIds)) {
                            $evaluation->documents = $this->documentsModel->getDocumentsByIds($attachIds);
                        }
                    }
                    // Fetch evaluator name from users table
                    $evaluation->evaluator = null;
                    if ($evaluation->evaluated_by) {
                        $evaluatorUser = $this->userModel->find($evaluation->evaluated_by);
                        if ($evaluatorUser) {
                            $evaluation->evaluator = $evaluatorUser;
                        }
                    }
                } else {
                    $evaluation = null;
                }
                $goal->evaluation = $evaluation;
            }
            $assignment->goals = $goals;
            // Fetch assigner details if needed
            if ($assignment->assigned_by) {
                $assignment->assigner = $this->userModel->find($assignment->assigned_by);
            }
            // Fetch evaluator and reviewer for assignment if set
            if ($assignment->evaluated_by) {
                $assignment->evaluator = $this->userModel->find($assignment->evaluated_by);
            }
            if ($assignment->reviewed_by) {
                $assignment->reviewer = $this->userModel->find($assignment->reviewed_by);
            }
        }
        unset($assignment);

        // Fetch current user's department employees
        $employeesModel = new EmployeesModel();
        $departmentsModel = new DepartmentsModel();
        $currentUserId = auth()->id(); // Assuming auth helper is loaded and user_id() returns the current user's ID
        $currentEmployee = $employeesModel->where('user_id', $currentUserId)->first();
        if (!$currentEmployee) {
            return redirect()->back()->with('error', 'Current user is not associated with an employee record.');
        }
        $departmentId = $currentEmployee->department_id;
        $department = $departmentsModel->find($departmentId);
        $employeesResult = $employeesModel->builder()
            ->select('employees.*, users.first_name, users.last_name')
            ->join('users', 'users.id = employees.user_id')
            ->where('employees.department_id', $departmentId)
            ->get()
            ->getResult();

        $performancesEvaluation = $this->performancesEvaluationModel->where('type','employee')
                                                                    ->where('performance_id',$performance->id)
                                                                    ->where('department_id',$department->id)
                                                                    ->findAll();
        $totalAchieved = 0;
        $employeeCount = 0;
        $employeeAchievedTotals = []; // Optional: group by employee if needed

        foreach ($performancesEvaluation as $eval) {
            $empId = $eval->employee_id;

            if (!isset($employeeAchievedTotals[$empId])) {
                $employeeAchievedTotals[$empId] = 0;
                $employeeCount++;
            }

            $employeeAchievedTotals[$empId] += (int)$eval->achieved_weight;
        }

        if ($employeeCount > 0) {
            $totalAchieved = array_sum($employeeAchievedTotals);
            $averageAchieved = $totalAchieved / $employeeCount;
            $averageAchievedRounded = round($averageAchieved);
        } else {
            $averageAchieved = 0;
            $averageAchievedRounded = 0;
        }

        helper('form');
        $data = [
            'performance' => $performance,
            'performancesEvaluation' => $performancesEvaluation,
            'performanceDocument' => $performanceDocument,
            'averageAchieved' =>  $averageAchievedRounded,
            'employeeCountForAverage' =>  $employeeCount,
            'assignments' => $assignments,
            'department' => $department,
            'employeesResult' => $employeesResult,
            'departmentId' => $departmentId,
            'backLink' => $this->backLink,
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . "performances/newTask";
        return $this->render($view, $data);
    }

    /**
     * making the save tasks for employee 
     * by the department head 
    */
    public function saveTask($hash_id)
    {
        $evaluationModel = $this->performancesEvaluationModel;
        $performanceModel = $this->performancesModel;

        // Fetch the performance record
        $performance = $performanceModel->where('hash_id', $hash_id)->first();
        if (!$performance) {
            return redirect()->back()->with('error', 'Performance not found.');
        }

        $currentUserId = auth()->user()->id;

        $assined_id = $this->request->getPost('assigned_id'); // this is performance_assignment_id
        $performance_id = $this->request->getPost('performance_id');
        $department_id = $this->request->getPost('department_id');

        if (!$assined_id) {
            return redirect()->back()->with('error', 'Invalid assignment ID.');
        }

        $employeeIds = $this->request->getPost('employee_ids') ?? [];

        if (empty($employeeIds)) {
            return redirect()->back()->with('error', 'Please select at least one employee.');
        }

        $tasksPost = $this->request->getPost('tasks') ?? [];
        $assignedCount = 0;

     
        $db = \Config\Database::connect();
        $builder = $db->table('performance_evaluation'); // replace with actual table name

        $builder->where('performance_assignment_id', $assined_id)
                ->whereIn('employee_id', $employeeIds)
                ->delete();


        foreach ($employeeIds as $employeeId) {
            $employeeId = (int)$employeeId;

            $tasksJson = $tasksPost[$employeeId] ?? '[]';
            $tasks = json_decode($tasksJson, true);

            if (!is_array($tasks) || empty($tasks)) {
                continue;
            }

            $flatTasks = $this->flattenTasks($tasks);

            $hasInserted = false;

            foreach ($flatTasks as $task) {
                $taskText = trim($task['text'] ?? '');
                $weight = (int)($task['points'] ?? 0);

                if ($taskText === '') {
                    continue;
                }

                $data = [
                    'hash_id'                   => $this->generateUniqueHashId(),
                    'performance_assignment_id' => $assined_id,
                    'performance_id'            => $performance_id,
                    'department_id'             => $department_id,
                    'type'                      => 'employee',
                    'task'                      => $taskText,
                    'target_weight'             => $weight,
                    'achieved_weight' => (int)($task['achieved'] ?? 0),
                    'employee_id'               => $employeeId,
                    'supervisor_id'             => $currentUserId,
                    'performance_goal_id'       => null,
                    'created_by'                => $currentUserId,
                    'created_at'                => date('Y-m-d H:i:s')
                ];

                $evaluationModel->insert($data);
                $hasInserted = true;
            }

            if ($hasInserted) {
                $assignedCount++;
            }
        }

        if ($assignedCount === 0) {
            return redirect()->back()->with('warning', 'No tasks were saved. Please add at least one task per selected employee.');
        }

        return redirect()->back()->with('success', "$assignedCount employee(s) assigned tasks successfully.");
    }

    /**
     * Flatten nested tasks into a simple array (handles children recursively)
    */
    private function flattenTasks($tasks)
    {
        $flat = [];
        foreach ($tasks as $task) {
            $flat[] = [
                'text' => $task['text'] ?? '',
                'points' => $task['points'] ?? 0,
                'achieved' => $task['achieved'] ?? 0   // NEW
            ];
            if (!empty($task['children']) && is_array($task['children'])) {
                $flat = array_merge($flat, $this->flattenTasks($task['children']));
            }
        }
        return $flat;
    }

    /**
     * Display detailed performance review for a specific department in a performance cycle
     * Accessed by CEO/HR to view one department's assignments and evaluations
     *
     */
    public function showDepartmentCEO($department_hash_id, $performance_hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $performance_hash_id)->first();
        if (!$performance) {
            return redirect()
                ->back()
                ->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;

        // Fetch performance documents
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            $attachmentIds = json_decode($performance->attachment, true);
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
                $performanceDocument = $this->documentsModel->getDocumentsByIds($attachmentIds);
            }
        }

        $performance->creator = $this->userModel->find($performance->created_by);

        // Fetch all assignments with joined details
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails(
            $performanceId,
            $additionalConditions = [],
            $orderBy = 'employee_users.first_name',
            $orderDirection = 'ASC'
        );

        // For each assignment, fetch goals, evaluations and sub-goals
        foreach ($assignments as &$assignment) {
            // Fetch goals for this employee in this performance
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();

            foreach ($goals as &$goal) {
                // Fetch evaluation for this goal and assignment
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                if ($evaluation) {
                    // Fetch evaluation attachments
                    $evaluation->documents = [];
                    if (!empty($evaluation->attachments)) {
                        $attachIds = json_decode($evaluation->attachments, true);
                        if (is_array($attachIds) && !empty($attachIds)) {
                            $evaluation->documents = $this->documentsModel->getDocumentsByIds($attachIds);
                        }
                    }
                    // Fetch evaluator name from users table
                    $evaluation->evaluator = null;
                    if ($evaluation->evaluated_by) {
                        $evaluatorUser = $this->userModel->find($evaluation->evaluated_by);
                        if ($evaluatorUser) {
                            $evaluation->evaluator = $evaluatorUser;
                        }
                    }
                } else {
                    $evaluation = null;
                }
                $goal->evaluation = $evaluation;

                // Fetch sub-goals for this goal
                $subGoals = $this->performancesSubGoalModel
                    ->where('parent_goal', $goal->id)
                    ->where('assigned_to', $assignment->employee_id)
                    ->findAll();
                $goal->sub_goals = $subGoals;
            }
            $assignment->goals = $goals;

            // Fetch assigner details if needed
            if ($assignment->assigned_by) {
                $assignment->assigner = $this->userModel->find($assignment->assigned_by);
            }
            // Fetch evaluator and reviewer for assignment if set
            if ($assignment->evaluated_by) {
                $assignment->evaluator = $this->userModel->find($assignment->evaluated_by);
            }
            if ($assignment->reviewed_by) {
                $assignment->reviewer = $this->userModel->find($assignment->reviewed_by);
            }
        }
        unset($assignment);

        // Fetch department by hash_id
        $departmentsModel = new DepartmentsModel();
        $department = $departmentsModel->where('hash_id', $department_hash_id)->first();
        if (!$department) {
            return redirect()->back()->with('error', 'Department not found.');
        }
        $departmentId = $department->id;

        // Fetch department employees
        $employeesModel = new EmployeesModel();
        $employeesResult = $employeesModel->builder()
            ->select('employees.*, users.first_name, users.last_name')
            ->join('users', 'users.id = employees.user_id')
            ->where('employees.department_id', $departmentId)
            ->get()
            ->getResult();

        $performancesEvaluation = $this->performancesEvaluationModel->where('type', 'employee')
            ->where('performance_id', $performance->id)
            ->where('department_id', $department->id)
            ->findAll();

        $totalAchieved = 0;
        $employeeCount = 0;
        $employeeAchievedTotals = []; // Optional: group by employee if needed
        foreach ($performancesEvaluation as $eval) {
            $empId = $eval->employee_id;
            if (!isset($employeeAchievedTotals[$empId])) {
                $employeeAchievedTotals[$empId] = 0;
                $employeeCount++;
            }
            $employeeAchievedTotals[$empId] += (int)$eval->achieved_weight;
        }
        if ($employeeCount > 0) {
            $totalAchieved = array_sum($employeeAchievedTotals);
            $averageAchieved = $totalAchieved / $employeeCount;
            $averageAchievedRounded = round($averageAchieved);
        } else {
            $averageAchieved = 0;
            $averageAchievedRounded = 0;
        }

        helper('form');
        $data = [
            'performance' => $performance,
            'performancesEvaluation' => $performancesEvaluation,
            'performanceDocument' => $performanceDocument,
            'averageAchieved' => $averageAchievedRounded,
            'employeeCountForAverage' => $employeeCount,
            'assignments' => $assignments,
            'department' => $department,
            'employeesResult' => $employeesResult,
            'departmentId' => $departmentId,
            'backLink' => $this->backLink,
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . "performances/departmentCEOShow";
        return $this->render($view, $data);
    }

    /*
    * Add score modal display 
    * for CEO to enter the result
    * for each department
    */
    public function addScore($hash_id){

        $performancesGoals = $this->performancesGoalsModel->where('hash_id', $hash_id)->first();

        if (!$performancesGoals) {
                return redirect()
                    ->back()
                    ->with('error', lang('Performances.notFound'));
            }

        $departmentID = $this->departmentModel->where('employee_id',$performancesGoals->assigned_to)->first();
        $departmentName = $this->departmentModel->getDepartmentsName($departmentID->id);

        $goalName = $performancesGoals->title;
        helper('form');

        $data = [
                'performancesGoals' => $performancesGoals,
                'backLink' => $this->backLink,
                'goalName' => $goalName,
                'departmentName' => $departmentName,
                'adminLink' => $this->adminLink
            ];

        $view = $this->viewPrefix . "performances/_addScore";
        return $this->render($view, $data);

    }

    /*
    * Add score modal display 
    * for CEO to enter the result
    * for sub goal
    */
    public function addScoreForSubGoal($hash_id){

        $performancesSubGoal = $this->performancesSubGoalModel->where('hash_id', $hash_id)->first();

        if (!$performancesSubGoal) {
                return redirect()
                    ->back()
                    ->with('error', lang('Performances.notFound'));
            }

        $departmentID = $this->departmentModel->where('employee_id',$performancesSubGoal->assigned_to)->first();
        $departmentName = $this->departmentModel->getDepartmentsName($departmentID->id);

        $goalName = $performancesSubGoal->task;
        helper('form');

        $data = [
                'performancesSubGoal' => $performancesSubGoal,
                'backLink' => $this->backLink,
                'goalName' => $goalName,
                'departmentName' => $departmentName,
                'adminLink' => $this->adminLink
            ];

        $view = $this->viewPrefix . "performances/_addSubGoalScore";
        return $this->render($view, $data);

    }

    /*
    * save score for sub goal
    */
   public function saveSubGoalScore($hash_id)
    {
        if (!$hash_id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance Goal ID is required'
            ]);
        }

        $performanceGoal = $this->performancesSubGoalModel->where('hash_id', $hash_id)->first();

        if (!$performanceGoal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Performances.notFound')
            ]);
        }

        // Assuming this is a POST request via AJAX
        $data = [
            'score' => $this->request->getPost('score'),
            'reason' => $this->request->getPost('comment'),
            'status' => 'completed'
        ];

        // Basic validation (add more as needed)
        if (empty($data['score']) || !is_numeric($data['score'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Valid score is required'
            ]);
        }

        $updated = $this->performancesSubGoalModel
            ->where('hash_id', $hash_id)
            ->set($data)
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => lang('Performances.scoreAddedSuccessfully')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Performances.updateFailed')
        ]);
    }

    /*
    * save the add score value to 
    * performace tatal score 
    */
   public function saveScore($hash_id)
    {
        if (!$hash_id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance Goal ID is required'
            ]);
        }

        $performanceGoal = $this->performancesGoalsModel->where('hash_id', $hash_id)->first();

        if (!$performanceGoal) {
            return $this->response->setJSON([
                'success' => false,
                'message' => lang('Performances.notFound')
            ]);
        }

        // Assuming this is a POST request via AJAX
        $data = [
            'score' => $this->request->getPost('score'),
            'reason' => $this->request->getPost('comment'),
            'is_checked' => 1,
            'status' => 'completed'
        ];

        // Basic validation (add more as needed)
        if (empty($data['score']) || !is_numeric($data['score'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Valid score is required'
            ]);
        }

        $updated = $this->performancesGoalsModel
            ->where('hash_id', $hash_id)
            ->set($data)
            ->update();

        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => lang('Performances.scoreAddedSuccessfully')
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Performances.updateFailed')
        ]);
    }

    /*
    * Show for department view/show performance 
    * performnace hash id is passed and return 
    * show department performance 
    */
    public function departmentShow($hash_id){

        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        
        if (!$performance) {
            return redirect()
                ->back()
                ->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;
        // Fetch performance documents
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            $attachmentIds = json_decode($performance->attachment, true);
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
                $performanceDocument = $this->documentsModel->getDocumentsByIds($attachmentIds);
            }
        }

        $performance->creator = $this->userModel->find($performance->created_by);
        // Fetch all assignments with joined details
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails($performanceId, $additionalConditions = [], $orderBy = 'employee_users.first_name', $orderDirection = 'ASC');

        // For each assignment, fetch goals and evaluations
        foreach ($assignments as &$assignment) {
            // Fetch goals for this employee in this performance
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();
            foreach ($goals as &$goal) {
                // Fetch evaluation for this goal and assignment
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                if ($evaluation) {
                    // Fetch evaluation attachments
                    $evaluation->documents = [];
                    if (!empty($evaluation->attachments)) {
                        $attachIds = json_decode($evaluation->attachments, true);
                        if (is_array($attachIds) && !empty($attachIds)) {
                            $evaluation->documents = $this->documentsModel->getDocumentsByIds($attachIds);
                        }
                    }
                    // Fetch evaluator name from users table
                    $evaluation->evaluator = null;
                    if ($evaluation->evaluated_by) {
                        $evaluatorUser = $this->userModel->find($evaluation->evaluated_by);
                        if ($evaluatorUser) {
                            $evaluation->evaluator = $evaluatorUser;
                        }
                    }
                } else {
                    $evaluation = null;
                }
                $goal->evaluation = $evaluation;
                // Fetch sub-goals for this goal
                $subGoals = $this->performancesSubGoalModel
                    ->where('parent_goal', $goal->id)
                    ->where('assigned_to', $assignment->employee_id)
                    ->findAll();
                $goal->sub_goals = $subGoals;
            }
            $assignment->goals = $goals;
            // Fetch assigner details if needed
            if ($assignment->assigned_by) {
                $assignment->assigner = $this->userModel->find($assignment->assigned_by);
            }
            // Fetch evaluator and reviewer for assignment if set
            if ($assignment->evaluated_by) {
                $assignment->evaluator = $this->userModel->find($assignment->evaluated_by);
            }
            if ($assignment->reviewed_by) {
                $assignment->reviewer = $this->userModel->find($assignment->reviewed_by);
            }
        }
        unset($assignment);

        // Fetch current user's department employees
        $employeesModel = new EmployeesModel();
        $departmentsModel = new DepartmentsModel();
        $currentUserId = auth()->id(); // Assuming auth helper is loaded and user_id() returns the current user's ID
        $currentEmployee = $employeesModel->where('user_id', $currentUserId)->first();
        if (!$currentEmployee) {
            return redirect()->back()->with('error', 'Current user is not associated with an employee record.');
        }
        $departmentId = $currentEmployee->department_id;
        $department = $departmentsModel->find($departmentId);
        $employeesResult = $employeesModel->builder()
            ->select('employees.*, users.first_name, users.last_name')
            ->join('users', 'users.id = employees.user_id')
            ->where('employees.department_id', $departmentId)
            ->get()
            ->getResult();

        $performancesEvaluation = $this->performancesEvaluationModel->where('type','employee')
                                                                    ->where('performance_id',$performance->id)
                                                                    ->where('department_id',$department->id)
                                                                    ->findAll();
        $totalAchieved = 0;
        $employeeCount = 0;
        $employeeAchievedTotals = []; // Optional: group by employee if needed

        foreach ($performancesEvaluation as $eval) {
            $empId = $eval->employee_id;

            if (!isset($employeeAchievedTotals[$empId])) {
                $employeeAchievedTotals[$empId] = 0;
                $employeeCount++;
            }

            $employeeAchievedTotals[$empId] += (int)$eval->achieved_weight;
        }

        if ($employeeCount > 0) {
            $totalAchieved = array_sum($employeeAchievedTotals);
            $averageAchieved = $totalAchieved / $employeeCount;
            $averageAchievedRounded = round($averageAchieved);
        } else {
            $averageAchieved = 0;
            $averageAchievedRounded = 0;
        }

        helper('form');
        $data = [
            'performance' => $performance,
            'performancesEvaluation' => $performancesEvaluation,
            'performanceDocument' => $performanceDocument,
            'averageAchieved' =>  $averageAchievedRounded,
            'employeeCountForAverage' =>  $employeeCount,
            'assignments' => $assignments,
            'department' => $department,
            'employeesResult' => $employeesResult,
            'departmentId' => $departmentId,
            'backLink' => $this->backLink,
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . "performances/departmentShow";
        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single performance.
     *
     * @return RedirectResponse|string
     */
    public function edit($hashId)
    {
        $employeeModel = new EmployeesModel();
        $documentsModel = new DocumentsModel();

        if (!auth()->user()->can("users.edit")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $performancesModel = model($this->modelPrefix . "performancesModel");

        $performance = $performancesModel->where("hash_id", $hashId)->first();

        $restrictedStatuses = [
            "approved",
            "rejected",
            "pending",
            "ceo_pending",
            "hr_pending",
        ];
        // Check if the current request has a restricted status
        if (in_array($performance->status, $restrictedStatuses)) {
            // Only allow superadmin to edit
            if (!auth()->user()->inGroup("superadmin")) {
                return redirect()
                    ->back()
                    ->with(
                        "error",
                        "You are not authorized to edit this request.",
                    );
            }
        }

        $performance->attachment = null;
        $documentName = null;
        $documentPath = null;

        if (!empty($performance->attachment_id)) {
            $performance->attachment = $documentsModel->find(
                $performance->attachment_id,
            );
            if ($performance->attachment) {
                $documentName =
                    $performance->attachment->document_number ??
                    ($performance->attachment->document_number ??
                        "Unknown File");
                $documentPath =
                    $performance->attachment->path ??
                    ($performance->attachment->path ?? null);
            }
        }

        $userId = auth()->user()->id ?? null;
        $employee = $employeeModel->where("user_id", $userId)->first();
        $employeeId = $employee ? $employee->id : null;
        if ($performance === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("performances.performance"),
                    ]),
                );
        }

        $this->getHugeRTE();

        helper("form");

        return $this->render($this->viewPrefix . "form", [
            "documentName" => $documentName,
            "documentPath" => $documentPath,
            "performance" => $performance,
            "adminLink" => $this->adminLink,
        ]);
    }

    /**
    * Accpeting performncae assiment hash_id 
    *  
    * @return jason responce
    */
   public function completePerformnace($hash_id)
    {
        // Get total score from request
        $totalScore = $this->request->getJSON()->total_score ?? null;
        
        if ($totalScore === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Total score is required'
            ]);
        }
        
        $assignment = $this->performancesAssignmentModel->where('hash_id', $hash_id)->first();
        if (!$assignment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance assignment not found'
            ]);
        }
        
        // Convert to float
        $averageScoreRaw = (float) $totalScore;
        
        // Determine performance rating
        if ($averageScoreRaw >= 100) {
            $performanceText = 'very_high';
        } elseif ($averageScoreRaw >= 90) {
            $performanceText = 'high';
        } elseif ($averageScoreRaw >= 75) {
            $performanceText = 'encamping_intermediate';
        } elseif ($averageScoreRaw >= 65) {
            $performanceText = 'satisfactory';
        } else {
            $performanceText = 'low';
        }
        
        $data = [
            'status' => 'completed',
            'total_score' => $averageScoreRaw,
            'performance_rating' => $performanceText,
            'evaluated_by' => auth()->user()->id,
            'evaluated_at' => date('Y-m-d H:i:s')
        ];
        
        $updated = $this->performancesAssignmentModel->update($assignment->id, $data);
        
        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Performance completed and saved successfully'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save performance'
        ]);
    }



    /**
     * Dashbord view reprt for 
     * the selcted performance 
     * 
     */
   public function overView($hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        if (!$performance) {
            return redirect()->back()->with('error', lang('Performances.notFound'));
        }
        $performanceId = $performance->id;
        $performanceWeigth = $performance->total_weight;
        // Fetch performance documents (similar to show)
        $performanceDocument = [];
        if (!empty($performance->attachment)) {
            $attachmentIds = json_decode($performance->attachment, true);
            if (is_array($attachmentIds) && !empty($attachmentIds)) {
                $performanceDocument = $this->documentsModel->getDocumentsByIds($attachmentIds);
            }
        }
        $performance->creator = $this->userModel->find($performance->created_by);
        // Fetch assignments
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails($performanceId, [], 'department_name', 'ASC');
        // Loop to fetch goals and calculate extras
        foreach ($assignments as &$assignment) {
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();
            $goal_count = 0;
            $sum_score = 0.0;
            foreach ($goals as &$goal) {
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                $goal->evaluation = $evaluation;
                $goal_count++;
                if ($evaluation && is_numeric($evaluation->score)) {
                    $sum_score += (float)$evaluation->score;
                }
            }
            $assignment->goals = $goals;
            $assignment->goal_count = $goal_count;
            $assignment->avg_score = $goal_count > 0 ? $sum_score / $goal_count : 0.0;
            // Fetch other details if needed
            if ($assignment->assigned_by) {
                $assignment->assigner = $this->userModel->find($assignment->assigned_by);
            }
            if ($assignment->evaluated_by) {
                $assignment->evaluator = $this->userModel->find($assignment->evaluated_by);
            }
            if ($assignment->reviewed_by) {
                $assignment->reviewer = $this->userModel->find($assignment->reviewed_by);
            }
        }
        unset($assignment);


        $filter     = $this->request->getGet('filter') ?? 'all';
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        if ($filter === 'custom' && $startInput && $endInput) {
            $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
            $endDate   = date('Y-m-d 23:59:59', strtotime($endInput));
            $periodTitle     = date('M j', strtotime($startInput)) . ' - ' . date('M j, Y', strtotime($endInput));
        } else {
            switch ($filter) {
                case 'past_30':  $startDate = date('Y-m-d 00:00:00', strtotime('-30 days')); $periodTitle = 'Past 30 Days'; break;
                case 'past_60':  $startDate = date('Y-m-d 00:00:00', strtotime('-60 days')); $periodTitle = 'Past 60 Days'; break;
                case 'past_90':  $startDate = date('Y-m-d 00:00:00', strtotime('-90 days')); $periodTitle = 'Past 90 Days'; break;
                case 'this_month': $startDate = date('Y-m-01 00:00:00'); $periodTitle = date('F Y'); break;
                case 'all':
                default:         $startDate = null; $periodTitle = 'All Time'; break;
            }
            $endDate = date('Y-m-d 23:59:59');
        }

        if ($startDate) {
            $filtered = array_filter($assignments, function($a) use ($startDate, $endDate) {
                $date = strtotime($a->created_at);
                return $date >= strtotime($startDate) && $date <= strtotime($endDate);
            });
        } else {
            $filtered = $assignments;
        }

        // Calculate cards
        $total_assigned = count($filtered);
        $completed = 0;
        $in_review = 0;
        foreach ($filtered as $a) {
            if ($a->status === 'completed') $completed++;
            if ($a->status === 'in_review') $in_review++;
        }
        // Chart data
        $chartData = $this->buildChartData($filtered);
        // Calendar events
        $calendarEvents = [];
        foreach ($filtered as $a) {
            if ($a->evaluated_at) {
                $calendarEvents[] = [
                    'title' => $a->department_name . ' Evaluated',
                    'start' => date('Y-m-d', strtotime($a->evaluated_at)),
                    'backgroundColor' => '#28a745',
                    'borderColor' => '#28a745'
                ];
            }
            if ($a->reviewed_at) {
                $calendarEvents[] = [
                    'title' => $a->department_name . ' Reviewed',
                    'start' => date('Y-m-d', strtotime($a->reviewed_at)),
                    'backgroundColor' => '#0d6efd',
                    'borderColor' => '#0d6efd'
                ];
            }
        }
        // Groupings for breakdown
        $byDepartment = [];
        foreach ($filtered as $a) {
            $dept = $a->department_name ?? 'Unknown';
            $byDepartment[$dept][] = $a;
        }
        $byRating = [];
        foreach ($filtered as $a) {
            $rating = $a->performance_rating ?? 'N/A';
            $byRating[$rating][] = $a;
        }
         



        $totalScore = 0.0;

        foreach ($filtered as $a) {
            if ($a->total_score !== null && is_numeric($a->total_score) && $a->total_score > 0) {
                $totalScore += (float)$a->total_score;
            }
        }


        $totalAvarageScore = $total_assigned > 0 ? $totalScore / $total_assigned : 0.0;

        

        $data = [
            'performance' => $performance,
            'performanceDocument' => $performanceDocument,
            'assignments' => $filtered,
            'total_assigned' => $total_assigned,
            'totalScore' => $totalScore,
            'totalAvarageScore' => $totalAvarageScore,
            'performanceWeigth' => $performanceWeigth,
            'completed' => $completed,
            'in_review' => $in_review,
            'chartData' => $chartData,
            'calendarEvents' => $calendarEvents,
            'byDepartment' => $byDepartment,
            'byRating' => $byRating,
            'filter' => $filter,
            'startDate' => $startInput ?? '',
            'endDate' => $endInput ?? '',
            'periodTitle' => $periodTitle,
            'backLink' => $this->backLink,
            'adminLink' => $this->adminLink
        ];
        $view = $this->viewPrefix . "performances/overview";
        return $this->render($view, $data);
    }

    public function getOverviewData($hash_id)
    {
        $performance = $this->performancesModel->where('hash_id', $hash_id)->first();
        if (!$performance) {
            return $this->response->setJSON(['success' => false, 'message' => lang('Performances.notFound')]);
        }
        $performanceId = $performance->id;

        // Fetch assignments (no documents or creator needed for data)
        $assignments = $this->performancesAssignmentModel->getPerformanceAssignmentDetails($performanceId, [], 'department_name', 'ASC');
        // Loop to fetch goals and calculate extras (simplified for data)
        foreach ($assignments as &$assignment) {
            $goals = $this->performancesGoalsModel
                ->where('performance_id', $performanceId)
                ->where('assigned_to', $assignment->employee_id)
                ->findAll();
            $goal_count = 0;
            $sum_score = 0.0;
            foreach ($goals as $goal) {
                $evaluation = $this->performancesEvaluationModel->getEvaluationByAssignmentAndGoal($assignment->id, $goal->id);
                $goal_count++;
                if ($evaluation && is_numeric($evaluation->score)) {
                    $sum_score += (float)$evaluation->score;
                }
            }
            $assignment->goal_count = $goal_count;
            $assignment->avg_score = $goal_count > 0 ? $sum_score / $goal_count : 0.0;
        }
        unset($assignment);

        $filter     = $this->request->getGet('filter') ?? 'all';
        $startInput = $this->request->getGet('start_date');
        $endInput   = $this->request->getGet('end_date');

        if ($filter === 'custom' && $startInput && $endInput) {
            $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
            $endDate   = date('Y-m-d 23:59:59', strtotime($endInput));
            $periodTitle     = date('M j', strtotime($startInput)) . ' - ' . date('M j, Y', strtotime($endInput));
        } else {
            switch ($filter) {
                case 'past_30':  $startDate = date('Y-m-d 00:00:00', strtotime('-30 days')); $periodTitle = 'Past 30 Days'; break;
                case 'past_60':  $startDate = date('Y-m-d 00:00:00', strtotime('-60 days')); $periodTitle = 'Past 60 Days'; break;
                case 'past_90':  $startDate = date('Y-m-d 00:00:00', strtotime('-90 days')); $periodTitle = 'Past 90 Days'; break;
                case 'this_month': $startDate = date('Y-m-01 00:00:00'); $periodTitle = date('F Y'); break;
                case 'all':
                default:         $startDate = null; $periodTitle = 'All Time'; break;
            }
            $endDate = date('Y-m-d 23:59:59');
        }

        if ($startDate) {
            $filtered = array_filter($assignments, function($a) use ($startDate, $endDate) {
                $date = strtotime($a->created_at);
                return $date >= strtotime($startDate) && $date <= strtotime($endDate);
            });
        } else {
            $filtered = $assignments;
        }

        // Calculate cards
        $total_assigned = count($filtered);
        $completed = 0;
        $in_review = 0;
        foreach ($filtered as $a) {
            if ($a->status === 'completed') $completed++;
            if ($a->status === 'in_review') $in_review++;
        }
        // Chart data
        $chartData = $this->buildChartData($filtered);
        // Calendar events
        $calendarEvents = [];
        foreach ($filtered as $a) {
            if ($a->evaluated_at) {
                $calendarEvents[] = [
                    'title' => $a->department_name . ' Evaluated',
                    'start' => date('Y-m-d', strtotime($a->evaluated_at)),
                    'backgroundColor' => '#28a745',
                    'borderColor' => '#28a745'
                ];
            }
            if ($a->reviewed_at) {
                $calendarEvents[] = [
                    'title' => $a->department_name . ' Reviewed',
                    'start' => date('Y-m-d', strtotime($a->reviewed_at)),
                    'backgroundColor' => '#0d6efd',
                    'borderColor' => '#0d6efd'
                ];
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'total_assigned' => $total_assigned,
            'completed' => $completed,
            'in_review' => $in_review,
            'chartData' => $chartData,
            'assignments' => array_values($filtered), // Array for JS loop
            'calendarEvents' => $calendarEvents,
            'periodTitle' => $periodTitle
        ]);
    }

    /**
     * helper function for overView
     * grapg display 
     */
    private function buildChartData($assignments)
    {
        $ratingMap = [
            'very_high' => 5,
            'high' => 4,
            'encamping_intermediate' => 3,
            'satisfactory' => 2.5, // if exists
            'low' => 2,
            // Add any other ratings from your enum here with appropriate numeric order
        ];
        // Donut: Status distribution
        $statusCounts = [];
        foreach ($assignments as $a) {
            $statusCounts[$a->status] = ($statusCounts[$a->status] ?? 0) + 1;
        }
        $donut = [['Status', 'Count']];
        $map = ['completed' => 'Completed', 'in_review' => 'In Review', 'assigned' => 'Assigned', 'draft' => 'Draft', 'rejected' => 'Rejected', 'active' => 'Active'];
        foreach ($statusCounts as $s => $c) {
            $label = $map[$s] ?? ucfirst(str_replace('_', ' ', $s));
            $donut[] = [$label, $c];
        }
        if (count($donut) === 1) $donut[] = ['No Data', 1];
        // Bar: Scores per department (sorted by highest)
        $assign_copy = $assignments;
        usort($assign_copy, function($a, $b) {
            return $b->total_score <=> $a->total_score;
        });
        $score = [['Department', 'Score']];
        foreach ($assign_copy as $a) {
            $score[] = [$a->department_name ?? 'Unknown', (float)($a->total_score ?? 0)];
        }
        // Bar: Goals per department
        usort($assign_copy, function($a, $b) {
            return $b->goal_count <=> $a->goal_count;
        });
        $goals = [['Department', 'Goals']];
        foreach ($assign_copy as $a) {
            $goals[] = [$a->department_name ?? 'Unknown', (int)($a->goal_count ?? 0)];
        }
        // Top departments by performance rating - numeric for bar length/order, text annotation only
        usort($assign_copy, function($a, $b) use ($ratingMap) {
            $scoreA = $ratingMap[$a->performance_rating ?? ''] ?? 0;
            $scoreB = $ratingMap[$b->performance_rating ?? ''] ?? 0;
            return $scoreB <=> $scoreA; // Descending (highest first)
        });
        $avg = [
            ['Department', 'Rating Level', ['type' => 'string', 'role' => 'annotation']],
        ];
        foreach ($assign_copy as $a) {
            $rating = $a->performance_rating ?? 'N/A';
            $level = $ratingMap[$rating] ?? 0;
            $ratingText = $rating === 'N/A' ? 'N/A' : ucwords(str_replace('_', ' ', $rating));
            $avg[] = [$a->department_name ?? 'Unknown', $level, $ratingText];
        }
        return ['donut' => $donut, 'score' => $score, 'goals' => $goals, 'avg' => $avg];
    }

    /**
     * closePerfomance changes the performance 
     * status to completed 
     */
    public function closePerfomance($hashId)
    {
        if (!$hashId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance ID is required'
            ]);
        }
        $performance = $this->performancesModel->where("hash_id", $hashId)->first();
       
        if (!$performance) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Performance not found'
            ]);
        }
        $data = [
            'status' => 'completed',
        ];
        $updated = $this->performancesModel
            ->where('hash_id', $hashId)
            ->set($data)
            ->update();
        if ($updated) {
            return $this->response->setJSON([
                'success' => true,
                'message' => lang('Performances.successfullyClosed', [$performance->title])
            ]);
        }
        return $this->response->setJSON([
            'success' => false,
            'message' => lang('Performances.closeFailed')
        ]);
    }

    /**
     * Creates new or saves an edited a performance.
     *
     * @return RedirectResponse|void
     *
     * @throws ReflectionException
     */
    public function save()
    {
        $employeeModel = new EmployeesModel();
        $documentsModel = new DocumentsModel();
        $performanceId = $this->request->getPost("id");
        $currentUrl = $this->adminLink . ($performanceId ?: "new");

        if (!auth()->user()->can("performances.edit")) {
            return redirect()
                ->to($currentUrl)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $userId = auth()->user()->id;
        $employee = $employeeModel->where("user_id", $userId)->first();

        if (empty($employee)) {
            return redirect()
                ->to($currentUrl)
                ->with(
                    "error",
                    "No employee record found. Cannot create or update performance.",
                );
        }

        $employeeId = $employee->id;

        $performancesModel = model($this->modelPrefix . "performancesModel");

        $performance =
            $performanceId !== null
                ? $performancesModel->find($performanceId)
                : new performance();

        /**
         * if there is a performance id (so we run an update operation)
         * but such performance is not in db:
         */
        /** @phpstan-ignore-next-line */
        if ($performance === null) {
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("performances.performance"),
                    ]),
                );
        }

        // For edits: Preserve original employee_id before fill() overwrites it
        $originalEmployeeId = null;
        $isEdit = $performanceId !== null;
        if ($isEdit) {
            $originalEmployeeId = $performance->employee_id;
        }

        /** set the post values to the object */
        $performance->fill($this->request->getPost());

        if (empty($performance->hash_id)) {
            $performance->employee_id = $employeeId;
            $performance->status = "draft";
            $performance->hash_id = $this->generateUniqueHashId();
        } else {
            // For edits: Restore original employee_id if not explicitly provided in POST
            if ($isEdit && empty($this->request->getPost("employee_id"))) {
                $performance->employee_id = $originalEmployeeId;
            }
        }

        $validation = Services::validation();

        /** add validation rules of meta to the model */
        $validation->setRules(
            array_merge(
                $performancesModel->validationRules,
                $performance->validationRules("meta"),
            ),
        );

        // $performancesModel->checkRules();

        /** attempt validate */
        if (!$validation->run($performance->toArray())) {
            // dd($validation->getErrors());
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with("errors", $validation->getErrors());
        }

        /** do the saving */
        if (
            $performance->hasChanged("employee_id") ||
            $performance->hasChanged("category") ||
            $performance->hasChanged("subject") ||
            $performance->hasChanged("description") ||
            $performance->hasChanged("status")
        ) {
            $performancesModel->save($performance);
        }

        if (!isset($performance->id) || !is_numeric($performance->id)) {
            $performance->id = $performancesModel->getInsertID();
        }

        $uploadedFile = $this->request->getFile("document");
        if (
            $uploadedFile &&
            $uploadedFile->isValid() &&
            !$uploadedFile->hasMoved()
        ) {
            $uploadPath = ROOTPATH . "public\uploads\documents\performance";
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $uploadedFile->getRandomName();
            $uploadedFile->move($uploadPath, $newName);
            $filePath = "uploads//documents//performance//$newName";

            // Use the correct employee_id (fallback to original if corrupted)
            $docEmployeeId =
                $performance->employee_id ??
                ($originalEmployeeId ?? $employeeId);

            // Prepare document data
            $docData = [
                "hash_id" => $this->generateUniqueHashId(),
                "document_number" =>
                    "GRV-" .
                    date("Y") .
                    "-" .
                    str_pad($performance->id, 4, "0", STR_PAD_LEFT),
                "document_type" => "performance",
                "employee_id" => $docEmployeeId,
                "path" => $filePath,
                "document_id" => $performance->id,
                "uploaded_at" => date("Y-m-d H:i:s"),
                "generated_date" => date("Y-m-d"),
                "created_at" => date("Y-m-d H:i:s"),
                "updated_at" => date("Y-m-d H:i:s"),
            ];

            $docId = $documentsModel->insert($docData);

            if ($docId) {
                $performance->attachment_id = $docId;
                $performancesModel->save($performance);
            }
        }

        // Redirect logic (add this if missing in your original)
        if ($isEdit) {
            return redirect()
                ->to($this->adminLink . "edit/" . $performance->hash_id)
                ->with(
                    "message",
                    lang("Bonfire.successfullyUpdated", [
                        lang("performances.performance"),
                    ]),
                );
        } else {
            return redirect()
                ->to($this->adminLink)
                ->with(
                    "message",
                    lang("Bonfire.successfullyCreated", [
                        lang("performances.performance"),
                    ]),
                );
        }
    }

    /**
     * Delete the specified user.
     *
     * @return RedirectResponse
     */
    public function delete(int $performanceId)
    {
        if (!auth()->user()->can("performances.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $performancesModel = model($this->modelPrefix . "PerformancesModel");
        /** @var User|null $user */
        $performance = $performancesModel->find($performanceId);

        if ($performance === null) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourceNotFound", [
                        lang("Performances.performance"),
                    ]),
                );
        }

        if (!$performancesModel->delete($performance->id)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourceDeleted", [
                    lang("Performances.performance"),
                ]),
            );
    }

    /**
     * Deletes multiple performances from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can("performances.delete")) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $ids = $this->request->getPost("selects");

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    "error",
                    lang("Bonfire.resourcesNotSelected", [
                        lang("Performances.performances"),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $performancesModel = model($this->modelPrefix . "PerformancesModel");

        if (!$performancesModel->delete($ids)) {
            return redirect()
                ->back()
                ->with("error", lang("Bonfire.unknownError"));
        }

        return redirect()
            ->back()
            ->with(
                "message",
                lang("Bonfire.resourcesDeleted", [
                    lang("Performances.performances"),
                ]),
            );
    }

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $performancesModel = model($this->modelPrefix . "PerformancesModel");
        $validation = Services::validation();
        $validation->setRules(
            $performancesModel->getValidationRules([
                "only" => [$fieldName, "id"],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    private function getHugeRTE()
    {
        $viewMeta = service("viewMeta");
        $viewMeta->addScript([
            "src" => "https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js",
            "referrerpolicy" => "origin",
        ]);
        $script = view("\App\Modules\Hr\Views\performances\_hugerte", [
            "locale" => $this->request->getLocale(),
            "url" => $this->adminLink . "validateField/content",
        ]);
        $viewMeta->addRawScript($script);
    }


    

    private function generateUniqueHashId(): string
    {
        // Generate 9 random bytes (results in 18 hex characters)
        // You can adjust the number of bytes (e.g., 16 for 32 hex chars) if needed
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        // Optional: Check for collisions (very unlikely with 9 bytes, but good practice for critical systems)
        // $performanceModel = new PerformanceModel();
        // while ($performanceModel->where('hash_id', $hashId)->first()) {
        //     $randomBytes = random_bytes(9);
        //     $hashId = bin2hex($randomBytes);
        // }

        return $hashId;
    }


    
}
