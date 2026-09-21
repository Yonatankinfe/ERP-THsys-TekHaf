<?php

namespace App\Modules\FinancialDocuments\Models;

use CodeIgniter\Model;

class FinancialDocumentItemModel extends Model
{
    protected $table = 'financial_document_items';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'financial_document_id',
        'item_id',
        'item_description',
        'quantity',
        'unit_price',
        'line_amount',
        'tax_rate_id',
        'tax_rate',
        'tax_amount',
        'line_tax_amount',
        'line_total_amount',
        'vehicle_identification_id',
    ];

    public $validationRules = [];

    public function __construct()
    {
        parent::__construct();

      /*  $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'financial_document_id' => [
                'label' => 'invoice id',
                'rules' => 'required|integer',
            ],
            'item_id' => [
                'label' => 'item id',
                'rules' => 'required|integer',
            ],
            'item_description' => [
                'label' => 'item description',
                'rules' => 'required',
            ],
            'quantity' => [
                'label' => lang('FinancialDocuments.quantity'),
                'rules' => 'required|integer',
            ],
            'unit_price' => [
                'label' => lang('FinancialDocuments.unit_price'),
                'rules' => 'required|decimal',
            ],
            'line_amount' => [
                'label' => lang('FinancialDocuments.line_amount'),
                'rules' => 'required|decimal',
            ],
        ];
        */

        $this->validationRules = [];
    }

    /**
     * Get items by financial document ID.
     *
     * @param int $financialDocumentId
     * @return array
     */
    public function getItemsByDocumentId(int $financialDocumentId): array
    {
        return $this->where(
            'financial_document_id',
            $financialDocumentId,
        )->findAll();
    }

    /**
     * Check if the vehicle is already assigned to a document.
     */
    public function isDuplicate(
        $financialDocumentId,
        $vehicleId,
        $excludeId = null,
    ) {
        $builder = $this->db->table($this->table);
        $builder
            ->where('financial_document_id', $financialDocumentId)
            ->where('vehicle_identification_id', $vehicleId);

        if ($excludeId) {
            $builder->where('id !=', $excludeId); // Exclude current record in case of update
        }

        return $builder->countAllResults() > 0;
    }
}
