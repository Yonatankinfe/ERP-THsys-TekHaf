<?php

namespace App\Modules\Documents\Controllers;

use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Modules\Documents\Models\DocumentPinModel;
use App\Modules\Documents\Services\DocumentsService;
use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Core\AdminController;
use Bonfire\Users\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DocumentsController extends AdminController
{
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Documents\Views\\';

    protected $documentsModel;
    protected $documentTypeModel;
    protected $documentsService;
    protected $documentPinModel;
    protected $adminLink;
    protected $userModel;
    protected $employeesModel;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->documentsModel = new DocumentsModel();
        $this->documentTypeModel = new DocumentTypeModel();
        $this->documentsService = new DocumentsService();
        $this->documentPinModel = new DocumentPinModel();
        $this->userModel = new UserModel();
        $this->employeesModel = new EmployeesModel();
        $this->adminLink = site_url(ADMIN_AREA . '/documents/');

    }


    public function index()
    {
        if (!auth()->user()->can('documents.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUser = auth()->user();

        $q = trim((string) $this->request->getGet('q'));
        $documentTypeId = $this->request->getGet('document_type_id');
        $fileType = trim((string) $this->request->getGet('file_type'));
        $fromDate = trim((string) $this->request->getGet('from'));
        $toDate = trim((string) $this->request->getGet('to'));
        $onlyMine = $this->request->getGet('mine') === '1';
        $onlyPinned = $this->request->getGet('only_pinned') === '1';
        $sort = trim((string) $this->request->getGet('sort'));

        if ($sort === '') {
            $sort = 'newest';
        }

        $filters = [
            'q' => $q,
            'document_type_id' => $documentTypeId,
            'file_type' => $fileType,
            'from' => $fromDate,
            'to' => $toDate,
            'only_mine' => $onlyMine,
            'only_pinned' => $onlyPinned,
            'sort' => $sort,
        ];

        $result = $this->documentsService->getDocumentsForIndex(
            $filters,
            $currentUser,
            24,
        );

        $documents = $result['documents'];
        $pager = $result['pager'];

        $documentTypes = $this->documentTypeModel
            ->orderBy('name', 'ASC')
            ->findAll();

        helper('form');

        $view = $this->viewPrefix . 'list';
        $data = [
            'documents' => $documents,
            'pager' => $pager,
            'documentTypes' => $documentTypes,
            'search' => $q,
            'selectedTypeId' => $documentTypeId,
            'selectedFileType' => $fileType,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'onlyMine' => $onlyMine,
            'onlyPinned' => $onlyPinned,
            'sort' => $sort,
            'adminLink' => $this->adminLink,
        ];

        if ($this->request->getHeaderLine('HX-Request') === 'true') {
            return view($this->viewPrefix . '_list_results', [
                'documents' => $documents,
                'pager' => $pager,
            ]);
        }

        return $this->render($view, $data);
    }

    

    public function editModal(string $hashId)
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsService->getDocumentByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        $documentTypes = $this->documentsService->getAllDocumentTypes();

        helper('form');

        $view = $this->viewPrefix . '_edit_document_modal';
        $data = [
            'document' => $document,
            'documentTypes' => $documentTypes,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function addModal()
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $documentTypes = $this->documentsService->getAllDocumentTypes();

        helper('form');

        $view = $this->viewPrefix . '_add_document_modal';
        $data = [
            'documentTypes' => $documentTypes,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function reports()
    {
        if (!auth()->user()->can('documents.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUser = auth()->user();

        $defaultEndDate = date('Y-m-d');
        $defaultStartDate = date('Y-m-d', strtotime('-3 months'));

        $startDate = $this->request->getPost('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getPost('end_date') ?? $defaultEndDate;

        if (strtotime($endDate) < strtotime($startDate)) {
            $endDate = $startDate;
        }

        $rangeLabel =
            $this->request->getPost('start_date') &&
            $this->request->getPost('end_date')
                ? 'Custom range'
                : 'Past 3 Months';

        $documentTypeId = $this->request->getPost('document_type_id');
        $onlyMine = $this->request->getPost('only_mine') === '1';
        $onlyPinned = $this->request->getPost('only_pinned') === '1';

        $filters = [
            'q' => '',
            'document_type_id' => $documentTypeId,
            'file_type' => '',
            'from' => $startDate,
            'to' => $endDate,
            'only_mine' => $onlyMine,
            'only_pinned' => $onlyPinned,
        ];

        $result = $this->documentsService->getDocumentsForIndex(
            $filters,
            $currentUser,
            500,
        );
        $documents = $result['documents'];

        $totalInRange = is_array($documents) ? count($documents) : 0;

        $pinnedCount = 0;
        $byType = [];
        $byDate = [];
        $byFileType = [];
        $byUploader = [];
        $byDepartment = [];
        $departmentByUserId = [];
        $employeesByDepartmentUsers = [];
        $documentIds = [];

        if (!empty($documents)) {
            foreach ($documents as $document) {
                if (!empty($document->is_pinned)) {
                    $pinnedCount++;
                }

                if (isset($document->id)) {
                    $documentIds[] = (int) $document->id;
                }

                $type = $document->document_type ?? '';
                if (
                    $type === '' &&
                    isset($document->document_type_id) &&
                    $document->document_type_id
                ) {
                    $type = 'Type #' . (string) $document->document_type_id;
                }
                if ($type === '') {
                    $type = 'Unspecified';
                }
                if (!array_key_exists($type, $byType)) {
                    $byType[$type] = 0;
                }
                $byType[$type]++;

                $uploadedAt = (string) ($document->uploaded_at ?? '');
                if ($uploadedAt !== '') {
                    $dateKey = substr($uploadedAt, 0, 10);
                    if (!array_key_exists($dateKey, $byDate)) {
                        $byDate[$dateKey] = 0;
                    }
                    $byDate[$dateKey]++;
                }

                $fileSizeBytes = (int) ($document->file_size ?? 0);
                if (!array_key_exists($type, $byFileType)) {
                    $byFileType[$type] = 0;
                }
                $byFileType[$type] += $fileSizeBytes;

                $uploadedBy = $document->uploaded_by ?? null;

                if ($uploadedBy !== null && $uploadedBy !== '') {
                    $userIdForDept = (int) $uploadedBy;

                    if (
                        !array_key_exists($userIdForDept, $departmentByUserId)
                    ) {
                        $employee = $this->employeesModel->getEmployeeByUserId(
                            $userIdForDept,
                        );

                        if ($employee && !empty($employee->department_name)) {
                            $departmentByUserId[$userIdForDept] =
                                (string) $employee->department_name;
                        } else {
                            $departmentByUserId[$userIdForDept] = 'Unspecified';
                        }
                    }

                    $departmentLabel =
                        $departmentByUserId[$userIdForDept] ?? 'Unspecified';

                    if (!array_key_exists($departmentLabel, $byDepartment)) {
                        $byDepartment[$departmentLabel] = 0;
                    }
                    $byDepartment[$departmentLabel]++;

                    if (
                        !array_key_exists(
                            $departmentLabel,
                            $employeesByDepartmentUsers,
                        )
                    ) {
                        $employeesByDepartmentUsers[$departmentLabel] = [];
                    }
                    $employeesByDepartmentUsers[$departmentLabel][
                        $userIdForDept
                    ] = true;
                } else {
                    if (!array_key_exists('Unspecified', $byDepartment)) {
                        $byDepartment['Unspecified'] = 0;
                    }
                    $byDepartment['Unspecified']++;
                }

                $uploaderKey = (int) ($uploadedBy ?? 0);
                if (!array_key_exists($uploaderKey, $byUploader)) {
                    $byUploader[$uploaderKey] = 0;
                }
                $byUploader[$uploaderKey]++;
            }
        }

        if (!empty($byDate)) {
            ksort($byDate);
        }

        if (!empty($byType)) {
            arsort($byType);
        }

        if (!empty($byFileType)) {
            arsort($byFileType);
        }

        if (!empty($byUploader)) {
            arsort($byUploader);
        }

        if (!empty($byDepartment)) {
            arsort($byDepartment);
        }

        $byTypeLimited = array_slice($byType, 0, 10, true);
        $byFileTypeLimited = array_slice($byFileType, 0, 10, true);
        $byUploaderLimited = array_slice($byUploader, 0, 10, true);
        $byDepartmentLimited = array_slice($byDepartment, 0, 10, true);
        $distinctTypesCount = count($byType);

        $documentLineChartData = [['Date', 'Documents']];
        foreach ($byDate as $date => $count) {
            $documentLineChartData[] = [$date, (int) $count];
        }

        $documentsByTypeChartData = [['Type', 'Documents']];
        foreach ($byTypeLimited as $type => $count) {
            $documentsByTypeChartData[] = [$type, (int) $count];
        }

        $storageUnitKey = 'DocumentsReports.storageUnitMb';
        $storageDivisor = 1024 * 1024;
        $maxBytes = 0;

        foreach ($byFileTypeLimited as $bytes) {
            $b = (int) $bytes;
            if ($b > $maxBytes) {
                $maxBytes = $b;
            }
        }

        if ($maxBytes > 0) {
            if ($maxBytes >= 1024 * 1024 * 1024) {
                $storageUnitKey = 'DocumentsReports.storageUnitGb';
                $storageDivisor = 1024 * 1024 * 1024;
            } elseif ($maxBytes < 1024 * 1024) {
                $storageUnitKey = 'DocumentsReports.storageUnitKb';
                $storageDivisor = 1024;
            }
        }

        $storageUnitLabel = lang($storageUnitKey);

        $documentsByFileTypeChartData = [
            ['Document type', 'Storage (' . $storageUnitLabel . ')'],
        ];
        foreach ($byFileTypeLimited as $type => $bytes) {
            $size =
                $storageDivisor > 0
                    ? round(((int) $bytes) / $storageDivisor, 2)
                    : 0;
            $documentsByFileTypeChartData[] = [$type, $size];
        }

        $documentsByFileTypeTable = array_slice($byFileTypeLimited, 0, 3, true);

        $documentsByOwnerType = [];
        $documentsByOwnerTypeChartData = [['Employee', 'Documents']];

        if (!empty($byUploaderLimited)) {
            foreach ($byUploaderLimited as $userId => $count) {
                if ((int) $userId === 0) {
                    $label = 'Unspecified';
                } else {
                    $user = $this->userModel->find((int) $userId);

                    $label = null;
                    if ($user) {
                        $firstName = trim((string) ($user->first_name ?? ''));
                        $lastName = trim((string) ($user->last_name ?? ''));
                        $nameParts = array_filter([$firstName, $lastName]);

                        if (!empty($nameParts)) {
                            $label = implode(' ', $nameParts);
                        } elseif (!empty($user->username)) {
                            $label = (string) $user->username;
                        } elseif (!empty($user->email)) {
                            $label = (string) $user->email;
                        }
                    }

                    if ($label === null || $label === '') {
                        $label = 'User #' . (string) $userId;
                    }
                }

                if (!array_key_exists($label, $documentsByOwnerType)) {
                    $documentsByOwnerType[$label] = 0;
                }
                $documentsByOwnerType[$label] += (int) $count;
            }

            foreach ($documentsByOwnerType as $label => $count) {
                $documentsByOwnerTypeChartData[] = [$label, (int) $count];
            }
        }

        $documentsByOwnerTypeTable = array_slice(
            $documentsByOwnerType,
            0,
            3,
            true,
        );

        $documentsByDepartmentChartData = [['Department', 'Documents']];
        foreach ($byDepartmentLimited as $department => $count) {
            $documentsByDepartmentChartData[] = [$department, (int) $count];
        }

        $employeesByDepartmentCounts = [];
        if (!empty($employeesByDepartmentUsers)) {
            foreach ($employeesByDepartmentUsers as $department => $userSet) {
                $employeesByDepartmentCounts[$department] = count($userSet);
            }
        }

        $employeesByDepartmentLimited = [];
        foreach ($byDepartmentLimited as $department => $docCount) {
            $employeesByDepartmentLimited[$department] =
                $employeesByDepartmentCounts[$department] ?? 0;
        }

        $employeesByDepartmentChartData = [['Department', 'Employees']];
        foreach ($employeesByDepartmentLimited as $department => $count) {
            $employeesByDepartmentChartData[] = [$department, (int) $count];
        }

        $recentDocuments = [];
        if (!empty($documents) && is_array($documents)) {
            $recentDocuments = array_slice($documents, 0, 10);
        }

        $mostPinnedDocuments = [];
        if (!empty($documentIds)) {
            $pinRows = $this->documentPinModel->getTopPinnedForDocuments(
                $documentIds,
                10,
            );

            if (!empty($pinRows)) {
                $documentsById = [];
                foreach ($documents as $doc) {
                    if (isset($doc->id)) {
                        $documentsById[(int) $doc->id] = $doc;
                    }
                }

                foreach ($pinRows as $row) {
                    $docId = (int) ($row->document_id ?? 0);
                    $pinCount = (int) ($row->pin_count ?? 0);

                    if ($docId && isset($documentsById[$docId])) {
                        $doc = clone $documentsById[$docId];
                        $doc->pin_count = $pinCount;
                        $mostPinnedDocuments[] = $doc;
                    }
                }
            }
        }

        if (!empty($recentDocuments)) {
            foreach ($recentDocuments as $doc) {
                $userId = (int) ($doc->uploaded_by ?? 0);

                if ($userId === 0) {
                    $doc->uploader_name = 'Unspecified';
                    continue;
                }

                $user = $this->userModel->find($userId);

                $label = null;
                if ($user) {
                    $firstName = trim((string) ($user->first_name ?? ''));
                    $lastName = trim((string) ($user->last_name ?? ''));
                    $nameParts = array_filter([$firstName, $lastName]);

                    if (!empty($nameParts)) {
                        $label = implode(' ', $nameParts);
                    } elseif (!empty($user->username)) {
                        $label = (string) $user->username;
                    } elseif (!empty($user->email)) {
                        $label = (string) $user->email;
                    }
                }

                if ($label === null || $label === '') {
                    $label = 'User #' . (string) $userId;
                }

                $doc->uploader_name = $label;
            }
        }

        $pinnedDocumentsChartData = [['Document', 'Users']];
        if (!empty($mostPinnedDocuments)) {
            foreach ($mostPinnedDocuments as $doc) {
                $label =
                    (string) ($doc->title ??
                        ($doc->document_number ?? 'Untitled'));

                if ($label === '') {
                    $label = 'Document #' . (string) ($doc->id ?? '');
                }

                $pinnedDocumentsChartData[] = [
                    $label,
                    (int) ($doc->pin_count ?? 0),
                ];
            }
        }

        $documentTypes = $this->documentTypeModel
            ->orderBy('name', 'ASC')
            ->findAll();

        helper('form');

        $view = $this->viewPrefix . 'documents_reports';
        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => date('Y-m-d'),
            'rangeLabel' => $rangeLabel,
            'totalInRange' => $totalInRange,
            'pinnedCount' => $pinnedCount,
            'distinctTypesCount' => $distinctTypesCount,
            'documentLineChartData' => json_encode($documentLineChartData),
            'documentsByTypeChartData' => json_encode(
                $documentsByTypeChartData,
            ),
            'documentsByType' => $byTypeLimited,
            'documentsByFileTypeChartData' => json_encode(
                $documentsByFileTypeChartData,
            ),
            'documentsByOwnerTypeChartData' => json_encode(
                $documentsByOwnerTypeChartData,
            ),
            'documentsByDepartmentChartData' => json_encode(
                $documentsByDepartmentChartData,
            ),
            'employeesByDepartmentChartData' => json_encode(
                $employeesByDepartmentChartData,
            ),
            'pinnedDocumentsChartData' => json_encode(
                $pinnedDocumentsChartData,
            ),
            'documentsByFileType' => $byFileTypeLimited,
            'documentsByFileTypeTable' => $documentsByFileTypeTable,
            'documentsByOwnerType' => $documentsByOwnerType,
            'documentsByDepartment' => $byDepartmentLimited,
            'employeesByDepartment' => $employeesByDepartmentLimited,
            'recentDocuments' => $recentDocuments,
            'mostPinnedDocuments' => $mostPinnedDocuments,
            'documentTypes' => $documentTypes,
            'selectedTypeId' => $documentTypeId,
            'onlyMine' => $onlyMine,
            'onlyPinned' => $onlyPinned,
            'storageUnitLabel' => $storageUnitLabel,
            'storageDivisor' => $storageDivisor,
            'documentsByOwnerTypeTable' => $documentsByOwnerTypeTable,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }


    public function edit(string $hashId)
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsService->getDocumentByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        $documentTypes = $this->documentsService->getAllDocumentTypes();

        helper('form');

        $view = $this->viewPrefix . 'documents_edit';
        $data = [
            'document' => $document,
            'documentTypes' => $documentTypes,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function update(string $hashId)
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel->findActiveByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        $rules = [
            'title' => 'permit_empty|string|min_length[2]',
            'description' => 'permit_empty|string',
            'document_type_id' => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            return redirect()
            ->to($this->adminLink)
                ->with('errors', $this->validator->getErrors());
        }

        $documentTypeId = $this->request->getPost('document_type_id');
        $documentTypeName = $document->document_type;

        if (!empty($documentTypeId)) {
            $docType = $this->documentTypeModel->find((int) $documentTypeId);
            if ($docType) {
                $documentTypeName = $docType->name;
            }
        } else {
            $documentTypeId = null;
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'document_type_id' => $documentTypeId,
            'document_type' => $documentTypeName,
            'updated_by' => auth()->id(),
        ];

        if (!$this->documentsModel->update($document->id, $data)) {
            return redirect()
            ->to($this->adminLink)
                ->with('error', 'Document could not be saved.');
        }

        return redirect()
            ->to($this->adminLink)
            ->with('message', 'Document saved successfully.');
    }

    public function add()
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
            ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $rules = [
            'title' => 'required|string|min_length[2]',
            'document_type_id' => 'required|integer',
            'description' => 'permit_empty|string',
        ];

        if (!$this->validate($rules)) {
            return redirect()
            ->to($this->adminLink)
                ->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document_file');

        if (! $file) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document upload failed: No file was uploaded.');
        }

        if (! $file->isValid()) {
            $error = method_exists($file, 'getErrorString') ? $file->getErrorString() : 'Invalid upload.';

            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document upload failed: ' . $error);
        }

        try {
            $this->documentsService->upload(
                'document_library',
                0,
                (int) $this->request->getPost('document_type_id'),
                $file,
                [
                    'title' => $this->request->getPost('title'),
                    'description' => $this->request->getPost('description'),
                ],
            );
        } catch (\Throwable $e) {
            log_message('error', 'Document upload failed: {message} in {file}:{line}', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
            ->to($this->adminLink)
                ->with('error', 'Document upload failed: ' . $e->getMessage());
        }

        return redirect()
            ->to($this->adminLink)
            ->with('message', 'Document uploaded successfully.');
    }

    public function deleteModal(string $hashId)
    {
        if (!auth()->user()->can('documents.delete')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsService->getDocumentByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        helper('form');

        $view = $this->viewPrefix . '_delete_document_modal';
        $data = [
            'document' => $document,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    public function delete(string $hashId)
    {
        if (!auth()->user()->can('documents.delete')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel->findActiveByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        if (!$this->documentsModel->delete($document->id)) {
            return redirect()
                ->back()
                ->with('error', 'Document could not be deleted.');
        }

        return redirect()
            ->to($this->adminLink)
            ->with('message', 'Document deleted successfully.');
    }

    public function approveModal(string $hashId)
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsService->getDocumentByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        if (!isset($document->status) || $document->status !== 'pending') {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document is not pending approval.');
        }

        helper('form');

        $isHx = $this->request->getHeaderLine('HX-Request') === 'true';
        $returnUrl = $isHx
            ? ($this->request->getHeaderLine('HX-Current-URL') ?:
            $this->adminLink)
            : $this->adminLink;

        $view = $this->viewPrefix . '_approve_document_modal';
        $data = [
            'document' => $document,
            'adminLink' => $this->adminLink,
            'returnUrl' => $returnUrl,
        ];

        return $this->render($view, $data);
    }

    public function approve(string $hashId)
    {
        if (!auth()->user()->can('documents.edit')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $returnUrl =
            (string) $this->request->getPost('return_url') ?: $this->adminLink;

        $document = $this->documentsModel->findActiveByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($returnUrl)
                ->with('error', 'Document not found.');
        }

        if (isset($document->status) && $document->status !== 'pending') {
            return redirect()
                ->to($returnUrl)
                ->with('error', 'Only pending documents can be approved.');
        }

        $data = [
            'status' => 'approved',
            'updated_by' => auth()->id(),
        ];

        if (!$this->documentsModel->update($document->id, $data)) {
            return redirect()
                ->to($returnUrl)
                ->with('error', 'Document could not be approved.');
        }

        return redirect()
            ->to($returnUrl)
            ->with('message', 'Document approved successfully.');
    }

    public function togglePin(string $hashId)
    {
        if (!auth()->user()->can('documents.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUser = auth()->user();
        $userId = auth()->id();

        if (!$currentUser || empty($userId)) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'User not found.');
        }

        $model = $this->documentsService->applyVisibilityFilter(
            $this->documentsModel,
            $currentUser,
        );

        $document = $model->findActiveByHash($hashId);

        if (!$document) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', 'Document not found.');
        }

        $existingPin = $this->documentPinModel->findByUserAndDocument(
            $userId,
            (int) $document->id,
        );

        if ($existingPin) {
            $this->documentPinModel->delete($existingPin->id);
            $message = 'Document unpinned.';
            $document->is_pinned = false;
        } else {
            $this->documentPinModel->insert([
                'user_id' => $userId,
                'document_id' => $document->id,
            ]);
            $message = 'Document pinned.';
            $document->is_pinned = true;
        }

        $isHx = $this->request->getHeaderLine('HX-Request') === 'true';

        if ($isHx) {
            $context = (string) $this->request->getGet('context') ?: 'card';

            return $this->response->setBody(
                view('App\\Modules\\Documents\\Views\\_pin_actions', [
                    'document' => $document,
                    'context' => $context,
                ]),
            );
        }

        return redirect()->back()->with('message', $message);
    }
}
