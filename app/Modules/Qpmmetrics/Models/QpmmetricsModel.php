<?php

namespace App\Modules\Qpmmetrics\Models;

use CodeIgniter\Model;
use CodeIgniter\Database\RawSql;

class QpmmetricsModel extends Model
{
    protected $table = 'qpm_metrics';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Qpmmetrics\Entities\Qpmmetric::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $qpmitemCategories = [];
    public $categoriesKeys = [];

    protected $allowedFields = [
        'period',
        'month',
        'year',
        //'slug',
        'deleted_at',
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
            'period' => [
                'label' => lang('Qpmmetrics.period'),
                'rules' => 'required',
            ],
            'month' => [
                'label' => lang('Qpmmetrics.month'),
                'rules' => 'required',
            ],
            'year' => [
                'label' => lang('Qpmmetrics.year'),
                'rules' => 'required',
            ],
        ];
    }

    public function saveMeasurements($data)
    {
        //return $this->db->insert($this->$table, $data);
        $this->insert('qpm_measurements', $data);
        return true;
    }
}
