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

    /**
     * Retrieve a tax rate by its ID.
     *
     * This method queries the database to find a single record
     * that matches the provided ID. If found, it returns
     * the tax rate; otherwise, it returns null.
     *
     * @param int $id The ID of the tax rate to retrieve.
     * @return object|null The retrieved tax rate object or null if not found.
     */
    public function getTaxRateById(int $id)
    {
        return $this->find($id);
    }

    /**
     * Gets a list of tax rates formatted for a select dropdown.
     *
     * @return array An associative array of tax rate IDs and their titles.
     */
    public function getTaxRatesForSelect()
    {
        // Fetch all tax rates and order them by the 'title' column in ascending order.
        $taxRates = $this->orderBy('title', 'ASC')->findAll();

        $taxRatesForSelect = [];
        foreach ($taxRates as $taxRate) {
            $taxRatesForSelect[$taxRate->id] = $taxRate->title . ' (' . $taxRate->rate . '%)';
        }

        return $taxRatesForSelect;
    }


    /**
     * Checks if a tax rate title already exists, excluding the current record if an ID is provided.
     *
     * @param string $title The tax rate title to check.
     * @param int|null $id The ID of the current record to exclude from the check (for updates).
     * @return bool True if the tax rate title exists, false otherwise.
     */
    public function isTitleExists(string $title, ?int $id = null): bool
    {
        $builder = $this->builder();
        $builder->where('title', $title);
        if ($id !== null) {
            $builder->where('id !=', $id);
        }
        return $builder->countAllResults() > 0;
    }
    

    /**
     * Retrieves the tax rate value for a given tax rate ID.
     *
     * @param int $taxRateId The ID of the tax rate.
     * @return float|null The tax rate value (e.g., 0.05 for 5%) or null if not found.
     */
    public function getTaxRateValueById(int $taxRateId): ?float
    {
        $taxRate = $this->select('rate')->find($taxRateId);
        return $taxRate ? (float) ($taxRate->rate / 100) : null;
    }
    


    
    
}