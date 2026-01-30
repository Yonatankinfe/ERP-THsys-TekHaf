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
        'employee_id',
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

    public function getByEmployeeID($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('deleted_at', null)
                    ->findAll();
    }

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
     * Get a specific document for an employee by document type
     *
     * @param int $emplyeeID
     * @param string $documentType
     * @return object|null
     */
  public function getDocument(int $emplyeeID, string $documentType): ?object 
    {
        return $this->where('employee_id', $emplyeeID)
                    ->where('document_type', $documentType)
                    ->where('deleted_at', null)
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
     * Get the most recent document of a specific type
     *
     * @param string $documentType
     * @return object|array|null
     */
    public function getLatestDocumentByType(string $documentType)
    {
        return $this->where('document_type', $documentType)
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->first(); 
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
