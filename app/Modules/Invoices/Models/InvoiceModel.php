<?php

namespace App\Modules\Invoices\Models;

use CodeIgniter\Model;
use App\Modules\Regions\Models\RegionsModel;

class InvoiceModel extends Model
{
    protected $table = 'invoices';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Invoices\Entities\Invoice::class; 
    protected $useSoftDeletes = true;

    public $regions = [];
    public $regionsKeys = [];

    protected $allowedFields = [
        'hash_id',
        'client_id',
        'user_id',
        'is_invoice',
        'invoice_status_id',
        'invoice_number',
        'client_po',
        'po_number',
        'invoice_date',
        'due_date',
        'terms',
        'ship_via',
        'ship_date',
        'sales_agent',
        'discount_amount',
        'total_amount',
        'net_balance',
        'tax_rate_id',
        'quote_id',
        'quote_invoice_id',
        'quote_number',
        'is_amount_discount',
        'invoice_footer',
        'partial_payment',
        'customer_notes',
        'statement_notes',
        'public_notes',
        'internal_notes',
        'custom_value_1',
        'custom_value_2',
        'custom_text_value_2',
        'custom_text_value_1',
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

             'id'    => [
                'rules' => 'permit_empty|numeric'
            ],
            'invoice_number'    => [
                'label' => lang('Invoices.invoiceNumber'),
                'rules' => 'required|min_length[10]|max_length[250]'
            ],
            'content'  => [
                'label' => lang('Invoices.content'),
                'rules' => 'required|min_length[100]'
            ],
            'excerpt' => [
                'label' => lang('Invoices.excerpt'),
                'rules' => 'required|min_length[10]|max_length[250]'
            ],
        ];
    }

   

    public function getInvoicesBySalesRepId($salesRepId = 0)
    {
        // code...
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
