<?php

namespace App\Modules\Documents\Controllers;

use Bonfire\Core\AdminController;
use App\Modules\Documents\Models\DocumentTypeModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DocumentTypesController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\\Modules\\Documents\\Views\\';
    
    /** @var DocumentTypeModel */
    protected $documentTypes;

    /** @var string */
    protected $adminLink;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->documentTypes = new DocumentTypeModel();
        $this->adminLink     = site_url(ADMIN_AREA . '/settings/documents/');
    }

    /**
     * Show a single document type in a modal.
     */
    public function documentTypeShow(string $hashId)
    {
        $document = $this->documentTypes
            ->where('hash_id', $hashId)
            ->first();
        if (! $document) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_show_document', [
            'document' => $document,
        ]);
    }

    /**
     * Show the add document type modal.
     */
    public function documentTypesAdd()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_add_document_type', [
            'DocumentTypeModel' => $this->documentTypes,
            'adminLink'         => $this->adminLink,
        ]);
    }

    /**
     * Store a new document type.
     */
    public function documentTypeStore(): RedirectResponse
    {
        $data = [
            'hash_id'     => $this->generateUniqueHashId(),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'requires_approval' => $this->request->getPost('requires_approval') ? 1 : 0,
        ];

        if ($this->documentTypes->insert($data)) {
            return redirect()->to($this->adminLink)->with('success', lang('DocumentType.createdSuccessfully'));
        }

        return redirect()->to($this->adminLink)->with('error', lang('DocumentType.createFailed'));
    }

    /**
     * Show the edit document type modal.
     */
    public function documentTypesEdit(string $hashId)
    {
        $documentType = $this->documentTypes
            ->where('hash_id', $hashId)
            ->first();
        if (! $documentType) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_edit_document_type', [
            'DocumentType' => $documentType,
            'adminLink'    => $this->adminLink,
        ]);
    }

    /**
     * Update an existing document type.
     */
    public function documentTypeUpdate(string $hashId): RedirectResponse
    {
        $document = $this->documentTypes
            ->where('hash_id', $hashId)
            ->first();
        if (! $document) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        $data = [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'requires_approval' => $this->request->getPost('requires_approval') ? 1 : 0,
        ];

        if ($this->documentTypes->update($document->id, $data)) {
            return redirect()->to($this->adminLink)->with('success', lang('DocumentType.updatedSuccessfully'));
        }

        return redirect()->to($this->adminLink)->with('error', lang('DocumentType.updateFailed'));
    }

    /**
     * HTMX endpoint: confirmation modal for deleting a document type.
     */
    public function documentTypesDelete(string $hashId)
    {
        $documentType = $this->documentTypes
            ->where('hash_id', $hashId)
            ->first();
        if (! $documentType) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        helper('form');

        return $this->render($this->viewPrefix . '_remove_document_type', [
            'documentType' => $documentType,
            'adminLink'    => $this->adminLink,
        ]);
    }

    /**
     * Actually delete (hard delete) a document type.
     */
    public function documentTypeRemove(string $hashId): RedirectResponse
    {
        $documentType = $this->documentTypes
            ->where('hash_id', $hashId)
            ->first();
        if (! $documentType) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('DocumentType.documentType')]));
        }

        // Hard delete: physically remove the row from the table (no soft delete)
        $db      = db_connect();
        $deleted = $db->table('document_type')->delete(['id' => $documentType->id]);

        if ($deleted) {
            return redirect()->to($this->adminLink)->with('success', lang('DocumentType.deletedSuccessfully'));
        }

        return redirect()->to($this->adminLink)->with('error', lang('DocumentType.deleteFailed'));
    }

    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        return bin2hex($randomBytes);
    }
}
