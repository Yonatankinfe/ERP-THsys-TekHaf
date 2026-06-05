<?php

namespace App\Modules\Documents\Models;

use App\Modules\Hr\Entities\Employee;
use CodeIgniter\Model;

class DocumentsModel extends Model
{
    protected $table          = 'documents';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    public $employeeCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'hash_id',
        'title',
        'description',
        'document_number',
        'document_type',      
        'document_types',     
        'document_type_id',   
        'uploaded_by',
        'updated_by',
        'path',
        'file_extension',
        'mime_type',
        'file_size',
        'status',
        'document_id',
        'type_id',            
        'uploaded_at', 
        'generated_date',
        'deleted_at',
        'created_at',
        'updated_at'
    ];


    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->employeeCategories = [
            'News'    => lang('Employees.labelNewsSingle'),
            'Article' => lang('Employees.labelArticle'),
            'Employee'    => lang('Employees.labelEmployee')];

        $this->categoriesKeys = implode(',', array_keys($this->employeeCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

        ];
    }

     /**
     * Get documents for a specific leave
     *
     * @param int $leaveId Leave ID
     * @return array Array of documents
     */
    public function getDocumentsForLeave(int $leaveId): array
    {
        return $this->where('document_types', 'leaves')
                    ->where('type_id', $leaveId)
                    ->where('deleted_at', null)
                    ->findAll();
    }

    /**
     * Soft delete a document
     *
     * @param int $documentId Document ID
     * @return bool Update result
     */
    public function softDeleteDocument(int $documentId): bool
    {
        return $this->update($documentId, [
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Upload a document file
     *
     * @param object $file Uploaded file object
     * @param string $documentType Document type folder
     * @return array Result with success status, path, and error message
     */
    public function uploadDocument($file, $documentType): array
    {
        $newName = $file->getRandomName();
        $uploadPath = ROOTPATH . 'public/uploads/documents/' . $documentType;

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        if (!$file->move($uploadPath, $newName)) {
            return [
                'success' => false,
                'error' => $file->getErrorString(),
                'path' => null
            ];
        }

        return [
            'success' => true,
            'path' => 'uploads/documents/' . $documentType . '/' . $newName,
            'error' => null
        ];
    }
    
    /**
     * Get a specific document for an employee by document type
     *
     * @param int $emplyeeID
     * @param string $documentType
     * @return object|null
     */
 
    public function getDocument(int $emplyeeID, string $documentType): ?object

    {
        return $this->where('document_type', $documentType)
                    ->where('documents.deleted_at', null)
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    /** 
     * Get a document by its hash ID
     * 
     * @param string $hashId
     * @return object|null
     */
    public function getDocumentByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)
                    ->where('deleted_at', null)
                    ->first();
    }

    /**
     * Get all company documents
     * @param int $companyId
     * @return array
     */
    public function getCompanyDocuments($companyId)
    {
        return $this->where('document_types', 'company_informations')
                    ->where('type_id', $companyId)
                    ->orderBy('uploaded_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get the most recent document whose document_number starts with the given prefix.
     *
     * sequential prefixes like PC/AI/, MC/AI/, PG/AI/, EL/AI/.
     *
     * @param string $prefix
     * @return object|array|null
     */
    public function getLatestDocumentByType(string $prefix)
    {
        return $this->like('document_number', $prefix, 'after')
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->first();
    }
    

    /**
     * Find a non-deleted document by its primary ID.
     */
    public function findActiveById(int $id): ?object
    {
        return $this->where('documents.id', $id)
                    ->where('documents.deleted_at', null)
                    ->first();
    }

    /**
     * Find a non-deleted document by its hash ID.
     */
    public function findActiveByHash(string $hashId): ?object
    {
        return $this->where('documents.hash_id', $hashId)
                    ->where('documents.deleted_at', null)
                    ->first();
    }

    /**
     * Limit query to documents uploaded by users in the given auth groups.
     *
     * @param array $groups Array of group names.
     * @return $this
     */
    public function filterByUploaderGroups(array $groups)
    {
        if (empty($groups)) {
            return $this->where('1 = 0');
        }

        return $this
            ->select('documents.*')
            ->join('users u', 'u.id = documents.uploaded_by', 'left')
            ->join('auth_groups_users agu', 'agu.user_id = u.id', 'left')
            ->whereIn('agu.group', $groups)
            ->where('documents.deleted_at', null)
            ->groupBy('documents.id');
    }

    /**
     * Event-triggered method to delete employee meta info if the employee is being purged
     * from the system 
     * 
     */
    public function deleteMeta(array $data): array
    {
        if (! $data['purge']) {
            return $data;
        }

        $employee = $this->withDeleted()->find($data['id'][0]); 
        if (! $employee) {
            return $data;
        }

        if (! empty($employee->allMeta())) {
            $employee->deleteResourceMeta();
        }

        return $data;
    }
}
