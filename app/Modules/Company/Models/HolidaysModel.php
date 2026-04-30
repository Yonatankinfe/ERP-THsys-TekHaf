<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class HolidaysModel extends Model
{
    protected $table = 'holidays';
    protected $primaryKey = 'id';
    protected $returnType = 'object'; 
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id',
        'hash_id',
        'name',
        'date',
        'country_name',
        'description',
        'type',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
}
 
