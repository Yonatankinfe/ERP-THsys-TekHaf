<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Models\DocumentTypeModel;

class DocumentsService
{
    /** @var DocumentsModel */
    protected $documents;

    /** @var DocumentTypeModel */
    protected $documentTypes;

    public function __construct()
    {
        $this->documents    = new DocumentsModel();
        $this->documentTypes = new DocumentTypeModel();
    }

    /**
     * Generic helper to store a document for any owner (polymorphic).
     *
     * @param string $ownerType  Table or logical owner name, e.g. 'company_informations'.
     * @param int    $ownerId    ID of the owning record (e.g. company id).
     * @param int    $documentTypeId ID from document_type table.
     * @param mixed  $file       Uploaded file instance from $this->request->getFile().
     * @param array  $extra      Optional extra fields like ['title' => ..., 'description' => ...].
     *
     * @return int  Inserted document ID
     */
    public function upload(string $ownerType, int $ownerId, int $documentTypeId, $file, array $extra = []): int
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            throw new \RuntimeException('Invalid document file.');
        }

        $uploadDir = FCPATH . 'uploads/documents';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        $relativePath = 'uploads/documents/' . $newName;

        $docType = $this->documentTypes->find($documentTypeId);

        $data = [
            'hash_id'         => bin2hex(random_bytes(9)),
            'document_number' => uniqid('DOC-'),
            'document_types'  => $ownerType,
            'type_id'         => $ownerId,
            'document_type'   => $docType->name ?? null,
            'document_type_id'=> $documentTypeId,
            'employee_id'     => function_exists('auth') && auth()->user() ? (auth()->id() ?? 0) : 0,
            'path'            => $relativePath,
            'uploaded_at'     => date('Y-m-d H:i:s'),
            'generated_date'  => date('Y-m-d'),
        ];

        if (isset($extra['title'])) {
            $data['title'] = $extra['title'];
        }

        if (isset($extra['description'])) {
            $data['description'] = $extra['description'];
        }

        return $this->documents->insert($data);
    }

    public function getAllDocumentTypes(): array
    {
        return $this->documentTypes->findAll();
    }

    public function getDocumentTypeById(int $id): ?object
    {
        return $this->documentTypes->find($id);
    }

    public function getDocumentById(int $id): ?object
    {
        return $this->documents
            ->where('id', $id)
            ->where('deleted_at', null)
            ->first();
    }

    public function getDocumentByHash(string $hashId): ?object
    {
        return $this->documents
            ->where('hash_id', $hashId)
            ->where('deleted_at', null)
            ->first();
    }

    public function getDocumentsByOwner(string $ownerType, int $ownerId): array
    {
        return $this->documents
            ->where('document_types', $ownerType)
            ->where('type_id', $ownerId)
            ->where('deleted_at', null)
            ->findAll();
    }

    public function getDocumentsByOwnerAndType(string $ownerType, int $ownerId, ?int $documentTypeId = null): array
    {
        $builder = $this->documents
            ->where('document_types', $ownerType)
            ->where('type_id', $ownerId)
            ->where('deleted_at', null);

        if ($documentTypeId !== null) {
            $builder->where('document_type_id', $documentTypeId);
        }

        return $builder->findAll();
    }

    public function getDocumentsByEmployee(int $employeeId): array
    {
        return $this->documents->getByEmployeeID($employeeId);
    }

    /**
     * Generic helper: given a table/owner name, an ID, and optional document type ID,
     * return all matching documents (not deleted).
     *
     * This is a convenience wrapper around getDocumentsByOwnerAndType() so callers
     * can simply pass the table name (as stored in `document_types`) and the record ID.
     */
    public function getDocumentsFor(string $table, int $id, ?int $documentTypeId = null): array
    {
        return $this->getDocumentsByOwnerAndType($table, $id, $documentTypeId);
    }

    public function getDocumentUrl(object $document): ?string
    {
        if (empty($document->path)) {
            return null;
        }

        return base_url($document->path);
    }

    public function getDocumentUrlById(int $id): ?string
    {
        $document = $this->getDocumentById($id);

        if (! $document) {
            return null;
        }

        return $this->getDocumentUrl($document);
    }

    public function getDocumentFilesystemPath(object $document): ?string
    {
        if (empty($document->path)) {
            return null;
        }

        return FCPATH . ltrim($document->path, '/');
    }
}
