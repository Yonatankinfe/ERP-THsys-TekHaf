<?php

namespace App\Modules\Documents\Controllers;

use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Modules\Documents\Services\DocumentsService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DocumentsController extends AdminController
{
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\\Modules\\Documents\\Views\\';

    protected $documentsModel;
    protected $documentTypeModel;
    protected $documentsService;
    protected $adminLink;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->documentsModel = new DocumentsModel();
        $this->documentTypeModel = new DocumentTypeModel();
        $this->documentsService = new DocumentsService();
        $this->adminLink = site_url(ADMIN_AREA . '/documents');
    }

    public function editModal(string $hashId)
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Document not found.');
        }

        $documentTypes = $this->documentTypeModel
            ->orderBy('name', 'ASC')
            ->findAll();

        helper('form');

        return $this->render($this->viewPrefix . '_edit_document_modal', [
            'document'      => $document,
            'documentTypes' => $documentTypes,
            'adminLink'     => $this->adminLink,
        ]);
    }

    public function index()
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $q = trim((string) $this->request->getGet('q'));
        $ownerType = trim((string) $this->request->getGet('owner'));
        $documentTypeId = $this->request->getGet('document_type_id');
        $fromDate = trim((string) $this->request->getGet('from'));
        $toDate = trim((string) $this->request->getGet('to'));

        $model = $this->documentsModel->where('deleted_at', null);

        if ($q !== '') {
            $model = $model->groupStart()
                ->like('title', $q)
                ->orLike('description', $q)
                ->orLike('document_number', $q)
                ->groupEnd();
        }

        if ($ownerType !== '') {
            $model = $model->where('document_types', $ownerType);
        }

        if (! empty($documentTypeId)) {
            $model = $model->where('document_type_id', (int) $documentTypeId);
        }

        if ($fromDate !== '') {
            $model = $model->where('uploaded_at >=', $fromDate . ' 00:00:00');
        }

        if ($toDate !== '') {
            $model = $model->where('uploaded_at <=', $toDate . ' 23:59:59');
        }

        $documents = $model
            ->orderBy('uploaded_at', 'DESC')
            ->paginate(25);

        foreach ($documents as $document) {
            $document->url = $this->documentsService->getDocumentUrl($document);
        }

        $pager = $this->documentsModel->pager;

        $ownerTypes = (new DocumentsModel())
            ->select('document_types')
            ->where('deleted_at', null)
            ->where('document_types IS NOT NULL', null, false)
            ->groupBy('document_types')
            ->orderBy('document_types', 'ASC')
            ->findAll();

        $documentTypes = $this->documentTypeModel
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->render($this->viewPrefix . 'list', [
            'documents' => $documents,
            'pager' => $pager,
            'ownerTypes' => $ownerTypes,
            'documentTypes' => $documentTypes,
            'search' => $q,
            'selectedOwner' => $ownerType,
            'selectedTypeId' => $documentTypeId,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function edit(string $hashId)
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Document not found.');
        }

        $documentTypes = $this->documentTypeModel
            ->orderBy('name', 'ASC')
            ->findAll();

        helper('form');

        return $this->render($this->viewPrefix . 'documents_edit', [
            'document' => $document,
            'documentTypes' => $documentTypes,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function update(string $hashId)
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Document not found.');
        }

        $rules = [
            'title' => 'permit_empty|string|min_length[2]',
            'description' => 'permit_empty|string',
            'document_type_id' => 'permit_empty|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $documentTypeId = $this->request->getPost('document_type_id');
        $documentTypeName = $document->document_type;

        if (! empty($documentTypeId)) {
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
        ];

        if (! $this->documentsModel->update($document->id, $data)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Document could not be saved.');
        }

        return redirect()->to($this->adminLink)->with('success', 'Document saved successfully.');
    }

    public function deleteModal(string $hashId)
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Document not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_delete_document_modal', [
            'document'  => $document,
            'adminLink' => $this->adminLink,
        ]);
    }

    public function delete(string $hashId)
    {
        if (! auth()->user()->can('admin.settings')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $document = $this->documentsModel
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();

        if (! $document) {
            return redirect()->to($this->adminLink)->with('error', 'Document not found.');
        }

        if (! $this->documentsModel->delete($document->id)) {
            return redirect()->back()->with('error', 'Document could not be deleted.');
        }

        return redirect()->to($this->adminLink)->with('success', 'Document deleted successfully.');
    }
}
