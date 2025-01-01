<?php

namespace App\Modules\TaxRates\Models;

use CodeIgniter\Model;

class TaxRatesModel extends Model
{
    protected $table = 'tax_rates';
    protected $primaryKey = 'id';
    protected $returnType = \App\Modules\TaxRates\Entities\TaxRate::class; // default array
    protected $useSoftDeletes = true;
    protected $allowedFields = ['title', 'rate', 'notes', 'deleted_at'];
    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deleted_at    = 'deleted_at';

     public function __construct()
    {
        parent::__construct();

       
        $this->validationRules = [
            'id'    => [
                'rules' => 'permit_empty|numeric'
            ],
            'title'    => [
                'label' => lang('TaxRates.title'),
                'rules' => 'required|min_length[5]|max_length[100]'
            ],
            'rate'  => [
                'label' => lang('TaxRates.rate'),
                'rules' => 'required|decimal|greater_than[0]'
            ],
            'notes' => [
                'label' => lang('TaxRates.notes'),
                'rules' => 'permit_empty|min_length[10]|max_length[250]'
            ],
                    
        ];
    }
    
}