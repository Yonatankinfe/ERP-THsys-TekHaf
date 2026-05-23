<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Entities\Aftersale;
use CodeIgniter\Model;

class AftersalesModel extends Model
{
    protected $table          = 'aftersales_request';
    protected $primaryKey     = 'id';
    protected $returnType     = Aftersale::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        
        'created_at',
        'updated_at',
        'created_by',
        'deleted_at'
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

        $this->leaveCategories = [
            'News'    => lang('Aftersales.labelNewsSingle'),
            'Article' => lang('Aftersales.labelArticle'),
            'Leave'    => lang('Aftersales.labelLeave')
        ];

        $this->categoriesKeys = implode(',', array_keys($this->leaveCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }



    /**
     * Event-triggered method to delete leave meta info if purged
     */
    public function deleteMeta(array $data): array
    {
        if (!$data['purge']) {
            return $data;
        }

        $leave = $this->withDeleted()->find($data['id'][0]);

        if ($leave && !empty($leave->allMeta())) {
            $leave->deleteResourceMeta();
        }

        return $data;
    }
}