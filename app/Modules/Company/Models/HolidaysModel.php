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

    /**
     * Get a holiday by its hash ID.
      *
      * @param string $hashId The hash ID of the holiday.
      * @return object|null The holiday object if found, or null if not found.
     */
    public function getHolidayByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
}
 
