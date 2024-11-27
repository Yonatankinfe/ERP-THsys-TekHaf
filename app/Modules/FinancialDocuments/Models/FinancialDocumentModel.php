<?php

namespace App\Modules\FinancialDocuments\Models;

use CodeIgniter\Model;
use App\Modules\Regions\Models\RegionsModel;

class FinancialDocumentModel extends Model
{
    protected $table = 'financial_documents';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\FinancialDocuments\Entities\FinancialDocument::class;
    protected $useSoftDeletes = true;

    public $regions = [];
    public $regionsKeys = [];

    protected $allowedFields = [
        'hash_id',
        'user_id',
        'type',
        'issue_date',
        'due_date',
        'reference_number',
        'client_po',
        'po_number',
        'client_id',
        'total_amount',
        'tax_amount',
        'net_amount',
        'status',
        'footer_text',
        'terms',
        'notes',
        'created_at',
        'updated_at',
        
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'invoice_number' => [
                'label' => lang('Invoices.invoiceNumber'),
                'rules' => 'required|min_length[10]|max_length[250]',
            ],
            'content' => [
                'label' => lang('Invoices.content'),
                'rules' => 'required|min_length[100]',
            ],
            'excerpt' => [
                'label' => lang('Invoices.excerpt'),
                'rules' => 'required|min_length[10]|max_length[250]',
            ],
        ];
    }

    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where('id !=', $id);
        }
        $builder->where($column, trim($value), 'like');
        $result = $builder->countAllResults();
        return intval($result);
    }
}
