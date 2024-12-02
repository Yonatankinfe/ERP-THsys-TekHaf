<?php

namespace App\Modules\FinancialDocuments\Models;

use CodeIgniter\Model;
use Bonfire\Users\Models\UserModel;

class FinancialDocumentModel extends Model
{
    protected $table = 'financial_documents';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\FinancialDocuments\Entities\FinancialDocument::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'user_id',
        'type',
        'issue_date',
        'due_date',
        'valid_until',
        'reference_number',
        'client_po',
        'po_number',
        'client_id',
        'sub_total_amount',
        'tax_amount',
        'net_amount',
        'grand_total_amount',
        'status',
        'payment_method',
        'payment_terms',
        'approval_status',
        'offer_validity',
        'delivery_time',
        'delivery_terms',
        'warranty_period',
        'after_sales_service_text',
        'training_text',
        'footer_text',
        'terms',
        'notes',
        'custom_field_1',
        'custom_field_2',
        'custom_field_3',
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
            'reference_number' => [
                'label' => lang('FinancialDocuments.reference_number'),
                'rules' => 'required',
            ],

            'sub_total_amount' => [
                'label' => lang('FinancialDocuments.sub_total_amount'),
                'rules' => 'required|decimal',
            ],

            'grand_total_amount' => [
                'label' => lang('FinancialDocuments.grand_total_amount'),
                'rules' => 'required|decimal',
            ],
        ];
    }


    /**
     * Get financial documents based on user role and status.
     *
     * @param object $user
     * @return array
     */
    public function getQuotesByUser($userId)
    {
        $builder = $this->builder();

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        // Check if the user is in one of the specified groups
        if ($user->inGroup('admin', 'superadmin', 'marketing')) {
            // Admin, Superadmin, or Marketing: Get pending and approved quote
            $builder->where('type', 'quote')
                    ->groupStart()
                    ->whereIn('approval_status', ['pending', 'approved'])
                    ->orWhere('user_id', $userId)
                    ->groupEnd();
        } else {
            // For other users: Get all quote for the logged-in user
            $builder->where('type', 'quote')
                    ->where('user_id', $userId);
        }

        return $builder->get()->getResult();
    }

    // Check duplication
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
