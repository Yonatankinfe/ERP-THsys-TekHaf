<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class JobSettingsModel extends Model
{
    protected $table          = 'company_job_settings';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'external_interview_weight',
        'external_written_exam_weight',
        'external_technical_exam_weight',
        'internal_exam_weight',
        'internal_technical_exam_weight',
        'internal_interview_weight',
        'internal_performance_weight',
        'internal_personnel_file_weight',
        'internal_tenure_weight',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    protected $validationRules = [
        'external_interview_weight'      => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'external_written_exam_weight'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'external_technical_exam_weight' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_exam_weight'           => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_technical_exam_weight' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_interview_weight'      => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_performance_weight'    => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_personnel_file_weight' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        'internal_tenure_weight'         => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
    ];

    protected $validationMessages = [];

    protected $beforeInsert = ['generateHashId'];

    /**
     * Auto-generate hash_id similar to PositionsModel.
     */
    protected function generateHashId(array $data)
    {
        if (! isset($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(9));
        }

        return $data;
    }

    /**
     * Get the single job settings row (if any).
     */
    public function getSettings()
    {
        return $this->first();
    }

    /**
     * Get settings by hash_id (for edit/show in modals).
     */
    public function getByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Insert or update the single settings row.
     */
    public function saveSettings(array $data)
    {
        $existing = $this->first();

        if ($existing) {
            return $this->update($existing->id, $data);
        }

        return $this->insert($data);
    }
}