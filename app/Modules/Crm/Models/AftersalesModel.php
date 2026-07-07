<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Entities\Aftersale;
use CodeIgniter\Model;

class AftersalesModel extends Model
{
    protected $table          = 'aftersales_request';

    // NOTE: the actual `aftersales_request` table's primary key column is
    // `id` (see the phpMyAdmin structure dump), not `request_id`. That
    // mismatch meant every query that relied on the model's primary key
    // (find(), update(), delete() by scalar id, and any controller code
    // reading ->request_id off a fetched row) was silently working with
    // null instead of the real id — which is why activity logging and the
    // activity feed appeared empty. Fixed to match the real column.
    protected $primaryKey     = 'id';
    protected $returnType     = Aftersale::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'customer_id',
        'vehicle_id',
        'request_type',
        'warranty_id',
        'description',
        'priority',
        'status',
        'request_date',
        'assigned_person',
        'created_by',
        'financial_document_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $validationRules = [
        'customer_id' => [
            'rules' => 'required|integer',
        ],
        'vehicle_id' => [
            'rules' => 'required|integer',
        ],
        'request_type' => [
            'rules' => 'required|in_list[Warranty,Service,Complaint]',
        ],
        'priority' => [
            'rules' => 'permit_empty|in_list[Low,Medium,High,Urgent]',
        ],
        'status' => [
            'rules' => 'permit_empty|in_list[Open,In Progress,Closed]',
        ],
        'assigned_person' => [
            'rules' => 'required|integer',
        ],
        //'created_by' => [
          //  'rules' => 'required|integer',
        //],
        'warranty_id' => [
            'rules' => 'permit_empty|integer',
        ],
        'financial_document_id' => [
            'rules' => 'permit_empty|integer',
        ],
    ];

    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $aftersale = $this->withDeleted()->find($data['id'][0]);

        if ($aftersale && method_exists($aftersale, 'allMeta') && !empty($aftersale->allMeta())) {
            $aftersale->deleteResourceMeta();
        }

        return $data;
    }
}