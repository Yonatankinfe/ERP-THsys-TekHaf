<?php

namespace App\Modules\Documents\Services;

use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Documents\Models\DocumentTypeModel;
use App\Modules\Documents\Models\DocumentPinModel;

class DocumentsService
{
    /** @var DocumentsModel */
    protected $documents;

    /** @var DocumentTypeModel */
    protected $documentTypes;

    protected $documentPins;

    public function __construct()
    {
        $this->documents    = new DocumentsModel();
        $this->documentTypes = new DocumentTypeModel();
        $this->documentPins  = new DocumentPinModel();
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

        $uploadDir = ROOTPATH . 'public/uploads/documents';
        if (! is_dir($uploadDir)) {
            if (! mkdir($uploadDir, 0777, true) && ! is_dir($uploadDir)) {
                throw new \RuntimeException('Upload directory could not be created: ' . $uploadDir);
            }
        }

        if (! is_writable($uploadDir)) {
            throw new \RuntimeException('Upload directory is not writable: ' . $uploadDir);
        }

        $writeTestFile = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . '.write_test';
        $writeTest = @file_put_contents($writeTestFile, '1');
        if ($writeTest === false) {
            $lastError = error_get_last();
            $reason = is_array($lastError) && isset($lastError['message']) ? $lastError['message'] : 'Unknown filesystem error.';
            throw new \RuntimeException('Upload directory write test failed: ' . $uploadDir . '. Reason: ' . $reason);
        }
        @unlink($writeTestFile);

        $newName = $file->getRandomName();

        $extension = $file->getClientExtension();
        $mimeType  = $file->getMimeType();
        $fileSize  = $file->getSize();

        if ((int) $fileSize <= 0) {
            $maxFile = ini_get('upload_max_filesize');
            $maxPost = ini_get('post_max_size');
            throw new \RuntimeException('Uploaded file size is 0 bytes. Check PHP limits upload_max_filesize=' . $maxFile . ', post_max_size=' . $maxPost . '.');
        }

        $tempPath = method_exists($file, 'getTempName') ? $file->getTempName() : null;
        if (! empty($tempPath) && ! is_file($tempPath)) {
            throw new \RuntimeException('Upload failed: temporary uploaded file was not found.');
        }

        try {
            $file->move($uploadDir, $newName);
        } catch (\Throwable $e) {
            $uploadErrorCode = method_exists($file, 'getError') ? $file->getError() : null;
            $uploadErrorText = method_exists($file, 'getErrorString') ? $file->getErrorString() : null;
            $lastError = error_get_last();
            $lastErrorMsg = is_array($lastError) && isset($lastError['message']) ? $lastError['message'] : null;

            $details = [];
            if ($uploadErrorCode !== null) {
                $details[] = 'upload_error_code=' . $uploadErrorCode;
            }
            if ($uploadErrorText) {
                $details[] = 'upload_error=' . $uploadErrorText;
            }
            if ($lastErrorMsg) {
                $details[] = 'php_last_error=' . $lastErrorMsg;
            }

            $savedPath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newName;
            if (! empty($tempPath) && is_file($tempPath)) {
                $isUploaded = @is_uploaded_file($tempPath);
                $details[] = 'temp=' . $tempPath;
                $details[] = 'is_uploaded_file=' . ($isUploaded ? '1' : '0');

                if ($isUploaded) {
                    $moved = @move_uploaded_file($tempPath, $savedPath);
                    if ($moved && is_file($savedPath)) {
                        // Fallback succeeded - continue as normal
                        goto after_move;
                    }

                    $lastError = error_get_last();
                    $lastErrorMsg = is_array($lastError) && isset($lastError['message']) ? $lastError['message'] : null;
                    if ($lastErrorMsg) {
                        $details[] = 'php_last_error=' . $lastErrorMsg;
                    }
                }
            }

            throw new \RuntimeException(
                'Could not move file "' . ($file->getName() ?? '') . '" to "' . $uploadDir . '". Reason: ' . $e->getMessage()
                . (! empty($details) ? ' (' . implode(', ', $details) . ')' : '')
            );
        }

        after_move:

        $savedPath = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $newName;
        if (! is_file($savedPath)) {
            throw new \RuntimeException('Upload failed: file was not saved to disk.');
        }

        $savedSize = filesize($savedPath);
        if ($savedSize === false || (int) $savedSize <= 0) {
            throw new \RuntimeException('Upload failed: saved file is 0 bytes.');
        }

        $relativePath = 'uploads/documents/' . $newName;

        $docType = $this->documentTypes->find($documentTypeId);

        $uploadedBy = null;
        if (function_exists('auth') && auth()->user()) {
            $uploadedBy = auth()->id();
        }

        $status = (! empty($docType) && ! empty($docType->requires_approval))
            ? 'pending'
            : 'approved';

        $data = [
            'hash_id'         => bin2hex(random_bytes(9)),
            'document_number' => uniqid('DOC-'),
            'document_types'  => $ownerType,
            'type_id'         => $ownerId,
            'document_type'   => $docType->name ?? null,
            'document_type_id'=> $documentTypeId,
            'uploaded_by'     => $uploadedBy,
            'updated_by'      => $uploadedBy,
            'path'            => $relativePath,
            'file_extension'  => $extension,
            'mime_type'       => $mimeType,
            'file_size'       => $fileSize,
            'status'          => $status,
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
        return $this->documents->findActiveById($id);
    }

    public function getDocumentByHash(string $hashId): ?object
    {
        return $this->documents->findActiveByHash($hashId);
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

    public function applyVisibilityFilter(DocumentsModel $model, $currentUser): DocumentsModel
    {
        if ($currentUser && ! $currentUser->can('admin.settings')) {
            $groups = method_exists($currentUser, 'getGroups') ? $currentUser->getGroups() : [];
            return $model->filterByUploaderGroups($groups);
        }

        return $model->where('deleted_at', null);
    }

    public function getDocumentUrl(object $document): ?string
    {
        if (empty($document->path)) {
            return null;
        }
   
        $path = str_replace('\\', '/', (string) $document->path);

        if (strpos($path, 'public/') === 0) {
            $path = substr($path, strlen('public/'));
        }

        return base_url(ltrim($path, '/'));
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
        $path = str_replace('\\', '/', (string) $document->path);

        if (strpos($path, 'public/') === 0) {
            $path = substr($path, strlen('public/'));
        }

        return FCPATH . ltrim($path, '/');
    }

    public function getDocumentsForIndex(array $filters, $currentUser, int $perPage = 25): array
    {
        $q              = trim((string) ($filters['q'] ?? ''));
        $documentTypeId = $filters['document_type_id'] ?? null;
        $fileType       = trim((string) ($filters['file_type'] ?? ''));
        $fromDate       = trim((string) ($filters['from'] ?? ''));
        $toDate         = trim((string) ($filters['to'] ?? ''));
        $onlyMine       = ! empty($filters['only_mine']);
        $onlyPinned     = ! empty($filters['only_pinned']);
        $sort           = trim((string) ($filters['sort'] ?? ''));

        $model = $this->applyVisibilityFilter($this->documents, $currentUser);

        if ($q !== '') {
            $model = $model->groupStart()
                ->like('title', $q)
                ->orLike('description', $q)
                ->orLike('document_number', $q)
                ->groupEnd();
        }

        if (! empty($documentTypeId)) {
            $model = $model->where('document_type_id', (int) $documentTypeId);
        }

        if ($fileType !== '') {
            $model = $model->where('file_extension', $fileType);
        }

        if ($fromDate !== '') {
            $model = $model->where('uploaded_at >=', $fromDate . ' 00:00:00');
        }

        if ($toDate !== '') {
            $model = $model->where('uploaded_at <=', $toDate . ' 23:59:59');
        }

        if ($onlyMine && $currentUser) {
            $userId = $currentUser->id ?? (function_exists('auth') ? auth()->id() : null);
            if (! empty($userId)) {
                $model = $model->where('uploaded_by', $userId);
            }
        }

        if ($onlyPinned && $currentUser) {
            $userId = $currentUser->id ?? (function_exists('auth') ? auth()->id() : null);
            if (! empty($userId)) {
                $model = $model
                    ->join('document_pins dp', 'dp.document_id = documents.id AND dp.user_id = ' . (int) $userId, 'inner')
                    ->select('documents.*');
            }
        }

        // Determine primary sort column and direction for the query
        $orderColumn = 'uploaded_at';
        $orderDir    = 'DESC';

        switch ($sort) {
            case 'oldest':
                $orderDir = 'ASC';
                break;
            case 'size_asc':
                $orderColumn = 'file_size';
                $orderDir    = 'ASC';
                break;
            case 'size_desc':
                $orderColumn = 'file_size';
                $orderDir    = 'DESC';
                break;
            case 'newest':
            default:
                // Default: newest first by upload date
                $orderColumn = 'uploaded_at';
                $orderDir    = 'DESC';
                break;
        }

        $documents = $model
            ->orderBy($orderColumn, $orderDir)
            ->paginate($perPage);

        $documentIds = [];
        foreach ($documents as $doc) {
            if (isset($doc->id)) {
                $documentIds[] = $doc->id;
            }
        }

        $pinnedIds = [];
        if ($currentUser && ! empty($documentIds)) {
            $userId = $currentUser->id ?? (function_exists('auth') ? auth()->id() : null);

            if (! empty($userId)) {
                $pins = $this->documentPins
                    ->select('document_id')
                    ->where('user_id', $userId)
                    ->whereIn('document_id', $documentIds)
                    ->findAll();

                if (! empty($pins)) {
                    foreach ($pins as $pin) {
                        if (isset($pin->document_id)) {
                            $pinnedIds[] = (int) $pin->document_id;
                        }
                    }
                }
            }
        }

        foreach ($documents as $document) {
            $document->url = $this->getDocumentUrl($document);
            $document->is_pinned = in_array((int) $document->id, $pinnedIds, true);
        }

        if (! empty($documents)) {
            usort($documents, static function ($a, $b) use ($sort) {
                $aPinned = ! empty($a->is_pinned);
                $bPinned = ! empty($b->is_pinned);

                // Pinned documents always come first
                if ($aPinned !== $bPinned) {
                    return $aPinned ? -1 : 1;
                }

                switch ($sort) {
                    case 'oldest':
                        $aDate = $a->uploaded_at ?? '';
                        $bDate = $b->uploaded_at ?? '';

                        return strcmp((string) $aDate, (string) $bDate);

                    case 'size_asc':
                        $aSize = (int) ($a->file_size ?? 0);
                        $bSize = (int) ($b->file_size ?? 0);

                        return $aSize <=> $bSize;

                    case 'size_desc':
                        $aSize = (int) ($a->file_size ?? 0);
                        $bSize = (int) ($b->file_size ?? 0);

                        return $bSize <=> $aSize;

                    case 'newest':
                    default:
                        $aDate = $a->uploaded_at ?? '';
                        $bDate = $b->uploaded_at ?? '';

                        return strcmp((string) $bDate, (string) $aDate);
                }
            });
        }

        $pager = $this->documents->pager;

        return [
            'documents' => $documents,
            'pager'     => $pager,
        ];
    }
}
