<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table = 'company_informations';
    protected $primaryKey = 'id';
    protected $returnType = 'object'; // or your Entity class if you have one
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'company_name',
        'company_trade_name',
        'field_of_business',
        'telephone_number',
        'email',
        'logo',
        'website',
        'TIN',
        'VAT',
        'tin',
        'vat',
        'fax',
        'postal_code',
        'general_manager_name',
        'address',
        'woreda',
        'subcity',
        'country',
        'city',
        'region',
        'house_number',
        'payment_bank_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
}