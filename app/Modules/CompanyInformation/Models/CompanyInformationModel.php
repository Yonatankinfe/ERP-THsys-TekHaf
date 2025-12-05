<?php

namespace App\Modules\CompanyInformation\Models;

use CodeIgniter\Model;

class CompanyInformationModel extends Model
{
    protected $table = 'company_informations';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;    
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;    

    protected $allowedFields = [
        'hash_id',
        'logo',
        'company_name',
        'company_trade_name',
        'field_of_business',
        'phone_primary',
        'phone_marketing',
        'phone_short_code',
        'telephone_number',
        'email',
        'website',
        'tin',
        'vat',
        'fax',
        'postal_code',
        'house_number',
        'general_manager_name',
        'address',
        'country',
        'city',
        'region',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];



}