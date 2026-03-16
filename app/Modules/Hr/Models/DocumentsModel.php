<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Employee;
use CodeIgniter\Model;



class DocumentsModel extends Model
{
    protected $table          = 'documents';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object'; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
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
        'path',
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
     * Get attachment documents by their IDs
     */
    public function getAttachmentsByIds(array $attachmentIds){
        return $this->whereIn('id', $attachmentIds)
                    ->findAll();
    }

    /**
     * Get document for a specific employee and document type
     *
     * @param int $emplyeeID
     * @param string $documentType
     * @return object|null
     */
    public function getDocument(int $type_id, string $documentType): ?object 
    {
        return $this->where('document_type', $documentType)
                    ->where('type_id', $type_id)
                    ->where('deleted_at', null)
                    ->first();
    } 

            

    public function getEmployeePersonalGuarantorDocument(int $employeeId): ?object
    {
        return $this->where('document_types', 'employees')
            ->where('type_id', $employeeId)
            ->where('document_type', 'personal_guarantor')
            ->where('deleted_at', null)
            ->first();
    }

    /**
     * Get the most recent document whose document_number starts with the given prefix.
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
     * get documents by their IDs
     * @param array $attachmentIds
     * @return array
     */
    public function getDocumentsByIdsForTraning($attachmentIds){
        return $this->whereIn('id', $attachmentIds)
                    ->findAll();
    }

    /**
     * Get multiple documents by their IDs
     * 
     * @param array $documentIds Array of document IDs
     * @param array $selectFields Fields to select (default: all)
     * @return array
     */
    public function getDocumentsByIds($documentIds)
    {
        return $this->whereIn('id', $documentIds)
                    ->findAll();
    }

    /**
     * Event-triggered method to delete employee meta info if the employee is being purged
     * from the system
     */
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $document = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $document) {
            return $data;
        }

        if (! empty($document->allMeta())) {
            $document->deleteResourceMeta();
        }

        return $data;
    }
}
